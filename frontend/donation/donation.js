// ==========================================
// Amount logic
// ==========================================
const amountBtns = document.querySelectorAll('.amount-btn');
const preview = document.getElementById('preview');
const hiddenAmount = document.getElementById('donationAmountField');
const customInput = document.getElementById('customAmount');

function setAmount(val) {
    const formatted = Number(val).toLocaleString('en-IN');
    preview.textContent = formatted;
    hiddenAmount.value = val;
    // Sync all modal amount displays
    document.querySelectorAll('.modal-amt-display').forEach(el => el.textContent = formatted);
}

amountBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        amountBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        customInput.value = '';
        setAmount(btn.dataset.val);
    });
});

customInput.addEventListener('input', () => {
    const val = parseInt(customInput.value);
    if (!val || val < 1) return;
    amountBtns.forEach(b => b.classList.remove('active'));
    setAmount(val);
});

// ==========================================
// Payment option selection → open modal
// ==========================================
const payOptions = document.querySelectorAll('.pay-option');
const paymentField = document.getElementById('paymentMethod');

// Map payment value → modal ID
const payModalMap = {
    'UPI':              'modal-UPI',
    'Credit/Debit Card':'modal-Card',
    'Net Banking':      'modal-NetBanking',
    'Wallet':           'modal-Wallet'
};

payOptions.forEach(opt => {
    opt.addEventListener('click', () => {
        payOptions.forEach(o => o.classList.remove('active'));
        opt.classList.add('active');
        const payVal = opt.dataset.pay;
        paymentField.value = payVal;
        const modalId = payModalMap[payVal];
        if (modalId) openModal(modalId);
    });
});

// ==========================================
// Modal open / close
// ==========================================
function openModal(id) {
    const overlay = document.getElementById(id);
    if (!overlay) return;
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(() => {
        const first = overlay.querySelector('input, select, button.upi-app-btn, button.bank-btn, button.wallet-btn');
        if (first) first.focus();
    }, 100);
}

function closeModal(id) {
    const overlay = document.getElementById(id);
    if (!overlay) return;
    overlay.classList.remove('open');
    document.body.style.overflow = '';
}

// Close buttons inside modals
document.querySelectorAll('[data-close]').forEach(btn => {
    btn.addEventListener('click', () => closeModal(btn.dataset.close));
});

// Click outside modal to close
document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) closeModal(overlay.id);
    });
});

// Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.open').forEach(o => closeModal(o.id));
    }
});

// ==========================================
// UPI app selection
// ==========================================
document.querySelectorAll('.upi-app-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.upi-app-btn').forEach(b => b.classList.remove('selected'));
        btn.classList.add('selected');
        document.getElementById('upi-id').value = '';
    });
});

// ==========================================
// Bank selection
// ==========================================
document.querySelectorAll('.bank-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.bank-btn').forEach(b => b.classList.remove('selected'));
        btn.classList.add('selected');
        document.getElementById('netbank-select').value = '';
    });
});
document.getElementById('netbank-select').addEventListener('change', () => {
    document.querySelectorAll('.bank-btn').forEach(b => b.classList.remove('selected'));
});

// ==========================================
// Wallet selection
// ==========================================
document.querySelectorAll('.wallet-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.wallet-btn').forEach(b => b.classList.remove('selected'));
        btn.classList.add('selected');
    });
});

// ==========================================
// Card number & expiry auto-formatting
// ==========================================
const cardNum = document.getElementById('card-number');
if (cardNum) {
    cardNum.addEventListener('input', () => {
        let v = cardNum.value.replace(/\D/g, '').substring(0, 16);
        cardNum.value = v.replace(/(.{4})/g, '$1 ').trim();
    });
}

const cardExpiry = document.getElementById('card-expiry');
if (cardExpiry) {
    cardExpiry.addEventListener('input', () => {
        let v = cardExpiry.value.replace(/\D/g, '').substring(0, 4);
        if (v.length >= 2) v = v.slice(0, 2) + ' / ' + v.slice(2);
        cardExpiry.value = v;
    });
}

// ==========================================
// Main form submit → validate → open modal
// ==========================================
const form = document.getElementById('donationForm');
const message = document.getElementById('message');

form.addEventListener('submit', (e) => {
    e.preventDefault();

    const fname = document.getElementById('fname').value.trim();
    const lname = document.getElementById('lname').value.trim();
    const email = document.getElementById('email').value.trim();

    if (!fname || !lname || !email) {
        message.className = 'error';
        message.textContent = '✗ Please fill in your name and email before continuing.';
        return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        message.className = 'error';
        message.textContent = '✗ Please enter a valid email address.';
        return;
    }

    message.textContent = '';
    message.className = '';

    const payVal = paymentField.value;
    const modalId = payModalMap[payVal];
    if (modalId) openModal(modalId);
});

// ==========================================
// Shared: submit donation via Web3Forms
// ==========================================
async function submitDonation(extraData) {
    const formData = new FormData(form);
    Object.entries(extraData).forEach(([k, v]) => formData.set(k, v));
    try {
        const res = await fetch('https://api.web3forms.com/submit', { method: 'POST', body: formData });
        return await res.json();
    } catch {
        return { success: false, message: 'Network error. Please check your connection.' };
    }
}

function resetForm() {
    form.reset();
    amountBtns.forEach(b => b.classList.remove('active'));
    amountBtns[0].classList.add('active');
    setAmount(100);
    payOptions.forEach(o => o.classList.remove('active'));
    payOptions[0].classList.add('active');
}

function handleModalPay(modalId, btnId, getExtra) {
    const btn = document.getElementById(btnId);
    const originalHTML = btn.innerHTML;

    btn.addEventListener('click', async () => {
        const extra = getExtra();
        if (extra === null) return;

        btn.disabled = true;
        btn.innerHTML = '<span>Processing…</span><span>⏳</span>';

        const data = await submitDonation(extra);
        closeModal(modalId);

        if (data.success) {
            message.className = 'success';
            message.textContent = '✓ Thank you! Your donation was submitted successfully.';
            resetForm();
        } else {
            message.className = 'error';
            message.textContent = '✗ ' + (data.message || 'Something went wrong. Please try again.');
        }

        btn.disabled = false;
        btn.innerHTML = originalHTML;
    });
}

// ==========================================
// Wire up each modal's pay button
// ==========================================

// UPI
handleModalPay('modal-UPI', 'upi-pay-btn', () => {
    const app = document.querySelector('.upi-app-btn.selected');
    const id = document.getElementById('upi-id').value.trim();
    if (!app && !id) { alert('Please select a UPI app or enter your UPI ID.'); return null; }
    return { upi_app: app ? app.dataset.app : '', upi_id: id };
});

// Card
handleModalPay('modal-Card', 'card-pay-btn', () => {
    const name   = document.getElementById('card-name').value.trim();
    const num    = document.getElementById('card-number').value.trim();
    const expiry = document.getElementById('card-expiry').value.trim();
    const cvv    = document.getElementById('card-cvv').value.trim();
    if (!name || !num || !expiry || !cvv) { alert('Please fill in all card details.'); return null; }
    // Only send last 4 digits — never transmit full card details to a 3rd party
    return { card_name: name, card_last4: num.replace(/\s/g, '').slice(-4) };
});

// Net Banking
handleModalPay('modal-NetBanking', 'netbank-pay-btn', () => {
    const selected = document.querySelector('.bank-btn.selected');
    const dropdown = document.getElementById('netbank-select').value;
    const bank = selected ? selected.dataset.bank : dropdown;
    if (!bank) { alert('Please select your bank.'); return null; }
    return { bank_name: bank };
});

// Wallet
handleModalPay('modal-Wallet', 'wallet-pay-btn', () => {
    const wallet = document.querySelector('.wallet-btn.selected');
    const mobile = document.getElementById('wallet-mobile').value.trim();
    if (!wallet) { alert('Please select your wallet provider.'); return null; }
    if (!mobile) { alert('Please enter your registered mobile number.'); return null; }
    return { wallet_provider: wallet.dataset.wallet, wallet_mobile: mobile };
});
function toggleFields() {
    const selected = document.querySelector('input[name="pay"]:checked').value;

    const upiField = document.getElementById("upiField");
    const cardField = document.getElementById("cardField");

    // Toggle fields
    if (selected === "UPI") {
        upiField.classList.remove("hidden");
        cardField.classList.add("hidden");
    } else {
        upiField.classList.add("hidden");
        cardField.classList.remove("hidden");
    }

    // Optional: update active UI highlight
    document.querySelectorAll(".pay-option").forEach(option => {
        option.classList.remove("active");
    });

    document.querySelector(`input[value="${selected}"]`)
        .closest(".pay-option")
        .classList.add("active");
}
