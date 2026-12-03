<?php
require __DIR__ . '/functions/helper.php';

$pageTitle = 'Loans in Dwarka & Delhi NCR | ' . $siteName . ' Loan Advisory';
$pageDescription = 'Explore personal, business, home and MSME loan options in Dwarka and Delhi NCR. Estimate EMIs and contact ' . $siteName . ' for guidance. Rates and approval depend on lenders.';
$pageScripts = ['assets/js/loan-page.js'];
include __DIR__ . '/common/header.php';
?>
    <main id="main-content">
    <!-- 2) HERO SECTION -->
    <section class="relative overflow-hidden bg-white pt-10 pb-16 lg:pt-16 lg:pb-24">
        <!-- Decorative Warm Yellow & Slate Accents -->
        <div class="absolute top-0 right-0 -translate-y-12 translate-x-1/4 w-96 h-96 bg-brand-yellow/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 translate-y-1/4 -translate-x-1/4 w-96 h-96 bg-slate-200/60 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <!-- Left Column: Compelling Headline & Direct Action CTAs -->
                <div class="lg:col-span-6 text-center lg:text-left">
                    <div class="inline-flex items-center space-x-2 bg-amber-50 border border-brand-yellow px-3.5 py-1.5 rounded-full mb-6">
                        <span class="w-2 h-2 rounded-full bg-brand-yellowHover animate-ping"></span>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-brand-charcoal">Trusted Loan Advisory • Dwarka, New Delhi</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold text-brand-charcoal tracking-tight leading-[1.12] mb-6">
                        Loan Assistance for Personal, Business &amp; Home Loans in <span class="relative inline-block">
                            <span class="relative z-10">Delhi NCR</span>
                            <span class="absolute bottom-1.5 left-0 w-full h-3.5 bg-brand-yellow -z-0 rounded-sm"></span>
                        </span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed mb-8 max-w-2xl mx-auto lg:mx-0">
                        Explore loan options from banks and NBFCs across Delhi NCR. <?= $e($siteName) ?> can help you understand available options and the next steps. Rates, approvals and documentation depend on the lender and your application.
                    </p>

                    <!-- Primary Action Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5">
                        <a href="<?= $e($whatsappLink("Hello {$siteName}, I want to apply for a loan. Please guide me.")) ?>" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto px-7 py-4 rounded-2xl bg-brand-whatsapp hover:bg-brand-whatsappDark text-white font-extrabold text-base shadow-whatsapp-glow hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center space-x-2.5">
                            <i class="fa-brands fa-whatsapp text-xl"></i>
                            <span>Apply on WhatsApp</span>
                        </a>
                        <a href="<?= $e($phoneLink) ?>" class="w-full sm:w-auto px-7 py-4 rounded-2xl bg-brand-yellow hover:bg-brand-yellowHover text-brand-charcoal font-extrabold text-base shadow-yellow-glow hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fa-solid fa-phone-volume"></i>
                            <span>Call <?= $e($site['phone']) ?></span>
                        </a>
                    </div>

                    <div class="mt-4 flex justify-center lg:justify-start">
                        <a href="#emi-calculator" class="inline-flex items-center text-sm font-bold text-brand-charcoal hover:text-amber-600 transition py-1">
                            <i class="fa-solid fa-calculator mr-2 text-amber-500"></i>
                            <span>Calculate Your Monthly EMI</span>
                            <i class="fa-solid fa-arrow-right ml-1.5 text-xs"></i>
                        </a>
                    </div>

                    <!-- Trust Badges Row -->
                    <div class="mt-8 pt-6 border-t border-slate-100 grid grid-cols-3 gap-4 max-w-lg mx-auto lg:mx-0 text-left">
                        <div>
                            <p class="text-xl sm:text-2xl font-extrabold text-brand-charcoal">24 Hrs</p>
                            <p class="text-xs text-slate-500 font-medium">Express Sanction</p>
                        </div>
                        <div>
                            <p class="text-xl sm:text-2xl font-extrabold text-brand-charcoal">50+</p>
                            <p class="text-xs text-slate-500 font-medium">Bank & NBFC Partners</p>
                        </div>
                        <div>
                            <p class="text-xl sm:text-2xl font-extrabold text-brand-charcoal">₹5 Cr</p>
                            <p class="text-xs text-slate-500 font-medium">Max Loan Funding</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Quick Loan Approval & Eligibility Card Preview -->
                <div class="lg:col-span-6">
                    <div class="bg-brand-deepDark text-white rounded-3xl p-6 sm:p-8 shadow-2xl border border-slate-800 relative">
                        <!-- Top Right Ribbon -->
                        <div class="inline-flex items-center space-x-1.5 bg-brand-yellow text-brand-charcoal text-xs font-extrabold px-3.5 py-1.5 rounded-full mb-5">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>Instant Eligibility Snapshot</span>
                        </div>

                        <h2 class="text-2xl font-extrabold text-white mb-2">Why Borrowers Trust <?= $e($siteName) ?></h2>
                        <p class="text-sm text-slate-400 mb-6">Compare top bank offers in one place with zero hidden fees.</p>

                        <!-- 4 Key Loan Highlights Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                            <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                                <div class="w-10 h-10 rounded-xl bg-brand-yellow/20 text-brand-yellow flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-clock-rotate-left text-lg"></i>
                                </div>
                                <p class="text-xs text-slate-400 font-medium">Approval Speed</p>
                                <p class="text-lg font-extrabold text-white mt-0.5">Within 24 Hours</p>
                            </div>

                            <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                                <div class="w-10 h-10 rounded-xl bg-brand-yellow/20 text-brand-yellow flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-percent text-lg"></i>
                                </div>
                                <p class="text-xs text-slate-400 font-medium">Interest Rates</p>
                                <p class="text-lg font-extrabold text-brand-yellow mt-0.5">Starting 8.50% p.a.</p>
                            </div>

                            <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                                <div class="w-10 h-10 rounded-xl bg-brand-yellow/20 text-brand-yellow flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-indian-rupee-sign text-lg"></i>
                                </div>
                                <p class="text-xs text-slate-400 font-medium">Loan Ticket Size</p>
                                <p class="text-lg font-extrabold text-white mt-0.5">₹50,000 to ₹5 Crore</p>
                            </div>

                            <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                                <div class="w-10 h-10 rounded-xl bg-brand-yellow/20 text-brand-yellow flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-file-shield text-lg"></i>
                                </div>
                                <p class="text-xs text-slate-400 font-medium">Transparency</p>
                                <p class="text-lg font-extrabold text-white mt-0.5">Zero Hidden Charges</p>
                            </div>
                        </div>

                        <!-- Quick Interactive Loan Type Selector inside Hero Card -->
                        <div class="bg-slate-800/80 border border-slate-700 rounded-2xl p-4">
                            <p class="text-xs font-semibold text-slate-300 mb-3">Need quick assistance? Select loan type & connect instantly:</p>
                            <div class="flex flex-col sm:flex-row gap-2.5">
                                <select id="hero-quick-loan" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white text-sm font-medium focus:outline-none focus:border-brand-yellow">
                                    <option value="Personal Loan">Personal Loan (Instant)</option>
                                    <option value="Business Loan">Business Loan (Unsecured/Secured)</option>
                                    <option value="Home Loan">Home Loan (Low Interest)</option>
                                    <option value="Loan Against Property">Loan Against Property (LAP)</option>
                                    <option value="Car / Vehicle Loan">Car / Vehicle Loan</option>
                                    <option value="Mudra / MSME Loan">Mudra / MSME Loan</option>
                                </select>
                                <button onclick="quickHeroWhatsApp()" class="px-5 py-2.5 rounded-xl bg-brand-yellow hover:bg-brand-yellowHover text-brand-charcoal font-extrabold text-sm whitespace-nowrap transition flex items-center justify-center space-x-2">
                                    <span>Check Now</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3) LOAN SERVICES / PRODUCTS GRID (6 CARDS) -->
    <section id="loan-products" class="py-14 sm:py-16 lg:py-24 bg-slate-50 border-t border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                <span class="text-xs font-extrabold uppercase tracking-widest text-brand-charcoal bg-brand-yellow px-3.5 py-1.5 rounded-full">Tailored Financial Solutions</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-charcoal tracking-tight mt-4">
                    Our Loan Products & Services
                </h2>
                <p class="text-slate-600 text-base sm:text-lg mt-3">
                    Whether you are planning a business expense, a home purchase or a personal need, explore loan options and compare lender requirements before applying.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-7">
                
                <!-- Card 1: Personal Loan -->
                <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-sm hover:shadow-soft hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-14 h-14 rounded-2xl bg-amber-50 border border-brand-yellow flex items-center justify-center text-brand-charcoal text-2xl">
                                <i class="fa-solid fa-wallet"></i>
                            </div>
                            <span class="text-xs font-extrabold bg-slate-100 text-brand-charcoal px-3 py-1 rounded-full">From 10.49% p.a.</span>
                        </div>
                        <h3 class="text-xl font-extrabold text-brand-charcoal mb-2">
                            <a href="<?= $e($outputUrl('personal_loan.html')) ?>" class="hover:text-amber-600">Personal Loan</a>
                        </h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-5">
                            Instant unsecured funds for weddings, medical emergencies, home renovation, or travel with minimal paperwork.
                        </p>
                        <div class="bg-slate-50 rounded-2xl p-3.5 mb-6 space-y-1.5 text-xs font-semibold text-slate-700 border border-slate-100">
                            <div class="flex justify-between"><span>Amount:</span><span class="text-brand-charcoal font-bold">₹50,000 – ₹40 Lakhs</span></div>
                            <div class="flex justify-between"><span>Tenure:</span><span class="text-brand-charcoal font-bold">1 to 6 Years</span></div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button onclick="selectLoanAndScroll('Personal Loan')" class="py-2.5 px-3 rounded-xl border-2 border-brand-charcoal text-brand-charcoal hover:bg-brand-charcoal hover:text-white font-bold text-xs transition">
                            Fill Form
                        </button>
                        <a href="<?= $e($whatsappLink("Hello {$siteName}, I want to apply for a Personal Loan.")) ?>" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-brand-whatsapp hover:bg-brand-whatsappDark text-white font-bold text-xs transition flex items-center justify-center space-x-1.5">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Card 2: Business Loan -->
                <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-sm hover:shadow-soft hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-14 h-14 rounded-2xl bg-amber-50 border border-brand-yellow flex items-center justify-center text-brand-charcoal text-2xl">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>
                            <span class="text-xs font-extrabold bg-slate-100 text-brand-charcoal px-3 py-1 rounded-full">From 11.50% p.a.</span>
                        </div>
                        <h3 class="text-xl font-extrabold text-brand-charcoal mb-2">Business Loan</h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-5">
                            Collateral-free & secured working capital to expand inventory, upgrade machinery, or boost cash flow.
                        </p>
                        <div class="bg-slate-50 rounded-2xl p-3.5 mb-6 space-y-1.5 text-xs font-semibold text-slate-700 border border-slate-100">
                            <div class="flex justify-between"><span>Amount:</span><span class="text-brand-charcoal font-bold">₹1 Lakh – ₹2 Crore</span></div>
                            <div class="flex justify-between"><span>Tenure:</span><span class="text-brand-charcoal font-bold">1 to 5 Years</span></div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button onclick="selectLoanAndScroll('Business Loan')" class="py-2.5 px-3 rounded-xl border-2 border-brand-charcoal text-brand-charcoal hover:bg-brand-charcoal hover:text-white font-bold text-xs transition">
                            Fill Form
                        </button>
                        <a href="<?= $e($whatsappLink("Hello {$siteName}, I want to apply for a Business Loan.")) ?>" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-brand-whatsapp hover:bg-brand-whatsappDark text-white font-bold text-xs transition flex items-center justify-center space-x-1.5">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Card 3: Home Loan -->
                <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-sm hover:shadow-soft hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-14 h-14 rounded-2xl bg-amber-50 border border-brand-yellow flex items-center justify-center text-brand-charcoal text-2xl">
                                <i class="fa-solid fa-house-chimney"></i>
                            </div>
                            <span class="text-xs font-extrabold bg-brand-yellow/40 text-brand-charcoal px-3 py-1 rounded-full">From 8.50% p.a.</span>
                        </div>
                        <h3 class="text-xl font-extrabold text-brand-charcoal mb-2">Home Loan</h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-5">
                            Low-interest housing, flat purchase, plot construction, and balance transfer loans with flexible long tenures.
                        </p>
                        <div class="bg-slate-50 rounded-2xl p-3.5 mb-6 space-y-1.5 text-xs font-semibold text-slate-700 border border-slate-100">
                            <div class="flex justify-between"><span>Amount:</span><span class="text-brand-charcoal font-bold">₹5 Lakhs – ₹5 Crore</span></div>
                            <div class="flex justify-between"><span>Tenure:</span><span class="text-brand-charcoal font-bold">Up to 30 Years</span></div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button onclick="selectLoanAndScroll('Home Loan')" class="py-2.5 px-3 rounded-xl border-2 border-brand-charcoal text-brand-charcoal hover:bg-brand-charcoal hover:text-white font-bold text-xs transition">
                            Fill Form
                        </button>
                        <a href="<?= $e($whatsappLink("Hello {$siteName}, I want to apply for a Home Loan.")) ?>" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-brand-whatsapp hover:bg-brand-whatsappDark text-white font-bold text-xs transition flex items-center justify-center space-x-1.5">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Card 4: Loan Against Property (LAP) -->
                <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-sm hover:shadow-soft hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-14 h-14 rounded-2xl bg-amber-50 border border-brand-yellow flex items-center justify-center text-brand-charcoal text-2xl">
                                <i class="fa-solid fa-building-columns"></i>
                            </div>
                            <span class="text-xs font-extrabold bg-slate-100 text-brand-charcoal px-3 py-1 rounded-full">From 9.25% p.a.</span>
                        </div>
                        <h3 class="text-xl font-extrabold text-brand-charcoal mb-2">Loan Against Property</h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-5">
                            Unlock high-value funding against your residential, commercial, or industrial property at affordable rates.
                        </p>
                        <div class="bg-slate-50 rounded-2xl p-3.5 mb-6 space-y-1.5 text-xs font-semibold text-slate-700 border border-slate-100">
                            <div class="flex justify-between"><span>Amount:</span><span class="text-brand-charcoal font-bold">₹10 Lakhs – ₹5 Crore</span></div>
                            <div class="flex justify-between"><span>Tenure:</span><span class="text-brand-charcoal font-bold">Up to 15 Years</span></div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button onclick="selectLoanAndScroll('Loan Against Property')" class="py-2.5 px-3 rounded-xl border-2 border-brand-charcoal text-brand-charcoal hover:bg-brand-charcoal hover:text-white font-bold text-xs transition">
                            Fill Form
                        </button>
                        <a href="<?= $e($whatsappLink("Hello {$siteName}, I want to apply for a Loan Against Property (LAP).")) ?>" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-brand-whatsapp hover:bg-brand-whatsappDark text-white font-bold text-xs transition flex items-center justify-center space-x-1.5">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Card 5: Car / Vehicle Loan -->
                <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-sm hover:shadow-soft hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-14 h-14 rounded-2xl bg-amber-50 border border-brand-yellow flex items-center justify-center text-brand-charcoal text-2xl">
                                <i class="fa-solid fa-car"></i>
                            </div>
                            <span class="text-xs font-extrabold bg-slate-100 text-brand-charcoal px-3 py-1 rounded-full">From 8.85% p.a.</span>
                        </div>
                        <h3 class="text-xl font-extrabold text-brand-charcoal mb-2">Car / Vehicle Loan</h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-5">
                            Drive home your new or pre-owned car faster with up to 100% on-road funding and quick same-day approval.
                        </p>
                        <div class="bg-slate-50 rounded-2xl p-3.5 mb-6 space-y-1.5 text-xs font-semibold text-slate-700 border border-slate-100">
                            <div class="flex justify-between"><span>Funding:</span><span class="text-brand-charcoal font-bold">Up to 100% On-Road</span></div>
                            <div class="flex justify-between"><span>Tenure:</span><span class="text-brand-charcoal font-bold">1 to 7 Years</span></div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button onclick="selectLoanAndScroll('Car / Vehicle Loan')" class="py-2.5 px-3 rounded-xl border-2 border-brand-charcoal text-brand-charcoal hover:bg-brand-charcoal hover:text-white font-bold text-xs transition">
                            Fill Form
                        </button>
                        <a href="<?= $e($whatsappLink("Hello {$siteName}, I want to apply for a Car / Vehicle Loan.")) ?>" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-brand-whatsapp hover:bg-brand-whatsappDark text-white font-bold text-xs transition flex items-center justify-center space-x-1.5">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Card 6: Mudra / MSME Loan -->
                <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-sm hover:shadow-soft hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-14 h-14 rounded-2xl bg-amber-50 border border-brand-yellow flex items-center justify-center text-brand-charcoal text-2xl">
                                <i class="fa-solid fa-store"></i>
                            </div>
                            <span class="text-xs font-extrabold bg-slate-100 text-brand-charcoal px-3 py-1 rounded-full">Govt. Scheme</span>
                        </div>
                        <h3 class="text-xl font-extrabold text-brand-charcoal mb-2">Mudra / MSME Loan</h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-5">
                            Government-backed Shishu, Kishore, Tarun & CGTMSE loans for shopkeepers, traders, and growing MSMEs.
                        </p>
                        <div class="bg-slate-50 rounded-2xl p-3.5 mb-6 space-y-1.5 text-xs font-semibold text-slate-700 border border-slate-100">
                            <div class="flex justify-between"><span>Amount:</span><span class="text-brand-charcoal font-bold">₹50,000 – ₹1 Crore</span></div>
                            <div class="flex justify-between"><span>Collateral:</span><span class="text-brand-charcoal font-bold">Zero Collateral Options</span></div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button onclick="selectLoanAndScroll('Mudra / MSME Loan')" class="py-2.5 px-3 rounded-xl border-2 border-brand-charcoal text-brand-charcoal hover:bg-brand-charcoal hover:text-white font-bold text-xs transition">
                            Fill Form
                        </button>
                        <a href="<?= $e($whatsappLink("Hello {$siteName}, I want to apply for a Mudra / MSME Loan.")) ?>" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-brand-whatsapp hover:bg-brand-whatsappDark text-white font-bold text-xs transition flex items-center justify-center space-x-1.5">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>

            </div>
            <p class="text-xs text-slate-500 text-center mt-6">
                Rates, loan amounts and tenures shown are indicative examples only. Offers and eligibility depend on the lender’s assessment.
            </p>
        </div>
    </section>

    <!-- 4) INTERACTIVE EMI & LOAN CALCULATOR SECTION (INR ₹) -->
    <section id="emi-calculator" class="py-14 sm:py-16 lg:py-24 bg-white border-t border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                <span class="text-xs font-extrabold uppercase tracking-widest text-brand-charcoal bg-brand-yellow px-3.5 py-1.5 rounded-full">Plan Your Repayment</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-charcoal tracking-tight mt-4">
                    Smart Loan & EMI Calculator
                </h2>
                <p class="text-slate-600 text-base sm:text-lg mt-3">
                    Adjust loan amount, interest rate, and tenure in Indian Rupees (₹) to know your exact monthly EMI before applying.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-10 items-center bg-slate-50 p-4 sm:p-10 rounded-3xl border border-slate-200/90 shadow-soft">
                
                <!-- Left Column: Sliders -->
                <div class="lg:col-span-7 space-y-8">
                    <!-- Loan Amount Slider -->
                    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/70">
                        <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                            <label for="emi-amount" class="text-sm font-bold text-brand-charcoal">Loan Amount (₹)</label>
                            <span id="emi-amount-display" class="text-base sm:text-lg font-extrabold text-brand-charcoal bg-brand-yellow px-3.5 py-1 rounded-xl">₹5,00,000</span>
                        </div>
                        <input type="range" id="emi-amount" min="50000" max="10000000" step="50000" value="500000">
                        <div class="flex justify-between text-xs text-slate-400 font-semibold mt-2">
                            <span>₹50,000</span>
                            <span>₹25 Lakhs</span>
                            <span>₹50 Lakhs</span>
                            <span>₹1 Crore</span>
                        </div>
                    </div>

                    <!-- Interest Rate Slider -->
                    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/70">
                        <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                            <label for="emi-rate" class="text-sm font-bold text-brand-charcoal">Interest Rate (% p.a.)</label>
                            <span id="emi-rate-display" class="text-base sm:text-lg font-extrabold text-white bg-brand-charcoal px-3.5 py-1 rounded-xl">10.5%</span>
                        </div>
                        <input type="range" id="emi-rate" min="8" max="24" step="0.25" value="10.5">
                        <div class="flex justify-between text-xs text-slate-400 font-semibold mt-2">
                            <span>8%</span>
                            <span>12%</span>
                            <span>18%</span>
                            <span>24%</span>
                        </div>
                    </div>

                    <!-- Loan Tenure Slider -->
                    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/70">
                        <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                            <label for="emi-tenure" class="text-sm font-bold text-brand-charcoal">Loan Tenure (Years)</label>
                            <span id="emi-tenure-display" class="text-base sm:text-lg font-extrabold text-white bg-brand-charcoal px-3.5 py-1 rounded-xl">5 Years</span>
                        </div>
                        <input type="range" id="emi-tenure" min="1" max="20" step="1" value="5">
                        <div class="flex justify-between text-xs text-slate-400 font-semibold mt-2">
                            <span>1 Year</span>
                            <span>5 Years</span>
                            <span>10 Years</span>
                            <span>20 Years</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Real-Time EMI Breakdown Card -->
                <div class="lg:col-span-5">
                    <div class="bg-brand-deepDark text-white rounded-3xl p-7 sm:p-8 shadow-2xl border border-slate-800">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-brand-yellow">Estimated Monthly EMI</p>
                        <div class="mt-2 pb-6 border-b border-slate-800">
                            <span id="monthly-emi-result" class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight">₹10,747</span>
                            <span class="text-sm text-slate-400 font-medium">/ month</span>
                        </div>

                        <!-- Visual Breakdown Bar -->
                        <div class="my-6">
                            <div class="flex flex-col sm:flex-row sm:justify-between gap-2 text-xs font-semibold mb-2">
                                <span class="flex items-center text-slate-300">
                                    <span class="w-2.5 h-2.5 rounded-full bg-brand-yellow mr-2"></span> Principal (<span id="principal-pct">78%</span>)
                                </span>
                                <span class="flex items-center text-slate-300">
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-500 mr-2"></span> Interest (<span id="interest-pct">22%</span>)
                                </span>
                            </div>
                            <div class="w-full h-3.5 bg-slate-700 rounded-full overflow-hidden flex">
                                <div id="principal-bar" class="bg-brand-yellow h-full transition-all duration-300" style="width: 78%;"></div>
                                <div id="interest-bar" class="bg-slate-500 h-full transition-all duration-300" style="width: 22%;"></div>
                            </div>
                        </div>

                        <!-- Totals Breakdown -->
                        <div class="space-y-3 text-sm bg-white/5 rounded-2xl p-4 border border-white/10 mb-6">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Principal Amount</span>
                                <span id="summary-principal" class="font-bold text-white">₹5,00,000</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Total Interest Payable</span>
                                <span id="summary-interest" class="font-bold text-amber-300">₹1,44,817</span>
                            </div>
                            <div class="flex justify-between pt-2.5 border-t border-slate-700 text-base">
                                <span class="font-bold text-slate-200">Total Amount Payable</span>
                                <span id="summary-total" class="font-extrabold text-brand-yellow">₹6,44,817</span>
                            </div>
                        </div>

                        <!-- Direct WhatsApp Apply with Calculated Figures -->
                        <button onclick="applyCalculatedLoanWhatsApp()" class="w-full py-4 px-5 rounded-2xl bg-brand-whatsapp hover:bg-brand-whatsappDark text-white font-extrabold text-sm sm:text-base shadow-whatsapp-glow transition flex items-center justify-center space-x-2">
                            <i class="fa-brands fa-whatsapp text-xl"></i>
                            <span>Apply for This Loan on WhatsApp</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 5) SIMPLE 3-STEP LOAN PROCESS & WHY CHOOSE GROW100 -->
    <section id="why-grow100" class="py-14 sm:py-16 lg:py-24 bg-slate-50 border-t border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                <span class="text-xs font-extrabold uppercase tracking-widest text-brand-charcoal bg-brand-yellow px-3.5 py-1.5 rounded-full">Hassle-Free Disbursal</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-charcoal tracking-tight mt-4">
                    Get Your Loan Approved in 3 Simple Steps
                </h2>
                <p class="text-slate-600 text-base sm:text-lg mt-3">
                    No running around bank branches. Our Dwarka-based financial experts handle everything end-to-end.
                </p>
            </div>

            <!-- 3-Step Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-8 mb-10 sm:mb-16">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm relative">
                    <div class="w-12 h-12 rounded-2xl bg-brand-charcoal text-brand-yellow font-extrabold text-xl flex items-center justify-center mb-5 shadow-md">
                        1
                    </div>
                    <h3 class="text-xl font-extrabold text-brand-charcoal mb-2.5">Share Basic Details</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Submit your loan requirement via our WhatsApp form or call us at <strong class="text-brand-charcoal"><?= $e($site['phone']) ?></strong> in under 60 seconds.
                    </p>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm relative">
                    <div class="w-12 h-12 rounded-2xl bg-brand-charcoal text-brand-yellow font-extrabold text-xl flex items-center justify-center mb-5 shadow-md">
                        2
                    </div>
                    <h3 class="text-xl font-extrabold text-brand-charcoal mb-2.5">Quick Verification & Best Offer</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        We match your profile across 50+ Banks & NBFCs to negotiate the lowest interest rate and highest sanction limit.
                    </p>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-brand-yellow shadow-soft relative">
                    <div class="w-12 h-12 rounded-2xl bg-brand-yellow text-brand-charcoal font-extrabold text-xl flex items-center justify-center mb-5 shadow-md">
                        3
                    </div>
                    <h3 class="text-xl font-extrabold text-brand-charcoal mb-2.5">Direct Bank Disbursal</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Complete digital KYC or doorstep document pickup in Delhi NCR, and receive funds directly into your bank account.
                    </p>
                </div>
            </div>

            <!-- Trust Badges Strip -->
            <div class="bg-brand-charcoal text-white rounded-3xl p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-2xl bg-brand-yellow/20 text-brand-yellow flex items-center justify-center text-xl flex-shrink-0">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-base">50+ Banking & NBFC Partners</h4>
                        <p class="text-xs text-slate-300 mt-0.5">HDFC, ICICI, SBI, Axis, Bajaj & more</p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-2xl bg-brand-yellow/20 text-brand-yellow flex items-center justify-center text-xl flex-shrink-0">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-base">100% Digital & Paperless</h4>
                        <p class="text-xs text-slate-300 mt-0.5">Fast KYC & instant eligibility check</p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-2xl bg-brand-yellow/20 text-brand-yellow flex items-center justify-center text-xl flex-shrink-0">
                        <i class="fa-solid fa-handshake-angle"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-base">Doorstep Help in Delhi NCR</h4>
                        <p class="text-xs text-slate-300 mt-0.5">Dedicated advisor from Dwarka Sector 8</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6) LOAN READINESS GUIDE -->
    <section id="loan-guide" aria-labelledby="loan-guide-title" class="py-14 sm:py-16 lg:py-24 bg-white border-t border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center mb-10 sm:mb-14">
                <span class="text-xs font-extrabold uppercase tracking-widest text-brand-charcoal bg-brand-yellow px-3.5 py-1.5 rounded-full">Prepare with confidence</span>
                <h2 id="loan-guide-title" class="text-3xl sm:text-4xl font-extrabold text-brand-charcoal tracking-tight mt-4">
                    Loan Eligibility &amp; Documents: A Practical Checklist
                </h2>
                <p class="text-slate-600 text-base sm:text-lg mt-3">
                    Requirements differ by lender and loan type. Use this general checklist to prepare for a conversation with a bank or NBFC.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
                <article class="bg-slate-50 rounded-3xl p-6 sm:p-7 border border-slate-200/90">
                    <div class="w-12 h-12 rounded-2xl bg-brand-yellow text-brand-charcoal flex items-center justify-center text-xl mb-5" aria-hidden="true">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <h3 class="text-xl font-extrabold text-brand-charcoal mb-3">What lenders may consider</h3>
                    <ul class="space-y-2.5 text-sm text-slate-600 leading-relaxed list-disc pl-5 marker:text-amber-500">
                        <li>Income, employment or business stability</li>
                        <li>Existing EMIs and repayment capacity</li>
                        <li>Credit history and lender-specific criteria</li>
                        <li>Loan purpose, amount and chosen tenure</li>
                    </ul>
                </article>

                <article class="bg-slate-50 rounded-3xl p-6 sm:p-7 border border-slate-200/90">
                    <div class="w-12 h-12 rounded-2xl bg-brand-charcoal text-brand-yellow flex items-center justify-center text-xl mb-5" aria-hidden="true">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <h3 class="text-xl font-extrabold text-brand-charcoal mb-3">Documents often requested</h3>
                    <ul class="space-y-2.5 text-sm text-slate-600 leading-relaxed list-disc pl-5 marker:text-amber-500">
                        <li>PAN and identity/address proof</li>
                        <li>Recent bank statements</li>
                        <li>Salary slips or income proof</li>
                        <li>For business or secured loans: business, property or asset documents as applicable</li>
                    </ul>
                </article>

                <article class="bg-brand-deepDark rounded-3xl p-6 sm:p-7 text-white shadow-soft">
                    <div class="w-12 h-12 rounded-2xl bg-brand-yellow text-brand-charcoal flex items-center justify-center text-xl mb-5" aria-hidden="true">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="text-xl font-extrabold mb-3">Keep your information safe</h3>
                    <p class="text-sm text-slate-300 leading-relaxed mb-5">
                        Start with your loan type, approximate amount and city. Confirm the lender and its official document-submission process before sharing sensitive financial or identity documents.
                    </p>
                    <a href="#apply-now" class="inline-flex items-center gap-2 text-sm font-bold text-brand-yellow hover:text-white transition">
                        Ask <?= $e($siteName) ?> a question <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                    </a>
                </article>
            </div>
            <p class="text-xs text-slate-500 text-center mt-6">
                This checklist is for general guidance only; the lender will confirm the documents and eligibility criteria for your application.
            </p>
        </div>
    </section>

    <!-- 7) FREQUENTLY ASKED QUESTIONS -->
    <section id="loan-faq" aria-labelledby="loan-faq-title" class="py-14 sm:py-16 lg:py-24 bg-slate-50 border-t border-slate-200/70">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 sm:mb-12">
                <span class="text-xs font-extrabold uppercase tracking-widest text-brand-charcoal bg-brand-yellow px-3.5 py-1.5 rounded-full">Clear answers before you apply</span>
                <h2 id="loan-faq-title" class="text-3xl sm:text-4xl font-extrabold text-brand-charcoal tracking-tight mt-4">
                    Frequently Asked Questions About Loans
                </h2>
                <p class="text-slate-600 text-base sm:text-lg mt-3">
                    Understand the process, compare your options and know what to expect.
                </p>
            </div>

            <div class="space-y-3">
                <details class="group bg-white rounded-2xl border border-slate-200 shadow-sm open:border-amber-300">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 sm:p-6 font-bold text-brand-charcoal focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500">
                        Is <?= $e($siteName) ?> a bank or lender?
                        <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-amber-50 text-brand-charcoal transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                    </summary>
                    <p class="px-5 sm:px-6 pb-5 sm:pb-6 text-sm leading-relaxed text-slate-600">
                        <?= $e($siteName) ?> provides loan advisory and facilitation. The bank or NBFC reviews your application, makes the final credit decision and, if approved, disburses the loan.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-slate-200 shadow-sm open:border-amber-300">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 sm:p-6 font-bold text-brand-charcoal focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500">
                        What affects loan eligibility and approval?
                        <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-amber-50 text-brand-charcoal transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                    </summary>
                    <p class="px-5 sm:px-6 pb-5 sm:pb-6 text-sm leading-relaxed text-slate-600">
                        Criteria vary by lender and product. Lenders may review income, work or business history, existing repayments, credit profile, requested amount and supporting documents. Applying does not guarantee approval.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-slate-200 shadow-sm open:border-amber-300">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 sm:p-6 font-bold text-brand-charcoal focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500">
                        Are the interest rates and EMI shown guaranteed?
                        <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-amber-50 text-brand-charcoal transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                    </summary>
                    <p class="px-5 sm:px-6 pb-5 sm:pb-6 text-sm leading-relaxed text-slate-600">
                        No. Rates shown on this page and the EMI calculator are indicative examples. Your final rate, fees, tenure and repayment schedule are set by the lender after reviewing your application.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-slate-200 shadow-sm open:border-amber-300">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 sm:p-6 font-bold text-brand-charcoal focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500">
                        Can I enquire online without visiting an office?
                        <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-amber-50 text-brand-charcoal transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                    </summary>
                    <p class="px-5 sm:px-6 pb-5 sm:pb-6 text-sm leading-relaxed text-slate-600">
                        Yes. You can use the enquiry form to open WhatsApp with your loan enquiry, or call <?= $e($siteName) ?>. Share only the details needed for an initial enquiry; confirm a lender’s official channel before sending documents.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-slate-200 shadow-sm open:border-amber-300">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 sm:p-6 font-bold text-brand-charcoal focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500">
                        What does the EMI calculator include?
                        <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-amber-50 text-brand-charcoal transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                    </summary>
                    <p class="px-5 sm:px-6 pb-5 sm:pb-6 text-sm leading-relaxed text-slate-600">
                        It estimates monthly instalments using the amount, annual interest rate and tenure you select. It does not include lender-specific fees, insurance, rate changes or other charges. Check the lender’s repayment schedule before accepting an offer.
                    </p>
                </details>
            </div>

            <div class="mt-8 text-center">
                <a href="#apply-now" class="inline-flex items-center justify-center rounded-xl bg-brand-charcoal px-6 py-3.5 font-bold text-white hover:bg-brand-deepDark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500 transition">
                    Still have a question? Contact us
                </a>
            </div>
        </div>
    </section>

    <!-- 8) DIRECT-TO-WHATSAPP LOAN APPLICATION / CONTACT FORM SECTION + OFFICE INFO -->
    <section id="apply-now" class="py-14 sm:py-16 lg:py-24 bg-white border-t border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-10 lg:gap-12 items-start">
                
                <!-- Left Column: Office Address, Contact Details & Quick Actions -->
                <div class="lg:col-span-5 space-y-6">
                    <div>
                        <span class="text-xs font-extrabold uppercase tracking-widest text-brand-charcoal bg-brand-yellow px-3.5 py-1.5 rounded-full">Connect With Us</span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-charcoal tracking-tight mt-4">
                            Apply Now — Direct to WhatsApp
                        </h2>
                        <p class="text-slate-600 text-base mt-3 leading-relaxed">
                            Fill out the quick loan inquiry form and your details will be sent directly to our WhatsApp desk for priority callback & sanction support.
                        </p>
                    </div>

                    <!-- Office Contact Details Card -->
                    <div class="bg-slate-50 rounded-3xl p-6 sm:p-7 border border-slate-200/90 space-y-5">
                        <!-- Office Address -->
                        <div class="flex items-start space-x-4">
                            <div class="w-11 h-11 rounded-2xl bg-brand-yellow text-brand-charcoal flex items-center justify-center flex-shrink-0 text-lg shadow-sm">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Office Address</p>
                                <p class="text-base font-extrabold text-brand-charcoal mt-0.5"><?= $e($addressDisplay) ?></p>
                                <p class="text-xs text-slate-500 mt-0.5">Walk-in consultations welcome</p>
                            </div>
                        </div>

                        <!-- Phone / WhatsApp -->
                        <div class="flex items-start space-x-4">
                            <div class="w-11 h-11 rounded-2xl bg-brand-charcoal text-brand-yellow flex items-center justify-center flex-shrink-0 text-lg shadow-sm">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Call / WhatsApp Helpline</p>
                                <a href="<?= $e($phoneLink) ?>" class="text-base font-extrabold text-brand-charcoal hover:text-amber-600 transition block mt-0.5">
                                    <?= $e($site['phone']) ?>
                                </a>
                                <p class="text-xs text-emerald-600 font-semibold mt-0.5">Available for instant WhatsApp chat</p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start space-x-4">
                            <div class="w-11 h-11 rounded-2xl bg-brand-charcoal text-brand-yellow flex items-center justify-center flex-shrink-0 text-lg shadow-sm">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Email Support</p>
                                <a href="<?= $e($emailLink) ?>" class="text-base font-extrabold text-brand-charcoal hover:text-amber-600 transition block mt-0.5">
                                    <?= $e($site['email']) ?>
                                </a>
                                <p class="text-xs text-slate-500 mt-0.5">Send documents or loan queries anytime</p>
                            </div>
                        </div>

                        <!-- Working Hours -->
                        <div class="flex items-start space-x-4">
                            <div class="w-11 h-11 rounded-2xl bg-slate-200 text-brand-charcoal flex items-center justify-center flex-shrink-0 text-lg">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Working Hours</p>
                                <p class="text-sm font-bold text-brand-charcoal mt-0.5">Mon – Sat: 10:00 AM – 7:00 PM</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Direct Call & WhatsApp Buttons -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <a href="<?= $e($phoneLink) ?>" class="py-3.5 px-5 rounded-2xl bg-brand-charcoal hover:bg-brand-deepDark text-white font-bold text-sm text-center transition flex items-center justify-center space-x-2 shadow-md">
                            <i class="fa-solid fa-phone text-brand-yellow"></i>
                            <span>Call <?= $e($site['phone']) ?></span>
                        </a>
                        <a href="<?= $e($whatsappLink("Hello {$siteName}, I want to discuss a loan requirement.")) ?>" target="_blank" rel="noopener noreferrer" class="py-3.5 px-5 rounded-2xl bg-brand-whatsapp hover:bg-brand-whatsappDark text-white font-bold text-sm text-center transition flex items-center justify-center space-x-2 shadow-md">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                            <span>Direct WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Interactive Direct-to-WhatsApp Loan Inquiry Form -->
                <div class="lg:col-span-7">
                    <div class="bg-white rounded-3xl p-6 sm:p-10 border-2 border-slate-200 shadow-soft">
                        <div class="flex items-center justify-between pb-5 mb-6 border-b border-slate-100">
                            <div>
                                <h3 class="text-xl sm:text-2xl font-extrabold text-brand-charcoal">Instant Loan Application Form</h3>
                                <p class="text-xs sm:text-sm text-slate-500 mt-1">Submits your formatted request straight to <?= $e($siteName) ?> WhatsApp (<?= $e($site['phone']) ?>)</p>
                            </div>
                            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-brand-whatsapp flex items-center justify-center text-2xl flex-shrink-0">
                                <i class="fa-brands fa-whatsapp"></i>
                            </div>
                        </div>

                        <!-- Confirmation & Fallback Banner (Shown upon submission) -->
                        <div id="whatsapp-confirmation-banner" class="hidden mb-6 bg-emerald-50 border-2 border-emerald-500/40 rounded-2xl p-4 sm:p-5">
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 rounded-full bg-brand-whatsapp text-white flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-sm font-extrabold text-brand-charcoal">Application Prepared & Opening WhatsApp!</h4>
                                    <p class="text-xs text-slate-600 mt-1">
                                        If WhatsApp did not open automatically due to browser popup settings, click the button below to send your application directly:
                                    </p>
                                    <a id="fallback-whatsapp-link" href="<?= $e($whatsappLink('Hello ' . $siteName)) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center space-x-2 mt-3 px-4 py-2 rounded-xl bg-brand-whatsapp hover:bg-brand-whatsappDark text-white font-bold text-xs shadow-sm transition">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>Open WhatsApp & Send Now</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <form id="loan-whatsapp-form" onsubmit="submitLoanToWhatsApp(event)" class="space-y-5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <!-- Full Name -->
                                <div>
                                    <label for="applicant-name" class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">
                                        Full Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="applicant-name" required placeholder="e.g. Rahul Sharma" class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-300 text-brand-charcoal text-sm font-medium focus:bg-white focus:outline-none focus:border-brand-charcoal focus:ring-2 focus:ring-brand-yellow/50 transition">
                                </div>

                                <!-- Mobile Number -->
                                <div>
                                    <label for="applicant-phone" class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">
                                        Mobile Number <span class="text-red-500">*</span>
                                    </label>
                                    <input type="tel" id="applicant-phone" required pattern="[0-9+\s\-]{10,15}" placeholder="e.g. 9876543210" class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-300 text-brand-charcoal text-sm font-medium focus:bg-white focus:outline-none focus:border-brand-charcoal focus:ring-2 focus:ring-brand-yellow/50 transition">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <!-- Loan Type Dropdown -->
                                <div>
                                    <label for="applicant-loan-type" class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">
                                        Loan Type <span class="text-red-500">*</span>
                                    </label>
                                    <select id="applicant-loan-type" required class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-300 text-brand-charcoal text-sm font-semibold focus:bg-white focus:outline-none focus:border-brand-charcoal focus:ring-2 focus:ring-brand-yellow/50 transition">
                                        <option value="Personal Loan">Personal Loan</option>
                                        <option value="Business Loan">Business Loan</option>
                                        <option value="Home Loan">Home Loan</option>
                                        <option value="Loan Against Property">Loan Against Property (LAP)</option>
                                        <option value="Car / Vehicle Loan">Car / Vehicle Loan</option>
                                        <option value="Mudra / MSME Loan">Mudra / MSME Loan</option>
                                    </select>
                                </div>

                                <!-- Required Loan Amount -->
                                <div>
                                    <label for="applicant-amount" class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">
                                        Required Loan Amount (₹) <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="applicant-amount" required placeholder="e.g. ₹5,00,000" class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-300 text-brand-charcoal text-sm font-medium focus:bg-white focus:outline-none focus:border-brand-charcoal focus:ring-2 focus:ring-brand-yellow/50 transition">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <!-- City / Location -->
                                <div>
                                    <label for="applicant-city" class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">
                                        City / Location
                                    </label>
                                    <input type="text" id="applicant-city" placeholder="Dwarka, New Delhi" value="Dwarka, New Delhi" class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-300 text-brand-charcoal text-sm font-medium focus:bg-white focus:outline-none focus:border-brand-charcoal focus:ring-2 focus:ring-brand-yellow/50 transition">
                                </div>

                                <!-- Employment Type -->
                                <div>
                                    <label for="applicant-employment" class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">
                                        Employment / Income Type
                                    </label>
                                    <select id="applicant-employment" class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-300 text-brand-charcoal text-sm font-semibold focus:bg-white focus:outline-none focus:border-brand-charcoal focus:ring-2 focus:ring-brand-yellow/50 transition">
                                        <option value="Salaried">Salaried Professional</option>
                                        <option value="Self-Employed / Business">Self-Employed / Business Owner</option>
                                        <option value="Self-Employed Professional">Self-Employed Professional (Doctor/CA/etc.)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Optional Notes -->
                            <div>
                                <label for="applicant-notes" class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">
                                    Additional Note (Optional)
                                </label>
                                <textarea id="applicant-notes" rows="2" placeholder="Any preferred bank, tenure, or specific requirement..." class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-300 text-brand-charcoal text-sm font-medium focus:bg-white focus:outline-none focus:border-brand-charcoal focus:ring-2 focus:ring-brand-yellow/50 transition"></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="w-full py-4 px-6 rounded-2xl bg-brand-whatsapp hover:bg-brand-whatsappDark text-white font-extrabold text-base shadow-whatsapp-glow hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center space-x-2.5">
                                <i class="fa-brands fa-whatsapp text-2xl"></i>
                                <span>Submit & Send Directly on WhatsApp</span>
                            </button>

                            <p class="text-[11px] text-center text-slate-400">
                                <i class="fa-solid fa-lock mr-1"></i> Your details are 100% secure and go directly to <?= $e($siteName) ?> (<?= $e($site['phone']) ?>).
                            </p>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>
    </main>

<?php include __DIR__ . '/common/footer.php'; ?>

