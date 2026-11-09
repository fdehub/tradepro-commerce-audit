<?php
/**
 * TradePro 任务奖励设置控制台 (新手任务与日常任务)
 * 完全参考高保真原型图设计，支持 15 项任务成长值与优币/积分奖励配置
 * UI 配色：玫瑰粉红 #ff477e / #e03268
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册后台子菜单
 */
function tp_register_customer_tasks_admin_menu() {
	add_submenu_page(
		'tp_customers',
		__( '任务奖励设置', 'tradepro' ),
		__( '任务奖励', 'tradepro' ),
		'manage_options',
		'tp_customer_tasks',
		'tp_render_customer_tasks_page'
	);
}
add_action( 'admin_menu', 'tp_register_customer_tasks_admin_menu', 40 );

/**
 * 获取任务奖励配置（自动注入默认值）
 */
function tp_get_customer_tasks_data() {
	$defaults = array(
		// 新手任务
		'newbie' => array(
			'welcome'       => array( 'label' => __( '新手欢迎奖励', 'tradepro' ), 'growth' => 20, 'points' => 10 ),
			'avatar'        => array( 'label' => __( '设置头像', 'tradepro' ), 'growth' => 10, 'points' => 5 ),
			'nickname'      => array( 'label' => __( '设置昵称', 'tradepro' ), 'growth' => 10, 'points' => 5 ),
			'profile'       => array( 'label' => __( '完善个人信息', 'tradepro' ), 'growth' => 20, 'points' => 10 ),
			'follow'        => array( 'label' => __( '成功关注1位达人', 'tradepro' ), 'growth' => 10, 'points' => 5 ),
			'share_first'   => array( 'label' => __( '首次分享商品或专题', 'tradepro' ), 'growth' => 15, 'points' => 10 ),
			'collect_first' => array( 'label' => __( '首次收藏商品或专题', 'tradepro' ), 'growth' => 15, 'points' => 10 ),
			'buy_first'     => array( 'label' => __( '首次购物成功', 'tradepro' ), 'growth' => 50, 'points' => 30 ),
			'comment_first' => array( 'label' => __( '首次完成评价', 'tradepro' ), 'growth' => 20, 'points' => 10 ),
		),
		// 日常任务
		'daily' => array(
			'daily_login'        => array( 'label' => __( '每日登录', 'tradepro' ), 'growth' => 5, 'points' => 2 ),
			'daily_sign'         => array( 'label' => __( '每日签到', 'tradepro' ), 'growth' => 10, 'points' => 5 ),
			'daily_share'        => array( 'label' => __( '分享商品或专题', 'tradepro' ), 'growth' => 10, 'points' => 5 ),
			'invite_friend'      => array( 'label' => __( '邀请好友', 'tradepro' ), 'growth' => 30, 'points' => 20 ),
			'friend_first_order' => array( 'label' => __( '好友首次下单成功', 'tradepro' ), 'growth' => 50, 'points' => 50 ),
			'buy_days_target'    => array( 'label' => __( '购买天数达标', 'tradepro' ), 'growth' => 20, 'points' => 10 ),
		),
	);

	$saved = get_option( 'tp_customer_tasks_data', array() );
	if ( ! empty( $saved ) && is_array( $saved ) ) {
		foreach ( $defaults['newbie'] as $k => $v ) {
			if ( isset( $saved['newbie'][ $k ] ) ) {
				$defaults['newbie'][ $k ]['growth'] = intval( $saved['newbie'][ $k ]['growth'] );
				$defaults['newbie'][ $k ]['points'] = intval( $saved['newbie'][ $k ]['points'] );
			}
		}
		foreach ( $defaults['daily'] as $k => $v ) {
			if ( isset( $saved['daily'][ $k ] ) ) {
				$defaults['daily'][ $k ]['growth'] = intval( $saved['daily'][ $k ]['growth'] );
				$defaults['daily'][ $k ]['points'] = intval( $saved['daily'][ $k ]['points'] );
			}
		}
	}
	return $defaults;
}

/**
 * 渲染任务奖励设置主页面 (1:1 原型图)
 */
function tp_render_customer_tasks_page() {
	$data = tp_get_customer_tasks_data();
	?>
	<div class="wrap tp-tasks-wrap">
		<style>
			:root {
				--tp-primary: #ff477e;
				--tp-primary-hover: #e03268;
				--tp-border: #e2e8f0;
				--tp-bg-subtle: #f8fafc;
				--tp-text: #1e293b;
				--tp-text-muted: #64748b;
			}
			.tp-tasks-wrap {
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

			/* 主卡片面板 */
			.tp-tasks-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 12px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.03);
				padding: 30px 40px;
				overflow: hidden;
			}

			/* 任务板块标题 */
			.tp-task-section-header {
				display: flex;
				align-items: center;
				gap: 12px;
				margin-bottom: 16px;
				margin-top: 10px;
			}
			.tp-task-section-title {
				font-size: 15px;
				font-weight: 700;
				color: var(--tp-text);
				display: flex;
				align-items: center;
				gap: 6px;
			}
			.tp-task-section-desc {
				font-size: 12px;
				color: var(--tp-text-muted);
			}

			/* 表格矩阵 */
			.tp-task-table {
				width: 100%;
				border-collapse: collapse;
				border: 1px solid var(--tp-border);
				border-radius: 6px;
				overflow: hidden;
				margin-bottom: 30px;
			}
			.tp-task-table tr {
				border-bottom: 1px solid var(--tp-border);
			}
			.tp-task-table tr:last-child {
				border-bottom: none;
			}
			.tp-task-table td {
				padding: 12px 20px;
				font-size: 13px;
				vertical-align: middle;
			}
			.tp-task-table tr:hover td {
				background: #fafbfc;
			}
			.tp-task-name-td {
				width: 30%;
				font-weight: 600;
				color: var(--tp-text);
				text-align: center;
				border-right: 1px solid var(--tp-border);
				background: #fdfdfd;
			}
			.tp-task-growth-td {
				width: 35%;
				border-right: 1px solid var(--tp-border);
			}
			.tp-task-points-td {
				width: 35%;
			}

			.tp-input-cell {
				display: flex;
				align-items: center;
				gap: 8px;
			}
			.tp-input-cell-label {
				font-size: 13px;
				color: #475569;
				width: 60px;
				flex-shrink: 0;
			}
			.tp-task-input-group {
				display: inline-flex;
				align-items: center;
				flex: 1;
				max-width: 220px;
			}
			.tp-task-input {
				width: 100%;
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
			.tp-task-input:focus {
				border-color: var(--tp-primary);
				box-shadow: 0 0 0 2px rgba(255,71,126,0.15);
			}
			.tp-task-addon {
				background: #f8fafc;
				border: 1px solid var(--tp-border);
				border-left: none;
				padding: 0 14px;
				height: 36px;
				line-height: 34px;
				font-size: 12px;
				color: #64748b;
				border-radius: 0 4px 4px 0;
				white-space: nowrap;
				box-sizing: border-box;
			}

			/* 提交按钮 */
			.tp-submit-area {
				margin-top: 20px;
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
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_rules' ) ); ?>" class="tp-tab-item">
				<span class="dashicons dashicons-admin-generic"></span> <?php _e( '更多规则设置', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_tasks' ) ); ?>" class="tp-tab-item active">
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
				<span><?php _e( '任务奖励设置', 'tradepro' ); ?></span>
			</div>
			<div>
				<a href="javascript:location.reload();" class="tp-btn-refresh">
					<span class="dashicons dashicons-update" style="font-size:16px; width:16px; height:16px;"></span>
					<span><?php _e( '刷新', 'tradepro' ); ?></span>
				</a>
			</div>
		</div>

		<!-- 主表单卡片 (1:1 复刻原型图) -->
		<div class="tp-tasks-card">
			<form id="tp-tasks-form">
				<input type="hidden" name="action" value="tp_admin_save_customer_tasks">
				<input type="hidden" name="nonce" value="<?php echo wp_create_nonce( 'tp_customer_tasks_nonce' ); ?>">

				<!-- ================= 1. 新手任务 ================= -->
				<div class="tp-task-section-header">
					<span class="tp-task-section-title">
						<span class="dashicons dashicons-flag" style="color:var(--tp-primary); font-size:18px;"></span>
						<span><?php _e( '新手任务', 'tradepro' ); ?></span>
					</span>
					<span class="tp-task-section-desc"><?php _e( '新手任务每个用户只奖励一次，相关值必须为大于0的整数', 'tradepro' ); ?></span>
				</div>

				<table class="tp-task-table">
					<tbody>
						<?php foreach ( $data['newbie'] as $key => $task ) : ?>
							<tr>
								<td class="tp-task-name-td"><?php echo esc_html( $task['label'] ); ?></td>
								<td class="tp-task-growth-td">
									<div class="tp-input-cell">
										<span class="tp-input-cell-label"><?php _e( '成长值：', 'tradepro' ); ?></span>
										<div class="tp-task-input-group">
											<input type="number" name="newbie[<?php echo esc_attr( $key ); ?>][growth]" class="tp-task-input" value="<?php echo esc_attr( $task['growth'] ); ?>">
											<span class="tp-task-addon"><?php _e( '分', 'tradepro' ); ?></span>
										</div>
									</div>
								</td>
								<td class="tp-task-points-td">
									<div class="tp-input-cell">
										<span class="tp-input-cell-label"><?php _e( '优币：', 'tradepro' ); ?></span>
										<div class="tp-task-input-group">
											<input type="number" name="newbie[<?php echo esc_attr( $key ); ?>][points]" class="tp-task-input" value="<?php echo esc_attr( $task['points'] ); ?>">
											<span class="tp-task-addon"><?php _e( '个', 'tradepro' ); ?></span>
										</div>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

				<!-- ================= 2. 日常任务 ================= -->
				<div class="tp-task-section-header">
					<span class="tp-task-section-title">
						<span class="dashicons dashicons-calendar-alt" style="color:#2563eb; font-size:18px;"></span>
						<span><?php _e( '日常任务', 'tradepro' ); ?></span>
					</span>
					<span class="tp-task-section-desc"><?php _e( '日常任务可以奖励多次，相关值必须为大于0的整数', 'tradepro' ); ?></span>
				</div>

				<table class="tp-task-table">
					<tbody>
						<?php foreach ( $data['daily'] as $key => $task ) : ?>
							<tr>
								<td class="tp-task-name-td"><?php echo esc_html( $task['label'] ); ?></td>
								<td class="tp-task-growth-td">
									<div class="tp-input-cell">
										<span class="tp-input-cell-label"><?php _e( '成长值：', 'tradepro' ); ?></span>
										<div class="tp-task-input-group">
											<input type="number" name="daily[<?php echo esc_attr( $key ); ?>][growth]" class="tp-task-input" value="<?php echo esc_attr( $task['growth'] ); ?>">
											<span class="tp-task-addon"><?php _e( '分', 'tradepro' ); ?></span>
										</div>
									</div>
								</td>
								<td class="tp-task-points-td">
									<div class="tp-input-cell">
										<span class="tp-input-cell-label"><?php _e( '优币：', 'tradepro' ); ?></span>
										<div class="tp-task-input-group">
											<input type="number" name="daily[<?php echo esc_attr( $key ); ?>][points]" class="tp-task-input" value="<?php echo esc_attr( $task['points'] ); ?>">
											<span class="tp-task-addon"><?php _e( '个', 'tradepro' ); ?></span>
										</div>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

				<!-- 底部提交按钮 -->
				<div class="tp-submit-area">
					<button type="submit" class="tp-btn-submit" id="js-btn-save-tasks"><?php _e( '提交', 'tradepro' ); ?></button>
				</div>
			</form>
		</div>

		<!-- JS 交互 -->
		<script>
		(function($){
			var ajaxNonce = '<?php echo wp_create_nonce( "tp_customer_tasks_nonce" ); ?>';

			$('#tp-tasks-form').on('submit', function(e){
				e.preventDefault();
				var $btn = $('#js-btn-save-tasks');
				$btn.prop('disabled', true).text('保存中...');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: $(this).serialize(),
					success: function(res) {
						if (res.success) {
							alert('任务奖励设置已成功保存！');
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
 * AJAX 接口：保存任务奖励设置
 */
function tp_ajax_admin_save_customer_tasks() {
	check_ajax_referer( 'tp_customer_tasks_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$newbie_in = $_POST['newbie'] ?? array();
	$daily_in  = $_POST['daily'] ?? array();

	$clean_data = array(
		'newbie' => array(),
		'daily'  => array(),
	);

	foreach ( (array) $newbie_in as $k => $v ) {
		$clean_data['newbie'][ sanitize_key( $k ) ] = array(
			'growth' => intval( $v['growth'] ?? 0 ),
			'points' => intval( $v['points'] ?? 0 ),
		);
	}

	foreach ( (array) $daily_in as $k => $v ) {
		$clean_data['daily'][ sanitize_key( $k ) ] = array(
			'growth' => intval( $v['growth'] ?? 0 ),
			'points' => intval( $v['points'] ?? 0 ),
		);
	}

	update_option( 'tp_customer_tasks_data', $clean_data );
	wp_send_json_success();
}
add_action( 'wp_ajax_tp_admin_save_customer_tasks', 'tp_ajax_admin_save_customer_tasks' );
