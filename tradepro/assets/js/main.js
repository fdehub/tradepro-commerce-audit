(function () {
	'use strict';

	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

	/* 移动端导航 */
	var toggle = $('.tp-nav-toggle');
	var nav = $('.tp-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			nav.classList.toggle('open');
		});
	}

	/* 通用轮播(hero / 产品横滑) */
	$$('[data-carousel]').forEach(function (root) {
		var track = $('[data-carousel-track]', root);
		if (!track) return;
		var isHero = root.classList.contains('tp-hero');
		var index = 0;
		var slides = $$('.tp-hero-slide', root).length;
		var dotsWrap = $('[data-carousel-dots]', root);
		var autoplay = null;

		if (isHero && dotsWrap && slides > 1) {
			for (var i = 0; i < slides; i++) {
				var d = document.createElement('button');
				d.className = 'tp-hero-dot' + (i === 0 ? ' active' : '');
				d.setAttribute('aria-label', 'Slide ' + (i + 1));
				(function (n) {
					d.addEventListener('click', function () {
						stopAuto();
						go(n);
						startAuto();
					});
				})(i);
				dotsWrap.appendChild(d);
			}
		}

		function go(n) {
			if (isHero) {
				index = (n + slides) % slides;
				track.style.transition = 'transform 0.3s ease-out';
				track.style.transform = 'translateX(-' + index * 100 + '%)';
				if (dotsWrap) {
					$$('.tp-hero-dot', dotsWrap).forEach(function (d, i) {
						d.classList.toggle('active', i === index);
					});
				}
			} else {
				var step = track.children[0] ? track.children[0].offsetWidth + 20 : 300;
				track.scrollBy({ left: n * step, behavior: 'smooth' });
			}
		}

		function startAuto() {
			if (!isHero || slides < 2) return;
			stopAuto();
			autoplay = setInterval(function () { go(index + 1); }, 6000);
		}
		function stopAuto() {
			if (autoplay) { clearInterval(autoplay); autoplay = null; }
		}

		var prev = $('[data-carousel-prev]', root);
		var next = $('[data-carousel-next]', root);
		if (prev) prev.addEventListener('click', function () { stopAuto(); if(isHero) go(index - 1); else go(-1); startAuto(); });
		if (next) next.addEventListener('click', function () { stopAuto(); if(isHero) go(index + 1); else go(1); startAuto(); });
		root.addEventListener('mouseenter', stopAuto);
		root.addEventListener('mouseleave', startAuto);
		startAuto();

		if (isHero && slides > 1) {
			var isDragging = false;
			var startX = 0;
			var diffX = 0;

			function touchStart(e) {
				isDragging = true;
				startX = e.type.includes('mouse') ? e.pageX : e.touches[0].clientX;
				diffX = 0;
				stopAuto();
				track.style.transition = 'none';
			}

			function touchMove(e) {
				if (!isDragging) return;
				var currentX = e.type.includes('mouse') ? e.pageX : e.touches[0].clientX;
				diffX = currentX - startX;
				var diffPercent = (diffX / root.offsetWidth) * 100;
				var currentTranslatePercent = -(index * 100) + diffPercent;
				track.style.transform = 'translateX(' + currentTranslatePercent + '%)';
			}

			function touchEnd(e) {
				if (!isDragging) return;
				isDragging = false;
				var threshold = root.offsetWidth / 5;
				if (diffX < -threshold) go(index + 1);
				else if (diffX > threshold) go(index - 1);
				else go(index);
				startAuto();
			}

			track.addEventListener('mousedown', touchStart);
			track.addEventListener('touchstart', touchStart, {passive: true});
			window.addEventListener('mouseup', touchEnd);
			window.addEventListener('touchend', touchEnd);
			track.addEventListener('mousemove', touchMove);
			track.addEventListener('touchmove', touchMove, {passive: true});
			$$('img', track).forEach(function(img) {
				img.addEventListener('dragstart', function(e) { e.preventDefault(); });
			});
			track.style.cursor = 'grab';
			track.addEventListener('mousedown', function() { track.style.cursor = 'grabbing'; });
			window.addEventListener('mouseup', function() { track.style.cursor = 'grab'; });
		}
	});

	/* 数量加减 */
	$$('.tp-qty').forEach(function (qty) {
		var input = $('[data-qty-input]', qty);
		var dec = $('[data-qty-dec]', qty);
		var inc = $('[data-qty-inc]', qty);
		if (!input) return;
		if (dec) dec.addEventListener('click', function () {
			input.value = Math.max(1, parseInt(input.value, 10) - 1);
		});
		if (inc) inc.addEventListener('click', function () {
			input.value = Math.min(99, parseInt(input.value, 10) + 1);
		});
	});

	/* 加购 AJAX */
	$$('[data-add-to-cart]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			if (btn.disabled) return;
			var id = btn.getAttribute('data-add-to-cart');
			var qty = 1;
			if (btn.hasAttribute('data-qty-sync')) {
				var q = $('.tp-qty-custom [data-qty-input]') || $('.tp-qty [data-qty-input]') || $('[data-qty-input]');
				if (q) qty = Math.max(1, parseInt(q.value, 10) || 1);
			}
			var origText = btn.textContent;
			btn.disabled = true;
			btn.textContent = '正在加入...';

			var fd = new FormData();
			fd.append('action', 'tp_add_to_cart');
			fd.append('nonce', tpData.nonce);
			fd.append('id', id);
			fd.append('qty', qty);
			fetch(tpData.ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (res) {
					if (res.success) {
						$$('[data-cart-count]').forEach(function (el) { 
							el.textContent = res.data.count; 
							if (res.data.count > 0 && el.style.display === 'none') el.style.display = '';
						});
						btn.textContent = '✓ 已加入购物袋';
						if (typeof window.tpToast === 'function') {
							window.tpToast('🛍️ 已成功将 ' + qty + ' 件商品加入购物车！');
						}
					} else {
						btn.textContent = res.data.msg || '加购失败';
						if (typeof window.tpToast === 'function') {
							window.tpToast('❌ 加购失败: ' + (res.data && res.data.msg ? res.data.msg : '请重试'));
						}
					}
					setTimeout(function () {
						btn.textContent = origText;
						btn.disabled = false;
					}, 1500);
				})
				.catch(function () {
					btn.textContent = '网络异常';
					if (typeof window.tpToast === 'function') {
						window.tpToast('❌ 网络连接异常，请重试');
					}
					setTimeout(function () {
						btn.textContent = origText;
						btn.disabled = false;
					}, 1500);
				});
		});
	});

	/* 购物车页操作 */
	$$('[data-cart-op]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var id = btn.getAttribute('data-product');
			var op = btn.getAttribute('data-cart-op');
			var fd = new FormData();
			fd.append('action', 'tp_cart_update');
			fd.append('nonce', tpData.nonce);
			fd.append('id', id);
			fd.append('op', op);
			fetch(tpData.ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (res) {
					if (!res.success) return;
					$$('[data-cart-count]').forEach(function (el) { el.textContent = res.data.count; });
					var totalEl = $('[data-cart-total]');
					if (totalEl) totalEl.textContent = '$' + Number(res.data.total).toFixed(2);
					var row = $('[data-cart-row="' + id + '"]');
					if (row) {
						if (op === 'remove') {
							row.remove();
						} else {
							var input = $('input[type="number"]', row);
							if (input) input.value = res.data.count ? input.value : '';
							row.remove();
							location.reload();
						}
					}
					if (res.data.count === 0) location.reload();
				});
		});
	});

	/* 页面滚动时黑色通告+玫红搜索全隐藏，紫色分类导航完美吸顶 */
	var navWrap = document.querySelector('.tp-nav-wrap');
	var header = document.querySelector('.tp-header');
	
	window.addEventListener('scroll', function () {
		if (!navWrap) return;
		var offset = header ? (header.offsetTop + header.offsetHeight) : 120;
		if (window.scrollY >= offset) {
			navWrap.classList.add('is-fixed-top');
		} else {
			navWrap.classList.remove('is-fixed-top');
		}
	}, { passive: true });
})();