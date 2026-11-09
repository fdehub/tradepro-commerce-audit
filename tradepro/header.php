<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$tp_primary   = tp_opt( 'tp_primary_color', '#111111' );
$tp_secondary = tp_opt( 'tp_secondary_color', '#ffffff' );
$tp_accent    = tp_opt( 'tp_accent_color', '#b91c1c' );
$tp_price     = tp_opt( 'tp_price_color', '#111111' );
$tp_bg        = tp_opt( 'tp_bg_color', '#ffffff' );
$tp_text      = tp_opt( 'tp_text_color', '#111827' );
$tp_bg_soft   = tp_opt( 'tp_bg_soft_color', '#f9fafb' );
$tp_primary_text = tp_opt( 'tp_primary_text_color', '#ffffff' );

// 计算 RGB 值以供半透明 rgba() 使用
if ( ! function_exists( 'tp_hex2rgb' ) ) {
    function tp_hex2rgb( $hex ) {
        $hex = ltrim( $hex, '#' );
        if ( strlen( $hex ) == 3 ) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if ( strlen( $hex ) == 6 ) {
            return hexdec( substr( $hex, 0, 2 ) ) . ', ' . hexdec( substr( $hex, 2, 2 ) ) . ', ' . hexdec( substr( $hex, 4, 2 ) );
        }
        return '17, 17, 17';
    }
}
$tp_primary_rgb   = tp_hex2rgb( $tp_primary );
$tp_secondary_rgb = tp_hex2rgb( $tp_secondary );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="referrer" content="no-referrer">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
<?php wp_head(); ?>
<style id="tp-theme-dynamic-colors">
:root {
    --tp-primary: <?php echo esc_attr( $tp_primary ); ?>;
    --tp-primary-text: <?php echo esc_attr( $tp_primary_text ); ?>;
    --tp-primary-rgb: <?php echo esc_attr( $tp_primary_rgb ); ?>;
    --tp-secondary: <?php echo esc_attr( $tp_secondary ); ?>;
    --tp-secondary-rgb: <?php echo esc_attr( $tp_secondary_rgb ); ?>;
    --tp-accent: <?php echo esc_attr( $tp_accent ); ?>;
    --tp-price: <?php echo esc_attr( $tp_price ); ?>;
    --tp-bg-override: <?php echo esc_attr( $tp_bg ); ?>;
    --tp-text-override: <?php echo esc_attr( $tp_text ); ?>;
    --tp-bg-soft-override: <?php echo esc_attr( $tp_bg_soft ); ?>;
}
:root {
    --tp-bg: var(--tp-bg-override) !important;
    --tp-text: var(--tp-text-override) !important;
    --tp-bg-soft: var(--tp-bg-soft-override) !important;
}

/* 🎨 全局 CSS 变量深度绑定 */
/* 1. PC 桌面端顶栏纯白高奢风 (Pure White Luxury) */
.tp-announce {
    background: #f8fafc !important;
    border-bottom: 1px solid #f1f5f9 !important;
}
.tp-announce-left {
    color: #64748b !important;
}
.tp-announce-right a {
    color: #64748b !important;
}
.tp-announce-right a:hover {
    color: #0f172a !important;
}
.tp-header {
    background: #ffffff !important;
    color: #0f172a !important;
    border-bottom: 1px solid #f1f5f9 !important;
}
.tp-header .tp-logo a,
.tp-header .tp-header-right a,
.tp-header .tp-cart-count {
    color: #0f172a !important;
}
.tp-header .tp-logo svg {
    stroke: #0f172a !important;
}
.tp-header .tp-header-right svg {
    fill: #0f172a !important;
}
.tp-search input {
    background: #f1f5f9 !important;
    border: 1px solid #e2e8f0 !important;
    color: #0f172a !important;
    border-radius: 24px !important;
    box-shadow: inset 0 1px 2px rgba(0,0,0,0.03) !important;
}
.tp-search input::placeholder {
    color: #94a3b8 !important;
}
.tp-search input:focus {
    background: #ffffff !important;
    border-color: #0f172a !important;
    box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08) !important;
}
.tp-search button svg {
    fill: #64748b !important;
}
.tp-search button:hover svg {
    fill: #0f172a !important;
}
.tp-nav-wrap {
    background: #ffffff !important;
    border-top: none !important;
    border-bottom: 1px solid #e2e8f0 !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04) !important;
}
.tp-nav > li > a {
    color: #334155 !important;
    transition: color 0.2s, background 0.2s !important;
}
.tp-nav > li > a:hover {
    color: #0f172a !important;
    background: #f8fafc !important;
}
.tp-nav > li.current-menu-item > a {
    color: #0f172a !important;
    background: #f8fafc !important;
    box-shadow: inset 0 -2px 0 #0f172a !important;
}
.tp-nav > li.menu-item-has-children > a::after {
    content: "▾";
    font-size: 10px;
    margin-left: 5px;
    opacity: 0.55;
    display: inline-block;
    vertical-align: 1px;
}
.tp-nav .sub-menu {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08) !important;
    border-top: 2px solid #0f172a !important;
    border-radius: 0 0 6px 6px !important;
    padding: 6px 0 !important;
}
.tp-nav .sub-menu li a {
    color: #475569 !important;
    padding: 8px 18px !important;
    font-size: 13px !important;
    white-space: nowrap !important;
}
.tp-nav .sub-menu li a:hover {
    color: #0f172a !important;
    background: #f8fafc !important;
}
.tp-nav-toggle {
    color: #0f172a !important;
}

/* 2. 核心交互按钮与图标 */
.tp-pdp-btn-buy, .tp-btn-primary, .tp-m-btn-buy, .tp-sku-btn-buy, .tp-flash-btn, .tp-newsletter-btn, .tp-sidebar-btn, .tp-add-to-bag {
    background: var(--tp-primary) !important;
    border-color: var(--tp-primary) !important;
    color: #ffffff !important;
}
.tp-pdp-btn-buy:hover, .tp-btn-primary:hover, .tp-add-to-bag:hover {
    opacity: 0.9 !important;
}

/* 3. 价格与强调标签 */
.tp-pdp-price, .tp-card-price, .tp-m-price, .tp-m-sku-price, .tp-price-highlight, .tp-sale-price {
    color: var(--tp-price) !important;
}
.tp-badge-sale, .tp-m-hero-tag, .tp-badge-primary {
    background: var(--tp-primary) !important;
    color: #ffffff !important;
}

/* 📱 响应式视图双保险：媒体查询兜底适配 (在手机宽度或移动设备上自动展示移动端视图) */
@media (max-width: 768px) {
    .tp-desktop-only { display: none !important; }
    .tp-mobile-only { display: block !important; }
}
@media (min-width: 769px) {
    body:not(.tp-device-mobile) .tp-mobile-only { display: none !important; }
    body:not(.tp-device-mobile) .tp-desktop-only { display: block !important; }
}
body.tp-device-mobile .tp-desktop-only { display: none !important; }
body.tp-device-mobile .tp-mobile-only { display: block !important; }

/* 4. 移动端与 iPad TabBar 激活态 */
.tp-m-tab-item.active {
    color: var(--tp-primary) !important;
}
.tp-m-tab-item.active .tp-m-tab-label {
    color: var(--tp-primary) !important;
}
.tp-m-tab-item.active svg,
.tp-m-tab-item.active .tp-m-tab-icon svg {
    fill: var(--tp-primary) !important;
}
.tp-m-tab-badge {
    background: var(--tp-accent) !important;
}
.tp-m-search-capsule:focus-within {
    border-color: var(--tp-primary) !important;
}

/* 5. 边栏与选项激活 */
.tp-sidebar-widget h3 {
    background: var(--tp-primary) !important;
}
.tp-option-btn.active {
    border-color: var(--tp-primary) !important;
    background: rgba(var(--tp-primary-rgb), 0.15) !important;
}
.tp-wishlist-btn {
    border-color: var(--tp-primary) !important;
    color: var(--tp-primary) !important;
}
.tp-rewards-card .tp-vip-badge {
    background: var(--tp-primary) !important;
    color: var(--tp-primary-text, #ffffff) !important;
}

/* 🔔 全局高级轻量级 Toast 提示 */
.tp-global-toast {
    position: fixed;
    top: 30px;
    left: 50%;
    transform: translate(-50%, -20px) scale(0.95);
    background: rgba(18, 18, 18, 0.92);
    color: #ffffff;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    padding: 12px 24px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.4;
    z-index: 99999999;
    opacity: 0;
    pointer-events: none;
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35), 0 4px 12px rgba(var(--tp-primary-rgb), 0.25);
    transition: opacity 0.25s cubic-bezier(0.16, 1, 0.3, 1), transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    max-width: 90vw;
    text-align: center;
}
.tp-global-toast.show {
    opacity: 1;
    transform: translate(-50%, 0) scale(1);
}

/* 🔘 全站轮播/相册左右切换按钮统一规范（与【继续选购】44px 纯白浮雕圆纽扣完全一致） */
.tp-carousel-arrow,
.hc-nav-btn,
.tp-gallery-arrow,
.ts-prev,
.ts-next {
    position: absolute !important;
    top: 40% !important;
    transform: translateY(-50%) !important;
    z-index: 25 !important;
    background: #ffffff !important;
    color: #111827 !important;
    border: 1px solid rgba(0, 0, 0, 0.12) !important;
    width: 44px !important;
    height: 44px !important;
    border-radius: 50% !important;
    cursor: pointer !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.28), 0 2px 6px rgba(0, 0, 0, 0.12) !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease !important;
    padding: 0 !important;
    line-height: 1 !important;
}
.tp-lovespicy-carousel .tp-carousel-arrow,
.tp-pdp-gallery .tp-gallery-arrow {
    top: 50% !important;
}
.tp-carousel-arrow:hover,
.hc-nav-btn:hover,
.tp-gallery-arrow:hover,
.ts-prev:hover,
.ts-next:hover {
    transform: translateY(-50%) scale(1.1) !important;
    background: #ffffff !important;
    color: var(--tp-primary) !important;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4) !important;
}
.tp-carousel-arrow:active,
.hc-nav-btn:active,
.tp-gallery-arrow:active,
.ts-prev:active,
.ts-next:active {
    transform: translateY(-50%) scale(0.95) !important;
}
.tp-carousel-arrow.prev,
.hc-prev,
.tp-gallery-arrow.prev,
.ts-prev {
    left: 8px !important;
}
.tp-carousel-arrow.next,
.hc-next,
.tp-gallery-arrow.next,
.ts-next {
    right: 8px !important;
}
.tp-carousel-arrow svg,
.hc-nav-btn svg,
.tp-gallery-arrow svg,
.ts-prev svg,
.ts-next svg {
    display: block !important;
    width: 22px !important;
    height: 22px !important;
    stroke: currentColor !important;
    stroke-width: 2.5 !important;
    pointer-events: none !important;
}
</style>
<script>
// 全局无阻塞轻提示 (Toast)
function tpToast(msg, duration = 2600) {
    let t = document.getElementById('tp-global-toast');
    if (!t) {
        t = document.createElement('div');
        t.id = 'tp-global-toast';
        t.className = 'tp-global-toast';
        document.body.appendChild(t);
    }
    t.innerHTML = msg;
    t.classList.add('show');
    clearTimeout(window._tpToastTimer);
    window._tpToastTimer = setTimeout(() => {
        t.classList.remove('show');
    }, duration);
}
// 移动端专用 Toast 别名兼容，防止排除 mobile-nav-bar 时在商详与结算页报 ReferenceError
function tpMToast(msg, duration = 2000) {
    const mt = document.getElementById('tp-m-toast');
    if (mt) {
        mt.innerText = msg;
        mt.classList.add('show');
        clearTimeout(window._tpMToastTimer);
        window._tpMToastTimer = setTimeout(() => {
            mt.classList.remove('show');
        }, duration);
    } else {
        tpToast(msg, duration);
    }
}
window.tpToast = tpToast;
window.tpMToast = tpMToast;
// 优雅拦截并替换全站原生丑陋的阻塞式 alert
window.alert = function(msg) {
    tpToast(msg);
};
</script>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
if ( ! tp_is_mobile() ) {
	$is_checkout = is_page_template( 'template-checkout.php' ) || ( isset( $_GET['tp_page'] ) && $_GET['tp_page'] === 'checkout' ) || ( trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) === 'checkout' );
	if ( $is_checkout ) {
		get_template_part( 'template-parts/desktop/header', 'checkout' );
	} else {
		get_template_part( 'template-parts/desktop/header', 'desktop' );
	}
}
?>
