// Movimiento de la sección "universo" y de "Destacados" (GSAP para el scroll, Anime.js para el trazo de los iconos).
// Sin este archivo o con "reducir movimiento" todo se ve quieto y ordenado.
(function () {
  var uni = document.querySelector('.universo');
  if (!window.gsap || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  gsap.registerPlugin(ScrollTrigger);

  var banners = document.querySelectorAll('.destacados figure.wp-block-image');
  if (banners.length) {
    gsap.from(banners, { y: 70, opacity: 0, scale: .92, duration: .7, stagger: .1, ease: 'back.out(1.4)', scrollTrigger: { trigger: '.destacados', start: 'top 85%', once: true } });
  }
  if (!uni) return;

  var galeria = uni.querySelector('.wp-block-gallery');
  var frase = uni.querySelector('.uni-frase');
  var fotos = galeria ? gsap.utils.toArray(galeria.querySelectorAll('figure.wp-block-image')) : [];

  // La escena (frase + fotos) se arma aquí para que en wp-admin sean bloques normales.
  if (galeria && frase) {
    var escena = document.createElement('div');
    escena.className = 'uni-escena';
    frase.parentNode.insertBefore(escena, frase);
    escena.appendChild(frase);
    escena.appendChild(galeria);
  }

  var titulo = uni.querySelector('h2');
  if (titulo && window.SplitType) {
    titulo.setAttribute('aria-label', titulo.textContent.trim());
    new SplitType(titulo, { types: 'words' });
    titulo.querySelectorAll('.word').forEach(function (w) { w.setAttribute('aria-hidden', 'true'); });
    gsap.from(titulo.querySelectorAll('.word'), { yPercent: 90, opacity: 0, rotateX: -60, duration: .7, stagger: .06, ease: 'power3.out', scrollTrigger: { trigger: titulo, start: 'top 80%', once: true } });
  }

  gsap.matchMedia().add('(min-width: 861px)', function () {
    uni.classList.add('vivo');
    var centro = function (f, eje) {
      var e = galeria.getBoundingClientRect(), r = f.getBoundingClientRect();
      return eje === 'x' ? e.left + e.width / 2 - r.left - r.width / 2 : e.top + e.height / 2 - r.top - r.height / 2;
    };
    // Las fotos salen del centro hacia su sitio cuando la sección entra en pantalla.
    gsap.from(fotos, { x: function (i, f) { return centro(f, 'x'); }, y: function (i, f) { return centro(f, 'y'); }, scale: .15, opacity: 0, rotation: function (i) { return i % 2 ? 25 : -25; }, duration: 1.3, stagger: .07, ease: 'expo.out', scrollTrigger: { trigger: uni, start: 'top 70%', once: true } });
    // Profundidad: cada foto sube a su velocidad con el scroll.
    fotos.forEach(function (f, i) {
      gsap.fromTo(f, { yPercent: 18 + (i % 4) * 14 }, { yPercent: -18 - (i % 4) * 14, ease: 'none', immediateRender: false, scrollTrigger: { trigger: uni, start: 'top bottom', end: 'bottom top', scrub: 1 } });
    });
    // Y sigue al puntero (por la propiedad margin para no pisar las otras animaciones).
    var mover = function (e) {
      if (uni.classList.contains('quieto')) return;
      var dx = e.clientX / innerWidth - .5, dy = e.clientY / innerHeight - .5;
      fotos.forEach(function (f, i) { var k = 12 + (i % 4) * 12; gsap.to(f, { marginLeft: -dx * k, marginTop: -dy * k, duration: .8, overwrite: 'auto' }); });
    };
    uni.addEventListener('pointermove', mover);
    ScrollTrigger.refresh();
    return function () { uni.classList.remove('vivo'); uni.removeEventListener('pointermove', mover); };
  });

  // Accesos: suben en cascada y su icono se dibuja; se vuelve a dibujar al pasar el puntero o enfocar.
  var tarjetas = uni.querySelectorAll('.acceso');
  var dibujar = function (t, retraso) {
    if (!window.anime || uni.classList.contains('quieto')) return;
    var trazos = t.querySelectorAll('.icono svg path, .icono svg line, .icono svg polyline, .icono svg rect, .icono svg circle');
    if (trazos.length) anime.animate(anime.svg.createDrawable(trazos), { draw: ['0 0', '0 1'], duration: 1100, delay: anime.stagger(90, { start: retraso || 0 }), ease: 'inOutQuad' });
  };
  if (tarjetas.length) {
    gsap.from(tarjetas, { y: 90, opacity: 0, scale: .85, duration: .8, stagger: .09, ease: 'back.out(1.6)', clearProps: 'all', scrollTrigger: { trigger: tarjetas[0], start: 'top 88%', once: true, onEnter: function () { tarjetas.forEach(function (t, i) { dibujar(t, i * 120); }); } } });
    tarjetas.forEach(function (t) {
      t.addEventListener('pointerenter', function () { dibujar(t); });
      t.addEventListener('focus', function () { dibujar(t); });
      t.addEventListener('pointermove', function (e) { var r = t.getBoundingClientRect(); t.style.setProperty('--mx', (e.clientX - r.left) + 'px'); t.style.setProperty('--my', (e.clientY - r.top) + 'px'); });
    });
  }

  var pausa = document.createElement('button');
  pausa.type = 'button';
  pausa.className = 'uni-pausa';
  var icono = function (parado) {
    pausa.setAttribute('aria-label', parado ? 'Reanudar animación' : 'Pausar animación');
    pausa.innerHTML = '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true">' + (parado ? '<polygon points="6 3 20 12 6 21 6 3"/>' : '<rect x="14" y="4" width="4" height="16" rx="1"/><rect x="6" y="4" width="4" height="16" rx="1"/>') + '</svg>';
  };
  pausa.addEventListener('click', function () { icono(uni.classList.toggle('quieto')); });
  icono(false);
  uni.appendChild(pausa);
})();
