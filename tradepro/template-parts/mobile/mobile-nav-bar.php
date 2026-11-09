<?php
/**
 * TradePro 移动端 5 大固定底栏导航 (Dark Luxury Bottom TabBar)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$current_page = isset( $_GET['tp_page'] ) ? sanitize_text_field( $_GET['tp_page'] ) : '';
$current_m_tab = isset( $_GET['tp_m_tab'] ) ? sanitize_text_field( $_GET['tp_m_tab'] ) : '';

$active_tab = 'home';
if ( is_front_page() && empty( $current_m_tab ) && empty( $current_page ) ) {
    $active_tab = 'home';
} elseif ( $current_m_tab === 'category' || is_tax( 'pcategory' ) || is_post_type_archive( 'products' ) ) {
    $active_tab = 'category';
} elseif ( $current_m_tab === 'community' || $current_page === 'community' ) {
    $active_tab = 'community';
} elseif ( $current_m_tab === 'cart' || $current_page === 'cart' ) {
    $active_tab = 'cart';
} elseif ( $current_m_tab === 'account' || $current_page === 'account' ) {
    $active_tab = 'account';
}
$nav_home_label      = tp_opt( 'tp_m_nav_home_label', '首页' );
$nav_cat_label       = tp_opt( 'tp_m_nav_cat_label', '分类' );
$nav_community_label = tp_opt( 'tp_m_nav_community_label', '种草' );
$nav_cart_label      = tp_opt( 'tp_m_nav_cart_label', '购物车' );
$nav_user_label      = tp_opt( 'tp_m_nav_user_label', '我的' );
?>
<nav class="tp-m-tabbar" id="tp-mobile-tabbar">
    <!-- 1. 首页 -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tp-m-tab-item <?php echo $active_tab === 'home' ? 'active' : ''; ?>">
        <div class="tp-m-tab-icon">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
        </div>
        <span class="tp-m-tab-label"><?php echo esc_html( $nav_home_label ); ?></span>
    </a>

    <!-- 2. 分类 -->
    <a href="<?php echo esc_url( home_url( '/?tp_m_tab=category' ) ); ?>" class="tp-m-tab-item <?php echo $active_tab === 'category' ? 'active' : ''; ?>">
        <div class="tp-m-tab-icon">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M4 8h4V4H4v4zm6 12h4v-4h-4v4zm-6 0h4v-4H4v4zm0-6h4v-4H4v4zm6 0h4v-4h-4v4zm6-10v4h4V4h-4zm-6 4h4V4h-4v4zm6 6h4v-4h-4v4zm0 6h4v-4h-4v4z"/></svg>
        </div>
        <span class="tp-m-tab-label"><?php echo esc_html( $nav_cat_label ); ?></span>
    </a>

    <!-- 3. 种草社区 -->
    <a href="<?php echo esc_url( home_url( '/?tp_page=community' ) ); ?>" class="tp-m-tab-item <?php echo $active_tab === 'community' ? 'active' : ''; ?>">
        <div class="tp-m-tab-icon">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </div>
        <span class="tp-m-tab-label"><?php echo esc_html( $nav_community_label ); ?></span>
    </a>

    <!-- 4. 购物车 -->
    <a href="<?php echo esc_url( home_url( '/?tp_page=cart' ) ); ?>" class="tp-m-tab-item <?php echo $active_tab === 'cart' ? 'active' : ''; ?>">
        <div class="tp-m-tab-icon" style="position:relative;">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
            <?php 
            $cart_count = tp_cart_count();
            if ( $cart_count > 0 ) : ?>
                <span class="tp-m-tab-badge" id="tp-mobile-cart-badge" data-cart-count><?php echo esc_html( $cart_count ); ?></span>
            <?php else: ?>
                <span class="tp-m-tab-badge" id="tp-mobile-cart-badge" data-cart-count style="display:none;">0</span>
            <?php endif; ?>
        </div>
        <span class="tp-m-tab-label"><?php echo esc_html( $nav_cart_label ); ?></span>
    </a>

    <!-- 5. 个人中心 -->
    <a href="<?php echo esc_url( home_url( '/?tp_page=account' ) ); ?>" class="tp-m-tab-item <?php echo $active_tab === 'account' ? 'active' : ''; ?>">
        <div class="tp-m-tab-icon">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
        </div>
        <span class="tp-m-tab-label"><?php echo esc_html( $nav_user_label ); ?></span>
    </a>
</nav>

<div id="tp-m-toast" class="tp-m-toast"></div>
<script>
function tpMToast(msg, duration = 2000) {
    const t = document.getElementById('tp-m-toast');
    if (!t) return;
    t.innerText = msg;
    t.classList.add('show');
    setTimeout(() => {
        t.classList.remove('show');
    }, duration);
}
</script>
