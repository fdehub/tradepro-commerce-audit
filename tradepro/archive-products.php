<?php
/**
 * TradePro 独立多端全部商品/商城归档页分流模板：
 * 1. 移动端 (Mobile Phone) & iPad 平板端 -> template-parts/mobile/view-category
 * 2. PC 桌面端 (Desktop Web) -> template-parts/desktop/view-shop-desktop
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

if ( tp_is_mobile() ) {
	get_template_part( 'template-parts/mobile/view', 'category' );
} else {
	get_template_part( 'template-parts/desktop/view-shop', 'desktop' );
}

get_footer();