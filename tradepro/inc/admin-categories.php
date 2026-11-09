<?php
/**
 * TradePro 现代商品分类管理中心
 * 与后台商品/订单/会员中心保持一致的 SaaS 设计规范（全宽自适应、指标卡片、列表与弹窗系统）
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册商品分类管理后台菜单
 */
function tp_register_categories_admin_page() {
	$hook = add_menu_page(
		__( '商品分类', 'tradepro' ),
		__( '商品分类', 'tradepro' ),
		'manage_options',
		'tp_categories',
		'tp_render_categories_admin_page',
		'dashicons-category',
		26
	);
	add_action( "admin_print_scripts-{$hook}", 'tp_categories_admin_scripts' );
}
add_action( 'admin_menu', 'tp_register_categories_admin_page' );

function tp_categories_admin_scripts() {
	wp_enqueue_media();
}

/**
 * 计算分类的层级深度 (0: 一级, 1: 二级, 2: 三级...)
 */
function tp_get_category_depth( $term_id, $taxonomy = 'pcategory' ) {
	$depth = 0;
	$term  = get_term( $term_id, $taxonomy );
	while ( $term && $term->parent > 0 ) {
		$depth++;
		$term = get_term( $term->parent, $taxonomy );
	}
	return $depth;
}

/**
 * 递归获取所有层级排序后的分类列表
 */
function tp_get_category_tree( $parent_id = 0, $taxonomy = 'pcategory' ) {
	$terms = get_terms( array(
		'taxonomy'   => $taxonomy,
		'hide_empty' => false,
		'parent'     => $parent_id,
		'orderby'    => 'meta_value_num',
		'meta_key'   => '_tp_sort_order',
		'order'      => 'ASC',
	) );

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		$terms = get_terms( array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
			'parent'     => $parent_id,
			'orderby'    => 'name',
			'order'      => 'ASC',
		) );
	}

	$tree = array();
	foreach ( $terms as $t ) {
		$t->depth    = tp_get_category_depth( $t->term_id, $taxonomy );
		$t->children = tp_get_category_tree( $t->term_id, $taxonomy );
		$tree[]      = $t;
	}
	return $tree;
}

/**
 * 将树形结构展平为带层级前缀的线性列表
 */
function tp_flatten_category_tree( $tree ) {
	$flat = array();
	foreach ( $tree as $node ) {
		$flat[] = $node;
		if ( ! empty( $node->children ) ) {
			$flat = array_merge( $flat, tp_flatten_category_tree( $node->children ) );
		}
	}
	return $flat;
}

/**
 * 主渲染路由：商品分类控制台
 */
function tp_render_categories_admin_page() {
	$parent_filter = isset( $_GET['parent_id'] ) ? intval( $_GET['parent_id'] ) : -1;
	$search_kw     = sanitize_text_field( $_GET['s'] ?? '' );

	$tree = ( $parent_filter >= 0 ) ? tp_get_category_tree( $parent_filter ) : tp_get_category_tree( 0 );
	$all_flat = tp_flatten_category_tree( $tree );

	// 统计指标
	$count_all     = count( $all_flat );
	$count_top     = 0;
	$count_sub     = 0;
	$count_nav     = 0;

	foreach ( $all_flat as $c ) {
		if ( 0 === $c->depth ) {
			$count_top++;
		} else {
			$count_sub++;
		}
		$is_nav = get_term_meta( $c->term_id, '_tp_show_in_nav', true );
		if ( '' === $is_nav || '1' === (string) $is_nav ) {
			$count_nav++;
		}
	}

	// 搜索过滤
	$categories = array();
	if ( ! empty( $search_kw ) ) {
		$kw = mb_strtolower( $search_kw );
		foreach ( $all_flat as $c ) {
			if ( false !== mb_strpos( mb_strtolower( $c->name ), $kw ) ) {
				$categories[] = $c;
			}
		}
	} else {
		$categories = $all_flat;
	}

	// 所有分类用于下拉选择
	$all_raw_terms = get_terms( array(
		'taxonomy'   => 'pcategory',
		'hide_empty' => false,
	) );

	$depth_labels = array(
		0 => __( '一级', 'tradepro' ),
		1 => __( '二级', 'tradepro' ),
		2 => __( '三级', 'tradepro' ),
	);
	?>
	<div class="wrap tp-cat-hub-wrap">
		<style>
			:root {
				--tp-primary: #ff477e;
				--tp-primary-hover: #e03268;
				--tp-border: #e2e8f0;
				--tp-bg-subtle: #f8fafc;
				--tp-text: #1e293b;
				--tp-text-muted: #64748b;
			}
			.tp-cat-hub-wrap {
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

			/* 统计卡片 */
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
			.tp-stat-card:hover {
				transform: translateY(-2px);
				box-shadow: 0 8px 16px rgba(0,0,0,0.06);
				border-color: #cbd5e1;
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

			/* 主卡片面板 */
			.tp-main-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 12px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.03);
				overflow: hidden;
			}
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

			/* 表格 */
			.tp-table-responsive {
				overflow-x: auto;
			}
			.tp-cat-table {
				width: 100%;
				border-collapse: collapse;
				text-align: left;
				font-size: 13px;
			}
			.tp-cat-table th {
				background: #f8fafc;
				padding: 12px 16px;
				font-weight: 600;
				color: #475569;
				border-bottom: 1px solid var(--tp-border);
				white-space: nowrap;
			}
			.tp-cat-table td {
				padding: 14px 16px;
				border-bottom: 1px solid #f1f5f9;
				vertical-align: middle;
			}
			.tp-cat-table tr:hover td {
				background: #fafbfc;
			}
			.tp-cat-name-cell {
				font-weight: 700;
				color: var(--tp-text);
				display: flex;
				align-items: center;
				gap: 10px;
			}
			.tp-cat-icon-thumb {
				width: 36px;
				height: 36px;
				border-radius: 8px;
				object-fit: cover;
				background: #f1f5f9;
				border: 1px solid var(--tp-border);
				flex-shrink: 0;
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

			/* iOS 风格 Toggle 开关 */
			.tp-switch {
				position: relative;
				display: inline-block;
				width: 42px;
				height: 22px;
				vertical-align: middle;
			}
			.tp-switch input { opacity: 0; width: 0; height: 0; }
			.tp-switch-slider {
				position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
				background-color: #cbd5e1;
				transition: .3s;
				border-radius: 22px;
			}
			.tp-switch-slider:before {
				position: absolute; content: ""; height: 16px; width: 16px; left: 3px; bottom: 3px;
				background-color: white;
				transition: .3s;
				border-radius: 50%;
				box-shadow: 0 1px 3px rgba(0,0,0,0.15);
			}
			.tp-switch input:checked + .tp-switch-slider {
				background-color: var(--tp-primary);
			}
			.tp-switch input:checked + .tp-switch-slider:before {
				transform: translateX(20px);
			}

			.tp-action-group {
				display: flex !important;
				gap: 6px !important;
				align-items: center !important;
				justify-content: flex-end !important;
				white-space: nowrap !important;
				min-width: 200px !important;
			}

			/* 模态框 (Modal) */
			.tp-modal-overlay {
				position: fixed;
				top: 0; left: 0; right: 0; bottom: 0;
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
				max-width: 640px;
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
				background: none; border: none; font-size: 20px; color: var(--tp-text-muted); cursor: pointer; padding: 4px;
			}
			.tp-modal-close:hover { color: var(--tp-text); }
			.tp-modal-body {
				padding: 24px; overflow-y: auto; flex: 1;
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
				display: block; font-weight: 600; margin-bottom: 6px; color: var(--tp-text); font-size: 13px;
			}
			.tp-radio-group {
				display: flex; gap: 20px; align-items: center; padding-top: 6px;
			}
			.tp-radio-label {
				display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-size: 13px; font-weight: 500;
			}
			.tp-radio-label input[type="radio"] {
				accent-color: var(--tp-primary);
			}
		</style>

		<!-- 页面标题 -->
		<div class="tp-page-header">
			<div>
				<h1><span class="dashicons dashicons-category"></span> <?php _e( '商品分类管理', 'tradepro' ); ?></h1>
				<p><?php _e( '管理全站商品分类层级结构、排序权重、导航栏开关与分类主图', 'tradepro' ); ?></p>
			</div>
			<div style="display:flex; gap:10px;">
				<button type="button" class="tp-btn tp-btn-primary" id="js-btn-open-add-cat">
					<span class="dashicons dashicons-plus-alt2"></span> <span><?php _e( '添加分类', 'tradepro' ); ?></span>
				</button>
				<a href="javascript:location.reload();" class="tp-btn tp-btn-secondary">
					<span class="dashicons dashicons-update"></span> <span><?php _e( '刷新', 'tradepro' ); ?></span>
				</a>
			</div>
		</div>

		<!-- 4 大指标统计卡片 -->
		<div class="tp-stat-grid">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_categories' ) ); ?>" class="tp-stat-card">
				<div class="tp-stat-icon" style="background:#fdf2f8; color:#db2777;">
					<span class="dashicons dashicons-category"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count"><?php echo esc_html( $count_all ); ?></div>
					<div class="tp-stat-label"><?php _e( '全部分类', 'tradepro' ); ?></div>
				</div>
			</a>
			<div class="tp-stat-card">
				<div class="tp-stat-icon" style="background:#eff6ff; color:#2563eb;">
					<span class="dashicons dashicons-networking"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count" style="color:#2563eb;"><?php echo esc_html( $count_top ); ?></div>
					<div class="tp-stat-label"><?php _e( '一级主分类', 'tradepro' ); ?></div>
				</div>
			</div>
			<div class="tp-stat-card">
				<div class="tp-stat-icon" style="background:#faf5ff; color:#9333ea;">
					<span class="dashicons dashicons-share-alt2"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count" style="color:#9333ea;"><?php echo esc_html( $count_sub ); ?></div>
					<div class="tp-stat-label"><?php _e( '二级/子分类', 'tradepro' ); ?></div>
				</div>
			</div>
			<div class="tp-stat-card">
				<div class="tp-stat-icon" style="background:#f0fdf4; color:#16a34a;">
					<span class="dashicons dashicons-menu-alt3"></span>
				</div>
				<div class="tp-stat-info">
					<div class="tp-stat-count" style="color:#16a34a;"><?php echo esc_html( $count_nav ); ?></div>
					<div class="tp-stat-label"><?php _e( '导航栏展示', 'tradepro' ); ?></div>
				</div>
			</div>
		</div>

		<!-- 主面板 -->
		<div class="tp-main-card">
			<div class="tp-toolbar">
				<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="tp-search-form">
					<input type="hidden" name="page" value="tp_categories">
					<input type="text" name="s" class="tp-input" placeholder="<?php _e( '搜索分类名称...', 'tradepro' ); ?>" value="<?php echo esc_attr( $search_kw ); ?>" style="width: 260px;">
					<button type="submit" class="tp-btn tp-btn-secondary">
						<span class="dashicons dashicons-search" style="margin-top:2px;"></span> <span><?php _e( '筛选', 'tradepro' ); ?></span>
					</button>
					<?php if ( ! empty( $search_kw ) || $parent_filter >= 0 ) : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_categories' ) ); ?>" class="tp-btn tp-btn-outline">
							<span><?php _e( '重置', 'tradepro' ); ?></span>
						</a>
					<?php endif; ?>
				</form>
				<?php if ( $parent_filter >= 0 ) :
					$parent_term = get_term( $parent_filter, 'pcategory' );
					if ( $parent_term && ! is_wp_error( $parent_term ) ) : ?>
						<span style="font-size:13px; color:var(--tp-text-muted);">
							<?php printf( __( '当前仅查看【%s】的下级子分类', 'tradepro' ), esc_html( $parent_term->name ) ); ?>
						</span>
					<?php endif;
				endif; ?>
			</div>

			<div class="tp-table-responsive">
				<table class="tp-cat-table">
					<thead>
						<tr>
							<th style="width: 80px;"><?php _e( '编号', 'tradepro' ); ?></th>
							<th><?php _e( '分类名称', 'tradepro' ); ?></th>
							<th style="width: 90px; text-align: center;"><?php _e( '级别', 'tradepro' ); ?></th>
							<th style="width: 100px; text-align: center;"><?php _e( '商品数量', 'tradepro' ); ?></th>
							<th style="width: 90px; text-align: center;"><?php _e( '数量单位', 'tradepro' ); ?></th>
							<th style="width: 90px; text-align: center;"><?php _e( '导航栏', 'tradepro' ); ?></th>
							<th style="width: 90px; text-align: center;"><?php _e( '是否显示', 'tradepro' ); ?></th>
							<th style="width: 80px; text-align: center;"><?php _e( '排序', 'tradepro' ); ?></th>
							<th style="width: 180px; text-align: right;"><?php _e( '操作', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( ! empty( $categories ) ) : ?>
							<?php foreach ( $categories as $cat ) :
								$unit       = get_term_meta( $cat->term_id, '_tp_unit', true ) ?: '件';
								$sort_order = intval( get_term_meta( $cat->term_id, '_tp_sort_order', true ) ?: 0 );
								$is_nav     = get_term_meta( $cat->term_id, '_tp_show_in_nav', true );
								$is_nav     = ( '' === $is_nav || '1' === (string) $is_nav );
								$is_show    = get_term_meta( $cat->term_id, '_tp_show', true );
								$is_show    = ( '' === $is_show || '1' === (string) $is_show );
								$icon_url   = get_term_meta( $cat->term_id, 'tp_cat_image', true );
								$keywords   = get_term_meta( $cat->term_id, '_tp_keywords', true ) ?: '';

								$depth_text = $depth_labels[ $cat->depth ] ?? sprintf( __( '%d级', 'tradepro' ), $cat->depth + 1 );
								$indent     = str_repeat( '&nbsp;&nbsp;&nbsp;&nbsp;—&nbsp;', $cat->depth );
								?>
								<tr id="tp-cat-row-<?php echo esc_attr( $cat->term_id ); ?>">
									<td style="color:#64748b; font-family:monospace; font-weight:600;">#<?php echo esc_html( $cat->term_id ); ?></td>
									<td>
										<div class="tp-cat-name-cell">
											<?php if ( $cat->depth > 0 ) : ?>
												<span style="color:#cbd5e1;"><?php echo $indent; ?></span>
											<?php endif; ?>
											<?php if ( ! empty( $icon_url ) ) : ?>
												<img src="<?php echo esc_url( $icon_url ); ?>" class="tp-cat-icon-thumb" alt="">
											<?php else : ?>
												<div class="tp-cat-icon-thumb" style="display:flex; align-items:center; justify-content:center; color:#94a3b8;">
													<span class="dashicons dashicons-category"></span>
												</div>
											<?php endif; ?>
											<div>
												<span><?php echo esc_html( $cat->name ); ?></span>
												<?php if ( $cat->description ) : ?>
													<div style="font-size:12px; color:var(--tp-text-muted); font-weight:normal; margin-top:2px;">
														<?php echo esc_html( wp_trim_words( $cat->description, 10 ) ); ?>
													</div>
												<?php endif; ?>
											</div>
										</div>
									</td>
									<td style="text-align:center;">
										<span class="tp-badge" style="<?php echo 0 === $cat->depth ? 'background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe;' : 'background:#f1f5f9; color:#64748b; border:1px solid #e2e8f0;'; ?>">
											<?php echo esc_html( $depth_text ); ?>
										</span>
									</td>
									<td style="text-align:center;">
										<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products&cat=' . $cat->slug ) ); ?>" style="color:var(--tp-primary); font-weight:800; text-decoration:none; font-size:14px;">
											<?php echo esc_html( $cat->count ); ?>
										</a>
									</td>
									<td style="text-align:center; color:#475569;"><?php echo esc_html( $unit ); ?></td>
									<td style="text-align:center;">
										<label class="tp-switch">
											<input type="checkbox" class="js-toggle-cat-nav" data-id="<?php echo esc_attr( $cat->term_id ); ?>" <?php checked( $is_nav, true ); ?>>
											<span class="tp-switch-slider"></span>
										</label>
									</td>
									<td style="text-align:center;">
										<label class="tp-switch">
											<input type="checkbox" class="js-toggle-cat-show" data-id="<?php echo esc_attr( $cat->term_id ); ?>" <?php checked( $is_show, true ); ?>>
											<span class="tp-switch-slider"></span>
										</label>
									</td>
									<td style="text-align:center; font-weight:600;"><?php echo esc_html( $sort_order ); ?></td>
									<td>
										<div class="tp-action-group">
											<button type="button" class="tp-btn tp-btn-secondary tp-btn-sm js-open-add-subcat" data-id="<?php echo esc_attr( $cat->term_id ); ?>" data-name="<?php echo esc_attr( $cat->name ); ?>">
												<span><?php _e( '加下级', 'tradepro' ); ?></span>
											</button>
											<button type="button" class="tp-btn tp-btn-outline tp-btn-sm js-open-edit-cat"
												data-id="<?php echo esc_attr( $cat->term_id ); ?>"
												data-name="<?php echo esc_attr( $cat->name ); ?>"
												data-parent="<?php echo esc_attr( $cat->parent ); ?>"
												data-unit="<?php echo esc_attr( $unit ); ?>"
												data-sort="<?php echo esc_attr( $sort_order ); ?>"
												data-show="<?php echo $is_show ? '1' : '0'; ?>"
												data-nav="<?php echo $is_nav ? '1' : '0'; ?>"
												data-icon="<?php echo esc_attr( $icon_url ); ?>"
												data-keywords="<?php echo esc_attr( $keywords ); ?>"
												data-desc="<?php echo esc_attr( $cat->description ); ?>">
												<span class="dashicons dashicons-edit"></span> <span><?php _e( '编辑', 'tradepro' ); ?></span>
											</button>
											<button type="button" class="tp-btn tp-btn-danger tp-btn-sm js-del-category" data-id="<?php echo esc_attr( $cat->term_id ); ?>" data-name="<?php echo esc_attr( $cat->name ); ?>">
												<span class="dashicons dashicons-trash"></span>
											</button>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php else : ?>
							<tr>
								<td colspan="9" style="text-align:center; padding:48px; color:var(--tp-text-muted);">
									<span class="dashicons dashicons-category" style="font-size:36px; width:36px; height:36px; display:block; margin:0 auto 10px; color:#cbd5e1;"></span>
									<?php _e( '暂无商品分类，点击右上角【添加分类】创建第一个分类！', 'tradepro' ); ?>
								</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>

		<!-- 模态框：添加 / 编辑分类卡片表单 (完全具备原型图的全部字段与逻辑) -->
		<div id="tp-cat-modal" class="tp-modal-overlay">
			<div class="tp-modal-box">
				<div class="tp-modal-header">
					<h3 id="tp-cat-modal-title"><span class="dashicons dashicons-category"></span> <span><?php _e( '添加商品分类', 'tradepro' ); ?></span></h3>
					<button type="button" class="tp-modal-close js-close-modal">&times;</button>
				</div>
				<div class="tp-modal-body">
					<form id="tp-cat-modal-form">
						<input type="hidden" name="term_id" id="tp-form-term-id" value="0">
						<input type="hidden" name="action" value="tp_admin_save_cat">
						<input type="hidden" name="nonce" value="<?php echo wp_create_nonce( 'tp_cat_admin_nonce' ); ?>">

						<!-- 1. 分类名称 -->
						<div class="tp-form-group">
							<label><span style="color:#ef4444;">*</span> <?php _e( '分类名称', 'tradepro' ); ?></label>
							<input type="text" name="name" id="tp-form-name" class="tp-input" style="width:100%;" placeholder="<?php _e( '如：内衣服饰、数码配件', 'tradepro' ); ?>" required>
						</div>

						<!-- 2. 上级分类 & 数量单位 -->
						<div style="display:grid; grid-template-columns:1.5fr 1fr; gap:12px;">
							<div class="tp-form-group">
								<label><?php _e( '上级分类', 'tradepro' ); ?></label>
								<select name="parent" id="tp-form-parent" class="tp-input" style="width:100%;">
									<option value="0"><?php _e( '顶级分类 (无上级)', 'tradepro' ); ?></option>
									<?php if ( ! empty( $all_raw_terms ) && ! is_wp_error( $all_raw_terms ) ) : ?>
										<?php foreach ( $all_raw_terms as $at ) : ?>
											<option value="<?php echo esc_attr( $at->term_id ); ?>"><?php echo esc_html( $at->name ); ?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>
							<div class="tp-form-group">
								<label><?php _e( '数量单位', 'tradepro' ); ?></label>
								<input type="text" name="unit" id="tp-form-unit" class="tp-input" style="width:100%;" value="件" placeholder="件/套/双">
							</div>
						</div>

						<!-- 3. 排序 & 状态 -->
						<div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px;">
							<div class="tp-form-group">
								<label><?php _e( '排序权重', 'tradepro' ); ?></label>
								<input type="number" name="sort_order" id="tp-form-sort" class="tp-input" style="width:100%;" value="0">
							</div>
							<div class="tp-form-group">
								<label><?php _e( '是否显示', 'tradepro' ); ?></label>
								<div class="tp-radio-group">
									<label class="tp-radio-label"><input type="radio" name="is_show" value="1" checked> <span>是</span></label>
									<label class="tp-radio-label"><input type="radio" name="is_show" value="0"> <span>否</span></label>
								</div>
							</div>
							<div class="tp-form-group">
								<label><?php _e( '导航栏显示', 'tradepro' ); ?></label>
								<div class="tp-radio-group">
									<label class="tp-radio-label"><input type="radio" name="is_nav" value="1" checked> <span>是</span></label>
									<label class="tp-radio-label"><input type="radio" name="is_nav" value="0"> <span>否</span></label>
								</div>
							</div>
						</div>

						<!-- 4. 分类图标 -->
						<div class="tp-form-group">
							<label><?php _e( '分类主图/图标', 'tradepro' ); ?></label>
							<div style="display:flex; align-items:center; gap:12px;">
								<input type="hidden" name="icon_url" id="tp-form-icon-url" value="">
								<button type="button" class="tp-btn tp-btn-secondary" id="js-btn-upload-icon">
									<span class="dashicons dashicons-cloud-upload"></span> <span><?php _e( '选择上传图片', 'tradepro' ); ?></span>
								</button>
								<div id="js-icon-preview-box" style="display:none; align-items:center; gap:8px;">
									<img src="" id="js-icon-preview-img" style="width:36px; height:36px; border-radius:6px; object-fit:cover; border:1px solid #e2e8f0;" alt="">
									<button type="button" id="js-btn-del-icon" style="border:none; background:none; color:#ef4444; cursor:pointer; font-size:12px;"><?php _e( '删除', 'tradepro' ); ?></button>
								</div>
							</div>
						</div>

						<!-- 5. 关键词 -->
						<div class="tp-form-group">
							<label><?php _e( 'SEO 搜索关键词', 'tradepro' ); ?></label>
							<input type="text" name="keywords" id="tp-form-keywords" class="tp-input" style="width:100%;" placeholder="<?php _e( '用于搜索联想与前台检索词', 'tradepro' ); ?>">
						</div>

						<!-- 6. 分类描述 -->
						<div class="tp-form-group">
							<label><?php _e( '分类描述', 'tradepro' ); ?></label>
							<textarea name="description" id="tp-form-desc" class="tp-input" style="width:100%; height:70px; padding:8px;" placeholder="<?php _e( '分类的补充介绍说明...', 'tradepro' ); ?>"></textarea>
						</div>
					</form>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn tp-btn-secondary js-close-modal"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="button" id="js-btn-submit-modal-cat" class="tp-btn tp-btn-primary"><?php _e( '保存分类', 'tradepro' ); ?></button>
				</div>
			</div>
		</div>

		<!-- JS 交互 -->
		<script>
		(function($){
			var ajaxNonce = '<?php echo wp_create_nonce( "tp_cat_admin_nonce" ); ?>';

			function closeModal() {
				$('#tp-cat-modal').removeClass('active');
			}
			$('.js-close-modal').on('click', closeModal);
			$('#tp-cat-modal').on('click', function(e){
				if ($(e.target).hasClass('tp-modal-overlay')) closeModal();
			});

			// 1. 打开添加分类弹窗
			$('#js-btn-open-add-cat').on('click', function(){
				$('#tp-cat-modal-title span:last').text('添加商品分类');
				$('#tp-form-term-id').val('0');
				$('#tp-form-name').val('');
				$('#tp-form-parent').val('0');
				$('#tp-form-unit').val('件');
				$('#tp-form-sort').val('0');
				$('input[name="is_show"][value="1"]').prop('checked', true);
				$('input[name="is_nav"][value="1"]').prop('checked', true);
				$('#tp-form-icon-url').val('');
				$('#js-icon-preview-box').hide();
				$('#tp-form-keywords').val('');
				$('#tp-form-desc').val('');
				$('#tp-cat-modal').addClass('active');
			});

			// 2. 加下级
			$('.js-open-add-subcat').on('click', function(){
				var parentId = $(this).data('id');
				var parentName = $(this).data('name');
				$('#tp-cat-modal-title span:last').text('为【' + parentName + '】添加子分类');
				$('#tp-form-term-id').val('0');
				$('#tp-form-name').val('');
				$('#tp-form-parent').val(parentId);
				$('#tp-form-unit').val('件');
				$('#tp-form-sort').val('0');
				$('input[name="is_show"][value="1"]').prop('checked', true);
				$('input[name="is_nav"][value="1"]').prop('checked', true);
				$('#tp-form-icon-url').val('');
				$('#js-icon-preview-box').hide();
				$('#tp-form-keywords').val('');
				$('#tp-form-desc').val('');
				$('#tp-cat-modal').addClass('active');
			});

			// 3. 编辑分类
			$('.js-open-edit-cat').on('click', function(){
				var $btn = $(this);
				$('#tp-cat-modal-title span:last').text('编辑分类档案');
				$('#tp-form-term-id').val($btn.data('id'));
				$('#tp-form-name').val($btn.data('name'));
				$('#tp-form-parent').val($btn.data('parent'));
				$('#tp-form-unit').val($btn.data('unit'));
				$('#tp-form-sort').val($btn.data('sort'));
				$('input[name="is_show"][value="' + $btn.data('show') + '"]').prop('checked', true);
				$('input[name="is_nav"][value="' + $btn.data('nav') + '"]').prop('checked', true);
				
				var icon = $btn.data('icon');
				$('#tp-form-icon-url').val(icon);
				if (icon) {
					$('#js-icon-preview-img').attr('src', icon);
					$('#js-icon-preview-box').css('display', 'flex');
				} else {
					$('#js-icon-preview-box').hide();
				}

				$('#tp-form-keywords').val($btn.data('keywords'));
				$('#tp-form-desc').val($btn.data('desc'));
				$('#tp-cat-modal').addClass('active');
			});

			// 4. 图片上传与移除
			$('#js-btn-upload-icon').on('click', function(e){
				e.preventDefault();
				var custom_uploader = wp.media({
					title: '选择分类图片',
					button: { text: '使用此图片' },
					multiple: false
				}).on('select', function() {
					var attachment = custom_uploader.state().get('selection').first().toJSON();
					$('#tp-form-icon-url').val(attachment.url);
					$('#js-icon-preview-img').attr('src', attachment.url);
					$('#js-icon-preview-box').css('display', 'flex');
				}).open();
			});
			$('#js-btn-del-icon').on('click', function(){
				$('#tp-form-icon-url').val('');
				$('#js-icon-preview-box').hide();
			});

			// 5. 提交保存
			$('#js-btn-submit-modal-cat').on('click', function(){
				var name = $.trim($('#tp-form-name').val());
				if (!name) {
					alert('分类名称不能为空！');
					return;
				}

				var $btn = $(this);
				$btn.prop('disabled', true).text('保存中...');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: $('#tp-cat-modal-form').serialize(),
					success: function(res) {
						if (res.success) {
							location.reload();
						} else {
							alert(res.data.msg || '保存失败');
							$btn.prop('disabled', false).text('保存分类');
						}
					},
					error: function() {
						alert('请求失败');
						$btn.prop('disabled', false).text('保存分类');
					}
				});
			});

			// 6. 快捷切换导航栏
			$('.js-toggle-cat-nav').on('change', function(){
				var term_id = $(this).data('id');
				var is_nav  = $(this).is(':checked') ? 1 : 0;
				$.post(ajaxurl, { action: 'tp_admin_toggle_cat_nav', nonce: ajaxNonce, term_id: term_id, is_nav: is_nav });
			});

			// 7. 快捷切换是否显示
			$('.js-toggle-cat-show').on('change', function(){
				var term_id = $(this).data('id');
				var is_show = $(this).is(':checked') ? 1 : 0;
				$.post(ajaxurl, { action: 'tp_admin_toggle_cat_show', nonce: ajaxNonce, term_id: term_id, is_show: is_show });
			});

			// 8. 删除分类
			$('.js-del-category').on('click', function(){
				var term_id = $(this).data('id');
				var name    = $(this).data('name');
				if (!confirm('确定要删除分类【' + name + '】吗？此操作不可恢复。')) return;
				$.post(ajaxurl, { action: 'tp_admin_delete_cat', nonce: ajaxNonce, term_id: term_id }, function(res){
					if (res.success) {
						$('#tp-cat-row-' + term_id).fadeOut(300, function(){ $(this).remove(); });
					} else {
						alert(res.data.msg || '删除失败');
					}
				});
			});
		})(jQuery);
		</script>
	</div>
	<?php
}

/**
 * AJAX 接口 1：切换导航栏开关
 */
function tp_ajax_admin_toggle_cat_nav() {
	check_ajax_referer( 'tp_cat_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}
	$term_id = intval( $_POST['term_id'] ?? 0 );
	$is_nav  = intval( $_POST['is_nav'] ?? 1 );
	update_term_meta( $term_id, '_tp_show_in_nav', $is_nav );
	wp_send_json_success();
}
add_action( 'wp_ajax_tp_admin_toggle_cat_nav', 'tp_ajax_admin_toggle_cat_nav' );

/**
 * AJAX 接口 2：切换是否显示开关
 */
function tp_ajax_admin_toggle_cat_show() {
	check_ajax_referer( 'tp_cat_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}
	$term_id = intval( $_POST['term_id'] ?? 0 );
	$is_show = intval( $_POST['is_show'] ?? 1 );
	update_term_meta( $term_id, '_tp_show', $is_show );
	wp_send_json_success();
}
add_action( 'wp_ajax_tp_admin_toggle_cat_show', 'tp_ajax_admin_toggle_cat_show' );

/**
 * AJAX 接口 3：删除分类
 */
function tp_ajax_admin_delete_cat() {
	check_ajax_referer( 'tp_cat_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}
	$term_id = intval( $_POST['term_id'] ?? 0 );
	if ( ! $term_id ) {
		wp_send_json_error( array( 'msg' => '参数错误' ) );
	}
	$res = wp_delete_term( $term_id, 'pcategory' );
	if ( is_wp_error( $res ) ) {
		wp_send_json_error( array( 'msg' => $res->get_error_message() ) );
	}
	wp_send_json_success();
}
add_action( 'wp_ajax_tp_admin_delete_cat', 'tp_ajax_admin_delete_cat' );

/**
 * AJAX 接口 4：保存分类表单 (添加与编辑通用)
 */
function tp_ajax_admin_save_cat() {
	check_ajax_referer( 'tp_cat_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$term_id     = intval( $_POST['term_id'] ?? 0 );
	$name        = sanitize_text_field( $_POST['name'] ?? '' );
	$parent      = intval( $_POST['parent'] ?? 0 );
	$unit        = sanitize_text_field( $_POST['unit'] ?? '件' );
	$sort_order  = intval( $_POST['sort_order'] ?? 0 );
	$is_show     = intval( $_POST['is_show'] ?? 1 );
	$is_nav      = intval( $_POST['is_nav'] ?? 1 );
	$icon_url    = esc_url_raw( $_POST['icon_url'] ?? '' );
	$keywords    = sanitize_text_field( $_POST['keywords'] ?? '' );
	$description = sanitize_textarea_field( $_POST['description'] ?? '' );

	if ( empty( $name ) ) {
		wp_send_json_error( array( 'msg' => '分类名称不能为空！' ) );
	}

	if ( $term_id > 0 ) {
		$res = wp_update_term( $term_id, 'pcategory', array(
			'name'        => $name,
			'parent'      => $parent,
			'description' => $description,
		) );
		if ( is_wp_error( $res ) ) {
			wp_send_json_error( array( 'msg' => $res->get_error_message() ) );
		}
		$target_id = $term_id;
	} else {
		$res = wp_insert_term( $name, 'pcategory', array(
			'parent'      => $parent,
			'description' => $description,
		) );
		if ( is_wp_error( $res ) ) {
			wp_send_json_error( array( 'msg' => $res->get_error_message() ) );
		}
		$target_id = $res['term_id'];
	}

	update_term_meta( $target_id, '_tp_unit', $unit );
	update_term_meta( $target_id, '_tp_sort_order', $sort_order );
	update_term_meta( $target_id, '_tp_show', $is_show );
	update_term_meta( $target_id, '_tp_show_in_nav', $is_nav );
	update_term_meta( $target_id, 'tp_cat_image', $icon_url );
	update_term_meta( $target_id, '_tp_keywords', $keywords );

	wp_send_json_success();
}
add_action( 'wp_ajax_tp_admin_save_cat', 'tp_ajax_admin_save_cat' );
