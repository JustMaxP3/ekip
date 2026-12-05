/**
 * Ekip Bilgisayar — Shared UI Scripts
 * Preserves theme persistence, confirm dialogs, and adds scroll/toast/reveal polish.
 */

// 1. Dark / light mode toggle - kalıcı (localStorage)
(function () {
  const root = document.documentElement;
  const saved = localStorage.getItem('theme') || 'light';
  root.setAttribute('data-bs-theme', saved);
  const btn = document.getElementById('themeToggle');

  const updateIcon = () => {
    if (!btn) return;
    const isDark = root.getAttribute('data-bs-theme') === 'dark';
    btn.innerHTML = isDark
      ? '<i class="bi bi-sun"></i>'
      : '<i class="bi bi-moon-stars"></i>';
    btn.setAttribute('aria-pressed', String(isDark));
    btn.setAttribute('aria-label', isDark ? 'Açık temaya geç' : 'Koyu temaya geç');
    btn.setAttribute('title', isDark ? 'Açık Tema' : 'Koyu Tema');
  };

  updateIcon();

  if (btn) {
    btn.addEventListener('click', () => {
      const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-bs-theme', next);
      localStorage.setItem('theme', next);
      updateIcon();
    });
  }
})();

// 2. Silme / kritik işlem onayı
document.addEventListener('submit', function (e) {
  const f = e.target;
  if (f.matches('form[data-confirm]')) {
    if (!confirm(f.getAttribute('data-confirm') || 'Emin misiniz?')) {
      e.preventDefault();
    }
  }
});

// 3. Sticky navbar scroll shadow
(function () {
  const nav = document.querySelector('.site-navbar, .admin-navbar, .navbar.sticky-top');
  if (!nav) return;
  const onScroll = () => {
    nav.classList.toggle('is-scrolled', window.scrollY > 8);
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
})();

// 4. Scroll reveal for .reveal elements (respects prefers-reduced-motion)
(function () {
  const els = document.querySelectorAll('.reveal');
  if (!els.length) return;

  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduced || !('IntersectionObserver' in window)) {
    els.forEach((el) => el.classList.add('is-visible'));
    return;
  }

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
  );

  els.forEach((el) => io.observe(el));
})();

// 5. Global UI Helpers (Toast notifications & button loading state)
window.EkipUI = {
  toast(message, type = 'success', delay = 3200) {
    let container = document.querySelector('.ekip-toast-container');
    if (!container) {
      container = document.createElement('div');
      container.className = 'ekip-toast-container toast-container';
      document.body.appendChild(container);
    }

    const bgMap = {
      success: 'text-bg-success',
      danger: 'text-bg-danger',
      warning: 'text-bg-warning',
      info: 'text-bg-info',
      primary: 'text-bg-primary',
    };
    const bgClass = bgMap[type] || 'text-bg-primary';

    const el = document.createElement('div');
    el.className = `toast align-items-center ${bgClass} border-0 shadow`;
    el.setAttribute('role', 'alert');
    el.setAttribute('aria-live', 'polite');
    el.setAttribute('aria-atomic', 'true');

    const row = document.createElement('div');
    row.className = 'd-flex';

    const body = document.createElement('div');
    body.className = 'toast-body';
    body.textContent = message;

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'btn-close btn-close-white me-2 m-auto';
    closeBtn.setAttribute('data-bs-dismiss', 'toast');
    closeBtn.setAttribute('aria-label', 'Kapat');

    row.appendChild(body);
    row.appendChild(closeBtn);
    el.appendChild(row);
    container.appendChild(el);

    if (window.bootstrap && window.bootstrap.Toast) {
      const instance = new window.bootstrap.Toast(el, { delay });
      el.addEventListener('hidden.bs.toast', () => el.remove());
      instance.show();
    } else {
      el.classList.add('show');
      setTimeout(() => el.remove(), delay);
    }
  },

  setLoading(btn, isLoading, loadingText = 'İşleniyor...') {
    if (!btn) return;
    if (isLoading) {
      if (!btn.dataset.origHtml) btn.dataset.origHtml = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = `<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>${loadingText}`;
    } else {
      btn.disabled = false;
      if (btn.dataset.origHtml) {
        btn.innerHTML = btn.dataset.origHtml;
        delete btn.dataset.origHtml;
      }
    }
  },
};
