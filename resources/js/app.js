// Lightweight vanilla JS helpers for mobile drawer & screenshot lightbox
document.addEventListener('DOMContentLoaded', () => {
  const openBtn = document.querySelector('[data-drawer-open]');
  const closeBtns = document.querySelectorAll('[data-drawer-close]');
  const drawer = document.querySelector('[data-mobile-drawer]');

  if (openBtn && drawer) {
    openBtn.addEventListener('click', () => {
      drawer.classList.remove('hidden');
    });
    closeBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        drawer.classList.add('hidden');
      });
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('[data-modal]').forEach((el) => el.classList.add('hidden'));
      if (drawer) drawer.classList.add('hidden');
    }
  });
});
