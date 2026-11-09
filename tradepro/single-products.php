<?php
/**
 * TradePro 独立多端商品详情页分流模板：
 * 1. 移动端 (Mobile Phone) & iPad 平板端 -> template-parts/mobile/view-pdp
 * 2. PC 桌面端 (Desktop Web) -> template-parts/desktop/view-pdp-desktop
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

while ( have_posts() ) {
	the_post();
	if ( tp_is_mobile() ) {
		get_template_part( 'template-parts/mobile/view', 'pdp' );
	} else {
		get_template_part( 'template-parts/desktop/view-pdp', 'desktop' );
	}
}

get_footer();