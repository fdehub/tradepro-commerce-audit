<?php
/**
 * TradePro 桌面端 (PC Web) 专属极简结账页头 (Distraction-Free Checkout Header)
 * 仅保留清晰品牌 Logo 与安全认证徽章，彻底剥离搜索框与分类导航，提升成单转化率
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<header class="tp-header tp-checkout-minimal-header" style="position: relative !important; top: auto !important; z-index: 10; border-bottom: 1px solid rgba(128,128,128,0.2);">
    <div class="container" style="display:flex; align-items:center; justify-content:space-between; padding:18px 20px;">
        <!-- 品牌 Logo -->
        <div class="tp-logo" style="flex:auto;">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:inline-flex; align-items:center; gap:10px; color:var(--tp-primary-text); text-decoration:none;">
                <svg viewBox="0 0 24 24" width="34" height="34" style="fill:none; stroke:currentColor; stroke-width:1.5;"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                <span style="font-size:26px; font-weight:300; letter-spacing:2px; color:var(--tp-primary-text);"><?php echo esc_html( tp_opt( 'tp_desktop_logo_text', 'SPICYLINGERIE' ) ); ?></span>
            </a>
        </div>

        <!-- 结算安全保证徽章 (Security Assurance Badge) -->
        <div style="display:flex; align-items:center; gap:20px; font-size:13px; color:var(--tp-primary-text); opacity:0.9;">
            <div style="display:inline-flex; align-items:center; gap:6px;">
                <span style="font-size:15px;">🔒</span>
                <span style="font-weight:600;">256-Bit SSL 隐私加密支付</span>
            </div>
            <div style="display:inline-flex; align-items:center; gap:6px;">
                <span style="font-size:15px;">🛡️</span>
                <span style="font-weight:600;">100% 官方正品·顺丰保价</span>
            </div>
            <a href="<?php echo esc_url( home_url( '/cart/' ) ); ?>" style="color:var(--tp-primary-text); text-decoration:underline; font-size:12px; margin-left:10px; opacity:0.8;">返回购物车修改</a>
        </div>
    </div>
</header>
