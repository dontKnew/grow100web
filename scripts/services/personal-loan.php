<?php
require dirname(__DIR__) . '/functions/helper.php';

$pageLocationName = $location['name'] ?? $site['service_area'];
$locationType = $location['type'] ?? null;

if ($locationType === 'city' && !empty($location['state']['name'])) {
    $pageLocationName .= ', ' . $location['state']['name'];
} elseif ($locationType === 'state' && !empty($location['country']['name'])) {
    $pageLocationName .= ', ' . $location['country']['name'];
}

$pageTitle = 'Personal Loan in ' . $pageLocationName . ' | ' . $siteName;
$pageDescription = 'Understand personal loan eligibility, documents, EMIs and repayment costs in ' . $pageLocationName . '. Compare lender terms; rates and approval depend on the lender.';
$pageCanonicalUrl = $outputUrl(
    $location['path'] ?? (pathinfo(__FILE__, PATHINFO_FILENAME) . '.html')
);

$pageFaqs = [
    [
        'question' => 'What affects personal loan eligibility in ' . $pageLocationName . '?',
        'answer' => 'Lenders may assess age, residence, income, employment or business profile, existing obligations and credit history. Requirements vary by lender, and meeting common criteria does not guarantee approval.',
    ],
    [
        'question' => 'Which documents might a lender ask me to provide?',
        'answer' => 'Depending on the lender and your profile, you may be asked for identity and address proof, income records, bank statements, and employment or business information. Confirm the current list directly with the lender.',
    ],
    [
        'question' => 'How should I compare personal loan offers?',
        'answer' => 'Compare the interest rate, processing and other fees, repayment term, total amount payable, late-payment charges and any prepayment conditions. Review the lender’s Key Facts Statement and loan agreement before accepting an offer.',
    ],
    [
        'question' => 'Does an enquiry guarantee approval or a specific rate?',
        'answer' => 'No. An enquiry or guidance conversation does not guarantee approval, a loan amount or an interest rate. The lender assesses each application and decides the final terms.',
    ],
];

$pageTopicLinks = [
    ['label' => 'Personal loan eligibility', 'href' => '#eligibility'],
    ['label' => 'Documents checklist', 'href' => '#documents'],
    ['label' => 'EMI and repayment costs', 'href' => '#compare-costs'],
    ['label' => 'Loan terms explained', 'href' => '#loan-terms'],
    ['label' => 'Personal loan FAQs', 'href' => '#faq'],
    ['label' => 'EMI calculator', 'href' => $outputUrl('index.html#emi-calculator')],
    ['label' => 'Loan guide', 'href' => $outputUrl('index.html#loan-guide')],
];

$pageBreadcrumbs = [
    ['name' => 'Home', 'url' => $outputUrl('index.html')],
    [
        'name' => 'Personal Loan',
        'url' => $location === null ? $pageCanonicalUrl : $outputUrl('personal_loan.html'),
    ],
];

if ($locationType === 'country') {
    $pageBreadcrumbs[] = ['name' => $location['name'], 'url' => $pageCanonicalUrl];
} elseif ($locationType === 'state') {
    $pageBreadcrumbs[] = [
        'name' => $location['country']['name'],
        'url' => $outputUrl($location['country']['path']),
    ];
    $pageBreadcrumbs[] = ['name' => $location['name'], 'url' => $pageCanonicalUrl];
} elseif ($locationType === 'city') {
    $pageBreadcrumbs[] = [
        'name' => $location['country']['name'],
        'url' => $outputUrl($location['country']['path']),
    ];
    $pageBreadcrumbs[] = [
        'name' => $location['state']['name'],
        'url' => $outputUrl($location['state']['path']),
    ];
    $pageBreadcrumbs[] = ['name' => $location['name'], 'url' => $pageCanonicalUrl];
}

include dirname(__DIR__) . '/common/header.php';
?>
<script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => array_map(
            static fn(array $crumb, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'],
            ],
            $pageBreadcrumbs,
            array_keys($pageBreadcrumbs)
        ),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
</script>
<script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(
            static fn(array $faq): array => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ],
            $pageFaqs
        ),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
</script>

<main id="main-content">
    <section class="relative overflow-hidden bg-brand-deepDark py-14 text-white sm:py-20">
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-brand-yellow/10 blur-3xl" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex flex-wrap items-center gap-2 text-sm text-slate-300">
                    <?php foreach ($pageBreadcrumbs as $index => $crumb): ?>
                        <?php if ($index > 0): ?><li aria-hidden="true" class="text-slate-500">/</li><?php endif; ?>
                        <li>
                            <?php if ($index === array_key_last($pageBreadcrumbs)): ?>
                                <span aria-current="page" class="font-semibold text-brand-yellow"><?= $e($crumb['name']) ?></span>
                            <?php else: ?>
                                <a href="<?= $e($crumb['url']) ?>" class="transition hover:text-white"><?= $e($crumb['name']) ?></a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </nav>

            <div class="grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <p class="inline-flex rounded-full border border-brand-yellow/40 bg-white/5 px-4 py-2 text-xs font-extrabold uppercase tracking-wider text-brand-yellow">
                        Personal loan guide · <?= $e($pageLocationName) ?>
                    </p>
                    <h1 class="mt-6 max-w-3xl text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-6xl">
                        Make sense of personal loan options in <span class="text-brand-yellow"><?= $e($pageLocationName) ?></span>
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-relaxed text-slate-300">
                        Learn what lenders may consider, which documents they can request, and how to compare the full cost of borrowing. <?= $e($siteName) ?> offers general guidance; the lender reviews your application and sets the terms.
                    </p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="<?= $e($whatsappLink("Hello {$siteName}, I would like general personal loan guidance in {$pageLocationName}.")) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center rounded-xl bg-brand-whatsapp px-6 py-3.5 font-bold text-white transition hover:bg-brand-whatsappDark">
                            Ask a question on WhatsApp
                        </a>
                        <a href="<?= $e($outputUrl('index.html#apply-now')) ?>" class="inline-flex items-center justify-center rounded-xl border border-white/30 px-6 py-3.5 font-bold text-white transition hover:bg-white/10">
                            Send an enquiry
                        </a>
                    </div>
                    <p class="mt-5 max-w-2xl text-xs leading-relaxed text-slate-400">
                        Enquiry is not a loan application or approval. Rates, fees, eligibility and availability depend on the lender and your circumstances.
                    </p>
                </div>

                <aside class="rounded-3xl border border-white/10 bg-white p-6 text-brand-charcoal shadow-2xl sm:p-8 lg:col-span-5" aria-labelledby="compare-checks-title">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-amber-700">A borrower’s checklist</p>
                    <h2 id="compare-checks-title" class="mt-3 text-2xl font-extrabold tracking-tight">Look beyond the EMI</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">A manageable monthly payment matters, but it does not show the full cost of a loan.</p>
                    <ul class="mt-6 space-y-4">
                        <li class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-extrabold text-amber-800">01</span>
                            <span class="pt-1 text-sm font-semibold">Compare the total repayment and all charges.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-extrabold text-amber-800">02</span>
                            <span class="pt-1 text-sm font-semibold">Check that the EMI fits your monthly budget.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-extrabold text-amber-800">03</span>
                            <span class="pt-1 text-sm font-semibold">Read the Key Facts Statement and agreement.</span>
                        </li>
                    </ul>
                    <a href="#compare-costs" class="mt-7 inline-flex font-bold text-amber-800 underline decoration-amber-400 underline-offset-4">See how to compare offers</a>
                </aside>
            </div>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white py-6" aria-labelledby="topic-links-title">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 id="topic-links-title" class="text-xs font-extrabold uppercase tracking-widest text-slate-500">Explore personal loan topics</h2>
            <nav aria-label="Personal loan topics" class="mt-3 flex flex-wrap gap-2">
                <?php foreach ($pageTopicLinks as $topic): ?>
                    <a href="<?= $e($topic['href']) ?>" class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:border-amber-400 hover:bg-amber-50 hover:text-brand-charcoal">
                        <?= $e($topic['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </section>

    <?php if ($location !== null): ?>
        <?php
        $locationIntro = match ($locationType) {
            'country' => 'Use this India guide to review the questions to ask a lender, then browse the state guides listed below. Availability and eligibility rules can differ between lenders.',
            'state' => 'This guide is organised for ' . $location['name'] . '. Browse the city guides listed below and confirm directly with a lender whether it serves your address.',
            'city' => 'This guide is for people researching personal loans in ' . $pageLocationName . '. Confirm that a lender serves your address and check its current eligibility and document requirements.',
        };
        $relatedHeading = match ($locationType) {
            'country' => 'Browse state and territory guides',
            'state' => 'Browse city guides in ' . $location['name'],
            'city' => 'Explore other city guides in ' . $location['state']['name'],
        };
        ?>
        <section class="border-b border-slate-200 bg-amber-50/70 py-10 sm:py-12" aria-labelledby="location-guide-title">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
                    <div class="lg:col-span-5">
                        <p class="text-xs font-extrabold uppercase tracking-widest text-amber-800">Location guide</p>
                        <h2 id="location-guide-title" class="mt-2 text-2xl font-extrabold tracking-tight text-brand-charcoal">Personal loan information for <?= $e($pageLocationName) ?></h2>
                        <p class="mt-3 leading-relaxed text-slate-700"><?= $e($locationIntro) ?></p>
                    </div>
                    <div class="lg:col-span-7">
                        <?php if (!empty($location['related'])): ?>
                            <details class="group rounded-2xl border border-amber-200 bg-white p-5 shadow-sm"<?= $locationType === 'state' ? ' open' : '' ?>>
                                <summary class="cursor-pointer list-none font-bold text-brand-charcoal marker:hidden">
                                    <span class="flex items-center justify-between gap-4">
                                        <?= $e($relatedHeading) ?>
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-amber-900"><?= count($location['related']) ?> guides</span>
                                    </span>
                                </summary>
                                <ul class="mt-4 flex flex-wrap gap-2">
                                    <?php foreach ($location['related'] as $relatedLocation): ?>
                                        <li>
                                            <a href="<?= $e($outputUrl($relatedLocation['path'])) ?>" class="inline-flex rounded-full border border-slate-200 px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:border-amber-400 hover:bg-amber-50 hover:text-brand-charcoal">
                                                <?= $e($relatedLocation['name']) ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </details>
                        <?php elseif ($locationType === 'city'): ?>
                            <p class="rounded-2xl border border-amber-200 bg-white p-5 text-sm leading-relaxed text-slate-700">
                                For other cities, return to the <a class="font-bold text-amber-800 underline underline-offset-4" href="<?= $e($outputUrl($location['state']['path'])) ?>"><?= $e($location['state']['name']) ?> guide</a>.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section id="eligibility" class="bg-white py-14 sm:py-16">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-widest text-amber-700">Before you apply</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-brand-charcoal">What lenders may consider</h2>
                <p class="mt-4 leading-relaxed text-slate-600">Each bank or NBFC sets its own personal loan eligibility criteria. Common assessment factors may include:</p>
                <ul class="mt-6 space-y-4">
                    <?php foreach ([
                        ['Income and work profile', 'Salary or business income, work history and income stability.'],
                        ['Existing commitments', 'Current EMIs, credit-card dues and your capacity for another repayment.'],
                        ['Credit history', 'Your repayment history and the lender’s credit assessment.'],
                        ['Identity and residence', 'Age, KYC details and the lender’s service-area rules.'],
                    ] as [$title, $description]): ?>
                        <li class="flex gap-3">
                            <span aria-hidden="true" class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-100 text-xs font-extrabold text-amber-800">✓</span>
                            <div>
                                <h3 class="font-bold text-brand-charcoal"><?= $e($title) ?></h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600"><?= $e($description) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="mt-6 rounded-xl border-l-4 border-amber-400 bg-amber-50 p-4 text-sm leading-relaxed text-slate-700">
                    These are general considerations, not a promise of eligibility. Verify the current criteria with the lender before applying.
                </p>
            </div>

            <div id="documents" class="rounded-3xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
                <p class="text-xs font-extrabold uppercase tracking-widest text-amber-700">Prepare to apply</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-brand-charcoal">Documents a lender may request</h2>
                <p class="mt-4 leading-relaxed text-slate-600">The exact list depends on the lender, employment type and application. It may ask for:</p>
                <ul class="mt-6 divide-y divide-slate-200">
                    <li class="py-4"><strong class="text-brand-charcoal">KYC:</strong> identity and address documents accepted by the lender.</li>
                    <li class="py-4"><strong class="text-brand-charcoal">Income proof:</strong> salary slips or business income records, as applicable.</li>
                    <li class="py-4"><strong class="text-brand-charcoal">Bank records:</strong> recent statements or other requested financial details.</li>
                    <li class="py-4"><strong class="text-brand-charcoal">Work details:</strong> employment or business information for assessment.</li>
                </ul>
                <p class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs leading-relaxed text-slate-700">
                    Protect your personal information. Submit documents only through a lender’s verified, secure channel.
                </p>
            </div>
        </div>
    </section>

    <section id="compare-costs" class="border-y border-slate-200 bg-slate-50 py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <p class="text-xs font-extrabold uppercase tracking-widest text-amber-700">Compare the full cost</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-brand-charcoal">Questions to ask before choosing a loan</h2>
                <p class="mt-4 leading-relaxed text-slate-600">A lower EMI can come with a longer repayment period. Compare the written offer and total amount payable, not just a headline rate.</p>
            </div>
            <div class="mt-8 grid gap-5 md:grid-cols-3">
                <?php foreach ([
                    ['Interest and fees', 'Ask how the rate is calculated and check processing, documentation and other applicable charges.'],
                    ['Tenure and total payable', 'Compare the EMI, number of instalments and total repayment over the full term.'],
                    ['Late and early repayment', 'Read late-payment charges and any conditions or charges for part-payment or foreclosure.'],
                ] as [$title, $description]): ?>
                    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-lg font-extrabold text-amber-800" aria-hidden="true">₹</span>
                        <h3 class="mt-4 text-lg font-extrabold text-brand-charcoal"><?= $e($title) ?></h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= $e($description) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="mt-5 text-xs leading-relaxed text-slate-500">Review the lender’s Key Facts Statement, sanction letter and loan agreement. If any cost is unclear, ask the lender to explain it before you accept.</p>
        </div>
    </section>

    <section id="loan-terms" class="bg-white py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <p class="text-xs font-extrabold uppercase tracking-widest text-amber-700">A quick glossary</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-brand-charcoal">Personal loan terms, in plain language</h2>
                <p class="mt-4 leading-relaxed text-slate-600">Understanding common loan terms makes it easier to compare written offers and ask a lender informed questions.</p>
            </div>
            <dl class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <?php foreach ([
                    ['Principal', 'The amount borrowed, before interest and applicable fees.'],
                    ['Interest rate', 'The lender’s stated cost for borrowing. Check how it is calculated and whether it is fixed or variable.'],
                    ['EMI', 'A scheduled instalment towards repayment. Review the amount and number of instalments together.'],
                    ['Loan tenure', 'The repayment period. A longer tenure may reduce the EMI but can increase total interest paid.'],
                ] as [$term, $definition]): ?>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <dt class="font-extrabold text-brand-charcoal"><?= $e($term) ?></dt>
                        <dd class="mt-2 text-sm leading-relaxed text-slate-600"><?= $e($definition) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
            <p class="mt-5 text-xs leading-relaxed text-slate-500">A quoted interest rate does not include every possible charge. Refer to the lender’s written offer for the applicable terms and fees.</p>
        </div>
    </section>

    <section class="border-y border-slate-200 bg-amber-50/60 py-12 sm:py-14" aria-labelledby="related-guides-title">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <p class="text-xs font-extrabold uppercase tracking-widest text-amber-800">More from <?= $e($siteName) ?></p>
                <h2 id="related-guides-title" class="mt-2 text-2xl font-extrabold tracking-tight text-brand-charcoal sm:text-3xl">Continue with a useful next step</h2>
            </div>
            <div class="mt-6 grid gap-4 md:grid-cols-3">
                <a href="<?= $e($outputUrl('index.html#emi-calculator')) ?>" class="group rounded-2xl border border-amber-200 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                    <h3 class="font-extrabold text-brand-charcoal group-hover:text-amber-800">Estimate an EMI</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Use the homepage calculator to explore an estimated monthly repayment.</p>
                    <span class="mt-4 inline-flex font-bold text-amber-800">Open EMI calculator →</span>
                </a>
                <a href="<?= $e($outputUrl('index.html#loan-guide')) ?>" class="group rounded-2xl border border-amber-200 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                    <h3 class="font-extrabold text-brand-charcoal group-hover:text-amber-800">Read the loan guide</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Review general borrowing guidance and questions to consider before applying.</p>
                    <span class="mt-4 inline-flex font-bold text-amber-800">Explore loan basics →</span>
                </a>
                <a href="<?= $e($outputUrl('index.html?loan=' . rawurlencode('Personal Loan') . '#apply-now')) ?>" class="group rounded-2xl border border-amber-200 bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                    <h3 class="font-extrabold text-brand-charcoal group-hover:text-amber-800">Send an enquiry</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Share a question with <?= $e($siteName) ?>. An enquiry does not guarantee lender approval.</p>
                    <span class="mt-4 inline-flex font-bold text-amber-800">Go to enquiry form →</span>
                </a>
            </div>
        </div>
    </section>

    <section class="bg-white py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <p class="text-xs font-extrabold uppercase tracking-widest text-amber-700">A considered process</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-brand-charcoal">From enquiry to an informed decision</h2>
            </div>
            <ol class="mt-8 grid gap-5 md:grid-cols-3">
                <?php foreach ([
                    ['01', 'Set a realistic budget', 'Estimate the amount you need and the monthly repayment you can manage alongside existing commitments.'],
                    ['02', 'Compare written offers', 'Check eligibility, rate, fees, repayment period and total payable across lender offers.'],
                    ['03', 'Read before signing', 'Review the Key Facts Statement and agreement. Proceed only when the terms are clear and suitable for you.'],
                ] as [$number, $title, $description]): ?>
                    <li class="rounded-2xl border border-slate-200 p-6">
                        <span class="text-sm font-extrabold tracking-widest text-amber-700">STEP <?= $e($number) ?></span>
                        <h3 class="mt-3 text-lg font-extrabold text-brand-charcoal"><?= $e($title) ?></h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= $e($description) ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <section id="faq" class="border-t border-slate-200 bg-slate-50 py-14 sm:py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-extrabold uppercase tracking-widest text-amber-700">Clear answers</p>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-brand-charcoal">Personal loan FAQs</h2>
            <div class="mt-6 divide-y divide-slate-200">
                <?php foreach ($pageFaqs as $faq): ?>
                    <details class="group py-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-5 font-bold text-brand-charcoal">
                            <?= $e($faq['question']) ?>
                            <span aria-hidden="true" class="text-xl text-amber-700 transition group-open:rotate-45">+</span>
                        </summary>
                        <p class="mt-3 max-w-3xl text-sm leading-relaxed text-slate-600"><?= $e($faq['answer']) ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="contact" class="bg-brand-deepDark py-12 text-white sm:py-16">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-extrabold uppercase tracking-widest text-brand-yellow">Need general guidance?</p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Ask a question before you apply</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-300">Talk to <?= $e($siteName) ?> about your enquiry. Only the lender can assess your application and make a loan offer.</p>
            </div>
            <div class="flex shrink-0 flex-col gap-3 sm:flex-row">
                <a href="<?= $e($whatsappLink("Hello {$siteName}, I have a question about personal loan guidance in {$pageLocationName}.")) ?>" target="_blank" rel="noopener noreferrer" class="rounded-xl bg-brand-whatsapp px-5 py-3 text-center font-bold text-white transition hover:bg-brand-whatsappDark">WhatsApp us</a>
                <a href="<?= $e($phoneLink) ?>" class="rounded-xl bg-brand-yellow px-5 py-3 text-center font-bold text-brand-charcoal transition hover:bg-brand-yellowHover">Call <?= $e($site['phone']) ?></a>
            </div>
        </div>
    </section>
</main>
<?php include dirname(__DIR__) . '/common/footer.php'; ?>
