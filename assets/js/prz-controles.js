/**
 * Domótica · «Qué puedes controlar»: la tarjeta activa se ensancha y reproduce su vídeo.
 * Pasa a activa la tarjeta bajo el ratón (o con foco); las flechas desplazan la fila.
 */
(function () {
  document.querySelectorAll('.prz-controles').forEach(function (fila) {
    var cards = Array.prototype.slice.call(fila.querySelectorAll('.prz-control'));
    if (!cards.length) { return; }

    function activar(card) {
      cards.forEach(function (c) {
        var activa = c === card;
        c.classList.toggle('is-activo', activa);
        var v = c.querySelector('video');
        if (v) {
          if (activa) { v.play().catch(function () {}); } else { v.pause(); }
        }
      });
    }

    cards.forEach(function (c) {
      var v = c.querySelector('video');
      if (v) { v.removeAttribute('autoplay'); v.pause(); }
      c.addEventListener('mouseenter', function () { activar(c); });
      c.addEventListener('focusin', function () { activar(c); });
    });
    activar(cards[0]);

    var seccion = fila.closest('.prz-seccion') || document;
    var paso = function () { return cards[1] ? cards[1].getBoundingClientRect().width + 32 : 460; };
    var prev = seccion.querySelector('.prz-controles__prev .wp-block-button__link');
    var next = seccion.querySelector('.prz-controles__next .wp-block-button__link');
    if (prev) { prev.addEventListener('click', function (e) { e.preventDefault(); fila.scrollBy({ left: -paso(), behavior: 'smooth' }); }); }
    if (next) { next.addEventListener('click', function (e) { e.preventDefault(); fila.scrollBy({ left: paso(), behavior: 'smooth' }); }); }
  });
})();
