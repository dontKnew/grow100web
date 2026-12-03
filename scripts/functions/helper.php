<?php

$site = require __DIR__ . '/config.php';
$e = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$baseUrl = rtrim($site['base_url'], '/');
$assetUrl = static fn(string $path): string => $baseUrl . '/' . ltrim($path, '/');
$outputUrl = static fn(string $path): string => $assetUrl($path);
$siteName = $site['site_name'];
$phoneDigits = preg_replace('/\D+/', '', $site['phone']);
$phoneLink = 'tel:+' . $phoneDigits;
$emailLink = 'mailto:' . $site['email'];
$addressDisplay = $site['address']['street'] . ', ' . $site['address']['locality'];
$whatsappLink = static fn(string $message): string => 'https://wa.me/' . $site['whatsapp_number'] . '?text=' . rawurlencode($message);
$navigationItems = array_map(
    static fn(array $item): array => [
        'href' => $outputUrl($item['path']),
        'label' => str_replace('{site_name}', $siteName, $item['label']),
        'mobile_label' => str_replace('{site_name}', $siteName, $item['mobile_label'] ?? $item['label']),
    ],
    $site['navigation']
);
$pageScripts = [];