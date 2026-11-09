<?php
/**
 * TradePro 现代电商商品管理中心
 * 基于现代 SaaS 电商后台设计，提供商品指标卡片、分类筛选、库存监控与快速改价/上下架功能
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册商品管理后台菜单
 */
function tp_register_products_admin_page() {
	$hook = add_menu_page(
		__( '商品管理', 'tradepro' ),
		__( '商品管理', 'tradepro' ),
		'manage_options',
		'tp_products',
		'tp_render_products_admin_page',
		'dashicons-products',
		25
	);
	add_action( "admin_print_scripts-{$hook}", 'tp_products_admin_scripts' );
}
add_action( 'admin_menu', 'tp_register_products_admin_page' );

function tp_products_admin_scripts() {
	wp_enqueue_media();
}

/**
 * 商品管理中心页面主渲染
 */
function tp_render_products_admin_page() {
	$currency = tp_opt( 'tp_currency', '$' );

	// 筛选条件
	$current_status = sanitize_text_field( $_GET['status'] ?? 'all' );
	$current_cat    = sanitize_text_field( $_GET['cat'] ?? 'all' );
	$search_kw      = sanitize_text_field( $_GET['s'] ?? '' );
	$paged          = max( 1, intval( $_GET['paged'] ?? 1 ) );
	$posts_per_page = 15;

	// 统计指标
	$count_all = wp_count_posts( 'products' );
	$total_publish = intval( $count_all->publish ?? 0 );
	$total_draft   = intval( $count_all->draft ?? 0 ) + intval( $count_all->pending ?? 0 );
	$total_all     = $total_publish + $total_draft;

	// 计算库存预警数 (stock <= 10)
	$low_stock_query = new WP_Query( array(
		'post_type'      => 'products',
		'post_status'    => array( 'publish', 'draft' ),
		'posts_per_page' => 1,
		'fields'         => 'ids',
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

	// 构建主查询
	$args = array(
		'post_type'      => 'products',
		'posts_per_page' => $posts_per_page,
		'paged'          => $paged,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	// 状态过滤
	if ( 'on_sale' === $current_status ) {
		$args['post_status'] = 'publish';
	} elseif ( 'off_sale' === $current_status ) {
		$args['post_status'] = array( 'draft', 'pending' );
	} elseif ( 'low_stock' === $current_status ) {
		$args['post_status'] = array( 'publish', 'draft' );
		$args['meta_query']  = array(
			array(
				'key'     => '_tp_stock',
				'value'   => 10,
				'compare' => '<=',
				'type'    => 'NUMERIC',
			),
		);
	} else {
		$args['post_status'] = array( 'publish', 'draft' );
	}

	// 分类过滤
	if ( 'all' !== $current_cat && ! empty( $current_cat ) ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'pcategory',
				'field'    => 'slug',
				'terms'    => $current_cat,
			),
		);
	}

	// 关键词搜索
	if ( ! empty( $search_kw ) ) {
		$args['s'] = $search_kw;
	}

	$query = new WP_Query( $args );
	$total_pages = $query->max_num_pages;

	// 获取所有产品分类供下拉框使用
	$all_categories = get_terms( array(
		'taxonomy'   => 'pcategory',
		'hide_empty' => false,
	) );
	?>
	<div class="wrap tp-prod-hub-wrap">
		<style>
			:root {
				--tp-primary: #ff477e;
				--tp-primary-hover: #e03268;
				--tp-border: #e2e8f0;
				--tp-bg-subtle: #f8fafc;
				--tp-text: #1e293b;
				--tp-text-muted: #64748b;
			}
			.tp-prod-hub-wrap {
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

			/* 统计指标卡片 */
			.tp-stat-grid {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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

			/* 主面板卡片 */
			.tp-main-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 12px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.03);
				overflow: hidden;
			}

			/* 工具栏 */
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
				height: 32px;
				line-height: 1 !important;
				padding: 0 12px !important;
				font-size: 13px !important;
				font-weight: 600 !important;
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
				font-size: 16px !important;
				width: 16px !important;
				height: 16px !important;
				line-height: 16px !important;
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
			.tp-btn-danger {
				background: #fee2e2 !important;
				color: #ef4444 !important;
				border-color: #fecaca !important;
			}
			.tp-btn-danger:hover {
				background: #ef4444 !important;
				color: #fff !important;
			}
			.tp-btn-sm {
				height: 28px !important;
				padding: 0 10px !important;
				font-size: 12px !important;
			}

			/* 商品表格 */
			.tp-table-responsive {
				overflow-x: auto;
			}
			.tp-products-table {
				width: 100%;
				border-collapse: collapse;
				text-align: left;
				font-size: 13px;
			}
			.tp-products-table th {
				background: #f8fafc;
				padding: 12px 16px;
				font-weight: 600;
				color: #475569;
				border-bottom: 1px solid var(--tp-border);
				white-space: nowrap;
			}
			.tp-products-table td {
				padding: 14px 16px;
				border-bottom: 1px solid #f1f5f9;
				vertical-align: middle;
			}
			.tp-products-table tr:hover td {
				background: #fafbfc;
			}
			.tp-prod-item {
				display: flex;
				align-items: center;
				gap: 12px;
				max-width: 340px;
			}
			.tp-prod-thumb {
				width: 50px;
				height: 50px;
				border-radius: 6px;
				object-fit: cover;
				background: #f1f5f9;
				border: 1px solid #e2e8f0;
				flex-shrink: 0;
			}
			.tp-prod-title {
				font-weight: 600;
				color: var(--tp-text);
				line-height: 1.3;
				overflow: hidden;
				text-overflow: ellipsis;
				white-space: nowrap;
				max-width: 260px;
			}
			.tp-prod-meta {
				font-size: 12px;
				color: var(--tp-text-muted);
				margin-top: 3px;
			}
			.tp-cat-badge {
				background: #f1f5f9;
				color: #475569;
				padding: 3px 8px;
				border-radius: 4px;
				font-size: 12px;
				font-weight: 500;
				display: inline-block;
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
				gap: 6px !important;
				align-items: center !important;
				justify-content: flex-end !important;
				white-space: nowrap !important;
				min-width: 250px !important;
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
				max-width: 520px;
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
			.tp-form-group {
				margin-bottom: 16px;
			}
			.tp-form-group label {
				display: block;
				font-weight: 600;
				margin-bottom: 6px;
				color: var(--tp-text);
				font-size: 13px;
			}
		</style>

		<!-- 页面顶部标题与快捷操作 -->
		<div class="tp-page-header">
			<div>
				<h1><span class="dashicons dashicons-products"></span> <?php _e( '商品管理中心', 'tradepro' ); ?></h1>
				<p><?php _e( '管理全站商品档案、监控库存预警、快速调价与上下架管理', 'tradepro' ); ?></p>
			</div>
				<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=products' ) ); ?>" class="tp-btn tp-btn-primary" style="height:36px; padding:0 16px; font-size:13.5px;">
					<span class="dashicons dashicons-plus-alt2"></span> <span><?php _e( '新增商品', 'tradepro' ); ?></span>
				</a>
		</div>

		<!-- 顶部 4 大指标统计卡片 -->
		<div class="tp-stat-grid">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products' ) ); ?>" class="tp-stat-card <?php echo 'all' === $current_status ? 'active' : ''; ?>">
				<div class="tp-stat-icon" style="background: #f1f5f9; color: #475569;">
					<span class="dashicons dashicons-archive"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count"><?php echo esc_html( $total_all ); ?></div>
					<div class="tp-stat-label"><?php _e( '全部商品', 'tradepro' ); ?></div>
				</div>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products&status=on_sale' ) ); ?>" class="tp-stat-card <?php echo 'on_sale' === $current_status ? 'active' : ''; ?>">
				<div class="tp-stat-icon" style="background: #dcfce7; color: #16a34a;">
					<span class="dashicons dashicons-yes-alt"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count" style="color:#16a34a;"><?php echo esc_html( $total_publish ); ?></div>
					<div class="tp-stat-label"><?php _e( '在售商品', 'tradepro' ); ?></div>
				</div>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products&status=off_sale' ) ); ?>" class="tp-stat-card <?php echo 'off_sale' === $current_status ? 'active' : ''; ?>">
				<div class="tp-stat-icon" style="background: #f1f5f9; color: #64748b;">
					<span class="dashicons dashicons-hidden"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count" style="color:#64748b;"><?php echo esc_html( $total_draft ); ?></div>
					<div class="tp-stat-label"><?php _e( '已下架', 'tradepro' ); ?></div>
				</div>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products&status=low_stock' ) ); ?>" class="tp-stat-card <?php echo 'low_stock' === $current_status ? 'active' : ''; ?>">
				<div class="tp-stat-icon" style="background: #fef3c7; color: #d97706;">
					<span class="dashicons dashicons-warning"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count" style="color:#d97706;"><?php echo esc_html( $total_low_stock ); ?></div>
					<div class="tp-stat-label"><?php _e( '库存预警 (≤10)', 'tradepro' ); ?></div>
				</div>
			</a>
		</div>

		<!-- 主面板 -->
		<div class="tp-main-card">
			<!-- 筛选与搜索工具条 -->
			<div class="tp-toolbar">
				<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="tp-search-form">
					<input type="hidden" name="page" value="tp_products">
					<?php if ( 'all' !== $current_status ) : ?>
						<input type="hidden" name="status" value="<?php echo esc_attr( $current_status ); ?>">
					<?php endif; ?>

					<input type="text" name="s" class="tp-input" placeholder="<?php _e( '搜索商品名称 / SKU / 编号...', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_kw ); ?>" style="width: 260px;">

					<select name="cat" class="tp-input" style="height:36px;">
						<option value="all"><?php _e( '全部分类', 'tradepro' ); ?></option>
						<?php if ( ! is_wp_error( $all_categories ) && ! empty( $all_categories ) ) : ?>
							<?php foreach ( $all_categories as $c ) : ?>
								<option value="<?php echo esc_attr( $c->slug ); ?>" <?php selected( $current_cat, $c->slug ); ?>><?php echo esc_html( $c->name ); ?> (<?php echo esc_html( $c->count ); ?>)</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>

					<select name="status" class="tp-input" style="height:36px;">
						<option value="all" <?php selected( $current_status, 'all' ); ?>><?php _e( '全部状态', 'tradepro' ); ?></option>
						<option value="on_sale" <?php selected( $current_status, 'on_sale' ); ?>><?php _e( '在售中', 'tradepro' ); ?></option>
						<option value="off_sale" <?php selected( $current_status, 'off_sale' ); ?>><?php _e( '已下架', 'tradepro' ); ?></option>
						<option value="low_stock" <?php selected( $current_status, 'low_stock' ); ?>><?php _e( '库存预警', 'tradepro' ); ?></option>
					</select>

					<button type="submit" class="tp-btn tp-btn-secondary">
						<span class="dashicons dashicons-search" style="margin-top:2px;"></span> <span><?php _e( '筛选', 'tradepro' ); ?></span>
					</button>

					<?php if ( ! empty( $search_kw ) || 'all' !== $current_cat || 'all' !== $current_status ) : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products' ) ); ?>" class="tp-btn tp-btn-outline">
							<span><?php _e( '重置', 'tradepro' ); ?></span>
						</a>
					<?php endif; ?>
				</form>
			</div>

			<!-- 商品表格 -->
			<div class="tp-table-responsive">
				<table class="tp-products-table">
					<thead>
						<tr>
							<th style="width: 80px;"><?php _e( '编号', 'tradepro' ); ?></th>
							<th><?php _e( '商品信息', 'tradepro' ); ?></th>
							<th style="width: 140px;"><?php _e( '分类', 'tradepro' ); ?></th>
							<th style="width: 120px;"><?php _e( '售价', 'tradepro' ); ?></th>
							<th style="width: 110px;"><?php _e( '库存', 'tradepro' ); ?></th>
							<th style="width: 90px;"><?php _e( '状态', 'tradepro' ); ?></th>
							<th style="width: 240px; text-align: right;"><?php _e( '操作', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( $query->have_posts() ) : ?>
							<?php while ( $query->have_posts() ) : $query->the_post();
								$prod_id    = get_the_ID();
								$p_status   = get_post_status( $prod_id );
								$price      = get_post_meta( $prod_id, '_tp_price', true );
								$regular    = get_post_meta( $prod_id, '_tp_regular', true );
								$sku        = get_post_meta( $prod_id, '_tp_sku', true );
								$stock_raw  = get_post_meta( $prod_id, '_tp_stock', true );
								$stock      = '' !== $stock_raw ? intval( $stock_raw ) : 99;
								$hot        = get_post_meta( $prod_id, '_tp_hot', true );
								$terms      = get_the_terms( $prod_id, 'pcategory' );
								$cat_name   = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : __( '未分类', 'tradepro' );
								$thumb_url  = has_post_thumbnail( $prod_id ) ? get_the_post_thumbnail_url( $prod_id, 'thumbnail' ) : '';
								$is_on_sale = ( 'publish' === $p_status );
								?>
								<tr id="tp-prod-row-<?php echo esc_attr( $prod_id ); ?>">
									<td>
										<span style="font-family:monospace; color:#64748b; font-size:12px;">#<?php echo esc_html( $prod_id ); ?></span>
										<?php if ( $sku ) : ?>
											<div style="font-size:11px; color:#94a3b8; font-family:monospace;"><?php echo esc_html( $sku ); ?></div>
										<?php endif; ?>
									</td>
									<td>
										<div class="tp-prod-item">
											<?php if ( $thumb_url ) : ?>
												<img src="<?php echo esc_url( $thumb_url ); ?>" class="tp-prod-thumb" alt="">
											<?php else : ?>
												<div class="tp-prod-thumb" style="display:flex;align-items:center;justify-content:center;color:#94a3b8;">
													<span class="dashicons dashicons-format-image"></span>
												</div>
											<?php endif; ?>
											<div>
												<div class="tp-prod-title" title="<?php the_title_attribute(); ?>">
													<a href="<?php echo esc_url( get_edit_post_link( $prod_id ) ); ?>" style="text-decoration:none; color:inherit;">
														<?php the_title(); ?>
													</a>
												</div>
												<div class="tp-prod-meta">
													<?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?>
													<?php if ( $hot ) : ?>
														<span style="color:#ef4444; font-weight:700; margin-left:6px;">[推荐]</span>
													<?php endif; ?>
												</div>
											</div>
										</div>
									</td>
									<td>
										<span class="tp-cat-badge"><?php echo esc_html( $cat_name ); ?></span>
									</td>
									<td>
										<div style="font-size:14px; font-weight:700; color:var(--tp-text);">
											<?php echo esc_html( $currency . number_format( floatval( $price ), 2 ) ); ?>
										</div>
										<?php if ( ! empty( $regular ) && floatval( $regular ) > floatval( $price ) ) : ?>
											<div style="font-size:11px; color:#94a3b8; text-decoration:line-through;">
												<?php echo esc_html( $currency . number_format( floatval( $regular ), 2 ) ); ?>
											</div>
										<?php endif; ?>
									</td>
									<td>
										<div style="font-weight:600; color:<?php echo $stock <= 10 ? '#d97706' : '#334155'; ?>;">
											<?php echo esc_html( $stock ); ?>
											<?php if ( $stock <= 10 ) : ?>
												<span style="background:#fef3c7; color:#d97706; font-size:10px; padding:1px 4px; border-radius:3px; font-weight:700; margin-left:2px;"><?php _e( '预警', 'tradepro' ); ?></span>
											<?php endif; ?>
										</div>
									</td>
									<td>
										<?php if ( $is_on_sale ) : ?>
											<span class="tp-badge" style="background:#dcfce7; color:#16a34a; border:1px solid #bbf7d0;">
												<span class="dashicons dashicons-yes-alt" style="font-size:14px;width:14px;height:14px;"></span>
												<?php _e( '在售', 'tradepro' ); ?>
											</span>
										<?php else : ?>
											<span class="tp-badge" style="background:#f1f5f9; color:#64748b; border:1px solid #e2e8f0;">
												<span class="dashicons dashicons-hidden" style="font-size:14px;width:14px;height:14px;"></span>
												<?php _e( '已下架', 'tradepro' ); ?>
											</span>
										<?php endif; ?>
									</td>
									<td>
										<div class="tp-action-group">
											<a href="<?php echo esc_url( get_permalink( $prod_id ) ); ?>" target="_blank" class="tp-btn tp-btn-secondary tp-btn-sm">
												<span class="dashicons dashicons-visibility"></span> <span><?php _e( '查看', 'tradepro' ); ?></span>
											</a>
											<button type="button" class="tp-btn tp-btn-outline tp-btn-sm js-open-quick-edit"
												data-id="<?php echo esc_attr( $prod_id ); ?>"
												data-title="<?php the_title_attribute(); ?>"
												data-price="<?php echo esc_attr( $price ); ?>"
												data-regular="<?php echo esc_attr( $regular ); ?>"
												data-sku="<?php echo esc_attr( $sku ); ?>"
												data-stock="<?php echo esc_attr( $stock ); ?>"
												data-status="<?php echo esc_attr( $p_status ); ?>"
												data-hot="<?php echo esc_attr( $hot ? '1' : '0' ); ?>">
												<span class="dashicons dashicons-edit"></span> <span><?php _e( '快编', 'tradepro' ); ?></span>
											</button>
											<a href="<?php echo esc_url( get_edit_post_link( $prod_id ) ); ?>" class="tp-btn tp-btn-outline tp-btn-sm">
												<span class="dashicons dashicons-admin-post"></span> <span><?php _e( '编辑', 'tradepro' ); ?></span>
											</a>
											<button type="button" class="tp-btn tp-btn-danger tp-btn-sm js-delete-prod" data-id="<?php echo esc_attr( $prod_id ); ?>">
												<span class="dashicons dashicons-trash"></span> <span><?php _e( '删除', 'tradepro' ); ?></span>
											</button>
										</div>
									</td>
								</tr>
							<?php endwhile; wp_reset_postdata(); ?>
						<?php else : ?>
							<tr>
								<td colspan="7" style="text-align:center; padding:48px; color:var(--tp-text-muted);">
									<span class="dashicons dashicons-archive" style="font-size:36px; width:36px; height:36px; display:block; margin:0 auto 10px; color:#cbd5e1;"></span>
									<?php _e( '暂无匹配的商品', 'tradepro' ); ?>
								</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<!-- 分页栏 -->
			<?php if ( $total_pages > 1 ) : ?>
				<div class="tp-pagination-bar" style="padding:16px 20px; display:flex; justify-content:space-between; align-items:center;">
					<div style="font-size:13px; color:var(--tp-text-muted);">
						<?php printf( __( '共 %d 件商品，当前第 %d / %d 页', 'tradepro' ), $query->found_posts, $paged, $total_pages ); ?>
					</div>
					<div class="tp-page-numbers" style="display:flex; gap:4px;">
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

		<!-- 模态框 1：快捷新增商品 (Quick Add Modal) -->
		<div id="tp-add-prod-modal" class="tp-modal-overlay">
			<div class="tp-modal-box">
				<div class="tp-modal-header">
					<h3><span class="dashicons dashicons-plus-alt2"></span> <?php _e( '极速新增商品', 'tradepro' ); ?></h3>
					<button type="button" class="tp-modal-close js-close-modal">&times;</button>
				</div>
				<div class="tp-modal-body">
					<div class="tp-form-group">
						<label><?php _e( '商品名称', 'tradepro' ); ?> <span style="color:#ef4444;">*</span></label>
						<input type="text" id="tp-add-title" class="tp-input" style="width:100%;" placeholder="<?php _e( '如：女士真皮手提包', 'tradepro' ); ?>">
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
						<div class="tp-form-group">
							<label><?php _e( '所属分类', 'tradepro' ); ?></label>
							<select id="tp-add-category" class="tp-input" style="width:100%;">
								<?php if ( ! is_wp_error( $all_categories ) && ! empty( $all_categories ) ) : ?>
									<?php foreach ( $all_categories as $c ) : ?>
										<option value="<?php echo esc_attr( $c->term_id ); ?>"><?php echo esc_html( $c->name ); ?></option>
									<?php endforeach; ?>
								<?php endif; ?>
							</select>
						</div>
						<div class="tp-form-group">
							<label><?php _e( 'SKU 编码', 'tradepro' ); ?></label>
							<input type="text" id="tp-add-sku" class="tp-input" style="width:100%;" placeholder="如：BAG-001">
						</div>
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
						<div class="tp-form-group">
							<label><?php _e( '实际售价', 'tradepro' ); ?> <span style="color:#ef4444;">*</span></label>
							<input type="number" step="0.01" id="tp-add-price" class="tp-input" style="width:100%;" placeholder="0.00">
						</div>
						<div class="tp-form-group">
							<label><?php _e( '原价 / 划线价', 'tradepro' ); ?></label>
							<input type="number" step="0.01" id="tp-add-regular" class="tp-input" style="width:100%;" placeholder="选填">
						</div>
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
						<div class="tp-form-group">
							<label><?php _e( '库存数量', 'tradepro' ); ?></label>
							<input type="number" id="tp-add-stock" class="tp-input" style="width:100%;" value="99">
						</div>
						<div class="tp-form-group">
							<label><?php _e( '上架状态', 'tradepro' ); ?></label>
							<select id="tp-add-status" class="tp-input" style="width:100%;">
								<option value="publish"><?php _e( '立即上架 (在售)', 'tradepro' ); ?></option>
								<option value="draft"><?php _e( '暂不上架 (下架)', 'tradepro' ); ?></option>
							</select>
						</div>
					</div>
					<div class="tp-form-group">
						<label><?php _e( '商品主图', 'tradepro' ); ?></label>
						<div style="display:flex; align-items:center; gap:12px;">
							<img id="tp-add-thumb-preview" src="" style="width:50px; height:50px; border-radius:6px; object-fit:cover; display:none; border:1px solid #e2e8f0;">
							<input type="hidden" id="tp-add-thumb-id" value="">
							<button type="button" id="js-btn-select-add-img" class="tp-btn tp-btn-secondary tp-btn-sm">
								<span class="dashicons dashicons-upload"></span> <span><?php _e( '上传/选择主图', 'tradepro' ); ?></span>
							</button>
						</div>
					</div>
					<div class="tp-form-group">
						<label><input type="checkbox" id="tp-add-hot" value="1"> <?php _e( '设为首页热销/推荐商品', 'tradepro' ); ?></label>
					</div>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn tp-btn-secondary js-close-modal"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="button" id="js-btn-confirm-add" class="tp-btn tp-btn-primary"><?php _e( '确认创建', 'tradepro' ); ?></button>
				</div>
			</div>
		</div>

		<!-- 模态框 2：快捷修改商品 (Quick Edit Modal) -->
		<div id="tp-quick-edit-modal" class="tp-modal-overlay">
			<div class="tp-modal-box">
				<div class="tp-modal-header">
					<h3><span class="dashicons dashicons-edit"></span> <?php _e( '快速修改商品', 'tradepro' ); ?></h3>
					<button type="button" class="tp-modal-close js-close-modal">&times;</button>
				</div>
				<div class="tp-modal-body">
					<input type="hidden" id="tp-edit-id" value="">
					<div class="tp-form-group">
						<label><?php _e( '商品名称', 'tradepro' ); ?> <span style="color:#ef4444;">*</span></label>
						<input type="text" id="tp-edit-title" class="tp-input" style="width:100%;">
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
						<div class="tp-form-group">
							<label><?php _e( '实际售价', 'tradepro' ); ?> <span style="color:#ef4444;">*</span></label>
							<input type="number" step="0.01" id="tp-edit-price" class="tp-input" style="width:100%;">
						</div>
						<div class="tp-form-group">
							<label><?php _e( '原价 / 划线价', 'tradepro' ); ?></label>
							<input type="number" step="0.01" id="tp-edit-regular" class="tp-input" style="width:100%;">
						</div>
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
						<div class="tp-form-group">
							<label><?php _e( 'SKU 编码', 'tradepro' ); ?></label>
							<input type="text" id="tp-edit-sku" class="tp-input" style="width:100%;">
						</div>
						<div class="tp-form-group">
							<label><?php _e( '库存数量', 'tradepro' ); ?></label>
							<input type="number" id="tp-edit-stock" class="tp-input" style="width:100%;">
						</div>
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
						<div class="tp-form-group">
							<label><?php _e( '上架状态', 'tradepro' ); ?></label>
							<select id="tp-edit-status" class="tp-input" style="width:100%;">
								<option value="publish"><?php _e( '在售中 (公开)', 'tradepro' ); ?></option>
								<option value="draft"><?php _e( '已下架 (草稿)', 'tradepro' ); ?></option>
							</select>
						</div>
						<div class="tp-form-group" style="padding-top:28px;">
							<label><input type="checkbox" id="tp-edit-hot" value="1"> <?php _e( '推荐/热销', 'tradepro' ); ?></label>
						</div>
					</div>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn tp-btn-secondary js-close-modal"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="button" id="js-btn-confirm-edit" class="tp-btn tp-btn-primary"><?php _e( '保存修改', 'tradepro' ); ?></button>
				</div>
			</div>
		</div>

		<!-- 前端 JavaScript 交互逻辑 -->
		<script>
		(function($){
			var ajaxNonce = '<?php echo wp_create_nonce( "tp_products_admin_nonce" ); ?>';

			function closeModal() {
				$('.tp-modal-overlay').removeClass('active');
			}
			$('.js-close-modal').on('click', closeModal);
			$('.tp-modal-overlay').on('click', function(e){
				if ($(e.target).hasClass('tp-modal-overlay')) closeModal();
			});

			// 1. 打开新增商品弹窗
			$('#js-btn-open-add-product').on('click', function(){
				$('#tp-add-title').val('');
				$('#tp-add-price').val('');
				$('#tp-add-regular').val('');
				$('#tp-add-sku').val('');
				$('#tp-add-stock').val('99');
				$('#tp-add-thumb-id').val('');
				$('#tp-add-thumb-preview').hide().attr('src', '');
				$('#tp-add-hot').prop('checked', false);
				$('#tp-add-prod-modal').addClass('active');
			});

			// 图片选择器
			var mediaUploader;
			$('#js-btn-select-add-img').on('click', function(e){
				e.preventDefault();
				if (mediaUploader) {
					mediaUploader.open();
					return;
				}
				mediaUploader = wp.media({
					title: '选择商品主图',
					button: { text: '使用此图片' },
					multiple: false
				});
				mediaUploader.on('select', function(){
					var attachment = mediaUploader.state().get('selection').first().toJSON();
					$('#tp-add-thumb-id').val(attachment.id);
					$('#tp-add-thumb-preview').attr('src', attachment.url).show();
				});
				mediaUploader.open();
			});

			// 提交创建商品
			$('#js-btn-confirm-add').on('click', function(){
				var title = $.trim($('#tp-add-title').val());
				var price = $.trim($('#tp-add-price').val());
				var category = $('#tp-add-category').val();
				var regular = $.trim($('#tp-add-regular').val());
				var sku = $.trim($('#tp-add-sku').val());
				var stock = $.trim($('#tp-add-stock').val());
				var status = $('#tp-add-status').val();
				var thumbId = $('#tp-add-thumb-id').val();
				var hot = $('#tp-add-hot').is(':checked') ? 1 : 0;

				if (!title) {
					alert('请输入商品名称！');
					return;
				}
				if (!price || parseFloat(price) <= 0) {
					alert('请输入有效的商品售价！');
					return;
				}

				var $btn = $(this);
				$btn.prop('disabled', true).text('创建中...');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: {
						action: 'tp_admin_quick_add_product',
						nonce: ajaxNonce,
						title: title,
						price: price,
						regular: regular,
						category: category,
						sku: sku,
						stock: stock,
						status: status,
						thumb_id: thumbId,
						hot: hot
					},
					success: function(res) {
						if (res.success) {
							location.reload();
						} else {
							alert(res.data.msg || '创建失败');
							$btn.prop('disabled', false).text('确认创建');
						}
					},
					error: function() {
						alert('请求失败，请重试');
						$btn.prop('disabled', false).text('确认创建');
					}
				});
			});

			// 2. 打开快捷编辑弹窗
			$(document).on('click', '.js-open-quick-edit', function(){
				var $btn = $(this);
				$('#tp-edit-id').val($btn.data('id'));
				$('#tp-edit-title').val($btn.data('title'));
				$('#tp-edit-price').val($btn.data('price'));
				$('#tp-edit-regular').val($btn.data('regular'));
				$('#tp-edit-sku').val($btn.data('sku'));
				$('#tp-edit-stock').val($btn.data('stock'));
				$('#tp-edit-status').val($btn.data('status'));
				$('#tp-edit-hot').prop('checked', $btn.data('hot') == '1');
				$('#tp-quick-edit-modal').addClass('active');
			});

			// 提交快速编辑
			$('#js-btn-confirm-edit').on('click', function(){
				var id = $('#tp-edit-id').val();
				var title = $.trim($('#tp-edit-title').val());
				var price = $.trim($('#tp-edit-price').val());
				var regular = $.trim($('#tp-edit-regular').val());
				var sku = $.trim($('#tp-edit-sku').val());
				var stock = $.trim($('#tp-edit-stock').val());
				var status = $('#tp-edit-status').val();
				var hot = $('#tp-edit-hot').is(':checked') ? 1 : 0;

				if (!title) {
					alert('商品名称不能为空！');
					return;
				}
				if (!price || parseFloat(price) <= 0) {
					alert('请输入有效售价！');
					return;
				}

				var $btn = $(this);
				$btn.prop('disabled', true).text('保存中...');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: {
						action: 'tp_admin_quick_edit_product',
						nonce: ajaxNonce,
						id: id,
						title: title,
						price: price,
						regular: regular,
						sku: sku,
						stock: stock,
						status: status,
						hot: hot
					},
					success: function(res) {
						if (res.success) {
							location.reload();
						} else {
							alert(res.data.msg || '保存失败');
							$btn.prop('disabled', false).text('保存修改');
						}
					},
					error: function() {
						alert('网络错误');
						$btn.prop('disabled', false).text('保存修改');
					}
				});
			});

			// 3. 删除商品
			$(document).on('click', '.js-delete-prod', function(){
				var prodId = $(this).data('id');
				if (!confirm('确定要将该商品移入回收站吗？')) {
					return;
				}

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: {
						action: 'tp_admin_delete_product',
						nonce: ajaxNonce,
						id: prodId
					},
					success: function(res) {
						if (res.success) {
							$('#tp-prod-row-' + prodId).fadeOut();
						} else {
							alert(res.data.msg || '删除失败');
						}
					},
					error: function() {
						alert('请求失败');
					}
				});
			});

		})(jQuery);
		</script>
	</div>
	<?php
}

/**
 * AJAX 接口 1：快捷创建商品
 */
function tp_ajax_admin_quick_add_product() {
	check_ajax_referer( 'tp_products_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$title    = sanitize_text_field( $_POST['title'] ?? '' );
	$price    = floatval( $_POST['price'] ?? 0 );
	$regular  = ! empty( $_POST['regular'] ) ? floatval( $_POST['regular'] ) : '';
	$category = intval( $_POST['category'] ?? 0 );
	$sku      = sanitize_text_field( $_POST['sku'] ?? '' );
	$stock    = intval( $_POST['stock'] ?? 99 );
	$status   = sanitize_key( $_POST['status'] ?? 'publish' );
	$thumb_id = intval( $_POST['thumb_id'] ?? 0 );
	$hot      = intval( $_POST['hot'] ?? 0 );

	if ( ! $title || $price <= 0 ) {
		wp_send_json_error( array( 'msg' => '商品名称和售价不能为空' ) );
	}

	$post_id = wp_insert_post( array(
		'post_title'  => $title,
		'post_type'   => 'products',
		'post_status' => $status,
	) );

	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error( array( 'msg' => $post_id->get_error_message() ) );
	}

	// 设置分类
	if ( $category ) {
		wp_set_object_terms( $post_id, array( $category ), 'pcategory' );
	}

	// 设置元数据
	update_post_meta( $post_id, '_tp_price', $price );
	if ( '' !== $regular ) {
		update_post_meta( $post_id, '_tp_regular', $regular );
	}
	if ( $sku ) {
		update_post_meta( $post_id, '_tp_sku', $sku );
	}
	update_post_meta( $post_id, '_tp_stock', $stock );
	if ( $hot ) {
		update_post_meta( $post_id, '_tp_hot', 1 );
	}
	if ( $thumb_id ) {
		set_post_thumbnail( $post_id, $thumb_id );
	}

	wp_send_json_success( array( 'id' => $post_id ) );
}
add_action( 'wp_ajax_tp_admin_quick_add_product', 'tp_ajax_admin_quick_add_product' );

/**
 * AJAX 接口 2：快捷修改商品
 */
function tp_ajax_admin_quick_edit_product() {
	check_ajax_referer( 'tp_products_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$id      = intval( $_POST['id'] ?? 0 );
	$title   = sanitize_text_field( $_POST['title'] ?? '' );
	$price   = floatval( $_POST['price'] ?? 0 );
	$regular = ! empty( $_POST['regular'] ) ? floatval( $_POST['regular'] ) : '';
	$sku     = sanitize_text_field( $_POST['sku'] ?? '' );
	$stock   = intval( $_POST['stock'] ?? 0 );
	$status  = sanitize_key( $_POST['status'] ?? 'publish' );
	$hot     = intval( $_POST['hot'] ?? 0 );

	if ( ! $id || ! $title || $price <= 0 ) {
		wp_send_json_error( array( 'msg' => '请填写完整的信息' ) );
	}

	wp_update_post( array(
		'ID'          => $id,
		'post_title'  => $title,
		'post_status' => $status,
	) );

	update_post_meta( $id, '_tp_price', $price );
	if ( '' !== $regular ) {
		update_post_meta( $id, '_tp_regular', $regular );
	} else {
		delete_post_meta( $id, '_tp_regular' );
	}
	update_post_meta( $id, '_tp_sku', $sku );
	update_post_meta( $id, '_tp_stock', $stock );
	if ( $hot ) {
		update_post_meta( $id, '_tp_hot', 1 );
	} else {
		delete_post_meta( $id, '_tp_hot' );
	}

	wp_send_json_success( array( 'id' => $id ) );
}
add_action( 'wp_ajax_tp_admin_quick_edit_product', 'tp_ajax_admin_quick_edit_product' );

/**
 * AJAX 接口 3：删除商品
 */
function tp_ajax_admin_delete_product() {
	check_ajax_referer( 'tp_products_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'delete_posts' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$id = intval( $_POST['id'] ?? 0 );
	if ( $id ) {
		wp_trash_post( $id );
		wp_send_json_success();
	}
	wp_send_json_error( array( 'msg' => '删除失败' ) );
}
add_action( 'wp_ajax_tp_admin_delete_product', 'tp_ajax_admin_delete_product' );
