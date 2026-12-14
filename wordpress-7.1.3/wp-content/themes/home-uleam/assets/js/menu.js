// Menú principal en móvil: el botón abre/cierra la lista.
(function () {
  var boton = document.getElementById('toggle');
  var menu = document.getElementById('menu');
  if (boton && menu) {
    var iconos = { menu: boton.innerHTML, cerrar: '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg><span>Cerrar</span>' };
    var poner = function (abierto) {
      var barra = boton.closest('.navbar-wrap'); // el panel ocupa lo que queda de pantalla bajo la barra
      if (abierto) barra.style.setProperty('--menu-top', barra.getBoundingClientRect().bottom + 'px');
      menu.classList.toggle('abierto', abierto);
      boton.setAttribute('aria-expanded', abierto);
      boton.setAttribute('aria-label', abierto ? 'Cerrar menú' : 'Abrir menú');
      boton.innerHTML = abierto ? iconos.cerrar : iconos.menu;
    };
    boton.addEventListener('click', function () { poner(!menu.classList.contains('abierto')); });
    document.addEventListener('click', function (e) { // tocar fuera (el fondo atenuado) lo cierra
      if (menu.classList.contains('abierto') && !menu.contains(e.target) && !boton.contains(e.target) && !e.composedPath().includes(boton)) poner(false);
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && menu.classList.contains('abierto')) { poner(false); boton.focus(); } });
    window.matchMedia('(max-width:1099px)').addEventListener('change', function () { poner(false); });
  }
  // Los títulos de sección del menú (enlace "#" con submenú) no son páginas: sin href no añaden "#" a la URL.
  if (!menu) return;
  menu.querySelectorAll('a[href="#"]').forEach(function (a) {
    a.removeAttribute('href');
    a.setAttribute('role', 'button');
    a.tabIndex = 0;
    if (a.nextElementSibling && a.nextElementSibling.classList.contains('sub-menu')) a.setAttribute('aria-haspopup', 'true');
  });

  // Móvil: cada submenú se pliega con un botón de flecha; el de la sección actual empieza abierto.
  menu.querySelectorAll('.menu-item-has-children').forEach(function (li, i) {
    var sub = li.querySelector(':scope > .sub-menu'), a = li.querySelector(':scope > a');
    if (!sub) return;
    sub.id = sub.id || 'submenu-' + i;
    var t = document.createElement('button');
    t.type = 'button';
    t.className = 'sub-toggle';
    t.setAttribute('aria-controls', sub.id);
    t.setAttribute('aria-label', 'Mostrar ' + (a ? a.textContent.trim() : 'submenú'));
    t.innerHTML = '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
    var poner = function (on) { li.classList.toggle('abierto', on); t.setAttribute('aria-expanded', on); };
    var movil = window.matchMedia('(max-width:1099px)');
    poner(movil.matches && li.classList.contains('current-menu-ancestor'));
    t.addEventListener('click', function () { poner(!li.classList.contains('abierto')); });
    // El título de sección sin enlace también despliega su submenú (clic, Enter o espacio).
    if (a && !a.hasAttribute('href')) {
      var alternar = function () {
        var abrir = !li.classList.contains('abierto');
        if (!movil.matches) menu.querySelectorAll(':scope > li.abierto').forEach(function (o) { o.classList.remove('abierto'); o.querySelector(':scope > a').setAttribute('aria-expanded', false); });
        poner(abrir);
        a.setAttribute('aria-expanded', abrir);
      };
      a.setAttribute('aria-expanded', false);
      a.addEventListener('click', alternar);
      a.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); alternar(); } });
      document.addEventListener('click', function (e) { if (!movil.matches && !li.contains(e.target)) { poner(false); a.setAttribute('aria-expanded', false); } });
      li.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !movil.matches) { poner(false); a.setAttribute('aria-expanded', false); a.focus(); } });
      li.addEventListener('focusout', function (e) { if (!movil.matches && e.relatedTarget && !li.contains(e.relatedTarget)) { poner(false); a.setAttribute('aria-expanded', false); } });
    }
    li.insertBefore(t, sub);
  });
})();

// Buscador desplegable y títulos "#" de la barra superior.
(function () {
  document.querySelectorAll('.topbar a[href="#"]').forEach(function (a) { a.addEventListener('click', function (e) { e.preventDefault(); }); });
  var caja = document.querySelector('.buscar-caja');
  if (!caja) return;
  caja.addEventListener('toggle', function () { if (caja.open) caja.querySelector('input').focus(); });
  document.addEventListener('click', function (e) { if (caja.open && !caja.contains(e.target)) caja.open = false; });
  caja.addEventListener('keydown', function (e) { if (e.key === 'Escape') { caja.open = false; caja.querySelector('summary').focus(); } });
})();
