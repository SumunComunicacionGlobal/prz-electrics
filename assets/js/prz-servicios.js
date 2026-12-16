/**
 * Inicio · «Energía, clima, seguridad y comunicaciones»: marca la tarjeta visible
 * y su ancla en la lista fija de la izquierda.
 */
(function () {
  var lista = document.querySelector('.prz-servicios-home__lista');
  if (!lista || !('IntersectionObserver' in window)) { return; }
  var items = Array.prototype.slice.call(lista.children);
  var anclas = document.querySelectorAll('.prz-anclas a');

  function marcar(li) {
    items.forEach(function (i) { i.classList.toggle('is-activo', i === li); });
    anclas.forEach(function (a) { a.classList.toggle('is-activo', a.getAttribute('href') === '#' + li.id); });
  }

  var obs = new IntersectionObserver(function (entradas) {
    entradas.forEach(function (e) { if (e.isIntersecting) { marcar(e.target); } });
  }, { rootMargin: '-45% 0px -45% 0px' });
  items.forEach(function (i) { obs.observe(i); });
  if (items[0]) { marcar(items[0]); }
})();
