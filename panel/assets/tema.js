// Aplica el tema guardado (o el del sistema) antes de pintar, para evitar parpadeo
(function () {
  try {
    var t = localStorage.getItem('ctrlp-tema');
    if (t !== 'claro' && t !== 'oscuro') t = window.matchMedia && matchMedia('(prefers-color-scheme: light)').matches ? 'claro' : 'oscuro';
    document.documentElement.setAttribute('data-tema', t);
  } catch (e) {}
})();
