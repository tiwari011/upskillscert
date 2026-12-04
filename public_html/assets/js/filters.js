/**
 * Live Course Category & Schedule Time-Zone/Format Filters
 */
(function () {
  // Course category & sub-category filter (2 rows = 6 cards max until expanded)
  let activeCat = 'all';
  let activeCatLabel = 'Courses';
  let activeSubCat = 'all';
  let coursesExpanded = false;
  const MAX_INITIAL_COURSES = 6;

  const subRow = document.getElementById('subCategoryRow');
  const showMoreWrap = document.getElementById('coursesShowMoreWrap');
  const showMoreBtn = document.getElementById('coursesShowMoreBtn');

  function applyCourseFilters() {
    const cards = Array.from(document.querySelectorAll('.courses-grid-pro .course-card-pro'));
    const matching = [];

    cards.forEach((card) => {
      const catMatch = activeCat === 'all' || card.getAttribute('data-cat') === activeCat;
      const subMatch = activeSubCat === 'all' || card.getAttribute('data-subcat') === activeSubCat;
      if (catMatch && subMatch) {
        matching.push(card);
      } else {
        card.style.display = 'none';
      }
    });

    matching.forEach((card, idx) => {
      card.style.display = coursesExpanded || idx < MAX_INITIAL_COURSES ? 'flex' : 'none';
    });

    if (showMoreWrap && showMoreBtn) {
      if (matching.length > MAX_INITIAL_COURSES) {
        showMoreWrap.style.display = 'flex';
        if (coursesExpanded) {
          showMoreBtn.innerHTML = 'Show Less <i class="fas fa-chevron-up"></i>';
        } else {
          const label = activeCat === 'all'
            ? `Show All ${matching.length} Courses`
            : `Show All ${matching.length} in ${activeCatLabel}`;
          showMoreBtn.innerHTML = `${label} <i class="fas fa-chevron-down"></i>`;
        }
      } else {
        showMoreWrap.style.display = 'none';
      }
    }
  }

  if (showMoreBtn) {
    showMoreBtn.addEventListener('click', () => {
      coursesExpanded = !coursesExpanded;
      applyCourseFilters();
    });
  }

  document.querySelectorAll('[data-course-filter]').forEach((btn) => {
    btn.addEventListener('click', () => {
      activeCat = btn.getAttribute('data-course-filter');
      activeCatLabel = btn.textContent.trim();
      activeSubCat = 'all';
      coursesExpanded = false;

      document.querySelectorAll('[data-course-filter]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');

      if (subRow) {
        let visibleSubs = 0;
        subRow.querySelectorAll('[data-sub-filter]').forEach((subBtn) => {
          subBtn.classList.remove('active');
          const subVal = subBtn.getAttribute('data-sub-filter');
          const parentCat = subBtn.getAttribute('data-parent-cat');
          if (subVal === 'all') {
            subBtn.classList.add('active');
            subBtn.style.display = activeCat === 'all' ? 'none' : 'inline-block';
          } else if (activeCat !== 'all' && parentCat === activeCat) {
            subBtn.style.display = 'inline-block';
            visibleSubs++;
          } else {
            subBtn.style.display = 'none';
          }
        });
        subRow.style.display = activeCat !== 'all' && visibleSubs > 0 ? 'flex' : 'none';
      }

      applyCourseFilters();
    });
  });

  document.querySelectorAll('[data-sub-filter]').forEach((subBtn) => {
    subBtn.addEventListener('click', () => {
      activeSubCat = subBtn.getAttribute('data-sub-filter');
      coursesExpanded = false;
      document.querySelectorAll('[data-sub-filter]').forEach((b) => b.classList.remove('active'));
      subBtn.classList.add('active');
      applyCourseFilters();
    });
  });

  // Apply initial 2-row cap on page load (or ?category= filter from mobile/nav links)
  const urlCat = new URLSearchParams(window.location.search).get('category');
  const initialCatBtn = urlCat ? document.querySelector(`[data-course-filter="${CSS.escape(urlCat)}"]`) : null;
  if (initialCatBtn) {
    initialCatBtn.click();
    initialCatBtn.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
  } else {
    applyCourseFilters();
  }

  // Schedule filters
  let activeTz = 'all';
  let activeFmt = 'all';

  function applyScheduleFilters() {
    document.querySelectorAll('.schedule-card-list .sched-card').forEach((card) => {
      const tzMatch = activeTz === 'all' || card.getAttribute('data-tz') === activeTz;
      const fmtMatch = activeFmt === 'all' || card.getAttribute('data-fmt') === activeFmt;
      card.style.display = tzMatch && fmtMatch ? 'flex' : 'none';
    });
  }

  document.querySelectorAll('[data-tz-filter]').forEach((btn) => {
    btn.addEventListener('click', () => {
      activeTz = btn.getAttribute('data-tz-filter');
      document.querySelectorAll('[data-tz-filter]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      applyScheduleFilters();
    });
  });

  document.querySelectorAll('[data-fmt-filter]').forEach((btn) => {
    btn.addEventListener('click', () => {
      activeFmt = btn.getAttribute('data-fmt-filter');
      document.querySelectorAll('[data-fmt-filter]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      applyScheduleFilters();
    });
  });
  // Blog category filter
  document.querySelectorAll('[data-blog-filter]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const cat = btn.getAttribute('data-blog-filter');
      document.querySelectorAll('[data-blog-filter]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');

      document.querySelectorAll('.blog-grid .blog-card').forEach((card) => {
        const match = cat === 'all' || card.getAttribute('data-blog-cat') === cat;
        card.style.display = match ? 'flex' : 'none';
      });
    });
  });

  // Trainers search, certification filter & Read More modal
  let activeTrainerTag = 'all';
  let trainerSearchQuery = '';
  const trainerSearchInput = document.getElementById('trainerSearchInput');

  function applyTrainerFilters() {
    document.querySelectorAll('.trainers-grid-3 .trainer-card-pro').forEach((card) => {
      const tags = (card.getAttribute('data-trainer-tags') || '').split(',');
      const text = card.getAttribute('data-trainer-name') || '';
      const tagMatch = activeTrainerTag === 'all' || tags.includes(activeTrainerTag);
      const searchMatch = trainerSearchQuery === '' || text.includes(trainerSearchQuery);
      card.style.display = tagMatch && searchMatch ? 'flex' : 'none';
    });
  }

  if (trainerSearchInput) {
    trainerSearchInput.addEventListener('input', () => {
      trainerSearchQuery = trainerSearchInput.value.trim().toLowerCase();
      applyTrainerFilters();
    });
  }

  document.querySelectorAll('[data-trainer-filter]').forEach((btn) => {
    btn.addEventListener('click', () => {
      activeTrainerTag = btn.getAttribute('data-trainer-filter');
      document.querySelectorAll('[data-trainer-filter]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      applyTrainerFilters();
    });
  });

  const modal = document.getElementById('trainerModal');
  const modalOverlay = document.getElementById('trainerModalOverlay');
  const modalClose = document.getElementById('trainerModalClose');
  const tmAvatar = document.getElementById('tmAvatar');
  const tmName = document.getElementById('tmName');
  const tmTitle = document.getElementById('tmTitle');
  const tmBadges = document.getElementById('tmBadges');
  const tmBio = document.getElementById('tmBio');

  function closeTrainerModal() {
    if (!modal) return;
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('[data-open-trainer]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!modal) return;
      try {
        const data = JSON.parse(btn.getAttribute('data-open-trainer') || '{}');
        tmName.textContent = data.name || '';
        tmTitle.textContent = data.title || '';
        tmBio.textContent = data.bio || '';
        tmAvatar.textContent = '';
        if (data.photoUrl && (/^https:\/\//i.test(data.photoUrl) || data.photoUrl.startsWith('/'))) {
          const img = document.createElement('img');
          img.src = data.photoUrl;
          img.alt = data.name || '';
          tmAvatar.appendChild(img);
        } else {
          tmAvatar.textContent = data.initials || '';
        }
        tmBadges.innerHTML = '';
        (data.badges || []).forEach((b) => {
          const span = document.createElement('span');
          span.className = 'inst-badge';
          span.textContent = b;
          tmBadges.appendChild(span);
        });
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
      } catch (e) {}
    });
  });

  if (modalOverlay) modalOverlay.addEventListener('click', closeTrainerModal);
  if (modalClose) modalClose.addEventListener('click', closeTrainerModal);
})();
