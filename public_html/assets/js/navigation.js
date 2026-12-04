/**
 * Navigation & Mobile Drawer Controller
 */
(function () {
  const menu = document.getElementById('mobileMenu');
  const openBtn = document.getElementById('openMobileMenuBtn');
  const closeBtn = document.getElementById('closeMobileMenuBtn');
  const overlay = document.getElementById('mobileOverlay');

  function setMenuOpen(isOpen) {
    if (!menu) return;
    menu.classList.toggle('open', isOpen);
    menu.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    document.body.style.overflow = isOpen ? 'hidden' : '';
  }

  if (openBtn) openBtn.addEventListener('click', () => setMenuOpen(true));
  if (closeBtn) closeBtn.addEventListener('click', () => setMenuOpen(false));
  if (overlay) overlay.addEventListener('click', () => setMenuOpen(false));

  document.querySelectorAll('[data-sub-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-sub-toggle');
      const sub = document.getElementById(targetId);
      if (!sub) return;
      const wasOpen = sub.classList.contains('open');
      document.querySelectorAll('.mobile-sub').forEach((el) => el.classList.remove('open'));
      if (!wasOpen) sub.classList.add('open');
    });
  });

  // Desktop Courses mega-menu category switcher
  const catBtns = document.querySelectorAll('[data-mega-cat]');
  const panes = document.querySelectorAll('[data-mega-pane]');

  function activateMegaCat(catSlug) {
    catBtns.forEach((b) => b.classList.toggle('active', b.getAttribute('data-mega-cat') === catSlug));
    panes.forEach((p) => p.classList.toggle('active', p.getAttribute('data-mega-pane') === catSlug));
  }

  catBtns.forEach((btn) => {
    const slug = btn.getAttribute('data-mega-cat');
    btn.addEventListener('mouseenter', () => activateMegaCat(slug));
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      activateMegaCat(slug);
    });
  });
})();
