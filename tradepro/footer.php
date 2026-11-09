<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! tp_is_mobile() ) {
	// 🖥️ PC 桌面端专属大页脚
	get_template_part( 'template-parts/desktop/footer', 'desktop' );
} else {
	// 📱 移动端 / iPad 平板端专属底部导航与半屏抽屉
	if ( ! is_singular( 'products' ) && ! is_page_template( 'template-checkout.php' ) && ! ( isset( $_GET['tp_page'] ) && $_GET['tp_page'] === 'checkout' ) ) {
		get_template_part( 'template-parts/mobile/mobile', 'nav-bar' );
	}
	get_template_part( 'template-parts/mobile/mobile', 'sku-drawer' );
	get_template_part( 'template-parts/mobile/mobile', 'publish-drawer' );
}

get_template_part( 'template-parts/live-chat' );
get_template_part( 'template-parts/auth-modal' );
get_template_part( 'template-parts/quick-view-modal' );

wp_footer();
?>
</body>
</html>