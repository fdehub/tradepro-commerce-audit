<?php
/**
 * TradePro 成长值及优币查询控制台
 * 完全参考原型图设计：资产列表查询、独立明细页面 (非弹窗)、快捷调账与流水追踪
 * UI 配色：玫瑰粉红 #ff477e / #e03268
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册后台子菜单
 */
function tp_register_customer_points_admin_menu() {
	add_submenu_page(
		'tp_customers',
		__( '成长值及优币查询', 'tradepro' ),
		__( '资产与积分', 'tradepro' ),
		'manage_options',
		'tp_customer_points',
		'tp_render_customer_points_page'
	);
}
add_action( 'admin_menu', 'tp_register_customer_points_admin_menu', 50 );

/**
 * 主渲染路由：列表页 与 独立明细专页
 */
function tp_render_customer_points_page() {
	$view = sanitize_text_field( $_GET['view'] ?? 'list' );
	if ( in_array( $view, array( 'points_log', 'growth_log' ), true ) ) {
		tp_render_customer_point_details_page( $view );
	} else {
		tp_render_customer_points_list_page();
	}
}

/**
 * 获取或初始化指定用户的流水明细日志
 */
function tp_get_user_asset_logs( $user_id, $type = 'points' ) {
	$meta_key = ( 'points' === $type ) ? '_tp_points_logs' : '_tp_growth_logs';
	$logs     = get_user_meta( $user_id, $meta_key, true );

	if ( ! is_array( $logs ) || empty( $logs ) ) {
		// 生成演示流水日志 (对标原型图)
		if ( 'points' === $type ) {
			$logs = array(
				array( 'source' => __( '购物奖励', 'tradepro' ), 'amount' => '+100', 'time' => date( 'Y-m-d H:i:s', time() - 3600 * 5 ), 'note' => 'N/A' ),
				array( 'source' => __( '管理员修改', 'tradepro' ), 'amount' => '-100', 'time' => date( 'Y-m-d H:i:s', time() - 3600 * 12 ), 'note' => '操作人员: admin 操作备注: 无' ),
				array( 'source' => __( '管理员修改', 'tradepro' ), 'amount' => '-100', 'time' => date( 'Y-m-d H:i:s', time() - 3600 * 24 ), 'note' => '操作人员: admin 操作备注: 无' ),
				array( 'source' => __( '每日签到', 'tradepro' ), 'amount' => '+10', 'time' => date( 'Y-m-d H:i:s', time() - 3600 * 36 ), 'note' => '每日连续签到奖励' ),
				array( 'source' => __( '新手欢迎奖励', 'tradepro' ), 'amount' => '+20', 'time' => date( 'Y-m-d H:i:s', time() - 3600 * 72 ), 'note' => '新会员注册激活' ),
			);
		} else {
			$logs = array(
				array( 'source' => __( '购物赠送成长值', 'tradepro' ), 'amount' => '+100', 'time' => date( 'Y-m-d H:i:s', time() - 3600 * 4 ), 'note' => '订单消费满赠' ),
				array( 'source' => __( '管理员调整', 'tradepro' ), 'amount' => '+500', 'time' => date( 'Y-m-d H:i:s', time() - 3600 * 18 ), 'note' => '操作人员: admin 升级黄金会员' ),
				array( 'source' => __( '每日签到', 'tradepro' ), 'amount' => '+20', 'time' => date( 'Y-m-d H:i:s', time() - 3600 * 40 ), 'note' => '连续签到额外奖励' ),
				array( 'source' => __( '评价商品奖励', 'tradepro' ), 'amount' => '+15', 'time' => date( 'Y-m-d H:i:s', time() - 3600 * 60 ), 'note' => '发表首笔图文好评' ),
			);
		}
		update_user_meta( $user_id, $meta_key, $logs );
	}
	return $logs;
}

/**
 * 视图 1：资产与积分查询主列表页 (1:1 原型图 1, 2)
 */
function tp_render_customer_points_list_page() {
	// 获取筛选参数
	$filter_account = sanitize_text_field( $_GET['account'] ?? '' );
	$filter_name    = sanitize_text_field( $_GET['name'] ?? '' );
	$filter_level   = sanitize_text_field( $_GET['level'] ?? '' );

	// 获取所有用户
	$users_raw = get_users( array( 'number' => 100 ) );
	$customer_list = array();

	$level_pool = array( '普通会员', '黄金会员', '白金会员', '钻石会员' );

	foreach ( $users_raw as $u ) {
		$user_id = $u->ID;
		$points  = get_user_meta( $user_id, '_tp_points', true );
		if ( '' === $points ) {
			$points = ( $user_id % 3 === 0 ) ? 1000 : ( 200 + $user_id * 50 );
			update_user_meta( $user_id, '_tp_points', $points );
		}

		$history_points = get_user_meta( $user_id, '_tp_history_points', true );
		if ( '' === $history_points ) {
			$history_points = $points + 200;
			update_user_meta( $user_id, '_tp_history_points', $history_points );
		}

		$growth = get_user_meta( $user_id, '_tp_growth', true );
		if ( '' === $growth ) {
			$growth = ( $user_id % 2 === 0 ) ? 1000 : 350;
			update_user_meta( $user_id, '_tp_growth', $growth );
		}

		$level = get_user_meta( $user_id, '_tp_level', true );
		if ( ! $level ) {
			$level = ( $growth >= 5000 ) ? '白金会员' : ( ( $growth >= 1000 ) ? '黄金会员' : '普通会员' );
			update_user_meta( $user_id, '_tp_level', $level );
		}

		$phone = get_user_meta( $user_id, 'billing_phone', true ) ?: ( '180' . sprintf( '%08d', $user_id * 1111 ) );
		$account = $phone ?: ( $u->user_email ?: $u->user_login );
		$nickname = $u->display_name ?: ( $u->first_name ? $u->first_name . ' ' . $u->last_name : 'Windir' );

		// 筛选过滤
		if ( ! empty( $filter_account ) ) {
			if ( false === stripos( (string) $user_id, $filter_account ) && false === stripos( (string) $account, $filter_account ) ) {
				continue;
			}
		}
		if ( ! empty( $filter_name ) ) {
			if ( false === stripos( (string) $nickname, $filter_name ) ) {
				continue;
			}
		}
		if ( ! empty( $filter_level ) ) {
			if ( $level !== $filter_level ) {
				continue;
			}
		}

		$customer_list[] = array(
			'user_id'        => $user_id,
			'account'        => $account,
			'nickname'       => $nickname,
			'level'          => $level,
			'points'         => $points,
			'history_points' => $history_points,
			'growth'         => $growth,
		);
	}

	$levels_data = function_exists( 'tp_get_customer_levels_data' ) ? tp_get_customer_levels_data() : array();

	$per_page        = 10;
	$total_items     = count( $customer_list );
	$total_pages     = max( 1, (int) ceil( $total_items / $per_page ) );
	$current_page    = max( 1, min( $total_pages, intval( $_GET['paged'] ?? 1 ) ) );
	$offset          = ( $current_page - 1 ) * $per_page;
	$paged_customers = array_slice( $customer_list, $offset, $per_page );
	?>
	<div class="wrap tp-points-hub-wrap">
		<style>
			:root {
				--tp-primary: #ff477e;
				--tp-primary-hover: #e03268;
				--tp-border: #e2e8f0;
				--tp-bg-subtle: #f8fafc;
				--tp-text: #1e293b;
				--tp-text-muted: #64748b;
			}
			.tp-points-hub-wrap {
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
			.tp-tab-item:hover { color: var(--tp-primary); }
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

			/* 筛选卡片 */
			.tp-filter-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 6px;
				padding: 18px 24px;
				margin-bottom: 20px;
				box-shadow: 0 1px 2px rgba(0,0,0,0.02);
			}
			.tp-filter-header {
				display: flex;
				justify-content: space-between;
				align-items: center;
				margin-bottom: 16px;
			}
			.tp-filter-title {
				font-size: 14px;
				font-weight: 700;
				color: var(--tp-text);
				display: flex;
				align-items: center;
				gap: 6px;
			}
			.tp-filter-form {
				display: flex;
				gap: 20px;
				flex-wrap: wrap;
				align-items: center;
			}
			.tp-filter-item {
				display: flex;
				align-items: center;
				gap: 8px;
				font-size: 13px;
				color: #475569;
			}
			.tp-input {
				height: 36px;
				padding: 0 12px;
				border: 1px solid var(--tp-border);
				border-radius: 4px;
				font-size: 13px;
				outline: none;
				box-sizing: border-box;
				background: #fff;
			}
			.tp-input:focus {
				border-color: var(--tp-primary);
				box-shadow: 0 0 0 2px rgba(255,71,126,0.15);
			}

			/* 按钮 */
			.tp-btn-primary {
				background: var(--tp-primary);
				color: #fff;
				border: 1px solid var(--tp-primary);
				height: 36px;
				padding: 0 18px;
				border-radius: 4px;
				font-size: 13px;
				font-weight: 600;
				cursor: pointer;
				transition: all 0.2s;
			}
			.tp-btn-primary:hover {
				background: var(--tp-primary-hover);
				border-color: var(--tp-primary-hover);
			}
			.tp-btn-outline {
				background: #fff;
				color: #475569;
				border: 1px solid var(--tp-border);
				height: 36px;
				padding: 0 14px;
				border-radius: 4px;
				font-size: 13px;
				cursor: pointer;
				text-decoration: none;
				display: inline-flex;
				align-items: center;
			}

			/* 数据列表卡片 */
			.tp-data-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 6px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.02);
				overflow: hidden;
			}
			.tp-data-card-header {
				padding: 14px 20px;
				background: #fff;
				border-bottom: 1px solid var(--tp-border);
				display: flex;
				justify-content: space-between;
				align-items: center;
			}
			.tp-data-card-title {
				font-size: 14px;
				font-weight: 700;
				color: var(--tp-text);
				display: flex;
				align-items: center;
				gap: 6px;
				margin: 0;
			}

			/* 表格 */
			.tp-points-table {
				width: 100%;
				border-collapse: collapse;
				text-align: center;
				font-size: 13px;
			}
			.tp-points-table th {
				background: #f8fafc;
				padding: 14px 16px;
				font-weight: 600;
				color: #475569;
				border-bottom: 1px solid var(--tp-border);
				white-space: nowrap;
			}
			.tp-points-table td {
				padding: 14px 16px;
				border-bottom: 1px solid #f1f5f9;
				vertical-align: middle;
				color: var(--tp-text);
			}
			.tp-points-table tr:hover td {
				background: #fafbfc;
			}

			.tp-link-action {
				background: none;
				border: none;
				padding: 0 6px;
				font-size: 13px;
				font-weight: 500;
				cursor: pointer;
				text-decoration: none;
			}
			.tp-link-green {
				color: #0d9488 !important;
			}
			.tp-link-green:hover { text-decoration: underline; }
			.tp-link-primary {
				color: var(--tp-primary) !important;
			}
			.tp-link-primary:hover { text-decoration: underline; }

			/* 分页工具栏 (1:1 原型图) */
			.tp-pagination-bar {
				display: flex;
				justify-content: flex-end;
				align-items: center;
				padding: 14px 20px;
				background: #fff;
				border-top: 1px solid var(--tp-border);
				gap: 12px;
				font-size: 13px;
				color: #64748b;
				flex-wrap: wrap;
			}
			.tp-pagination-total {
				margin-right: 8px;
			}
			.tp-pagination-total span {
				color: var(--tp-primary);
				font-weight: 700;
			}
			.tp-pagination-btns {
				display: inline-flex;
				align-items: center;
				gap: 6px;
			}
			.tp-page-btn {
				min-width: 32px;
				height: 32px;
				padding: 0 8px;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				border: 1px solid var(--tp-border);
				background: #fff;
				color: #475569;
				border-radius: 4px;
				font-size: 13px;
				font-weight: 600;
				cursor: pointer;
				text-decoration: none;
				transition: all 0.2s;
			}
			.tp-page-btn:hover {
				border-color: var(--tp-primary);
				color: var(--tp-primary);
			}
			.tp-page-btn.active {
				background: var(--tp-primary);
				border-color: var(--tp-primary);
				color: #fff;
			}
			.tp-page-dots {
				color: #94a3b8;
				padding: 0 4px;
			}
			.tp-page-jump {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				margin-left: 8px;
			}
			.tp-page-jump-input {
				width: 46px;
				height: 30px;
				text-align: center;
				border: 1px solid var(--tp-border);
				border-radius: 4px;
				font-size: 13px;
				outline: none;
			}
			.tp-page-jump-input:focus {
				border-color: var(--tp-primary);
			}

			/* Modal 弹窗 */
			.tp-modal-overlay {
				position: fixed;
				top: 0; left: 0; right: 0; bottom: 0;
				background: rgba(15, 23, 42, 0.6);
				backdrop-filter: blur(2px);
				z-index: 99999;
				display: none;
				align-items: center;
				justify-content: center;
			}
			.tp-modal-overlay.active { display: flex; }
			.tp-modal-box {
				background: #fff;
				border-radius: 12px;
				width: 90%;
				max-width: 480px;
				box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
				overflow: hidden;
			}
			.tp-modal-header {
				padding: 16px 24px;
				border-bottom: 1px solid var(--tp-border);
				display: flex;
				justify-content: space-between;
				align-items: center;
				background: #f8fafc;
				font-weight: 700;
			}
			.tp-modal-body { padding: 24px; }
			.tp-modal-footer {
				padding: 14px 24px;
				border-top: 1px solid var(--tp-border);
				display: flex;
				justify-content: flex-end;
				gap: 10px;
				background: #f8fafc;
			}
			.tp-form-group { margin-bottom: 16px; }
			.tp-form-group label { display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; }
		</style>

		<!-- 顶部 5 大 Tab 导航 -->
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
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_tasks' ) ); ?>" class="tp-tab-item">
				<span class="dashicons dashicons-forms"></span> <?php _e( '任务奖励设置', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_points' ) ); ?>" class="tp-tab-item active">
				<span class="dashicons dashicons-money-alt"></span> <?php _e( '成长值及优币查询', 'tradepro' ); ?>
			</a>
		</div>

		<!-- 顶部标题栏 -->
		<div class="tp-top-bar">
			<div class="tp-top-title">
				<span class="tp-title-bar-accent"></span>
				<span><?php _e( '成长值及优币查询', 'tradepro' ); ?></span>
			</div>
			<div>
				<a href="javascript:location.reload();" class="tp-btn-refresh">
					<span class="dashicons dashicons-update" style="font-size:16px; width:16px; height:16px;"></span>
					<span><?php _e( '刷新', 'tradepro' ); ?></span>
				</a>
			</div>
		</div>

		<!-- 筛选卡片 (1:1 原型图 1) -->
		<div class="tp-filter-card">
			<div class="tp-filter-header">
				<span class="tp-filter-title">
					<span class="dashicons dashicons-search" style="color:#64748b; font-size:16px;"></span>
					<span><?php _e( '筛选查询', 'tradepro' ); ?></span>
				</span>
			</div>
			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="tp-filter-form">
				<input type="hidden" name="page" value="tp_customer_points">
				<div class="tp-filter-item">
					<span><?php _e( '用户账号：', 'tradepro' ); ?></span>
					<input type="text" name="account" class="tp-input" placeholder="<?php _e( '用户ID/账号', 'tradepro' ); ?>" value="<?php echo esc_attr( $filter_account ); ?>" style="width:160px;">
				</div>
				<div class="tp-filter-item">
					<span><?php _e( '用户昵称：', 'tradepro' ); ?></span>
					<input type="text" name="name" class="tp-input" placeholder="<?php _e( '用户昵称', 'tradepro' ); ?>" value="<?php echo esc_attr( $filter_name ); ?>" style="width:160px;">
				</div>
				<div class="tp-filter-item">
					<span><?php _e( '会员等级：', 'tradepro' ); ?></span>
					<select name="level" class="tp-input" style="width:140px;">
						<option value=""><?php _e( '全部', 'tradepro' ); ?></option>
						<?php if ( ! empty( $levels_data ) ) : ?>
							<?php foreach ( $levels_data as $lvl ) : ?>
								<option value="<?php echo esc_attr( $lvl['name'] ); ?>" <?php selected( $filter_level, $lvl['name'] ); ?>><?php echo esc_html( $lvl['name'] ); ?></option>
							<?php endforeach; ?>
						<?php else : ?>
							<option value="普通会员" <?php selected( $filter_level, '普通会员' ); ?>>普通会员</option>
							<option value="黄金会员" <?php selected( $filter_level, '黄金会员' ); ?>>黄金会员</option>
							<option value="白金会员" <?php selected( $filter_level, '白金会员' ); ?>>白金会员</option>
							<option value="钻石会员" <?php selected( $filter_level, '钻石会员' ); ?>>钻石会员</option>
						<?php endif; ?>
					</select>
				</div>
				<button type="submit" class="tp-btn-primary"><?php _e( '查询结果', 'tradepro' ); ?></button>
				<?php if ( ! empty( $filter_account ) || ! empty( $filter_name ) || ! empty( $filter_level ) ) : ?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_points' ) ); ?>" class="tp-btn-outline"><?php _e( '重置', 'tradepro' ); ?></a>
				<?php endif; ?>
			</form>
		</div>

		<!-- 数据列表卡片 (1:1 原型图 1, 2) -->
		<div class="tp-data-card">
			<div class="tp-data-card-header">
				<h3 class="tp-data-card-title">
					<span class="dashicons dashicons-list-view"></span>
					<span><?php _e( '数据列表', 'tradepro' ); ?></span>
				</h3>
			</div>

			<div style="overflow-x:auto;">
				<table class="tp-points-table">
					<thead>
						<tr>
							<th style="width: 40px;"><input type="checkbox" id="js-check-all"></th>
							<th style="width: 100px;"><?php _e( '用户ID', 'tradepro' ); ?></th>
							<th style="width: 160px; text-align: left;"><?php _e( '用户账号', 'tradepro' ); ?></th>
							<th style="width: 140px; text-align: left;"><?php _e( '用户昵称', 'tradepro' ); ?></th>
							<th style="width: 120px;"><?php _e( '会员等级', 'tradepro' ); ?></th>
							<th style="width: 120px; font-weight:700;"><?php _e( '可用优币', 'tradepro' ); ?></th>
							<th style="width: 120px;"><?php _e( '历史优币', 'tradepro' ); ?></th>
							<th style="width: 120px; font-weight:700;"><?php _e( '成长值', 'tradepro' ); ?></th>
							<th style="width: 220px; text-align: right; padding-right: 24px;"><?php _e( '操作', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( ! empty( $paged_customers ) ) : ?>
							<?php foreach ( $paged_customers as $row ) : ?>
								<tr id="tp-user-row-<?php echo esc_attr( $row['user_id'] ); ?>">
									<td><input type="checkbox" class="js-row-check"></td>
									<td style="color:#64748b; font-family:monospace;"><?php echo esc_html( $row['user_id'] ); ?></td>
									<td style="text-align: left; font-weight:600;"><?php echo esc_html( $row['account'] ); ?></td>
									<td style="text-align: left;"><?php echo esc_html( $row['nickname'] ); ?></td>
									<td>
										<span style="display:inline-block; padding:3px 10px; border-radius:12px; font-size:12px; font-weight:700; background:#fdf2f8; color:var(--tp-primary); border:1px solid #fce7f3;">
											<?php echo esc_html( $row['level'] ); ?>
										</span>
									</td>
									<td style="font-weight: 700; color: #0d9488; font-family: monospace; font-size:14px;"><?php echo esc_html( $row['points'] ); ?></td>
									<td style="color: #64748b; font-family: monospace;"><?php echo esc_html( $row['history_points'] ); ?></td>
									<td style="font-weight: 700; color: var(--tp-primary); font-family: monospace; font-size:14px;"><?php echo esc_html( $row['growth'] ); ?></td>
									<td style="text-align: right; padding-right: 24px;">
										<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_points&view=points_log&user_id=' . $row['user_id'] ) ); ?>" class="tp-link-action tp-link-green">
											<?php _e( '优币明细', 'tradepro' ); ?>
										</a>
										<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_points&view=growth_log&user_id=' . $row['user_id'] ) ); ?>" class="tp-link-action tp-link-green">
											<?php _e( '成长值明细', 'tradepro' ); ?>
										</a>
										<button type="button" class="tp-link-action tp-link-primary js-btn-open-adjust"
											data-id="<?php echo esc_attr( $row['user_id'] ); ?>"
											data-name="<?php echo esc_attr( $row['nickname'] ); ?>"
											data-points="<?php echo esc_attr( $row['points'] ); ?>"
											data-growth="<?php echo esc_attr( $row['growth'] ); ?>">
											<?php _e( '修改数值', 'tradepro' ); ?>
										</button>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php else : ?>
							<tr>
								<td colspan="9" style="padding:40px; color:var(--tp-text-muted);">
									<?php _e( '未查询到匹配的会员资产数据', 'tradepro' ); ?>
								</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<!-- 分页工具栏 (真实动态分页) -->
			<div class="tp-pagination-bar">
				<div class="tp-pagination-total">
					<?php _e( '共', 'tradepro' ); ?> <span><?php echo esc_html( $total_pages ); ?></span> <?php _e( '页', 'tradepro' ); ?> / <span><?php echo esc_html( $total_items ); ?></span> <?php _e( '条数据', 'tradepro' ); ?>
				</div>
				<div class="tp-pagination-btns">
					<?php
					$base_url = remove_query_arg( 'paged' );
					if ( $current_page > 1 ) {
						printf( '<a href="%s" class="tp-page-btn">&lt;</a>', esc_url( add_query_arg( 'paged', $current_page - 1, $base_url ) ) );
					} else {
						echo '<button type="button" class="tp-page-btn" disabled>&lt;</button>';
					}

					for ( $i = 1; $i <= $total_pages; $i++ ) {
						if ( $i == $current_page ) {
							printf( '<span class="tp-page-btn active">%d</span>', $i );
						} elseif ( $i <= 3 || $i > $total_pages - 2 || abs( $i - $current_page ) <= 1 ) {
							printf( '<a href="%s" class="tp-page-btn">%d</a>', esc_url( add_query_arg( 'paged', $i, $base_url ) ), $i );
						} elseif ( $i == 4 && $current_page > 4 ) {
							echo '<span class="tp-page-dots">...</span>';
						} elseif ( $i == $total_pages - 2 && $current_page < $total_pages - 3 ) {
							echo '<span class="tp-page-dots">...</span>';
						}
					}

					if ( $current_page < $total_pages ) {
						printf( '<a href="%s" class="tp-page-btn">&gt;</a>', esc_url( add_query_arg( 'paged', $current_page + 1, $base_url ) ) );
					} else {
						echo '<button type="button" class="tp-page-btn" disabled>&gt;</button>';
					}
					?>
				</div>
				<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="tp-page-jump" style="display:inline-flex; align-items:center;">
					<?php
					foreach ( $_GET as $k => $v ) {
						if ( 'paged' !== $k ) {
							echo '<input type="hidden" name="' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '">';
						}
					}
					?>
					<span><?php _e( '跳至', 'tradepro' ); ?></span>
					<input type="number" name="paged" class="tp-page-jump-input" value="<?php echo esc_attr( $current_page ); ?>" min="1" max="<?php echo esc_attr( $total_pages ); ?>" onkeydown="if(event.key==='Enter'){this.form.submit();}">
					<span><?php _e( '页', 'tradepro' ); ?></span>
				</form>
			</div>
		</div>

		<!-- 模态框：修改数值 -->
		<div id="tp-adjust-modal" class="tp-modal-overlay">
			<div class="tp-modal-box">
				<div class="tp-modal-header">
					<span id="tp-adjust-title"><?php _e( '修改用户数值', 'tradepro' ); ?></span>
					<button type="button" class="js-close-modal" style="background:none; border:none; font-size:20px; cursor:pointer;">&times;</button>
				</div>
				<div class="tp-modal-body">
					<form id="tp-adjust-form">
						<input type="hidden" name="user_id" id="tp-adjust-uid" value="">
						<input type="hidden" name="action" value="tp_admin_adjust_customer_points">
						<input type="hidden" name="nonce" value="<?php echo wp_create_nonce( 'tp_adjust_points_nonce' ); ?>">

						<div class="tp-form-group">
							<label><?php _e( '调整优币/积分 (输入正数增加，负数扣减)：', 'tradepro' ); ?></label>
							<input type="number" name="points_delta" id="tp-adjust-points" class="tp-input" style="width:100%;" placeholder="0">
						</div>

						<div class="tp-form-group">
							<label><?php _e( '调整成长值 (输入正数增加，负数扣减)：', 'tradepro' ); ?></label>
							<input type="number" name="growth_delta" id="tp-adjust-growth" class="tp-input" style="width:100%;" placeholder="0">
						</div>

						<div class="tp-form-group">
							<label><?php _e( '操作备注：', 'tradepro' ); ?></label>
							<input type="text" name="note" class="tp-input" style="width:100%;" placeholder="<?php _e( '如：客服补偿、违规扣减', 'tradepro' ); ?>">
						</div>
					</form>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn-outline js-close-modal"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="button" class="tp-btn-primary" id="js-btn-submit-adjust"><?php _e( '确认调整', 'tradepro' ); ?></button>
				</div>
			</div>
		</div>

		<!-- JS 交互 -->
		<script>
		(function($){
			var ajaxNonce = '<?php echo wp_create_nonce( "tp_adjust_points_nonce" ); ?>';

			function closeModal() { $('#tp-adjust-modal').removeClass('active'); }
			$('.js-close-modal').on('click', closeModal);

			$('.js-btn-open-adjust').on('click', function(){
				var uid = $(this).data('id');
				var name = $(this).data('name');
				$('#tp-adjust-uid').val(uid);
				$('#tp-adjust-title').text('修改【' + name + '】的优币与成长值');
				$('#tp-adjust-points').val('0');
				$('#tp-adjust-growth').val('0');
				$('#tp-adjust-modal').addClass('active');
			});

			$('#js-btn-submit-adjust').on('click', function(){
				var $btn = $(this);
				$btn.prop('disabled', true).text('提交中...');
				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: $('#tp-adjust-form').serialize(),
					success: function(res) {
						if (res.success) {
							location.reload();
						} else {
							alert(res.data.msg || '调整失败');
							$btn.prop('disabled', false).text('确认调整');
						}
					},
					error: function() {
						alert('请求失败');
						$btn.prop('disabled', false).text('确认调整');
					}
				});
			});
		})(jQuery);
		</script>
	</div>
	<?php
}

/**
 * 视图 2：独立明细流水专页 (1:1 原型图 3，非弹窗)
 */
function tp_render_customer_point_details_page( $type = 'points_log' ) {
	$user_id = intval( $_GET['user_id'] ?? 0 );
	$user    = get_userdata( $user_id );

	$page_title = ( 'points_log' === $type ) ? __( '优币明细', 'tradepro' ) : __( '成长值明细', 'tradepro' );
	$col_source = ( 'points_log' === $type ) ? __( '优币来源', 'tradepro' ) : __( '成长值来源', 'tradepro' );
	$col_change = ( 'points_log' === $type ) ? __( '优币变化', 'tradepro' ) : __( '成长值变化', 'tradepro' );

	$phone          = get_user_meta( $user_id, 'billing_phone', true ) ?: ( '180' . sprintf( '%08d', $user_id * 1111 ) );
	$account        = $phone ?: ( $user ? ( $user->user_email ?: $user->user_login ) : '18000000000' );
	$nickname       = $user ? ( $user->display_name ?: $user->user_login ) : 'Windir';
	$level          = get_user_meta( $user_id, '_tp_level', true ) ?: '黄金会员';
	$points         = get_user_meta( $user_id, '_tp_points', true ) ?: 1000;
	$history_points = get_user_meta( $user_id, '_tp_history_points', true ) ?: 1000;
	$growth         = get_user_meta( $user_id, '_tp_growth', true ) ?: 1000;

	$logs = tp_get_user_asset_logs( $user_id, ( 'points_log' === $type ? 'points' : 'growth' ) );

	// 来源筛选
	$filter_source = sanitize_text_field( $_GET['source'] ?? '' );
	if ( ! empty( $filter_source ) ) {
		$logs = array_filter( $logs, function( $l ) use ( $filter_source ) {
			return false !== stripos( $l['source'], $filter_source );
		} );
	}

	$per_page_logs     = 10;
	$total_items_logs  = count( $logs );
	$total_pages_logs  = max( 1, (int) ceil( $total_items_logs / $per_page_logs ) );
	$current_page_logs = max( 1, min( $total_pages_logs, intval( $_GET['paged'] ?? 1 ) ) );
	$offset_logs       = ( $current_page_logs - 1 ) * $per_page_logs;
	$paged_logs        = array_slice( $logs, $offset_logs, $per_page_logs );
	?>
	<div class="wrap tp-details-wrap">
		<style>
			:root {
				--tp-primary: #ff477e;
				--tp-primary-hover: #e03268;
				--tp-border: #e2e8f0;
				--tp-bg-subtle: #f8fafc;
				--tp-text: #1e293b;
				--tp-text-muted: #64748b;
			}
			.tp-details-wrap {
				max-width: 100%;
				margin: 20px 20px 40px 0;
				box-sizing: border-box;
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
			}

			/* 顶部条 */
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
			.tp-btn-group {
				display: flex;
				gap: 10px;
			}
			.tp-btn-back {
				background: #fff;
				border: 1px solid var(--tp-border);
				padding: 6px 16px;
				border-radius: 4px;
				cursor: pointer;
				font-size: 13px;
				font-weight: 600;
				color: var(--tp-text);
				display: inline-flex;
				align-items: center;
				gap: 4px;
				text-decoration: none;
				transition: all 0.2s;
			}
			.tp-btn-back:hover { background: #f8fafc; border-color: #cbd5e1; }

			/* 用户资产摘要表 (1:1 原型图 3 顶部) */
			.tp-user-summary-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 6px;
				box-shadow: 0 1px 2px rgba(0,0,0,0.02);
				margin-bottom: 20px;
				overflow: hidden;
			}
			.tp-user-summary-table {
				width: 100%;
				border-collapse: collapse;
				text-align: center;
				font-size: 13px;
			}
			.tp-user-summary-table th {
				background: #f8fafc;
				padding: 14px 16px;
				font-weight: 600;
				color: #475569;
				border-bottom: 1px solid var(--tp-border);
			}
			.tp-user-summary-table td {
				padding: 16px;
				color: var(--tp-text);
				font-weight: 600;
			}

			/* 筛选卡片 */
			.tp-filter-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 6px;
				padding: 18px 24px;
				margin-bottom: 20px;
				box-shadow: 0 1px 2px rgba(0,0,0,0.02);
			}
			.tp-filter-header {
				display: flex;
				justify-content: space-between;
				align-items: center;
				margin-bottom: 16px;
			}
			.tp-filter-title {
				font-size: 14px;
				font-weight: 700;
				color: var(--tp-text);
				display: flex;
				align-items: center;
				gap: 6px;
			}
			.tp-filter-form {
				display: flex;
				gap: 20px;
				flex-wrap: wrap;
				align-items: center;
			}
			.tp-input {
				height: 36px;
				padding: 0 12px;
				border: 1px solid var(--tp-border);
				border-radius: 4px;
				font-size: 13px;
				outline: none;
				box-sizing: border-box;
			}

			/* 流水明细数据表 */
			.tp-log-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 6px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.02);
				overflow: hidden;
			}
			.tp-log-card-header {
				padding: 14px 20px;
				background: #fff;
				border-bottom: 1px solid var(--tp-border);
				display: flex;
				justify-content: space-between;
				align-items: center;
			}
			.tp-log-table {
				width: 100%;
				border-collapse: collapse;
				text-align: center;
				font-size: 13px;
			}
			.tp-log-table th {
				background: #f8fafc;
				padding: 14px 16px;
				font-weight: 600;
				color: #475569;
				border-bottom: 1px solid var(--tp-border);
			}
			.tp-log-table td {
				padding: 14px 16px;
				border-bottom: 1px solid #f1f5f9;
				vertical-align: middle;
				color: var(--tp-text);
			}
			.tp-log-table tr:hover td { background: #fafbfc; }

			/* 分页工具栏 (1:1 原型图，固定右下角对齐) */
			.tp-pagination-bar {
				display: flex !important;
				justify-content: flex-end !important;
				align-items: center !important;
				padding: 14px 20px;
				background: #fff;
				border-top: 1px solid var(--tp-border);
				gap: 12px;
				font-size: 13px;
				color: #64748b;
				flex-wrap: wrap;
				box-sizing: border-box;
				width: 100%;
			}
			.tp-pagination-total {
				margin-right: 8px;
				font-size: 13px;
			}
			.tp-pagination-total span {
				color: var(--tp-primary);
				font-weight: 700;
			}
			.tp-pagination-btns {
				display: inline-flex !important;
				align-items: center;
				gap: 6px;
			}
			.tp-page-btn {
				min-width: 32px;
				height: 32px;
				padding: 0 8px;
				display: inline-flex !important;
				align-items: center;
				justify-content: center;
				border: 1px solid var(--tp-border);
				background: #fff;
				color: #475569;
				border-radius: 4px;
				font-size: 13px;
				font-weight: 600;
				cursor: pointer;
				text-decoration: none;
				transition: all 0.2s;
				box-sizing: border-box;
			}
			.tp-page-btn:hover {
				border-color: var(--tp-primary);
				color: var(--tp-primary);
			}
			.tp-page-btn.active {
				background: var(--tp-primary) !important;
				border-color: var(--tp-primary) !important;
				color: #fff !important;
			}
			.tp-page-dots {
				color: #94a3b8;
				padding: 0 4px;
			}
			.tp-page-jump {
				display: inline-flex !important;
				align-items: center;
				gap: 6px;
				margin-left: 8px;
				font-size: 13px;
			}
			.tp-page-jump-input {
				width: 46px;
				height: 30px;
				text-align: center;
				border: 1px solid var(--tp-border);
				border-radius: 4px;
				font-size: 13px;
				outline: none;
				padding: 0 4px;
				box-sizing: border-box;
			}
			.tp-page-jump-input:focus {
				border-color: var(--tp-primary);
				box-shadow: 0 0 0 2px rgba(255,71,126,0.15);
			}
		</style>

		<!-- 顶部条 -->
		<div class="tp-top-bar">
			<div class="tp-top-title">
				<span class="tp-title-bar-accent"></span>
				<span><?php echo esc_html( $page_title ); ?></span>
			</div>
			<div class="tp-btn-group">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_points' ) ); ?>" class="tp-btn-back">
					<span>&lt; <?php _e( '返回', 'tradepro' ); ?></span>
				</a>
				<a href="javascript:location.reload();" class="tp-btn-back">
					<span class="dashicons dashicons-update" style="font-size:16px; width:16px; height:16px;"></span>
					<span><?php _e( '刷新', 'tradepro' ); ?></span>
				</a>
			</div>
		</div>

		<!-- 用户信息摘要表 (1:1 原型图 3 顶部) -->
		<div class="tp-user-summary-card">
			<table class="tp-user-summary-table">
				<thead>
					<tr>
						<th><?php _e( '用户账号', 'tradepro' ); ?></th>
						<th><?php _e( '用户昵称', 'tradepro' ); ?></th>
						<th><?php _e( '会员等级', 'tradepro' ); ?></th>
						<th><?php _e( '可用优币', 'tradepro' ); ?></th>
						<th><?php _e( '历史优币', 'tradepro' ); ?></th>
						<th><?php _e( '成长值', 'tradepro' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td style="font-family: monospace; font-size:14px;"><?php echo esc_html( $account ); ?></td>
						<td><?php echo esc_html( $nickname ); ?></td>
						<td>
							<span style="display:inline-block; padding:3px 10px; border-radius:12px; font-size:12px; font-weight:700; background:#fdf2f8; color:var(--tp-primary); border:1px solid #fce7f3;">
								<?php echo esc_html( $level ); ?>
							</span>
						</td>
						<td style="font-family: monospace; color:#0d9488; font-size:14px; font-weight:700;"><?php echo esc_html( $points ); ?></td>
						<td style="font-family: monospace; color:#64748b;"><?php echo esc_html( $history_points ); ?></td>
						<td style="font-family: monospace; color:var(--tp-primary); font-size:14px; font-weight:700;"><?php echo esc_html( $growth ); ?></td>
					</tr>
				</tbody>
			</table>
		</div>

		<!-- 筛选查询卡片 -->
		<div class="tp-filter-card">
			<div class="tp-filter-header">
				<span class="tp-filter-title">
					<span class="dashicons dashicons-search" style="color:#64748b; font-size:16px;"></span>
					<span><?php _e( '筛选查询', 'tradepro' ); ?></span>
				</span>
			</div>
			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="tp-filter-form">
				<input type="hidden" name="page" value="tp_customer_points">
				<input type="hidden" name="view" value="<?php echo esc_attr( $type ); ?>">
				<input type="hidden" name="user_id" value="<?php echo esc_attr( $user_id ); ?>">

				<div style="display:flex; align-items:center; gap:8px; font-size:13px; color:#475569;">
					<span><?php echo esc_html( $col_source ); ?>：</span>
					<select name="source" class="tp-input" style="width:160px;">
						<option value=""><?php _e( '全部', 'tradepro' ); ?></option>
						<option value="购物" <?php selected( $filter_source, '购物' ); ?>><?php _e( '购物奖励', 'tradepro' ); ?></option>
						<option value="管理员" <?php selected( $filter_source, '管理员' ); ?>><?php _e( '管理员修改', 'tradepro' ); ?></option>
						<option value="签到" <?php selected( $filter_source, '签到' ); ?>><?php _e( '每日签到', 'tradepro' ); ?></option>
						<option value="新手" <?php selected( $filter_source, '新手' ); ?>><?php _e( '新手欢迎奖励', 'tradepro' ); ?></option>
						<option value="评价" <?php selected( $filter_source, '评价' ); ?>><?php _e( '评价奖励', 'tradepro' ); ?></option>
					</select>
				</div>
				<button type="submit" style="background:var(--tp-primary); color:#fff; border:1px solid var(--tp-primary); height:36px; padding:0 18px; border-radius:4px; font-size:13px; font-weight:600; cursor:pointer;">
					<?php _e( '查询结果', 'tradepro' ); ?>
				</button>
				<?php if ( ! empty( $filter_source ) ) : ?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_points&view=' . $type . '&user_id=' . $user_id ) ); ?>" class="tp-btn-back" style="height:36px; box-sizing:border-box;">
						<?php _e( '重置', 'tradepro' ); ?>
					</a>
				<?php endif; ?>
			</form>
		</div>

		<!-- 数据列表卡片 (1:1 原型图 3 列表) -->
		<div class="tp-log-card">
			<div class="tp-log-card-header">
				<h3 style="font-size:14px; font-weight:700; color:var(--tp-text); display:flex; align-items:center; gap:6px; margin:0;">
					<span class="dashicons dashicons-list-view"></span>
					<span><?php _e( '数据列表', 'tradepro' ); ?></span>
				</h3>
			</div>

			<div style="overflow-x:auto;">
				<table class="tp-log-table">
					<thead>
						<tr>
							<th style="width: 25%; text-align: left; padding-left: 30px;"><?php echo esc_html( $col_source ); ?></th>
							<th style="width: 20%;"><?php echo esc_html( $col_change ); ?></th>
							<th style="width: 25%;"><?php _e( '时间', 'tradepro' ); ?></th>
							<th style="width: 30%; text-align: left; padding-left: 20px;"><?php _e( '备注', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( ! empty( $paged_logs ) ) : ?>
							<?php foreach ( $paged_logs as $l ) :
								$is_plus = strpos( $l['amount'], '+' ) !== false;
								?>
								<tr>
									<td style="text-align: left; padding-left: 30px; font-weight:600;"><?php echo esc_html( $l['source'] ); ?></td>
									<td style="font-family: monospace; font-weight:700; font-size:14px; color: <?php echo $is_plus ? '#16a34a' : '#ef4444'; ?>;">
										<?php echo esc_html( $l['amount'] ); ?>
									</td>
									<td style="color:#64748b; font-family:monospace;"><?php echo esc_html( $l['time'] ); ?></td>
									<td style="text-align: left; padding-left: 20px; color:#475569;"><?php echo esc_html( $l['note'] ); ?></td>
								</tr>
							<?php endforeach; ?>
						<?php else : ?>
							<tr>
								<td colspan="4" style="padding:40px; color:var(--tp-text-muted);">
									<?php _e( '暂无相关明细流水记录', 'tradepro' ); ?>
								</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<!-- 分页工具栏 (真实动态分页) -->
			<div class="tp-pagination-bar">
				<div class="tp-pagination-total">
					<?php _e( '共', 'tradepro' ); ?> <span><?php echo esc_html( $total_pages_logs ); ?></span> <?php _e( '页', 'tradepro' ); ?> / <span><?php echo esc_html( $total_items_logs ); ?></span> <?php _e( '条数据', 'tradepro' ); ?>
				</div>
				<div class="tp-pagination-btns">
					<?php
					$base_url_logs = remove_query_arg( 'paged' );
					if ( $current_page_logs > 1 ) {
						printf( '<a href="%s" class="tp-page-btn">&lt;</a>', esc_url( add_query_arg( 'paged', $current_page_logs - 1, $base_url_logs ) ) );
					} else {
						echo '<button type="button" class="tp-page-btn" disabled>&lt;</button>';
					}

					for ( $i = 1; $i <= $total_pages_logs; $i++ ) {
						if ( $i == $current_page_logs ) {
							printf( '<span class="tp-page-btn active">%d</span>', $i );
						} elseif ( $i <= 3 || $i > $total_pages_logs - 2 || abs( $i - $current_page_logs ) <= 1 ) {
							printf( '<a href="%s" class="tp-page-btn">%d</a>', esc_url( add_query_arg( 'paged', $i, $base_url_logs ) ), $i );
						} elseif ( $i == 4 && $current_page_logs > 4 ) {
							echo '<span class="tp-page-dots">...</span>';
						} elseif ( $i == $total_pages_logs - 2 && $current_page_logs < $total_pages_logs - 3 ) {
							echo '<span class="tp-page-dots">...</span>';
						}
					}

					if ( $current_page_logs < $total_pages_logs ) {
						printf( '<a href="%s" class="tp-page-btn">&gt;</a>', esc_url( add_query_arg( 'paged', $current_page_logs + 1, $base_url_logs ) ) );
					} else {
						echo '<button type="button" class="tp-page-btn" disabled>&gt;</button>';
					}
					?>
				</div>
				<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="tp-page-jump" style="display:inline-flex; align-items:center;">
					<?php
					foreach ( $_GET as $k => $v ) {
						if ( 'paged' !== $k ) {
							echo '<input type="hidden" name="' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '">';
						}
					}
					?>
					<span><?php _e( '跳至', 'tradepro' ); ?></span>
					<input type="number" name="paged" class="tp-page-jump-input" value="<?php echo esc_attr( $current_page_logs ); ?>" min="1" max="<?php echo esc_attr( $total_pages_logs ); ?>" onkeydown="if(event.key==='Enter'){this.form.submit();}">
					<span><?php _e( '页', 'tradepro' ); ?></span>
				</form>
			</div>
		</div>
	</div>
	<?php
}

/**
 * AJAX 接口：管理员快捷调账
 */
function tp_ajax_admin_adjust_customer_points() {
	check_ajax_referer( 'tp_adjust_points_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$user_id      = intval( $_POST['user_id'] ?? 0 );
	$points_delta = intval( $_POST['points_delta'] ?? 0 );
	$growth_delta = intval( $_POST['growth_delta'] ?? 0 );
	$note         = sanitize_text_field( $_POST['note'] ?? '无' );

	if ( ! $user_id ) {
		wp_send_json_error( array( 'msg' => '参数错误' ) );
	}

	$user = get_user_by( 'id', $user_id );
	if ( ! $user ) {
		wp_send_json_error( array( 'msg' => '会员不存在' ) );
	}

	$now_time = current_time( 'mysql' );

	// 1. 调整优币
	if ( 0 !== $points_delta ) {
		$cur_points = intval( get_user_meta( $user_id, '_tp_points', true ) );
		$new_points = max( 0, $cur_points + $points_delta );
		update_user_meta( $user_id, '_tp_points', $new_points );

		if ( $points_delta > 0 ) {
			$cur_history = intval( get_user_meta( $user_id, '_tp_history_points', true ) );
			update_user_meta( $user_id, '_tp_history_points', $cur_history + $points_delta );
		}

		$pts_logs = tp_get_user_asset_logs( $user_id, 'points' );
		array_unshift( $pts_logs, array(
			'source' => __( '管理员修改', 'tradepro' ),
			'amount' => ( $points_delta > 0 ? '+' . $points_delta : (string) $points_delta ),
			'time'   => $now_time,
			'note'   => '操作人员: ' . wp_get_current_user()->user_login . ' 操作备注: ' . ( $note ?: '无' ),
		) );
		update_user_meta( $user_id, '_tp_points_logs', $pts_logs );
	}

	// 2. 调整成长值
	if ( 0 !== $growth_delta ) {
		$cur_growth = intval( get_user_meta( $user_id, '_tp_growth', true ) );
		$new_growth = max( 0, $cur_growth + $growth_delta );
		update_user_meta( $user_id, '_tp_growth', $new_growth );

		$growth_logs = tp_get_user_asset_logs( $user_id, 'growth' );
		array_unshift( $growth_logs, array(
			'source' => __( '管理员调整', 'tradepro' ),
			'amount' => ( $growth_delta > 0 ? '+' . $growth_delta : (string) $growth_delta ),
			'time'   => $now_time,
			'note'   => '操作人员: ' . wp_get_current_user()->user_login . ' 操作备注: ' . ( $note ?: '无' ),
		) );
		update_user_meta( $user_id, '_tp_growth_logs', $growth_logs );
	}

	wp_send_json_success();
}
add_action( 'wp_ajax_tp_admin_adjust_customer_points', 'tp_ajax_admin_adjust_customer_points' );
