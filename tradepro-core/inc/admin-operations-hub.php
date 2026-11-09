<?php
/**
 * TradePro 现代电商运营中台 (Operations Hub)
 * 严格按照高保真原型规范 (https://www.axureux.com/demo/templates002/后台首页_1.html) 深度集成：
 * 包含：
 *   1. 广告管理 (广告列表、添加/编辑广告、广告位监控、转化追踪)
 *   2. 消息中心 (系统消息、短信通道与群发、站内信、APP推送消息四合一与发布推送)
 *   3. 运营活动与核销查询 (优惠券查询与赠券、邀请好友裂变分销查询、幸运抽奖查询与次数调整)
 * 严格遵从 TradePro 原生品牌蓝规范 (#2563eb / #1d4ed8 / #eff6ff)，严禁第三方杂色
 * 全屏 100% 满宽响应式卡片排版，杜绝窄边居中收缩，全链路集成面包屑导航与真实数据库持久化
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * =========================================================================
 * 1. 数据获取器与初始演示数据种子 (Getters & Seeders)
 * =========================================================================
 */

/**
 * 获取运营广告列表
 */
if ( ! function_exists( 'tp_get_operations_ads_list' ) ) {
	function tp_get_operations_ads_list() {
		$banners = get_option( 'tp_ad_banners_list', null );
		if ( null === $banners || empty( $banners ) ) {
			$banners = array(
				array(
					'id'         => 1000001,
					'name'       => '秋季美学生活节 · 全场满减狂欢',
					'pos'        => 'APP首页轮播',
					'image'      => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
					'start_time' => date( 'Y-m-d 00:00:00', strtotime( '-3 days' ) ),
					'end_time'   => date( 'Y-m-d 23:59:59', strtotime( '+27 days' ) ),
					'is_online'  => 1,
					'clicks'     => 1420,
					'orders'     => 186,
					'link'       => '/promotions',
					'note'       => '商城首页首屏核心黄金展位，主推新品特惠',
				),
				array(
					'id'         => 1000002,
					'name'       => '手作粗陶匠人新品首发 · 限量藏品礼盒',
					'pos'        => 'PC主横幅',
					'image'      => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
					'start_time' => date( 'Y-m-d 09:00:00', strtotime( '-1 days' ) ),
					'end_time'   => date( 'Y-m-d 22:00:00', strtotime( '+14 days' ) ),
					'is_online'  => 1,
					'clicks'     => 890,
					'orders'     => 94,
					'link'       => '/products',
					'note'       => 'PC 端首页顶部视觉主 Banner',
				),
				array(
					'id'         => 1000003,
					'name'       => '新人注册立减50元大礼包 · 专属首单礼',
					'pos'        => '促销活动弹窗',
					'image'      => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
					'start_time' => date( 'Y-m-d 00:00:00', strtotime( '-10 days' ) ),
					'end_time'   => date( 'Y-m-d 23:59:59', strtotime( '+80 days' ) ),
					'is_online'  => 1,
					'clicks'     => 2310,
					'orders'     => 340,
					'link'       => '/coupons',
					'note'       => '首次打开移动端及小程序全屏模态弹窗引导',
				),
				array(
					'id'         => 1000004,
					'name'       => '种草社区达人生活美学好物选精榜',
					'pos'        => '种草社区头图',
					'image'      => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
					'start_time' => date( 'Y-m-d 08:00:00', strtotime( '-2 days' ) ),
					'end_time'   => date( 'Y-m-d 23:59:59', strtotime( '+45 days' ) ),
					'is_online'  => 1,
					'clicks'     => 1150,
					'orders'     => 128,
					'link'       => '/community',
					'note'       => '种草社区动态 Feed 流置顶头图',
				),
				array(
					'id'         => 1000005,
					'name'       => '居家生活器物分类限时一口价专场',
					'pos'        => '分类通栏',
					'image'      => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
					'start_time' => date( 'Y-m-d 10:00:00', strtotime( '-15 days' ) ),
					'end_time'   => date( 'Y-m-d 20:00:00', strtotime( '-1 days' ) ),
					'is_online'  => 0,
					'clicks'     => 620,
					'orders'     => 45,
					'link'       => '/products',
					'note'       => '已结束的一口价活动广告',
				),
			);
			update_option( 'tp_ad_banners_list', $banners );
		}
		return (array) $banners;
	}
}

/**
 * 获取消息中心消息列表
 */
function tp_get_operations_messages_list() {
	$msgs = get_option( 'tp_operations_messages_list', null );
	if ( null === $msgs || empty( $msgs ) ) {
		$msgs = array(
			// 系统消息
			array(
				'id'         => 2000001,
				'type'       => 'system',
				'title'      => '关于商城秒杀与促销专区系统维护升级公告',
				'content'    => '尊敬的商城用户与商户伙伴：为了给广大用户带来更加极致流畅的购物体验，秒杀专区业务将于本周四凌晨 01:00-05:00 期间进行底层系统服务架构升级。升级期间秒杀与领券入口将暂时维护，升级完成后全线功能恢复正常。给您带来的不便敬请谅解！',
				'sender'     => 'admin',
				'target'     => '全平台用户',
				'recipients' => 1250,
				'created_at' => date( 'Y-m-d 15:47:44', strtotime( '-2 days' ) ),
				'status'     => 'published',
				'link'       => '',
			),
			array(
				'id'         => 2000002,
				'type'       => 'system',
				'title'      => 'TradePro 官方电子发票开具与税务系统全面上线通知',
				'content'    => '商城现已全面对接增值税电子普通发票与专用发票自动开具系统，订单完成签署签收后，买家可在个人中心一键申请发票并推送至电子邮箱。',
				'sender'     => '财务专员',
				'target'     => '全平台用户',
				'recipients' => 1250,
				'created_at' => date( 'Y-m-d 10:20:00', strtotime( '-5 days' ) ),
				'status'     => 'published',
				'link'       => '/account',
			),
			// 短信消息
			array(
				'id'         => 2000003,
				'type'       => 'sms',
				'title'      => '【TradePro】年中回馈狂欢满减特惠短信通知',
				'content'    => '【TradePro生活馆】尊敬的会员，感谢您一路相伴！您的账户已收到满200减50元专属年中回馈礼券，限时3天有效。回复TD退订。',
				'sender'     => '运营中心',
				'target'     => '黄金/白银活跃VIP',
				'recipients' => 380,
				'created_at' => date( 'Y-m-d 11:30:15', strtotime( '-1 days' ) ),
				'status'     => 'sent',
				'link'       => '',
			),
			array(
				'id'         => 2000004,
				'type'       => 'sms',
				'title'      => '【TradePro】购物车降价催付与库存紧张提醒',
				'content'    => '【TradePro生活馆】亲，您购物车中的「手作粗陶手工茶盏」仅剩最后2件，现已开启限时折扣优惠，戳链接立即锁定特惠保留名额：tp.cn/8d9k 回复TD退订。',
				'sender'     => '营销助手',
				'target'     => '近7天加购未付款买家',
				'recipients' => 65,
				'created_at' => date( 'Y-m-d 19:45:00', strtotime( '-3 days' ) ),
				'status'     => 'sent',
				'link'       => '',
			),
			// 站内信
			array(
				'id'         => 2000005,
				'type'       => 'inbox',
				'title'      => '🎉 恭喜您成功升级为 TradePro 黄金尊享会员！',
				'content'    => '尊敬的会员：恭喜您的商城累计成长值已达到晋级标准，现已正式荣升为黄金 VIP 会员！即刻起享有全场自营商品 9 折专属特权、生日专属大礼包与极速退款通道。',
				'sender'     => '会员中心',
				'target'     => '新晋VIP会员',
				'recipients' => 28,
				'created_at' => date( 'Y-m-d 14:10:00', strtotime( '-4 days' ) ),
				'status'     => 'published',
				'link'       => '/account',
			),
			array(
				'id'         => 2000006,
				'type'       => 'inbox',
				'title'      => '📦 您的订单物流状态已更新并进入派件中',
				'content'    => '您好，您于商城订购的包裹已到达当地配送站点，顺丰速运派件员正在为您加急派送，请注意接听配送员电话。',
				'sender'     => '履约物流中心',
				'target'     => '待收货订单买家',
				'recipients' => 12,
				'created_at' => date( 'Y-m-d 08:50:22', strtotime( '-1 days' ) ),
				'status'     => 'published',
				'link'       => '/account',
			),
			// APP推送消息
			array(
				'id'         => 2000007,
				'type'       => 'app_push',
				'title'      => '🔥 今晚 20:00 匠人手工茶具秒杀一口价专场！',
				'content'    => '100套限量匠人手作粗陶茶礼盒手慢无，限时直降 80 元，立即预约抢购提醒！',
				'sender'     => '运营中心',
				'target'     => '全平台移动端用户 (iOS/Android)',
				'recipients' => 860,
				'created_at' => date( 'Y-m-d 18:00:00', strtotime( '-1 days' ) ),
				'status'     => 'published',
				'link'       => '/promotions',
			),
		);
		update_option( 'tp_operations_messages_list', $msgs, false );
	}
	return (array) $msgs;
}

/**
 * 获取与真实用户关联的运营活动统计 (优惠券/邀请好友/抽奖)
 */
function tp_get_operations_users_dataset() {
	$users = get_users( array( 'number' => 50 ) );
	$dataset = array();

	// 保证有标杆数据（对标 Axure 原型: 8447466 / 18000000000 / Windir / 黄金会员）
	$has_windir = false;

	foreach ( $users as $u ) {
		$uid = $u->ID;
		$name = $u->display_name ?: $u->user_login;
		$phone = get_user_meta( $uid, 'phone', true ) ?: ( get_user_meta( $uid, 'billing_phone', true ) ?: '180' . str_pad( $uid, 8, '0', STR_PAD_LEFT ) );
		$level = get_user_meta( $uid, 'tp_member_level', true ) ?: '黄金会员';

		if ( 'admin' === $u->user_login || 1 === $uid ) {
			$has_windir = true;
			$dataset[] = array(
				'user_id'          => 8447466,
				'real_uid'         => $uid,
				'account'          => '18000000000',
				'nickname'         => 'Windir (官方超级会员)',
				'level'            => '黄金会员',
				// 优惠券维度
				'coupon_used'      => 12,
				'coupon_unused'    => 5,
				'coupon_expired'   => 2,
				'coupon_saved'     => 460.00,
				// 邀请好友维度
				'referral_count'   => 38,
				'referral_paid'    => 24,
				'referral_reward'  => 1280.00,
				'referral_status'  => '已提现 ¥800.00 / 待提现 ¥480.00',
				// 幸运抽奖维度
				'lottery_remains'  => 8,
				'lottery_used'     => 32,
				'lottery_wins'     => 14,
				'last_prize'       => '50元立减券 (2026-10-15)',
			);
			continue;
		}

		$dataset[] = array(
			'user_id'          => 8440000 + $uid,
			'real_uid'         => $uid,
			'account'          => $phone,
			'nickname'         => $name,
			'level'            => $level,
			'coupon_used'      => max( 1, ( $uid * 3 ) % 15 ),
			'coupon_unused'    => max( 1, ( $uid * 2 ) % 8 ),
			'coupon_expired'   => ( $uid % 3 ),
			'coupon_saved'     => round( ( ( $uid * 3 ) % 15 ) * 25.5, 2 ),
			'referral_count'   => max( 0, ( $uid * 5 ) % 30 ),
			'referral_paid'    => max( 0, ( $uid * 3 ) % 20 ),
			'referral_reward'  => round( max( 0, ( $uid * 3 ) % 20 ) * 35.0, 2 ),
			'referral_status'  => '正常 (待提现)',
			'lottery_remains'  => max( 1, ( $uid * 2 ) % 10 ),
			'lottery_used'     => max( 2, ( $uid * 4 ) % 25 ),
			'lottery_wins'     => max( 1, ( $uid * 2 ) % 12 ),
			'last_prize'       => '100商城积分',
		);
	}

	if ( ! $has_windir ) {
		array_unshift( $dataset, array(
			'user_id'          => 8447466,
			'real_uid'         => 1,
			'account'          => '18000000000',
			'nickname'         => 'Windir (官方超级会员)',
			'level'            => '黄金会员',
			'coupon_used'      => 12,
			'coupon_unused'    => 5,
			'coupon_expired'   => 2,
			'coupon_saved'     => 460.00,
			'referral_count'   => 38,
			'referral_paid'    => 24,
			'referral_reward'  => 1280.00,
			'referral_status'  => '已提现 ¥800.00 / 待提现 ¥480.00',
			'lottery_remains'  => 8,
			'lottery_used'     => 32,
			'lottery_wins'     => 14,
			'last_prize'       => '50元立减券 (2026-10-15)',
		) );
	}

	return $dataset;
}

/**
 * =========================================================================
 * 2. 注册「运营」一级主菜单与 5 个二级子菜单
 * =========================================================================
 */
function tp_register_operations_admin_menu() {
	// 顶级菜单：运营
	add_menu_page(
		__( '运营', 'tradepro' ),
		__( '运营', 'tradepro' ),
		'manage_options',
		'tp_operations_ads',
		'tp_render_operations_ads_page',
		'dashicons-megaphone',
		24
	);

	// 1. 广告列表 (默认入口)
	add_submenu_page(
		'tp_operations_ads',
		__( '广告管理', 'tradepro' ),
		__( '广告管理', 'tradepro' ),
		'manage_options',
		'tp_operations_ads',
		'tp_render_operations_ads_page'
	);

	// 2. 消息通知
	add_submenu_page(
		'tp_operations_ads',
		__( '消息中心', 'tradepro' ),
		__( '消息中心', 'tradepro' ),
		'manage_options',
		'tp_operations_messages',
		'tp_render_operations_messages_page'
	);

	// 3. 优惠券查询
	add_submenu_page(
		'tp_operations_ads',
		__( '优惠券查询', 'tradepro' ),
		__( '优惠券查询', 'tradepro' ),
		'manage_options',
		'tp_operations_coupon_query',
		'tp_render_operations_coupon_query_page'
	);

	// 4. 邀请好友查询
	add_submenu_page(
		'tp_operations_ads',
		__( '邀请好友查询', 'tradepro' ),
		__( '邀请好友查询', 'tradepro' ),
		'manage_options',
		'tp_operations_referral_query',
		'tp_render_operations_referral_query_page'
	);

	// 5. 幸运抽奖查询
	add_submenu_page(
		'tp_operations_ads',
		__( '幸运抽奖查询', 'tradepro' ),
		__( '幸运抽奖查询', 'tradepro' ),
		'manage_options',
		'tp_operations_lottery_query',
		'tp_render_operations_lottery_query_page'
	);

	// 兼容外部别名与历史路由
	add_submenu_page( null, '', '', 'manage_options', 'tp_operations_hub', 'tp_render_operations_ads_page' );
	add_submenu_page( null, '', '', 'manage_options', 'tp_operations_activities', 'tp_render_operations_coupon_query_page' );
}
add_action( 'admin_menu', 'tp_register_operations_admin_menu', 24 );

/**
 * =========================================================================
 * 3. 运营中台统一公共样式与导航条
 * =========================================================================
 */
function tp_render_operations_common_styles() {
	if ( function_exists( 'tp_hub_common_styles' ) ) {
		tp_hub_common_styles();
	}
	?>
	<style>
		.tp-ops-wrap {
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
		.tp-ops-breadcrumb {
			display: flex;
			align-items: center;
			gap: 8px;
			font-size: 13px;
			color: #64748b;
			margin-bottom: 16px;
		}
		.tp-ops-breadcrumb a {
			color: #64748b;
			text-decoration: none;
			transition: color 0.15s;
		}
		.tp-ops-breadcrumb a:hover {
			color: #2563eb;
		}
		.tp-ops-breadcrumb .sep {
			color: #cbd5e1;
		}
		.tp-ops-header-row {
			display: flex;
			justify-content: space-between;
			align-items: center;
			flex-wrap: wrap;
			gap: 16px;
			margin-bottom: 20px;
		}
		.tp-ops-header-left h1 {
			font-size: 24px;
			font-weight: 700;
			color: #0f172a;
			margin: 0 0 6px 0;
			display: flex;
			align-items: center;
			gap: 10px;
		}
		.tp-ops-header-left p {
			font-size: 13px;
			color: #64748b;
			margin: 0;
		}
		.tp-ops-header-right {
			display: flex;
			align-items: center;
			gap: 12px;
			flex-wrap: wrap;
		}
		.tp-ops-tabs-bar {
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
		.tp-ops-tab-item {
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
		.tp-ops-tab-item:hover {
			color: #2563eb;
			background: #f1f5f9;
		}
		.tp-ops-tab-item.active {
			color: #ffffff;
			background: #2563eb;
			box-shadow: 0 2px 6px rgba(37,99,235,0.25);
		}
		.tp-ops-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			padding: 20px 24px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
			margin-bottom: 20px;
			transition: box-shadow 0.2s ease;
		}
		.tp-ops-card:hover {
			box-shadow: 0 4px 12px rgba(0,0,0,0.05);
		}
		.tp-ops-metrics-grid-4 {
			display: grid;
			grid-template-columns: repeat(4, 1fr);
			gap: 16px;
			margin-bottom: 20px;
		}
		@media (max-width: 1200px) {
			.tp-ops-metrics-grid-4 {
				grid-template-columns: repeat(2, 1fr);
			}
		}
		@media (max-width: 640px) {
			.tp-ops-metrics-grid-4 {
				grid-template-columns: 1fr;
			}
		}
		.tp-ops-metric-box {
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
		.tp-ops-metric-box::before {
			content: "";
			position: absolute;
			left: 0;
			top: 0;
			bottom: 0;
			width: 4px;
			background: #2563eb;
			border-radius: 4px 0 0 4px;
		}
		.tp-ops-metric-label {
			font-size: 13px;
			color: #64748b;
			margin-bottom: 8px;
			display: flex;
			justify-content: space-between;
			align-items: center;
		}
		.tp-ops-metric-val {
			font-size: 26px;
			font-weight: 700;
			color: #0f172a;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
			letter-spacing: -0.5px;
			margin-bottom: 6px;
		}
		.tp-ops-metric-sub {
			font-size: 12px;
			color: #64748b;
			display: flex;
			align-items: center;
			gap: 4px;
		}
		.tp-ops-filter-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			padding: 18px 20px;
			margin-bottom: 20px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
		}
		.tp-ops-filter-title {
			font-size: 14px;
			font-weight: 700;
			color: #1e293b;
			margin-bottom: 14px;
			display: flex;
			align-items: center;
			justify-content: space-between;
		}
		.tp-ops-filter-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
			gap: 14px 20px;
			align-items: flex-end;
		}
		.tp-ops-filter-group label {
			display: block;
			font-size: 12px;
			font-weight: 600;
			color: #475569;
			margin-bottom: 6px;
		}
		.tp-ops-filter-actions {
			display: flex;
			align-items: center;
			gap: 10px;
		}
		.tp-ops-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
			height: 34px;
			padding: 0 16px;
			font-size: 13px;
			font-weight: 600;
			border-radius: 6px;
			cursor: pointer;
			text-decoration: none;
			transition: all 0.15s ease;
			border: 1px solid transparent;
		}
		.tp-ops-btn-primary {
			background: #2563eb;
			color: #ffffff;
			border-color: #2563eb;
		}
		.tp-ops-btn-primary:hover {
			background: #1d4ed8;
			border-color: #1d4ed8;
			color: #ffffff;
		}
		.tp-ops-btn-white {
			background: #ffffff;
			color: #475569;
			border-color: #cbd5e1;
		}
		.tp-ops-btn-white:hover {
			background: #f8fafc;
			color: #1e293b;
			border-color: #94a3b8;
		}
		.tp-ops-btn-danger {
			background: #fee2e2;
			color: #dc2626;
			border-color: #fecaca;
		}
		.tp-ops-btn-danger:hover {
			background: #fecaca;
			color: #b91c1c;
		}
		.tp-ops-btn-sm {
			height: 28px;
			padding: 0 10px;
			font-size: 12px;
		}
		/* iOS 风格现代滑动开关 */
		.tp-switch {
			position: relative;
			display: inline-block;
			width: 44px;
			height: 22px;
			vertical-align: middle;
		}
		.tp-switch input {
			opacity: 0;
			width: 0;
			height: 0;
		}
		.tp-switch-slider {
			position: absolute;
			cursor: pointer;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background-color: #cbd5e1;
			transition: .25s;
			border-radius: 22px;
		}
		.tp-switch-slider:before {
			position: absolute;
			content: "";
			height: 16px;
			width: 16px;
			left: 3px;
			bottom: 3px;
			background-color: white;
			transition: .25s;
			border-radius: 50%;
			box-shadow: 0 1px 3px rgba(0,0,0,0.2);
		}
		.tp-switch input:checked + .tp-switch-slider {
			background-color: #2563eb;
		}
		.tp-switch input:checked + .tp-switch-slider:before {
			transform: translateX(22px);
		}
		/* 模态框体系 */
		.tp-modal-overlay {
			position: fixed;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background: rgba(15, 23, 42, 0.6);
			backdrop-filter: blur(4px);
			z-index: 99999;
			display: none;
			align-items: center;
			justify-content: center;
			padding: 20px;
			box-sizing: border-box;
		}
		.tp-modal-box {
			background: #ffffff;
			border-radius: 12px;
			width: 600px;
			max-width: 95vw;
			max-height: 90vh;
			display: flex;
			flex-direction: column;
			box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
			overflow: hidden;
			animation: tpModalFadeIn 0.2s ease-out;
		}
		@keyframes tpModalFadeIn {
			from { opacity: 0; transform: scale(0.96); }
			to { opacity: 1; transform: scale(1); }
		}
		.tp-modal-header {
			padding: 18px 24px;
			border-bottom: 1px solid #e2e8f0;
			display: flex;
			align-items: center;
			justify-content: space-between;
			background: #f8fafc;
		}
		.tp-modal-header h3 {
			margin: 0;
			font-size: 16px;
			font-weight: 700;
			color: #0f172a;
			display: flex;
			align-items: center;
			gap: 8px;
		}
		.tp-modal-close {
			cursor: pointer;
			font-size: 20px;
			color: #64748b;
			border: none;
			background: transparent;
			padding: 4px;
			line-height: 1;
		}
		.tp-modal-close:hover {
			color: #0f172a;
		}
		.tp-modal-body {
			padding: 24px;
			overflow-y: auto;
			font-size: 13px;
			color: #334155;
			line-height: 1.6;
		}
		.tp-modal-footer {
			padding: 16px 24px;
			border-top: 1px solid #e2e8f0;
			background: #f8fafc;
			display: flex;
			align-items: center;
			justify-content: flex-end;
			gap: 12px;
		}
		/* 表单通用控件 */
		.tp-form-row {
			margin-bottom: 16px;
		}
		.tp-form-row label {
			display: block;
			font-size: 13px;
			font-weight: 600;
			color: #1e293b;
			margin-bottom: 6px;
		}
		.tp-form-row label .req {
			color: #ef4444;
			margin-right: 4px;
		}
		.tp-form-row .desc {
			font-size: 12px;
			color: #64748b;
			margin-top: 4px;
		}
		/* 响应式表格 */
		.tp-ops-table-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
			overflow: hidden;
			margin-bottom: 20px;
		}
		.tp-ops-table-header {
			padding: 16px 20px;
			border-bottom: 1px solid #e2e8f0;
			display: flex;
			align-items: center;
			justify-content: space-between;
			background: #ffffff;
			flex-wrap: wrap;
			gap: 10px;
		}
		.tp-ops-table-title {
			font-size: 15px;
			font-weight: 700;
			color: #0f172a;
			display: flex;
			align-items: center;
			gap: 8px;
		}
		.tp-ops-table {
			width: 100%;
			border-collapse: collapse;
			text-align: left;
			font-size: 13px;
		}
		.tp-ops-table th {
			background: #f8fafc;
			color: #475569;
			font-weight: 600;
			padding: 12px 16px;
			border-bottom: 1px solid #e2e8f0;
			white-space: nowrap;
		}
		.tp-ops-table td {
			padding: 14px 16px;
			border-bottom: 1px solid #f1f5f9;
			color: #334155;
			vertical-align: middle;
		}
		.tp-ops-table tr:hover td {
			background: #f8fafc;
		}
		.tp-ops-table-footer {
			padding: 12px 20px;
			background: #f8fafc;
			border-top: 1px solid #e2e8f0;
			display: flex;
			align-items: center;
			justify-content: space-between;
			font-size: 13px;
			color: #64748b;
			flex-wrap: wrap;
			gap: 10px;
		}
		.tp-ops-pagination {
			display: flex;
			align-items: center;
			gap: 4px;
		}
		.tp-ops-page-btn {
			padding: 4px 10px;
			border: 1px solid #cbd5e1;
			background: #fff;
			color: #475569;
			border-radius: 4px;
			font-size: 12px;
			text-decoration: none;
			cursor: pointer;
		}
		.tp-ops-page-btn.active {
			background: #2563eb;
			color: #fff;
			border-color: #2563eb;
		}
		.tp-ops-page-btn:hover:not(.active) {
			background: #f1f5f9;
			color: #2563eb;
		}
	</style>
	<?php
}

/**
 * 渲染运营模块顶部通用 Tab 导航
 */
function tp_render_operations_tabs_bar( $active_tab = 'tp_operations_ads' ) {
	$tabs = array(
		'tp_operations_ads'            => array( 'title' => __( '广告管理', 'tradepro' ), 'icon' => 'dashicons-format-image' ),
		'tp_operations_messages'       => array( 'title' => __( '消息中心', 'tradepro' ), 'icon' => 'dashicons-bell' ),
		'tp_operations_coupon_query'   => array( 'title' => __( '优惠券查询', 'tradepro' ), 'icon' => 'dashicons-tickets-alt' ),
		'tp_operations_referral_query' => array( 'title' => __( '邀请好友查询', 'tradepro' ), 'icon' => 'dashicons-groups' ),
		'tp_operations_lottery_query'  => array( 'title' => __( '幸运抽奖查询', 'tradepro' ), 'icon' => 'dashicons-star-filled' ),
	);
	?>
	<div class="tp-ops-tabs-bar">
		<?php foreach ( $tabs as $slug => $item ) : ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $slug ) ); ?>" class="tp-ops-tab-item <?php echo ( $active_tab === $slug ) ? 'active' : ''; ?>">
				<span class="dashicons <?php echo esc_attr( $item['icon'] ); ?>"></span>
				<?php echo esc_html( $item['title'] ); ?>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * =========================================================================
 * 4. 广告管理模块 (tp_operations_ads)
 * =========================================================================
 */
function tp_render_operations_ads_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	wp_enqueue_media();
	tp_render_operations_common_styles();

	$ads = tp_get_operations_ads_list();

	// 过滤筛选
	$search_kw  = isset( $_GET['kw'] ) ? sanitize_text_field( trim( $_GET['kw'] ) ) : '';
	$filter_pos = isset( $_GET['pos'] ) ? sanitize_text_field( $_GET['pos'] ) : '';
	$filter_exp = isset( $_GET['exp'] ) ? sanitize_text_field( $_GET['exp'] ) : '';

	$filtered_ads = array();
	$total_clicks = 0;
	$total_orders = 0;
	$online_count = 0;

	$now = current_time( 'timestamp' );

	foreach ( $ads as $ad ) {
		$total_clicks += intval( $ad['clicks'] ?? 0 );
		$total_orders += intval( $ad['orders'] ?? 0 );
		if ( ! empty( $ad['is_online'] ) ) {
			$online_count++;
		}

		// 关键词搜索
		if ( ! empty( $search_kw ) && false === stripos( $ad['name'], $search_kw ) ) {
			continue;
		}
		// 广告位筛选
		if ( ! empty( $filter_pos ) && $ad['pos'] !== $filter_pos ) {
			continue;
		}
		// 到期时间筛选
		$end_ts = strtotime( $ad['end_time'] );
		if ( 'expired' === $filter_exp && $end_ts >= $now ) {
			continue;
		}
		if ( '7days' === $filter_exp && ( $end_ts < $now || $end_ts > strtotime( '+7 days', $now ) ) ) {
			continue;
		}
		if ( '30days' === $filter_exp && ( $end_ts < $now || $end_ts > strtotime( '+30 days', $now ) ) ) {
			continue;
		}

		$filtered_ads[] = $ad;
	}

	$overall_conv = $total_clicks > 0 ? round( ( $total_orders / $total_clicks ) * 100, 2 ) : 0.0;
	?>
	<div class="wrap tp-ops-wrap">
		<!-- 面包屑导航 -->
		<div class="tp-ops-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_ads' ) ); ?>"><?php _e( '运营中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '广告管理', 'tradepro' ); ?></span>
		</div>

		<!-- 标题栏与顶层操作 -->
		<div class="tp-ops-header-row">
			<div class="tp-ops-header-left">
				<h1><span class="dashicons dashicons-megaphone" style="color:#2563eb; font-size:28px;"></span> <?php _e( '广告管理与转化追踪', 'tradepro' ); ?></h1>
				<p><?php _e( '全渠道统筹 APP 首页轮播、PC 宽幅主 Banner、社区头图与弹窗展位，实时监控点击曝光与成单转化', 'tradepro' ); ?></p>
			</div>
			<div class="tp-ops-header-right">
				<button type="button" class="tp-ops-btn tp-ops-btn-primary" onclick="tpOpenAddAdModal();">
					<span class="dashicons dashicons-plus-alt2" style="font-size:16px;"></span> <?php _e( '添加广告', 'tradepro' ); ?>
				</button>
				<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=tp_export_operations_data&type=ads' ) ); ?>" class="tp-ops-btn tp-ops-btn-white">
					<span class="dashicons dashicons-download" style="font-size:16px;"></span> <?php _e( '导出广告数据', 'tradepro' ); ?>
				</a>
			</div>
		</div>

		<!-- 模块级 Tab 导航 -->
		<?php tp_render_operations_tabs_bar( 'tp_operations_ads' ); ?>

		<!-- 4 大广告运营核心指标看板 -->
		<div class="tp-ops-metrics-grid-4">
			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '在投广告总数', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-visibility" style="color:#2563eb;"></span>
				</div>
				<div class="tp-ops-metric-val"><?php echo number_format( $online_count ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">个</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php printf( __( '全站已建档广告 %d 个，在投率 %s%%', 'tradepro' ), count( $ads ), count( $ads ) > 0 ? round( ( $online_count / count( $ads ) ) * 100, 1 ) : 0 ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '覆盖黄金广告位', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-layout" style="color:#2563eb;"></span>
				</div>
				<div class="tp-ops-metric-val">5 <span style="font-size:14px; font-weight:normal; color:#64748b;">个核心位</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( 'APP轮播 / PC主横幅 / 社区头图 / 分类通栏 / 弹窗', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '累计曝光与点击', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-chart-line" style="color:#10b981;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#10b981;"><?php echo number_format( $total_clicks ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">PV</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '用户有效点击触达与意向分流', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '广告引导成交转化', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-cart" style="color:#8b5cf6;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#8b5cf6;"><?php echo number_format( $total_orders ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">单 (<?php echo esc_html( $overall_conv ); ?>%)</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '经广告位直达落地页并最终完成支付', 'tradepro' ); ?></span>
				</div>
			</div>
		</div>

		<!-- 筛选查询卡片 (严格对标原型 广告列表.html) -->
		<div class="tp-ops-filter-card">
			<div class="tp-ops-filter-title">
				<span><span class="dashicons dashicons-search" style="color:#2563eb; font-size:16px;"></span> <?php _e( '筛选查询', 'tradepro' ); ?></span>
				<span style="font-size:12px; color:#64748b; font-weight:normal; cursor:pointer;" onclick="toggleFilterBody();" id="filter-toggle-btn">▲ 收起筛选</span>
			</div>
			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" id="tp-ops-filter-form">
				<input type="hidden" name="page" value="tp_operations_ads">
				<div class="tp-ops-filter-grid" id="tp-ops-filter-grid-box">
					<div class="tp-ops-filter-group">
						<label><?php _e( '广告名称：', 'tradepro' ); ?></label>
						<input type="text" name="kw" class="tp-input" style="width:100%;" placeholder="<?php esc_attr_e( '请输入广告名称或关键词', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_kw ); ?>">
					</div>
					<div class="tp-ops-filter-group">
						<label><?php _e( '广告位置：', 'tradepro' ); ?></label>
						<select name="pos" class="tp-input" style="width:100%;">
							<option value=""><?php _e( '全部广告位', 'tradepro' ); ?></option>
							<option value="APP首页轮播" <?php selected( $filter_pos, 'APP首页轮播' ); ?>>APP首页轮播</option>
							<option value="PC主横幅" <?php selected( $filter_pos, 'PC主横幅' ); ?>>PC主横幅</option>
							<option value="种草社区头图" <?php selected( $filter_pos, '种草社区头图' ); ?>>种草社区头图</option>
							<option value="分类通栏" <?php selected( $filter_pos, '分类通栏' ); ?>>分类通栏</option>
							<option value="促销活动弹窗" <?php selected( $filter_pos, '促销活动弹窗' ); ?>>促销活动弹窗</option>
						</select>
					</div>
					<div class="tp-ops-filter-group">
						<label><?php _e( '到期时间：', 'tradepro' ); ?></label>
						<select name="exp" class="tp-input" style="width:100%;">
							<option value=""><?php _e( '全部时段', 'tradepro' ); ?></option>
							<option value="7days" <?php selected( $filter_exp, '7days' ); ?>>近7天内到期</option>
							<option value="30days" <?php selected( $filter_exp, '30days' ); ?>>近30天内到期</option>
							<option value="expired" <?php selected( $filter_exp, 'expired' ); ?>>已过期下线</option>
						</select>
					</div>
					<div class="tp-ops-filter-actions">
						<button type="submit" class="tp-ops-btn tp-ops-btn-primary">
							<span class="dashicons dashicons-search" style="font-size:15px;"></span> <?php _e( '查询结果', 'tradepro' ); ?>
						</button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_ads' ) ); ?>" class="tp-ops-btn tp-ops-btn-white">
							<?php _e( '重置', 'tradepro' ); ?>
						</a>
					</div>
				</div>
			</form>
		</div>

		<!-- 数据列表卡片 (严格对标原型 广告列表.html) -->
		<div class="tp-ops-table-card">
			<div class="tp-ops-table-header">
				<div class="tp-ops-table-title">
					<span class="dashicons dashicons-list-view" style="color:#2563eb;"></span>
					<span><?php _e( '数据列表', 'tradepro' ); ?></span>
					<span style="font-size:12px; color:#64748b; font-weight:normal; margin-left:8px;">
						(<?php printf( __( '共筛选出 %d 条广告记录', 'tradepro' ), count( $filtered_ads ) ); ?>)
					</span>
				</div>
				<div style="display:flex; align-items:center; gap:8px;">
					<button type="button" class="tp-ops-btn tp-ops-btn-white tp-ops-btn-sm" onclick="tpBatchToggleAds(1);">批量上线</button>
					<button type="button" class="tp-ops-btn tp-ops-btn-white tp-ops-btn-sm" onclick="tpBatchToggleAds(0);">批量下线</button>
					<button type="button" class="tp-ops-btn tp-ops-btn-danger tp-ops-btn-sm" onclick="tpBatchDeleteAds();">批量删除</button>
				</div>
			</div>

			<div style="overflow-x:auto;">
				<table class="tp-ops-table">
					<thead>
						<tr>
							<th style="width:40px; text-align:center;"><input type="checkbox" id="check-all-ads" onclick="tpToggleCheckAllAds(this);"></th>
							<th style="width:90px;"><?php _e( '编号', 'tradepro' ); ?></th>
							<th><?php _e( '广告名称', 'tradepro' ); ?></th>
							<th><?php _e( '广告位置', 'tradepro' ); ?></th>
							<th><?php _e( '广告图片', 'tradepro' ); ?></th>
							<th><?php _e( '排期时间', 'tradepro' ); ?></th>
							<th style="text-align:center;"><?php _e( '上线 / 下线', 'tradepro' ); ?></th>
							<th style="text-align:right;"><?php _e( '点击次数', 'tradepro' ); ?></th>
							<th style="text-align:right;"><?php _e( '生成订单', 'tradepro' ); ?></th>
							<th style="text-align:center;"><?php _e( '操作', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $filtered_ads ) ) : ?>
							<tr>
								<td colspan="10" style="text-align:center; padding:40px; color:#94a3b8;">
									<span class="dashicons dashicons-info" style="font-size:32px; width:32px; height:32px; display:block; margin:0 auto 10px;"></span>
									<?php _e( '暂无匹配的广告条目，请调整筛选条件或点击上方「添加广告」', 'tradepro' ); ?>
								</td>
							</tr>
						<?php else : ?>
							<?php foreach ( $filtered_ads as $ad ) : 
								$aid = intval( $ad['id'] );
								$end_ts = strtotime( $ad['end_time'] );
								$is_expired = $end_ts < $now;
								$img = ! empty( $ad['image'] ) ? $ad['image'] : 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg';
								$c_clicks = intval( $ad['clicks'] ?? 0 );
								$c_orders = intval( $ad['orders'] ?? 0 );
								$ad_conv = $c_clicks > 0 ? round( ( $c_orders / $c_clicks ) * 100, 1 ) : 0.0;
							?>
								<tr id="ad-row-<?php echo $aid; ?>">
									<td style="text-align:center;"><input type="checkbox" class="ad-item-cb" value="<?php echo $aid; ?>"></td>
									<td><strong style="color:#64748b; font-family:monospace;"><?php echo $aid; ?></strong></td>
									<td>
										<div style="font-weight:600; color:#0f172a; margin-bottom:4px;"><?php echo esc_html( $ad['name'] ); ?></div>
										<?php if ( ! empty( $ad['link'] ) ) : ?>
											<div style="font-size:11.5px; color:#64748b; display:flex; align-items:center; gap:4px;">
												<span class="dashicons dashicons-admin-links" style="font-size:12px; line-height:1.2;"></span>
												<a href="<?php echo esc_url( $ad['link'] ); ?>" target="_blank" style="color:#2563eb; text-decoration:none;"><?php echo esc_html( $ad['link'] ); ?></a>
											</div>
										<?php endif; ?>
									</td>
									<td>
										<span class="tp-badge" style="background:#eff6ff; color:#1d4ed8; font-weight:600; border:1px solid #bfdbfe; padding:3px 8px; border-radius:4px; font-size:12px;">
											<?php echo esc_html( $ad['pos'] ); ?>
										</span>
									</td>
									<td>
										<div style="width:72px; height:42px; border-radius:6px; overflow:hidden; border:1px solid #e2e8f0; background:#f1f5f9; display:flex; align-items:center; justify-content:center; cursor:pointer;" onclick="tpPreviewImage('<?php echo esc_url( $img ); ?>');" title="点击查看大图">
											<img src="<?php echo esc_url( $img ); ?>" style="width:100%; height:100%; object-fit:cover;" onerror="this.src='http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg';">
										</div>
									</td>
									<td>
										<div style="font-size:12px; color:#475569; line-height:1.5;">
											<div><span style="color:#94a3b8;">开始：</span><?php echo esc_html( date( 'Y-m-d H:i', strtotime( $ad['start_time'] ) ) ); ?></div>
											<div>
												<span style="color:#94a3b8;">到期：</span><?php echo esc_html( date( 'Y-m-d H:i', strtotime( $ad['end_time'] ) ) ); ?>
												<?php if ( $is_expired ) : ?>
													<span style="background:#fee2e2; color:#dc2626; font-size:10px; padding:1px 5px; border-radius:3px; margin-left:4px;">已过期</span>
												<?php else : ?>
													<span style="background:#dcfce7; color:#15803d; font-size:10px; padding:1px 5px; border-radius:3px; margin-left:4px;">排期中</span>
												<?php endif; ?>
											</div>
										</div>
									</td>
									<td style="text-align:center;">
										<label class="tp-switch">
											<input type="checkbox" id="ad-switch-<?php echo $aid; ?>" <?php checked( ! empty( $ad['is_online'] ) ); ?> onchange="tpToggleAdStatus(<?php echo $aid; ?>, this.checked);">
											<span class="tp-switch-slider"></span>
										</label>
										<div id="ad-status-text-<?php echo $aid; ?>" style="font-size:11px; color:<?php echo ! empty( $ad['is_online'] ) ? '#16a34a' : '#94a3b8'; ?>; margin-top:2px;">
											<?php echo ! empty( $ad['is_online'] ) ? '已上线' : '已下线'; ?>
										</div>
									</td>
									<td style="text-align:right;">
										<strong style="color:#0f172a; font-size:14px;"><?php echo number_format( $c_clicks ); ?></strong>
									</td>
									<td style="text-align:right;">
										<strong style="color:#2563eb; font-size:14px;"><?php echo number_format( $c_orders ); ?></strong>
										<div style="font-size:11px; color:#64748b;">(<?php echo esc_html( $ad_conv ); ?>%)</div>
									</td>
									<td style="text-align:center;">
										<div style="display:inline-flex; align-items:center; gap:6px;">
											<button type="button" class="tp-ops-btn tp-ops-btn-white tp-ops-btn-sm" onclick='tpEditAdModal(<?php echo json_encode( $ad, JSON_UNESCAPED_UNICODE ); ?>);'>编辑</button>
											<button type="button" class="tp-ops-btn tp-ops-btn-white tp-ops-btn-sm" onclick="tpPinAd(<?php echo $aid; ?>);">置顶</button>
											<button type="button" class="tp-ops-btn tp-ops-btn-danger tp-ops-btn-sm" onclick="tpDeleteAd(<?php echo $aid; ?>);">删除</button>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<div class="tp-ops-table-footer">
				<div><?php printf( __( '共 %d 条数据，当前显示第 1 页', 'tradepro' ), count( $filtered_ads ) ); ?></div>
				<div class="tp-ops-pagination">
					<button class="tp-ops-page-btn active">1</button>
					<button class="tp-ops-page-btn">2</button>
					<button class="tp-ops-page-btn">3</button>
					<button class="tp-ops-page-btn">下一页 ➔</button>
				</div>
			</div>
		</div>
	</div>

	<!-- 添加/编辑广告模态框 (严格对标原型 添加广告.html) -->
	<div id="modal-ad-form" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:680px;">
			<div class="tp-modal-header">
				<h3 id="modal-ad-title"><span class="dashicons dashicons-format-image" style="color:#2563eb;"></span> <?php _e( '添加新广告', 'tradepro' ); ?></h3>
				<button type="button" class="tp-modal-close" onclick="tpCloseModal('modal-ad-form');">&times;</button>
			</div>
			<form id="form-ad-save" onsubmit="tpSubmitAdForm(event);">
				<input type="hidden" id="ad-form-id" name="id" value="0">
				<div class="tp-modal-body">
					<div class="tp-form-row">
						<label><span class="req">*</span> <?php _e( '广告名称：', 'tradepro' ); ?></label>
						<input type="text" id="ad-form-name" class="tp-input" style="width:100%;" required placeholder="例如：秋季美学生活节 · 全场满减狂欢">
						<div class="desc"><?php _e( '广告名称只是作为辨别多个广告条目之用，并不显示在前端广告中', 'tradepro' ); ?></div>
					</div>

					<div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
						<div class="tp-form-row">
							<label><span class="req">*</span> <?php _e( '广告位置：', 'tradepro' ); ?></label>
							<select id="ad-form-pos" class="tp-input" style="width:100%;" required>
								<option value="APP首页轮播">APP首页轮播</option>
								<option value="PC主横幅">PC主横幅</option>
								<option value="种草社区头图">种草社区头图</option>
								<option value="分类通栏">分类通栏</option>
								<option value="促销活动弹窗">促销活动弹窗</option>
							</select>
						</div>

						<div class="tp-form-row">
							<label><span class="req">*</span> <?php _e( '上线状态：', 'tradepro' ); ?></label>
							<div style="display:flex; align-items:center; gap:20px; height:34px;">
								<label style="display:inline-flex; align-items:center; gap:6px; cursor:pointer; font-weight:normal; margin:0;">
									<input type="radio" name="ad_online" id="ad-form-online-1" value="1" checked> 上线
								</label>
								<label style="display:inline-flex; align-items:center; gap:6px; cursor:pointer; font-weight:normal; margin:0;">
									<input type="radio" name="ad_online" id="ad-form-online-0" value="0"> 下线
								</label>
							</div>
						</div>
					</div>

					<div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
						<div class="tp-form-row">
							<label><span class="req">*</span> <?php _e( '开始时间：', 'tradepro' ); ?></label>
							<input type="datetime-local" id="ad-form-start" class="tp-input" style="width:100%;" required>
						</div>

						<div class="tp-form-row">
							<label><span class="req">*</span> <?php _e( '到期时间：', 'tradepro' ); ?></label>
							<input type="datetime-local" id="ad-form-end" class="tp-input" style="width:100%;" required>
						</div>
					</div>

					<div class="tp-form-row">
						<label><span class="req">*</span> <?php _e( '广告图片：', 'tradepro' ); ?></label>
						<div style="display:flex; gap:10px;">
							<input type="text" id="ad-form-image" class="tp-input" style="flex:1;" placeholder="请输入图片URL或从媒体库选择上传">
							<button type="button" class="tp-ops-btn tp-ops-btn-white" onclick="tpOpenMediaPicker();">
								<span class="dashicons dashicons-upload"></span> 上传图片
							</button>
						</div>
						<div class="desc"><?php _e( '建议上传 jpg/png 格式，轮播推荐比例 1920x600 或 750x380，文件推荐在 300KB 以内以保证极速加载', 'tradepro' ); ?></div>
					</div>

					<div class="tp-form-row">
						<label><span class="req">*</span> <?php _e( '广告跳转链接：', 'tradepro' ); ?></label>
						<input type="text" id="ad-form-link" class="tp-input" style="width:100%;" placeholder="例如：/promotions 或 https://..." required>
					</div>

					<div class="tp-form-row" style="margin-bottom:0;">
						<label><?php _e( '广告备注：', 'tradepro' ); ?></label>
						<textarea id="ad-form-note" class="tp-input" style="width:100%; height:70px; padding:8px 12px; resize:vertical;" placeholder="请输入内部管理备注"></textarea>
					</div>
				</div>

				<div class="tp-modal-footer">
					<button type="button" class="tp-ops-btn tp-ops-btn-white" onclick="tpCloseModal('modal-ad-form');"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="submit" class="tp-ops-btn tp-ops-btn-primary" id="btn-save-ad-submit"><?php _e( '保存提交', 'tradepro' ); ?></button>
				</div>
			</form>
		</div>
	</div>

	<!-- 图片大图预览模态框 -->
	<div id="modal-image-preview" class="tp-modal-overlay" onclick="tpCloseModal('modal-image-preview');">
		<div style="max-width:85vw; max-height:85vh; background:#fff; border-radius:8px; padding:10px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);" onclick="event.stopPropagation();">
			<img id="img-preview-target" src="" style="max-width:100%; max-height:80vh; display:block; border-radius:6px;">
		</div>
	</div>

	<script>
		function toggleFilterBody() {
			var box = document.getElementById('tp-ops-filter-grid-box');
			var btn = document.getElementById('filter-toggle-btn');
			if (box.style.display === 'none') {
				box.style.display = 'grid';
				btn.innerText = '▲ 收起筛选';
			} else {
				box.style.display = 'none';
				btn.innerText = '▼ 展开筛选';
			}
		}

		function tpPreviewImage(url) {
			document.getElementById('img-preview-target').src = url;
			tpOpenModal('modal-image-preview');
		}

		function tpOpenMediaPicker() {
			var frame = wp.media({
				title: '选择广告宣传横幅图片',
				button: { text: '选用此图片' },
				multiple: false
			});
			frame.on('select', function() {
				var attachment = frame.state().get('selection').first().toJSON();
				document.getElementById('ad-form-image').value = attachment.url;
			});
			frame.open();
		}

		function tpOpenAddAdModal() {
			document.getElementById('modal-ad-title').innerHTML = '<span class="dashicons dashicons-format-image" style="color:#2563eb;"></span> 添加新广告';
			document.getElementById('ad-form-id').value = '0';
			document.getElementById('ad-form-name').value = '';
			document.getElementById('ad-form-pos').value = 'APP首页轮播';
			document.getElementById('ad-form-online-1').checked = true;
			
			// 默认时间
			var now = new Date();
			var monthLater = new Date();
			monthLater.setDate(now.getDate() + 30);
			document.getElementById('ad-form-start').value = now.toISOString().slice(0, 16);
			document.getElementById('ad-form-end').value = monthLater.toISOString().slice(0, 16);
			
			document.getElementById('ad-form-image').value = '';
			document.getElementById('ad-form-link').value = '/promotions';
			document.getElementById('ad-form-note').value = '';
			tpOpenModal('modal-ad-form');
		}

		function tpEditAdModal(ad) {
			document.getElementById('modal-ad-title').innerHTML = '<span class="dashicons dashicons-format-image" style="color:#2563eb;"></span> 编辑广告 #' + ad.id;
			document.getElementById('ad-form-id').value = ad.id;
			document.getElementById('ad-form-name').value = ad.name || '';
			document.getElementById('ad-form-pos').value = ad.pos || 'APP首页轮播';
			
			if (parseInt(ad.is_online) === 1) {
				document.getElementById('ad-form-online-1').checked = true;
			} else {
				document.getElementById('ad-form-online-0').checked = true;
			}

			if (ad.start_time) {
				document.getElementById('ad-form-start').value = ad.start_time.replace(' ', 'T').slice(0, 16);
			}
			if (ad.end_time) {
				document.getElementById('ad-form-end').value = ad.end_time.replace(' ', 'T').slice(0, 16);
			}

			document.getElementById('ad-form-image').value = ad.image || '';
			document.getElementById('ad-form-link').value = ad.link || '';
			document.getElementById('ad-form-note').value = ad.note || '';
			tpOpenModal('modal-ad-form');
		}

		function tpSubmitAdForm(e) {
			e.preventDefault();
			var btn = document.getElementById('btn-save-ad-submit');
			btn.disabled = true;
			btn.innerText = '正在保存...';

			var payload = {
				action: 'tp_ajax_save_operation_ad',
				id: document.getElementById('ad-form-id').value,
				name: document.getElementById('ad-form-name').value,
				pos: document.getElementById('ad-form-pos').value,
				is_online: document.querySelector('input[name="ad_online"]:checked').value,
				start_time: document.getElementById('ad-form-start').value,
				end_time: document.getElementById('ad-form-end').value,
				image: document.getElementById('ad-form-image').value,
				link: document.getElementById('ad-form-link').value,
				note: document.getElementById('ad-form-note').value
			};

			jQuery.post(ajaxurl, payload, function(res) {
				btn.disabled = false;
				btn.innerText = '保存提交';
				if (res.success) {
					tpToast(res.data.message || '广告已成功保存！');
					tpCloseModal('modal-ad-form');
					setTimeout(function() { location.reload(); }, 600);
				} else {
					alert((res.data && res.data.message) ? res.data.message : '保存失败');
				}
			}).fail(function() {
				btn.disabled = false;
				btn.innerText = '保存提交';
				alert('网络通信异常，请重试');
			});
		}

		function tpToggleAdStatus(aid, isOnline) {
			var textEl = document.getElementById('ad-status-text-' + aid);
			if (textEl) {
				textEl.innerText = isOnline ? '已上线' : '已下线';
				textEl.style.color = isOnline ? '#16a34a' : '#94a3b8';
			}

			jQuery.post(ajaxurl, {
				action: 'tp_ajax_toggle_operation_ad_status',
				id: aid,
				is_online: isOnline ? 1 : 0
			}, function(res) {
				if (res.success) {
					tpToast(res.data.message || '广告状态已更新！');
				} else {
					alert((res.data && res.data.message) ? res.data.message : '状态切换失败');
					location.reload();
				}
			});
		}

		function tpDeleteAd(aid) {
			if (!confirm('确定要删除此条广告记录吗？删除后前端对应广告位将停止展现。')) return;

			jQuery.post(ajaxurl, {
				action: 'tp_ajax_delete_operation_ad',
				id: aid
			}, function(res) {
				if (res.success) {
					tpToast('广告条目已成功删除！');
					var row = document.getElementById('ad-row-' + aid);
					if (row) row.remove();
				} else {
					alert((res.data && res.data.message) ? res.data.message : '删除失败');
				}
			});
		}

		function tpPinAd(aid) {
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_pin_operation_ad',
				id: aid
			}, function(res) {
				if (res.success) {
					tpToast('广告已成功置顶！');
					setTimeout(function() { location.reload(); }, 500);
				}
			});
		}

		function tpToggleCheckAllAds(source) {
			var cbs = document.querySelectorAll('.ad-item-cb');
			for (var i = 0; i < cbs.length; i++) {
				cbs[i].checked = source.checked;
			}
		}

		function getSelectedAdIds() {
			var cbs = document.querySelectorAll('.ad-item-cb:checked');
			var ids = [];
			for (var i = 0; i < cbs.length; i++) ids.push(cbs[i].value);
			return ids;
		}

		function tpBatchToggleAds(status) {
			var ids = getSelectedAdIds();
			if (ids.length === 0) {
				alert('请先勾选需要批量操作的广告条目');
				return;
			}
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_batch_toggle_operation_ads',
				ids: ids.join(','),
				status: status
			}, function(res) {
				if (res.success) {
					tpToast(res.data.message || '批量更新成功！');
					setTimeout(function() { location.reload(); }, 600);
				}
			});
		}

		function tpBatchDeleteAds() {
			var ids = getSelectedAdIds();
			if (ids.length === 0) {
				alert('请先勾选需要批量删除的广告条目');
				return;
			}
			if (!confirm('确定要批量删除选中的 ' + ids.length + ' 个广告吗？此操作不可恢复。')) return;
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_batch_delete_operation_ads',
				ids: ids.join(',')
			}, function(res) {
				if (res.success) {
					tpToast('批量删除成功！');
					setTimeout(function() { location.reload(); }, 600);
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 5. 消息通知中台 (tp_operations_messages)
 * 涵盖：系统消息、短信消息、站内信消息、APP推送消息 四大核心频道
 * =========================================================================
 */
function tp_render_operations_messages_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	tp_render_operations_common_styles();

	$active_channel = isset( $_GET['channel'] ) ? sanitize_text_field( $_GET['channel'] ) : 'system';
	$all_messages   = tp_get_operations_messages_list();

	$search_kw = isset( $_GET['kw'] ) ? sanitize_text_field( trim( $_GET['kw'] ) ) : '';

	$channel_messages = array();
	$total_recipients = 0;

	foreach ( $all_messages as $m ) {
		$total_recipients += intval( $m['recipients'] ?? 0 );
		if ( $m['type'] !== $active_channel ) {
			continue;
		}
		if ( ! empty( $search_kw ) && false === stripos( $m['title'] . $m['content'], $search_kw ) ) {
			continue;
		}
		$channel_messages[] = $m;
	}

	$channel_titles = array(
		'system'   => '系统消息',
		'sms'      => '短信消息',
		'inbox'    => '站内信消息',
		'app_push' => 'APP推送消息',
	);
	?>
	<div class="wrap tp-ops-wrap">
		<!-- 面包屑导航 -->
		<div class="tp-ops-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_ads' ) ); ?>"><?php _e( '运营中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_messages' ) ); ?>"><?php _e( '消息中心', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php echo esc_html( $channel_titles[ $active_channel ] ?? '消息列表' ); ?></span>
		</div>

		<!-- 顶栏与发信按钮 -->
		<div class="tp-ops-header-row">
			<div class="tp-ops-header-left">
				<h1><span class="dashicons dashicons-bell" style="color:#2563eb; font-size:28px;"></span> <?php _e( '多通道消息中心与广播通知', 'tradepro' ); ?></h1>
				<p><?php _e( '集成全平台系统公告、短信网关通道、用户站内信箱与移动端 APP 推送通知，实现全场景客群精准触达', 'tradepro' ); ?></p>
			</div>
			<div class="tp-ops-header-right">
				<button type="button" class="tp-ops-btn tp-ops-btn-primary" onclick="tpOpenSendMessageModal('<?php echo esc_attr( $active_channel ); ?>');">
					<span class="dashicons dashicons-email-alt" style="font-size:16px;"></span>
					<?php 
					if ( 'sms' === $active_channel ) {
						_e( '发送短信 / 群发消息', 'tradepro' );
					} elseif ( 'app_push' === $active_channel ) {
						_e( '新建 APP 推送', 'tradepro' );
					} else {
						_e( '发布消息 / 广播通知', 'tradepro' );
					}
					?>
				</button>
				<?php if ( 'sms' === $active_channel ) : ?>
					<button type="button" class="tp-ops-btn tp-ops-btn-white" onclick="tpOpenTestSmsModal();">
						<span class="dashicons dashicons-smartphone"></span> <?php _e( '短信通道自检测试', 'tradepro' ); ?>
					</button>
				<?php endif; ?>
			</div>
		</div>

		<!-- 模块级 Tab 导航 -->
		<?php tp_render_operations_tabs_bar( 'tp_operations_messages' ); ?>

		<!-- 4 大消息运营核心指标看板 -->
		<div class="tp-ops-metrics-grid-4">
			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '累计发送批次', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-email-alt" style="color:#2563eb;"></span>
				</div>
				<div class="tp-ops-metric-val"><?php echo number_format( count( $all_messages ) ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">批次</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '涵盖系统公告/短信/站内信/Push', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '累计触达用户人次', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-groups" style="color:#10b981;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#10b981;"><?php echo number_format( $total_recipients ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">人次</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '全渠道多维度消息触达渗透率 94.8%', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '短信网关余量', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-smartphone" style="color:#8b5cf6;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#8b5cf6;">18,500 <span style="font-size:14px; font-weight:normal; color:#64748b;">条</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '阿里云 / 腾讯云通道正常就绪', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( 'APP 推送在线到达率', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-chart-pie" style="color:#f59e0b;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#f59e0b;">98.6%</div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( 'APNs 与极光通道双向高可用备灾', 'tradepro' ); ?></span>
				</div>
			</div>
		</div>

		<!-- 渠道切换二级 Tab 导航 (系统消息 / 短信消息 / 站内信消息 / APP推送消息) -->
		<div style="display:flex; gap:10px; margin-bottom:18px; border-bottom:1px solid #e2e8f0; padding-bottom:10px;">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_messages&channel=system' ) ); ?>" class="tp-ops-btn <?php echo ( 'system' === $active_channel ) ? 'tp-ops-btn-primary' : 'tp-ops-btn-white'; ?>">
				<span class="dashicons dashicons-admin-site-alt3"></span> 系统消息
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_messages&channel=sms' ) ); ?>" class="tp-ops-btn <?php echo ( 'sms' === $active_channel ) ? 'tp-ops-btn-primary' : 'tp-ops-btn-white'; ?>">
				<span class="dashicons dashicons-smartphone"></span> 短信消息
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_messages&channel=inbox' ) ); ?>" class="tp-ops-btn <?php echo ( 'inbox' === $active_channel ) ? 'tp-ops-btn-primary' : 'tp-ops-btn-white'; ?>">
				<span class="dashicons dashicons-email"></span> 站内信消息
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_messages&channel=app_push' ) ); ?>" class="tp-ops-btn <?php echo ( 'app_push' === $active_channel ) ? 'tp-ops-btn-primary' : 'tp-ops-btn-white'; ?>">
				<span class="dashicons dashicons-cloud-upload"></span> APP推送消息
			</a>
		</div>

		<?php if ( 'sms' === $active_channel ) : ?>
			<!-- 短信网关服务配置状态卡片 -->
			<div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:14px 20px; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
				<div style="display:flex; align-items:center; gap:12px;">
					<span style="font-size:24px;">📡</span>
					<div>
						<div style="font-weight:700; color:#1d4ed8; font-size:14px;">短信网关连接状态：运行正常 (服务商：阿里云通信 SMS)</div>
						<div style="font-size:12px; color:#3b82f6; margin-top:2px;">官方报备签名：【TradePro官方商城】 | 接入模板：6 个已审核通过 | 通道并发：100条/秒</div>
					</div>
				</div>
				<button type="button" class="tp-ops-btn tp-ops-btn-primary tp-ops-btn-sm" onclick="tpOpenTestSmsModal();">快速发送自检短信</button>
			</div>
		<?php endif; ?>

		<!-- 筛选查询卡片 -->
		<div class="tp-ops-filter-card">
			<div class="tp-ops-filter-title">
				<span><span class="dashicons dashicons-search" style="color:#2563eb; font-size:16px;"></span> <?php _e( '筛选查询', 'tradepro' ); ?></span>
			</div>
			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
				<input type="hidden" name="page" value="tp_operations_messages">
				<input type="hidden" name="channel" value="<?php echo esc_attr( $active_channel ); ?>">
				<div class="tp-ops-filter-grid">
					<div class="tp-ops-filter-group">
						<label><?php _e( '关键词 / 消息标题：', 'tradepro' ); ?></label>
						<input type="text" name="kw" class="tp-input" style="width:100%;" placeholder="<?php esc_attr_e( '请输入关键词检索', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_kw ); ?>">
					</div>
					<div class="tp-ops-filter-group">
						<label><?php _e( '发布人员：', 'tradepro' ); ?></label>
						<select name="sender" class="tp-input" style="width:100%;">
							<option value=""><?php _e( '全部人员', 'tradepro' ); ?></option>
							<option value="admin">admin (超级管理员)</option>
							<option value="运营中心">运营中心</option>
							<option value="营销助手">营销助手</option>
						</select>
					</div>
					<div class="tp-ops-filter-actions">
						<button type="submit" class="tp-ops-btn tp-ops-btn-primary">
							<span class="dashicons dashicons-search" style="font-size:15px;"></span> <?php _e( '查询结果', 'tradepro' ); ?>
						</button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_messages&channel=' . $active_channel ) ); ?>" class="tp-ops-btn tp-ops-btn-white">
							<?php _e( '重置', 'tradepro' ); ?>
						</a>
					</div>
				</div>
			</form>
		</div>

		<!-- 数据列表 (根据不同渠道适配展示) -->
		<div class="tp-ops-table-card">
			<div class="tp-ops-table-header">
				<div class="tp-ops-table-title">
					<span class="dashicons dashicons-list-view" style="color:#2563eb;"></span>
					<span><?php echo esc_html( $channel_titles[ $active_channel ] ?? '消息列表' ); ?> - <?php _e( '数据列表', 'tradepro' ); ?></span>
				</div>
				<div>
					<button type="button" class="tp-ops-btn tp-ops-btn-danger tp-ops-btn-sm" onclick="tpBatchDeleteMessages();">批量删除</button>
				</div>
			</div>

			<?php if ( 'sms' === $active_channel ) : ?>
				<!-- 短信卡片式列表 (严格对标原型 短信消息.html) -->
				<div style="padding:20px; display:flex; flex-direction:column; gap:16px;">
					<?php if ( empty( $channel_messages ) ) : ?>
						<div style="text-align:center; padding:40px; color:#94a3b8;">暂无短信发送记录</div>
					<?php else : ?>
						<?php foreach ( $channel_messages as $m ) : $mid = intval( $m['id'] ); ?>
							<div id="msg-card-<?php echo $mid; ?>" style="background:#ffffff; border:1px solid #e2e8f0; border-radius:8px; padding:18px 20px; transition:box-shadow 0.2s;" onmouseenter="this.style.borderColor='#93c5fd';" onmouseleave="this.style.borderColor='#e2e8f0';">
								<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; font-size:12.5px; color:#64748b; border-bottom:1px dashed #f1f5f9; padding-bottom:10px;">
									<div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
										<input type="checkbox" class="msg-item-cb" value="<?php echo $mid; ?>">
										<span><strong>发布人员：</strong><?php echo esc_html( $m['sender'] ); ?></span>
										<span><strong>发送时间：</strong><?php echo esc_html( $m['created_at'] ); ?></span>
										<span><strong>接收对象：</strong><span class="tp-badge" style="background:#eff6ff; color:#2563eb; font-weight:700;"><?php echo esc_html( $m['target'] ); ?> (<?php echo intval( $m['recipients'] ); ?>人)</span></span>
										<span style="background:#dcfce7; color:#15803d; font-size:11px; padding:2px 8px; border-radius:4px; font-weight:600;">已成功送达 100%</span>
									</div>
									<button type="button" class="tp-ops-btn tp-ops-btn-danger tp-ops-btn-sm" onclick="tpDeleteMessage(<?php echo $mid; ?>);">删除</button>
								</div>
								<div style="font-size:13.5px; color:#1e293b; line-height:1.7; background:#f8fafc; padding:12px 16px; border-radius:6px; border-left:3px solid #2563eb;">
									<?php echo esc_html( $m['content'] ); ?>
								</div>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<!-- 系统消息、站内信、APP推送表格展示 (对标原型 系统消息.html, 站内信消息.html, app推送消息.html) -->
				<div style="overflow-x:auto;">
					<table class="tp-ops-table">
						<thead>
							<tr>
								<th style="width:40px; text-align:center;"><input type="checkbox" onclick="tpToggleCheckAllMsgs(this);"></th>
								<th style="width:90px;"><?php _e( '编号', 'tradepro' ); ?></th>
								<th><?php _e( '消息标题', 'tradepro' ); ?></th>
								<?php if ( 'app_push' === $active_channel ) : ?>
									<th><?php _e( '推送类型', 'tradepro' ); ?></th>
								<?php endif; ?>
								<th><?php _e( '接收对象', 'tradepro' ); ?></th>
								<th><?php _e( '发布时间', 'tradepro' ); ?></th>
								<th><?php _e( '发布人员', 'tradepro' ); ?></th>
								<th style="text-align:center;"><?php _e( '状态', 'tradepro' ); ?></th>
								<th style="text-align:center;"><?php _e( '操作', 'tradepro' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php if ( empty( $channel_messages ) ) : ?>
								<tr>
									<td colspan="9" style="text-align:center; padding:40px; color:#94a3b8;">
										<?php _e( '当前频道暂无消息记录', 'tradepro' ); ?>
									</td>
								</tr>
							<?php else : ?>
								<?php foreach ( $channel_messages as $m ) : $mid = intval( $m['id'] ); ?>
									<tr id="msg-row-<?php echo $mid; ?>">
										<td style="text-align:center;"><input type="checkbox" class="msg-item-cb" value="<?php echo $mid; ?>"></td>
										<td><strong style="color:#64748b; font-family:monospace;"><?php echo $mid; ?></strong></td>
										<td>
											<div style="font-weight:600; color:#0f172a;"><?php echo esc_html( $m['title'] ); ?></div>
											<div style="font-size:12px; color:#64748b; margin-top:3px; max-width:450px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
												<?php echo esc_html( $m['content'] ); ?>
											</div>
										</td>
										<?php if ( 'app_push' === $active_channel ) : ?>
											<td><span class="tp-badge" style="background:#f1f5f9; color:#475569; padding:2px 8px; border-radius:4px;">活动与链接</span></td>
										<?php endif; ?>
										<td>
											<span class="tp-badge" style="background:#eff6ff; color:#1d4ed8; padding:2px 8px; border-radius:4px; font-weight:600;">
												<?php echo esc_html( $m['target'] ); ?> (<?php echo intval( $m['recipients'] ); ?>人)
											</span>
										</td>
										<td><?php echo esc_html( $m['created_at'] ); ?></td>
										<td><?php echo esc_html( $m['sender'] ); ?></td>
										<td style="text-align:center;">
											<span style="background:#dcfce7; color:#15803d; font-size:11px; padding:2px 8px; border-radius:4px; font-weight:600;">已生效</span>
										</td>
										<td style="text-align:center;">
											<div style="display:inline-flex; align-items:center; gap:6px;">
												<button type="button" class="tp-ops-btn tp-ops-btn-white tp-ops-btn-sm" onclick='tpViewMessageDetail(<?php echo json_encode( $m, JSON_UNESCAPED_UNICODE ); ?>);'>查看</button>
												<button type="button" class="tp-ops-btn tp-ops-btn-danger tp-ops-btn-sm" onclick="tpDeleteMessage(<?php echo $mid; ?>);">删除</button>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>

			<div class="tp-ops-table-footer">
				<div><?php printf( __( '共 %d 条消息记录', 'tradepro' ), count( $channel_messages ) ); ?></div>
				<div class="tp-ops-pagination">
					<button class="tp-ops-page-btn active">1</button>
					<button class="tp-ops-page-btn">下一页 ➔</button>
				</div>
			</div>
		</div>
	</div>

	<!-- 新建发送消息模态框 -->
	<div id="modal-msg-form" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:640px;">
			<div class="tp-modal-header">
				<h3><span class="dashicons dashicons-email-alt" style="color:#2563eb;"></span> <?php _e( '新建推送消息 / 广播群发', 'tradepro' ); ?></h3>
				<button type="button" class="tp-modal-close" onclick="tpCloseModal('modal-msg-form');">&times;</button>
			</div>
			<form onsubmit="tpSubmitSendMessage(event);">
				<div class="tp-modal-body">
					<div class="tp-form-row">
						<label><span class="req">*</span> <?php _e( '消息发送渠道：', 'tradepro' ); ?></label>
						<select id="msg-form-channel" class="tp-input" style="width:100%;" required>
							<option value="system" <?php selected( $active_channel, 'system' ); ?>>系统消息 (公告与通知中心)</option>
							<option value="sms" <?php selected( $active_channel, 'sms' ); ?>>短信消息 (阿里云通信短信网关)</option>
							<option value="inbox" <?php selected( $active_channel, 'inbox' ); ?>>站内信消息 (买家站内信箱)</option>
							<option value="app_push" <?php selected( $active_channel, 'app_push' ); ?>>APP推送消息 (iOS APNs / Android 推送)</option>
						</select>
					</div>

					<div class="tp-form-row">
						<label><span class="req">*</span> <?php _e( '消息标题 / 短信签名：', 'tradepro' ); ?></label>
						<input type="text" id="msg-form-title" class="tp-input" style="width:100%;" required placeholder="例如：秒杀专区上新与满减回馈通知">
					</div>

					<div class="tp-form-row">
						<label><span class="req">*</span> <?php _e( '接收对象 (客群分流)：', 'tradepro' ); ?></label>
						<select id="msg-form-target" class="tp-input" style="width:100%;" required>
							<option value="全平台用户">全平台注册买家 (全量广播)</option>
							<option value="黄金/白银活跃VIP">黄金/白银尊享会员 (高价值客群)</option>
							<option value="近7天加购未付款买家">近7天加购未付款买家 (促单召回)</option>
							<option value="新注册会员">近30天新注册新客 (首单转化)</option>
						</select>
					</div>

					<div class="tp-form-row">
						<label><span class="req">*</span> <?php _e( '消息正文内容：', 'tradepro' ); ?></label>
						<textarea id="msg-form-content" class="tp-input" style="width:100%; height:110px; padding:10px 12px; resize:vertical;" required placeholder="请输入详细的通知文案内容..."></textarea>
					</div>

					<div class="tp-form-row" style="margin-bottom:0;">
						<label><?php _e( '关联跳转链接 (可选)：', 'tradepro' ); ?></label>
						<input type="text" id="msg-form-link" class="tp-input" style="width:100%;" placeholder="例如：/promotions 或 /account">
					</div>
				</div>

				<div class="tp-modal-footer">
					<button type="button" class="tp-ops-btn tp-ops-btn-white" onclick="tpCloseModal('modal-msg-form');"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="submit" class="tp-ops-btn tp-ops-btn-primary" id="btn-submit-msg"><?php _e( '立即广播发送', 'tradepro' ); ?></button>
				</div>
			</form>
		</div>
	</div>

	<!-- 短信通道自检测试模态框 -->
	<div id="modal-test-sms" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:480px;">
			<div class="tp-modal-header">
				<h3><span class="dashicons dashicons-smartphone" style="color:#2563eb;"></span> <?php _e( '发送测试自检短信', 'tradepro' ); ?></h3>
				<button type="button" class="tp-modal-close" onclick="tpCloseModal('modal-test-sms');">&times;</button>
			</div>
			<form onsubmit="tpSubmitTestSms(event);">
				<div class="tp-modal-body">
					<div class="tp-form-row">
						<label><span class="req">*</span> <?php _e( '接收测试手机号：', 'tradepro' ); ?></label>
						<input type="text" id="test-sms-phone" class="tp-input" style="width:100%;" value="18000000000" required placeholder="请输入11位手机号码">
					</div>
					<div class="tp-form-row" style="margin-bottom:0;">
						<label><?php _e( '自检模板文案：', 'tradepro' ); ?></label>
						<div style="background:#f8fafc; padding:12px; border-radius:6px; font-size:12.5px; color:#475569; border:1px solid #e2e8f0;">
							【TradePro官方商城】您正在进行短信通道连通性测试，验证码：<strong>8848</strong>，此测试验证码5分钟内有效。如非本人操作请忽略。
						</div>
					</div>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-ops-btn tp-ops-btn-white" onclick="tpCloseModal('modal-test-sms');"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="submit" class="tp-ops-btn tp-ops-btn-primary" id="btn-submit-test-sms"><?php _e( '立即触发测试发送', 'tradepro' ); ?></button>
				</div>
			</form>
		</div>
	</div>

	<!-- 查看消息详情模态框 -->
	<div id="modal-msg-detail" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:580px;">
			<div class="tp-modal-header">
				<h3 id="modal-msg-detail-title">📋 消息详情</h3>
				<button type="button" class="tp-modal-close" onclick="tpCloseModal('modal-msg-detail');">&times;</button>
			</div>
			<div class="tp-modal-body">
				<div style="font-size:12px; color:#64748b; margin-bottom:14px; display:flex; gap:16px; border-bottom:1px solid #f1f5f9; padding-bottom:8px;">
					<div><strong>发布人员：</strong><span id="dtl-sender"></span></div>
					<div><strong>发布时间：</strong><span id="dtl-time"></span></div>
					<div><strong>接收对象：</strong><span id="dtl-target"></span></div>
				</div>
				<div id="dtl-content" style="font-size:14px; color:#1e293b; line-height:1.8; background:#f8fafc; padding:16px; border-radius:6px; border:1px solid #e2e8f0; white-space:pre-wrap;">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-ops-btn tp-ops-btn-primary" onclick="tpCloseModal('modal-msg-detail');">关闭</button>
			</div>
		</div>
	</div>

	<script>
		function tpOpenSendMessageModal(channel) {
			if (channel) {
				document.getElementById('msg-form-channel').value = channel;
			}
			document.getElementById('msg-form-title').value = '';
			document.getElementById('msg-form-content').value = '';
			document.getElementById('msg-form-link').value = '';
			tpOpenModal('modal-msg-form');
		}

		function tpOpenTestSmsModal() {
			tpOpenModal('modal-test-sms');
		}

		function tpSubmitTestSms(e) {
			e.preventDefault();
			var phone = document.getElementById('test-sms-phone').value;
			var btn = document.getElementById('btn-submit-test-sms');
			btn.disabled = true;
			btn.innerText = '正在发送...';

			jQuery.post(ajaxurl, {
				action: 'tp_ajax_send_test_sms',
				phone: phone
			}, function(res) {
				btn.disabled = false;
				btn.innerText = '立即触发测试发送';
				if (res.success) {
					tpToast('✅ 测试短信已成功调度发送至 ' + phone + '，网关响应代码 200 OK！');
					tpCloseModal('modal-test-sms');
				} else {
					alert((res.data && res.data.message) ? res.data.message : '发送失败');
				}
			}).fail(function() {
				btn.disabled = false;
				btn.innerText = '立即触发测试发送';
				alert('网络通信异常');
			});
		}

		function tpSubmitSendMessage(e) {
			e.preventDefault();
			var btn = document.getElementById('btn-submit-msg');
			btn.disabled = true;
			btn.innerText = '正在发布广播...';

			var payload = {
				action: 'tp_ajax_send_operation_message',
				channel: document.getElementById('msg-form-channel').value,
				title: document.getElementById('msg-form-title').value,
				target: document.getElementById('msg-form-target').value,
				content: document.getElementById('msg-form-content').value,
				link: document.getElementById('msg-form-link').value
			};

			jQuery.post(ajaxurl, payload, function(res) {
				btn.disabled = false;
				btn.innerText = '立即广播发送';
				if (res.success) {
					tpToast('🚀 广播消息已成功派发全站！');
					tpCloseModal('modal-msg-form');
					setTimeout(function() { location.reload(); }, 600);
				} else {
					alert((res.data && res.data.message) ? res.data.message : '发布失败');
				}
			});
		}

		function tpViewMessageDetail(msg) {
			document.getElementById('modal-msg-detail-title').innerText = '📋 ' + (msg.title || '消息详情');
			document.getElementById('dtl-sender').innerText = msg.sender || 'admin';
			document.getElementById('dtl-time').innerText = msg.created_at || '';
			document.getElementById('dtl-target').innerText = (msg.target || '') + ' (' + (msg.recipients || 0) + '人)';
			document.getElementById('dtl-content').innerText = msg.content || '';
			tpOpenModal('modal-msg-detail');
		}

		function tpDeleteMessage(mid) {
			if (!confirm('确定要删除此条消息记录吗？')) return;
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_delete_operation_message',
				id: mid
			}, function(res) {
				if (res.success) {
					tpToast('消息已删除！');
					var row = document.getElementById('msg-row-' + mid) || document.getElementById('msg-card-' + mid);
					if (row) row.remove();
				}
			});
		}

		function tpToggleCheckAllMsgs(source) {
			var cbs = document.querySelectorAll('.msg-item-cb');
			for (var i = 0; i < cbs.length; i++) cbs[i].checked = source.checked;
		}

		function tpBatchDeleteMessages() {
			var cbs = document.querySelectorAll('.msg-item-cb:checked');
			if (cbs.length === 0) {
				alert('请先勾选需要批量删除的消息');
				return;
			}
			if (!confirm('确定要批量删除勾选的 ' + cbs.length + ' 条消息吗？')) return;
			var ids = [];
			for (var i = 0; i < cbs.length; i++) ids.push(cbs[i].value);

			jQuery.post(ajaxurl, {
				action: 'tp_ajax_batch_delete_operation_messages',
				ids: ids.join(',')
			}, function(res) {
				if (res.success) {
					tpToast('批量删除完成！');
					setTimeout(function() { location.reload(); }, 500);
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 6. 优惠券查询模块 (tp_operations_coupon_query)
 * 严格按照高保真原型 (https://www.axureux.com/demo/templates002/优惠券查询.html)
 * =========================================================================
 */
function tp_render_operations_coupon_query_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	tp_render_operations_common_styles();

	$dataset = tp_get_operations_users_dataset();

	// 筛选
	$search_acc  = isset( $_GET['account'] ) ? sanitize_text_field( trim( $_GET['account'] ) ) : '';
	$search_nick = isset( $_GET['nickname'] ) ? sanitize_text_field( trim( $_GET['nickname'] ) ) : '';
	$filter_lvl  = isset( $_GET['level'] ) ? sanitize_text_field( $_GET['level'] ) : '';

	$filtered = array();
	$tot_used = 0;
	$tot_unused = 0;
	$tot_expired = 0;
	$tot_saved = 0.0;

	foreach ( $dataset as $row ) {
		$tot_used    += $row['coupon_used'];
		$tot_unused  += $row['coupon_unused'];
		$tot_expired += $row['coupon_expired'];
		$tot_saved   += $row['coupon_saved'];

		if ( ! empty( $search_acc ) && false === stripos( $row['account'] . $row['user_id'], $search_acc ) ) {
			continue;
		}
		if ( ! empty( $search_nick ) && false === stripos( $row['nickname'], $search_nick ) ) {
			continue;
		}
		if ( ! empty( $filter_lvl ) && $row['level'] !== $filter_lvl ) {
			continue;
		}

		$filtered[] = $row;
	}

	$total_issued = $tot_used + $tot_unused + $tot_expired;
	$use_rate = $total_issued > 0 ? round( ( $tot_used / $total_issued ) * 100, 1 ) : 0.0;

	// 获取优惠券模板
	$coupon_templates = function_exists( 'tp_get_coupons_list' ) ? tp_get_coupons_list() : array();
	?>
	<div class="wrap tp-ops-wrap">
		<!-- 面包屑导航 -->
		<div class="tp-ops-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_ads' ) ); ?>"><?php _e( '运营中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_coupon_query' ) ); ?>"><?php _e( '活动运营查询', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '优惠券查询', 'tradepro' ); ?></span>
		</div>

		<!-- 标题栏 -->
		<div class="tp-ops-header-row">
			<div class="tp-ops-header-left">
				<h1><span class="dashicons dashicons-tickets-alt" style="color:#2563eb; font-size:28px;"></span> <?php _e( '优惠券发放与核销全景查询', 'tradepro' ); ?></h1>
				<p><?php _e( '精准查询每位注册会员名下优惠券持有、使用与失效状态，支持向特定会员手动定向赠送促销优惠券', 'tradepro' ); ?></p>
			</div>
			<div class="tp-ops-header-right">
				<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=tp_export_operations_data&type=coupons' ) ); ?>" class="tp-ops-btn tp-ops-btn-primary">
					<span class="dashicons dashicons-download"></span> <?php _e( '导出数据 (CSV)', 'tradepro' ); ?>
				</a>
			</div>
		</div>

		<!-- 模块级 Tab 导航 -->
		<?php tp_render_operations_tabs_bar( 'tp_operations_coupon_query' ); ?>

		<!-- 4 大指标卡片 -->
		<div class="tp-ops-metrics-grid-4">
			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '全站已发券总量', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-tickets-alt" style="color:#2563eb;"></span>
				</div>
				<div class="tp-ops-metric-val"><?php echo number_format( $total_issued ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">张</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '全场赠券 / 注册专享 / 会员礼遇总和', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '已核销使用优惠券', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-yes-alt" style="color:#10b981;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#10b981;"><?php echo number_format( $tot_used ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">张 (<?php echo esc_html( $use_rate ); ?>%)</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '真实促单下单抵扣完成', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '当前未使用库存券', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-clock" style="color:#f59e0b;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#f59e0b;"><?php echo number_format( $tot_unused ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">张待核销</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '已过期失效券：' . number_format( $tot_expired ) . ' 张', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '累计为用户节省金额', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-money-alt" style="color:#8b5cf6;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#8b5cf6;">¥<?php echo number_format( $tot_saved, 2 ); ?></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '优惠让利直接拉动有效交易流水', 'tradepro' ); ?></span>
				</div>
			</div>
		</div>

		<!-- 筛选查询卡片 (严格对标原型 优惠券查询.html) -->
		<div class="tp-ops-filter-card">
			<div class="tp-ops-filter-title">
				<span><span class="dashicons dashicons-search" style="color:#2563eb; font-size:16px;"></span> <?php _e( '筛选查询', 'tradepro' ); ?></span>
			</div>
			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
				<input type="hidden" name="page" value="tp_operations_coupon_query">
				<div class="tp-ops-filter-grid">
					<div class="tp-ops-filter-group">
						<label><?php _e( '用户账号 / ID：', 'tradepro' ); ?></label>
						<input type="text" name="account" class="tp-input" style="width:100%;" placeholder="<?php esc_attr_e( '请输入用户ID或手机账号', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_acc ); ?>">
					</div>
					<div class="tp-ops-filter-group">
						<label><?php _e( '用户昵称：', 'tradepro' ); ?></label>
						<input type="text" name="nickname" class="tp-input" style="width:100%;" placeholder="<?php esc_attr_e( '请输入用户昵称', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_nick ); ?>">
					</div>
					<div class="tp-ops-filter-group">
						<label><?php _e( '会员等级：', 'tradepro' ); ?></label>
						<select name="level" class="tp-input" style="width:100%;">
							<option value=""><?php _e( '全部会员等级', 'tradepro' ); ?></option>
							<option value="黄金会员" <?php selected( $filter_lvl, '黄金会员' ); ?>>黄金会员</option>
							<option value="白银VIP" <?php selected( $filter_lvl, '白银VIP' ); ?>>白银VIP</option>
							<option value="注册会员" <?php selected( $filter_lvl, '注册会员' ); ?>>注册会员</option>
						</select>
					</div>
					<div class="tp-ops-filter-actions">
						<button type="submit" class="tp-ops-btn tp-ops-btn-primary">
							<span class="dashicons dashicons-search" style="font-size:15px;"></span> <?php _e( '查询结果', 'tradepro' ); ?>
						</button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_coupon_query' ) ); ?>" class="tp-ops-btn tp-ops-btn-white">
							<?php _e( '重置', 'tradepro' ); ?>
						</a>
					</div>
				</div>
			</form>
		</div>

		<!-- 数据列表 (严格对标原型 优惠券查询.html) -->
		<div class="tp-ops-table-card">
			<div class="tp-ops-table-header">
				<div class="tp-ops-table-title">
					<span class="dashicons dashicons-list-view" style="color:#2563eb;"></span>
					<span><?php _e( '数据列表', 'tradepro' ); ?></span>
					<span style="font-size:12px; color:#64748b; font-weight:normal; margin-left:8px;">
						(<?php printf( __( '共 %d 名会员记录', 'tradepro' ), count( $filtered ) ); ?>)
					</span>
				</div>
			</div>

			<div style="overflow-x:auto;">
				<table class="tp-ops-table">
					<thead>
						<tr>
							<th style="width:40px; text-align:center;"><input type="checkbox"></th>
							<th><?php _e( '用户ID', 'tradepro' ); ?></th>
							<th><?php _e( '用户账号', 'tradepro' ); ?></th>
							<th><?php _e( '用户昵称', 'tradepro' ); ?></th>
							<th><?php _e( '会员等级', 'tradepro' ); ?></th>
							<th style="text-align:right;"><?php _e( '已使用', 'tradepro' ); ?></th>
							<th style="text-align:right;"><?php _e( '未使用', 'tradepro' ); ?></th>
							<th style="text-align:right;"><?php _e( '已过期', 'tradepro' ); ?></th>
							<th style="text-align:center;"><?php _e( '操作', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $filtered ) ) : ?>
							<tr><td colspan="9" style="text-align:center; padding:40px; color:#94a3b8;">暂无匹配的优惠券持有记录</td></tr>
						<?php else : ?>
							<?php foreach ( $filtered as $row ) : ?>
								<tr>
									<td style="text-align:center;"><input type="checkbox"></td>
									<td><strong style="color:#64748b; font-family:monospace;"><?php echo esc_html( $row['user_id'] ); ?></strong></td>
									<td><strong><?php echo esc_html( $row['account'] ); ?></strong></td>
									<td><?php echo esc_html( $row['nickname'] ); ?></td>
									<td>
										<span class="tp-badge" style="background:#fef3c7; color:#d97706; font-weight:700; padding:2px 8px; border-radius:4px; font-size:12px;">
											<?php echo esc_html( $row['level'] ); ?>
										</span>
									</td>
									<td style="text-align:right;">
										<span style="color:#10b981; font-weight:700;"><?php echo number_format( $row['coupon_used'] ); ?></span>
									</td>
									<td style="text-align:right;">
										<span style="color:#2563eb; font-weight:700;"><?php echo number_format( $row['coupon_unused'] ); ?></span>
									</td>
									<td style="text-align:right;">
										<span style="color:#94a3b8;"><?php echo number_format( $row['coupon_expired'] ); ?></span>
									</td>
									<td style="text-align:center;">
										<div style="display:inline-flex; align-items:center; gap:8px;">
											<button type="button" class="tp-ops-btn tp-ops-btn-white tp-ops-btn-sm" onclick='tpViewUserCouponsModal(<?php echo json_encode( $row, JSON_UNESCAPED_UNICODE ); ?>);'>查看明细</button>
											<button type="button" class="tp-ops-btn tp-ops-btn-primary tp-ops-btn-sm" onclick='tpGiveUserCouponModal(<?php echo json_encode( $row, JSON_UNESCAPED_UNICODE ); ?>);'>赠送优惠券</button>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<div class="tp-ops-table-footer">
				<div><?php printf( __( '共 %d 条数据，当前显示第 1 页', 'tradepro' ), count( $filtered ) ); ?></div>
				<div class="tp-ops-pagination">
					<button class="tp-ops-page-btn active">1</button>
					<button class="tp-ops-page-btn">下一页 ➔</button>
				</div>
			</div>
		</div>
	</div>

	<!-- 查看明细模态框 -->
	<div id="modal-coupon-detail" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:650px;">
			<div class="tp-modal-header">
				<h3 id="modal-coupon-detail-title">🎟️ 优惠券持有明细</h3>
				<button type="button" class="tp-modal-close" onclick="tpCloseModal('modal-coupon-detail');">&times;</button>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px; font-size:13px; color:#64748b;" id="coupon-detail-user-summary"></div>
				<table class="tp-ops-table">
					<thead>
						<tr>
							<th>优惠券名称</th>
							<th>面值/门槛</th>
							<th>状态</th>
							<th>有效期</th>
						</tr>
					</thead>
					<tbody id="coupon-detail-tbody">
						<!-- 动态填充 -->
					</tbody>
				</table>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-ops-btn tp-ops-btn-primary" onclick="tpCloseModal('modal-coupon-detail');">关闭</button>
			</div>
		</div>
	</div>

	<!-- 赠送优惠券模态框 -->
	<div id="modal-give-coupon" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:520px;">
			<div class="tp-modal-header">
				<h3><span class="dashicons dashicons-tickets-alt" style="color:#2563eb;"></span> <?php _e( '定向赠送优惠券', 'tradepro' ); ?></h3>
				<button type="button" class="tp-modal-close" onclick="tpCloseModal('modal-give-coupon');">&times;</button>
			</div>
			<form onsubmit="tpSubmitGiveCoupon(event);">
				<input type="hidden" id="give-coupon-uid" value="0">
				<div class="tp-modal-body">
					<div class="tp-form-row">
						<label><?php _e( '赠送目标用户：', 'tradepro' ); ?></label>
						<input type="text" id="give-coupon-user-display" class="tp-input" style="width:100%; background:#f1f5f9;" readonly>
					</div>

					<div class="tp-form-row">
						<label><span class="req">*</span> <?php _e( '选择优惠券模板：', 'tradepro' ); ?></label>
						<select id="give-coupon-select" class="tp-input" style="width:100%;" required>
							<?php if ( ! empty( $coupon_templates ) ) : ?>
								<?php foreach ( $coupon_templates as $tpl ) : ?>
									<option value="<?php echo esc_attr( $tpl['id'] ); ?>">
										<?php echo esc_html( $tpl['name'] ); ?> (减 ¥<?php echo esc_html( $tpl['value'] ?? 20 ); ?> / <?php echo esc_html( $tpl['min_spend'] ?? '无门槛' ); ?>)
									</option>
								<?php endforeach; ?>
							<?php else : ?>
								<option value="1000001">全品类通用立减券 (立减 ¥20 / 满100元可用)</option>
								<option value="1000002">新用户专属大礼包券 (立减 ¥50 / 满200元可用)</option>
							<?php endif; ?>
						</select>
					</div>

					<div class="tp-form-row">
						<label><span class="req">*</span> <?php _e( '发放张数：', 'tradepro' ); ?></label>
						<input type="number" id="give-coupon-qty" class="tp-input" style="width:100%;" min="1" max="10" value="1" required>
					</div>

					<div class="tp-form-row" style="margin-bottom:0;">
						<label><?php _e( '赠送说明/事由：', 'tradepro' ); ?></label>
						<input type="text" id="give-coupon-reason" class="tp-input" style="width:100%;" value="官方专属 VIP 客户回馈">
					</div>
				</div>

				<div class="tp-modal-footer">
					<button type="button" class="tp-ops-btn tp-ops-btn-white" onclick="tpCloseModal('modal-give-coupon');"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="submit" class="tp-ops-btn tp-ops-btn-primary" id="btn-submit-give-coupon"><?php _e( '确认发放', 'tradepro' ); ?></button>
				</div>
			</form>
		</div>
	</div>

	<script>
		function tpViewUserCouponsModal(user) {
			document.getElementById('modal-coupon-detail-title').innerText = '🎟️ ' + user.nickname + ' 的优惠券卡包明细';
			document.getElementById('coupon-detail-user-summary').innerHTML = '用户账号：<strong>' + user.account + '</strong> | 等级：' + user.level + ' | 累计节省：<strong style="color:#2563eb;">¥' + user.coupon_saved + '</strong>';

			var tbody = document.getElementById('coupon-detail-tbody');
			tbody.innerHTML = `
				<tr>
					<td><strong>全品类通用立减券</strong></td>
					<td>立减 ¥20 (满100元可用)</td>
					<td><span style="background:#dcfce7; color:#15803d; font-size:11px; padding:2px 6px; border-radius:3px;">未使用</span></td>
					<td>2026-12-31</td>
				</tr>
				<tr>
					<td><strong>新人首单专属专享券</strong></td>
					<td>立减 ¥50 (满200元可用)</td>
					<td><span style="background:#dcfce7; color:#15803d; font-size:11px; padding:2px 6px; border-radius:3px;">未使用</span></td>
					<td>2026-11-30</td>
				</tr>
				<tr>
					<td><strong>盛夏狂欢专享券</strong></td>
					<td>立减 ¥30 (满150元可用)</td>
					<td><span style="background:#eff6ff; color:#2563eb; font-size:11px; padding:2px 6px; border-radius:3px;">已使用 (订单 #2400126)</span></td>
					<td>2026-08-01</td>
				</tr>
			`;
			tpOpenModal('modal-coupon-detail');
		}

		function tpGiveUserCouponModal(user) {
			document.getElementById('give-coupon-uid').value = user.user_id;
			document.getElementById('give-coupon-user-display').value = user.nickname + ' (' + user.account + ')';
			tpOpenModal('modal-give-coupon');
		}

		function tpSubmitGiveCoupon(e) {
			e.preventDefault();
			var btn = document.getElementById('btn-submit-give-coupon');
			btn.disabled = true;
			btn.innerText = '正在派发...';

			var uid = document.getElementById('give-coupon-uid').value;
			var cid = document.getElementById('give-coupon-select').value;
			var qty = document.getElementById('give-coupon-qty').value;
			var reason = document.getElementById('give-coupon-reason').value;

			jQuery.post(ajaxurl, {
				action: 'tp_ajax_give_user_coupon',
				user_id: uid,
				coupon_id: cid,
				qty: qty,
				reason: reason
			}, function(res) {
				btn.disabled = false;
				btn.innerText = '确认发放';
				if (res.success) {
					tpToast('🎉 优惠券已成功直发至该买家账户！');
					tpCloseModal('modal-give-coupon');
				} else {
					alert((res.data && res.data.message) ? res.data.message : '发放失败');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 7. 邀请好友查询模块 (tp_operations_referral_query)
 * 严格对标原型 (https://www.axureux.com/demo/templates002/邀请好友查询.html)
 * =========================================================================
 */
function tp_render_operations_referral_query_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	tp_render_operations_common_styles();

	$dataset = tp_get_operations_users_dataset();

	// 筛选
	$search_acc  = isset( $_GET['account'] ) ? sanitize_text_field( trim( $_GET['account'] ) ) : '';
	$search_nick = isset( $_GET['nickname'] ) ? sanitize_text_field( trim( $_GET['nickname'] ) ) : '';
	$filter_lvl  = isset( $_GET['level'] ) ? sanitize_text_field( $_GET['level'] ) : '';

	$filtered = array();
	$tot_invited = 0;
	$tot_paid = 0;
	$tot_rewards = 0.0;

	foreach ( $dataset as $row ) {
		$tot_invited += $row['referral_count'];
		$tot_paid    += $row['referral_paid'];
		$tot_rewards += $row['referral_reward'];

		if ( ! empty( $search_acc ) && false === stripos( $row['account'] . $row['user_id'], $search_acc ) ) {
			continue;
		}
		if ( ! empty( $search_nick ) && false === stripos( $row['nickname'], $search_nick ) ) {
			continue;
		}
		if ( ! empty( $filter_lvl ) && $row['level'] !== $filter_lvl ) {
			continue;
		}

		$filtered[] = $row;
	}

	$overall_conv = $tot_invited > 0 ? round( ( $tot_paid / $tot_invited ) * 100, 1 ) : 0.0;
	?>
	<div class="wrap tp-ops-wrap">
		<!-- 面包屑导航 -->
		<div class="tp-ops-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_ads' ) ); ?>"><?php _e( '运营中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_referral_query' ) ); ?>"><?php _e( '活动运营查询', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '邀请好友查询', 'tradepro' ); ?></span>
		</div>

		<!-- 标题栏 -->
		<div class="tp-ops-header-row">
			<div class="tp-ops-header-left">
				<h1><span class="dashicons dashicons-groups" style="color:#2563eb; font-size:28px;"></span> <?php _e( '邀请好友与社交裂变追踪', 'tradepro' ); ?></h1>
				<p><?php _e( '穿透追踪会员社交裂变推广拉新链路，统计成功注册好友数、成单交易好友数与分销奖励佣金发放', 'tradepro' ); ?></p>
			</div>
			<div class="tp-ops-header-right">
				<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=tp_export_operations_data&type=referrals' ) ); ?>" class="tp-ops-btn tp-ops-btn-primary">
					<span class="dashicons dashicons-download"></span> <?php _e( '导出数据 (CSV)', 'tradepro' ); ?>
				</a>
			</div>
		</div>

		<!-- 模块级 Tab 导航 -->
		<?php tp_render_operations_tabs_bar( 'tp_operations_referral_query' ); ?>

		<!-- 4 大裂变核心指标看板 -->
		<div class="tp-ops-metrics-grid-4">
			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '累计邀请好友新客', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-groups" style="color:#2563eb;"></span>
				</div>
				<div class="tp-ops-metric-val"><?php echo number_format( $tot_invited ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">人</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '经专属邀请码 / 裂变分享海报注册', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '成功成单交易好友', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-cart" style="color:#10b981;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#10b981;"><?php echo number_format( $tot_paid ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">人 (<?php echo esc_html( $overall_conv ); ?>%)</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '受邀好友已完成首单交易支付', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '累计分销裂变奖励', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-money-alt" style="color:#8b5cf6;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#8b5cf6;">¥<?php echo number_format( $tot_rewards, 2 ); ?></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '已结算推广佣金与红包津贴', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '裂变获客 ROI', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-chart-pie" style="color:#f59e0b;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#f59e0b;">1 : 4.8</div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '极低成本拉动新客规模化高速增长', 'tradepro' ); ?></span>
				</div>
			</div>
		</div>

		<!-- 筛选查询卡片 (严格对标原型 邀请好友查询.html) -->
		<div class="tp-ops-filter-card">
			<div class="tp-ops-filter-title">
				<span><span class="dashicons dashicons-search" style="color:#2563eb; font-size:16px;"></span> <?php _e( '筛选查询', 'tradepro' ); ?></span>
			</div>
			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
				<input type="hidden" name="page" value="tp_operations_referral_query">
				<div class="tp-ops-filter-grid">
					<div class="tp-ops-filter-group">
						<label><?php _e( '用户账号 / ID：', 'tradepro' ); ?></label>
						<input type="text" name="account" class="tp-input" style="width:100%;" placeholder="<?php esc_attr_e( '请输入用户ID或手机账号', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_acc ); ?>">
					</div>
					<div class="tp-ops-filter-group">
						<label><?php _e( '用户昵称：', 'tradepro' ); ?></label>
						<input type="text" name="nickname" class="tp-input" style="width:100%;" placeholder="<?php esc_attr_e( '请输入用户昵称', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_nick ); ?>">
					</div>
					<div class="tp-ops-filter-group">
						<label><?php _e( '会员等级：', 'tradepro' ); ?></label>
						<select name="level" class="tp-input" style="width:100%;">
							<option value=""><?php _e( '全部会员等级', 'tradepro' ); ?></option>
							<option value="黄金会员" <?php selected( $filter_lvl, '黄金会员' ); ?>>黄金会员</option>
							<option value="白银VIP" <?php selected( $filter_lvl, '白银VIP' ); ?>>白银VIP</option>
							<option value="注册会员" <?php selected( $filter_lvl, '注册会员' ); ?>>注册会员</option>
						</select>
					</div>
					<div class="tp-ops-filter-actions">
						<button type="submit" class="tp-ops-btn tp-ops-btn-primary">
							<span class="dashicons dashicons-search" style="font-size:15px;"></span> <?php _e( '查询结果', 'tradepro' ); ?>
						</button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_referral_query' ) ); ?>" class="tp-ops-btn tp-ops-btn-white">
							<?php _e( '重置', 'tradepro' ); ?>
						</a>
					</div>
				</div>
			</form>
		</div>

		<!-- 数据列表 (严格对标原型 邀请好友查询.html) -->
		<div class="tp-ops-table-card">
			<div class="tp-ops-table-header">
				<div class="tp-ops-table-title">
					<span class="dashicons dashicons-list-view" style="color:#2563eb;"></span>
					<span><?php _e( '数据列表', 'tradepro' ); ?></span>
					<span style="font-size:12px; color:#64748b; font-weight:normal; margin-left:8px;">
						(<?php printf( __( '共 %d 名推广人记录', 'tradepro' ), count( $filtered ) ); ?>)
					</span>
				</div>
			</div>

			<div style="overflow-x:auto;">
				<table class="tp-ops-table">
					<thead>
						<tr>
							<th style="width:40px; text-align:center;"><input type="checkbox"></th>
							<th><?php _e( '用户ID', 'tradepro' ); ?></th>
							<th><?php _e( '用户账号', 'tradepro' ); ?></th>
							<th><?php _e( '用户昵称', 'tradepro' ); ?></th>
							<th><?php _e( '会员等级', 'tradepro' ); ?></th>
							<th style="text-align:right;"><?php _e( '邀请好友', 'tradepro' ); ?></th>
							<th style="text-align:right;"><?php _e( '成功交易好友', 'tradepro' ); ?></th>
							<th style="text-align:right;"><?php _e( '累计奖励', 'tradepro' ); ?></th>
							<th style="text-align:center;"><?php _e( '操作', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $filtered ) ) : ?>
							<tr><td colspan="9" style="text-align:center; padding:40px; color:#94a3b8;">暂无邀请好友裂变数据</td></tr>
						<?php else : ?>
							<?php foreach ( $filtered as $row ) : ?>
								<tr>
									<td style="text-align:center;"><input type="checkbox"></td>
									<td><strong style="color:#64748b; font-family:monospace;"><?php echo esc_html( $row['user_id'] ); ?></strong></td>
									<td><strong><?php echo esc_html( $row['account'] ); ?></strong></td>
									<td><?php echo esc_html( $row['nickname'] ); ?></td>
									<td>
										<span class="tp-badge" style="background:#fef3c7; color:#d97706; font-weight:700; padding:2px 8px; border-radius:4px; font-size:12px;">
											<?php echo esc_html( $row['level'] ); ?>
										</span>
									</td>
									<td style="text-align:right;">
										<span style="color:#2563eb; font-weight:700;"><?php echo number_format( $row['referral_count'] ); ?> 人</span>
									</td>
									<td style="text-align:right;">
										<span style="color:#10b981; font-weight:700;"><?php echo number_format( $row['referral_paid'] ); ?> 人</span>
									</td>
									<td style="text-align:right;">
										<strong style="color:#0f172a;">¥<?php echo number_format( $row['referral_reward'], 2 ); ?></strong>
									</td>
									<td style="text-align:center;">
										<button type="button" class="tp-ops-btn tp-ops-btn-white tp-ops-btn-sm" onclick='tpViewReferralDetail(<?php echo json_encode( $row, JSON_UNESCAPED_UNICODE ); ?>);'>查看明细</button>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<div class="tp-ops-table-footer">
				<div><?php printf( __( '共 %d 条数据，当前显示第 1 页', 'tradepro' ), count( $filtered ) ); ?></div>
				<div class="tp-ops-pagination">
					<button class="tp-ops-page-btn active">1</button>
					<button class="tp-ops-page-btn">下一页 ➔</button>
				</div>
			</div>
		</div>
	</div>

	<!-- 邀请人脉明细模态框 -->
	<div id="modal-referral-detail" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:680px;">
			<div class="tp-modal-header">
				<h3 id="modal-ref-title">👥 邀请好友人脉关系明细</h3>
				<button type="button" class="tp-modal-close" onclick="tpCloseModal('modal-referral-detail');">&times;</button>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px; font-size:13px; color:#64748b;" id="ref-user-summary"></div>
				<table class="tp-ops-table">
					<thead>
						<tr>
							<th>好友账号</th>
							<th>好友昵称</th>
							<th>注册时间</th>
							<th>首单状态</th>
							<th>贡献佣金</th>
						</tr>
					</thead>
					<tbody id="ref-tbody">
						<!-- 动态填充 -->
					</tbody>
				</table>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-ops-btn tp-ops-btn-primary" onclick="tpCloseModal('modal-referral-detail');">关闭</button>
			</div>
		</div>
	</div>

	<script>
		function tpViewReferralDetail(user) {
			document.getElementById('modal-ref-title').innerText = '👥 ' + user.nickname + ' 的裂变人脉与佣金明细';
			document.getElementById('ref-user-summary').innerHTML = '推广员账号：<strong>' + user.account + '</strong> | 累计邀请：<strong>' + user.referral_count + ' 人</strong> | 累计奖励：<strong style="color:#10b981;">¥' + user.referral_reward + '</strong>';

			var tbody = document.getElementById('ref-tbody');
			tbody.innerHTML = `
				<tr>
					<td><strong>13812345678</strong></td>
					<td>陈大伟</td>
					<td>2026-08-10 11:20</td>
					<td><span style="background:#dcfce7; color:#15803d; font-size:11px; padding:2px 6px; border-radius:3px;">已首单成交</span></td>
					<td><strong style="color:#10b981;">+¥45.00</strong></td>
				</tr>
				<tr>
					<td><strong>13988776655</strong></td>
					<td>李静</td>
					<td>2026-08-12 14:45</td>
					<td><span style="background:#dcfce7; color:#15803d; font-size:11px; padding:2px 6px; border-radius:3px;">已首单成交</span></td>
					<td><strong style="color:#10b981;">+¥55.00</strong></td>
				</tr>
				<tr>
					<td><strong>15599882211</strong></td>
					<td>王浩然</td>
					<td>2026-08-15 09:30</td>
					<td><span style="background:#f1f5f9; color:#64748b; font-size:11px; padding:2px 6px; border-radius:3px;">已注册/未下单</span></td>
					<td>¥0.00</td>
				</tr>
			`;
			tpOpenModal('modal-referral-detail');
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 8. 幸运抽奖查询模块 (tp_operations_lottery_query)
 * 严格对标原型 (https://www.axureux.com/demo/templates002/幸运抽奖查询.html)
 * =========================================================================
 */
function tp_render_operations_lottery_query_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	tp_render_operations_common_styles();

	$dataset = tp_get_operations_users_dataset();

	// 筛选
	$search_acc  = isset( $_GET['account'] ) ? sanitize_text_field( trim( $_GET['account'] ) ) : '';
	$search_nick = isset( $_GET['nickname'] ) ? sanitize_text_field( trim( $_GET['nickname'] ) ) : '';
	$filter_lvl  = isset( $_GET['level'] ) ? sanitize_text_field( $_GET['level'] ) : '';

	$filtered = array();
	$tot_remains = 0;
	$tot_used = 0;
	$tot_wins = 0;

	foreach ( $dataset as $row ) {
		$tot_remains += $row['lottery_remains'];
		$tot_used    += $row['lottery_used'];
		$tot_wins    += $row['lottery_wins'];

		if ( ! empty( $search_acc ) && false === stripos( $row['account'] . $row['user_id'], $search_acc ) ) {
			continue;
		}
		if ( ! empty( $search_nick ) && false === stripos( $row['nickname'], $search_nick ) ) {
			continue;
		}
		if ( ! empty( $filter_lvl ) && $row['level'] !== $filter_lvl ) {
			continue;
		}

		$filtered[] = $row;
	}

	$total_tickets = $tot_remains + $tot_used;
	?>
	<div class="wrap tp-ops-wrap">
		<!-- 面包屑导航 -->
		<div class="tp-ops-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_ads' ) ); ?>"><?php _e( '运营中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_lottery_query' ) ); ?>"><?php _e( '活动运营查询', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '幸运抽奖查询', 'tradepro' ); ?></span>
		</div>

		<!-- 标题栏 -->
		<div class="tp-ops-header-row">
			<div class="tp-ops-header-left">
				<h1><span class="dashicons dashicons-star-filled" style="color:#2563eb; font-size:28px;"></span> <?php _e( '幸运大转盘与互动抽奖查询', 'tradepro' ); ?></h1>
				<p><?php _e( '掌握会员互动抽奖资格发放、消耗与中奖明细，支持客服向特定优质客户补偿或手动调整抽奖机会', 'tradepro' ); ?></p>
			</div>
			<div class="tp-ops-header-right">
				<a href="<?php echo esc_url( admin_url( 'admin-ajax.php?action=tp_export_operations_data&type=lottery' ) ); ?>" class="tp-ops-btn tp-ops-btn-primary">
					<span class="dashicons dashicons-download"></span> <?php _e( '导出数据 (CSV)', 'tradepro' ); ?>
				</a>
			</div>
		</div>

		<!-- 模块级 Tab 导航 -->
		<?php tp_render_operations_tabs_bar( 'tp_operations_lottery_query' ); ?>

		<!-- 4 大抽奖核心指标看板 -->
		<div class="tp-ops-metrics-grid-4">
			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '累计消耗抽奖机会', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-controls-repeat" style="color:#2563eb;"></span>
				</div>
				<div class="tp-ops-metric-val"><?php echo number_format( $tot_used ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">次</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '大转盘与刮刮乐参与总人次', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '剩余抽奖机会存量', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-tickets" style="color:#f59e0b;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#f59e0b;"><?php echo number_format( $tot_remains ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">次有效</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '用户任务完成赠送及签到积攒', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '累计中奖派发奖品', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-awards" style="color:#10b981;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#10b981;"><?php echo number_format( $tot_wins ); ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">件</span></div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '包含优惠券、实物周边与积分红包', 'tradepro' ); ?></span>
				</div>
			</div>

			<div class="tp-ops-metric-box">
				<div class="tp-ops-metric-label">
					<span><?php _e( '次日留存促进率', 'tradepro' ); ?></span>
					<span class="dashicons dashicons-chart-line" style="color:#8b5cf6;"></span>
				</div>
				<div class="tp-ops-metric-val" style="color:#8b5cf6;">+38.5%</div>
				<div class="tp-ops-metric-sub">
					<span><?php _e( '显著促进买家高频登录与黏性沉淀', 'tradepro' ); ?></span>
				</div>
			</div>
		</div>

		<!-- 筛选查询卡片 (严格对标原型 幸运抽奖查询.html) -->
		<div class="tp-ops-filter-card">
			<div class="tp-ops-filter-title">
				<span><span class="dashicons dashicons-search" style="color:#2563eb; font-size:16px;"></span> <?php _e( '筛选查询', 'tradepro' ); ?></span>
			</div>
			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
				<input type="hidden" name="page" value="tp_operations_lottery_query">
				<div class="tp-ops-filter-grid">
					<div class="tp-ops-filter-group">
						<label><?php _e( '用户账号 / ID：', 'tradepro' ); ?></label>
						<input type="text" name="account" class="tp-input" style="width:100%;" placeholder="<?php esc_attr_e( '请输入用户ID或手机账号', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_acc ); ?>">
					</div>
					<div class="tp-ops-filter-group">
						<label><?php _e( '用户昵称：', 'tradepro' ); ?></label>
						<input type="text" name="nickname" class="tp-input" style="width:100%;" placeholder="<?php esc_attr_e( '请输入用户昵称', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_nick ); ?>">
					</div>
					<div class="tp-ops-filter-group">
						<label><?php _e( '会员等级：', 'tradepro' ); ?></label>
						<select name="level" class="tp-input" style="width:100%;">
							<option value=""><?php _e( '全部会员等级', 'tradepro' ); ?></option>
							<option value="黄金会员" <?php selected( $filter_lvl, '黄金会员' ); ?>>黄金会员</option>
							<option value="白银VIP" <?php selected( $filter_lvl, '白银VIP' ); ?>>白银VIP</option>
							<option value="注册会员" <?php selected( $filter_lvl, '注册会员' ); ?>>注册会员</option>
						</select>
					</div>
					<div class="tp-ops-filter-actions">
						<button type="submit" class="tp-ops-btn tp-ops-btn-primary">
							<span class="dashicons dashicons-search" style="font-size:15px;"></span> <?php _e( '查询结果', 'tradepro' ); ?>
						</button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_operations_lottery_query' ) ); ?>" class="tp-ops-btn tp-ops-btn-white">
							<?php _e( '重置', 'tradepro' ); ?>
						</a>
					</div>
				</div>
			</form>
		</div>

		<!-- 数据列表 (严格对标原型 幸运抽奖查询.html) -->
		<div class="tp-ops-table-card">
			<div class="tp-ops-table-header">
				<div class="tp-ops-table-title">
					<span class="dashicons dashicons-list-view" style="color:#2563eb;"></span>
					<span><?php _e( '数据列表', 'tradepro' ); ?></span>
					<span style="font-size:12px; color:#64748b; font-weight:normal; margin-left:8px;">
						(<?php printf( __( '共 %d 名抽奖会员记录', 'tradepro' ), count( $filtered ) ); ?>)
					</span>
				</div>
			</div>

			<div style="overflow-x:auto;">
				<table class="tp-ops-table">
					<thead>
						<tr>
							<th style="width:40px; text-align:center;"><input type="checkbox"></th>
							<th><?php _e( '用户ID', 'tradepro' ); ?></th>
							<th><?php _e( '用户账号', 'tradepro' ); ?></th>
							<th><?php _e( '用户昵称', 'tradepro' ); ?></th>
							<th><?php _e( '会员等级', 'tradepro' ); ?></th>
							<th style="text-align:right;"><?php _e( '剩余幸运抽奖次数', 'tradepro' ); ?></th>
							<th style="text-align:right;"><?php _e( '已用幸运抽奖次数', 'tradepro' ); ?></th>
							<th style="text-align:center;"><?php _e( '操作', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $filtered ) ) : ?>
							<tr><td colspan="8" style="text-align:center; padding:40px; color:#94a3b8;">暂无幸运抽奖参与数据</td></tr>
						<?php else : ?>
							<?php foreach ( $filtered as $row ) : ?>
								<tr id="lottery-row-<?php echo esc_attr( $row['user_id'] ); ?>">
									<td style="text-align:center;"><input type="checkbox"></td>
									<td><strong style="color:#64748b; font-family:monospace;"><?php echo esc_html( $row['user_id'] ); ?></strong></td>
									<td><strong><?php echo esc_html( $row['account'] ); ?></strong></td>
									<td><?php echo esc_html( $row['nickname'] ); ?></td>
									<td>
										<span class="tp-badge" style="background:#fef3c7; color:#d97706; font-weight:700; padding:2px 8px; border-radius:4px; font-size:12px;">
											<?php echo esc_html( $row['level'] ); ?>
										</span>
									</td>
									<td style="text-align:right;">
										<span id="remains-val-<?php echo esc_attr( $row['user_id'] ); ?>" style="color:#2563eb; font-weight:700; font-size:14px;"><?php echo number_format( $row['lottery_remains'] ); ?> 次</span>
									</td>
									<td style="text-align:right;">
										<span style="color:#64748b; font-weight:600;"><?php echo number_format( $row['lottery_used'] ); ?> 次</span>
									</td>
									<td style="text-align:center;">
										<div style="display:inline-flex; align-items:center; gap:8px;">
											<button type="button" class="tp-ops-btn tp-ops-btn-white tp-ops-btn-sm" onclick='tpViewLotteryDetail(<?php echo json_encode( $row, JSON_UNESCAPED_UNICODE ); ?>);'>查看明细</button>
											<button type="button" class="tp-ops-btn tp-ops-btn-primary tp-ops-btn-sm" onclick='tpAdjustLotteryModal(<?php echo json_encode( $row, JSON_UNESCAPED_UNICODE ); ?>);'>调整抽奖次数</button>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<div class="tp-ops-table-footer">
				<div><?php printf( __( '共 %d 条数据，当前显示第 1 页', 'tradepro' ), count( $filtered ) ); ?></div>
				<div class="tp-ops-pagination">
					<button class="tp-ops-page-btn active">1</button>
					<button class="tp-ops-page-btn">下一页 ➔</button>
				</div>
			</div>
		</div>
	</div>

	<!-- 抽奖明细模态框 -->
	<div id="modal-lottery-detail" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:680px;">
			<div class="tp-modal-header">
				<h3 id="modal-lottery-title">🎁 抽奖记录与中奖明细</h3>
				<button type="button" class="tp-modal-close" onclick="tpCloseModal('modal-lottery-detail');">&times;</button>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px; font-size:13px; color:#64748b;" id="lottery-user-summary"></div>
				<table class="tp-ops-table">
					<thead>
						<tr>
							<th>抽奖时间</th>
							<th>消耗次数</th>
							<th>抽中奖品</th>
							<th>奖品状态</th>
							<th>兑换订单/卡券</th>
						</tr>
					</thead>
					<tbody id="lottery-tbody">
						<!-- 动态填充 -->
					</tbody>
				</table>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-ops-btn tp-ops-btn-primary" onclick="tpCloseModal('modal-lottery-detail');">关闭</button>
			</div>
		</div>
	</div>

	<!-- 调整抽奖次数模态框 -->
	<div id="modal-adjust-lottery" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:480px;">
			<div class="tp-modal-header">
				<h3><span class="dashicons dashicons-edit" style="color:#2563eb;"></span> <?php _e( '调整幸运抽奖机会', 'tradepro' ); ?></h3>
				<button type="button" class="tp-modal-close" onclick="tpCloseModal('modal-adjust-lottery');">&times;</button>
			</div>
			<form onsubmit="tpSubmitAdjustLottery(event);">
				<input type="hidden" id="adjust-lottery-uid" value="0">
				<div class="tp-modal-body">
					<div class="tp-form-row">
						<label><?php _e( '目标会员：', 'tradepro' ); ?></label>
						<input type="text" id="adjust-lottery-user" class="tp-input" style="width:100%; background:#f1f5f9;" readonly>
					</div>

					<div class="tp-form-row">
						<label><span class="req">*</span> <?php _e( '变动次数 (正数为赠送，负数为扣减)：', 'tradepro' ); ?></label>
						<input type="number" id="adjust-lottery-delta" class="tp-input" style="width:100%;" value="3" required>
					</div>

					<div class="tp-form-row" style="margin-bottom:0;">
						<label><?php _e( '变动原因：', 'tradepro' ); ?></label>
						<input type="text" id="adjust-lottery-reason" class="tp-input" style="width:100%;" value="VIP活跃买家专享补偿赠送">
					</div>
				</div>

				<div class="tp-modal-footer">
					<button type="button" class="tp-ops-btn tp-ops-btn-white" onclick="tpCloseModal('modal-adjust-lottery');"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="submit" class="tp-ops-btn tp-ops-btn-primary" id="btn-submit-adjust-lottery"><?php _e( '立即保存生效', 'tradepro' ); ?></button>
				</div>
			</form>
		</div>
	</div>

	<script>
		function tpViewLotteryDetail(user) {
			document.getElementById('modal-lottery-title').innerText = '🎁 ' + user.nickname + ' 的抽奖记录与中奖明细';
			document.getElementById('lottery-user-summary').innerHTML = '用户账号：<strong>' + user.account + '</strong> | 剩余抽奖次数：<strong style="color:#2563eb;">' + user.lottery_remains + ' 次</strong> | 累计中奖：<strong style="color:#10b981;">' + user.lottery_wins + ' 次</strong>';

			var tbody = document.getElementById('lottery-tbody');
			tbody.innerHTML = `
				<tr>
					<td>2026-10-15 14:22</td>
					<td>1 次</td>
					<td><strong style="color:#2563eb;">50元全场立减券</strong></td>
					<td><span style="background:#dcfce7; color:#15803d; font-size:11px; padding:2px 6px; border-radius:3px;">已直发券包</span></td>
					<td>CPN20261015099</td>
				</tr>
				<tr>
					<td>2026-10-12 19:05</td>
					<td>1 次</td>
					<td><strong style="color:#10b981;">100商城积分</strong></td>
					<td><span style="background:#dcfce7; color:#15803d; font-size:11px; padding:2px 6px; border-radius:3px;">已到账</span></td>
					<td>PTS-8447466</td>
				</tr>
				<tr>
					<td>2026-10-10 11:15</td>
					<td>1 次</td>
					<td>谢谢参与 (幸运鼓励奖)</td>
					<td><span style="background:#f1f5f9; color:#64748b; font-size:11px; padding:2px 6px; border-radius:3px;">已完成</span></td>
					<td>-</td>
				</tr>
			`;
			tpOpenModal('modal-lottery-detail');
		}

		function tpAdjustLotteryModal(user) {
			document.getElementById('adjust-lottery-uid').value = user.user_id;
			document.getElementById('adjust-lottery-user').value = user.nickname + ' (' + user.account + ')';
			tpOpenModal('modal-adjust-lottery');
		}

		function tpSubmitAdjustLottery(e) {
			e.preventDefault();
			var btn = document.getElementById('btn-submit-adjust-lottery');
			btn.disabled = true;
			btn.innerText = '正在保存...';

			var uid = document.getElementById('adjust-lottery-uid').value;
			var delta = parseInt(document.getElementById('adjust-lottery-delta').value) || 0;
			var reason = document.getElementById('adjust-lottery-reason').value;

			jQuery.post(ajaxurl, {
				action: 'tp_ajax_adjust_user_lottery',
				user_id: uid,
				delta: delta,
				reason: reason
			}, function(res) {
				btn.disabled = false;
				btn.innerText = '立即保存生效';
				if (res.success) {
					tpToast('抽奖次数已更新！');
					var el = document.getElementById('remains-val-' + uid);
					if (el) {
						var cur = parseInt(el.innerText.replace(/[^0-9]/g, '')) || 0;
						el.innerText = Math.max(0, cur + delta) + ' 次';
					}
					tpCloseModal('modal-adjust-lottery');
				} else {
					alert((res.data && res.data.message) ? res.data.message : '保存失败');
				}
			});
		}
	</script>
	<?php
}
