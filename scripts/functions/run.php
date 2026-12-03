<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("This command can only be run from the command line.\n");
}

$scriptsDirectory = dirname(__DIR__);
$site = require __DIR__ . '/config.php';
$outputDirectoryName = $site['output_directory'];
$locationsFile = __DIR__ . '/location.csv';
$outputDirectory = $scriptsDirectory . DIRECTORY_SEPARATOR . $outputDirectoryName;
$sourceFiles = glob($scriptsDirectory . '/*.php');

function loadLocations(string $csvFile): array
{
    $handle = fopen($csvFile, 'r');

    if ($handle === false) {
        throw new RuntimeException("Could not open locations CSV: {$csvFile}.");
    }

    try {
        $header = fgetcsv($handle, null, ',', '"', '');

        if ($header !== ['name', 'code', 'url', 'type', 'country_code', 'state_code']) {
            throw new RuntimeException("Unexpected locations CSV header in {$csvFile}.");
        }

        $locations = [];
        $codes = [];

        while (($row = fgetcsv($handle, null, ',', '"', '')) !== false) {
            if ($row === [null] || $row === []) {
                continue;
            }

            if (count($row) !== count($header)) {
                throw new RuntimeException('Invalid locations CSV row: expected six columns.');
            }

            [$name, $code, $url, $type, $countryCode, $stateCode] = array_map(
                static fn(?string $value): string => trim($value ?? ''),
                $row
            );

            if ($name === '' || !preg_match('/^[A-Z0-9]+$/', $code)
                || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $url)
                || !in_array($type, ['country', 'state', 'city'], true)) {
                throw new RuntimeException("Invalid location data for code '{$code}'.");
            }

            if (isset($codes[$code])) {
                throw new RuntimeException("Duplicate location code: {$code}.");
            }

            $location = [
                'name' => $name,
                'code' => $code,
                'url' => $url,
                'type' => $type,
                'country_code' => $countryCode,
                'state_code' => $stateCode,
            ];
            $locations[] = $location;
            $codes[$code] = $location;
        }
    } finally {
        fclose($handle);
    }

    foreach ($locations as $location) {
        if ($location['type'] === 'country') {
            if ($location['country_code'] !== '' || $location['state_code'] !== '') {
                throw new RuntimeException("Country {$location['code']} must not have parent codes.");
            }
            continue;
        }

        $country = $codes[$location['country_code']] ?? null;

        if ($country === null || $country['type'] !== 'country') {
            throw new RuntimeException("Location {$location['code']} references an invalid country.");
        }

        if ($location['type'] === 'state') {
            if ($location['state_code'] !== '') {
                throw new RuntimeException("State {$location['code']} must not have a parent state.");
            }
            continue;
        }

        $state = $codes[$location['state_code']] ?? null;

        if ($state === null || $state['type'] !== 'state'
            || $state['country_code'] !== $location['country_code']) {
            throw new RuntimeException("City {$location['code']} references an invalid state.");
        }
    }

    return $locations;
}

function renderPage(string $sourceFile, ?array $location = null): string
{
    $initialBufferLevel = ob_get_level();

    if (!ob_start()) {
        throw new RuntimeException("Could not start output buffering for {$sourceFile}.");
    }

    set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
        if (!(error_reporting() & $severity)) {
            return false;
        }

        throw new ErrorException($message, 0, $severity, $file, $line);
    });

    try {
        include $sourceFile;
        $html = ob_get_clean();

        if ($html === false) {
            throw new RuntimeException("Could not read rendered output for {$sourceFile}.");
        }

        return $html;
    } catch (Throwable $error) {
        while (ob_get_level() > $initialBufferLevel) {
            ob_end_clean();
        }

        throw $error;
    } finally {
        restore_error_handler();
    }
}

function addRenderedPage(
    array &$pages,
    string $outputDirectory,
    string $relativePath,
    string $sourceFile,
    ?array $location = null
): void {
    $relativePath = str_replace('\\', '/', $relativePath);
    $pathSegments = explode('/', $relativePath);

    if ($relativePath === ''
        || str_starts_with($relativePath, '/')
        || in_array('', $pathSegments, true)
        || in_array('.', $pathSegments, true)
        || in_array('..', $pathSegments, true)) {
        throw new RuntimeException("Invalid output page path: {$relativePath}.");
    }

    $destination = $outputDirectory . DIRECTORY_SEPARATOR
        . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

    if (isset($pages[$destination])) {
        throw new RuntimeException("Multiple pages resolve to the same output path: {$relativePath}.");
    }

    $pages[$destination] = renderPage($sourceFile, $location);
}

function ensureDirectory(string $directory): void
{
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException("Could not create directory: {$directory}.");
    }
}

function clearOutputDirectory(string $directory): void
{
    foreach (new FilesystemIterator($directory, FilesystemIterator::SKIP_DOTS) as $entry) {
        $path = $entry->getPathname();

        if ($entry->isLink() || !$entry->isDir()) {
            if (!unlink($path)) {
                throw new RuntimeException("Could not remove output file: {$path}.");
            }

            continue;
        }

        clearOutputDirectory($path);

        if (!rmdir($path)) {
            throw new RuntimeException("Could not remove output subdirectory: {$path}.");
        }
    }
}

function copyAssetDirectory(string $sourceDirectory, string $destinationDirectory): void
{
    if (!is_dir($sourceDirectory) || is_link($sourceDirectory)) {
        throw new RuntimeException("Asset source directory is missing or invalid: {$sourceDirectory}.");
    }

    ensureDirectory($destinationDirectory);

    foreach (new FilesystemIterator($sourceDirectory, FilesystemIterator::SKIP_DOTS) as $entry) {
        $sourcePath = $entry->getPathname();
        $destinationPath = $destinationDirectory . DIRECTORY_SEPARATOR . $entry->getFilename();

        if ($entry->isLink()) {
            throw new RuntimeException("Symbolic links are not supported in assets: {$sourcePath}.");
        }

        if ($entry->isDir()) {
            copyAssetDirectory($sourcePath, $destinationPath);
        } elseif ($entry->isFile()) {
            if (!copy($sourcePath, $destinationPath)) {
                throw new RuntimeException("Could not copy asset: {$sourcePath}.");
            }
        } else {
            throw new RuntimeException("Unsupported asset type: {$sourcePath}.");
        }
    }
}

function serviceLocationPath(
    array $site,
    string $serviceSlug,
    array $location,
    array $locationsByCode
): string {
    $templateKey = match ($location['type']) {
        'country' => 'service_slug_country',
        'state' => 'service_slug_state',
        'city' => 'service_slug_city',
    };
    $stateUrl = $location['type'] === 'city'
        ? $locationsByCode[$location['state_code']]['url']
        : $location['url'];

    return strtr($site['services_urls'][$templateKey], [
        '{service_url}' => $serviceSlug,
        '{country_url}' => $location['type'] === 'country'
            ? $location['url']
            : $locationsByCode[$location['country_code']]['url'],
        '{state_url}' => $stateUrl,
        '{city_url}' => $location['url'],
    ]);
}

function writeSitemap(array $pages, string $outputDirectory, string $baseUrl): void
{
    $baseUrl = rtrim($baseUrl, '/');

    if (filter_var($baseUrl, FILTER_VALIDATE_URL) === false) {
        throw new RuntimeException("Invalid site base URL for sitemap: {$baseUrl}.");
    }

    $urls = [];

    foreach (array_keys($pages) as $destination) {
        $relativePath = str_replace(
            DIRECTORY_SEPARATOR,
            '/',
            substr($destination, strlen($outputDirectory) + 1)
        );
        $encodedPath = implode('/', array_map('rawurlencode', explode('/', $relativePath)));
        $url = $relativePath === 'index.html'
            ? $baseUrl . '/'
            : $baseUrl . '/' . $encodedPath;

        if (isset($urls[$url])) {
            throw new RuntimeException("Duplicate sitemap URL: {$url}.");
        }

        $urls[$url] = true;
    }

    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";

    foreach (array_keys($urls) as $url) {
        $xml .= "  <url><loc>"
            . htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8')
            . "</loc></url>\n";
    }

    $xml .= "</urlset>\n";
    $sitemapPath = $outputDirectory . DIRECTORY_SEPARATOR . 'sitemap.xml';
    $bytesWritten = file_put_contents($sitemapPath, $xml, LOCK_EX);

    if ($bytesWritten === false) {
        throw new RuntimeException("Could not write sitemap: {$sitemapPath}.");
    }

    printf("Generated sitemap.xml (%d URLs, %d bytes).\n", count($urls), $bytesWritten);
}

function buildPages(
    array $site,
    array $sourceFiles,
    string $scriptsDirectory,
    string $outputDirectory,
    array $locations
): array {
    $pages = [];

    foreach ($sourceFiles as $sourceFile) {
        addRenderedPage(
            $pages,
            $outputDirectory,
            pathinfo($sourceFile, PATHINFO_FILENAME) . '.html',
            $sourceFile
        );
    }

    $locationsByCode = array_column($locations, null, 'code');
    $childrenByCode = [];

    foreach ($locations as $location) {
        $parentCode = match ($location['type']) {
            'state' => $location['country_code'],
            'city' => $location['state_code'],
            default => null,
        };

        if ($parentCode !== null) {
            $childrenByCode[$parentCode][] = $location;
        }
    }

    foreach ($site['services'] as $service) {
        $serviceSlug = $service['slug'] ?? '';
        $sourceRelativePath = $service['filename'] ?? '';

        if (!is_string($serviceSlug)
            || !preg_match('/^[A-Za-z0-9_-]+$/', $serviceSlug)
            || !is_string($sourceRelativePath)
            || $sourceRelativePath === ''
            || str_starts_with($sourceRelativePath, '/')
            || in_array('..', explode('/', str_replace('\\', '/', $sourceRelativePath)), true)) {
            throw new RuntimeException('Invalid service configuration.');
        }

        $serviceSource = $scriptsDirectory . DIRECTORY_SEPARATOR
            . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $sourceRelativePath);

        if (!is_file($serviceSource)) {
            throw new RuntimeException("Service source file is missing: {$serviceSource}.");
        }

        $serviceUrl = ['{service_url}' => $serviceSlug];
        $locationPaths = [];

        foreach ($locations as $location) {
            $locationPaths[$location['code']] = serviceLocationPath(
                $site,
                $serviceSlug,
                $location,
                $locationsByCode
            );
        }

        addRenderedPage(
            $pages,
            $outputDirectory,
            strtr($site['services_urls']['service_slug'], $serviceUrl),
            $serviceSource
        );

        foreach ($locations as $location) {
            $country = $location['type'] === 'country'
                ? $location
                : $locationsByCode[$location['country_code']];
            $state = match ($location['type']) {
                'state' => $location,
                'city' => $locationsByCode[$location['state_code']],
                default => null,
            };
            $country['path'] = $locationPaths[$country['code']];

            if ($state !== null) {
                $state['path'] = $locationPaths[$state['code']];
            }

            $relatedLocations = match ($location['type']) {
                'country', 'state' => $childrenByCode[$location['code']] ?? [],
                'city' => array_values(array_filter(
                    $childrenByCode[$location['state_code']] ?? [],
                    static fn(array $candidate): bool => $candidate['code'] !== $location['code']
                )),
            };
            $pageLocation = $location + [
                'path' => $locationPaths[$location['code']],
                'country' => $country,
                'state' => $state,
                'related' => array_map(
                    static fn(array $related): array => $related + [
                        'path' => $locationPaths[$related['code']],
                    ],
                    $relatedLocations
                ),
            ];

            addRenderedPage(
                $pages,
                $outputDirectory,
                $locationPaths[$location['code']],
                $serviceSource,
                $pageLocation
            );
        }
    }

    return $pages;
}

try {
    if (!preg_match('/^[A-Za-z0-9_-]+$/', $outputDirectoryName)) {
        throw new RuntimeException("Invalid output directory name: {$outputDirectoryName}.");
    }

    if (is_link($outputDirectory)) {
        throw new RuntimeException("The output directory must not be a symbolic link: {$outputDirectory}.");
    }

    if ($sourceFiles === false || $sourceFiles === []) {
        throw new RuntimeException("No PHP pages found in {$scriptsDirectory}.");
    }

    $locations = loadLocations($locationsFile);
    $pages = buildPages($site, $sourceFiles, $scriptsDirectory, $outputDirectory, $locations);

    ensureDirectory($outputDirectory);
    clearOutputDirectory($outputDirectory);
    copyAssetDirectory(
        $scriptsDirectory . DIRECTORY_SEPARATOR . 'assets',
        $outputDirectory . DIRECTORY_SEPARATOR . 'assets'
    );

    foreach ($pages as $destination => $html) {
        ensureDirectory(dirname($destination));

        $bytesWritten = file_put_contents($destination, $html);

        if ($bytesWritten === false) {
            throw new RuntimeException("Could not write generated page: {$destination}.");
        }

        printf("Generated %s (%d bytes).\n", substr($destination, strlen($outputDirectory) + 1), $bytesWritten);
    }

    writeSitemap($pages, $outputDirectory, $site['base_url']);
} catch (Throwable $error) {
    fwrite(STDERR, "Static page generation failed: {$error->getMessage()}\n");
    exit(1);
}
