<?php
/**
 * TradePro 商品快速预览模态弹窗 (Quick View Modal)
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<style id="tp-quickview-styles">
.tp-qv-overlay {
	display: none;
	position: fixed;
	inset: 0;
	background: rgba(15, 23, 42, 0.65);
	z-index: 99998;
	align-items: center;
	justify-content: center;
	backdrop-filter: blur(4px);
	-webkit-backdrop-filter: blur(4px);
	padding: 20px;
	box-sizing: border-box;
}
.tp-qv-box {
	background: var(--tp-bg, #ffffff);
	color: var(--tp-text, #0f172a);
	border-radius: 12px;
	width: 800px;
	max-width: 96vw;
	max-height: 90vh;
	box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
	border: 1px solid rgba(128, 128, 128, 0.2);
	position: relative;
	overflow: hidden;
	display: flex;
	flex-direction: column;
	animation: tpQvFadeIn 0.2s ease-out;
}
@keyframes tpQvFadeIn {
	from { opacity: 0; transform: scale(0.97) translateY(8px); }
	to { opacity: 1; transform: scale(1) translateY(0); }
}
.tp-qv-close {
	position: absolute;
	top: 14px;
	right: 18px;
	font-size: 26px;
	line-height: 1;
	color: var(--tp-text, #64748b);
	opacity: 0.6;
	cursor: pointer;
	z-index: 10;
	transition: opacity 0.2s, transform 0.2s;
	background: transparent;
	border: none;
	padding: 0;
}
.tp-qv-close:hover {
	opacity: 1;
	transform: scale(1.1);
}
.tp-qv-body {
	display: flex;
	overflow-y: auto;
	max-height: calc(90vh - 20px);
}
@media (max-width: 768px) {
	.tp-qv-body {
		flex-direction: column;
	}
}
.tp-qv-media {
	flex: 1;
	min-width: 320px;
	max-width: 380px;
	background: var(--tp-bg-soft, #f8fafc);
	position: relative;
	overflow: hidden;
	display: flex;
	align-items: center;
	justify-content: center;
}
@media (max-width: 768px) {
	.tp-qv-media {
		max-width: 100%;
		min-width: 100%;
		height: 280px;
	}
}
.tp-qv-media img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	display: block;
}
.tp-qv-info {
	flex: 1.2;
	padding: 28px 24px;
	display: flex;
	flex-direction: column;
	box-sizing: border-box;
}
.tp-qv-badge {
	display: inline-flex;
	align-items: center;
	gap: 4px;
	padding: 2px 8px;
	border-radius: 4px;
	font-size: 11px;
	font-weight: 700;
	background: #dcfce7;
	color: #15803d;
	margin-bottom: 12px;
	align-self: flex-start;
}
.tp-qv-title {
	margin: 0 0 10px;
	font-size: 20px;
	font-weight: 700;
	line-height: 1.35;
	color: var(--tp-text, #0f172a);
}
.tp-qv-title a {
	color: inherit;
	text-decoration: none;
}
.tp-qv-title a:hover {
	color: var(--tp-primary, #2563eb);
}
.tp-qv-price-wrap {
	display: flex;
	align-items: baseline;
	gap: 10px;
	margin-bottom: 14px;
}
.tp-qv-sale-price {
	font-size: 24px;
	font-weight: 800;
	color: var(--tp-price, #ef4444);
	font-family: 'Montserrat', sans-serif;
}
.tp-qv-regular-price {
	font-size: 14px;
	color: #94a3b8;
	text-decoration: line-through;
	font-family: 'Montserrat', sans-serif;
}
.tp-qv-meta {
	display: flex;
	gap: 16px;
	font-size: 12px;
	color: var(--tp-text, #64748b);
	opacity: 0.8;
	margin-bottom: 14px;
	padding-bottom: 12px;
	border-bottom: 1px solid rgba(128, 128, 128, 0.15);
}
.tp-qv-excerpt {
	font-size: 13px;
	line-height: 1.6;
	color: var(--tp-text, #475569);
	opacity: 0.9;
	margin: 0 0 18px;
	display: -webkit-box;
	-webkit-line-clamp: 3;
	-webkit-box-orient: vertical;
	overflow: hidden;
}
.tp-qv-specs {
	background: var(--tp-bg-soft, #f8fafc);
	padding: 10px 14px;
	border-radius: 6px;
	font-size: 12px;
	margin-bottom: 18px;
	display: flex;
	gap: 16px;
	flex-wrap: wrap;
}
.tp-qv-qty-wrap {
	display: flex;
	align-items: center;
	gap: 14px;
	margin-bottom: 22px;
}
.tp-qv-qty-label {
	font-size: 13px;
	font-weight: 600;
}
.tp-qv-qty-box {
	display: inline-flex;
	align-items: center;
	border: 1px solid rgba(128, 128, 128, 0.3);
	border-radius: 6px;
	overflow: hidden;
	height: 36px;
}
.tp-qv-qty-btn {
	background: var(--tp-bg-soft, #f8fafc);
	color: var(--tp-text, #0f172a);
	border: none;
	width: 34px;
	height: 100%;
	font-size: 16px;
	font-weight: bold;
	cursor: pointer;
	display: flex;
	align-items: center;
	justify-content: center;
	transition: background 0.15s;
}
.tp-qv-qty-btn:hover {
	background: rgba(128, 128, 128, 0.2);
}
.tp-qv-qty-input {
	width: 44px;
	height: 100%;
	border: none;
	border-left: 1px solid rgba(128, 128, 128, 0.2);
	border-right: 1px solid rgba(128, 128, 128, 0.2);
	text-align: center;
	font-size: 14px;
	font-weight: 600;
	background: var(--tp-bg, #ffffff);
	color: var(--tp-text, #0f172a);
	outline: none;
}
.tp-qv-actions {
	display: flex;
	gap: 12px;
	margin-top: auto;
}
.tp-qv-btn-cart {
	flex: 1.5;
	height: 44px;
	background: var(--tp-primary, #2563eb);
	color: var(--tp-primary-text, #ffffff);
	border: none;
	border-radius: 6px;
	font-size: 14px;
	font-weight: 700;
	cursor: pointer;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 6px;
	box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);
	transition: all 0.2s;
}
.tp-qv-btn-cart:hover {
	background: var(--tp-primary-dark, #1d4ed8);
	transform: translateY(-1px);
}
.tp-qv-btn-cart:disabled {
	opacity: 0.6;
	cursor: wait;
	transform: none;
}
.tp-qv-btn-detail {
	flex: 1;
	height: 44px;
	background: var(--tp-bg, #ffffff);
	color: var(--tp-text, #0f172a);
	border: 1px solid rgba(128, 128, 128, 0.3);
	border-radius: 6px;
	font-size: 13px;
	font-weight: 600;
	text-decoration: none;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 4px;
	transition: all 0.2s;
}
.tp-qv-btn-detail:hover {
	background: var(--tp-bg-soft, #f8fafc);
	border-color: rgba(128, 128, 128, 0.5);
}
.tp-qv-loading {
	padding: 60px 30px;
	text-align: center;
	font-size: 14px;
	color: var(--tp-text, #64748b);
	opacity: 0.8;
}
</style>

<div id="tp-quickview-modal" class="tp-qv-overlay" onclick="tpHandleQvBackdropClick(event);">
	<div class="tp-qv-box">
		<button type="button" class="tp-qv-close" onclick="tpCloseQuickView();" aria-label="关闭">&times;</button>
		
		<div id="tp-qv-loading-state" class="tp-qv-loading">
			<div style="font-size: 28px; margin-bottom: 8px;">⏳</div>
			<div>正在获取商品规格与详情...</div>
		</div>

		<div id="tp-qv-content-state" class="tp-qv-body" style="display:none;">
			<div class="tp-qv-media">
				<img id="tp-qv-img" src="" alt="商品预览图">
			</div>
			<div class="tp-qv-info">
				<span class="tp-qv-badge">✨ 官方现货直供</span>
				<h3 class="tp-qv-title"><a id="tp-qv-title-link" href="#" target="_blank"></a></h3>
				<div class="tp-qv-price-wrap">
					<span id="tp-qv-price" class="tp-qv-sale-price"></span>
					<span id="tp-qv-regular" class="tp-qv-regular-price" style="display:none;"></span>
				</div>
				<div class="tp-qv-meta">
					<span>商品编码：<strong id="tp-qv-sku">-</strong></span>
					<span>库存状态：<strong id="tp-qv-stock" style="color:#16a34a;">有货</strong></span>
				</div>
				<p id="tp-qv-desc" class="tp-qv-excerpt"></p>
				<div class="tp-qv-specs">
					<div>推荐颜色：<strong id="tp-qv-color" style="color:var(--tp-primary, #2563eb);">-</strong></div>
					<div>推荐规格：<strong id="tp-qv-size" style="color:var(--tp-primary, #2563eb);">-</strong></div>
				</div>
				<div class="tp-qv-qty-wrap">
					<span class="tp-qv-qty-label">选购数量：</span>
					<div class="tp-qv-qty-box">
						<button type="button" class="tp-qv-qty-btn" onclick="tpChangeQvQty(-1);">-</button>
						<input type="number" id="tp-qv-qty-input" class="tp-qv-qty-input" value="1" min="1" max="99" readonly>
						<button type="button" class="tp-qv-qty-btn" onclick="tpChangeQvQty(1);">+</button>
					</div>
				</div>
				<div class="tp-qv-actions">
					<button type="button" id="tp-qv-cart-submit" class="tp-qv-btn-cart" onclick="tpSubmitQvAddToCart();">
						<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
						<span>加入购物车</span>
					</button>
					<a id="tp-qv-detail-link" href="#" class="tp-qv-btn-detail" target="_blank">
						<span>完整详情</span> &rarr;
					</a>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
(function() {
	let currentQvProductId = 0;

	window.tpOpenQuickView = function(productId) {
		currentQvProductId = productId;
		const modal = document.getElementById('tp-quickview-modal');
		const loading = document.getElementById('tp-qv-loading-state');
		const content = document.getElementById('tp-qv-content-state');
		const submitBtn = document.getElementById('tp-qv-cart-submit');

		if (!modal) return;

		modal.style.display = 'flex';
		document.body.style.overflow = 'hidden';

		loading.style.display = 'block';
		content.style.display = 'none';
		if (submitBtn) {
			submitBtn.disabled = false;
			submitBtn.innerHTML = '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg><span>加入购物车</span>';
		}
		document.getElementById('tp-qv-qty-input').value = '1';

		const ajaxUrl = (typeof tpData !== 'undefined' && tpData.ajaxUrl) ? tpData.ajaxUrl : '/wp-admin/admin-ajax.php';
		const fd = new FormData();
		fd.append('action', 'tp_get_quick_view');
		fd.append('id', productId);

		fetch(ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
			.then(r => r.json())
			.then(res => {
				if (res.success && res.data) {
					const d = res.data;
					document.getElementById('tp-qv-img').src = d.thumb_url || '';
					document.getElementById('tp-qv-title-link').innerText = d.title || '';
					document.getElementById('tp-qv-title-link').href = d.permalink || '#';
					document.getElementById('tp-qv-detail-link').href = d.permalink || '#';

					document.getElementById('tp-qv-price').innerText = (d.currency || '$') + d.price;
					const regEl = document.getElementById('tp-qv-regular');
					if (d.regular_price && parseFloat(d.regular_price) > parseFloat(d.price)) {
						regEl.innerText = (d.currency || '$') + d.regular_price;
						regEl.style.display = 'inline';
					} else {
						regEl.style.display = 'none';
					}

					document.getElementById('tp-qv-sku').innerText = d.sku || '-';
					document.getElementById('tp-qv-stock').innerText = (d.stock > 0) ? ('现货 (' + d.stock + '件)') : '缺货';
					document.getElementById('tp-qv-desc').innerText = d.excerpt || '';
					document.getElementById('tp-qv-color').innerText = d.color || '默认';
					document.getElementById('tp-qv-size').innerText = d.size || '标配';

					loading.style.display = 'none';
					content.style.display = 'flex';
				} else {
					loading.innerHTML = '<div style="color:#ef4444; padding:20px;">⚠️ ' + (res.data?.message || '未能加载商品数据') + '</div>';
				}
			})
			.catch(err => {
				loading.innerHTML = '<div style="color:#ef4444; padding:20px;">⚠️ 网络异常，请稍后重试</div>';
			});
	};

	window.tpCloseQuickView = function() {
		const modal = document.getElementById('tp-quickview-modal');
		if (modal) modal.style.display = 'none';
		document.body.style.overflow = '';
	};

	window.tpHandleQvBackdropClick = function(e) {
		if (e.target && e.target.id === 'tp-quickview-modal') {
			window.tpCloseQuickView();
		}
	};

	window.tpChangeQvQty = function(delta) {
		const input = document.getElementById('tp-qv-qty-input');
		if (!input) return;
		let val = parseInt(input.value, 10) || 1;
		val = Math.max(1, Math.min(99, val + delta));
		input.value = val;
	};

	window.tpSubmitQvAddToCart = function() {
		if (!currentQvProductId) return;
		const submitBtn = document.getElementById('tp-qv-cart-submit');
		const qtyInput = document.getElementById('tp-qv-qty-input');
		const qty = parseInt(qtyInput ? qtyInput.value : 1, 10) || 1;

		if (submitBtn) {
			submitBtn.disabled = true;
			submitBtn.innerText = '正在加入...';
		}

		const ajaxUrl = (typeof tpData !== 'undefined' && tpData.ajaxUrl) ? tpData.ajaxUrl : '/wp-admin/admin-ajax.php';
		const nonce = (typeof tpData !== 'undefined' && tpData.nonce) ? tpData.nonce : '';

		const fd = new FormData();
		fd.append('action', 'tp_add_to_cart');
		fd.append('nonce', nonce);
		fd.append('id', currentQvProductId);
		fd.append('qty', qty);

		fetch(ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
			.then(r => r.json())
			.then(res => {
				if (res.success) {
					document.querySelectorAll('[data-cart-count]').forEach(el => {
						el.textContent = res.data.count;
						if (res.data.count > 0 && el.style.display === 'none') el.style.display = '';
					});
					if (submitBtn) {
						submitBtn.innerHTML = '✓ 已加入购物袋';
					}
					if (typeof window.tpToast === 'function') {
						window.tpToast('🛍️ 已成功将 ' + qty + ' 件商品加入购物车！');
					}
					setTimeout(() => {
						window.tpCloseQuickView();
					}, 900);
				} else {
					alert(res.data?.msg || '加购失败，请稍后重试');
					if (submitBtn) {
						submitBtn.disabled = false;
						submitBtn.innerText = '加入购物车';
					}
				}
			})
			.catch(err => {
				alert('网络连接超时，请重试');
				if (submitBtn) {
					submitBtn.disabled = false;
					submitBtn.innerText = '加入购物车';
				}
			});
	};

	document.addEventListener('keydown', function(e) {
		if (e.key === 'Escape' || e.keyCode === 27) {
			const modal = document.getElementById('tp-quickview-modal');
			if (modal && modal.style.display === 'flex') {
				window.tpCloseQuickView();
			}
		}
	});

	document.addEventListener('click', function(e) {
		const btn = e.target.closest('[data-quick-view]');
		if (btn) {
			e.preventDefault();
			e.stopPropagation();
			const pid = btn.getAttribute('data-quick-view');
			if (pid) {
				window.tpOpenQuickView(pid);
			}
		}
	});
})();
</script>
