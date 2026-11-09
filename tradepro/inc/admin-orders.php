<?php
/**
 * TradePro 现代电商订单管理中心
 * 基于现代 SaaS 电商后台设计，提供统计卡片、状态Tabs、发货管理、物流追踪、操作日志与详情弹窗
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册订单管理后台菜单
 */
function tp_register_orders_admin_page() {
	if ( function_exists( 'tp_register_orders_submenus' ) ) {
		return; // 由 TradePro Core 统一调度二级子菜单
	}
	add_menu_page(
		__( '订单管理', 'tradepro' ),
		__( '订单管理', 'tradepro' ),
		'manage_options',
		'tp_orders',
		'tp_render_orders_admin_page',
		'dashicons-clipboard',
		27
	);
}
add_action( 'admin_menu', 'tp_register_orders_admin_page' );

/**
 * 辅助函数：获取订单状态配置
 */
function tp_get_order_status_config() {
	return array(
		'pending'    => array(
			'label'   => __( '待付款', 'tradepro' ),
			'bg'      => '#fef3c7',
			'color'   => '#d97706',
			'border'  => '#fde68a',
			'icon'    => 'dashicons-clock',
		),
		'processing' => array(
			'label'   => __( '待发货', 'tradepro' ),
			'bg'      => '#dbeafe',
			'color'   => '#2563eb',
			'border'  => '#bfdbfe',
			'icon'    => 'dashicons-archive',
		),
		'shipped'    => array(
			'label'   => __( '待收货', 'tradepro' ),
			'bg'      => '#ede9fe',
			'color'   => '#7c3aed',
			'border'  => '#ddd6fe',
			'icon'    => 'dashicons-car',
		),
		'completed'  => array(
			'label'   => __( '已完成', 'tradepro' ),
			'bg'      => '#dcfce7',
			'color'   => '#16a34a',
			'border'  => '#bbf7d0',
			'icon'    => 'dashicons-yes-alt',
		),
		'cancelled'  => array(
			'label'   => __( '已取消', 'tradepro' ),
			'bg'      => '#f1f5f9',
			'color'   => '#64748b',
			'border'  => '#e2e8f0',
			'icon'    => 'dashicons-dismiss',
		),
	);
}

/**
 * 辅助函数：记录订单操作日志
 */
function tp_add_order_log( $order_id, $action, $remark = '' ) {
	$current_user = wp_get_current_user();
	$operator = $current_user->exists() ? $current_user->display_name : '系统';
	
	$logs = get_post_meta( $order_id, '_tp_logs', true );
	if ( ! is_array( $logs ) ) {
		$logs = array();
	}
	
	$logs[] = array(
		'time'     => current_time( 'Y-m-d H:i:s' ),
		'operator' => $operator,
		'action'   => $action,
		'remark'   => $remark,
	);
	
	update_post_meta( $order_id, '_tp_logs', $logs );
}

/**
 * 订单管理中心页面主渲染
 */
function tp_render_orders_admin_page() {
	$status_config = tp_get_order_status_config();
	$currency = tp_opt( 'tp_currency', '$' );

	// 当前选中的 Tab 与 筛选条件
	$current_tab   = sanitize_text_field( $_GET['status'] ?? 'all' );
	$search_kw     = sanitize_text_field( $_GET['s'] ?? '' );
	$date_range    = sanitize_text_field( $_GET['date_range'] ?? 'all' );
	$paged         = max( 1, intval( $_GET['paged'] ?? 1 ) );
	$posts_per_page = 15;

	// 统计各状态订单数
	$status_counts = array(
		'all'        => 0,
		'pending'    => 0,
		'processing' => 0,
		'shipped'    => 0,
		'completed'  => 0,
		'cancelled'  => 0,
	);

	$all_orders = get_posts( array(
		'post_type'      => 'tp_order',
		'post_status'    => 'any',
		'posts_per_page' => 2000,
		'fields'         => 'ids',
	) );

	$status_counts['all'] = count( $all_orders );

	foreach ( $all_orders as $oid ) {
		$st = get_post_meta( $oid, '_tp_status', true ) ?: 'pending';
		if ( isset( $status_counts[ $st ] ) ) {
			$status_counts[ $st ]++;
		}
	}

	// 构建主查询
	$meta_query = array();
	if ( 'all' !== $current_tab && isset( $status_config[ $current_tab ] ) ) {
		$meta_query[] = array(
			'key'     => '_tp_status',
			'value'   => $current_tab,
			'compare' => '=',
		);
	}

	$date_query = array();
	if ( 'today' === $date_range ) {
		$date_query = array( array( 'after' => 'today' ) );
	} elseif ( 'yesterday' === $date_range ) {
		$date_query = array( array( 'after' => 'yesterday', 'before' => 'today' ) );
	} elseif ( '7days' === $date_range ) {
		$date_query = array( array( 'after' => '1 week ago' ) );
	} elseif ( '30days' === $date_range ) {
		$date_query = array( array( 'after' => '30 days ago' ) );
	}

	$args = array(
		'post_type'      => 'tp_order',
		'post_status'    => 'any',
		'posts_per_page' => $posts_per_page,
		'paged'          => $paged,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( ! empty( $meta_query ) ) {
		$args['meta_query'] = $meta_query;
	}
	if ( ! empty( $date_query ) ) {
		$args['date_query'] = $date_query;
	}
	if ( ! empty( $search_kw ) ) {
		// 优先检查是否为直接输入的订单 ID
		if ( is_numeric( $search_kw ) ) {
			$args['post__in'] = array( intval( $search_kw ) );
		} else {
			// 检索 meta 中的 _tp_order_sn、买家手机或原生标题
			$meta_ids = get_posts( array(
				'post_type'      => 'tp_order',
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'fields'         => 'ids',
				'meta_query'     => array(
					'relation' => 'OR',
					array(
						'key'     => '_tp_order_sn',
						'value'   => $search_kw,
						'compare' => 'LIKE',
					),
				),
			) );

			$title_ids = get_posts( array(
				'post_type'      => 'tp_order',
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'fields'         => 'ids',
				's'              => $search_kw,
			) );

			$matched_ids = array_unique( array_merge( $meta_ids, $title_ids ) );
			$args['post__in'] = ! empty( $matched_ids ) ? $matched_ids : array( 0 );
		}
	}

	$query = new WP_Query( $args );
	$total_pages = $query->max_num_pages;

	// ⚡ 性能优化：一次性预热当前页订单元数据缓存，消除 N+1 级联查询
	if ( ! empty( $query->posts ) ) {
		update_meta_cache( 'post', wp_list_pluck( $query->posts, 'ID' ) );
	}
	?>
	<div class="wrap tp-order-hub-wrap">
		<style>
			:root {
				--tp-primary: #ff477e;
				--tp-primary-hover: #e03268;
				--tp-border: #e2e8f0;
				--tp-bg-subtle: #f8fafc;
				--tp-text: #1e293b;
				--tp-text-muted: #64748b;
			}
			.tp-order-hub-wrap {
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
				grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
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
			/* 订单卡片面板 */
			.tp-main-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 12px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.03);
				overflow: hidden;
			}
			/* Tabs 切换栏 */
			.tp-tabs-nav {
				display: flex;
				border-bottom: 1px solid var(--tp-border);
				background: #fafbfc;
				padding: 6px 12px 0;
				gap: 6px;
				overflow-x: auto;
			}
			.tp-tab-item {
				padding: 10px 18px;
				font-size: 14px;
				font-weight: 600;
				color: var(--tp-text-muted);
				text-decoration: none;
				border-bottom: 2px solid transparent;
				border-radius: 6px 6px 0 0;
				transition: all 0.2s;
				display: flex;
				align-items: center;
				gap: 6px;
				white-space: nowrap;
			}
			.tp-tab-item:hover {
				color: var(--tp-text);
			}
			.tp-tab-item.active {
				color: var(--tp-primary);
				border-bottom-color: var(--tp-primary);
				background: #fff;
			}
			.tp-tab-badge {
				background: #e2e8f0;
				color: #475569;
				font-size: 11px;
				font-weight: 700;
				padding: 1px 6px;
				border-radius: 10px;
			}
			.tp-tab-item.active .tp-tab-badge {
				background: #ffe4ec;
				color: var(--tp-primary);
			}
			/* 搜索与工具条 */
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
				height: 30px !important;
				line-height: 28px !important;
				padding: 0 10px !important;
				font-size: 12px !important;
				font-weight: 500 !important;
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
				font-size: 15px !important;
				width: 15px !important;
				height: 15px !important;
				line-height: 15px !important;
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
			.tp-btn-sm {
				height: 28px !important;
				padding: 0 10px !important;
				font-size: 12px !important;
			}
			
			/* 订单表格 */
			.tp-table-responsive {
				overflow-x: auto;
			}
			.tp-orders-table {
				width: 100%;
				border-collapse: collapse;
				text-align: left;
				font-size: 13px;
			}
			.tp-orders-table th {
				background: #f8fafc;
				padding: 12px 16px;
				font-weight: 600;
				color: #475569;
				border-bottom: 1px solid var(--tp-border);
				white-space: nowrap;
			}
			.tp-orders-table td {
				padding: 14px 16px;
				border-bottom: 1px solid #f1f5f9;
				vertical-align: middle;
			}
			.tp-orders-table tr:hover td {
				background: #fafbfc;
			}
			/* 表格元素微组件 */
			.tp-order-no-cell {
				font-weight: 700;
				color: var(--tp-primary);
				cursor: pointer;
			}
			.tp-order-no-cell:hover {
				text-decoration: underline;
			}
			.tp-order-time {
				font-size: 12px;
				color: var(--tp-text-muted);
				margin-top: 2px;
				white-space: nowrap;
			}
			.tp-product-item {
				display: flex;
				align-items: center;
				gap: 12px;
				max-width: 320px;
			}
			.tp-product-thumb {
				width: 48px;
				height: 48px;
				border-radius: 6px;
				object-fit: cover;
				background: #f1f5f9;
				border: 1px solid #e2e8f0;
				flex-shrink: 0;
			}
			.tp-product-title {
				font-weight: 500;
				color: var(--tp-text);
				line-height: 1.3;
				overflow: hidden;
				text-overflow: ellipsis;
				white-space: nowrap;
				max-width: 240px;
			}
			.tp-product-meta {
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
				gap: 8px !important;
				align-items: center !important;
				justify-content: flex-end !important;
				white-space: nowrap !important;
				min-width: 260px !important;
			}
			/* 分页栏 */
			.tp-pagination-bar {
				padding: 16px 20px;
				display: flex;
				justify-content: space-between;
				align-items: center;
				background: #fff;
			}
			.tp-page-numbers {
				display: flex;
				gap: 4px;
			}
			.tp-page-numbers a, .tp-page-numbers span {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				min-width: 32px;
				height: 32px;
				padding: 0 6px;
				border-radius: 6px;
				border: 1px solid var(--tp-border);
				text-decoration: none;
				color: var(--tp-text);
				font-size: 13px;
				font-weight: 500;
			}
			.tp-page-numbers .current {
				background: var(--tp-primary);
				color: #fff;
				border-color: var(--tp-primary);
			}

			/* 模态弹窗系统 (Modal) */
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
				max-width: 720px;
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
			/* 详情卡片分区 */
			.tp-detail-section {
				margin-bottom: 24px;
			}
			.tp-detail-section:last-child {
				margin-bottom: 0;
			}
			.tp-section-title {
				font-size: 14px;
				font-weight: 700;
				color: var(--tp-text);
				margin-bottom: 12px;
				display: flex;
				align-items: center;
				gap: 8px;
			}
			.tp-info-grid {
				display: grid;
				grid-template-columns: repeat(2, 1fr);
				gap: 12px;
				background: #f8fafc;
				padding: 16px;
				border-radius: 8px;
				font-size: 13px;
			}
			.tp-timeline {
				border-left: 2px solid #e2e8f0;
				margin-left: 10px;
				padding-left: 20px;
				display: flex;
				flex-direction: column;
				gap: 16px;
			}
			.tp-timeline-node {
				position: relative;
			}
			.tp-timeline-node::before {
				content: '';
				position: absolute;
				left: -26px;
				top: 4px;
				width: 10px;
				height: 10px;
				border-radius: 50%;
				background: var(--tp-primary);
				border: 2px solid #fff;
				box-shadow: 0 0 0 2px var(--tp-primary);
			}
			.tp-timeline-time {
				font-size: 12px;
				color: var(--tp-text-muted);
			}
			.tp-timeline-act {
				font-size: 13px;
				font-weight: 600;
				color: var(--tp-text);
				margin-top: 2px;
			}
			.tp-timeline-rem {
				font-size: 12px;
				color: var(--tp-text-muted);
				margin-top: 2px;
			}
		</style>

		<!-- 页面顶部标题 -->
		<div class="tp-page-header">
			<div>
				<h1><span class="dashicons dashicons-clipboard"></span> <?php _e( '订单管理中心', 'tradepro' ); ?></h1>
				<p><?php _e( '实时监控订单流转，处理发货、追踪物流单号及客户信息', 'tradepro' ); ?></p>
			</div>
			<div>
				<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=tp_export_orders' ) ); ?>" class="tp-btn tp-btn-primary" target="_blank" style="text-decoration:none;">
					<span class="dashicons dashicons-download" style="margin-top:2px;"></span> <?php _e( '导出订单 (CSV)', 'tradepro' ); ?>
				</a>
			</div>
		</div>

		<!-- 顶部统计卡片 -->
		<div class="tp-stat-grid">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders' ) ); ?>" class="tp-stat-card <?php echo 'all' === $current_tab ? 'active' : ''; ?>">
				<div class="tp-stat-icon" style="background: #f1f5f9; color: #475569;">
					<span class="dashicons dashicons-list-view"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count"><?php echo esc_html( $status_counts['all'] ); ?></div>
					<div class="tp-stat-label"><?php _e( '全部订单', 'tradepro' ); ?></div>
				</div>
			</a>
			<?php foreach ( $status_config as $st_key => $st_info ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders&status=' . $st_key ) ); ?>" class="tp-stat-card <?php echo $current_tab === $st_key ? 'active' : ''; ?>">
					<div class="tp-stat-icon" style="background: <?php echo esc_attr( $st_info['bg'] ); ?>; color: <?php echo esc_attr( $st_info['color'] ); ?>;">
						<span class="dashicons <?php echo esc_attr( $st_info['icon'] ); ?>"></span>
					</div>
					<div class="tp-stat-info">
						<div class="tp-stat-count"><?php echo esc_html( $status_counts[ $st_key ] ?? 0 ); ?></div>
						<div class="tp-stat-label"><?php echo esc_html( $st_info['label'] ); ?></div>
					</div>
				</a>
			<?php endforeach; ?>
		</div>

		<!-- 订单主面板 -->
		<div class="tp-main-card">
			<!-- 状态选项卡 -->
			<div class="tp-tabs-nav">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders' ) ); ?>" class="tp-tab-item <?php echo 'all' === $current_tab ? 'active' : ''; ?>">
					<?php _e( '全部订单', 'tradepro' ); ?>
					<span class="tp-tab-badge"><?php echo esc_html( $status_counts['all'] ); ?></span>
				</a>
				<?php foreach ( $status_config as $st_key => $st_info ) : ?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders&status=' . $st_key ) ); ?>" class="tp-tab-item <?php echo $current_tab === $st_key ? 'active' : ''; ?>">
						<?php echo esc_html( $st_info['label'] ); ?>
						<span class="tp-tab-badge"><?php echo esc_html( $status_counts[ $st_key ] ?? 0 ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>

			<!-- 搜索与筛选工具栏 -->
			<div class="tp-toolbar">
				<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="tp-search-form">
					<input type="hidden" name="page" value="tp_orders">
					<?php if ( 'all' !== $current_tab ) : ?>
						<input type="hidden" name="status" value="<?php echo esc_attr( $current_tab ); ?>">
					<?php endif; ?>
					<input type="text" name="s" class="tp-input" placeholder="<?php _e( '搜索订单号 / 买家 / 电话...', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_kw ); ?>" style="width: 260px;">
					
					<select name="date_range" class="tp-input" style="height:36px;">
						<option value="all" <?php selected( $date_range, 'all' ); ?>><?php _e( '全部时间', 'tradepro' ); ?></option>
						<option value="today" <?php selected( $date_range, 'today' ); ?>><?php _e( '今天', 'tradepro' ); ?></option>
						<option value="yesterday" <?php selected( $date_range, 'yesterday' ); ?>><?php _e( '昨天', 'tradepro' ); ?></option>
						<option value="7days" <?php selected( $date_range, '7days' ); ?>><?php _e( '近7天', 'tradepro' ); ?></option>
						<option value="30days" <?php selected( $date_range, '30days' ); ?>><?php _e( '近30天', 'tradepro' ); ?></option>
					</select>

					<button type="submit" class="tp-btn tp-btn-secondary">
						<span class="dashicons dashicons-search" style="margin-top:2px;"></span> <?php _e( '筛选', 'tradepro' ); ?>
					</button>

					<?php if ( ! empty( $search_kw ) || 'all' !== $date_range ) : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders' . ( 'all' !== $current_tab ? '&status=' . $current_tab : '' ) ) ); ?>" class="tp-btn tp-btn-outline">
							<?php _e( '重置', 'tradepro' ); ?>
						</a>
					<?php endif; ?>
				</form>
			</div>

			<!-- 订单表格 -->
			<div class="tp-table-responsive">
				<table class="tp-orders-table">
					<thead>
						<tr>
							<th style="width: 140px;"><?php _e( '订单号 / 时间', 'tradepro' ); ?></th>
							<th><?php _e( '商品信息', 'tradepro' ); ?></th>
							<th style="width: 180px;"><?php _e( '买家与联系方式', 'tradepro' ); ?></th>
							<th style="width: 120px;"><?php _e( '实付金额', 'tradepro' ); ?></th>
							<th style="width: 100px;"><?php _e( '状态', 'tradepro' ); ?></th>
							<th style="width: 250px; text-align: right;"><?php _e( '操作', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( $query->have_posts() ) : ?>
							<?php while ( $query->have_posts() ) : $query->the_post();
								$order_id   = get_the_ID();
								$status     = get_post_meta( $order_id, '_tp_status', true ) ?: 'pending';
								$st_badge   = $status_config[ $status ] ?? ( $status_config['pending'] ?? array( 'label' => $status, 'bg' => '#f1f5f9', 'color' => '#64748b', 'border' => '#e2e8f0', 'icon' => 'dashicons-clock' ) );
								$customer   = get_post_meta( $order_id, '_tp_customer', true );
								$items      = get_post_meta( $order_id, '_tp_items', true );
								$total      = get_post_meta( $order_id, '_tp_total', true );
								$logistics  = get_post_meta( $order_id, '_tp_logistics', true );
								$remark     = get_post_meta( $order_id, '_tp_admin_remark', true );
								$pay_method = get_post_meta( $order_id, '_tp_pay_method', true ) ?: 'stripe';
								$pay_name   = function_exists( 'tp_get_payment_method_name' ) ? tp_get_payment_method_name( $pay_method ) : $pay_method;
								$order_sn   = function_exists( 'tp_get_order_sn' ) ? tp_get_order_sn( $order_id ) : ( 'TP' . $order_id );
								$first_item = is_array( $items ) && ! empty( $items ) ? $items[0] : null;
								$items_count = is_array( $items ) ? count( $items ) : 0;
								?>
								<tr id="tp-order-row-<?php echo esc_attr( $order_id ); ?>">
									<td>
										<div class="tp-order-no-cell js-view-detail" data-id="<?php echo esc_attr( $order_id ); ?>">
											<?php echo esc_html( $order_sn ); ?>
										</div>
										<div class="tp-order-time"><?php echo esc_html( get_the_date( 'Y-m-d H:i' ) ); ?></div>
									</td>
									<td>
										<?php if ( $first_item ) :
											$thumb_url = '';
											if ( ! empty( $first_item['id'] ) && has_post_thumbnail( $first_item['id'] ) ) {
												$thumb_url = get_the_post_thumbnail_url( $first_item['id'], 'thumbnail' );
											}
											?>
											<div class="tp-product-item">
												<?php if ( $thumb_url ) : ?>
													<img src="<?php echo esc_url( $thumb_url ); ?>" class="tp-product-thumb" alt="">
												<?php else : ?>
													<div class="tp-product-thumb" style="display:flex;align-items:center;justify-content:center;color:#94a3b8;">
														<span class="dashicons dashicons-format-image"></span>
													</div>
												<?php endif; ?>
												<div>
													<div class="tp-product-title" title="<?php echo esc_attr( $first_item['title'] ); ?>"><?php echo esc_html( $first_item['title'] ); ?></div>
													<div class="tp-product-meta">
														<?php echo esc_html( $currency . $first_item['price'] ); ?> × <?php echo esc_html( $first_item['qty'] ); ?> 件
														<?php if ( $items_count > 1 ) : ?>
															<span style="color:var(--tp-primary); font-weight:600;">(共 <?php echo esc_html( $items_count ); ?> 件商品)</span>
														<?php endif; ?>
													</div>
												</div>
											</div>
										<?php else : ?>
											<span style="color:#94a3b8;"><?php _e( '无商品清单', 'tradepro' ); ?></span>
										<?php endif; ?>
									</td>
									<td>
										<div style="font-weight:600; color:var(--tp-text);"><?php echo esc_html( $customer['name'] ?? '-' ); ?></div>
										<div style="font-size:12px; color:var(--tp-text-muted);"><?php echo esc_html( $customer['phone'] ?? ( $customer['email'] ?? '-' ) ); ?></div>
										<?php if ( ! empty( $remark ) ) : ?>
											<div style="font-size:11px; color:#d97706; margin-top:2px; display:flex; align-items:center; gap:2px;" title="<?php echo esc_attr( $remark ); ?>">
												<span class="dashicons dashicons-format-chat" style="font-size:14px;width:14px;height:14px;"></span> <?php echo esc_html( wp_trim_words( $remark, 8 ) ); ?>
											</div>
										<?php endif; ?>
									</td>
									<td>
										<div style="font-size:15px; font-weight:700; color:var(--tp-text);"><?php echo esc_html( $currency . number_format( (float) $total, 2 ) ); ?></div>
										<div style="font-size:11px; color:#475569; margin-top:3px; display:inline-block; padding:1px 6px; background:#f1f5f9; border-radius:4px; font-weight:500;" title="支付方式"><?php echo esc_html( $pay_name ); ?></div>
									</td>
									<td>
										<span class="tp-badge" style="background:<?php echo esc_attr( $st_badge['bg'] ); ?>; color:<?php echo esc_attr( $st_badge['color'] ); ?>; border:1px solid <?php echo esc_attr( $st_badge['border'] ); ?>;">
											<span class="dashicons <?php echo esc_attr( $st_badge['icon'] ); ?>" style="font-size:14px;width:14px;height:14px;"></span>
											<?php echo esc_html( $st_badge['label'] ); ?>
										</span>
									</td>
									<td>
										<div class="tp-action-group">
											<button type="button" class="tp-btn tp-btn-secondary tp-btn-sm js-view-detail" data-id="<?php echo esc_attr( $order_id ); ?>">
												<span class="dashicons dashicons-visibility"></span><span><?php _e( '详情', 'tradepro' ); ?></span>
											</button>
											<?php if ( in_array( $status, array( 'pending', 'processing' ), true ) ) : ?>
												<button type="button" class="tp-btn tp-btn-primary tp-btn-sm js-open-ship" data-id="<?php echo esc_attr( $order_id ); ?>" data-no="#<?php echo esc_attr( $order_id ); ?>">
													<span class="dashicons dashicons-car"></span><span><?php _e( '发货', 'tradepro' ); ?></span>
												</button>
											<?php endif; ?>
											<button type="button" class="tp-btn tp-btn-outline tp-btn-sm js-open-remark" data-id="<?php echo esc_attr( $order_id ); ?>" data-remark="<?php echo esc_attr( $remark ); ?>">
												<span class="dashicons dashicons-edit"></span><span><?php _e( '备注', 'tradepro' ); ?></span>
											</button>
											<button type="button" class="tp-btn tp-btn-outline tp-btn-sm js-open-status" data-id="<?php echo esc_attr( $order_id ); ?>" data-status="<?php echo esc_attr( $status ); ?>">
												<span><?php _e( '状态', 'tradepro' ); ?></span>
											</button>
										</div>
									</td>
								</tr>
							<?php endwhile; wp_reset_postdata(); ?>
						<?php else : ?>
							<tr>
								<td colspan="6" style="text-align: center; padding: 48px; color: var(--tp-text-muted);">
									<span class="dashicons dashicons-inbox" style="font-size: 36px; width: 36px; height: 36px; display: block; margin: 0 auto 10px; color: #cbd5e1;"></span>
									<?php _e( '暂无匹配的订单数据', 'tradepro' ); ?>
								</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<!-- 分页栏 -->
			<?php if ( $total_pages > 1 ) : ?>
				<div class="tp-pagination-bar">
					<div style="font-size: 13px; color: var(--tp-text-muted);">
						<?php printf( __( '共 %d 个订单，当前第 %d / %d 页', 'tradepro' ), $query->found_posts, $paged, $total_pages ); ?>
					</div>
					<div class="tp-page-numbers">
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

		<!-- 模态框 1：订单详情 (Detail Modal) -->
		<div id="tp-detail-modal" class="tp-modal-overlay">
			<div class="tp-modal-box" style="max-width: 800px;">
				<div class="tp-modal-header">
					<h3><span class="dashicons dashicons-clipboard"></span> <span id="tp-modal-detail-title"><?php _e( '订单详情', 'tradepro' ); ?></span></h3>
					<button type="button" class="tp-modal-close js-close-modal">&times;</button>
				</div>
				<div class="tp-modal-body" id="tp-modal-detail-content">
					<div style="text-align:center; padding: 40px; color:#94a3b8;">
						<span class="dashicons dashicons-update-alt" style="animation: spin 1s infinite linear; font-size:24px;"></span>
						<p><?php _e( '正在加载订单详情...', 'tradepro' ); ?></p>
					</div>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn tp-btn-secondary js-close-modal"><?php _e( '关闭', 'tradepro' ); ?></button>
				</div>
			</div>
		</div>

		<!-- 模态框 2：快速发货 (Shipment Modal) -->
		<div id="tp-ship-modal" class="tp-modal-overlay">
			<div class="tp-modal-box" style="max-width: 480px;">
				<div class="tp-modal-header">
					<h3><span class="dashicons dashicons-car"></span> <?php _e( '订单发货', 'tradepro' ); ?></h3>
					<button type="button" class="tp-modal-close js-close-modal">&times;</button>
				</div>
				<div class="tp-modal-body">
					<input type="hidden" id="tp-ship-order-id" value="">
					<div style="margin-bottom: 16px;">
						<label style="display:block; font-weight:600; margin-bottom:6px;"><?php _e( '发货订单', 'tradepro' ); ?></label>
						<div id="tp-ship-order-no" style="font-weight:700; color:var(--tp-primary);"></div>
					</div>
					<div style="margin-bottom: 16px;">
						<label style="display:block; font-weight:600; margin-bottom:6px;"><?php _e( '物流快递公司', 'tradepro' ); ?> <span style="color:#ef4444;">*</span></label>
						<select id="tp-ship-company" class="tp-input" style="width:100%;">
							<option value=""><?php _e( '-- 请选择物流公司 --', 'tradepro' ); ?></option>
							<option value="顺丰速运">顺丰速运 (SF Express)</option>
							<option value="中通快递">中通快递 (ZTO)</option>
							<option value="圆通速递">圆通速递 (YTO)</option>
							<option value="申通快递">申通快递 (STO)</option>
							<option value="韵达快递">韵达快递 (YUNDA)</option>
							<option value="极兔速递">极兔速递 (J&T)</option>
							<option value="邮政EMS">邮政EMS (China Post EMS)</option>
							<option value="京东物流">京东物流 (JD Logistics)</option>
							<option value="DHL Express">DHL Express</option>
							<option value="FedEx">FedEx 联邦快递</option>
							<option value="UPS">UPS 联合包裹</option>
							<option value="其他物流"><?php _e( '其他物流 / 商家自送', 'tradepro' ); ?></option>
						</select>
					</div>
					<div style="margin-bottom: 16px;">
						<label style="display:block; font-weight:600; margin-bottom:6px;"><?php _e( '物流运单号', 'tradepro' ); ?> <span style="color:#ef4444;">*</span></label>
						<input type="text" id="tp-ship-tracking-no" class="tp-input" style="width:100%;" placeholder="<?php _e( '请输入快递单号', 'tradepro' ); ?>">
					</div>
					<div style="margin-bottom: 8px;">
						<label style="display:block; font-weight:600; margin-bottom:6px;"><?php _e( '发货备忘 / 说明', 'tradepro' ); ?></label>
						<textarea id="tp-ship-remark" class="tp-input" style="width:100%; height:60px; padding:8px;" placeholder="<?php _e( '选填，将记录在订单操作日志中', 'tradepro' ); ?>"></textarea>
					</div>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn tp-btn-secondary js-close-modal"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="button" id="js-btn-confirm-ship" class="tp-btn tp-btn-primary"><?php _e( '确认发货', 'tradepro' ); ?></button>
				</div>
			</div>
		</div>

		<!-- 模态框 3：商家备注 (Remark Modal) -->
		<div id="tp-remark-modal" class="tp-modal-overlay">
			<div class="tp-modal-box" style="max-width: 460px;">
				<div class="tp-modal-header">
					<h3><span class="dashicons dashicons-edit"></span> <?php _e( '商家订单备注', 'tradepro' ); ?></h3>
					<button type="button" class="tp-modal-close js-close-modal">&times;</button>
				</div>
				<div class="tp-modal-body">
					<input type="hidden" id="tp-remark-order-id" value="">
					<p style="color:var(--tp-text-muted); font-size:13px; margin-top:0;"><?php _e( '此备注仅管理员可见，客户不可见。', 'tradepro' ); ?></p>
					<textarea id="tp-remark-content" class="tp-input" style="width:100%; height:100px; padding:10px;" placeholder="<?php _e( '请输入商家内部备忘或客户特殊要求...', 'tradepro' ); ?>"></textarea>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn tp-btn-secondary js-close-modal"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="button" id="js-btn-confirm-remark" class="tp-btn tp-btn-primary"><?php _e( '保存备注', 'tradepro' ); ?></button>
				</div>
			</div>
		</div>

		<!-- 模态框 4：订单状态变更 (Status Modal) -->
		<div id="tp-status-modal" class="tp-modal-overlay">
			<div class="tp-modal-box" style="max-width: 440px;">
				<div class="tp-modal-header">
					<h3><span class="dashicons dashicons-randomize"></span> <?php _e( '修改订单状态', 'tradepro' ); ?></h3>
					<button type="button" class="tp-modal-close js-close-modal">&times;</button>
				</div>
				<div class="tp-modal-body">
					<input type="hidden" id="tp-status-order-id" value="">
					<div style="margin-bottom: 16px;">
						<label style="display:block; font-weight:600; margin-bottom:6px;"><?php _e( '选择新状态', 'tradepro' ); ?></label>
						<select id="tp-new-status-val" class="tp-input" style="width:100%;">
							<?php foreach ( $status_config as $k => $v ) : ?>
								<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $v['label'] ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div style="margin-bottom: 8px;">
						<label style="display:block; font-weight:600; margin-bottom:6px;"><?php _e( '变更原因 / 附注', 'tradepro' ); ?></label>
						<input type="text" id="tp-status-note" class="tp-input" style="width:100%;" placeholder="<?php _e( '选填，将记录在操作流水中', 'tradepro' ); ?>">
					</div>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn tp-btn-secondary js-close-modal"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="button" id="js-btn-confirm-status" class="tp-btn tp-btn-primary"><?php _e( '确认变更', 'tradepro' ); ?></button>
				</div>
			</div>
		</div>

		<!-- 前端 JavaScript 交互逻辑 -->
		<script>
		(function($){
			var ajaxNonce = '<?php echo wp_create_nonce( "tp_orders_admin_nonce" ); ?>';

			function closeModal() {
				$('.tp-modal-overlay').removeClass('active');
			}
			$('.js-close-modal').on('click', closeModal);
			$('.tp-modal-overlay').on('click', function(e){
				if ($(e.target).hasClass('tp-modal-overlay')) closeModal();
			});

			// 1. 查看详情弹窗
			$(document).on('click', '.js-view-detail', function(){
				var orderId = $(this).data('id');
				$('#tp-modal-detail-title').text('订单详情 #' + orderId);
				$('#tp-modal-detail-content').html('<div style="text-align:center; padding:40px; color:#94a3b8;"><span class="dashicons dashicons-update-alt" style="animation:spin 1s infinite linear; font-size:24px;"></span><p>正在加载订单详情...</p></div>');
				$('#tp-detail-modal').addClass('active');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: {
						action: 'tp_admin_get_order_detail',
						nonce: ajaxNonce,
						order_id: orderId
					},
					success: function(res) {
						if (res.success) {
							$('#tp-modal-detail-content').html(res.data.html);
						} else {
							$('#tp-modal-detail-content').html('<div style="color:#ef4444; padding:20px;">' + (res.data.msg || '加载失败') + '</div>');
						}
					},
					error: function() {
						$('#tp-modal-detail-content').html('<div style="color:#ef4444; padding:20px;">网络请求错误，请稍后重试</div>');
					}
				});
			});

			// 2. 打开发货弹窗
			$(document).on('click', '.js-open-ship', function(){
				var orderId = $(this).data('id');
				var orderNo = $(this).data('no');
				$('#tp-ship-order-id').val(orderId);
				$('#tp-ship-order-no').text(orderNo);
				$('#tp-ship-company').val('');
				$('#tp-ship-tracking-no').val('');
				$('#tp-ship-remark').val('');
				$('#tp-ship-modal').addClass('active');
			});

			// 确认发货
			$('#js-btn-confirm-ship').on('click', function(){
				var orderId = $('#tp-ship-order-id').val();
				var company = $('#tp-ship-company').val();
				var trackingNo = $.trim($('#tp-ship-tracking-no').val());
				var remark = $.trim($('#tp-ship-remark').val());

				if (!company) {
					alert('请选择快递物流公司！');
					return;
				}
				if (!trackingNo) {
					alert('请输入快递物流单号！');
					return;
				}

				var $btn = $(this);
				$btn.prop('disabled', true).text('提交发货中...');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: {
						action: 'tp_admin_ship_order',
						nonce: ajaxNonce,
						order_id: orderId,
						company: company,
						tracking_no: trackingNo,
						remark: remark
					},
					success: function(res) {
						if (res.success) {
							location.reload();
						} else {
							alert(res.data.msg || '发货失败');
							$btn.prop('disabled', false).text('确认发货');
						}
					},
					error: function() {
						alert('请求失败，请稍后重试');
						$btn.prop('disabled', false).text('确认发货');
					}
				});
			});

			// 3. 打开备注弹窗
			$(document).on('click', '.js-open-remark', function(){
				var orderId = $(this).data('id');
				var remark = $(this).data('remark') || '';
				$('#tp-remark-order-id').val(orderId);
				$('#tp-remark-content').val(remark);
				$('#tp-remark-modal').addClass('active');
			});

			// 确认备注
			$('#js-btn-confirm-remark').on('click', function(){
				var orderId = $('#tp-remark-order-id').val();
				var remark = $.trim($('#tp-remark-content').val());
				var $btn = $(this);
				$btn.prop('disabled', true).text('保存中...');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: {
						action: 'tp_admin_save_remark',
						nonce: ajaxNonce,
						order_id: orderId,
						remark: remark
					},
					success: function(res) {
						if (res.success) {
							location.reload();
						} else {
							alert(res.data.msg || '保存失败');
							$btn.prop('disabled', false).text('保存备注');
						}
					},
					error: function() {
						alert('网络错误');
						$btn.prop('disabled', false).text('保存备注');
					}
				});
			});

			// 4. 打开状态变更弹窗
			$(document).on('click', '.js-open-status', function(){
				var orderId = $(this).data('id');
				var curStatus = $(this).data('status');
				$('#tp-status-order-id').val(orderId);
				$('#tp-new-status-val').val(curStatus);
				$('#tp-status-note').val('');
				$('#tp-status-modal').addClass('active');
			});

			// 确认修改状态
			$('#js-btn-confirm-status').on('click', function(){
				var orderId = $('#tp-status-order-id').val();
				var newStatus = $('#tp-new-status-val').val();
				var note = $.trim($('#tp-status-note').val());
				var $btn = $(this);
				$btn.prop('disabled', true).text('变更中...');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: {
						action: 'tp_admin_change_status',
						nonce: ajaxNonce,
						order_id: orderId,
						status: newStatus,
						note: note
					},
					success: function(res) {
						if (res.success) {
							location.reload();
						} else {
							alert(res.data.msg || '修改失败');
							$btn.prop('disabled', false).text('确认变更');
						}
					},
					error: function() {
						alert('网络错误');
						$btn.prop('disabled', false).text('确认变更');
					}
				});
			});

		})(jQuery);
		</script>
	</div>
	<?php
}

/**
 * AJAX 接口 1：获取订单详情 HTML
 */
function tp_ajax_admin_get_order_detail() {
	check_ajax_referer( 'tp_orders_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$order_id = intval( $_POST['order_id'] ?? 0 );
	$post = get_post( $order_id );
	if ( ! $post || 'tp_order' !== $post->post_type ) {
		wp_send_json_error( array( 'msg' => '订单不存在' ) );
	}

	$status_config = tp_get_order_status_config();
	$currency      = tp_opt( 'tp_currency', '$' );
	$status        = get_post_meta( $order_id, '_tp_status', true ) ?: 'pending';
	$customer      = get_post_meta( $order_id, '_tp_customer', true );
	$items         = get_post_meta( $order_id, '_tp_items', true );
	$total         = get_post_meta( $order_id, '_tp_total', true );
	$logistics     = get_post_meta( $order_id, '_tp_logistics', true );
	$admin_remark  = get_post_meta( $order_id, '_tp_admin_remark', true );
	$logs          = get_post_meta( $order_id, '_tp_logs', true );
	$pay_method    = get_post_meta( $order_id, '_tp_pay_method', true ) ?: 'stripe';
	$order_sn      = function_exists( 'tp_get_order_sn' ) ? tp_get_order_sn( $order_id ) : ( 'TP' . $order_id );

	ob_start();
	?>
	<!-- 顶部状态栏 -->
	<div style="display:flex; justify-content:space-between; align-items:center; background:#f8fafc; padding:12px 16px; border-radius:8px; margin-bottom:20px; border:1px solid #e2e8f0;">
		<div>
			<span style="font-weight:700; font-size:15px; color:#1e293b;">订单号：<?php echo esc_html( $order_sn ); ?></span>
			<span style="color:#64748b; font-size:12px; margin-left:12px;">下单时间：<?php echo esc_html( get_the_date( 'Y-m-d H:i:s', $post ) ); ?></span>
		</div>
		<div>
			<span class="tp-badge" style="background:<?php echo esc_attr( $st_badge['bg'] ); ?>; color:<?php echo esc_attr( $st_badge['color'] ); ?>; border:1px solid <?php echo esc_attr( $st_badge['border'] ); ?>;">
				<span class="dashicons <?php echo esc_attr( $st_badge['icon'] ); ?>" style="font-size:14px;width:14px;height:14px;"></span>
				<?php echo esc_html( $st_badge['label'] ); ?>
			</span>
		</div>
	</div>

	<!-- 收货信息 -->
	<div class="tp-detail-section">
		<div class="tp-section-title"><span class="dashicons dashicons-location"></span> 收货人与支付信息</div>
		<div class="tp-info-grid">
			<div><strong>收货姓名：</strong> <?php echo esc_html( $customer['name'] ?? '-' ); ?></div>
			<div><strong>联系电话：</strong> <?php echo esc_html( $customer['phone'] ?? '-' ); ?></div>
			<div><strong>电子邮箱：</strong> <?php echo esc_html( $customer['email'] ?? '-' ); ?></div>
			<div><strong>支付方式：</strong> <span style="font-weight:600; color:#0284c7;"><?php echo esc_html( $pay_name ); ?></span></div>
			<div style="grid-column: span 2;"><strong>收货地址：</strong> <?php echo esc_html( $customer['address'] ?? '-' ); ?></div>
			<?php if ( ! empty( $customer['note'] ) ) : ?>
				<div style="grid-column: span 2;"><strong>客户备注：</strong> <span style="color:#d97706;"><?php echo nl2br( esc_html( $customer['note'] ) ); ?></span></div>
			<?php endif; ?>
		</div>
	</div>

	<!-- 商品清单 -->
	<div class="tp-detail-section">
		<div class="tp-section-title"><span class="dashicons dashicons-cart"></span> 订购商品清单</div>
		<table class="widefat striped" style="border:1px solid #e2e8f0; border-radius:6px; overflow:hidden;">
			<thead>
				<tr>
					<th style="width:60px;">主图</th>
					<th>商品名称</th>
					<th style="width:100px;">单价</th>
					<th style="width:80px;">数量</th>
					<th style="width:100px; text-align:right;">小计</th>
				</tr>
			</thead>
			<tbody>
				<?php if ( is_array( $items ) ) : ?>
					<?php foreach ( $items as $it ) :
						$thumb_url = '';
						if ( ! empty( $it['id'] ) && has_post_thumbnail( $it['id'] ) ) {
							$thumb_url = get_the_post_thumbnail_url( $it['id'], 'thumbnail' );
						}
						$subtotal = floatval( $it['price'] ) * intval( $it['qty'] );
						?>
						<tr>
							<td>
								<?php if ( $thumb_url ) : ?>
									<img src="<?php echo esc_url( $thumb_url ); ?>" style="width:44px; height:44px; border-radius:6px; object-fit:cover; border:1px solid #e2e8f0;">
								<?php else : ?>
									<div style="width:44px; height:44px; border-radius:6px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; color:#94a3b8;">
										<span class="dashicons dashicons-format-image"></span>
									</div>
								<?php endif; ?>
							</td>
							<td>
								<div style="font-weight:600; color:#1e293b;"><?php echo esc_html( $it['title'] ); ?></div>
							</td>
							<td><?php echo esc_html( $currency . number_format( (float) $it['price'], 2 ) ); ?></td>
							<td><?php echo esc_html( $it['qty'] ); ?></td>
							<td style="text-align:right; font-weight:600;"><?php echo esc_html( $currency . number_format( $subtotal, 2 ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
			<tfoot>
				<tr>
					<th colspan="4" style="text-align:right; font-weight:700;">实付总计：</th>
					<th style="text-align:right; font-size:16px; font-weight:800; color:var(--tp-primary);">
						<?php echo esc_html( $currency . number_format( (float) $total, 2 ) ); ?>
					</th>
				</tr>
			</tfoot>
		</table>
	</div>

	<!-- 物流信息 (若已发货) -->
	<?php if ( ! empty( $logistics ) ) : ?>
		<div class="tp-detail-section">
			<div class="tp-section-title"><span class="dashicons dashicons-car"></span> 物流发货信息</div>
			<div class="tp-info-grid" style="background:#f5f3ff; border:1px solid #ddd6fe;">
				<div><strong>快递公司：</strong> <span style="font-weight:700; color:#6d28d9;"><?php echo esc_html( $logistics['company'] ); ?></span></div>
				<div><strong>快递单号：</strong> <span style="font-weight:700; color:#6d28d9; font-family:monospace;"><?php echo esc_html( $logistics['tracking_no'] ); ?></span></div>
				<div><strong>发货时间：</strong> <?php echo esc_html( $logistics['time'] ?? '-' ); ?></div>
				<div><strong>发货操作人：</strong> <?php echo esc_html( $logistics['operator'] ?? '管理员' ); ?></div>
			</div>
		</div>
	<?php endif; ?>

	<!-- 商家备注 -->
	<?php if ( ! empty( $admin_remark ) ) : ?>
		<div class="tp-detail-section">
			<div class="tp-section-title"><span class="dashicons dashicons-edit"></span> 商家备忘</div>
			<div style="background:#fffbeb; border:1px solid #fde68a; padding:12px 16px; border-radius:8px; font-size:13px; color:#92400e;">
				<?php echo nl2br( esc_html( $admin_remark ) ); ?>
			</div>
		</div>
	<?php endif; ?>

	<!-- 操作日志流水 (Timeline) -->
	<div class="tp-detail-section">
		<div class="tp-section-title"><span class="dashicons dashicons-backup"></span> 操作流水日志</div>
		<div class="tp-timeline">
			<?php if ( is_array( $logs ) && ! empty( $logs ) ) : ?>
				<?php foreach ( array_reverse( $logs ) as $log ) : ?>
					<div class="tp-timeline-node">
						<div class="tp-timeline-time"><?php echo esc_html( $log['time'] ); ?> · 操作人：<?php echo esc_html( $log['operator'] ?? '系统' ); ?></div>
						<div class="tp-timeline-act"><?php echo esc_html( $log['action'] ); ?></div>
						<?php if ( ! empty( $log['remark'] ) ) : ?>
							<div class="tp-timeline-rem"><?php echo esc_html( $log['remark'] ); ?></div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			<?php else : ?>
				<div class="tp-timeline-node">
					<div class="tp-timeline-time"><?php echo esc_html( get_the_date( 'Y-m-d H:i:s', $post ) ); ?> · 操作人：系统</div>
					<div class="tp-timeline-act">客户提交订单，初始状态：待付款</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
	$html = ob_get_clean();
	wp_send_json_success( array( 'html' => $html ) );
}
add_action( 'wp_ajax_tp_admin_get_order_detail', 'tp_ajax_admin_get_order_detail' );

/**
 * AJAX 接口 2：处理订单发货
 */
function tp_ajax_admin_ship_order() {
	check_ajax_referer( 'tp_orders_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$order_id    = intval( $_POST['order_id'] ?? 0 );
	$company     = sanitize_text_field( $_POST['company'] ?? '' );
	$tracking_no = sanitize_text_field( $_POST['tracking_no'] ?? '' );
	$remark      = sanitize_text_field( $_POST['remark'] ?? '' );

	if ( ! $order_id || ! $company || ! $tracking_no ) {
		wp_send_json_error( array( 'msg' => '请填写完整的快递公司与运单号' ) );
	}

	$post = get_post( $order_id );
	if ( ! $post || 'tp_order' !== $post->post_type ) {
		wp_send_json_error( array( 'msg' => '订单不存在' ) );
	}

	$current_status = get_post_meta( $order_id, '_tp_status', true ) ?: 'pending';
	if ( 'pending' === $current_status ) {
		wp_send_json_error( array( 'msg' => '该订单尚未支付，无法执行发货！' ) );
	}
	if ( 'cancelled' === $current_status ) {
		wp_send_json_error( array( 'msg' => '该订单已取消关闭，无法发货！' ) );
	}

	$current_user = wp_get_current_user();
	$operator     = $current_user->exists() ? $current_user->display_name : '管理员';

	// 保存物流信息
	$logistics_data = array(
		'company'     => $company,
		'tracking_no' => $tracking_no,
		'time'        => current_time( 'Y-m-d H:i:s' ),
		'operator'    => $operator,
	);
	update_post_meta( $order_id, '_tp_logistics', $logistics_data );

	// 状态流转为待收货 (shipped)
	update_post_meta( $order_id, '_tp_status', 'shipped' );

	// 记录操作日志
	$log_remark = sprintf( '物流公司：%s，运单号：%s', $company, $tracking_no );
	if ( $remark ) {
		$log_remark .= ' | 说明：' . $remark;
	}
	tp_add_order_log( $order_id, '商家已发货', $log_remark );

	wp_send_json_success( array( 'msg' => '发货成功' ) );
}
add_action( 'wp_ajax_tp_admin_ship_order', 'tp_ajax_admin_ship_order' );

/**
 * AJAX 接口 3：保存商家备注
 */
function tp_ajax_admin_save_remark() {
	check_ajax_referer( 'tp_orders_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$order_id = intval( $_POST['order_id'] ?? 0 );
	$remark   = sanitize_textarea_field( $_POST['remark'] ?? '' );

	$post = get_post( $order_id );
	if ( ! $post || 'tp_order' !== $post->post_type ) {
		wp_send_json_error( array( 'msg' => '订单不存在' ) );
	}

	update_post_meta( $order_id, '_tp_admin_remark', $remark );
	tp_add_order_log( $order_id, '更新商家备注', $remark ?: '清空备注' );

	wp_send_json_success( array( 'msg' => '备注已更新' ) );
}
add_action( 'wp_ajax_tp_admin_save_remark', 'tp_ajax_admin_save_remark' );

/**
 * AJAX 接口 4：手动变更订单状态
 */
function tp_ajax_admin_change_status() {
	check_ajax_referer( 'tp_orders_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$order_id   = intval( $_POST['order_id'] ?? 0 );
	$new_status = sanitize_text_field( $_POST['status'] ?? '' );
	$note       = sanitize_text_field( $_POST['note'] ?? '' );

	$post = get_post( $order_id );
	if ( ! $post || 'tp_order' !== $post->post_type ) {
		wp_send_json_error( array( 'msg' => '订单不存在' ) );
	}

	$status_config = tp_get_order_status_config();
	if ( ! isset( $status_config[ $new_status ] ) ) {
		wp_send_json_error( array( 'msg' => '无效的状态值' ) );
	}

	$old_status = get_post_meta( $order_id, '_tp_status', true ) ?: 'pending';
	update_post_meta( $order_id, '_tp_status', $new_status );

	$action_text = sprintf(
		'修改订单状态：%s → %s',
		$status_config[ $old_status ]['label'] ?? $old_status,
		$status_config[ $new_status ]['label']
	);

	tp_add_order_log( $order_id, $action_text, $note );

	wp_send_json_success( array( 'msg' => '状态已更新' ) );
}
add_action( 'wp_ajax_tp_admin_change_status', 'tp_ajax_admin_change_status' );
