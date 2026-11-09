<?php
/**
 * TradePro 现代专业电商商品发布与管理中枢 (Standard E-Commerce Multi-Step Wizard)
 * 严格秉持 TradePro 原生品牌视觉规范 (Royal Brand Blue: #2563eb / #1d4ed8 / #eff6ff)
 * 
 * 步骤一：选择商品分类 (Step 1: Category Selection Gateway)
 * 步骤二：填写商品基本信息与价格库存 (Step 2: Basic Info, Pricing & Inventory)
 * 步骤三：填写商品规格矩阵、工坊参数、5位实拍相册与下半部详情 (Step 3: Specs, SKU Matrix, Artisan Params, 5-Slot Gallery & Dual-Mode Details)
 * 
 * 下半部详情双模式体系：
 * 方式一：智能自适应图文模式 (Classic TinyMCE)
 * 方式二：高奢模块化定制模式 (Modular: 3-Grid Highlights / Hero Story / Full Banner)
 * 
 * 彻底消除冗余无用的“摘要”与右侧栏“特色图片”重复框，实现 100% 紧凑一体化发品工作流
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 挂载管理端必要资源 (WP Media + jQuery UI Sortable)
 */
function tp_product_master_admin_assets( $hook ) {
	global $post_type;
	if ( ( 'post.php' === $hook || 'post-new.php' === $hook ) && 'products' === $post_type ) {
		wp_enqueue_media();
		wp_enqueue_script( 'jquery-ui-sortable' );
	}
}
add_action( 'admin_enqueue_scripts', 'tp_product_master_admin_assets' );

/**
 * 清理右侧边栏杂乱的博客式 Metabox
 * 1. 移除侧边栏复选框分类 pcategorydiv
 * 2. 移除文章属性 pageparentdiv
 * 3. 移除多余的封面主图 postimagediv (主图统一由第 3 步 5 位相册的首个主图展位管理，避免重复混淆)
 * 4. 移除博客专用的无用“摘要” postexcerpt (商品已有副标题与商品介绍)
 */
function tp_customize_product_admin_metaboxes() {
	remove_meta_box( 'pcategorydiv', 'products', 'side' );
	remove_meta_box( 'pageparentdiv', 'products', 'side' );
	remove_meta_box( 'postimagediv', 'products', 'side' );
	remove_meta_box( 'postexcerpt', 'products', 'normal' );
}
add_action( 'add_meta_boxes', 'tp_customize_product_admin_metaboxes', 99 );
add_action( 'admin_menu', 'tp_customize_product_admin_metaboxes' );

/**
// 销售状态与发布按钮已全部统一移至最底部现代化吸底操作栏 (Sticky Bottom Action Bar)

/**
 * 确保商品销售状态保存精准匹配设定
 */
function tp_enforce_product_post_status( $data, $postarr ) {
	if ( isset( $postarr['post_type'] ) && 'products' === $postarr['post_type'] ) {
		if ( isset( $_POST['tp_custom_post_status'] ) && in_array( $_POST['tp_custom_post_status'], array( 'publish', 'draft' ), true ) ) {
			$data['post_status'] = sanitize_key( $_POST['tp_custom_post_status'] );
		}
	}
	return $data;
}
add_filter( 'wp_insert_post_data', 'tp_enforce_product_post_status', 10, 2 );

/**
 * 顶部全局面包屑与商品销售状态横幅
 */
function tp_render_product_admin_header( $post = null ) {
	if ( empty( $post ) || ! is_object( $post ) ) {
		global $post;
	}
	if ( empty( $post ) || ! is_object( $post ) || 'products' !== $post->post_type ) {
		return;
	}

	$post_id      = $post->ID;
	$terms        = wp_get_post_terms( $post_id, 'pcategory' );
	$cat_id_param = isset( $_GET['cat_id'] ) ? intval( $_GET['cat_id'] ) : ( isset( $_GET['pcategory'] ) ? intval( $_GET['pcategory'] ) : 0 );
	if ( $cat_id_param > 0 ) {
		$param_term  = get_term( $cat_id_param, 'pcategory' );
		$current_cat = ( $param_term && ! is_wp_error( $param_term ) ) ? $param_term->name : '';
	} elseif ( $terms && ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		$current_cat = $terms[0]->name;
	} else {
		$current_cat = '';
	}
	$is_published = ( 'publish' === $post->post_status );
	$preview_url  = get_permalink( $post_id );
	?>
	<div class="tp-admin-hero-header">
		<!-- 1. 电商标准面包屑导航 -->
		<div class="tp-admin-breadcrumbs">
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=products' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-cart" style="font-size:15px; line-height:22px; margin-right:3px;"></span>商品管理
			</a>
			<span class="tp-bc-slash">›</span>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=products' ) ); ?>" class="tp-bc-item">全部商品</a>
			<span class="tp-bc-slash">›</span>
			<?php if ( ! empty( $current_cat ) ) : ?>
				<span class="tp-bc-cat" id="js-tp-bc-cat" title="点击可切换至第一步更换所属类目" onclick="tpGoToStep(1);" style="cursor:pointer;">
					<?php echo esc_html( $current_cat ); ?>
					<span style="font-size:11px; text-decoration:underline; margin-left:4px; opacity:0.8;">[更换]</span>
				</span>
			<?php else : ?>
				<span class="tp-bc-cat is-empty" id="js-tp-bc-cat" title="第一步：请先选择类目" onclick="tpGoToStep(1);" style="cursor:pointer; color:#ef4444; background:#fef2f2; border:1px dashed #fca5a5; font-weight:700;">
					⚠️ 第一步：请先选择类目 (点击选择)
				</span>
			<?php endif; ?>
			<span class="tp-bc-slash">›</span>
			<span class="tp-bc-title" id="js-tp-bc-title"><?php echo $post->post_title ? esc_html( $post->post_title ) : '新增商品'; ?></span>
		</div>

		<!-- 2. 商品状态徽章 (操作按钮统一整合至页面最下方吸底操作栏) -->
		<div class="tp-admin-top-actions">
			<div class="tp-status-badge <?php echo $is_published ? 'is-publish' : 'is-draft'; ?>" id="js-tp-header-status-badge">
				<span class="tp-status-dot"></span>
				<span class="tp-status-label"><?php echo $is_published ? '在售中 (Active)' : '仓库中 · 待上架 (Draft)'; ?></span>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'edit_form_top', 'tp_render_product_admin_header' );

/**
 * 主渲染器：电商标准 3-Step 发品向导 (edit_form_after_title)
 */
function tp_render_product_master_console( $post = null ) {
	if ( empty( $post ) || ! is_object( $post ) ) {
		global $post;
	}
	if ( empty( $post ) || ! is_object( $post ) || 'products' !== $post->post_type ) {
		return;
	}

	wp_nonce_field( 'tp_product_master_save', 'tp_product_master_nonce' );

	$post_id = $post->ID;

	// 分类数据读取
	$categories      = get_terms( array( 'taxonomy' => 'pcategory', 'hide_empty' => false ) );
	$current_terms   = wp_get_post_terms( $post_id, 'pcategory', array( 'fields' => 'ids' ) );
	$selected_cat_id = ( ! empty( $current_terms ) && ! is_wp_error( $current_terms ) ) ? $current_terms[0] : 0;
	if ( 0 === $selected_cat_id ) {
		if ( isset( $_GET['cat_id'] ) && intval( $_GET['cat_id'] ) > 0 ) {
			$selected_cat_id = intval( $_GET['cat_id'] );
		} elseif ( isset( $_GET['pcategory'] ) && intval( $_GET['pcategory'] ) > 0 ) {
			$selected_cat_id = intval( $_GET['pcategory'] );
		}
	}
	$has_category = ( $selected_cat_id > 0 );

	// 5 大核心品类元数据映射
	$cat_meta_map = array(
		'home-textiles' => array(
			'icon'     => '🛏️',
			'sub'      => 'Bedding & Linens',
			'desc'     => '原生纯天然亚麻、高支水洗棉四件套、鹅绒被枕、纯色羊毛盖毯',
			'features' => '透气亲肤 · 百年工坊 · 治愈温润',
		),
		'ceramics-tableware' => array(
			'icon'     => '🏺',
			'sub'      => 'Ceramics & Tableware',
			'desc'     => '匠人手作粗陶、温润哑光釉餐具、侘寂花器瓶件、手作茶道器皿',
			'features' => '高温烧结 · 独一无二 · 质朴器型',
		),
		'minimalist-furniture' => array(
			'icon'     => '🛋️',
			'sub'      => 'Minimalist Furniture',
			'desc'     => '北美黑胡桃原木餐桌、中古经典实木单椅、极简茶几边几、储物柜',
			'features' => 'FAS级原木 · 榫卯工艺 · 原生木蜡油',
		),
		'lighting-decor' => array(
			'icon'     => '💡',
			'sub'      => 'Lighting & Artifacts',
			'desc'     => '包豪斯经典台灯、和纸漫射落地灯、黄铜中古吊灯、艺术雕塑摆件',
			'features' => '极简光影 · 柔和护眼 · 空间焦点',
		),
		'aroma-candles' => array(
			'icon'     => '🕯️',
			'sub'      => 'Fragrance & Candles',
			'desc'     => '植物大豆香氛蜡烛、天然植物精油扩香、手工草本线香、居家香氛喷雾',
			'features' => '天然精油 · 无烟大豆蜡 · 情绪香氛',
		),
	);

	$selected_cat_obj  = $has_category ? get_term( $selected_cat_id, 'pcategory' ) : null;
	$selected_cat_name = ( $selected_cat_obj && ! is_wp_error( $selected_cat_obj ) ) ? $selected_cat_obj->name : '';
	$selected_cat_slug = ( $selected_cat_obj && ! is_wp_error( $selected_cat_obj ) ) ? $selected_cat_obj->slug : '';
	$selected_cat_icon = ( $has_category && isset( $cat_meta_map[ $selected_cat_slug ] ) ) ? $cat_meta_map[ $selected_cat_slug ]['icon'] : '🏷️';

	// 字段值读取
	$product_title = $post->post_title;
	$subtitle      = get_post_meta( $post_id, '_tp_subtitle', true );
	$brand         = get_post_meta( $post_id, '_tp_brand', true ) ?: 'TradePro 甄选工坊';
	$intro         = get_post_meta( $post_id, '_tp_intro', true );
	$shipping_tpl  = get_post_meta( $post_id, '_tp_shipping_template', true ) ?: 'default_free';

	$sku           = get_post_meta( $post_id, '_tp_sku', true );
	$price         = get_post_meta( $post_id, '_tp_price', true );
	$regular       = get_post_meta( $post_id, '_tp_regular', true );
	$stock         = get_post_meta( $post_id, '_tp_stock', true ) !== '' ? get_post_meta( $post_id, '_tp_stock', true ) : '100';
	$stock_alert   = get_post_meta( $post_id, '_tp_stock_alert', true ) !== '' ? get_post_meta( $post_id, '_tp_stock_alert', true ) : '10';
	$unit          = get_post_meta( $post_id, '_tp_unit', true ) ?: '件';
	$weight        = get_post_meta( $post_id, '_tp_weight', true );
	$weight_unit   = get_post_meta( $post_id, '_tp_weight_unit', true ) ?: '克';

	$reward_points = get_post_meta( $post_id, '_tp_reward_points', true );
	$reward_growth = get_post_meta( $post_id, '_tp_reward_growth', true );
	$point_limit   = get_post_meta( $post_id, '_tp_point_limit', true );

	$preview_status= get_post_meta( $post_id, '_tp_preview_status', true );
	$is_on_sale    = ( 'publish' === $post->post_status );
	$is_new        = get_post_meta( $post_id, '_tp_is_new', true );
	$hot           = get_post_meta( $post_id, '_tp_hot', true );

	$srv_return    = get_post_meta( $post_id, '_tp_srv_return', true ) !== '' ? get_post_meta( $post_id, '_tp_srv_return', true ) : '1';
	$srv_refund    = get_post_meta( $post_id, '_tp_srv_refund', true ) !== '' ? get_post_meta( $post_id, '_tp_srv_refund', true ) : '1';
	$srv_shipping  = get_post_meta( $post_id, '_tp_srv_shipping', true ) !== '' ? get_post_meta( $post_id, '_tp_srv_shipping', true ) : '1';

	$seo_title     = get_post_meta( $post_id, '_tp_seo_title', true );
	$seo_desc      = get_post_meta( $post_id, '_tp_seo_desc', true );
	$seo_keywords  = get_post_meta( $post_id, '_tp_seo_keywords', true );
	$admin_note    = get_post_meta( $post_id, '_tp_admin_note', true );

	$promo_status  = get_post_meta( $post_id, '_tp_promo_status', true ) ?: '0';
	$promo_start   = get_post_meta( $post_id, '_tp_promo_start', true );
	$promo_end     = get_post_meta( $post_id, '_tp_promo_end', true );
	$promo_price   = get_post_meta( $post_id, '_tp_promo_price', true );

	$limit_status  = get_post_meta( $post_id, '_tp_limit_status', true ) ?: '0';
	$limit_start   = get_post_meta( $post_id, '_tp_limit_start', true );
	$limit_end     = get_post_meta( $post_id, '_tp_limit_end', true );
	$limit_count   = get_post_meta( $post_id, '_tp_limit_count', true );

	$member_price_status = get_post_meta( $post_id, '_tp_member_price_status', true ) ?: '1';
	$member_price_gold   = get_post_meta( $post_id, '_tp_member_price_gold', true );
	$member_price_plat   = get_post_meta( $post_id, '_tp_member_price_plat', true );
	$member_price_diam   = get_post_meta( $post_id, '_tp_member_price_diam', true );

	$tier_price_status   = get_post_meta( $post_id, '_tp_tier_price_status', true ) ?: '0';
	$tier_price_count    = get_post_meta( $post_id, '_tp_tier_price_count', true ) ?: '2';
	$tier_price_val      = get_post_meta( $post_id, '_tp_tier_price_val', true );

	$full_disc_status    = get_post_meta( $post_id, '_tp_full_disc_status', true ) ?: '0';
	$full_disc_min       = get_post_meta( $post_id, '_tp_full_disc_min', true ) ?: '100';
	$full_disc_sub       = get_post_meta( $post_id, '_tp_full_disc_sub', true ) ?: '10';

	// 步骤三数据
	$attr_type     = get_post_meta( $post_id, '_tp_attr_type', true ) ?: 'lifestyle';
	$sku_matrix    = get_post_meta( $post_id, '_tp_sku_matrix', true );
	if ( ! is_array( $sku_matrix ) ) $sku_matrix = array();

	$specs_json    = get_post_meta( $post_id, '_tp_specs_json', true );
	$saved_specs   = json_decode( $specs_json, true );
	if ( ! is_array( $saved_specs ) ) {
		$saved_specs = array(
			'sizes'  => array( '标准单件', '两件套 (优惠)' ),
			'colors' => array( '原生燕麦色', '自然亚麻白' ),
		);
	}

	// 真实工坊参数 (1:1 深度贯通 TradePro 前台 PDP 详情手风琴)
	$materials     = get_post_meta( $post_id, '_tp_materials', true );
	$origin        = get_post_meta( $post_id, '_tp_origin', true );
	$dimensions    = get_post_meta( $post_id, '_tp_dimensions', true );
	$includes      = get_post_meta( $post_id, '_tp_includes', true );
	$care          = get_post_meta( $post_id, '_tp_care', true );
	$shipping      = get_post_meta( $post_id, '_tp_shipping', true );

	// 5 位标准相册 (首位为主图)
	$gallery_urls  = get_post_meta( $post_id, '_tp_gallery_urls', true );
	if ( ! is_array( $gallery_urls ) ) $gallery_urls = array();
	$featured_id   = get_post_thumbnail_id( $post_id );
	if ( $featured_id && empty( $gallery_urls ) ) {
		$feat_url = wp_get_attachment_url( $featured_id );
		if ( $feat_url ) $gallery_urls[] = $feat_url;
	}

	// 下半部详情双模式体系：自适应 vs 模块化
	$detail_mode  = get_post_meta( $post_id, '_tp_detail_mode', true ) ?: 'classic';
	$modules_json = get_post_meta( $post_id, '_tp_detail_modules', true ) ?: '[]';
	$modules      = json_decode( $modules_json, true );
	if ( ! is_array( $modules ) ) $modules = array();

	// 初始步骤决定：如果有分类则直接进入第 2 步，无分类则停留在第 1 步
	$initial_step = $has_category ? 2 : 1;
	?>

	<style>
		/* 核心布局：TradePro 原生高奢深蓝体系 (#2563eb / #1d4ed8 / #eff6ff) */
		.tp-wizard-container {
			margin: 16px 0 24px;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
			color: #1e293b;
		}

		/* 顶部三步指示进度条 (Stepper) */
		.tp-wizard-stepper {
			display: flex;
			align-items: center;
			justify-content: center;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 20px 30px;
			margin-bottom: 20px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
		}
		.tp-step-item {
			display: flex;
			align-items: center;
			gap: 10px;
			cursor: pointer;
			user-select: none;
		}
		.tp-step-circle {
			width: 32px;
			height: 32px;
			border-radius: 50%;
			border: 2px solid #cbd5e1;
			background: #f8fafc;
			color: #64748b;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 13.5px;
			font-weight: 700;
			transition: all 0.2s ease;
		}
		.tp-step-title {
			font-size: 14px;
			font-weight: 600;
			color: #64748b;
			transition: all 0.2s ease;
		}
		.tp-step-item.active .tp-step-circle {
			border-color: #2563eb;
			background: #2563eb;
			color: #ffffff;
			box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
		}
		.tp-step-item.active .tp-step-title {
			color: #2563eb;
			font-weight: 700;
		}
		.tp-step-item.completed .tp-step-circle {
			border-color: #2563eb;
			background: #eff6ff;
			color: #2563eb;
		}
		.tp-step-item.completed .tp-step-title {
			color: #0f172a;
		}
		.tp-step-line {
			flex: 1;
			max-width: 140px;
			height: 2px;
			background: #e2e8f0;
			margin: 0 20px;
			transition: all 0.2s ease;
		}
		.tp-step-line.active {
			background: #2563eb;
		}

		/* 向导卡片一体化容器 */
		.tp-wizard-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 28px 36px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
			margin-bottom: 20px;
		}

		/* 步骤一：类目选择卡片 */
		.tp-cat-grid {
			display: grid;
			grid-template-columns: repeat(5, 1fr);
			gap: 16px;
			margin: 20px 0;
		}
		@media (max-width: 1200px) { .tp-cat-grid { grid-template-columns: repeat(3, 1fr); } }
		@media (max-width: 768px) { .tp-cat-grid { grid-template-columns: 1fr; } }
		.tp-cat-item {
			background: #f8fafc;
			border: 2px solid #e2e8f0;
			border-radius: 10px;
			padding: 18px 14px;
			cursor: pointer;
			transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
			position: relative;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			user-select: none;
		}
		.tp-cat-item:hover {
			border-color: #2563eb;
			background: #eff6ff;
			transform: translateY(-2px);
			box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08);
		}
		.tp-cat-item.is-selected {
			border-color: #2563eb;
			background: #eff6ff;
			box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.25), 0 6px 16px rgba(37, 99, 235, 0.12);
		}
		.tp-cat-item-badge {
			position: absolute;
			top: 10px;
			right: 10px;
			width: 20px;
			height: 20px;
			border-radius: 50%;
			border: 2px solid #cbd5e1;
			background: #ffffff;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 11px;
			color: transparent;
			transition: all 0.2s ease;
		}
		.tp-cat-item.is-selected .tp-cat-item-badge {
			border-color: #2563eb;
			background: #2563eb;
			color: #ffffff;
		}
		.tp-cat-icon { font-size: 32px; line-height: 1; margin-bottom: 12px; }
		.tp-cat-item-name { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
		.tp-cat-item-sub { font-size: 11px; font-weight: 600; color: #64748b; margin-bottom: 8px; text-transform: uppercase; }
		.tp-cat-item-desc { font-size: 11.5px; color: #64748b; line-height: 1.45; margin-bottom: 10px; flex-grow: 1; }
		.tp-cat-item-features { font-size: 10.5px; color: #2563eb; font-weight: 600; background: rgba(37, 99, 235, 0.08); padding: 3px 6px; border-radius: 4px; display: inline-block; }

		/* 步骤二：标准表单布局 */
		.tp-form-row {
			display: flex;
			align-items: flex-start;
			margin-bottom: 20px;
		}
		.tp-form-label {
			width: 140px;
			text-align: right;
			padding-right: 18px;
			font-size: 13.5px;
			font-weight: 500;
			color: #475569;
			line-height: 36px;
			flex-shrink: 0;
			box-sizing: border-box;
		}
		.tp-form-label .req {
			color: #ef4444;
			margin-right: 3px;
			font-weight: 700;
		}
		.tp-form-control {
			flex: 1;
			max-width: 580px;
		}
		.tp-form-control-wide {
			flex: 1;
			max-width: 780px;
		}
		.tp-form-tip {
			font-size: 12px;
			color: #64748b;
			line-height: 1.5;
			margin-top: 6px;
		}
		.tp-form-input {
			width: 100%;
			height: 36px;
			line-height: 34px;
			padding: 0 12px;
			border: 1px solid #cbd5e1;
			border-radius: 4px;
			font-size: 13px;
			color: #0f172a;
			box-sizing: border-box;
			background: #ffffff;
			transition: border-color 0.2s, box-shadow 0.2s;
		}
		.tp-form-input:focus {
			border-color: #2563eb;
			outline: none;
			box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
		}
		.tp-form-textarea {
			width: 100%;
			padding: 10px 12px;
			border: 1px solid #cbd5e1;
			border-radius: 4px;
			font-size: 13px;
			color: #0f172a;
			box-sizing: border-box;
			background: #ffffff;
			transition: border-color 0.2s, box-shadow 0.2s;
			min-height: 90px;
			resize: vertical;
		}
		.tp-form-textarea:focus {
			border-color: #2563eb;
			outline: none;
			box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
		}
		.tp-form-select {
			width: 100%;
			height: 36px;
			padding: 0 12px;
			border: 1px solid #cbd5e1;
			border-radius: 4px;
			font-size: 13px;
			color: #0f172a;
			background: #ffffff;
			transition: border-color 0.2s;
		}
		.tp-form-select:focus {
			border-color: #2563eb;
			outline: none;
		}

		/* 优雅滑动开关 Switch (TradePro 蓝) */
		.tp-switch {
			position: relative;
			display: inline-block;
			width: 44px;
			height: 22px;
			vertical-align: middle;
		}
		.tp-switch input { opacity: 0; width: 0; height: 0; }
		.tp-slider {
			position: absolute;
			cursor: pointer;
			top: 0; left: 0; right: 0; bottom: 0;
			background-color: #cbd5e1;
			transition: .3s;
			border-radius: 22px;
		}
		.tp-slider:before {
			position: absolute;
			content: "";
			height: 16px;
			width: 16px;
			left: 3px;
			bottom: 3px;
			background-color: white;
			transition: .3s;
			border-radius: 50%;
			box-shadow: 0 1px 3px rgba(0,0,0,0.15);
		}
		.tp-switch input:checked + .tp-slider {
			background-color: #2563eb;
		}
		.tp-switch input:checked + .tp-slider:before {
			transform: translateX(22px);
		}

		/* 复选框与单选标签 */
		.tp-check-label, .tp-radio-label {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			font-size: 13px;
			color: #334155;
			cursor: pointer;
			margin-right: 18px;
			line-height: 36px;
		}
		.tp-check-label input, .tp-radio-label input {
			accent-color: #2563eb;
			width: 15px;
			height: 15px;
			cursor: pointer;
		}

		/* 表格矩阵 (会员价、阶梯价、满减价、SKU 矩阵) */
		.tp-spec-table {
			width: 100%;
			border-collapse: collapse;
			border: 1px solid #e2e8f0;
			margin-top: 10px;
			background: #ffffff;
		}
		.tp-spec-table th {
			background: #f8fafc;
			color: #475569;
			font-size: 13px;
			font-weight: 600;
			padding: 10px 14px;
			border: 1px solid #e2e8f0;
			text-align: center;
		}
		.tp-spec-table td {
			padding: 10px 12px;
			border: 1px solid #e2e8f0;
			font-size: 13px;
			color: #334155;
			vertical-align: middle;
		}
		.tp-matrix-input {
			width: 100%;
			height: 32px;
			line-height: 30px;
			padding: 0 8px;
			border: 1px solid #cbd5e1;
			border-radius: 4px;
			font-size: 12.5px;
			color: #0f172a;
			box-sizing: border-box;
			text-align: center;
		}
		.tp-matrix-input:focus {
			border-color: #2563eb;
			outline: none;
		}

		/* 步骤三：商品相册 5 位标准展位 (双栏协同高奢布局) */
		.tp-gallery-section {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			margin-bottom: 24px;
			box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
			overflow: hidden;
		}
		.tp-gallery-body {
			display: flex;
			gap: 24px;
			padding: 20px;
			box-sizing: border-box;
			align-items: flex-start;
		}
		.tp-gallery-main {
			flex: 1;
			min-width: 0;
		}
		.tp-gallery-grid {
			display: grid;
			grid-template-columns: repeat(5, minmax(100px, 1fr));
			gap: 14px;
			box-sizing: border-box;
		}
		@media (max-width: 1300px) {
			.tp-gallery-body {
				flex-direction: column;
			}
			.tp-gallery-sidebar {
				width: 100% !important;
			}
		}
		@media (max-width: 768px) {
			.tp-gallery-grid {
				grid-template-columns: repeat(2, 1fr);
			}
		}
		.tp-gallery-slot-box {
			position: relative;
			width: 100%;
			aspect-ratio: 1 / 1;
			border-radius: 8px;
			overflow: hidden;
			background: #f8fafc;
			box-sizing: border-box;
			transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
		}
		.tp-gallery-slot-box.is-empty {
			border: 2px dashed #cbd5e1;
			cursor: pointer;
		}
		.tp-gallery-slot-box.is-empty:hover {
			border-color: #2563eb;
			background: #eff6ff;
			box-shadow: 0 4px 14px rgba(37, 99, 235, 0.1);
			transform: translateY(-2px);
		}
		.tp-gallery-slot-box.is-empty:hover .tp-slot-icon {
			stroke: #2563eb;
			transform: scale(1.1);
		}
		.tp-gallery-slot-box.is-empty:hover .tp-slot-add-text {
			color: #2563eb;
		}
		.tp-gallery-slot-box.is-empty.is-main-slot {
			border-color: #93c5fd;
			background: #f0f7ff;
		}
		.tp-gallery-slot-box.has-image {
			border: 1px solid #cbd5e1;
			box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
		}
		.tp-gallery-slot-box.has-image.is-main-slot {
			border: 2px solid #2563eb;
			box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
		}
		.tp-gallery-slot-placeholder {
			width: 100%;
			height: 100%;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 4px;
			padding: 10px;
			box-sizing: border-box;
			user-select: none;
			position: relative;
		}
		.tp-slot-icon {
			transition: all 0.2s ease;
		}
		.tp-slot-add-text {
			font-size: 12.5px;
			font-weight: 700;
			color: #475569;
			transition: color 0.2s ease;
		}
		.tp-slot-hint {
			font-size: 11px;
			color: #94a3b8;
			text-align: center;
		}
		.tp-slot-badge {
			position: absolute;
			top: 6px;
			left: 6px;
			z-index: 2;
			font-size: 10.5px;
			font-weight: 600;
			padding: 2px 6px;
			border-radius: 4px;
			background: rgba(15, 23, 42, 0.72);
			color: #ffffff;
			backdrop-filter: blur(4px);
			letter-spacing: 0.2px;
		}
		.tp-slot-badge.tp-badge-main {
			background: linear-gradient(135deg, #2563eb, #1d4ed8);
			color: #ffffff;
			font-weight: 700;
			box-shadow: 0 2px 6px rgba(37, 99, 235, 0.35);
		}
		.tp-slot-badge.tp-badge-main-empty {
			background: #eff6ff;
			color: #2563eb;
			border: 1px solid #bfdbfe;
			font-weight: 700;
		}
		.tp-gallery-slot-content {
			position: relative;
			width: 100%;
			height: 100%;
		}
		.tp-slot-img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}
		.tp-slot-overlay {
			position: absolute;
			inset: 0;
			background: rgba(15, 23, 42, 0.68);
			backdrop-filter: blur(2px);
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 6px;
			opacity: 0;
			transition: opacity 0.2s ease;
			padding: 10px;
			box-sizing: border-box;
		}
		.tp-gallery-slot-box:hover .tp-slot-overlay {
			opacity: 1;
		}
		.tp-slot-btn {
			height: 26px;
			line-height: 24px;
			padding: 0 8px;
			font-size: 11px;
			font-weight: 600;
			color: #ffffff;
			background: rgba(255, 255, 255, 0.18);
			border: 1px solid rgba(255, 255, 255, 0.35);
			border-radius: 4px;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 3px;
			transition: all 0.15s ease;
			width: 88%;
			box-sizing: border-box;
		}
		.tp-slot-btn:hover {
			background: #2563eb;
			border-color: #2563eb;
			color: #ffffff;
		}
		.tp-slot-btn-danger:hover {
			background: #dc2626;
			border-color: #dc2626;
			color: #ffffff;
		}
		.tp-gallery-sidebar {
			width: 290px;
			flex-shrink: 0;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 14px;
			box-sizing: border-box;
		}
		.tp-gallery-sidebar-title {
			font-size: 12.5px;
			font-weight: 700;
			color: #0f172a;
			margin-bottom: 10px;
			display: flex;
			align-items: center;
			justify-content: space-between;
		}
		.tp-pdp-mini-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			overflow: hidden;
			box-shadow: 0 2px 6px rgba(0,0,0,0.04);
		}
		.tp-pdp-mini-img-wrap {
			width: 100%;
			height: 150px;
			background: #f1f5f9;
			display: flex;
			align-items: center;
			justify-content: center;
			overflow: hidden;
			position: relative;
		}
		.tp-pdp-mini-img {
			width: 100%;
			height: 100%;
			object-fit: cover;
		}
		.tp-pdp-mini-info {
			padding: 10px;
		}
		.tp-pdp-mini-title {
			font-size: 12.5px;
			font-weight: 700;
			color: #0f172a;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
		.tp-pdp-mini-price {
			font-size: 14px;
			font-weight: 800;
			color: #2563eb;
			margin-top: 4px;
		}
		.tp-gallery-footer-bar {
			background: #f8fafc;
			border-top: 1px solid #f1f5f9;
			padding: 10px 20px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			font-size: 12px;
			color: #64748b;
			flex-wrap: wrap;
			gap: 8px;
		}

		/* 步骤三：电脑端/移动端详情 Tabs 与编辑器一体化 */
		.tp-detail-tabs-header {
			display: flex;
			align-items: flex-end;
			justify-content: space-between;
			border-bottom: 2px solid #2563eb;
			margin: 18px 0 0;
		}
		.tp-detail-tab-btn {
			padding: 9px 24px;
			font-size: 13.5px;
			font-weight: 600;
			cursor: pointer;
			border-radius: 6px 6px 0 0;
			border: none;
			background: #f1f5f9;
			color: #64748b;
			transition: all 0.2s ease;
		}
		.tp-detail-tab-btn.active {
			background: #2563eb;
			color: #ffffff;
		}

		/* 消除编辑器游离断层 */
		#tp-editor-mount {
			margin-top: 0;
			margin-bottom: 20px;
		}
		#tp-editor-mount #postdivrich {
			margin: 0 !important;
			border: 1px solid #cbd5e1 !important;
			border-top: none !important;
			box-shadow: none !important;
		}

		/* 模块化定制模式卡片体系 */
		.tp-module-card {
			background: #ffffff;
			border: 1px solid #cbd5e1;
			border-radius: 8px;
			padding: 16px 18px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.03);
			transition: all 0.2s ease;
			position: relative;
		}
		.tp-module-card:hover {
			box-shadow: 0 4px 12px rgba(0,0,0,0.06);
			border-color: #94a3b8;
		}
		.tp-module-header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 14px;
			padding-bottom: 10px;
			border-bottom: 1px solid #f1f5f9;
		}

		/* 可视化图片选框 (Visual Media Box) */
		.tp-visual-media-box {
			position: relative;
			width: 100%;
			border-radius: 6px;
			overflow: hidden;
			background: #f8fafc;
			transition: all 0.2s ease;
			box-sizing: border-box;
		}
		.tp-visual-media-box.is-empty {
			border: 2px dashed #cbd5e1;
			cursor: pointer;
		}
		.tp-visual-media-box.is-empty:hover {
			border-color: #2563eb;
			background: #eff6ff;
		}
		.tp-visual-media-box.is-empty:hover .tp-vmb-icon {
			stroke: #2563eb;
			transform: scale(1.08);
		}
		.tp-visual-media-box.is-empty:hover .tp-vmb-prompt {
			color: #2563eb;
		}
		.tp-vmb-placeholder {
			width: 100%;
			height: 100%;
			min-height: 110px;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 4px;
			padding: 12px;
			box-sizing: border-box;
			user-select: none;
		}
		.tp-visual-media-box.has-image .tp-vmb-placeholder {
			display: none !important;
		}
		.tp-vmb-icon {
			transition: all 0.2s ease;
		}
		.tp-vmb-prompt {
			font-size: 12px;
			font-weight: 700;
			color: #475569;
			transition: color 0.2s;
		}
		.tp-vmb-hint {
			font-size: 11px;
			color: #94a3b8;
		}
		.tp-vmb-preview-wrap {
			position: relative;
			width: 100%;
			height: 100%;
			min-height: 110px;
			display: none;
			overflow: hidden;
			border-radius: 6px;
		}
		.tp-visual-media-box.has-image .tp-vmb-preview-wrap {
			display: block !important;
		}
		.tp-vmb-img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
			border-radius: 6px;
		}
		.tp-vmb-overlay {
			position: absolute;
			inset: 0;
			background: rgba(15, 23, 42, 0.65);
			backdrop-filter: blur(2px);
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			opacity: 0;
			transition: opacity 0.2s ease;
		}
		.tp-vmb-preview-wrap:hover .tp-vmb-overlay {
			opacity: 1;
		}
		.tp-vmb-btn {
			height: 28px;
			line-height: 26px;
			padding: 0 10px;
			font-size: 11.5px;
			font-weight: 600;
			color: #ffffff;
			background: #2563eb;
			border: 1px solid rgba(255,255,255,0.25);
			border-radius: 4px;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 4px;
			transition: background 0.15s;
		}
		.tp-vmb-btn:hover {
			background: #1d4ed8;
		}
		.tp-vmb-btn-danger {
			background: rgba(239, 68, 68, 0.9);
			border-color: rgba(239, 68, 68, 0.5);
		}
		.tp-vmb-btn-danger:hover {
			background: #dc2626;
		}

		/* 拖拽手柄与移动排版控件 */
		.tp-drag-handle {
			display: inline-flex;
			align-items: center;
			gap: 4px;
			cursor: grab;
			user-select: none;
			font-size: 13px;
			color: #475569;
			background: #f1f5f9;
			border: 1px solid #e2e8f0;
			padding: 4px 8px;
			border-radius: 4px;
			font-weight: 700;
			transition: background 0.2s, color 0.2s;
		}
		.tp-drag-handle:hover {
			background: #eff6ff;
			color: #2563eb;
			border-color: #bfdbfe;
		}
		.tp-drag-handle:active {
			cursor: grabbing;
		}
		.tp-btn-icon-move {
			height: 26px;
			line-height: 24px;
			padding: 0 8px;
			font-size: 11.5px;
			font-weight: 600;
			color: #475569;
			background: #f8fafc;
			border: 1px solid #cbd5e1;
			border-radius: 4px;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 2px;
			transition: all 0.15s;
		}
		.tp-btn-icon-move:hover {
			background: #eff6ff;
			color: #2563eb;
			border-color: #2563eb;
		}
		.tp-btn-icon-delete {
			height: 26px;
			line-height: 24px;
			padding: 0 8px;
			font-size: 11.5px;
			font-weight: 600;
			color: #ef4444;
			background: #fff;
			border: 1px solid #fecaca;
			border-radius: 4px;
			cursor: pointer;
			transition: all 0.15s;
		}
		.tp-btn-icon-delete:hover {
			background: #fee2e2;
			border-color: #ef4444;
		}

		/* 卖点网格、双图画报与工坊故事网格容器与尺寸可调系统 */
		.tp-highlights-sortable-grid, .tp-dual-sortable-grid, .tp-hero-sortable-grid {
			display: grid;
			gap: 16px;
			position: relative;
			align-items: stretch;
		}
		.tp-highlight-grid-col, .tp-dual-col, .tp-hero-col {
			position: relative;
			min-width: 0;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 6px;
			padding: 10px;
			display: flex;
			flex-direction: column;
			gap: 8px;
			box-shadow: 0 1px 2px rgba(0,0,0,0.02);
			transition: box-shadow 0.2s, border-color 0.2s, background-color 0.2s;
			box-sizing: border-box;
		}
		.tp-highlight-grid-col:hover, .tp-dual-col:hover, .tp-hero-col:hover {
			border-color: #cbd5e1;
			box-shadow: 0 4px 10px rgba(0,0,0,0.05);
		}
		.tp-banner-height-slider {
			accent-color: #2563eb;
			vertical-align: middle;
		}
		/* 列间分割拖拽条 (左右拖动调整宽度) */
		.tp-col-resizer {
			position: absolute;
			right: -13px;
			top: 0;
			bottom: 0;
			width: 10px;
			cursor: col-resize;
			z-index: 25;
			display: flex;
			align-items: center;
			justify-content: center;
			user-select: none;
		}
		.tp-col-resizer::before {
			content: '';
			position: absolute;
			top: 6px;
			bottom: 6px;
			left: 4px;
			width: 2px;
			background: #cbd5e1;
			border-radius: 2px;
			transition: background 0.15s, width 0.15s, left 0.15s;
		}
		.tp-col-resizer:hover::before,
		.tp-col-resizer.is-active::before {
			background: #2563eb;
			width: 4px;
			left: 3px;
			box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
		}
		.tp-col-resizer .tp-resizer-grip {
			position: relative;
			z-index: 2;
			background: #ffffff;
			border: 1px solid #94a3b8;
			color: #475569;
			border-radius: 10px;
			padding: 3px 2px;
			font-size: 9px;
			line-height: 1;
			display: flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 1px 3px rgba(0,0,0,0.12);
			transition: all 0.15s ease;
		}
		.tp-col-resizer:hover .tp-resizer-grip,
		.tp-col-resizer.is-active .tp-resizer-grip {
			background: #2563eb;
			border-color: #1d4ed8;
			color: #ffffff;
			transform: scale(1.18);
			box-shadow: 0 2px 8px rgba(37,99,235,0.35);
		}
		/* 比例控制工具条与预设按钮 */
		.tp-grid-ratio-toolbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 6px;
			padding: 7px 12px;
			margin-bottom: 12px;
			flex-wrap: wrap;
			gap: 8px;
		}
		.tp-ratio-display {
			font-size: 12px;
			font-weight: 700;
			color: #2563eb;
			font-family: monospace;
			background: #eff6ff;
			padding: 2px 8px;
			border-radius: 4px;
			border: 1px solid #dbeafe;
			display: inline-block;
		}
		.tp-btn-preset {
			background: #ffffff;
			border: 1px solid #cbd5e1;
			color: #475569;
			font-size: 11px;
			font-weight: 500;
			padding: 3px 8px;
			border-radius: 4px;
			cursor: pointer;
			transition: all 0.15s ease;
			line-height: 1.4;
		}
		.tp-btn-preset:hover {
			background: #eff6ff;
			border-color: #93c5fd;
			color: #1d4ed8;
		}
		.tp-btn-preset.is-active {
			background: #2563eb;
			border-color: #2563eb;
			color: #ffffff;
			font-weight: 600;
			box-shadow: 0 1px 3px rgba(37,99,235,0.3);
		}
		.tp-col-pct-tag {
			font-size: 10px;
			font-weight: 700;
			color: #2563eb;
			background: #eff6ff;
			padding: 1px 5px;
			border-radius: 3px;
			margin-left: 4px;
			border: 1px solid #dbeafe;
		}
		.tp-col-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			padding-bottom: 6px;
			border-bottom: 1px solid #edf2f7;
		}
		.tp-col-drag-handle {
			font-size: 11.5px;
			font-weight: 700;
			color: #64748b;
			cursor: grab;
			display: inline-flex;
			align-items: center;
			gap: 4px;
			user-select: none;
		}
		.tp-col-drag-handle:hover {
			color: #2563eb;
		}
		.tp-col-drag-handle:active {
			cursor: grabbing;
		}
		.tp-btn-mini-move {
			width: 22px;
			height: 22px;
			line-height: 20px;
			padding: 0;
			font-size: 10px;
			text-align: center;
			border: 1px solid #cbd5e1;
			background: #fff;
			color: #475569;
			border-radius: 3px;
			cursor: pointer;
			transition: all 0.15s;
		}
		.tp-btn-mini-move:hover {
			border-color: #2563eb;
			color: #2563eb;
			background: #eff6ff;
		}

		/* 拖拽占位符视觉 */
		.tp-sortable-module-placeholder {
			border: 2px dashed #2563eb !important;
			background: #eff6ff !important;
			border-radius: 6px !important;
			margin-bottom: 14px !important;
			box-sizing: border-box !important;
			visibility: visible !important;
		}
		.tp-sortable-col-placeholder {
			border: 2px dashed #2563eb !important;
			background: #eff6ff !important;
			border-radius: 6px !important;
			box-sizing: border-box !important;
			visibility: visible !important;
		}

		/* 向导流转按钮系统 (TradePro 原生蓝) */
		.tp-wizard-footer-bar {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 16px;
			margin-top: 32px;
			padding-top: 22px;
			border-top: 1px dashed #e2e8f0;
		}
		.tp-btn-wizard-prev {
			height: 38px !important;
			line-height: 36px !important;
			padding: 0 22px !important;
			font-size: 13px !important;
			font-weight: 600 !important;
			color: #2563eb !important;
			background: #ffffff !important;
			border: 1px solid #2563eb !important;
			border-radius: 4px !important;
			cursor: pointer !important;
			transition: all 0.2s ease !important;
		}
		.tp-btn-wizard-prev:hover {
			background: #eff6ff !important;
		}
		.tp-btn-wizard-next {
			height: 38px !important;
			line-height: 38px !important;
			padding: 0 26px !important;
			font-size: 13px !important;
			font-weight: 700 !important;
			color: #ffffff !important;
			background: #2563eb !important;
			border: 1px solid #1d4ed8 !important;
			border-radius: 4px !important;
			cursor: pointer !important;
			box-shadow: 0 2px 5px rgba(37, 99, 235, 0.2) !important;
			transition: all 0.2s ease !important;
		}
		.tp-btn-wizard-next:hover {
			background: #1d4ed8 !important;
			border-color: #1e40af !important;
			box-shadow: 0 4px 8px rgba(37, 99, 235, 0.3) !important;
		}
		.tp-btn-brand-solid {
			height: 32px;
			line-height: 32px;
			padding: 0 14px;
			font-size: 12px;
			font-weight: 600;
			color: #ffffff;
			background: #2563eb;
			border: 1px solid #1d4ed8;
			border-radius: 4px;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 4px;
		}
		.tp-btn-brand-solid:hover {
			background: #1d4ed8;
		}

		/* 严格消除旧版博客固定链接、旧版标题输入框、冗余“摘要”与侧边栏重复主图框 */
		#titlediv,
		#postexcerpt,
		#postimagediv,
		#edit-slug-box,
		#pcategorydiv,
		#pageparentdiv,
		#postbox-container-1,
		#submitdiv {
			display: none !important;
		}

		/* 消除右侧边栏浮动占位，主工作区恢复宽屏流畅排版 */
		#poststuff #post-body.columns-2 {
			margin-right: 0 !important;
		}
		#poststuff #post-body.columns-2 #post-body-content {
			width: 100% !important;
			float: none !important;
			margin-right: 0 !important;
		}

		/* 顶部全局横幅 */
		.tp-admin-hero-header {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 12px 18px;
			margin: 12px 0 16px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
		}
		.tp-admin-breadcrumbs { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #475569; }
		.tp-bc-item { color: #64748b; text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; }
		.tp-bc-item:hover { color: #2563eb; }
		.tp-bc-slash { color: #cbd5e1; font-weight: 700; }
		.tp-bc-cat { color: #2563eb; font-weight: 700; background: #eff6ff; padding: 2px 8px; border-radius: 4px; }
		.tp-bc-title { color: #0f172a; font-weight: 700; max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
		.tp-admin-top-actions { display: flex; align-items: center; gap: 10px; }
		.tp-status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; }
		.tp-status-badge.is-publish { background: #dcfce7; color: #15803d; }
		.tp-status-badge.is-draft { background: #fef3c7; color: #b45309; }
		.tp-status-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }

		/* 内部旧步骤底栏隐藏，由页面全局最下方吸底栏统一托管 */
		.tp-wizard-footer-bar {
			display: none !important;
		}

		/* 🌟 全局最下方吸底固定操作栏 (Sticky Bottom Action Bar) */
		.tp-sticky-bottom-bar {
			position: sticky;
			bottom: 0;
			left: 0;
			right: 0;
			z-index: 9999;
			background: rgba(255, 255, 255, 0.98);
			backdrop-filter: blur(8px);
			border-top: 1px solid #cbd5e1;
			box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.08);
			padding: 12px 24px;
			margin: 24px -20px 0 -20px;
			box-sizing: border-box;
		}
		.tp-bottom-bar-inner {
			max-width: 1400px;
			margin: 0 auto;
			display: flex;
			align-items: center;
			justify-content: space-between;
			flex-wrap: wrap;
			gap: 16px;
		}
		.tp-bottom-status-group {
			display: flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
		}
		.tp-bottom-status-radio {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			font-size: 13px;
			font-weight: 600;
			color: #334155;
			padding: 7px 12px;
			border-radius: 6px;
			background: #ffffff;
			border: 1px solid #cbd5e1;
			cursor: pointer;
			user-select: none;
			transition: all 0.2s ease;
		}
		.tp-bottom-status-radio input {
			margin: 0;
			accent-color: #2563eb;
		}
		.tp-bottom-status-radio.is-active-pub {
			background: #f0fdf4;
			border-color: #86efac;
			color: #15803d;
			box-shadow: 0 1px 3px rgba(22, 163, 74, 0.12);
		}
		.tp-bottom-status-radio.is-active-draft {
			background: #fefce8;
			border-color: #fde047;
			color: #b45309;
			box-shadow: 0 1px 3px rgba(202, 138, 4, 0.12);
		}
		.tp-bottom-status-tip {
			font-size: 11.5px;
			color: #64748b;
			margin-left: 4px;
		}
		.tp-bottom-actions-group {
			display: flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
			margin-left: auto;
		}
		.tp-bottom-trash-btn {
			height: 36px;
			line-height: 34px;
			padding: 0 14px;
			font-size: 12.5px;
			font-weight: 600;
			color: #ef4444;
			background: #ffffff;
			border: 1px solid #fecaca;
			border-radius: 6px;
			text-decoration: none;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 4px;
			transition: all 0.2s;
		}
		.tp-bottom-trash-btn:hover {
			background: #fee2e2;
			border-color: #ef4444;
			color: #dc2626;
		}
		.tp-bottom-preview-btn {
			height: 36px;
			line-height: 34px;
			padding: 0 14px;
			font-size: 12.5px;
			font-weight: 600;
			color: #334155;
			background: #ffffff;
			border: 1px solid #cbd5e1;
			border-radius: 6px;
			text-decoration: none;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 4px;
			transition: all 0.2s;
		}
		.tp-bottom-preview-btn:hover {
			background: #f8fafc;
			border-color: #94a3b8;
			color: #0f172a;
		}
		.tp-bottom-step-btn {
			height: 38px;
			line-height: 36px;
			padding: 0 18px;
			font-size: 13px;
			font-weight: 600;
			color: #2563eb;
			background: #ffffff;
			border: 1px solid #2563eb;
			border-radius: 6px;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 4px;
			transition: all 0.2s ease;
		}
		.tp-bottom-step-btn:hover {
			background: #eff6ff;
		}
		.tp-bottom-step-next {
			color: #ffffff;
			background: #2563eb;
			border-color: #1d4ed8;
		}
		.tp-bottom-step-next:hover {
			background: #1d4ed8;
		}
		.tp-bottom-submit-btn {
			height: 38px;
			line-height: 36px;
			padding: 0 24px;
			font-size: 13.5px;
			font-weight: 700;
			color: #ffffff;
			background: #2563eb;
			border: 1px solid #1d4ed8;
			border-radius: 6px;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 6px;
			box-shadow: 0 2px 6px rgba(37, 99, 235, 0.28);
			transition: all 0.2s ease;
		}
		.tp-bottom-submit-btn:hover {
			background: #1d4ed8;
			box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
			transform: translateY(-1px);
		}

		/* 表单区块逻辑分组卡片 (Form Section Grouping) */
		.tp-form-section {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 20px 24px 8px;
			margin-bottom: 22px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
		}
		.tp-form-section-header {
			display: flex;
			align-items: center;
			justify-content: space-between;
			padding-bottom: 12px;
			margin-bottom: 18px;
			border-bottom: 1px solid #f1f5f9;
		}
		.tp-form-section-title {
			font-size: 14.5px;
			font-weight: 700;
			color: #0f172a;
			display: flex;
			align-items: center;
			gap: 8px;
		}
		.tp-form-section-desc {
			font-size: 12px;
			color: #64748b;
		}
	</style>

	<div class="tp-wizard-container">

		<!-- 🌟 顶部 3-Step 进度指示条 (Stepper: TradePro 原生蓝) -->
		<div class="tp-wizard-stepper">
			<div class="tp-step-item <?php echo 1 === $initial_step ? 'active' : 'completed'; ?>" id="tp-step-indicator-1" onclick="tpHandleStepClick(1);">
				<div class="tp-step-circle">1</div>
				<span class="tp-step-title">选择商品分类</span>
			</div>
			<div class="tp-step-line <?php echo $initial_step >= 2 ? 'active' : ''; ?>" id="tp-step-line-1"></div>
			<div class="tp-step-item <?php echo 2 === $initial_step ? 'active' : ''; ?>" id="tp-step-indicator-2" onclick="tpHandleStepClick(2);">
				<div class="tp-step-circle">2</div>
				<span class="tp-step-title">填写商品信息</span>
			</div>
			<div class="tp-step-line" id="tp-step-line-2"></div>
			<div class="tp-step-item" id="tp-step-indicator-3" onclick="tpHandleStepClick(3);">
				<div class="tp-step-circle">3</div>
				<span class="tp-step-title">填写商品属性与详情</span>
			</div>
		</div>

		<!-- 隐藏域：存储当前选中分类 -->
		<input type="hidden" name="tp_product_cat" id="tp_product_cat" value="<?php echo esc_attr( $selected_cat_id ); ?>">

		<!-- ========================================== -->
		<!-- 🔵 步骤一：选择商品分类 (Step 1: Category) -->
		<!-- ========================================== -->
		<div id="tp-step-pane-1" class="tp-wizard-card" style="<?php echo 1 === $initial_step ? 'display:block;' : 'display:none;'; ?>">
			<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px;">
				<div>
					<span style="font-size:11px; font-weight:800; background:#eff6ff; color:#2563eb; padding:3px 10px; border-radius:12px;">第一步 · 类目导航向导</span>
					<h2 style="font-size:18px; font-weight:800; color:#0f172a; margin:8px 0 4px;">🏷️ 请选择商品所属类目</h2>
					<p style="font-size:13px; color:#64748b; margin:0;">
						请从下方 5 大核心生活美学品类中点选一项。选择后系统将自动联动前台面包屑导航、筛选分类与下半部详情专属规格参数。
					</p>
				</div>
				<div>
					<a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=pcategory&post_type=products' ) ); ?>" target="_blank" class="button button-small" style="color:#64748b;">
						<span class="dashicons dashicons-category" style="vertical-align:middle; font-size:14px;"></span> 管理分类库
					</a>
				</div>
			</div>

			<div class="tp-cat-grid">
				<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
					<?php foreach ( $categories as $cat ) : 
						$c_id   = $cat->term_id;
						$c_slug = $cat->slug;
						$c_name = $cat->name;
						$c_meta = $cat_meta_map[ $c_slug ] ?? array(
							'icon'     => '📦',
							'sub'      => strtoupper( $c_slug ),
							'desc'     => '生活美学精选系列商品',
							'features' => '精工细作 · 原创设计',
						);
						$is_sel = ( (int) $selected_cat_id === (int) $c_id );
					?>
						<div class="tp-cat-item <?php echo $is_sel ? 'is-selected' : ''; ?>" 
							 data-cat-id="<?php echo esc_attr( $c_id ); ?>"
							 data-cat-name="<?php echo esc_attr( $c_name ); ?>"
							 data-cat-slug="<?php echo esc_attr( $c_slug ); ?>"
							 data-cat-icon="<?php echo esc_attr( $c_meta['icon'] ); ?>"
							 onclick="tpSelectCategoryCard(<?php echo esc_js( $c_id ); ?>, '<?php echo esc_js( $c_name ); ?>', '<?php echo esc_js( $c_slug ); ?>', '<?php echo esc_js( $c_meta['icon'] ); ?>');"
							 ondblclick="tpValidateAndGoToStep(2);"
							 title="点击选中此分类，双击可直接进入下一步">
							<div class="tp-cat-item-badge">✓</div>
							<div class="tp-cat-icon"><?php echo esc_html( $c_meta['icon'] ); ?></div>
							<div class="tp-cat-item-name"><?php echo esc_html( $c_name ); ?></div>
							<div class="tp-cat-item-sub"><?php echo esc_html( $c_meta['sub'] ); ?></div>
							<div class="tp-cat-item-desc"><?php echo esc_html( $c_meta['desc'] ); ?></div>
							<div class="tp-cat-item-features"><?php echo esc_html( $c_meta['features'] ); ?></div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>

			<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px 18px; display:flex; align-items:center; justify-content:space-between; margin-top:20px;">
				<div style="font-size:13px; font-weight:600; color:#334155;" id="tp-cat-selected-tip">
					<?php if ( $has_category ) : ?>
						当前已选择：<strong style="color:#2563eb;"><?php echo esc_html( $selected_cat_icon . ' ' . $selected_cat_name ); ?></strong>
					<?php else : ?>
						💡 请先点击上方品类卡片进行选择
					<?php endif; ?>
				</div>
			</div>

			<div class="tp-wizard-footer-bar">
				<button type="button" class="tp-btn-wizard-next" id="tp-step-1-next-btn" onclick="tpValidateAndGoToStep(2);" <?php disabled( ! $has_category ); ?>>
					下一步，填写商品详细信息 ➔
				</button>
			</div>
		</div>

		<!-- ========================================== -->
		<!-- 🔵 步骤二：填写商品基本信息 (Step 2: Basic) -->
		<!-- ========================================== -->
		<div id="tp-step-pane-2" class="tp-wizard-card" style="<?php echo 2 === $initial_step ? 'display:block;' : 'display:none;'; ?>">
			
			<!-- 已选分类快捷摘要条 -->
			<div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:6px; padding:10px 16px; margin-bottom:28px; display:flex; align-items:center; justify-content:space-between;">
				<div style="display:flex; align-items:center; gap:8px; font-size:13px; color:#1e40af;">
					<span style="background:#2563eb; color:#ffffff; font-size:11px; font-weight:700; padding:2px 6px; border-radius:3px;">当前类目</span>
					<strong id="tp-step2-cat-name"><?php echo esc_html( $selected_cat_icon . ' ' . ( $selected_cat_name ?: '未选择' ) ); ?></strong>
					<span style="color:#93c5fd;">|</span>
					<span style="font-size:12px; color:#1d4ed8;">面包屑与详情页规格已实时对齐</span>
				</div>
				<button type="button" class="button button-small" onclick="tpGoToStep(1);" style="color:#2563eb; border-color:#93c5fd; background:#ffffff;">
					更换分类
				</button>
			</div>

			<!-- 区块 1：📦 商品基本信息 -->
			<div class="tp-form-section">
				<div class="tp-form-section-header">
					<div class="tp-form-section-title">📦 商品基本信息</div>
					<div class="tp-form-section-desc">商品核心标题、品牌归属与概要宣传文案</div>
				</div>

				<!-- 1. 商品名称 (双向联动 WordPress 原生 Title) -->
				<div class="tp-form-row">
					<label class="tp-form-label"><span class="req">*</span>商品名称：</label>
					<div class="tp-form-control">
						<input type="text" name="tp_product_name_input" id="tp_product_name_input" class="tp-form-input" value="<?php echo esc_attr( $product_title ); ?>" placeholder="请输入商品标题/名称" required>
					</div>
				</div>

				<!-- 2. 副标题 -->
				<div class="tp-form-row">
					<label class="tp-form-label"><span class="req">*</span>副标题：</label>
					<div class="tp-form-control">
						<input type="text" name="tp_subtitle" class="tp-form-input" value="<?php echo esc_attr( $subtitle ); ?>" placeholder="简明扼要的亮点宣传语">
					</div>
				</div>

				<!-- 3. 商品品牌 -->
				<div class="tp-form-row">
					<label class="tp-form-label"><span class="req">*</span>商品品牌：</label>
					<div class="tp-form-control">
						<select name="tp_brand" class="tp-form-select">
							<option value="">请选择品牌</option>
							<?php
							$all_brands = function_exists( 'tp_get_brands_list' ) ? tp_get_brands_list() : array();
							if ( ! empty( $all_brands ) ) :
								foreach ( $all_brands as $b_item ) :
									if ( isset( $b_item['is_show'] ) && empty( $b_item['is_show'] ) ) {
										continue;
									}
									$b_name = is_array( $b_item ) ? $b_item['name'] : $b_item;
							?>
								<option value="<?php echo esc_attr( $b_name ); ?>" <?php selected( $brand, $b_name ); ?>><?php echo esc_html( $b_name ); ?></option>
							<?php
								endforeach;
							else :
							?>
								<option value="Victoria's Secret" <?php selected( $brand, "Victoria's Secret" ); ?>>Victoria's Secret</option>
								<option value="TradePro 甄选工坊" <?php selected( $brand, 'TradePro 甄选工坊' ); ?>>TradePro 甄选工坊</option>
								<option value="MACHADO 葡萄牙百年亚麻工坊" <?php selected( $brand, 'MACHADO 葡萄牙百年亚麻工坊' ); ?>>MACHADO 葡萄牙百年亚麻工坊</option>
								<option value="KILN 侘寂粗陶手工窑坊" <?php selected( $brand, 'KILN 侘寂粗陶手工窑坊' ); ?>>KILN 侘寂粗陶手工窑坊</option>
								<option value="NORDIC 北美黑胡桃木作" <?php selected( $brand, 'NORDIC 北美黑胡桃木作' ); ?>>NORDIC 北美黑胡桃木作</option>
								<option value="BAUHAUS 包豪斯艺术光影" <?php selected( $brand, 'BAUHAUS 包豪斯艺术光影' ); ?>>BAUHAUS 包豪斯艺术光影</option>
								<option value="BOTANICAL 天然草本香氛" <?php selected( $brand, 'BOTANICAL 天然草本香氛' ); ?>>BOTANICAL 天然草本香氛</option>
							<?php endif; ?>
						</select>
					</div>
				</div>

				<!-- 4. 商品介绍 -->
				<div class="tp-form-row" style="margin-bottom:8px;">
					<label class="tp-form-label"><span class="req">*</span>商品介绍：</label>
					<div class="tp-form-control-wide">
						<textarea name="tp_intro" class="tp-form-textarea" placeholder="请输入商品核心卖点、设计背景与适用场景简述..."><?php echo esc_textarea( $intro ); ?></textarea>
					</div>
				</div>
			</div>

			<!-- 区块 2：💰 销售定价与库存规格 -->
			<div class="tp-form-section">
				<div class="tp-form-section-header">
					<div class="tp-form-section-title">💰 销售定价与库存规格</div>
					<div class="tp-form-section-desc">商品基础售价、库存监控、SKU货号与物理计量</div>
				</div>

				<!-- 5. 商品售价 -->
				<div class="tp-form-row">
					<label class="tp-form-label"><span class="req">*</span>商品售价：</label>
					<div class="tp-form-control">
						<input type="number" step="0.01" min="0" name="tp_price" id="tp_price" class="tp-form-input" value="<?php echo esc_attr( $price ); ?>" placeholder="0.00" required>
					</div>
				</div>

				<!-- 6. 市场价 -->
				<div class="tp-form-row">
					<label class="tp-form-label">市场价：</label>
					<div class="tp-form-control">
						<input type="number" step="0.01" min="0" name="tp_regular" class="tp-form-input" value="<?php echo esc_attr( $regular ); ?>" placeholder="选填，用于划线比价">
					</div>
				</div>

				<!-- 7. 商品库存 -->
				<div class="tp-form-row">
					<label class="tp-form-label"><span class="req">*</span>商品库存：</label>
					<div class="tp-form-control">
						<input type="number" min="0" name="tp_stock" id="tp_stock" class="tp-form-input" value="<?php echo esc_attr( $stock ); ?>" placeholder="100">
						<div class="tp-form-tip">该设置只对单品有效，当商品存在多规格货品时为不可编辑状态，库存数值取决于货品数量</div>
					</div>
				</div>

				<!-- 8. 商品货号 -->
				<div class="tp-form-row">
					<label class="tp-form-label"><span class="req">*</span>商品货号：</label>
					<div class="tp-form-control">
						<input type="text" name="tp_sku" id="tp_sku" class="tp-form-input" value="<?php echo esc_attr( $sku ); ?>" placeholder="如: TC-BE-001">
						<div class="tp-form-tip">如果您不输入商品货号，系统将自动生成一个唯一的货号。</div>
					</div>
				</div>

				<!-- 9. 库存预警值 -->
				<div class="tp-form-row">
					<label class="tp-form-label">库存预警值：</label>
					<div class="tp-form-control">
						<input type="number" min="0" name="tp_stock_alert" id="tp_stock_alert" class="tp-form-input" value="<?php echo esc_attr( $stock_alert ); ?>" placeholder="10">
					</div>
				</div>

				<!-- 10. 计量单位 -->
				<div class="tp-form-row">
					<label class="tp-form-label">计量单位：</label>
					<div class="tp-form-control">
						<input type="text" name="tp_unit" class="tp-form-input" value="<?php echo esc_attr( $unit ); ?>" placeholder="件 / 套 / 个">
					</div>
				</div>

				<!-- 11. 商品重量 -->
				<div class="tp-form-row" style="margin-bottom:8px;">
					<label class="tp-form-label">商品重量：</label>
					<div class="tp-form-control" style="display:flex; gap:10px;">
						<input type="number" step="0.01" min="0" name="tp_weight" class="tp-form-input" value="<?php echo esc_attr( $weight ); ?>" placeholder="0.00" style="flex:1;">
						<select name="tp_weight_unit" class="tp-form-select" style="width:90px;">
							<option value="克" <?php selected( $weight_unit, '克' ); ?>>克</option>
							<option value="千克" <?php selected( $weight_unit, '千克' ); ?>>千克</option>
						</select>
					</div>
				</div>
			</div>

			<!-- 区块 3：🏷️ 营销促销与优惠策略 -->
			<div class="tp-form-section">
				<div class="tp-form-section-header">
					<div class="tp-form-section-title">🏷️ 营销促销与优惠策略</div>
					<div class="tp-form-section-desc">限时特惠、会员专享价、阶梯折扣、满减与消费优币返还</div>
				</div>

				<!-- 12. 特惠促销 -->
				<div class="tp-form-row">
					<label class="tp-form-label">特惠促销：</label>
					<div class="tp-form-control-wide">
						<div>
							<label class="tp-radio-label"><input type="radio" name="tp_promo_status" value="0" <?php checked( $promo_status, '0' ); ?> onchange="jQuery('#tp-promo-inputs').slideUp(150);"> 否</label>
							<label class="tp-radio-label"><input type="radio" name="tp_promo_status" value="1" <?php checked( $promo_status, '1' ); ?> onchange="jQuery('#tp-promo-inputs').slideDown(150);"> 是</label>
						</div>
						<div id="tp-promo-inputs" style="<?php echo '1' === $promo_status ? 'display:flex;' : 'display:none;'; ?> gap:10px; margin-top:10px;">
							<input type="text" name="tp_promo_start" class="tp-form-input" value="<?php echo esc_attr( $promo_start ); ?>" placeholder="选择开始时间 🕒">
							<input type="text" name="tp_promo_end" class="tp-form-input" value="<?php echo esc_attr( $promo_end ); ?>" placeholder="选择结束时间 🕒">
							<input type="number" step="0.01" name="tp_promo_price" class="tp-form-input" value="<?php echo esc_attr( $promo_price ); ?>" placeholder="输入促销价格">
						</div>
					</div>
				</div>

				<!-- 13. 商品限购 -->
				<div class="tp-form-row">
					<label class="tp-form-label">商品限购：</label>
					<div class="tp-form-control-wide">
						<div>
							<label class="tp-radio-label"><input type="radio" name="tp_limit_status" value="0" <?php checked( $limit_status, '0' ); ?> onchange="jQuery('#tp-limit-inputs').slideUp(150);"> 否</label>
							<label class="tp-radio-label"><input type="radio" name="tp_limit_status" value="1" <?php checked( $limit_status, '1' ); ?> onchange="jQuery('#tp-limit-inputs').slideDown(150);"> 是</label>
						</div>
						<div id="tp-limit-inputs" style="<?php echo '1' === $limit_status ? 'display:flex;' : 'display:none;'; ?> gap:10px; margin-top:10px;">
							<input type="text" name="tp_limit_start" class="tp-form-input" value="<?php echo esc_attr( $limit_start ); ?>" placeholder="选择开始时间 🕒">
							<input type="text" name="tp_limit_end" class="tp-form-input" value="<?php echo esc_attr( $limit_end ); ?>" placeholder="选择结束时间 🕒">
							<input type="number" min="1" name="tp_limit_count" class="tp-form-input" value="<?php echo esc_attr( $limit_count ); ?>" placeholder="输入限购数量">
						</div>
					</div>
				</div>

				<!-- 14. 会员价格 -->
				<div class="tp-form-row">
					<label class="tp-form-label">会员价格：</label>
					<div class="tp-form-control-wide">
						<div>
							<label class="tp-radio-label"><input type="radio" name="tp_member_price_status" value="0" <?php checked( $member_price_status, '0' ); ?> onchange="jQuery('#tp-member-table-wrap').slideUp(150);"> 否</label>
							<label class="tp-radio-label"><input type="radio" name="tp_member_price_status" value="1" <?php checked( $member_price_status, '1' ); ?> onchange="jQuery('#tp-member-table-wrap').slideDown(150);"> 是</label>
						</div>
						<div id="tp-member-table-wrap" style="<?php echo '1' === $member_price_status ? 'display:block;' : 'display:none;'; ?>">
							<table class="tp-spec-table">
								<thead>
									<tr>
										<th>黄金会员 (Gold)</th>
										<th>白金会员 (Platinum)</th>
										<th>钻石会员 (Diamond)</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><input type="number" step="0.01" min="0" name="tp_member_price_gold" class="tp-matrix-input" value="<?php echo esc_attr( $member_price_gold ); ?>" placeholder="输入价格"></td>
										<td><input type="number" step="0.01" min="0" name="tp_member_price_plat" class="tp-matrix-input" value="<?php echo esc_attr( $member_price_plat ); ?>" placeholder="输入价格"></td>
										<td><input type="number" step="0.01" min="0" name="tp_member_price_diam" class="tp-matrix-input" value="<?php echo esc_attr( $member_price_diam ); ?>" placeholder="输入价格"></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>

				<!-- 15. 阶梯价格 -->
				<div class="tp-form-row">
					<label class="tp-form-label">阶梯价格：</label>
					<div class="tp-form-control-wide">
						<div>
							<label class="tp-radio-label"><input type="radio" name="tp_tier_price_status" value="0" <?php checked( $tier_price_status, '0' ); ?> onchange="jQuery('#tp-tier-table-wrap').slideUp(150);"> 否</label>
							<label class="tp-radio-label"><input type="radio" name="tp_tier_price_status" value="1" <?php checked( $tier_price_status, '1' ); ?> onchange="jQuery('#tp-tier-table-wrap').slideDown(150);"> 是</label>
						</div>
						<div id="tp-tier-table-wrap" style="<?php echo '1' === $tier_price_status ? 'display:block;' : 'display:none;'; ?>">
							<table class="tp-spec-table">
								<thead>
									<tr>
										<th style="width:40%;">数量</th>
										<th style="width:40%;">价格</th>
										<th style="width:20%;">操作</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><input type="number" min="1" name="tp_tier_price_count" class="tp-matrix-input" value="<?php echo esc_attr( $tier_price_count ); ?>" placeholder="输入数量"></td>
										<td><input type="number" step="0.01" min="0" name="tp_tier_price_val" class="tp-matrix-input" value="<?php echo esc_attr( $tier_price_val ); ?>" placeholder="输入价格"></td>
										<td style="text-align:center;">
											<span style="color:#2563eb; cursor:pointer;" onclick="alert('已增加一行阶梯价格');">增加</span>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>

				<!-- 16. 满减价格 -->
				<div class="tp-form-row">
					<label class="tp-form-label">满减价格：</label>
					<div class="tp-form-control-wide">
						<div>
							<label class="tp-radio-label"><input type="radio" name="tp_full_disc_status" value="0" <?php checked( $full_disc_status, '0' ); ?> onchange="jQuery('#tp-full-disc-wrap').slideUp(150);"> 否</label>
							<label class="tp-radio-label"><input type="radio" name="tp_full_disc_status" value="1" <?php checked( $full_disc_status, '1' ); ?> onchange="jQuery('#tp-full-disc-wrap').slideDown(150);"> 是</label>
						</div>
						<div id="tp-full-disc-wrap" style="<?php echo '1' === $full_disc_status ? 'display:block;' : 'display:none;'; ?>">
							<table class="tp-spec-table">
								<thead>
									<tr>
										<th style="width:40%;">满</th>
										<th style="width:40%;">立减</th>
										<th style="width:20%;">操作</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><input type="number" step="0.01" min="0" name="tp_full_disc_min" class="tp-matrix-input" value="<?php echo esc_attr( $full_disc_min ); ?>" placeholder="输入满额"></td>
										<td><input type="number" step="0.01" min="0" name="tp_full_disc_sub" class="tp-matrix-input" value="<?php echo esc_attr( $full_disc_sub ); ?>" placeholder="输入立减金额"></td>
										<td style="text-align:center;">
											<span style="color:#2563eb; cursor:pointer;" onclick="alert('已增加一行满减规则');">增加</span>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>

				<!-- 17. 赠送优币 (消费积分) -->
				<div class="tp-form-row">
					<label class="tp-form-label">赠送优币：</label>
					<div class="tp-form-control">
						<input type="number" min="0" name="tp_reward_points" class="tp-form-input" value="<?php echo esc_attr( $reward_points ); ?>" placeholder="0">
						<div class="tp-form-tip">购买该商品时赠送消费积分数</div>
					</div>
				</div>

				<!-- 18. 赠送等级成长值 -->
				<div class="tp-form-row">
					<label class="tp-form-label">赠送等级成长值：</label>
					<div class="tp-form-control">
						<input type="number" min="0" name="tp_reward_growth" class="tp-form-input" value="<?php echo esc_attr( $reward_growth ); ?>" placeholder="0">
						<div class="tp-form-tip">购买该商品时赠送等级积分数</div>
					</div>
				</div>

				<!-- 19. 优币购买金额 -->
				<div class="tp-form-row" style="margin-bottom:8px;">
					<label class="tp-form-label">优币购买金额：</label>
					<div class="tp-form-control">
						<input type="number" step="0.01" min="0" name="tp_point_limit" class="tp-form-input" value="<?php echo esc_attr( $point_limit ); ?>" placeholder="0.00">
						<div class="tp-form-tip">(此处需填写金额)购买该商品时最多可以使用积分抵扣的金额</div>
					</div>
				</div>
			</div>

			<!-- 区块 4：🛡️ 服务承诺与运费物流 -->
			<div class="tp-form-section">
				<div class="tp-form-section-header">
					<div class="tp-form-section-title">🛡️ 服务承诺与运费物流</div>
					<div class="tp-form-section-desc">履约运费模板、品质退换承诺与前端展位推荐标签</div>
				</div>

				<!-- 20. 运费模板 -->
				<div class="tp-form-row">
					<label class="tp-form-label"><span class="req">*</span>运费模板：</label>
					<div class="tp-form-control">
						<select name="tp_shipping_template" class="tp-form-select">
							<option value="default_free" <?php selected( $shipping_tpl, 'default_free' ); ?>>默认全国顺丰免邮保价模板 (0元)</option>
							<option value="furniture_special" <?php selected( $shipping_tpl, 'furniture_special' ); ?>>大件实木家具专线送装一体模板</option>
							<option value="fragile_crate" <?php selected( $shipping_tpl, 'fragile_crate' ); ?>>易碎陶瓷艺术品定制木架保价模板</option>
						</select>
					</div>
				</div>

				<!-- 21. 服务保证 -->
				<div class="tp-form-row">
					<label class="tp-form-label">服务保证：</label>
					<div class="tp-form-control">
						<label class="tp-check-label">
							<input type="checkbox" name="tp_srv_return" value="1" <?php checked( $srv_return, '1' ); ?>>
							<span>无忧退货</span>
						</label>
						<label class="tp-check-label">
							<input type="checkbox" name="tp_srv_refund" value="1" <?php checked( $srv_refund, '1' ); ?>>
							<span>快速退款</span>
						</label>
						<label class="tp-check-label">
							<input type="checkbox" name="tp_srv_shipping" value="1" <?php checked( $srv_shipping, '1' ); ?>>
							<span>免费包邮</span>
						</label>
					</div>
				</div>

				<!-- 22. 商品推荐 -->
				<div class="tp-form-row">
					<label class="tp-form-label">商品推荐：</label>
					<div class="tp-form-control">
						<label class="tp-check-label">
							<input type="checkbox" name="tp_is_new" value="1" <?php checked( $is_new, '1' ); ?>>
							<span>新品</span>
						</label>
						<label class="tp-check-label">
							<input type="checkbox" name="tp_hot" value="1" <?php checked( $hot, '1' ); ?>>
							<span>推荐</span>
						</label>
					</div>
				</div>

				<!-- 23. 预告商品 -->
				<div class="tp-form-row" style="margin-bottom:8px;">
					<label class="tp-form-label">预告商品：</label>
					<div class="tp-form-control">
						<label class="tp-switch">
							<input type="checkbox" name="tp_preview_status" value="1" <?php checked( $preview_status, '1' ); ?>>
							<span class="tp-slider"></span>
						</label>
						<div class="tp-form-tip">如果设置为预告商品，商品上架和商品推荐不可用。</div>
					</div>
				</div>
			</div>

			<!-- 区块 5：🔍 SEO 搜索与运营备忘 -->
			<div class="tp-form-section">
				<div class="tp-form-section-header">
					<div class="tp-form-section-title">🔍 SEO 搜索与运营备忘</div>
					<div class="tp-form-section-desc">搜索引擎收录元标签、站内全局搜索词与商家内部备注</div>
				</div>

				<!-- 24. 详细页标题 -->
				<div class="tp-form-row">
					<label class="tp-form-label">详细页标题：</label>
					<div class="tp-form-control">
						<input type="text" name="tp_seo_title" class="tp-form-input" value="<?php echo esc_attr( $seo_title ); ?>" placeholder="SEO Title">
					</div>
				</div>

				<!-- 25. 详细页描述 -->
				<div class="tp-form-row">
					<label class="tp-form-label">详细页描述：</label>
					<div class="tp-form-control">
						<input type="text" name="tp_seo_desc" class="tp-form-input" value="<?php echo esc_attr( $seo_desc ); ?>" placeholder="SEO Description">
					</div>
				</div>

				<!-- 26. 商品关键词 -->
				<div class="tp-form-row">
					<label class="tp-form-label">商品关键词：</label>
					<div class="tp-form-control">
						<input type="text" name="tp_seo_keywords" class="tp-form-input" value="<?php echo esc_attr( $seo_keywords ); ?>" placeholder="如: 天然亚麻四件套 侘寂粗陶 极简黑胡桃">
						<div class="tp-form-tip">商品关键词请用空格分隔；有两个功能，一是可以作为站内关键词查询，在前台搜索框输入关键词后，能够搜索到该商品；二是作为搜索引擎收录使用。</div>
					</div>
				</div>

				<!-- 27. 商品备注 -->
				<div class="tp-form-row" style="margin-bottom:8px;">
					<label class="tp-form-label">商品备注：</label>
					<div class="tp-form-control-wide">
						<textarea name="tp_admin_note" class="tp-form-textarea" placeholder="商家内部运营备忘记录，仅后台可见..."><?php echo esc_textarea( $admin_note ); ?></textarea>
					</div>
				</div>
			</div>

			<!-- 步骤二流转按钮 -->
			<div class="tp-wizard-footer-bar">
				<button type="button" class="tp-btn-wizard-prev" onclick="tpGoToStep(1);">
					上一步，选择商品分类
				</button>
				<button type="button" class="tp-btn-wizard-next" onclick="tpValidateAndGoToStep(3);">
					下一步，填写商品属性与详情 ➔
				</button>
			</div>

		</div>

		<!-- ========================================== -->
		<!-- 🔵 步骤三：商品属性与详情 (Step 3: Specs) -->
		<!-- ========================================== -->
		<div id="tp-step-pane-3" class="tp-wizard-card" style="display:none;">

			<!-- 1. 属性类别 -->
			<div class="tp-form-row">
				<label class="tp-form-label">属性类别：</label>
				<div class="tp-form-control">
					<select name="tp_attr_type" id="tp_attr_type" class="tp-form-select">
						<?php
						$prod_types = function_exists( 'tp_get_product_types' ) ? tp_get_product_types() : array();
						if ( ! empty( $prod_types ) ) :
							foreach ( $prod_types as $idx => $pt ) :
								$pt_name = $pt['name'];
								$is_selected = ( $attr_type === $pt_name || ( ( empty( $attr_type ) || 'lifestyle' === $attr_type ) && 0 === $idx ) );
								?>
								<option value="<?php echo esc_attr( $pt_name ); ?>" <?php selected( $is_selected, true ); ?>>
									<?php echo esc_html( $pt_name ); ?> (含 <?php echo intval( $pt['attr_count'] ?? 0 ); ?> 规格属性 / <?php echo intval( $pt['param_count'] ?? 0 ); ?> 技术参数)
								</option>
								<?php
							endforeach;
						else :
							?>
							<option value="通用" <?php selected( $attr_type, '通用' ); ?>>通用标准品类</option>
						<?php endif; ?>
					</select>
				</div>
			</div>

			<!-- 2. 商品规格复选卡片 -->
			<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:20px 24px; margin-bottom:24px;">
				<div style="font-size:13.5px; font-weight:700; color:#0f172a; margin-bottom:14px; display:flex; justify-content:space-between; align-items:center;">
					<div><span style="color:#ef4444;">*</span> 多规格设置 (SKU Specifications)：</div>
					<span style="font-size:12px; color:#64748b; font-weight:normal;">勾选或增加不同规格，系统自动生成笛卡尔积价格库存矩阵</span>
				</div>

				<!-- 规格/型号组 -->
				<div style="display:flex; align-items:center; margin-bottom:14px; flex-wrap:wrap; gap:8px;">
					<span style="width:80px; font-size:13px; color:#475569; text-align:right; font-weight:600;">规格/型号：</span>
					<div id="tp-specs-sizes" style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
						<?php 
						$all_sizes = array( '标准单件', '两件套 (优惠)', '豪华四件套', '定制尺寸' );
						$cur_sizes = $saved_specs['sizes'] ?? array('标准单件', '两件套 (优惠)');
						foreach ( $all_sizes as $sz ) :
							$checked = in_array( $sz, $cur_sizes, true );
						?>
							<label class="tp-check-label" style="margin-right:0;">
								<input type="checkbox" value="<?php echo esc_attr( $sz ); ?>" <?php checked( $checked, true ); ?> onchange="tpRecalculateSkuMatrix();">
								<span><?php echo esc_html( $sz ); ?></span>
								<a href="javascript:void(0);" onclick="jQuery(this).parent().remove(); tpRecalculateSkuMatrix();" style="color:#2563eb; font-size:11px; margin-left:2px; text-decoration:none;">删除</a>
							</label>
						<?php endforeach; ?>
					</div>
					<div style="display:inline-flex; align-items:center; gap:6px; margin-left:12px;">
						<input type="text" id="tp-new-size-input" class="tp-form-input" placeholder="新增规格项" style="width:110px; height:30px; font-size:12px;">
						<button type="button" class="button button-small" onclick="tpAddNewSizeSpec();" style="height:30px; line-height:28px;">增加</button>
					</div>
				</div>

				<!-- 颜色/款式组 -->
				<div style="display:flex; align-items:center; margin-bottom:6px; flex-wrap:wrap; gap:8px;">
					<span style="width:80px; font-size:13px; color:#475569; text-align:right; font-weight:600;">颜色/款式：</span>
					<div id="tp-specs-colors" style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
						<?php 
						$all_colors = array( '原生燕麦色', '自然亚麻白', '雾霾蓝', '质朴炭灰', '经典原木' );
						$cur_colors = $saved_specs['colors'] ?? array('原生燕麦色', '自然亚麻白');
						foreach ( $all_colors as $cl ) :
							$checked = in_array( $cl, $cur_colors, true );
						?>
							<label class="tp-check-label" style="margin-right:0;">
								<input type="checkbox" value="<?php echo esc_attr( $cl ); ?>" <?php checked( $checked, true ); ?> onchange="tpRecalculateSkuMatrix();">
								<span><?php echo esc_html( $cl ); ?></span>
								<a href="javascript:void(0);" onclick="jQuery(this).parent().remove(); tpRecalculateSkuMatrix();" style="color:#2563eb; font-size:11px; margin-left:2px; text-decoration:none;">删除</a>
							</label>
						<?php endforeach; ?>
					</div>
					<div style="display:inline-flex; align-items:center; gap:6px; margin-left:12px;">
						<input type="text" id="tp-new-color-input" class="tp-form-input" placeholder="新增颜色项" style="width:110px; height:30px; font-size:12px;">
						<button type="button" class="button button-small" onclick="tpAddNewColorSpec();" style="height:30px; line-height:28px;">增加</button>
					</div>
				</div>
			</div>

			<!-- 3. SKU 笛卡尔积自动生成矩阵表格 -->
			<div style="margin-bottom:28px;">
				<table class="tp-spec-table" id="tp-sku-matrix-table">
					<thead>
						<tr>
							<th style="width:15%;">规格/型号</th>
							<th style="width:15%;">颜色/款式</th>
							<th style="width:16%;"><span style="color:#ef4444;">*</span> 销售价格 ($)</th>
							<th style="width:15%;"><span style="color:#ef4444;">*</span> 商品库存</th>
							<th style="width:15%;"><span style="color:#ef4444;">*</span> 库存预警值</th>
							<th style="width:15%;">SKU编号</th>
							<th style="width:9%;">操作</th>
						</tr>
					</thead>
					<tbody id="tp-sku-matrix-tbody">
						<!-- JS 动态渲染笛卡尔积表格行 -->
					</tbody>
				</table>

				<div style="display:flex; align-items:center; justify-content:space-between; margin-top:12px; flex-wrap:wrap; gap:12px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:10px 14px;">
					<div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
						<span style="font-size:12.5px; font-weight:700; color:#1e293b;">⚡ 批量设置:</span>
						<div style="display:inline-flex; align-items:center; gap:4px;">
							<input type="number" step="0.01" min="0" id="tp-batch-price-input" placeholder="售价 $" style="width:90px; height:28px; font-size:12px; padding:0 6px; border:1px solid #cbd5e1; border-radius:4px;">
							<button type="button" class="button button-small" onclick="tpBatchApplyPrice();" style="height:28px; line-height:26px;">应用价格</button>
						</div>
						<div style="display:inline-flex; align-items:center; gap:4px; margin-left:4px;">
							<input type="number" min="0" id="tp-batch-stock-input" placeholder="库存" style="width:80px; height:28px; font-size:12px; padding:0 6px; border:1px solid #cbd5e1; border-radius:4px;">
							<button type="button" class="button button-small" onclick="tpBatchApplyStock();" style="height:28px; line-height:26px;">应用库存</button>
						</div>
						<button type="button" class="tp-btn-brand-solid" onclick="tpBatchFillMatrix();" style="height:28px; line-height:26px; padding:0 12px; font-size:12px;">一键同步基础售价与库存</button>
						<button type="button" class="button" onclick="tpRecalculateSkuMatrix();" style="height:28px; line-height:26px; font-size:12px;">刷新重置列表</button>
					</div>
					<span style="font-size:11.5px; color:#64748b;">💡 支持每行独立设定；批量应用可一键覆盖所有行</span>
				</div>
			</div>

			<!-- 4. 规格属性项的排序展示 -->
			<div id="tp-spec-sort-section" style="margin-bottom:28px; background:#fafafa; border:1px solid #e2e8f0; border-radius:6px; padding:14px 18px;">
				<div style="font-size:12.5px; font-weight:700; color:#334155; margin-bottom:10px;">规格显示顺序与前台展示：</div>
				<div style="display:flex; gap:24px; flex-wrap:wrap;">
					<div style="flex:1; min-width:240px;">
						<div style="font-size:12px; color:#64748b; margin-bottom:6px;">规格型号排序：</div>
						<div id="tp-spec-size-sort-rows" style="display:flex; gap:12px; flex-wrap:wrap;"></div>
					</div>
					<div style="flex:1; min-width:240px;">
						<div style="font-size:12px; color:#64748b; margin-bottom:6px;">颜色款式排序：</div>
						<div id="tp-spec-color-sort-rows" style="display:flex; gap:12px; flex-wrap:wrap;"></div>
					</div>
				</div>
			</div>

			<!-- 5. 材质规格、工坊产地与售后服务 (1:1 深度贯通 TradePro 前台 PDP 详情手风琴) -->
			<div style="margin-bottom:30px;">
				<div style="font-size:14px; font-weight:700; color:#0f172a; margin-bottom:12px; display:flex; align-items:center; justify-content:space-between;">
					<span>📐 商品工坊参数与规格清单 (PDP Accordion Specifications)</span>
					<span style="font-size:12px; color:#2563eb; font-weight:600;">1:1 贯通前台详情页 01 DETAILS、02 CARE、03 SHIPPING</span>
				</div>
				<table class="tp-spec-table">
					<thead>
						<tr>
							<th style="width:22%; text-align:right; padding-right:16px;">参数项目</th>
							<th style="text-align:left; padding-left:16px;">录入内容 (直接展示于前台手风琴折叠面板)</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td style="text-align:right; font-weight:600; padding-right:16px;"><span style="color:#ef4444;">*</span> 材质与工艺认证</td>
							<td>
								<input type="text" name="tp_materials" class="tp-form-input" value="<?php echo esc_attr( $materials ); ?>" placeholder="如: 100% 法国纯正天然原生亚麻 (French Flax) / 160 GSM 织造">
							</td>
						</tr>
						<tr>
							<td style="text-align:right; font-weight:600; padding-right:16px;">匠人工坊与产地</td>
							<td>
								<input type="text" name="tp_origin" class="tp-form-input" value="<?php echo esc_attr( $origin ); ?>" placeholder="如: 葡萄牙马查多百年家族纺织工坊 (The Machado Linen Mill)">
							</td>
						</tr>
						<tr>
							<td style="text-align:right; font-weight:600; padding-right:16px;">规格尺寸说明</td>
							<td>
								<textarea name="tp_dimensions" class="tp-form-textarea" style="height:65px;" placeholder="如: Flat Sheet: 98&quot;x86&quot; / Fitted Sheet: 73&quot;x52&quot;x15&quot; / 枕套: 20&quot;x27&quot;"><?php echo esc_textarea( $dimensions ); ?></textarea>
							</td>
						</tr>
						<tr>
							<td style="text-align:right; font-weight:600; padding-right:16px;">包含包装清单</td>
							<td>
								<textarea name="tp_includes" class="tp-form-textarea" style="height:65px;" placeholder="如: 1×平纹经典床单 + 1×深槽床笠 + 2×信封枕套 + 1×纯亚麻收纳袋"><?php echo esc_textarea( $includes ); ?></textarea>
							</td>
						</tr>
						<tr>
							<td style="text-align:right; font-weight:600; padding-right:16px;">日常洗护保养指南</td>
							<td>
								<textarea name="tp_care" class="tp-form-textarea" style="height:65px;" placeholder="如: 支持冷水机洗轻柔模式，中性洗衣液，低温烘干；天然亚麻自然微褶皱自带随性美感，无需频繁熨烫。"><?php echo esc_textarea( $care ); ?></textarea>
							</td>
						</tr>
						<tr>
							<td style="text-align:right; font-weight:600; padding-right:16px;">物流配送与售后承诺</td>
							<td>
								<textarea name="tp_shipping" class="tp-form-textarea" style="height:65px;" placeholder="如: 顺丰特快全程全额保价免邮直达，现货 48 小时出库；享受 30 天安心试用无忧退换货服务 ($0 重新入库费)。"><?php echo esc_textarea( $shipping ); ?></textarea>
							</td>
						</tr>
					</tbody>
				</table>
			</div>

			<!-- 6. 🖼️ 商品相册与封面主图 (5 位标准展位，双栏协同高奢布局) -->
			<div class="tp-gallery-section">
				<div class="tp-form-section-header" style="display:flex; justify-content:space-between; align-items:center;">
					<div>
						<div class="tp-form-section-title">🖼️ 商品相册与封面主图 (Product Gallery)</div>
						<div class="tp-form-section-desc">标准 5 位主展位 · 展位 1 自动同步为全站商品封面大图，建议尺寸 800×800px 正方形</div>
					</div>
					<div style="display:flex; align-items:center; gap:8px;">
						<button type="button" class="tp-btn-brand-solid" id="js-tp-btn-upload-gallery" style="height:32px; font-size:12px; padding:0 14px;">
							➕ 批量添加图片
						</button>
						<button type="button" class="tp-btn-preset" id="js-tp-btn-clear-gallery" onclick="tpClearGallery();" style="height:32px; font-size:12px; color:#ef4444; border-color:#fecaca; background:#fff; <?php echo empty( array_filter( $gallery_urls ?: array() ) ) ? 'display:none;' : ''; ?>">
							🗑️ 清空相册
						</button>
					</div>
				</div>

				<div class="tp-gallery-body">
					<!-- 左侧：5 位标准展位网格 -->
					<div class="tp-gallery-main">
						<div class="tp-gallery-grid" id="tp-gallery-slots-row">
							<?php for ( $i = 0; $i < 5; $i++ ) : 
								$slot_url = $gallery_urls[ $i ] ?? '';
								$is_main = ( 0 === $i );
								$badge_txt = $is_main ? '★ 封面主图' : ( '展位 ' . ( $i + 1 ) );
								$hint_txt = $is_main ? '商品首屏大图' : ( 1 === $i ? '细节特写' : ( 2 === $i ? '多角度视图' : ( 3 === $i ? '场景使用' : '包装/质检' ) ) );
							?>
								<div class="tp-gallery-slot-box <?php echo ! empty( $slot_url ) ? 'has-image' : 'is-empty'; ?> <?php echo $is_main ? 'is-main-slot' : ''; ?>" id="tp-gallery-slot-<?php echo $i; ?>" data-slot-idx="<?php echo $i; ?>">
									<?php if ( ! empty( $slot_url ) ) : ?>
										<div class="tp-gallery-slot-content">
											<span class="tp-slot-badge <?php echo $is_main ? 'tp-badge-main' : ''; ?>"><?php echo esc_html( $badge_txt ); ?></span>
											<img class="tp-slot-img" src="<?php echo esc_url( $slot_url ); ?>">
											<div class="tp-slot-overlay">
												<?php if ( ! $is_main ) : ?>
													<button type="button" class="tp-slot-btn" onclick="event.stopPropagation(); tpSetMainGallery(<?php echo $i; ?>);" title="设为封面主图">★ 设为主图</button>
												<?php endif; ?>
												<button type="button" class="tp-slot-btn" onclick="event.stopPropagation(); tpOpenSingleSlotUploader(<?php echo $i; ?>);" title="更换该展位图片">🔄 更换</button>
												<button type="button" class="tp-slot-btn tp-slot-btn-danger" onclick="event.stopPropagation(); tpRemoveGallery(<?php echo $i; ?>);" title="移除此图片">🗑️ 移除</button>
											</div>
										</div>
									<?php else : ?>
										<div class="tp-gallery-slot-placeholder" onclick="tpOpenSingleSlotUploader(<?php echo $i; ?>);">
											<span class="tp-slot-badge <?php echo $is_main ? 'tp-badge-main-empty' : ''; ?>"><?php echo esc_html( $badge_txt ); ?></span>
											<svg class="tp-slot-icon" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
											<span class="tp-slot-add-text">+ 点击上传</span>
											<span class="tp-slot-hint"><?php echo esc_html( $hint_txt ); ?></span>
										</div>
									<?php endif; ?>
								</div>
							<?php endfor; ?>
						</div>
					</div>

					<!-- 右侧：前台列表展示卡片模拟看板 -->
					<div class="tp-gallery-sidebar">
						<div class="tp-gallery-sidebar-title">
							<span>📱 前台展示效果模拟</span>
							<span style="font-size:11px; color:#2563eb; background:#eff6ff; padding:1px 6px; border-radius:3px; font-weight:600;">展位 1 实时联动</span>
						</div>
						<div class="tp-pdp-mini-card">
							<div class="tp-pdp-mini-img-wrap" id="tp-gallery-pdp-cover">
								<?php if ( ! empty( $gallery_urls[0] ) ) : ?>
									<img class="tp-pdp-mini-img" src="<?php echo esc_url( $gallery_urls[0] ); ?>">
								<?php else : ?>
									<div style="text-align:center; color:#94a3b8; font-size:11px;">
										<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
										<div>等待添加封面主图</div>
									</div>
								<?php endif; ?>
							</div>
							<div class="tp-pdp-mini-info">
								<div class="tp-pdp-mini-title" id="tp-gallery-pdp-title"><?php echo esc_html( $product_title ?: '商品主标题' ); ?></div>
								<div style="display:flex; justify-content:space-between; align-items:center; margin-top:4px;">
									<div class="tp-pdp-mini-price" id="tp-gallery-pdp-price">$<?php echo esc_html( $price ?: '0.00' ); ?></div>
									<span style="font-size:10px; background:#eff6ff; color:#2563eb; padding:1px 5px; border-radius:3px; font-weight:600;">现货包邮</span>
								</div>
							</div>
						</div>
						<div style="font-size:11px; color:#64748b; line-height:1.5; margin-top:10px; background:#ffffff; border:1px solid #f1f5f9; border-radius:6px; padding:8px 10px;">
							⭐ <strong>规范建议：</strong>封面主图建议使用纯色白底或高质感场景构图，直接决定全站瀑布流及搜索列表中的曝光点击率。
						</div>
					</div>
				</div>

				<div class="tp-gallery-footer-bar">
					<div style="display:flex; align-items:center; gap:8px;">
						<span style="color:#2563eb; font-weight:700;">💡 操作指引：</span>
						<span>点击任意空白展位直接选图上传；悬停已有图片可快捷「设为主图」、「更换」或「删除」；展位 1 自动同步为全站封面。</span>
					</div>
					<div style="color:#94a3b8; font-size:11.5px;">
						建议尺寸：800×800px JPG / PNG / WebP 正方形高画质
					</div>
				</div>
			</div>

			<!-- 7. 商品详情下半部双模式选择器 (1:1 恢复之前的智能自适应 vs 模块化定制 2种方式) -->
			<div style="margin-top:32px;">
				<div style="display:flex; justify-content:space-between; align-items:center; background:#f8fafc; border:1px solid #cbd5e1; border-radius:6px; padding:12px 18px; margin-bottom:16px;">
					<div style="display:flex; align-items:center; gap:20px; flex-wrap:wrap;">
						<span style="font-size:13.5px; font-weight:700; color:#0f172a;">📖 商品下半部详情排版模式：</span>
						<label class="tp-radio-label" style="margin-right:0;">
							<input type="radio" name="tp_detail_mode" value="classic" <?php checked( $detail_mode, 'classic' ); ?> onchange="tpToggleDetailMode('classic');">
							<span>方式一：智能自适应图文模式 (Classic)</span>
						</label>
						<label class="tp-radio-label" style="margin-right:0;">
							<input type="radio" name="tp_detail_mode" value="modular" <?php checked( $detail_mode, 'modular' ); ?> onchange="tpToggleDetailMode('modular');">
							<span>方式二：高奢模块化定制模式 (Modular)</span>
						</label>
					</div>
					<!-- 模块化模式下的快捷添加按钮 -->
					<div id="tp-modular-actions" style="<?php echo 'modular' === $detail_mode ? 'display:flex;' : 'display:none;'; ?> gap:8px; flex-wrap:wrap; align-items:center;">
						<button type="button" class="tp-btn-brand-solid" onclick="tpConsoleAddModule('highlights');">+ 卖点网格 (3-Grid)</button>
						<button type="button" class="tp-btn-brand-solid" onclick="tpConsoleAddModule('hero_story');">+ 工坊故事海报</button>
						<button type="button" class="tp-btn-brand-solid" onclick="tpConsoleAddModule('image_banner');">+ 全宽大图海报</button>
						<button type="button" class="tp-btn-brand-solid" onclick="tpConsoleAddModule('dual_image');">+ 双图并排画报</button>
					</div>
				</div>

				<!-- 方式一：智能自适应图文编辑器容器 (Classic) -->
				<div id="tp-detail-classic-box" style="<?php echo 'modular' === $detail_mode ? 'display:none;' : 'display:block;'; ?>">
					<div class="tp-detail-tabs-header">
						<div style="display:flex; gap:4px;">
							<button type="button" class="tp-detail-tab-btn active" id="tp-tab-pc" onclick="tpSwitchDetailTab('pc');">电脑端详情</button>
							<button type="button" class="tp-detail-tab-btn" id="tp-tab-mobile" onclick="tpSwitchDetailTab('mobile');">移动端详情</button>
						</div>
						<div style="display:flex; align-items:center; gap:16px; font-size:12.5px; padding-bottom:6px;">
							<a href="javascript:void(0);" id="js-tp-detail-add-media" style="color:#2563eb; text-decoration:none; font-weight:600;">
								<span class="dashicons dashicons-admin-media" style="vertical-align:middle; font-size:15px;"></span> 从媒体库插入图片
							</a>
							<span style="font-size:12px; color:#94a3b8;">移动端将自动响应式适配，保持排版一致</span>
						</div>
					</div>

					<!-- 挂载点：富文本编辑器将无缝移入此处，消除断层 -->
					<div id="tp-editor-mount"></div>

					<!-- 移动端详情模拟预览容器 (默认隐藏) -->
					<div id="tp-mobile-preview-box" style="display:none; background:#f8fafc; border:1px solid #cbd5e1; border-top:none; padding:28px; text-align:center;">
						<div style="display:inline-block; width:340px; background:#ffffff; border-radius:32px; box-shadow:0 12px 30px rgba(0,0,0,0.1); padding:16px 14px; text-align:left; border:8px solid #1e293b;">
							<div style="text-align:center; font-size:11px; color:#94a3b8; margin-bottom:10px;">● ● ● TradePro Mobile PDP</div>
							<div style="height:220px; background:#f1f5f9; border-radius:12px; display:flex; align-items:center; justify-content:center; overflow:hidden;" id="tp-mobile-cover-preview">
								<?php if ( ! empty( $gallery_urls[0] ) ) : ?>
									<img src="<?php echo esc_url( $gallery_urls[0] ); ?>" style="width:100%; height:100%; object-fit:cover;">
								<?php else : ?>
									<span style="font-size:12px; color:#94a3b8;">暂未设置主图</span>
								<?php endif; ?>
							</div>
							<div style="padding:12px 4px 6px;">
								<div style="font-size:14.5px; font-weight:700; color:#0f172a;" id="tp-mobile-title-preview"><?php echo esc_html( $product_title ?: '商品名称' ); ?></div>
								<div style="font-size:17px; font-weight:800; color:#2563eb; margin-top:4px;" id="tp-mobile-price-preview">$<?php echo esc_html( $price ?: '0.00' ); ?></div>
								<p style="font-size:12px; color:#64748b; line-height:1.5; margin-top:8px;" id="tp-mobile-intro-preview"><?php echo esc_html( $intro ?: '商品介绍内容' ); ?></p>
							</div>
						</div>
					</div>
				</div>

				<!-- 方式二：高奢模块化手动定制容器 (Modular) -->
				<div id="tp-detail-modular-box" style="<?php echo 'modular' === $detail_mode ? 'display:block;' : 'display:none;'; ?>">
					<div id="tp-console-modules-list" style="display:flex; flex-direction:column; gap:16px; margin-bottom:16px;">
						<?php
						if ( ! empty( $modules ) ) {
							foreach ( $modules as $m_idx => $m_data ) {
								tp_render_console_single_module( $m_idx, $m_data );
							}
						}
						?>
					</div>

					<!-- 底部快捷追加模块工具栏 -->
					<div style="background:#f8fafc; border:2px dashed #cbd5e1; border-radius:8px; padding:16px 20px; text-align:center; margin-bottom:18px;">
						<div style="font-size:13px; font-weight:700; color:#334155; margin-bottom:10px;">➕ 在下方追加新排版模块：</div>
						<div style="display:inline-flex; gap:10px; flex-wrap:wrap; justify-content:center;">
							<button type="button" class="tp-btn-brand-solid" onclick="tpConsoleAddModule('highlights');">+ 卖点网格 (3-Grid)</button>
							<button type="button" class="tp-btn-brand-solid" onclick="tpConsoleAddModule('hero_story');">+ 工坊故事海报</button>
							<button type="button" class="tp-btn-brand-solid" onclick="tpConsoleAddModule('image_banner');">+ 全宽大图海报</button>
							<button type="button" class="tp-btn-brand-solid" onclick="tpConsoleAddModule('dual_image');">+ 双图并排画报</button>
						</div>
					</div>
					<div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:6px; padding:12px 16px; font-size:12.5px; color:#1e40af; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px;">
						<div>
							💡 <strong>所见即所得可视化排版提示：</strong>点击图片框可直接选择/上传图片；按住“<span style="font-size:14px; font-weight:bold;">⠿</span>”手柄可自由拖拽模块或卡片；点击右上角【▲ 上移】【▼ 下移】或【◀】【▶】也可快速调整排版顺序。
						</div>
					</div>
					<input type="hidden" name="tp_detail_modules_json" id="tp-console-modules-json" value="<?php echo esc_attr( $modules_json ); ?>">
				</div>
			</div>

			<!-- 步骤三底部操作栏 (一体化整合于卡片底部) -->
			<div class="tp-wizard-footer-bar" id="tp-step-3-footer">
				<button type="button" class="tp-btn-wizard-prev" onclick="tpGoToStep(2);">
					上一步，填写商品信息
				</button>
				<button type="button" class="tp-btn-wizard-next" onclick="tpSubmitProductForm();">
					💾 完成，提交保存商品
				</button>
			</div>

		</div>

	</div>

	<!-- 🌟 全局最下方吸底固定操作栏 (Sticky Bottom Action Bar) -->
	<div class="tp-sticky-bottom-bar" id="tp-sticky-bottom-bar">
		<div class="tp-bottom-bar-inner">
			<!-- 1. 销售状态单选组 (完全移至最底部，仅在第 3 步出现) -->
			<div class="tp-bottom-status-group" id="tp-bottom-status-group" style="<?php echo 3 === $initial_step ? 'display:flex;' : 'display:none;'; ?>">
				<span style="font-size:12.5px; font-weight:700; color:#0f172a; margin-right:4px;">商品发布状态：</span>
				<label class="tp-bottom-status-radio <?php echo $is_on_sale ? 'is-active-pub' : ''; ?>" id="js-tp-lbl-publish">
					<input type="radio" name="tp_custom_post_status" value="publish" <?php checked( $is_on_sale, true ); ?> onchange="tpUpdateProductStatus('publish');">
					<span>🟢 立即上架销售 (在售)</span>
				</label>
				<label class="tp-bottom-status-radio <?php echo ! $is_on_sale ? 'is-active-draft' : ''; ?>" id="js-tp-lbl-draft">
					<input type="radio" name="tp_custom_post_status" value="draft" <?php checked( ! $is_on_sale, true ); ?> onchange="tpUpdateProductStatus('draft');">
					<span>🟡 暂存仓库下架 (待售)</span>
				</label>
				<span class="tp-bottom-status-tip">
					💡 在售前台公开展示并支持下单；待售仅管理员在后台可见。
				</span>
			</div>

			<!-- 2. 右侧操作动作组 -->
			<div class="tp-bottom-actions-group">
				<?php
				$delete_url  = get_delete_post_link( $post_id );
				$preview_url = get_permalink( $post_id );
				if ( ! empty( $delete_url ) && 'auto-draft' !== $post->post_status ) :
				?>
					<a href="<?php echo esc_url( $delete_url ); ?>" class="tp-bottom-trash-btn" onclick="return confirm('确定要将该商品移动至回收站吗？');">
						<span class="dashicons dashicons-trash" style="font-size:14px; line-height:28px;"></span> 移动至回收站
					</a>
				<?php endif; ?>

				<?php if ( $is_on_sale && $preview_url ) : ?>
					<a href="<?php echo esc_url( $preview_url ); ?>" target="_blank" class="tp-bottom-preview-btn">
						<span class="dashicons dashicons-external" style="font-size:14px; line-height:28px;"></span> 查看前台详情
					</a>
				<?php endif; ?>

				<!-- 上一步动态按钮 -->
				<button type="button" class="tp-bottom-step-btn" id="tp-bottom-prev-btn" style="<?php echo 1 === $initial_step ? 'display:none;' : 'display:inline-flex;'; ?>" onclick="tpGoToStep(tpCurrentStep - 1);">
					← 上一步
				</button>

				<!-- 下一步动态按钮 -->
				<button type="button" class="tp-bottom-step-btn tp-bottom-step-next" id="tp-bottom-next-btn" style="<?php echo 3 === $initial_step ? 'display:none;' : 'display:inline-flex;'; ?>" onclick="tpHandleBottomNext();">
					下一步 ➔
				</button>

				<!-- 核心保存并发布商品按钮 (仅在第 3 步出现) -->
				<button type="button" class="tp-bottom-submit-btn" id="tp-bottom-submit-btn" style="<?php echo 3 === $initial_step ? 'display:inline-flex;' : 'display:none;'; ?>" onclick="tpSubmitProductForm();">
					<span class="dashicons dashicons-saved" style="font-size:16px; line-height:36px; margin-right:4px;"></span>
					<span id="js-tp-bottom-submit-label"><?php echo $is_on_sale ? '保存并发布商品' : '保存至仓库草稿'; ?></span>
				</button>
			</div>
		</div>
	</div>

	<!-- 隐藏 JSON 数据载体 -->
	<input type="hidden" name="tp_sku_matrix_json" id="tp_sku_matrix_json" value="<?php echo esc_attr( json_encode( $sku_matrix ) ); ?>">
	<input type="hidden" name="tp_gallery_urls_json" id="tp-console-gallery-json" value="<?php echo esc_attr( json_encode( array_values( $gallery_urls ) ) ); ?>">
	<input type="hidden" name="tp_specs_json" id="tp_specs_json" value="<?php echo esc_attr( json_encode( $saved_specs ) ); ?>">

	<?php
}
add_action( 'edit_form_after_title', 'tp_render_product_master_console' );

/**
 * 辅助渲染单个已有可视化模块
 */
function tp_render_console_single_module( $idx, $m ) {
	$type = $m['type'] ?? '';
	$id_attr = 'mod_old_' . $idx;

	if ( 'highlights' === $type ) :
		$items = $m['items'] ?? array();
		$ratios = ! empty( $m['ratios'] ) && is_array( $m['ratios'] ) && count( $m['ratios'] ) === 3
			? array_map( 'floatval', $m['ratios'] )
			: array( 33.33, 33.34, 33.33 );
		$ratios_json = esc_attr( wp_json_encode( $ratios ) );
		$grid_style = 'grid-template-columns:' . $ratios[0] . 'fr ' . $ratios[1] . 'fr ' . $ratios[2] . 'fr;';
		$disp_text = round( $ratios[0] ) . '% : ' . round( $ratios[1] ) . '% : ' . round( $ratios[2] ) . '%';
		?>
		<div class="tp-module-card" data-module-type="highlights" id="<?php echo esc_attr( $id_attr ); ?>" data-tp-ratios="<?php echo $ratios_json; ?>">
			<div class="tp-module-header">
				<div style="display:flex; align-items:center; gap:8px;">
					<span class="tp-drag-handle" title="按住上下拖拽调整模块顺序">⠿ 拖拽模块</span>
					<strong style="color:#0f172a; font-size:13.5px;">三大核心卖点网格 (3-Grid Highlights)</strong>
					<span style="font-size:11px; color:#2563eb; background:#eff6ff; padding:2px 7px; border-radius:3px; font-weight:600;">内含卡片支持拖拽调宽与换位</span>
				</div>
				<div style="display:flex; align-items:center; gap:6px;">
					<button type="button" class="tp-btn-icon-move js-tp-module-up" title="向上移动模块">▲ 上移</button>
					<button type="button" class="tp-btn-icon-move js-tp-module-down" title="向下移动模块">▼ 下移</button>
					<button type="button" class="tp-btn-icon-delete js-tp-module-delete" title="删除该模块">🗑️ 删除</button>
				</div>
			</div>

			<!-- 宽度比例与快捷预设工具栏 -->
			<div class="tp-grid-ratio-toolbar">
				<div style="display:flex; align-items:center; gap:8px;">
					<span style="font-size:12px; font-weight:600; color:#475569;">📏 卡片宽度比例：</span>
					<span class="tp-ratio-display"><?php echo esc_html( $disp_text ); ?></span>
					<span style="font-size:11px; color:#94a3b8;">（左右拖拽卡片间分割线可无级微调，总宽始终保持100%）</span>
				</div>
				<div style="display:flex; align-items:center; gap:5px;">
					<span style="font-size:11px; color:#64748b; margin-right:2px;">快捷预设:</span>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[33.33, 33.34, 33.33]" title="均等三列">1:1:1 均等</button>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[50, 25, 25]" title="首张卡片占一半，突出核心主卖点">2:1:1 左大</button>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[25, 50, 25]" title="中间卡片占一半，居中焦点">1:2:1 中大</button>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[25, 25, 50]" title="末尾卡片占一半">1:1:2 右大</button>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[40, 30, 30]" title="40%:30%:30% 视觉黄金分割">4:3:3 黄金</button>
				</div>
			</div>

			<div class="tp-highlights-sortable-grid" style="<?php echo esc_attr( $grid_style ); ?>">
				<?php for ( $i = 0; $i < 3; $i++ ) : 
					$it = $items[$i] ?? array();
					$num = $i + 1;
					$img = $it['img'] ?? '';
					$title = $it['title'] ?? '';
					$text = $it['text'] ?? '';
					$pct = round( $ratios[$i] ?? 33.33 );
				?>
					<div class="tp-highlight-grid-col" data-col-idx="<?php echo $i; ?>">
						<div class="tp-col-topbar">
							<span class="tp-col-drag-handle" title="按住左右拖拽卡片调换位置">⠿ 卖点卡片 <?php echo $num; ?><span class="tp-col-pct-tag"><?php echo $pct; ?>%</span></span>
							<div style="display:flex; gap:3px;">
								<button type="button" class="tp-btn-mini-move js-tp-col-left" title="向左移动">◀</button>
								<button type="button" class="tp-btn-mini-move js-tp-col-right" title="向右移动">▶</button>
							</div>
						</div>
						<!-- 可视化图片选框 -->
						<div class="tp-visual-media-box <?php echo ! empty( $img ) ? 'has-image' : 'is-empty'; ?>" style="height:125px;">
							<div class="tp-vmb-placeholder js-tp-vmb-trigger">
								<svg class="tp-vmb-icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8">
									<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>
								</svg>
								<span class="tp-vmb-prompt">📷 点击选择/上传图片</span>
								<span class="tp-vmb-hint">建议 800×800 正方形</span>
							</div>
							<div class="tp-vmb-preview-wrap">
								<img class="tp-vmb-img js-tp-target-preview" src="<?php echo esc_url( $img ); ?>">
								<div class="tp-vmb-overlay">
									<button type="button" class="tp-vmb-btn js-tp-vmb-replace">🔄 更换图片</button>
									<button type="button" class="tp-vmb-btn tp-vmb-btn-danger js-tp-vmb-remove">🗑️ 移除</button>
								</div>
							</div>
							<input type="hidden" class="js-tp-target-input" value="<?php echo esc_attr( $img ); ?>">
						</div>
						<input type="text" class="js-tp-item-title tp-form-input" value="<?php echo esc_attr( $title ); ?>" placeholder="卖点标题 <?php echo $num; ?>" style="height:32px; font-size:12px;">
						<textarea class="js-tp-item-text tp-form-textarea" placeholder="卖点描述 <?php echo $num; ?>..." style="height:55px; font-size:12px; min-height:55px;"><?php echo esc_textarea( $text ); ?></textarea>

						<!-- 仅前两列默认放置右侧拖拽分割条 -->
						<?php if ( $i < 2 ) : ?>
							<div class="tp-col-resizer" data-resizer-idx="<?php echo $i; ?>" title="左右拖动调整卡片宽度比例 (总尺寸100%自适应)">
								<div class="tp-resizer-grip"><span class="tp-resizer-icon">⬌</span></div>
							</div>
						<?php endif; ?>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	<?php elseif ( 'hero_story' === $type ) : 
		$ratios = ! empty( $m['ratios'] ) && is_array( $m['ratios'] ) && count( $m['ratios'] ) === 2
			? array_map( 'floatval', $m['ratios'] )
			: array( 50, 50 );
		$order = $m['order'] ?? 'img_left';
		$ratios_json = esc_attr( wp_json_encode( $ratios ) );
		$grid_style = 'grid-template-columns:' . $ratios[0] . 'fr ' . $ratios[1] . 'fr;';
		$disp_text = round( $ratios[0] ) . '% : ' . round( $ratios[1] ) . '%';
	?>
		<div class="tp-module-card" data-module-type="hero_story" id="<?php echo esc_attr( $id_attr ); ?>" data-tp-ratios="<?php echo $ratios_json; ?>" data-tp-order="<?php echo esc_attr( $order ); ?>">
			<div class="tp-module-header">
				<div style="display:flex; align-items:center; gap:8px;">
					<span class="tp-drag-handle" title="按住上下拖拽调整模块顺序">⠿ 拖拽模块</span>
					<strong style="color:#0f172a; font-size:13.5px;">工坊匠人故事海报 (Hero Story)</strong>
					<span style="font-size:11px; color:#2563eb; background:#eff6ff; padding:2px 7px; border-radius:3px; font-weight:600;">大图画报 + 工坊故事文案</span>
				</div>
				<div style="display:flex; align-items:center; gap:6px;">
					<button type="button" class="tp-btn-icon-move js-tp-module-up" title="向上移动模块">▲ 上移</button>
					<button type="button" class="tp-btn-icon-move js-tp-module-down" title="向下移动模块">▼ 下移</button>
					<button type="button" class="tp-btn-icon-delete js-tp-module-delete" title="删除该模块">🗑️ 删除</button>
				</div>
			</div>

			<!-- 宽度比例与排版控制工具栏 -->
			<div class="tp-grid-ratio-toolbar">
				<div style="display:flex; align-items:center; gap:8px;">
					<span style="font-size:12px; font-weight:600; color:#475569;">📏 图文宽度比例：</span>
					<span class="tp-ratio-display"><?php echo esc_html( $disp_text ); ?></span>
					<span style="font-size:11px; color:#94a3b8;">（左右拖拽中间分割线可无级微调）</span>
				</div>
				<div style="display:flex; align-items:center; gap:5px; flex-wrap:wrap;">
					<span style="font-size:11px; color:#64748b; margin-right:2px;">快捷预设:</span>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[50, 50]" title="图文等宽">1:1 均衡</button>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[60, 40]" title="60%:40% 突出海报大图">6:4 大图</button>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[40, 60]" title="40%:60% 突出叙事文案">4:6 叙事</button>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[70, 30]" title="70%:30% 巨幕画报 + 极简侧栏说明">7:3 宽幅</button>
					<button type="button" class="tp-btn-preset js-tp-hero-swap" style="background:#eff6ff; color:#2563eb; border-color:#bfdbfe; font-weight:600;" title="一键对调海报大图与文案左右位置">
						⇄ <span class="js-tp-hero-swap-text"><?php echo $order === 'img_right' ? '当前：图右文左' : '当前：图左文右'; ?></span>
					</button>
				</div>
			</div>

			<div class="tp-hero-sortable-grid" style="<?php echo esc_attr( $grid_style ); ?>">
				<?php 
				$col_img_html = '
					<div class="tp-hero-col tp-hero-col-img" data-col-idx="0">
						<div class="tp-col-topbar">
							<span class="tp-col-drag-handle" title="按住可拖拽对调位置">⠿ 海报大图 <span class="tp-col-pct-tag">' . round( $ratios[0] ) . '%</span></span>
							<button type="button" class="tp-btn-mini-move js-tp-hero-swap" title="与右侧对调">⇄</button>
						</div>
						<div class="tp-visual-media-box ' . ( ! empty( $m['img'] ) ? 'has-image' : 'is-empty' ) . '" style="height:190px;">
							<div class="tp-vmb-placeholder js-tp-vmb-trigger">
								<svg class="tp-vmb-icon" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
								<span class="tp-vmb-prompt">📷 点击选择/上传海报大图</span>
								<span class="tp-vmb-hint">建议 1200×800 高清横版</span>
							</div>
							<div class="tp-vmb-preview-wrap">
								<img class="tp-vmb-img js-tp-target-preview" src="' . esc_url( $m['img'] ?? '' ) . '">
								<div class="tp-vmb-overlay">
									<button type="button" class="tp-vmb-btn js-tp-vmb-replace">🔄 更换图片</button>
									<button type="button" class="tp-vmb-btn tp-vmb-btn-danger js-tp-vmb-remove">🗑️ 移除</button>
								</div>
							</div>
							<input type="hidden" class="js-tp-target-input m-hero-img" value="' . esc_attr( $m['img'] ?? '' ) . '">
						</div>
						<div class="tp-col-resizer" data-resizer-idx="0" title="左右拖动调整图文宽度比例 (总尺寸100%自适应)">
							<div class="tp-resizer-grip"><span class="tp-resizer-icon">⬌</span></div>
						</div>
					</div>';

				$col_text_html = '
					<div class="tp-hero-col tp-hero-col-text" data-col-idx="1">
						<div class="tp-col-topbar">
							<span class="tp-col-drag-handle" title="按住可拖拽对调位置">⠿ 故事文案 <span class="tp-col-pct-tag">' . round( $ratios[1] ) . '%</span></span>
							<button type="button" class="tp-btn-mini-move js-tp-hero-swap" title="与左侧对调">⇄</button>
						</div>
						<input type="text" class="m-hero-label tp-form-input" value="' . esc_attr( $m['label'] ?? '' ) . '" placeholder="副标签 (如: LOOMED IN PORTUGAL · 欧洲世代工坊)" style="height:32px; font-size:12px;">
						<input type="text" class="m-hero-title tp-form-input" value="' . esc_attr( $m['title'] ?? '' ) . '" placeholder="大标题 (如: THE MACHADO MILL)" style="font-weight:700; height:32px; font-size:13px;">
						<textarea class="m-hero-desc tp-form-textarea" placeholder="故事文案 (叙述产地、工匠技艺与传承故事)..." style="height:90px; font-size:12px; min-height:90px;">' . esc_textarea( $m['desc'] ?? '' ) . '</textarea>
					</div>';

				if ( $order === 'img_right' ) {
					echo $col_text_html . $col_img_html;
				} else {
					echo $col_img_html . $col_text_html;
				}
				?>
			</div>
		</div>
	<?php elseif ( 'image_banner' === $type ) : 
		$banner_ratio  = $m['ratio'] ?? 'auto';
		$banner_height = ! empty( $m['height'] ) ? intval( $m['height'] ) : 220;
		$banner_style  = $m['caption_style'] ?? 'bottom';
	?>
		<div class="tp-module-card" data-module-type="image_banner" id="<?php echo esc_attr( $id_attr ); ?>" data-tp-ratio="<?php echo esc_attr( $banner_ratio ); ?>" data-tp-height="<?php echo esc_attr( $banner_height ); ?>" data-tp-style="<?php echo esc_attr( $banner_style ); ?>">
			<div class="tp-module-header">
				<div style="display:flex; align-items:center; gap:8px;">
					<span class="tp-drag-handle" title="按住上下拖拽调整模块顺序">⠿ 拖拽模块</span>
					<strong style="color:#0f172a; font-size:13.5px;">全宽视觉大图海报 (Full Image Banner)</strong>
					<span style="font-size:11px; color:#2563eb; background:#eff6ff; padding:2px 7px; border-radius:3px; font-weight:600;">通栏跨屏大画报</span>
				</div>
				<div style="display:flex; align-items:center; gap:6px;">
					<button type="button" class="tp-btn-icon-move js-tp-module-up" title="向上移动模块">▲ 上移</button>
					<button type="button" class="tp-btn-icon-move js-tp-module-down" title="向下移动模块">▼ 下移</button>
					<button type="button" class="tp-btn-icon-delete js-tp-module-delete" title="删除该模块">🗑️ 删除</button>
				</div>
			</div>

			<!-- 通栏海报高度与排版控制栏 -->
			<div class="tp-grid-ratio-toolbar">
				<div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
					<span style="font-size:12px; font-weight:600; color:#475569;">📐 画幅比例:</span>
					<button type="button" class="tp-btn-preset js-tp-banner-ratio <?php echo $banner_ratio === '16:9' ? 'is-active' : ''; ?>" data-ratio="16:9" title="16:9 经典高清宽屏">16:9 宽屏</button>
					<button type="button" class="tp-btn-preset js-tp-banner-ratio <?php echo $banner_ratio === '21:9' ? 'is-active' : ''; ?>" data-ratio="21:9" title="21:9 电影巨幕通栏">21:9 电影</button>
					<button type="button" class="tp-btn-preset js-tp-banner-ratio <?php echo $banner_ratio === '3:1' ? 'is-active' : ''; ?>" data-ratio="3:1" title="3:1 极简超宽通栏">3:1 全景</button>
					<button type="button" class="tp-btn-preset js-tp-banner-ratio <?php echo $banner_ratio === '4:3' ? 'is-active' : ''; ?>" data-ratio="4:3" title="4:3 沉浸大画报">4:3 沉浸</button>
					<button type="button" class="tp-btn-preset js-tp-banner-ratio <?php echo $banner_ratio === 'auto' ? 'is-active' : ''; ?>" data-ratio="auto" title="按图片原始宽高自适应">自适应原生</button>
				</div>
				<div style="display:flex; align-items:center; gap:8px;">
					<span style="font-size:12px; font-weight:600; color:#475569;">📏 高度滑动微调:</span>
					<input type="range" class="tp-banner-height-slider js-tp-banner-height" min="140" max="480" step="10" value="<?php echo esc_attr( $banner_height ); ?>" style="width:110px; cursor:pointer;" title="左右滑动自由调节海报高度">
					<span class="tp-banner-height-disp" style="font-size:11.5px; font-weight:700; color:#2563eb; font-family:monospace;"><?php echo esc_html( $banner_height ); ?>px</span>
				</div>
				<div style="display:flex; align-items:center; gap:5px;">
					<span style="font-size:11px; color:#64748b;">文案版式:</span>
					<button type="button" class="tp-btn-preset js-tp-banner-style <?php echo $banner_style === 'bottom' ? 'is-active' : ''; ?>" data-style="bottom" title="底栏白底说明条">底部说明条</button>
					<button type="button" class="tp-btn-preset js-tp-banner-style <?php echo $banner_style === 'overlay_center' ? 'is-active' : ''; ?>" data-style="overlay_center" title="居中悬浮画报叠字">居中画报叠字</button>
					<button type="button" class="tp-btn-preset js-tp-banner-style <?php echo $banner_style === 'overlay_bottom' ? 'is-active' : ''; ?>" data-style="overlay_bottom" title="左下角高奢标语">左下标语</button>
				</div>
			</div>

			<!-- 可视化通栏大图选框 -->
			<div class="tp-visual-media-box tp-banner-box <?php echo ! empty( $m['img'] ) ? 'has-image' : 'is-empty'; ?>" style="height:<?php echo esc_attr( $banner_height ); ?>px; transition: height 0.2s ease;">
				<div class="tp-vmb-placeholder js-tp-vmb-trigger">
					<svg class="tp-vmb-icon" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8">
						<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>
					</svg>
					<span class="tp-vmb-prompt">📷 点击选择/上传全宽通栏大图</span>
					<span class="tp-vmb-hint">建议 1600×800 或超宽高清比例</span>
				</div>
				<div class="tp-vmb-preview-wrap">
					<img class="tp-vmb-img js-tp-target-preview" src="<?php echo esc_url( $m['img'] ?? '' ); ?>">
					<div class="tp-vmb-overlay">
						<button type="button" class="tp-vmb-btn js-tp-vmb-replace">🔄 更换图片</button>
						<button type="button" class="tp-vmb-btn tp-vmb-btn-danger js-tp-vmb-remove">🗑️ 移除</button>
					</div>
				</div>
				<input type="hidden" class="js-tp-target-input m-banner-img" value="<?php echo esc_attr( $m['img'] ?? '' ); ?>">
			</div>
			<input type="text" class="m-banner-caption tp-form-input" value="<?php echo esc_attr( $m['caption'] ?? '' ); ?>" placeholder="海报文字说明 / 叠字内容 (可选)" style="margin-top:8px; height:32px; font-size:12px;">
		</div>
	<?php elseif ( 'dual_image' === $type ) : 
		$ratios = ! empty( $m['ratios'] ) && is_array( $m['ratios'] ) && count( $m['ratios'] ) === 2
			? array_map( 'floatval', $m['ratios'] )
			: array( 50, 50 );
		$ratios_json = esc_attr( wp_json_encode( $ratios ) );
		$grid_style = 'grid-template-columns:' . $ratios[0] . 'fr ' . $ratios[1] . 'fr;';
		$disp_text = round( $ratios[0] ) . '% : ' . round( $ratios[1] ) . '%';
	?>
		<div class="tp-module-card" data-module-type="dual_image" id="<?php echo esc_attr( $id_attr ); ?>" data-tp-ratios="<?php echo $ratios_json; ?>">
			<div class="tp-module-header">
				<div style="display:flex; align-items:center; gap:8px;">
					<span class="tp-drag-handle" title="按住上下拖拽调整模块顺序">⠿ 拖拽模块</span>
					<strong style="color:#0f172a; font-size:13.5px;">双图并排画报 (2-Grid Dual Image)</strong>
					<span style="font-size:11px; color:#2563eb; background:#eff6ff; padding:2px 7px; border-radius:3px; font-weight:600;">左右双图排版 · 支持拖拽调宽与换位</span>
				</div>
				<div style="display:flex; align-items:center; gap:6px;">
					<button type="button" class="tp-btn-icon-move js-tp-module-up" title="向上移动模块">▲ 上移</button>
					<button type="button" class="tp-btn-icon-move js-tp-module-down" title="向下移动模块">▼ 下移</button>
					<button type="button" class="tp-btn-icon-delete js-tp-module-delete" title="删除该模块">🗑️ 删除</button>
				</div>
			</div>

			<!-- 宽度比例与快捷预设工具栏 -->
			<div class="tp-grid-ratio-toolbar">
				<div style="display:flex; align-items:center; gap:8px;">
					<span style="font-size:12px; font-weight:600; color:#475569;">📏 双图宽度比例：</span>
					<span class="tp-ratio-display"><?php echo esc_html( $disp_text ); ?></span>
					<span style="font-size:11px; color:#94a3b8;">（左右拖拽中间分割线可无级微调，总宽保持100%）</span>
				</div>
				<div style="display:flex; align-items:center; gap:5px; flex-wrap:wrap;">
					<span style="font-size:11px; color:#64748b; margin-right:2px;">快捷预设:</span>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[50, 50]" title="左右等宽">1:1 均等</button>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[67, 33]" title="左图为主大图，右图为细节说明">2:1 左大</button>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[33, 67]" title="右图为主大图，左图为细节说明">1:2 右大</button>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[60, 40]" title="60%:40% 黄金宽画">3:2 宽画</button>
					<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[40, 60]" title="40%:60% 黄金纵深">2:3 纵深</button>
					<button type="button" class="tp-btn-preset js-tp-dual-swap" style="background:#eff6ff; color:#2563eb; border-color:#bfdbfe; font-weight:600;" title="一键对调左右两张图片与文案位置">⇄ 左右对调</button>
				</div>
			</div>

			<div class="tp-dual-sortable-grid" style="<?php echo esc_attr( $grid_style ); ?>">
				<div class="tp-dual-col" data-col-idx="0">
					<div class="tp-col-topbar">
						<span class="tp-col-drag-handle" title="按住可拖拽对调位置">⠿ 画报图 1 <span class="tp-col-pct-tag"><?php echo round( $ratios[0] ); ?>%</span></span>
						<button type="button" class="tp-btn-mini-move js-tp-dual-swap" title="与右侧互换位置">▶</button>
					</div>
					<div class="tp-visual-media-box <?php echo ! empty( $m['img1'] ) ? 'has-image' : 'is-empty'; ?>" style="height:140px;">
						<div class="tp-vmb-placeholder js-tp-vmb-trigger">
							<svg class="tp-vmb-icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
							<span class="tp-vmb-prompt">📷 点击选择图 1</span>
							<span class="tp-vmb-hint">建议 800×800</span>
						</div>
						<div class="tp-vmb-preview-wrap">
							<img class="tp-vmb-img js-tp-target-preview" src="<?php echo esc_url( $m['img1'] ?? '' ); ?>">
							<div class="tp-vmb-overlay">
								<button type="button" class="tp-vmb-btn js-tp-vmb-replace">🔄 更换图片</button>
								<button type="button" class="tp-vmb-btn tp-vmb-btn-danger js-tp-vmb-remove">🗑️ 移除</button>
							</div>
						</div>
						<input type="hidden" class="js-tp-target-input m-dual-img" value="<?php echo esc_attr( $m['img1'] ?? '' ); ?>">
					</div>
					<input type="text" class="m-dual-caption tp-form-input" value="<?php echo esc_attr( $m['caption1'] ?? '' ); ?>" placeholder="图 1 标题/说明 (可选)" style="height:30px; font-size:12px;">
					
					<div class="tp-col-resizer" data-resizer-idx="0" title="左右拖动调整双图宽度比例 (总尺寸100%自适应)">
						<div class="tp-resizer-grip"><span class="tp-resizer-icon">⬌</span></div>
					</div>
				</div>

				<div class="tp-dual-col" data-col-idx="1">
					<div class="tp-col-topbar">
						<span class="tp-col-drag-handle" title="按住可拖拽对调位置">⠿ 画报图 2 <span class="tp-col-pct-tag"><?php echo round( $ratios[1] ); ?>%</span></span>
						<button type="button" class="tp-btn-mini-move js-tp-dual-swap" title="与左侧互换位置">◀</button>
					</div>
					<div class="tp-visual-media-box <?php echo ! empty( $m['img2'] ) ? 'has-image' : 'is-empty'; ?>" style="height:140px;">
						<div class="tp-vmb-placeholder js-tp-vmb-trigger">
							<svg class="tp-vmb-icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
							<span class="tp-vmb-prompt">📷 点击选择图 2</span>
							<span class="tp-vmb-hint">建议 800×800</span>
						</div>
						<div class="tp-vmb-preview-wrap">
							<img class="tp-vmb-img js-tp-target-preview" src="<?php echo esc_url( $m['img2'] ?? '' ); ?>">
							<div class="tp-vmb-overlay">
								<button type="button" class="tp-vmb-btn js-tp-vmb-replace">🔄 更换图片</button>
								<button type="button" class="tp-vmb-btn tp-vmb-btn-danger js-tp-vmb-remove">🗑️ 移除</button>
							</div>
						</div>
						<input type="hidden" class="js-tp-target-input m-dual-img" value="<?php echo esc_attr( $m['img2'] ?? '' ); ?>">
					</div>
					<input type="text" class="m-dual-caption tp-form-input" value="<?php echo esc_attr( $m['caption2'] ?? '' ); ?>" placeholder="图 2 标题/说明 (可选)" style="height:30px; font-size:12px;">
				</div>
			</div>
		</div>
	<?php
	endif;
}

/**
 * 在富文本编辑器下方挂载脚本并执行组件一体化融合 (edit_form_after_editor)
 */
function tp_render_product_wizard_after_editor( $post = null ) {
	if ( empty( $post ) || ! is_object( $post ) || 'products' !== $post->post_type ) {
		return;
	}

	$has_existing_terms = ! is_wp_error( wp_get_post_terms( $post->ID, 'pcategory' ) ) && ! empty( wp_get_post_terms( $post->ID, 'pcategory' ) );
	$init_step = ( $has_existing_terms || ( isset( $_GET['cat_id'] ) && intval( $_GET['cat_id'] ) > 0 ) ) ? 2 : 1;
	?>
	<script>
	// 🌟 全局向导状态变量与函数体系 (TradePro Brand Blue)
	var tpCurrentStep = <?php echo (int) $init_step; ?>;
	var tpGalleryList = <?php echo json_encode( array_values( get_post_meta( $post->ID, '_tp_gallery_urls', true ) ?: array() ) ); ?>;
	var tpSavedSkuMatrix = <?php echo json_encode( get_post_meta( $post->ID, '_tp_sku_matrix', true ) ?: array() ); ?>;

	function tpGoToStep(step) {
		jQuery('.tp-wizard-card').hide();
		jQuery('#tp-step-pane-' + step).fadeIn(120);

		// 更新 Stepper 指示器高亮
		jQuery('.tp-step-item').removeClass('active completed');
		jQuery('.tp-step-line').removeClass('active');

		for (var i = 1; i <= 3; i++) {
			var $item = jQuery('#tp-step-indicator-' + i);
			if (i < step) {
				$item.addClass('completed');
				jQuery('#tp-step-line-' + i).addClass('active');
			} else if (i === step) {
				$item.addClass('active');
			}
		}

		tpCurrentStep = step;

		// 动态同步底部吸底栏的步骤按钮与状态/保存按钮（仅在第 3 步出现）
		if (step === 1) {
			jQuery('#tp-bottom-prev-btn').hide();
			jQuery('#tp-bottom-next-btn').show().html('下一步，填写商品详细信息 ➔');
			jQuery('#tp-bottom-status-group').hide();
			jQuery('#tp-bottom-submit-btn').hide();
		} else if (step === 2) {
			jQuery('#tp-bottom-prev-btn').show().html('← 上一步，选择商品分类');
			jQuery('#tp-bottom-next-btn').show().html('下一步，填写商品属性与详情 ➔');
			jQuery('#tp-bottom-status-group').hide();
			jQuery('#tp-bottom-submit-btn').hide();
		} else if (step === 3) {
			jQuery('#tp-bottom-prev-btn').show().html('← 上一步，填写商品详细信息');
			jQuery('#tp-bottom-next-btn').hide();
			jQuery('#tp-bottom-status-group').css('display', 'flex');
			jQuery('#tp-bottom-submit-btn').css('display', 'inline-flex');
			tpRecalculateSkuMatrix();
			tpRenderGallerySlots();
		}

		// 平滑滚动至向导顶部
		jQuery('html, body').animate({
			scrollTop: jQuery('.tp-wizard-stepper').offset().top - 40
		}, 180);
	}

	function tpHandleStepClick(targetStep) {
		if (targetStep === tpCurrentStep) return;
		if (targetStep < tpCurrentStep) {
			tpGoToStep(targetStep);
			return;
		}
		if (tpCurrentStep === 1) {
			var catId = jQuery('#tp_product_cat').val();
			if (!catId || catId == '0') {
				alert('⚠️ 请先在卡片中选择商品所属类目！');
				return;
			}
			if (targetStep === 2) {
				tpGoToStep(2);
			} else if (targetStep === 3) {
				var name = jQuery('#tp_product_name_input').val().trim();
				if (!name) {
					alert('⚠️ 请先填写商品名称与基本信息！');
					tpGoToStep(2);
					jQuery('#tp_product_name_input').focus().css({'border-color':'#ef4444', 'box-shadow':'0 0 0 2px rgba(239,68,68,0.2)'});
					return;
				}
				tpGoToStep(3);
			}
		} else if (tpCurrentStep === 2) {
			if (targetStep === 3) {
				tpValidateAndGoToStep(3);
			}
		}
	}

	function tpHandleBottomNext() {
		if (tpCurrentStep === 1) {
			tpValidateAndGoToStep(2);
		} else if (tpCurrentStep === 2) {
			tpValidateAndGoToStep(3);
		}
	}

	function tpUpdateProductStatus(status) {
		var isPub = (status === 'publish');
		var $lblPub = jQuery('#js-tp-lbl-publish');
		var $lblDraft = jQuery('#js-tp-lbl-draft');
		var $submitLabel = jQuery('#js-tp-bottom-submit-label');
		var $topBadge = jQuery('#js-tp-header-status-badge');

		if (isPub) {
			$lblPub.addClass('is-active-pub');
			$lblDraft.removeClass('is-active-draft');
			$submitLabel.text('保存并发布商品');
			jQuery('#publish').val('💾 保存并发布商品');
			if ($topBadge.length) {
				$topBadge.removeClass('is-draft').addClass('is-publish');
				$topBadge.find('.tp-status-label').text('在售中 (Active)');
			}
		} else {
			$lblDraft.addClass('is-active-draft');
			$lblPub.removeClass('is-active-pub');
			$submitLabel.text('保存至仓库草稿');
			jQuery('#publish').val('💾 保存至仓库草稿');
			if ($topBadge.length) {
				$topBadge.removeClass('is-publish').addClass('is-draft');
				$topBadge.find('.tp-status-label').text('仓库中 · 待上架 (Draft)');
			}
		}
	}

	function tpValidateAndGoToStep(nextStep) {
		if (nextStep === 2) {
			var catId = jQuery('#tp_product_cat').val();
			if (!catId || catId == '0') {
				alert('⚠️ 请先在卡片中选择商品所属类目！');
				return;
			}
			tpGoToStep(2);
		} else if (nextStep === 3) {
			var name = jQuery('#tp_product_name_input').val().trim();
			if (!name) {
				alert('⚠️ 请输入商品名称！');
				jQuery('#tp_product_name_input').focus().css({'border-color':'#ef4444', 'box-shadow':'0 0 0 2px rgba(239,68,68,0.2)'});
				return;
			}
			// 双向同步原生 Title
			jQuery('#title').val(name);
			jQuery('#js-tp-bc-title').text(name);
			tpGoToStep(3);
		}
	}

	function tpSelectCategoryCard(catId, catName, catSlug, catIcon) {
		jQuery('.tp-cat-item').removeClass('is-selected');
		jQuery('.tp-cat-item[data-cat-id="' + catId + '"]').addClass('is-selected');

		jQuery('#tp_product_cat').val(catId);
		jQuery('#tp-step-1-next-btn').prop('disabled', false);

		jQuery('#tp-cat-selected-tip').html('当前已选择：<strong style="color:#2563eb;">' + catIcon + ' ' + catName + '</strong> (' + catSlug + ')');
		jQuery('#tp-step2-cat-name').text(catIcon + ' ' + catName);

		var $bcCat = jQuery('#js-tp-bc-cat');
		if ($bcCat.length) {
			$bcCat.removeClass('is-empty').removeAttr('style').css({
				'cursor': 'pointer',
				'color': '#2563eb',
				'background': '#eff6ff',
				'font-weight': '700'
			}).html(catName + ' <span style="font-size:11px; text-decoration:underline; margin-left:4px; opacity:0.8;">[更换]</span>');
		}
	}

	function tpAddNewSizeSpec() {
		var val = jQuery('#tp-new-size-input').val().trim();
		if (!val) return;
		var exists = false;
		jQuery('#tp-specs-sizes input').each(function() {
			if (jQuery(this).val() === val) exists = true;
		});
		if (exists) {
			alert('该规格项已存在！');
			return;
		}
		var html = '<label class="tp-check-label" style="margin-right:0;">' +
			'<input type="checkbox" value="' + val + '" checked onchange="tpRecalculateSkuMatrix();">' +
			'<span>' + val + '</span>' +
			'<a href="javascript:void(0);" onclick="jQuery(this).parent().remove(); tpRecalculateSkuMatrix();" style="color:#2563eb; font-size:11px; margin-left:2px; text-decoration:none;">删除</a>' +
			'</label>';
		jQuery('#tp-specs-sizes').append(html);
		jQuery('#tp-new-size-input').val('');
		tpRecalculateSkuMatrix();
	}

	function tpAddNewColorSpec() {
		var val = jQuery('#tp-new-color-input').val().trim();
		if (!val) return;
		var exists = false;
		jQuery('#tp-specs-colors input').each(function() {
			if (jQuery(this).val() === val) exists = true;
		});
		if (exists) {
			alert('该颜色款式已存在！');
			return;
		}
		var html = '<label class="tp-check-label" style="margin-right:0;">' +
			'<input type="checkbox" value="' + val + '" checked onchange="tpRecalculateSkuMatrix();">' +
			'<span>' + val + '</span>' +
			'<a href="javascript:void(0);" onclick="jQuery(this).parent().remove(); tpRecalculateSkuMatrix();" style="color:#2563eb; font-size:11px; margin-left:2px; text-decoration:none;">删除</a>' +
			'</label>';
		jQuery('#tp-specs-colors').append(html);
		jQuery('#tp-new-color-input').val('');
		tpRecalculateSkuMatrix();
	}

	function tpBatchFillMatrix() {
		var p = jQuery('#tp_price').val() || '0.00';
		var s = jQuery('#tp_stock').val() || '100';
		var a = jQuery('#tp_stock_alert').val() || '10';
		jQuery('#tp-sku-matrix-tbody .tp-sku-cell-price').val(p);
		jQuery('#tp-sku-matrix-tbody .tp-sku-cell-stock').val(s);
		jQuery('#tp-sku-matrix-tbody .tp-sku-cell-alert').val(a);
		tpSyncSkuMatrixJson();
		alert('已一键将基础售价 $' + p + ' 和库存 ' + s + ' 件同步填充至所有 SKU！');
	}

	function tpBatchApplyPrice() {
		var p = jQuery('#tp-batch-price-input').val().trim();
		if (!p) {
			alert('请输入要批量设置的售价金额！');
			return;
		}
		jQuery('#tp-sku-matrix-tbody .tp-sku-cell-price').val(p);
		tpSyncSkuMatrixJson();
	}

	function tpBatchApplyStock() {
		var s = jQuery('#tp-batch-stock-input').val().trim();
		if (!s) {
			alert('请输入要批量设置的库存数量！');
			return;
		}
		jQuery('#tp-sku-matrix-tbody .tp-sku-cell-stock').val(s);
		tpSyncSkuMatrixJson();
	}

	function tpRecalculateSkuMatrix() {
		var sizes = [];
		jQuery('#tp-specs-sizes input:checked').each(function() { sizes.push(jQuery(this).val()); });
		var colors = [];
		jQuery('#tp-specs-colors input:checked').each(function() { colors.push(jQuery(this).val()); });

		jQuery('#tp_specs_json').val(JSON.stringify({ sizes: sizes, colors: colors }));

		var currentInputs = {};
		jQuery('#tp-sku-matrix-tbody tr').each(function() {
			var s = jQuery(this).data('size');
			var c = jQuery(this).data('color');
			if (s && c) {
				currentInputs[s + '___' + c] = {
					price: jQuery(this).find('.tp-sku-cell-price').val() || '',
					stock: jQuery(this).find('.tp-sku-cell-stock').val() || '',
					alert: jQuery(this).find('.tp-sku-cell-alert').val() || '',
					sku:   jQuery(this).find('.tp-sku-cell-sku').val() || ''
				};
			}
		});

		if (Object.keys(currentInputs).length === 0 && Array.isArray(tpSavedSkuMatrix) && tpSavedSkuMatrix.length > 0) {
			for (var k = 0; k < tpSavedSkuMatrix.length; k++) {
				var item = tpSavedSkuMatrix[k];
				currentInputs[item.size + '___' + item.color] = item;
			}
		}

		var basePrice = jQuery('#tp_price').val() || '';
		var baseStock = jQuery('#tp_stock').val() || '';
		var baseAlert = jQuery('#tp_stock_alert').val() || '10';
		var baseSku   = jQuery('#tp_sku').val() || '';

		var sList = sizes.length > 0 ? sizes : ['标准规格'];
		var cList = colors.length > 0 ? colors : ['默认款式'];

		var rowsHtml = '';
		var matrixArr = [];

		for (var i = 0; i < sList.length; i++) {
			for (var j = 0; j < cList.length; j++) {
				var sz = sList[i];
				var cl = cList[j];
				var key = sz + '___' + cl;
				var existing = currentInputs[key] || {};

				var p = existing.price !== undefined ? existing.price : basePrice;
				var st = existing.stock !== undefined ? existing.stock : baseStock;
				var al = existing.alert !== undefined ? existing.alert : baseAlert;
				var code = existing.sku !== undefined ? existing.sku : (baseSku ? baseSku + '-' + (i+1) + (j+1) : '');

				matrixArr.push({ size: sz, color: cl, price: p, stock: st, alert: al, sku: code });

				rowsHtml += '<tr data-size="' + sz + '" data-color="' + cl + '">' +
					'<td style="text-align:center; font-weight:600; color:#0f172a;">' + sz + '</td>' +
					'<td style="text-align:center; font-weight:600; color:#0f172a;">' + cl + '</td>' +
					'<td><input type="number" step="0.01" class="tp-matrix-input tp-sku-cell-price" value="' + p + '" placeholder="销售价格" oninput="tpSyncSkuMatrixJson();"></td>' +
					'<td><input type="number" class="tp-matrix-input tp-sku-cell-stock" value="' + st + '" placeholder="库存" oninput="tpSyncSkuMatrixJson();"></td>' +
					'<td><input type="number" class="tp-matrix-input tp-sku-cell-alert" value="' + al + '" placeholder="预警值" oninput="tpSyncSkuMatrixJson();"></td>' +
					'<td><input type="text" class="tp-matrix-input tp-sku-cell-sku" value="' + code + '" placeholder="SKU编码" oninput="tpSyncSkuMatrixJson();"></td>' +
					'<td style="text-align:center;"><a href="javascript:void(0);" onclick="jQuery(this).closest(\'tr\').remove(); tpSyncSkuMatrixJson();" style="color:#2563eb; text-decoration:none;">删除</a></td>' +
					'</tr>';
			}
		}

		jQuery('#tp-sku-matrix-tbody').html(rowsHtml);
		jQuery('#tp_sku_matrix_json').val(JSON.stringify(matrixArr));

		tpRenderSpecSortRows(sizes, colors);
	}

	function tpSyncSkuMatrixJson() {
		var matrix = [];
		jQuery('#tp-sku-matrix-tbody tr').each(function() {
			var sz = jQuery(this).data('size');
			var cl = jQuery(this).data('color');
			if (sz && cl) {
				matrix.push({
					size: sz,
					color: cl,
					price: jQuery(this).find('.tp-sku-cell-price').val() || '',
					stock: jQuery(this).find('.tp-sku-cell-stock').val() || '',
					alert: jQuery(this).find('.tp-sku-cell-alert').val() || '',
					sku:   jQuery(this).find('.tp-sku-cell-sku').val() || ''
				});
			}
		});
		jQuery('#tp_sku_matrix_json').val(JSON.stringify(matrix));
	}

	function tpRenderSpecSortRows(sizes, colors) {
		var sHtml = '';
		for (var i = 0; i < sizes.length; i++) {
			sHtml += '<div style="display:inline-flex; align-items:center; gap:6px; background:#fff; border:1px solid #cbd5e1; border-radius:4px; padding:4px 8px;">' +
				'<span style="font-size:12px; font-weight:600; color:#334155;">' + sizes[i] + '</span>' +
				'<span style="font-size:11px; color:#94a3b8;">#' + (i+1) + '</span>' +
				'</div>';
		}
		jQuery('#tp-spec-size-sort-rows').html(sHtml || '<span style="font-size:12px; color:#94a3b8;">暂未选择规格</span>');

		var cHtml = '';
		for (var j = 0; j < colors.length; j++) {
			cHtml += '<div style="display:inline-flex; align-items:center; gap:6px; background:#fff; border:1px solid #cbd5e1; border-radius:4px; padding:4px 8px;">' +
				'<span style="font-size:12px; font-weight:600; color:#334155;">' + colors[j] + '</span>' +
				'<span style="font-size:11px; color:#94a3b8;">#' + (j+1) + '</span>' +
				'</div>';
		}
		jQuery('#tp-spec-color-sort-rows').html(cHtml || '<span style="font-size:12px; color:#94a3b8;">暂未选择款式</span>');
	}

	function tpRenderGallerySlots() {
		for (var i = 0; i < 5; i++) {
			var $slot = jQuery('#tp-gallery-slot-' + i);
			var url = tpGalleryList[i] || '';
			var isMain = (i === 0);
			var badgeText = isMain ? '★ 封面主图' : ('展位 ' + (i + 1));
			var hintText = isMain ? '商品首屏大图' : (i === 1 ? '细节特写' : (i === 2 ? '多角度视图' : (i === 3 ? '场景使用' : '包装/质检')));

			if (url) {
				$slot.removeClass('is-empty').addClass('has-image');
				if (isMain) $slot.addClass('is-main-slot'); else $slot.removeClass('is-main-slot');
				var overlayBtns = '';
				if (!isMain) {
					overlayBtns += '<button type="button" class="tp-slot-btn" onclick="event.stopPropagation(); tpSetMainGallery(' + i + ');" title="设为封面主图">★ 设为主图</button>';
				}
				overlayBtns += '<button type="button" class="tp-slot-btn" onclick="event.stopPropagation(); tpOpenSingleSlotUploader(' + i + ');" title="更换该展位图片">🔄 更换</button>';
				overlayBtns += '<button type="button" class="tp-slot-btn tp-slot-btn-danger" onclick="event.stopPropagation(); tpRemoveGallery(' + i + ');" title="移除此图片">🗑️ 移除</button>';

				var html = '<div class="tp-gallery-slot-content">' +
					'<span class="tp-slot-badge ' + (isMain ? 'tp-badge-main' : '') + '">' + badgeText + '</span>' +
					'<img class="tp-slot-img" src="' + url + '">' +
					'<div class="tp-slot-overlay">' + overlayBtns + '</div>' +
					'</div>';
				$slot.html(html);
			} else {
				$slot.removeClass('has-image is-main-slot').addClass('is-empty');
				var emptyHtml = '<div class="tp-gallery-slot-placeholder" onclick="tpOpenSingleSlotUploader(' + i + ');">' +
					'<span class="tp-slot-badge ' + (isMain ? 'tp-badge-main-empty' : '') + '">' + badgeText + '</span>' +
					'<svg class="tp-slot-icon" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>' +
					'<span class="tp-slot-add-text">+ 点击上传</span>' +
					'<span class="tp-slot-hint">' + hintText + '</span>' +
					'</div>';
				$slot.html(emptyHtml);
			}
		}

		var cleanUrls = tpGalleryList.filter(function(u){ return !!u; });
		jQuery('#tp-console-gallery-json').val(JSON.stringify(cleanUrls));

		if (cleanUrls.length > 0) {
			jQuery('#js-tp-btn-clear-gallery').show();
			jQuery('#tp-mobile-cover-preview').html('<img src="' + cleanUrls[0] + '" style="width:100%; height:100%; object-fit:cover;">');
			jQuery('#tp-gallery-pdp-cover').html('<img class="tp-pdp-mini-img" src="' + cleanUrls[0] + '">');
		} else {
			jQuery('#js-tp-btn-clear-gallery').hide();
			jQuery('#tp-mobile-cover-preview').html('<span style="font-size:12px; color:#94a3b8;">暂未设置主图</span>');
			jQuery('#tp-gallery-pdp-cover').html('<div style="text-align:center; color:#94a3b8; font-size:11px;"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg><div>等待添加封面主图</div></div>');
		}
	}

	function tpOpenSingleSlotUploader(idx) {
		var isMain = (idx === 0);
		var frame = wp.media({
			title: isMain ? '选择或上传封面主图 (建议 800×800 正方形)' : '选择或上传展位 ' + (idx + 1) + ' 图片',
			button: { text: '使用此图片' },
			multiple: false
		});
		frame.on('select', function() {
			var attachment = frame.state().get('selection').first().toJSON();
			if (attachment && attachment.url) {
				tpGalleryList[idx] = attachment.url;
				tpRenderGallerySlots();
			}
		});
		frame.open();
	}

	function tpClearGallery() {
		if (!tpGalleryList || tpGalleryList.length === 0) return;
		if (confirm('确定要清空全部 5 个展位的相册图片吗？')) {
			tpGalleryList = [];
			tpRenderGallerySlots();
		}
	}

	function tpSetMainGallery(idx) {
		if (idx > 0 && idx < tpGalleryList.length) {
			var item = tpGalleryList.splice(idx, 1)[0];
			tpGalleryList.unshift(item);
			tpRenderGallerySlots();
		}
	}

	function tpRemoveGallery(idx) {
		if (idx >= 0 && idx < tpGalleryList.length) {
			tpGalleryList.splice(idx, 1);
			tpRenderGallerySlots();
		}
	}

	function tpToggleDetailMode(mode) {
		if (mode === 'classic') {
			jQuery('#tp-detail-classic-box').show();
			jQuery('#tp-detail-modular-box').hide();
			jQuery('#tp-modular-actions').hide();
		} else {
			jQuery('#tp-detail-classic-box').hide();
			jQuery('#tp-detail-modular-box').show();
			jQuery('#tp-modular-actions').css('display', 'flex');
			if (jQuery('#tp-console-modules-list .tp-module-card').length === 0) {
				tpConsoleAddModule('highlights');
			}
		}
	}

	function tpSwitchDetailTab(tab) {
		if (tab === 'pc') {
			jQuery('#tp-tab-pc').addClass('active');
			jQuery('#tp-tab-mobile').removeClass('active');
			jQuery('#tp-editor-mount').show();
			jQuery('#tp-mobile-preview-box').hide();
		} else {
			jQuery('#tp-tab-mobile').addClass('active');
			jQuery('#tp-tab-pc').removeClass('active');
			jQuery('#tp-editor-mount').hide();
			jQuery('#tp-mobile-preview-box').show();

			jQuery('#tp-mobile-title-preview').text(jQuery('#tp_product_name_input').val() || '商品名称');
			jQuery('#tp-mobile-price-preview').text('$' + (jQuery('#tp_price').val() || '0.00'));
			jQuery('#tp-mobile-intro-preview').text(jQuery('textarea[name="tp_intro"]').val() || '商品介绍内容');
		}
	}

	function tpInitSortables() {
		var $mList = jQuery('#tp-console-modules-list');
		if ($mList.length && jQuery.fn.sortable) {
			$mList.sortable({
				handle: '.tp-drag-handle',
				placeholder: 'tp-sortable-module-placeholder',
				tolerance: 'pointer',
				forcePlaceholderSize: true,
				start: function(e, ui) {
					ui.placeholder.height(ui.item.outerHeight());
				},
				update: function() {
					tpConsoleSyncModules();
				}
			});
		}
	}

	function tpUpdateColPctTags($card, ratios) {
		var $cols = $card.find('.tp-highlight-grid-col, .tp-dual-col, .tp-hero-col');
		var dispParts = [];
		for (var i = 0; i < $cols.length; i++) {
			var r = Math.round(ratios[i] || 50);
			$cols.eq(i).find('.tp-col-pct-tag').text(r + '%');
			dispParts.push(r + '%');
		}
		$card.find('.tp-ratio-display').text(dispParts.join(' : '));

		$card.find('.js-tp-preset').removeClass('is-active');
		$card.find('.js-tp-preset').each(function() {
			var pr = jQuery(this).data('ratios');
			if (pr && pr.length === ratios.length) {
				var match = true;
				for (var j = 0; j < pr.length; j++) {
					if (Math.round(pr[j]) !== Math.round(ratios[j])) {
						match = false;
						break;
					}
				}
				if (match) jQuery(this).addClass('is-active');
			}
		});
	}

	function tpRefreshResizers($grid) {
		var $cols = $grid.find('.tp-highlight-grid-col, .tp-dual-col, .tp-hero-col');
		$cols.find('.tp-col-resizer').remove();
		$cols.each(function(idx) {
			if (idx < $cols.length - 1) {
				jQuery(this).append(
					'<div class="tp-col-resizer" data-resizer-idx="' + idx + '" title="左右拖动调整宽度比例 (总尺寸100%自适应)">' +
					'<div class="tp-resizer-grip"><span class="tp-resizer-icon">⬌</span></div>' +
					'</div>'
				);
			}
		});
	}

	function tpInitSortables() {
		var $mList = jQuery('#tp-console-modules-list');
		if ($mList.length && jQuery.fn.sortable) {
			$mList.sortable({
				handle: '.tp-drag-handle',
				placeholder: 'tp-sortable-module-placeholder',
				tolerance: 'pointer',
				forcePlaceholderSize: true,
				start: function(e, ui) {
					ui.placeholder.height(ui.item.outerHeight());
				},
				update: function() {
					tpConsoleSyncModules();
				}
			});
		}
		jQuery('.tp-highlights-sortable-grid').each(function() {
			var $grid = jQuery(this);
			if (jQuery.fn.sortable) {
				$grid.sortable({
					handle: '.tp-col-drag-handle',
					items: '> .tp-highlight-grid-col',
					placeholder: 'tp-sortable-col-placeholder',
					tolerance: 'pointer',
					forcePlaceholderSize: true,
					start: function(e, ui) {
						ui.placeholder.css({ width: ui.item.outerWidth(), height: ui.item.outerHeight() });
					},
					update: function() {
						tpRefreshResizers($grid);
						tpConsoleSyncModules();
					}
				});
			}
			tpRefreshResizers($grid);
		});
		jQuery('.tp-dual-sortable-grid, .tp-hero-sortable-grid').each(function() {
			tpRefreshResizers(jQuery(this));
		});
	}

	function tpConsoleAddModule(type) {
		var idx = 'mod_' + Date.now();
		var html = '';
		if (type === 'highlights') {
			var initRatios = [33.33, 33.34, 33.33];
			html = '<div class="tp-module-card" data-module-type="highlights" id="' + idx + '" data-tp-ratios=\'' + JSON.stringify(initRatios) + '\'>' +
				'<div class="tp-module-header">' +
				'<div style="display:flex; align-items:center; gap:8px;">' +
				'<span class="tp-drag-handle" title="按住上下拖拽调整模块顺序">⠿ 拖拽模块</span>' +
				'<strong style="color:#0f172a; font-size:13.5px;">三大核心卖点网格 (3-Grid Highlights)</strong>' +
				'<span style="font-size:11px; color:#2563eb; background:#eff6ff; padding:2px 7px; border-radius:3px; font-weight:600;">内含卡片支持拖拽调宽与换位</span>' +
				'</div>' +
				'<div style="display:flex; align-items:center; gap:6px;">' +
				'<button type="button" class="tp-btn-icon-move js-tp-module-up" title="向上移动模块">▲ 上移</button>' +
				'<button type="button" class="tp-btn-icon-move js-tp-module-down" title="向下移动模块">▼ 下移</button>' +
				'<button type="button" class="tp-btn-icon-delete js-tp-module-delete" title="删除该模块">🗑️ 删除</button>' +
				'</div>' +
				'</div>' +
				'<div class="tp-grid-ratio-toolbar">' +
				'<div style="display:flex; align-items:center; gap:8px;">' +
				'<span style="font-size:12px; font-weight:600; color:#475569;">📏 卡片宽度比例：</span>' +
				'<span class="tp-ratio-display">33% : 34% : 33%</span>' +
				'<span style="font-size:11px; color:#94a3b8;">（左右拖拽卡片间分割线可无级微调，总宽始终保持100%）</span>' +
				'</div>' +
				'<div style="display:flex; align-items:center; gap:5px; flex-wrap:wrap;">' +
				'<span style="font-size:11px; color:#64748b; margin-right:2px;">快捷预设:</span>' +
				'<button type="button" class="tp-btn-preset js-tp-preset is-active" data-ratios="[33.33, 33.34, 33.33]" title="均等三列">1:1:1 均等</button>' +
				'<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[50, 25, 25]" title="首张卡片占一半，突出核心主卖点">2:1:1 左大</button>' +
				'<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[25, 50, 25]" title="中间卡片占一半，居中焦点">1:2:1 中大</button>' +
				'<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[25, 25, 50]" title="末尾卡片占一半">1:1:2 右大</button>' +
				'<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[40, 30, 30]" title="40%:30%:30% 视觉黄金分割">4:3:3 黄金</button>' +
				'</div>' +
				'</div>' +
				'<div class="tp-highlights-sortable-grid" style="grid-template-columns:33.33fr 33.34fr 33.33fr;">';

			for (var i = 1; i <= 3; i++) {
				html += '<div class="tp-highlight-grid-col" data-col-idx="' + (i-1) + '">' +
					'<div class="tp-col-topbar">' +
					'<span class="tp-col-drag-handle" title="按住左右拖拽卡片调换位置">⠿ 卖点卡片 ' + i + '<span class="tp-col-pct-tag">' + (i === 2 ? 34 : 33) + '%</span></span>' +
					'<div style="display:flex; gap:3px;">' +
					'<button type="button" class="tp-btn-mini-move js-tp-col-left" title="向左移动">◀</button>' +
					'<button type="button" class="tp-btn-mini-move js-tp-col-right" title="向右移动">▶</button>' +
					'</div>' +
					'</div>' +
					'<div class="tp-visual-media-box is-empty" style="height:125px;">' +
					'<div class="tp-vmb-placeholder js-tp-vmb-trigger">' +
					'<svg class="tp-vmb-icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>' +
					'<span class="tp-vmb-prompt">📷 点击选择/上传图片</span>' +
					'<span class="tp-vmb-hint">建议 800×800 正方形</span>' +
					'</div>' +
					'<div class="tp-vmb-preview-wrap">' +
					'<img class="tp-vmb-img js-tp-target-preview" src="">' +
					'<div class="tp-vmb-overlay">' +
					'<button type="button" class="tp-vmb-btn js-tp-vmb-replace">🔄 更换图片</button>' +
					'<button type="button" class="tp-vmb-btn tp-vmb-btn-danger js-tp-vmb-remove">🗑️ 移除</button>' +
					'</div>' +
					'</div>' +
					'<input type="hidden" class="js-tp-target-input" value="">' +
					'</div>' +
					'<input type="text" class="js-tp-item-title tp-form-input" placeholder="卖点标题 ' + i + '" style="height:32px; font-size:12px;">' +
					'<textarea class="js-tp-item-text tp-form-textarea" placeholder="卖点描述 ' + i + '..." style="height:55px; font-size:12px; min-height:55px;"></textarea>' +
					(i < 3 ? '<div class="tp-col-resizer" data-resizer-idx="' + (i-1) + '" title="左右拖动调整卡片宽度比例 (总尺寸100%自适应)"><div class="tp-resizer-grip"><span class="tp-resizer-icon">⬌</span></div></div>' : '') +
					'</div>';
			}
			html += '</div></div>';
		} else if (type === 'hero_story') {
			var initRatios = [50, 50];
			html = '<div class="tp-module-card" data-module-type="hero_story" id="' + idx + '" data-tp-ratios=\'' + JSON.stringify(initRatios) + '\' data-tp-order="img_left">' +
				'<div class="tp-module-header">' +
				'<div style="display:flex; align-items:center; gap:8px;">' +
				'<span class="tp-drag-handle" title="按住上下拖拽调整模块顺序">⠿ 拖拽模块</span>' +
				'<strong style="color:#0f172a; font-size:13.5px;">工坊匠人故事海报 (Hero Story)</strong>' +
				'<span style="font-size:11px; color:#2563eb; background:#eff6ff; padding:2px 7px; border-radius:3px; font-weight:600;">大图画报 + 工坊故事文案</span>' +
				'</div>' +
				'<div style="display:flex; align-items:center; gap:6px;">' +
				'<button type="button" class="tp-btn-icon-move js-tp-module-up" title="向上移动模块">▲ 上移</button>' +
				'<button type="button" class="tp-btn-icon-move js-tp-module-down" title="向下移动模块">▼ 下移</button>' +
				'<button type="button" class="tp-btn-icon-delete js-tp-module-delete" title="删除该模块">🗑️ 删除</button>' +
				'</div>' +
				'</div>' +
				'<div class="tp-grid-ratio-toolbar">' +
				'<div style="display:flex; align-items:center; gap:8px;">' +
				'<span style="font-size:12px; font-weight:600; color:#475569;">📏 图文宽度比例：</span>' +
				'<span class="tp-ratio-display">50% : 50%</span>' +
				'<span style="font-size:11px; color:#94a3b8;">（左右拖拽中间分割线可无级微调）</span>' +
				'</div>' +
				'<div style="display:flex; align-items:center; gap:5px; flex-wrap:wrap;">' +
				'<span style="font-size:11px; color:#64748b; margin-right:2px;">快捷预设:</span>' +
				'<button type="button" class="tp-btn-preset js-tp-preset is-active" data-ratios="[50, 50]" title="图文等宽">1:1 均衡</button>' +
				'<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[60, 40]" title="60%:40% 突出海报大图">6:4 大图</button>' +
				'<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[40, 60]" title="40%:60% 突出叙事文案">4:6 叙事</button>' +
				'<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[70, 30]" title="70%:30% 巨幕画报 + 极简侧栏说明">7:3 宽幅</button>' +
				'<button type="button" class="tp-btn-preset js-tp-hero-swap" style="background:#eff6ff; color:#2563eb; border-color:#bfdbfe; font-weight:600;" title="一键对调海报大图与文案左右位置">' +
				'⇄ <span class="js-tp-hero-swap-text">当前：图左文右</span>' +
				'</button>' +
				'</div>' +
				'</div>' +
				'<div class="tp-hero-sortable-grid" style="grid-template-columns:50fr 50fr;">' +
				'<div class="tp-hero-col tp-hero-col-img" data-col-idx="0">' +
				'<div class="tp-col-topbar">' +
				'<span class="tp-col-drag-handle" title="按住可拖拽对调位置">⠿ 海报大图 <span class="tp-col-pct-tag">50%</span></span>' +
				'<button type="button" class="tp-btn-mini-move js-tp-hero-swap" title="与右侧对调">⇄</button>' +
				'</div>' +
				'<div class="tp-visual-media-box is-empty" style="height:190px;">' +
				'<div class="tp-vmb-placeholder js-tp-vmb-trigger">' +
				'<svg class="tp-vmb-icon" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>' +
				'<span class="tp-vmb-prompt">📷 点击选择/上传海报大图</span>' +
				'<span class="tp-vmb-hint">建议 1200×800 高清横版</span>' +
				'</div>' +
				'<div class="tp-vmb-preview-wrap">' +
				'<img class="tp-vmb-img js-tp-target-preview" src="">' +
				'<div class="tp-vmb-overlay">' +
				'<button type="button" class="tp-vmb-btn js-tp-vmb-replace">🔄 更换图片</button>' +
				'<button type="button" class="tp-vmb-btn tp-vmb-btn-danger js-tp-vmb-remove">🗑️ 移除</button>' +
				'</div>' +
				'</div>' +
				'<input type="hidden" class="js-tp-target-input m-hero-img" value="">' +
				'</div>' +
				'<div class="tp-col-resizer" data-resizer-idx="0" title="左右拖动调整图文宽度比例 (总尺寸100%自适应)"><div class="tp-resizer-grip"><span class="tp-resizer-icon">⬌</span></div></div>' +
				'</div>' +
				'<div class="tp-hero-col tp-hero-col-text" data-col-idx="1">' +
				'<div class="tp-col-topbar">' +
				'<span class="tp-col-drag-handle" title="按住可拖拽对调位置">⠿ 故事文案 <span class="tp-col-pct-tag">50%</span></span>' +
				'<button type="button" class="tp-btn-mini-move js-tp-hero-swap" title="与左侧对调">⇄</button>' +
				'</div>' +
				'<input type="text" class="m-hero-label tp-form-input" placeholder="副标签 (如: LOOMED IN PORTUGAL · 欧洲世代工坊)" style="height:32px; font-size:12px;">' +
				'<input type="text" class="m-hero-title tp-form-input" placeholder="大标题 (如: THE MACHADO MILL)" style="font-weight:700; height:32px; font-size:13px;">' +
				'<textarea class="m-hero-desc tp-form-textarea" placeholder="故事文案 (叙述产地、工匠技艺与传承故事)..." style="height:90px; font-size:12px; min-height:90px;"></textarea>' +
				'</div>' +
				'</div>' +
				'</div>';
		} else if (type === 'image_banner') {
			html = '<div class="tp-module-card" data-module-type="image_banner" id="' + idx + '" data-tp-ratio="auto" data-tp-height="220" data-tp-style="bottom">' +
				'<div class="tp-module-header">' +
				'<div style="display:flex; align-items:center; gap:8px;">' +
				'<span class="tp-drag-handle" title="按住上下拖拽调整模块顺序">⠿ 拖拽模块</span>' +
				'<strong style="color:#0f172a; font-size:13.5px;">全宽视觉大图海报 (Full Image Banner)</strong>' +
				'<span style="font-size:11px; color:#2563eb; background:#eff6ff; padding:2px 7px; border-radius:3px; font-weight:600;">通栏跨屏大画报</span>' +
				'</div>' +
				'<div style="display:flex; align-items:center; gap:6px;">' +
				'<button type="button" class="tp-btn-icon-move js-tp-module-up" title="向上移动模块">▲ 上移</button>' +
				'<button type="button" class="tp-btn-icon-move js-tp-module-down" title="向下移动模块">▼ 下移</button>' +
				'<button type="button" class="tp-btn-icon-delete js-tp-module-delete" title="删除该模块">🗑️ 删除</button>' +
				'</div>' +
				'</div>' +
				'<div class="tp-grid-ratio-toolbar">' +
				'<div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">' +
				'<span style="font-size:12px; font-weight:600; color:#475569;">📐 画幅比例:</span>' +
				'<button type="button" class="tp-btn-preset js-tp-banner-ratio" data-ratio="16:9" title="16:9 经典高清宽屏">16:9 宽屏</button>' +
				'<button type="button" class="tp-btn-preset js-tp-banner-ratio" data-ratio="21:9" title="21:9 电影巨幕通栏">21:9 电影</button>' +
				'<button type="button" class="tp-btn-preset js-tp-banner-ratio" data-ratio="3:1" title="3:1 极简超宽通栏">3:1 全景</button>' +
				'<button type="button" class="tp-btn-preset js-tp-banner-ratio" data-ratio="4:3" title="4:3 沉浸大画报">4:3 沉浸</button>' +
				'<button type="button" class="tp-btn-preset js-tp-banner-ratio is-active" data-ratio="auto" title="按图片原始宽高自适应">自适应原生</button>' +
				'</div>' +
				'<div style="display:flex; align-items:center; gap:8px;">' +
				'<span style="font-size:12px; font-weight:600; color:#475569;">📏 高度滑动微调:</span>' +
				'<input type="range" class="tp-banner-height-slider js-tp-banner-height" min="140" max="480" step="10" value="220" style="width:110px; cursor:pointer;" title="左右滑动自由调节海报高度">' +
				'<span class="tp-banner-height-disp" style="font-size:11.5px; font-weight:700; color:#2563eb; font-family:monospace;">220px</span>' +
				'</div>' +
				'<div style="display:flex; align-items:center; gap:5px;">' +
				'<span style="font-size:11px; color:#64748b;">文案版式:</span>' +
				'<button type="button" class="tp-btn-preset js-tp-banner-style is-active" data-style="bottom" title="底栏白底说明条">底部说明条</button>' +
				'<button type="button" class="tp-btn-preset js-tp-banner-style" data-style="overlay_center" title="居中悬浮画报叠字">居中画报叠字</button>' +
				'<button type="button" class="tp-btn-preset js-tp-banner-style" data-style="overlay_bottom" title="左下角高奢标语">左下标语</button>' +
				'</div>' +
				'</div>' +
				'<div class="tp-visual-media-box tp-banner-box is-empty" style="height:220px; transition: height 0.2s ease;">' +
				'<div class="tp-vmb-placeholder js-tp-vmb-trigger">' +
				'<svg class="tp-vmb-icon" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>' +
				'<span class="tp-vmb-prompt">📷 点击选择/上传全宽通栏大图</span>' +
				'<span class="tp-vmb-hint">建议 1600×800 或超宽高清比例</span>' +
				'</div>' +
				'<div class="tp-vmb-preview-wrap">' +
				'<img class="tp-vmb-img js-tp-target-preview" src="">' +
				'<div class="tp-vmb-overlay">' +
				'<button type="button" class="tp-vmb-btn js-tp-vmb-replace">🔄 更换图片</button>' +
				'<button type="button" class="tp-vmb-btn tp-vmb-btn-danger js-tp-vmb-remove">🗑️ 移除</button>' +
				'</div>' +
				'</div>' +
				'<input type="hidden" class="js-tp-target-input m-banner-img" value="">' +
				'</div>' +
				'<input type="text" class="m-banner-caption tp-form-input" placeholder="海报文字说明 / 叠字内容 (可选)" style="margin-top:8px; height:32px; font-size:12px;">' +
				'</div>';
		} else if (type === 'dual_image') {
			var initRatios = [50, 50];
			html = '<div class="tp-module-card" data-module-type="dual_image" id="' + idx + '" data-tp-ratios=\'' + JSON.stringify(initRatios) + '\'>' +
				'<div class="tp-module-header">' +
				'<div style="display:flex; align-items:center; gap:8px;">' +
				'<span class="tp-drag-handle" title="按住上下拖拽调整模块顺序">⠿ 拖拽模块</span>' +
				'<strong style="color:#0f172a; font-size:13.5px;">双图并排画报 (2-Grid Dual Image)</strong>' +
				'<span style="font-size:11px; color:#2563eb; background:#eff6ff; padding:2px 7px; border-radius:3px; font-weight:600;">左右双图排版 · 支持拖拽调宽与换位</span>' +
				'</div>' +
				'<div style="display:flex; align-items:center; gap:6px;">' +
				'<button type="button" class="tp-btn-icon-move js-tp-module-up" title="向上移动模块">▲ 上移</button>' +
				'<button type="button" class="tp-btn-icon-move js-tp-module-down" title="向下移动模块">▼ 下移</button>' +
				'<button type="button" class="tp-btn-icon-delete js-tp-module-delete" title="删除该模块">🗑️ 删除</button>' +
				'</div>' +
				'</div>' +
				'<div class="tp-grid-ratio-toolbar">' +
				'<div style="display:flex; align-items:center; gap:8px;">' +
				'<span style="font-size:12px; font-weight:600; color:#475569;">📏 双图宽度比例：</span>' +
				'<span class="tp-ratio-display">50% : 50%</span>' +
				'<span style="font-size:11px; color:#94a3b8;">（左右拖拽中间分割线可无级微调，总宽保持100%）</span>' +
				'</div>' +
				'<div style="display:flex; align-items:center; gap:5px; flex-wrap:wrap;">' +
				'<span style="font-size:11px; color:#64748b; margin-right:2px;">快捷预设:</span>' +
				'<button type="button" class="tp-btn-preset js-tp-preset is-active" data-ratios="[50, 50]" title="左右等宽">1:1 均等</button>' +
				'<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[67, 33]" title="左图为主大图，右图为细节说明">2:1 左大</button>' +
				'<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[33, 67]" title="右图为主大图，左图为细节说明">1:2 右大</button>' +
				'<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[60, 40]" title="60%:40% 黄金宽画">3:2 宽画</button>' +
				'<button type="button" class="tp-btn-preset js-tp-preset" data-ratios="[40, 60]" title="40%:60% 黄金纵深">2:3 纵深</button>' +
				'<button type="button" class="tp-btn-preset js-tp-dual-swap" style="background:#eff6ff; color:#2563eb; border-color:#bfdbfe; font-weight:600;" title="一键对调左右两张图片与文案位置">⇄ 左右对调</button>' +
				'</div>' +
				'</div>' +
				'<div class="tp-dual-sortable-grid" style="grid-template-columns:50fr 50fr;">' +
				'<div class="tp-dual-col" data-col-idx="0">' +
				'<div class="tp-col-topbar">' +
				'<span class="tp-col-drag-handle" title="按住可拖拽对调位置">⠿ 画报图 1 <span class="tp-col-pct-tag">50%</span></span>' +
				'<button type="button" class="tp-btn-mini-move js-tp-dual-swap" title="与右侧互换位置">▶</button>' +
				'</div>' +
				'<div class="tp-visual-media-box is-empty" style="height:140px;">' +
				'<div class="tp-vmb-placeholder js-tp-vmb-trigger">' +
				'<svg class="tp-vmb-icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>' +
				'<span class="tp-vmb-prompt">📷 点击选择图 1</span>' +
				'<span class="tp-vmb-hint">建议 800×800</span>' +
				'</div>' +
				'<div class="tp-vmb-preview-wrap">' +
				'<img class="tp-vmb-img js-tp-target-preview" src="">' +
				'<div class="tp-vmb-overlay">' +
				'<button type="button" class="tp-vmb-btn js-tp-vmb-replace">🔄 更换图片</button>' +
				'<button type="button" class="tp-vmb-btn tp-vmb-btn-danger js-tp-vmb-remove">🗑️ 移除</button>' +
				'</div>' +
				'</div>' +
				'<input type="hidden" class="js-tp-target-input m-dual-img" value="">' +
				'</div>' +
				'<input type="text" class="m-dual-caption tp-form-input" placeholder="图 1 标题/说明 (可选)" style="height:30px; font-size:12px;">' +
				'<div class="tp-col-resizer" data-resizer-idx="0" title="左右拖动调整双图宽度比例 (总尺寸100%自适应)"><div class="tp-resizer-grip"><span class="tp-resizer-icon">⬌</span></div></div>' +
				'</div>' +
				'<div class="tp-dual-col" data-col-idx="1">' +
				'<div class="tp-col-topbar">' +
				'<span class="tp-col-drag-handle" title="按住可拖拽对调位置">⠿ 画报图 2 <span class="tp-col-pct-tag">50%</span></span>' +
				'<button type="button" class="tp-btn-mini-move js-tp-dual-swap" title="与左侧互换位置">◀</button>' +
				'</div>' +
				'<div class="tp-visual-media-box is-empty" style="height:140px;">' +
				'<div class="tp-vmb-placeholder js-tp-vmb-trigger">' +
				'<svg class="tp-vmb-icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>' +
				'<span class="tp-vmb-prompt">📷 点击选择图 2</span>' +
				'<span class="tp-vmb-hint">建议 800×800</span>' +
				'</div>' +
				'<div class="tp-vmb-preview-wrap">' +
				'<img class="tp-vmb-img js-tp-target-preview" src="">' +
				'<div class="tp-vmb-overlay">' +
				'<button type="button" class="tp-vmb-btn js-tp-vmb-replace">🔄 更换图片</button>' +
				'<button type="button" class="tp-vmb-btn tp-vmb-btn-danger js-tp-vmb-remove">🗑️ 移除</button>' +
				'</div>' +
				'</div>' +
				'<input type="hidden" class="js-tp-target-input m-dual-img" value="">' +
				'</div>' +
				'<input type="text" class="m-dual-caption tp-form-input" placeholder="图 2 标题/说明 (可选)" style="height:30px; font-size:12px;">' +
				'</div>' +
				'</div>' +
				'</div>';
		}
		jQuery('#tp-console-modules-list').append(html);
		tpInitSortables();
		tpConsoleSyncModules();
	}

	function tpConsoleSyncModules() {
		var modules = [];
		jQuery('#tp-console-modules-list .tp-module-card').each(function() {
			var $card = jQuery(this);
			var type = $card.data('module-type');
			if (type === 'highlights') {
				var items = [];
				$card.find('.tp-highlight-grid-col').each(function() {
					var $col = jQuery(this);
					items.push({
						img:   $col.find('.js-tp-target-input').val() || '',
						title: $col.find('.js-tp-item-title').val() || '',
						text:  $col.find('.js-tp-item-text').val() || ''
					});
				});
				var ratios = $card.data('tp-ratios') || [33.33, 33.34, 33.33];
				modules.push({
					type: 'highlights',
					ratios: ratios,
					items: items
				});
			} else if (type === 'hero_story') {
				var ratios = $card.data('tp-ratios') || [50, 50];
				var order = $card.data('tp-order') || 'img_left';
				modules.push({
					type:   'hero_story',
					ratios: ratios,
					order:  order,
					img:    $card.find('.m-hero-img').val() || '',
					label:  $card.find('.m-hero-label').val() || '',
					title:  $card.find('.m-hero-title').val() || '',
					desc:   $card.find('.m-hero-desc').val() || ''
				});
			} else if (type === 'image_banner') {
				modules.push({
					type:          'image_banner',
					img:           $card.find('.m-banner-img').val() || '',
					caption:       $card.find('.m-banner-caption').val() || '',
					ratio:         $card.data('tp-ratio') || 'auto',
					height:        $card.data('tp-height') || '220',
					caption_style: $card.data('tp-style') || 'bottom'
				});
			} else if (type === 'dual_image') {
				var ratios = $card.data('tp-ratios') || [50, 50];
				var $cols = $card.find('.tp-dual-col');
				var img1 = $cols.eq(0).find('.m-dual-img').val() || '';
				var cap1 = $cols.eq(0).find('.m-dual-caption').val() || '';
				var img2 = $cols.eq(1).find('.m-dual-img').val() || '';
				var cap2 = $cols.eq(1).find('.m-dual-caption').val() || '';
				modules.push({
					type:     'dual_image',
					ratios:   ratios,
					img1:     img1,
					caption1: cap1,
					img2:     img2,
					caption2: cap2
				});
			}
		});
		jQuery('#tp-console-modules-json').val(JSON.stringify(modules));
	}

	function tpSubmitProductForm() {
		var name = jQuery('#tp_product_name_input').val().trim();
		if (name) {
			jQuery('#title').val(name);
		}
		tpSyncSkuMatrixJson();
		tpConsoleSyncModules();
		jQuery('#publish').click();
	}

	jQuery(document).ready(function($) {
		// 🌟 将 WordPress 原生 #postdivrich 移入卡片内部的 #tp-editor-mount，消除视觉断层与游离空隙
		var $mount = $('#tp-editor-mount');
		var $pdr = $('#postdivrich');
		if ($mount.length && $pdr.length) {
			$mount.append($pdr);
		}

		// 初始化模块与卡片拖拽排版系统
		tpInitSortables();

		// 双向同步原生标题输入与各处前台卡片模拟
		$('#tp_product_name_input').on('input change', function() {
			var val = $(this).val();
			$('#title').val(val);
			$('#js-tp-bc-title').text(val || '新增商品');
			$('#tp-mobile-title-preview').text(val || '商品名称');
			$('#tp-gallery-pdp-title').text(val || '商品主标题');
		});

		// 价格与介绍动态联动移动端模拟器及前台预览
		$('#tp_price').on('input change', function() {
			var p = $(this).val() || '0.00';
			$('#tp-mobile-price-preview').text('$' + p);
			$('#tp-gallery-pdp-price').text('$' + p);
		});
		$('textarea[name="tp_intro"]').on('input change', function() {
			$('#tp-mobile-intro-preview').text($(this).val() || '商品介绍内容');
		});

		// 批量相册选择上传 (按住 Ctrl 可多选，最多填满 5 个展位)
		$('#js-tp-btn-upload-gallery').on('click', function(e) {
			e.preventDefault();
			var frame = wp.media({
				title: '选择或批量上传商品相册图片 (按住 Ctrl 可多选，最多 5 张)',
				button: { text: '加入商品相册' },
				multiple: true
			});
			frame.on('select', function() {
				var selection = frame.state().get('selection');
				selection.each(function(attachment) {
					var item = attachment.toJSON();
					if (item && item.url) {
						var cleanCount = tpGalleryList.filter(function(u){ return !!u; }).length;
						if (cleanCount < 5) {
							var emptyIdx = -1;
							for (var k = 0; k < 5; k++) {
								if (!tpGalleryList[k]) { emptyIdx = k; break; }
							}
							if (emptyIdx !== -1) {
								tpGalleryList[emptyIdx] = item.url;
							} else if (tpGalleryList.length < 5) {
								tpGalleryList.push(item.url);
							}
						}
					}
				});
				tpRenderGallerySlots();
			});
			frame.open();
		});

		// 🌟 可视化图片选框触发与更换 (点击空白框或点击更换按钮)
		$(document).on('click', '.js-tp-vmb-trigger, .js-tp-vmb-replace', function(e) {
			e.preventDefault();
			e.stopPropagation();
			var $box = $(this).closest('.tp-visual-media-box');
			var $input = $box.find('.js-tp-target-input');
			var $preview = $box.find('.js-tp-target-preview');

			var frame = wp.media({
				title: '选择或上传图片',
				button: { text: '使用此图片' },
				multiple: false
			});
			frame.on('select', function() {
				var attachment = frame.state().get('selection').first().toJSON();
				if (attachment && attachment.url) {
					$input.val(attachment.url);
					$preview.attr('src', attachment.url);
					$box.removeClass('is-empty').addClass('has-image');
					tpConsoleSyncModules();
				}
			});
			frame.open();
		});

		// 🌟 可视化图片选框一键移除
		$(document).on('click', '.js-tp-vmb-remove', function(e) {
			e.preventDefault();
			e.stopPropagation();
			var $box = $(this).closest('.tp-visual-media-box');
			$box.find('.js-tp-target-input').val('');
			$box.find('.js-tp-target-preview').attr('src', '');
			$box.removeClass('has-image').addClass('is-empty');
			tpConsoleSyncModules();
		});

		// 🌟 模块级别向上移动 (排版互换)
		$(document).on('click', '.js-tp-module-up', function(e) {
			e.preventDefault();
			var $card = $(this).closest('.tp-module-card');
			var $prev = $card.prev('.tp-module-card');
			if ($prev.length) {
				$card.insertBefore($prev);
				tpConsoleSyncModules();
				$card.css('background', '#eff6ff');
				setTimeout(function() { $card.css('background', '#ffffff'); }, 250);
			}
		});

		// 🌟 模块级别向下移动 (排版互换)
		$(document).on('click', '.js-tp-module-down', function(e) {
			e.preventDefault();
			var $card = $(this).closest('.tp-module-card');
			var $next = $card.next('.tp-module-card');
			if ($next.length) {
				$card.insertAfter($next);
				tpConsoleSyncModules();
				$card.css('background', '#eff6ff');
				setTimeout(function() { $card.css('background', '#ffffff'); }, 250);
			}
		});

		// 🌟 模块删除
		$(document).on('click', '.js-tp-module-delete', function(e) {
			e.preventDefault();
			if (confirm('确定要移除此排版模块吗？')) {
				var $card = $(this).closest('.tp-module-card');
				$card.slideUp(180, function() {
					$card.remove();
					tpConsoleSyncModules();
				});
			}
		});

		// 🌟 卖点网格内卡片向左移动 (横向排版互换)
		$(document).on('click', '.js-tp-col-left', function(e) {
			e.preventDefault();
			var $col = $(this).closest('.tp-highlight-grid-col');
			var $prev = $col.prev('.tp-highlight-grid-col');
			if ($prev.length) {
				$col.insertBefore($prev);
				tpRefreshResizers($col.closest('.tp-highlights-sortable-grid'));
				tpConsoleSyncModules();
				$col.css('background', '#eff6ff');
				setTimeout(function() { $col.css('background', '#f8fafc'); }, 250);
			}
		});

		// 🌟 卖点网格内卡片向右移动 (横向排版互换)
		$(document).on('click', '.js-tp-col-right', function(e) {
			e.preventDefault();
			var $col = $(this).closest('.tp-highlight-grid-col');
			var $next = $col.next('.tp-highlight-grid-col');
			if ($next.length) {
				$col.insertAfter($next);
				tpRefreshResizers($col.closest('.tp-highlights-sortable-grid'));
				tpConsoleSyncModules();
				$col.css('background', '#eff6ff');
				setTimeout(function() { $col.css('background', '#f8fafc'); }, 250);
			}
		});

		// 🌟 网格列分割线无级微调拖拽 (支持 2 列与 3 列所有模块，总宽 100% 恒定自适应)
		$(document).on('mousedown', '.tp-col-resizer', function(e) {
			e.preventDefault();
			e.stopPropagation();

			var $resizer = $(this);
			var resizerIdx = parseInt($resizer.data('resizer-idx'), 10);
			var $col = $resizer.closest('.tp-highlight-grid-col, .tp-dual-col, .tp-hero-col');
			var $grid = $col.closest('.tp-highlights-sortable-grid, .tp-dual-sortable-grid, .tp-hero-sortable-grid');
			var $card = $grid.closest('.tp-module-card');
			var $allCols = $grid.children('.tp-highlight-grid-col, .tp-dual-col, .tp-hero-col');
			var numCols = $allCols.length;

			var defaultRatios = numCols === 2 ? [50, 50] : [33.33, 33.34, 33.33];
			var currentRatios = $card.data('tp-ratios') || defaultRatios;
			if (!Array.isArray(currentRatios) || currentRatios.length !== numCols) {
				currentRatios = defaultRatios;
			}
			currentRatios = currentRatios.slice();

			var startX = e.pageX;
			var gridWidth = $grid.width();
			var gapTotal = (numCols - 1) * 16;
			var netWidth = gridWidth - gapTotal;
			if (netWidth <= 100) netWidth = 600;

			$resizer.addClass('is-active');
			$('body').css({ cursor: 'col-resize', 'user-select': 'none' });

			var minPct = 15; // 保证单列最小宽度不少于 15% 防止破坏布局

			$(document).on('mousemove.tpResizing', function(ev) {
				var deltaX = ev.pageX - startX;
				var deltaPct = (deltaX / netWidth) * 100;
				var finalRatios = [];

				if (numCols === 2) {
					// 2 列网格 (双图并排 / 工坊故事)
					var target0 = currentRatios[0] + deltaPct;
					target0 = Math.max(minPct, Math.min(100 - minPct, target0));
					var r0 = Math.round(target0 * 10) / 10;
					var r1 = Math.round((100 - r0) * 10) / 10;
					finalRatios = [r0, r1];
					$grid.css('grid-template-columns', r0 + 'fr ' + r1 + 'fr');
				} else if (numCols === 3) {
					// 3 列网格 (卖点网格)
					var newRatios = currentRatios.slice();
					if (resizerIdx === 0) {
						var target0 = currentRatios[0] + deltaPct;
						var max0 = 100 - (2 * minPct);
						target0 = Math.max(minPct, Math.min(max0, target0));
						newRatios[0] = target0;

						var remain = 100 - target0;
						var otherSum = currentRatios[1] + currentRatios[2];
						if (otherSum > 0) {
							newRatios[1] = remain * (currentRatios[1] / otherSum);
							newRatios[2] = remain * (currentRatios[2] / otherSum);
						} else {
							newRatios[1] = remain / 2;
							newRatios[2] = remain / 2;
						}
						if (newRatios[1] < minPct) {
							newRatios[1] = minPct;
							newRatios[2] = remain - minPct;
						} else if (newRatios[2] < minPct) {
							newRatios[2] = minPct;
							newRatios[1] = remain - minPct;
						}
					} else if (resizerIdx === 1) {
						var target2 = currentRatios[2] - deltaPct;
						var max2 = 100 - (2 * minPct);
						target2 = Math.max(minPct, Math.min(max2, target2));
						newRatios[2] = target2;

						var remain = 100 - target2;
						var otherSum = currentRatios[0] + currentRatios[1];
						if (otherSum > 0) {
							newRatios[0] = remain * (currentRatios[0] / otherSum);
							newRatios[1] = remain * (currentRatios[1] / otherSum);
						} else {
							newRatios[0] = remain / 2;
							newRatios[1] = remain / 2;
						}
						if (newRatios[0] < minPct) {
							newRatios[0] = minPct;
							newRatios[1] = remain - minPct;
						} else if (newRatios[1] < minPct) {
							newRatios[1] = minPct;
							newRatios[0] = remain - minPct;
						}
					}

					var r0 = Math.round(newRatios[0] * 10) / 10;
					var r1 = Math.round(newRatios[1] * 10) / 10;
					var r2 = Math.round((100 - r0 - r1) * 10) / 10;
					finalRatios = [r0, r1, r2];
					$grid.css('grid-template-columns', r0 + 'fr ' + r1 + 'fr ' + r2 + 'fr');
				}

				$card.data('tp-ratios', finalRatios);
				tpUpdateColPctTags($card, finalRatios);
			});

			$(document).one('mouseup.tpResizing', function() {
				$(document).off('mousemove.tpResizing');
				$resizer.removeClass('is-active');
				$('body').css({ cursor: '', 'user-select': '' });
				tpConsoleSyncModules();
			});
		});

		// 🌟 快捷比例预设按钮切换 (通用支持 2 列与 3 列所有预设)
		$(document).on('click', '.js-tp-preset', function(e) {
			e.preventDefault();
			var $btn = $(this);
			var ratios = $btn.data('ratios');
			if (!ratios || !Array.isArray(ratios) || !ratios.length) return;

			var $card = $btn.closest('.tp-module-card');
			var $grid = $card.find('.tp-highlights-sortable-grid, .tp-dual-sortable-grid, .tp-hero-sortable-grid');

			$card.data('tp-ratios', ratios);
			$grid.css('transition', 'grid-template-columns 0.25s ease');
			$grid.css('grid-template-columns', ratios.map(function(r) { return r + 'fr'; }).join(' '));
			setTimeout(function() {
				$grid.css('transition', '');
			}, 260);

			tpUpdateColPctTags($card, ratios);
			tpConsoleSyncModules();
		});

		// 🌟 双图并排画报：一键对调左右图文位置
		$(document).on('click', '.js-tp-dual-swap', function(e) {
			e.preventDefault();
			var $card = $(this).closest('.tp-module-card');
			var $cols = $card.find('.tp-dual-col');
			if ($cols.length !== 2) return;

			var $col0 = $cols.eq(0);
			var $col1 = $cols.eq(1);

			// 互换图片与说明文字
			var img0 = $col0.find('.js-tp-target-input').val();
			var img1 = $col1.find('.js-tp-target-input').val();
			var cap0 = $col0.find('.m-dual-caption').val();
			var cap1 = $col1.find('.m-dual-caption').val();

			$col0.find('.js-tp-target-input').val(img1);
			$col0.find('.js-tp-target-preview').attr('src', img1 || '');
			if (img1) {
				$col0.find('.tp-visual-media-box').removeClass('is-empty').addClass('has-image');
			} else {
				$col0.find('.tp-visual-media-box').removeClass('has-image').addClass('is-empty');
			}
			$col0.find('.m-dual-caption').val(cap1);

			$col1.find('.js-tp-target-input').val(img0);
			$col1.find('.js-tp-target-preview').attr('src', img0 || '');
			if (img0) {
				$col1.find('.tp-visual-media-box').removeClass('is-empty').addClass('has-image');
			} else {
				$col1.find('.tp-visual-media-box').removeClass('has-image').addClass('is-empty');
			}
			$col1.find('.m-dual-caption').val(cap0);

			// 视觉反馈动画
			$cols.css('background', '#eff6ff');
			setTimeout(function() { $cols.css('background', '#f8fafc'); }, 250);

			tpConsoleSyncModules();
		});

		// 🌟 工坊匠人故事：一键对调图文左右朝向与排版
		$(document).on('click', '.js-tp-hero-swap', function(e) {
			e.preventDefault();
			var $card = $(this).closest('.tp-module-card');
			var $grid = $card.find('.tp-hero-sortable-grid');
			var currentOrder = $card.data('tp-order') || 'img_left';
			var newOrder = (currentOrder === 'img_right') ? 'img_left' : 'img_right';

			var $colImg = $grid.find('.tp-hero-col-img');
			var $colText = $grid.find('.tp-hero-col-text');

			if (newOrder === 'img_right') {
				$colImg.insertAfter($colText);
				$card.find('.js-tp-hero-swap-text').text('当前：图右文左');
			} else {
				$colText.insertAfter($colImg);
				$card.find('.js-tp-hero-swap-text').text('当前：图左文右');
			}

			$card.attr('data-tp-order', newOrder).data('tp-order', newOrder);
			tpRefreshResizers($grid);

			$grid.find('.tp-hero-col').css('background', '#eff6ff');
			setTimeout(function() { $grid.find('.tp-hero-col').css('background', '#f8fafc'); }, 250);

			tpConsoleSyncModules();
		});

		// 🌟 全宽通栏海报：高度滑块自由微调
		$(document).on('input change', '.js-tp-banner-height', function() {
			var val = $(this).val();
			var $card = $(this).closest('.tp-module-card');
			$card.attr('data-tp-height', val).data('tp-height', val);
			$card.find('.tp-banner-height-disp').text(val + 'px');
			$card.find('.tp-banner-box').css('height', val + 'px');
			tpConsoleSyncModules();
		});

		// 🌟 全宽通栏海报：画幅比例快速切换
		$(document).on('click', '.js-tp-banner-ratio', function(e) {
			e.preventDefault();
			var $btn = $(this);
			var ratio = $btn.data('ratio');
			var $card = $btn.closest('.tp-module-card');
			$card.attr('data-tp-ratio', ratio).data('tp-ratio', ratio);
			$card.find('.js-tp-banner-ratio').removeClass('is-active');
			$btn.addClass('is-active');

			var $slider = $card.find('.js-tp-banner-height');
			var $disp = $card.find('.tp-banner-height-disp');
			var $box = $card.find('.tp-banner-box');
			var newH = 220;
			if (ratio === '16:9') newH = 320;
			else if (ratio === '21:9') newH = 240;
			else if (ratio === '3:1') newH = 180;
			else if (ratio === '4:3') newH = 380;
			else if (ratio === 'auto') newH = 220;

			$slider.val(newH);
			$disp.text(newH + 'px');
			$box.css('height', newH + 'px');
			$card.attr('data-tp-height', newH).data('tp-height', newH);

			tpConsoleSyncModules();
		});

		// 🌟 全宽通栏海报：文案版式切换
		$(document).on('click', '.js-tp-banner-style', function(e) {
			e.preventDefault();
			var $btn = $(this);
			var style = $btn.data('style');
			var $card = $btn.closest('.tp-module-card');
			$card.attr('data-tp-style', style).data('tp-style', style);
			$card.find('.js-tp-banner-style').removeClass('is-active');
			$btn.addClass('is-active');
			tpConsoleSyncModules();
		});

		// 初始化已有各模块卡片比例显示与激活预设高亮
		$('#tp-console-modules-list .tp-module-card').each(function() {
			var $card = $(this);
			var type = $card.data('module-type');
			if (type === 'highlights') {
				var ratios = $card.data('tp-ratios') || [33.33, 33.34, 33.33];
				tpUpdateColPctTags($card, ratios);
			} else if (type === 'dual_image' || type === 'hero_story') {
				var ratios = $card.data('tp-ratios') || [50, 50];
				tpUpdateColPctTags($card, ratios);
			}
		});

		// 监听模块化表单输入更新 JSON
		$(document).on('input change', '#tp-console-modules-list input, #tp-console-modules-list textarea', function() {
			tpConsoleSyncModules();
		});

		// 富文本内插入图片
		$('#js-tp-detail-add-media').on('click', function(e) {
			e.preventDefault();
			var frame = wp.media({
				title: '从媒体库选择插入图文详情',
				button: { text: '插入至详情' },
				multiple: true
			});
			frame.on('select', function() {
				var selection = frame.state().get('selection');
				selection.each(function(attachment) {
					var item = attachment.toJSON();
					if (window.send_to_editor) {
						window.send_to_editor('<p><img src="' + item.url + '" alt="' + (item.title || '') + '" style="max-width:100%; height:auto; display:block; margin:16px auto;"></p>');
					}
				});
			});
			frame.open();
		});

		// 初始化向导步骤
		tpGoToStep(tpCurrentStep);
	});
	</script>
	<?php
}
add_action( 'edit_form_after_editor', 'tp_render_product_wizard_after_editor' );

/**
 * 统一持久化商品电商全量核心数据 (Save Post Meta)
 */
function tp_save_product_master_console( $post_id ) {
	if ( ! isset( $_POST['tp_product_master_nonce'] ) || ! wp_verify_nonce( $_POST['tp_product_master_nonce'], 'tp_product_master_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;

	// 1. 基础信息与销售定价
	$fields = array(
		'tp_subtitle'           => 'text',
		'tp_brand'              => 'text',
		'tp_intro'              => 'textarea',
		'tp_shipping_template'  => 'text',
		'tp_sku'                => 'text',
		'tp_price'              => 'float',
		'tp_regular'            => 'float',
		'tp_stock'              => 'int',
		'tp_stock_alert'        => 'int',
		'tp_unit'               => 'text',
		'tp_weight'             => 'text',
		'tp_weight_unit'        => 'text',
		'tp_reward_points'      => 'int',
		'tp_reward_growth'      => 'int',
		'tp_point_limit'        => 'float',
		'tp_preview_status'     => 'int',
		'tp_is_new'             => 'int',
		'tp_hot'                => 'int',
		'tp_srv_return'         => 'int',
		'tp_srv_refund'         => 'int',
		'tp_srv_shipping'       => 'int',
		'tp_seo_title'          => 'text',
		'tp_seo_desc'           => 'textarea',
		'tp_seo_keywords'       => 'text',
		'tp_admin_note'         => 'textarea',
		'tp_promo_status'       => 'text',
		'tp_promo_start'        => 'text',
		'tp_promo_end'          => 'text',
		'tp_promo_price'        => 'float',
		'tp_limit_status'       => 'text',
		'tp_limit_start'        => 'text',
		'tp_limit_end'          => 'text',
		'tp_limit_count'        => 'int',
		'tp_member_price_status'=> 'text',
		'tp_member_price_gold'  => 'float',
		'tp_member_price_plat'  => 'float',
		'tp_member_price_diam'  => 'float',
		'tp_tier_price_status'  => 'text',
		'tp_tier_price_count'   => 'int',
		'tp_tier_price_val'     => 'float',
		'tp_full_disc_status'   => 'text',
		'tp_full_disc_min'      => 'float',
		'tp_full_disc_sub'      => 'float',
		// 步骤三参数 (TradePro 真实工坊规格)
		'tp_attr_type'          => 'text',
		'tp_materials'          => 'text',
		'tp_origin'             => 'text',
		'tp_dimensions'         => 'textarea',
		'tp_includes'           => 'textarea',
		'tp_care'               => 'textarea',
		'tp_shipping'           => 'textarea',
		// 下半部详情模式
		'tp_detail_mode'        => 'text',
	);

	foreach ( $fields as $key => $type ) {
		$val = $_POST[ $key ] ?? '';
		if ( 'float' === $type )    $val = '' === $val ? '' : (float) $val;
		if ( 'int' === $type )      $val = '' === $val ? '' : intval( $val );
		if ( 'text' === $type )     $val = sanitize_text_field( $val );
		if ( 'textarea' === $type ) $val = sanitize_textarea_field( $val );

		if ( '' === $val ) {
			delete_post_meta( $post_id, '_' . $key );
		} else {
			update_post_meta( $post_id, '_' . $key, $val );
		}
	}

	// 2. 详情可视化模块 JSON 保存
	if ( isset( $_POST['tp_detail_modules_json'] ) ) {
		$m_json = wp_unslash( $_POST['tp_detail_modules_json'] );
		update_post_meta( $post_id, '_tp_detail_modules', wp_slash( $m_json ) );
	}

	// 3. SKU 矩阵与规格 JSON 保存
	if ( isset( $_POST['tp_sku_matrix_json'] ) ) {
		$matrix_json = wp_unslash( $_POST['tp_sku_matrix_json'] );
		$matrix = json_decode( $matrix_json, true );
		if ( is_array( $matrix ) ) {
			update_post_meta( $post_id, '_tp_sku_matrix', $matrix );
		}
	}
	if ( isset( $_POST['tp_specs_json'] ) ) {
		$specs_json = wp_unslash( $_POST['tp_specs_json'] );
		update_post_meta( $post_id, '_tp_specs_json', wp_slash( $specs_json ) );
	}

	// 4. 5 位商品相册保存与自动同步封面图 (首张图自动映射为封面)
	if ( isset( $_POST['tp_gallery_urls_json'] ) ) {
		$g_json = wp_unslash( $_POST['tp_gallery_urls_json'] );
		$g_urls = json_decode( $g_json, true );
		if ( is_array( $g_urls ) ) {
			update_post_meta( $post_id, '_tp_gallery_urls', $g_urls );

			// 自动同步首张主图为 WordPress 原生特色图像封面
			if ( ! empty( $g_urls[0] ) ) {
				$att_id = attachment_url_to_postid( $g_urls[0] );
				if ( $att_id ) {
					set_post_thumbnail( $post_id, $att_id );
				}
			} else {
				delete_post_thumbnail( $post_id );
			}
		}
	}

	// 5. 商品所属分类保存
	if ( isset( $_POST['tp_product_cat'] ) ) {
		$cat_id = intval( $_POST['tp_product_cat'] );
		if ( $cat_id > 0 ) {
			wp_set_object_terms( $post_id, array( $cat_id ), 'pcategory' );
		} else {
			wp_set_object_terms( $post_id, array(), 'pcategory' );
		}
	}
}
add_action( 'save_post_products', 'tp_save_product_master_console' );
