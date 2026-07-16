// Dark / light mode toggle - kalıcı (localStorage)
(function () {
  const root = document.documentElement;
  const saved = localStorage.getItem('theme') || 'light';
  root.setAttribute('data-bs-theme', saved);
  const btn = document.getElementById('themeToggle');
  const updateIcon = () => {
    if (!btn) return;
    const t = root.getAttribute('data-bs-theme');
    btn.innerHTML = t === 'dark'
      ? '<i class="bi bi-sun"></i>'
      : '<i class="bi bi-moon-stars"></i>';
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

// Silme onayı
document.addEventListener('submit', function (e) {
  const f = e.target;
  if (f.matches('form[data-confirm]')) {
    if (!confirm(f.getAttribute('data-confirm') || 'Emin misiniz?')) {
      e.preventDefault();
    }
  }
});
