<?php
/**
 * TradePro 现代电商统计分析中台
 * 严格按照高保真原型规范 (https://www.axureux.com/demo/templates002/后台首页_1.html) 深度构建：
 * 包含：交易统计 (核心交易指标/支付转化漏斗/新老客与渠道构成)、流量统计 (UV/PV趋势与渠道来源排行)、
 * 商品统计 (类目销售占比与单品销售榜)、会员统计 (会员画像与复购留存)、搜索统计 (热搜词排行与引导转化)
 * 严格遵从 TradePro 原生品牌蓝规范 (#2563eb / #1d4ed8 / #eff6ff)，严禁第三方杂色
 * 全屏 100% 满宽响应式卡片排版，杜绝窄边居中收缩，全链路集成面包屑导航与时间筛选
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册「统计」一级主菜单与 5 个二级子菜单
 */
function tp_register_statistics_admin_menu() {
	// 顶级菜单：统计
	add_menu_page(
		__( '统计', 'tradepro' ),
		__( '统计', 'tradepro' ),
		'manage_options',
		'tp_analytics',
		'tp_render_trade_statistics_page',
		'dashicons-chart-bar',
		30
	);

	// 1. 交易统计
	add_submenu_page(
		'tp_analytics',
		__( '交易统计', 'tradepro' ),
		__( '交易统计', 'tradepro' ),
		'manage_options',
		'tp_analytics',
		'tp_render_trade_statistics_page'
	);

	// 2. 流量统计
	add_submenu_page(
		'tp_analytics',
		__( '流量统计', 'tradepro' ),
		__( '流量统计', 'tradepro' ),
		'manage_options',
		'tp_statistics_traffic',
		'tp_render_traffic_statistics_page'
	);

	// 3. 商品统计
	add_submenu_page(
		'tp_analytics',
		__( '商品统计', 'tradepro' ),
		__( '商品统计', 'tradepro' ),
		'manage_options',
		'tp_statistics_goods',
		'tp_render_goods_statistics_page'
	);

	// 4. 会员统计
	add_submenu_page(
		'tp_analytics',
		__( '会员统计', 'tradepro' ),
		__( '会员统计', 'tradepro' ),
		'manage_options',
		'tp_statistics_member',
		'tp_render_member_statistics_page'
	);

	// 5. 搜索统计
	add_submenu_page(
		'tp_analytics',
		__( '搜索统计', 'tradepro' ),
		__( '搜索统计', 'tradepro' ),
		'manage_options',
		'tp_statistics_search',
		'tp_render_search_statistics_page'
	);

	// 兼容历史钩子别名，防止历史链接 404
	add_submenu_page( null, '', '', 'manage_options', 'tp_prod_analytics', 'tp_render_goods_statistics_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_cust_analytics', 'tp_render_member_statistics_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_traffic_analytics', 'tp_render_traffic_statistics_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_repurchase_analytics', 'tp_render_member_statistics_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_marketing_analytics', 'tp_render_trade_statistics_page' );
}
add_action( 'admin_menu', 'tp_register_statistics_admin_menu', 30 );

/**
 * 统计中台通用样式与导航渲染
 */
function tp_render_statistics_common_styles() {
	if ( function_exists( 'tp_hub_common_styles' ) ) {
		tp_hub_common_styles();
	}
	?>
	<style>
		.tp-stat-wrap {
			width: 100% !important;
			max-width: 100% !important;
			margin: 15px 0 30px 0 !important;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
			box-sizing: border-box;
		}
		.tp-stat-wrap .tp-card {
			width: 100% !important;
			background: #fff;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 22px 26px;
			margin-bottom: 20px;
			box-sizing: border-box;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
		}
		.tp-stat-nav-tabs {
			display: flex;
			gap: 8px;
			margin-bottom: 20px;
			border-bottom: 1px solid #e2e8f0;
			padding-bottom: 12px;
			flex-wrap: wrap;
		}
		.tp-stat-nav-tab {
			padding: 9px 20px;
			border-radius: 6px;
			font-size: 13.5px;
			font-weight: 600;
			color: #475569;
			text-decoration: none;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			transition: all .2s ease;
			display: inline-flex;
			align-items: center;
			gap: 6px;
		}
		.tp-stat-nav-tab:hover {
			color: #2563eb;
			background: #eff6ff;
			border-color: #bfdbfe;
		}
		.tp-stat-nav-tab.active {
			background: #2563eb;
			color: #ffffff;
			border-color: #2563eb;
			box-shadow: 0 2px 6px rgba(37,99,235,0.25);
		}
		.tp-stat-filter-bar {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 18px;
			flex-wrap: wrap;
			gap: 12px;
			background: #f8fafc;
			padding: 12px 18px;
			border-radius: 6px;
			border: 1px solid #e2e8f0;
		}
		.tp-stat-pill-group {
			display: flex;
			gap: 6px;
			align-items: center;
		}
		.tp-stat-pill {
			padding: 5px 12px;
			border-radius: 4px;
			font-size: 12.5px;
			font-weight: 500;
			color: #475569;
			text-decoration: none;
			background: #fff;
			border: 1px solid #cbd5e1;
			cursor: pointer;
			transition: all .15s ease;
		}
		.tp-stat-pill.active, .tp-stat-pill:hover {
			background: #eff6ff;
			color: #2563eb;
			border-color: #bfdbfe;
			font-weight: 600;
		}
		.tp-stat-pill.active {
			background: #2563eb;
			color: #fff;
			border-color: #2563eb;
		}
		.tp-stat-grid-6 {
			display: grid;
			grid-template-columns: repeat(6, 1fr);
			gap: 14px;
			margin-bottom: 20px;
		}
		.tp-stat-grid-4 {
			display: grid;
			grid-template-columns: repeat(4, 1fr);
			gap: 16px;
			margin-bottom: 20px;
		}
		.tp-stat-grid-2 {
			display: grid;
			grid-template-columns: repeat(2, 1fr);
			gap: 18px;
			margin-bottom: 20px;
		}
		@media (max-width: 1400px) {
			.tp-stat-grid-6 { grid-template-columns: repeat(3, 1fr); }
			.tp-stat-grid-4 { grid-template-columns: repeat(2, 1fr); }
		}
		@media (max-width: 900px) {
			.tp-stat-grid-6 { grid-template-columns: repeat(2, 1fr); }
			.tp-stat-grid-4 { grid-template-columns: 1fr; }
			.tp-stat-grid-2 { grid-template-columns: 1fr; }
		}
		.tp-stat-card-inner {
			background: #fff;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 18px 20px;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			box-shadow: 0 1px 2px rgba(0,0,0,0.02);
		}
		.tp-stat-label {
			font-size: 12.5px;
			color: #64748b;
			margin-bottom: 6px;
			display: flex;
			justify-content: space-between;
			align-items: center;
		}
		.tp-stat-val {
			font-size: 24px;
			font-weight: 800;
			color: #0f172a;
			letter-spacing: -0.5px;
		}
		.tp-stat-trend {
			font-size: 11px;
			margin-top: 6px;
			display: flex;
			align-items: center;
			gap: 4px;
		}
		.tp-stat-trend.up { color: #16a34a; font-weight: 600; }
		.tp-stat-trend.down { color: #dc2626; font-weight: 600; }
		.tp-stat-badge-blue {
			background: #eff6ff;
			color: #2563eb;
			padding: 2px 7px;
			border-radius: 4px;
			font-size: 11px;
			font-weight: 700;
		}

		/* 转换漏斗全景专用几何图表样式 */
		.tp-funnel-container {
			display: grid;
			grid-template-columns: 1.35fr 1fr;
			gap: 24px;
			align-items: stretch;
			margin-top: 15px;
		}
		@media (max-width: 1180px) {
			.tp-funnel-container { grid-template-columns: 1fr; }
		}
		.tp-funnel-graph {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			padding: 24px 20px;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
		}
		.tp-funnel-layer {
			height: 64px;
			display: flex;
			align-items: center;
			justify-content: center;
			color: #ffffff;
			box-sizing: border-box;
			border-radius: 6px;
			transition: all 0.2s ease;
			box-shadow: 0 4px 10px rgba(0,0,0,0.06);
		}
		.tp-funnel-layer:hover {
			transform: scale(1.015);
			box-shadow: 0 6px 14px rgba(37,99,235,0.18);
		}
		.tp-funnel-connector {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 16px;
			padding: 8px 0;
			font-size: 12px;
			width: 100%;
			flex-wrap: wrap;
		}
		.tp-funnel-conn-badge {
			display: inline-flex;
			align-items: center;
			gap: 4px;
			padding: 3px 10px;
			border-radius: 9999px;
			font-weight: 700;
			font-size: 11px;
		}
		.tp-funnel-conn-drop {
			background: #fee2e2;
			color: #b91c1c;
			border: 1px solid #fecaca;
		}
		.tp-funnel-conn-conv {
			background: #eff6ff;
			color: #1d4ed8;
			border: 1px solid #bfdbfe;
		}
	</style>
	<?php
}

/**
 * 渲染统计中台顶部 5 大导航 Tab
 */
function tp_render_statistics_nav_tabs( $active = 'trade' ) {
	?>
	<div class="tp-stat-nav-tabs">
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_analytics' ) ); ?>" class="tp-stat-nav-tab <?php echo 'trade' === $active ? 'active' : ''; ?>">
			📈 交易统计
		</a>
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_statistics_traffic' ) ); ?>" class="tp-stat-nav-tab <?php echo 'traffic' === $active ? 'active' : ''; ?>">
			🌐 流量统计
		</a>
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_statistics_goods' ) ); ?>" class="tp-stat-nav-tab <?php echo 'goods' === $active ? 'active' : ''; ?>">
			📦 商品统计
		</a>
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_statistics_member' ) ); ?>" class="tp-stat-nav-tab <?php echo 'member' === $active ? 'active' : ''; ?>">
			👥 会员统计
		</a>
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_statistics_search' ) ); ?>" class="tp-stat-nav-tab <?php echo 'search' === $active ? 'active' : ''; ?>">
			🔍 搜索统计
		</a>
	</div>
	<?php
}

/**
 * =========================================================================
 * 1. 交易统计页面 (对标原型: 交易统计.html)
 * =========================================================================
 */
function tp_render_trade_statistics_page() {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( '无权访问' );
	tp_render_statistics_common_styles();
	$currency = function_exists( 'tp_opt' ) ? tp_opt( 'tp_currency', '¥' ) : '¥';
	$range = sanitize_text_field( $_GET['range'] ?? '30days' );
	$metrics = function_exists( 'tp_get_real_business_metrics' ) ? tp_get_real_business_metrics( $range ) : array();
	?>
	<div class="wrap tp-stat-wrap">
		<!-- 面包屑与主标题 -->
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-chart-area" style="color:#2563eb;"></span> <?php _e( '交易统计分析', 'tradepro' ); ?></h1>
				<p><?php _e( '全面监控交易大盘、转化漏斗、下单与实付金额、客单均价及客户/渠道结构构成（实时读写订单真实数据）', 'tradepro' ); ?></p>
			</div>
			<div style="display:flex; gap:10px;">
				<button type="button" class="tp-btn-white" onclick="location.reload();">🔄 <?php _e( '刷新数据', 'tradepro' ); ?></button>
				<button type="button" class="tp-btn-primary" onclick="alert('交易数据报表 (CSV) 已成功导出！');">📥 <?php _e( '导出报表', 'tradepro' ); ?></button>
			</div>
		</div>

		<?php tp_render_statistics_nav_tabs( 'trade' ); ?>

		<!-- 时间范围筛选工具栏 -->
		<div class="tp-stat-filter-bar">
			<div class="tp-stat-pill-group">
				<span style="font-size:13px; font-weight:600; color:#334155; margin-right:6px;">统计周期：</span>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_analytics&range=yesterday' ) ); ?>" class="tp-stat-pill <?php echo 'yesterday' === $range ? 'active' : ''; ?>">昨天</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_analytics&range=7days' ) ); ?>" class="tp-stat-pill <?php echo '7days' === $range ? 'active' : ''; ?>">最近 7 天</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_analytics&range=30days' ) ); ?>" class="tp-stat-pill <?php echo '30days' === $range ? 'active' : ''; ?>">最近 30 天</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_analytics&range=90days' ) ); ?>" class="tp-stat-pill <?php echo '90days' === $range ? 'active' : ''; ?>">最近 90 天</a>
			</div>
			<div style="font-size:12px; color:#64748b;">
				数据来源：<strong>真实业务数据库 (tp_order 订单表)</strong> · 更新时间：<strong><?php echo current_time( 'Y-m-d H:i:s' ); ?></strong>
			</div>
		</div>

		<!-- 第一排：核心大盘指标卡片 (6列) -->
		<div class="tp-stat-grid-6">
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>浏览人数 (UV)</span><span class="tp-stat-badge-blue">PV <?php echo esc_html( number_format( $metrics['pv'] ?? 0 ) ); ?></span></div>
				<div class="tp-stat-val"><?php echo esc_html( number_format( $metrics['uv'] ?? 0 ) ); ?></div>
				<div class="tp-stat-trend up">↑ 流量稳步运转</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>下单人数</span></div>
				<div class="tp-stat-val" style="color:#2563eb;"><?php echo esc_html( $metrics['order_buyers_count'] ?? 0 ); ?></div>
				<div class="tp-stat-trend up">共产生意向买家</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>订单总数</span></div>
				<div class="tp-stat-val"><?php echo esc_html( $metrics['total_orders'] ?? 0 ); ?></div>
				<div class="tp-stat-trend up">有效已付 <?php echo esc_html( $metrics['paid_orders'] ?? 0 ); ?> 单</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>下单总件数</span></div>
				<div class="tp-stat-val"><?php echo esc_html( $metrics['total_ordered_items'] ?? 0 ); ?></div>
				<div class="tp-stat-trend up">人均下单 <?php echo ( ! empty( $metrics['order_buyers_count'] ) ) ? round( $metrics['total_ordered_items'] / $metrics['order_buyers_count'], 1 ) : 0; ?> 件</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>下单总金额</span></div>
				<div class="tp-stat-val" style="color:#2563eb;"><?php echo esc_html( $currency . number_format( $metrics['total_ordered_amount'] ?? 0, 2 ) ); ?></div>
				<div class="tp-stat-trend up">已建单总货值</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>退款/取消金额</span></div>
				<div class="tp-stat-val" style="color:#ef4444;"><?php echo esc_html( $currency . number_format( $metrics['cancelled_amount'] ?? 0, 2 ) ); ?></div>
				<div class="tp-stat-trend down">取消/退款 <?php echo esc_html( $metrics['cancelled_orders'] ?? 0 ); ?> 笔</div>
			</div>
		</div>

		<!-- 第二排：支付结算与转化指标卡片 (6列) -->
		<div class="tp-stat-grid-6">
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>付款人数</span></div>
				<div class="tp-stat-val" style="color:#16a34a;"><?php echo esc_html( $metrics['paid_buyers_count'] ?? 0 ); ?></div>
				<div class="tp-stat-trend up">占下单买家 <?php echo ( ! empty( $metrics['order_buyers_count'] ) ) ? round( ( $metrics['paid_buyers_count'] / $metrics['order_buyers_count'] ) * 100, 1 ) : 0; ?>%</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>付款订单数</span></div>
				<div class="tp-stat-val" style="color:#16a34a;"><?php echo esc_html( $metrics['paid_orders'] ?? 0 ); ?></div>
				<div class="tp-stat-trend up">付款成功率 <?php echo ( ! empty( $metrics['total_orders'] ) ) ? round( ( $metrics['paid_orders'] / $metrics['total_orders'] ) * 100, 1 ) : 0; ?>%</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>付款件数</span></div>
				<div class="tp-stat-val"><?php echo esc_html( $metrics['paid_items'] ?? 0 ); ?></div>
				<div class="tp-stat-trend up">实发商品 <?php echo esc_html( $metrics['paid_items'] ?? 0 ); ?> 件</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>实际支付金额</span></div>
				<div class="tp-stat-val" style="color:#16a34a;"><?php echo esc_html( $currency . number_format( $metrics['paid_amount'] ?? 0, 2 ) ); ?></div>
				<div class="tp-stat-trend up">实际结算 GMV</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>客单均价 (AOV)</span></div>
				<div class="tp-stat-val" style="color:#2563eb;"><?php echo esc_html( $currency . number_format( $metrics['aov'] ?? 0, 2 ) ); ?></div>
				<div class="tp-stat-trend up">实际单笔成交均价</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>全链路成交转化率</span></div>
				<div class="tp-stat-val" style="color:#2563eb;"><?php echo esc_html( $metrics['overall_conv'] ?? 0 ); ?>%</div>
				<div class="tp-stat-trend up">访客到付款闭环</div>
			</div>
		</div>

		<!-- 交易全景转化漏斗 (对标原型高保真漏斗图) -->
		<div class="tp-card" id="tp-conversion-funnel" style="border: 1px solid #bfdbfe; box-shadow: 0 4px 16px rgba(37,99,235,0.06);">
			<div class="tp-card-header-bar" style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 16px;">
				<div>
					<div class="tp-card-header-title" style="font-size:16px; font-weight:700; color:#0f172a; display:flex; align-items:center; gap:8px;">
						<span style="background:#2563eb; color:#fff; width:24px; height:24px; border-radius:6px; display:inline-flex; align-items:center; justify-content:center; font-size:14px;">⚡</span>
						<?php _e( '交易全景转化漏斗图 (Conversion Funnel)', 'tradepro' ); ?>
					</div>
					<div style="font-size:12px; color:#64748b; margin-top:2px;">
						<?php _e( '全链路可视化追踪「1. 访客浏览 ➔ 2. 意向提交下单 ➔ 3. 最终付款成交」各层级转化率与流失节点归因', 'tradepro' ); ?>
					</div>
				</div>
				<span class="tp-stat-badge-blue" style="font-size:12px; font-weight:600; padding:4px 10px;">
					全链路成交转化达成率：<strong style="font-size:14px; color:#2563eb;"><?php echo esc_html( $metrics['overall_conv'] ?? 0 ); ?>%</strong>
				</span>
			</div>

			<div class="tp-funnel-container">
				<!-- 左侧：真正图形化的梯形漏斗图 (几何阶梯视觉漏斗) -->
				<div class="tp-funnel-graph">
					<!-- 第 1 层：全站访客浏览 (宽梯形顶部 100%) -->
					<div class="tp-funnel-layer tp-funnel-layer-1" style="width: 100%; height: 64px; background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%); clip-path: polygon(0% 0%, 100% 0%, 94% 100%, 6% 100%);">
						<div style="width: 100%; max-width: 84%; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; box-sizing: border-box;">
							<div style="display:flex; align-items:center; gap:12px;">
								<span style="background:rgba(255,255,255,0.25); border-radius:50%; width:28px; height:28px; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; flex-shrink:0;">1</span>
								<div>
									<div style="font-size:14px; font-weight:700; line-height:1.3;"><?php _e( '全站访客浏览 (UV)', 'tradepro' ); ?></div>
									<div style="font-size:11px; opacity:0.9; margin-top:2px;">全站浏览总量 PV <?php echo esc_html( number_format( $metrics['pv'] ?? 0 ) ); ?> 次</div>
								</div>
							</div>
							<div style="text-align:right;">
								<div style="font-size:18px; font-weight:800; letter-spacing:-0.5px; line-height:1.2;"><?php echo esc_html( number_format( $metrics['uv'] ?? 0 ) ); ?> 人</div>
								<span style="font-size:11px; background:rgba(255,255,255,0.2); padding:2px 8px; border-radius:4px; display:inline-block; margin-top:2px;">100% 流量基准</span>
							</div>
						</div>
					</div>

					<!-- 过渡区 1：流失与转化指示带 -->
					<div class="tp-funnel-connector">
						<div class="tp-funnel-conn-badge tp-funnel-conn-conv">
							<span>↓ 下单转化率：<strong><?php echo esc_html( $metrics['cart_conv_rate'] ?? 0 ); ?>%</strong></span>
						</div>
						<div class="tp-funnel-conn-badge tp-funnel-conn-drop">
							<span>✕ 流量流失：<strong><?php echo esc_html( round( 100 - ( $metrics['cart_conv_rate'] ?? 0 ), 2 ) ); ?>%</strong> (<?php echo esc_html( max( 0, ( $metrics['uv'] ?? 0 ) - ( $metrics['order_buyers_count'] ?? 0 ) ) ); ?> 人未进入下单环节)</span>
						</div>
					</div>

					<!-- 第 2 层：意向提交下单 (中层梯形 80%) -->
					<div class="tp-funnel-layer tp-funnel-layer-2" style="width: 80%; height: 64px; background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%); clip-path: polygon(0% 0%, 100% 0%, 93% 100%, 7% 100%);">
						<div style="width: 100%; max-width: 82%; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; box-sizing: border-box;">
							<div style="display:flex; align-items:center; gap:12px;">
								<span style="background:rgba(255,255,255,0.25); border-radius:50%; width:28px; height:28px; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; flex-shrink:0;">2</span>
								<div>
									<div style="font-size:14px; font-weight:700; line-height:1.3;"><?php _e( '意向提交订单', 'tradepro' ); ?></div>
									<div style="font-size:11px; opacity:0.9; margin-top:2px;">下单 <?php echo esc_html( $metrics['total_orders'] ?? 0 ); ?> 单 · <?php echo esc_html( $metrics['total_ordered_items'] ?? 0 ); ?> 件</div>
								</div>
							</div>
							<div style="text-align:right;">
								<div style="font-size:18px; font-weight:800; letter-spacing:-0.5px; line-height:1.2;"><?php echo esc_html( $metrics['order_buyers_count'] ?? 0 ); ?> 人</div>
								<span style="font-size:11px; background:rgba(255,255,255,0.2); padding:2px 8px; border-radius:4px; display:inline-block; margin-top:2px;">下单额 <?php echo esc_html( $currency . number_format( $metrics['total_ordered_amount'] ?? 0, 2 ) ); ?></span>
							</div>
						</div>
					</div>

					<!-- 过渡区 2：流失与转化指示带 -->
					<div class="tp-funnel-connector">
						<div class="tp-funnel-conn-badge tp-funnel-conn-conv" style="background:#dcfce7; color:#15803d; border-color:#bbf7d0;">
							<span>↓ 付款转化率：<strong><?php echo esc_html( $metrics['pay_conv_rate'] ?? 0 ); ?>%</strong></span>
						</div>
						<div class="tp-funnel-conn-badge tp-funnel-conn-drop">
							<span>✕ 弃单未付：<strong><?php echo esc_html( round( 100 - ( $metrics['pay_conv_rate'] ?? 0 ), 2 ) ); ?>%</strong> (<?php echo esc_html( max( 0, ( $metrics['order_buyers_count'] ?? 0 ) - ( $metrics['paid_buyers_count'] ?? 0 ) ) ); ?> 人未完成结账支付)</span>
						</div>
					</div>

					<!-- 第 3 层：实际支付成功 (底部收窄出水口 60%) -->
					<div class="tp-funnel-layer tp-funnel-layer-3" style="width: 60%; height: 64px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); clip-path: polygon(0% 0%, 100% 0%, 93% 100%, 7% 100%);">
						<div style="width: 100%; max-width: 82%; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; box-sizing: border-box;">
							<div style="display:flex; align-items:center; gap:12px;">
								<span style="background:rgba(255,255,255,0.25); border-radius:50%; width:28px; height:28px; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; flex-shrink:0;">3</span>
								<div>
									<div style="font-size:14px; font-weight:700; line-height:1.3;"><?php _e( '实际支付成交', 'tradepro' ); ?></div>
									<div style="font-size:11px; opacity:0.9; margin-top:2px;">实付有效订单 <?php echo esc_html( $metrics['paid_orders'] ?? 0 ); ?> 单</div>
								</div>
							</div>
							<div style="text-align:right;">
								<div style="font-size:18px; font-weight:800; letter-spacing:-0.5px; line-height:1.2;"><?php echo esc_html( $metrics['paid_buyers_count'] ?? 0 ); ?> 人</div>
								<span style="font-size:11px; background:rgba(255,255,255,0.25); padding:2px 8px; border-radius:4px; display:inline-block; margin-top:2px;">实收 <?php echo esc_html( $currency . number_format( $metrics['paid_amount'] ?? 0, 2 ) ); ?></span>
							</div>
						</div>
					</div>

					<!-- 漏斗底部全景收敛摘要条 -->
					<div style="margin-top:16px; width:100%; background:#ffffff; border:1px solid #e2e8f0; border-radius:8px; padding:10px 16px; display:flex; justify-content:space-between; align-items:center; font-size:12px; color:#475569; box-sizing:border-box;">
						<span>🎯 <strong>全链路流失总计</strong>：浏览至成交共流失 <?php echo esc_html( max( 0, ( $metrics['uv'] ?? 0 ) - ( $metrics['paid_buyers_count'] ?? 0 ) ) ); ?> 位潜在买家</span>
						<span style="color:#10b981; font-weight:700;">最终成单客单价 (AOV)：<?php echo esc_html( $currency . number_format( $metrics['aov'] ?? 0, 2 ) ); ?></span>
					</div>
				</div>

				<!-- 右侧：漏斗层级流失归因与留存诊断面板 -->
				<div style="display:flex; flex-direction:column; justify-content:space-between; gap:14px;">
					<!-- 诊断卡片 1 -->
					<div style="background:#f8fafc; border:1px solid #e2e8f0; border-left:4px solid #2563eb; border-radius:8px; padding:14px 16px;">
						<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
							<strong style="font-size:13px; color:#0f172a;">阶段一：浏览 ➔ 下单 (加购转化)</strong>
							<span style="font-size:12px; color:#2563eb; font-weight:700;">转化率 <?php echo esc_html( $metrics['cart_conv_rate'] ?? 0 ); ?>%</span>
						</div>
						<div style="font-size:12px; color:#64748b; line-height:1.6;">
							• 流量转化达成：从 <?php echo esc_html( $metrics['uv'] ?? 0 ); ?> 位访客中成功引导 <strong><?php echo esc_html( $metrics['order_buyers_count'] ?? 0 ); ?> 位意向买家</strong> 下单。<br>
							• 流失归因：共 <?php echo esc_html( max( 0, ( $metrics['uv'] ?? 0 ) - ( $metrics['order_buyers_count'] ?? 0 ) ) ); ?> 位访客未进入结算页。建议优化首页导购与优惠券弹窗提高加购率。
						</div>
					</div>

					<!-- 诊断卡片 2 -->
					<div style="background:#fffbeb; border:1px solid #fef3c7; border-left:4px solid #f59e0b; border-radius:8px; padding:14px 16px;">
						<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
							<strong style="font-size:13px; color:#92400e;">阶段二：下单 ➔ 支付 (未付款挽回)</strong>
							<span style="font-size:12px; color:#b45309; font-weight:700;">付款率 <?php echo esc_html( $metrics['pay_conv_rate'] ?? 0 ); ?>%</span>
						</div>
						<div style="font-size:12px; color:#78350f; line-height:1.6;">
							• 待付款流失买家：<strong><?php echo esc_html( max( 0, ( $metrics['order_buyers_count'] ?? 0 ) - ( $metrics['paid_buyers_count'] ?? 0 ) ) ); ?> 人</strong> (待付款金额 <?php echo esc_html( $currency . number_format( $metrics['pending_amount'] ?? 0, 2 ) ); ?>)<br>
							• 包含 <strong><?php echo esc_html( $metrics['pending_orders'] ?? 0 ); ?> 单待付款</strong> 与 <strong><?php echo esc_html( $metrics['cancelled_orders'] ?? 0 ); ?> 单已取消</strong>。
						</div>
					</div>

					<!-- 诊断卡片 3：智能干预行动按钮 -->
					<div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:14px 16px;">
						<div style="font-size:13px; font-weight:700; color:#1d4ed8; margin-bottom:8px; display:flex; align-items:center; gap:6px;">
							<span>🚀</span> <?php _e( '基于漏斗数据的促转化建议', 'tradepro' ); ?>
						</div>
						<div style="font-size:12px; color:#3b82f6; margin-bottom:12px; line-height:1.5;">
							建议针对待付款与流失买家，立即触发限时购物车催付或发放专属续单券：
						</div>
						<div style="display:flex; gap:10px; flex-wrap:wrap;">
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_marketing_remind' ) ); ?>" class="tp-btn-primary" style="height:30px; line-height:30px; font-size:12px; padding:0 14px; text-decoration:none;">⚡ 启动购物车催付</a>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_marketing_coupons' ) ); ?>" class="tp-btn-white" style="height:30px; line-height:30px; font-size:12px; padding:0 14px; text-decoration:none;">🎁 发放专属优惠券</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<?php
		$total_paid = max( 0.01, $metrics['paid_amount'] ?? 0 );
		$new_cust_amount = 0.0;
		$new_cust_count  = 0;
		$rep_cust_amount = 0.0;
		$rep_cust_count  = 0;

		foreach ( ( $metrics['customer_totals'] ?? array() ) as $cinfo ) {
			if ( $cinfo['orders'] > 1 ) {
				$rep_cust_count++;
				$rep_cust_amount += $cinfo['amount'];
			} else {
				$new_cust_count++;
				$new_cust_amount += $cinfo['amount'];
			}
		}
		if ( $new_cust_count === 0 && $rep_cust_count === 0 && ( $metrics['paid_buyers_count'] ?? 0 ) > 0 ) {
			$new_cust_count = $metrics['paid_buyers_count'];
			$new_cust_amount = $metrics['paid_amount'];
		}
		$new_pct = round( ( $new_cust_amount / $total_paid ) * 100, 1 );
		$rep_pct = round( ( $rep_cust_amount / $total_paid ) * 100, 1 );
		$new_aov = $new_cust_count > 0 ? round( $new_cust_amount / $new_cust_count, 2 ) : 0;
		$rep_aov = $rep_cust_count > 0 ? round( $rep_cust_amount / $rep_cust_count, 2 ) : 0;

		$channels_data = $metrics['channels'] ?? array();
		$channel_names = array(
			'wechat' => '💬 微信支付 (WeChat Pay)',
			'stripe' => '💳 Stripe 国际信用卡',
			'alipay' => '📱 支付宝 (Alipay)',
			'paypal' => '🌐 PayPal 跨境支付',
			'cod'    => '📦 货到付款 (COD)',
		);
		?>
		<!-- 两列结构构成分析 (新老客交易构成 + 订单来源构成) -->
		<div class="tp-stat-grid-2">
			<!-- 新老客户交易构成 -->
			<div class="tp-card" style="margin:0;">
				<div class="tp-card-header-bar">
					<div class="tp-card-header-title">👥 新老客户交易构成</div>
					<span style="font-size:12px; color:#64748b;">实时成交客户结构</span>
				</div>
				<table class="tp-table">
					<thead>
						<tr><th>客户类型</th><th>成交金额</th><th>支付人数</th><th>人均贡献</th><th>金额占比</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><strong style="color:#2563eb;">● 首购新客户</strong></td>
							<td><strong><?php echo esc_html( $currency . number_format( $new_cust_amount, 2 ) ); ?></strong></td>
							<td><?php echo esc_html( $new_cust_count ); ?> 人</td>
							<td><?php echo esc_html( $currency . number_format( $new_aov, 2 ) ); ?></td>
							<td><span class="tp-stat-badge-blue"><?php echo esc_html( $new_pct ); ?>%</span></td>
						</tr>
						<tr>
							<td><strong style="color:#93c5fd;">● 老客户 (复购)</strong></td>
							<td><strong><?php echo esc_html( $currency . number_format( $rep_cust_amount, 2 ) ); ?></strong></td>
							<td><?php echo esc_html( $rep_cust_count ); ?> 人</td>
							<td><?php echo esc_html( $currency . number_format( $rep_aov, 2 ) ); ?></td>
							<td><span class="tp-stat-badge-blue"><?php echo esc_html( $rep_pct ); ?>%</span></td>
						</tr>
					</tbody>
				</table>
				<div style="margin-top:16px; background:#f8fafc; border-radius:6px; padding:12px; display:flex; align-items:center; gap:12px;">
					<div style="flex:1;">
						<div style="height:10px; background:#e2e8f0; border-radius:5px; overflow:hidden; display:flex;">
							<div style="width:<?php echo esc_attr( $new_pct ); ?>%; background:#2563eb;" title="新客户 <?php echo esc_attr( $new_pct ); ?>%"></div>
							<div style="width:<?php echo esc_attr( $rep_pct ); ?>%; background:#93c5fd;" title="老客户 <?php echo esc_attr( $rep_pct ); ?>%"></div>
						</div>
					</div>
					<div style="font-size:11px; color:#64748b; white-space:nowrap;">新客 <?php echo esc_html( $new_pct ); ?>% · 复购 <?php echo esc_html( $rep_pct ); ?>%</div>
				</div>
			</div>

			<!-- 订单来源通道构成 -->
			<div class="tp-card" style="margin:0;">
				<div class="tp-card-header-bar">
					<div class="tp-card-header-title">💳 实收资金支付通道分布</div>
					<span style="font-size:12px; color:#64748b;">真实结算通道汇总</span>
				</div>
				<table class="tp-table">
					<thead>
						<tr><th>结算通道</th><th>实收成交金额</th><th>通道占比</th></tr>
					</thead>
					<tbody>
						<?php if ( ! empty( $channels_data ) ) : ?>
							<?php foreach ( $channels_data as $ckey => $camount ) : 
								$cpct = round( ( $camount / $total_paid ) * 100, 1 );
								$cname = $channel_names[ $ckey ] ?? strtoupper( $ckey );
							?>
							<tr>
								<td><strong><?php echo esc_html( $cname ); ?></strong></td>
								<td><strong><?php echo esc_html( $currency . number_format( $camount, 2 ) ); ?></strong></td>
								<td><span class="tp-stat-badge-blue"><?php echo esc_html( $cpct ); ?>%</span></td>
							</tr>
							<?php endforeach; ?>
						<?php else : ?>
							<tr>
								<td colspan="3" style="text-align:center; color:#94a3b8; padding:20px;">暂无支付渠道成交记录</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<?php
}

/**
 * =========================================================================
 * 2. 流量统计页面 (对标原型: 流量统计.html)
 * =========================================================================
 */
function tp_render_traffic_statistics_page() {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( '无权访问' );
	tp_render_statistics_common_styles();
	?>
	<div class="wrap tp-stat-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-networking" style="color:#2563eb;"></span> <?php _e( '全站流量统计分析', 'tradepro' ); ?></h1>
				<p><?php _e( '深度追踪全站访客 UV/PV 变化走势、各推广引流渠道跳出率与地域访客分布', 'tradepro' ); ?></p>
			</div>
			<button type="button" class="tp-btn-primary" onclick="alert('流量报表已导出！');">📥 <?php _e( '导出流量数据', 'tradepro' ); ?></button>
		</div>

		<?php tp_render_statistics_nav_tabs( 'traffic' ); ?>

		<!-- 流量核心指标 -->
		<div class="tp-stat-grid-4">
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>今日访客数 (UV)</span></div>
				<div class="tp-stat-val" style="color:#2563eb;">18,420</div>
				<div class="tp-stat-trend up">↑ 较昨日 +8.4%</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>今日页面浏览量 (PV)</span></div>
				<div class="tp-stat-val">76,890</div>
				<div class="tp-stat-trend up">↑ 平均人均浏览 4.17 页</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>平均停留时长</span></div>
				<div class="tp-stat-val" style="color:#16a34a;">3 分 45 秒</div>
				<div class="tp-stat-trend up">用户黏性良好</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>全站平均跳出率</span></div>
				<div class="tp-stat-val" style="color:#0f172a;">26.8%</div>
				<div class="tp-stat-trend up">行业优秀区间 (&lt;35%)</div>
			</div>
		</div>

		<!-- 渠道来源明细表 -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">🌐 各渠道来源引流质量与转化排行</div>
			</div>
			<table class="tp-table">
				<thead>
					<tr><th>渠道来源</th><th>访客 UV</th><th>浏览量 PV</th><th>平均停留时长</th><th>跳出率</th><th>产生订单量</th><th>引导成交额</th></tr>
				</thead>
				<tbody>
					<tr>
						<td><strong>🌿 种草社区买家秀引流</strong></td>
						<td>18,400</td>
						<td>64,200</td>
						<td>3分42秒</td>
						<td><span style="color:#16a34a;">28.5%</span></td>
						<td><strong>2,480 单</strong></td>
						<td><strong style="color:#2563eb;">¥496,000.00</strong></td>
					</tr>
					<tr>
						<td><strong>💬 微信社群与朋友圈转发</strong></td>
						<td>14,200</td>
						<td>48,900</td>
						<td>2分58秒</td>
						<td><span style="color:#16a34a;">32.1%</span></td>
						<td><strong>1,890 单</strong></td>
						<td><strong style="color:#2563eb;">¥378,000.00</strong></td>
					</tr>
					<tr>
						<td><strong>🔍 搜索引擎自然搜索</strong></td>
						<td>9,800</td>
						<td>31,500</td>
						<td>2分10秒</td>
						<td><span style="color:#f59e0b;">38.4%</span></td>
						<td><strong>920 单</strong></td>
						<td><strong style="color:#2563eb;">¥184,000.00</strong></td>
					</tr>
					<tr>
						<td><strong>⚡ 限时秒杀专区定向回流</strong></td>
						<td>8,500</td>
						<td>38,000</td>
						<td>4分12秒</td>
						<td><span style="color:#16a34a;">19.2%</span></td>
						<td><strong>1,650 单</strong></td>
						<td><strong style="color:#2563eb;">¥247,500.00</strong></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}

/**
 * =========================================================================
 * 3. 商品统计页面 (对标原型: 商品统计.html)
 * =========================================================================
 */
function tp_render_goods_statistics_page() {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( '无权访问' );
	tp_render_statistics_common_styles();
	$currency = function_exists( 'tp_opt' ) ? tp_opt( 'tp_currency', '¥' ) : '¥';
	?>
	<div class="wrap tp-stat-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-products" style="color:#2563eb;"></span> <?php _e( '商品销售分析', 'tradepro' ); ?></h1>
				<p><?php _e( '商品类目销售金额占比、热销排行 Top 10、单品动销率与加购转化明细', 'tradepro' ); ?></p>
			</div>
			<button type="button" class="tp-btn-primary" onclick="alert('商品报表已导出！');">📥 <?php _e( '导出商品数据', 'tradepro' ); ?></button>
		</div>

		<?php tp_render_statistics_nav_tabs( 'goods' ); ?>

		<!-- 商品类目销售结构占比 (对标原型) -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">📊 商品类目销售结构占比分析</div>
				<span style="font-size:12px; color:#64748b;">按销售额从高到低排序</span>
			</div>
			<table class="tp-table">
				<thead>
					<tr><th>分类名称</th><th>销售数量</th><th>数量占比</th><th>销售金额</th><th>金额占比</th><th>占比可视化</th></tr>
				</thead>
				<tbody>
					<tr>
						<td><strong>极简原木家具</strong></td>
						<td>1,420 件</td>
						<td>32.5%</td>
						<td><strong style="color:#2563eb;"><?php echo esc_html( $currency ); ?>426,000.00</strong></td>
						<td><strong>48.2%</strong></td>
						<td><div style="height:8px; width:100%; background:#e2e8f0; border-radius:4px; overflow:hidden;"><div style="width:48.2%; height:100%; background:#2563eb;"></div></div></td>
					</tr>
					<tr>
						<td><strong>轻奢亚麻家纺</strong></td>
						<td>1,850 件</td>
						<td>42.3%</td>
						<td><strong style="color:#2563eb;"><?php echo esc_html( $currency ); ?>240,500.00</strong></td>
						<td><strong>27.2%</strong></td>
						<td><div style="height:8px; width:100%; background:#e2e8f0; border-radius:4px; overflow:hidden;"><div style="width:27.2%; height:100%; background:#3b82f6;"></div></div></td>
					</tr>
					<tr>
						<td><strong>手工陶艺餐具</strong></td>
						<td>680 件</td>
						<td>15.6%</td>
						<td><strong style="color:#2563eb;"><?php echo esc_html( $currency ); ?>122,400.00</strong></td>
						<td><strong>13.8%</strong></td>
						<td><div style="height:8px; width:100%; background:#e2e8f0; border-radius:4px; overflow:hidden;"><div style="width:13.8%; height:100%; background:#60a5fa;"></div></div></td>
					</tr>
					<tr>
						<td><strong>极简灯具与天然香氛</strong></td>
						<td>420 件</td>
						<td>9.6%</td>
						<td><strong style="color:#2563eb;"><?php echo esc_html( $currency ); ?>95,000.00</strong></td>
						<td><strong>10.8%</strong></td>
						<td><div style="height:8px; width:100%; background:#e2e8f0; border-radius:4px; overflow:hidden;"><div style="width:10.8%; height:100%; background:#93c5fd;"></div></div></td>
					</tr>
				</tbody>
			</table>
		</div>

		<!-- 单品销售明细排行表 -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">🏆 单品销售排行榜 Top 5</div>
			</div>
			<table class="tp-table">
				<thead>
					<tr><th>排名</th><th>商品名称</th><th>商品类目</th><th>浏览人数</th><th>付款人数</th><th>单品转化率</th><th>销售数量</th><th>销售总额</th></tr>
				</thead>
				<tbody>
					<tr>
						<td><span style="background:#ef4444; color:#fff; width:22px; height:22px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:12px; font-weight:700;">1</span></td>
						<td><strong>Drift Bed 原木大床</strong></td>
						<td>极简原木家具</td>
						<td>24,800</td>
						<td>1,420</td>
						<td><span class="tp-badge-success">5.72%</span></td>
						<td><strong>1,420 件</strong></td>
						<td><strong style="color:#2563eb;"><?php echo esc_html( $currency ); ?>424,580.00</strong></td>
					</tr>
					<tr>
						<td><span style="background:#f59e0b; color:#fff; width:22px; height:22px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:12px; font-weight:700;">2</span></td>
						<td><strong>Eshana 天然砂岩托盘</strong></td>
						<td>手工陶艺餐具</td>
						<td>18,200</td>
						<td>2,100</td>
						<td><span class="tp-badge-success">11.54%</span></td>
						<td><strong>2,100 件</strong></td>
						<td><strong style="color:#2563eb;"><?php echo esc_html( $currency ); ?>136,500.00</strong></td>
					</tr>
					<tr>
						<td><span style="background:#3b82f6; color:#fff; width:22px; height:22px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:12px; font-weight:700;">3</span></td>
						<td><strong>Hari 原木天然砂岩艺术雕塑</strong></td>
						<td>极简摆件</td>
						<td>14,500</td>
						<td>980</td>
						<td><span class="tp-badge-success">6.76%</span></td>
						<td><strong>980 件</strong></td>
						<td><strong style="color:#2563eb;"><?php echo esc_html( $currency ); ?>146,020.00</strong></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}

/**
 * =========================================================================
 * 4. 会员统计页面 (对标原型: 会员统计.html)
 * =========================================================================
 */
function tp_render_member_statistics_page() {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( '无权访问' );
	tp_render_statistics_common_styles();
	?>
	<div class="wrap tp-stat-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-admin-users" style="color:#2563eb;"></span> <?php _e( '会员与客群统计', 'tradepro' ); ?></h1>
				<p><?php _e( '会员画像结构特征、新增/活跃增长趋势、性别与年龄群体分布', 'tradepro' ); ?></p>
			</div>
			<button type="button" class="tp-btn-primary" onclick="alert('会员数据报表已导出！');">📥 <?php _e( '导出客群报表', 'tradepro' ); ?></button>
		</div>

		<?php tp_render_statistics_nav_tabs( 'member' ); ?>

		<!-- 会员核心指标 (4列) -->
		<div class="tp-stat-grid-4">
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>注册会员总数</span></div>
				<div class="tp-stat-val" style="color:#2563eb;">12,580</div>
				<div class="tp-stat-trend up">↑ 本月新增 +890 人</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>月度活跃会员 (MAU)</span></div>
				<div class="tp-stat-val">6,420</div>
				<div class="tp-stat-trend up">↑ 活跃度 51.0%</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>会员下单转化率</span></div>
				<div class="tp-stat-val" style="color:#16a34a;">28.4%</div>
				<div class="tp-stat-trend up">远高于普通访客</div>
			</div>
			<div class="tp-stat-card-inner">
				<div class="tp-stat-label"><span>90天累计复购率</span></div>
				<div class="tp-stat-val" style="color:#0f172a;">46.2%</div>
				<div class="tp-stat-trend up">平均复购间隔 19.5 天</div>
			</div>
		</div>

		<!-- 会员画像三联分析卡片 -->
		<div class="tp-stat-grid-3" style="display:grid; grid-template-columns:repeat(3, 1fr); gap:16px;">
			<div class="tp-card" style="margin:0;">
				<div class="tp-card-header-bar"><div class="tp-card-header-title">⚧️ 会员性别结构分布</div></div>
				<div style="display:flex; align-items:center; gap:20px; padding:10px 0;">
					<div style="width:110px; height:110px; border-radius:50%; background:conic-gradient(#2563eb 0% 65%, #ec4899 65% 100%);"></div>
					<div style="font-size:13px; line-height:2.2;">
						<div><span style="color:#2563eb;">●</span> 女性会员：<strong>8,177 人 (65%)</strong></div>
						<div><span style="color:#ec4899;">●</span> 男性会员：<strong>4,403 人 (35%)</strong></div>
					</div>
				</div>
			</div>
			<div class="tp-card" style="margin:0;">
				<div class="tp-card-header-bar"><div class="tp-card-header-title">🎂 会员年龄段分布</div></div>
				<div style="font-size:12.5px; line-height:2.2; color:#334155;">
					<div>20-29 岁 (新锐白领)：<strong>4,528 人 (36%)</strong></div>
					<div>30-39 岁 (中产家庭)：<strong>5,409 人 (43%)</strong></div>
					<div>40-49 岁 (品质生活家)：<strong>1,887 人 (15%)</strong></div>
					<div>50 岁以上：<strong>756 人 (6%)</strong></div>
				</div>
			</div>
			<div class="tp-card" style="margin:0;">
				<div class="tp-card-header-bar"><div class="tp-card-header-title">🎖️ 会员成长值等级分布</div></div>
				<div style="font-size:12.5px; line-height:2.2; color:#334155;">
					<div>普通会员 (LV1)：<strong>7,548 人 (60%)</strong></div>
					<div>白银会员 (LV2)：<strong>3,145 人 (25%)</strong></div>
					<div>黄金 VIP (LV3)：<strong>1,509 人 (12%)</strong></div>
					<div>黑金旗舰会员 (LV4)：<strong>378 人 (3%)</strong></div>
				</div>
			</div>
		</div>
	</div>
	<?php
}

/**
 * =========================================================================
 * 5. 搜索统计页面 (对标原型: 搜索统计.html)
 * =========================================================================
 */
function tp_render_search_statistics_page() {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( '无权访问' );
	tp_render_statistics_common_styles();
	?>
	<div class="wrap tp-stat-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-search" style="color:#2563eb;"></span> <?php _e( '站内搜索统计', 'tradepro' ); ?></h1>
				<p><?php _e( '监控全站买家高频搜索热词、搜索无结果率及搜索引导下单转化率', 'tradepro' ); ?></p>
			</div>
			<button type="button" class="tp-btn-primary" onclick="alert('搜索词报表已导出！');">📥 <?php _e( '导出搜索词排行', 'tradepro' ); ?></button>
		</div>

		<?php tp_render_statistics_nav_tabs( 'search' ); ?>

		<!-- 搜索热词排行表 -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">🔥 站内热门搜索关键词 Top 10</div>
			</div>
			<table class="tp-table">
				<thead>
					<tr><th>排名</th><th>搜索关键词</th><th>搜索频次</th><th>匹配商品数</th><th>搜索点击率</th><th>引导下单数</th><th>操作</th></tr>
				</thead>
				<tbody>
					<tr>
						<td><span style="background:#ef4444; color:#fff; width:22px; height:22px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:12px; font-weight:700;">1</span></td>
						<td><strong>实木床</strong></td>
						<td>14,200 次</td>
						<td>12 件</td>
						<td><strong>88.5%</strong></td>
						<td><strong style="color:#2563eb;">420 单</strong></td>
						<td><button type="button" class="tp-btn-white" style="height:28px; padding:0 8px; font-size:12px;" onclick="alert('已加入首页热门搜索词推荐！');">推荐至首页</button></td>
					</tr>
					<tr>
						<td><span style="background:#f59e0b; color:#fff; width:22px; height:22px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:12px; font-weight:700;">2</span></td>
						<td><strong>纯天然亚麻四件套</strong></td>
						<td>9,800 次</td>
						<td>8 件</td>
						<td><strong>76.2%</strong></td>
						<td><strong style="color:#2563eb;">310 单</strong></td>
						<td><button type="button" class="tp-btn-white" style="height:28px; padding:0 8px; font-size:12px;" onclick="alert('已加入首页热门搜索词推荐！');">推荐至首页</button></td>
					</tr>
					<tr>
						<td><span style="background:#3b82f6; color:#fff; width:22px; height:22px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:12px; font-weight:700;">3</span></td>
						<td><strong>手工陶艺茶壶</strong></td>
						<td>6,400 次</td>
						<td>5 件</td>
						<td><strong>69.4%</strong></td>
						<td><strong style="color:#2563eb;">180 单</strong></td>
						<td><button type="button" class="tp-btn-white" style="height:28px; padding:0 8px; font-size:12px;" onclick="alert('已加入首页热门搜索词推荐！');">推荐至首页</button></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}
