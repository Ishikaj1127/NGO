(function () {
  'use strict';

  var API = (window.DONATION_API_BASE || '').replace(/\/$/, '');
  if (!API || API.indexOf('http://localhost/ngo') !== -1) {
    console.warn('DONATION_API_BASE is not set to your real backend address (currently: "' + API + '"). Edit it near the bottom of donation.php.');
  }
  var NGO_NAME = document.title && document.title !== 'donation' ? document.title : 'Hope Foundation';

  var modal = document.getElementById('donateModal');
  var form = document.getElementById('donateForm');
  var msg = document.getElementById('donateMsg');
  var submitBtn = document.getElementById('donateSubmit');
  var purposeLabel = document.getElementById('donatePurposeLabel');
  if (!modal || !form) return;

  // Make sure the popup is a direct child of <body> so no parent layout/transform can push it to the page end.
  document.body.appendChild(modal);

  // Use the site's --primary colour for Razorpay Checkout (falls back if it isn't a hex value).
  function themeColor() {
    var c = getComputedStyle(document.documentElement).getPropertyValue('--primary').trim();
    return /^#[0-9a-f]{3,8}$/i.test(c) ? c : '#0b6e67';
  }

  function showMsg(text, type) {
    msg.textContent = text || '';
    msg.className = 'donate-modal__msg' + (type ? ' is-' + type : '');
  }

  function setBusy(busy) {
    submitBtn.disabled = busy;
    submitBtn.textContent = busy ? 'Please wait…' : 'Proceed to Pay';
  }

  function openModal(amount, purpose) {
    form.reset();
    showMsg('');
    setBusy(false);
    form.elements.amount.value = amount || '';
    form.elements.purpose.value = purpose || 'General donation';
    purposeLabel.textContent = purpose ? 'Donating towards: ' + purpose : '';
    modal.hidden = false;
    modal.style.display = 'flex'; // force visible even if another stylesheet hides it
    document.body.classList.add('donate-open');
    (amount ? form.elements.name : form.elements.amount).focus();
  }

  function closeModal() {
    modal.hidden = true;
    modal.style.display = '';
    document.body.classList.remove('donate-open');
  }

  // Event delegation: works for every .donate-btn on the page, even ones added later.
  document.addEventListener('click', function (e) {
    var btn = e.target.closest ? e.target.closest('.donate-btn') : null;
    if (!btn) return;
    e.preventDefault();
    openModal(btn.getAttribute('data-amount'), btn.getAttribute('data-purpose'));
  });
  console.info('Donation form ready (' + document.querySelectorAll('.donate-btn').length + ' donate buttons found).');
  document.getElementById('donateClose').addEventListener('click', closeModal);
  modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) closeModal(); });

  function postJSON(path, body) {
    return fetch(API + path, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(body)
    }).catch(function (e) {
      // Network-level failure: wrong API address, server down, CORS blocked, or https/http mix.
      console.error('Donation API unreachable:', API + path, e);
      throw new Error('Could not reach the donation server. Please try again shortly.');
    }).then(function (res) {
      return res.json().catch(function () { return {}; }).then(function (data) {
        if (!res.ok) {
          var err = new Error((data.errors && data.errors.join(', ')) || data.error || 'Something went wrong');
          throw err;
        }
        return data;
      });
    });
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    showMsg('');

    var f = form.elements;
    var payload = {
      name: f.name.value.trim(),
      email: f.email.value.trim(),
      phone: f.phone.value.trim() || undefined,
      pan: f.pan.value.trim().toUpperCase() || undefined,
      amount: Number(f.amount.value),
      purpose: f.purpose.value
    };

    if (payload.name.length < 2) return showMsg('Please enter your name.', 'error');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(payload.email)) return showMsg('Please enter a valid email.', 'error');
    if (!(payload.amount >= 10)) return showMsg('Minimum donation is ₹10.', 'error');

    if (typeof Razorpay === 'undefined') {
      return showMsg('Payment library failed to load. Please check your connection and refresh.', 'error');
    }

    setBusy(true);

    postJSON('/api/donations/order', payload).then(function (order) {
      var rzp = new Razorpay({
        key: order.key_id,
        order_id: order.order_id,
        amount: Math.round(order.amount * 100),
        currency: order.currency,
        name: NGO_NAME,
        description: payload.purpose,
        prefill: { name: payload.name, email: payload.email, contact: payload.phone || '' },
        theme: { color: themeColor() },
        modal: { ondismiss: function () { setBusy(false); } },
        handler: function (resp) {
          showMsg('Confirming your payment…', 'info');
          postJSON('/api/donations/verify', resp).then(function (v) {
            form.hidden = true;
            document.querySelector('.donate-modal__secure').hidden = true;
            document.getElementById('donateTitle').textContent = 'Thank you! 🙏';
            purposeLabel.textContent = 'Your donation of ₹' + v.amount + ' was received. Receipt no: ' + v.receipt_no;
            showMsg('');
          }).catch(function () {
            // Payment went through at Razorpay; the webhook will still record it.
            showMsg('Your payment was received, but we could not show the receipt right now. You will get a confirmation shortly.', 'info');
            setBusy(false);
          });
        }
      });
      rzp.on('payment.failed', function (r) {
        showMsg((r && r.error && r.error.description) || 'Payment failed. Please try again.', 'error');
        setBusy(false);
      });
      rzp.open();
    }).catch(function (err) {
      showMsg(err.message, 'error');
      setBusy(false);
    });
  });
})();
