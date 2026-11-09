<?php
/**
 * TradePro 现代电商会员/客户管理中心
 * 基于现代 SaaS 电商后台设计，提供会员指标卡片、消费分析、等级与积分体系、客户画像与标签管理
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册会员管理后台菜单
 */
function tp_register_customers_admin_page() {
	add_menu_page(
		__( '会员管理', 'tradepro' ),
		__( '会员管理', 'tradepro' ),
		'manage_options',
		'tp_customers',
		'tp_render_customers_admin_page',
		'dashicons-admin-users',
		28
	);
}
if ( ! function_exists( 'tp_register_customers_admin_menu' ) ) {
	add_action( 'admin_menu', 'tp_register_customers_admin_page', 28 );
}

/**
 * 辅助函数：聚合全站客户数据 (包括已注册会员与下单买家)
 */
function tp_get_customer_aggregate_data() {
	$customers = array();

	// 1. 获取所有已注册的 WordPress 用户
	$wp_users = get_users();
	foreach ( $wp_users as $u ) {
		$email = strtolower( trim( $u->user_email ) );
		$name  = $u->display_name ?: $u->user_login;
		$phone = get_user_meta( $u->ID, 'billing_phone', true ) ?: ( get_user_meta( $u->ID, '_tp_phone', true ) ?: '' );

		$customers[ $email ] = array(
			'user_id'       => $u->ID,
			'name'          => $name,
			'email'         => $email,
			'phone'         => $phone,
			'address'       => get_user_meta( $u->ID, '_tp_address', true ) ?: '',
			'level'         => get_user_meta( $u->ID, '_tp_level', true ) ?: '',
			'points'        => get_user_meta( $u->ID, '_tp_points', true ),
			'status'        => get_user_meta( $u->ID, '_tp_user_status', true ) ?: 'active',
			'tags'          => get_user_meta( $u->ID, '_tp_tags', true ) ?: array(),
			'notes'         => get_user_meta( $u->ID, '_tp_notes', true ) ?: '',
			'total_spent'   => 0,
			'order_count'   => 0,
			'register_time' => $u->user_registered,
			'last_active'   => $u->user_registered,
			'orders'        => array(),
		);
	}

	// 2. 获取所有历史订单以计算消费与关联订单
	$orders = get_posts( array(
		'post_type'      => 'tp_order',
		'post_status'    => 'publish',
		'posts_per_page' => 1000,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );


	foreach ( $orders as $ord ) {
		$c_meta = get_post_meta( $ord->ID, '_tp_customer', true );
		$total  = floatval( get_post_meta( $ord->ID, '_tp_total', true ) );
		$st     = get_post_meta( $ord->ID, '_tp_status', true ) ?: 'pending';
		$o_date = get_the_date( 'Y-m-d H:i', $ord );

		$email = strtolower( trim( $c_meta['email'] ?? '' ) );
		if ( ! $email ) {
			continue;
		}

		if ( ! isset( $customers[ $email ] ) ) {
			$custom_crm = get_option( '_tp_crm_' . md5( $email ), array() );
			$customers[ $email ] = array(
				'user_id'       => 0,
				'name'          => $c_meta['name'] ?? __( '商城买家', 'tradepro' ),
				'email'         => $email,
				'phone'         => $c_meta['phone'] ?? '',
				'address'       => $c_meta['address'] ?? '',
				'level'         => $custom_crm['level'] ?? '',
				'points'        => $custom_crm['points'] ?? null,
				'status'        => $custom_crm['status'] ?? 'active',
				'tags'          => $custom_crm['tags'] ?? array(),
				'notes'         => $custom_crm['notes'] ?? '',
				'total_spent'   => 0,
				'order_count'   => 0,
				'register_time' => $ord->post_date,
				'last_active'   => $ord->post_date,
				'orders'        => array(),
			);
		}

		// 累计消费与订单
		if ( 'cancelled' !== $st ) {
			$customers[ $email ]['total_spent'] += $total;
		}
		$customers[ $email ]['order_count']++;
		$customers[ $email ]['orders'][] = array(
			'id'     => $ord->ID,
			'date'   => $o_date,
			'total'  => $total,
			'status' => $st,
		);

		if ( ! empty( $c_meta['phone'] ) && empty( $customers[ $email ]['phone'] ) ) {
			$customers[ $email ]['phone'] = $c_meta['phone'];
		}
		if ( ! empty( $c_meta['address'] ) && empty( $customers[ $email ]['address'] ) ) {
			$customers[ $email ]['address'] = $c_meta['address'];
		}

		// 更新最近活跃时间
		if ( strtotime( $ord->post_date ) > strtotime( $customers[ $email ]['last_active'] ) ) {
			$customers[ $email ]['last_active'] = $ord->post_date;
		}
	}

	// 3. 计算等级与积分默认值
	foreach ( $customers as $k => $c ) {
		if ( empty( $c['level'] ) ) {
			if ( $c['total_spent'] >= 5000 ) {
				$customers[ $k ]['level'] = '钻石';
			} elseif ( $c['total_spent'] >= 1000 ) {
				$customers[ $k ]['level'] = '金卡';
			} elseif ( $c['total_spent'] >= 200 ) {
				$customers[ $k ]['level'] = '银卡';
			} else {
				$customers[ $k ]['level'] = '普通';
			}
		}
		if ( null === $c['points'] ) {
			$customers[ $k ]['points'] = floor( $c['total_spent'] );
		}
	}

	return $customers;
}

/**
 * 会员管理中心页面渲染
 */
function tp_render_customers_admin_page() {
	$currency = tp_opt( 'tp_currency', '$' );
	$all_customers = tp_get_customer_aggregate_data();

	// 筛选参数
	$current_level  = sanitize_text_field( $_GET['level'] ?? 'all' );
	$current_status = sanitize_text_field( $_GET['status'] ?? 'all' );
	$search_kw      = sanitize_text_field( $_GET['s'] ?? '' );
	$paged          = max( 1, intval( $_GET['paged'] ?? 1 ) );
	$per_page       = 15;

	// 统计指标
	$count_all    = count( $all_customers );
	$count_active = 0;
	$count_vip    = 0;
	$count_normal = 0;

	foreach ( $all_customers as $c ) {
		if ( 'active' === $c['status'] ) {
			$count_active++;
		}
		if ( in_array( $c['level'], array( '金卡', '钻石' ), true ) ) {
			$count_vip++;
		}
		if ( '普通' === $c['level'] ) {
			$count_normal++;
		}
	}

	// 过滤会员列表
	$filtered = array();
	foreach ( $all_customers as $c ) {
		if ( 'all' !== $current_level && $c['level'] !== $current_level ) {
			continue;
		}
		if ( 'all' !== $current_status && $c['status'] !== $current_status ) {
			continue;
		}
		if ( ! empty( $search_kw ) ) {
			$kw = mb_strtolower( $search_kw );
			$match_name  = ( false !== mb_strpos( mb_strtolower( $c['name'] ), $kw ) );
			$match_email = ( false !== mb_strpos( mb_strtolower( $c['email'] ), $kw ) );
			$match_phone = ( false !== mb_strpos( $c['phone'], $kw ) );
			if ( ! $match_name && ! $match_email && ! $match_phone ) {
				continue;
			}
		}
		$filtered[] = $c;
	}

	$total_items = count( $filtered );
	$total_pages = max( 1, ceil( $total_items / $per_page ) );
	$offset      = ( $paged - 1 ) * $per_page;
	$page_items  = array_slice( $filtered, $offset, $per_page );

	$level_styles = array(
		'普通' => array( 'bg' => '#f1f5f9', 'color' => '#64748b', 'border' => '#e2e8f0' ),
		'银卡' => array( 'bg' => '#f0f9ff', 'color' => '#0284c7', 'border' => '#bae6fd' ),
		'金卡' => array( 'bg' => '#fefce8', 'color' => '#ca8a04', 'border' => '#fef08a' ),
		'钻石' => array( 'bg' => '#faf5ff', 'color' => '#9333ea', 'border' => '#e9d5ff' ),
	);

	$status_styles = array(
		'active'   => array( 'label' => __( '正常', 'tradepro' ), 'bg' => '#dcfce7', 'color' => '#16a34a', 'border' => '#bbf7d0' ),
		'inactive' => array( 'label' => __( '休眠', 'tradepro' ), 'bg' => '#f1f5f9', 'color' => '#64748b', 'border' => '#e2e8f0' ),
		'frozen'   => array( 'label' => __( '冻结', 'tradepro' ), 'bg' => '#fee2e2', 'color' => '#ef4444', 'border' => '#fecaca' ),
	);
	?>
	<div class="wrap tp-cust-hub-wrap">
		<style>
			:root {
				--tp-primary: #ff477e;
				--tp-primary-hover: #e03268;
				--tp-border: #e2e8f0;
				--tp-bg-subtle: #f8fafc;
				--tp-text: #1e293b;
				--tp-text-muted: #64748b;
			}
			.tp-cust-hub-wrap {
				max-width: 100%;
				margin: 20px 20px 40px 0;
				box-sizing: border-box;
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
			}
			.tp-page-header {
				display: flex;
				justify-content: space-between;
				align-items: center;
				margin-bottom: 24px;
			}
			.tp-page-header h1 {
				font-size: 24px;
				font-weight: 700;
				color: var(--tp-text);
				margin: 0 0 4px 0;
				display: flex;
				align-items: center;
				gap: 10px;
			}
			.tp-page-header p {
				color: var(--tp-text-muted);
				margin: 0;
				font-size: 14px;
			}

			/* 统计卡片 */
			.tp-stat-grid {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
				gap: 16px;
				margin-bottom: 24px;
			}
			.tp-stat-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 12px;
				padding: 16px 20px;
				display: flex;
				align-items: center;
				gap: 16px;
				text-decoration: none;
				color: inherit;
				transition: all 0.2s ease;
				box-shadow: 0 1px 3px rgba(0,0,0,0.03);
			}
			.tp-stat-card:hover, .tp-stat-card.active {
				transform: translateY(-2px);
				box-shadow: 0 8px 16px rgba(0,0,0,0.06);
				border-color: #cbd5e1;
			}
			.tp-stat-card.active {
				border-color: var(--tp-primary);
				background: #fff5f8;
			}
			.tp-stat-icon {
				width: 48px;
				height: 48px;
				border-radius: 10px;
				display: flex;
				align-items: center;
				justify-content: center;
				font-size: 22px;
				flex-shrink: 0;
			}
			.tp-stat-icon .dashicons {
				font-size: 24px;
				width: 24px;
				height: 24px;
			}
			.tp-stat-info .tp-stat-count {
				font-size: 24px;
				font-weight: 800;
				color: var(--tp-text);
				line-height: 1.1;
			}
			.tp-stat-info .tp-stat-label {
				font-size: 13px;
				color: var(--tp-text-muted);
				margin-top: 4px;
			}

			/* 主卡片面板 */
			.tp-main-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 12px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.03);
				overflow: hidden;
			}

			/* 工具栏 */
			.tp-toolbar {
				padding: 16px 20px;
				display: flex;
				justify-content: space-between;
				align-items: center;
				gap: 16px;
				flex-wrap: wrap;
				background: #fff;
				border-bottom: 1px solid var(--tp-border);
			}
			.tp-search-form {
				display: flex;
				gap: 10px;
				flex-wrap: wrap;
				align-items: center;
			}
			.tp-input {
				height: 36px;
				padding: 0 12px;
				border: 1px solid var(--tp-border);
				border-radius: 6px;
				font-size: 13px;
				outline: none;
				transition: border-color 0.2s;
				box-sizing: border-box;
			}
			.tp-input:focus {
				border-color: var(--tp-primary);
				box-shadow: 0 0 0 2px rgba(255,71,126,0.15);
			}

			/* 按钮系统 */
			.tp-btn {
				display: inline-flex !important;
				flex-direction: row !important;
				flex-wrap: nowrap !important;
				align-items: center !important;
				justify-content: center !important;
				gap: 4px !important;
				height: 32px;
				line-height: 1 !important;
				padding: 0 12px !important;
				font-size: 13px !important;
				font-weight: 600 !important;
				border-radius: 6px !important;
				cursor: pointer;
				border: 1px solid transparent !important;
				text-decoration: none !important;
				transition: all 0.2s ease;
				white-space: nowrap !important;
				box-sizing: border-box !important;
				vertical-align: middle;
				flex-shrink: 0 !important;
			}
			.tp-btn span {
				white-space: nowrap !important;
				display: inline-block !important;
				line-height: 1 !important;
			}
			.tp-btn .dashicons {
				font-size: 16px !important;
				width: 16px !important;
				height: 16px !important;
				line-height: 16px !important;
				margin: 0 !important;
				padding: 0 !important;
				display: inline-block !important;
			}
			.tp-btn-primary {
				background: var(--tp-primary) !important;
				color: #fff !important;
			}
			.tp-btn-primary:hover {
				background: var(--tp-primary-hover) !important;
				color: #fff !important;
			}
			.tp-btn-secondary {
				background: #f1f5f9 !important;
				color: #334155 !important;
				border-color: #e2e8f0 !important;
			}
			.tp-btn-secondary:hover {
				background: #e2e8f0 !important;
				color: #0f172a !important;
			}
			.tp-btn-outline {
				background: #fff !important;
				color: #334155 !important;
				border-color: #cbd5e1 !important;
			}
			.tp-btn-outline:hover {
				background: #f8fafc !important;
			}
			.tp-btn-danger {
				background: #fee2e2 !important;
				color: #ef4444 !important;
				border-color: #fecaca !important;
			}
			.tp-btn-danger:hover {
				background: #ef4444 !important;
				color: #fff !important;
			}
			.tp-btn-sm {
				height: 28px !important;
				padding: 0 10px !important;
				font-size: 12px !important;
			}

			/* 会员表格 */
			.tp-table-responsive {
				overflow-x: auto;
			}
			.tp-cust-table {
				width: 100%;
				border-collapse: collapse;
				text-align: left;
				font-size: 13px;
			}
			.tp-cust-table th {
				background: #f8fafc;
				padding: 12px 16px;
				font-weight: 600;
				color: #475569;
				border-bottom: 1px solid var(--tp-border);
				white-space: nowrap;
			}
			.tp-cust-table td {
				padding: 14px 16px;
				border-bottom: 1px solid #f1f5f9;
				vertical-align: middle;
			}
			.tp-cust-table tr:hover td {
				background: #fafbfc;
			}
			.tp-cust-item {
				display: flex;
				align-items: center;
				gap: 12px;
			}
			.tp-cust-avatar {
				width: 44px;
				height: 44px;
				border-radius: 50%;
				background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
				color: #fff;
				display: flex;
				align-items: center;
				justify-content: center;
				font-weight: 700;
				font-size: 16px;
				flex-shrink: 0;
				text-transform: uppercase;
				box-shadow: 0 2px 4px rgba(255,117,140,0.25);
			}
			.tp-cust-name {
				font-weight: 700;
				color: var(--tp-text);
				font-size: 14px;
			}
			.tp-cust-contact {
				font-size: 12px;
				color: var(--tp-text-muted);
				margin-top: 2px;
			}
			.tp-badge {
				display: inline-flex;
				align-items: center;
				gap: 4px;
				padding: 4px 10px;
				border-radius: 20px;
				font-size: 12px;
				font-weight: 600;
				line-height: 1;
				white-space: nowrap;
			}
			.tp-action-group {
				display: flex !important;
				gap: 6px !important;
				align-items: center !important;
				justify-content: flex-end !important;
				white-space: nowrap !important;
				min-width: 200px !important;
			}

			/* 模态框 (Modal) */
			.tp-modal-overlay {
				position: fixed;
				top: 0;
				left: 0;
				right: 0;
				bottom: 0;
				background: rgba(15, 23, 42, 0.6);
				backdrop-filter: blur(2px);
				z-index: 99999;
				display: none;
				align-items: center;
				justify-content: center;
			}
			.tp-modal-overlay.active {
				display: flex;
			}
			.tp-modal-box {
				background: #fff;
				border-radius: 14px;
				width: 90%;
				max-width: 640px;
				max-height: 90vh;
				display: flex;
				flex-direction: column;
				box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);
				overflow: hidden;
				animation: tpModalFade 0.2s ease-out;
			}
			@keyframes tpModalFade {
				from { opacity: 0; transform: scale(0.96); }
				to { opacity: 1; transform: scale(1); }
			}
			.tp-modal-header {
				padding: 16px 24px;
				border-bottom: 1px solid var(--tp-border);
				display: flex;
				justify-content: space-between;
				align-items: center;
				background: #f8fafc;
			}
			.tp-modal-header h3 {
				margin: 0;
				font-size: 17px;
				font-weight: 700;
				color: var(--tp-text);
				display: flex;
				align-items: center;
				gap: 10px;
			}
			.tp-modal-close {
				background: none;
				border: none;
				font-size: 20px;
				color: var(--tp-text-muted);
				cursor: pointer;
				padding: 4px;
			}
			.tp-modal-close:hover {
				color: var(--tp-text);
			}
			.tp-modal-body {
				padding: 24px;
				overflow-y: auto;
				flex: 1;
			}
			.tp-modal-footer {
				padding: 16px 24px;
				border-top: 1px solid var(--tp-border);
				display: flex;
				justify-content: flex-end;
				gap: 10px;
				background: #f8fafc;
			}
			.tp-form-group {
				margin-bottom: 16px;
			}
			.tp-form-group label {
				display: block;
				font-weight: 600;
				margin-bottom: 6px;
				color: var(--tp-text);
				font-size: 13px;
			}
		</style>

		<!-- 顶部 Tab 导航 (联动客户中心 6 大业务子模块) -->
		<div class="tp-nav-tabs" style="display:flex; gap:8px; margin-bottom:20px; border-bottom:1px solid var(--tp-border); flex-wrap:wrap;">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customers' ) ); ?>" class="tp-tab-item active" style="padding:10px 16px; font-size:13px; font-weight:600; color:var(--tp-primary); text-decoration:none; border-bottom:2px solid var(--tp-primary); display:inline-flex; align-items:center; gap:6px;">
				<span class="dashicons dashicons-admin-users"></span> <?php _e( '全部客户', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_tags' ) ); ?>" class="tp-tab-item" style="padding:10px 16px; font-size:13px; font-weight:600; color:var(--tp-text-muted); text-decoration:none; border-bottom:2px solid transparent; display:inline-flex; align-items:center; gap:6px;">
				<span class="dashicons dashicons-tag"></span> <?php _e( '客户标签', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_levels' ) ); ?>" class="tp-tab-item" style="padding:10px 16px; font-size:13px; font-weight:600; color:var(--tp-text-muted); text-decoration:none; border-bottom:2px solid transparent; display:inline-flex; align-items:center; gap:6px;">
				<span class="dashicons dashicons-awards"></span> <?php _e( '客户等级', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_import' ) ); ?>" class="tp-tab-item" style="padding:10px 16px; font-size:13px; font-weight:600; color:var(--tp-text-muted); text-decoration:none; border-bottom:2px solid transparent; display:inline-flex; align-items:center; gap:6px;">
				<span class="dashicons dashicons-upload"></span> <?php _e( '客户导入', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_growth_rules' ) ); ?>" class="tp-tab-item" style="padding:10px 16px; font-size:13px; font-weight:600; color:var(--tp-text-muted); text-decoration:none; border-bottom:2px solid transparent; display:inline-flex; align-items:center; gap:6px;">
				<span class="dashicons dashicons-chart-line"></span> <?php _e( '成长值规则', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_points_rules' ) ); ?>" class="tp-tab-item" style="padding:10px 16px; font-size:13px; font-weight:600; color:var(--tp-text-muted); text-decoration:none; border-bottom:2px solid transparent; display:inline-flex; align-items:center; gap:6px;">
				<span class="dashicons dashicons-database"></span> <?php _e( '积分规则', 'tradepro' ); ?>
			</a>
		</div>

		<!-- 页面标题 -->
		<div class="tp-page-header">
			<div>
				<h1><span class="dashicons dashicons-admin-users"></span> <?php _e( '会员与客户管理中心', 'tradepro' ); ?></h1>
				<p><?php _e( '全景监控客户资产，分析历史消费行为、管理会员等级、积分与专属标签', 'tradepro' ); ?></p>
			</div>
			<div style="display:flex; gap:10px; align-items:center;">
				<a href="<?php echo admin_url('admin-ajax.php?action=tp_export_customers'); ?>" class="tp-btn tp-btn-secondary" target="_blank" style="text-decoration:none; display:inline-flex; align-items:center; gap:4px;">
					<span class="dashicons dashicons-download" style="font-size:14px; margin-top:2px;"></span> <span><?php _e( '导出报表 (CSV)', 'tradepro' ); ?></span>
				</a>
				<button type="button" class="tp-btn tp-btn-primary" id="js-btn-open-add-customer">
					<span class="dashicons dashicons-plus-alt2"></span> <span><?php _e( '新增会员档案', 'tradepro' ); ?></span>
				</button>
			</div>
		</div>


		<!-- 4 大指标统计卡片 -->
		<div class="tp-stat-grid">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customers' ) ); ?>" class="tp-stat-card <?php echo ( 'all' === $current_level && 'all' === $current_status ) ? 'active' : ''; ?>">
				<div class="tp-stat-icon" style="background: #f1f5f9; color: #475569;">
					<span class="dashicons dashicons-groups"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count"><?php echo esc_html( $count_all ); ?></div>
					<div class="tp-stat-label"><?php _e( '会员客户总数', 'tradepro' ); ?></div>
				</div>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customers&status=active' ) ); ?>" class="tp-stat-card <?php echo 'active' === $current_status ? 'active' : ''; ?>">
				<div class="tp-stat-icon" style="background: #dcfce7; color: #16a34a;">
					<span class="dashicons dashicons-yes-alt"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count" style="color:#16a34a;"><?php echo esc_html( $count_active ); ?></div>
					<div class="tp-stat-label"><?php _e( '活跃客户', 'tradepro' ); ?></div>
				</div>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customers&level=钻石' ) ); ?>" class="tp-stat-card <?php echo in_array( $current_level, array( '金卡', '钻石' ), true ) ? 'active' : ''; ?>">
				<div class="tp-stat-icon" style="background: #faf5ff; color: #9333ea;">
					<span class="dashicons dashicons-awards"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count" style="color:#9333ea;"><?php echo esc_html( $count_vip ); ?></div>
					<div class="tp-stat-label"><?php _e( 'VIP 高价值会员', 'tradepro' ); ?></div>
				</div>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customers&level=普通' ) ); ?>" class="tp-stat-card <?php echo '普通' === $current_level ? 'active' : ''; ?>">
				<div class="tp-stat-icon" style="background: #f1f5f9; color: #64748b;">
					<span class="dashicons dashicons-admin-users"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count" style="color:#64748b;"><?php echo esc_html( $count_normal ); ?></div>
					<div class="tp-stat-label"><?php _e( '普通/新客', 'tradepro' ); ?></div>
				</div>
			</a>
		</div>

		<!-- 主面板 -->
		<div class="tp-main-card">
			<!-- 工具栏 -->
			<div class="tp-toolbar">
				<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="tp-search-form">
					<input type="hidden" name="page" value="tp_customers">

					<input type="text" name="s" class="tp-input" placeholder="<?php _e( '搜索会员姓名 / 手机号 / 邮箱...', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_kw ); ?>" style="width: 280px;">

					<select name="level" class="tp-input" style="height:36px;">
						<option value="all"><?php _e( '全部等级', 'tradepro' ); ?></option>
						<option value="普通" <?php selected( $current_level, '普通' ); ?>><?php _e( '普通会员', 'tradepro' ); ?></option>
						<option value="银卡" <?php selected( $current_level, '银卡' ); ?>><?php _e( '银卡会员', 'tradepro' ); ?></option>
						<option value="金卡" <?php selected( $current_level, '金卡' ); ?>><?php _e( '金卡会员', 'tradepro' ); ?></option>
						<option value="钻石" <?php selected( $current_level, '钻石' ); ?>><?php _e( '钻石会员', 'tradepro' ); ?></option>
					</select>

					<select name="status" class="tp-input" style="height:36px;">
						<option value="all"><?php _e( '全部状态', 'tradepro' ); ?></option>
						<option value="active" <?php selected( $current_status, 'active' ); ?>><?php _e( '正常', 'tradepro' ); ?></option>
						<option value="inactive" <?php selected( $current_status, 'inactive' ); ?>><?php _e( '休眠', 'tradepro' ); ?></option>
						<option value="frozen" <?php selected( $current_status, 'frozen' ); ?>><?php _e( '冻结', 'tradepro' ); ?></option>
					</select>

					<button type="submit" class="tp-btn tp-btn-secondary">
						<span class="dashicons dashicons-search" style="margin-top:2px;"></span> <span><?php _e( '筛选', 'tradepro' ); ?></span>
					</button>

					<?php if ( ! empty( $search_kw ) || 'all' !== $current_level || 'all' !== $current_status ) : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customers' ) ); ?>" class="tp-btn tp-btn-outline">
							<span><?php _e( '重置', 'tradepro' ); ?></span>
						</a>
					<?php endif; ?>
				</form>
			</div>

			<!-- 会员表格 -->
			<div class="tp-table-responsive">
				<table class="tp-cust-table">
					<thead>
						<tr>
							<th><?php _e( '会员信息', 'tradepro' ); ?></th>
							<th style="width: 110px;"><?php _e( '会员等级', 'tradepro' ); ?></th>
							<th style="width: 130px;"><?php _e( '累计消费', 'tradepro' ); ?></th>
							<th style="width: 90px;"><?php _e( '订单数', 'tradepro' ); ?></th>
							<th style="width: 90px;"><?php _e( '积分', 'tradepro' ); ?></th>
							<th style="width: 90px;"><?php _e( '状态', 'tradepro' ); ?></th>
							<th style="width: 140px;"><?php _e( '最近活跃', 'tradepro' ); ?></th>
							<th style="width: 180px; text-align: right;"><?php _e( '操作', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( ! empty( $page_items ) ) : ?>
							<?php foreach ( $page_items as $c ) :
								$first_char = mb_substr( $c['name'], 0, 1 );
								$lvl_style  = $level_styles[ $c['level'] ] ?? $level_styles['普通'];
								$st_style   = $status_styles[ $c['status'] ] ?? $status_styles['active'];
								?>
								<tr>
									<td>
										<div class="tp-cust-item">
											<div class="tp-cust-avatar"><?php echo esc_html( $first_char ); ?></div>
											<div>
												<div class="tp-cust-name"><?php echo esc_html( $c['name'] ); ?></div>
												<div class="tp-cust-contact"><?php echo esc_html( $c['phone'] ?: $c['email'] ); ?></div>
												<?php if ( ! empty( $c['tags'] ) ) : ?>
													<div style="margin-top:4px; display:flex; gap:4px; flex-wrap:wrap;">
														<?php foreach ( (array) $c['tags'] as $t ) : ?>
															<span style="font-size:10px; background:#f1f5f9; color:#475569; padding:1px 5px; border-radius:3px;"><?php echo esc_html( $t ); ?></span>
														<?php endforeach; ?>
													</div>
												<?php endif; ?>
											</div>
										</div>
									</td>
									<td>
										<span class="tp-badge" style="background:<?php echo esc_attr( $lvl_style['bg'] ); ?>; color:<?php echo esc_attr( $lvl_style['color'] ); ?>; border:1px solid <?php echo esc_attr( $lvl_style['border'] ); ?>;">
											<span class="dashicons dashicons-awards" style="font-size:13px; width:13px; height:13px;"></span>
											<?php echo esc_html( $c['level'] ); ?>
										</span>
									</td>
									<td>
										<div style="font-size:15px; font-weight:800; color:var(--tp-text);">
											<?php echo esc_html( $currency . number_format( (float) $c['total_spent'], 2 ) ); ?>
										</div>
									</td>
									<td>
										<span style="font-weight:700; color:#334155;"><?php echo esc_html( $c['order_count'] ); ?></span> 笔
									</td>
									<td>
										<span style="font-weight:600; color:#0284c7;"><?php echo esc_html( $c['points'] ); ?></span>
									</td>
									<td>
										<span class="tp-badge" style="background:<?php echo esc_attr( $st_style['bg'] ); ?>; color:<?php echo esc_attr( $st_style['color'] ); ?>; border:1px solid <?php echo esc_attr( $st_style['border'] ); ?>;">
											<?php echo esc_html( $st_style['label'] ); ?>
										</span>
									</td>
									<td>
										<span style="color:#64748b; font-size:12px;"><?php echo esc_html( date( 'Y-m-d H:i', strtotime( $c['last_active'] ) ) ); ?></span>
									</td>
									<td>
										<div class="tp-action-group">
											<button type="button" class="tp-btn tp-btn-secondary tp-btn-sm js-view-cust-profile" data-email="<?php echo esc_attr( $c['email'] ); ?>">
												<span class="dashicons dashicons-id-alt"></span> <span><?php _e( '画像', 'tradepro' ); ?></span>
											</button>
											<button type="button" class="tp-btn tp-btn-outline tp-btn-sm js-open-edit-cust"
												data-email="<?php echo esc_attr( $c['email'] ); ?>"
												data-name="<?php echo esc_attr( $c['name'] ); ?>"
												data-phone="<?php echo esc_attr( $c['phone'] ); ?>"
												data-address="<?php echo esc_attr( $c['address'] ); ?>"
												data-level="<?php echo esc_attr( $c['level'] ); ?>"
												data-points="<?php echo esc_attr( $c['points'] ); ?>"
												data-status="<?php echo esc_attr( $c['status'] ); ?>"
												data-notes="<?php echo esc_attr( $c['notes'] ); ?>"
												data-tags="<?php echo esc_attr( implode( ',', (array) $c['tags'] ) ); ?>">
												<span class="dashicons dashicons-edit"></span> <span><?php _e( '编辑', 'tradepro' ); ?></span>
											</button>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php else : ?>
							<tr>
								<td colspan="8" style="text-align:center; padding:48px; color:var(--tp-text-muted);">
									<span class="dashicons dashicons-admin-users" style="font-size:36px; width:36px; height:36px; display:block; margin:0 auto 10px; color:#cbd5e1;"></span>
									<?php _e( '暂无匹配的会员客户记录', 'tradepro' ); ?>
								</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<!-- 分页栏 -->
			<?php if ( $total_pages > 1 ) : ?>
				<div class="tp-pagination-bar" style="padding:16px 20px; display:flex; justify-content:space-between; align-items:center; background:#fff;">
					<div style="font-size:13px; color:var(--tp-text-muted);">
						<?php printf( __( '共 %d 位会员，当前第 %d / %d 页', 'tradepro' ), $total_items, $paged, $total_pages ); ?>
					</div>
					<div class="tp-page-numbers" style="display:flex; gap:4px;">
						<?php
						echo paginate_links( array(
							'base'      => add_query_arg( 'paged', '%#%' ),
							'format'    => '',
							'prev_text' => '&laquo;',
							'next_text' => '&raquo;',
							'total'     => $total_pages,
							'current'   => $paged,
						) );
						?>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<!-- 模态框 1：会员全景画像 (Customer Profile Modal) -->
		<div id="tp-cust-profile-modal" class="tp-modal-overlay">
			<div class="tp-modal-box" style="max-width: 720px;">
				<div class="tp-modal-header">
					<h3><span class="dashicons dashicons-id-alt"></span> <span><?php _e( '客户全景画像', 'tradepro' ); ?></span></h3>
					<button type="button" class="tp-modal-close js-close-modal">&times;</button>
				</div>
				<div class="tp-modal-body" id="tp-cust-profile-content">
					<div style="text-align:center; padding:40px; color:#94a3b8;">
						<span class="dashicons dashicons-update-alt" style="animation: spin 1s infinite linear; font-size:24px;"></span>
						<p><?php _e( '正在生成客户画像...', 'tradepro' ); ?></p>
					</div>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn tp-btn-secondary js-close-modal"><?php _e( '关闭', 'tradepro' ); ?></button>
				</div>
			</div>
		</div>

		<!-- 模态框 2：新增会员 (Add Customer Modal) -->
		<div id="tp-add-cust-modal" class="tp-modal-overlay">
			<div class="tp-modal-box">
				<div class="tp-modal-header">
					<h3><span class="dashicons dashicons-plus-alt2"></span> <?php _e( '新增会员档案', 'tradepro' ); ?></h3>
					<button type="button" class="tp-modal-close js-close-modal">&times;</button>
				</div>
				<div class="tp-modal-body">
					<div class="tp-form-group">
						<label><?php _e( '客户姓名', 'tradepro' ); ?> <span style="color:#ef4444;">*</span></label>
						<input type="text" id="tp-add-cust-name" class="tp-input" style="width:100%;" placeholder="如：林小晴">
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
						<div class="tp-form-group">
							<label><?php _e( '电子邮箱', 'tradepro' ); ?> <span style="color:#ef4444;">*</span></label>
							<input type="email" id="tp-add-cust-email" class="tp-input" style="width:100%;" placeholder="buyer@example.com">
						</div>
						<div class="tp-form-group">
							<label><?php _e( '联系电话', 'tradepro' ); ?></label>
							<input type="text" id="tp-add-cust-phone" class="tp-input" style="width:100%;" placeholder="13800000000">
						</div>
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
						<div class="tp-form-group">
							<label><?php _e( '会员等级', 'tradepro' ); ?></label>
							<select id="tp-add-cust-level" class="tp-input" style="width:100%;">
								<option value="普通"><?php _e( '普通会员', 'tradepro' ); ?></option>
								<option value="银卡"><?php _e( '银卡会员', 'tradepro' ); ?></option>
								<option value="金卡"><?php _e( '金卡会员', 'tradepro' ); ?></option>
								<option value="钻石"><?php _e( '钻石会员', 'tradepro' ); ?></option>
							</select>
						</div>
						<div class="tp-form-group">
							<label><?php _e( '初始积分', 'tradepro' ); ?></label>
							<input type="number" id="tp-add-cust-points" class="tp-input" style="width:100%;" value="0">
						</div>
					</div>
					<div class="tp-form-group">
						<label><?php _e( '收货地址', 'tradepro' ); ?></label>
						<textarea id="tp-add-cust-address" class="tp-input" style="width:100%; height:60px; padding:8px;" placeholder="<?php _e( '省市区及详细地址', 'tradepro' ); ?>"></textarea>
					</div>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn tp-btn-secondary js-close-modal"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="button" id="js-btn-confirm-add-cust" class="tp-btn tp-btn-primary"><?php _e( '创建档案', 'tradepro' ); ?></button>
				</div>
			</div>
		</div>

		<!-- 模态框 3：编辑会员 (Edit Customer Modal) -->
		<div id="tp-edit-cust-modal" class="tp-modal-overlay">
			<div class="tp-modal-box">
				<div class="tp-modal-header">
					<h3><span class="dashicons dashicons-edit"></span> <?php _e( '编辑会员档案', 'tradepro' ); ?></h3>
					<button type="button" class="tp-modal-close js-close-modal">&times;</button>
				</div>
				<div class="tp-modal-body">
					<input type="hidden" id="tp-edit-cust-email-val" value="">
					<div class="tp-form-group">
						<label><?php _e( '客户姓名', 'tradepro' ); ?></label>
						<input type="text" id="tp-edit-cust-name" class="tp-input" style="width:100%;">
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
						<div class="tp-form-group">
							<label><?php _e( '会员等级', 'tradepro' ); ?></label>
							<select id="tp-edit-cust-level" class="tp-input" style="width:100%;">
								<option value="普通"><?php _e( '普通会员', 'tradepro' ); ?></option>
								<option value="银卡"><?php _e( '银卡会员', 'tradepro' ); ?></option>
								<option value="金卡"><?php _e( '金卡会员', 'tradepro' ); ?></option>
								<option value="钻石"><?php _e( '钻石会员', 'tradepro' ); ?></option>
							</select>
						</div>
						<div class="tp-form-group">
							<label><?php _e( '会员状态', 'tradepro' ); ?></label>
							<select id="tp-edit-cust-status" class="tp-input" style="width:100%;">
								<option value="active"><?php _e( '正常', 'tradepro' ); ?></option>
								<option value="inactive"><?php _e( '休眠', 'tradepro' ); ?></option>
								<option value="frozen"><?php _e( '冻结', 'tradepro' ); ?></option>
							</select>
						</div>
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
						<div class="tp-form-group">
							<label><?php _e( '联系电话', 'tradepro' ); ?></label>
							<input type="text" id="tp-edit-cust-phone" class="tp-input" style="width:100%;">
						</div>
						<div class="tp-form-group">
							<label><?php _e( '会员积分', 'tradepro' ); ?></label>
							<input type="number" id="tp-edit-cust-points" class="tp-input" style="width:100%;">
						</div>
					</div>
					<div class="tp-form-group">
						<label><?php _e( '会员商业标签 (逗号分隔)', 'tradepro' ); ?></label>
						<input type="text" id="tp-edit-cust-tags" class="tp-input" style="width:100%;" placeholder="如：高价值客户,复购达人,优选买家">
					</div>
					<div class="tp-form-group">
						<label><?php _e( '商家内部管理备忘', 'tradepro' ); ?></label>
						<textarea id="tp-edit-cust-notes" class="tp-input" style="width:100%; height:60px; padding:8px;" placeholder="<?php _e( '客户特殊偏好或跟进记录...', 'tradepro' ); ?>"></textarea>
					</div>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn tp-btn-secondary js-close-modal"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="button" id="js-btn-confirm-edit-cust" class="tp-btn tp-btn-primary"><?php _e( '保存档案', 'tradepro' ); ?></button>
				</div>
			</div>
		</div>

		<!-- 前端 JavaScript 交互逻辑 -->
		<script>
		(function($){
			var ajaxNonce = '<?php echo wp_create_nonce( "tp_customers_admin_nonce" ); ?>';

			function closeModal() {
				$('.tp-modal-overlay').removeClass('active');
			}
			$('.js-close-modal').on('click', closeModal);
			$('.tp-modal-overlay').on('click', function(e){
				if ($(e.target).hasClass('tp-modal-overlay')) closeModal();
			});

			// 1. 打开客户画像
			$(document).on('click', '.js-view-cust-profile', function(){
				var email = $(this).data('email');
				$('#tp-cust-profile-content').html('<div style="text-align:center; padding:40px; color:#94a3b8;"><span class="dashicons dashicons-update-alt" style="animation:spin 1s infinite linear; font-size:24px;"></span><p>正在生成客户画像...</p></div>');
				$('#tp-cust-profile-modal').addClass('active');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: {
						action: 'tp_admin_get_customer_detail',
						nonce: ajaxNonce,
						email: email
					},
					success: function(res) {
						if (res.success) {
							$('#tp-cust-profile-content').html(res.data.html);
						} else {
							$('#tp-cust-profile-content').html('<div style="color:#ef4444; padding:20px;">' + (res.data.msg || '加载失败') + '</div>');
						}
					},
					error: function() {
						$('#tp-cust-profile-content').html('<div style="color:#ef4444; padding:20px;">网络请求失败</div>');
					}
				});
			});

			// 2. 打开新增会员弹窗
			$('#js-btn-open-add-customer').on('click', function(){
				$('#tp-add-cust-name').val('');
				$('#tp-add-cust-email').val('');
				$('#tp-add-cust-phone').val('');
				$('#tp-add-cust-points').val('0');
				$('#tp-add-cust-address').val('');
				$('#tp-add-cust-modal').addClass('active');
			});

			// 提交新增会员
			$('#js-btn-confirm-add-cust').on('click', function(){
				var name = $.trim($('#tp-add-cust-name').val());
				var email = $.trim($('#tp-add-cust-email').val());
				var phone = $.trim($('#tp-add-cust-phone').val());
				var level = $('#tp-add-cust-level').val();
				var points = $('#tp-add-cust-points').val();
				var address = $.trim($('#tp-add-cust-address').val());

				if (!name || !email) {
					alert('客户姓名与邮箱不能为空！');
					return;
				}

				var $btn = $(this);
				$btn.prop('disabled', true).text('创建中...');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: {
						action: 'tp_admin_quick_add_customer',
						nonce: ajaxNonce,
						name: name,
						email: email,
						phone: phone,
						level: level,
						points: points,
						address: address
					},
					success: function(res) {
						if (res.success) {
							location.reload();
						} else {
							alert(res.data.msg || '创建失败');
							$btn.prop('disabled', false).text('创建档案');
						}
					},
					error: function() {
						alert('网络错误');
						$btn.prop('disabled', false).text('创建档案');
					}
				});
			});

			// 3. 打开编辑会员弹窗
			$(document).on('click', '.js-open-edit-cust', function(){
				var $btn = $(this);
				$('#tp-edit-cust-email-val').val($btn.data('email'));
				$('#tp-edit-cust-name').val($btn.data('name'));
				$('#tp-edit-cust-phone').val($btn.data('phone'));
				$('#tp-edit-cust-level').val($btn.data('level'));
				$('#tp-edit-cust-points').val($btn.data('points'));
				$('#tp-edit-cust-status').val($btn.data('status'));
				$('#tp-edit-cust-tags').val($btn.data('tags'));
				$('#tp-edit-cust-notes').val($btn.data('notes'));
				$('#tp-edit-cust-modal').addClass('active');
			});

			// 提交修改会员
			$('#js-btn-confirm-edit-cust').on('click', function(){
				var email = $('#tp-edit-cust-email-val').val();
				var name = $.trim($('#tp-edit-cust-name').val());
				var phone = $.trim($('#tp-edit-cust-phone').val());
				var level = $('#tp-edit-cust-level').val();
				var points = $('#tp-edit-cust-points').val();
				var status = $('#tp-edit-cust-status').val();
				var tags = $.trim($('#tp-edit-cust-tags').val());
				var notes = $.trim($('#tp-edit-cust-notes').val());

				var $btn = $(this);
				$btn.prop('disabled', true).text('保存中...');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: {
						action: 'tp_admin_quick_edit_customer',
						nonce: ajaxNonce,
						email: email,
						name: name,
						phone: phone,
						level: level,
						points: points,
						status: status,
						tags: tags,
						notes: notes
					},
					success: function(res) {
						if (res.success) {
							location.reload();
						} else {
							alert(res.data.msg || '保存失败');
							$btn.prop('disabled', false).text('保存档案');
						}
					},
					error: function() {
						alert('请求失败');
						$btn.prop('disabled', false).text('保存档案');
					}
				});
			});

		})(jQuery);
		</script>
	</div>
	<?php
}

/**
 * AJAX 接口 1：获取客户全景画像 HTML
 */
function tp_ajax_admin_get_customer_detail() {
	check_ajax_referer( 'tp_customers_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$email = strtolower( sanitize_email( $_POST['email'] ?? '' ) );
	if ( ! $email ) {
		wp_send_json_error( array( 'msg' => '邮箱参数错误' ) );
	}

	$all_customers = tp_get_customer_aggregate_data();
	if ( ! isset( $all_customers[ $email ] ) ) {
		wp_send_json_error( array( 'msg' => '未找到该客户记录' ) );
	}

	$c = $all_customers[ $email ];
	$currency = tp_opt( 'tp_currency', '$' );
	$first_char = mb_substr( $c['name'], 0, 1 );

	ob_start();
	?>
	<!-- 客户卡片头部 -->
	<div style="display:flex; align-items:center; gap:16px; background:#f8fafc; padding:16px; border-radius:10px; border:1px solid #e2e8f0; margin-bottom:20px;">
		<div style="width:56px; height:56px; border-radius:50%; background:linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%); color:#fff; display:flex; align-items:center; justify-content:center; font-size:22px; font-weight:800; text-transform:uppercase;">
			<?php echo esc_html( $first_char ); ?>
		</div>
		<div style="flex:1;">
			<div style="display:flex; align-items:center; gap:8px;">
				<h2 style="margin:0; font-size:18px; font-weight:700; color:#1e293b;"><?php echo esc_html( $c['name'] ); ?></h2>
				<span style="font-size:12px; background:#fefce8; color:#ca8a04; border:1px solid #fef08a; padding:2px 8px; border-radius:12px; font-weight:700;">
					<span class="dashicons dashicons-awards" style="font-size:13px;width:13px;height:13px;"></span> <?php echo esc_html( $c['level'] ); ?>
				</span>
			</div>
			<div style="color:#64748b; font-size:13px; margin-top:4px;">
				<?php echo esc_html( $c['email'] ); ?> · <?php echo esc_html( $c['phone'] ?: __( '未绑定电话', 'tradepro' ) ); ?>
			</div>
		</div>
	</div>

	<!-- 资产与消费概览 -->
	<div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:12px; margin-bottom:20px;">
		<div style="background:#f8fafc; padding:12px 16px; border-radius:8px; border:1px solid #e2e8f0;">
			<div style="font-size:12px; color:#64748b;">累计消费总额</div>
			<div style="font-size:18px; font-weight:800; color:var(--tp-primary); margin-top:2px;">
				<?php echo esc_html( $currency . number_format( (float) $c['total_spent'], 2 ) ); ?>
			</div>
		</div>
		<div style="background:#f8fafc; padding:12px 16px; border-radius:8px; border:1px solid #e2e8f0;">
			<div style="font-size:12px; color:#64748b;">下单成功次数</div>
			<div style="font-size:18px; font-weight:800; color:#1e293b; margin-top:2px;">
				<?php echo esc_html( $c['order_count'] ); ?> 次
			</div>
		</div>
		<div style="background:#f8fafc; padding:12px 16px; border-radius:8px; border:1px solid #e2e8f0;">
			<div style="font-size:12px; color:#64748b;">可用会员积分</div>
			<div style="font-size:18px; font-weight:800; color:#0284c7; margin-top:2px;">
				<?php echo esc_html( $c['points'] ); ?>
			</div>
		</div>
	</div>

	<!-- 默认收货地址 -->
	<?php if ( ! empty( $c['address'] ) ) : ?>
		<div style="margin-bottom:20px;">
			<div style="font-size:13px; font-weight:700; color:#1e293b; margin-bottom:6px;"><span class="dashicons dashicons-location"></span> 常用收货地址</div>
			<div style="background:#f8fafc; padding:10px 14px; border-radius:6px; font-size:13px; color:#334155;">
				<?php echo nl2br( esc_html( $c['address'] ) ); ?>
			</div>
		</div>
	<?php endif; ?>

	<!-- 商业标签与备忘 -->
	<?php if ( ! empty( $c['notes'] ) || ! empty( $c['tags'] ) ) : ?>
		<div style="margin-bottom:20px;">
			<?php if ( ! empty( $c['tags'] ) ) : ?>
				<div style="margin-bottom:10px; display:flex; gap:6px; flex-wrap:wrap;">
					<?php foreach ( (array) $c['tags'] as $tg ) : ?>
						<span style="font-size:11px; font-weight:600; background:#e0e7ff; color:#4338ca; padding:2px 8px; border-radius:4px;">#<?php echo esc_html( $tg ); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $c['notes'] ) ) : ?>
				<div style="background:#fffbeb; border:1px solid #fde68a; padding:10px 14px; border-radius:6px; font-size:13px; color:#92400e;">
					<strong>商家备忘：</strong> <?php echo esc_html( $c['notes'] ); ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<!-- 历史关联订单列表 -->
	<div>
		<div style="font-size:13px; font-weight:700; color:#1e293b; margin-bottom:8px;"><span class="dashicons dashicons-list-view"></span> 历史购买订单 (<?php echo count( $c['orders'] ); ?>)</div>
		<?php if ( ! empty( $c['orders'] ) ) : ?>
			<table class="widefat striped" style="border:1px solid #e2e8f0; border-radius:6px; overflow:hidden;">
				<thead>
					<tr>
						<th>订单号</th>
						<th>下单时间</th>
						<th>金额</th>
						<th>状态</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $c['orders'] as $ord ) : ?>
						<tr>
							<td><strong>#<?php echo esc_html( $ord['id'] ); ?></strong></td>
							<td><?php echo esc_html( $ord['date'] ); ?></td>
							<td style="font-weight:700;"><?php echo esc_html( $currency . number_format( (float) $ord['total'], 2 ) ); ?></td>
							<td><?php echo esc_html( $ord['status'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else : ?>
			<div style="color:#94a3b8; font-size:13px; padding:12px; background:#f8fafc; border-radius:6px;">暂无历史订单记录</div>
		<?php endif; ?>
	</div>
	<?php
	$html = ob_get_clean();
	wp_send_json_success( array( 'html' => $html ) );
}
add_action( 'wp_ajax_tp_admin_get_customer_detail', 'tp_ajax_admin_get_customer_detail' );

/**
 * AJAX 接口 2：快捷新增会员档案
 */
function tp_ajax_admin_quick_add_customer() {
	check_ajax_referer( 'tp_customers_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$name    = sanitize_text_field( $_POST['name'] ?? '' );
	$email   = strtolower( sanitize_email( $_POST['email'] ?? '' ) );
	$phone   = sanitize_text_field( $_POST['phone'] ?? '' );
	$level   = sanitize_text_field( $_POST['level'] ?? '普通' );
	$points  = intval( $_POST['points'] ?? 0 );
	$address = sanitize_textarea_field( $_POST['address'] ?? '' );

	if ( ! $name || ! $email ) {
		wp_send_json_error( array( 'msg' => '客户姓名与邮箱不能为空' ) );
	}

	$user = get_user_by( 'email', $email );
	if ( $user ) {
		// 已存在 WP 用户，更新 Meta
		update_user_meta( $user->ID, '_tp_phone', $phone );
		update_user_meta( $user->ID, '_tp_level', $level );
		update_user_meta( $user->ID, '_tp_points', $points );
		update_user_meta( $user->ID, '_tp_address', $address );
	} else {
		// 保存为 CRM 客户档案
		$custom_crm = array(
			'name'    => $name,
			'email'   => $email,
			'phone'   => $phone,
			'level'   => $level,
			'points'  => $points,
			'address' => $address,
			'status'  => 'active',
			'tags'    => array( '新会员' ),
			'notes'   => '',
		);
		update_option( '_tp_crm_' . md5( $email ), $custom_crm );
	}

	wp_send_json_success();
}
add_action( 'wp_ajax_tp_admin_quick_add_customer', 'tp_ajax_admin_quick_add_customer' );

/**
 * AJAX 接口 3：快捷修改会员档案
 */
function tp_ajax_admin_quick_edit_customer() {
	check_ajax_referer( 'tp_customers_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$email  = strtolower( sanitize_email( $_POST['email'] ?? '' ) );
	$name   = sanitize_text_field( $_POST['name'] ?? '' );
	$phone  = sanitize_text_field( $_POST['phone'] ?? '' );
	$level  = sanitize_text_field( $_POST['level'] ?? '普通' );
	$points = intval( $_POST['points'] ?? 0 );
	$status = sanitize_key( $_POST['status'] ?? 'active' );
	$tags_s = sanitize_text_field( $_POST['tags'] ?? '' );
	$notes  = sanitize_textarea_field( $_POST['notes'] ?? '' );

	$tags = array_filter( array_map( 'trim', explode( ',', $tags_s ) ) );

	if ( ! $email ) {
		wp_send_json_error( array( 'msg' => '参数错误' ) );
	}

	$user = get_user_by( 'email', $email );
	if ( $user ) {
		if ( $name ) {
			wp_update_user( array( 'ID' => $user->ID, 'display_name' => $name ) );
		}
		update_user_meta( $user->ID, '_tp_phone', $phone );
		update_user_meta( $user->ID, '_tp_level', $level );
		update_user_meta( $user->ID, '_tp_points', $points );
		update_user_meta( $user->ID, '_tp_user_status', $status );
		update_user_meta( $user->ID, '_tp_tags', $tags );
		update_user_meta( $user->ID, '_tp_notes', $notes );
	} else {
		$crm_key = '_tp_crm_' . md5( $email );
		$crm = get_option( $crm_key, array() );
		$crm['name']   = $name ?: ( $crm['name'] ?? '' );
		$crm['phone']  = $phone;
		$crm['level']  = $level;
		$crm['points'] = $points;
		$crm['status'] = $status;
		$crm['tags']   = $tags;
		$crm['notes']  = $notes;
		update_option( $crm_key, $crm );
	}

	wp_send_json_success();
}
add_action( 'wp_ajax_tp_admin_quick_edit_customer', 'tp_ajax_admin_quick_edit_customer' );
