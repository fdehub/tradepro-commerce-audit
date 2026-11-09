<?php
/**
 * Template Name: 感谢页(Thank You)
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
$order_id   = absint( $_GET['order'] ?? ( $_GET['order_id'] ?? 0 ) );
$order_post = $order_id ? get_post( $order_id ) : null;
$currency   = tp_opt( 'tp_currency', '$' );

if ( ! $order_post || 'tp_order' !== $order_post->post_type ) :
?>
<div class="tp-page-wrapper" style="background:var(--tp-bg); color:var(--tp-text); min-height:75vh; padding:60px 20px; display:flex; align-items:center; justify-content:center;">
	<div class="container tp-thankyou" style="max-width:520px; margin:0 auto; background:var(--tp-bg-soft); border:1px solid rgba(128,128,128,0.2); border-radius:12px; padding:40px 30px; text-align:center; box-shadow:0 8px 30px rgba(0,0,0,0.12);">
		<div style="width:72px; height:72px; border-radius:50%; background:rgba(239,68,68,0.12); color:#ef4444; font-size:36px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; border:2px solid #ef4444;">
			!
		</div>
		<h1 style="font-size:22px; font-weight:800; color:var(--tp-text); margin:0 0 10px;">
			未找到相关订单信息
		</h1>
		<p style="color:var(--tp-muted); font-size:14px; margin:0 0 28px; line-height:1.6;">
			抱歉，系统中未查询到该笔有效订单。若您刚完成支付，可在个人中心查阅订单状态，或联系在线客服协助处理。
		</p>
		<div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
			<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/?tp_page=account' ) ); ?>" style="padding:10px 24px; font-size:13px; font-weight:600; border-radius:6px; text-decoration:none; border:1px solid rgba(128,128,128,0.3); color:var(--tp-text); background:transparent;">
				前往会员中心
			</a>
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>" style="padding:10px 24px; font-size:13px; font-weight:700; border-radius:6px; text-decoration:none; background:var(--tp-primary); color:var(--tp-primary-text); border:none; box-shadow:0 3px 12px rgba(var(--tp-primary-rgb),0.35);">
				返回商城选购
			</a>
		</div>
	</div>
</div>
<?php
get_footer();
exit;
endif;

$order_sn    = function_exists( 'tp_get_order_sn' ) ? tp_get_order_sn( $order_id ) : ( 'TP' . $order_id );
$order_total = get_post_meta( $order_id, '_tp_total', true );
$pay_method  = get_post_meta( $order_id, '_tp_pay_method', true ) ?: '';
$pay_name    = function_exists( 'tp_get_payment_method_name' ) ? tp_get_payment_method_name( $pay_method ) : $pay_method;
$tx_id       = get_post_meta( $order_id, '_tp_transaction_id', true ) ?: '';
$status      = get_post_meta( $order_id, '_tp_status', true ) ?: 'pending';
$is_paid     = in_array( $status, array( 'processing', 'shipped', 'completed' ), true );
?>
<div class="tp-page-wrapper" style="background:var(--tp-bg); color:var(--tp-text); min-height:75vh; padding:60px 20px; display:flex; align-items:center; justify-content:center;">
	<div class="container tp-thankyou" style="max-width:560px; margin:0 auto; background:var(--tp-bg-soft); border:1px solid rgba(128,128,128,0.2); border-radius:12px; padding:40px 30px; text-align:center; box-shadow:0 8px 30px rgba(0,0,0,0.12);">
		<div style="width:72px; height:72px; border-radius:50%; background:rgba(16,185,129,0.15); color:#10b981; font-size:36px; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; border:2px solid #10b981;">
			✓
		</div>
		<h1 style="font-size:24px; font-weight:800; color:var(--tp-text); margin:0 0 10px; letter-spacing:0.5px;">
			感谢您的订购！
		</h1>
		<p style="color:var(--tp-muted); font-size:14px; margin:0 0 20px; line-height:1.6;">
			您的订单已成功确认，订单编号为 <strong>#<?php echo esc_html( $order_sn ); ?></strong>。
			<?php if ( $order_total !== null && $order_total !== '' ) : ?>
				<br>实付总额：<strong style="color:var(--tp-price); font-size:16px;"><?php echo esc_html( $currency . number_format( (float) $order_total, 2 ) ); ?></strong>
			<?php endif; ?>
		</p>
		<div style="background:var(--tp-bg); border:1px solid rgba(128,128,128,0.15); border-radius:8px; padding:14px 18px; margin-bottom:28px; font-size:12.5px; color:var(--tp-text); opacity:0.9; text-align:left; line-height:1.8;">
			<div>💳 <strong>支付渠道：</strong><?php echo esc_html( $pay_name ?: '在线支付' ); ?></div>
			<div>📌 <strong>支付状态：</strong><?php echo $is_paid ? '<span style="color:#10b981; font-weight:700;">● 已支付 (等待商家发货)</span>' : '<span style="color:#f59e0b; font-weight:700;">● 待支付确认</span>'; ?></div>
			<?php if ( $tx_id ) : ?>
				<div>🧾 <strong>交易流水号：</strong><code style="font-family:monospace; color:#38bdf8;"><?php echo esc_html( $tx_id ); ?></code></div>
			<?php endif; ?>
			<div>🚚 <strong>物流保障：</strong>全单享受顺丰特快保价直达，48小时内从工坊发货。</div>
			<div>📧 <strong>确认通知：</strong>订单确认函与电子收据已同步发送至您的邮箱。</div>
		</div>
		<div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
			<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/?tp_page=account' ) ); ?>" style="padding:10px 24px; font-size:13px; font-weight:600; border-radius:6px; text-decoration:none; border:1px solid rgba(128,128,128,0.3); color:var(--tp-text); background:transparent;">
				查看订单状态
			</a>
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>" style="padding:10px 24px; font-size:13px; font-weight:700; border-radius:6px; text-decoration:none; background:var(--tp-primary); color:var(--tp-primary-text); border:none; box-shadow:0 3px 12px rgba(var(--tp-primary-rgb),0.35);">
				继续探索商城
			</a>
		</div>
	</div>
</div>
<?php get_footer(); ?>