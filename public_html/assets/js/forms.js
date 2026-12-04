/**
 * AJAX Enquiry Form Submission & Toast Notifications
 */
(function () {
  let toastTimer;

  function showToast(message) {
    const toast = document.getElementById('siteToast');
    const msgEl = document.getElementById('siteToastMsg');
    if (!toast || !msgEl) return;
    msgEl.textContent = message;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 4000);
  }

  const wpModal = document.getElementById('welcomePopupModal');
  const wpOverlay = document.getElementById('welcomePopupOverlay');
  const wpClose = document.getElementById('welcomePopupClose');
  const WP_KEY = 'uc_welcome_popup_closed';

  function closeWelcomePopup() {
    if (!wpModal) return;
    wpModal.classList.remove('open');
    wpModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    try {
      sessionStorage.setItem(WP_KEY, '1');
    } catch (e) {}
  }

  function openWelcomePopup() {
    if (!wpModal) return;
    wpModal.classList.add('open');
    wpModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  if (wpModal) {
    let isDismissed = false;
    try {
      isDismissed = sessionStorage.getItem(WP_KEY) === '1';
    } catch (e) {}

    if (!isDismissed) {
      setTimeout(() => {
        if (!document.querySelector('.trainer-modal.open')) {
          openWelcomePopup();
        }
      }, 1200);
    }

    if (wpClose) wpClose.addEventListener('click', closeWelcomePopup);
    if (wpOverlay) wpOverlay.addEventListener('click', closeWelcomePopup);
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && wpModal.classList.contains('open')) {
        closeWelcomePopup();
      }
    });
  }

  document.querySelectorAll('.js-enquiry-form').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn = form.querySelector('button[type="submit"]');
      const originalText = submitBtn ? submitBtn.innerHTML : '';

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Sending...';
      }

      try {
        const res = await fetch(form.getAttribute('action') || '/forms/enquiry.php', {
          method: 'POST',
          body: new FormData(form),
        });
        const data = await res.json();
        showToast(data.message || 'Enquiry submitted!');
        if (data.ok) {
          form.reset();
          if (form.closest('#welcomePopupModal')) {
            closeWelcomePopup();
          }
          if (typeof window.gtag === 'function') {
            window.gtag('event', 'generate_lead', { event_category: 'enquiry' });
          }
        }
      } catch (err) {
        showToast('Could not submit right now. Please try again or call our advisor.');
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
        }
      }
    });
  });
})();
