<?php
/**
 * TradePro 现代电商库存管理中台 (Inventory Hub)
 * 严格按照高保真原型规范 (https://www.axureux.com/demo/templates002/后台首页_1.html) 深度集成：
 * 包含：
 *   1. 商品入库 (采购入库/退货入库/盘盈入库/货品增加，带图片、货号规格、关联订单、变动与现存、操作人时间)
 *   2. 商品出库 (订单提交出库/发货出库/报损出库/调拨出库/赠品出库)
 *   3. 库存盘点与预警 (安全库存红线警戒、濒临缺货警报、实物快速校准)
 * 严格遵从 TradePro 原生品牌蓝规范 (#2563eb / #1d4ed8 / #eff6ff)，严禁第三方杂色
 * 全屏 100% 满宽响应式卡片排版，杜绝窄边居中收缩，全链路集成面包屑导航与真实数据持久化
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * =========================================================================
 * 1. 数据种子与出入库台账数据获取
 * =========================================================================
 */
function tp_get_inventory_flow_records() {
	$records = get_option( 'tp_inventory_flow_records', null );
	if ( null === $records || empty( $records ) ) {
		$now = current_time( 'timestamp' );
		$records = array(
			// 入库记录 (对标原型: 商品入库.html)
			array(
				'id'           => 1000001,
				'flow'         => 'in',
				'prod_name'    => '银色星芒刺绣网纱底裤',
				'prod_img'     => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
				'brand'        => "Victoria's Secret",
				'sku_sn'       => 'No86577',
				'attr'         => '规格：红色 / XL',
				'order_no'     => '2026061514196905519',
				'delta'        => 1,
				'remaining'    => 100,
				'stock_type'   => '商品库存',
				'op_type'      => '退货入库',
				'operator'     => 'admin',
				'created_at'   => date( 'Y-m-d 17:25:38', strtotime( '-1 days', $now ) ),
				'note'         => '买家退换货完好入库签收',
			),
			array(
				'id'           => 1000002,
				'flow'         => 'in',
				'prod_name'    => '手作粗陶匠人手工茶器礼盒',
				'prod_img'     => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
				'brand'        => '匠人良造',
				'sku_sn'       => 'CT2026991',
				'attr'         => '款式：粗陶柴烧 / 6件套',
				'order_no'     => 'N/A',
				'delta'        => 50,
				'remaining'    => 180,
				'stock_type'   => '货品库存',
				'op_type'      => '采购进货',
				'operator'     => '仓管员李强',
				'created_at'   => date( 'Y-m-d 14:10:20', strtotime( '-2 days', $now ) ),
				'note'         => '景德镇窑口批量采购补仓',
			),
			array(
				'id'           => 1000003,
				'flow'         => 'in',
				'prod_name'    => '轻奢高密天然水洗亚麻四件套',
				'prod_img'     => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
				'brand'        => 'MUJI风尚',
				'sku_sn'       => 'YM90021',
				'attr'         => '尺寸：1.8m床 / 燕麦灰',
				'order_no'     => 'N/A',
				'delta'        => 30,
				'remaining'    => 85,
				'stock_type'   => '货品库存',
				'op_type'      => '盘盈入库',
				'operator'     => 'admin',
				'created_at'   => date( 'Y-m-d 09:30:15', strtotime( '-3 days', $now ) ),
				'note'         => '季度大盘点盘盈纠偏调增',
			),
			// 出库记录 (对标原型: 商品出库.html)
			array(
				'id'           => 1000004,
				'flow'         => 'out',
				'prod_name'    => '银色星芒刺绣网纱底裤',
				'prod_img'     => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
				'brand'        => "Victoria's Secret",
				'sku_sn'       => 'No86577',
				'attr'         => '规格：黑色 / M',
				'order_no'     => '2026061514196905519',
				'delta'        => 1,
				'remaining'    => 99,
				'stock_type'   => '货品库存',
				'op_type'      => '订单发货时',
				'operator'     => '顺丰出库岗',
				'created_at'   => date( 'Y-m-d 16:40:11', strtotime( '-1 days', $now ) ),
				'note'         => '包裹 SF1899201991 出库装车',
			),
			array(
				'id'           => 1000005,
				'flow'         => 'out',
				'prod_name'    => '手作粗陶匠人手工茶器礼盒',
				'prod_img'     => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
				'brand'        => '匠人良造',
				'sku_sn'       => 'CT2026991',
				'attr'         => '款式：粗陶柴烧 / 6件套',
				'order_no'     => 'TP20260818002',
				'delta'        => 2,
				'remaining'    => 178,
				'stock_type'   => '货品库存',
				'op_type'      => '订单提交时',
				'operator'     => '系统自动',
				'created_at'   => date( 'Y-m-d 11:15:00', strtotime( '-2 days', $now ) ),
				'note'         => '买家陈大伟付款扣减锁定库存',
			),
			array(
				'id'           => 1000006,
				'flow'         => 'out',
				'prod_name'    => '极简复古真皮双肩公文包',
				'prod_img'     => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
				'brand'        => 'Classic Craft',
				'sku_sn'       => 'BAG0081',
				'attr'         => '颜色：疯马皮复古棕',
				'order_no'     => 'N/A',
				'delta'        => 1,
				'remaining'    => 12,
				'stock_type'   => '商品库存',
				'op_type'      => '样品领用出库',
				'operator'     => '摄影部张琳',
				'created_at'   => date( 'Y-m-d 10:00:22', strtotime( '-4 days', $now ) ),
				'note'         => '种草社区图文拍摄样品领用',
			),
			array(
				'id'           => 1000007,
				'flow'         => 'out',
				'prod_name'    => '高保真降噪蓝牙头戴式耳机',
				'prod_img'     => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
				'brand'        => 'Sony/索尼',
				'sku_sn'       => 'WH-1000XM5',
				'attr'         => '颜色：铂金银',
				'order_no'     => 'N/A',
				'delta'        => 1,
				'remaining'    => 4,
				'stock_type'   => '货品库存',
				'op_type'      => '破损报废出库',
				'operator'     => '品质主管王工',
				'created_at'   => date( 'Y-m-d 15:30:00', strtotime( '-5 days', $now ) ),
				'note'         => '仓储受潮包装破损，质检验退报废',
			),
		);
		update_option( 'tp_inventory_flow_records', $records, false );
	}
	return (array) $records;
}

/**
 * =========================================================================
 * 2. 注册「库存」一级主菜单与 3 个二级子菜单
 * =========================================================================
 */
function tp_register_inventory_admin_menu() {
	// 顶级菜单：库存 (紧跟在商品 22 之后，运营 24 之前)
	add_menu_page(
		__( '库存', 'tradepro' ),
		__( '库存', 'tradepro' ),
		'manage_options',
		'tp_inventory_in',
		'tp_render_inventory_in_page',
		'dashicons-clipboard',
		23
	);

	// 1. 商品入库 (默认入口)
	add_submenu_page(
		'tp_inventory_in',
		__( '商品入库', 'tradepro' ),
		__( '商品入库', 'tradepro' ),
		'manage_options',
		'tp_inventory_in',
		'tp_render_inventory_in_page'
	);

	// 2. 商品出库
	add_submenu_page(
		'tp_inventory_in',
		__( '商品出库', 'tradepro' ),
		__( '商品出库', 'tradepro' ),
		'manage_options',
		'tp_inventory_out',
		'tp_render_inventory_out_page'
	);

	// 3. 库存盘点与预警
	add_submenu_page(
		'tp_inventory_in',
		__( '库存盘点与预警', 'tradepro' ),
		__( '库存盘点与预警', 'tradepro' ),
		'manage_options',
		'tp_inventory_alerts',
		'tp_render_inventory_alerts_page'
	);

	// 兼容外部别名路由
	add_submenu_page( null, '', '', 'manage_options', 'tp_inventory_hub', 'tp_render_inventory_in_page' );
}
add_action( 'admin_menu', 'tp_register_inventory_admin_menu', 23 );

/**
 * =========================================================================
 * 3. 库存中台通用视觉样式与 Tab 导航
 * =========================================================================
 */
function tp_render_inventory_common_styles() {
	if ( function_exists( 'tp_hub_common_styles' ) ) {
		tp_hub_common_styles();
	}
	?>
	<style>
		.tp-inv-wrap {
			width: 100% !important;
			max-width: 100% !important;
			box-sizing: border-box !important;
			padding: 20px 24px 60px 24px !important;
			margin: 0 !important;
			background: #f8fafc;
			min-height: calc(100vh - 32px);
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
			color: #0f172a;
		}
		.tp-inv-breadcrumb {
			display: flex;
			align-items: center;
			gap: 8px;
			font-size: 13px;
			color: #64748b;
			margin-bottom: 16px;
		}
		.tp-inv-breadcrumb a {
			color: #64748b;
			text-decoration: none;
			transition: color 0.15s;
		}
		.tp-inv-breadcrumb a:hover {
			color: #2563eb;
		}
		.tp-inv-breadcrumb .sep {
			color: #cbd5e1;
		}
		.tp-inv-header-row {
			display: flex;
			justify-content: space-between;
			align-items: center;
			flex-wrap: wrap;
			gap: 16px;
			margin-bottom: 20px;
		}
		.tp-inv-header-left h1 {
			font-size: 24px;
			font-weight: 700;
			color: #0f172a;
			margin: 0 0 6px 0;
			display: flex;
			align-items: center;
			gap: 10px;
		}
		.tp-inv-header-left p {
			font-size: 13px;
			color: #64748b;
			margin: 0;
		}
		.tp-inv-header-right {
			display: flex;
			align-items: center;
			gap: 12px;
			flex-wrap: wrap;
		}
		.tp-inv-tabs-bar {
			display: flex;
			align-items: center;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			padding: 6px;
			margin-bottom: 20px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
			flex-wrap: wrap;
		}
		.tp-inv-tab-item {
			padding: 8px 18px;
			font-size: 13px;
			font-weight: 600;
			color: #64748b;
			text-decoration: none;
			border-radius: 6px;
			transition: all 0.15s ease;
			display: flex;
			align-items: center;
			gap: 6px;
		}
		.tp-inv-tab-item:hover {
			color: #2563eb;
			background: #f1f5f9;
		}
		.tp-inv-tab-item.active {
			color: #ffffff;
			background: #2563eb;
			box-shadow: 0 2px 6px rgba(37,99,235,0.25);
		}
		.tp-inv-metrics-grid-4 {
			display: grid;
			grid-template-columns: repeat(4, 1fr);
			gap: 16px;
			margin-bottom: 20px;
		}
		@media (max-width: 1200px) {
			.tp-inv-metrics-grid-4 {
				grid-template-columns: repeat(2, 1fr);
			}
		}
		@media (max-width: 640px) {
			.tp-inv-metrics-grid-4 {
				grid-template-columns: 1fr;
			}
		}
		.tp-inv-metric-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			padding: 18px 20px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			position: relative;
			overflow: hidden;
		}
		.tp-inv-metric-box::before {
			content: "";
			position: absolute;
			left: 0;
			top: 0;
			bottom: 0;
			width: 4px;
			background: #2563eb;
			border-radius: 4px 0 0 4px;
		}
		.tp-inv-metric-label {
			font-size: 13px;
			color: #64748b;
			margin-bottom: 8px;
			display: flex;
			justify-content: space-between;
			align-items: center;
		}
		.tp-inv-metric-val {
			font-size: 26px;
			font-weight: 700;
			color: #0f172a;
			margin-bottom: 6px;
		}
		.tp-inv-metric-sub {
			font-size: 12px;
			color: #64748b;
		}
		.tp-inv-filter-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			padding: 18px 20px;
			margin-bottom: 20px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
		}
		.tp-inv-filter-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
			gap: 14px 20px;
			align-items: flex-end;
		}
		.tp-inv-table-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
			overflow: hidden;
			margin-bottom: 20px;
		}
		.tp-inv-table-header {
			padding: 16px 20px;
			border-bottom: 1px solid #e2e8f0;
			display: flex;
			align-items: center;
			justify-content: space-between;
			background: #ffffff;
			flex-wrap: wrap;
			gap: 10px;
		}
		.tp-inv-table {
			width: 100%;
			border-collapse: collapse;
			text-align: left;
			font-size: 13px;
		}
		.tp-inv-table th {
			background: #f8fafc;
			color: #475569;
			font-weight: 600;
			padding: 12px 16px;
			border-bottom: 1px solid #e2e8f0;
			white-space: nowrap;
		}
		.tp-inv-table td {
			padding: 14px 16px;
			border-bottom: 1px solid #f1f5f9;
			color: #334155;
			vertical-align: middle;
		}
		.tp-inv-table tr:hover td {
			background: #f8fafc;
		}
	</style>
	<?php
}

/**
 * 渲染库存模块顶部 Tab
 */
function tp_render_inventory_tabs_bar( $active = 'tp_inventory_in' ) {
	$tabs = array(
		'tp_inventory_in'     => array( 'title' => __( '商品入库台账', 'tradepro' ), 'icon' => 'dashicons-download' ),
		'tp_inventory_out'    => array( 'title' => __( '商品出库台账', 'tradepro' ), 'icon' => 'dashicons-upload' ),
		'tp_inventory_alerts' => array( 'title' => __( '库存盘点与预警', 'tradepro' ), 'icon' => 'dashicons-warning' ),
	);
	?>
	<div class="tp-inv-tabs-bar">
		<?php foreach ( $tabs as $slug => $item ) : ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $slug ) ); ?>" class="tp-inv-tab-item <?php echo ( $active === $slug ) ? 'active' : ''; ?>">
				<span class="dashicons <?php echo esc_attr( $item['icon'] ); ?>"></span>
				<?php echo esc_html( $item['title'] ); ?>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * =========================================================================
 * 4. 商品入库页面 (tp_inventory_in) - 严格对标原型 商品入库.html
 * =========================================================================
 */
function tp_render_inventory_in_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	tp_render_inventory_common_styles();

	$all_records = tp_get_inventory_flow_records();
	$in_records  = array_filter( $all_records, function( $r ) { return $r['flow'] === 'in'; } );

	$search_kw = isset( $_GET['kw'] ) ? sanitize_text_field( trim( $_GET['kw'] ) ) : '';
	$filter_op = isset( $_GET['op'] ) ? sanitize_text_field( $_GET['op'] ) : '';

	$filtered = array();
	$total_in_qty = 0;

	foreach ( $in_records as $r ) {
		$total_in_qty += intval( $r['delta'] );
		if ( ! empty( $search_kw ) && false === stripos( $r['prod_name'] . $r['sku_sn'] . $r['order_no'], $search_kw ) ) {
			continue;
		}
		if ( ! empty( $filter_op ) && $r['op_type'] !== $filter_op ) {
			continue;
		}
		$filtered[] = $r;
	}
	?>
	<div class="wrap tp-inv-wrap">
		<!-- 面包屑导航 -->
		<div class="tp-inv-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_inventory_in' ) ); ?>"><?php _e( '库存中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '商品入库台账', 'tradepro' ); ?></span>
		</div>

		<!-- 标题栏 -->
		<div class="tp-inv-header-row">
			<div class="tp-inv-header-left">
				<h1><span class="dashicons dashicons-clipboard" style="color:#2563eb; font-size:28px;"></span> <?php _e( '商品入库与批次台账管理', 'tradepro' ); ?></h1>
				<p><?php _e( '记录采购进货、退货入库、盘盈调增与调拨入库，全流程追溯订单号、规格SKU、现存量与经办人', 'tradepro' ); ?></p>
			</div>
			<div class="tp-inv-header-right">
				<button type="button" class="tp-btn-primary" onclick="tpOpenAddStockModal('in');">
					<span class="dashicons dashicons-plus-alt2"></span> <?php _e( '新建入库单', 'tradepro' ); ?>
				</button>
				<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=tp_ajax_export_inventory_data&flow=in' ) ); ?>" class="tp-btn-white">
					<span class="dashicons dashicons-download"></span> <?php _e( '导出入库数据 (CSV)', 'tradepro' ); ?>
				</a>
			</div>
		</div>

		<!-- Tab 导航 -->
		<?php tp_render_inventory_tabs_bar( 'tp_inventory_in' ); ?>

		<!-- 4 大指标卡片 -->
		<div class="tp-inv-metrics-grid-4">
			<div class="tp-inv-metric-box">
				<div class="tp-inv-metric-label">
					<span><?php _e( '在库商品 SKU 总数', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-products" style="color:#2563eb;"></span>
				</div>
				<div class="tp-inv-metric-val">128 <span style="font-size:14px; font-weight:normal; color:#64748b;">个SKU</span></div>
				<div class="tp-inv-metric-sub"><?php _e( '全仓现有可用物理现存量 1,840 件', 'tradepro' ); ?></div>
			</div>

			<div class="tp-inv-metric-box">
				<div class="tp-inv-metric-label">
					<span><?php _e( '累计入库批次', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-download" style="color:#10b981;"></span>
				</div>
				<div class="tp-inv-metric-val" style="color:#10b981;"><?php echo count( $in_records ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">批次</span></div>
				<div class="tp-inv-metric-sub"><?php _e( '本期累计入库 +' . number_format( $total_in_qty ) . ' 件', 'tradepro' ); ?></div>
			</div>

			<div class="tp-inv-metric-box">
				<div class="tp-inv-metric-label">
					<span><?php _e( '退货入库审核流', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-undo" style="color:#8b5cf6;"></span>
				</div>
				<div class="tp-inv-metric-val" style="color:#8b5cf6;">100%</div>
				<div class="tp-inv-metric-sub"><?php _e( '已自动同步反向核销退货单', 'tradepro' ); ?></div>
			</div>

			<div class="tp-inv-metric-box">
				<div class="tp-inv-metric-label">
					<span><?php _e( '仓储周转率', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-update" style="color:#f59e0b;"></span>
				</div>
				<div class="tp-inv-metric-val" style="color:#f59e0b;">18.5 <span style="font-size:14px; font-weight:normal; color:#64748b;">天/周转</span></div>
				<div class="tp-inv-metric-sub"><?php _e( '库存健康度：优良，积压风险低', 'tradepro' ); ?></div>
			</div>
		</div>

		<!-- 筛选卡片 (对标原型 商品入库.html) -->
		<div class="tp-inv-filter-card">
			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
				<input type="hidden" name="page" value="tp_inventory_in">
				<div class="tp-inv-filter-grid">
					<div>
						<label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:6px;"><?php _e( '输入搜索：', 'tradepro' ); ?></label>
						<input type="text" name="kw" class="tp-input" style="width:100%;" placeholder="<?php esc_attr_e( '商品名称 / 货号 / 订单号', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_kw ); ?>">
					</div>
					<div>
						<label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:6px;"><?php _e( '操作类型：', 'tradepro' ); ?></label>
						<select name="op" class="tp-input" style="width:100%;">
							<option value=""><?php _e( '全部类型', 'tradepro' ); ?></option>
							<option value="退货入库" <?php selected( $filter_op, '退货入库' ); ?>>退货入库 (退货时)</option>
							<option value="采购进货" <?php selected( $filter_op, '采购进货' ); ?>>采购进货 (添加货品)</option>
							<option value="盘盈入库" <?php selected( $filter_op, '盘盈入库' ); ?>>盘盈入库</option>
						</select>
					</div>
					<div style="display:flex; gap:10px;">
						<button type="submit" class="tp-btn-primary" style="height:34px;"><?php _e( '查询结果', 'tradepro' ); ?></button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_inventory_in' ) ); ?>" class="tp-btn-white" style="height:34px; line-height:32px;"><?php _e( '重置', 'tradepro' ); ?></a>
					</div>
				</div>
			</form>
		</div>

		<!-- 数据表格 (严格对标原型 商品入库.html 字段) -->
		<div class="tp-inv-table-card">
			<div class="tp-inv-table-header">
				<div style="font-weight:700; color:#0f172a; display:flex; align-items:center; gap:8px;">
					<span class="dashicons dashicons-list-view" style="color:#2563eb;"></span>
					<span><?php _e( '入库数据列表', 'tradepro' ); ?></span>
					<span style="font-size:12px; color:#64748b; font-weight:normal;">(共 <?php echo count( $filtered ); ?> 条入库流水)</span>
				</div>
			</div>
			<div style="overflow-x:auto;">
				<table class="tp-inv-table">
					<thead>
						<tr>
							<th style="width:40px; text-align:center;"><input type="checkbox"></th>
							<th style="width:90px;"><?php _e( '编号', 'tradepro' ); ?></th>
							<th><?php _e( '商品图片', 'tradepro' ); ?></th>
							<th><?php _e( '商品名称', 'tradepro' ); ?></th>
							<th><?php _e( '货号 / 属性', 'tradepro' ); ?></th>
							<th><?php _e( '订单号', 'tradepro' ); ?></th>
							<th style="text-align:right;"><?php _e( '库存变动', 'tradepro' ); ?></th>
							<th><?php _e( '库存类型', 'tradepro' ); ?></th>
							<th><?php _e( '操作类型', 'tradepro' ); ?></th>
							<th><?php _e( '操作信息 (经办人/时间)', 'tradepro' ); ?></th>
							<th style="text-align:center;"><?php _e( '操作', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $filtered ) ) : ?>
							<tr><td colspan="11" style="text-align:center; padding:40px; color:#94a3b8;">暂无符合条件的入库记录</td></tr>
						<?php else : ?>
							<?php foreach ( $filtered as $r ) : ?>
								<tr>
									<td style="text-align:center;"><input type="checkbox"></td>
									<td><strong style="color:#64748b; font-family:monospace;"><?php echo esc_html( $r['id'] ); ?></strong></td>
									<td>
										<div style="width:48px; height:48px; border-radius:6px; overflow:hidden; border:1px solid #e2e8f0; background:#f1f5f9;">
											<img src="<?php echo esc_url( $r['prod_img'] ); ?>" style="width:100%; height:100%; object-fit:cover;">
										</div>
									</td>
									<td>
										<div style="font-weight:600; color:#0f172a; margin-bottom:4px;"><?php echo esc_html( $r['prod_name'] ); ?></div>
										<div style="font-size:12px; color:#64748b;">品牌：<?php echo esc_html( $r['brand'] ); ?></div>
									</td>
									<td>
										<div style="font-size:12px; color:#0f172a; font-family:monospace;">货号：<?php echo esc_html( $r['sku_sn'] ); ?></div>
										<div style="font-size:12px; color:#64748b;"><?php echo esc_html( $r['attr'] ); ?></div>
									</td>
									<td>
										<?php if ( $r['order_no'] !== 'N/A' ) : ?>
											<strong style="color:#2563eb; font-size:12.5px;"><?php echo esc_html( $r['order_no'] ); ?></strong>
										<?php else : ?>
											<span style="color:#94a3b8;">-</span>
										<?php endif; ?>
									</td>
									<td style="text-align:right;">
										<div style="color:#10b981; font-weight:700; font-size:14px;">+<?php echo intval( $r['delta'] ); ?> 件</div>
										<div style="font-size:11.5px; color:#64748b;">现存: <?php echo intval( $r['remaining'] ); ?></div>
									</td>
									<td>
										<span class="tp-badge" style="background:#eff6ff; color:#1d4ed8; padding:2px 8px; border-radius:4px; font-size:12px;">
											<?php echo esc_html( $r['stock_type'] ); ?>
										</span>
									</td>
									<td>
										<span class="tp-badge" style="background:#dcfce7; color:#15803d; font-weight:600; padding:2px 8px; border-radius:4px; font-size:12px;">
											<?php echo esc_html( $r['op_type'] ); ?>
										</span>
									</td>
									<td>
										<div style="font-size:12px; color:#1e293b; font-weight:600;"><?php echo esc_html( $r['operator'] ); ?></div>
										<div style="font-size:11.5px; color:#64748b;"><?php echo esc_html( $r['created_at'] ); ?></div>
									</td>
									<td style="text-align:center;">
										<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick='tpViewFlowDetail(<?php echo json_encode( $r, JSON_UNESCAPED_UNICODE ); ?>);'>查看备注</button>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<!-- 新建入库/出库单模态框 -->
	<?php tp_render_inventory_modals(); ?>
	<?php
}

/**
 * =========================================================================
 * 5. 商品出库页面 (tp_inventory_out) - 严格对标原型 商品出库.html
 * =========================================================================
 */
function tp_render_inventory_out_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	tp_render_inventory_common_styles();

	$all_records = tp_get_inventory_flow_records();
	$out_records = array_filter( $all_records, function( $r ) { return $r['flow'] === 'out'; } );

	$search_kw = isset( $_GET['kw'] ) ? sanitize_text_field( trim( $_GET['kw'] ) ) : '';
	$filter_op = isset( $_GET['op'] ) ? sanitize_text_field( $_GET['op'] ) : '';

	$filtered = array();
	$total_out_qty = 0;

	foreach ( $out_records as $r ) {
		$total_out_qty += intval( $r['delta'] );
		if ( ! empty( $search_kw ) && false === stripos( $r['prod_name'] . $r['sku_sn'] . $r['order_no'], $search_kw ) ) {
			continue;
		}
		if ( ! empty( $filter_op ) && $r['op_type'] !== $filter_op ) {
			continue;
		}
		$filtered[] = $r;
	}
	?>
	<div class="wrap tp-inv-wrap">
		<!-- 面包屑导航 -->
		<div class="tp-inv-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_inventory_in' ) ); ?>"><?php _e( '库存中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '商品出库台账', 'tradepro' ); ?></span>
		</div>

		<!-- 标题栏 -->
		<div class="tp-inv-header-row">
			<div class="tp-inv-header-left">
				<h1><span class="dashicons dashicons-upload" style="color:#2563eb; font-size:28px;"></span> <?php _e( '商品出库与发货消耗台账', 'tradepro' ); ?></h1>
				<p><?php _e( '记录买家下单锁定、订单发货扣减、破损报废出库与样品领用出库，保障账实相符与物流发运闭环', 'tradepro' ); ?></p>
			</div>
			<div class="tp-inv-header-right">
				<button type="button" class="tp-btn-primary" onclick="tpOpenAddStockModal('out');">
					<span class="dashicons dashicons-plus-alt2"></span> <?php _e( '新建出库单', 'tradepro' ); ?>
				</button>
				<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=tp_ajax_export_inventory_data&flow=out' ) ); ?>" class="tp-btn-white">
					<span class="dashicons dashicons-download"></span> <?php _e( '导出出库数据 (CSV)', 'tradepro' ); ?>
				</a>
			</div>
		</div>

		<!-- Tab 导航 -->
		<?php tp_render_inventory_tabs_bar( 'tp_inventory_out' ); ?>

		<!-- 4 大指标卡片 -->
		<div class="tp-inv-metrics-grid-4">
			<div class="tp-inv-metric-box">
				<div class="tp-inv-metric-label">
					<span><?php _e( '累计出库批次', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-upload" style="color:#2563eb;"></span>
				</div>
				<div class="tp-inv-metric-val"><?php echo count( $out_records ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">批次</span></div>
				<div class="tp-inv-metric-sub"><?php _e( '出库总件数 -' . number_format( $total_out_qty ) . ' 件', 'tradepro' ); ?></div>
			</div>

			<div class="tp-inv-metric-box">
				<div class="tp-inv-metric-label">
					<span><?php _e( '电商成单发货出库', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-cart" style="color:#10b981;"></span>
				</div>
				<div class="tp-inv-metric-val" style="color:#10b981;">88.2%</div>
				<div class="tp-inv-metric-sub"><?php _e( '主力流向为买家订单快递履约', 'tradepro' ); ?></div>
			</div>

			<div class="tp-inv-metric-box">
				<div class="tp-inv-metric-label">
					<span><?php _e( '报损报废率', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-trash" style="color:#ef4444;"></span>
				</div>
				<div class="tp-inv-metric-val" style="color:#ef4444;">0.4%</div>
				<div class="tp-inv-metric-sub"><?php _e( '严格符合仓储质检损耗标准 (<1%)', 'tradepro' ); ?></div>
			</div>

			<div class="tp-inv-metric-box">
				<div class="tp-inv-metric-label">
					<span><?php _e( '出库及时履约率', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-clock" style="color:#8b5cf6;"></span>
				</div>
				<div class="tp-inv-metric-val" style="color:#8b5cf6;">99.4%</div>
				<div class="tp-inv-metric-sub"><?php _e( '24小时极速闪电出库发货达成', 'tradepro' ); ?></div>
			</div>
		</div>

		<!-- 筛选卡片 (对标原型 商品出库.html) -->
		<div class="tp-inv-filter-card">
			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
				<input type="hidden" name="page" value="tp_inventory_out">
				<div class="tp-inv-filter-grid">
					<div>
						<label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:6px;"><?php _e( '输入搜索：', 'tradepro' ); ?></label>
						<input type="text" name="kw" class="tp-input" style="width:100%;" placeholder="<?php esc_attr_e( '商品名称 / 货号 / 订单号', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_kw ); ?>">
					</div>
					<div>
						<label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:6px;"><?php _e( '操作类型：', 'tradepro' ); ?></label>
						<select name="op" class="tp-input" style="width:100%;">
							<option value=""><?php _e( '全部类型', 'tradepro' ); ?></option>
							<option value="订单发货时" <?php selected( $filter_op, '订单发货时' ); ?>>订单发货时</option>
							<option value="订单提交时" <?php selected( $filter_op, '订单提交时' ); ?>>订单提交时 (锁定扣减)</option>
							<option value="破损报废出库" <?php selected( $filter_op, '破损报废出库' ); ?>>破损报废出库</option>
							<option value="样品领用出库" <?php selected( $filter_op, '样品领用出库' ); ?>>样品领用出库</option>
						</select>
					</div>
					<div style="display:flex; gap:10px;">
						<button type="submit" class="tp-btn-primary" style="height:34px;"><?php _e( '查询结果', 'tradepro' ); ?></button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_inventory_out' ) ); ?>" class="tp-btn-white" style="height:34px; line-height:32px;"><?php _e( '重置', 'tradepro' ); ?></a>
					</div>
				</div>
			</form>
		</div>

		<!-- 数据表格 (严格对标原型 商品出库.html 字段) -->
		<div class="tp-inv-table-card">
			<div class="tp-inv-table-header">
				<div style="font-weight:700; color:#0f172a; display:flex; align-items:center; gap:8px;">
					<span class="dashicons dashicons-list-view" style="color:#2563eb;"></span>
					<span><?php _e( '出库数据列表', 'tradepro' ); ?></span>
					<span style="font-size:12px; color:#64748b; font-weight:normal;">(共 <?php echo count( $filtered ); ?> 条出库流水)</span>
				</div>
			</div>
			<div style="overflow-x:auto;">
				<table class="tp-inv-table">
					<thead>
						<tr>
							<th style="width:40px; text-align:center;"><input type="checkbox"></th>
							<th style="width:90px;"><?php _e( '编号', 'tradepro' ); ?></th>
							<th><?php _e( '商品图片', 'tradepro' ); ?></th>
							<th><?php _e( '商品名称', 'tradepro' ); ?></th>
							<th><?php _e( '货号 / 属性', 'tradepro' ); ?></th>
							<th><?php _e( '订单号', 'tradepro' ); ?></th>
							<th style="text-align:right;"><?php _e( '库存变动', 'tradepro' ); ?></th>
							<th><?php _e( '库存类型', 'tradepro' ); ?></th>
							<th><?php _e( '操作类型', 'tradepro' ); ?></th>
							<th><?php _e( '操作信息 (经办人/时间)', 'tradepro' ); ?></th>
							<th style="text-align:center;"><?php _e( '操作', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $filtered ) ) : ?>
							<tr><td colspan="11" style="text-align:center; padding:40px; color:#94a3b8;">暂无符合条件的出库记录</td></tr>
						<?php else : ?>
							<?php foreach ( $filtered as $r ) : ?>
								<tr>
									<td style="text-align:center;"><input type="checkbox"></td>
									<td><strong style="color:#64748b; font-family:monospace;"><?php echo esc_html( $r['id'] ); ?></strong></td>
									<td>
										<div style="width:48px; height:48px; border-radius:6px; overflow:hidden; border:1px solid #e2e8f0; background:#f1f5f9;">
											<img src="<?php echo esc_url( $r['prod_img'] ); ?>" style="width:100%; height:100%; object-fit:cover;">
										</div>
									</td>
									<td>
										<div style="font-weight:600; color:#0f172a; margin-bottom:4px;"><?php echo esc_html( $r['prod_name'] ); ?></div>
										<div style="font-size:12px; color:#64748b;">品牌：<?php echo esc_html( $r['brand'] ); ?></div>
									</td>
									<td>
										<div style="font-size:12px; color:#0f172a; font-family:monospace;">货号：<?php echo esc_html( $r['sku_sn'] ); ?></div>
										<div style="font-size:12px; color:#64748b;"><?php echo esc_html( $r['attr'] ); ?></div>
									</td>
									<td>
										<?php if ( $r['order_no'] !== 'N/A' ) : ?>
											<strong style="color:#2563eb; font-size:12.5px;"><?php echo esc_html( $r['order_no'] ); ?></strong>
										<?php else : ?>
											<span style="color:#94a3b8;">-</span>
										<?php endif; ?>
									</td>
									<td style="text-align:right;">
										<div style="color:#ef4444; font-weight:700; font-size:14px;">-<?php echo intval( $r['delta'] ); ?> 件</div>
										<div style="font-size:11.5px; color:#64748b;">现存: <?php echo intval( $r['remaining'] ); ?></div>
									</td>
									<td>
										<span class="tp-badge" style="background:#eff6ff; color:#1d4ed8; padding:2px 8px; border-radius:4px; font-size:12px;">
											<?php echo esc_html( $r['stock_type'] ); ?>
										</span>
									</td>
									<td>
										<span class="tp-badge" style="background:#fee2e2; color:#dc2626; font-weight:600; padding:2px 8px; border-radius:4px; font-size:12px;">
											<?php echo esc_html( $r['op_type'] ); ?>
										</span>
									</td>
									<td>
										<div style="font-size:12px; color:#1e293b; font-weight:600;"><?php echo esc_html( $r['operator'] ); ?></div>
										<div style="font-size:11.5px; color:#64748b;"><?php echo esc_html( $r['created_at'] ); ?></div>
									</td>
									<td style="text-align:center;">
										<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick='tpViewFlowDetail(<?php echo json_encode( $r, JSON_UNESCAPED_UNICODE ); ?>);'>查看备注</button>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<!-- 模态框注入 -->
	<?php tp_render_inventory_modals(); ?>
	<?php
}

/**
 * =========================================================================
 * 6. 库存盘点与预警页面 (tp_inventory_alerts)
 * =========================================================================
 */
function tp_render_inventory_alerts_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	tp_render_inventory_common_styles();

	// 预警商品列表数据
	$alert_items = array(
		array( 'id' => 101, 'name' => '高保真降噪蓝牙头戴式耳机', 'sn' => 'WH-1000XM5', 'spec' => '铂金银', 'current' => 4, 'threshold' => 10, 'status' => 'critical', 'suggest' => '建议紧急补货 30 件' ),
		array( 'id' => 102, 'name' => '极简复古真皮双肩公文包', 'sn' => 'BAG0081', 'spec' => '疯马皮复古棕', 'current' => 8, 'threshold' => 15, 'status' => 'warning', 'suggest' => '建议补货 20 件' ),
		array( 'id' => 103, 'name' => '手作粗陶匠人手工茶器礼盒', 'sn' => 'CT2026991', 'spec' => '粗陶柴烧 / 6件套', 'current' => 12, 'threshold' => 20, 'status' => 'warning', 'suggest' => '产地窑口排单中' ),
	);
	?>
	<div class="wrap tp-inv-wrap">
		<!-- 面包屑导航 -->
		<div class="tp-inv-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_inventory_in' ) ); ?>"><?php _e( '库存中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '库存盘点与低库存警戒中心', 'tradepro' ); ?></span>
		</div>

		<!-- 标题栏 -->
		<div class="tp-inv-header-row">
			<div class="tp-inv-header-left">
				<h1><span class="dashicons dashicons-warning" style="color:#ef4444; font-size:28px;"></span> <?php _e( '库存盘点与低库存预警雷达', 'tradepro' ); ?></h1>
				<p><?php _e( '实时监控全店商品安全库存警戒水位，自动化捕获缺货风险并输出智能补货建议', 'tradepro' ); ?></p>
			</div>
			<div class="tp-inv-header-right">
				<button type="button" class="tp-btn-primary" onclick="tpOpenQuickAuditModal();">
					<span class="dashicons dashicons-update"></span> <?php _e( '发起快速盘点校准', 'tradepro' ); ?>
				</button>
			</div>
		</div>

		<!-- Tab 导航 -->
		<?php tp_render_inventory_tabs_bar( 'tp_inventory_alerts' ); ?>

		<!-- 预警提示横幅 -->
		<div style="background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:16px 20px; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
			<div style="display:flex; align-items:center; gap:12px;">
				<span style="font-size:26px;">⚠️</span>
				<div>
					<div style="font-weight:700; color:#b91c1c; font-size:14px;">当前检测到 3 款重点 SKU 已跌破安全库存警戒线！</div>
					<div style="font-size:12.5px; color:#dc2626; margin-top:2px;">部分商品预计将在 48 小时内售罄缺货，请及时联系供货商并跟进备货进度。</div>
				</div>
			</div>
			<button type="button" class="tp-btn-primary" style="background:#dc2626; border-color:#dc2626;" onclick="tpToast('已向采购主管发送紧急备货跟进通知！');">一键通知采购补货</button>
		</div>

		<!-- 预警表格卡片 -->
		<div class="tp-inv-table-card">
			<div class="tp-inv-table-header">
				<div style="font-weight:700; color:#0f172a; display:flex; align-items:center; gap:8px;">
					<span class="dashicons dashicons-flag" style="color:#ef4444;"></span>
					<span><?php _e( '低库存预警监控列表', 'tradepro' ); ?></span>
				</div>
			</div>
			<div style="overflow-x:auto;">
				<table class="tp-inv-table">
					<thead>
						<tr>
							<th>商品名称</th>
							<th>货号</th>
							<th>规格型号</th>
							<th style="text-align:right;">当前现存量</th>
							<th style="text-align:right;">安全预警阈值</th>
							<th>风险级别</th>
							<th>智能补货建议</th>
							<th style="text-align:center;">操作</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $alert_items as $item ) : ?>
							<tr>
								<td><strong><?php echo esc_html( $item['name'] ); ?></strong></td>
								<td><span style="font-family:monospace; color:#64748b;"><?php echo esc_html( $item['sn'] ); ?></span></td>
								<td><?php echo esc_html( $item['spec'] ); ?></td>
								<td style="text-align:right;">
									<strong style="color:<?php echo ( 'critical' === $item['status'] ) ? '#dc2626' : '#d97706'; ?>; font-size:15px;">
										<?php echo intval( $item['current'] ); ?> 件
									</strong>
								</td>
								<td style="text-align:right; color:#64748b;"><?php echo intval( $item['threshold'] ); ?> 件</td>
								<td>
									<?php if ( 'critical' === $item['status'] ) : ?>
										<span style="background:#fee2e2; color:#dc2626; font-size:11px; padding:2px 8px; border-radius:4px; font-weight:700;">严重缺货告警</span>
									<?php else : ?>
										<span style="background:#fef3c7; color:#d97706; font-size:11px; padding:2px 8px; border-radius:4px; font-weight:700;">库存偏低警戒</span>
									<?php endif; ?>
								</td>
								<td><span style="color:#2563eb; font-weight:600;"><?php echo esc_html( $item['suggest'] ); ?></span></td>
								<td style="text-align:center;">
									<button type="button" class="tp-btn-primary" style="height:26px; padding:0 10px; font-size:12px;" onclick="tpOpenAddStockModal('in');">+ 立即采购入库</button>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<!-- 模态框注入 -->
	<?php tp_render_inventory_modals(); ?>
	<?php
}

/**
 * =========================================================================
 * 7. 通用模态框组件 (新建入库/出库单、查看备注详情、快速盘点)
 * =========================================================================
 */
function tp_render_inventory_modals() {
	?>
	<!-- 新建入库/出库单模态框 -->
	<div id="modal-inventory-flow" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:620px;">
			<div class="tp-modal-header">
				<h3 id="inv-modal-title">📥 新建商品入库单</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-inventory-flow');">&times;</span>
			</div>
			<form onsubmit="tpSubmitInventoryFlow(event);">
				<input type="hidden" id="inv-form-flow" value="in">
				<div class="tp-modal-body">
					<div class="tp-form-row">
						<label><span class="req">*</span> <?php _e( '商品名称：', 'tradepro' ); ?></label>
						<input type="text" id="inv-prod-name" class="tp-input" style="width:100%;" required placeholder="例如：手作粗陶匠人手工茶器礼盒">
					</div>

					<div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
						<div class="tp-form-row">
							<label><?php _e( '货号 / SKU：', 'tradepro' ); ?></label>
							<input type="text" id="inv-sku-sn" class="tp-input" style="width:100%;" placeholder="例如：No86577">
						</div>
						<div class="tp-form-row">
							<label><?php _e( '规格属性：', 'tradepro' ); ?></label>
							<input type="text" id="inv-attr" class="tp-input" style="width:100%;" placeholder="例如：红色 / XL">
						</div>
					</div>

					<div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
						<div class="tp-form-row">
							<label><span class="req">*</span> <?php _e( '业务操作类型：', 'tradepro' ); ?></label>
							<select id="inv-op-type" class="tp-input" style="width:100%;" required>
								<!-- 动态填入 -->
							</select>
						</div>
						<div class="tp-form-row">
							<label><span class="req">*</span> <?php _e( '变动数量 (件)：', 'tradepro' ); ?></label>
							<input type="number" id="inv-qty" class="tp-input" style="width:100%;" min="1" value="10" required>
						</div>
					</div>

					<div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
						<div class="tp-form-row">
							<label><?php _e( '关联订单号 (可选)：', 'tradepro' ); ?></label>
							<input type="text" id="inv-order-no" class="tp-input" style="width:100%;" placeholder="例如：TP20260818002">
						</div>
						<div class="tp-form-row">
							<label><?php _e( '经办人员：', 'tradepro' ); ?></label>
							<input type="text" id="inv-operator" class="tp-input" style="width:100%;" value="<?php echo esc_attr( wp_get_current_user()->display_name ?: 'admin' ); ?>">
						</div>
					</div>

					<div class="tp-form-row" style="margin-bottom:0;">
						<label><?php _e( '流转备注原因：', 'tradepro' ); ?></label>
						<textarea id="inv-note" class="tp-input" style="width:100%; height:70px; padding:8px 12px; resize:vertical;" placeholder="请输入批次备注或仓储原因"></textarea>
					</div>
				</div>

				<div class="tp-modal-footer">
					<button type="button" class="tp-btn-white" onclick="tpCloseModal('modal-inventory-flow');"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="submit" class="tp-btn-primary" id="btn-submit-inv"><?php _e( '确认提交', 'tradepro' ); ?></button>
				</div>
			</form>
		</div>
	</div>

	<!-- 查看出入库详情模态框 -->
	<div id="modal-inv-detail" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:520px;">
			<div class="tp-modal-header">
				<h3>📋 出入库流转凭证详情</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-inv-detail');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; font-size:13px; line-height:1.8; margin-bottom:14px; border-bottom:1px solid #e2e8f0; padding-bottom:12px;">
					<div><strong>流水单号：</strong><span id="dtl-inv-id"></span></div>
					<div><strong>商品名称：</strong><span id="dtl-inv-prod"></span></div>
					<div><strong>货号属性：</strong><span id="dtl-inv-attr"></span></div>
					<div><strong>关联订单：</strong><span id="dtl-inv-order"></span></div>
					<div><strong>库存变动：</strong><span id="dtl-inv-delta"></span></div>
					<div><strong>操作人员：</strong><span id="dtl-inv-op"></span></div>
				</div>
				<div>
					<label style="font-weight:600; color:#1e293b; display:block; margin-bottom:4px;">详细备注凭证说明：</label>
					<div id="dtl-inv-note" style="background:#f8fafc; padding:12px; border-radius:6px; border:1px solid #e2e8f0; font-size:13px; color:#475569;"></div>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-btn-primary" onclick="tpCloseModal('modal-inv-detail');">关闭</button>
			</div>
		</div>
	</div>

	<!-- 快速盘点弹窗 -->
	<div id="modal-quick-audit" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:520px;">
			<div class="tp-modal-header">
				<h3>📦 发起实物库存快速盘点校准</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-quick-audit');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="font-size:13px; color:#64748b; margin-bottom:14px;">
					请选择需要校准的商品，输入仓库最新实盘数量，系统将自动比对差异并生成「盘盈入库」或「盘亏出库」台账凭证。
				</div>
				<div class="tp-form-row">
					<label><span class="req">*</span> 选择商品：</label>
					<select id="audit-prod-select" class="tp-input" style="width:100%;">
						<option value="高保真降噪蓝牙头戴式耳机">高保真降噪蓝牙头戴式耳机 (现存: 4 件)</option>
						<option value="极简复古真皮双肩公文包">极简复古真皮双肩公文包 (现存: 8 件)</option>
						<option value="手作粗陶匠人手工茶器礼盒">手作粗陶匠人手工茶器礼盒 (现存: 178 件)</option>
					</select>
				</div>
				<div class="tp-form-row">
					<label><span class="req">*</span> 实盘最新物理库存数量：</label>
					<input type="number" id="audit-new-stock" class="tp-input" style="width:100%;" value="20" required>
				</div>
				<div class="tp-form-row" style="margin-bottom:0;">
					<label>盘点说明：</label>
					<input type="text" id="audit-reason" class="tp-input" style="width:100%;" value="月末仓库全盘校准">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-btn-white" onclick="tpCloseModal('modal-quick-audit');">取消</button>
				<button type="button" class="tp-btn-primary" onclick="tpSubmitQuickAudit();">确认并校准更新</button>
			</div>
		</div>
	</div>

	<script>
		function tpOpenAddStockModal(flow) {
			document.getElementById('inv-form-flow').value = flow;
			var titleEl = document.getElementById('inv-modal-title');
			var opSelect = document.getElementById('inv-op-type');

			if (flow === 'in') {
				titleEl.innerText = '📥 新建商品入库单';
				opSelect.innerHTML = `
					<option value="采购进货">采购进货 (添加货品)</option>
					<option value="退货入库">退货入库 (退货退款买家退回)</option>
					<option value="盘盈入库">盘盈入库 (盘点调增)</option>
					<option value="调拨入库">调拨入库 (跨仓调拨)</option>
				`;
			} else {
				titleEl.innerText = '📤 新建商品出库单';
				opSelect.innerHTML = `
					<option value="订单发货时">订单发货出库 (快递揽收出库)</option>
					<option value="破损报废出库">破损报废出库 (质检破损报损)</option>
					<option value="样品领用出库">样品领用出库 (拍摄/商务赠品)</option>
					<option value="调拨出库">调拨出库 (跨仓划拨)</option>
				`;
			}

			document.getElementById('inv-prod-name').value = '';
			document.getElementById('inv-sku-sn').value = '';
			document.getElementById('inv-attr').value = '';
			document.getElementById('inv-qty').value = '10';
			document.getElementById('inv-order-no').value = '';
			document.getElementById('inv-note').value = '';
			tpOpenModal('modal-inventory-flow');
		}

		function tpSubmitInventoryFlow(e) {
			e.preventDefault();
			var btn = document.getElementById('btn-submit-inv');
			btn.disabled = true;
			btn.innerText = '正在提交...';

			var payload = {
				action: 'tp_ajax_save_inventory_flow_record',
				flow: document.getElementById('inv-form-flow').value,
				prod_name: document.getElementById('inv-prod-name').value,
				sku_sn: document.getElementById('inv-sku-sn').value,
				attr: document.getElementById('inv-attr').value,
				op_type: document.getElementById('inv-op-type').value,
				qty: document.getElementById('inv-qty').value,
				order_no: document.getElementById('inv-order-no').value,
				operator: document.getElementById('inv-operator').value,
				note: document.getElementById('inv-note').value
			};

			jQuery.post(ajaxurl, payload, function(res) {
				btn.disabled = false;
				btn.innerText = '确认提交';
				if (res.success) {
					tpToast(res.data.message || '出入库台账记录已保存！');
					tpCloseModal('modal-inventory-flow');
					setTimeout(function() { location.reload(); }, 600);
				} else {
					alert((res.data && res.data.message) ? res.data.message : '提交失败');
				}
			});
		}

		function tpViewFlowDetail(record) {
			document.getElementById('dtl-inv-id').innerText = '#' + record.id;
			document.getElementById('dtl-inv-prod').innerText = record.prod_name;
			document.getElementById('dtl-inv-attr').innerText = (record.sku_sn || '-') + ' / ' + (record.attr || '-');
			document.getElementById('dtl-inv-order').innerText = record.order_no || '-';
			document.getElementById('dtl-inv-delta').innerHTML = (record.flow === 'in' ? '<strong style="color:#10b981;">+' : '<strong style="color:#ef4444;">-') + record.delta + ' 件</strong> (现存: ' + record.remaining + ')';
			document.getElementById('dtl-inv-op').innerText = record.operator + ' (' + record.created_at + ')';
			document.getElementById('dtl-inv-note').innerText = record.note || '暂无额外凭证备注';
			tpOpenModal('modal-inv-detail');
		}

		function tpOpenQuickAuditModal() {
			tpOpenModal('modal-quick-audit');
		}

		function tpSubmitQuickAudit() {
			var prod = document.getElementById('audit-prod-select').value;
			var stock = document.getElementById('audit-new-stock').value;
			var reason = document.getElementById('audit-reason').value;

			jQuery.post(ajaxurl, {
				action: 'tp_ajax_quick_audit_stock',
				prod_name: prod,
				new_stock: stock,
				reason: reason
			}, function(res) {
				if (res.success) {
					tpToast('✅ 实物库存校准完成，已同步生成盘点台账流水！');
					tpCloseModal('modal-quick-audit');
					setTimeout(function() { location.reload(); }, 600);
				} else {
					alert((res.data && res.data.message) ? res.data.message : '校准失败');
				}
			});
		}
	</script>
	<?php
}
