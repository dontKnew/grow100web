<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle) ?></title>
    <meta name="description" content="<?= $e($pageDescription) ?>">
    <?php if (!empty($pageCanonicalUrl)): ?>
        <link rel="canonical" href="<?= $e($pageCanonicalUrl) ?>">
        <meta property="og:url" content="<?= $e($pageCanonicalUrl) ?>">
    <?php endif; ?>
    <meta name="google-site-verification" content="ewrK8DGG7z40fDuc3MkCqEmK3nmxCKtgYbA9rxfV-Es" />
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_IN">
    <meta property="og:site_name" content="<?= $e($siteName) ?>">
    <meta property="og:title" content="<?= $e($pageTitle) ?>">
    <meta property="og:description" content="<?= $e($pageDescription) ?>">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= $e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= $e($pageDescription) ?>">
    <script type="application/ld+json">
        <?= json_encode([
            "@context" => "https://schema.org",
            "@type" => "FinancialService",
            "name" => $site['business_name'],
            "description" => "Loan advisory and facilitation for personal, business, home, property and MSME loan enquiries.",
            "telephone" => $site['phone'],
            "email" => $site['email'],
            "address" => [
                "@type" => "PostalAddress",
                "streetAddress" => $site['address']['street'],
                "addressLocality" => $site['address']['locality'],
                "addressRegion" => $site['address']['region'],
                "addressCountry" => $site['address']['country'],
            ],
            "areaServed" => $pageLocationName ?? $site['service_area'],
            "openingHoursSpecification" => [
                "@type" => "OpeningHoursSpecification",
                "dayOfWeek" => [
                    "Monday",
                    "Tuesday",
                    "Wednesday",
                    "Thursday",
                    "Friday",
                    "Saturday"
                ],
                "opens" => "10:00",
                "closes" => "19:00",
            ]
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
    </script>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= $e($outputUrl('assets/js/tailwind-config.js')) ?>"></script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome for clean financial icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= $e($outputUrl('assets/css/site.css')) ?>">

</head>
<body class="bg-slate-50 text-brand-charcoal font-sans antialiased selection:bg-brand-yellow selection:text-brand-charcoal overflow-x-hidden">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-xl focus:bg-white focus:px-4 focus:py-3 focus:font-bold focus:text-brand-charcoal focus:shadow-xl">
        Skip to main content
    </a>

    <!-- Custom Toast Notification (No alert() used) -->
    <div id="toast-notification" class="fixed top-24 right-4 sm:right-6 z-50 transform translate-x-full opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-brand-deepDark text-white px-5 py-3.5 rounded-2xl shadow-2xl border border-slate-700 flex items-center space-x-3 max-w-sm">
            <div class="w-8 h-8 rounded-full bg-brand-yellow text-brand-charcoal flex items-center justify-center flex-shrink-0 font-bold">
                <i class="fa-solid fa-check"></i>
            </div>
            <div>
                <p id="toast-title" class="text-sm font-bold text-white">Updated</p>
                <p id="toast-message" class="text-xs text-slate-300 mt-0.5">Action completed successfully.</p>
            </div>
        </div>
    </div>

    <!-- Floating Sticky Action Buttons (Bottom Right) -->
    <div class="fixed bottom-5 right-4 sm:bottom-6 sm:right-6 z-50 flex flex-col items-end space-y-3">
        <!-- Direct Call Floating Button -->
        <a href="<?= $e($phoneLink) ?>" aria-label="Call <?= $e($siteName) ?> at <?= $e($site['phone']) ?>" class="group flex items-center bg-brand-charcoal hover:bg-brand-deepDark text-white pl-4 pr-3.5 py-3 rounded-full shadow-xl border-2 border-brand-yellow transition-all duration-200 hover:scale-105">
            <span class="hidden sm:inline-block text-xs font-bold tracking-wide mr-2.5 text-brand-yellow">Call Now</span>
            <span class="w-8 h-8 rounded-full bg-brand-yellow text-brand-charcoal flex items-center justify-center">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                </svg>
            </span>
        </a>

        <!-- Direct WhatsApp Floating Button -->
        <a href="<?= $e($whatsappLink("Hello {$siteName}, I am interested in a loan.")) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp with <?= $e($siteName) ?>" class="float-subtle flex items-center bg-brand-whatsapp hover:bg-brand-whatsappDark text-white pl-4 pr-3.5 py-3 rounded-full shadow-whatsapp-glow transition-all duration-200 hover:scale-105">
            <span class="text-xs sm:text-sm font-extrabold tracking-wide mr-2.5">WhatsApp Us</span>
            <span class="w-9 h-9 rounded-full bg-white text-brand-whatsapp flex items-center justify-center shadow-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zM12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2.546 20.2c-.151.512.333.991.844.835l3.112-.95A9.955 9.955 0 0012 22c5.523 0 10-4.477 10-10S17.523 2 12 2z"/>
                </svg>
            </span>
        </a>
    </div>

    <!-- Top Quick Contact Strip -->
    <div class="bg-brand-deepDark text-slate-300 text-xs py-2 border-b border-slate-800 hidden sm:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center space-x-5">
                <span class="flex items-center">
                    <i class="fa-solid fa-location-dot text-brand-yellow mr-1.5"></i>
                    <?= $e($addressDisplay) ?>
                </span>
                <a href="<?= $e($emailLink) ?>" class="hover:text-brand-yellow transition flex items-center">
                    <i class="fa-solid fa-envelope text-brand-yellow mr-1.5"></i>
                    <?= $e($site['email']) ?>
                </a>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-slate-400">Mon – Sat: 10:00 AM – 7:00 PM</span>
                <a href="<?= $e($phoneLink) ?>" class="font-bold text-brand-yellow hover:underline">
                    <i class="fa-solid fa-phone mr-1"></i> <?= $e($site['phone']) ?>
                </a>
            </div>
        </div>
    </div>

    <!-- 1) STICKY GLASSMORPHIC NAVBAR -->
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Grow100 Custom Inline SVG Logo -->
                <a href="<?= $e($outputUrl('index.html')) ?>" class="flex items-center space-x-3 group focus:outline-none" aria-label="<?= $e($siteName) ?> Home">
                    <svg class="w-11 h-11 transition-transform duration-300 group-hover:scale-105" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Yellow Circular Ring with Gap for Breaking Arrow -->
                        <path d="M 86 24 A 48 48 0 1 0 105 56" stroke="#FACC15" stroke-width="5.5" stroke-linecap="round"/>
                        
                        <!-- Four Ascending Dark Charcoal Bar-Chart Steps -->
                        <polygon points="27,82 37,72 37,63 27,63" fill="#1F2937"/>
                        <polygon points="41,72 51,83 51,53 41,53" fill="#1F2937"/>
                        <polygon points="55,81 65,68 65,43 55,43" fill="#1F2937"/>
                        <polygon points="69,63 79,50 79,33 69,33" fill="#1F2937"/>

                        <!-- Climbing Figure 1 (Lower Left) -->
                        <circle cx="40" cy="36" r="4.3" fill="#FACC15"/>
                        <path d="M31 58 C31 53, 35 51, 36 47 C36 43, 41 41, 45 41 L51 37 L53 39 L46 45 L46 51 L52 56 L50 58 L43 53 L39 50 L36 55 L34 60 Z" fill="#1F2937"/>

                        <!-- Climbing Figure 2 (Upper Right) -->
                        <circle cx="62" cy="18" r="4.3" fill="#FACC15"/>
                        <path d="M53 40 C53 35, 57 33, 58 29 C58 25, 63 23, 67 23 L73 19 L75 21 L68 27 L68 33 L74 38 L72 40 L65 35 L61 32 L58 37 L56 42 Z" fill="#1F2937"/>

                        <!-- Upward Yellow Zig-Zag Arrow Breaking Out Top Right -->
                        <path d="M 22 95 L 40 75 L 54 91 L 98 31" stroke="#FACC15" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <polygon points="107,19 87,27 102,39" fill="#FACC15"/>
                    </svg>
                    <div class="leading-none select-none">
                        <div class="text-2xl tracking-tight">
                            <span class="font-extrabold text-brand-charcoal"><?= $e($siteName) ?></span>
                        </div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mt-0.5"><?= $e($site['tagline']) ?></p>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden lg:flex items-center space-x-5" aria-label="Main navigation">
                    <?php foreach ($navigationItems as $item): ?>
                        <a href="<?= $e($item['href']) ?>" class="text-sm font-semibold text-slate-600 hover:text-brand-charcoal transition"><?= $e($item['label']) ?></a>
                    <?php endforeach; ?>
                </nav>

                <!-- Direct Action Buttons: Call Now & WhatsApp -->
                <div class="hidden md:flex items-center space-x-3">
                    <a href="<?= $e($phoneLink) ?>" class="px-4 py-2.5 rounded-xl border-2 border-brand-charcoal text-brand-charcoal hover:bg-brand-charcoal hover:text-white font-bold text-xs sm:text-sm transition flex items-center space-x-2">
                        <i class="fa-solid fa-phone text-amber-500"></i>
                        <span>Call Now</span>
                    </a>
                    <a href="<?= $e($whatsappLink("Hello {$siteName}, I would like to inquire about a loan.")) ?>" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 rounded-xl bg-brand-whatsapp hover:bg-brand-whatsappDark text-white font-bold text-xs sm:text-sm shadow-sm transition flex items-center space-x-2">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>WhatsApp</span>
                    </a>
                </div>

                <!-- Mobile Hamburger Button -->
                <button id="mobile-menu-btn" class="md:hidden p-2.5 rounded-xl text-brand-charcoal hover:bg-slate-100 focus:outline-none" aria-label="Toggle Menu" aria-controls="mobile-menu" aria-expanded="false">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Navigation -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-slate-200 px-4 pt-2 pb-6 space-y-2 shadow-xl">
            <?php foreach ($navigationItems as $item): ?>
                <a href="<?= $e($item['href']) ?>" class="block px-4 py-3 rounded-xl text-base font-semibold text-brand-charcoal hover:bg-slate-50"><?= $e($item['mobile_label'] ?? $item['label']) ?></a>
            <?php endforeach; ?>
            <div class="pt-3 border-t border-slate-100 grid grid-cols-2 gap-3">
                <a href="<?= $e($phoneLink) ?>" class="text-center py-3 rounded-xl border-2 border-brand-charcoal text-brand-charcoal font-bold text-sm">
                    <i class="fa-solid fa-phone mr-1.5"></i> Call Now
                </a>
                <a href="<?= $e($whatsappLink("Hello {$siteName}, I am interested in a loan.")) ?>" target="_blank" rel="noopener noreferrer" class="text-center py-3 rounded-xl bg-brand-whatsapp text-white font-bold text-sm">
                    <i class="fa-brands fa-whatsapp mr-1.5"></i> WhatsApp
                </a>
            </div>
        </div>
    </header>

