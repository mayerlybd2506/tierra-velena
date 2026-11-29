/*
 * Tierra Veleña – menú móvil y panel de búsqueda (sin dependencias).
 * Alterna aria-expanded en los botones, cierra ambos con Escape y evita enviar campos vacíos del buscador.
 */
(function () {
	'use strict';

	var burger = document.querySelector('.tv-burger');
	var nav = document.getElementById('tv-nav');
	var sbtn = document.getElementById('tv-abrir-busqueda');
	var panel = document.getElementById('tv-buscapanel');

	function setMenu(abrir) {
		if (!burger || !nav) { return; }
		burger.setAttribute('aria-expanded', abrir ? 'true' : 'false');
		nav.classList.toggle('is-abierto', abrir);
	}

	function setBusqueda(abrir) {
		if (!sbtn || !panel) { return; }
		sbtn.setAttribute('aria-expanded', abrir ? 'true' : 'false');
		panel.hidden = !abrir;
		if (abrir) {
			var q = document.getElementById('tv-q');
			if (q) { q.focus(); }
		}
	}

	if (burger) {
		burger.addEventListener('click', function () {
			setMenu(burger.getAttribute('aria-expanded') !== 'true');
		});
	}
	if (sbtn) {
		sbtn.addEventListener('click', function () {
			setBusqueda(sbtn.getAttribute('aria-expanded') !== 'true');
		});
	}
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			setMenu(false);
			setBusqueda(false);
		}
	});

	/* El buscador del catálogo no envía campos vacíos (URLs limpias). */
	document.addEventListener('submit', function (ev) {
		var f = ev.target;
		if (!f || !f.classList || !f.classList.contains('tv-buscador')) { return; }
		Array.prototype.forEach.call(f.elements, function (el) {
			if (el.name && el.type !== 'hidden' && !el.value) { el.disabled = true; }
		});
	});
})();
