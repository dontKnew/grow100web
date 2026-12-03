// 3. Hero Quick Loan Selector -> Direct WhatsApp
function quickHeroWhatsApp() {
    const selectedLoan = document.getElementById('hero-quick-loan').value;
    const msg = `Hello ${window.siteConfig.siteName},\nI want to check eligibility for a *${selectedLoan}*.\nPlease share the required documents and interest rates.`;
    const waUrl = `https://wa.me/${window.siteConfig.whatsappNumber}?text=${encodeURIComponent(msg)}`;
    window.open(waUrl, '_blank', 'noopener,noreferrer');
}

// 4. Pre-fill Loan Type in Form & Smooth Scroll
function selectLoanAndScroll(loanType) {
    const loanSelect = document.getElementById('applicant-loan-type');
    if (loanSelect) {
        loanSelect.value = loanType;
    }
    const applySection = document.getElementById('apply-now');
    if (applySection) {
        applySection.scrollIntoView({ behavior: 'smooth' });
        showToast('Loan Selected', `${loanType} selected in the application form below.`);
    }
}

const requestedLoan = new URLSearchParams(window.location.search).get('loan');
const loanTypeSelect = document.getElementById('applicant-loan-type');
if (requestedLoan && Array.from(loanTypeSelect.options).some(option => option.value === requestedLoan)) {
    loanTypeSelect.value = requestedLoan;
}

// 5. Indian Rupee (INR) Formatter
function formatINR(num) {
    return '₹' + Math.round(num).toLocaleString('en-IN');
}

// 6. Real-Time EMI Calculator Logic
const emiAmountSlider = document.getElementById('emi-amount');
const emiRateSlider = document.getElementById('emi-rate');
const emiTenureSlider = document.getElementById('emi-tenure');

function calculateEMI() {
    const principal = parseFloat(emiAmountSlider.value);
    const annualRate = parseFloat(emiRateSlider.value);
    const years = parseInt(emiTenureSlider.value, 10);

    // Update slider labels
    document.getElementById('emi-amount-display').textContent = formatINR(principal);
    document.getElementById('emi-rate-display').textContent = `${annualRate}%`;
    document.getElementById('emi-tenure-display').textContent = `${years} ${years === 1 ? 'Year' : 'Years'}`;

    // Standard Reducing Balance EMI Formula: P * r * (1+r)^n / ((1+r)^n - 1)
    const monthlyRate = annualRate / 12 / 100;
    const months = years * 12;

    let emi = 0;
    if (monthlyRate === 0) {
        emi = principal / months;
    } else {
        const factor = Math.pow(1 + monthlyRate, months);
        emi = (principal * monthlyRate * factor) / (factor - 1);
    }

    const totalPayable = emi * months;
    const totalInterest = totalPayable - principal;

    const principalPct = Math.round((principal / totalPayable) * 100);
    const interestPct = 100 - principalPct;

    // Update DOM outputs
    document.getElementById('monthly-emi-result').textContent = formatINR(emi);
    document.getElementById('summary-principal').textContent = formatINR(principal);
    document.getElementById('summary-interest').textContent = formatINR(totalInterest);
    document.getElementById('summary-total').textContent = formatINR(totalPayable);

    document.getElementById('principal-pct').textContent = `${principalPct}%`;
    document.getElementById('interest-pct').textContent = `${interestPct}%`;
    document.getElementById('principal-bar').style.width = `${principalPct}%`;
    document.getElementById('interest-bar').style.width = `${interestPct}%`;
}

emiAmountSlider.addEventListener('input', calculateEMI);
emiRateSlider.addEventListener('input', calculateEMI);
emiTenureSlider.addEventListener('input', calculateEMI);
calculateEMI(); // Run initial calculation

// 7. Apply for Calculated Loan via WhatsApp
function applyCalculatedLoanWhatsApp() {
    const amount = document.getElementById('emi-amount-display').textContent;
    const rate = document.getElementById('emi-rate-display').textContent;
    const tenure = document.getElementById('emi-tenure-display').textContent;
    const emi = document.getElementById('monthly-emi-result').textContent;

    const msg = `Hello ${window.siteConfig.siteName},\nI calculated a loan on your website and would like to apply:\n\n• *Loan Amount:* ${amount}\n• *Tenure:* ${tenure}\n• *Est. Interest Rate:* ${rate} p.a.\n• *Est. Monthly EMI:* ${emi}/month\n\nPlease contact me for further process.`;
    const waUrl = `https://wa.me/${window.siteConfig.whatsappNumber}?text=${encodeURIComponent(msg)}`;
    window.open(waUrl, '_blank', 'noopener,noreferrer');
}

// 8. Direct-to-WhatsApp Loan Application Form Submission
function submitLoanToWhatsApp(event) {
    event.preventDefault();

    const name = document.getElementById('applicant-name').value.trim();
    const phone = document.getElementById('applicant-phone').value.trim();
    const loanType = document.getElementById('applicant-loan-type').value;
    const amount = document.getElementById('applicant-amount').value.trim();
    const city = document.getElementById('applicant-city').value.trim() || 'Not specified';
    const employment = document.getElementById('applicant-employment').value;
    const notes = document.getElementById('applicant-notes').value.trim();

    if (!name || !phone || !amount) {
        showToast('Missing Information', 'Please enter your Name, Mobile Number, and Loan Amount.');
        return;
    }

    // Construct structured WhatsApp message
    let messageLines = [
        `*New Loan Inquiry — ${window.siteConfig.siteName} Website*`,
        `----------------------------------`,
        `• *Name:* ${name}`,
        `• *Mobile:* ${phone}`,
        `• *Loan Type:* ${loanType}`,
        `• *Required Amount:* ${amount}`,
        `• *City / Location:* ${city}`,
        `• *Profile:* ${employment}`
    ];

    if (notes) {
        messageLines.push(`• *Note:* ${notes}`);
    }

    messageLines.push(`----------------------------------`);
    messageLines.push(`Please connect with me regarding this loan.`);

    const finalMessage = messageLines.join('\n');
    const whatsappUrl = `https://wa.me/${window.siteConfig.whatsappNumber}?text=${encodeURIComponent(finalMessage)}`;

    // Update fallback link & show confirmation banner
    const banner = document.getElementById('whatsapp-confirmation-banner');
    const fallbackLink = document.getElementById('fallback-whatsapp-link');
    fallbackLink.href = whatsappUrl;
    banner.classList.remove('hidden');

    showToast('Redirecting to WhatsApp', `Sending your loan details to ${window.siteConfig.phoneDisplay}...`);

    // Open WhatsApp in new tab
    window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
}
