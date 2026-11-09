<?php
/**
 * 询盘表单(无插件,邮件发送)
 */
if ( ! defined( 'ABSPATH' ) ) exit;
$args       = isset( $args ) && is_array( $args ) ? $args : array();
$preset     = $args['preset_product'] ?? ( isset( $_GET['product'] ) ? sanitize_text_field( $_GET['product'] ) : '' );
$show_ok    = isset( $_COOKIE['tp_inquiry_ok'] );
$show_err   = isset( $_COOKIE['tp_inquiry_error'] );
?>
<form class="tp-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<input type="hidden" name="action" value="tp_inquiry">
	<?php wp_nonce_field( 'tp_inquiry', 'tp_inquiry_nonce' ); ?>
	<input class="tp-hp" type="text" name="tp_website" value="" tabindex="-1" autocomplete="off">

	<?php if ( $show_ok ) : ?>
		<div class="tp-form-msg ok"><?php _e( '感谢您的留言！我们已收到您的咨询。', 'tradepro' ); ?></div>
	<?php elseif ( $show_err ) : ?>
		<div class="tp-form-msg err"><?php _e( '请填写所有必填信息。', 'tradepro' ); ?></div>
	<?php endif; ?>

	<label for="tp_name"><?php _e( '您的姓名 *', 'tradepro' ); ?></label>
	<input id="tp_name" type="text" name="tp_name" required>

	<label for="tp_email"><?php _e( '电子邮箱 *', 'tradepro' ); ?></label>
	<input id="tp_email" type="email" name="tp_email" required>

	<label for="tp_product"><?php _e( '咨询商品 / 留言主题', 'tradepro' ); ?></label>
	<input id="tp_product" type="text" name="tp_product" value="<?php echo esc_attr( $preset ); ?>">

	<label for="tp_message"><?php _e( '详细咨询内容 *', 'tradepro' ); ?></label>
	<textarea id="tp_message" name="tp_message" rows="6" required></textarea>

	<button type="submit" class="btn btn-primary"><?php _e( '立即提交咨询', 'tradepro' ); ?></button>
</form>