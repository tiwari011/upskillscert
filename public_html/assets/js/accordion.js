/**
 * FAQ & Curriculum Module Accordions
 */
(function () {
  document.querySelectorAll('[data-accordion-trigger]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const item = trigger.parentElement;
      if (!item) return;

      if (item.classList.contains('faq-item')) {
        const wasOpen = item.classList.contains('open');
        item.parentElement.querySelectorAll('.faq-item').forEach((el) => el.classList.remove('open'));
        if (!wasOpen) item.classList.add('open');
      } else {
        item.classList.toggle('open');
      }
    });
  });

  // Blog Table of Contents "View more" toggle
  const tocBtn = document.getElementById('tocToggleBtn');
  const tocCard = document.getElementById('blogTocCard');
  if (tocBtn && tocCard) {
    tocBtn.addEventListener('click', () => {
      const expanded = tocCard.classList.toggle('expanded');
      tocBtn.textContent = expanded ? 'View less' : 'View more';
    });
  }

  // Split Curriculum Module Explorer (Option 1)
  document.querySelectorAll('[data-curriculum-explorer]').forEach((explorer) => {
    const tabs = explorer.querySelectorAll('[data-ce-tab]');
    const panes = explorer.querySelectorAll('[data-ce-pane]');
    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const idx = tab.getAttribute('data-ce-tab');
        tabs.forEach((t) => t.classList.toggle('active', t.getAttribute('data-ce-tab') === idx));
        panes.forEach((p) => p.classList.toggle('active', p.getAttribute('data-ce-pane') === idx));
      });
    });
  });
})();
