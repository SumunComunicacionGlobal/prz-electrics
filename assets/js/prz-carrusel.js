/**
 * Carrusel de bucles (.wp-block-query.prz-carrusel), sin dependencias.
 *
 * - Fila con desplazamiento horizontal nativo (trackpad, rueda con Mayús, táctil
 *   y arrastre con ratón) y ajuste al centro de cada tarjeta (scroll-snap).
 * - Sin clones: se muestran solo las tarjetas que devuelve el bucle.
 * - Arranca con la tarjeta central en el centro de la pantalla.
 * - Autoplay: avanza una tarjeta cada 4 s y al llegar a la última vuelve a la primera.
 *   Se pausa al pasar el ratón, al tocar o enfocar el carrusel y cuando no está a la vista;
 *   no se activa con «reducir movimiento».
 * - Flechas: botones .prz-carrusel__prev / .prz-carrusel__next de la misma sección.
 */
(function () {
	'use strict';

	var INTERVALO = 4000;
	var reducirMovimiento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function iniciar(query) {
		var lista = query.querySelector(':scope > .wp-block-post-template');
		if (!lista) {
			return;
		}
		var items = Array.prototype.slice.call(lista.children);
		if (items.length < 2) {
			return;
		}

		var seccion = query.closest('.prz-seccion') || query.parentElement;
		var prev = seccion.querySelector('.prz-carrusel__prev .wp-block-button__link');
		var next = seccion.querySelector('.prz-carrusel__next .wp-block-button__link');

		// Índice de la tarjeta más cercana al centro de la fila.
		function actual() {
			var centro = lista.scrollLeft + lista.clientWidth / 2;
			var mejor = 0;
			var distancia = Infinity;
			items.forEach(function (item, i) {
				var d = Math.abs(item.offsetLeft + item.offsetWidth / 2 - centro);
				if (d < distancia) {
					distancia = d;
					mejor = i;
				}
			});
			return mejor;
		}

		function ir(i, suave) {
			var item = items[(i + items.length) % items.length];
			lista.scrollTo({
				left: item.offsetLeft + item.offsetWidth / 2 - lista.clientWidth / 2,
				behavior: suave && !reducirMovimiento ? 'smooth' : 'auto'
			});
		}

		// Posición inicial: la tarjeta central, centrada.
		ir(Math.floor((items.length - 1) / 2), false);

		// Flechas
		if (prev) {
			prev.addEventListener('click', function (e) {
				e.preventDefault();
				ir(actual() - 1, true);
				reiniciar();
			});
		}
		if (next) {
			next.addEventListener('click', function (e) {
				e.preventDefault();
				ir(actual() + 1, true);
				reiniciar();
			});
		}

		// Arrastre con ratón (el táctil y el trackpad ya desplazan de forma nativa).
		var arrastrando = false;
		var movido = false;
		var inicioX = 0;
		var inicioScroll = 0;

		lista.addEventListener('pointerdown', function (e) {
			if (e.pointerType !== 'mouse' || e.button !== 0) {
				return;
			}
			arrastrando = true;
			movido = false;
			inicioX = e.clientX;
			inicioScroll = lista.scrollLeft;
		});
		window.addEventListener('pointermove', function (e) {
			if (!arrastrando) {
				return;
			}
			var dx = e.clientX - inicioX;
			if (!movido && Math.abs(dx) > 5) {
				movido = true;
				lista.classList.add('is-arrastrando');
			}
			if (movido) {
				lista.scrollLeft = inicioScroll - dx;
			}
		});
		window.addEventListener('pointerup', function () {
			if (!arrastrando) {
				return;
			}
			arrastrando = false;
			if (movido) {
				lista.classList.remove('is-arrastrando');
				ir(actual(), true);
				reiniciar();
			}
		});
		// Tras arrastrar, que soltar sobre una tarjeta no abra su enlace.
		lista.addEventListener('click', function (e) {
			if (movido) {
				e.preventDefault();
				e.stopPropagation();
				movido = false;
			}
		}, true);

		// Autoplay
		if (reducirMovimiento) {
			return;
		}
		var temporizador = null;
		var pausado = false;
		var visible = false;

		function parar() {
			clearInterval(temporizador);
			temporizador = null;
		}
		function arrancar() {
			parar();
			if (pausado || !visible) {
				return;
			}
			temporizador = setInterval(function () {
				var i = actual();
				ir(i >= items.length - 1 ? 0 : i + 1, true);
			}, INTERVALO);
		}
		function reiniciar() {
			arrancar();
		}

		query.addEventListener('mouseenter', function () { pausado = true; parar(); });
		query.addEventListener('mouseleave', function () { pausado = false; arrancar(); });
		query.addEventListener('focusin', function () { pausado = true; parar(); });
		query.addEventListener('focusout', function () { pausado = false; arrancar(); });
		lista.addEventListener('touchstart', function () { parar(); }, { passive: true });
		lista.addEventListener('touchend', function () { arrancar(); }, { passive: true });

		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entradas) {
				visible = entradas[0].isIntersecting;
				arrancar();
			}, { threshold: 0.3 }).observe(lista);
		} else {
			visible = true;
			arrancar();
		}
	}

	function init() {
		document.querySelectorAll('.wp-block-query.prz-carrusel').forEach(iniciar);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
