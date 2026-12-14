// Movimiento de la portada (GSAP, ScrollTrigger, SplitType, Lenis). Todo es visible sin este archivo
// y con "reducir movimiento" no hace nada.
(function () {
  var hero = document.getElementById('inicio');
  if (!hero || !window.gsap) return;
  var boton = document.getElementById('pausa');
  var pausar = function () { hero.classList.toggle('pausado', document.getElementById('puntos').classList.contains('pausado')); };
  if (boton) { boton.addEventListener('click', pausar); pausar(); } // la pausa del carrusel detiene también el fondo

  gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', function () {
    gsap.registerPlugin(ScrollTrigger);
    gsap.config({ nullTargetWarn: false }); // no todos los slides traen todas las piezas

    var entrar = function (slide) {
      var titulo = slide.querySelector('.tarjeta h1');
      if (titulo && window.SplitType) {
        if (!titulo.dataset.partido) {
          titulo.setAttribute('aria-label', titulo.textContent.trim()); // el lector de pantalla oye la frase entera
          new SplitType(titulo, { types: 'words' });
          titulo.querySelectorAll('.word').forEach(function (w) { w.setAttribute('aria-hidden', 'true'); });
          titulo.dataset.partido = '1';
        }
        gsap.fromTo(titulo.querySelectorAll('.word'), { yPercent: 40, opacity: 0 }, { yPercent: 0, opacity: 1, duration: .6, stagger: .07, ease: 'power3.out', overwrite: true });
      }
      gsap.fromTo(slide.querySelectorAll('.etiq, .franja, .tarjeta p, .tarjeta .btn'), { y: 24, opacity: 0 }, { y: 0, opacity: 1, duration: .6, stagger: .08, delay: .15, ease: 'power2.out', overwrite: true });
      gsap.fromTo(slide.querySelectorAll('img.frente'), { x: 60, opacity: 0 }, { x: 0, opacity: 1, duration: .9, ease: 'power3.out', overwrite: true });
    };

    // La cita de la autoridad entra al llegar a ella.
    if (document.querySelector('.cita')) {
      gsap.from('.cita-foto, .cita-texto p', { scrollTrigger: { trigger: '.cita', start: 'top 70%' }, y: 40, opacity: 0, duration: .8, stagger: .12, ease: 'power2.out' });
    }

    // slider.js marca el slide visible con la clase "on": se anima cada vez que cambia.
    var visible;
    var vigilar = new MutationObserver(function () {
      var s = hero.querySelector('.slide.on');
      if (s && s !== visible) { visible = s; entrar(s); }
    });
    hero.querySelectorAll('.slide').forEach(function (s) { vigilar.observe(s, { attributes: true, attributeFilter: ['class'] }); });
    visible = hero.querySelector('.slide.on');
    if (visible) entrar(visible);

    // Profundidad al bajar: texto y fondo se mueven a distinta velocidad (solo escritorio).
    var scroll = gsap.matchMedia();
    var lenis, tic;
    scroll.add('(min-width: 861px)', function () {
      var tl = gsap.timeline({ scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
      tl.to(hero.querySelectorAll('.slide .wrap'), { y: -50, ease: 'none' }, 0)
        .to(hero.querySelectorAll('.luces'), { y: 90, ease: 'none' }, 0)
        .to(hero.querySelectorAll('.logo-centro h1 img'), { scale: .7, opacity: .15, ease: 'none' }, 0);
      if (window.Lenis && matchMedia('(pointer: fine)').matches) {
        lenis = new Lenis({ autoRaf: false, anchors: true });
        lenis.on('scroll', ScrollTrigger.update);
        tic = function (t) { lenis.raf(t * 1000); };
        gsap.ticker.add(tic);
      }
      return function () { if (lenis) { gsap.ticker.remove(tic); lenis.destroy(); lenis = null; } };
    });

    return function () { vigilar.disconnect(); scroll.revert(); };
  });
})();
