<?php
/**
 * TradePro 现代电商数据概览与报表中心
 * 基于现代 SaaS 电商后台设计，提供全景经营指标、销售趋势走势图、品类排行、热销商品与待办提醒
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册数据概览后台菜单
 */
function tp_register_dashboard_admin_page() {
	add_menu_page(
		__( '数据概览', 'tradepro' ),
		__( '数据概览', 'tradepro' ),
		'manage_options',
		'tp_dashboard',
		'tp_render_dashboard_admin_page',
		'dashicons-chart-area',
		24
	);
}
add_action( 'admin_menu', 'tp_register_dashboard_admin_page' );

/**
 * 数据概览页面主渲染
 */
function tp_render_dashboard_admin_page() {
	$currency = tp_opt( 'tp_currency', '$' );

	// 1. 获取近期订单并计算核心财务指标 (上限 500 单并预热元数据缓存，杜绝 OOM 内存崩溃)
	$orders = get_posts( array(
		'post_type'      => 'tp_order',
		'post_status'    => 'publish',
		'posts_per_page' => 500,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );
	if ( ! empty( $orders ) ) {
		update_meta_cache( 'post', wp_list_pluck( $orders, 'ID' ) );
	}

	$total_sales      = 0;
	$today_sales      = 0;
	$yesterday_sales  = 0;
	$total_orders     = count( $orders );
	$today_orders     = 0;
	$count_pending    = 0;
	$count_processing = 0;
	$count_shipped    = 0;
	$count_completed  = 0;

	$today_date     = date( 'Y-m-d' );
	$yesterday_date = date( 'Y-m-d', strtotime( '-1 day' ) );

	// 近 7 天每日数据初始化
	$last_7_days = array();
	for ( $i = 6; $i >= 0; $i-- ) {
		$d = date( 'Y-m-d', strtotime( "-{$i} days" ) );
		$label = date( 'm-d', strtotime( "-{$i} days" ) );
		if ( 0 === $i ) {
			$label = __( '今天', 'tradepro' );
		} elseif ( 1 === $i ) {
			$label = __( '昨天', 'tradepro' );
		}
		$last_7_days[ $d ] = array(
			'label'  => $label,
			'sales'  => 0,
			'orders' => 0,
		);
	}

	$product_sales_counter = array();

	foreach ( $orders as $ord ) {
		$st        = get_post_meta( $ord->ID, '_tp_status', true ) ?: 'pending';
		$total     = floatval( get_post_meta( $ord->ID, '_tp_total', true ) );
		$items     = get_post_meta( $ord->ID, '_tp_items', true );
		$post_date = date( 'Y-m-d', strtotime( $ord->post_date ) );

		if ( 'cancelled' !== $st ) {
			$total_sales += $total;
			if ( $post_date === $today_date ) {
				$today_sales += $total;
			} elseif ( $post_date === $yesterday_date ) {
				$yesterday_sales += $total;
			}
		}

		if ( $post_date === $today_date ) {
			$today_orders++;
		}

		// 状态统计
		if ( 'pending' === $st ) {
			$count_pending++;
		} elseif ( 'processing' === $st ) {
			$count_processing++;
		} elseif ( 'shipped' === $st ) {
			$count_shipped++;
		} elseif ( 'completed' === $st ) {
			$count_completed++;
		}

		// 填充近 7 天数据
		if ( isset( $last_7_days[ $post_date ] ) ) {
			if ( 'cancelled' !== $st ) {
				$last_7_days[ $post_date ]['sales'] += $total;
			}
			$last_7_days[ $post_date ]['orders']++;
		}

		// 统计商品销量
		if ( is_array( $items ) ) {
			foreach ( $items as $it ) {
				$p_id = $it['id'] ?? 0;
				$p_title = $it['title'] ?? '商品';
				$p_qty = intval( $it['qty'] ?? 1 );
				$key = $p_id ?: $p_title;
				if ( ! isset( $product_sales_counter[ $key ] ) ) {
					$product_sales_counter[ $key ] = array(
						'id'    => $p_id,
						'title' => $p_title,
						'qty'   => 0,
						'price' => $it['price'] ?? 0,
					);
				}
				$product_sales_counter[ $key ]['qty'] += $p_qty;
			}
		}
	}

	// 2. 商品统计
	$prod_counts    = wp_count_posts( 'products' );
	$total_publish  = intval( $prod_counts->publish ?? 0 );
	$total_draft    = intval( $prod_counts->draft ?? 0 ) + intval( $prod_counts->pending ?? 0 );

	// 库存预警商品数 (使用 posts_per_page => 1 配合 found_posts 实现轻量级计数，避免全量对象实例化)
	$low_stock_query = new WP_Query( array(
		'post_type'      => 'products',
		'post_status'    => array( 'publish', 'draft' ),
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => false,
		'meta_query'     => array(
			array(
				'key'     => '_tp_stock',
				'value'   => 10,
				'compare' => '<=',
				'type'    => 'NUMERIC',
			),
		),
	) );
	$total_low_stock = $low_stock_query->found_posts;

	// 3. 客户统计
	$all_customers   = function_exists( 'tp_get_customer_aggregate_data' ) ? tp_get_customer_aggregate_data() : array();
	$total_customers = count( $all_customers );

	// 4. 计算图表最大高度基准
	$max_daily_sales  = 1;
	$max_daily_orders = 1;
	foreach ( $last_7_days as $d ) {
		if ( $d['sales'] > $max_daily_sales ) {
			$max_daily_sales = $d['sales'];
		}
		if ( $d['orders'] > $max_daily_orders ) {
			$max_daily_orders = $d['orders'];
		}
	}

	// 5. 品类排行
	$categories = get_terms( array(
		'taxonomy'   => 'pcategory',
		'hide_empty' => false,
	) );
	$total_cat_prods = max( 1, $total_publish );

	// 6. 热销商品排行 Top 5
	usort( $product_sales_counter, function( $a, $b ) {
		return $b['qty'] <=> $a['qty'];
	} );
	$top_products = array_slice( $product_sales_counter, 0, 5 );

	// 7. 最近 5 个订单
	$recent_orders = array_slice( $orders, 0, 5 );

	$status_config = function_exists( 'tp_get_order_status_config' ) ? tp_get_order_status_config() : array(
		'pending'    => array( 'label' => '待付款', 'bg' => '#fef3c7', 'color' => '#d97706', 'border' => '#fde68a' ),
		'processing' => array( 'label' => '待发货', 'bg' => '#dbeafe', 'color' => '#2563eb', 'border' => '#bfdbfe' ),
		'shipped'    => array( 'label' => '待收货', 'bg' => '#ede9fe', 'color' => '#7c3aed', 'border' => '#ddd6fe' ),
		'completed'  => array( 'label' => '已完成', 'bg' => '#dcfce7', 'color' => '#16a34a', 'border' => '#bbf7d0' ),
		'cancelled'  => array( 'label' => '已取消', 'bg' => '#f1f5f9', 'color' => '#64748b', 'border' => '#e2e8f0' ),
	);
	?>
	<div class="wrap tp-dash-wrap">
		<style>
			:root {
				--tp-primary: #ff477e;
				--tp-primary-hover: #e03268;
				--tp-border: #e2e8f0;
				--tp-bg-subtle: #f8fafc;
				--tp-text: #1e293b;
				--tp-text-muted: #64748b;
			}
			.tp-dash-wrap {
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

			/* 核心指标卡片 */
			.tp-metric-grid {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
				gap: 16px;
				margin-bottom: 24px;
			}
			.tp-metric-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 12px;
				padding: 20px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.03);
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				transition: transform 0.2s, box-shadow 0.2s;
			}
			.tp-metric-card:hover {
				transform: translateY(-2px);
				box-shadow: 0 8px 16px rgba(0,0,0,0.06);
			}
			.tp-metric-top {
				display: flex;
				justify-content: space-between;
				align-items: center;
				margin-bottom: 12px;
			}
			.tp-metric-title {
				font-size: 13px;
				font-weight: 600;
				color: var(--tp-text-muted);
			}
			.tp-metric-icon {
				width: 36px;
				height: 36px;
				border-radius: 8px;
				display: flex;
				align-items: center;
				justify-content: center;
				font-size: 18px;
			}
			.tp-metric-value {
				font-size: 26px;
				font-weight: 800;
				color: var(--tp-text);
				line-height: 1;
				margin-bottom: 8px;
			}
			.tp-metric-footer {
				font-size: 12px;
				color: var(--tp-text-muted);
				display: flex;
				align-items: center;
				gap: 6px;
			}

			/* 待办事项提醒栏 */
			.tp-action-bar {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 12px;
				padding: 14px 20px;
				margin-bottom: 24px;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 16px;
				flex-wrap: wrap;
			}
			.tp-action-items {
				display: flex;
				align-items: center;
				gap: 20px;
				flex-wrap: wrap;
			}
			.tp-action-pill {
				display: inline-flex;
				align-items: center;
				gap: 8px;
				font-size: 13px;
				font-weight: 600;
				color: var(--tp-text);
				text-decoration: none;
				padding: 6px 14px;
				border-radius: 20px;
				background: #f8fafc;
				border: 1px solid var(--tp-border);
				transition: all 0.2s;
			}
			.tp-action-pill:hover {
				background: #fff;
				border-color: var(--tp-primary);
				color: var(--tp-primary);
			}
			.tp-pill-badge {
				background: var(--tp-primary);
				color: #fff;
				font-size: 11px;
				font-weight: 700;
				padding: 1px 6px;
				border-radius: 10px;
			}

			/* 2栏与3栏分析网格 */
			.tp-grid-2col {
				display: grid;
				grid-template-columns: 2fr 1fr;
				gap: 20px;
				margin-bottom: 24px;
			}
			@media (max-width: 1024px) {
				.tp-grid-2col {
					grid-template-columns: 1fr;
				}
			}
			.tp-panel {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 12px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.03);
				overflow: hidden;
			}
			.tp-panel-header {
				padding: 16px 20px;
				border-bottom: 1px solid var(--tp-border);
				display: flex;
				justify-content: space-between;
				align-items: center;
			}
			.tp-panel-title {
				font-size: 15px;
				font-weight: 700;
				color: var(--tp-text);
				margin: 0;
				display: flex;
				align-items: center;
				gap: 8px;
			}
			.tp-panel-body {
				padding: 20px;
			}

			/* 趋势图表 */
			.tp-chart-container {
				display: flex;
				align-items: flex-end;
				gap: 16px;
				height: 220px;
				padding-top: 20px;
				border-bottom: 1px solid var(--tp-border);
				margin-bottom: 12px;
			}
			.tp-chart-col {
				flex: 1;
				display: flex;
				flex-direction: column;
				align-items: center;
				height: 100%;
				justify-content: flex-end;
				position: relative;
			}
			.tp-chart-bar {
				width: 100%;
				max-width: 36px;
				background: linear-gradient(180deg, #ff477e 0%, #ff758c 100%);
				border-radius: 6px 6px 0 0;
				transition: height 0.3s ease, transform 0.2s;
				cursor: pointer;
				position: relative;
			}
			.tp-chart-bar:hover {
				opacity: 0.9;
				transform: scaleY(1.02);
			}
			.tp-chart-label {
				font-size: 12px;
				color: var(--tp-text-muted);
				margin-top: 8px;
				text-align: center;
				white-space: nowrap;
			}
			.tp-chart-val-popup {
				position: absolute;
				top: -30px;
				left: 50%;
				transform: translateX(-50%);
				background: #1e293b;
				color: #fff;
				font-size: 11px;
				font-weight: 700;
				padding: 2px 6px;
				border-radius: 4px;
				white-space: nowrap;
				opacity: 0;
				transition: opacity 0.2s;
				pointer-events: none;
			}
			.tp-chart-bar:hover .tp-chart-val-popup {
				opacity: 1;
			}

			/* 品类排行条 */
			.tp-cat-row {
				margin-bottom: 16px;
			}
			.tp-cat-row:last-child {
				margin-bottom: 0;
			}
			.tp-cat-header {
				display: flex;
				justify-content: space-between;
				font-size: 13px;
				font-weight: 600;
				margin-bottom: 6px;
				color: var(--tp-text);
			}
			.tp-progress-track {
				height: 8px;
				background: #f1f5f9;
				border-radius: 4px;
				overflow: hidden;
			}
			.tp-progress-bar {
				height: 100%;
				background: var(--tp-primary);
				border-radius: 4px;
				transition: width 0.4s ease;
			}

			/* 热销商品与最近订单表格 */
			.tp-hot-item {
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 10px 0;
				border-bottom: 1px solid #f1f5f9;
			}
			.tp-hot-item:last-child {
				border-bottom: none;
			}
			.tp-rank-badge {
				width: 22px;
				height: 22px;
				border-radius: 50%;
				display: flex;
				align-items: center;
				justify-content: center;
				font-size: 11px;
				font-weight: 800;
				flex-shrink: 0;
			}
			.tp-rank-1 { background: #fef08a; color: #854d0e; }
			.tp-rank-2 { background: #e2e8f0; color: #475569; }
			.tp-rank-3 { background: #fed7aa; color: #9a3412; }
			.tp-rank-other { background: #f1f5f9; color: #94a3b8; }

			.tp-btn {
				display: inline-flex !important;
				flex-direction: row !important;
				flex-wrap: nowrap !important;
				align-items: center !important;
				justify-content: center !important;
				gap: 4px !important;
				height: 30px;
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
			}
			.tp-badge {
				display: inline-flex;
				align-items: center;
				gap: 4px;
				padding: 3px 8px;
				border-radius: 12px;
				font-size: 11px;
				font-weight: 700;
				line-height: 1;
				white-space: nowrap;
			}
		</style>

		<!-- 页面头部 -->
		<div class="tp-page-header">
			<div>
				<h1><span class="dashicons dashicons-chart-area"></span> <?php _e( '数据概览与经营报表', 'tradepro' ); ?></h1>
				<p><?php _e( '全局实时监控店铺交易流转、销售走势、热销商品及待办事项', 'tradepro' ); ?></p>
			</div>
			<div>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders' ) ); ?>" class="tp-btn" style="background:var(--tp-primary); color:#fff; height:34px; padding:0 14px;">
					<span class="dashicons dashicons-clipboard"></span> <span><?php _e( '进入订单管理', 'tradepro' ); ?></span>
				</a>
			</div>
		</div>

		<!-- 4 大核心经营指标卡片 -->
		<div class="tp-metric-grid">
			<div class="tp-metric-card">
				<div class="tp-metric-top">
					<span class="tp-metric-title"><?php _e( '累计销售总额', 'tradepro' ); ?></span>
					<div class="tp-metric-icon" style="background:#fdf2f8; color:#db2777;">
						<span class="dashicons dashicons-money-alt"></span>
					</div>
				</div>
				<div class="tp-metric-value" style="color:var(--tp-primary);">
					<?php echo esc_html( $currency . number_format( $total_sales, 2 ) ); ?>
				</div>
				<div class="tp-metric-footer">
					<span style="color:#16a34a; font-weight:700;">今日 +<?php echo esc_html( $currency . number_format( $today_sales, 2 ) ); ?></span>
					<span>· 昨日 <?php echo esc_html( $currency . number_format( $yesterday_sales, 2 ) ); ?></span>
				</div>
			</div>

			<div class="tp-metric-card">
				<div class="tp-metric-top">
					<span class="tp-metric-title"><?php _e( '有效订单总量', 'tradepro' ); ?></span>
					<div class="tp-metric-icon" style="background:#eff6ff; color:#2563eb;">
						<span class="dashicons dashicons-cart"></span>
					</div>
				</div>
				<div class="tp-metric-value">
					<?php echo esc_html( $total_orders ); ?> <span style="font-size:14px; font-weight:500; color:var(--tp-text-muted);"><?php _e( '单', 'tradepro' ); ?></span>
				</div>
				<div class="tp-metric-footer">
					<span style="color:#16a34a; font-weight:700;">今日新增 +<?php echo esc_html( $today_orders ); ?> 单</span>
				</div>
			</div>

			<div class="tp-metric-card">
				<div class="tp-metric-top">
					<span class="tp-metric-title"><?php _e( '客户与会员总量', 'tradepro' ); ?></span>
					<div class="tp-metric-icon" style="background:#faf5ff; color:#9333ea;">
						<span class="dashicons dashicons-admin-users"></span>
					</div>
				</div>
				<div class="tp-metric-value">
					<?php echo esc_html( $total_customers ); ?> <span style="font-size:14px; font-weight:500; color:var(--tp-text-muted);"><?php _e( '位', 'tradepro' ); ?></span>
				</div>
				<div class="tp-metric-footer">
					<span>包含全站已下单及注册用户</span>
				</div>
			</div>

			<div class="tp-metric-card">
				<div class="tp-metric-top">
					<span class="tp-metric-title"><?php _e( '在售商品档案', 'tradepro' ); ?></span>
					<div class="tp-metric-icon" style="background:#f0fdf4; color:#16a34a;">
						<span class="dashicons dashicons-products"></span>
					</div>
				</div>
				<div class="tp-metric-value">
					<?php echo esc_html( $total_publish ); ?> <span style="font-size:14px; font-weight:500; color:var(--tp-text-muted);"><?php _e( '件', 'tradepro' ); ?></span>
				</div>
				<div class="tp-metric-footer">
					<span>草稿下架 <?php echo esc_html( $total_draft ); ?> 件</span>
				</div>
			</div>
		</div>

		<!-- 待办事项提醒栏 -->
		<div class="tp-action-bar">
			<div style="font-size:14px; font-weight:700; color:var(--tp-text); display:flex; align-items:center; gap:6px;">
				<span class="dashicons dashicons-bell" style="color:var(--tp-primary);"></span> <?php _e( '待处理事务：', 'tradepro' ); ?>
			</div>
			<div class="tp-action-items">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders&status=processing' ) ); ?>" class="tp-action-pill">
					<span><?php _e( '待发货订单', 'tradepro' ); ?></span>
					<span class="tp-pill-badge" style="background:#2563eb;"><?php echo esc_html( $count_processing ); ?></span>
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders&status=pending' ) ); ?>" class="tp-action-pill">
					<span><?php _e( '待付款/待处理', 'tradepro' ); ?></span>
					<span class="tp-pill-badge" style="background:#d97706;"><?php echo esc_html( $count_pending ); ?></span>
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products&status=low_stock' ) ); ?>" class="tp-action-pill">
					<span><?php _e( '库存预警商品', 'tradepro' ); ?></span>
					<span class="tp-pill-badge" style="background:#dc2626;"><?php echo esc_html( $total_low_stock ); ?></span>
				</a>
			</div>
		</div>

		<!-- 销售走势图与品类分布 (2 栏) -->
		<div class="tp-grid-2col">
			<!-- 走势图 -->
			<div class="tp-panel">
				<div class="tp-panel-header">
					<h3 class="tp-panel-title"><span class="dashicons dashicons-chart-bar"></span> <?php _e( '近 7 天销售额趋势', 'tradepro' ); ?></h3>
					<span style="font-size:12px; color:var(--tp-text-muted);"><?php _e( '每日营业额汇总 (元)', 'tradepro' ); ?></span>
				</div>
				<div class="tp-panel-body">
					<div class="tp-chart-container">
						<?php foreach ( $last_7_days as $date_str => $d_data ) :
							$height_pct = max( 8, round( ( $d_data['sales'] / $max_daily_sales ) * 100 ) );
							?>
							<div class="tp-chart-col">
								<div class="tp-chart-bar" style="height: <?php echo esc_attr( $height_pct ); ?>%;">
									<div class="tp-chart-val-popup"><?php echo esc_html( $currency . number_format( $d_data['sales'], 2 ) . ' (' . $d_data['orders'] . '单)' ); ?></div>
								</div>
								<div class="tp-chart-label"><?php echo esc_html( $d_data['label'] ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
					<div style="display:flex; justify-content:space-between; font-size:12px; color:var(--tp-text-muted); padding:0 8px;">
						<span>* 柱状图高度随当日销售额动态变化，鼠标悬停柱子可查看详细金额与单量</span>
					</div>
				</div>
			</div>

			<!-- 品类分布 -->
			<div class="tp-panel">
				<div class="tp-panel-header">
					<h3 class="tp-panel-title"><span class="dashicons dashicons-category"></span> <?php _e( '商品品类分布', 'tradepro' ); ?></h3>
				</div>
				<div class="tp-panel-body">
					<?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
						<?php foreach ( $categories as $cat ) :
							$cat_pct = min( 100, round( ( $cat->count / $total_cat_prods ) * 100 ) );
							?>
							<div class="tp-cat-row">
								<div class="tp-cat-header">
									<span><?php echo esc_html( $cat->name ); ?></span>
									<span style="color:var(--tp-text-muted);"><?php echo esc_html( $cat->count ); ?> 件 (<?php echo esc_html( $cat_pct ); ?>%)</span>
								</div>
								<div class="tp-progress-track">
									<div class="tp-progress-bar" style="width: <?php echo esc_attr( $cat_pct ); ?>%;"></div>
								</div>
							</div>
						<?php endforeach; ?>
					<?php else : ?>
						<div style="color:var(--tp-text-muted); text-align:center; padding:30px;"><?php _e( '暂无分类数据', 'tradepro' ); ?></div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<!-- 热销商品排行与最新订单 (2 栏) -->
		<div class="tp-grid-2col">
			<!-- 热销商品 Top 5 -->
			<div class="tp-panel">
				<div class="tp-panel-header">
					<h3 class="tp-panel-title"><span class="dashicons dashicons-star-filled" style="color:#eab308;"></span> <?php _e( '热销商品 Top 5', 'tradepro' ); ?></h3>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products' ) ); ?>" style="font-size:12px; color:var(--tp-primary); text-decoration:none;"><?php _e( '全部商品 &raquo;', 'tradepro' ); ?></a>
				</div>
				<div class="tp-panel-body" style="padding-top:10px; padding-bottom:10px;">
					<?php if ( ! empty( $top_products ) ) : ?>
						<?php foreach ( $top_products as $idx => $hp ) :
							$rank = $idx + 1;
							$rank_class = ( 1 === $rank ) ? 'tp-rank-1' : ( ( 2 === $rank ) ? 'tp-rank-2' : ( ( 3 === $rank ) ? 'tp-rank-3' : 'tp-rank-other' ) );
							?>
							<div class="tp-hot-item">
								<div style="display:flex; align-items:center; gap:12px;">
									<div class="tp-rank-badge <?php echo esc_attr( $rank_class ); ?>"><?php echo esc_html( $rank ); ?></div>
									<div>
										<div style="font-weight:600; color:var(--tp-text); font-size:13px; max-width:260px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
											<?php echo esc_html( $hp['title'] ); ?>
										</div>
									</div>
								</div>
								<div style="text-align:right;">
									<span style="font-weight:800; color:var(--tp-primary);"><?php echo esc_html( $hp['qty'] ); ?></span> <span style="font-size:12px; color:var(--tp-text-muted);">件</span>
								</div>
							</div>
						<?php endforeach; ?>
					<?php else : ?>
						<div style="color:var(--tp-text-muted); text-align:center; padding:30px;"><?php _e( '暂无订单销售数据', 'tradepro' ); ?></div>
					<?php endif; ?>
				</div>
			</div>

			<!-- 最新成交订单 -->
			<div class="tp-panel">
				<div class="tp-panel-header">
					<h3 class="tp-panel-title"><span class="dashicons dashicons-clipboard"></span> <?php _e( '最新成交订单', 'tradepro' ); ?></h3>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders' ) ); ?>" style="font-size:12px; color:var(--tp-primary); text-decoration:none;"><?php _e( '查看全部 &raquo;', 'tradepro' ); ?></a>
				</div>
				<div class="tp-panel-body" style="padding:0;">
					<?php if ( ! empty( $recent_orders ) ) : ?>
						<table class="widefat striped" style="border:none; box-shadow:none;">
							<thead>
								<tr>
									<th><?php _e( '订单号', 'tradepro' ); ?></th>
									<th><?php _e( '买家', 'tradepro' ); ?></th>
									<th><?php _e( '金额', 'tradepro' ); ?></th>
									<th><?php _e( '状态', 'tradepro' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $recent_orders as $ro ) :
									$r_st    = get_post_meta( $ro->ID, '_tp_status', true ) ?: 'pending';
									$r_cust  = get_post_meta( $ro->ID, '_tp_customer', true );
									$r_tot   = floatval( get_post_meta( $ro->ID, '_tp_total', true ) );
									$r_badge = $status_config[ $r_st ] ?? $status_config['pending'];
									?>
									<tr>
										<td><strong>#<?php echo esc_html( $ro->ID ); ?></strong></td>
										<td><?php echo esc_html( $r_cust['name'] ?? '-' ); ?></td>
										<td style="font-weight:700; color:var(--tp-primary);"><?php echo esc_html( $currency . number_format( $r_tot, 2 ) ); ?></td>
										<td>
											<span class="tp-badge" style="background:<?php echo esc_attr( $r_badge['bg'] ); ?>; color:<?php echo esc_attr( $r_badge['color'] ); ?>;">
												<?php echo esc_html( $r_badge['label'] ); ?>
											</span>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					<?php else : ?>
						<div style="color:var(--tp-text-muted); text-align:center; padding:30px;"><?php _e( '暂无订单记录', 'tradepro' ); ?></div>
					<?php endif; ?>
				</div>
			</div>
		</div>

	</div>
	<?php
}
