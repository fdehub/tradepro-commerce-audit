<?php
/**
 * TradePro 更多规则设置控制台 (成长值/积分获取/消费抵扣规则)
 * 完全参考高保真原型图设计，提供 3 大核心规则区块与数据持久化
 * UI 配色：玫瑰粉红 #ff477e / #e03268
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册后台子菜单
 */
function tp_register_customer_rules_admin_menu() {
	add_submenu_page(
		'tp_customers',
		__( '更多规则设置', 'tradepro' ),
		__( '规则设置', 'tradepro' ),
		'manage_options',
		'tp_customer_rules',
		'tp_render_customer_rules_page'
	);
}
add_action( 'admin_menu', 'tp_register_customer_rules_admin_menu', 30 );

/**
 * 获取系统规则配置（自动加载默认值）
 */
function tp_get_customer_rules_data() {
	$defaults = array(
		// 1. 成长值规则
		'sign_in_days'          => 8,
		'sign_in_growth'        => 20,
		'consume_money'         => 1,
		'comment_min_price'     => 20,
		'order_min_price'       => 20,
		'product_max_growth'    => 1000,

		// 2. 积分/优币规则
		'sign_in_days_pts'      => 8,
		'sign_in_points'        => 20,
		'consume_money_pts'     => 4,
		'comment_min_price_pts' => 20,
		'order_min_price_pts'   => 50,
		'product_max_points'    => 1000,

		// 3. 消费抵扣规则
		'points_per_yuan'       => 4,
		'max_deduction_ratio'   => 50,
		'usage_multiple'        => 100,
		'coupon_stack'          => 1,
	);

	$saved = get_option( 'tp_customer_rules_data', array() );
	return wp_parse_args( $saved, $defaults );
}

/**
 * 渲染更多规则设置主页面
 */
function tp_render_customer_rules_page() {
	$rules = tp_get_customer_rules_data();
	?>
	<div class="wrap tp-rules-wrap">
		<style>
			:root {
				--tp-primary: #ff477e;
				--tp-primary-hover: #e03268;
				--tp-border: #e2e8f0;
				--tp-bg-subtle: #f8fafc;
				--tp-text: #1e293b;
				--tp-text-muted: #64748b;
			}
			.tp-rules-wrap {
				max-width: 100%;
				margin: 20px 20px 40px 0;
				box-sizing: border-box;
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
			}

			/* 顶部 Tab 导航 */
			.tp-nav-tabs {
				display: flex;
				gap: 8px;
				margin-bottom: 20px;
				border-bottom: 1px solid var(--tp-border);
				padding-bottom: 0;
			}
			.tp-tab-item {
				padding: 10px 20px;
				font-size: 14px;
				font-weight: 600;
				color: var(--tp-text-muted);
				text-decoration: none;
				border-bottom: 2px solid transparent;
				transition: all 0.2s;
				display: inline-flex;
				align-items: center;
				gap: 6px;
			}
			.tp-tab-item:hover {
				color: var(--tp-primary);
			}
			.tp-tab-item.active {
				color: var(--tp-primary);
				border-bottom-color: var(--tp-primary);
			}

			/* 顶部标题栏 */
			.tp-top-bar {
				display: flex;
				justify-content: space-between;
				align-items: center;
				margin-bottom: 20px;
			}
			.tp-top-title {
				font-size: 18px;
				font-weight: 700;
				color: var(--tp-text);
				display: flex;
				align-items: center;
				gap: 10px;
			}
			.tp-title-bar-accent {
				width: 4px;
				height: 18px;
				background: var(--tp-primary);
				border-radius: 2px;
				display: inline-block;
			}
			.tp-btn-refresh {
				background: #fff;
				border: 1px solid var(--tp-border);
				padding: 6px 14px;
				border-radius: 4px;
				cursor: pointer;
				font-size: 13px;
				font-weight: 600;
				color: var(--tp-text);
				display: inline-flex;
				align-items: center;
				gap: 6px;
				text-decoration: none;
				transition: all 0.2s;
			}
			.tp-btn-refresh:hover {
				background: #f8fafc;
				border-color: #cbd5e1;
			}

			/* 主卡片 */
			.tp-rules-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 12px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.03);
				padding: 30px 40px;
				overflow: hidden;
			}

			/* 规则分组区块 */
			.tp-rule-section {
				display: flex;
				align-items: flex-start;
				gap: 40px;
				padding: 24px 0;
				border-bottom: 1px solid #f1f5f9;
			}
			.tp-rule-section:last-of-type {
				border-bottom: none;
			}
			@media (max-width: 900px) {
				.tp-rule-section {
					flex-direction: column;
					gap: 16px;
				}
			}

			/* 箭头书签徽章 */
			.tp-rule-badge-wrap {
				width: 170px;
				flex-shrink: 0;
			}
			.tp-rule-badge {
				background: #8590a6;
				color: #fff;
				padding: 10px 18px;
				font-size: 14px;
				font-weight: 700;
				display: inline-flex;
				align-items: center;
				gap: 6px;
				position: relative;
				border-radius: 4px 0 0 4px;
				width: 100%;
				box-sizing: border-box;
				box-shadow: 0 2px 4px rgba(0,0,0,0.08);
			}
			.tp-rule-badge::after {
				content: "";
				position: absolute;
				right: -14px;
				top: 0;
				width: 0;
				height: 0;
				border-top: 19px solid transparent;
				border-bottom: 19px solid transparent;
				border-left: 14px solid #8590a6;
			}

			/* 规则行表单 */
			.tp-rule-content {
				flex: 1;
				display: flex;
				flex-direction: column;
				gap: 14px;
			}
			.tp-rule-row {
				display: flex;
				align-items: center;
				gap: 12px;
				font-size: 13px;
				color: #334155;
				flex-wrap: wrap;
			}
			.tp-rule-row-label {
				width: 140px;
				text-align: right;
				font-weight: 600;
				color: #475569;
			}
			.tp-input-group {
				display: inline-flex;
				align-items: center;
			}
			.tp-rule-input {
				width: 130px;
				height: 36px;
				padding: 0 10px;
				border: 1px solid var(--tp-border);
				border-radius: 4px 0 0 4px;
				font-size: 13px;
				outline: none;
				transition: all 0.2s;
				box-sizing: border-box;
				background: #fff;
				text-align: center;
			}
			.tp-rule-input:focus {
				border-color: var(--tp-primary);
				box-shadow: 0 0 0 2px rgba(255,71,126,0.15);
			}
			.tp-rule-addon {
				background: #f8fafc;
				border: 1px solid var(--tp-border);
				border-left: none;
				padding: 0 12px;
				height: 36px;
				line-height: 34px;
				font-size: 12px;
				color: #64748b;
				border-radius: 0 4px 4px 0;
				white-space: nowrap;
				box-sizing: border-box;
			}
			.tp-rule-standalone-input {
				width: 180px;
				height: 36px;
				padding: 0 12px;
				border: 1px solid var(--tp-border);
				border-radius: 4px;
				font-size: 13px;
				outline: none;
				box-sizing: border-box;
				text-align: center;
			}
			.tp-rule-standalone-input:focus {
				border-color: var(--tp-primary);
				box-shadow: 0 0 0 2px rgba(255,71,126,0.15);
			}
			.tp-rule-tip {
				color: #94a3b8;
				font-size: 12px;
			}

			/* iOS 风格 Toggle 开关 */
			.tp-switch {
				position: relative;
				display: inline-block;
				width: 44px;
				height: 24px;
				vertical-align: middle;
			}
			.tp-switch input { opacity: 0; width: 0; height: 0; }
			.tp-switch-slider {
				position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
				background-color: #cbd5e1;
				transition: .3s;
				border-radius: 24px;
			}
			.tp-switch-slider:before {
				position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px;
				background-color: white;
				transition: .3s;
				border-radius: 50%;
				box-shadow: 0 1px 3px rgba(0,0,0,0.15);
			}
			.tp-switch input:checked + .tp-switch-slider {
				background-color: var(--tp-primary);
			}
			.tp-switch input:checked + .tp-switch-slider:before {
				transform: translateX(20px);
			}

			/* 提交按钮 */
			.tp-submit-area {
				margin-top: 30px;
				padding-top: 20px;
				border-top: 1px solid var(--tp-border);
				display: flex;
				justify-content: center;
			}
			.tp-btn-submit {
				background: var(--tp-primary);
				color: #fff;
				border: none;
				padding: 10px 48px;
				border-radius: 6px;
				font-size: 15px;
				font-weight: 700;
				cursor: pointer;
				transition: all 0.2s ease;
				box-shadow: 0 2px 4px rgba(255,71,126,0.25);
			}
			.tp-btn-submit:hover {
				background: var(--tp-primary-hover);
				box-shadow: 0 4px 8px rgba(255,71,126,0.35);
			}
		</style>

		<!-- 顶部 Tab 导航 -->
		<div class="tp-nav-tabs">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customers' ) ); ?>" class="tp-tab-item">
				<span class="dashicons dashicons-admin-users"></span> <?php _e( '客户列表', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_levels' ) ); ?>" class="tp-tab-item">
				<span class="dashicons dashicons-awards"></span> <?php _e( '会员等级设置', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_rules' ) ); ?>" class="tp-tab-item active">
				<span class="dashicons dashicons-admin-generic"></span> <?php _e( '更多规则设置', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_tasks' ) ); ?>" class="tp-tab-item">
				<span class="dashicons dashicons-forms"></span> <?php _e( '任务奖励设置', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_points' ) ); ?>" class="tp-tab-item">
				<span class="dashicons dashicons-money-alt"></span> <?php _e( '成长值及优币查询', 'tradepro' ); ?>
			</a>
		</div>

		<!-- 顶部标题栏 -->
		<div class="tp-top-bar">
			<div class="tp-top-title">
				<span class="tp-title-bar-accent"></span>
				<span><?php _e( '更多规则设置', 'tradepro' ); ?></span>
			</div>
			<div>
				<a href="javascript:location.reload();" class="tp-btn-refresh">
					<span class="dashicons dashicons-update" style="font-size:16px; width:16px; height:16px;"></span>
					<span><?php _e( '刷新', 'tradepro' ); ?></span>
				</a>
			</div>
		</div>

		<!-- 主表单卡片 (1:1 复刻原型图) -->
		<div class="tp-rules-card">
			<form id="tp-rules-form">
				<input type="hidden" name="action" value="tp_admin_save_customer_rules">
				<input type="hidden" name="nonce" value="<?php echo wp_create_nonce( 'tp_customer_rules_nonce' ); ?>">

				<!-- ================= 1. 成长值规则设置 ================= -->
				<div class="tp-rule-section">
					<div class="tp-rule-badge-wrap">
						<div class="tp-rule-badge">
							<span class="dashicons dashicons-bookmark" style="font-size:16px; width:16px; height:16px;"></span>
							<span><?php _e( '成长值规则设置', 'tradepro' ); ?></span>
						</div>
					</div>
					<div class="tp-rule-content">
						<!-- 1.1 签到奖励 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '每连续签到：', 'tradepro' ); ?></div>
							<div class="tp-input-group">
								<input type="number" name="sign_in_days" class="tp-rule-input" value="<?php echo esc_attr( $rules['sign_in_days'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '天', 'tradepro' ); ?></span>
							</div>
							<span style="color:#64748b; font-weight:600;"><?php _e( '额外奖励：', 'tradepro' ); ?></span>
							<div class="tp-input-group">
								<input type="number" name="sign_in_growth" class="tp-rule-input" value="<?php echo esc_attr( $rules['sign_in_growth'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '分', 'tradepro' ); ?></span>
							</div>
						</div>

						<!-- 1.2 购物消费 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '购物消费：', 'tradepro' ); ?></div>
							<div class="tp-input-group">
								<input type="number" name="consume_money" class="tp-rule-input" value="<?php echo esc_attr( $rules['consume_money'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '元', 'tradepro' ); ?></span>
							</div>
							<span class="tp-rule-tip"><?php _e( '奖励1分成长值 (不含运费)', 'tradepro' ); ?></span>
						</div>

						<!-- 1.3 商品单价低于 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '商品单价低于：', 'tradepro' ); ?></div>
							<div class="tp-input-group">
								<input type="number" name="comment_min_price" class="tp-rule-input" value="<?php echo esc_attr( $rules['comment_min_price'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '元', 'tradepro' ); ?></span>
							</div>
							<span class="tp-rule-tip"><?php _e( '评价不送成长值', 'tradepro' ); ?></span>
						</div>

						<!-- 1.4 订单实际支付金额低于 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '订单实际支付金额低于：', 'tradepro' ); ?></div>
							<div class="tp-input-group">
								<input type="number" name="order_min_price" class="tp-rule-input" value="<?php echo esc_attr( $rules['order_min_price'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '元', 'tradepro' ); ?></span>
							</div>
							<span class="tp-rule-tip"><?php _e( '不送成长值', 'tradepro' ); ?></span>
						</div>

						<!-- 1.5 单件商品最高可获得 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '单件商品最高可获得：', 'tradepro' ); ?></div>
							<div class="tp-input-group">
								<input type="number" name="product_max_growth" class="tp-rule-input" value="<?php echo esc_attr( $rules['product_max_growth'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '分', 'tradepro' ); ?></span>
							</div>
							<span class="tp-rule-tip"><?php _e( '成长值', 'tradepro' ); ?></span>
						</div>
					</div>
				</div>

				<!-- ================= 2. 优币/积分规则设置 ================= -->
				<div class="tp-rule-section">
					<div class="tp-rule-badge-wrap">
						<div class="tp-rule-badge">
							<span class="dashicons dashicons-bookmark" style="font-size:16px; width:16px; height:16px;"></span>
							<span><?php _e( '优币规则设置', 'tradepro' ); ?></span>
						</div>
					</div>
					<div class="tp-rule-content">
						<!-- 2.1 签到奖励 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '每连续签到：', 'tradepro' ); ?></div>
							<div class="tp-input-group">
								<input type="number" name="sign_in_days_pts" class="tp-rule-input" value="<?php echo esc_attr( $rules['sign_in_days_pts'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '天', 'tradepro' ); ?></span>
							</div>
							<span style="color:#64748b; font-weight:600;"><?php _e( '额外奖励：', 'tradepro' ); ?></span>
							<div class="tp-input-group">
								<input type="number" name="sign_in_points" class="tp-rule-input" value="<?php echo esc_attr( $rules['sign_in_points'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '个', 'tradepro' ); ?></span>
							</div>
						</div>

						<!-- 2.2 购物消费 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '购物消费：', 'tradepro' ); ?></div>
							<div class="tp-input-group">
								<input type="number" name="consume_money_pts" class="tp-rule-input" value="<?php echo esc_attr( $rules['consume_money_pts'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '元', 'tradepro' ); ?></span>
							</div>
							<span class="tp-rule-tip"><?php _e( '奖励1个优币 (不含运费)', 'tradepro' ); ?></span>
						</div>

						<!-- 2.3 商品单价低于 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '商品单价低于：', 'tradepro' ); ?></div>
							<div class="tp-input-group">
								<input type="number" name="comment_min_price_pts" class="tp-rule-input" value="<?php echo esc_attr( $rules['comment_min_price_pts'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '元', 'tradepro' ); ?></span>
							</div>
							<span class="tp-rule-tip"><?php _e( '评价不送成长值', 'tradepro' ); ?></span>
						</div>

						<!-- 2.4 订单实际支付金额低于 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '订单实际支付金额低于：', 'tradepro' ); ?></div>
							<div class="tp-input-group">
								<input type="number" name="order_min_price_pts" class="tp-rule-input" value="<?php echo esc_attr( $rules['order_min_price_pts'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '元', 'tradepro' ); ?></span>
							</div>
							<span class="tp-rule-tip"><?php _e( '不送成长值', 'tradepro' ); ?></span>
						</div>

						<!-- 2.5 单件商品最高可获得 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '单件商品最高可获得：', 'tradepro' ); ?></div>
							<div class="tp-input-group">
								<input type="number" name="product_max_points" class="tp-rule-input" value="<?php echo esc_attr( $rules['product_max_points'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '分', 'tradepro' ); ?></span>
							</div>
							<span class="tp-rule-tip"><?php _e( '成长值', 'tradepro' ); ?></span>
						</div>
					</div>
				</div>

				<!-- ================= 3. 优币/积分消费设置 ================= -->
				<div class="tp-rule-section">
					<div class="tp-rule-badge-wrap">
						<div class="tp-rule-badge">
							<span class="dashicons dashicons-bookmark" style="font-size:16px; width:16px; height:16px;"></span>
							<span><?php _e( '优币消费设置', 'tradepro' ); ?></span>
						</div>
					</div>
					<div class="tp-rule-content">
						<!-- 3.1 抵扣订单金额每 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '抵扣订单金额每：', 'tradepro' ); ?></div>
							<div class="tp-input-group">
								<input type="number" name="points_per_yuan" class="tp-rule-input" value="<?php echo esc_attr( $rules['points_per_yuan'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '个', 'tradepro' ); ?></span>
							</div>
							<span style="font-weight:600; color:#334155;"><?php _e( '抵扣1元', 'tradepro' ); ?></span>
						</div>

						<!-- 3.2 最高可抵扣订单金额比例 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '最高可抵扣订单金额比例：', 'tradepro' ); ?></div>
							<div class="tp-input-group">
								<input type="number" name="max_deduction_ratio" class="tp-rule-input" value="<?php echo esc_attr( $rules['max_deduction_ratio'] ); ?>">
								<span class="tp-rule-addon"><?php _e( '%', 'tradepro' ); ?></span>
							</div>
						</div>

						<!-- 3.3 使用时的倍数 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '使用时的倍数：', 'tradepro' ); ?></div>
							<input type="number" name="usage_multiple" class="tp-rule-standalone-input" value="<?php echo esc_attr( $rules['usage_multiple'] ); ?>">
						</div>

						<!-- 3.4 与优惠券同时使用 -->
						<div class="tp-rule-row">
							<div class="tp-rule-row-label"><?php _e( '与优惠券同时使用：', 'tradepro' ); ?></div>
							<label class="tp-switch">
								<input type="checkbox" name="coupon_stack" value="1" <?php checked( ! empty( $rules['coupon_stack'] ), true ); ?>>
								<span class="tp-switch-slider"></span>
							</label>
						</div>
					</div>
				</div>

				<!-- 底部提交按钮 -->
				<div class="tp-submit-area">
					<button type="submit" class="tp-btn-submit" id="js-btn-save-rules"><?php _e( '提交', 'tradepro' ); ?></button>
				</div>
			</form>
		</div>

		<!-- JS 交互 -->
		<script>
		(function($){
			var ajaxNonce = '<?php echo wp_create_nonce( "tp_customer_rules_nonce" ); ?>';

			$('#tp-rules-form').on('submit', function(e){
				e.preventDefault();
				var $btn = $('#js-btn-save-rules');
				$btn.prop('disabled', true).text('保存中...');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: $(this).serialize(),
					success: function(res) {
						if (res.success) {
							alert('规则设置已成功保存！');
							$btn.prop('disabled', false).text('提交');
						} else {
							alert(res.data.msg || '保存失败');
							$btn.prop('disabled', false).text('提交');
						}
					},
					error: function() {
						alert('请求失败');
						$btn.prop('disabled', false).text('提交');
					}
				});
			});
		})(jQuery);
		</script>
	</div>
	<?php
}

/**
 * AJAX 接口：保存规则
 */
function tp_ajax_admin_save_customer_rules() {
	check_ajax_referer( 'tp_customer_rules_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$rules = array(
		'sign_in_days'          => intval( $_POST['sign_in_days'] ?? 8 ),
		'sign_in_growth'        => intval( $_POST['sign_in_growth'] ?? 20 ),
		'consume_money'         => floatval( $_POST['consume_money'] ?? 1 ),
		'comment_min_price'     => floatval( $_POST['comment_min_price'] ?? 20 ),
		'order_min_price'       => floatval( $_POST['order_min_price'] ?? 20 ),
		'product_max_growth'    => intval( $_POST['product_max_growth'] ?? 1000 ),

		'sign_in_days_pts'      => intval( $_POST['sign_in_days_pts'] ?? 8 ),
		'sign_in_points'        => intval( $_POST['sign_in_points'] ?? 20 ),
		'consume_money_pts'     => floatval( $_POST['consume_money_pts'] ?? 4 ),
		'comment_min_price_pts' => floatval( $_POST['comment_min_price_pts'] ?? 20 ),
		'order_min_price_pts'   => floatval( $_POST['order_min_price_pts'] ?? 50 ),
		'product_max_points'    => intval( $_POST['product_max_points'] ?? 1000 ),

		'points_per_yuan'       => intval( $_POST['points_per_yuan'] ?? 4 ),
		'max_deduction_ratio'   => floatval( $_POST['max_deduction_ratio'] ?? 50 ),
		'usage_multiple'        => intval( $_POST['usage_multiple'] ?? 100 ),
		'coupon_stack'          => ! empty( $_POST['coupon_stack'] ) ? 1 : 0,
	);

	update_option( 'tp_customer_rules_data', $rules );
	wp_send_json_success();
}
add_action( 'wp_ajax_tp_admin_save_customer_rules', 'tp_ajax_admin_save_customer_rules' );
