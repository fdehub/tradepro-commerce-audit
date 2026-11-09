<?php
/*
Template Name: 联系我们(询盘)
*/
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
$preset = isset( $_GET['product'] ) ? sanitize_text_field( $_GET['product'] ) : '';
?>
<div class="tp-page-head">
	<?php tp_breadcrumb(); ?>
</div>
<section class="tp-section" id="contact">
	<div class="container">
		<div class="tp-section-head">
			<h2><?php _e( '联系我们', 'tradepro' ); ?></h2>
			<p><?php _e( '欢迎给我们留言，我们的专业客服团队将在第一时间与您联系！', 'tradepro' ); ?></p>
		</div>
		<?php get_template_part( 'template-parts/inquiry-form', null, array( 'preset_product' => $preset ) ); ?>
	</div>
</section>
<?php
get_footer();