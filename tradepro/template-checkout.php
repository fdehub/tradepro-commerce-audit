<?php
/**
 * Template Name: 结账(Checkout)
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>

<!-- 移动端专属确认订单与结算视图 (Daisy 原型体系) -->
<div class="tp-mobile-only">
	<?php get_template_part( 'template-parts/mobile/view', 'checkout' ); ?>
</div>

<!-- 桌面端专属结账视图 -->
<div class="tp-desktop-only">
<?php
$cart = tp_cart_get();
$show_err = isset( $_COOKIE['tp_checkout_error'] );
?>
<div class="container tp-checkout tp-checkout-page">
	<h1>确认订单与结算</h1>

	<?php if ( empty( $cart ) ) : ?>
		<p style="text-align:center;color:var(--tp-muted);padding:50px 0">您的购物车暂无商品，请先挑选商品再结算。</p>
		<div style="text-align:center">
			<a class="btn btn-primary" href="<?php echo esc_url( tp_get_shop_url() ); ?>">去商城选购</a>
		</div>
	<?php else : ?>
		<style>
		.tp-checkout-page {
			max-width: 1200px;
			margin: 30px auto 60px;
			padding: 0 15px;
		}
		.tp-checkout-page h1 {
			text-align: center;
			margin-bottom: 28px;
			text-transform: uppercase;
			letter-spacing: 1.5px;
			font-size: 26px;
			font-weight: 800;
			color: var(--tp-text);
		}
		.tp-co-layout {
			display: grid;
			grid-template-columns: 1.55fr 1fr;
			gap: 32px;
			align-items: start;
		}
		.tp-co-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 28px 30px;
			box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
		}
		.tp-co-card label {
			display: block;
			font-size: 13px;
			font-weight: 600;
			color: #1e293b;
			margin-bottom: 7px;
			margin-top: 15px;
		}
		.tp-co-card label:first-of-type {
			margin-top: 0;
		}
		.tp-co-input {
			width: 100% !important;
			background: #f8fafc !important;
			color: #0f172a !important;
			border: 1.5px solid #cbd5e1 !important;
			border-radius: 8px !important;
			padding: 12px 14px !important;
			font-size: 14px !important;
			line-height: 1.5 !important;
			box-sizing: border-box !important;
			transition: all 0.2s ease !important;
			font-family: inherit !important;
		}
		.tp-co-input:focus {
			background: #ffffff !important;
			border-color: #2563eb !important;
			box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15) !important;
			outline: none !important;
		}
		.tp-co-input::placeholder {
			color: #94a3b8 !important;
			opacity: 1 !important;
		}
		.tp-pay-method-pill {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			cursor: pointer;
			background: #f8fafc;
			padding: 10px 16px;
			border: 1.5px solid #e2e8f0;
			color: #334155;
			border-radius: 8px;
			font-weight: 600;
			font-size: 13px;
			margin-bottom: 0;
			transition: all 0.2s ease;
			user-select: none;
		}
		.tp-pay-method-pill:hover,
		.tp-pay-method-pill.active {
			border-color: #2563eb;
			background: #eff6ff;
			color: #1d4ed8;
		}
		.tp-credit-card-box {
			background: #f8fafc;
			border: 1.5px solid #bfdbfe;
			border-radius: 10px;
			padding: 18px 20px;
			margin-top: 14px;
			margin-bottom: 18px;
		}
		.tp-pay-hint-box {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 14px 16px;
			margin-top: 14px;
			margin-bottom: 18px;
			font-size: 13px;
			color: #334155;
			line-height: 1.6;
		}
		.tp-submit-order-btn {
			width: 100%;
			height: 48px;
			border-radius: 8px;
			background: #2563eb !important;
			color: #ffffff !important;
			font-size: 16px !important;
			font-weight: 700 !important;
			border: none !important;
			cursor: pointer !important;
			box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3) !important;
			transition: all 0.2s ease !important;
			margin-top: 24px !important;
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
		}
		.tp-submit-order-btn:hover {
			background: #1d4ed8 !important;
			transform: translateY(-1px);
			box-shadow: 0 6px 22px rgba(37, 99, 235, 0.45) !important;
		}
		.tp-submit-order-btn:active {
			transform: translateY(0);
		}
		.tp-co-summary {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 24px;
			box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
		}
		.tp-co-summary h3 {
			margin: 0 0 16px;
			font-size: 17px;
			font-weight: 700;
			color: #0f172a;
			border-bottom: 1px solid #e2e8f0;
			padding-bottom: 12px;
		}
		</style>

		<div class="tp-co-layout">
			<!-- 左侧表单卡片 -->
			<div class="tp-co-card">
				<form id="tp-checkout-form" class="tp-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return handleCheckoutFormSubmit(event);">
					<input type="hidden" name="action" value="tp_checkout">
					<?php wp_nonce_field( 'tp_checkout', 'tp_checkout_nonce' ); ?>
					<input type="hidden" name="tp_order_token" value="<?php echo esc_attr( uniqid( 'tok_', true ) ); ?>">
					<input class="tp-hp" type="text" name="tp_website" value="" tabindex="-1" autocomplete="off" style="display:none;">

					<?php if ( $show_err ) : ?>
						<div class="tp-form-msg err" style="background:rgba(239,68,68,0.15); border:1px solid #ef4444; color:#fca5a5; padding:10px 14px; border-radius:6px; margin-bottom:16px;">
							⚠️ 请填写所有必填信息后重新提交。
						</div>
					<?php endif; ?>

					<h3 style="font-size:16px; margin:0 0 16px; color:var(--tp-text); font-weight:700;">📍 收货人与配送信息</h3>
					
					<label for="tp_name">收件人姓名 *</label>
					<input id="tp_name" class="tp-co-input" type="text" name="tp_name" value="Daisy" placeholder="请填写收货人姓名" required>

					<label for="tp_phone">联系手机号码 *</label>
					<input id="tp_phone" class="tp-co-input" type="tel" name="tp_phone" value="19200004486" placeholder="请填写 11 位手机号码" required>

					<label for="tp_email">电子邮箱 (接收订单与发货通知) *</label>
					<input id="tp_email" class="tp-co-input" type="email" name="tp_email" value="daisy@the-citizenry.com" placeholder="name@domain.com" required>

					<label for="tp_address">详细收货地址 (省市区街道门牌) *</label>
					<textarea id="tp_address" class="tp-co-input" name="tp_address" rows="2" placeholder="请填写详细收件地址，如省市区街道门牌号" required>上海市浦东新区张江高科技园区张东路1387号 5号楼302室</textarea>

					<?php 
					$currency = tp_opt( 'tp_currency', '$' ); 
					$active_coupons = get_option( 'tp_marketing_coupons_list', array(
						array( 'id' => 'CPN_101', 'name' => '新客专享立减券', 'type' => '满减券', 'value' => 50, 'min_spend' => 0, 'status' => 'active' ),
						array( 'id' => 'CPN_102', 'name' => '满 100 减 20 满减券', 'type' => '满减券', 'value' => 20, 'min_spend' => 100, 'status' => 'active' ),
					) );
					?>
					<label for="tp_coupon">🎟️ 优惠券抵扣：</label>
					<select id="tp_coupon" class="tp-co-input" name="tp_coupon_id" onchange="updateCheckoutTotal();">
						<?php 
						$first_cpn = true;
						foreach ( $active_coupons as $acpn ) : 
							if ( ( $acpn['status'] ?? 'active' ) !== 'active' ) continue;
							$min_sp = floatval( $acpn['min_spend'] ?? 0 );
							if ( $subtotal < $min_sp ) continue; // 未达门槛不提供选择

							$cpn_type = $acpn['type'] ?? '满减券';
							$cpn_raw_val = floatval( $acpn['value'] ?? 0 );
							$cpn_disc = 0.0;
							$cpn_desc = '';
							if ( '折扣券' === $cpn_type || 'discount' === $cpn_type ) {
								// 折扣券：例如 9 折 = $subtotal * 0.1
								$rate = $cpn_raw_val <= 1.0 ? $cpn_raw_val : ( $cpn_raw_val / 10.0 );
								$cpn_disc = max( 0, $subtotal * ( 1.0 - $rate ) );
								$cpn_desc = " (" . $acpn['name'] . " -{$currency}" . number_format( $cpn_disc, 2 ) . ")";
							} else {
								$cpn_disc = min( $subtotal, $cpn_raw_val );
								$cpn_desc = " (" . $acpn['name'] . " -{$currency}" . number_format( $cpn_disc, 2 ) . ")";
							}
						?>
							<option value="<?php echo esc_attr( $acpn['id'] ); ?>" data-discount="<?php echo esc_attr( $cpn_disc ); ?>" <?php echo $first_cpn ? 'selected' : ''; ?>>
								<?php echo esc_html( $acpn['name'] . $cpn_desc ); ?>
							</option>
						<?php 
							$first_cpn = false;
						endforeach; 
						?>
						<option value="none" data-discount="0" <?php echo empty( $active_coupons ) ? 'selected' : ''; ?>>暂不使用优惠券</option>
					</select>

					<label style="display:block; margin-top:18px; margin-bottom:10px;">💳 支付方式：</label>
					<div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
						<?php
						$pay_wechat_enable = tp_opt( 'tp_pay_wechat_enable', '1' );
						$pay_alipay_enable = tp_opt( 'tp_pay_alipay_enable', '1' );
						$pay_stripe_enable = tp_opt( 'tp_pay_stripe_enable', '1' );
						$pay_paypal_enable = tp_opt( 'tp_pay_paypal_enable', '0' );
						$pay_cod_enable    = tp_opt( 'tp_pay_cod_enable', '0' );
						$pay_default       = tp_opt( 'tp_pay_default', 'stripe' );

						$methods = array();
						if ( $pay_stripe_enable ) {
							$methods['stripe'] = array( 'title' => '💳 国际信用卡 / Apple Pay' );
						}
						if ( $pay_wechat_enable ) {
							$methods['wechat'] = array( 'title' => '🟢 微信支付' );
						}
						if ( $pay_alipay_enable ) {
							$methods['alipay'] = array( 'title' => '🔵 支付宝' );
						}
						if ( $pay_paypal_enable ) {
							$methods['paypal'] = array( 'title' => '🅿️ PayPal' );
						}
						if ( $pay_cod_enable ) {
							$methods['cod'] = array( 'title' => '📦 ' . tp_opt( 'tp_pay_cod_title', '货到付款 / 线下转账' ) );
						}
						if ( empty( $methods ) ) {
							$methods['stripe'] = array( 'title' => '💳 国际信用卡' );
							$methods['wechat'] = array( 'title' => '🟢 微信支付' );
							$methods['alipay'] = array( 'title' => '🔵 支付宝' );
						}

						$is_first = true;
						$chosen_method = $pay_default;
						foreach ( $methods as $key => $m ) :
							$is_checked = ( $key === $pay_default ) || ( ! isset( $methods[ $pay_default ] ) && $is_first );
							if ( $is_checked ) $chosen_method = $key;
							$is_first = false;
						?>
						<label class="tp-pay-method-pill <?php echo $is_checked ? 'active' : ''; ?>">
							<input type="radio" name="pay_method" value="<?php echo esc_attr( $key ); ?>" <?php checked( $is_checked ); ?> onchange="onPaymentMethodChange(this.value);" style="width:16px; height:16px; margin:0; flex-shrink:0; cursor:pointer; accent-color:#3b82f6;">
							<span style="white-space:nowrap;"><?php echo esc_html( $m['title'] ); ?></span>
						</label>
						<?php endforeach; ?>
					</div>

					<!-- 💳 信用卡专属输入区域 -->
					<div id="tp-card-fields-wrap" class="tp-credit-card-box" style="<?php echo ( $chosen_method === 'stripe' ) ? '' : 'display:none;'; ?>">
						<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
							<span style="font-weight:700; font-size:14px; color:#0f172a;">💳 信用卡 / 借记卡安全支付 (Stripe)</span>
							<div style="font-size:11px; background:rgba(34,197,94,0.15); color:#16a34a; padding:3px 8px; border-radius:4px; font-weight:700;">
								沙箱测试就绪
							</div>
						</div>
						
						<label for="tp_card_number" style="font-size:12px; margin-top:0; color:#475569;">卡号 (Card Number) *</label>
						<input type="text" id="tp_card_number" name="tp_card_number" class="tp-co-input" placeholder="4242 4242 4242 4242" maxlength="19" value="4242 4242 4242 4242" style="font-family:monospace; letter-spacing:1.5px; font-size:15px;" autocomplete="cc-number">

						<div style="display:grid; grid-template-columns:1fr 1fr 1.2fr; gap:12px; margin-top:10px;">
							<div>
								<label for="tp_card_exp" style="font-size:12px; margin-top:0; color:#475569;">有效期 (MM/YY) *</label>
								<input type="text" id="tp_card_exp" name="tp_card_exp" class="tp-co-input" placeholder="12/28" maxlength="5" value="12/28" style="text-align:center; font-family:monospace;" autocomplete="cc-exp">
							</div>
							<div>
								<label for="tp_card_cvc" style="font-size:12px; margin-top:0; color:#475569;">安全码 (CVC) *</label>
								<input type="password" id="tp_card_cvc" name="tp_card_cvc" class="tp-co-input" placeholder="888" maxlength="4" value="888" style="text-align:center; font-family:monospace;" autocomplete="cc-csc">
							</div>
							<div>
								<label for="tp_card_holder" style="font-size:12px; margin-top:0; color:#475569;">持卡人姓名 *</label>
								<input type="text" id="tp_card_holder" name="tp_card_holder" class="tp-co-input" placeholder="Daisy" value="Daisy">
							</div>
						</div>
						<div style="display:flex; align-items:center; gap:6px; margin-top:12px; font-size:12px; color:#10b981;">
							<span>🔒</span>
							<span>银行级 256 位 SSL 加密保护，支持 Visa / MasterCard / AMEX / Apple Pay</span>
						</div>
					</div>

					<!-- 🟢 微信支付提示 -->
					<div id="tp-hint-wechat" class="tp-pay-hint-box" style="<?php echo ( $chosen_method === 'wechat' ) ? '' : 'display:none;'; ?>">
						<div style="display:flex; align-items:center; gap:8px; font-weight:700; color:#22c55e; margin-bottom:4px;">
							<span>🟢 微信官方极速支付</span>
						</div>
						<div>点击「立即提交订单并支付」后，系统将为您生成专属微信支付二维码或唤起微信收银台完成安全结算。</div>
					</div>

					<!-- 🔵 支付宝提示 -->
					<div id="tp-hint-alipay" class="tp-pay-hint-box" style="<?php echo ( $chosen_method === 'alipay' ) ? '' : 'display:none;'; ?>">
						<div style="display:flex; align-items:center; gap:8px; font-weight:700; color:#38bdf8; margin-bottom:4px;">
							<span>🔵 支付宝安全收银台</span>
						</div>
						<div>点击「立即提交订单并支付」后，系统将为您连接支付宝官方电脑网站收银台或手机 App 扫码。</div>
					</div>

					<!-- 🅿️ PayPal 提示 -->
					<div id="tp-hint-paypal" class="tp-pay-hint-box" style="<?php echo ( $chosen_method === 'paypal' ) ? '' : 'display:none;'; ?>">
						<div style="display:flex; align-items:center; gap:8px; font-weight:700; color:#60a5fa; margin-bottom:4px;">
							<span>🅿️ PayPal 全球安全支付</span>
						</div>
						<div>支持全球任意币种、国际信用卡及 PayPal 账户快捷付款，享受全额买家购物保障。</div>
					</div>

					<!-- 📦 货到付款 / 银行转账提示 -->
					<div id="tp-hint-cod" class="tp-pay-hint-box" style="<?php echo ( $chosen_method === 'cod' ) ? '' : 'display:none;'; ?>">
						<div style="display:flex; align-items:center; gap:8px; font-weight:700; color:#f59e0b; margin-bottom:4px;">
							<span>📦 货到付款 / 企业对公转账</span>
						</div>
						<div>
							<strong>开户银行：</strong>招商银行股份有限公司深圳高新支行<br>
							<strong>银行账号：</strong>7559 1888 2999 101<br>
							<strong>收款单位：</strong>深圳市极客家居设计有限公司<br>
							<em>说明：支持货物送达验货后对公电汇或现金交付。</em>
						</div>
					</div>

					<label for="tp_note">订单买家留言 (选填)</label>
					<textarea id="tp_note" class="tp-co-input" name="tp_note" rows="2" placeholder="如有包装或配送特殊要求请在此留言..."></textarea>

					<button type="submit" class="tp-submit-order-btn">
						<span>🔒 立即提交订单并支付</span>
					</button>
				</form>
			</div>

			<!-- 右侧订单明细卡片 -->
			<div class="tp-co-summary">
				<h3>🛒 订单结算明细</h3>
				<?php 
				$subtotal = 0;
				foreach ( $cart as $id => $item ) :
					$price = (float) get_post_meta( $id, '_tp_price', true );
					if (!$price) $price = 199.00;
					$line = $price * $item['qty'];
					$subtotal += $line;
					?>
					<div class="tp-cart-total-row" style="display:flex; justify-content:space-between; margin-bottom:10px; font-size:14px; color:var(--tp-text);">
						<span><?php echo esc_html( get_the_title( $id ) ); ?> &times; <?php echo esc_html( $item['qty'] ); ?></span>
						<span style="font-weight:600;"><?php echo esc_html( $currency . number_format( $line, 2 ) ); ?></span>
					</div>
				<?php endforeach; ?>
				<div class="tp-cart-total-row" style="display:flex; justify-content:space-between; margin-top:14px; padding-top:12px; border-top:1px dashed rgba(255,255,255,0.12); font-size:14px; color:var(--tp-text);">
					<span>商品小计</span>
					<span style="font-weight:600;"><?php echo esc_html( $currency . number_format( $subtotal, 2 ) ); ?></span>
				</div>
				<div class="tp-cart-total-row" style="display:flex; justify-content:space-between; margin-top:8px; font-size:14px; color:var(--tp-text);">
					<span>顺丰特快运费</span>
					<?php 
					$shipping_fee = function_exists( 'tp_get_shipping_fee' ) ? tp_get_shipping_fee( $subtotal ) : ( ($subtotal >= 99) ? 0 : 12 );
					?>
					<span><?php echo ($shipping_fee <= 0) ? '<strong style="color:#10b981;">' . esc_html( $currency ) . '0.00 (满99免邮)</strong>' : esc_html( $currency ) . number_format($shipping_fee, 2); ?></span>
				</div>
				<?php 
				$first_coupon_val = 0;
				if ( ! empty( $active_coupons ) ) {
					foreach ( $active_coupons as $ac ) {
						if ( ( $ac['status'] ?? 'active' ) === 'active' ) {
							$first_coupon_val = floatval( $ac['value'] ?? 0 );
							break;
						}
					}
				}
				$initial_final_total = max( 0, $subtotal + $shipping_fee - $first_coupon_val );
				?>
				<div class="tp-cart-total-row" style="display:flex; justify-content:space-between; margin-top:8px; font-size:14px; color:#f59e0b;">
					<span>优惠券立减</span>
					<span id="co-coupon-discount" style="font-weight:700;">-<?php echo esc_html( $currency . number_format( $first_coupon_val, 2 ) ); ?></span>
				</div>
				<div class="tp-cart-total-row total" style="display:flex; justify-content:space-between; margin-top:16px; padding-top:14px; border-top:1.5px solid rgba(255,255,255,0.15); font-size:17px; font-weight:800; color:var(--tp-text);">
					<span>实付金额</span>
					<span id="co-final-total" style="color:#ef4444; font-size:22px;"><?php echo esc_html( $currency . number_format( $initial_final_total, 2 ) ); ?></span>
				</div>
			</div>
		</div>

<script>
function onPaymentMethodChange(method) {
	// 切换选中高亮
	document.querySelectorAll('.tp-pay-method-pill').forEach(function(pill) {
		var radio = pill.querySelector('input[type="radio"]');
		if (radio && radio.value === method) {
			pill.classList.add('active');
		} else {
			pill.classList.remove('active');
		}
	});

	// 显示/隐藏对应模块
	var cardBox   = document.getElementById('tp-card-fields-wrap');
	var hintWechat = document.getElementById('tp-hint-wechat');
	var hintAlipay = document.getElementById('tp-hint-alipay');
	var hintPaypal = document.getElementById('tp-hint-paypal');
	var hintCod    = document.getElementById('tp-hint-cod');

	if (cardBox)   cardBox.style.display   = (method === 'stripe') ? 'block' : 'none';
	if (hintWechat) hintWechat.style.display = (method === 'wechat') ? 'block' : 'none';
	if (hintAlipay) hintAlipay.style.display = (method === 'alipay') ? 'block' : 'none';
	if (hintPaypal) hintPaypal.style.display = (method === 'paypal') ? 'block' : 'none';
	if (hintCod)    hintCod.style.display    = (method === 'cod')    ? 'block' : 'none';
}

function updateCheckoutTotal() {
	const select = document.getElementById('tp_coupon');
	const opt = select.options[select.selectedIndex];
	const disc = opt ? (parseFloat(opt.getAttribute('data-discount')) || 0) : 0;
	const subtotal = <?php echo floatval($subtotal); ?>;
	const shipping = <?php echo floatval($shipping_fee); ?>;
	const finalTot = Math.max(0, subtotal + shipping - disc);
	const cur = '<?php echo esc_js( $currency ); ?>';

	document.getElementById('co-coupon-discount').innerText = '-' + cur + disc.toFixed(2);
	document.getElementById('co-final-total').innerText = cur + finalTot.toFixed(2);
}

var isCheckoutSubmitting = false;
function handleCheckoutFormSubmit(e) {
	if (isCheckoutSubmitting) {
		e.preventDefault();
		return false;
	}
	isCheckoutSubmitting = true;
	var btn = document.querySelector('.tp-submit-order-btn');
	if (btn) {
		btn.disabled = true;
		btn.style.opacity = '0.7';
		btn.style.cursor = 'not-allowed';
		btn.innerHTML = '<span>⏳ 订单安全加密创建中，请勿刷新...</span>';
	}
	return true;
}
</script>
	<?php endif; ?>
</div>
</div><!-- /.tp-desktop-only -->
<?php get_footer(); ?>