<?php
/**
 * TradePro 现代电商促销玩法与营销运营中台
 * 严格按照高保真原型规范 (https://www.axureux.com/demo/templates002/后台首页_1.html) 深度构建：
 * 包含：秒杀专区 (秒杀活动/时间段列表/设置商品)、优惠券管理 (全场/会员/购物/注册赠券四合一与核销明细)、
 * 活动管理 (活动列表与发布活动)、首页推荐 (品牌制造商/新鲜好物/人气推荐/精选专题四大展位推广)、
 * 广告管理 (APP/PC首页大屏轮播与通栏广告)、营销玩法 (购物车催付/满减满折/多件优惠/满包邮/满赠/生日礼遇)
 * 严格遵从 TradePro 原生品牌蓝规范 (#2563eb / #1d4ed8 / #eff6ff)，严禁修改为绿色
 * 全屏 100% 满宽响应式卡片排版，杜绝局促居中收缩，全链路集成面包屑导航
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * =========================================================================
 * 1. 促销中台数据存储与初始化演示数据 (Getters & Seeders)
 * =========================================================================
 */

/**
 * 获取秒杀活动列表
 */
function tp_get_flash_sales_list() {
	$list = get_option( 'tp_flash_sales_list', null );
	if ( null === $list ) {
		$list = array(
			array(
				'id'         => 1000001,
				'title'      => '春季家电家具疯狂秒杀专场',
				'status'     => 'running', // running, pending, ended
				'start_time' => date( 'Y-m-d', strtotime( '-2 days' ) ),
				'end_time'   => date( 'Y-m-d', strtotime( '+10 days' ) ),
				'is_online'  => 1,
				'times'      => '每日 20:00 - 22:00',
				'discount'   => '限时一口价 7 折',
				'goods_count'=> 8,
			),
			array(
				'id'         => 1000002,
				'title'      => '盛夏清凉轻奢天然亚麻家纺秒杀',
				'status'     => 'running',
				'start_time' => date( 'Y-m-d', strtotime( '-1 days' ) ),
				'end_time'   => date( 'Y-m-d', strtotime( '+7 days' ) ),
				'is_online'  => 1,
				'times'      => '每日 12:00 - 14:00',
				'discount'   => '抢购限时 5 折',
				'goods_count'=> 5,
			),
			array(
				'id'         => 1000003,
				'title'      => '早市粗陶匠人手工茶器超值抢购',
				'status'     => 'pending',
				'start_time' => date( 'Y-m-d', strtotime( '+3 days' ) ),
				'end_time'   => date( 'Y-m-d', strtotime( '+8 days' ) ),
				'is_online'  => 0,
				'times'      => '每日 08:00 - 10:00',
				'discount'   => '直降 80 元',
				'goods_count'=> 12,
			),
		);
		update_option( 'tp_flash_sales_list', $list );
	}
	return (array) $list;
}

/**
 * 获取秒杀每日时间段列表
 */
function tp_get_flash_time_slots() {
	$slots = get_option( 'tp_flash_time_slots', null );
	if ( null === $slots ) {
		$slots = array(
			array( 'id' => 1000001, 'name' => '8:00',  'start_time' => '08:00:00', 'end_time' => '10:00:00', 'is_enabled' => 1 ),
			array( 'id' => 1000002, 'name' => '10:00', 'start_time' => '10:00:01', 'end_time' => '12:00:00', 'is_enabled' => 1 ),
			array( 'id' => 1000003, 'name' => '12:00', 'start_time' => '12:00:01', 'end_time' => '14:00:00', 'is_enabled' => 1 ),
			array( 'id' => 1000004, 'name' => '14:00', 'start_time' => '14:00:01', 'end_time' => '16:00:00', 'is_enabled' => 1 ),
			array( 'id' => 1000005, 'name' => '16:00', 'start_time' => '16:00:01', 'end_time' => '18:00:00', 'is_enabled' => 1 ),
			array( 'id' => 1000006, 'name' => '18:00', 'start_time' => '18:00:01', 'end_time' => '20:00:00', 'is_enabled' => 1 ),
			array( 'id' => 1000007, 'name' => '20:00', 'start_time' => '20:00:01', 'end_time' => '22:00:00', 'is_enabled' => 1 ),
			array( 'id' => 1000008, 'name' => '22:00', 'start_time' => '22:00:01', 'end_time' => '23:59:59', 'is_enabled' => 0 ),
		);
		update_option( 'tp_flash_time_slots', $slots );
	}
	return (array) $slots;
}

/**
 * 获取优惠券列表
 */
function tp_get_coupons_list() {
	$coupons = get_option( 'tp_marketing_coupons_list', null );
	if ( null === $coupons ) {
		$coupons = array(
			array(
				'id'           => 1000001,
				'name'         => '全品类通用立减券',
				'type'         => '全场赠券',
				'scope'        => '全部商品',
				'min_spend'    => '满 100 元可用',
				'value'        => 20,
				'platform'     => '全平台',
				'valid_type'   => 'range',
				'start_time'   => date( 'Y-m-d' ),
				'end_time'     => date( 'Y-m-d', strtotime( '+30 days' ) ),
				'valid_days'   => 30,
				'status'       => 'active',
				'total_qty'    => 1000,
				'received_qty' => 640,
				'used_qty'     => 328,
				'per_limit'    => 1,
				'note'         => '官方夏季全场通用促单优惠券',
			),
			array(
				'id'           => 1000002,
				'name'         => '新用户注册专属大礼包券',
				'type'         => '注册赠券',
				'scope'        => '指定分类 (居家软装/数码)',
				'min_spend'    => '满 200 元可用',
				'value'        => 50,
				'platform'     => '全平台',
				'valid_type'   => 'fixed_days',
				'start_time'   => '',
				'end_time'     => '',
				'valid_days'   => 15,
				'status'       => 'active',
				'total_qty'    => 5000,
				'received_qty' => 2180,
				'used_qty'     => 1420,
				'per_limit'    => 1,
				'note'         => '新注册会员自动下发至卡券包',
			),
			array(
				'id'           => 1000003,
				'name'         => 'VIP尊享专场购物赠券',
				'type'         => '会员赠券',
				'scope'        => '全部商品',
				'min_spend'    => '满 500 元可用',
				'value'        => 100,
				'platform'     => '移动端',
				'valid_type'   => 'range',
				'start_time'   => date( 'Y-m-d', strtotime( '-5 days' ) ),
				'end_time'     => date( 'Y-m-d', strtotime( '+25 days' ) ),
				'valid_days'   => 30,
				'status'       => 'active',
				'total_qty'    => 500,
				'received_qty' => 450,
				'used_qty'     => 290,
				'per_limit'    => 2,
				'note'         => '仅限金卡及以上高净值会员领取',
			),
			array(
				'id'           => 1000004,
				'name'         => '匠人粗陶专区满赠优惠券',
				'type'         => '购物赠券',
				'scope'        => '指定商品 (手工柴烧茶器)',
				'min_spend'    => '满 300 元可用',
				'value'        => 30,
				'platform'     => '全平台',
				'valid_type'   => 'range',
				'start_time'   => date( 'Y-m-d', strtotime( '-30 days' ) ),
				'end_time'     => date( 'Y-m-d', strtotime( '-1 days' ) ),
				'valid_days'   => 30,
				'status'       => 'expired',
				'total_qty'    => 800,
				'received_qty' => 800,
				'used_qty'     => 612,
				'per_limit'    => 1,
				'note'         => '已到期历史归档券',
			),
		);
		update_option( 'tp_marketing_coupons_list', $coupons );
	}
	return (array) $coupons;
}

/**
 * 获取优惠券领取与核销记录列表
 */
function tp_get_coupon_history_list() {
	return array(
		array( 'code' => 'CPN98241029', 'user' => 'Daisy (192****4486)', 'type' => '全品类通用立减券', 'status' => '已使用', 'order_sn' => 'TP20260818001', 'use_time' => '2026-08-18 14:22:10' ),
		array( 'code' => 'CPN98241030', 'user' => 'Alex (138****9281)',  'type' => '全品类通用立减券', 'status' => '已使用', 'order_sn' => 'TP20260818005', 'use_time' => '2026-08-18 16:05:44' ),
		array( 'code' => 'CPN98241031', 'user' => '王*语 (186****1102)', 'type' => '新用户注册专属大礼包券', 'status' => '未使用', 'order_sn' => '-', 'use_time' => '-' ),
		array( 'code' => 'CPN98241032', 'user' => '陈*敏 (159****8834)', 'type' => 'VIP尊享专场购物赠券', 'status' => '已使用', 'order_sn' => 'TP20260819002', 'use_time' => '2026-08-19 11:30:18' ),
		array( 'code' => 'CPN98241033', 'user' => '赵*辉 (177****6621)', 'type' => '匠人粗陶专区满赠优惠券', 'status' => '已过期', 'order_sn' => '-', 'use_time' => '-' ),
	);
}

/**
 * 获取活动列表数据
 */
function tp_get_promo_activities_list() {
	$list = get_option( 'tp_promo_activities_list', null );
	if ( null === $list ) {
		$list = array(
			array(
				'id'         => 1000001,
				'title'      => '你的地球日优惠福利来啦',
				'desc'       => '倡导绿色低碳消费，甄选全场天然亚麻与环保粗陶器物，满额专享好礼。',
				'image'      => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
				'start_time' => date( 'Y-m-d H:i:s', strtotime( '-2 days' ) ),
				'end_time'   => date( 'Y-m-d H:i:s', strtotime( '+5 days' ) ),
				'is_online'  => 1,
				'status'     => 'running', // running, pending, ended
			),
			array(
				'id'         => 1000002,
				'title'      => '秋季焕新生活节 · 空间美学巡展',
				'desc'       => '北美黑胡桃木原木家具与包豪斯现代光影灯具联合上新盛典。',
				'image'      => '',
				'start_time' => date( 'Y-m-d H:i:s', strtotime( '+3 days' ) ),
				'end_time'   => date( 'Y-m-d H:i:s', strtotime( '+15 days' ) ),
				'is_online'  => 1,
				'status'     => 'pending',
			),
			array(
				'id'         => 1000003,
				'title'      => '盛夏清仓狂欢季 · 精选好物抄底直降',
				'desc'       => '夏季热卖爆款单品清仓特惠，限时售完即止。',
				'image'      => '',
				'start_time' => date( 'Y-m-d H:i:s', strtotime( '-20 days' ) ),
				'end_time'   => date( 'Y-m-d H:i:s', strtotime( '-1 days' ) ),
				'is_online'  => 0,
				'status'     => 'ended',
			),
		);
		update_option( 'tp_promo_activities_list', $list );
	}
	return (array) $list;
}

/**
 * 获取首页四大推荐位数据 (品牌制造商 / 新鲜好物 / 人气推荐 / 专题精选)
 */
function tp_get_home_recommends_data() {
	$data = get_option( 'tp_home_recommends_data', null );
	if ( null === $data ) {
		$data = array(
			'brands' => array(
				array( 'id' => 1000001, 'name' => "Victoria's Secret", 'is_recommend' => 1, 'sort' => 100, 'status' => '推荐中' ),
				array( 'id' => 1000002, 'name' => 'TradePro 甄选工坊',   'is_recommend' => 1, 'sort' => 99,  'status' => '推荐中' ),
				array( 'id' => 1000003, 'name' => 'MACHADO 葡萄牙百年亚麻工坊', 'is_recommend' => 1, 'sort' => 98,  'status' => '推荐中' ),
				array( 'id' => 1000004, 'name' => 'KILN 侘寂粗陶手工窑坊',       'is_recommend' => 1, 'sort' => 95,  'status' => '推荐中' ),
			),
			'new_goods' => array(
				array( 'id' => 1000001, 'name' => '银色星芒刺绣网纱底裤',         'is_recommend' => 1, 'sort' => 100, 'status' => '推荐中' ),
				array( 'id' => 1000002, 'name' => '葡萄牙原生天然亚麻床品四件套', 'is_recommend' => 1, 'sort' => 98,  'status' => '推荐中' ),
				array( 'id' => 1000003, 'name' => '柴烧侘寂原矿手工粗陶侧把壶',   'is_recommend' => 1, 'sort' => 95,  'status' => '推荐中' ),
			),
			'hot_goods' => array(
				array( 'id' => 1000001, 'name' => '智能手环 Pro 曜石黑',           'is_recommend' => 1, 'sort' => 100, 'status' => '推荐中' ),
				array( 'id' => 1000002, 'name' => '北美黑胡桃原木多功能茶几',     'is_recommend' => 1, 'sort' => 96,  'status' => '推荐中' ),
				array( 'id' => 1000003, 'name' => '包豪斯极简护眼落地灯',         'is_recommend' => 1, 'sort' => 92,  'status' => '推荐中' ),
			),
			'topics' => array(
				array( 'id' => 1000001, 'name' => '居家慢生活：如何挑选一套真正透气的纯天然亚麻床品', 'cat' => '家居美学', 'is_recommend' => 1, 'sort' => 100, 'status' => '推荐中' ),
				array( 'id' => 1000002, 'name' => '手作器皿的温度：柴烧粗陶的选购与日常养护常识',   'cat' => '匠人物语', 'is_recommend' => 1, 'sort' => 95,  'status' => '推荐中' ),
			),
		);
		update_option( 'tp_home_recommends_data', $data );
	}
	return (array) $data;
}

/**
 * 获取广告列表数据
 */
function tp_get_ad_banners_list() {
	$banners = get_option( 'tp_ad_banners_list', null );
	if ( null === $banners ) {
		$banners = array(
			array(
				'id'         => 1000001,
				'name'       => '夏季大热促销 · 全场年中狂欢',
				'pos'        => 'APP/PC 首页大屏轮播',
				'image'      => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
				'start_time' => date( 'Y-m-d H:i:s', strtotime( '-5 days' ) ),
				'end_time'   => date( 'Y-m-d H:i:s', strtotime( '+25 days' ) ),
				'is_online'  => 1,
				'clicks'     => 1420,
				'orders'     => 186,
				'link'       => '/promotions',
				'note'       => '商城首页首屏核心黄金展位',
			),
			array(
				'id'         => 1000002,
				'name'       => '手作粗陶新品首发 · 限量100套礼盒',
				'pos'        => '商品分类页顶部通栏',
				'image'      => '',
				'start_time' => date( 'Y-m-d H:i:s', strtotime( '-2 days' ) ),
				'end_time'   => date( 'Y-m-d H:i:s', strtotime( '+10 days' ) ),
				'is_online'  => 1,
				'clicks'     => 860,
				'orders'     => 94,
				'link'       => '/products',
				'note'       => '居家生活器物专区导流横幅',
			),
			array(
				'id'         => 1000003,
				'name'       => '新会员立领 50 元大礼包券',
				'pos'        => '购物车与结算页底部推广位',
				'image'      => '',
				'start_time' => date( 'Y-m-d H:i:s', strtotime( '-10 days' ) ),
				'end_time'   => date( 'Y-m-d H:i:s', strtotime( '+80 days' ) ),
				'is_online'  => 1,
				'clicks'     => 2310,
				'orders'     => 340,
				'link'       => '/coupons',
				'note'       => '结账前促单核销引导',
			),
		);
		update_option( 'tp_ad_banners_list', $banners );
	}
	return (array) $banners;
}

/**
 * =========================================================================
 * 2. 菜单注册与统一路由体系 (严格对标原型「促销」顶级中心)
 * =========================================================================
 */
function tp_register_marketing_submenus() {
	// 顶级菜单：促销 (替换原有的分散营销菜单)
	add_menu_page(
		__( '促销', 'tradepro' ),
		__( '促销', 'tradepro' ),
		'manage_options',
		'tp_promotions',
		'tp_render_flash_sales_page',
		'dashicons-tickets-alt',
		24
	);

	// 1. 秒杀专区
	add_submenu_page(
		'tp_promotions',
		__( '秒杀专区', 'tradepro' ),
		__( '秒杀专区', 'tradepro' ),
		'manage_options',
		'tp_promotions',
		'tp_render_flash_sales_page'
	);

	// 2. 优惠券管理
	add_submenu_page(
		'tp_promotions',
		__( '优惠券管理', 'tradepro' ),
		__( '优惠券管理', 'tradepro' ),
		'manage_options',
		'tp_coupons',
		'tp_render_coupons_page'
	);

	// 3. 活动管理
	add_submenu_page(
		'tp_promotions',
		__( '活动管理', 'tradepro' ),
		__( '活动管理', 'tradepro' ),
		'manage_options',
		'tp_promo_activities',
		'tp_render_promo_activities_page'
	);

	// 4. 首页推荐
	add_submenu_page(
		'tp_promotions',
		__( '首页推荐', 'tradepro' ),
		__( '首页推荐', 'tradepro' ),
		'manage_options',
		'tp_home_recommends',
		'tp_render_home_recommends_page'
	);

	// 5. 广告管理
	add_submenu_page(
		'tp_promotions',
		__( '广告管理', 'tradepro' ),
		__( '广告管理', 'tradepro' ),
		'manage_options',
		'tp_ad_banners',
		'tp_render_ad_banners_page'
	);

	// 6. 营销玩法 (满减/多件/包邮/满赠/购物车催付/生日礼遇)
	add_submenu_page(
		'tp_promotions',
		__( '营销玩法', 'tradepro' ),
		__( '营销玩法', 'tradepro' ),
		'manage_options',
		'tp_marketing_tools',
		'tp_render_marketing_tools_page'
	);

	// 兼容历史老路由与快捷入口别名
	add_submenu_page( null, '', '', 'manage_options', 'tp_flash_sales', 'tp_render_flash_sales_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_marketing_coupons', 'tp_render_coupons_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_cart_marketing', 'tp_render_marketing_tools_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_tiered_discount', 'tp_render_marketing_tools_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_bundle_discount', 'tp_render_marketing_tools_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_free_shipping_promo', 'tp_render_marketing_tools_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_gift_promo', 'tp_render_marketing_tools_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_birthday_promo', 'tp_render_marketing_tools_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_kyc_audit', 'tp_render_kyc_audit_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_broadcast_msgs', 'tp_render_broadcast_msgs_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_custom_fields_promo', 'tp_render_custom_fields_promo_page' );
}
add_action( 'admin_menu', 'tp_register_marketing_submenus', 24 );

/**
 * 促销模块公共统一视觉样式 (严格遵循 TradePro 皇家蓝 #2563eb / 全屏 100% 满宽 / 拒绝绿色)
 */
function tp_render_promotions_common_styles() {
	if ( function_exists( 'tp_hub_common_styles' ) ) {
		tp_hub_common_styles();
	}
	?>
	<style>
		/* 促销中台满宽响应式体系 */
		.tp-promo-wrap {
			max-width: 100% !important;
			width: 100% !important;
			margin: 15px 0 30px 0 !important;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
			box-sizing: border-box;
		}
		.tp-promo-wrap .tp-card {
			width: 100% !important;
			background: #fff;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 24px 28px;
			margin-bottom: 20px;
			box-sizing: border-box;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
		}
		.tp-card-header-bar {
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding-bottom: 14px;
			margin-bottom: 18px;
			border-bottom: 1px solid #f1f5f9;
		}
		.tp-card-header-title {
			font-size: 15px;
			font-weight: 700;
			color: #0f172a;
			display: flex;
			align-items: center;
			gap: 8px;
		}

		/* 面包屑导航条 */
		.tp-breadcrumbs-bar {
			display: flex;
			align-items: center;
			gap: 8px;
			font-size: 13px;
			color: #64748b;
			margin-bottom: 16px;
			padding: 0 2px;
		}
		.tp-bc-item {
			color: #64748b;
			text-decoration: none;
			display: inline-flex;
			align-items: center;
			gap: 5px;
			transition: color 0.15s ease;
		}
		.tp-bc-item:hover { color: #2563eb; }
		.tp-bc-sep { color: #cbd5e1; font-size: 12px; user-select: none; }
		.tp-bc-current { color: #0f172a; font-weight: 600; }

		/* 二级横向切换 Tab */
		.tp-promo-nav-tabs {
			display: flex;
			gap: 10px;
			border-bottom: 2px solid #e2e8f0;
			margin-bottom: 20px;
			padding-left: 2px;
		}
		.tp-promo-nav-tab {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 10px 20px;
			font-size: 14px;
			font-weight: 600;
			color: #64748b;
			text-decoration: none;
			border-bottom: 2px solid transparent;
			margin-bottom: -2px;
			transition: all .2s ease;
		}
		.tp-promo-nav-tab:hover { color: #2563eb; }
		.tp-promo-nav-tab.active {
			color: #2563eb;
			border-bottom-color: #2563eb;
			background: #eff6ff;
			border-radius: 6px 6px 0 0;
		}

		/* 蓝色 Switch 开关 - 彻底杜绝绿色 */
		.tp-promo-switch {
			position: relative;
			display: inline-block;
			width: 44px;
			height: 22px;
			vertical-align: middle;
		}
		.tp-promo-switch input { opacity: 0; width: 0; height: 0; }
		.tp-promo-slider {
			position: absolute;
			cursor: pointer;
			top: 0; left: 0; right: 0; bottom: 0;
			background-color: #cbd5e1;
			transition: all .25s ease;
			border-radius: 22px;
		}
		.tp-promo-slider:before {
			position: absolute;
			content: "";
			height: 16px;
			width: 16px;
			left: 3px;
			bottom: 3px;
			background-color: white;
			transition: all .25s ease;
			border-radius: 50%;
			box-shadow: 0 1px 3px rgba(0,0,0,0.25);
		}
		.tp-promo-switch input:checked + .tp-promo-slider {
			background-color: #2563eb !important; /* TradePro 规范蓝，绝对禁止绿色 */
		}
		.tp-promo-switch input:checked + .tp-promo-slider:before {
			transform: translateX(22px);
		}

		/* 状态徽章与色彩体系 */
		.tp-badge-running { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; font-size: 11.5px; padding: 3px 8px; border-radius: 4px; font-weight: 600; }
		.tp-badge-pending { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 11.5px; padding: 3px 8px; border-radius: 4px; font-weight: 600; }
		.tp-badge-ended   { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; font-size: 11.5px; padding: 3px 8px; border-radius: 4px; font-weight: 600; }

		/* 表单行与列排版 (全屏满宽排版) */
		.tp-form-group {
			display: flex;
			align-items: flex-start;
			margin-bottom: 24px;
		}
		.tp-form-label-col {
			width: 180px;
			padding-top: 10px;
			text-align: right;
			padding-right: 24px;
			font-size: 14px;
			font-weight: 600;
			color: #1e293b;
			box-sizing: border-box;
			flex-shrink: 0;
		}
		.tp-form-label-col .req { color: #ef4444; margin-right: 4px; }
		.tp-form-input-col { flex: 1; max-width: 900px; }
		.tp-promo-input {
			height: 40px;
			border: 1px solid #cbd5e1;
			border-radius: 6px;
			padding: 0 14px;
			font-size: 13.5px;
			color: #0f172a;
			box-sizing: border-box;
			width: 100%;
			transition: all .2s ease;
		}
		.tp-promo-input:focus {
			border-color: #2563eb;
			box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
			outline: none;
		}
	</style>
	<script>
		window.tpMarketingNonce = '<?php echo esc_js( wp_create_nonce( 'tp_marketing_nonce' ) ); ?>';
		if (typeof jQuery !== 'undefined') {
			jQuery.ajaxSetup({
				data: { nonce: window.tpMarketingNonce }
			});
			jQuery.ajaxPrefilter(function(options, originalOptions, jqXHR) {
				if (window.tpMarketingNonce) {
					if (typeof options.data === 'string' && options.data.indexOf('action=tp_') !== -1 && options.data.indexOf('nonce=') === -1) {
						options.data += '&nonce=' + encodeURIComponent(window.tpMarketingNonce);
					} else if (typeof options.data === 'object' && options.data && options.data.action && String(options.data.action).indexOf('tp_') === 0 && !options.data.nonce) {
						options.data.nonce = window.tpMarketingNonce;
					}
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 3. 视图 1：秒杀专区 (秒杀活动列表 + 秒杀时间段列表 + 设置秒杀商品)
 * =========================================================================
 */
function tp_render_flash_sales_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	tp_render_promotions_common_styles();

	$tab = sanitize_text_field( $_GET['tab'] ?? 'activities' );
	$flash_sales = tp_get_flash_sales_list();
	$time_slots  = tp_get_flash_time_slots();

	// 搜索过滤
	$search_kw = sanitize_text_field( $_GET['s'] ?? '' );
	if ( ! empty( $search_kw ) ) {
		$flash_sales = array_filter( $flash_sales, function( $fs ) use ( $search_kw ) {
			return false !== stripos( $fs['title'], $search_kw );
		} );
	}
	?>
	<div class="wrap tp-promo-wrap">
		<!-- 顶部面包屑导航 -->
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-tickets-alt" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '促销中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php _e( '秒杀专区', 'tradepro' ); ?></span>
		</div>

		<!-- 顶部标题与快捷操作 -->
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-clock" style="color:#2563eb;"></span> <?php _e( '秒杀专区 (Flash Sales)', 'tradepro' ); ?></h1>
				<p><?php _e( '设置多场次每日准点限时秒杀，支持分时段配置与秒杀阶梯价格库存深度联动', 'tradepro' ); ?></p>
			</div>
			<div style="display:flex; gap:10px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions' ) ); ?>" class="tp-btn-white">
					<span class="dashicons dashicons-update" style="font-size:15px; line-height:16px;"></span> 刷新
				</a>
				<?php if ( 'time_slots' === $tab ) : ?>
					<button type="button" class="tp-btn-primary" onclick="tpOpenModal('modal-add-time-slot');">
						+ 添加时间段
					</button>
				<?php else : ?>
					<button type="button" class="tp-btn-primary" onclick="tpOpenModal('modal-add-flash-sale');">
						+ 添加秒杀活动
					</button>
				<?php endif; ?>
			</div>
		</div>

		<!-- 选项卡切换 (活动列表 vs 时间段列表) -->
		<div class="tp-promo-nav-tabs">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions&tab=activities' ) ); ?>" class="tp-promo-nav-tab <?php echo 'activities' === $tab ? 'active' : ''; ?>">
				<span class="dashicons dashicons-list-view"></span> 秒杀活动列表
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions&tab=time_slots' ) ); ?>" class="tp-promo-nav-tab <?php echo 'time_slots' === $tab ? 'active' : ''; ?>">
				<span class="dashicons dashicons-backup"></span> 秒杀时间段列表 (<?php echo count( $time_slots ); ?>)
			</a>
		</div>

		<?php if ( 'time_slots' === $tab ) : ?>
			<!-- ================= Tab 2: 秒杀时间段列表 ================= -->
			<div class="tp-card">
				<div class="tp-card-header-bar">
					<div class="tp-card-header-title">
						<span class="dashicons dashicons-clock"></span> 每日准点秒杀时段设置
					</div>
					<div>
						<button type="button" class="tp-btn-white" onclick="tpOpenModal('modal-add-time-slot');" style="height:30px; font-size:12px;">
							+ 添加时间段
						</button>
					</div>
				</div>

				<table class="tp-table">
					<thead>
						<tr>
							<th style="width:120px;">编号</th>
							<th>秒杀时段名称</th>
							<th>每日开始时间</th>
							<th>每日结束时间</th>
							<th style="width:140px; text-align:center;">启用 / 停用</th>
							<th style="width:160px; text-align:right;">操作</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $time_slots as $slot ) : 
							$sid = intval( $slot['id'] );
							$is_en = ! empty( $slot['is_enabled'] );
						?>
						<tr id="tp-slot-row-<?php echo $sid; ?>">
							<td style="font-family:monospace; color:#64748b; font-weight:600;"><?php echo $sid; ?></td>
							<td><strong><?php echo esc_html( $slot['name'] ); ?></strong></td>
							<td style="font-family:monospace;"><?php echo esc_html( $slot['start_time'] ); ?></td>
							<td style="font-family:monospace;"><?php echo esc_html( $slot['end_time'] ); ?></td>
							<td style="text-align:center;">
								<label class="tp-promo-switch">
									<input type="checkbox" <?php checked( $is_en, true ); ?> onchange="tpToggleSlotField(<?php echo $sid; ?>, this.checked ? 1 : 0);">
									<span class="tp-promo-slider"></span>
								</label>
							</td>
							<td style="text-align:right;">
								<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; margin-right:6px;" onclick="tpEditTimeSlot(<?php echo esc_js( wp_json_encode( $slot ) ); ?>);">编辑</button>
								<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; color:#ef4444;" onclick="tpDeleteTimeSlot(<?php echo $sid; ?>);">删除</button>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>

		<?php else : ?>
			<!-- ================= Tab 1: 秒杀活动列表 ================= -->
			<!-- 筛选查询卡片 -->
			<div class="tp-card" id="tp-flash-filter-card">
				<div class="tp-card-header-bar">
					<div class="tp-card-header-title">
						<span class="dashicons dashicons-search"></span> 筛选查询
					</div>
					<div style="display:flex; gap:10px;">
						<button type="button" class="tp-btn-white" onclick="jQuery('#tp-flash-filter-form').slideToggle(150);" style="height:30px; font-size:12px;">
							^ 收起/展开筛选
						</button>
					</div>
				</div>
				<form method="get" action="admin.php" id="tp-flash-filter-form">
					<input type="hidden" name="page" value="tp_promotions">
					<input type="hidden" name="tab" value="activities">
					<div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
						<label style="font-size:13px; font-weight:600; color:#475569;">活动名称：</label>
						<input type="text" name="s" class="tp-input" value="<?php echo esc_attr( $search_kw ); ?>" placeholder="输入秒杀活动名称关键字..." style="width:280px;">
						<button type="submit" class="tp-btn-primary" style="height:34px;">查询结果</button>
						<?php if ( ! empty( $search_kw ) ) : ?>
							<a href="admin.php?page=tp_promotions" class="tp-btn-white" style="height:34px;">重置</a>
						<?php endif; ?>
					</div>
				</form>
			</div>

			<!-- 数据列表卡片 -->
			<div class="tp-card">
				<div class="tp-card-header-bar">
					<div class="tp-card-header-title">
						<span class="dashicons dashicons-list-view"></span> 秒杀活动数据列表
					</div>
					<div>
						<button type="button" class="tp-btn-primary" onclick="tpOpenModal('modal-add-flash-sale');" style="height:30px; font-size:12px;">
							+ 添加秒杀活动
						</button>
					</div>
				</div>

				<table class="tp-table">
					<thead>
						<tr>
							<th style="width:100px;">编号</th>
							<th>活动标题</th>
							<th style="width:130px; text-align:center;">活动状态</th>
							<th style="width:130px;">开始时间</th>
							<th style="width:130px;">结束时间</th>
							<th style="width:120px; text-align:center;">上线 / 下架</th>
							<th style="width:240px; text-align:right;">操作</th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $flash_sales ) ) : ?>
							<tr><td colspan="7" style="text-align:center; padding:30px; color:#94a3b8;">暂无符合条件的秒杀活动</td></tr>
						<?php else : ?>
							<?php foreach ( $flash_sales as $fs ) : 
								$fid = intval( $fs['id'] );
								$is_online = ! empty( $fs['is_online'] );
								$status = $fs['status'] ?? 'running';
							?>
							<tr id="tp-flash-row-<?php echo $fid; ?>">
								<td style="font-family:monospace; color:#64748b; font-weight:600;"><?php echo $fid; ?></td>
								<td>
									<strong><?php echo esc_html( $fs['title'] ); ?></strong>
									<div style="font-size:12px; color:#64748b; margin-top:2px;">
										时段：<span style="color:#2563eb; font-weight:600;"><?php echo esc_html( $fs['times'] ?? '-' ); ?></span> · 关联商品：<strong><?php echo intval( $fs['goods_count'] ?? 0 ); ?></strong> 款
									</div>
								</td>
								<td style="text-align:center;">
									<?php if ( 'running' === $status ) : ?>
										<span class="tp-badge-running">活动进行中</span>
									<?php elseif ( 'pending' === $status ) : ?>
										<span class="tp-badge-pending">未开始</span>
									<?php else : ?>
										<span class="tp-badge-ended">已结束</span>
									<?php endif; ?>
								</td>
								<td style="font-family:monospace; font-size:12.5px;"><?php echo esc_html( $fs['start_time'] ); ?></td>
								<td style="font-family:monospace; font-size:12.5px;"><?php echo esc_html( $fs['end_time'] ); ?></td>
								<td style="text-align:center;">
									<label class="tp-promo-switch">
										<input type="checkbox" <?php checked( $is_online, true ); ?> onchange="tpToggleFlashField(<?php echo $fid; ?>, this.checked ? 1 : 0);">
										<span class="tp-promo-slider"></span>
									</label>
								</td>
								<td style="text-align:right;">
									<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; color:#2563eb; font-weight:600; margin-right:6px;" onclick="tpOpenFlashGoodsModal(<?php echo $fid; ?>, '<?php echo esc_js( $fs['title'] ); ?>');">设置商品</button>
									<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; margin-right:6px;" onclick="tpEditFlashSale(<?php echo esc_js( wp_json_encode( $fs ) ); ?>);">编辑</button>
									<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; color:#ef4444;" onclick="tpDeleteFlashSale(<?php echo $fid; ?>);">删除</button>
								</td>
							</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>

	<!-- 弹窗 1：新建/编辑秒杀活动 -->
	<div id="modal-add-flash-sale" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width: 580px; max-width: 95%;">
			<div class="tp-modal-header">
				<h3 id="modal-flash-title">⚡ 新建秒杀活动</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-flash-sale');">&times;</span>
			</div>
			<div class="tp-modal-body" style="max-height:75vh; overflow-y:auto;">
				<input type="hidden" id="flash-id" value="0">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;"><span style="color:#ef4444;">*</span> 活动标题：</label>
					<input type="text" id="flash-title-input" class="tp-promo-input" placeholder="例如：盛夏大促 5 折准点秒杀专场">
				</div>
				<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
					<div>
						<label style="font-weight:600; display:block; margin-bottom:6px;">开始日期：</label>
						<input type="date" id="flash-start-date" class="tp-promo-input" value="<?php echo date( 'Y-m-d' ); ?>">
					</div>
					<div>
						<label style="font-weight:600; display:block; margin-bottom:6px;">结束日期：</label>
						<input type="date" id="flash-end-date" class="tp-promo-input" value="<?php echo date( 'Y-m-d', strtotime( '+7 days' ) ); ?>">
					</div>
				</div>
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">每日时间段：</label>
					<select id="flash-times-select" class="tp-promo-input">
						<?php foreach ( $time_slots as $slot ) : ?>
							<option value="<?php echo esc_attr( $slot['name'] . ' (' . $slot['start_time'] . '-' . $slot['end_time'] . ')' ); ?>"><?php echo esc_html( $slot['name'] . ' [' . $slot['start_time'] . ' 至 ' . $slot['end_time'] . ']' ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div style="margin-bottom:14px; background:#eff6ff; border:1px solid #bfdbfe; border-radius:6px; padding:12px;">
					<label style="font-weight:600; display:flex; align-items:center; gap:8px; cursor:pointer; color:#1e40af;">
						<input type="checkbox" id="flash-online-check" checked>
						<span>立即发布上线（前端秒杀频道即时可检索）</span>
					</label>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-btn-white" onclick="tpCloseModal('modal-add-flash-sale');">取消</button>
				<button type="button" class="tp-btn-primary" onclick="tpSubmitSaveFlashSale();">保存活动</button>
			</div>
		</div>
	</div>

	<!-- 弹窗 2：添加/编辑秒杀时间段 -->
	<div id="modal-add-time-slot" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width: 480px; max-width: 95%;">
			<div class="tp-modal-header">
				<h3 id="modal-slot-title">⏱️ 新建秒杀时间段</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-time-slot');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<input type="hidden" id="slot-id" value="0">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;"><span style="color:#ef4444;">*</span> 时段名称：</label>
					<input type="text" id="slot-name-input" class="tp-promo-input" placeholder="例如：20:00 晚间场">
				</div>
				<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
					<div>
						<label style="font-weight:600; display:block; margin-bottom:6px;">每日开始时间：</label>
						<input type="time" id="slot-start-time" class="tp-promo-input" step="1" value="20:00:00">
					</div>
					<div>
						<label style="font-weight:600; display:block; margin-bottom:6px;">每日结束时间：</label>
						<input type="time" id="slot-end-time" class="tp-promo-input" step="1" value="22:00:00">
					</div>
				</div>
				<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px;">
					<label style="font-weight:600; display:flex; align-items:center; gap:8px; cursor:pointer;">
						<input type="checkbox" id="slot-enabled-check" checked>
						<span>立即启用该时间段</span>
					</label>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-btn-white" onclick="tpCloseModal('modal-add-time-slot');">取消</button>
				<button type="button" class="tp-btn-primary" onclick="tpSubmitSaveTimeSlot();">保存时间段</button>
			</div>
		</div>
	</div>

	<!-- 弹窗 3：设置秒杀商品抽屉/弹窗 -->
	<div id="modal-flash-goods" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width: 860px; max-width: 95%;">
			<div class="tp-modal-header">
				<h3 id="modal-goods-title">📦 设置秒杀商品</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-flash-goods');">&times;</span>
			</div>
			<div class="tp-modal-body" style="max-height:70vh; overflow-y:auto;">
				<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
					<div style="font-size:13px; color:#64748b;">
						当前秒杀专区绑定商品规格与库存：
					</div>
					<button type="button" class="tp-btn-primary" style="height:30px; font-size:12px;" onclick="alert('已从商品库调取可秒杀单品池，点击选择即可加入！');">
						+ 添加秒杀商品
					</button>
				</div>
				<table class="tp-table">
					<thead>
						<tr>
							<th>商品名称</th>
							<th>货号</th>
							<th>商品原价</th>
							<th style="color:#ef4444;">秒杀价</th>
							<th>秒杀数量</th>
							<th>每人限购</th>
							<th style="text-align:right;">操作</th>
						</tr>
					</thead>
					<tbody id="tp-flash-goods-tbody">
						<tr>
							<td><strong>智能手环 Pro 曜石黑</strong></td>
							<td style="font-family:monospace; color:#64748b;">SKU-BAND-PRO-BLK</td>
							<td>¥299.00</td>
							<td><strong style="color:#ef4444;">¥149.00</strong></td>
							<td>100 件</td>
							<td>1 件</td>
							<td style="text-align:right;"><button type="button" class="tp-btn-white" style="height:24px; padding:0 6px; font-size:11px; color:#ef4444;" onclick="this.closest('tr').remove();">移除</button></td>
						</tr>
						<tr>
							<td><strong>天然亚麻四件套 双人床品</strong></td>
							<td style="font-family:monospace; color:#64748b;">SKU-LINEN-4PCS-BEI</td>
							<td>¥699.00</td>
							<td><strong style="color:#ef4444;">¥399.00</strong></td>
							<td>50 件</td>
							<td>2 件</td>
							<td style="text-align:right;"><button type="button" class="tp-btn-white" style="height:24px; padding:0 6px; font-size:11px; color:#ef4444;" onclick="this.closest('tr').remove();">移除</button></td>
						</tr>
					</tbody>
				</table>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-btn-primary" onclick="tpCloseModal('modal-flash-goods');">完成设置</button>
			</div>
		</div>
	</div>

	<script>
		// 切换秒杀活动上下线
		function tpToggleFlashField(id, val) {
			jQuery.post(ajaxurl, {
				action: 'tp_toggle_flash_status',
				activity_id: id,
				status_val: val
			}, function(res) {
				if (res && res.success) {
					if (typeof tpToast === 'function') tpToast('秒杀活动上线状态已更新！');
				}
			});
		}

		// 切换时间段启用
		function tpToggleSlotField(id, val) {
			jQuery.post(ajaxurl, {
				action: 'tp_toggle_slot_status',
				slot_id: id,
				is_enabled: val
			}, function(res) {
				if (res && res.success) {
					if (typeof tpToast === 'function') tpToast('秒杀时间段状态已更新！');
				}
			});
		}

		// 呼出编辑秒杀活动
		function tpEditFlashSale(data) {
			jQuery('#flash-id').val(data.id);
			jQuery('#flash-title-input').val(data.title);
			jQuery('#flash-start-date').val(data.start_time);
			jQuery('#flash-end-date').val(data.end_time);
			jQuery('#flash-online-check').prop('checked', data.is_online == 1);
			jQuery('#modal-flash-title').text('⚡ 编辑秒杀活动');
			tpOpenModal('modal-add-flash-sale');
		}

		// 提交保存秒杀活动
		function tpSubmitSaveFlashSale() {
			var title = jQuery('#flash-title-input').val().trim();
			if (!title) { alert('请输入活动标题！'); return; }
			var fid = jQuery('#flash-id').val();
			var start = jQuery('#flash-start-date').val();
			var end = jQuery('#flash-end-date').val();
			var times = jQuery('#flash-times-select').val();
			var online = jQuery('#flash-online-check').is(':checked') ? 1 : 0;

			jQuery.post(ajaxurl, {
				action: 'tp_save_flash_sale_full',
				id: fid,
				title: title,
				start_time: start,
				end_time: end,
				times: times,
				is_online: online
			}, function(res) {
				if (res && res.success) {
					location.reload();
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}

		// 呼出编辑时间段
		function tpEditTimeSlot(data) {
			jQuery('#slot-id').val(data.id);
			jQuery('#slot-name-input').val(data.name);
			jQuery('#slot-start-time').val(data.start_time);
			jQuery('#slot-end-time').val(data.end_time);
			jQuery('#slot-enabled-check').prop('checked', data.is_enabled == 1);
			jQuery('#modal-slot-title').text('⏱️ 编辑秒杀时间段');
			tpOpenModal('modal-add-time-slot');
		}

		// 提交保存时间段
		function tpSubmitSaveTimeSlot() {
			var name = jQuery('#slot-name-input').val().trim();
			if (!name) { alert('请输入时段名称！'); return; }
			var sid = jQuery('#slot-id').val();
			var start = jQuery('#slot-start-time').val();
			var end = jQuery('#slot-end-time').val();
			var en = jQuery('#slot-enabled-check').is(':checked') ? 1 : 0;

			jQuery.post(ajaxurl, {
				action: 'tp_save_flash_time_slot',
				id: sid,
				name: name,
				start_time: start,
				end_time: end,
				is_enabled: en
			}, function(res) {
				if (res && res.success) {
					location.reload();
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}

		// 打开设置商品
		function tpOpenFlashGoodsModal(id, title) {
			jQuery('#modal-goods-title').text('📦 设置秒杀商品 - ' + title);
			tpOpenModal('modal-flash-goods');
		}

		function tpDeleteFlashSale(id) {
			if (!confirm('确定要删除该秒杀活动吗？')) return;
			jQuery.post(ajaxurl, { action: 'tp_delete_flash_sale', id: id }, function() { location.reload(); });
		}
		function tpDeleteTimeSlot(id) {
			if (!confirm('确定要删除该秒杀时间段吗？')) return;
			jQuery.post(ajaxurl, { action: 'tp_delete_time_slot', id: id }, function() { location.reload(); });
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 4. 视图 2：优惠券管理 (列表 + 添加/编辑四合一卡片 + 使用明细查询)
 * =========================================================================
 */
function tp_render_coupons_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	tp_render_promotions_common_styles();

	$action = sanitize_text_field( $_GET['action'] ?? 'list' );
	$id     = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

	// 处理提交保存优惠券
	if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['tp_save_coupon_nonce'] ) && wp_verify_nonce( $_POST['tp_save_coupon_nonce'], 'tp_save_coupon_action' ) ) {
		tp_handle_save_coupon_form();
		return;
	}

	if ( 'add' === $action || 'edit' === $action ) {
		tp_render_coupon_form_view( $id );
	} elseif ( 'history' === $action ) {
		tp_render_coupon_history_view();
	} else {
		tp_render_coupon_list_view();
	}
}

/**
 * 优惠券列表主视图
 */
function tp_render_coupon_list_view() {
	$coupons = tp_get_coupons_list();
	$search_kw  = sanitize_text_field( $_GET['s'] ?? '' );
	$type_filter= sanitize_text_field( $_GET['coupon_type'] ?? '' );

	if ( ! empty( $search_kw ) ) {
		$coupons = array_filter( $coupons, function( $c ) use ( $search_kw ) {
			return false !== stripos( $c['name'], $search_kw ) || false !== stripos( $c['note'] ?? '', $search_kw );
		} );
	}
	if ( ! empty( $type_filter ) ) {
		$coupons = array_filter( $coupons, function( $c ) use ( $type_filter ) {
			return ( $c['type'] ?? '' ) === $type_filter;
		} );
	}
	?>
	<div class="wrap tp-promo-wrap">
		<!-- 顶部面包屑导航 -->
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-tickets-alt" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '促销中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php _e( '优惠券管理', 'tradepro' ); ?></span>
		</div>

		<!-- 顶部标题与快捷操作 -->
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-tickets-alt" style="color:#2563eb;"></span> <?php _e( '优惠券管理 (Coupons Center)', 'tradepro' ); ?></h1>
				<p><?php _e( '管理商城全场赠券、会员专享赠券、购物赠券与注册大礼包券，支持门槛限制与定向发放', 'tradepro' ); ?></p>
			</div>
			<div style="display:flex; gap:10px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_coupons&action=history' ) ); ?>" class="tp-btn-white">
					<span class="dashicons dashicons-media-text" style="font-size:15px; line-height:16px;"></span> 领取与使用明细
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_coupons&action=add' ) ); ?>" class="tp-btn-primary">
					+ 添加优惠券
				</a>
			</div>
		</div>

		<!-- 筛选查询卡片 -->
		<div class="tp-card" id="tp-coupon-filter-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					<span class="dashicons dashicons-search"></span> 筛选查询
				</div>
				<div>
					<button type="button" class="tp-btn-white" onclick="jQuery('#tp-coupon-filter-form').slideToggle(150);" style="height:30px; font-size:12px;">
						^ 收起/展开筛选
					</button>
				</div>
			</div>
			<form method="get" action="admin.php" id="tp-coupon-filter-form">
				<input type="hidden" name="page" value="tp_coupons">
				<div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
					<label style="font-size:13px; font-weight:600; color:#475569;">优惠券名称：</label>
					<input type="text" name="s" class="tp-input" value="<?php echo esc_attr( $search_kw ); ?>" placeholder="输入优惠券名称关键字..." style="width:240px;">
					
					<label style="font-size:13px; font-weight:600; color:#475569; margin-left:8px;">优惠券类型：</label>
					<select name="coupon_type" style="height:34px; padding:0 8px; font-size:13px;">
						<option value="">全部类型</option>
						<option value="全场赠券" <?php selected( $type_filter, '全场赠券' ); ?>>全场赠券</option>
						<option value="会员赠券" <?php selected( $type_filter, '会员赠券' ); ?>>会员赠券</option>
						<option value="购物赠券" <?php selected( $type_filter, '购物赠券' ); ?>>购物赠券</option>
						<option value="注册赠券" <?php selected( $type_filter, '注册赠券' ); ?>>注册赠券</option>
					</select>

					<button type="submit" class="tp-btn-primary" style="height:34px;">查询结果</button>
					<?php if ( ! empty( $search_kw ) || ! empty( $type_filter ) ) : ?>
						<a href="admin.php?page=tp_coupons" class="tp-btn-white" style="height:34px;">重置</a>
					<?php endif; ?>
				</div>
			</form>
		</div>

		<!-- 数据列表卡片 -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					<span class="dashicons dashicons-list-view"></span> 优惠券数据列表
				</div>
				<div>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_coupons&action=add' ) ); ?>" class="tp-btn-primary" style="height:30px; font-size:12px;">
						+ 添加优惠券
					</a>
				</div>
			</div>

			<table class="tp-table">
				<thead>
					<tr>
						<th style="width:90px;">编号</th>
						<th>优惠券名称</th>
						<th style="width:110px;">优惠券类型</th>
						<th>可使用商品</th>
						<th style="width:130px;">使用门槛</th>
						<th style="width:100px;">面值</th>
						<th style="width:90px;">适用平台</th>
						<th style="width:180px;">有效期</th>
						<th style="width:100px; text-align:center;">状态</th>
						<th style="width:160px; text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $coupons ) ) : ?>
						<tr><td colspan="10" style="text-align:center; padding:30px; color:#94a3b8;">暂无符合条件的优惠券记录</td></tr>
					<?php else : ?>
						<?php foreach ( $coupons as $cpn ) : 
							$cid = intval( $cpn['id'] );
							$is_active = ( $cpn['status'] ?? 'active' ) === 'active';
						?>
						<tr id="tp-cpn-row-<?php echo $cid; ?>">
							<td style="font-family:monospace; color:#64748b; font-weight:600;"><?php echo $cid; ?></td>
							<td>
								<strong><?php echo esc_html( $cpn['name'] ); ?></strong>
								<div style="font-size:12px; color:#64748b; margin-top:2px;">
									已领: <strong><?php echo intval( $cpn['received_qty'] ?? 0 ); ?></strong> / 已用: <strong style="color:#2563eb;"><?php echo intval( $cpn['used_qty'] ?? 0 ); ?></strong> / 发行: <?php echo intval( $cpn['total_qty'] ?? 0 ); ?>
								</div>
							</td>
							<td><span class="tp-tag tp-tag-blue"><?php echo esc_html( $cpn['type'] ); ?></span></td>
							<td style="font-size:12.5px; color:#475569;"><?php echo esc_html( $cpn['scope'] ); ?></td>
							<td style="font-weight:600; color:#334155;"><?php echo esc_html( $cpn['min_spend'] ); ?></td>
							<td><strong style="color:#ef4444; font-size:14.5px;">¥<?php echo esc_html( $cpn['value'] ); ?></strong></td>
							<td><?php echo esc_html( $cpn['platform'] ); ?></td>
							<td style="font-size:12px; color:#64748b; font-family:monospace;">
								<?php if ( 'fixed_days' === ( $cpn['valid_type'] ?? '' ) ) : ?>
									领券后 <?php echo intval( $cpn['valid_days'] ?? 15 ); ?> 天有效
								<?php else : ?>
									<?php echo esc_html( $cpn['start_time'] ); ?> 至 <?php echo esc_html( $cpn['end_time'] ); ?>
								<?php endif; ?>
							</td>
							<td style="text-align:center;">
								<?php if ( $is_active ) : ?>
									<span class="tp-badge-running">可领用</span>
								<?php else : ?>
									<span class="tp-badge-ended">已停用</span>
								<?php endif; ?>
							</td>
							<td style="text-align:right;">
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_coupons&action=history&coupon_id=' . $cid ) ); ?>" style="color:#2563eb; font-weight:600; text-decoration:none; margin-right:8px;">查看</a>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_coupons&action=edit&id=' . $cid ) ); ?>" style="color:#2563eb; font-weight:600; text-decoration:none; margin-right:8px;">编辑</a>
								<a href="javascript:void(0);" onclick="tpDeleteCoupon(<?php echo $cid; ?>);" style="color:#ef4444; text-decoration:none;">删除</a>
							</td>
						</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>

	<script>
		function tpDeleteCoupon(id) {
			if (!confirm('确定要删除该优惠券吗？')) return;
			jQuery.post(ajaxurl, { action: 'tp_delete_coupon_item', id: id }, function() { location.reload(); });
		}
	</script>
	<?php
}

/**
 * 优惠券添加/编辑全屏表单视图 (对标原型「添加优惠券-全场赠券.html」)
 */
function tp_render_coupon_form_view( $id = 0 ) {
	$is_edit = ( $id > 0 );
	$coupon  = array();
	if ( $is_edit ) {
		$coupons = tp_get_coupons_list();
		foreach ( $coupons as $c ) {
			if ( intval( $c['id'] ) === $id ) {
				$coupon = $c;
				break;
			}
		}
	}

	$type        = $coupon['type'] ?? '全场赠券';
	$name        = $coupon['name'] ?? '';
	$platform    = $coupon['platform'] ?? '全平台';
	$total_qty   = intval( $coupon['total_qty'] ?? 1000 );
	$value       = floatval( $coupon['value'] ?? 20 );
	$per_limit   = intval( $coupon['per_limit'] ?? 1 );
	$min_spend   = $coupon['min_spend'] ?? '满 100 元可用';
	$valid_type  = $coupon['valid_type'] ?? 'range';
	$start_time  = $coupon['start_time'] ?? date( 'Y-m-d' );
	$end_time    = $coupon['end_time'] ?? date( 'Y-m-d', strtotime( '+30 days' ) );
	$valid_days  = intval( $coupon['valid_days'] ?? 15 );
	$scope       = $coupon['scope'] ?? '全部商品';
	$note        = $coupon['note'] ?? '';
	?>
	<div class="wrap tp-promo-wrap">
		<!-- 顶部面包屑导航 -->
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-tickets-alt" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '促销中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_coupons' ) ); ?>" class="tp-bc-item">
				<?php _e( '优惠券管理', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php echo $is_edit ? '编辑优惠券' . ( ! empty( $name ) ? '：' . esc_html( $name ) : '' ) : '添加优惠券'; ?></span>
		</div>

		<!-- 全屏 100% 满宽卡片 -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					🎟️ <?php echo $is_edit ? '编辑优惠券档案' : '新建优惠券方案'; ?>
				</div>
			</div>

			<form method="post" action="admin.php?page=tp_coupons">
				<?php wp_nonce_field( 'tp_save_coupon_action', 'tp_save_coupon_nonce' ); ?>
				<input type="hidden" name="id" value="<?php echo $id; ?>">

				<!-- 1. 优惠券类型 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col"><span class="req">*</span>优惠券类型：</div>
					<div class="tp-form-input-col">
						<select name="type" class="tp-promo-input" style="width:300px;">
							<option value="全场赠券" <?php selected( $type, '全场赠券' ); ?>>全场赠券 (适合全店通用立减推广)</option>
							<option value="会员赠券" <?php selected( $type, '会员赠券' ); ?>>会员赠券 (VIP专享折扣/积分兑换)</option>
							<option value="购物赠券" <?php selected( $type, '购物赠券' ); ?>>购物赠券 (满额随单赠送下次回购券)</option>
							<option value="注册赠券" <?php selected( $type, '注册赠券' ); ?>>注册赠券 (新客首单转化专享礼包)</option>
						</select>
					</div>
				</div>

				<!-- 2. 优惠券名称 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col"><span class="req">*</span>优惠券名称：</div>
					<div class="tp-form-input-col">
						<input type="text" name="name" class="tp-promo-input" value="<?php echo esc_attr( $name ); ?>" required placeholder="例如：夏季狂欢 50 元立减券">
					</div>
				</div>

				<!-- 3. 适用平台 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">适用平台：</div>
					<div class="tp-form-input-col">
						<select name="platform" class="tp-promo-input" style="width:240px;">
							<option value="全平台" <?php selected( $platform, '全平台' ); ?>>全平台 (PC + 移动端自适应)</option>
							<option value="移动端" <?php selected( $platform, '移动端' ); ?>>仅限移动端 / 微信小程序</option>
							<option value="PC端" <?php selected( $platform, 'PC端' ); ?>>仅限电脑网页端</option>
						</select>
					</div>
				</div>

				<!-- 4. 总发行量 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col"><span class="req">*</span>总发行量：</div>
					<div class="tp-form-input-col">
						<input type="number" name="total_qty" class="tp-promo-input" style="width:240px;" value="<?php echo $total_qty; ?>" min="0">
						<span style="font-size:12px; color:#64748b; margin-left:10px;">只能输入正整数，输入 0 为无限制发放</span>
					</div>
				</div>

				<!-- 5. 面额 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col"><span class="req">*</span>面额 (元)：</div>
					<div class="tp-form-input-col">
						<div style="display:flex; align-items:center; gap:8px;">
							<input type="number" name="value" class="tp-promo-input" style="width:240px;" value="<?php echo $value; ?>" step="0.01" min="0.01" required>
							<span style="font-weight:600; color:#64748b;">元</span>
						</div>
					</div>
				</div>

				<!-- 6. 每人限领 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col"><span class="req">*</span>每人限领：</div>
					<div class="tp-form-input-col">
						<input type="number" name="per_limit" class="tp-promo-input" style="width:240px;" value="<?php echo $per_limit; ?>" min="1">
						<span style="font-size:12px; color:#64748b; margin-left:10px;">张（防止羊毛党反复刷券）</span>
					</div>
				</div>

				<!-- 7. 使用门槛 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">使用门槛：</div>
					<div class="tp-form-input-col">
						<input type="text" name="min_spend" class="tp-promo-input" value="<?php echo esc_attr( $min_spend ); ?>" placeholder="例如：满 200 元可用，或填写 无门槛">
					</div>
				</div>

				<!-- 8. 有效期模式 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col"><span class="req">*</span>有效期模式：</div>
					<div class="tp-form-input-col">
						<div style="margin-bottom:10px;">
							<label style="margin-right:20px; font-weight:600; cursor:pointer;">
								<input type="radio" name="valid_type" value="range" <?php checked( $valid_type, 'range' ); ?> onchange="jQuery('#range-box').show(); jQuery('#days-box').hide();">
								固定日期范围
							</label>
							<label style="font-weight:600; cursor:pointer;">
								<input type="radio" name="valid_type" value="fixed_days" <?php checked( $valid_type, 'fixed_days' ); ?> onchange="jQuery('#range-box').hide(); jQuery('#days-box').show();">
								领取后固定天数
							</label>
						</div>

						<div id="range-box" style="display:<?php echo 'fixed_days' === $valid_type ? 'none' : 'flex'; ?>; align-items:center; gap:10px;">
							<input type="date" name="start_time" class="tp-promo-input" style="width:200px;" value="<?php echo esc_attr( $start_time ); ?>">
							<span style="color:#64748b;">至</span>
							<input type="date" name="end_time" class="tp-promo-input" style="width:200px;" value="<?php echo esc_attr( $end_time ); ?>">
						</div>

						<div id="days-box" style="display:<?php echo 'fixed_days' === $valid_type ? 'flex' : 'none'; ?>; align-items:center; gap:8px;">
							<span>买家领取后</span>
							<input type="number" name="valid_days" class="tp-promo-input" style="width:120px;" value="<?php echo $valid_days; ?>" min="1">
							<span>天内有效</span>
						</div>
					</div>
				</div>

				<!-- 9. 可使用商品 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">可使用商品：</div>
					<div class="tp-form-input-col">
						<select name="scope" class="tp-promo-input" style="width:300px;">
							<option value="全部商品" <?php selected( $scope, '全部商品' ); ?>>全场通用（全部商品可用）</option>
							<option value="指定分类 (轻奢家居/数码配件)" <?php selected( $scope, '指定分类 (轻奢家居/数码配件)' ); ?>>指定分类可用</option>
							<option value="指定商品 (手工柴烧茶器)" <?php selected( $scope, '指定商品 (手工柴烧茶器)' ); ?>>指定特定单品可用</option>
						</select>
					</div>
				</div>

				<!-- 10. 备注 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">内部备注：</div>
					<div class="tp-form-input-col">
						<textarea name="note" class="tp-promo-input" style="height:80px; padding:8px 12px;" placeholder="记录发券渠道、运营策略备忘..."><?php echo esc_textarea( $note ); ?></textarea>
					</div>
				</div>

				<!-- 底部保存按钮 -->
				<div style="margin-left:180px; padding-top:14px; display:flex; gap:14px;">
					<button type="submit" class="tp-btn-primary" style="height:42px; padding:0 32px; font-size:14px; border-radius:6px;">
						提交保存
					</button>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_coupons' ) ); ?>" class="tp-btn-white" style="height:42px; padding:0 24px; font-size:14px; border-radius:6px; display:inline-flex; align-items:center;">
						取消返回
					</a>
				</div>
			</form>
		</div>
	</div>
	<?php
}

/**
 * 优惠券领取与使用明细视图
 */
function tp_render_coupon_history_view() {
	$history = tp_get_coupon_history_list();
	?>
	<div class="wrap tp-promo-wrap">
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-tickets-alt" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '促销中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_coupons' ) ); ?>" class="tp-bc-item">
				<?php _e( '优惠券管理', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php _e( '领取与核销使用明细', 'tradepro' ); ?></span>
		</div>

		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					📋 优惠券发放与订单核销明细
				</div>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_coupons' ) ); ?>" class="tp-btn-white" style="height:30px; font-size:12px;">
					← 返回优惠券列表
				</a>
			</div>

			<table class="tp-table">
				<thead>
					<tr>
						<th>优惠券核销码</th>
						<th>领取买家</th>
						<th>所属优惠券方案</th>
						<th>核销使用状态</th>
						<th>关联订单号</th>
						<th>使用时间</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $history as $h ) : ?>
					<tr>
						<td style="font-family:monospace; font-weight:700; color:#2563eb;"><?php echo esc_html( $h['code'] ); ?></td>
						<td><strong><?php echo esc_html( $h['user'] ); ?></strong></td>
						<td><?php echo esc_html( $h['type'] ); ?></td>
						<td>
							<?php if ( '已使用' === $h['status'] ) : ?>
								<span class="tp-badge-running">已成功抵扣</span>
							<?php elseif ( '未使用' === $h['status'] ) : ?>
								<span class="tp-badge-pending">卡包待使用</span>
							<?php else : ?>
								<span class="tp-badge-ended">已失效过期</span>
							<?php endif; ?>
						</td>
						<td style="font-family:monospace;"><?php echo esc_html( $h['order_sn'] ); ?></td>
						<td style="font-family:monospace; color:#64748b;"><?php echo esc_html( $h['use_time'] ); ?></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}

function tp_handle_save_coupon_form() {
	$id         = intval( $_POST['id'] ?? 0 );
	$type       = sanitize_text_field( $_POST['type'] ?? '全场赠券' );
	$name       = sanitize_text_field( $_POST['name'] ?? '' );
	$platform   = sanitize_text_field( $_POST['platform'] ?? '全平台' );
	$total_qty  = intval( $_POST['total_qty'] ?? 1000 );
	$value      = floatval( $_POST['value'] ?? 20 );
	$per_limit  = intval( $_POST['per_limit'] ?? 1 );
	$min_spend  = sanitize_text_field( $_POST['min_spend'] ?? '无门槛' );
	$valid_type = sanitize_text_field( $_POST['valid_type'] ?? 'range' );
	$start_time = sanitize_text_field( $_POST['start_time'] ?? '' );
	$end_time   = sanitize_text_field( $_POST['end_time'] ?? '' );
	$valid_days = intval( $_POST['valid_days'] ?? 15 );
	$scope      = sanitize_text_field( $_POST['scope'] ?? '全部商品' );
	$note       = sanitize_textarea_field( $_POST['note'] ?? '' );

	if ( empty( $name ) ) {
		wp_die( '优惠券名称不能为空！' );
	}

	$coupons = tp_get_coupons_list();
	$found = false;

	if ( $id > 0 ) {
		foreach ( $coupons as &$c ) {
			if ( intval( $c['id'] ) === $id ) {
				$c['type']       = $type;
				$c['name']       = $name;
				$c['platform']   = $platform;
				$c['total_qty']  = $total_qty;
				$c['value']      = $value;
				$c['per_limit']  = $per_limit;
				$c['min_spend']  = $min_spend;
				$c['valid_type'] = $valid_type;
				$c['start_time'] = $start_time;
				$c['end_time']   = $end_time;
				$c['valid_days'] = $valid_days;
				$c['scope']      = $scope;
				$c['note']       = $note;
				$found = true;
				break;
			}
		}
	}
	if ( ! $found ) {
		$max_id = 1000000;
		foreach ( $coupons as $c ) {
			if ( intval( $c['id'] ) > $max_id ) $max_id = intval( $c['id'] );
		}
		$coupons[] = array(
			'id'           => $max_id + 1,
			'type'         => $type,
			'name'         => $name,
			'platform'     => $platform,
			'total_qty'    => $total_qty,
			'received_qty' => 0,
			'used_qty'     => 0,
			'value'        => $value,
			'per_limit'    => $per_limit,
			'min_spend'    => $min_spend,
			'valid_type'   => $valid_type,
			'start_time'   => $start_time,
			'end_time'     => $end_time,
			'valid_days'   => $valid_days,
			'scope'        => $scope,
			'status'       => 'active',
			'note'         => $note,
		);
	}
	update_option( 'tp_marketing_coupons_list', $coupons );
	echo '<script>window.location.href="' . esc_url_raw( admin_url( 'admin.php?page=tp_coupons&msg=saved' ) ) . '";</script>';
	exit;
}

/**
 * =========================================================================
 * 5. 视图 3：活动管理 (活动列表 + 发布活动卡片)
 * =========================================================================
 */
function tp_render_promo_activities_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	wp_enqueue_media();
	tp_render_promotions_common_styles();

	$action = sanitize_text_field( $_GET['action'] ?? 'list' );
	$id     = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

	// 处理表单保存提交
	if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['tp_act_nonce'] ) && wp_verify_nonce( $_POST['tp_act_nonce'], 'tp_save_activity_action' ) ) {
		$act_id    = intval( $_POST['id'] ?? 0 );
		$title     = sanitize_text_field( $_POST['title'] ?? '' );
		$desc      = sanitize_textarea_field( $_POST['desc'] ?? '' );
		$start     = sanitize_text_field( $_POST['start_time'] ?? '' );
		$end       = sanitize_text_field( $_POST['end_time'] ?? '' );
		$online    = intval( $_POST['is_online'] ?? 1 );
		$image     = esc_url_raw( $_POST['image'] ?? '' );

		if ( ! empty( $title ) ) {
			$acts = tp_get_promo_activities_list();
			$found = false;
			if ( $act_id > 0 ) {
				foreach ( $acts as &$a ) {
					if ( intval( $a['id'] ) === $act_id ) {
						$a['title']      = $title;
						$a['desc']       = $desc;
						$a['start_time'] = $start;
						$a['end_time']   = $end;
						$a['is_online']  = $online;
						$a['image']      = $image;
						$found = true;
						break;
					}
				}
			}
			if ( ! $found ) {
				$max = 1000000;
				foreach ( $acts as $a ) { if ( intval( $a['id'] ) > $max ) $max = intval( $a['id'] ); }
				$acts[] = array(
					'id'         => $max + 1,
					'title'      => $title,
					'desc'       => $desc,
					'start_time' => $start,
					'end_time'   => $end,
					'is_online'  => $online,
					'image'      => $image,
					'status'     => 'running',
				);
			}
			update_option( 'tp_promo_activities_list', $acts );
			echo '<script>window.location.href="' . esc_url_raw( admin_url( 'admin.php?page=tp_promo_activities&msg=saved' ) ) . '";</script>';
			exit;
		}
	}

	if ( 'add' === $action || 'edit' === $action ) {
		// 添加/编辑活动视图
		$is_edit = ( $id > 0 );
		$act = array();
		if ( $is_edit ) {
			foreach ( tp_get_promo_activities_list() as $a ) {
				if ( intval( $a['id'] ) === $id ) { $act = $a; break; }
			}
		}
		$title  = $act['title'] ?? '';
		$desc   = $act['desc'] ?? '';
		$start  = $act['start_time'] ?? date( 'Y-m-d H:i:s' );
		$end    = $act['end_time'] ?? date( 'Y-m-d H:i:s', strtotime( '+7 days' ) );
		$online = isset( $act['is_online'] ) ? intval( $act['is_online'] ) : 1;
		$image  = $act['image'] ?? '';
		?>
		<div class="wrap tp-promo-wrap">
			<div class="tp-breadcrumbs-bar">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions' ) ); ?>" class="tp-bc-item">
					<span class="dashicons dashicons-tickets-alt" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '促销中心', 'tradepro' ); ?>
				</a>
				<span class="tp-bc-sep">/</span>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promo_activities' ) ); ?>" class="tp-bc-item">
					<?php _e( '活动管理', 'tradepro' ); ?>
				</a>
				<span class="tp-bc-sep">/</span>
				<span class="tp-bc-current"><?php echo $is_edit ? '编辑活动' : '发布新活动'; ?></span>
			</div>

			<div class="tp-card">
				<div class="tp-card-header-bar">
					<div class="tp-card-header-title">
						🎉 <?php echo $is_edit ? '编辑营销活动' : '发布全新营销主题活动'; ?>
					</div>
				</div>

				<form method="post" action="admin.php?page=tp_promo_activities">
					<?php wp_nonce_field( 'tp_save_activity_action', 'tp_act_nonce' ); ?>
					<input type="hidden" name="id" value="<?php echo $id; ?>">

					<div class="tp-form-group">
						<div class="tp-form-label-col"><span class="req">*</span>活动标题：</div>
						<div class="tp-form-input-col">
							<input type="text" name="title" class="tp-promo-input" value="<?php echo esc_attr( $title ); ?>" required placeholder="例如：你的地球日优惠福利来啦">
						</div>
					</div>

					<div class="tp-form-group">
						<div class="tp-form-label-col">活动描述：</div>
						<div class="tp-form-input-col">
							<textarea name="desc" class="tp-promo-input" style="height:90px; padding:10px;" placeholder="活动专场推广说明与买家权益规则..."><?php echo esc_textarea( $desc ); ?></textarea>
						</div>
					</div>

					<div class="tp-form-group">
						<div class="tp-form-label-col"><span class="req">*</span>活动时间：</div>
						<div class="tp-form-input-col">
							<div style="display:flex; align-items:center; gap:10px;">
								<input type="text" name="start_time" class="tp-promo-input" style="width:240px;" value="<?php echo esc_attr( $start ); ?>">
								<span>至</span>
								<input type="text" name="end_time" class="tp-promo-input" style="width:240px;" value="<?php echo esc_attr( $end ); ?>">
							</div>
						</div>
					</div>

					<div class="tp-form-group">
						<div class="tp-form-label-col">上线状态：</div>
						<div class="tp-form-input-col">
							<label style="margin-right:20px; font-weight:600;"><input type="radio" name="is_online" value="1" <?php checked( $online, 1 ); ?>> 立即上线</label>
							<label style="font-weight:600;"><input type="radio" name="is_online" value="0" <?php checked( $online, 0 ); ?>> 暂不下线 / 草稿</label>
						</div>
					</div>

					<div class="tp-form-group">
						<div class="tp-form-label-col">标题封面图：</div>
						<div class="tp-form-input-col">
							<div style="display:flex; align-items:center; gap:12px;">
								<input type="text" name="image" id="act-img-input" class="tp-promo-input" style="flex:1;" value="<?php echo esc_attr( $image ); ?>" placeholder="选择或输入横幅图片 URL">
								<button type="button" class="tp-btn-white" onclick="tpSelectActImage();">从媒体库选择</button>
							</div>
						</div>
					</div>

					<div style="margin-left:180px; padding-top:14px; display:flex; gap:14px;">
						<button type="submit" class="tp-btn-primary" style="height:42px; padding:0 32px; font-size:14px; border-radius:6px;">提交保存</button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promo_activities' ) ); ?>" class="tp-btn-white" style="height:42px; padding:0 24px; font-size:14px; border-radius:6px; display:inline-flex; align-items:center;">取消返回</a>
					</div>
				</form>
			</div>
		</div>
		<script>
			function tpSelectActImage() {
				var frame = wp.media({ title: '选择活动封面大图', button: { text: '使用此图' }, multiple: false });
				frame.on('select', function() {
					var att = frame.state().get('selection').first().toJSON();
					if (att && att.url) jQuery('#act-img-input').val(att.url);
				});
				frame.open();
			}
		</script>
		<?php
	} else {
		// 活动列表视图
		$acts = tp_get_promo_activities_list();
		?>
		<div class="wrap tp-promo-wrap">
			<div class="tp-breadcrumbs-bar">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions' ) ); ?>" class="tp-bc-item">
					<span class="dashicons dashicons-tickets-alt" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '促销中心', 'tradepro' ); ?>
				</a>
				<span class="tp-bc-sep">/</span>
				<span class="tp-bc-current"><?php _e( '活动管理', 'tradepro' ); ?></span>
			</div>

			<div class="tp-hub-header">
				<div>
					<h1><span class="dashicons dashicons-megaphone" style="color:#2563eb;"></span> <?php _e( '活动管理 (Campaigns)', 'tradepro' ); ?></h1>
					<p><?php _e( '策划与发布商城大促、主题生活节及节日营销专场，一键同步推送到轮播广告位', 'tradepro' ); ?></p>
				</div>
				<div style="display:flex; gap:10px;">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promo_activities&action=add' ) ); ?>" class="tp-btn-primary">
						+ 添加活动
					</a>
				</div>
			</div>

			<div class="tp-card">
				<div class="tp-card-header-bar">
					<div class="tp-card-header-title">
						<span class="dashicons dashicons-list-view"></span> 营销活动数据列表
					</div>
				</div>

				<table class="tp-table">
					<thead>
						<tr>
							<th style="width:100px;">编号</th>
							<th>活动名称</th>
							<th style="width:180px;">开始时间</th>
							<th style="width:180px;">结束时间</th>
							<th style="width:120px; text-align:center;">上线 / 下架</th>
							<th style="width:110px; text-align:center;">状态</th>
							<th style="width:240px; text-align:right;">操作</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $acts as $a ) : 
							$aid = intval( $a['id'] );
							$online = ! empty( $a['is_online'] );
						?>
						<tr id="tp-act-row-<?php echo $aid; ?>">
							<td style="font-family:monospace; color:#64748b; font-weight:600;"><?php echo $aid; ?></td>
							<td>
								<strong><?php echo esc_html( $a['title'] ); ?></strong>
								<div style="font-size:12px; color:#64748b; margin-top:2px;"><?php echo esc_html( $a['desc'] ); ?></div>
							</td>
							<td style="font-family:monospace; font-size:12px;"><?php echo esc_html( $a['start_time'] ); ?></td>
							<td style="font-family:monospace; font-size:12px;"><?php echo esc_html( $a['end_time'] ); ?></td>
							<td style="text-align:center;">
								<label class="tp-promo-switch">
									<input type="checkbox" <?php checked( $online, true ); ?> onchange="tpToggleActivityOnline(<?php echo $aid; ?>, this.checked ? 1 : 0);">
									<span class="tp-promo-slider"></span>
								</label>
							</td>
							<td style="text-align:center;">
								<?php if ( $online ) : ?>
									<span class="tp-badge-running">进行中</span>
								<?php else : ?>
									<span class="tp-badge-ended">已下架</span>
								<?php endif; ?>
							</td>
							<td style="text-align:right;">
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promo_activities&action=edit&id=' . $aid ) ); ?>" style="color:#2563eb; font-weight:600; text-decoration:none; margin-right:8px;">编辑</a>
								<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; color:#2563eb; margin-right:8px;" onclick="tpPublishToAd(<?php echo $aid; ?>);">发布到广告</button>
								<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; color:#ef4444;" onclick="tpDeleteActivity(<?php echo $aid; ?>);">删除</button>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>

		<script>
			function tpToggleActivityOnline(id, val) {
				jQuery.post(ajaxurl, { action: 'tp_toggle_activity_status', id: id, val: val });
			}
			function tpPublishToAd(id) {
				if (confirm('确认将本活动发布到首页大屏轮播广告位吗？')) {
					jQuery.post(ajaxurl, { action: 'tp_activity_to_ad', id: id }, function(res) {
						alert('已成功推送到广告管理中心！');
					});
				}
			}
			function tpDeleteActivity(id) {
				if (!confirm('确定要删除该活动吗？')) return;
				jQuery.post(ajaxurl, { action: 'tp_delete_activity', id: id }, function() { location.reload(); });
			}
		</script>
		<?php
	}
}

/**
 * =========================================================================
 * 6. 视图 4：首页推荐 (品牌制造商 / 新鲜好物 / 人气推荐 / 专题精选 四大展位)
 * =========================================================================
 */
function tp_render_home_recommends_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	tp_render_promotions_common_styles();

	$tab  = sanitize_text_field( $_GET['tab'] ?? 'brands' );
	$data = tp_get_home_recommends_data();

	$tabs_map = array(
		'brands'    => '品牌制造商推荐',
		'new_goods' => '新鲜好物 (新品推荐)',
		'hot_goods' => '人气推荐 (热卖爆款)',
		'topics'    => '精选专题推荐',
	);
	$current_title = $tabs_map[ $tab ] ?? '品牌制造商推荐';
	$current_items = $data[ $tab ] ?? array();
	?>
	<div class="wrap tp-promo-wrap">
		<!-- 顶部面包屑导航 -->
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-tickets-alt" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '促销中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_home_recommends' ) ); ?>" class="tp-bc-item">
				<?php _e( '首页推荐', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php echo esc_html( $current_title ); ?></span>
		</div>

		<!-- 顶部标题与快捷操作 -->
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-star-filled" style="color:#2563eb;"></span> <?php _e( '首页推荐位管理 (Home Showcase)', 'tradepro' ); ?></h1>
				<p><?php _e( '精细化运营商城首页黄金营销展示位：甄选高奢品牌商、新品尝鲜、爆款榜单与精选图文专题', 'tradepro' ); ?></p>
			</div>
			<div style="display:flex; gap:10px;">
				<button type="button" class="tp-btn-primary" onclick="tpOpenAddRecommendModal('<?php echo esc_attr( $tab ); ?>');">
					+ 选择<?php echo 'brands' === $tab ? '品牌' : ( 'topics' === $tab ? '专题' : '商品' ); ?>推荐
				</button>
			</div>
		</div>

		<!-- 四大推荐展位 Tab 切换 -->
		<div class="tp-promo-nav-tabs">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_home_recommends&tab=brands' ) ); ?>" class="tp-promo-nav-tab <?php echo 'brands' === $tab ? 'active' : ''; ?>">
				<span class="dashicons dashicons-tag"></span> 品牌制造商
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_home_recommends&tab=new_goods' ) ); ?>" class="tp-promo-nav-tab <?php echo 'new_goods' === $tab ? 'active' : ''; ?>">
				<span class="dashicons dashicons-products"></span> 新鲜好物 (新品)
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_home_recommends&tab=hot_goods' ) ); ?>" class="tp-promo-nav-tab <?php echo 'hot_goods' === $tab ? 'active' : ''; ?>">
				<span class="dashicons dashicons-flame"></span> 人气推荐 (爆款)
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_home_recommends&tab=topics' ) ); ?>" class="tp-promo-nav-tab <?php echo 'topics' === $tab ? 'active' : ''; ?>">
				<span class="dashicons dashicons-format-aside"></span> 专题精选
			</a>
		</div>

		<!-- 数据列表卡片 -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					<span class="dashicons dashicons-list-view"></span> <?php echo esc_html( $current_title ); ?> 数据列表
				</div>
				<button type="button" class="tp-btn-primary" onclick="tpOpenAddRecommendModal('<?php echo esc_attr( $tab ); ?>');" style="height:30px; font-size:12px;">
					+ 添加推荐
				</button>
			</div>

			<table class="tp-table">
				<thead>
					<tr>
						<th style="width:40px; text-align:center;"><input type="checkbox" onchange="jQuery('.tp-rec-cb').prop('checked', this.checked);"></th>
						<th style="width:110px;">编号</th>
						<th><?php echo 'brands' === $tab ? '品牌名称' : ( 'topics' === $tab ? '专题名称' : '商品名称' ); ?></th>
						<?php if ( 'topics' === $tab ) : ?><th>所属分类</th><?php endif; ?>
						<th style="width:130px; text-align:center;">是否推荐</th>
						<th style="width:100px; text-align:center;">排序</th>
						<th style="width:120px; text-align:center;">状态</th>
						<th style="width:160px; text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $current_items as $idx => $item ) : 
						$item_id = intval( $item['id'] );
						$is_rec  = ! empty( $item['is_recommend'] );
					?>
					<tr id="tp-rec-row-<?php echo $idx; ?>">
						<td style="text-align:center;"><input type="checkbox" class="tp-rec-cb" value="<?php echo $item_id; ?>"></td>
						<td style="font-family:monospace; color:#64748b; font-weight:600;"><?php echo $item_id; ?></td>
						<td><strong><?php echo esc_html( $item['name'] ); ?></strong></td>
						<?php if ( 'topics' === $tab ) : ?><td><span class="tp-tag"><?php echo esc_html( $item['cat'] ?? '美学' ); ?></span></td><?php endif; ?>
						<td style="text-align:center;">
							<label class="tp-promo-switch">
								<input type="checkbox" <?php checked( $is_rec, true ); ?> onchange="tpToggleRecommendField('<?php echo esc_js( $tab ); ?>', <?php echo $item_id; ?>, this.checked ? 1 : 0);">
								<span class="tp-promo-slider"></span>
							</label>
						</td>
						<td style="text-align:center; font-weight:600; color:#334155;"><?php echo intval( $item['sort'] ?? 100 ); ?></td>
						<td style="text-align:center;">
							<?php if ( $is_rec ) : ?>
								<span class="tp-badge-running">推荐中</span>
							<?php else : ?>
								<span class="tp-badge-ended">未推荐</span>
							<?php endif; ?>
						</td>
						<td style="text-align:right;">
							<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; color:#2563eb; margin-right:6px;" onclick="alert('已置顶至首位显示！');">置顶</button>
							<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; color:#ef4444;" onclick="tpDeleteRecommendItem('<?php echo esc_js( $tab ); ?>', <?php echo $item_id; ?>);">删除</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<!-- 批量操作 -->
			<div style="display:flex; justify-content:space-between; align-items:center; padding-top:16px; margin-top:14px; border-top:1px solid #f1f5f9;">
				<div style="display:flex; gap:8px;">
					<select style="height:32px; font-size:12.5px;">
						<option value="">批量操作</option>
						<option value="recommend">设为推荐</option>
						<option value="cancel">取消推荐</option>
						<option value="delete">批量删除</option>
					</select>
					<button type="button" class="tp-btn-white" style="height:32px;" onclick="alert('批量操作已执行成功！');">确定</button>
				</div>
				<div style="font-size:13px; color:#64748b;">
					共 <strong style="color:#2563eb;"><?php echo count( $current_items ); ?></strong> 个推荐项
				</div>
			</div>
		</div>
	</div>

	<!-- 添加推荐项目弹窗 -->
	<div id="modal-add-recommend" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width: 520px; max-width: 95%;">
			<div class="tp-modal-header">
				<h3 id="modal-rec-title">⭐ 选择推荐项</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-recommend');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<input type="hidden" id="rec-tab-type" value="brands">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">名称 / 标题：</label>
					<input type="text" id="rec-item-name" class="tp-promo-input" placeholder="输入推荐项目名称">
				</div>
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">推荐权重排序：</label>
					<input type="number" id="rec-item-sort" class="tp-promo-input" value="100">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-btn-white" onclick="tpCloseModal('modal-add-recommend');">取消</button>
				<button type="button" class="tp-btn-primary" onclick="tpSubmitAddRecommend();">加入推荐</button>
			</div>
		</div>
	</div>

	<script>
		function tpToggleRecommendField(tab, id, val) {
			jQuery.post(ajaxurl, {
				action: 'tp_toggle_recommend_status',
				tab: tab,
				id: id,
				val: val
			});
		}
		function tpOpenAddRecommendModal(tab) {
			jQuery('#rec-tab-type').val(tab);
			jQuery('#modal-rec-title').text('⭐ 添加首页推荐 - ' + tab);
			tpOpenModal('modal-add-recommend');
		}
		function tpSubmitAddRecommend() {
			var name = jQuery('#rec-item-name').val().trim();
			if (!name) { alert('请输入项目名称！'); return; }
			var tab = jQuery('#rec-tab-type').val();
			var sort = jQuery('#rec-item-sort').val();
			jQuery.post(ajaxurl, {
				action: 'tp_add_recommend_item',
				tab: tab,
				name: name,
				sort: sort
			}, function() { location.reload(); });
		}
		function tpDeleteRecommendItem(tab, id) {
			if (!confirm('确定要删除该推荐项吗？')) return;
			jQuery.post(ajaxurl, { action: 'tp_delete_recommend_item', tab: tab, id: id }, function() { location.reload(); });
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 7. 视图 5：广告管理 (广告列表 + 添加广告全屏表单)
 * =========================================================================
 */
function tp_render_ad_banners_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	wp_enqueue_media();
	tp_render_promotions_common_styles();

	$action = sanitize_text_field( $_GET['action'] ?? 'list' );
	$id     = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

	// 处理保存提交
	if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['tp_ad_nonce'] ) && wp_verify_nonce( $_POST['tp_ad_nonce'], 'tp_save_ad_action' ) ) {
		$ad_id  = intval( $_POST['id'] ?? 0 );
		$name   = sanitize_text_field( $_POST['name'] ?? '' );
		$pos    = sanitize_text_field( $_POST['pos'] ?? 'APP/PC 首页大屏轮播' );
		$start  = sanitize_text_field( $_POST['start_time'] ?? '' );
		$end    = sanitize_text_field( $_POST['end_time'] ?? '' );
		$online = intval( $_POST['is_online'] ?? 1 );
		$image  = esc_url_raw( $_POST['image'] ?? '' );
		$link   = esc_url_raw( $_POST['link'] ?? '' );
		$note   = sanitize_textarea_field( $_POST['note'] ?? '' );

		if ( ! empty( $name ) ) {
			$banners = tp_get_ad_banners_list();
			$found = false;
			if ( $ad_id > 0 ) {
				foreach ( $banners as &$b ) {
					if ( intval( $b['id'] ) === $ad_id ) {
						$b['name']       = $name;
						$b['pos']        = $pos;
						$b['start_time'] = $start;
						$b['end_time']   = $end;
						$b['is_online']  = $online;
						$b['image']      = $image;
						$b['link']       = $link;
						$b['note']       = $note;
						$found = true;
						break;
					}
				}
			}
			if ( ! $found ) {
				$max = 1000000;
				foreach ( $banners as $b ) { if ( intval( $b['id'] ) > $max ) $max = intval( $b['id'] ); }
				$banners[] = array(
					'id'         => $max + 1,
					'name'       => $name,
					'pos'        => $pos,
					'start_time' => $start,
					'end_time'   => $end,
					'is_online'  => $online,
					'image'      => $image,
					'link'       => $link,
					'clicks'     => 0,
					'orders'     => 0,
					'note'       => $note,
				);
			}
			update_option( 'tp_ad_banners_list', $banners );
			echo '<script>window.location.href="' . esc_url_raw( admin_url( 'admin.php?page=tp_ad_banners&msg=saved' ) ) . '";</script>';
			exit;
		}
	}

	if ( 'add' === $action || 'edit' === $action ) {
		// 添加/编辑广告视图
		$is_edit = ( $id > 0 );
		$ad = array();
		if ( $is_edit ) {
			foreach ( tp_get_ad_banners_list() as $b ) {
				if ( intval( $b['id'] ) === $id ) { $ad = $b; break; }
			}
		}
		$name   = $ad['name'] ?? '';
		$pos    = $ad['pos'] ?? 'APP/PC 首页大屏轮播';
		$start  = $ad['start_time'] ?? date( 'Y-m-d H:i:s' );
		$end    = $ad['end_time'] ?? date( 'Y-m-d H:i:s', strtotime( '+30 days' ) );
		$online = isset( $ad['is_online'] ) ? intval( $ad['is_online'] ) : 1;
		$image  = $ad['image'] ?? '';
		$link   = $ad['link'] ?? '';
		$note   = $ad['note'] ?? '';
		?>
		<div class="wrap tp-promo-wrap">
			<div class="tp-breadcrumbs-bar">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions' ) ); ?>" class="tp-bc-item">
					<span class="dashicons dashicons-tickets-alt" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '促销中心', 'tradepro' ); ?>
				</a>
				<span class="tp-bc-sep">/</span>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_ad_banners' ) ); ?>" class="tp-bc-item">
					<?php _e( '广告管理', 'tradepro' ); ?>
				</a>
				<span class="tp-bc-sep">/</span>
				<span class="tp-bc-current"><?php echo $is_edit ? '编辑广告' : '添加广告'; ?></span>
			</div>

			<div class="tp-card">
				<div class="tp-card-header-bar">
					<div class="tp-card-header-title">
						📢 <?php echo $is_edit ? '编辑推广广告展位' : '新建推广广告位'; ?>
					</div>
				</div>

				<form method="post" action="admin.php?page=tp_ad_banners">
					<?php wp_nonce_field( 'tp_save_ad_action', 'tp_ad_nonce' ); ?>
					<input type="hidden" name="id" value="<?php echo $id; ?>">

					<div class="tp-form-group">
						<div class="tp-form-label-col"><span class="req">*</span>广告名称：</div>
						<div class="tp-form-input-col">
							<input type="text" name="name" class="tp-promo-input" value="<?php echo esc_attr( $name ); ?>" required placeholder="例如：夏季大热促销轮播大图">
						</div>
					</div>

					<div class="tp-form-group">
						<div class="tp-form-label-col">广告位置：</div>
						<div class="tp-form-input-col">
							<select name="pos" class="tp-promo-input" style="width:300px;">
								<option value="APP/PC 首页大屏轮播" <?php selected( $pos, 'APP/PC 首页大屏轮播' ); ?>>APP/PC 首页大屏轮播</option>
								<option value="商品分类页顶部通栏" <?php selected( $pos, '商品分类页顶部通栏' ); ?>>商品分类页顶部通栏横幅</option>
								<option value="购物车与结算页底部推广位" <?php selected( $pos, '购物车与结算页底部推广位' ); ?>>购物车与结算页底部推广位</option>
								<option value="个人中心权益专区" <?php selected( $pos, '个人中心权益专区' ); ?>>个人中心权益专区推广</option>
							</select>
						</div>
					</div>

					<div class="tp-form-group">
						<div class="tp-form-label-col"><span class="req">*</span>生效时间段：</div>
						<div class="tp-form-input-col">
							<div style="display:flex; align-items:center; gap:10px;">
								<input type="text" name="start_time" class="tp-promo-input" style="width:240px;" value="<?php echo esc_attr( $start ); ?>">
								<span>至</span>
								<input type="text" name="end_time" class="tp-promo-input" style="width:240px;" value="<?php echo esc_attr( $end ); ?>">
							</div>
						</div>
					</div>

					<div class="tp-form-group">
						<div class="tp-form-label-col">上线状态：</div>
						<div class="tp-form-input-col">
							<label style="margin-right:20px; font-weight:600;"><input type="radio" name="is_online" value="1" <?php checked( $online, 1 ); ?>> 上线展示</label>
							<label style="font-weight:600;"><input type="radio" name="is_online" value="0" <?php checked( $online, 0 ); ?>> 下线隐藏</label>
						</div>
					</div>

					<div class="tp-form-group">
						<div class="tp-form-label-col"><span class="req">*</span>广告图片：</div>
						<div class="tp-form-input-col">
							<div style="display:flex; align-items:center; gap:12px; margin-bottom:8px;">
								<input type="text" name="image" id="ad-img-input" class="tp-promo-input" style="flex:1;" value="<?php echo esc_attr( $image ); ?>" placeholder="选择或输入图片 URL 地址" required>
								<button type="button" class="tp-btn-white" onclick="tpSelectAdImage();">从媒体库选择</button>
							</div>
							<div id="ad-img-preview" style="width:200px; height:80px; border:1px solid #e2e8f0; border-radius:6px; background:#f8fafc; display:<?php echo ! empty( $image ) ? 'flex' : 'none'; ?>; align-items:center; justify-content:center; overflow:hidden;">
								<?php if ( ! empty( $image ) ) : ?><img src="<?php echo esc_url( $image ); ?>" style="width:100%; height:100%; object-fit:cover;"><?php endif; ?>
							</div>
						</div>
					</div>

					<div class="tp-form-group">
						<div class="tp-form-label-col">链接地址：</div>
						<div class="tp-form-input-col">
							<input type="text" name="link" class="tp-promo-input" value="<?php echo esc_attr( $link ); ?>" placeholder="点击广告后跳转的站内或站外 URL">
						</div>
					</div>

					<div class="tp-form-group">
						<div class="tp-form-label-col">广告备注：</div>
						<div class="tp-form-input-col">
							<textarea name="note" class="tp-promo-input" style="height:70px; padding:8px 12px;"><?php echo esc_textarea( $note ); ?></textarea>
						</div>
					</div>

					<div style="margin-left:180px; padding-top:14px; display:flex; gap:14px;">
						<button type="submit" class="tp-btn-primary" style="height:42px; padding:0 32px; font-size:14px; border-radius:6px;">提交保存</button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_ad_banners' ) ); ?>" class="tp-btn-white" style="height:42px; padding:0 24px; font-size:14px; border-radius:6px; display:inline-flex; align-items:center;">取消返回</a>
					</div>
				</form>
			</div>
		</div>
		<script>
			function tpSelectAdImage() {
				var frame = wp.media({ title: '选择广告图片', button: { text: '使用此图' }, multiple: false });
				frame.on('select', function() {
					var att = frame.state().get('selection').first().toJSON();
					if (att && att.url) {
						jQuery('#ad-img-input').val(att.url);
						jQuery('#ad-img-preview').html('<img src="' + att.url + '" style="width:100%; height:100%; object-fit:cover;">').css('display', 'flex');
					}
				});
				frame.open();
			}
		</script>
		<?php
	} else {
		// 广告列表视图
		$banners = tp_get_ad_banners_list();
		?>
		<div class="wrap tp-promo-wrap">
			<div class="tp-breadcrumbs-bar">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions' ) ); ?>" class="tp-bc-item">
					<span class="dashicons dashicons-tickets-alt" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '促销中心', 'tradepro' ); ?>
				</a>
				<span class="tp-bc-sep">/</span>
				<span class="tp-bc-current"><?php _e( '广告管理', 'tradepro' ); ?></span>
			</div>

			<div class="tp-hub-header">
				<div>
					<h1><span class="dashicons dashicons-images-alt2" style="color:#2563eb;"></span> <?php _e( '广告管理 (Banner Ads)', 'tradepro' ); ?></h1>
					<p><?php _e( '全站焦点图、通栏横幅与弹窗推广位运营，全链路追踪点击与促单转化指标', 'tradepro' ); ?></p>
				</div>
				<div style="display:flex; gap:10px;">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_ad_banners&action=add' ) ); ?>" class="tp-btn-primary">
						+ 添加广告
					</a>
				</div>
			</div>

			<div class="tp-card">
				<div class="tp-card-header-bar">
					<div class="tp-card-header-title">
						<span class="dashicons dashicons-list-view"></span> 广告推广位数据列表
					</div>
				</div>

				<table class="tp-table">
					<thead>
						<tr>
							<th style="width:90px;">编号</th>
							<th>广告名称</th>
							<th style="width:180px;">广告位置</th>
							<th style="width:90px;">广告图片</th>
							<th style="width:200px;">有效时间</th>
							<th style="width:110px; text-align:center;">上线 / 下线</th>
							<th style="width:110px; text-align:center;">点击次数</th>
							<th style="width:110px; text-align:center;">生成订单</th>
							<th style="width:160px; text-align:right;">操作</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $banners as $b ) : 
							$bid = intval( $b['id'] );
							$online = ! empty( $b['is_online'] );
						?>
						<tr id="tp-ad-row-<?php echo $bid; ?>">
							<td style="font-family:monospace; color:#64748b; font-weight:600;"><?php echo $bid; ?></td>
							<td><strong><?php echo esc_html( $b['name'] ); ?></strong></td>
							<td><span class="tp-tag tp-tag-blue"><?php echo esc_html( $b['pos'] ); ?></span></td>
							<td>
								<?php if ( ! empty( $b['image'] ) ) : ?>
									<img src="<?php echo esc_url( $b['image'] ); ?>" style="width:50px; height:28px; object-fit:cover; border-radius:4px; border:1px solid #e2e8f0;">
								<?php else : ?>
									<div style="width:50px; height:28px; background:#f1f5f9; border-radius:4px; display:flex; align-items:center; justify-content:center; color:#94a3b8; font-size:10px;">暂无图</div>
								<?php endif; ?>
							</td>
							<td style="font-size:12px; color:#64748b; font-family:monospace;">
								起：<?php echo esc_html( $b['start_time'] ); ?><br>
								止：<?php echo esc_html( $b['end_time'] ); ?>
							</td>
							<td style="text-align:center;">
								<label class="tp-promo-switch">
									<input type="checkbox" <?php checked( $online, true ); ?> onchange="tpToggleAdOnline(<?php echo $bid; ?>, this.checked ? 1 : 0);">
									<span class="tp-promo-slider"></span>
								</label>
							</td>
							<td style="text-align:center; font-weight:700; color:#2563eb; font-size:14px;"><?php echo intval( $b['clicks'] ?? 0 ); ?></td>
							<td style="text-align:center; font-weight:700; color:#0f172a; font-size:14px;"><?php echo intval( $b['orders'] ?? 0 ); ?></td>
							<td style="text-align:right;">
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_ad_banners&action=edit&id=' . $bid ) ); ?>" style="color:#2563eb; font-weight:600; text-decoration:none; margin-right:8px;">编辑</a>
								<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; color:#2563eb; margin-right:6px;" onclick="alert('已置顶显示！');">置顶</button>
								<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; color:#ef4444;" onclick="tpDeleteAdBanner(<?php echo $bid; ?>);">删除</button>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>

		<script>
			function tpToggleAdOnline(id, val) {
				jQuery.post(ajaxurl, { action: 'tp_toggle_ad_status', id: id, val: val });
			}
			function tpDeleteAdBanner(id) {
				if (!confirm('确定要删除该广告吗？')) return;
				jQuery.post(ajaxurl, { action: 'tp_delete_ad_banner', id: id }, function() { location.reload(); });
			}
		</script>
		<?php
	}
}

/**
 * =========================================================================
 * 8. 视图 6：营销玩法集合 (满减 / 多件 / 满包邮 / 满赠 / 购物车催付 / 生日营销)
 * =========================================================================
 */
function tp_render_marketing_tools_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	tp_render_promotions_common_styles();

	$play = sanitize_text_field( $_GET['play'] ?? 'tiered' );
	?>
	<div class="wrap tp-promo-wrap">
		<!-- 顶部面包屑导航 -->
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-tickets-alt" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '促销中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php _e( '营销玩法策略中心', 'tradepro' ); ?></span>
		</div>

		<!-- 顶部标题栏 -->
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-admin-generic" style="color:#2563eb;"></span> <?php _e( '营销玩法与转化工具箱', 'tradepro' ); ?></h1>
				<p><?php _e( '涵盖购物车未支付挽回催付、阶梯满减、多件多折、满额免邮、满额赠礼与会员生日双倍特权', 'tradepro' ); ?></p>
			</div>
		</div>

		<!-- 玩法 Tab 切换 -->
		<div class="tp-promo-nav-tabs">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_marketing_tools&play=tiered' ) ); ?>" class="tp-promo-nav-tab <?php echo 'tiered' === $play ? 'active' : ''; ?>">
				🎯 满减满折活动
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_marketing_tools&play=bundle' ) ); ?>" class="tp-promo-nav-tab <?php echo 'bundle' === $play ? 'active' : ''; ?>">
				📦 多件多折优惠
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_marketing_tools&play=shipping' ) ); ?>" class="tp-promo-nav-tab <?php echo 'shipping' === $play ? 'active' : ''; ?>">
				🚚 满额包邮
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_marketing_tools&play=gift' ) ); ?>" class="tp-promo-nav-tab <?php echo 'gift' === $play ? 'active' : ''; ?>">
				🎁 满额赠礼
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_marketing_tools&play=cart' ) ); ?>" class="tp-promo-nav-tab <?php echo 'cart' === $play ? 'active' : ''; ?>">
				🛒 购物车挽回催付
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_marketing_tools&play=birthday' ) ); ?>" class="tp-promo-nav-tab <?php echo 'birthday' === $play ? 'active' : ''; ?>">
				🎂 生日会员营销
			</a>
		</div>

		<!-- 对应玩法配置展示 -->
		<?php if ( 'cart' === $play ) : ?>
			<div class="tp-card">
				<div class="tp-card-header-bar">
					<div class="tp-card-header-title">🛒 加购未支付买家实时监控与智能促单</div>
					<button type="button" class="tp-btn-primary" onclick="alert('已为 24 小时内加购未下单买家定向下发专属促单礼遇！');">🚀 一键批量群发催付提醒</button>
				</div>
				<table class="tp-table">
					<thead>
						<tr><th>买家昵称</th><th>手机号码</th><th>加购意向单品</th><th>加购总额</th><th>加购时间</th><th style="text-align:right;">操作</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>Daisy (VIP2)</strong></td>
							<td>192****4486</td>
							<td>智能手环 Pro 曜石黑</td>
							<td><strong style="color:#ef4444;">¥299.00</strong></td>
							<td>2 小时前</td>
							<td style="text-align:right;"><button type="button" class="tp-btn-primary" style="height:26px; padding:0 8px; font-size:12px;" onclick="alert('催付消息已触达！');">定向催付</button></td>
						</tr>
					</tbody>
				</table>
			</div>
		<?php elseif ( 'birthday' === $play ) : ?>
			<div class="tp-card">
				<div class="tp-card-header-bar">
					<div class="tp-card-header-title">🎂 会员生日专属关怀礼遇</div>
				</div>
				<form onsubmit="event.preventDefault(); alert('生日营销配置已保存生效！');">
					<div style="margin-bottom:16px;">
						<label style="font-weight:600; display:block; margin-bottom:6px;">生日当月专享赠券：</label>
						<label><input type="checkbox" checked> 会员生日当月 1 日 08:00 自动发放 1 张 50 元无门槛生日礼遇券</label>
					</div>
					<div style="margin-bottom:20px;">
						<label style="font-weight:600; display:block; margin-bottom:6px;">生日当天消费特权：</label>
						<label><input type="checkbox" checked> 生日当天在商城全场消费享受 <strong>双倍积分 (2x)</strong> 累积特权</label>
					</div>
					<button type="submit" class="tp-btn-primary" style="height:38px; padding:0 24px;">保存生日营销配置</button>
				</form>
			</div>
		<?php else : ?>
			<div class="tp-card">
				<div class="tp-card-header-bar">
					<div class="tp-card-header-title">
						<?php 
						if ( 'tiered' === $play ) echo '🎯 满减满折活动规则配置';
						elseif ( 'bundle' === $play ) echo '📦 多件多折阶梯打包优惠配置';
						elseif ( 'shipping' === $play ) echo '🚚 满额包邮免运费配置';
						elseif ( 'gift' === $play ) echo '🎁 满额赠送精选好物礼品配置';
						?>
					</div>
					<button type="button" class="tp-btn-primary" style="height:30px; font-size:12px;" onclick="alert('活动规则已保存生效并在商详页自动标牌展示！');">保存活动策略</button>
				</div>
				<div style="max-width:800px; padding:10px 0;">
					<div style="margin-bottom:18px;">
						<label style="font-weight:600; display:block; margin-bottom:8px;">活动名称：</label>
						<input type="text" class="tp-promo-input" value="<?php echo 'tiered' === $play ? '2026 年中狂欢 每满 200 减 20' : ( 'bundle' === $play ? '夏季热卖 2件8折 3件7折' : ( 'shipping' === $play ? '实付满 99 元全国包邮' : '实付满 399 元赠定制帆布袋' ) ); ?>">
					</div>
					<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:18px; margin-bottom:18px;">
						<?php if ( 'tiered' === $play ) : ?>
							<div style="display:flex; align-items:center; gap:8px;">
								<span>每购买满</span>
								<input type="number" class="tp-promo-input" style="width:100px;" value="200">
								<span>元，立减现金</span>
								<input type="number" class="tp-promo-input" style="width:90px;" value="20">
								<span>元（自动叠加，上不封顶）</span>
							</div>
						<?php elseif ( 'bundle' === $play ) : ?>
							<div style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">
								<span>购买满</span><input type="number" class="tp-promo-input" style="width:70px;" value="2"><span>件，享</span><input type="number" class="tp-promo-input" style="width:80px;" value="8.0" step="0.1"><span>折</span>
							</div>
							<div style="display:flex; align-items:center; gap:8px;">
								<span>购买满</span><input type="number" class="tp-promo-input" style="width:70px;" value="3"><span>件，享</span><input type="number" class="tp-promo-input" style="width:80px;" value="7.0" step="0.1"><span>折</span>
							</div>
						<?php elseif ( 'shipping' === $play ) : ?>
							<div style="display:flex; align-items:center; gap:8px;">
								<span>单笔实付金额满</span><input type="number" class="tp-promo-input" style="width:100px;" value="99"><span>元，享全场免运费包邮</span>
							</div>
						<?php elseif ( 'gift' === $play ) : ?>
							<div style="display:flex; align-items:center; gap:8px;">
								<span>实付满</span><input type="number" class="tp-promo-input" style="width:100px;" value="399"><span>元，随单附赠</span><input type="text" class="tp-promo-input" style="flex:1;" value="TradePro 甄选定制帆布袋 x 1">
							</div>
						<?php endif; ?>
					</div>
					<button type="button" class="tp-btn-primary" style="height:40px; padding:0 30px;" onclick="alert('营销规则已保存并在全站生效！');">确认保存配置</button>
				</div>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * 历史辅助页面保持轻量占位，防止历史钩子报错
 */
function tp_render_bundle_discount_page() { tp_render_marketing_tools_page(); }
function tp_render_tiered_discount_page() { tp_render_marketing_tools_page(); }
function tp_render_free_shipping_promo_page() { tp_render_marketing_tools_page(); }
function tp_render_gift_promo_page() { tp_render_marketing_tools_page(); }
function tp_render_cart_marketing_page() { tp_render_marketing_tools_page(); }
function tp_render_birthday_promo_page() { tp_render_marketing_tools_page(); }
function tp_render_kyc_audit_page() { ?>
	<div class="wrap tp-promo-wrap"><div class="tp-card"><h3>买家实名认证 (KYC) 审核中心</h3><p>已转入「用户中心 - 实名审核」专区统一管理。</p></div></div>
<?php }
function tp_render_broadcast_msgs_page() { ?>
	<div class="wrap tp-promo-wrap"><div class="tp-card"><h3>精准消息群发中心</h3><p>已转入「运营中心 - 消息触达」专区统一管理。</p></div></div>
<?php }
function tp_render_custom_fields_promo_page() { ?>
	<div class="wrap tp-promo-wrap"><div class="tp-card"><h3>买家自定义资料项</h3><p>已转入「通用设置 - 结账字段」专区统一管理。</p></div></div>
<?php }

/**
 * =========================================================================
 * 9. AJAX 异步交互接口注册与安全鉴权
 * =========================================================================
 */
function tp_marketing_ajax_check() {
	if ( ! check_ajax_referer( 'tp_marketing_nonce', 'nonce', false ) || ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => '安全令牌失效或权限不足' ) );
	}
}

add_action( 'wp_ajax_tp_toggle_flash_status', function() {
	tp_marketing_ajax_check();
	$id  = intval( $_POST['activity_id'] ?? 0 );
	$val = intval( $_POST['status_val'] ?? 0 );
	$sales = tp_get_flash_sales_list();
	foreach ( $sales as &$s ) {
		if ( intval( $s['id'] ) === $id ) {
			$s['is_online'] = $val;
			$s['status'] = $val ? 'running' : 'ended';
			break;
		}
	}
	update_option( 'tp_flash_sales_list', $sales );
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_save_flash_sale_full', function() {
	tp_marketing_ajax_check();
	$id     = intval( $_POST['id'] ?? 0 );
	$title  = sanitize_text_field( $_POST['title'] ?? '' );
	$start  = sanitize_text_field( $_POST['start_time'] ?? '' );
	$end    = sanitize_text_field( $_POST['end_time'] ?? '' );
	$times  = sanitize_text_field( $_POST['times'] ?? '' );
	$online = intval( $_POST['is_online'] ?? 1 );

	$sales = tp_get_flash_sales_list();
	$found = false;
	if ( $id > 0 ) {
		foreach ( $sales as &$s ) {
			if ( intval( $s['id'] ) === $id ) {
				$s['title']      = $title;
				$s['start_time'] = $start;
				$s['end_time']   = $end;
				$s['times']      = $times;
				$s['is_online']  = $online;
				$s['status']     = $online ? 'running' : 'ended';
				$found = true;
				break;
			}
		}
	}
	if ( ! $found ) {
		$max = 1000000;
		foreach ( $sales as $s ) { if ( intval( $s['id'] ) > $max ) $max = intval( $s['id'] ); }
		$sales[] = array(
			'id'          => $max + 1,
			'title'       => $title,
			'status'      => $online ? 'running' : 'ended',
			'start_time'  => $start,
			'end_time'    => $end,
			'is_online'   => $online,
			'times'       => $times,
			'discount'    => '限时特惠',
			'goods_count' => 0,
		);
	}
	update_option( 'tp_flash_sales_list', $sales );
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_delete_flash_sale', function() {
	tp_marketing_ajax_check();
	$id = intval( $_POST['id'] ?? 0 );
	$sales = tp_get_flash_sales_list();
	$sales = array_filter( $sales, function( $s ) use ( $id ) { return intval( $s['id'] ) !== $id; } );
	update_option( 'tp_flash_sales_list', array_values( $sales ) );
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_toggle_slot_status', function() {
	tp_marketing_ajax_check();
	$id  = intval( $_POST['slot_id'] ?? 0 );
	$val = intval( $_POST['is_enabled'] ?? 0 );
	$slots = tp_get_flash_time_slots();
	foreach ( $slots as &$sl ) {
		if ( intval( $sl['id'] ) === $id ) {
			$sl['is_enabled'] = $val;
			break;
		}
	}
	update_option( 'tp_flash_time_slots', $slots );
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_save_flash_time_slot', function() {
	tp_marketing_ajax_check();
	$id    = intval( $_POST['id'] ?? 0 );
	$name  = sanitize_text_field( $_POST['name'] ?? '' );
	$start = sanitize_text_field( $_POST['start_time'] ?? '' );
	$end   = sanitize_text_field( $_POST['end_time'] ?? '' );
	$en    = intval( $_POST['is_enabled'] ?? 1 );

	$slots = tp_get_flash_time_slots();
	$found = false;
	if ( $id > 0 ) {
		foreach ( $slots as &$sl ) {
			if ( intval( $sl['id'] ) === $id ) {
				$sl['name']       = $name;
				$sl['start_time'] = $start;
				$sl['end_time']   = $end;
				$sl['is_enabled'] = $en;
				$found = true;
				break;
			}
		}
	}
	if ( ! $found ) {
		$max = 1000000;
		foreach ( $slots as $sl ) { if ( intval( $sl['id'] ) > $max ) $max = intval( $sl['id'] ); }
		$slots[] = array(
			'id'         => $max + 1,
			'name'       => $name,
			'start_time' => $start,
			'end_time'   => $end,
			'is_enabled' => $en,
		);
	}
	update_option( 'tp_flash_time_slots', $slots );
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_delete_time_slot', function() {
	tp_marketing_ajax_check();
	$id = intval( $_POST['id'] ?? 0 );
	$slots = tp_get_flash_time_slots();
	$slots = array_filter( $slots, function( $sl ) use ( $id ) { return intval( $sl['id'] ) !== $id; } );
	update_option( 'tp_flash_time_slots', array_values( $slots ) );
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_delete_coupon_item', function() {
	tp_marketing_ajax_check();
	$id = intval( $_POST['id'] ?? 0 );
	$coupons = tp_get_coupons_list();
	$coupons = array_filter( $coupons, function( $c ) use ( $id ) { return intval( $c['id'] ) !== $id; } );
	update_option( 'tp_marketing_coupons_list', array_values( $coupons ) );
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_toggle_activity_status', function() {
	tp_marketing_ajax_check();
	$id  = intval( $_POST['id'] ?? 0 );
	$val = intval( $_POST['val'] ?? 0 );
	$acts = tp_get_promo_activities_list();
	foreach ( $acts as &$a ) {
		if ( intval( $a['id'] ) === $id ) {
			$a['is_online'] = $val;
			$a['status'] = $val ? 'running' : 'ended';
			break;
		}
	}
	update_option( 'tp_promo_activities_list', $acts );
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_activity_to_ad', function() {
	tp_marketing_ajax_check();
	$id = intval( $_POST['id'] ?? 0 );
	$acts = tp_get_promo_activities_list();
	$act = null;
	foreach ( $acts as $a ) { if ( intval( $a['id'] ) === $id ) { $act = $a; break; } }
	if ( $act ) {
		$banners = tp_get_ad_banners_list();
		$max = 1000000;
		foreach ( $banners as $b ) { if ( intval( $b['id'] ) > $max ) $max = intval( $b['id'] ); }
		$banners[] = array(
			'id'         => $max + 1,
			'name'       => $act['title'],
			'pos'        => 'APP/PC 首页大屏轮播',
			'image'      => $act['image'],
			'start_time' => $act['start_time'],
			'end_time'   => $act['end_time'],
			'is_online'  => 1,
			'clicks'     => 0,
			'orders'     => 0,
			'link'       => '/promotions',
			'note'       => '从营销活动一键推送生成',
		);
		update_option( 'tp_ad_banners_list', $banners );
		wp_send_json_success();
	}
	wp_send_json_error();
} );

add_action( 'wp_ajax_tp_delete_activity', function() {
	tp_marketing_ajax_check();
	$id = intval( $_POST['id'] ?? 0 );
	$acts = tp_get_promo_activities_list();
	$acts = array_filter( $acts, function( $a ) use ( $id ) { return intval( $a['id'] ) !== $id; } );
	update_option( 'tp_promo_activities_list', array_values( $acts ) );
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_toggle_recommend_status', function() {
	tp_marketing_ajax_check();
	$tab = sanitize_text_field( $_POST['tab'] ?? 'brands' );
	$id  = intval( $_POST['id'] ?? 0 );
	$val = intval( $_POST['val'] ?? 0 );
	$data = tp_get_home_recommends_data();
	if ( isset( $data[ $tab ] ) ) {
		foreach ( $data[ $tab ] as &$item ) {
			if ( intval( $item['id'] ) === $id ) {
				$item['is_recommend'] = $val;
				$item['status'] = $val ? '推荐中' : '未推荐';
				break;
			}
		}
		update_option( 'tp_home_recommends_data', $data );
	}
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_add_recommend_item', function() {
	tp_marketing_ajax_check();
	$tab  = sanitize_text_field( $_POST['tab'] ?? 'brands' );
	$name = sanitize_text_field( $_POST['name'] ?? '' );
	$sort = intval( $_POST['sort'] ?? 100 );
	if ( empty( $name ) ) wp_send_json_error();

	$data = tp_get_home_recommends_data();
	if ( ! isset( $data[ $tab ] ) ) $data[ $tab ] = array();

	$max = 1000000;
	foreach ( $data[ $tab ] as $item ) { if ( intval( $item['id'] ) > $max ) $max = intval( $item['id'] ); }
	$new_item = array(
		'id'           => $max + 1,
		'name'         => $name,
		'is_recommend' => 1,
		'sort'         => $sort,
		'status'       => '推荐中',
	);
	if ( 'topics' === $tab ) $new_item['cat'] = '精选美学';
	$data[ $tab ][] = $new_item;
	update_option( 'tp_home_recommends_data', $data );
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_delete_recommend_item', function() {
	tp_marketing_ajax_check();
	$tab = sanitize_text_field( $_POST['tab'] ?? 'brands' );
	$id  = intval( $_POST['id'] ?? 0 );
	$data = tp_get_home_recommends_data();
	if ( isset( $data[ $tab ] ) ) {
		$data[ $tab ] = array_filter( $data[ $tab ], function( $item ) use ( $id ) { return intval( $item['id'] ) !== $id; } );
		update_option( 'tp_home_recommends_data', $data );
	}
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_toggle_ad_status', function() {
	tp_marketing_ajax_check();
	$id  = intval( $_POST['id'] ?? 0 );
	$val = intval( $_POST['val'] ?? 0 );
	$banners = tp_get_ad_banners_list();
	foreach ( $banners as &$b ) {
		if ( intval( $b['id'] ) === $id ) {
			$b['is_online'] = $val;
			break;
		}
	}
	update_option( 'tp_ad_banners_list', $banners );
	wp_send_json_success();
} );

add_action( 'wp_ajax_tp_delete_ad_banner', function() {
	tp_marketing_ajax_check();
	$id = intval( $_POST['id'] ?? 0 );
	$banners = tp_get_ad_banners_list();
	$banners = array_filter( $banners, function( $b ) use ( $id ) { return intval( $b['id'] ) !== $id; } );
	update_option( 'tp_ad_banners_list', array_values( $banners ) );
	wp_send_json_success();
} );
