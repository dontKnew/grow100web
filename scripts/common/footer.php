    <!-- 9) PROFESSIONAL FOOTER -->
    <footer class="bg-brand-deepDark text-slate-300 pt-12 sm:pt-16 pb-28 sm:pb-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 sm:gap-10 pb-10 sm:pb-12 border-b border-slate-800">
                
                <!-- Brand Column with Grow100 SVG Logo -->
                <div class="lg:col-span-4">
                    <a href="<?= $e($outputUrl('index.html')) ?>" class="inline-flex items-center space-x-3" aria-label="<?= $e($siteName) ?> Footer Logo">
                        <svg class="w-11 h-11" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Yellow Circular Ring -->
                            <path d="M 86 24 A 48 48 0 1 0 105 56" stroke="#FACC15" stroke-width="5.5" stroke-linecap="round"/>
                            <!-- Four Ascending Steps (High contrast for dark footer) -->
                            <polygon points="27,82 37,72 37,63 27,63" fill="#9CA3AF"/>
                            <polygon points="41,72 51,83 51,53 41,53" fill="#9CA3AF"/>
                            <polygon points="55,81 65,68 65,43 55,43" fill="#D1D5DB"/>
                            <polygon points="69,63 79,50 79,33 69,33" fill="#F3F4F6"/>
                            <!-- Climber 1 -->
                            <circle cx="40" cy="36" r="4.3" fill="#FACC15"/>
                            <path d="M31 58 C31 53, 35 51, 36 47 C36 43, 41 41, 45 41 L51 37 L53 39 L46 45 L46 51 L52 56 L50 58 L43 53 L39 50 L36 55 L34 60 Z" fill="#E5E7EB"/>
                            <!-- Climber 2 -->
                            <circle cx="62" cy="18" r="4.3" fill="#FACC15"/>
                            <path d="M53 40 C53 35, 57 33, 58 29 C58 25, 63 23, 67 23 L73 19 L75 21 L68 27 L68 33 L74 38 L72 40 L65 35 L61 32 L58 37 L56 42 Z" fill="#E5E7EB"/>
                            <!-- Upward Yellow Zig-Zag Arrow -->
                            <path d="M 22 95 L 40 75 L 54 91 L 98 31" stroke="#FACC15" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <polygon points="107,19 87,27 102,39" fill="#FACC15"/>
                        </svg>
                        <div class="leading-none">
                            <div class="text-2xl tracking-tight">
                                <span class="font-extrabold text-white"><?= $e($siteName) ?></span>
                            </div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mt-0.5"><?= $e($site['tagline']) ?></p>
                        </div>
                    </a>
                    <p class="text-slate-400 text-sm leading-relaxed mt-4">
                        Your trusted partner for Personal, Business, Home, Property, and MSME loans across Delhi NCR and India. Fast approvals, transparent terms, 100% commitment.
                    </p>
                </div>

                <!-- Quick Links -->
                <div class="lg:col-span-2">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Quick Links</h4>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <?php foreach ($navigationItems as $item): ?>
                            <li><a href="<?= $e($item['href']) ?>" class="hover:text-brand-yellow transition"><?= $e($item['label']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Loan Categories -->
                <div class="lg:col-span-3">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Loan Categories</h4>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="<?= $e($outputUrl('index.html?loan=' . rawurlencode('Personal Loan') . '#apply-now')) ?>" class="hover:text-brand-yellow transition">Personal Loan</a></li>
                        <li><a href="<?= $e($outputUrl('index.html?loan=' . rawurlencode('Business Loan') . '#apply-now')) ?>" class="hover:text-brand-yellow transition">Business & MSME Loan</a></li>
                        <li><a href="<?= $e($outputUrl('index.html?loan=' . rawurlencode('Home Loan') . '#apply-now')) ?>" class="hover:text-brand-yellow transition">Home Loan</a></li>
                        <li><a href="<?= $e($outputUrl('index.html?loan=' . rawurlencode('Loan Against Property') . '#apply-now')) ?>" class="hover:text-brand-yellow transition">Loan Against Property (LAP)</a></li>
                    </ul>
                </div>

                <!-- Full Contact Details -->
                <div class="lg:col-span-3">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Contact <?= $e($siteName) ?></h4>
                    <ul class="space-y-3 text-sm text-slate-300">
                        <li class="flex items-start space-x-2.5">
                            <i class="fa-solid fa-location-dot text-brand-yellow mt-1"></i>
                            <span><?= $e($addressDisplay) ?></span>
                        </li>
                        <li class="flex items-center space-x-2.5">
                            <i class="fa-solid fa-phone text-brand-yellow"></i>
                            <a href="<?= $e($phoneLink) ?>" class="hover:text-brand-yellow font-semibold transition"><?= $e($site['phone']) ?></a>
                        </li>
                        <li class="flex items-center space-x-2.5">
                            <i class="fa-brands fa-whatsapp text-brand-whatsapp text-base"></i>
                            <a href="<?= $e($whatsappLink('Hello ' . $siteName)) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-brand-yellow font-semibold transition">WhatsApp: <?= $e($site['phone']) ?></a>
                        </li>
                        <li class="flex items-center space-x-2.5">
                            <i class="fa-solid fa-envelope text-brand-yellow"></i>
                            <a href="<?= $e($emailLink) ?>" class="hover:text-brand-yellow transition"><?= $e($site['email']) ?></a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Disclaimer & Copyright -->
            <div class="pt-8 space-y-4 text-xs text-slate-500">
                <p class="leading-relaxed">
                    <strong class="text-slate-400">Disclaimer:</strong> <?= $e($siteName) ?> acts as a financial loan advisory and facilitation platform partnering with RBI-registered Banks and NBFCs. Final loan approval, interest rates, processing fees, and disbursal timelines are subject to lender credit policies, CIBIL score, and document verification.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2 border-t border-slate-800/80">
                    <p>&copy; <span id="current-year"></span> <?= $e($site['business_name']) ?>. All rights reserved.</p>
                    <p class="text-slate-400"><?= $e($addressDisplay) ?></p>
                </div>
                <p class="text-center text-slate-400 leading-relaxed">CEO: Salman <span class="mx-2 text-slate-600">|</span> Powered by Sharp Edge Financial Services Private Limited</p>
            </div>
        </div>
    </footer>


    <script>
        window.siteConfig = <?= json_encode([
            'siteName' => $siteName,
            'whatsappNumber' => $site['whatsapp_number'],
            'phoneDisplay' => $site['phone'],
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="<?= $e($outputUrl('assets/js/site.js')) ?>"></script>
    <?php foreach ($pageScripts as $scriptPath): ?>
        <script src="<?= $e($outputUrl($scriptPath)) ?>"></script>
    <?php endforeach; ?>
</body>
</html>
