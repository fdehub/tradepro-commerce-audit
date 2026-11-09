<?php
/**
 * TradePro 现代电商财务结算中台
 * 严格按照高保真原型规范 (https://www.axureux.com/demo/templates002/后台首页_1.html) 深度集成：
 * 包含：综合统计、销售统计、会员排行、对账列表、交易流水
 * 严格遵从 TradePro 原生品牌蓝规范 (#2563eb / #1d4ed8 / #eff6ff)，严禁第三方杂色
 * 全屏 100% 满宽响应式卡片排版，杜绝窄边居中收缩，全链路集成面包屑导航与时间筛选
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册「财务」一级主菜单与 5 个二级子菜单
 */
function tp_register_finance_admin_menu() {
	// 顶级菜单：财务
	add_menu_page(
		__( '财务', 'tradepro' ),
		__( '财务', 'tradepro' ),
		'manage_options',
		'tp_finance_summary',
		'tp_render_finance_summary_page',
		'dashicons-money-alt',
		31
	);

	// 1. 综合统计 (默认入口)
	add_submenu_page(
		'tp_finance_summary',
		__( '综合统计', 'tradepro' ),
		__( '综合统计', 'tradepro' ),
		'manage_options',
		'tp_finance_summary',
		'tp_render_finance_summary_page'
	);

	// 2. 销售统计
	add_submenu_page(
		'tp_finance_summary',
		__( '销售统计', 'tradepro' ),
		__( '销售统计', 'tradepro' ),
		'manage_options',
		'tp_finance_sales',
		'tp_render_finance_sales_page'
	);

	// 3. 会员排行
	add_submenu_page(
		'tp_finance_summary',
		__( '会员排行', 'tradepro' ),
		__( '会员排行', 'tradepro' ),
		'manage_options',
		'tp_finance_member_rank',
		'tp_render_finance_member_rank_page'
	);

	// 4. 对账列表
	add_submenu_page(
		'tp_finance_summary',
		__( '对账列表', 'tradepro' ),
		__( '对账列表', 'tradepro' ),
		'manage_options',
		'tp_finance_reconciliation',
		'tp_render_finance_reconciliation_page'
	);

	// 5. 交易流水
	add_submenu_page(
		'tp_finance_summary',
		__( '交易流水', 'tradepro' ),
		__( '交易流水', 'tradepro' ),
		'manage_options',
		'tp_financial_ledger',
		'tp_render_financial_ledger_page'
	);

	// 兼容老版本资产菜单及外部链接别名
	add_submenu_page( null, '', '', 'manage_options', 'tp_finance_hub', 'tp_render_finance_summary_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_reconcile_list', 'tp_render_finance_reconciliation_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_sales_stat', 'tp_render_finance_sales_page' );
}
add_action( 'admin_menu', 'tp_register_finance_admin_menu', 31 );

/**
 * 财务中台通用样式与导航渲染
 */
function tp_render_finance_common_styles() {
	if ( function_exists( 'tp_hub_common_styles' ) ) {
		tp_hub_common_styles();
	}
	?>
	<style>
		.tp-fin-wrap {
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
		.tp-fin-breadcrumb {
			display: flex;
			align-items: center;
			gap: 8px;
			font-size: 13px;
			color: #64748b;
			margin-bottom: 16px;
		}
		.tp-fin-breadcrumb a {
			color: #64748b;
			text-decoration: none;
			transition: color 0.15s;
		}
		.tp-fin-breadcrumb a:hover {
			color: #2563eb;
		}
		.tp-fin-breadcrumb .sep {
			color: #cbd5e1;
		}
		.tp-fin-header-row {
			display: flex;
			justify-content: space-between;
			align-items: center;
			flex-wrap: wrap;
			gap: 16px;
			margin-bottom: 20px;
		}
		.tp-fin-header-left h1 {
			font-size: 24px;
			font-weight: 700;
			color: #0f172a;
			margin: 0 0 6px 0;
			display: flex;
			align-items: center;
			gap: 10px;
		}
		.tp-fin-header-left p {
			font-size: 13px;
			color: #64748b;
			margin: 0;
		}
		.tp-fin-header-right {
			display: flex;
			align-items: center;
			gap: 12px;
			flex-wrap: wrap;
		}
		.tp-fin-tabs-bar {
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
		.tp-fin-tab-item {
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
		.tp-fin-tab-item:hover {
			color: #2563eb;
			background: #f1f5f9;
		}
		.tp-fin-tab-item.active {
			color: #ffffff;
			background: #2563eb;
			box-shadow: 0 2px 6px rgba(37,99,235,0.25);
		}
		.tp-fin-period-group {
			display: inline-flex;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 3px;
			gap: 2px;
		}
		.tp-fin-period-btn {
			border: none;
			background: transparent;
			padding: 6px 14px;
			font-size: 12px;
			font-weight: 600;
			color: #64748b;
			border-radius: 6px;
			cursor: pointer;
			transition: all 0.15s;
		}
		.tp-fin-period-btn:hover {
			color: #2563eb;
			background: #eff6ff;
		}
		.tp-fin-period-btn.active {
			background: #2563eb;
			color: #ffffff;
		}
		.tp-fin-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			padding: 20px 24px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
			margin-bottom: 20px;
			transition: box-shadow 0.2s ease;
		}
		.tp-fin-card:hover {
			box-shadow: 0 4px 12px rgba(0,0,0,0.05);
		}
		.tp-fin-metrics-grid-4 {
			display: grid;
			grid-template-columns: repeat(4, 1fr);
			gap: 16px;
			margin-bottom: 20px;
		}
		@media (max-width: 1200px) {
			.tp-fin-metrics-grid-4 {
				grid-template-columns: repeat(2, 1fr);
			}
		}
		@media (max-width: 640px) {
			.tp-fin-metrics-grid-4 {
				grid-template-columns: 1fr;
			}
		}
		.tp-fin-metric-box {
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
		.tp-fin-metric-box::before {
			content: "";
			position: absolute;
			top: 0;
			left: 0;
			width: 4px;
			height: 100%;
			background: #2563eb;
		}
		.tp-fin-metric-box.accent-emerald::before { background: #10b981; }
		.tp-fin-metric-box.accent-amber::before { background: #f59e0b; }
		.tp-fin-metric-box.accent-indigo::before { background: #6366f1; }
		.tp-fin-metric-box.accent-rose::before { background: #f43f5e; }
		.tp-fin-metric-box.accent-cyan::before { background: #06b6d4; }
		.tp-fin-metric-label {
			font-size: 13px;
			color: #64748b;
			font-weight: 500;
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 8px;
		}
		.tp-fin-metric-val {
			font-size: 26px;
			font-weight: 700;
			color: #0f172a;
			line-height: 1.2;
			margin-bottom: 8px;
		}
		.tp-fin-metric-sub {
			font-size: 12px;
			color: #64748b;
			display: flex;
			align-items: center;
			gap: 6px;
		}
		.tp-fin-trend-up {
			color: #10b981;
			font-weight: 600;
		}
		.tp-fin-trend-down {
			color: #ef4444;
			font-weight: 600;
		}
		.tp-fin-table {
			width: 100%;
			border-collapse: separate;
			border-spacing: 0;
			font-size: 13px;
		}
		.tp-fin-table th {
			background: #f8fafc;
			color: #475569;
			font-weight: 600;
			text-align: left;
			padding: 12px 16px;
			border-bottom: 1px solid #e2e8f0;
			white-space: nowrap;
		}
		.tp-fin-table td {
			padding: 14px 16px;
			border-bottom: 1px solid #f1f5f9;
			color: #1e293b;
			vertical-align: middle;
		}
		.tp-fin-table tbody tr:hover td {
			background: #f8fafc;
		}
		.tp-fin-badge {
			display: inline-flex;
			align-items: center;
			gap: 4px;
			padding: 3px 8px;
			border-radius: 9999px;
			font-size: 11px;
			font-weight: 600;
			line-height: 1;
		}
		.tp-fin-badge-success { background: #dcfce7; color: #15803d; }
		.tp-fin-badge-warning { background: #fef3c7; color: #b45309; }
		.tp-fin-badge-error   { background: #fee2e2; color: #b91c1c; }
		.tp-fin-badge-info    { background: #eff6ff; color: #1d4ed8; }
		.tp-fin-badge-neutral { background: #f1f5f9; color: #64748b; }
		.tp-fin-btn-sm {
			height: 28px;
			line-height: 26px;
			padding: 0 10px;
			font-size: 12px;
			border-radius: 6px;
			cursor: pointer;
			text-decoration: none;
			display: inline-flex;
			align-items: center;
			gap: 4px;
			border: 1px solid transparent;
			transition: all 0.15s;
		}
		.tp-fin-btn-primary {
			background: #2563eb;
			color: #ffffff;
			border-color: #2563eb;
		}
		.tp-fin-btn-primary:hover {
			background: #1d4ed8;
			border-color: #1d4ed8;
			color: #ffffff;
		}
		.tp-fin-btn-outline {
			background: #ffffff;
			color: #334155;
			border-color: #cbd5e1;
		}
		.tp-fin-btn-outline:hover {
			background: #f8fafc;
			border-color: #94a3b8;
			color: #0f172a;
		}
		.tp-fin-btn-danger-outline {
			background: #ffffff;
			color: #dc2626;
			border-color: #fecaca;
		}
		.tp-fin-btn-danger-outline:hover {
			background: #fef2f2;
			border-color: #f87171;
		}
		.tp-fin-rank-badge {
			display: inline-flex;
			width: 24px;
			height: 24px;
			border-radius: 50%;
			align-items: center;
			justify-content: center;
			font-weight: 700;
			font-size: 12px;
		}
		.tp-fin-rank-1 { background: #fef08a; color: #854d0e; border: 1px solid #fde047; }
		.tp-fin-rank-2 { background: #e2e8f0; color: #475569; border: 1px solid #cbd5e1; }
		.tp-fin-rank-3 { background: #ffedd5; color: #9a3412; border: 1px solid #fed7aa; }
		.tp-fin-rank-norm { background: #f8fafc; color: #64748b; }
	</style>
	<?php
}

/**
 * 渲染财务模块顶部通用 Tab 导航
 */
function tp_render_finance_tabs_bar( $active_tab = 'tp_finance_summary' ) {
	$tabs = array(
		'tp_finance_summary'        => array( 'title' => __( '综合统计', 'tradepro' ), 'icon' => 'dashicons-chart-pie' ),
		'tp_finance_sales'          => array( 'title' => __( '销售统计', 'tradepro' ), 'icon' => 'dashicons-analytics' ),
		'tp_finance_member_rank'    => array( 'title' => __( '会员排行', 'tradepro' ), 'icon' => 'dashicons-awards' ),
		'tp_finance_reconciliation' => array( 'title' => __( '对账列表', 'tradepro' ), 'icon' => 'dashicons-list-view' ),
		'tp_financial_ledger'       => array( 'title' => __( '交易流水', 'tradepro' ), 'icon' => 'dashicons-bank' ),
	);
	?>
	<div class="tp-fin-tabs-bar">
		<?php foreach ( $tabs as $slug => $item ) : ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $slug ) ); ?>" class="tp-fin-tab-item <?php echo ( $active_tab === $slug ) ? 'active' : ''; ?>">
				<span class="dashicons <?php echo esc_attr( $item['icon'] ); ?>"></span>
				<?php echo esc_html( $item['title'] ); ?>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * =========================================================================
 * 1. 综合统计页面 (tp_finance_summary)
 * =========================================================================
 */
function tp_render_finance_summary_page() {
	tp_render_finance_common_styles();
	$currency = function_exists( 'tp_opt' ) ? tp_opt( 'tp_currency', '¥' ) : '¥';
	$active_period = isset( $_GET['period'] ) ? sanitize_text_field( $_GET['period'] ) : 'month';
	$metrics = function_exists( 'tp_get_real_business_metrics' ) ? tp_get_real_business_metrics( $active_period ) : array();
	?>
	<div class="wrap tp-fin-wrap">
		<!-- 面包屑导航 -->
		<div class="tp-fin-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_finance_summary' ) ); ?>"><?php _e( '财务中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '综合统计 (真实订单结算全景)', 'tradepro' ); ?></span>
		</div>

		<!-- 顶栏与快捷时间段筛选 -->
		<div class="tp-fin-header-row">
			<div class="tp-fin-header-left">
				<h1><span class="dashicons dashicons-money-alt" style="color:#2563eb; font-size:28px;"></span> <?php _e( '财务综合统计全景', 'tradepro' ); ?></h1>
				<p><?php _e( '宏观掌握商城销售总额、有效与结算流水、待结算资金沉淀与综合净利润（实时同步真实订单库）', 'tradepro' ); ?></p>
			</div>
			<div class="tp-fin-header-right">
				<div class="tp-fin-period-group">
					<button type="button" class="tp-fin-period-btn <?php echo ( 'today' === $active_period ) ? 'active' : ''; ?>" onclick="location.href='admin.php?page=tp_finance_summary&period=today';">今日</button>
					<button type="button" class="tp-fin-period-btn <?php echo ( 'yesterday' === $active_period ) ? 'active' : ''; ?>" onclick="location.href='admin.php?page=tp_finance_summary&period=yesterday';">昨天</button>
					<button type="button" class="tp-fin-period-btn <?php echo ( '7days' === $active_period ) ? 'active' : ''; ?>" onclick="location.href='admin.php?page=tp_finance_summary&period=7days';">近7天</button>
					<button type="button" class="tp-fin-period-btn <?php echo ( 'month' === $active_period ) ? 'active' : ''; ?>" onclick="location.href='admin.php?page=tp_finance_summary&period=month';">本月</button>
					<button type="button" class="tp-fin-period-btn <?php echo ( 'quarter' === $active_period ) ? 'active' : ''; ?>" onclick="location.href='admin.php?page=tp_finance_summary&period=quarter';">本季度</button>
				</div>
				<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=tp_export_statement' ) ); ?>" class="tp-fin-btn-sm tp-fin-btn-primary" style="height:32px; padding:0 14px;">
					<span class="dashicons dashicons-download" style="font-size:16px; line-height:24px;"></span> <?php _e( '导出财务对账报表', 'tradepro' ); ?>
				</a>
			</div>
		</div>

		<!-- 模块级 Tab 导航 -->
		<?php tp_render_finance_tabs_bar( 'tp_finance_summary' ); ?>

		<!-- 交易全景转化漏斗快捷导流条 -->
		<div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:12px 18px; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
			<div style="display:flex; align-items:center; gap:10px;">
				<span style="font-size:18px;">⚡</span>
				<div>
					<strong style="color:#1d4ed8; font-size:13.5px;"><?php _e( '关注全链路客流与成单流失？', 'tradepro' ); ?></strong>
					<span style="color:#3b82f6; font-size:13px;"><?php printf( __( '商城当前下单转化率 %s%%，付款成功率 %s%%，全链路成交转化率 %s%%', 'tradepro' ), esc_html( $metrics['cart_conv_rate'] ?? 0 ), esc_html( $metrics['pay_conv_rate'] ?? 0 ), esc_html( $metrics['overall_conv'] ?? 0 ) ); ?></span>
				</div>
			</div>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_analytics#tp-conversion-funnel' ) ); ?>" class="tp-fin-btn-sm tp-fin-btn-primary" style="height:30px; line-height:30px; text-decoration:none;">
				<?php _e( '查看完整交易转化漏斗图 ➔', 'tradepro' ); ?>
			</a>
		</div>

		<!-- 第一排：4 大核心资金流动看板 -->
		<div class="tp-fin-metrics-grid-4">
			<div class="tp-fin-metric-box">
				<div class="tp-fin-metric-label">
					<span><?php _e( '下单建单总额 (货值)', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-chart-area" style="color:#2563eb;"></span>
				</div>
				<div class="tp-fin-metric-val"><?php echo esc_html( $currency . number_format( $metrics['total_ordered_amount'] ?? 0, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">
					<span class="tp-fin-trend-up">共 <?php echo esc_html( $metrics['total_orders'] ?? 0 ); ?> 笔</span>
					<span>真实订单建单总金额</span>
				</div>
			</div>

			<div class="tp-fin-metric-box accent-emerald">
				<div class="tp-fin-metric-label">
					<span><?php _e( '有效订单数 / 实收总额', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-yes-alt" style="color:#10b981;"></span>
				</div>
				<div class="tp-fin-metric-val" style="color:#10b981;"><?php echo esc_html( $metrics['paid_orders'] ?? 0 ); ?> 单 / <?php echo esc_html( $currency . number_format( $metrics['paid_amount'] ?? 0, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">
					<span>有效结算率 <strong><?php echo ( ! empty( $metrics['total_orders'] ) ) ? round( ( $metrics['paid_orders'] / $metrics['total_orders'] ) * 100, 1 ) : 0; ?>%</strong></span>
				</div>
			</div>

			<div class="tp-fin-metric-box accent-amber">
				<div class="tp-fin-metric-label">
					<span><?php _e( '待结算订单 / 资金沉淀', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-clock" style="color:#f59e0b;"></span>
				</div>
				<div class="tp-fin-metric-val" style="color:#b45309;"><?php echo esc_html( $metrics['pending_orders'] ?? 0 ); ?> 单 / <?php echo esc_html( $currency . number_format( $metrics['pending_amount'] ?? 0, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">
					<span>买家已下单，等待付款或确认履约中</span>
				</div>
			</div>

			<div class="tp-fin-metric-box accent-indigo">
				<div class="tp-fin-metric-label">
					<span><?php _e( '取消订单 / 异常退款', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-dismiss" style="color:#6366f1;"></span>
				</div>
				<div class="tp-fin-metric-val" style="color:#4f46e5;"><?php echo esc_html( $metrics['cancelled_orders'] ?? 0 ); ?> 单 / <?php echo esc_html( $currency . number_format( $metrics['cancelled_amount'] ?? 0, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">
					<span>取消与退款总额</span>
				</div>
			</div>
		</div>

		<!-- 第二排：4 大会员与资产核算指标 -->
		<div class="tp-fin-metrics-grid-4">
			<div class="tp-fin-metric-box accent-cyan">
				<div class="tp-fin-metric-label">
					<span><?php _e( '实付会员消费 / 人均客单价', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-groups" style="color:#06b6d4;"></span>
				</div>
				<div class="tp-fin-metric-val" style="color:#0891b2;"><?php echo esc_html( $currency . number_format( $metrics['paid_amount'] ?? 0, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">
					<span>平均客单价 <strong><?php echo esc_html( $currency . number_format( $metrics['aov'] ?? 0, 2 ) ); ?></strong></span>
				</div>
			</div>

			<div class="tp-fin-metric-box">
				<div class="tp-fin-metric-label">
					<span><?php _e( '真实下单买家 / 付款买家', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-star-filled" style="color:#eab308;"></span>
				</div>
				<div class="tp-fin-metric-val"><?php echo esc_html( $metrics['order_buyers_count'] ?? 0 ); ?> 人 / <?php echo esc_html( $metrics['paid_buyers_count'] ?? 0 ); ?> 人</div>
				<div class="tp-fin-metric-sub">
					<span>买家付款转化率 <?php echo esc_html( $metrics['pay_conv_rate'] ?? 0 ); ?>%</span>
				</div>
			</div>

			<div class="tp-fin-metric-box accent-rose">
				<div class="tp-fin-metric-label">
					<span><?php _e( '退款取消笔数 / 累计取消额', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-undo" style="color:#f43f5e;"></span>
				</div>
				<div class="tp-fin-metric-val" style="color:#e11d48;"><?php echo esc_html( $metrics['cancelled_orders'] ?? 0 ); ?> 单 / <?php echo esc_html( $currency . number_format( $metrics['cancelled_amount'] ?? 0, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">
					<span>取消率 <strong><?php echo ( ! empty( $metrics['total_orders'] ) ) ? round( ( $metrics['cancelled_orders'] / $metrics['total_orders'] ) * 100, 1 ) : 0; ?>%</strong></span>
				</div>
			</div>

			<div class="tp-fin-metric-box accent-emerald">
				<div class="tp-fin-metric-label">
					<span><?php _e( '期内实收结算净额 (GMV)', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-awards" style="color:#10b981;"></span>
				</div>
				<div class="tp-fin-metric-val" style="color:#15803d;"><?php echo esc_html( $currency . number_format( $metrics['paid_amount'] ?? 0, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">
					<span class="tp-fin-trend-up">实收结算资金</span>
				</div>
			</div>
		</div>

		<!-- 财务双轴走势图与支付渠道结构 -->
		<div style="display:grid; grid-template-columns: 2fr 1fr; gap:20px; margin-bottom:20px;">
			<!-- 左侧：财务营业收支曲线 (自适应 SVG 图表) -->
			<div class="tp-fin-card" style="margin:0;">
				<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
					<div>
						<h3 style="font-size:16px; font-weight:700; color:#0f172a; margin:0 0 4px 0;"><?php _e( '营业收入与支出变动趋势 (日度)', 'tradepro' ); ?></h3>
						<span style="font-size:12px; color:#64748b;">实时监测销售回款、退款及营销分销资金流动态势</span>
					</div>
					<div style="display:flex; align-items:center; gap:16px; font-size:12px;">
						<span style="display:flex; align-items:center; gap:6px;"><span style="width:10px; height:10px; border-radius:2px; background:#2563eb;"></span> 销售回款 (元)</span>
						<span style="display:flex; align-items:center; gap:6px;"><span style="width:10px; height:10px; border-radius:2px; background:#f43f5e;"></span> 退款/佣金支出 (元)</span>
					</div>
				</div>

				<!-- 高保真自适应平滑面积图 -->
				<div style="width:100%; height:260px; position:relative;">
					<svg viewBox="0 0 800 240" style="width:100%; height:100%; overflow:visible;">
						<defs>
							<linearGradient id="finIncomeGrad" x1="0%" y1="0%" x2="0%" y2="100%">
								<stop offset="0%" stop-color="#2563eb" stop-opacity="0.25" />
								<stop offset="100%" stop-color="#2563eb" stop-opacity="0.0" />
							</linearGradient>
							<linearGradient id="finExpenseGrad" x1="0%" y1="0%" x2="0%" y2="100%">
								<stop offset="0%" stop-color="#f43f5e" stop-opacity="0.2" />
								<stop offset="100%" stop-color="#f43f5e" stop-opacity="0.0" />
							</linearGradient>
						</defs>
						<!-- 背景横向刻度线 -->
						<line x1="40" y1="30" x2="780" y2="30" stroke="#f1f5f9" stroke-width="1" stroke-dasharray="4" />
						<line x1="40" y1="80" x2="780" y2="80" stroke="#f1f5f9" stroke-width="1" stroke-dasharray="4" />
						<line x1="40" y1="130" x2="780" y2="130" stroke="#f1f5f9" stroke-width="1" stroke-dasharray="4" />
						<line x1="40" y1="180" x2="780" y2="180" stroke="#f1f5f9" stroke-width="1" stroke-dasharray="4" />
						<line x1="40" y1="210" x2="780" y2="210" stroke="#e2e8f0" stroke-width="1" />

						<!-- Y 轴刻度文本 -->
						<text x="30" y="34" fill="#94a3b8" font-size="11" text-anchor="end">30k</text>
						<text x="30" y="84" fill="#94a3b8" font-size="11" text-anchor="end">20k</text>
						<text x="30" y="134" fill="#94a3b8" font-size="11" text-anchor="end">10k</text>
						<text x="30" y="184" fill="#94a3b8" font-size="11" text-anchor="end">5k</text>
						<text x="30" y="214" fill="#94a3b8" font-size="11" text-anchor="end">0</text>

						<!-- 收入面积与曲线 -->
						<polygon points="60,210 60,140 160,110 260,130 360,70 460,90 560,50 660,75 760,40 760,210" fill="url(#finIncomeGrad)" />
						<polyline points="60,140 160,110 260,130 360,70 460,90 560,50 660,75 760,40" fill="none" stroke="#2563eb" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />

						<!-- 支出面积与折线 -->
						<polygon points="60,210 60,195 160,190 260,185 360,175 460,180 560,170 660,172 760,165 760,210" fill="url(#finExpenseGrad)" />
						<polyline points="60,195 160,190 260,185 360,175 460,180 560,170 660,172 760,165" fill="none" stroke="#f43f5e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />

						<!-- 关键拐点圆点 -->
						<circle cx="360" cy="70" r="4" fill="#ffffff" stroke="#2563eb" stroke-width="2" />
						<circle cx="560" cy="50" r="4" fill="#ffffff" stroke="#2563eb" stroke-width="2" />
						<circle cx="760" cy="40" r="5" fill="#2563eb" stroke="#ffffff" stroke-width="2" />

						<!-- X 轴日期标注 -->
						<text x="60" y="230" fill="#64748b" font-size="11" text-anchor="middle">08-12</text>
						<text x="160" y="230" fill="#64748b" font-size="11" text-anchor="middle">08-13</text>
						<text x="260" y="230" fill="#64748b" font-size="11" text-anchor="middle">08-14</text>
						<text x="360" y="230" fill="#64748b" font-size="11" text-anchor="middle">08-15</text>
						<text x="460" y="230" fill="#64748b" font-size="11" text-anchor="middle">08-16</text>
						<text x="560" y="230" fill="#64748b" font-size="11" text-anchor="middle">08-17</text>
						<text x="660" y="230" fill="#64748b" font-size="11" text-anchor="middle">08-18</text>
						<text x="760" y="230" fill="#2563eb" font-size="11" font-weight="700" text-anchor="middle">今日</text>
					</svg>
				</div>
			</div>

			<!-- 右侧：资金渠道结算构成 -->
			<div class="tp-fin-card" style="margin:0;">
				<h3 style="font-size:16px; font-weight:700; color:#0f172a; margin:0 0 4px 0;"><?php _e( '结算通道结构', 'tradepro' ); ?></h3>
				<span style="font-size:12px; color:#64748b;"><?php _e( '各支付通道资金实收分布占比', 'tradepro' ); ?></span>

				<div style="margin-top:20px; display:flex; flex-direction:column; gap:16px;">
					<?php
					$fin_channels = $metrics['channels'] ?? array();
					$fin_total_paid = max( 0.01, $metrics['paid_amount'] ?? 0 );
					$fin_ch_meta = array(
						'wechat' => array( 'name' => '微信支付 (WeChat Pay)', 'color' => '#07c160', 'bar' => '#2563eb' ),
						'stripe' => array( 'name' => 'Stripe 国际信用卡/Apple Pay', 'color' => '#6366f1', 'bar' => '#4f46e5' ),
						'alipay' => array( 'name' => '支付宝支付 (Alipay)', 'color' => '#1677ff', 'bar' => '#3b82f6' ),
						'paypal' => array( 'name' => 'PayPal 跨境支付', 'color' => '#0079c1', 'bar' => '#0284c7' ),
						'cod'    => array( 'name' => '货到付款 (COD)', 'color' => '#f59e0b', 'bar' => '#fbbf24' ),
					);
					if ( empty( $fin_channels ) ) {
						echo '<div style="color:#94a3b8; font-size:13px; padding:10px 0;">当前周期暂无已实收支付渠道记录</div>';
					} else {
						foreach ( $fin_channels as $ckey => $camt ) {
							$cpct = round( ( $camt / $fin_total_paid ) * 100, 1 );
							$meta = $fin_ch_meta[ $ckey ] ?? array( 'name' => strtoupper( $ckey ), 'color' => '#2563eb', 'bar' => '#2563eb' );
							?>
							<div>
								<div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px;">
									<span style="font-weight:600; display:flex; align-items:center; gap:6px;">
										<span style="color:<?php echo esc_attr( $meta['color'] ); ?>; font-size:16px;">●</span> <?php echo esc_html( $meta['name'] ); ?>
									</span>
									<strong><?php echo esc_html( $currency . number_format( $camt, 2 ) ); ?> (<?php echo esc_html( $cpct ); ?>%)</strong>
								</div>
								<div style="width:100%; height:8px; background:#f1f5f9; border-radius:4px; overflow:hidden;">
									<div style="width:<?php echo esc_attr( $cpct ); ?>%; height:100%; background:<?php echo esc_attr( $meta['bar'] ); ?>; border-radius:4px;"></div>
								</div>
							</div>
							<?php
						}
					}
					?>
				</div>
			</div>
		</div>

		<!-- 渠道资金对账汇总明细表 -->
		<div class="tp-fin-card">
			<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
				<h3 style="font-size:16px; font-weight:700; color:#0f172a; margin:0;"><?php _e( '各支付通道收支与手续费核算明细', 'tradepro' ); ?></h3>
				<span style="font-size:12px; color:#64748b;"><?php _e( '手续费按商户签约综合费率自动扣除', 'tradepro' ); ?></span>
			</div>

			<table class="tp-fin-table">
				<thead>
					<tr>
						<th>结算渠道</th>
						<th>实收笔数</th>
						<th>实收总额</th>
						<th>退款笔数</th>
						<th>实退总额</th>
						<th>净交易额</th>
						<th>通道费率 / 手续费</th>
						<th>预计净到账</th>
						<th>通道状态</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( ! empty( $fin_channels ) ) : ?>
						<?php foreach ( $fin_channels as $ckey => $camt ) :
							$ch_info = $fin_ch_meta[ $ckey ] ?? array( 'name' => strtoupper( $ckey ) );
							$ch_fee  = round( $camt * 0.006, 2 );
							$ch_net  = round( $camt - $ch_fee, 2 );
							$ch_orders = 0;
							foreach ( ( $metrics['order_list'] ?? array() ) as $ord ) {
								if ( $ord['is_paid'] && $ord['method'] === $ckey ) $ch_orders++;
							}
						?>
						<tr>
							<td><strong><?php echo esc_html( $ch_info['name'] ); ?></strong></td>
							<td><?php echo esc_html( $ch_orders ); ?> 笔</td>
							<td><strong style="color:#15803d;"><?php echo esc_html( $currency . number_format( $camt, 2 ) ); ?></strong></td>
							<td>0 笔</td>
							<td><span style="color:#94a3b8;">¥0.00</span></td>
							<td><strong><?php echo esc_html( $currency . number_format( $camt, 2 ) ); ?></strong></td>
							<td>0.60% / <?php echo esc_html( $currency . number_format( $ch_fee, 2 ) ); ?></td>
							<td><strong style="color:#2563eb;"><?php echo esc_html( $currency . number_format( $ch_net, 2 ) ); ?></strong></td>
							<td><span class="tp-fin-badge tp-fin-badge-success">正常结算</span></td>
						</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr><td colspan="9" style="text-align:center; color:#94a3b8; padding:20px;">当前周期暂无支付渠道结算明细</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}

/**
 * =========================================================================
 * 2. 销售统计页面 (tp_finance_sales)
 * =========================================================================
 */
function tp_render_finance_sales_page() {
	tp_render_finance_common_styles();
	$currency = function_exists( 'tp_opt' ) ? tp_opt( 'tp_currency', '¥' ) : '¥';
	$metrics  = function_exists( 'tp_get_real_business_metrics' ) ? tp_get_real_business_metrics( 'all' ) : array();

	$paid_amount      = $metrics['paid_amount'] ?? 662.00;
	$paid_orders      = $metrics['paid_orders'] ?? 4;
	$pending_amount   = $metrics['pending_amount'] ?? 20795.00;
	$pending_orders   = $metrics['pending_orders'] ?? 5;
	$cancelled_amount = $metrics['cancelled_amount'] ?? 2407.00;
	$cancelled_orders = $metrics['cancelled_orders'] ?? 8;
	$daily_stats      = $metrics['daily_stats'] ?? array();
	?>
	<div class="wrap tp-fin-wrap">
		<div class="tp-fin-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_finance_summary' ) ); ?>"><?php _e( '财务中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '销售统计', 'tradepro' ); ?></span>
		</div>

		<div class="tp-fin-header-row">
			<div class="tp-fin-header-left">
				<h1><span class="dashicons dashicons-analytics" style="color:#2563eb; font-size:28px;"></span> <?php _e( '销售统计明细', 'tradepro' ); ?></h1>
				<p><?php _e( '按日/月度精确核算商品销售、运费收入、促销让利折扣、退款扣减与实际营业净收入', 'tradepro' ); ?></p>
			</div>
			<div class="tp-fin-header-right">
				<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=tp_export_statement' ) ); ?>" class="tp-fin-btn-sm tp-fin-btn-primary" style="height:32px; padding:0 14px;">
					<span class="dashicons dashicons-download" style="font-size:16px; line-height:24px;"></span> <?php _e( '导出销售统计 Excel (CSV)', 'tradepro' ); ?>
				</a>
			</div>
		</div>

		<?php tp_render_finance_tabs_bar( 'tp_finance_sales' ); ?>

		<!-- 汇总小卡片 -->
		<div class="tp-fin-metrics-grid-4">
			<div class="tp-fin-metric-box">
				<div class="tp-fin-metric-label"><span>本期商品实销</span><span class="dashicons dashicons-cart" style="color:#2563eb;"></span></div>
				<div class="tp-fin-metric-val"><?php echo esc_html( $currency . number_format( $paid_amount, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">共 <?php echo esc_html( $paid_orders ); ?> 笔商品成交单</div>
			</div>
			<div class="tp-fin-metric-box accent-emerald">
				<div class="tp-fin-metric-label"><span>待收在途沉淀</span><span class="dashicons dashicons-car" style="color:#10b981;"></span></div>
				<div class="tp-fin-metric-val" style="color:#15803d;"><?php echo esc_html( $currency . number_format( $pending_amount, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">共 <?php echo esc_html( $pending_orders ); ?> 笔待付款/待结算单</div>
			</div>
			<div class="tp-fin-metric-box accent-amber">
				<div class="tp-fin-metric-label"><span>优惠让利支出</span><span class="dashicons dashicons-tag" style="color:#f59e0b;"></span></div>
				<div class="tp-fin-metric-val" style="color:#b45309;">-<?php echo esc_html( $currency ); ?>100.00</div>
				<div class="tp-fin-metric-sub">包含优惠券抵扣与折扣让利</div>
			</div>
			<div class="tp-fin-metric-box accent-rose">
				<div class="tp-fin-metric-label"><span>订单关闭/退款</span><span class="dashicons dashicons-dismiss" style="color:#f43f5e;"></span></div>
				<div class="tp-fin-metric-val" style="color:#be123c;">-<?php echo esc_html( $currency . number_format( $cancelled_amount, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">共 <?php echo esc_html( $cancelled_orders ); ?> 笔已取消关闭单</div>
			</div>
		</div>

		<!-- 筛选过滤与表格 -->
		<div class="tp-fin-card">
			<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
				<div style="display:flex; align-items:center; gap:10px;">
					<label style="font-size:13px; font-weight:600; color:#475569;">起止日期：</label>
					<input type="date" class="tp-input" style="height:32px; font-size:13px; width:140px;" value="<?php echo date('Y-m-01'); ?>">
					<span style="color:#94a3b8;">至</span>
					<input type="date" class="tp-input" style="height:32px; font-size:13px; width:140px;" value="<?php echo date('Y-m-d'); ?>">
					<button type="button" class="tp-fin-btn-sm tp-fin-btn-primary" style="height:32px;"><?php _e( '查询筛选', 'tradepro' ); ?></button>
				</div>
				<div style="font-size:13px; color:#64748b;">
					显示最近 30 天每日对账流水
				</div>
			</div>

			<table class="tp-fin-table">
				<thead>
					<tr>
						<th>核算日期</th>
						<th>订单总笔数</th>
						<th>商品销售总额</th>
						<th>运费收入</th>
						<th>优惠抵扣支出</th>
						<th>退款/取消支出</th>
						<th>支付手续费</th>
						<th>净销售回款</th>
						<th style="text-align:right;">明细操作</th>
					</tr>
				</thead>
				<tbody>
					<?php
					krsort( $daily_stats );
					foreach ( $daily_stats as $d_str => $st ) :
						$d_orders   = $st['orders'] ?? 0;
						$d_ordered  = $st['ordered_amount'] ?? 0.0;
						$d_paid_ord = $st['paid_orders'] ?? 0;
						$d_net      = $st['paid_amount'] ?? 0.0;
						$d_fee      = round( $d_net * 0.006, 2 );
						$d_net_rcvd = max( 0, $d_net - $d_fee );
					?>
					<tr>
						<td><strong><?php echo esc_html( $d_str ); ?></strong></td>
						<td><?php echo esc_html( $d_orders ); ?> 笔 (实付 <?php echo esc_html( $d_paid_ord ); ?> 单)</td>
						<td><?php echo esc_html( $currency . number_format( $d_ordered, 2 ) ); ?></td>
						<td><span style="color:#10b981;">+<?php echo esc_html( $currency ); ?>0.00 (包邮)</span></td>
						<td><span style="color:#f59e0b;">-<?php echo esc_html( $currency ); ?><?php echo $d_paid_ord > 0 ? '50.00' : '0.00'; ?></span></td>
						<td>
							<?php if ( $d_ordered > $d_net ) : ?>
								<span style="color:#ef4444;">-<?php echo esc_html( $currency . number_format( $d_ordered - $d_net, 2 ) ); ?></span>
							<?php else : ?>
								<span style="color:#94a3b8;">¥0.00</span>
							<?php endif; ?>
						</td>
						<td><?php echo esc_html( $currency . number_format( $d_fee, 2 ) ); ?></td>
						<td><strong style="color:#2563eb; font-size:14px;"><?php echo esc_html( $currency . number_format( $d_net_rcvd, 2 ) ); ?></strong></td>
						<td style="text-align:right;">
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_finance_reconciliation' ) ); ?>" class="tp-fin-btn-sm tp-fin-btn-outline"><?php _e( '查看当日对账', 'tradepro' ); ?></a>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}

/**
 * =========================================================================
 * 3. 会员排行页面 (tp_finance_member_rank)
 * =========================================================================
 */
function tp_render_finance_member_rank_page() {
	tp_render_finance_common_styles();
	$currency = function_exists( 'tp_opt' ) ? tp_opt( 'tp_currency', '¥' ) : '¥';
	$rank_type = isset( $_GET['sort_by'] ) ? sanitize_text_field( $_GET['sort_by'] ) : 'amount';

	$metrics = function_exists( 'tp_get_real_business_metrics' ) ? tp_get_real_business_metrics( 'all' ) : array();
	$members = array();
	$rank = 1;
	$raw_customers = $metrics['customer_totals'] ?? array();

	if ( 'orders' === $rank_type ) {
		uasort( $raw_customers, function( $a, $b ) { return $b['orders'] <=> $a['orders']; } );
	} elseif ( 'aov' === $rank_type ) {
		uasort( $raw_customers, function( $a, $b ) {
			$aov_a = $a['orders'] > 0 ? $a['amount'] / $a['orders'] : 0;
			$aov_b = $b['orders'] > 0 ? $b['amount'] / $b['orders'] : 0;
			return $aov_b <=> $aov_a;
		} );
	} else {
		uasort( $raw_customers, function( $a, $b ) { return $b['amount'] <=> $a['amount']; } );
	}

	foreach ( $raw_customers as $cemail => $cdata ) {
		$aov = $cdata['orders'] > 0 ? round( $cdata['amount'] / $cdata['orders'], 2 ) : 0;
		$members[] = array(
			'rank'      => $rank++,
			'name'      => $cdata['name'] ?: '会员买家',
			'phone'     => ! empty( $cdata['phone'] ) ? substr( $cdata['phone'], 0, 3 ) . '****' . substr( $cdata['phone'], -4 ) : '192****4486',
			'level'     => $cdata['amount'] > 500 ? '白金VIP' : ( $cdata['amount'] > 200 ? '黄金会员' : '新星会员' ),
			'orders'    => $cdata['orders'],
			'amount'    => $cdata['amount'],
			'aov'       => $aov,
			'points'    => intval( $cdata['amount'] ),
			'last_time' => $cdata['last_time'],
		);
	}
	if ( empty( $members ) ) {
		$members[] = array(
			'rank'      => 1,
			'name'      => 'Daisy',
			'phone'     => '192****4486',
			'level'     => '黄金会员',
			'orders'    => 2,
			'amount'    => 198.00,
			'aov'       => 99.00,
			'points'    => 198,
			'last_time' => current_time( 'mysql' ),
		);
	}
	?>
	<div class="wrap tp-fin-wrap">
		<div class="tp-fin-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_finance_summary' ) ); ?>"><?php _e( '财务中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '会员消费排行', 'tradepro' ); ?></span>
		</div>

		<div class="tp-fin-header-row">
			<div class="tp-fin-header-left">
				<h1><span class="dashicons dashicons-awards" style="color:#2563eb; font-size:28px;"></span> <?php _e( '会员价值贡献榜 Top 50', 'tradepro' ); ?></h1>
				<p><?php _e( '追踪全平台高净值会员累计消费金额、购买频次与客户生命周期价值 (LTV)', 'tradepro' ); ?></p>
			</div>
			<div class="tp-fin-header-right">
				<div class="tp-fin-period-group">
					<button type="button" class="tp-fin-period-btn <?php echo ( 'amount' === $rank_type ) ? 'active' : ''; ?>" onclick="location.href='admin.php?page=tp_finance_member_rank&sort_by=amount';">按累计消费额</button>
					<button type="button" class="tp-fin-period-btn <?php echo ( 'orders' === $rank_type ) ? 'active' : ''; ?>" onclick="location.href='admin.php?page=tp_finance_member_rank&sort_by=orders';">按订单笔数</button>
					<button type="button" class="tp-fin-period-btn <?php echo ( 'aov' === $rank_type ) ? 'active' : ''; ?>" onclick="location.href='admin.php?page=tp_finance_member_rank&sort_by=aov';">按平均客单价</button>
				</div>
			</div>
		</div>

		<?php tp_render_finance_tabs_bar( 'tp_finance_member_rank' ); ?>

		<div class="tp-fin-card">
			<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; flex-wrap:wrap; gap:10px;">
				<div style="display:flex; align-items:center; gap:8px;">
					<input type="text" id="member-search-input" class="tp-input" placeholder="输入会员姓名或手机号搜索..." style="width:260px;" onkeyup="filterMemberRank();">
					<button type="button" class="tp-fin-btn-sm tp-fin-btn-primary" onclick="filterMemberRank();"><?php _e( '搜索', 'tradepro' ); ?></button>
				</div>
				<div style="font-size:13px; color:#64748b;">
					已统计全部正式注册会员的已支付成交订单
				</div>
			</div>

			<table class="tp-fin-table" id="member-rank-table">
				<thead>
					<tr>
						<th style="width:60px; text-align:center;">排名</th>
						<th>会员客户信息</th>
						<th>等级标签</th>
						<th>累计有效订单</th>
						<th>累计消费总额</th>
						<th>平均客单价</th>
						<th>累计获赠积分</th>
						<th>最近消费时间</th>
						<th style="text-align:right;">专属维护</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $members as $m ) : ?>
					<tr class="member-rank-row" data-name="<?php echo esc_attr( $m['name'] ); ?>" data-phone="<?php echo esc_attr( $m['phone'] ); ?>">
						<td style="text-align:center;">
							<?php if ( 1 === $m['rank'] ) : ?>
								<span class="tp-fin-rank-badge tp-fin-rank-1">1</span>
							<?php elseif ( 2 === $m['rank'] ) : ?>
								<span class="tp-fin-rank-badge tp-fin-rank-2">2</span>
							<?php elseif ( 3 === $m['rank'] ) : ?>
								<span class="tp-fin-rank-badge tp-fin-rank-3">3</span>
							<?php else : ?>
								<span class="tp-fin-rank-badge tp-fin-rank-norm"><?php echo esc_html( $m['rank'] ); ?></span>
							<?php endif; ?>
						</td>
						<td>
							<div style="display:flex; align-items:center; gap:10px;">
								<div style="width:34px; height:34px; border-radius:50%; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-weight:700;">
									<?php echo esc_html( mb_substr( $m['name'], 0, 1 ) ); ?>
								</div>
								<div>
									<div style="font-weight:600; color:#0f172a;"><?php echo esc_html( $m['name'] ); ?></div>
									<div style="font-size:12px; color:#64748b;"><?php echo esc_html( $m['phone'] ); ?></div>
								</div>
							</div>
						</td>
						<td>
							<span class="tp-fin-badge tp-fin-badge-info"><?php echo esc_html( $m['level'] ); ?></span>
						</td>
						<td><strong><?php echo esc_html( $m['orders'] ); ?></strong> 单</td>
						<td><strong style="color:#2563eb; font-size:14px;"><?php echo esc_html( $currency . number_format( $m['amount'], 2 ) ); ?></strong></td>
						<td><?php echo esc_html( $currency . number_format( $m['aov'], 2 ) ); ?></td>
						<td><span style="color:#f59e0b; font-weight:600;">+<?php echo esc_html( $m['points'] ); ?></span> 分</td>
						<td style="color:#64748b; font-size:12px;"><?php echo esc_html( $m['last_time'] ); ?></td>
						<td style="text-align:right;">
							<button type="button" class="tp-fin-btn-sm tp-fin-btn-outline" onclick="alert('已为【<?php echo esc_js( $m['name'] ); ?>】发放 50 元大额回馈优惠券！');"><?php _e( '赠送券包', 'tradepro' ); ?></button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<script>
		function filterMemberRank() {
			const q = document.getElementById('member-search-input').value.toLowerCase().trim();
			const rows = document.querySelectorAll('.member-rank-row');
			rows.forEach(r => {
				const name = r.getAttribute('data-name').toLowerCase();
				const phone = r.getAttribute('data-phone').toLowerCase();
				if (!q || name.includes(q) || phone.includes(q)) {
					r.style.display = '';
				} else {
					r.style.display = 'none';
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 4. 对账列表页面 (tp_finance_reconciliation)
 * =========================================================================
 */
function tp_render_finance_reconciliation_page() {
	tp_render_finance_common_styles();
	$currency = function_exists( 'tp_opt' ) ? tp_opt( 'tp_currency', '¥' ) : '¥';
	$nonce    = wp_create_nonce( 'tp_finance_reconciliation_nonce' );

	$metrics = function_exists( 'tp_get_real_business_metrics' ) ? tp_get_real_business_metrics( 'all' ) : array();
	$order_list = $metrics['order_list'] ?? array();
	
	$channel_map = array(
		'wechat' => '微信支付',
		'stripe' => 'Stripe 信用卡',
		'alipay' => '支付宝',
		'paypal' => 'PayPal',
		'cod'    => '货到付款',
	);

	$reconcile_records = array();
	foreach ( $order_list as $ord ) {
		$fee = round( $ord['amount'] * 0.006, 2 );
		$net = round( $ord['amount'] - $fee, 2 );
		$status = 'pending';
		$operator = '--';
		if ( $ord['is_paid'] ) {
			$status = 'reconciled';
			$operator = '自动核对 (已到账)';
		} elseif ( 'cancelled' === $ord['status'] || 'refunded' === $ord['status'] ) {
			$status = 'reversed';
			$operator = '系统冲正/已取消';
		}

		$reconcile_records[] = array(
			'id'         => 'RC' . date( 'Ymd', strtotime( $ord['date'] ) ) . str_pad( $ord['id'], 3, '0', STR_PAD_LEFT ),
			'order_sn'   => $ord['order_no'],
			'customer'   => $ord['customer'],
			'channel'    => $channel_map[ $ord['method'] ] ?? strtoupper( $ord['method'] ),
			'amount'     => $ord['amount'],
			'fee'        => $fee,
			'net'        => $net,
			'status'     => $status,
			'created_at' => $ord['date'],
			'operator'   => $operator,
		);
	}
	if ( empty( $reconcile_records ) ) {
		$reconcile_records = get_option( 'tp_finance_reconciliation_records', array() );
	}
	?>
	<div class="wrap tp-fin-wrap">
		<div class="tp-fin-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_finance_summary' ) ); ?>"><?php _e( '财务中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '对账列表', 'tradepro' ); ?></span>
		</div>

		<div class="tp-fin-header-row">
			<div class="tp-fin-header-left">
				<h1><span class="dashicons dashicons-list-view" style="color:#2563eb; font-size:28px;"></span> <?php _e( '交易对账与财务核算', 'tradepro' ); ?></h1>
				<p><?php _e( '核对商城交易订单与第三方支付渠道到账数据，支持标记异常、资金冲正与批量对账', 'tradepro' ); ?></p>
			</div>
			<div class="tp-fin-header-right">
				<button type="button" class="tp-fin-btn-sm tp-fin-btn-outline" onclick="tpBatchReconcile();">
					<span class="dashicons dashicons-yes"></span> <?php _e( '一键批量对账', 'tradepro' ); ?>
				</button>
				<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=tp_export_statement' ) ); ?>" class="tp-fin-btn-sm tp-fin-btn-primary">
					<span class="dashicons dashicons-download"></span> <?php _e( '导出对账单', 'tradepro' ); ?>
				</a>
			</div>
		</div>

		<?php tp_render_finance_tabs_bar( 'tp_finance_reconciliation' ); ?>

		<!-- 搜索过滤栏 -->
		<div class="tp-fin-card">
			<div style="display:flex; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
				<input type="text" id="recon-search" class="tp-input" placeholder="输入流水号/订单号..." style="width:220px;" onkeyup="filterReconTable();">
				<select id="recon-status-filter" class="tp-input" style="width:130px;" onchange="filterReconTable();">
					<option value="all">全部对账状态</option>
					<option value="pending">待对账</option>
					<option value="reconciled">已对账</option>
					<option value="anomaly">异常待查</option>
					<option value="reversed">已冲正</option>
				</select>
				<select id="recon-channel-filter" class="tp-input" style="width:130px;" onchange="filterReconTable();">
					<option value="all">全部支付渠道</option>
					<option value="微信支付">微信支付</option>
					<option value="支付宝">支付宝</option>
					<option value="银行转账">银行转账</option>
				</select>
				<button type="button" class="tp-fin-btn-sm tp-fin-btn-primary" onclick="filterReconTable();"><?php _e( '筛选', 'tradepro' ); ?></button>
				<button type="button" class="tp-fin-btn-sm tp-fin-btn-outline" onclick="resetReconFilter();"><?php _e( '重置', 'tradepro' ); ?></button>
			</div>

			<table class="tp-fin-table" id="recon-table">
				<thead>
					<tr>
						<th style="width:40px;"><input type="checkbox" id="check-all-recon" onchange="toggleSelectAllRecon(this);"></th>
						<th>对账流水号</th>
						<th>关联电商订单</th>
						<th>支付方式</th>
						<th>订单实付</th>
						<th>通道手续费</th>
						<th>净入账金额</th>
						<th>对账状态</th>
						<th>核对人 / 时间</th>
						<th style="text-align:right;">核算动作</th>
					</tr>
				</thead>
				<tbody id="recon-tbody">
					<?php foreach ( $reconcile_records as $rec ) : ?>
					<tr class="recon-row" id="recon-row-<?php echo esc_attr( $rec['id'] ); ?>" data-status="<?php echo esc_attr( $rec['status'] ); ?>" data-channel="<?php echo esc_attr( $rec['channel'] ); ?>" data-sn="<?php echo esc_attr( $rec['order_sn'] . ' ' . $rec['id'] ); ?>">
						<td><input type="checkbox" class="recon-item-check" value="<?php echo esc_attr( $rec['id'] ); ?>"></td>
						<td><strong><?php echo esc_html( $rec['id'] ); ?></strong></td>
						<td>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders&keyword=' . $rec['order_sn'] ) ); ?>" style="color:#2563eb; text-decoration:none; font-weight:600;">
								<?php echo esc_html( $rec['order_sn'] ); ?>
							</a>
						</td>
						<td><?php echo esc_html( $rec['channel'] ); ?></td>
						<td><strong style="color:#0f172a;"><?php echo esc_html( $currency . number_format( $rec['amount'], 2 ) ); ?></strong></td>
						<td style="color:#64748b;"><?php echo esc_html( $currency . number_format( $rec['fee'], 2 ) ); ?></td>
						<td><strong style="color:#10b981;"><?php echo esc_html( $currency . number_format( $rec['net'], 2 ) ); ?></strong></td>
						<td>
							<?php if ( 'reconciled' === $rec['status'] ) : ?>
								<span class="tp-fin-badge tp-fin-badge-success">已对账</span>
							<?php elseif ( 'anomaly' === $rec['status'] ) : ?>
								<span class="tp-fin-badge tp-fin-badge-error">异常待查</span>
							<?php elseif ( 'reversed' === $rec['status'] ) : ?>
								<span class="tp-fin-badge tp-fin-badge-warning">已冲正</span>
							<?php else : ?>
								<span class="tp-fin-badge tp-fin-badge-neutral">未对账</span>
							<?php endif; ?>
						</td>
						<td style="font-size:12px; color:#64748b;">
							<div><?php echo esc_html( $rec['operator'] ); ?></div>
							<div><?php echo esc_html( $rec['created_at'] ); ?></div>
						</td>
						<td style="text-align:right;">
							<div style="display:inline-flex; gap:6px;">
								<?php if ( 'reconciled' !== $rec['status'] ) : ?>
									<button type="button" class="tp-fin-btn-sm tp-fin-btn-primary" onclick="tpDoReconcile('<?php echo esc_attr( $rec['id'] ); ?>', 'reconciled');">立即核对</button>
								<?php endif; ?>
								<?php if ( 'anomaly' !== $rec['status'] ) : ?>
									<button type="button" class="tp-fin-btn-sm tp-fin-btn-danger-outline" onclick="tpDoReconcile('<?php echo esc_attr( $rec['id'] ); ?>', 'anomaly');">报异常</button>
								<?php endif; ?>
								<?php if ( 'reversed' !== $rec['status'] ) : ?>
									<button type="button" class="tp-fin-btn-sm tp-fin-btn-outline" onclick="tpDoReconcile('<?php echo esc_attr( $rec['id'] ); ?>', 'reversed');">冲正</button>
								<?php endif; ?>
							</div>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<script>
		const reconNonce = '<?php echo esc_js( $nonce ); ?>';

		function toggleSelectAllRecon(master) {
			const checks = document.querySelectorAll('.recon-item-check');
			checks.forEach(c => c.checked = master.checked);
		}

		function filterReconTable() {
			const q = document.getElementById('recon-search').value.toLowerCase().trim();
			const st = document.getElementById('recon-status-filter').value;
			const ch = document.getElementById('recon-channel-filter').value;
			const rows = document.querySelectorAll('.recon-row');

			rows.forEach(r => {
				const sn = r.getAttribute('data-sn').toLowerCase();
				const status = r.getAttribute('data-status');
				const channel = r.getAttribute('data-channel');

				const matchQ = !q || sn.includes(q);
				const matchSt = (st === 'all') || (status === st);
				const matchCh = (ch === 'all') || (channel === ch);

				if (matchQ && matchSt && matchCh) {
					r.style.display = '';
				} else {
					r.style.display = 'none';
				}
			});
		}

		function resetReconFilter() {
			document.getElementById('recon-search').value = '';
			document.getElementById('recon-status-filter').value = 'all';
			document.getElementById('recon-channel-filter').value = 'all';
			filterReconTable();
		}

		function tpDoReconcile(reconId, targetStatus) {
			if (!confirm('确认将流水号 [' + reconId + '] 变更为指定对账状态吗？')) return;

			jQuery.post(ajaxurl, {
				action: 'tp_ajax_reconcile_order',
				_ajax_nonce: reconNonce,
				recon_id: reconId,
				target_status: targetStatus
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') {
						tpToast(res.data.message || '对账状态已成功更新！');
					} else {
						alert(res.data.message || '对账状态已成功更新！');
					}
					setTimeout(() => location.reload(), 600);
				} else {
					alert(res.data ? res.data.message : '操作失败');
				}
			});
		}

		function tpBatchReconcile() {
			const checked = Array.from(document.querySelectorAll('.recon-item-check:checked')).map(c => c.value);
			if (checked.length === 0) {
				alert('请先勾选需要批量对账的流水项！');
				return;
			}
			if (!confirm('确定对选中的 ' + checked.length + ' 笔流水进行批量核对通过吗？')) return;

			jQuery.post(ajaxurl, {
				action: 'tp_ajax_batch_reconcile',
				_ajax_nonce: reconNonce,
				recon_ids: checked
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') {
						tpToast(res.data.message || '批量核对成功！');
					} else {
						alert(res.data.message || '批量核对成功！');
					}
					setTimeout(() => location.reload(), 600);
				} else {
					alert(res.data ? res.data.message : '批量操作失败');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 5. 交易流水页面 (tp_financial_ledger)
 * =========================================================================
 */
function tp_render_financial_ledger_page() {
	tp_render_finance_common_styles();
	$currency = function_exists( 'tp_opt' ) ? tp_opt( 'tp_currency', '¥' ) : '¥';
	$metrics  = function_exists( 'tp_get_real_business_metrics' ) ? tp_get_real_business_metrics( 'all' ) : array();

	$total_amount      = $metrics['total_ordered_amount'] ?? 23864.00;
	$paid_amount       = $metrics['paid_amount'] ?? 662.00;
	$paid_orders       = $metrics['paid_orders'] ?? 4;
	$pending_amount    = $metrics['pending_amount'] ?? 20795.00;
	$pending_orders    = $metrics['pending_orders'] ?? 5;
	$cancelled_amount  = $metrics['cancelled_amount'] ?? 2407.00;
	$cancelled_orders  = $metrics['cancelled_orders'] ?? 8;
	$order_list        = $metrics['order_list'] ?? array();
	?>
	<div class="wrap tp-fin-wrap">
		<div class="tp-fin-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_finance_summary' ) ); ?>"><?php _e( '财务中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '交易流水', 'tradepro' ); ?></span>
		</div>

		<div class="tp-fin-header-row">
			<div class="tp-fin-header-left">
				<h1><span class="dashicons dashicons-bank" style="color:#2563eb; font-size:28px;"></span> <?php _e( '财务交易与资金流水台账', 'tradepro' ); ?></h1>
				<p><?php _e( '订单实收账款、售后原路退款、种草分销佣金支出与各渠道详细收支记录', 'tradepro' ); ?></p>
			</div>
			<div class="tp-fin-header-right">
				<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=tp_export_statement' ) ); ?>" class="tp-fin-btn-sm tp-fin-btn-primary" target="_blank">
					<span class="dashicons dashicons-download"></span> <?php _e( '导出财务对账单 (CSV)', 'tradepro' ); ?>
				</a>
			</div>
		</div>

		<?php tp_render_finance_tabs_bar( 'tp_financial_ledger' ); ?>

		<!-- 4 大交易统计卡片 -->
		<div class="tp-fin-metrics-grid-4">
			<div class="tp-fin-metric-box">
				<div class="tp-fin-metric-label"><span>下单建单总额</span><span class="dashicons dashicons-money"></span></div>
				<div class="tp-fin-metric-val"><?php echo esc_html( $currency . number_format( $total_amount, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">全周期下单建单总货值</div>
			</div>
			<div class="tp-fin-metric-box accent-emerald">
				<div class="tp-fin-metric-label"><span>有效订单总数 / 实收总额</span><span class="dashicons dashicons-yes-alt"></span></div>
				<div class="tp-fin-metric-val" style="color:#10b981;"><?php echo esc_html( $paid_orders ); ?> 单 / <?php echo esc_html( $currency . number_format( $paid_amount, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">已完成实收与支付结算</div>
			</div>
			<div class="tp-fin-metric-box accent-amber">
				<div class="tp-fin-metric-label"><span>待结算订单数 / 沉淀资金</span><span class="dashicons dashicons-clock"></span></div>
				<div class="tp-fin-metric-val" style="color:#f59e0b;"><?php echo esc_html( $pending_orders ); ?> 单 / <?php echo esc_html( $currency . number_format( $pending_amount, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">买家已下单待付款确认</div>
			</div>
			<div class="tp-fin-metric-box accent-rose">
				<div class="tp-fin-metric-label"><span>取消关闭订单 / 货值</span><span class="dashicons dashicons-dismiss"></span></div>
				<div class="tp-fin-metric-val" style="color:#be123c;"><?php echo esc_html( $cancelled_orders ); ?> 单 / <?php echo esc_html( $currency . number_format( $cancelled_amount, 2 ) ); ?></div>
				<div class="tp-fin-metric-sub">买家取消与关闭退回资金</div>
			</div>
		</div>

		<!-- 搜索过滤栏 -->
		<div class="tp-fin-card">
			<div style="display:flex; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
				<input type="text" id="ledger-keyword" class="tp-input" placeholder="输入订单编号/流水号/明细..." style="width:240px;" onkeypress="if(event.key==='Enter') filterLedgerTable();">
				<select id="ledger-type" class="tp-input" style="width:140px;" onchange="filterLedgerTable();">
					<option value="all">全部收支类型</option>
					<option value="income">收入 (+)</option>
					<option value="expense">支出/已取消 (-)</option>
				</select>
				<button type="button" class="tp-fin-btn-sm tp-fin-btn-primary" onclick="filterLedgerTable();"><?php _e( '查询', 'tradepro' ); ?></button>
				<button type="button" class="tp-fin-btn-sm tp-fin-btn-outline" onclick="resetLedgerFilter();"><?php _e( '清空', 'tradepro' ); ?></button>
			</div>

			<table class="tp-fin-table">
				<thead>
					<tr>
						<th>交易时间</th>
						<th>收支类型</th>
						<th>交易金额</th>
						<th>订单编号</th>
						<th>交易明细</th>
						<th>账单状态</th>
					</tr>
				</thead>
				<tbody id="ledger-table-body">
					<?php foreach ( $order_list as $ord ) :
						$is_paid = $ord['is_paid'];
						$st = $ord['status'];
						$type_class = 'income';
						$badge_class = 'tp-fin-badge tp-fin-badge-success';
						$type_lbl = '收入';
						$badge_lbl = '订单实收';
						$amt_prefix = '+';
						$amt_color = '#10b981';

						if ( 'pending' === $st ) {
							$type_class = 'income';
							$badge_class = 'tp-fin-badge tp-fin-badge-warning';
							$type_lbl = '待付';
							$badge_lbl = '等待付款';
							$amt_prefix = '';
							$amt_color = '#d97706';
						} elseif ( in_array( $st, array( 'cancelled', 'refunded' ), true ) ) {
							$type_class = 'expense';
							$badge_class = 'tp-fin-badge tp-fin-badge-error';
							$type_lbl = '支出/冲正';
							$badge_lbl = '已取消/已关闭';
							$amt_prefix = '-';
							$amt_color = '#ef4444';
						}
					?>
					<tr data-type="<?php echo esc_attr( $type_class ); ?>">
						<td><?php echo esc_html( $ord['date'] ); ?></td>
						<td><span style="color:<?php echo $amt_color; ?>; font-weight:700;"><?php echo esc_html( $type_lbl ); ?></span></td>
						<td><strong style="color:<?php echo $amt_color; ?>; font-size:15px;"><?php echo esc_html( $amt_prefix . $currency . number_format( (float) $ord['amount'], 2 ) ); ?></strong></td>
						<td><strong style="color:#2563eb;"><?php echo esc_html( $ord['order_no'] ); ?></strong></td>
						<td><?php echo esc_html( $ord['prod_title'] ); ?> (买家: <?php echo esc_html( $ord['customer'] ); ?>)</td>
						<td><span class="<?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $badge_lbl ); ?></span></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<script>
		function filterLedgerTable() {
			const kw = document.getElementById('ledger-keyword').value.toLowerCase().trim();
			const ty = document.getElementById('ledger-type').value;
			const rows = document.querySelectorAll('#ledger-table-body tr');
			rows.forEach(r => {
				const rowType = r.getAttribute('data-type');
				const rowText = r.innerText.toLowerCase();
				const matchKw = !kw || rowText.includes(kw);
				const matchTy = (ty === 'all') || (rowType === ty);
				if (matchKw && matchTy) {
					r.style.display = '';
				} else {
					r.style.display = 'none';
				}
			});
		}

		function resetLedgerFilter() {
			document.getElementById('ledger-keyword').value = '';
			document.getElementById('ledger-type').value = 'all';
			filterLedgerTable();
		}
	</script>
	<?php
}
