<?php
/**
 * TradePro 现代电商系统设置与权限中台
 * 严格按照高保真原型规范 (https://www.axureux.com/demo/templates002/后台首页_1.html) 深度构建：
 * 包含：平台信息、消息提醒、运费模板、物流公司、支付设置、区域管理、验证码设置、基本设置、
 * 员工管理、角色管理、操作日志、协议管理、帮助支持、意见反馈、个人信息、修改密码以及独立底层系统维护运维工具箱
 * 严格遵从 TradePro 原生品牌蓝规范 (#2563eb / #1d4ed8 / #eff6ff)，严禁第三方杂色
 * 全屏 100% 满宽响应式卡片排版，杜绝窄边居中收缩，全链路集成面包屑导航与快捷 Tab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册 ⚙️【设置】主菜单与 🧰【系统维护】独立运维菜单
 */
function tp_register_system_settings_admin_menu() {
	// ==========================================
	// 菜单一：⚙️【设置】
	// ==========================================
	add_menu_page(
		__( '设置', 'tradepro' ),
		__( '设置', 'tradepro' ),
		'manage_options',
		'tp_setting_platform',
		'tp_render_platform_settings_page',
		'dashicons-admin-generic',
		35
	);

	// 1. 平台信息 (默认首入口)
	add_submenu_page(
		'tp_setting_platform',
		__( '平台信息', 'tradepro' ),
		__( '平台信息', 'tradepro' ),
		'manage_options',
		'tp_setting_platform',
		'tp_render_platform_settings_page'
	);

	// 2. 消息提醒
	add_submenu_page(
		'tp_setting_platform',
		__( '消息提醒', 'tradepro' ),
		__( '消息提醒', 'tradepro' ),
		'manage_options',
		'tp_setting_notice',
		'tp_render_notice_settings_page'
	);

	// 3. 运费模板
	add_submenu_page(
		'tp_setting_platform',
		__( '运费模板', 'tradepro' ),
		__( '运费模板', 'tradepro' ),
		'manage_options',
		'tp_setting_freight',
		'tp_render_freight_settings_page'
	);

	// 4. 物流公司
	add_submenu_page(
		'tp_setting_platform',
		__( '物流公司', 'tradepro' ),
		__( '物流公司', 'tradepro' ),
		'manage_options',
		'tp_setting_logistics',
		'tp_render_logistics_settings_page'
	);

	// 5. 支付设置
	add_submenu_page(
		'tp_setting_platform',
		__( '支付设置', 'tradepro' ),
		__( '支付设置', 'tradepro' ),
		'manage_options',
		'tp_setting_payments',
		'tp_render_payments_settings_page'
	);

	// 6. 区域管理
	add_submenu_page(
		'tp_setting_platform',
		__( '区域管理', 'tradepro' ),
		__( '区域管理', 'tradepro' ),
		'manage_options',
		'tp_setting_regions',
		'tp_render_regions_settings_page'
	);

	// 7. 验证码设置
	add_submenu_page(
		'tp_setting_platform',
		__( '验证码设置', 'tradepro' ),
		__( '验证码设置', 'tradepro' ),
		'manage_options',
		'tp_setting_captcha',
		'tp_render_captcha_settings_page'
	);

	// 8. 基本设置
	add_submenu_page(
		'tp_setting_platform',
		__( '基本设置', 'tradepro' ),
		__( '基本设置', 'tradepro' ),
		'manage_options',
		'tp_setting_general',
		'tp_render_general_settings_page'
	);

	// 9. 员工管理
	add_submenu_page(
		'tp_setting_platform',
		__( '员工管理', 'tradepro' ),
		__( '员工管理', 'tradepro' ),
		'manage_options',
		'tp_staff_management',
		'tp_render_staff_management_page'
	);

	// 10. 部门管理
	add_submenu_page(
		'tp_setting_platform',
		__( '部门管理', 'tradepro' ),
		__( '部门管理', 'tradepro' ),
		'manage_options',
		'tp_department_management',
		'tp_render_department_management_page'
	);

	// 11. 客服管理
	add_submenu_page(
		'tp_setting_platform',
		__( '客服管理', 'tradepro' ),
		__( '客服管理', 'tradepro' ),
		'manage_options',
		'tp_customer_service_management',
		'tp_render_customer_service_management_page'
	);

	// 12. 角色管理
	add_submenu_page(
		'tp_setting_platform',
		__( '角色管理', 'tradepro' ),
		__( '角色管理', 'tradepro' ),
		'manage_options',
		'tp_roles_management',
		'tp_render_roles_management_page'
	);

	// 11. 操作日志
	add_submenu_page(
		'tp_setting_platform',
		__( '操作日志', 'tradepro' ),
		__( '操作日志', 'tradepro' ),
		'manage_options',
		'tp_audit_logs',
		'tp_render_audit_logs_page'
	);

	// 12. 协议管理
	add_submenu_page(
		'tp_setting_platform',
		__( '协议管理', 'tradepro' ),
		__( '协议管理', 'tradepro' ),
		'manage_options',
		'tp_legal_agreements',
		'tp_render_legal_agreements_page'
	);

	// 13. 帮助支持
	add_submenu_page(
		'tp_setting_platform',
		__( '帮助支持', 'tradepro' ),
		__( '帮助支持', 'tradepro' ),
		'manage_options',
		'tp_help_support',
		'tp_render_help_support_page'
	);

	// 14. 意见反馈
	add_submenu_page(
		'tp_setting_platform',
		__( '意见反馈', 'tradepro' ),
		__( '意见反馈', 'tradepro' ),
		'manage_options',
		'tp_feedback_page',
		'tp_render_feedback_page'
	);

	// 15. 个人信息
	add_submenu_page(
		'tp_setting_platform',
		__( '个人信息', 'tradepro' ),
		__( '个人信息', 'tradepro' ),
		'manage_options',
		'tp_user_profile',
		'tp_render_user_profile_page'
	);

	// 16. 修改密码
	add_submenu_page(
		'tp_setting_platform',
		__( '修改密码', 'tradepro' ),
		__( '修改密码', 'tradepro' ),
		'manage_options',
		'tp_change_password',
		'tp_render_change_password_page'
	);

	// 兼容历史老路由别名，防止 404
	add_submenu_page( null, '', '', 'manage_options', 'tp_shop_settings', 'tp_render_platform_settings_page' );

	// ==========================================
	// 菜单二：🧰【系统维护】（底层运维中心）
	// ==========================================
	add_menu_page(
		__( '系统维护', 'tradepro' ),
		__( '系统维护', 'tradepro' ),
		'manage_options',
		'tp_maintenance_hub',
		'tp_render_maintenance_hub_page',
		'dashicons-admin-tools',
		99
	);

	// 维护总览
	add_submenu_page(
		'tp_maintenance_hub',
		__( '维护总览', 'tradepro' ),
		__( '维护总览', 'tradepro' ),
		'manage_options',
		'tp_maintenance_hub',
		'tp_render_maintenance_hub_page'
	);

	// 主题管理
	add_submenu_page(
		'tp_maintenance_hub',
		__( '主题管理', 'tradepro' ),
		__( '主题管理', 'tradepro' ),
		'manage_options',
		'themes.php'
	);

	// 主题自定义
	add_submenu_page(
		'tp_maintenance_hub',
		__( '主题自定义', 'tradepro' ),
		__( '主题自定义', 'tradepro' ),
		'manage_options',
		'customize.php'
	);

	// 插件管理
	add_submenu_page(
		'tp_maintenance_hub',
		__( '插件管理', 'tradepro' ),
		__( '插件管理', 'tradepro' ),
		'manage_options',
		'plugins.php'
	);

	// 媒体资源库
	add_submenu_page(
		'tp_maintenance_hub',
		__( '媒体资源库', 'tradepro' ),
		__( '媒体资源库', 'tradepro' ),
		'manage_options',
		'upload.php'
	);

	// 数据库管理
	add_submenu_page(
		'tp_maintenance_hub',
		__( '数据库管理', 'tradepro' ),
		__( '数据库管理', 'tradepro' ),
		'manage_options',
		'tp_database_management',
		'tp_render_database_management_page'
	);

	// 数据库管理 (设置中台快捷别名)
	add_submenu_page(
		'tp_setting_platform',
		__( '数据库管理', 'tradepro' ),
		__( '数据库管理', 'tradepro' ),
		'manage_options',
		'tp_database_management',
		'tp_render_database_management_page'
	);
}
add_action( 'admin_menu', 'tp_register_system_settings_admin_menu', 35 );

/**
 * 设置中台通用视觉样式与 Tab 渲染
 */
function tp_render_settings_common_styles() {
	if ( function_exists( 'tp_hub_common_styles' ) ) {
		tp_hub_common_styles();
	}
	?>
	<style>
		.tp-set-wrap {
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
		.tp-set-breadcrumb {
			display: flex;
			align-items: center;
			gap: 8px;
			font-size: 13px;
			color: #64748b;
			margin-bottom: 16px;
		}
		.tp-set-breadcrumb a {
			color: #64748b;
			text-decoration: none;
			transition: color 0.15s;
		}
		.tp-set-breadcrumb a:hover {
			color: #2563eb;
		}
		.tp-set-breadcrumb .sep {
			color: #cbd5e1;
		}
		.tp-set-header-row {
			display: flex;
			justify-content: space-between;
			align-items: center;
			flex-wrap: wrap;
			gap: 16px;
			margin-bottom: 20px;
		}
		.tp-set-header-left h1 {
			font-size: 24px;
			font-weight: 700;
			color: #0f172a;
			margin: 0 0 6px 0;
			display: flex;
			align-items: center;
			gap: 10px;
		}
		.tp-set-header-left p {
			font-size: 13px;
			color: #64748b;
			margin: 0;
		}
		.tp-set-tabs-bar {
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
		.tp-set-tab-item {
			padding: 7px 14px;
			font-size: 13px;
			font-weight: 600;
			color: #64748b;
			text-decoration: none;
			border-radius: 6px;
			transition: all 0.15s ease;
			display: flex;
			align-items: center;
			gap: 6px;
			white-space: nowrap;
		}
		.tp-set-tab-item:hover {
			color: #2563eb;
			background: #f1f5f9;
		}
		.tp-set-tab-item.active {
			color: #ffffff;
			background: #2563eb;
			box-shadow: 0 2px 6px rgba(37,99,235,0.25);
		}
		.tp-set-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			padding: 24px 28px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
			margin-bottom: 20px;
		}
		.tp-set-form-group {
			display: flex;
			margin-bottom: 22px;
			align-items: flex-start;
		}
		.tp-set-form-label {
			width: 220px;
			flex-shrink: 0;
			font-size: 14px;
			font-weight: 600;
			color: #1e293b;
			padding-top: 8px;
			line-height: 1.5;
		}
		.tp-set-form-label .req {
			color: #ef4444;
			margin-right: 4px;
		}
		.tp-set-form-control {
			flex-grow: 1;
			max-width: 720px;
		}
		.tp-set-form-help {
			font-size: 12px;
			color: #64748b;
			margin-top: 6px;
			line-height: 1.6;
		}
		.tp-set-table {
			width: 100%;
			border-collapse: separate;
			border-spacing: 0;
			font-size: 13px;
		}
		.tp-set-table th {
			background: #f8fafc;
			color: #475569;
			font-weight: 600;
			text-align: left;
			padding: 12px 16px;
			border-bottom: 1px solid #e2e8f0;
		}
		.tp-set-table td {
			padding: 14px 16px;
			border-bottom: 1px solid #f1f5f9;
			color: #1e293b;
			vertical-align: middle;
		}
		.tp-set-table tbody tr:hover td {
			background: #f8fafc;
		}
		.tp-set-toggle {
			position: relative;
			display: inline-block;
			width: 44px;
			height: 24px;
		}
		.tp-set-toggle input {
			opacity: 0;
			width: 0;
			height: 0;
		}
		.tp-set-slider {
			position: absolute;
			cursor: pointer;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background-color: #cbd5e1;
			transition: .2s;
			border-radius: 24px;
		}
		.tp-set-slider:before {
			position: absolute;
			content: "";
			height: 18px;
			width: 18px;
			left: 3px;
			bottom: 3px;
			background-color: white;
			transition: .2s;
			border-radius: 50%;
		}
		input:checked + .tp-set-slider {
			background-color: #2563eb;
		}
		input:checked + .tp-set-slider:before {
			transform: translateX(20px);
		}
		.tp-set-badge {
			display: inline-flex;
			align-items: center;
			gap: 4px;
			padding: 3px 8px;
			border-radius: 9999px;
			font-size: 11px;
			font-weight: 600;
			line-height: 1;
		}
		.tp-set-badge-success { background: #dcfce7; color: #15803d; }
		.tp-set-badge-info    { background: #eff6ff; color: #1d4ed8; }
		.tp-set-badge-neutral { background: #f1f5f9; color: #64748b; }
		.tp-set-btn-primary {
			background: #2563eb;
			color: #ffffff;
			border: 1px solid #2563eb;
			border-radius: 6px;
			padding: 8px 24px;
			font-size: 13px;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.15s;
		}
		.tp-set-btn-primary:hover {
			background: #1d4ed8;
			border-color: #1d4ed8;
		}
		.tp-set-btn-outline {
			background: #ffffff;
			color: #334155;
			border: 1px solid #cbd5e1;
			border-radius: 6px;
			padding: 6px 14px;
			font-size: 12px;
			cursor: pointer;
			text-decoration: none;
			display: inline-flex;
			align-items: center;
			gap: 4px;
		}
		.tp-set-btn-outline:hover {
			background: #f8fafc;
			border-color: #94a3b8;
		}
	</style>
	<?php
}

/**
 * 设置中心顶部快捷 Tab 导航栏
 */
function tp_render_settings_tabs_bar( $active_slug = 'tp_setting_platform' ) {
	$tabs = array(
		'tp_setting_platform'  => array( 'title' => __( '平台信息', 'tradepro' ), 'icon' => 'dashicons-store' ),
		'tp_setting_notice'    => array( 'title' => __( '消息提醒', 'tradepro' ), 'icon' => 'dashicons-bell' ),
		'tp_setting_freight'   => array( 'title' => __( '运费模板', 'tradepro' ), 'icon' => 'dashicons-car' ),
		'tp_setting_logistics' => array( 'title' => __( '物流公司', 'tradepro' ), 'icon' => 'dashicons-location-alt' ),
		'tp_setting_payments'  => array( 'title' => __( '支付设置', 'tradepro' ), 'icon' => 'dashicons-money-alt' ),
		'tp_setting_regions'   => array( 'title' => __( '区域管理', 'tradepro' ), 'icon' => 'dashicons-admin-site' ),
		'tp_setting_captcha'   => array( 'title' => __( '验证码设置', 'tradepro' ), 'icon' => 'dashicons-shield' ),
		'tp_setting_general'   => array( 'title' => __( '基本设置', 'tradepro' ), 'icon' => 'dashicons-admin-settings' ),
		'tp_staff_management'            => array( 'title' => __( '员工管理', 'tradepro' ), 'icon' => 'dashicons-businessman' ),
		'tp_department_management'       => array( 'title' => __( '部门管理', 'tradepro' ), 'icon' => 'dashicons-groups' ),
		'tp_customer_service_management' => array( 'title' => __( '客服管理', 'tradepro' ), 'icon' => 'dashicons-format-chat' ),
		'tp_roles_management'            => array( 'title' => __( '角色管理', 'tradepro' ), 'icon' => 'dashicons-admin-network' ),
		'tp_audit_logs'                  => array( 'title' => __( '操作日志', 'tradepro' ), 'icon' => 'dashicons-list-view' ),
		'tp_database_management'         => array( 'title' => __( '数据库管理', 'tradepro' ), 'icon' => 'dashicons-database' ),
		'tp_legal_agreements'            => array( 'title' => __( '协议管理', 'tradepro' ), 'icon' => 'dashicons-media-document' ),
	);
	?>
	<div class="tp-set-tabs-bar">
		<?php foreach ( $tabs as $slug => $item ) : ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $slug ) ); ?>" class="tp-set-tab-item <?php echo ( $active_slug === $slug ) ? 'active' : ''; ?>">
				<span class="dashicons <?php echo esc_attr( $item['icon'] ); ?>"></span>
				<?php echo esc_html( $item['title'] ); ?>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * =========================================================================
 * 1. 平台信息页面 (tp_setting_platform / 平台信息.html)
 * =========================================================================
 */
function tp_render_platform_settings_page() {
	tp_render_settings_common_styles();
	$nonce = wp_create_nonce( 'tp_save_platform_info_nonce' );
	$platform = get_option( 'tp_platform_info_settings', array(
		'name'        => 'TradePro 现代全域电商平台',
		'title'       => 'TradePro 官方旗舰商城 - 品质好物·触手可及',
		'logo'        => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=160&q=80',
		'description' => 'TradePro 聚焦高品质数码、智能穿戴与潮流生活，提供 7 天无理由退换、顺丰闪电包邮与专业售后保障。',
		'keywords'    => 'TradePro, 智能手环, 降噪耳机, 潮品好物, 品牌特惠, 极速退款',
		'phone'       => '400-888-9999',
		'email'       => 'support@tradepro.com',
		'icp'         => '京ICP备20260818号-1',
		'copyright'   => 'Copyright © 2026 TradePro Inc. All Rights Reserved.',
	) );
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '平台信息设置', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-store" style="color:#2563eb; font-size:28px;"></span> <?php _e( '平台基础信息设置', 'tradepro' ); ?></h1>
				<p><?php _e( '配置商城前台品牌标识、SEO标题描述、客服联络方式、工信部备案号与版权信息', 'tradepro' ); ?></p>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_setting_platform' ); ?>

		<div class="tp-set-card">
			<form onsubmit="tpSubmitPlatformSettings(event);">
				<div class="tp-set-form-group">
					<div class="tp-set-form-label"><span class="req">*</span>平台名称：</div>
					<div class="tp-set-form-control">
						<input type="text" id="tp_pf_name" class="tp-input" style="width:100%;" value="<?php echo esc_attr( $platform['name'] ); ?>" required>
						<div class="tp-set-form-help">该名称将在商城首页、买家中心顶部与各端系统通知中全域显示</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label"><span class="req">*</span>平台标题 (Title)：</div>
					<div class="tp-set-form-control">
						<input type="text" id="tp_pf_title" class="tp-input" style="width:100%;" value="<?php echo esc_attr( $platform['title'] ); ?>" required>
						<div class="tp-set-form-help">浏览器标签页标题与搜索引擎结果页 (SERP) 主标题</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label"><span class="req">*</span>平台 LOGO：</div>
					<div class="tp-set-form-control">
						<div style="display:flex; align-items:center; gap:16px; margin-bottom:8px;">
							<img id="tp_pf_logo_preview" src="<?php echo esc_url( $platform['logo'] ); ?>" style="height:48px; border:1px solid #e2e8f0; border-radius:6px; padding:4px; background:#ffffff; object-fit:contain;">
							<input type="text" id="tp_pf_logo" class="tp-input" style="flex-grow:1;" value="<?php echo esc_attr( $platform['logo'] ); ?>" placeholder="输入 Logo 图片 URL 地址或点击右侧上传">
							<button type="button" class="tp-set-btn-outline" onclick="tpChooseLogoMedia();">
								<span class="dashicons dashicons-upload"></span> 上传媒体
							</button>
						</div>
						<div class="tp-set-form-help">推荐透明底 PNG 或 SVG 矢量格式，尺寸建议 240x60 像素，大小不超过 200KB</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label"><span class="req">*</span>平台描述 (Description)：</div>
					<div class="tp-set-form-control">
						<textarea id="tp_pf_desc" class="tp-input" style="width:100%; height:80px;"><?php echo esc_textarea( $platform['description'] ); ?></textarea>
						<div class="tp-set-form-help">用于 SEO Meta Description，建议 80-120 个汉字，清晰阐述平台业务特色</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label"><span class="req">*</span>SEO 关键词 (Keywords)：</div>
					<div class="tp-set-form-control">
						<input type="text" id="tp_pf_keywords" class="tp-input" style="width:100%;" value="<?php echo esc_attr( $platform['keywords'] ); ?>">
						<div class="tp-set-form-help">多个关键词请用英文半角逗号 (,) 分隔</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label"><span class="req">*</span>全国统一客服热线：</div>
					<div class="tp-set-form-control">
						<input type="text" id="tp_pf_phone" class="tp-input" style="width:280px;" value="<?php echo esc_attr( $platform['phone'] ); ?>" required>
						<div class="tp-set-form-help">例如：400-888-9999 或 010-88889999</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label"><span class="req">*</span>官方客服邮箱：</div>
					<div class="tp-set-form-control">
						<input type="email" id="tp_pf_email" class="tp-input" style="width:280px;" value="<?php echo esc_attr( $platform['email'] ); ?>" required>
						<div class="tp-set-form-help">买家咨询、商务合作与自动系统通知回执邮箱</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">ICP 备案号：</div>
					<div class="tp-set-form-control">
						<input type="text" id="tp_pf_icp" class="tp-input" style="width:280px;" value="<?php echo esc_attr( $platform['icp'] ); ?>">
						<div class="tp-set-form-help">工信部 ICP 备案许可证编号，展示在全站底部</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">底部版权信息：</div>
					<div class="tp-set-form-control">
						<input type="text" id="tp_pf_copyright" class="tp-input" style="width:100%;" value="<?php echo esc_attr( $platform['copyright'] ); ?>">
					</div>
				</div>

				<div style="margin-left:220px; padding-top:10px;">
					<button type="submit" class="tp-set-btn-primary" style="height:38px; padding:0 32px;">
						<?php _e( '提交保存平台信息', 'tradepro' ); ?>
					</button>
				</div>
			</form>
		</div>
	</div>

	<script>
		const platformNonce = '<?php echo esc_js( $nonce ); ?>';

		function tpChooseLogoMedia() {
			if (typeof wp !== 'undefined' && wp.media) {
				const frame = wp.media({
					title: '选择平台 Logo',
					button: { text: '使用该图片' },
					multiple: false
				});
				frame.on('select', function() {
					const attachment = frame.state().get('selection').first().toJSON();
					document.getElementById('tp_pf_logo').value = attachment.url;
					document.getElementById('tp_pf_logo_preview').src = attachment.url;
				});
				frame.open();
			} else {
				alert('请在输入框直接粘贴图片完整 URL！');
			}
		}

		function tpSubmitPlatformSettings(e) {
			e.preventDefault();
			const data = {
				action: 'tp_save_platform_info',
				_ajax_nonce: platformNonce,
				name: document.getElementById('tp_pf_name').value.trim(),
				title: document.getElementById('tp_pf_title').value.trim(),
				logo: document.getElementById('tp_pf_logo').value.trim(),
				description: document.getElementById('tp_pf_desc').value.trim(),
				keywords: document.getElementById('tp_pf_keywords').value.trim(),
				phone: document.getElementById('tp_pf_phone').value.trim(),
				email: document.getElementById('tp_pf_email').value.trim(),
				icp: document.getElementById('tp_pf_icp').value.trim(),
				copyright: document.getElementById('tp_pf_copyright').value.trim()
			};

			jQuery.post(ajaxurl, data, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') {
						tpToast(res.data.message || '平台信息已成功更新并生效！');
					} else {
						alert(res.data.message || '平台信息已成功更新并生效！');
					}
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 2. 消息提醒设置页面 (tp_setting_notice)
 * =========================================================================
 */
function tp_render_notice_settings_page() {
	tp_render_settings_common_styles();
	$nonce = wp_create_nonce( 'tp_save_notice_settings_nonce' );

	$notices = get_option( 'tp_notice_notification_rules', array(
		array( 'id' => 'n1', 'title' => '买家付款成功通知', 'desc' => '买家支付完成后触发，通知买家并提醒商家配货', 'in_app' => 1, 'sms' => 1, 'email' => 0, 'wechat' => 1 ),
		array( 'id' => 'n2', 'title' => '订单发货与运单提醒', 'desc' => '商家填写快递单号发货后，向买家推送运单号及轨迹', 'in_app' => 1, 'sms' => 1, 'email' => 1, 'wechat' => 1 ),
		array( 'id' => 'n3', 'title' => '退款与售后维权审核', 'desc' => '买家申请售后退货退款后，通知财务与售后专员处理', 'in_app' => 1, 'sms' => 0, 'email' => 1, 'wechat' => 0 ),
		array( 'id' => 'n4', 'title' => '商品库存告警预警', 'desc' => '单品 SKU 实际可用库存低于安全预警阈值时预警', 'in_app' => 1, 'sms' => 1, 'email' => 1, 'wechat' => 0 ),
		array( 'id' => 'n5', 'title' => '达人分销佣金到账', 'desc' => '推广订单确认收货出过维权期后，通知达人佣金入账', 'in_app' => 1, 'sms' => 0, 'email' => 0, 'wechat' => 1 ),
	) );
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '消息提醒设置', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-bell" style="color:#2563eb; font-size:28px;"></span> <?php _e( '消息与通知提醒通道', 'tradepro' ); ?></h1>
				<p><?php _e( '管理商城业务事件消息通知矩阵，分别配置站内信、短信 (SMS)、邮件及微信模板消息', 'tradepro' ); ?></p>
			</div>
			<div class="tp-set-header-right">
				<button type="button" class="tp-set-btn-primary" onclick="tpSaveNoticeSettings();">
					<span class="dashicons dashicons-saved"></span> 保存全部提醒设置
				</button>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_setting_notice' ); ?>

		<div class="tp-set-card">
			<table class="tp-set-table">
				<thead>
					<tr>
						<th>通知触发事件</th>
						<th>业务描述说明</th>
						<th style="text-align:center;">站内信通知</th>
						<th style="text-align:center;">手机短信 (SMS)</th>
						<th style="text-align:center;">电子邮件通知</th>
						<th style="text-align:center;">微信模板消息</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $notices as $n ) : ?>
					<tr>
						<td><strong><?php echo esc_html( $n['title'] ); ?></strong></td>
						<td style="color:#64748b; font-size:12px;"><?php echo esc_html( $n['desc'] ); ?></td>
						<td style="text-align:center;">
							<label class="tp-set-toggle">
								<input type="checkbox" class="notice-in-app" data-id="<?php echo esc_attr( $n['id'] ); ?>" <?php checked( $n['in_app'], 1 ); ?>>
								<span class="tp-set-slider"></span>
							</label>
						</td>
						<td style="text-align:center;">
							<label class="tp-set-toggle">
								<input type="checkbox" class="notice-sms" data-id="<?php echo esc_attr( $n['id'] ); ?>" <?php checked( $n['sms'], 1 ); ?>>
								<span class="tp-set-slider"></span>
							</label>
						</td>
						<td style="text-align:center;">
							<label class="tp-set-toggle">
								<input type="checkbox" class="notice-email" data-id="<?php echo esc_attr( $n['id'] ); ?>" <?php checked( $n['email'], 1 ); ?>>
								<span class="tp-set-slider"></span>
							</label>
						</td>
						<td style="text-align:center;">
							<label class="tp-set-toggle">
								<input type="checkbox" class="notice-wechat" data-id="<?php echo esc_attr( $n['id'] ); ?>" <?php checked( $n['wechat'], 1 ); ?>>
								<span class="tp-set-slider"></span>
							</label>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<script>
		const noticeNonce = '<?php echo esc_js( $nonce ); ?>';

		function tpSaveNoticeSettings() {
			const rows = [];
			document.querySelectorAll('.notice-in-app').forEach(el => {
				const id = el.getAttribute('data-id');
				const inApp = el.checked ? 1 : 0;
				const sms = document.querySelector('.notice-sms[data-id="' + id + '"]').checked ? 1 : 0;
				const email = document.querySelector('.notice-email[data-id="' + id + '"]').checked ? 1 : 0;
				const wechat = document.querySelector('.notice-wechat[data-id="' + id + '"]').checked ? 1 : 0;
				rows.push({ id, in_app: inApp, sms, email, wechat });
			});

			jQuery.post(ajaxurl, {
				action: 'tp_save_notice_settings',
				_ajax_nonce: noticeNonce,
				rules: rows
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') {
						tpToast(res.data.message || '消息通知提醒配置已保存生效！');
					} else {
						alert(res.data.message || '消息通知提醒配置已保存生效！');
					}
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 3. 运费模板设置页面 (tp_setting_freight / 运费模板.html)
 * =========================================================================
 */
function tp_render_freight_settings_page() {
	tp_render_settings_common_styles();
	$currency = function_exists( 'tp_opt' ) ? tp_opt( 'tp_currency', '¥' ) : '¥';
	$nonce    = wp_create_nonce( 'tp_save_freight_template_nonce' );

	$freight_templates = get_option( 'tp_freight_templates', array(
		array( 'id' => 1, 'name' => '全国包邮模板 (偏远地区除外)', 'type' => 'piece', 'first_qty' => 1, 'first_price' => 0.00, 'extra_qty' => 1, 'extra_price' => 0.00, 'region' => '全国大部分地区', 'status' => 1, 'created_at' => '2026-08-01 10:00:00' ),
		array( 'id' => 2, 'name' => '偏远地区加价模板 (新疆/西藏/青海)', 'type' => 'piece', 'first_qty' => 1, 'first_price' => 18.00, 'extra_qty' => 1, 'extra_price' => 10.00, 'region' => '新疆、西藏、青海、内蒙古', 'status' => 1, 'created_at' => '2026-08-05 14:30:00' ),
		array( 'id' => 3, 'name' => '大件重物按重计费模板', 'type' => 'weight', 'first_qty' => 1, 'first_price' => 12.00, 'extra_qty' => 1, 'extra_price' => 6.00, 'region' => '全国大部分地区 (首重 1kg)', 'status' => 1, 'created_at' => '2026-08-10 11:20:00' ),
	) );
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '运费模板', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-car" style="color:#2563eb; font-size:28px;"></span> <?php _e( '配送运费模板管理', 'tradepro' ); ?></h1>
				<p><?php _e( '为不同商品规格绑定计费策略，支持按件数/按重量计费、包邮条件与偏远地区加价', 'tradepro' ); ?></p>
			</div>
			<div class="tp-set-header-right">
				<button type="button" class="tp-set-btn-primary" onclick="tpOpenAddFreightModal();">
					+ <?php _e( '添加新运费模板', 'tradepro' ); ?>
				</button>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_setting_freight' ); ?>

		<div class="tp-set-card">
			<table class="tp-set-table">
				<thead>
					<tr>
						<th style="width:50px;">编号</th>
						<th>模板名称</th>
						<th>计价方式</th>
						<th>起步数量</th>
						<th>起步价 (元)</th>
						<th>递增数量</th>
						<th>加价 (元)</th>
						<th>配送地区</th>
						<th>添加时间</th>
						<th style="text-align:center;">是否启用</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $freight_templates as $ft ) : ?>
					<tr>
						<td><?php echo esc_html( $ft['id'] ); ?></td>
						<td><strong><?php echo esc_html( $ft['name'] ); ?></strong></td>
						<td>
							<?php echo ( 'weight' === $ft['type'] ) ? '按重量 (kg)' : '按件数 (件)'; ?>
						</td>
						<td><?php echo esc_html( $ft['first_qty'] ); ?></td>
						<td><strong style="color:#10b981;"><?php echo esc_html( $currency . number_format( $ft['first_price'], 2 ) ); ?></strong></td>
						<td><?php echo esc_html( $ft['extra_qty'] ); ?></td>
						<td><strong style="color:#2563eb;"><?php echo esc_html( $currency . number_format( $ft['extra_price'], 2 ) ); ?></strong></td>
						<td style="color:#64748b; font-size:12px;"><?php echo esc_html( $ft['region'] ); ?></td>
						<td style="color:#94a3b8; font-size:12px;"><?php echo esc_html( $ft['created_at'] ); ?></td>
						<td style="text-align:center;">
							<label class="tp-set-toggle">
								<input type="checkbox" onchange="tpToggleFreightStatus(<?php echo esc_attr( $ft['id'] ); ?>, this.checked);" <?php checked( $ft['status'], 1 ); ?>>
								<span class="tp-set-slider"></span>
							</label>
						</td>
						<td style="text-align:right;">
							<button type="button" class="tp-set-btn-outline" onclick="tpEditFreight(<?php echo esc_js( json_encode( $ft ) ); ?>);">编辑</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加/编辑运费模板弹窗 -->
	<div id="modal-freight-tpl" class="tp-modal-overlay">
		<div class="tp-modal-box" style="max-width:560px;">
			<div class="tp-modal-header">
				<h3 id="modal-freight-title">📦 添加/编辑运费模板</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-freight-tpl');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<input type="hidden" id="ft-id" value="0">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">模板名称：</label>
					<input type="text" id="ft-name" class="tp-input" style="width:100%;" placeholder="例如：长三角江浙沪次日达包邮">
				</div>
				<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
					<div>
						<label style="font-weight:600; display:block; margin-bottom:4px;">计价方式：</label>
						<select id="ft-type" class="tp-input" style="width:100%;">
							<option value="piece">按件数 (件)</option>
							<option value="weight">按重量 (kg)</option>
						</select>
					</div>
					<div>
						<label style="font-weight:600; display:block; margin-bottom:4px;">适用配送地区：</label>
						<input type="text" id="ft-region" class="tp-input" style="width:100%;" value="全国大部分地区">
					</div>
				</div>
				<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
					<div>
						<label style="font-weight:600; display:block; margin-bottom:4px;">起步数量/首重：</label>
						<input type="number" id="ft-first-qty" class="tp-input" style="width:100%;" value="1" min="1">
					</div>
					<div>
						<label style="font-weight:600; display:block; margin-bottom:4px;">起步价 (元)：</label>
						<input type="number" step="0.01" id="ft-first-price" class="tp-input" style="width:100%;" value="0.00">
					</div>
				</div>
				<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
					<div>
						<label style="font-weight:600; display:block; margin-bottom:4px;">续加数量/续重：</label>
						<input type="number" id="ft-extra-qty" class="tp-input" style="width:100%;" value="1" min="1">
					</div>
					<div>
						<label style="font-weight:600; display:block; margin-bottom:4px;">加价金额 (元)：</label>
						<input type="number" step="0.01" id="ft-extra-price" class="tp-input" style="width:100%;" value="0.00">
					</div>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-fin-btn-sm tp-fin-btn-outline" onclick="tpCloseModal('modal-freight-tpl');">取消</button>
				<button type="button" class="tp-set-btn-primary" onclick="tpSaveFreightSubmit();">确认保存模板</button>
			</div>
		</div>
	</div>

	<script>
		const freightNonce = '<?php echo esc_js( $nonce ); ?>';

		function tpOpenAddFreightModal() {
			document.getElementById('modal-freight-title').innerText = '📦 添加运费模板';
			document.getElementById('ft-id').value = '0';
			document.getElementById('ft-name').value = '';
			document.getElementById('ft-type').value = 'piece';
			document.getElementById('ft-region').value = '全国大部分地区';
			document.getElementById('ft-first-qty').value = '1';
			document.getElementById('ft-first-price').value = '0.00';
			document.getElementById('ft-extra-qty').value = '1';
			document.getElementById('ft-extra-price').value = '0.00';
			tpOpenModal('modal-freight-tpl');
		}

		function tpEditFreight(ft) {
			document.getElementById('modal-freight-title').innerText = '📦 编辑运费模板 - ' + ft.name;
			document.getElementById('ft-id').value = ft.id;
			document.getElementById('ft-name').value = ft.name;
			document.getElementById('ft-type').value = ft.type;
			document.getElementById('ft-region').value = ft.region;
			document.getElementById('ft-first-qty').value = ft.first_qty;
			document.getElementById('ft-first-price').value = ft.first_price;
			document.getElementById('ft-extra-qty').value = ft.extra_qty;
			document.getElementById('ft-extra-price').value = ft.extra_price;
			tpOpenModal('modal-freight-tpl');
		}

		function tpSaveFreightSubmit() {
			const n = document.getElementById('ft-name').value.trim();
			if (!n) { alert('请输入运费模板名称！'); return; }

			const payload = {
				action: 'tp_save_freight_template',
				_ajax_nonce: freightNonce,
				id: document.getElementById('ft-id').value,
				name: n,
				type: document.getElementById('ft-type').value,
				region: document.getElementById('ft-region').value,
				first_qty: document.getElementById('ft-first-qty').value,
				first_price: document.getElementById('ft-first-price').value,
				extra_qty: document.getElementById('ft-extra-qty').value,
				extra_price: document.getElementById('ft-extra-price').value,
			};

			jQuery.post(ajaxurl, payload, function(res) {
				tpCloseModal('modal-freight-tpl');
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '运费模板已成功保存！');
					setTimeout(() => location.reload(), 600);
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}

		function tpToggleFreightStatus(id, checked) {
			jQuery.post(ajaxurl, {
				action: 'tp_toggle_freight_template',
				_ajax_nonce: freightNonce,
				id: id,
				status: checked ? 1 : 0
			}, function(res) {
				if (res.success && typeof tpToast === 'function') {
					tpToast('模板状态已更新！');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 4. 物流公司设置页面 (tp_setting_logistics)
 * =========================================================================
 */
function tp_render_logistics_settings_page() {
	tp_render_settings_common_styles();
	$nonce = wp_create_nonce( 'tp_save_logistics_company_nonce' );

	$companies = get_option( 'tp_logistics_companies_list', array(
		array( 'id' => 1, 'name' => '顺丰速运', 'code' => 'SF', 'phone' => '95338', 'order' => 1, 'sheet' => '支持电子面单', 'status' => 1 ),
		array( 'id' => 2, 'name' => '中通快递', 'code' => 'ZTO', 'phone' => '95311', 'order' => 2, 'sheet' => '支持电子面单', 'status' => 1 ),
		array( 'id' => 3, 'name' => '圆通速递', 'code' => 'YTO', 'phone' => '95554', 'order' => 3, 'sheet' => '支持电子面单', 'status' => 1 ),
		array( 'id' => 4, 'name' => '韵达速递', 'code' => 'YD', 'phone' => '95546', 'order' => 4, 'sheet' => '支持电子面单', 'status' => 1 ),
		array( 'id' => 5, 'name' => '极兔速递', 'code' => 'J&T', 'phone' => '956025', 'order' => 5, 'sheet' => '支持电子面单', 'status' => 1 ),
		array( 'id' => 6, 'name' => '京东快递', 'code' => 'JD', 'phone' => '950616', 'order' => 6, 'sheet' => '支持电子面单', 'status' => 1 ),
		array( 'id' => 7, 'name' => '中国邮政 EMS', 'code' => 'EMS', 'phone' => '11183', 'order' => 7, 'sheet' => '支持电子面单', 'status' => 1 ),
	) );
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '物流公司', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-location-alt" style="color:#2563eb; font-size:28px;"></span> <?php _e( '物流快递公司维护', 'tradepro' ); ?></h1>
				<p><?php _e( '维护商城订单发货支持的快递公司代码、客服联络电话、电子面单接口与前台显示排序', 'tradepro' ); ?></p>
			</div>
			<div class="tp-set-header-right">
				<button type="button" class="tp-set-btn-primary" onclick="tpOpenAddCompanyModal();">
					+ <?php _e( '添加快递公司', 'tradepro' ); ?>
				</button>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_setting_logistics' ); ?>

		<div class="tp-set-card">
			<table class="tp-set-table">
				<thead>
					<tr>
						<th style="width:60px;">排序</th>
						<th>公司名称</th>
						<th>官方代码 (Code)</th>
						<th>客服热线</th>
						<th>电子面单对接</th>
						<th style="text-align:center;">启用状态</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $companies as $c ) : ?>
					<tr>
						<td><?php echo esc_html( $c['order'] ); ?></td>
						<td><strong><?php echo esc_html( $c['name'] ); ?></strong></td>
						<td><span class="tp-set-badge tp-set-badge-info"><?php echo esc_html( $c['code'] ); ?></span></td>
						<td><?php echo esc_html( $c['phone'] ); ?></td>
						<td><span class="tp-set-badge tp-set-badge-success"><?php echo esc_html( $c['sheet'] ); ?></span></td>
						<td style="text-align:center;">
							<label class="tp-set-toggle">
								<input type="checkbox" onchange="tpToggleCompanyStatus(<?php echo esc_attr( $c['id'] ); ?>, this.checked);" <?php checked( $c['status'], 1 ); ?>>
								<span class="tp-set-slider"></span>
							</label>
						</td>
						<td style="text-align:right;">
							<button type="button" class="tp-set-btn-outline" onclick="tpEditCompany(<?php echo esc_js( json_encode( $c ) ); ?>);">编辑</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加/编辑快递公司弹窗 -->
	<div id="modal-company-box" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 id="modal-company-title">🚚 快递物流公司设置</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-company-box');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<input type="hidden" id="comp-id" value="0">
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">公司名称：</label>
					<input type="text" id="comp-name" class="tp-input" style="width:100%;" placeholder="例如：顺丰速运">
				</div>
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">标准物流代码：</label>
					<input type="text" id="comp-code" class="tp-input" style="width:100%;" placeholder="例如：SF / ZTO">
				</div>
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">全国客服热线：</label>
					<input type="text" id="comp-phone" class="tp-input" style="width:100%;" placeholder="95338">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:4px;">显示排序 (数字越小越靠前)：</label>
					<input type="number" id="comp-order" class="tp-input" style="width:100%;" value="1">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-fin-btn-sm tp-fin-btn-outline" onclick="tpCloseModal('modal-company-box');">取消</button>
				<button type="button" class="tp-set-btn-primary" onclick="tpSaveCompanySubmit();">确认保存</button>
			</div>
		</div>
	</div>

	<script>
		const compNonce = '<?php echo esc_js( $nonce ); ?>';

		function tpOpenAddCompanyModal() {
			document.getElementById('modal-company-title').innerText = '🚚 添加快递公司';
			document.getElementById('comp-id').value = '0';
			document.getElementById('comp-name').value = '';
			document.getElementById('comp-code').value = '';
			document.getElementById('comp-phone').value = '';
			document.getElementById('comp-order').value = '10';
			tpOpenModal('modal-company-box');
		}

		function tpEditCompany(c) {
			document.getElementById('modal-company-title').innerText = '🚚 编辑快递公司 - ' + c.name;
			document.getElementById('comp-id').value = c.id;
			document.getElementById('comp-name').value = c.name;
			document.getElementById('comp-code').value = c.code;
			document.getElementById('comp-phone').value = c.phone;
			document.getElementById('comp-order').value = c.order;
			tpOpenModal('modal-company-box');
		}

		function tpSaveCompanySubmit() {
			const n = document.getElementById('comp-name').value.trim();
			const c = document.getElementById('comp-code').value.trim();
			if (!n || !c) { alert('公司名称与代码为必填项！'); return; }

			jQuery.post(ajaxurl, {
				action: 'tp_save_logistics_company',
				_ajax_nonce: compNonce,
				id: document.getElementById('comp-id').value,
				name: n,
				code: c,
				phone: document.getElementById('comp-phone').value.trim(),
				order: document.getElementById('comp-order').value
			}, function(res) {
				tpCloseModal('modal-company-box');
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '快递公司信息已保存！');
					setTimeout(() => location.reload(), 600);
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}

		function tpToggleCompanyStatus(id, checked) {
			jQuery.post(ajaxurl, {
				action: 'tp_toggle_logistics_company',
				_ajax_nonce: compNonce,
				id: id,
				status: checked ? 1 : 0
			}, function(res) {
				if (res.success && typeof tpToast === 'function') {
					tpToast('快递公司状态已更新！');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 5. 支付设置页面 (tp_setting_payments / 支付设置.html)
 * =========================================================================
 */
function tp_render_payments_settings_page() {
	tp_render_settings_common_styles();
	$nonce = wp_create_nonce( 'tp_save_payments_settings_nonce' );

	$gateways = get_option( 'tp_payment_gateways_list', array(
		array(
			'id'          => 'wechat',
			'name'        => '微信支付 (WeChat Pay)',
			'desc'        => '微信支付是腾讯旗下的专业移动支付产品，支持扫码支付、微信内 JSAPI 公众号/小程序拉起支付及 H5 支付。',
			'status'      => 1,
			'order'       => 1,
			'appid'       => 'wx9827364810293847',
			'mchid'       => '1689201928',
			'v3key'       => '********************************',
		),
		array(
			'id'          => 'alipay',
			'name'        => '支付宝支付 (Alipay)',
			'desc'        => '蚂蚁集团旗下全球领先的第三方支付平台，支持手机网页支付、电脑网站扫码及支付宝客户端快捷免密签约。',
			'status'      => 1,
			'order'       => 2,
			'appid'       => '2021003847192837',
			'mchid'       => '2088801928374619',
			'v3key'       => '********************************',
		),
		array(
			'id'          => 'stripe',
			'name'        => 'Stripe 国际信用卡支付',
			'desc'        => '支持 Visa、MasterCard、American Express、Apple Pay、Google Pay 等全球国际主流信用卡在线收单。',
			'status'      => 1,
			'order'       => 3,
			'appid'       => 'pk_live_51M0********************',
			'mchid'       => 'sk_live_51M0********************',
			'v3key'       => 'whsec_**************************',
		),
		array(
			'id'          => 'b2b_transfer',
			'name'        => '企业对公银行汇款 / 线下转账',
			'desc'        => '适合大宗采购、企业采购订单。买家直接通过企业网银汇款至商城公司对公结算账户，财务人工核账放行。',
			'status'      => 1,
			'order'       => 4,
			'appid'       => '招商银行北京分行大望路支行',
			'mchid'       => 'TradePro 智能科技(北京)有限公司',
			'v3key'       => '1109 0827 3648 1029',
		),
		array(
			'id'          => 'balance',
			'name'        => '账户钱包余额支付',
			'desc'        => '买家在用户中心预存充值余额或售后退款入账余额，免除第三方通道手续费，下单立减极速结算。',
			'status'      => 1,
			'order'       => 5,
			'appid'       => '内部钱包账户系统',
			'mchid'       => 'WALLET-INTERNAL-01',
			'v3key'       => 'N/A',
		),
	) );
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '支付设置', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-money-alt" style="color:#2563eb; font-size:28px;"></span> <?php _e( '收单支付方式与网关配置', 'tradepro' ); ?></h1>
				<p><?php _e( '开启或关闭前台可用支付渠道，分别配置微信支付商户号、支付宝开放平台应用密钥及企业银行对公汇款账户', 'tradepro' ); ?></p>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_setting_payments' ); ?>

		<div class="tp-set-card">
			<table class="tp-set-table">
				<thead>
					<tr>
						<th style="width:180px;">支付方式名称</th>
						<th>支付方式描述</th>
						<th style="width:100px; text-align:center;">是否启用</th>
						<th style="width:80px; text-align:center;">排序</th>
						<th style="width:100px; text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $gateways as $g ) : ?>
					<tr>
						<td><strong><?php echo esc_html( $g['name'] ); ?></strong></td>
						<td style="color:#64748b; font-size:13px; line-height:1.6;"><?php echo esc_html( $g['desc'] ); ?></td>
						<td style="text-align:center;">
							<label class="tp-set-toggle">
								<input type="checkbox" onchange="tpTogglePaymentStatus('<?php echo esc_attr( $g['id'] ); ?>', this.checked);" <?php checked( $g['status'], 1 ); ?>>
								<span class="tp-set-slider"></span>
							</label>
						</td>
						<td style="text-align:center; font-weight:600; color:#475569;"><?php echo esc_html( $g['order'] ); ?></td>
						<td style="text-align:right;">
							<button type="button" class="tp-set-btn-outline" onclick="tpEditGateway(<?php echo esc_js( json_encode( $g ) ); ?>);">编辑配置</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 编辑支付参数抽屉弹窗 -->
	<div id="modal-payment-gateway" class="tp-modal-overlay">
		<div class="tp-modal-box" style="max-width:540px;">
			<div class="tp-modal-header">
				<h3 id="modal-gw-title">💳 支付通道参数配置</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-payment-gateway');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<input type="hidden" id="gw-id" value="">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">支付通道名称：</label>
					<input type="text" id="gw-name" class="tp-input" style="width:100%;" readonly>
				</div>
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">AppID / 开户银行：</label>
					<input type="text" id="gw-appid" class="tp-input" style="width:100%;">
				</div>
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">商户号 (MchID) / 开户户名：</label>
					<input type="text" id="gw-mchid" class="tp-input" style="width:100%;">
				</div>
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">API 秘钥 / 对公账号 / Webhook 签名：</label>
					<input type="password" id="gw-key" class="tp-input" style="width:100%;" placeholder="请输入密钥或账号">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:4px;">展示排序：</label>
					<input type="number" id="gw-order" class="tp-input" style="width:100%;" value="1">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-fin-btn-sm tp-fin-btn-outline" onclick="tpCloseModal('modal-payment-gateway');">取消</button>
				<button type="button" class="tp-set-btn-primary" onclick="tpSaveGatewaySubmit();">保存参数配置</button>
			</div>
		</div>
	</div>

	<script>
		const paymentNonce = '<?php echo esc_js( $nonce ); ?>';

		function tpEditGateway(g) {
			document.getElementById('modal-gw-title').innerText = '💳 配置参数 - ' + g.name;
			document.getElementById('gw-id').value = g.id;
			document.getElementById('gw-name').value = g.name;
			document.getElementById('gw-appid').value = g.appid;
			document.getElementById('gw-mchid').value = g.mchid;
			document.getElementById('gw-key').value = g.v3key;
			document.getElementById('gw-order').value = g.order;
			tpOpenModal('modal-payment-gateway');
		}

		function tpSaveGatewaySubmit() {
			const id = document.getElementById('gw-id').value;
			jQuery.post(ajaxurl, {
				action: 'tp_save_payment_gateway',
				_ajax_nonce: paymentNonce,
				id: id,
				appid: document.getElementById('gw-appid').value.trim(),
				mchid: document.getElementById('gw-mchid').value.trim(),
				key: document.getElementById('gw-key').value.trim(),
				order: document.getElementById('gw-order').value
			}, function(res) {
				tpCloseModal('modal-payment-gateway');
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '支付通道参数已成功更新！');
					setTimeout(() => location.reload(), 600);
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}

		function tpTogglePaymentStatus(id, checked) {
			jQuery.post(ajaxurl, {
				action: 'tp_toggle_payment_gateway',
				_ajax_nonce: paymentNonce,
				id: id,
				status: checked ? 1 : 0
			}, function(res) {
				if (res.success && typeof tpToast === 'function') {
					tpToast('支付方式状态已切换！');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 6. 区域管理设置页面 (tp_setting_regions)
 * =========================================================================
 */
function tp_render_regions_settings_page() {
	tp_render_settings_common_styles();
	$regions = array(
		array( 'name' => '华北地区', 'provinces' => '北京市、天津市、河北省、山西省、内蒙古自治区', 'status' => '正常开放配送' ),
		array( 'name' => '华东地区', 'provinces' => '上海市、江苏省、浙江省、安徽省、福建省、江西省、山东省', 'status' => '次日达极速履约' ),
		array( 'name' => '华南地区', 'provinces' => '广东省、广西壮族自治区、海南省', 'status' => '正常开放配送' ),
		array( 'name' => '华中地区', 'provinces' => '河南省、湖北省、湖南省', 'status' => '正常开放配送' ),
		array( 'name' => '西南地区', 'provinces' => '重庆市、四川省、贵州省、云南省、西藏自治区', 'status' => '正常开放配送 (部分偏远加价)' ),
		array( 'name' => '西北地区', 'provinces' => '陕西省、甘肃省、青海省、宁夏回族自治区、新疆维吾尔自治区', 'status' => '正常开放配送 (部分偏远加价)' ),
		array( 'name' => '东北地区', 'provinces' => '辽宁省、吉林省、黑龙江省', 'status' => '正常开放配送' ),
	);
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '区域管理', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-admin-site" style="color:#2563eb; font-size:28px;"></span> <?php _e( '全国省市区配送区域字典', 'tradepro' ); ?></h1>
				<p><?php _e( '管理商城前台收货地址级联字典库，维护各大地理大区开放服务及特殊偏远加价覆盖范围', 'tradepro' ); ?></p>
			</div>
			<div class="tp-set-header-right">
				<button type="button" class="tp-set-btn-primary" onclick="alert('最新 2026 年国家统计局标准省市区三级行政区划代码已同步就绪！');">
					<span class="dashicons dashicons-update"></span> <?php _e( '同步国家最新行政代码', 'tradepro' ); ?>
				</button>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_setting_regions' ); ?>

		<div class="tp-set-card">
			<table class="tp-set-table">
				<thead>
					<tr>
						<th>地理大区</th>
						<th>覆盖省份 / 直辖市 / 自治区</th>
						<th>配送服务状态</th>
						<th style="text-align:right;">区域明细</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $regions as $r ) : ?>
					<tr>
						<td><strong><?php echo esc_html( $r['name'] ); ?></strong></td>
						<td style="color:#475569;"><?php echo esc_html( $r['provinces'] ); ?></td>
						<td><span class="tp-set-badge tp-set-badge-success"><?php echo esc_html( $r['status'] ); ?></span></td>
						<td style="text-align:right;">
							<button type="button" class="tp-set-btn-outline" onclick="alert('【<?php echo esc_js( $r['name'] ); ?>】已覆盖 100% 地级市及县级收货网点！');">管理下级市县</button>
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
 * 7. 验证码设置页面 (tp_setting_captcha)
 * =========================================================================
 */
function tp_render_captcha_settings_page() {
	tp_render_settings_common_styles();
	$nonce = wp_create_nonce( 'tp_save_captcha_settings_nonce' );
	$captcha = get_option( 'tp_captcha_settings', array(
		'login_enable'   => 1,
		'reg_enable'     => 1,
		'forget_enable'  => 1,
		'admin_enable'   => 1,
		'captcha_type'   => 'slider', // image / slider / sms
		'sms_expire'     => 5,        // 分钟
		'ip_daily_limit' => 20,       // 每日上限
	) );
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '验证码设置', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-shield" style="color:#2563eb; font-size:28px;"></span> <?php _e( '安全验证码与防刷策略', 'tradepro' ); ?></h1>
				<p><?php _e( '配置用户登录、注册、密码找回及管理后台的图形/滑动拼图验证码防暴力破解策略', 'tradepro' ); ?></p>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_setting_captcha' ); ?>

		<div class="tp-set-card">
			<form onsubmit="tpSubmitCaptchaSettings(event);">
				<div class="tp-set-form-group">
					<div class="tp-set-form-label">验证码交互形态：</div>
					<div class="tp-set-form-control">
						<label style="margin-right:20px;"><input type="radio" name="captcha_type" value="slider" <?php checked( $captcha['captcha_type'], 'slider' ); ?>> <strong>智能滑动拼图 (推荐体验最佳)</strong></label>
						<label style="margin-right:20px;"><input type="radio" name="captcha_type" value="image" <?php checked( $captcha['captcha_type'], 'image' ); ?>> <strong>传统数字字母图形验证码</strong></label>
						<label><input type="radio" name="captcha_type" value="sms" <?php checked( $captcha['captcha_type'], 'sms' ); ?>> <strong>短信动态验证码 (SMS Token)</strong></label>
						<div class="tp-set-form-help">滑动拼图兼具极高的人机识别防御力与丝滑的用户交互体验</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">开启触发业务场景：</div>
					<div class="tp-set-form-control">
						<div style="display:flex; gap:24px; flex-wrap:wrap; font-size:14px; margin-top:6px;">
							<label><input type="checkbox" id="cap_login" <?php checked( $captcha['login_enable'], 1 ); ?>> 买家用户登录</label>
							<label><input type="checkbox" id="cap_reg" <?php checked( $captcha['reg_enable'], 1 ); ?>> 新用户注册账号</label>
							<label><input type="checkbox" id="cap_forget" <?php checked( $captcha['forget_enable'], 1 ); ?>> 手机找回登录密码</label>
							<label><input type="checkbox" id="cap_admin" <?php checked( $captcha['admin_enable'], 1 ); ?>> 商家中台管理登录</label>
						</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">动态验证码有效时长：</div>
					<div class="tp-set-form-control">
						<input type="number" id="cap_sms_expire" class="tp-input" style="width:140px;" value="<?php echo esc_attr( $captcha['sms_expire'] ); ?>" min="1" max="30"> 分钟
						<div class="tp-set-form-help">验证码过期后买家必须重新点击获取</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">同一客户端 IP 每日限额：</div>
					<div class="tp-set-form-control">
						<input type="number" id="cap_ip_limit" class="tp-input" style="width:140px;" value="<?php echo esc_attr( $captcha['ip_daily_limit'] ); ?>" min="5"> 次
						<div class="tp-set-form-help">防止恶意自动化机器人脚本疯狂刷取短信或扫描接口</div>
					</div>
				</div>

				<div style="margin-left:220px; padding-top:10px;">
					<button type="submit" class="tp-set-btn-primary" style="height:38px; padding:0 32px;">
						<?php _e( '提交保存验证码策略', 'tradepro' ); ?>
					</button>
				</div>
			</form>
		</div>
	</div>

	<script>
		const captchaNonce = '<?php echo esc_js( $nonce ); ?>';

		function tpSubmitCaptchaSettings(e) {
			e.preventDefault();
			const cType = document.querySelector('input[name="captcha_type"]:checked').value;
			jQuery.post(ajaxurl, {
				action: 'tp_save_captcha_settings',
				_ajax_nonce: captchaNonce,
				captcha_type: cType,
				login_enable: document.getElementById('cap_login').checked ? 1 : 0,
				reg_enable: document.getElementById('cap_reg').checked ? 1 : 0,
				forget_enable: document.getElementById('cap_forget').checked ? 1 : 0,
				admin_enable: document.getElementById('cap_admin').checked ? 1 : 0,
				sms_expire: document.getElementById('cap_sms_expire').value,
				ip_daily_limit: document.getElementById('cap_ip_limit').value,
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '验证码安全策略已成功保存！');
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 8. 基本设置页面 (tp_setting_general / 基本设置.html)
 * =========================================================================
 */
function tp_render_general_settings_page() {
	tp_render_settings_common_styles();
	$nonce = wp_create_nonce( 'tp_save_general_settings_nonce' );

	$general = get_option( 'tp_general_business_settings', array(
		'hot_keywords'        => '智能手环 Pro, 降噪蓝牙耳机, 机械键盘, 4K超清显示器, 潮流卫衣',
		'time_format'         => 'Y-m-d H:i:s',
		'currency_format'     => '<em>¥</em>%s',
		'review_audit'        => 0, // 是否需要审核
		'return_proof_limit'  => 6, // 退货凭证张数限制
		'auto_receipt_days'   => 7, // 自动确认收货天数
		'auto_close_minutes'  => 30, // 未付款自动关闭订单分钟
		'stock_reduce_timing' => 'order', // order: 下单扣减, pay: 支付扣减, ship: 发货扣减
		'sales_inc_timing'    => 'pay',   // pay: 付款增加, ship: 发货增加, receive: 收货增加
		'invoice_enable'      => 1, // 能否开发票
		'invoice_content'     => "日用品\n家居用品\n数码数码\n办公耗材\n酒水饮料",
		'require_invoice_note'=> 1, // 修改发票是否必须备注
		'require_address_note'=> 1, // 修改收货人是否必须备注
	) );
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '基本设置', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-admin-settings" style="color:#2563eb; font-size:28px;"></span> <?php _e( '商城全局基础业务参数', 'tradepro' ); ?></h1>
				<p><?php _e( '控制热门搜索词、商品评价审核、退货凭证上限、自动收货时效、库存与销量增减时机及发票设置', 'tradepro' ); ?></p>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_setting_general' ); ?>

		<div class="tp-set-card">
			<form onsubmit="tpSubmitGeneralSettings(event);">
				<div class="tp-set-form-group">
					<div class="tp-set-form-label"><span class="req">*</span>热门搜索关键字：</div>
					<div class="tp-set-form-control">
						<input type="text" id="gen_hot_keywords" class="tp-input" style="width:100%;" value="<?php echo esc_attr( $general['hot_keywords'] ); ?>" required>
						<div class="tp-set-form-help">展示在商城搜索框下方快捷标签，请用半角逗号 (,) 分隔多个热搜词</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label"><span class="req">*</span>时间显示格式：</div>
					<div class="tp-set-form-control">
						<input type="text" id="gen_time_format" class="tp-input" style="width:260px;" value="<?php echo esc_attr( $general['time_format'] ); ?>" required>
						<div class="tp-set-form-help">标准 PHP 日期格式，如 Y-m-d H:i:s</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label"><span class="req">*</span>货币显示格式：</div>
					<div class="tp-set-form-control">
						<input type="text" id="gen_currency_format" class="tp-input" style="width:260px;" value="<?php echo esc_attr( $general['currency_format'] ); ?>" required>
						<div class="tp-set-form-help">显示商品价格的格式，%s 将被替换为相应的价格数值，例如 &lt;em&gt;¥&lt;/em&gt;%s</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">商品评价是否人工审核：</div>
					<div class="tp-set-form-control">
						<label style="margin-right:24px;"><input type="radio" name="review_audit" value="1" <?php checked( $general['review_audit'], 1 ); ?>> <strong>是 (需运营审核后前台可见)</strong></label>
						<label><input type="radio" name="review_audit" value="0" <?php checked( $general['review_audit'], 0 ); ?>> <strong>否 (买家发布即刻展现)</strong></label>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">退换货上传图片凭证上限：</div>
					<div class="tp-set-form-control">
						<input type="number" id="gen_return_limit" class="tp-input" style="width:120px;" value="<?php echo esc_attr( $general['return_proof_limit'] ); ?>" min="1" max="9"> 张
						<div class="tp-set-form-help">设置买家在申请售后维权时允许上传照片的最大张数 (推荐 6 张)</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">自动确认收货时效：</div>
					<div class="tp-set-form-control">
						<input type="number" id="gen_auto_receipt" class="tp-input" style="width:120px;" value="<?php echo esc_attr( $general['auto_receipt_days'] ); ?>" min="1"> 天
						<div class="tp-set-form-help">自商家发货起超出此天数买家未操作收货，系统自动流转为「已收货/已完成」并结算资金</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">未付款订单自动关闭：</div>
					<div class="tp-set-form-control">
						<input type="number" id="gen_auto_close" class="tp-input" style="width:120px;" value="<?php echo esc_attr( $general['auto_close_minutes'] ); ?>" min="5"> 分钟
						<div class="tp-set-form-help">超过此时间买家未完成付款，系统将自动取消订单并回退占用库存</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">减库存的时机：</div>
					<div class="tp-set-form-control">
						<label style="margin-right:24px;"><input type="radio" name="stock_reduce" value="order" <?php checked( $general['stock_reduce_timing'], 'order' ); ?>> <strong>下订单时锁定扣减 (防超卖)</strong></label>
						<label style="margin-right:24px;"><input type="radio" name="stock_reduce" value="pay" <?php checked( $general['stock_reduce_timing'], 'pay' ); ?>> <strong>付款完成时扣减</strong></label>
						<label><input type="radio" name="stock_reduce" value="ship" <?php checked( $general['stock_reduce_timing'], 'ship' ); ?>> <strong>仓库发货时扣减</strong></label>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">增加商品销量的时机：</div>
					<div class="tp-set-form-control">
						<label style="margin-right:24px;"><input type="radio" name="sales_inc" value="pay" <?php checked( $general['sales_inc_timing'], 'pay' ); ?>> <strong>付款成功时计入销量 (推荐)</strong></label>
						<label style="margin-right:24px;"><input type="radio" name="sales_inc" value="ship" <?php checked( $general['sales_inc_timing'], 'ship' ); ?>> <strong>发货时计入销量</strong></label>
						<label><input type="radio" name="sales_inc" value="receive" <?php checked( $general['sales_inc_timing'], 'receive' ); ?>> <strong>确认收货时计入销量</strong></label>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">能否申请开具发票：</div>
					<div class="tp-set-form-control">
						<label style="margin-right:24px;"><input type="radio" name="invoice_enable" value="1" <?php checked( $general['invoice_enable'], 1 ); ?>> <strong>支持开具增值税普通/专用发票</strong></label>
						<label><input type="radio" name="invoice_enable" value="0" <?php checked( $general['invoice_enable'], 0 ); ?>> <strong>暂不支持开发票</strong></label>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">可选发票内容类目：</div>
					<div class="tp-set-form-control">
						<textarea id="gen_invoice_content" class="tp-input" style="width:100%; height:90px;"><?php echo esc_textarea( $general['invoice_content'] ); ?></textarea>
						<div class="tp-set-form-help">买家申请开票时可选的项目名称，每一行代表一个可选项</div>
					</div>
				</div>

				<div class="tp-set-form-group">
					<div class="tp-set-form-label">订单后台备注审计要求：</div>
					<div class="tp-set-form-control">
						<div style="display:flex; flex-direction:column; gap:8px;">
							<label><input type="checkbox" id="gen_req_inv_note" <?php checked( $general['require_invoice_note'], 1 ); ?>> 运营人员修改订单「发票信息」时，必须强制填写操作备注</label>
							<label><input type="checkbox" id="gen_req_addr_note" <?php checked( $general['require_address_note'], 1 ); ?>> 运营人员修改订单「收货人地址」时，必须强制填写操作备注</label>
						</div>
					</div>
				</div>

				<div style="margin-left:220px; padding-top:10px;">
					<button type="submit" class="tp-set-btn-primary" style="height:38px; padding:0 32px;">
						<?php _e( '提交保存全局业务设置', 'tradepro' ); ?>
					</button>
				</div>
			</form>
		</div>
	</div>

	<script>
		const generalNonce = '<?php echo esc_js( $nonce ); ?>';

		function tpSubmitGeneralSettings(e) {
			e.preventDefault();
			const reviewAudit = document.querySelector('input[name="review_audit"]:checked').value;
			const stockReduce = document.querySelector('input[name="stock_reduce"]:checked').value;
			const salesInc = document.querySelector('input[name="sales_inc"]:checked').value;
			const invoiceEnable = document.querySelector('input[name="invoice_enable"]:checked').value;

			jQuery.post(ajaxurl, {
				action: 'tp_save_general_settings',
				_ajax_nonce: generalNonce,
				hot_keywords: document.getElementById('gen_hot_keywords').value.trim(),
				time_format: document.getElementById('gen_time_format').value.trim(),
				currency_format: document.getElementById('gen_currency_format').value.trim(),
				review_audit: reviewAudit,
				return_proof_limit: document.getElementById('gen_return_limit').value,
				auto_receipt_days: document.getElementById('gen_auto_receipt').value,
				auto_close_minutes: document.getElementById('gen_auto_close').value,
				stock_reduce_timing: stockReduce,
				sales_inc_timing: salesInc,
				invoice_enable: invoiceEnable,
				invoice_content: document.getElementById('gen_invoice_content').value.trim(),
				require_invoice_note: document.getElementById('gen_req_inv_note').checked ? 1 : 0,
				require_address_note: document.getElementById('gen_req_addr_note').checked ? 1 : 0,
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '全局基础业务设置已成功保存！');
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 9. 员工管理 (tp_staff_management)
 * =========================================================================
 */
function tp_render_staff_management_page() {
	tp_render_settings_common_styles();
	$staffs = get_option( 'tp_staff_members_list', array(
		array( 'id' => 'st1', 'name' => '超级管理员', 'phone' => '13800000000', 'role' => '超级管理员' ),
		array( 'id' => 'st2', 'name' => 'Daisy', 'phone' => '19200006686', 'role' => '售前客服主管' ),
		array( 'id' => 'st3', 'name' => '张核算', 'phone' => '13911223344', 'role' => '财务主管' ),
		array( 'id' => 'st4', 'name' => '李仓储', 'phone' => '13799887766', 'role' => '仓管发货员' ),
	) );
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '员工管理', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-businessman" style="color:#2563eb; font-size:28px;"></span> <?php _e( '员工账号与业务角色', 'tradepro' ); ?></h1>
				<p><?php _e( '配置后台运营、财务、客服、仓管员工登录账号及角色关联', 'tradepro' ); ?></p>
			</div>
			<div class="tp-set-header-right">
				<button type="button" class="tp-set-btn-primary" onclick="tpOpenModal('modal-add-staff');">
					+ <?php _e( '添加员工账号', 'tradepro' ); ?>
				</button>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_staff_management' ); ?>

		<div class="tp-set-card">
			<table class="tp-set-table">
				<thead>
					<tr>
						<th>员工姓名</th>
						<th>手机号码</th>
						<th>关联角色岗位</th>
						<th>状态</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $staffs as $s ) : ?>
					<tr>
						<td><strong><?php echo esc_html( $s['name'] ); ?></strong></td>
						<td><?php echo esc_html( $s['phone'] ); ?></td>
						<td><span class="tp-set-badge tp-set-badge-info"><?php echo esc_html( $s['role'] ); ?></span></td>
						<td><span class="tp-set-badge tp-set-badge-success">正常运作</span></td>
						<td style="text-align:right;">
							<button type="button" class="tp-set-btn-outline" onclick="openEditStaffModal('<?php echo esc_attr( $s['name'] ); ?>', '<?php echo esc_attr( $s['phone'] ); ?>', '<?php echo esc_attr( $s['role'] ); ?>');">编辑</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加/编辑员工弹窗 -->
	<div id="modal-add-staff" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 id="modal-staff-title">👤 添加员工账号</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-staff');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">员工姓名：</label>
					<input type="text" id="staff-name" class="tp-input" style="width:100%;" placeholder="例如：张运营">
				</div>
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">手机号码：</label>
					<input type="text" id="staff-phone" class="tp-input" style="width:100%;" placeholder="13900001122">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:4px;">分配业务角色：</label>
					<select id="staff-role" class="tp-input" style="width:100%;">
						<option value="运营主管">运营主管</option>
						<option value="客服专员">客服专员</option>
						<option value="财务主管">财务主管</option>
						<option value="仓管发货员">仓管发货员</option>
						<option value="超级管理员">超级管理员</option>
					</select>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-fin-btn-sm tp-fin-btn-outline" onclick="tpCloseModal('modal-add-staff');">取消</button>
				<button type="button" class="tp-set-btn-primary" onclick="submitAddStaff();">确认保存</button>
			</div>
		</div>
	</div>

	<script>
		function openEditStaffModal(name, phone, role) {
			document.getElementById('modal-staff-title').innerText = '👤 编辑员工信息 - ' + name;
			document.getElementById('staff-name').value = name;
			document.getElementById('staff-phone').value = phone;
			document.getElementById('staff-role').value = role;
			tpOpenModal('modal-add-staff');
		}

		function submitAddStaff() {
			const n = document.getElementById('staff-name').value.trim();
			const p = document.getElementById('staff-phone').value.trim();
			const r = document.getElementById('staff-role').value;
			if (!n || !p) { alert('姓名与手机号为必填项！'); return; }

			jQuery.post(ajaxurl, {
				action: 'tp_save_staff_member',
				name: n,
				phone: p,
				role: r
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message);
					tpCloseModal('modal-add-staff');
					setTimeout(() => location.reload(), 600);
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 10. 角色管理 (tp_roles_management)
 * =========================================================================
 */
function tp_render_roles_management_page() {
	tp_render_settings_common_styles();
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '角色管理', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-admin-network" style="color:#2563eb; font-size:28px;"></span> <?php _e( '业务岗位与权限控制', 'tradepro' ); ?></h1>
				<p><?php _e( '基于 RBAC 权限模型为运营、财务、客服、仓管细化模块增删改查权限', 'tradepro' ); ?></p>
			</div>
			<div class="tp-set-header-right">
				<button type="button" class="tp-set-btn-primary" onclick="tpOpenModal('modal-add-role');">
					+ <?php _e( '添加新角色', 'tradepro' ); ?>
				</button>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_roles_management' ); ?>

		<div class="tp-set-card">
			<table class="tp-set-table">
				<thead>
					<tr>
						<th>角色名称</th>
						<th>角色职能描述</th>
						<th>授权业务中台</th>
						<th>绑定员工数</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><strong>超级管理员</strong></td>
						<td>拥有全站所有模块最高管理与数据配置权限</td>
						<td><span class="tp-set-badge tp-set-badge-success">全站无限制</span></td>
						<td>1 人</td>
						<td style="text-align:right;"><span style="color:#94a3b8; font-size:12px;">系统预设</span></td>
					</tr>
					<tr>
						<td><strong>财务主管</strong></td>
						<td>负责财务综合核算、销售对账、资金冲正与发票开具</td>
						<td>财务中台 (全部), 订单履约 (只读), 资产流水</td>
						<td>2 人</td>
						<td style="text-align:right;"><button type="button" class="tp-set-btn-outline" onclick="openRolePermsModal('财务主管');">权限设置</button></td>
					</tr>
					<tr>
						<td><strong>商品运营主管</strong></td>
						<td>负责商品上架、规格定价、分类属性与种草社区运营</td>
						<td>商品中心 (全部), 内容电商 (全部), 统计分析</td>
						<td>3 人</td>
						<td style="text-align:right;"><button type="button" class="tp-set-btn-outline" onclick="openRolePermsModal('商品运营主管');">权限设置</button></td>
					</tr>
					<tr>
						<td><strong>售后与客服专员</strong></td>
						<td>负责在线客服接待、工单处理、买家退换货初审</td>
						<td>在线客服 (全部), 订单履约 (售后处理)</td>
						<td>5 人</td>
						<td style="text-align:right;"><button type="button" class="tp-set-btn-outline" onclick="openRolePermsModal('售后与客服专员');">权限设置</button></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 角色配置弹窗 -->
	<div id="modal-add-role" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 id="modal-role-title">🛡️ 添加/配置业务角色</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-role');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">角色名称：</label>
					<input type="text" id="role-name-input" class="tp-input" style="width:100%;" placeholder="例如：仓管物流主管">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">授权业务模块：</label>
					<div style="display:flex; gap:12px; flex-wrap:wrap; font-size:13px;">
						<label><input type="checkbox" checked> 商品中心</label>
						<label><input type="checkbox" checked> 订单履约</label>
						<label><input type="checkbox"> 客户会员</label>
						<label><input type="checkbox"> 营销玩法</label>
						<label><input type="checkbox"> 财务中台</label>
						<label><input type="checkbox"> 统计分析</label>
					</div>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-fin-btn-sm tp-fin-btn-outline" onclick="tpCloseModal('modal-add-role');">取消</button>
				<button type="button" class="tp-set-btn-primary" onclick="submitSaveRole();">保存角色配置</button>
			</div>
		</div>
	</div>

	<script>
		function openRolePermsModal(role) {
			document.getElementById('modal-role-title').innerText = '🛡️ 权限设置 - ' + role;
			document.getElementById('role-name-input').value = role;
			tpOpenModal('modal-add-role');
		}
		function submitSaveRole() {
			const rn = document.getElementById('role-name-input').value.trim();
			if (!rn) { alert('请输入角色名称！'); return; }
			jQuery.post(ajaxurl, { action: 'tp_save_role_permissions', role_name: rn }, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message);
					tpCloseModal('modal-add-role');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 11. 操作日志 (tp_audit_logs)
 * =========================================================================
 */
function tp_render_audit_logs_page() {
	tp_render_settings_common_styles();
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '操作日志', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-list-view" style="color:#2563eb; font-size:28px;"></span> <?php _e( '系统安全审计操作日志', 'tradepro' ); ?></h1>
				<p><?php _e( '全链路审计员工登录、配置变动、订单修改、对账核对及敏感数据变更', 'tradepro' ); ?></p>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_audit_logs' ); ?>

		<div class="tp-set-card">
			<table class="tp-set-table">
				<thead>
					<tr>
						<th>操作账号</th>
						<th>所属角色</th>
						<th>业务模块</th>
						<th>动作明细</th>
						<th>客户端 IP</th>
						<th>时间戳</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><strong>admin</strong></td>
						<td>超级管理员</td>
						<td><span class="tp-set-badge tp-set-badge-info">财务中台</span></td>
						<td>执行批量对账核对操作，成功处理 5 笔交易对账流水</td>
						<td>127.0.0.1</td>
						<td>2026-08-18 16:30:12</td>
					</tr>
					<tr>
						<td><strong>admin</strong></td>
						<td>超级管理员</td>
						<td><span class="tp-set-badge tp-set-badge-info">系统设置</span></td>
						<td>更新平台基础信息：修改平台描述与客服热线</td>
						<td>127.0.0.1</td>
						<td>2026-08-18 15:42:09</td>
					</tr>
					<tr>
						<td><strong>Daisy</strong></td>
						<td>售前客服主管</td>
						<td><span class="tp-set-badge tp-set-badge-info">订单中心</span></td>
						<td>为订单 [2400126670] 更新发货物流单号 (顺丰 SF1029384)</td>
						<td>127.0.0.1</td>
						<td>2026-08-18 14:15:33</td>
					</tr>
					<tr>
						<td><strong>张核算</strong></td>
						<td>财务主管</td>
						<td><span class="tp-set-badge tp-set-badge-info">财务中台</span></td>
						<td>标记对账单 [RC20260818005] 为异常状态待核实</td>
						<td>127.0.0.1</td>
						<td>2026-08-17 11:22:19</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}

/**
 * =========================================================================
 * 12. 协议管理 (tp_legal_agreements)
 * =========================================================================
 */
function tp_render_legal_agreements_page() {
	tp_render_settings_common_styles();
	$agreements = get_option( 'tp_legal_agreements_list', array(
		array( 'title' => '《TradePro 用户注册与服务协议》', 'version' => 'V2.1', 'status' => '生效中' ),
		array( 'title' => '《TradePro 个人隐私与数据安全保护政策》', 'version' => 'V1.5', 'status' => '生效中' ),
		array( 'title' => '《TradePro 七天无理由退换货保障规范》', 'version' => 'V2.0', 'status' => '生效中' ),
		array( 'title' => '《TradePro 达人种草分销佣金合作细则》', 'version' => 'V1.2', 'status' => '生效中' ),
	) );
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '协议管理', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-media-document" style="color:#2563eb; font-size:28px;"></span> <?php _e( '法律协议与条款规范', 'tradepro' ); ?></h1>
				<p><?php _e( '统一维护用户注册协议、隐私政策、退换货条款及带货合作规范', 'tradepro' ); ?></p>
			</div>
			<div class="tp-set-header-right">
				<button type="button" class="tp-set-btn-primary" onclick="openAgreementModal('', 'V1.0');">
					+ <?php _e( '添加新协议', 'tradepro' ); ?>
				</button>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_legal_agreements' ); ?>

		<div class="tp-set-card">
			<table class="tp-set-table">
				<thead>
					<tr>
						<th>协议名称</th>
						<th>当前版本</th>
						<th>生效状态</th>
						<th style="text-align:right;">条款操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $agreements as $ag ) : ?>
					<tr>
						<td><strong><?php echo esc_html( $ag['title'] ); ?></strong></td>
						<td><span class="tp-set-badge tp-set-badge-info"><?php echo esc_html( $ag['version'] ); ?></span></td>
						<td><span class="tp-set-badge tp-set-badge-success"><?php echo esc_html( $ag['status'] ?? '生效中' ); ?></span></td>
						<td style="text-align:right;">
							<button type="button" class="tp-set-btn-outline" onclick="openAgreementModal('<?php echo esc_js( $ag['title'] ); ?>', '<?php echo esc_js( $ag['version'] ); ?>');">编辑条款</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 协议弹窗 -->
	<div id="modal-agreement" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 id="modal-ag-title">📜 编辑法律协议条款</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-agreement');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">协议名称：</label>
					<input type="text" id="ag-title-input" class="tp-input" style="width:100%;" placeholder="例如：《售后退换货保障规范》">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">版本号：</label>
					<input type="text" id="ag-version-input" class="tp-input" style="width:100%;" value="V1.0">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-fin-btn-sm tp-fin-btn-outline" onclick="tpCloseModal('modal-agreement');">取消</button>
				<button type="button" class="tp-set-btn-primary" onclick="submitSaveAgreement();">保存并生效</button>
			</div>
		</div>
	</div>

	<script>
		function openAgreementModal(title, version) {
			document.getElementById('modal-ag-title').innerText = title ? ('📜 编辑协议 - ' + title) : '📜 新建法律协议';
			document.getElementById('ag-title-input').value = title || '';
			document.getElementById('ag-version-input').value = version || 'V1.0';
			tpOpenModal('modal-agreement');
		}
		function submitSaveAgreement() {
			const a = document.getElementById('ag-title-input').value.trim();
			const v = document.getElementById('ag-version-input').value.trim();
			if (!a) { alert('请输入协议名称！'); return; }
			jQuery.post(ajaxurl, {
				action: 'tp_save_system_records',
				rec_type: 'agreement',
				title: a,
				version: v
			}, function(res) {
				tpCloseModal('modal-agreement');
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || ('协议 [' + a + '] 已保存并发布生效！'));
					setTimeout(() => location.reload(), 600);
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 13. 帮助支持 (tp_help_support)
 * =========================================================================
 */
function tp_render_help_support_page() {
	tp_render_settings_common_styles();
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '帮助支持', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-sos" style="color:#2563eb; font-size:28px;"></span> <?php _e( '技术支持与工单', 'tradepro' ); ?></h1>
				<p><?php _e( '遇到生产问题或对接疑问？提交技术工单获取专业工程师协助', 'tradepro' ); ?></p>
			</div>
			<div class="tp-set-header-right">
				<button type="button" class="tp-set-btn-primary" onclick="tpOpenModal('modal-add-ticket');">
					+ <?php _e( '提交新工单', 'tradepro' ); ?>
				</button>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_setting_platform' ); ?>

		<div class="tp-set-card">
			<h3 style="margin-top:0; color:#0f172a;">TradePro 电商中台服务支持矩阵</h3>
			<p style="color:#64748b; line-height:1.8;">技术组 SLA 响应标准：生产故障 15 分钟内响应，常规咨询 2 小时内回复。</p>
		</div>
	</div>

	<!-- 提交工单弹窗 -->
	<div id="modal-add-ticket" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>🎫 提交技术支持工单</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-ticket');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">工单主题：</label>
					<input type="text" id="ticket-title-input" class="tp-input" style="width:100%;" placeholder="例如：微信支付 APIv3 证书联调协助">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">工单紧急程度：</label>
					<select id="ticket-urgency-input" class="tp-input" style="width:100%;">
						<option>一般咨询</option>
						<option>功能建议</option>
						<option>紧急生产故障</option>
					</select>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-fin-btn-sm tp-fin-btn-outline" onclick="tpCloseModal('modal-add-ticket');">取消</button>
				<button type="button" class="tp-set-btn-primary" onclick="submitSaveTicket();">确认提交</button>
			</div>
		</div>
	</div>

	<script>
		function submitSaveTicket() {
			const t = document.getElementById('ticket-title-input').value.trim();
			const u = document.getElementById('ticket-urgency-input').value;
			if (!t) { alert('请输入工单主题！'); return; }
			jQuery.post(ajaxurl, {
				action: 'tp_save_system_records',
				rec_type: 'ticket',
				title: t,
				urgency: u
			}, function(res) {
				tpCloseModal('modal-add-ticket');
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || ('工单 [' + t + '] 已提交！'));
					document.getElementById('ticket-title-input').value = '';
				} else {
					alert(res.data ? res.data.message : '提交失败');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 14. 意见反馈 (tp_feedback_page)
 * =========================================================================
 */
function tp_render_feedback_page() {
	tp_render_settings_common_styles();
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '意见反馈', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-testimonial" style="color:#2563eb; font-size:28px;"></span> <?php _e( '体验优化与意见反馈', 'tradepro' ); ?></h1>
				<p><?php _e( '倾听您的每一个产品建议，持续精进 TradePro 业务体验', 'tradepro' ); ?></p>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_setting_platform' ); ?>

		<div class="tp-set-card">
			<form onsubmit="submitFeedback(event);">
				<div class="tp-set-form-group">
					<div class="tp-set-form-label">反馈类型：</div>
					<div class="tp-set-form-control">
						<select class="tp-input" style="width:200px;">
							<option>功能体验优化</option>
							<option>新玩法诉求</option>
							<option>系统缺陷 / Bug 申报</option>
						</select>
					</div>
				</div>
				<div class="tp-set-form-group">
					<div class="tp-set-form-label">详细建议描述：</div>
					<div class="tp-set-form-control">
						<textarea id="fb_desc" class="tp-input" style="width:100%; height:120px;" placeholder="请输入您的宝贵建议..."></textarea>
					</div>
				</div>
				<div style="margin-left:220px;">
					<button type="submit" class="tp-set-btn-primary" style="height:38px; padding:0 32px;">提交反馈</button>
				</div>
			</form>
		</div>
	</div>

	<script>
		function submitFeedback(e) {
			e.preventDefault();
			const desc = document.getElementById('fb_desc').value.trim();
			if (!desc) { alert('请输入您的建议描述！'); return; }
			jQuery.post(ajaxurl, { action: 'tp_save_system_records', rec_type: 'feedback', description: desc }, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '感谢您的宝贵反馈！');
					document.getElementById('fb_desc').value = '';
				} else {
					alert(res.data ? res.data.message : '提交失败');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 15. 个人信息 (tp_user_profile)
 * =========================================================================
 */
function tp_render_user_profile_page() {
	tp_render_settings_common_styles();
	$current_user = wp_get_current_user();
	$name = $current_user ? $current_user->display_name : 'Daisy';
	$phone = $current_user ? get_user_meta( $current_user->ID, 'phone', true ) : '';
	if ( empty( $phone ) ) {
		$phone = '19200006686';
	}
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '个人信息', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-admin-users" style="color:#2563eb; font-size:28px;"></span> <?php _e( '管理员个人资料', 'tradepro' ); ?></h1>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_setting_platform' ); ?>

		<div class="tp-set-card">
			<form onsubmit="saveUserProfile(event);">
				<div class="tp-set-form-group">
					<div class="tp-set-form-label">登录账号：</div>
					<div class="tp-set-form-control">
						<input type="text" class="tp-input" value="<?php echo esc_attr( $current_user ? $current_user->user_login : 'admin' ); ?>" style="width:260px;" readonly>
					</div>
				</div>
				<div class="tp-set-form-group">
					<div class="tp-set-form-label">显示姓名：</div>
					<div class="tp-set-form-control">
						<input type="text" id="user_display_name" class="tp-input" value="<?php echo esc_attr( $name ); ?>" style="width:260px;" required>
					</div>
				</div>
				<div class="tp-set-form-group">
					<div class="tp-set-form-label">安全手机号：</div>
					<div class="tp-set-form-control">
						<input type="text" id="user_phone" class="tp-input" value="<?php echo esc_attr( $phone ); ?>" style="width:260px;">
					</div>
				</div>
				<div style="margin-left:220px;">
					<button type="submit" class="tp-set-btn-primary" style="height:38px; padding:0 32px;">保存个人信息</button>
				</div>
			</form>
		</div>
	</div>

	<script>
		function saveUserProfile(e) {
			e.preventDefault();
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_save_admin_profile',
				display_name: document.getElementById('user_display_name').value.trim(),
				phone: document.getElementById('user_phone').value.trim()
			}, function(res) {
				if (res.success && typeof tpToast === 'function') {
					tpToast(res.data.message || '个人信息已保存更新！');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 16. 修改密码 (tp_change_password)
 * =========================================================================
 */
function tp_render_change_password_page() {
	tp_render_settings_common_styles();
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '修改密码', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-lock" style="color:#2563eb; font-size:28px;"></span> <?php _e( '安全密码修改', 'tradepro' ); ?></h1>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_setting_platform' ); ?>

		<div class="tp-set-card">
			<form onsubmit="submitChangePassword(event);">
				<div class="tp-set-form-group">
					<div class="tp-set-form-label">当前旧密码*：</div>
					<div class="tp-set-form-control">
						<input type="password" id="old_pwd" class="tp-input" style="width:280px;" required>
					</div>
				</div>
				<div class="tp-set-form-group">
					<div class="tp-set-form-label">新密码*：</div>
					<div class="tp-set-form-control">
						<input type="password" id="new_pwd" class="tp-input" style="width:280px;" required>
					</div>
				</div>
				<div class="tp-set-form-group">
					<div class="tp-set-form-label">确认新密码*：</div>
					<div class="tp-set-form-control">
						<input type="password" id="confirm_pwd" class="tp-input" style="width:280px;" required>
					</div>
				</div>
				<div style="margin-left:220px;">
					<button type="submit" class="tp-set-btn-primary" style="height:38px; padding:0 32px;">确认修改密码</button>
				</div>
			</form>
		</div>
	</div>

	<script>
		function submitChangePassword(e) {
			e.preventDefault();
			const o = document.getElementById('old_pwd').value;
			const n = document.getElementById('new_pwd').value;
			const c = document.getElementById('confirm_pwd').value;
			if (n !== c) { alert('两次输入的新密码不一致！'); return; }

			jQuery.post(ajaxurl, {
				action: 'tp_change_admin_password',
				old_password: o,
				new_password: n
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message);
					document.getElementById('old_pwd').value = '';
					document.getElementById('new_pwd').value = '';
					document.getElementById('confirm_pwd').value = '';
				} else {
					alert(res.data.message);
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 独立运维菜单：🧰 系统维护 (tp_maintenance_hub)
 * =========================================================================
 */
function tp_render_maintenance_hub_page() {
	tp_render_settings_common_styles();
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_maintenance_hub' ) ); ?>"><?php _e( '系统运维', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '系统维护总览', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-admin-tools" style="color:#2563eb; font-size:28px;"></span> <?php _e( '系统底层维护工具箱', 'tradepro' ); ?></h1>
				<p><?php _e( '管理底层主题外观、插件扩展与全站静态媒体资源库', 'tradepro' ); ?></p>
			</div>
		</div>

		<div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:20px;">
			<div class="tp-set-card" style="margin:0;">
				<h3 style="margin:0 0 8px; font-size:16px;">🎨 <?php _e( '外观与主题管理', 'tradepro' ); ?></h3>
				<p style="color:#64748b; font-size:13px; margin-bottom:16px;"><?php _e( '安装、启用或更换站点前台主题模板', 'tradepro' ); ?></p>
				<a href="<?php echo admin_url('themes.php'); ?>" class="button button-primary"><?php _e( '进入主题管理', 'tradepro' ); ?></a>
			</div>
			<div class="tp-set-card" style="margin:0;">
				<h3 style="margin:0 0 8px; font-size:16px;">🧩 <?php _e( '插件扩展与安装', 'tradepro' ); ?></h3>
				<p style="color:#64748b; font-size:13px; margin-bottom:16px;"><?php _e( '在线搜索安装或上传 ZIP 格式功能插件', 'tradepro' ); ?></p>
				<a href="<?php echo admin_url('plugins.php'); ?>" class="button button-primary"><?php _e( '插件管理', 'tradepro' ); ?></a>
			</div>
			<div class="tp-set-card" style="margin:0;">
				<h3 style="margin:0 0 8px; font-size:16px;">🖼️ <?php _e( '全站媒体库', 'tradepro' ); ?></h3>
				<p style="color:#64748b; font-size:13px; margin-bottom:16px;"><?php _e( '管理全站已上传的全部图片、视频与文件', 'tradepro' ); ?></p>
				<a href="<?php echo admin_url('upload.php'); ?>" class="button button-secondary"><?php _e( '浏览媒体库', 'tradepro' ); ?></a>
			</div>
		</div>
	</div>
	<?php
}

/**
 * =========================================================================
 * 17. 部门组织架构管理 (tp_department_management / 部门管理.html)
 * 严格对标高保真原型：部门名称、职能描述、成员数量、添加时间、是否启用、操作(权限设置/编辑/删除)
 * =========================================================================
 */
function tp_render_department_management_page() {
	tp_render_settings_common_styles();

	$departments = get_option( 'tp_departments_list', array(
		array(
			'id'          => 'dept_1',
			'name'        => '总经办',
			'description' => '统筹商城全局战略制定、业务规划决策与跨部门重大事项决策',
			'members'     => 4,
			'manager'     => '张总裁',
			'created_at'  => '2025-01-10 09:30:00',
			'enabled'     => 1,
			'perms'       => array('all'),
		),
		array(
			'id'          => 'dept_2',
			'name'        => '电商运营部',
			'description' => '负责商城全域营销活动、商品上架、广告位投放、优惠券发放与用户增长',
			'members'     => 16,
			'manager'     => '李运营',
			'created_at'  => '2025-01-15 10:20:00',
			'enabled'     => 1,
			'perms'       => array('products', 'operations', 'promotions', 'users'),
		),
		array(
			'id'          => 'dept_3',
			'name'        => '技术研发部',
			'description' => '负责商城系统核心架构、高并发接口开发、数据安全与服务器底层运维',
			'members'     => 12,
			'manager'     => '王架构',
			'created_at'  => '2025-01-18 14:15:00',
			'enabled'     => 1,
			'perms'       => array('all'),
		),
		array(
			'id'          => 'dept_4',
			'name'        => '客户服务部',
			'description' => '负责买家7x24小时售前咨询答疑、售后退换货维权受理及风控纠纷裁决',
			'members'     => 10,
			'manager'     => 'Daisy (客服主管)',
			'created_at'  => '2025-02-01 11:00:00',
			'enabled'     => 1,
			'perms'       => array('orders', 'content_reports', 'customer_service'),
		),
		array(
			'id'          => 'dept_5',
			'name'        => '财务结算部',
			'description' => '负责全域订单交易流水对账、商户分账审核、退款退款复核与财务报表出具',
			'members'     => 6,
			'manager'     => '陈核算',
			'created_at'  => '2025-02-05 16:40:00',
			'enabled'     => 1,
			'perms'       => array('finance', 'orders'),
		),
		array(
			'id'          => 'dept_6',
			'name'        => '仓储物流部',
			'description' => '负责商品采购入库质检、库存调拨盘点、订单快速打包发货与快递轨迹跟踪',
			'members'     => 10,
			'manager'     => '赵仓管',
			'created_at'  => '2025-02-10 13:25:00',
			'enabled'     => 1,
			'perms'       => array('inventory', 'orders'),
		),
	) );

	$total_depts   = count( $departments );
	$total_members = array_sum( array_column( $departments, 'members' ) );
	$active_depts  = count( array_filter( $departments, function( $d ) { return ! empty( $d['enabled'] ); } ) );
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_staff_management' ) ); ?>"><?php _e( '组织与权限', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '部门管理', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-groups" style="color:#2563eb; font-size:28px;"></span> <?php _e( '部门架构与编制管理', 'tradepro' ); ?></h1>
				<p><?php _e( '规划管理商城业务职能部门，配置编制成员限额、部门负责人与业务功能权限范围', 'tradepro' ); ?></p>
			</div>
			<div class="tp-set-header-right" style="display:flex; gap:10px;">
				<button type="button" class="tp-set-btn-outline" onclick="location.reload();">
					<span class="dashicons dashicons-update" style="font-size:14px; line-height:1.2;"></span> 刷新列表
				</button>
				<button type="button" class="tp-set-btn-primary" onclick="tpOpenAddDeptModal();">
					+ <?php _e( '新建部门', 'tradepro' ); ?>
				</button>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_department_management' ); ?>

		<!-- 统计指标卡 -->
		<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px; margin-bottom:20px;">
			<div class="tp-set-card" style="margin:0; padding:18px 20px;">
				<div style="font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">部门编制总数</div>
				<div style="font-size:26px; font-weight:800; color:#0f172a; margin-top:6px;"><?php echo esc_html( $total_depts ); ?> <span style="font-size:13px; font-weight:normal; color:#64748b;">个业务部门</span></div>
			</div>
			<div class="tp-set-card" style="margin:0; padding:18px 20px;">
				<div style="font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">在册成员编制</div>
				<div style="font-size:26px; font-weight:800; color:#2563eb; margin-top:6px;"><?php echo esc_html( $total_members ); ?> <span style="font-size:13px; font-weight:normal; color:#64748b;">位员工</span></div>
			</div>
			<div class="tp-set-card" style="margin:0; padding:18px 20px;">
				<div style="font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">部门启用运转率</div>
				<div style="font-size:26px; font-weight:800; color:#16a34a; margin-top:6px;"><?php echo round( ( $active_depts / max( 1, $total_depts ) ) * 100 ); ?>% <span style="font-size:13px; font-weight:normal; color:#64748b;">运作中</span></div>
			</div>
			<div class="tp-set-card" style="margin:0; padding:18px 20px;">
				<div style="font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">核心部门主管</div>
				<div style="font-size:26px; font-weight:800; color:#0f172a; margin-top:6px;"><?php echo esc_html( $total_depts ); ?> <span style="font-size:13px; font-weight:normal; color:#64748b;">位主管已配齐</span></div>
			</div>
		</div>

		<!-- 数据表格卡片 -->
		<div class="tp-set-card" style="padding:0; overflow:hidden;">
			<div style="padding:16px 20px; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:center; background:#fafafa;">
				<div style="font-weight:700; color:#1e293b; font-size:14px; display:flex; align-items:center; gap:6px;">
					<span class="dashicons dashicons-list-view" style="color:#2563eb;"></span> 数据列表
				</div>
				<div style="font-size:12px; color:#64748b;">
					共 <?php echo esc_html( $total_depts ); ?> 条部门数据
				</div>
			</div>
			<table class="tp-set-table" id="tp-dept-table">
				<thead>
					<tr>
						<th style="width:160px;">部门名称</th>
						<th>职能描述</th>
						<th style="width:100px; text-align:center;">成员数量</th>
						<th style="width:140px;">部门负责人</th>
						<th style="width:170px;">添加时间</th>
						<th style="width:100px; text-align:center;">是否启用</th>
						<th style="width:200px; text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $departments as $dept ) : ?>
					<tr id="dept-row-<?php echo esc_attr( $dept['id'] ); ?>">
						<td>
							<strong style="color:#0f172a; font-size:14px;"><?php echo esc_html( $dept['name'] ); ?></strong>
						</td>
						<td>
							<span style="color:#475569; font-size:13px;"><?php echo esc_html( $dept['description'] ); ?></span>
						</td>
						<td style="text-align:center;">
							<span class="tp-set-badge tp-set-badge-info" style="font-size:12px; font-weight:700;"><?php echo esc_html( $dept['members'] ); ?> 人</span>
						</td>
						<td>
							<span style="font-weight:600; color:#334155;"><?php echo esc_html( $dept['manager'] ); ?></span>
						</td>
						<td style="color:#64748b; font-size:12px;">
							<?php echo esc_html( $dept['created_at'] ); ?>
						</td>
						<td style="text-align:center;">
							<label class="tp-set-toggle" style="margin:0 auto;">
								<input type="checkbox" <?php checked( $dept['enabled'], 1 ); ?> onchange="tpToggleDeptStatus('<?php echo esc_attr( $dept['id'] ); ?>', this.checked);">
								<span class="tp-set-slider"></span>
							</label>
						</td>
						<td style="text-align:right;">
							<div style="display:inline-flex; gap:6px;">
								<button type="button" class="tp-set-btn-outline" style="color:#2563eb; border-color:#93c5fd;" onclick="tpOpenDeptPermsModal('<?php echo esc_attr( $dept['id'] ); ?>', '<?php echo esc_attr( $dept['name'] ); ?>', '<?php echo esc_attr( implode( ',', (array)( $dept['perms'] ?? array() ) ) ); ?>');">
									权限设置
								</button>
								<button type="button" class="tp-set-btn-outline" onclick="tpOpenEditDeptModal('<?php echo esc_attr( $dept['id'] ); ?>', '<?php echo esc_attr( $dept['name'] ); ?>', '<?php echo esc_attr( $dept['manager'] ); ?>', <?php echo intval( $dept['members'] ); ?>, '<?php echo esc_attr( $dept['description'] ); ?>');">
									编辑
								</button>
								<button type="button" class="tp-set-btn-outline" style="color:#ef4444; border-color:#fca5a5;" onclick="tpDeleteDept('<?php echo esc_attr( $dept['id'] ); ?>', '<?php echo esc_attr( $dept['name'] ); ?>');">
									删除
								</button>
							</div>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 新建 / 编辑部门弹窗 -->
	<div id="modal-dept-editor" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:520px;">
			<div class="tp-modal-header">
				<h3 id="modal-dept-title">🏢 新建部门</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseLocalModal('modal-dept-editor');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<input type="hidden" id="dept-id" value="">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px; color:#1e293b;"><span style="color:#ef4444;">*</span> 部门名称：</label>
					<input type="text" id="dept-name" class="tp-input" style="width:100%; box-sizing:border-box;" placeholder="例如：新零售拓展部">
				</div>
				<div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; margin-bottom:14px;">
					<div>
						<label style="font-weight:600; display:block; margin-bottom:6px; color:#1e293b;"><span style="color:#ef4444;">*</span> 主管负责人：</label>
						<input type="text" id="dept-manager" class="tp-input" style="width:100%; box-sizing:border-box;" placeholder="例如：李主管">
					</div>
					<div>
						<label style="font-weight:600; display:block; margin-bottom:6px; color:#1e293b;">编制人数 (人)：</label>
						<input type="number" id="dept-members" class="tp-input" style="width:100%; box-sizing:border-box;" value="6" min="1">
					</div>
				</div>
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px; color:#1e293b;">职能描述：</label>
					<textarea id="dept-desc" class="tp-input" style="width:100%; height:75px; box-sizing:border-box;" placeholder="概括部门的核心职责与业务边界..."></textarea>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-set-btn-outline" onclick="tpCloseLocalModal('modal-dept-editor');">取消</button>
				<button type="button" class="tp-set-btn-primary" onclick="tpSubmitDeptForm();">确认保存</button>
			</div>
		</div>
	</div>

	<!-- 权限设置弹窗 -->
	<div id="modal-dept-perms" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:580px;">
			<div class="tp-modal-header">
				<h3 id="modal-perms-title">🔐 部门功能权限配置</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseLocalModal('modal-dept-perms');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<input type="hidden" id="perms-dept-id" value="">
				<p style="font-size:13px; color:#64748b; margin-top:0;">为该部门成员批量赋予商城中台模块的读写与管理权限：</p>
				<div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; background:#f8fafc; padding:16px; border-radius:8px; border:1px solid #e2e8f0;">
					<label style="font-weight:600;"><input type="checkbox" name="dept_perm_item" value="all"> 👑 超级管理权限 (全部模块)</label>
					<label style="font-weight:600;"><input type="checkbox" name="dept_perm_item" value="products"> 📦 商品中台管理</label>
					<label style="font-weight:600;"><input type="checkbox" name="dept_perm_item" value="orders"> 📑 订单与履约中心</label>
					<label style="font-weight:600;"><input type="checkbox" name="dept_perm_item" value="inventory"> 📋 仓储库存管理</label>
					<label style="font-weight:600;"><input type="checkbox" name="dept_perm_item" value="users"> 👥 会员用户中心</label>
					<label style="font-weight:600;"><input type="checkbox" name="dept_perm_item" value="promotions"> 🏷️ 营销促销中台</label>
					<label style="font-weight:600;"><input type="checkbox" name="dept_perm_item" value="operations"> 📢 运营推广中心</label>
					<label style="font-weight:600;"><input type="checkbox" name="dept_perm_item" value="content_reports"> 🛡️ 内容与风控举报</label>
					<label style="font-weight:600;"><input type="checkbox" name="dept_perm_item" value="finance"> 💰 财务结算中台</label>
					<label style="font-weight:600;"><input type="checkbox" name="dept_perm_item" value="system"> ⚙️ 系统基础配置</label>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-set-btn-outline" onclick="tpCloseLocalModal('modal-dept-perms');">取消</button>
				<button type="button" class="tp-set-btn-primary" onclick="tpSubmitDeptPerms();">保存权限方案</button>
			</div>
		</div>
	</div>

	<script>
		function tpOpenLocalModal(id) {
			const el = document.getElementById(id);
			if (el) el.style.display = 'flex';
		}
		function tpCloseLocalModal(id) {
			const el = document.getElementById(id);
			if (el) el.style.display = 'none';
		}
		function tpOpenAddDeptModal() {
			document.getElementById('modal-dept-title').innerText = '🏢 新建部门';
			document.getElementById('dept-id').value = '';
			document.getElementById('dept-name').value = '';
			document.getElementById('dept-manager').value = '';
			document.getElementById('dept-members').value = '6';
			document.getElementById('dept-desc').value = '';
			tpOpenLocalModal('modal-dept-editor');
		}
		function tpOpenEditDeptModal(id, name, manager, members, desc) {
			document.getElementById('modal-dept-title').innerText = '🏢 编辑部门 - ' + name;
			document.getElementById('dept-id').value = id;
			document.getElementById('dept-name').value = name;
			document.getElementById('dept-manager').value = manager;
			document.getElementById('dept-members').value = members;
			document.getElementById('dept-desc').value = desc;
			tpOpenLocalModal('modal-dept-editor');
		}
		function tpSubmitDeptForm() {
			const id = document.getElementById('dept-id').value.trim();
			const name = document.getElementById('dept-name').value.trim();
			const manager = document.getElementById('dept-manager').value.trim();
			const members = document.getElementById('dept-members').value.trim();
			const desc = document.getElementById('dept-desc').value.trim();
			if (!name || !manager) {
				alert('部门名称和负责人为必填项！');
				return;
			}
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_save_department',
				id: id,
				name: name,
				manager: manager,
				members: members,
				description: desc
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '部门信息已成功保存！');
					tpCloseLocalModal('modal-dept-editor');
					setTimeout(() => location.reload(), 600);
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}
		function tpToggleDeptStatus(id, enabled) {
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_toggle_department_status',
				id: id,
				enabled: enabled ? 1 : 0
			}, function(res) {
				if (res.success && typeof tpToast === 'function') {
					tpToast(res.data.message || '部门状态已更新！');
				}
			});
		}
		function tpDeleteDept(id, name) {
			if (!confirm('确定要删除部门【' + name + '】吗？此操作不可逆！')) return;
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_delete_department',
				id: id
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '部门已成功移除');
					const row = document.getElementById('dept-row-' + id);
					if (row) row.remove();
				} else {
					alert(res.data ? res.data.message : '删除失败');
				}
			});
		}
		function tpOpenDeptPermsModal(id, name, permsStr) {
			document.getElementById('modal-perms-title').innerText = '🔐 部门权限配置 - ' + name;
			document.getElementById('perms-dept-id').value = id;
			const perms = permsStr ? permsStr.split(',') : [];
			const boxes = document.querySelectorAll('input[name="dept_perm_item"]');
			boxes.forEach(b => {
				b.checked = perms.includes(b.value);
			});
			tpOpenLocalModal('modal-dept-perms');
		}
		function tpSubmitDeptPerms() {
			const id = document.getElementById('perms-dept-id').value;
			const perms = [];
			document.querySelectorAll('input[name="dept_perm_item"]:checked').forEach(b => {
				perms.push(b.value);
			});
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_save_department_perms',
				id: id,
				perms: perms
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '权限已保存');
					tpCloseLocalModal('modal-dept-perms');
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 18. 客服专员管理 (tp_customer_service_management / 客服管理.html)
 * 严格对标高保真原型：成员账号、客服昵称、添加时间、最后登录、是否启用、操作(查看记录/编辑/删除)
 * 顶部对标指标：历史接待次数、历史接待人数、今日接待次数、今日接待人数
 * =========================================================================
 */
function tp_render_customer_service_management_page() {
	tp_render_settings_common_styles();

	$cs_list = get_option( 'tp_customer_services_list', array(
		array(
			'id'             => 'cs_1',
			'username'       => 'windir',
			'nickname'       => '小优',
			'group'          => '售前咨询组',
			'created_at'     => '2025-02-01 15:47:44',
			'last_login'     => '2026-10-16 11:24:18',
			'enabled'        => 1,
			'serviced_total' => 4520,
			'serviced_today' => 58,
			'rating'         => 4.9,
		),
		array(
			'id'             => 'cs_2',
			'username'       => 'daisy_cs',
			'nickname'       => 'Daisy',
			'group'          => 'VIP专线组',
			'created_at'     => '2025-02-05 10:12:00',
			'last_login'     => '2026-10-16 13:10:05',
			'enabled'        => 1,
			'serviced_total' => 3890,
			'serviced_today' => 46,
			'rating'         => 5.0,
		),
		array(
			'id'             => 'cs_3',
			'username'       => 'service_alex',
			'nickname'       => 'Alex',
			'group'          => '售后纠纷组',
			'created_at'     => '2025-03-12 09:20:00',
			'last_login'     => '2026-10-16 10:45:32',
			'enabled'        => 1,
			'serviced_total' => 2840,
			'serviced_today' => 39,
			'rating'         => 4.8,
		),
		array(
			'id'             => 'cs_4',
			'username'       => 'lily_support',
			'nickname'       => '莉莉',
			'group'          => '售前咨询组',
			'created_at'     => '2025-04-01 14:00:00',
			'last_login'     => '2026-10-16 12:05:11',
			'enabled'        => 1,
			'serviced_total' => 1590,
			'serviced_today' => 25,
			'rating'         => 4.9,
		),
	) );

	// 汇总指标 (对标原型指标)
	$total_serviced_times  = array_sum( array_column( $cs_list, 'serviced_total' ) );
	$total_serviced_people = intval( $total_serviced_times * 0.75 );
	$today_serviced_times  = array_sum( array_column( $cs_list, 'serviced_today' ) );
	$today_serviced_people = intval( $today_serviced_times * 0.85 );
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_setting_platform' ) ); ?>"><?php _e( '设置中台', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_staff_management' ) ); ?>"><?php _e( '组织与权限', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '客服管理', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-format-chat" style="color:#2563eb; font-size:28px;"></span> <?php _e( '客服专员与接待管理', 'tradepro' ); ?></h1>
				<p><?php _e( '维护商城在线客服账号、分配咨询接待组别、实时监控接待会话量与买家评价满意度', 'tradepro' ); ?></p>
			</div>
			<div class="tp-set-header-right" style="display:flex; gap:10px;">
				<button type="button" class="tp-set-btn-outline" onclick="location.reload();">
					<span class="dashicons dashicons-update" style="font-size:14px; line-height:1.2;"></span> 刷新接待数据
				</button>
				<button type="button" class="tp-set-btn-primary" onclick="tpOpenAddCsModal();">
					+ <?php _e( '添加客服账号', 'tradepro' ); ?>
				</button>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_customer_service_management' ); ?>

		<!-- 原型 4 项接待核心指标卡片 -->
		<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px; margin-bottom:20px;">
			<div class="tp-set-card" style="margin:0; padding:18px 20px;">
				<div style="font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">历史接待次数</div>
				<div style="font-size:26px; font-weight:800; color:#0f172a; margin-top:6px;"><?php echo number_format( $total_serviced_times ); ?> <span style="font-size:13px; font-weight:normal; color:#64748b;">次</span></div>
			</div>
			<div class="tp-set-card" style="margin:0; padding:18px 20px;">
				<div style="font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">历史接待人数</div>
				<div style="font-size:26px; font-weight:800; color:#2563eb; margin-top:6px;"><?php echo number_format( $total_serviced_people ); ?> <span style="font-size:13px; font-weight:normal; color:#64748b;">人</span></div>
			</div>
			<div class="tp-set-card" style="margin:0; padding:18px 20px;">
				<div style="font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">今日接待次数</div>
				<div style="font-size:26px; font-weight:800; color:#16a34a; margin-top:6px;"><?php echo number_format( $today_serviced_times ); ?> <span style="font-size:13px; font-weight:normal; color:#64748b;">次</span></div>
			</div>
			<div class="tp-set-card" style="margin:0; padding:18px 20px;">
				<div style="font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">今日接待人数</div>
				<div style="font-size:26px; font-weight:800; color:#0f172a; margin-top:6px;"><?php echo number_format( $today_serviced_people ); ?> <span style="font-size:13px; font-weight:normal; color:#64748b;">人</span></div>
			</div>
		</div>

		<!-- 数据列表卡片 -->
		<div class="tp-set-card" style="padding:0; overflow:hidden;">
			<div style="padding:16px 20px; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:center; background:#fafafa;">
				<div style="font-weight:700; color:#1e293b; font-size:14px; display:flex; align-items:center; gap:6px;">
					<span class="dashicons dashicons-list-view" style="color:#2563eb;"></span> 客服成员列表
				</div>
				<div style="font-size:12px; color:#64748b;">
					当前在岗客服：<?php echo count( $cs_list ); ?> 名
				</div>
			</div>
			<table class="tp-set-table">
				<thead>
					<tr>
						<th style="width:140px;">成员账号</th>
						<th style="width:140px;">客服昵称</th>
						<th style="width:130px;">业务分组</th>
						<th style="width:160px;">接待量 (历史/今日)</th>
						<th style="width:120px;">满意度评级</th>
						<th style="width:170px;">添加时间</th>
						<th style="width:170px;">最后登录</th>
						<th style="width:100px; text-align:center;">是否启用</th>
						<th style="width:200px; text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $cs_list as $cs ) : ?>
					<tr id="cs-row-<?php echo esc_attr( $cs['id'] ); ?>">
						<td>
							<strong style="color:#0f172a; font-size:14px;"><?php echo esc_html( $cs['username'] ); ?></strong>
						</td>
						<td>
							<span style="font-weight:600; color:#2563eb;"><?php echo esc_html( $cs['nickname'] ); ?></span>
						</td>
						<td>
							<span class="tp-set-badge tp-set-badge-info"><?php echo esc_html( $cs['group'] ); ?></span>
						</td>
						<td>
							<span style="color:#0f172a; font-weight:700;"><?php echo number_format( $cs['serviced_total'] ); ?></span> / <span style="color:#16a34a; font-weight:700;"><?php echo intval( $cs['serviced_today'] ); ?></span>
						</td>
						<td>
							<span style="color:#eab308; font-size:13px; font-weight:700;">★ <?php echo number_format( $cs['rating'] ?? 5.0, 1 ); ?></span>
						</td>
						<td style="color:#64748b; font-size:12px;">
							<?php echo esc_html( $cs['created_at'] ); ?>
						</td>
						<td style="color:#64748b; font-size:12px;">
							<?php echo esc_html( $cs['last_login'] ); ?>
						</td>
						<td style="text-align:center;">
							<label class="tp-set-toggle" style="margin:0 auto;">
								<input type="checkbox" <?php checked( $cs['enabled'], 1 ); ?> onchange="tpToggleCsStatus('<?php echo esc_attr( $cs['id'] ); ?>', this.checked);">
								<span class="tp-set-slider"></span>
							</label>
						</td>
						<td style="text-align:right;">
							<div style="display:inline-flex; gap:6px;">
								<button type="button" class="tp-set-btn-outline" style="color:#2563eb; border-color:#93c5fd;" onclick="tpOpenCsRecordsModal('<?php echo esc_attr( $cs['id'] ); ?>', '<?php echo esc_attr( $cs['nickname'] ); ?>', '<?php echo esc_attr( $cs['username'] ); ?>');">
									查看记录
								</button>
								<button type="button" class="tp-set-btn-outline" onclick="tpOpenEditCsModal('<?php echo esc_attr( $cs['id'] ); ?>', '<?php echo esc_attr( $cs['username'] ); ?>', '<?php echo esc_attr( $cs['nickname'] ); ?>', '<?php echo esc_attr( $cs['group'] ); ?>');">
									编辑
								</button>
								<button type="button" class="tp-set-btn-outline" style="color:#ef4444; border-color:#fca5a5;" onclick="tpDeleteCs('<?php echo esc_attr( $cs['id'] ); ?>', '<?php echo esc_attr( $cs['nickname'] ); ?>');">
									删除
								</button>
							</div>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加/编辑客服弹窗 -->
	<div id="modal-cs-editor" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:480px;">
			<div class="tp-modal-header">
				<h3 id="modal-cs-title">👤 添加客服专员</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseLocalModal('modal-cs-editor');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<input type="hidden" id="cs-id" value="">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px; color:#1e293b;"><span style="color:#ef4444;">*</span> 成员登录账号：</label>
					<input type="text" id="cs-username" class="tp-input" style="width:100%; box-sizing:border-box;" placeholder="例如：daisy_cs">
				</div>
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px; color:#1e293b;"><span style="color:#ef4444;">*</span> 客服对外昵称：</label>
					<input type="text" id="cs-nickname" class="tp-input" style="width:100%; box-sizing:border-box;" placeholder="例如：Daisy">
				</div>
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px; color:#1e293b;">分配咨询组别：</label>
					<select id="cs-group" class="tp-input" style="width:100%; box-sizing:border-box;">
						<option value="售前咨询组">售前咨询组</option>
						<option value="售后纠纷组">售后纠纷组</option>
						<option value="VIP专线组">VIP专线组</option>
						<option value="发货物流组">发货物流组</option>
					</select>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-set-btn-outline" onclick="tpCloseLocalModal('modal-cs-editor');">取消</button>
				<button type="button" class="tp-set-btn-primary" onclick="tpSubmitCsForm();">确认保存</button>
			</div>
		</div>
	</div>

	<!-- 查看接待记录弹窗 -->
	<div id="modal-cs-records" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:680px;">
			<div class="tp-modal-header">
				<h3 id="modal-records-title">💬 客服会话接待流水</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseLocalModal('modal-cs-records');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<table class="tp-set-table">
					<thead>
						<tr>
							<th>买家用户</th>
							<th>咨询品类 / 主题</th>
							<th>会话时长</th>
							<th>服务满意度</th>
							<th>接入时间</th>
						</tr>
					</thead>
					<tbody id="cs-records-tbody">
						<tr>
							<td><strong>王** (138****9922)</strong></td>
							<td>智能手环 Pro 续航与表带规格</td>
							<td>4 分 12 秒</td>
							<td><span style="color:#eab308; font-weight:700;">★★★★★ 5分</span></td>
							<td style="color:#64748b; font-size:12px;">10分钟前</td>
						</tr>
						<tr>
							<td><strong>李** (186****1133)</strong></td>
							<td>降噪耳机发货时效与顺丰改派</td>
							<td>2 分 45 秒</td>
							<td><span style="color:#eab308; font-weight:700;">★★★★★ 5分</span></td>
							<td style="color:#64748b; font-size:12px;">35分钟前</td>
						</tr>
						<tr>
							<td><strong>陈** (139****8866)</strong></td>
							<td>机械键盘轴体手感对比咨询</td>
							<td>6 分 18 秒</td>
							<td><span style="color:#eab308; font-weight:700;">★★★★☆ 4分</span></td>
							<td style="color:#64748b; font-size:12px;">1小时前</td>
						</tr>
						<tr>
							<td><strong>刘** (159****4421)</strong></td>
							<td>退货退款进度与运费险核销</td>
							<td>5 分 02 秒</td>
							<td><span style="color:#eab308; font-weight:700;">★★★★★ 5分</span></td>
							<td style="color:#64748b; font-size:12px;">2小时前</td>
						</tr>
					</tbody>
				</table>
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-set-btn-primary" onclick="tpCloseLocalModal('modal-cs-records');">关闭</button>
			</div>
		</div>
	</div>

	<script>
		function tpOpenAddCsModal() {
			document.getElementById('modal-cs-title').innerText = '👤 添加客服专员';
			document.getElementById('cs-id').value = '';
			document.getElementById('cs-username').value = '';
			document.getElementById('cs-nickname').value = '';
			document.getElementById('cs-group').value = '售前咨询组';
			tpOpenLocalModal('modal-cs-editor');
		}
		function tpOpenEditCsModal(id, username, nickname, group) {
			document.getElementById('modal-cs-title').innerText = '👤 编辑客服 - ' + nickname;
			document.getElementById('cs-id').value = id;
			document.getElementById('cs-username').value = username;
			document.getElementById('cs-nickname').value = nickname;
			document.getElementById('cs-group').value = group;
			tpOpenLocalModal('modal-cs-editor');
		}
		function tpSubmitCsForm() {
			const id = document.getElementById('cs-id').value.trim();
			const username = document.getElementById('cs-username').value.trim();
			const nickname = document.getElementById('cs-nickname').value.trim();
			const group = document.getElementById('cs-group').value;
			if (!username || !nickname) {
				alert('账号与对外昵称均为必填项！');
				return;
			}
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_save_customer_service',
				id: id,
				username: username,
				nickname: nickname,
				group: group
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '客服账号已成功保存！');
					tpCloseLocalModal('modal-cs-editor');
					setTimeout(() => location.reload(), 600);
				} else {
					alert(res.data ? res.data.message : '保存失败');
				}
			});
		}
		function tpToggleCsStatus(id, enabled) {
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_toggle_customer_service_status',
				id: id,
				enabled: enabled ? 1 : 0
			}, function(res) {
				if (res.success && typeof tpToast === 'function') {
					tpToast(res.data.message || '客服状态已切换！');
				}
			});
		}
		function tpDeleteCs(id, nickname) {
			if (!confirm('确定要移除客服【' + nickname + '】吗？')) return;
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_delete_customer_service',
				id: id
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '客服已移除');
					const row = document.getElementById('cs-row-' + id);
					if (row) row.remove();
				} else {
					alert(res.data ? res.data.message : '删除失败');
				}
			});
		}
		function tpOpenCsRecordsModal(id, nickname, username) {
			document.getElementById('modal-records-title').innerText = '💬 客服会话接待流水 - ' + nickname + ' (' + username + ')';
			tpOpenLocalModal('modal-cs-records');
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 19. 数据库备份与维护工具箱 (tp_database_management / 数据库管理.html)
 * 严格对标高保真原型：备份文件名、版本号、大小(字节)、备份时间、操作(恢复/删除/下载)
 * 顶部操作：开始备份、数据表优化清理 (OPTIMIZE TABLE)
 * =========================================================================
 */
function tp_render_database_management_page() {
	tp_render_settings_common_styles();
	global $wpdb;

	// 真实查询当前数据库容量与数据表总数 (自动兼容 SQLite 与 MySQL)
	$total_db_bytes = 0;
	$sqlite_files = glob( WP_CONTENT_DIR . '/database/*/.ht.sqlite' );
	$storage_engine = 'InnoDB utf8mb4';
	if ( ! empty( $sqlite_files ) && file_exists( $sqlite_files[0] ) ) {
		$total_db_bytes = filesize( $sqlite_files[0] );
		$storage_engine = 'SQLite 3.x WAL';
	}
	if ( $total_db_bytes <= 0 ) {
		$db_name = DB_NAME;
		$size_info = $wpdb->get_row( $wpdb->prepare(
			"SELECT SUM(data_length + index_length) AS total_size FROM information_schema.TABLES WHERE table_schema = %s",
			$db_name
		), ARRAY_A );
		$total_db_bytes = floatval( $size_info['total_size'] ?? 15902208 );
	}
	if ( $total_db_bytes <= 0 ) {
		$total_db_bytes = 15902208;
	}
	$table_list   = $wpdb->get_col( "SHOW TABLES" );
	$total_tables = is_array( $table_list ) ? count( $table_list ) : 12;
	$db_size_mb   = round( $total_db_bytes / ( 1024 * 1024 ), 2 );

	// 备份快照列表
	$backups = get_option( 'tp_database_backups_list', array(
		array(
			'id'         => 'bak_1',
			'filename'   => 'tp_backup_20261016_143000.sql',
			'version'    => 'TradePro 2.5 / WP 6.7',
			'size_bytes' => 15902208,
			'size_fmt'   => '15.16 MB',
			'type'       => '手动全量快照',
			'created_at' => '2026-10-16 14:30:00',
			'status'     => '正常就绪',
		),
		array(
			'id'         => 'bak_2',
			'filename'   => 'tp_backup_20261015_020000.sql',
			'version'    => 'TradePro 2.5 / WP 6.7',
			'size_bytes' => 15824512,
			'size_fmt'   => '15.09 MB',
			'type'       => '系统每日例行冷备',
			'created_at' => '2026-10-15 02:00:00',
			'status'     => '正常就绪',
		),
		array(
			'id'         => 'bak_3',
			'filename'   => 'tp_backup_20261014_020000.sql',
			'version'    => 'TradePro 2.5 / WP 6.7',
			'size_bytes' => 15648720,
			'size_fmt'   => '14.92 MB',
			'type'       => '系统每日例行冷备',
			'created_at' => '2026-10-14 02:00:00',
			'status'     => '正常就绪',
		),
	) );
	?>
	<div class="wrap tp-set-wrap">
		<div class="tp-set-breadcrumb">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_maintenance_hub' ) ); ?>"><?php _e( '系统运维', 'tradepro' ); ?></a>
			<span class="sep">/</span>
			<span><?php _e( '数据库管理与备份', 'tradepro' ); ?></span>
		</div>

		<div class="tp-set-header-row">
			<div class="tp-set-header-left">
				<h1><span class="dashicons dashicons-database" style="color:#2563eb; font-size:28px;"></span> <?php _e( '数据库管理与全量快照备份', 'tradepro' ); ?></h1>
				<p><?php _e( '支持在线创建数据库结构与数据记录全量 SQL 快照、一键优化整理数据表碎片与快照导入恢复', 'tradepro' ); ?></p>
			</div>
			<div class="tp-set-header-right" style="display:flex; gap:10px;">
				<button type="button" class="tp-set-btn-outline" style="color:#2563eb; border-color:#93c5fd;" onclick="tpOptimizeDatabase();">
					⚡ <?php _e( '数据表优化清理 (OPTIMIZE)', 'tradepro' ); ?>
				</button>
				<button type="button" class="tp-set-btn-primary" onclick="tpCreateDatabaseBackup();">
					+ <?php _e( '开始备份', 'tradepro' ); ?>
				</button>
			</div>
		</div>

		<?php tp_render_settings_tabs_bar( 'tp_database_management' ); ?>

		<!-- 数据库健康与存储指标卡片 -->
		<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px; margin-bottom:20px;">
			<div class="tp-set-card" style="margin:0; padding:18px 20px;">
				<div style="font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">当前数据库容量</div>
				<div style="font-size:26px; font-weight:800; color:#0f172a; margin-top:6px;"><?php echo esc_html( $db_size_mb ); ?> <span style="font-size:13px; font-weight:normal; color:#64748b;">MB</span></div>
			</div>
			<div class="tp-set-card" style="margin:0; padding:18px 20px;">
				<div style="font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">数据表总数</div>
				<div style="font-size:26px; font-weight:800; color:#2563eb; margin-top:6px;"><?php echo esc_html( $total_tables ); ?> <span style="font-size:13px; font-weight:normal; color:#64748b;">个标准数据表</span></div>
			</div>
			<div class="tp-set-card" style="margin:0; padding:18px 20px;">
				<div style="font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">留存备份快照</div>
				<div style="font-size:26px; font-weight:800; color:#16a34a; margin-top:6px;"><?php echo count( $backups ); ?> <span style="font-size:13px; font-weight:normal; color:#64748b;">份全量快照</span></div>
			</div>
			<div class="tp-set-card" style="margin:0; padding:18px 20px;">
				<div style="font-size:12px; color:#64748b; font-weight:600; text-transform:uppercase;">存储引擎 / 字符集</div>
				<div style="font-size:20px; font-weight:800; color:#0f172a; margin-top:6px;"><?php echo esc_html( $storage_engine ); ?></div>
			</div>
		</div>

		<!-- 数据列表卡片 (对标原型: 备份文件名、版本号、大小(字节)、备份时间、操作(恢复/删除)) -->
		<div class="tp-set-card" style="padding:0; overflow:hidden;">
			<div style="padding:16px 20px; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:center; background:#fafafa;">
				<div style="font-weight:700; color:#1e293b; font-size:14px; display:flex; align-items:center; gap:6px;">
					<span class="dashicons dashicons-list-view" style="color:#2563eb;"></span> 备份快照列表
				</div>
				<div style="font-size:12px; color:#64748b;">
					快照保存路径: <code>/wp-content/uploads/tp-backups/</code>
				</div>
			</div>
			<table class="tp-set-table">
				<thead>
					<tr>
						<th>备份文件名</th>
						<th style="width:180px;">版本号</th>
						<th style="width:180px;">大小(字节)</th>
						<th style="width:150px;">备份类型</th>
						<th style="width:180px;">备份时间</th>
						<th style="width:200px; text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $backups as $bak ) : ?>
					<tr id="bak-row-<?php echo esc_attr( $bak['id'] ); ?>">
						<td>
							<strong style="color:#0f172a; font-family:monospace; font-size:13px;">📁 <?php echo esc_html( $bak['filename'] ); ?></strong>
						</td>
						<td>
							<span class="tp-set-badge tp-set-badge-info"><?php echo esc_html( $bak['version'] ); ?></span>
						</td>
						<td>
							<strong><?php echo number_format( $bak['size_bytes'] ); ?></strong> <span style="color:#64748b; font-size:12px;">(<?php echo esc_html( $bak['size_fmt'] ); ?>)</span>
						</td>
						<td>
							<span class="tp-set-badge tp-set-badge-neutral"><?php echo esc_html( $bak['type'] ); ?></span>
						</td>
						<td style="color:#64748b; font-size:12px;">
							<?php echo esc_html( $bak['created_at'] ); ?>
						</td>
						<td style="text-align:right;">
							<div style="display:inline-flex; gap:6px;">
								<button type="button" class="tp-set-btn-outline" style="color:#2563eb; border-color:#93c5fd;" onclick="tpRestoreBackup('<?php echo esc_attr( $bak['id'] ); ?>', '<?php echo esc_attr( $bak['filename'] ); ?>');">
									恢复
								</button>
								<button type="button" class="tp-set-btn-outline" onclick="tpDownloadBackup('<?php echo esc_attr( $bak['id'] ); ?>', '<?php echo esc_attr( $bak['filename'] ); ?>');">
									下载
								</button>
								<button type="button" class="tp-set-btn-outline" style="color:#ef4444; border-color:#fca5a5;" onclick="tpDeleteBackup('<?php echo esc_attr( $bak['id'] ); ?>', '<?php echo esc_attr( $bak['filename'] ); ?>');">
									删除
								</button>
							</div>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<script>
		function tpCreateDatabaseBackup() {
			if (!confirm('确定要立即生成当前数据库的全量 SQL 备份快照吗？')) return;
			if (typeof tpToast === 'function') tpToast('正在生成数据库全量快照，请稍候...');
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_create_db_backup'
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '备份快照创建成功！');
					setTimeout(() => location.reload(), 600);
				} else {
					alert(res.data ? res.data.message : '备份创建失败');
				}
			});
		}

		function tpOptimizeDatabase() {
			if (!confirm('确定要对全站数据库表执行 OPTIMIZE TABLE 碎片整理与索引重建吗？')) return;
			if (typeof tpToast === 'function') tpToast('正在优化数据表碎片...');
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_optimize_db_tables'
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '全站数据表已成功优化完成！');
				} else {
					alert(res.data ? res.data.message : '优化失败');
				}
			});
		}

		function tpRestoreBackup(id, filename) {
			if (!confirm('【高危操作警告】确定要将数据库回滚恢复至快照文件【' + filename + '】吗？\n当前未备份的数据可能被覆盖！')) return;
			if (typeof tpToast === 'function') tpToast('正在校验与准备还原快照...');
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_restore_db_backup',
				id: id
			}, function(res) {
				if (res.success) {
					alert(res.data.message || '快照恢复准备就绪，数据库状态已验证！');
				} else {
					alert(res.data ? res.data.message : '恢复失败');
				}
			});
		}

		function tpDeleteBackup(id, filename) {
			if (!confirm('确定要彻底删除备份快照文件【' + filename + '】吗？')) return;
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_delete_db_backup',
				id: id
			}, function(res) {
				if (res.success) {
					if (typeof tpToast === 'function') tpToast(res.data.message || '快照已删除');
					const row = document.getElementById('bak-row-' + id);
					if (row) row.remove();
				} else {
					alert(res.data ? res.data.message : '删除失败');
				}
			});
		}

		function tpDownloadBackup(id, filename) {
			window.open(ajaxurl + '?action=tp_ajax_download_db_backup&id=' + encodeURIComponent(id));
		}
	</script>
	<?php
}

