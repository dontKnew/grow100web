<?php
require __DIR__ . '/functions/helper.php';

$pageTitle = 'About ' . $siteName . ' | Loan Advisory in Delhi NCR';
$pageDescription = 'Learn about ' . $siteName . ', a loan advisory service helping people explore personal, business, home and MSME loan options in Delhi NCR.';

include __DIR__ . '/common/header.php';
?>
<main id="main-content">
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-extrabold uppercase tracking-widest text-amber-600">About us</p>
            <h1 class="mt-3 text-4xl font-extrabold tracking-tight text-brand-charcoal sm:text-5xl">
                Clear guidance for your loan journey
            </h1>
            <p class="mt-6 max-w-3xl text-lg leading-relaxed text-slate-600">
                <?= $e($siteName) ?> helps individuals and businesses understand loan options and prepare for conversations with banks and NBFCs. We provide guidance; the lender reviews each application and makes the final decision.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="<?= $e($outputUrl('index.html#apply-now')) ?>" class="rounded-xl bg-brand-charcoal px-6 py-3 text-center font-bold text-white transition hover:bg-brand-deepDark">
                    Discuss your requirements
                </a>
                <a href="<?= $e($phoneLink) ?>" class="rounded-xl border-2 border-brand-charcoal px-6 py-3 text-center font-bold text-brand-charcoal transition hover:bg-slate-50">
                    Call <?= $e($site['phone']) ?>
                </a>
            </div>
        </div>
    </section>

    <section class="border-t border-slate-200 bg-slate-50 py-14 sm:py-16">
        <div class="mx-auto grid max-w-5xl gap-6 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-extrabold text-brand-charcoal">Explore options</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    Review personal, business, home, property and MSME loan options based on your requirements.
                </p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-extrabold text-brand-charcoal">Understand the process</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    Get help understanding common lender requirements, documents and application steps.
                </p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-extrabold text-brand-charcoal">Stay informed</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    Rates, fees, eligibility and approval depend on the lender and your application. Confirm final terms directly with the lender.
                </p>
            </article>
        </div>
    </section>

    <section class="bg-white py-14 sm:py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold tracking-tight text-brand-charcoal">How we can help</h2>
            <ol class="mt-8 grid gap-6 md:grid-cols-3">
                <li class="rounded-2xl bg-slate-50 p-6">
                    <span class="text-sm font-extrabold text-amber-600">01</span>
                    <h3 class="mt-2 font-bold text-brand-charcoal">Share your requirement</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Tell us the loan type, approximate amount and location.</p>
                </li>
                <li class="rounded-2xl bg-slate-50 p-6">
                    <span class="text-sm font-extrabold text-amber-600">02</span>
                    <h3 class="mt-2 font-bold text-brand-charcoal">Review possible options</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Discuss lender requirements and the next steps for your enquiry.</p>
                </li>
                <li class="rounded-2xl bg-slate-50 p-6">
                    <span class="text-sm font-extrabold text-amber-600">03</span>
                    <h3 class="mt-2 font-bold text-brand-charcoal">Apply with the lender</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">The lender verifies your application and determines its terms and outcome.</p>
                </li>
            </ol>
            <p class="mt-6 text-xs leading-relaxed text-slate-500">
                For your safety, share identity or financial documents only through a lender's verified submission channel.
            </p>
        </div>
    </section>
</main>
<?php include __DIR__ . '/common/footer.php'; ?>
