<?php
/**
 * TradePro 现代电商商品创建与编辑中心 (1:1 高保真原型图复刻)
 * 包含双步骤向导 (基础信息 + 商品详情)、5大卡片 (基础信息、SKU规格矩阵、参数设置、物流配送、其它设置)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 渲染全功能商品添加/编辑页面
 */
function tp_render_product_edit_page() {
	$product_id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;
	$is_edit    = $product_id > 0;
	$post       = $is_edit ? get_post( $product_id ) : null;

	// 获取现有数据或默认值
	$title          = $post ? $post->post_title : '';
	$content        = $post ? $post->post_content : '';
	$status         = $post ? $post->post_status : 'publish';
	$sku            = $post ? get_post_meta( $product_id, '_tp_sku', true ) : '';
	$selling_points = $post ? get_post_meta( $product_id, '_tp_selling_points', true ) : '';
	$unit           = $post ? get_post_meta( $product_id, '_tp_unit', true ) : '件';
	$price          = $post ? get_post_meta( $product_id, '_tp_price', true ) : '';
	$regular_price  = $post ? get_post_meta( $product_id, '_tp_regular', true ) : '';
	$cost_price     = $post ? get_post_meta( $product_id, '_tp_cost_price', true ) : '';
	$low_stock      = $post ? get_post_meta( $product_id, '_tp_low_stock', true ) : '10';
	$stock          = $post ? get_post_meta( $product_id, '_tp_stock', true ) : '99';
	$weight         = $post ? get_post_meta( $product_id, '_tp_weight', true ) : '';
	$sales_count    = $post ? get_post_meta( $product_id, '_tp_sales', true ) : '0';
	$thumb_id       = $post ? get_post_thumbnail_id( $product_id ) : 0;
	$thumb_url      = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium' ) : '';
	$video_url      = $post ? get_post_meta( $product_id, '_tp_video', true ) : '';

	// 分类
	$current_terms = $post ? wp_get_object_terms( $product_id, 'pcategory', array( 'fields' => 'ids' ) ) : array();
	$selected_cat  = ! empty( $current_terms ) && ! is_wp_error( $current_terms ) ? $current_terms[0] : 0;
	$all_categories = get_terms( array(
		'taxonomy'   => 'pcategory',
		'hide_empty' => false,
	) );
	?>
	<div class="wrap tp-prod-edit-wrap">
		<style>
			:root {
				--tp-primary: #2563eb;
				--tp-primary-hover: #1d4ed8;
				--tp-border: #e2e8f0;
				--tp-border-focus: #2563eb;
				--tp-text: #1e293b;
				--tp-text-muted: #64748b;
				--tp-bg-card: #ffffff;
				--tp-bg-page: #f8fafc;
			}

			.tp-prod-edit-wrap {
				max-width: 1200px;
				margin: 15px 0 60px 0;
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
			}

			/* 顶部双步骤导航向导条 (Chevron Arrow Wizard) */
			.tp-steps-wizard {
				display: flex;
				background: #f1f5f9;
				border-radius: 4px;
				margin-bottom: 24px;
				border: 1px solid #e2e8f0;
				overflow: hidden;
				box-shadow: 0 1px 3px rgba(0,0,0,0.02);
			}
			.tp-step-tab {
				flex: 1;
				height: 48px;
				display: flex;
				align-items: center;
				justify-content: center;
				font-size: 14px;
				font-weight: 600;
				color: #475569;
				background: #f1f5f9;
				cursor: pointer;
				position: relative;
				user-select: none;
				transition: all 0.2s ease;
			}
			.tp-step-tab.active {
				background: var(--tp-primary);
				color: #fff;
			}
			/* 步骤 1 激活时的右向箭头 */
			.tp-step-tab.step-1.active::after {
				content: '';
				position: absolute;
				right: -16px;
				top: 0;
				width: 0;
				height: 0;
				border-top: 24px solid transparent;
				border-bottom: 24px solid transparent;
				border-left: 16px solid var(--tp-primary);
				z-index: 5;
			}
			/* 步骤 2 激活时的内凹切角 */
			.tp-step-tab.step-2.active::before {
				content: '';
				position: absolute;
				left: 0;
				top: 0;
				width: 0;
				height: 0;
				border-top: 24px solid transparent;
				border-bottom: 24px solid transparent;
				border-left: 16px solid #f1f5f9;
				z-index: 5;
			}

			/* 卡片容器 */
			.tp-edit-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 8px;
				padding: 24px 30px;
				margin-bottom: 20px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.02);
			}
			.tp-card-header {
				display: flex;
				align-items: center;
				gap: 10px;
				margin-bottom: 24px;
				padding-bottom: 14px;
				border-bottom: 1px solid #f1f5f9;
			}
			.tp-indicator-bar {
				width: 4px;
				height: 18px;
				background: var(--tp-primary);
				border-radius: 2px;
			}
			.tp-card-header h3 {
				margin: 0;
				font-size: 16px;
				font-weight: 700;
				color: var(--tp-text);
			}

			/* 表单行与栅格布局 */
			.tp-form-row {
				display: flex;
				align-items: flex-start;
				margin-bottom: 20px;
			}
			.tp-label-col {
				width: 110px;
				font-size: 13px;
				font-weight: 500;
				color: #475569;
				padding-top: 8px;
				text-align: right;
				margin-right: 18px;
				flex-shrink: 0;
			}
			.tp-label-col .required {
				color: #ef4444;
				margin-left: 2px;
			}
			.tp-control-col {
				flex: 1;
				max-width: 900px;
			}

			/* 输入框与下拉统一规范 */
			.tp-input-text {
				height: 36px;
				width: 100%;
				max-width: 400px;
				padding: 0 12px !important;
				border: 1px solid #cbd5e1 !important;
				border-radius: 4px !important;
				font-size: 13px !important;
				color: #334155 !important;
				background: #fff !important;
				outline: none !important;
				box-sizing: border-box !important;
				transition: border-color 0.2s, box-shadow 0.2s;
			}
			.tp-input-text:focus {
				border-color: var(--tp-primary) !important;
				box-shadow: 0 0 0 2px rgba(37,99,235,0.15) !important;
			}
			.tp-select {
				height: 36px !important;
				width: 100%;
				max-width: 260px;
				padding: 0 32px 0 12px !important;
				border: 1px solid #cbd5e1 !important;
				border-radius: 4px !important;
				font-size: 13px !important;
				color: #334155 !important;
				background: #fff url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e") no-repeat right 10px center / 14px !important;
				appearance: none !important;
				-webkit-appearance: none !important;
				outline: none !important;
				box-sizing: border-box !important;
				cursor: pointer;
				transition: border-color 0.2s;
			}
			.tp-select:focus {
				border-color: var(--tp-primary) !important;
				box-shadow: 0 0 0 2px rgba(37,99,235,0.15) !important;
			}
			.tp-hint-text {
				font-size: 12px;
				color: #94a3b8;
				margin-top: 6px;
			}

			/* 上传大卡片 */
			.tp-upload-box-wrapper {
				display: flex;
				gap: 12px;
				flex-wrap: wrap;
				align-items: center;
			}
			.tp-upload-dropzone {
				width: 90px;
				height: 90px;
				border: 1px dashed #cbd5e1;
				border-radius: 6px;
				background: #f8fafc;
				display: flex;
				flex-direction: column;
				align-items: center;
				justify-content: center;
				cursor: pointer;
				color: #94a3b8;
				font-size: 12px;
				transition: all 0.2s;
			}
			.tp-upload-dropzone:hover {
				border-color: var(--tp-primary);
				color: var(--tp-primary);
				background: #eff6ff;
			}
			.tp-upload-dropzone .dashicons {
				font-size: 24px;
				width: 24px;
				height: 24px;
				margin-bottom: 4px;
			}
			.tp-preview-item {
				width: 90px;
				height: 90px;
				border-radius: 6px;
				border: 1px solid #e2e8f0;
				position: relative;
				overflow: hidden;
				background: #000;
			}
			.tp-preview-item img, .tp-preview-item video {
				width: 100%;
				height: 100%;
				object-fit: cover;
			}
			.tp-preview-del {
				position: absolute;
				top: 4px;
				right: 4px;
				width: 18px;
				height: 18px;
				background: rgba(0,0,0,0.6);
				color: #fff;
				border-radius: 50%;
				display: flex;
				align-items: center;
				justify-content: center;
				font-size: 12px;
				cursor: pointer;
			}
			.tp-preview-del:hover { background: #ef4444; }

			/* 规格管理与 SKU 矩阵 */
			.tp-spec-box {
				background: #f8fafc;
				border: 1px dashed #cbd5e1;
				border-radius: 6px;
				padding: 16px 20px;
				margin-bottom: 16px;
			}
			.tp-spec-group {
				display: flex;
				align-items: center;
				gap: 12px;
				margin-bottom: 12px;
				flex-wrap: wrap;
			}
			.tp-spec-name-input {
				width: 120px;
				height: 32px;
				padding: 0 10px;
				border: 1px solid #cbd5e1;
				border-radius: 4px;
				font-size: 13px;
				background: #fff;
			}
			.tp-spec-tag {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				padding: 4px 10px;
				background: #fff;
				border: 1px solid #cbd5e1;
				border-radius: 4px;
				font-size: 12px;
				color: #334155;
			}
			.tp-spec-tag-remove {
				cursor: pointer;
				color: #94a3b8;
				font-size: 14px;
			}
			.tp-spec-tag-remove:hover { color: #ef4444; }

			/* SKU 矩阵表格 */
			.tp-sku-matrix-table {
				width: 100%;
				border-collapse: collapse;
				margin-top: 14px;
				background: #fff;
				border: 1px solid #e2e8f0;
				border-radius: 6px;
				overflow: hidden;
				font-size: 13px;
			}
			.tp-sku-matrix-table th {
				background: #f8fafc;
				padding: 10px 14px;
				font-weight: 600;
				color: #475569;
				border-bottom: 1px solid #e2e8f0;
				text-align: left;
			}
			.tp-sku-matrix-table td {
				padding: 10px 14px;
				border-bottom: 1px solid #f1f5f9;
				vertical-align: middle;
			}
			.tp-sku-input {
				height: 32px;
				padding: 0 8px !important;
				border: 1px solid #cbd5e1 !important;
				border-radius: 4px !important;
				font-size: 12px !important;
				width: 100px;
				box-sizing: border-box !important;
				background: #fff !important;
			}
			.tp-sku-input:focus {
				border-color: var(--tp-primary) !important;
			}

			/* 参数设置行 */
			.tp-param-list {
				display: flex;
				flex-direction: column;
				gap: 10px;
			}
			.tp-param-row {
				display: flex;
				align-items: center;
				gap: 12px;
				background: #f8fafc;
				padding: 10px 16px;
				border-radius: 6px;
				border: 1px solid #e2e8f0;
			}
			.tp-param-drag {
				color: #94a3b8;
				cursor: grab;
				font-size: 16px;
			}
			.tp-param-name {
				width: 100px;
				font-size: 13px;
				font-weight: 600;
				color: #334155;
			}

			/* 复选框与单选按钮 */
			.tp-check-group {
				display: inline-flex;
				align-items: center;
				gap: 18px;
				flex-wrap: wrap;
				font-size: 13px;
				color: #334155;
			}
			.tp-check-item {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				cursor: pointer;
				user-select: none;
			}
			.tp-check-item input[type="checkbox"],
			.tp-check-item input[type="radio"] {
				margin: 0 !important;
				cursor: pointer;
			}

			/* 按钮系统 */
			.tp-btn-blue {
				background: var(--tp-primary);
				border: 1px solid var(--tp-primary);
				color: #fff;
				padding: 0 16px;
				height: 32px;
				border-radius: 4px;
				font-size: 13px;
				font-weight: 600;
				cursor: pointer;
				display: inline-flex;
				align-items: center;
				gap: 4px;
				transition: all 0.2s;
			}
			.tp-btn-blue:hover {
				background: var(--tp-primary-hover);
				border-color: var(--tp-primary-hover);
			}
			.tp-btn-white {
				background: #fff;
				border: 1px solid #cbd5e1;
				color: #334155;
				padding: 0 16px;
				height: 32px;
				border-radius: 4px;
				font-size: 13px;
				font-weight: 500;
				cursor: pointer;
				display: inline-flex;
				align-items: center;
				transition: all 0.2s;
				text-decoration: none;
			}
			.tp-btn-white:hover {
				background: #f8fafc;
				border-color: #94a3b8;
				color: #0f172a;
			}

			/* 富文本商品详情编辑器 (1:1 原型图 Toolbar) */
			.tp-editor-box {
				border: 1px solid #cbd5e1;
				border-radius: 6px;
				overflow: hidden;
				background: #fff;
			}
			.tp-editor-toolbar {
				background: #fff;
				border-bottom: 1px solid #e2e8f0;
				padding: 10px 14px;
				display: flex;
				align-items: center;
				gap: 16px;
				flex-wrap: wrap;
			}
			.tp-toolbar-btn {
				font-size: 14px;
				font-weight: 600;
				color: #475569;
				cursor: pointer;
				padding: 4px 6px;
				border-radius: 4px;
				user-select: none;
				display: inline-flex;
				align-items: center;
				justify-content: center;
			}
			.tp-toolbar-btn:hover {
				background: #f1f5f9;
				color: var(--tp-primary);
			}
			.tp-editor-content-area {
				min-height: 450px;
				padding: 20px;
				outline: none;
				font-size: 14px;
				line-height: 1.6;
				color: #1e293b;
			}

			/* 底部常驻悬浮操作条 (Sticky Action Footer) */
			.tp-edit-footer-bar {
				position: sticky;
				bottom: 0;
				background: #fff;
				border-top: 1px solid #e2e8f0;
				padding: 14px 30px;
				margin-top: 30px;
				display: flex;
				align-items: center;
				justify-content: center;
				gap: 14px;
				box-shadow: 0 -4px 12px rgba(0,0,0,0.03);
				z-index: 999;
				border-radius: 8px;
			}
			.tp-edit-footer-bar .tp-btn-blue {
				height: 38px;
				padding: 0 28px;
				font-size: 14px;
			}
			.tp-edit-footer-bar .tp-btn-white {
				height: 38px;
				padding: 0 24px;
				font-size: 14px;
			}
		</style>

		<!-- 1. 顶部双步骤导航向导条 -->
		<div class="tp-steps-wizard">
			<div class="tp-step-tab step-1 active" id="js-step-tab-1">
				<span><?php _e( '编辑商品基本信息', 'tradepro' ); ?></span>
			</div>
			<div class="tp-step-tab step-2" id="js-step-tab-2">
				<span><?php _e( '编辑商品详情', 'tradepro' ); ?></span>
			</div>
		</div>

		<form id="tp-product-full-form">
			<input type="hidden" name="product_id" id="tp-field-product-id" value="<?php echo esc_attr( $product_id ); ?>">

			<!-- ==================== 第一步：编辑商品基本信息 ==================== -->
			<div id="tp-step-pane-1">

				<!-- 基础信息卡片 -->
				<div class="tp-edit-card">
					<div class="tp-card-header">
						<div class="tp-indicator-bar"></div>
						<h3><?php _e( '基础信息', 'tradepro' ); ?></h3>
					</div>

					<!-- 商品图片 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '商品图片', 'tradepro' ); ?><span class="required">*</span></div>
						<div class="tp-control-col">
							<div class="tp-upload-box-wrapper" id="tp-gallery-preview-wrapper">
								<input type="hidden" name="thumb_id" id="tp-field-thumb-id" value="<?php echo esc_attr( $thumb_id ); ?>">
								<?php if ( $thumb_url ) : ?>
									<div class="tp-preview-item" id="tp-main-thumb-preview">
										<img src="<?php echo esc_url( $thumb_url ); ?>">
										<span class="tp-preview-del" id="js-del-main-thumb">×</span>
									</div>
								<?php endif; ?>
								<div class="tp-upload-dropzone" id="js-upload-images-btn">
									<span class="dashicons dashicons-plus-alt2"></span>
									<span><?php _e( '+ 上传图片', 'tradepro' ); ?></span>
								</div>
							</div>
							<div class="tp-hint-text"><?php _e( '建议尺寸：800*800像素，拖拽图片可以调整顺序，最多上传15张', 'tradepro' ); ?></div>
						</div>
					</div>

					<!-- 商品视频 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '商品视频', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<div class="tp-upload-box-wrapper" id="tp-video-preview-wrapper">
								<input type="hidden" name="video_url" id="tp-field-video-url" value="<?php echo esc_attr( $video_url ); ?>">
								<?php if ( $video_url ) : ?>
									<div class="tp-preview-item" id="tp-main-video-preview">
										<video src="<?php echo esc_url( $video_url ); ?>" controls></video>
										<span class="tp-preview-del" id="js-del-main-video">×</span>
									</div>
								<?php endif; ?>
								<div class="tp-upload-dropzone" id="js-upload-video-btn">
									<span class="dashicons dashicons-video-alt3"></span>
									<span><?php _e( '+ 上传视频', 'tradepro' ); ?></span>
								</div>
							</div>
							<div class="tp-hint-text"><?php _e( '视频最长支持10分钟', 'tradepro' ); ?></div>
						</div>
					</div>

					<!-- 商品名称 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '商品名称', 'tradepro' ); ?><span class="required">*</span></div>
						<div class="tp-control-col">
							<input type="text" name="post_title" id="tp-field-title" class="tp-input-text" placeholder="<?php _e( '请输入', 'tradepro' ); ?>" value="<?php echo esc_attr( $title ); ?>">
						</div>
					</div>

					<!-- 商品编码 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '商品编码', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<input type="text" name="sku" id="tp-field-sku" class="tp-input-text" placeholder="<?php _e( '请输入', 'tradepro' ); ?>" value="<?php echo esc_attr( $sku ); ?>">
						</div>
					</div>

					<!-- 商品分类 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '商品分类', 'tradepro' ); ?><span class="required">*</span></div>
						<div class="tp-control-col">
							<select name="category" id="tp-field-category" class="tp-select">
								<option value="0"><?php _e( '请选择', 'tradepro' ); ?></option>
								<?php if ( ! is_wp_error( $all_categories ) && ! empty( $all_categories ) ) : ?>
									<?php foreach ( $all_categories as $c ) : ?>
										<option value="<?php echo esc_attr( $c->term_id ); ?>" <?php selected( $selected_cat, $c->term_id ); ?>><?php echo esc_html( $c->name ); ?></option>
									<?php endforeach; ?>
								<?php endif; ?>
							</select>
						</div>
					</div>

					<!-- 商品卖点 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '商品卖点', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<input type="text" name="selling_points" id="tp-field-selling-points" class="tp-input-text" style="max-width: 600px;" placeholder="<?php _e( '请输入', 'tradepro' ); ?>" value="<?php echo esc_attr( $selling_points ); ?>">
							<div class="tp-hint-text"><?php _e( '填写后，将在商详标题下方展示此卖点信息', 'tradepro' ); ?></div>
						</div>
					</div>

					<!-- 库存单位 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '库存单位', 'tradepro' ); ?><span class="required">*</span></div>
						<div class="tp-control-col" style="display:flex; align-items:center; gap:12px;">
							<select name="unit" id="tp-field-unit" class="tp-select" style="max-width: 200px;">
								<option value="件" <?php selected( $unit, '件' ); ?>>件</option>
								<option value="个" <?php selected( $unit, '个' ); ?>>个</option>
								<option value="套" <?php selected( $unit, '套' ); ?>>套</option>
								<option value="箱" <?php selected( $unit, '箱' ); ?>>箱</option>
								<option value="包" <?php selected( $unit, '包' ); ?>>包</option>
								<option value="台" <?php selected( $unit, '台' ); ?>>台</option>
								<option value="盒" <?php selected( $unit, '盒' ); ?>>盒</option>
							</select>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_units' ) ); ?>" target="_blank" id="js-unit-manage-btn" style="color:var(--tp-primary); text-decoration:none; font-size:13px; font-weight:500;">+单位管理</a>
						</div>
					</div>
				</div>

				<!-- 规格信息卡片 (SKU 矩阵) -->
				<div class="tp-edit-card">
					<div class="tp-card-header">
						<div class="tp-indicator-bar"></div>
						<h3><?php _e( '规格信息', 'tradepro' ); ?></h3>
					</div>

					<!-- 规格设置 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '规格设置', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<div class="tp-spec-box">
								<button type="button" class="tp-btn-blue" id="js-add-spec-group-btn" style="margin-bottom:14px;">
									<span class="dashicons dashicons-plus-alt2" style="font-size:14px; width:14px; height:14px;"></span> <?php _e( '添加规格项', 'tradepro' ); ?>
								</button>

								<!-- 规格项列表容器 -->
								<div id="tp-spec-groups-container">
									<!-- 预设规格项 1: 颜色 -->
									<div class="tp-spec-group" data-spec-index="1">
										<span style="font-size:13px; color:#64748b;"><?php _e( '规格项1:', 'tradepro' ); ?></span>
										<input type="text" class="tp-spec-name-input" value="颜色" placeholder="规格名称">
										<div class="tp-spec-tags-wrapper" style="display:inline-flex; gap:8px; align-items:center; flex-wrap:wrap;">
											<span class="tp-spec-tag">黑色 <span class="tp-spec-tag-remove">×</span></span>
											<span class="tp-spec-tag">红色 <span class="tp-spec-tag-remove">×</span></span>
											<input type="text" class="tp-new-prop-input" placeholder="请输入" style="width:80px; height:28px; border:1px solid #cbd5e1; border-radius:4px; font-size:12px; padding:0 6px;">
											<button type="button" class="tp-btn-white js-btn-add-prop-val" style="height:28px; padding:0 8px; font-size:12px; color:var(--tp-primary); border-color:var(--tp-primary);">+添加属性值</button>
										</div>
									</div>

									<!-- 预设规格项 2: 套餐 -->
									<div class="tp-spec-group" data-spec-index="2">
										<span style="font-size:13px; color:#64748b;"><?php _e( '规格项2:', 'tradepro' ); ?></span>
										<input type="text" class="tp-spec-name-input" value="套餐" placeholder="规格名称">
										<div class="tp-spec-tags-wrapper" style="display:inline-flex; gap:8px; align-items:center; flex-wrap:wrap;">
											<span class="tp-spec-tag">官方标配 <span class="tp-spec-tag-remove">×</span></span>
											<span class="tp-spec-tag">套餐一 <span class="tp-spec-tag-remove">×</span></span>
											<input type="text" class="tp-new-prop-input" placeholder="请输入" style="width:80px; height:28px; border:1px solid #cbd5e1; border-radius:4px; font-size:12px; padding:0 6px;">
											<button type="button" class="tp-btn-white js-btn-add-prop-val" style="height:28px; padding:0 8px; font-size:12px; color:var(--tp-primary); border-color:var(--tp-primary);">+添加属性值</button>
										</div>
									</div>
								</div>

								<div class="tp-hint-text"><?php _e( '商品有多种规格时，请添加规格值，可拖动属性值排序。', 'tradepro' ); ?></div>
							</div>
						</div>
					</div>

					<!-- 规格信息明细大表 (SKU Matrix Table 1:1 原型图) -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '规格信息', 'tradepro' ); ?><span class="required">*</span></div>
						<div class="tp-control-col" style="overflow-x:auto;">
							<table class="tp-sku-matrix-table" id="tp-sku-matrix-table">
								<thead>
									<tr>
										<th>颜色</th>
										<th>套餐</th>
										<th style="width:50px;">图片</th>
										<th>规格编码</th>
										<th>零售价* (元)</th>
										<th>成本价 (元)</th>
										<th>库存预警值</th>
										<th>库存*</th>
										<th>重量（Kg）</th>
										<th style="width:70px; text-align:center;">销量</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>黑色</td>
										<td>官方标配</td>
										<td><button type="button" class="tp-btn-white js-sku-upload-btn" style="height:26px; padding:0 6px;" title="上传/选择规格图片">+</button></td>
										<td><input type="text" class="tp-sku-input" placeholder="请输入"></td>
										<td><input type="number" step="0.01" class="tp-sku-input" placeholder="请输入" value="<?php echo esc_attr( $price ); ?>"></td>
										<td><input type="number" step="0.01" class="tp-sku-input" placeholder="请输入" value="<?php echo esc_attr( $cost_price ); ?>"></td>
										<td><input type="number" class="tp-sku-input" placeholder="请输入" value="10"></td>
										<td><input type="number" class="tp-sku-input" placeholder="请输入" value="99"></td>
										<td><input type="number" step="0.01" class="tp-sku-input" placeholder="请输入" value="<?php echo esc_attr( $weight ); ?>"></td>
										<td style="text-align:center; color:#64748b;">0</td>
									</tr>
									<tr>
										<td>黑色</td>
										<td>套餐一</td>
										<td><button type="button" class="tp-btn-white js-sku-upload-btn" style="height:26px; padding:0 6px;" title="上传/选择规格图片">+</button></td>
										<td><input type="text" class="tp-sku-input" placeholder="请输入"></td>
										<td><input type="number" step="0.01" class="tp-sku-input" placeholder="请输入" value="<?php echo esc_attr( $price ); ?>"></td>
										<td><input type="number" step="0.01" class="tp-sku-input" placeholder="请输入" value="<?php echo esc_attr( $cost_price ); ?>"></td>
										<td><input type="number" class="tp-sku-input" placeholder="请输入" value="10"></td>
										<td><input type="number" class="tp-sku-input" placeholder="请输入" value="99"></td>
										<td><input type="number" step="0.01" class="tp-sku-input" placeholder="请输入" value="<?php echo esc_attr( $weight ); ?>"></td>
										<td style="text-align:center; color:#64748b;">0</td>
									</tr>
									<tr>
										<td>红色</td>
										<td>官方标配</td>
										<td><button type="button" class="tp-btn-white js-sku-upload-btn" style="height:26px; padding:0 6px;" title="上传/选择规格图片">+</button></td>
										<td><input type="text" class="tp-sku-input" placeholder="请输入"></td>
										<td><input type="number" step="0.01" class="tp-sku-input" placeholder="请输入" value="<?php echo esc_attr( $price ); ?>"></td>
										<td><input type="number" step="0.01" class="tp-sku-input" placeholder="请输入" value="<?php echo esc_attr( $cost_price ); ?>"></td>
										<td><input type="number" class="tp-sku-input" placeholder="请输入" value="10"></td>
										<td><input type="number" class="tp-sku-input" placeholder="请输入" value="99"></td>
										<td><input type="number" step="0.01" class="tp-sku-input" placeholder="请输入" value="<?php echo esc_attr( $weight ); ?>"></td>
										<td style="text-align:center; color:#64748b;">0</td>
									</tr>
									<tr>
										<td>红色</td>
										<td>套餐一</td>
										<td><button type="button" class="tp-btn-white js-sku-upload-btn" style="height:26px; padding:0 6px;" title="上传/选择规格图片">+</button></td>
										<td><input type="text" class="tp-sku-input" placeholder="请输入"></td>
										<td><input type="number" step="0.01" class="tp-sku-input" placeholder="请输入" value="<?php echo esc_attr( $price ); ?>"></td>
										<td><input type="number" step="0.01" class="tp-sku-input" placeholder="请输入" value="<?php echo esc_attr( $cost_price ); ?>"></td>
										<td><input type="number" class="tp-sku-input" placeholder="请输入" value="10"></td>
										<td><input type="number" class="tp-sku-input" placeholder="请输入" value="99"></td>
										<td><input type="number" step="0.01" class="tp-sku-input" placeholder="请输入" value="<?php echo esc_attr( $weight ); ?>"></td>
										<td style="text-align:center; color:#64748b;">0</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>

					<!-- 单规格/基准定价与库存 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '零售价', 'tradepro' ); ?><span class="required">*</span></div>
						<div class="tp-control-col">
							<div style="display:flex; align-items:center; gap:8px;">
								<span style="color:#64748b; font-size:14px;">¥</span>
								<input type="number" step="0.01" name="price" id="tp-field-price" class="tp-input-text" style="max-width:260px;" placeholder="<?php _e( '请输入', 'tradepro' ); ?>" value="<?php echo esc_attr( $price ); ?>">
							</div>
						</div>
					</div>

					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '划线价', 'tradepro' ); ?></div>
						<div class="tp-control-col" style="display:flex; align-items:center; gap:16px;">
							<div style="display:flex; align-items:center; gap:8px;">
								<span style="color:#64748b; font-size:14px;">¥</span>
								<input type="number" step="0.01" name="regular_price" id="tp-field-regular-price" class="tp-input-text" style="max-width:260px;" placeholder="<?php _e( '请输入', 'tradepro' ); ?>" value="<?php echo esc_attr( $regular_price ); ?>">
							</div>
							<label class="tp-check-item">
								<input type="checkbox" name="show_regular" value="1" checked> <?php _e( '显示划线价', 'tradepro' ); ?>
							</label>
						</div>
					</div>

					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '成本价', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<div style="display:flex; align-items:center; gap:8px;">
								<span style="color:#64748b; font-size:14px;">¥</span>
								<input type="number" step="0.01" name="cost_price" id="tp-field-cost-price" class="tp-input-text" style="max-width:260px;" placeholder="<?php _e( '请输入', 'tradepro' ); ?>" value="<?php echo esc_attr( $cost_price ); ?>">
							</div>
						</div>
					</div>

					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '库存预警值', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<input type="number" name="low_stock" id="tp-field-low-stock" class="tp-input-text" style="max-width:260px;" placeholder="<?php _e( '请输入', 'tradepro' ); ?>" value="<?php echo esc_attr( $low_stock ); ?>">
						</div>
					</div>

					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '商品库存', 'tradepro' ); ?><span class="required">*</span></div>
						<div class="tp-control-col">
							<input type="number" name="stock" id="tp-field-stock" class="tp-input-text" style="max-width:260px;" placeholder="<?php _e( '请输入', 'tradepro' ); ?>" value="<?php echo esc_attr( $stock ); ?>">
						</div>
					</div>

					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '重量', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<div style="display:flex; align-items:center; gap:8px;">
								<span style="color:#64748b; font-size:13px;">Kg</span>
								<input type="number" step="0.01" name="weight" id="tp-field-weight" class="tp-input-text" style="max-width:260px;" placeholder="<?php _e( '请输入', 'tradepro' ); ?>" value="<?php echo esc_attr( $weight ); ?>">
							</div>
						</div>
					</div>

					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '销量', 'tradepro' ); ?></div>
						<div class="tp-control-col" style="padding-top:8px; font-size:13px; color:#334155; font-weight:600;">
							<?php echo esc_html( $sales_count ? $sales_count : '0' ); ?>
						</div>
					</div>
				</div>

				<!-- 参数设置卡片 -->
				<div class="tp-edit-card">
					<div class="tp-card-header">
						<div class="tp-indicator-bar"></div>
						<h3><?php _e( '参数设置', 'tradepro' ); ?></h3>
					</div>

					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '添加参数', 'tradepro' ); ?></div>
						<div class="tp-control-col" style="display:flex; align-items:center; gap:12px;">
							<div style="position:relative; width:260px;">
								<input type="text" class="tp-input-text" placeholder="请选择" style="width:100%;">
								<span class="dashicons dashicons-search" style="position:absolute; right:10px; top:10px; color:#94a3b8; font-size:16px;"></span>
							</div>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_params' ) ); ?>" target="_blank" style="color:var(--tp-primary); text-decoration:none; font-size:13px; font-weight:500;">+参数管理</a>
						</div>
					</div>

					<!-- 动态参数列表 -->
					<div class="tp-param-list" style="margin-left: 128px;">
						<div class="tp-param-row">
							<span class="tp-param-drag">≡↓</span>
							<span class="tp-param-name">商品毛重</span>
							<input type="text" class="tp-input-text" style="max-width:300px; height:32px;" placeholder="请输入">
						</div>
						<div class="tp-param-row">
							<span class="tp-param-drag">≡↓</span>
							<span class="tp-param-name">商品产地</span>
							<input type="text" class="tp-input-text" style="max-width:300px; height:32px;" placeholder="请输入">
						</div>
						<div class="tp-param-row">
							<span class="tp-param-drag">≡↓</span>
							<span class="tp-param-name">像素</span>
							<input type="text" class="tp-input-text" style="max-width:300px; height:32px;" placeholder="请输入">
						</div>
						<div class="tp-param-row">
							<span class="tp-param-drag">≡↓</span>
							<span class="tp-param-name">类型</span>
							<input type="text" class="tp-input-text" style="max-width:300px; height:32px;" placeholder="请输入">
						</div>
						<div class="tp-param-row">
							<span class="tp-param-drag">≡↓</span>
							<span class="tp-param-name">照片输出</span>
							<div class="tp-check-group">
								<label class="tp-check-item"><input type="checkbox" checked> 14bit功能</label>
								<label class="tp-check-item"><input type="checkbox" checked> 5轴防抖</label>
								<label class="tp-check-item"><input type="checkbox" checked> 4K视频</label>
								<label class="tp-check-item"><input type="checkbox" checked> 高速连拍</label>
								<label class="tp-check-item"><input type="checkbox" checked> Wi-Fi</label>
							</div>
						</div>
						<div class="tp-param-row">
							<span class="tp-param-drag">≡↓</span>
							<span class="tp-param-name">适用场景</span>
							<div class="tp-check-group">
								<label class="tp-check-item"><input type="checkbox" checked> 风光摄影</label>
								<label class="tp-check-item"><input type="checkbox" checked> 全景拍摄</label>
								<label class="tp-check-item"><input type="checkbox" checked> 运动抓拍镜头</label>
							</div>
						</div>
						<div class="tp-param-row">
							<span class="tp-param-drag">≡↓</span>
							<span class="tp-param-name">适用对象</span>
							<select class="tp-select" style="max-width:200px; height:32px;">
								<option>请选择</option>
								<option selected>摄影爱好者 / 专业人士</option>
							</select>
						</div>
					</div>
				</div>

				<!-- 物流配送卡片 -->
				<div class="tp-edit-card">
					<div class="tp-card-header">
						<div class="tp-indicator-bar"></div>
						<h3><?php _e( '物流配送', 'tradepro' ); ?></h3>
					</div>

					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '配送方式', 'tradepro' ); ?><span class="required">*</span></div>
						<div class="tp-control-col">
							<div class="tp-check-group">
								<label class="tp-check-item"><input type="checkbox" name="shipping_type[]" value="express" checked> <?php _e( '快递发货', 'tradepro' ); ?></label>
								<label class="tp-check-item"><input type="checkbox" name="shipping_type[]" value="city" checked> <?php _e( '同城配送', 'tradepro' ); ?></label>
								<label class="tp-check-item"><input type="checkbox" name="shipping_type[]" value="pickup" checked> <?php _e( '到店自提', 'tradepro' ); ?></label>
							</div>
						</div>
					</div>

					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '发货地', 'tradepro' ); ?></div>
						<div class="tp-control-col" style="display:flex; align-items:center; gap:16px;">
							<label class="tp-check-item"><input type="checkbox" checked> <?php _e( '设置发货地', 'tradepro' ); ?></label>
							<select class="tp-select" style="max-width:220px;">
								<option><?php _e( '请选择', 'tradepro' ); ?></option>
								<option selected><?php _e( '华东一号智能总仓', 'tradepro' ); ?></option>
							</select>
						</div>
					</div>

					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '运费设置', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<div style="display:flex; flex-direction:column; gap:10px;">
								<label class="tp-check-item">
									<input type="radio" name="shipping_fee_type" value="free" checked> <?php _e( '包邮', 'tradepro' ); ?>
								</label>
								<div style="display:flex; align-items:center; gap:12px;">
									<label class="tp-check-item">
										<input type="radio" name="shipping_fee_type" value="template"> <?php _e( '运费模板', 'tradepro' ); ?>
									</label>
									<select class="tp-select" style="max-width:200px; height:32px;">
										<option><?php _e( '请选择', 'tradepro' ); ?></option>
									</select>
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_order_freight' ) ); ?>" target="_blank" style="color:var(--tp-primary); text-decoration:none; font-size:13px;">+模板管理</a>
								</div>
							</div>
						</div>
					</div>

					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '物流时效模板', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<div style="display:flex; align-items:center; gap:16px;">
								<label class="tp-check-item"><input type="radio" name="delivery_time_mode" value="off" checked> <?php _e( '关闭', 'tradepro' ); ?></label>
								<label class="tp-check-item"><input type="radio" name="delivery_time_mode" value="on"> <?php _e( '开启', 'tradepro' ); ?></label>
								<select class="tp-select" style="max-width:180px; height:32px;">
									<option><?php _e( '请选择', 'tradepro' ); ?></option>
								</select>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_order_dispatch' ) ); ?>" target="_blank" style="color:var(--tp-primary); text-decoration:none; font-size:13px;">+模板管理</a>
							</div>
						</div>
					</div>
				</div>

				<!-- 其它设置卡片 -->
				<div class="tp-edit-card">
					<div class="tp-card-header">
						<div class="tp-indicator-bar"></div>
						<h3><?php _e( '其它设置', 'tradepro' ); ?></h3>
					</div>

					<!-- 售后服务 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '售后服务', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<div style="display:flex; flex-direction:column; gap:10px;">
								<label class="tp-check-item"><input type="checkbox" checked> <?php _e( '允许买家申请退货', 'tradepro' ); ?></label>
								<label class="tp-check-item"><input type="checkbox" checked> <?php _e( '7天无理由', 'tradepro' ); ?></label>
								<div style="display:flex; align-items:center; gap:12px;">
									<label class="tp-check-item"><input type="checkbox"> <?php _e( '保价', 'tradepro' ); ?></label>
									<select class="tp-select" style="max-width:200px; height:32px;">
										<option><?php _e( '请选择保价时长', 'tradepro' ); ?></option>
										<option>15天保价</option>
										<option>30天保价</option>
									</select>
								</div>
							</div>
						</div>
					</div>

					<!-- 上架设置 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '上架设置', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<div class="tp-check-group">
								<label class="tp-check-item"><input type="radio" name="post_status" value="publish" <?php checked( $status, 'publish' ); ?>> <?php _e( '立即上架', 'tradepro' ); ?></label>
								<label class="tp-check-item"><input type="radio" name="post_status" value="draft" <?php checked( $status, 'draft' ); ?>> <?php _e( '暂不上架', 'tradepro' ); ?></label>
							</div>
						</div>
					</div>

					<!-- 开售时间 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '开售时间', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
								<label class="tp-check-item"><input type="radio" name="sale_time_mode" value="now" checked> <?php _e( '立即开售', 'tradepro' ); ?></label>
								<label class="tp-check-item"><input type="radio" name="sale_time_mode" value="scheduled"> <?php _e( '定时开售', 'tradepro' ); ?></label>
								<input type="text" class="tp-input-text" placeholder="请选择日期" style="max-width:180px; height:32px;">
								<input type="text" class="tp-input-text" value="12 : 00" style="max-width:90px; height:32px; text-align:center;">
							</div>
						</div>
					</div>

					<!-- 限购 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '限购', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<label class="tp-check-item"><input type="checkbox"> <?php _e( '设置每人限购数量', 'tradepro' ); ?></label>
						</div>
					</div>

					<!-- 隐藏销量 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '隐藏销量', 'tradepro' ); ?></div>
						<div class="tp-control-col" style="display:flex; align-items:center; gap:14px;">
							<label class="tp-check-item"><input type="checkbox"> <?php _e( '不显示该商品销量', 'tradepro' ); ?></label>
							<div style="display:inline-flex; align-items:center; border:1px solid #cbd5e1; border-radius:4px; height:32px; overflow:hidden;">
								<span style="padding:0 8px; background:#f8fafc; font-size:12px; color:#64748b; border-right:1px solid #cbd5e1; line-height:32px;">件</span>
								<input type="text" placeholder="请输入" style="border:none !important; width:100px; padding:0 8px; font-size:12px; outline:none !important;">
							</div>
						</div>
					</div>

					<!-- 隐藏商品 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '隐藏商品', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<label class="tp-check-item"><input type="checkbox"> <?php _e( '设置商品不在商城中显示', 'tradepro' ); ?></label>
						</div>
					</div>

					<!-- 商品推广 -->
					<div class="tp-form-row">
						<div class="tp-label-col"><?php _e( '商品推广', 'tradepro' ); ?></div>
						<div class="tp-control-col">
							<label class="tp-check-item"><input type="checkbox" checked> <?php _e( '允许插入种草内容中推广', 'tradepro' ); ?></label>
							<div class="tp-hint-text"><?php _e( '用户通过种草官的种草内容关联的商品链接下单，种草官可获取设置的收益', 'tradepro' ); ?></div>
						</div>
					</div>
				</div>

			</div>
			<!-- ==================== 结束第一步 ==================== -->

			<!-- ==================== 第二步：编辑商品详情 ==================== -->
			<div id="tp-step-pane-2" style="display:none;">
				<div class="tp-edit-card">
					<div class="tp-card-header">
						<div class="tp-indicator-bar"></div>
						<h3><?php _e( '商品详情', 'tradepro' ); ?></h3>
					</div>

					<div class="tp-editor-box">
						<!-- 1:1 原型图富文本工具条 (Rich Editor Toolbar) -->
						<div class="tp-editor-toolbar" id="tp-custom-editor-toolbar">
							<span class="tp-toolbar-btn" data-cmd="formatBlock" data-val="h2" title="标题"><b>H</b></span>
							<span class="tp-toolbar-btn" data-cmd="bold" title="粗体"><b>B</b></span>
							<span class="tp-toolbar-btn" data-cmd="fontSize" data-val="4" title="字号">T</span>
							<span class="tp-toolbar-btn" data-cmd="removeFormat" title="清除格式">T\</span>
							<span class="tp-toolbar-btn" data-cmd="italic" title="斜体"><i>I</i></span>
							<span class="tp-toolbar-btn" data-cmd="underline" title="下划线"><u>U</u></span>
							<span class="tp-toolbar-btn" data-cmd="strikeThrough" title="删除线"><s>S</s></span>
							<span class="tp-toolbar-btn" data-cmd="foreColor" data-val="#2563eb" title="字体颜色" style="color:#2563eb;">A</span>
							<span class="tp-toolbar-btn" id="js-editor-link-btn" title="超链接">🔗</span>
							<span class="tp-toolbar-btn" data-cmd="insertUnorderedList" title="无序列表">:=</span>
							<span class="tp-toolbar-btn" data-cmd="justifyCenter" title="居中对齐">≡</span>
							<span class="tp-toolbar-btn" data-cmd="formatBlock" data-val="blockquote" title="引用">❝</span>
							<span class="tp-toolbar-btn" id="js-editor-emoji-btn" title="表情">😊</span>
							<span class="tp-toolbar-btn" id="js-editor-image-btn" title="上传插图">🖼️</span>
							<span class="tp-toolbar-btn" id="js-editor-table-btn" title="插入表格">▦</span>
							<span class="tp-toolbar-btn" id="js-editor-video-btn" title="插入视频">▶</span>
							<span class="tp-toolbar-btn" data-cmd="formatBlock" data-val="pre" title="代码块">&gt;_</span>
							<span class="tp-toolbar-btn" data-cmd="undo" title="撤销">↶</span>
							<span class="tp-toolbar-btn" data-cmd="redo" title="重做">↷</span>
						</div>

						<!-- 内容可编辑区域 -->
						<div class="tp-editor-content-area" id="tp-editor-wysiwyg-content" contenteditable="true" placeholder="请输入商品图文详情描述...">
							<?php echo wp_kses_post( $content ); ?>
						</div>
						<textarea name="post_content" id="tp-hidden-post-content" style="display:none;"><?php echo esc_textarea( $content ); ?></textarea>
					</div>
				</div>
			</div>
			<!-- ==================== 结束第二步 ==================== -->

			<!-- 底部常驻悬浮操作条 -->
			<div class="tp-edit-footer-bar">
				<!-- 第一步显示 -->
				<button type="button" class="tp-btn-blue" id="js-btn-goto-step-2">
					<span><?php _e( '下一步', 'tradepro' ); ?></span>
				</button>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products' ) ); ?>" class="tp-btn-white" id="js-btn-cancel-edit">
					<span><?php _e( '返回', 'tradepro' ); ?></span>
				</a>

				<!-- 第二步显示 -->
				<button type="button" class="tp-btn-white" id="js-btn-goto-step-1" style="display:none;">
					<span><?php _e( '上一步', 'tradepro' ); ?></span>
				</button>
				<button type="button" class="tp-btn-blue" id="js-btn-save-publish" style="display:none;">
					<span><?php _e( '保存并发布', 'tradepro' ); ?></span>
				</button>
				<button type="button" class="tp-btn-white" id="js-btn-save-draft" style="display:none;">
					<span><?php _e( '保存为草稿', 'tradepro' ); ?></span>
				</button>
			</div>
		</form>

		<script>
		(function($){
			var ajaxNonce = '<?php echo wp_create_nonce( "tp_products_admin_nonce" ); ?>';

			// 步骤切换向导
			function switchStep(step) {
				if (step === 1) {
					$('#js-step-tab-1').addClass('active');
					$('#js-step-tab-2').removeClass('active');
					$('#tp-step-pane-1').show();
					$('#tp-step-pane-2').hide();

					$('#js-btn-goto-step-2, #js-btn-cancel-edit').show();
					$('#js-btn-goto-step-1, #js-btn-save-publish, #js-btn-save-draft').hide();
				} else {
					$('#js-step-tab-1').removeClass('active');
					$('#js-step-tab-2').addClass('active');
					$('#tp-step-pane-1').hide();
					$('#tp-step-pane-2').show();

					$('#js-btn-goto-step-2, #js-btn-cancel-edit').hide();
					$('#js-btn-goto-step-1, #js-btn-save-publish, #js-btn-save-draft').show();
				}
				$('html, body').animate({ scrollTop: 0 }, 200);
			}

			$('#js-step-tab-1').on('click', function(){ switchStep(1); });
			$('#js-step-tab-2').on('click', function(){ switchStep(2); });
			$('#js-btn-goto-step-2').on('click', function(){ switchStep(2); });
			$('#js-btn-goto-step-1').on('click', function(){ switchStep(1); });

			// 图片上传 (WordPress Media Uploader)
			$('#js-upload-images-btn').on('click', function(e){
				e.preventDefault();
				var frame = wp.media({
					title: '选择或上传商品图片',
					button: { text: '使用选中图片' },
					multiple: true
				});
				frame.on('select', function(){
					var attachments = frame.state().get('selection').toJSON();
					if (attachments.length > 0) {
						var first = attachments[0];
						$('#tp-field-thumb-id').val(first.id);
						$('#tp-main-thumb-preview').remove();
						$('#js-upload-images-btn').before(
							'<div class="tp-preview-item" id="tp-main-thumb-preview">' +
								'<img src="' + (first.sizes && first.sizes.medium ? first.sizes.medium.url : first.url) + '">' +
								'<span class="tp-preview-del" id="js-del-main-thumb">×</span>' +
							'</div>'
						);
					}
				});
				frame.open();
			});

			$(document).on('click', '#js-del-main-thumb', function(){
				$('#tp-field-thumb-id').val('');
				$('#tp-main-thumb-preview').remove();
			});

			// 视频上传
			$('#js-upload-video-btn').on('click', function(e){
				e.preventDefault();
				var frame = wp.media({
					title: '选择或上传商品短视频',
					library: { type: 'video' },
					button: { text: '使用选中视频' },
					multiple: false
				});
				frame.on('select', function(){
					var attachment = frame.state().get('selection').first().toJSON();
					$('#tp-field-video-url').val(attachment.url);
					$('#tp-main-video-preview').remove();
					$('#js-upload-video-btn').before(
						'<div class="tp-preview-item" id="tp-main-video-preview">' +
							'<video src="' + attachment.url + '" controls></video>' +
							'<span class="tp-preview-del" id="js-del-main-video">×</span>' +
						'</div>'
					);
				});
				frame.open();
			});

			$(document).on('click', '#js-del-main-video', function(){
				$('#tp-field-video-url').val('');
				$('#tp-main-video-preview').remove();
			});

			// 规格属性值添加与删除
			$(document).on('click', '.js-btn-add-prop-val', function(){
				var $wrap = $(this).closest('.tp-spec-tags-wrapper');
				var $input = $wrap.find('.tp-new-prop-input');
				var val = $.trim($input.val());
				if (!val) {
					alert('请输入属性值名称');
					return;
				}
				$input.before('<span class="tp-spec-tag">' + val + ' <span class="tp-spec-tag-remove">×</span></span>');
				$input.val('');
			});

			$(document).on('click', '.tp-spec-tag-remove', function(){
				$(this).closest('.tp-spec-tag').remove();
			});

			// 添加规格项
			$('#js-add-spec-group-btn').on('click', function(){
				var count = $('#tp-spec-groups-container .tp-spec-group').length + 1;
				var html = '<div class="tp-spec-group" data-spec-index="' + count + '">' +
					'<span style="font-size:13px; color:#64748b;">规格项' + count + ':</span> ' +
					'<input type="text" class="tp-spec-name-input" placeholder="规格名称"> ' +
					'<div class="tp-spec-tags-wrapper" style="display:inline-flex; gap:8px; align-items:center; flex-wrap:wrap;">' +
						'<input type="text" class="tp-new-prop-input" placeholder="请输入" style="width:80px; height:28px; border:1px solid #cbd5e1; border-radius:4px; font-size:12px; padding:0 6px;">' +
						'<button type="button" class="tp-btn-white js-btn-add-prop-val" style="height:28px; padding:0 8px; font-size:12px; color:var(--tp-primary); border-color:var(--tp-primary);">+添加属性值</button>' +
					'</div>' +
				'</div>';
				$('#tp-spec-groups-container').append(html);
			});

			// SKU 规格图片上传/选择
			$(document).on('click', '.js-sku-upload-btn', function(e){
				e.preventDefault();
				var $btn = $(this);
				var frame = wp.media({
					title: '选择规格图片',
					button: { text: '使用该图片' },
					multiple: false
				});
				frame.on('select', function(){
					var attachment = frame.state().get('selection').first().toJSON();
					var imgUrl = (attachment.sizes && attachment.sizes.thumbnail) ? attachment.sizes.thumbnail.url : attachment.url;
					$btn.parent().html('<img src="' + imgUrl + '" style="width:28px; height:28px; object-fit:cover; border-radius:4px; display:block; margin:0 auto; cursor:pointer;" class="js-sku-upload-btn" title="点击更换图片">');
				});
				frame.open();
			});

			// 富文本编辑器命令
			$('#tp-custom-editor-toolbar .tp-toolbar-btn[data-cmd]').on('click', function(){
				var cmd = $(this).data('cmd');
				var val = $(this).data('val') || null;
				document.execCommand(cmd, false, val);
				$('#tp-editor-wysiwyg-content').focus();
			});

			$('#js-editor-link-btn').on('click', function(){
				var url = window.prompt ? window.prompt('请输入超链接 URL (例如 https://...):', 'https://') : 'https://';
				if (url && url !== 'https://') document.execCommand('createLink', false, url);
			});

			$('#js-editor-image-btn').on('click', function(){
				var frame = wp.media({
					title: '插入商品详情插图',
					button: { text: '插入图片' },
					multiple: true
				});
				frame.on('select', function(){
					var attachments = frame.state().get('selection').toJSON();
					attachments.forEach(function(item){
						var imgUrl = (item.sizes && item.sizes.large) ? item.sizes.large.url : item.url;
						document.execCommand('insertHTML', false, '<p><img src="' + imgUrl + '" style="max-width:100%; border-radius:6px; margin:8px 0;"></p>');
					});
				});
				frame.open();
			});

			$('#js-editor-table-btn').on('click', function(){
				document.execCommand('insertHTML', false, '<table border="1" style="width:100%; border-collapse:collapse; margin:10px 0;"><tr><td style="padding:8px;">属性</td><td style="padding:8px;">参数值</td></tr><tr><td style="padding:8px;">示例</td><td style="padding:8px;">内容</td></tr></table>');
			});

			$('#js-editor-emoji-btn').on('click', function(){
				document.execCommand('insertText', false, '✨ ');
			});

			// 同步富文本内容到 hidden textarea
			function syncEditorContent() {
				$('#tp-hidden-post-content').val($('#tp-editor-wysiwyg-content').html());
			}

			// 保存商品提交
			function saveProduct(status) {
				syncEditorContent();
				var title = $.trim($('#tp-field-title').val());
				var price = parseFloat($('#tp-field-price').val());

				if (!title) {
					alert('请填写商品名称！');
					switchStep(1);
					$('#tp-field-title').focus();
					return;
				}
				if (isNaN(price) || price <= 0) {
					alert('请填写有效的商品零售价！');
					switchStep(1);
					$('#tp-field-price').focus();
					return;
				}

				var data = {
					action: 'tp_admin_save_full_product',
					nonce: ajaxNonce,
					id: $('#tp-field-product-id').val(),
					title: title,
					content: $('#tp-hidden-post-content').val(),
					status: status,
					sku: $('#tp-field-sku').val(),
					category: $('#tp-field-category').val(),
					selling_points: $('#tp-field-selling-points').val(),
					unit: $('#tp-field-unit').val(),
					price: price,
					regular_price: $('#tp-field-regular-price').val(),
					cost_price: $('#tp-field-cost-price').val(),
					low_stock: $('#tp-field-low-stock').val(),
					stock: $('#tp-field-stock').val(),
					weight: $('#tp-field-weight').val(),
					thumb_id: $('#tp-field-thumb-id').val(),
					video_url: $('#tp-field-video-url').val()
				};

				var $btn = (status === 'publish') ? $('#js-btn-save-publish') : $('#js-btn-save-draft');
				var oldText = $btn.find('span').text();
				$btn.prop('disabled', true).find('span').text('正在保存...');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: data,
					success: function(res) {
						if (res.success) {
							alert('商品保存成功！');
							window.location.href = '<?php echo esc_url( admin_url( "admin.php?page=tp_products" ) ); ?>';
						} else {
							alert(res.data.msg || '保存失败');
							$btn.prop('disabled', false).find('span').text(oldText);
						}
					},
					error: function() {
						alert('请求失败，请检查网络');
						$btn.prop('disabled', false).find('span').text(oldText);
					}
				});
			}

			$('#js-btn-save-publish').on('click', function(){ saveProduct('publish'); });
			$('#js-btn-save-draft').on('click', function(){ saveProduct('draft'); });

		})(jQuery);
		</script>
	</div>
	<?php
}

/**
 * AJAX 接口：全功能保存商品 (添加 / 编辑通用)
 */
function tp_ajax_admin_save_full_product() {
	check_ajax_referer( 'tp_products_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$id             = intval( $_POST['id'] ?? 0 );
	$title          = sanitize_text_field( $_POST['title'] ?? '' );
	$content        = wp_kses_post( $_POST['content'] ?? '' );
	$status         = sanitize_key( $_POST['status'] ?? 'publish' );
	$sku            = sanitize_text_field( $_POST['sku'] ?? '' );
	$category       = intval( $_POST['category'] ?? 0 );
	$selling_points = sanitize_text_field( $_POST['selling_points'] ?? '' );
	$unit           = sanitize_text_field( $_POST['unit'] ?? '件' );
	$price          = floatval( $_POST['price'] ?? 0 );
	$regular_price  = ! empty( $_POST['regular_price'] ) ? floatval( $_POST['regular_price'] ) : '';
	$cost_price     = ! empty( $_POST['cost_price'] ) ? floatval( $_POST['cost_price'] ) : '';
	$low_stock      = intval( $_POST['low_stock'] ?? 10 );
	$stock          = intval( $_POST['stock'] ?? 99 );
	$weight         = ! empty( $_POST['weight'] ) ? floatval( $_POST['weight'] ) : '';
	$thumb_id       = intval( $_POST['thumb_id'] ?? 0 );
	$video_url      = esc_url_raw( $_POST['video_url'] ?? '' );

	if ( ! $title || $price <= 0 ) {
		wp_send_json_error( array( 'msg' => '请填写完整的商品名称和零售价' ) );
	}

	$post_arr = array(
		'post_title'   => $title,
		'post_content' => $content,
		'post_status'  => $status,
		'post_type'    => 'products',
	);

	if ( $id > 0 ) {
		$post_arr['ID'] = $id;
		$post_id = wp_update_post( $post_arr );
	} else {
		$post_id = wp_insert_post( $post_arr );
	}

	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error( array( 'msg' => $post_id->get_error_message() ) );
	}

	// 分类
	if ( $category > 0 ) {
		wp_set_object_terms( $post_id, array( $category ), 'pcategory' );
	}

	// 封面主图
	if ( $thumb_id > 0 ) {
		set_post_thumbnail( $post_id, $thumb_id );
	} else {
		delete_post_thumbnail( $post_id );
	}

	// 自定义字段
	update_post_meta( $post_id, '_tp_price', $price );
	if ( '' !== $regular_price ) {
		update_post_meta( $post_id, '_tp_regular', $regular_price );
	} else {
		delete_post_meta( $post_id, '_tp_regular' );
	}
	if ( '' !== $cost_price ) {
		update_post_meta( $post_id, '_tp_cost_price', $cost_price );
	}
	if ( $sku ) {
		update_post_meta( $post_id, '_tp_sku', $sku );
	}
	if ( $selling_points ) {
		update_post_meta( $post_id, '_tp_selling_points', $selling_points );
	}
	if ( $unit ) {
		update_post_meta( $post_id, '_tp_unit', $unit );
	}
	update_post_meta( $post_id, '_tp_stock', $stock );
	update_post_meta( $post_id, '_tp_low_stock', $low_stock );
	if ( '' !== $weight ) {
		update_post_meta( $post_id, '_tp_weight', $weight );
	}
	if ( $video_url ) {
		update_post_meta( $post_id, '_tp_video', $video_url );
	}

	wp_send_json_success( array( 'id' => $post_id ) );
}
add_action( 'wp_ajax_tp_admin_save_full_product', 'tp_ajax_admin_save_full_product' );
