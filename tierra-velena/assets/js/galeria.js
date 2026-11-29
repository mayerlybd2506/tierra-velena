/*
 * Galería «Vélez en imágenes»: foto grande con cambio por desvanecimiento, miniaturas, flechas, teclado,
 * deslizamiento táctil y pausa. Sin dependencias. Respeta prefers-reduced-motion (sin avance automático).
 */
(function () {
	'use strict';
	var root = document.querySelector('[data-tv-carrusel]');
	if (!root) { return; }
	var slides = [].slice.call(root.querySelectorAll('.tv-slide'));
	var minis = [].slice.call(root.querySelectorAll('.tv-gal__mini button'));
	var lista = root.querySelector('.tv-gal__mini');
	var cap = root.querySelector('.tv-gal__cap');
	var num = root.querySelector('.tv-gal__num');
	var btnPausa = root.querySelector('.tv-gal__pausa');
	var n = slides.length;
	var act = 0, timer = null, sobre = false, pausado = false;
	var reducido = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Sincroniza diapositiva activa, miniaturas (aria-current), leyenda, contador y centra la miniatura activa. */
	function pintar() {
		slides.forEach(function (s, i) {
			s.classList.toggle('is-activa', i === act);
			s.setAttribute('aria-hidden', i === act ? 'false' : 'true');
		});
		minis.forEach(function (m, i) {
			m.classList.toggle('is-activa', i === act);
			m.setAttribute('aria-current', i === act ? 'true' : 'false');
		});
		if (cap) { cap.textContent = slides[act].getAttribute('data-cap') || ''; }
		if (num) { num.textContent = (act + 1) + ' / ' + n; }
		if (lista && minis[act]) {
			var m = minis[act];
			lista.scrollTo({ left: m.parentNode.offsetLeft - (lista.clientWidth - m.offsetWidth) / 2, behavior: reducido ? 'auto' : 'smooth' });
		}
	}
	function ir(i) { act = (i + n) % n; pintar(); }
	function parar() { if (timer) { clearInterval(timer); timer = null; } }
	/* Avance automático cada 6 s; no se activa con movimiento reducido, pausa manual, puntero (ratón) encima, una sola foto o pestaña oculta. */
	function auto() {
		parar();
		if (reducido || sobre || pausado || n < 2 || document.hidden) { return; }
		timer = setInterval(function () { ir(act + 1); }, 6000);
	}

	root.classList.add('is-listo');
	if (n < 2) { root.classList.add('is-simple'); pintar(); return; }

	minis.forEach(function (m, i) { m.addEventListener('click', function () { ir(i); auto(); }); });
	root.querySelector('.tv-gal__btn--prev').addEventListener('click', function () { ir(act - 1); auto(); });
	root.querySelector('.tv-gal__btn--next').addEventListener('click', function () { ir(act + 1); auto(); });
	if (btnPausa) {
		btnPausa.addEventListener('click', function () {
			pausado = !pausado;
			btnPausa.textContent = pausado ? '▶' : '❚❚';
			btnPausa.setAttribute('aria-label', pausado ? 'Reanudar el cambio automático' : 'Pausar el cambio automático');
			auto();
		});
	}
	root.addEventListener('keydown', function (e) {
		if (e.key === 'ArrowLeft') { ir(act - 1); } else if (e.key === 'ArrowRight') { ir(act + 1); }
	});
	/* Deslizamiento táctil: un desplazamiento horizontal mayor de 40 px cambia de foto. */
	var x0 = null;
	root.addEventListener('pointerdown', function (e) { x0 = e.clientX; });
	root.addEventListener('pointerup', function (e) {
		if (x0 === null) { return; }
		var dx = e.clientX - x0; x0 = null;
		if (Math.abs(dx) > 40) { ir(act + (dx < 0 ? 1 : -1)); auto(); }
	});
	/* Solo el ratón pausa al pasar por encima; un toque en el celular no debe detenerlo. */
	root.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { sobre = true; parar(); } });
	root.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') { sobre = false; auto(); } });
	root.addEventListener('focusin', function (e) { var t = e.target; if (t && t.matches && t.matches(':focus-visible')) { parar(); } });
	root.addEventListener('focusout', function () { auto(); });
	document.addEventListener('visibilitychange', auto);
	pintar(); auto();
}());
