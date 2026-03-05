// Minimal JS: auto-hide toast
(function () {
  const toast = document.querySelector('.toast');
  if (!toast) return;
  setTimeout(() => {
    toast.style.transition = 'opacity .35s ease, transform .35s ease';
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(-4px)';
    setTimeout(() => toast.remove(), 400);
  }, 2400);
})();
