<?php
/**
 * TradePro 桌面端 (PC Web) 专属页头组件
 * 包含：黑色通告栏 + 玫红搜索/Logo栏 + 紫色分类吸顶导航
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$tp_announce = tp_opt( 'tp_announce', __( 'Free Shipping & GIFT with orders over $50', 'tradepro' ) );
$tp_cart_n   = tp_cart_count();
?>
<!-- 1. 黑色顶部通告栏 -->
<div class="tp-announce">
    <div class="container tp-announce-inner" style="display:flex; justify-content:space-between; width:100%;">
        <span class="tp-announce-left" style="text-align:left; font-size:11px; text-transform:uppercase; color:var(--tp-text); opacity:0.8;"><?php echo esc_html( $tp_announce ); ?></span>
        <span class="tp-announce-right" style="display:flex; gap:15px; font-size:11px; text-transform:uppercase; color:var(--tp-text); opacity:0.8;">
            <a href="javascript:void(0);" style="color:var(--tp-text); opacity:0.8; text-decoration:none;" onclick="toggleLiveChat();"><svg viewBox="0 0 24 24" width="12" height="12" style="fill:currentColor; vertical-align:middle; margin-right:4px;"><path d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 9h12v2H6V9zm8 5H6v-2h8v2zm4-6H6V6h12v2z"/></svg>在线客服</a>
            <a href="<?php echo esc_url( home_url( '/?tp_page=community' ) ); ?>" style="color:var(--tp-text); opacity:0.8; text-decoration:none;">✨ 种草社区</a>
            <a href="<?php echo esc_url( home_url( '/account/?tab=favorites' ) ); ?>" style="color:var(--tp-text); opacity:0.8; text-decoration:none;">💖 我的收藏/心愿单</a>
            <a href="<?php echo esc_url( home_url( '/?tp_page=account' ) ); ?>" style="color:var(--tp-text); opacity:0.8; text-decoration:none;"><svg viewBox="0 0 24 24" width="12" height="12" style="fill:currentColor; vertical-align:middle; margin-right:4px;"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>会员中心</a>
        </span>
    </div>
</div>

<!-- 2. Logo 与搜索栏 (纯白奢华风) -->
<header class="tp-header" style="position: relative !important; top: auto !important; z-index: 10; background: #ffffff; border-bottom: 1px solid #f1f5f9;">
    <div class="container tp-header-main" style="display:flex; justify-content:space-between; align-items:center; min-height:80px; padding:15px 20px;">
        <div class="tp-logo">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:flex; align-items:center; gap:10px; color:#0f172a; text-decoration:none;">
                <svg viewBox="0 0 24 24" width="36" height="36" style="fill:none; stroke:#0f172a; stroke-width:1.5;"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                <span style="font-size:28px; font-weight:300; letter-spacing:2px; color:#0f172a;"><?php echo esc_html( tp_opt( 'tp_desktop_logo_text', 'SPICYLINGERIE' ) ); ?></span>
            </a>
        </div>
        <form class="tp-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="position:relative; flex:2; max-width:600px; margin:0 auto;">
            <input type="search" name="s" placeholder="<?php echo esc_attr( tp_opt( 'tp_search_ph', '搜索您喜欢的商品...' ) ); ?>" value="<?php echo get_search_query(); ?>" style="width:100%; padding:10px 42px 10px 18px; border:1px solid #e2e8f0; border-radius:24px; font:inherit; background:#f1f5f9; color:#0f172a; outline:none; transition:all 0.2s;">
            <input type="hidden" name="post_type" value="products">
            <button type="submit" aria-label="Search" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; padding:0; display:flex; align-items:center;">
                <svg viewBox="0 0 24 24" width="18" height="18"><path fill="#64748b" d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 1 0-.7.7l.27.28v.79l5 4.99L20.49 19zm-6 0A4.5 4.5 0 1 1 14 9.5 4.5 4.5 0 0 1 9.5 14z"/></svg>
            </button>
        </form>
        <div class="tp-header-right">
            <a href="<?php echo esc_url( home_url( '/cart/' ) ); ?>" class="tp-header-cart" style="color:#0f172a; text-decoration:none; display:flex; align-items:center; gap:6px;">
                <span style="font-weight:500; font-size:14px;"><span class="tp-cart-count" data-cart-count style="background:transparent; font-size:16px; min-width:auto; height:auto; padding:0; color:#0f172a; font-weight:700;"><?php echo esc_html( $tp_cart_n ); ?></span> 件商品 <span style="margin:0 8px; color:#cbd5e1;">|</span></span>
                <svg viewBox="0 0 24 24" width="22" height="22" style="margin-right:2px; fill:#0f172a;"><path d="M19 6h-2c0-2.76-2.24-5-5-5S7 3.24 7 6H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-3c1.66 0 3 1.34 3 3H9c0-1.66 1.34-3 3-3zm7 17H5V8h14v12zm-7-8c-1.66 0-3-1.34-3-3H7c0 2.76 2.24 5 5 5s5-2.24 5-5h-2c0 1.66-1.34 3-3 3z"/></svg>
                <span style="font-weight:600; font-size:14px;">购物袋</span>
            </a>
        </div>
    </div>
</header>

<!-- 3. 文字分类导航条 (纯白高奢吸顶) -->
<nav class="tp-nav-wrap" style="position: sticky; top: 0; z-index: 9999; background: #ffffff; border-bottom: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
    <div class="container" style="position:relative">
        <button class="tp-nav-toggle" data-nav-toggle aria-label="Menu">&#9776;</button>
        <?php
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'tp-nav',
            'fallback_cb'    => 'tp_menu_fallback',
            'depth'          => 2,
        ) );
        ?>
    </div>
</nav>
