<?php
/**
 * Template Name: 电商首页(Home)
 * TradePro 独立多端首页分流模板：
 * 1. 移动端 (Mobile Phone) & iPad 平板端 -> template-parts/mobile/view-*
 * 2. PC 桌面端 (Desktop Web) -> template-parts/desktop/view-home-desktop
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

if ( tp_is_mobile() ) {
    $m_tab  = isset( $_GET['tp_m_tab'] ) ? sanitize_text_field( $_GET['tp_m_tab'] ) : '';
    $m_page = isset( $_GET['tp_page'] ) ? sanitize_text_field( $_GET['tp_page'] ) : '';
    
    if ( $m_tab === 'category' ) {
        get_template_part( 'template-parts/mobile/view', 'category' );
    } elseif ( $m_page === 'community' || $m_tab === 'community' ) {
        get_template_part( 'template-parts/mobile/view', 'community' );
    } elseif ( $m_page === 'cart' || $m_tab === 'cart' ) {
        get_template_part( 'template-parts/mobile/view', 'cart' );
    } elseif ( $m_page === 'account' || $m_tab === 'account' ) {
        get_template_part( 'template-parts/mobile/view', 'account' );
    } else {
        get_template_part( 'template-parts/mobile/view', 'home' );
    }
} else {
    get_template_part( 'template-parts/desktop/view-home', 'desktop' );
}

get_footer();