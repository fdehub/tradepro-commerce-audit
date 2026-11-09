<?php
/**
 * TradePro 桌面端 (PC Web) 专属商品分类页视图
 * 包含：分类侧边栏筛选 + 圆形子分类导航 + 5列商品大网格 + 自定义分页 + 分类SEO富文本 + Top Sellers轮播
 */
if ( ! defined( 'ABSPATH' ) ) exit;
$term = get_queried_object();
?>
<div class="tp-page-wrapper" style="background-color: var(--tp-bg); color: var(--tp-text); padding-bottom: 50px;">
	<div class="tp-pdp-fluid-container" style="max-width: 1860px; margin: 0 auto; padding: 0 40px; box-sizing: border-box; display: flex; width: 100%;">
		
		<!-- Left Sidebar (Category Filters) -->
		<aside class="tp-sidebar" style="flex: 0 0 300px;">
			<div class="tp-breadcrumb" style="font-size: 13px; margin-bottom: 20px; color: var(--tp-text); opacity: 0.6; margin-top: 10px; display: flex; align-items: center; gap: 6px;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: var(--tp-text); opacity: 0.6; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--tp-primary)'" onmouseout="this.style.color='var(--tp-text)'">首页</a>
				<span style="color: #555; font-size: 11px;">/</span>
				<span style="color: var(--tp-primary); font-weight: 600;"><?php echo esc_html( tp_translate_cat_name( single_term_title( '', false ) ) ); ?></span>
			</div>
			
			<?php get_template_part( 'template-parts/sidebar', 'category' ); ?>
		</aside>
		
		<!-- Main Content (page-content) -->
		<div class="tp-main-content" style="flex: 1; display: flex; flex-direction: column; padding-left: 48px; box-sizing: border-box; min-width: 0;">
			
			<!-- Circular Subcategories Navigation (仅在存在真实二级子分类时显示) -->
			<?php
			$current_term_id = ( $term && isset( $term->term_id ) ) ? $term->term_id : 0;
			$subcats = array();
			if ( $current_term_id > 0 ) {
				$subcats = get_terms( array(
					'taxonomy'   => 'pcategory',
					'parent'     => $current_term_id,
					'hide_empty' => false,
				) );
			}
			
			if ( ! empty( $subcats ) && ! is_wp_error( $subcats ) ) : ?>
			<div class="category-subcategories" style="display: flex; gap: 24px; margin-top: 20px; margin-bottom: 30px; overflow-x: auto; padding-bottom: 10px;">
				<?php
				foreach ( $subcats as $subcat ) {
					$display_name = $subcat->name;
					$sub_img = get_term_meta( $subcat->term_id, 'tp_cat_image', true );
					if ( empty( $sub_img ) ) {
						$sample_p = get_posts( array(
							'post_type'      => 'products',
							'tax_query'      => array( array( 'taxonomy' => 'pcategory', 'field' => 'term_id', 'terms' => $subcat->term_id ) ),
							'posts_per_page' => 1,
						) );
						if ( ! empty( $sample_p ) ) {
							$sub_img = get_the_post_thumbnail_url( $sample_p[0]->ID, 'medium' );
						}
					}
					if ( empty( $sub_img ) ) {
						$sub_img = 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=400&q=80';
					}
					
					$sub_link = get_term_link( $subcat, 'pcategory' );
					$is_active = ( $term && $term->term_id === $subcat->term_id );
					?>
					<div class="subcat-item" style="text-align: center; flex: 0 0 100px; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
						<div class="subcat-img-wrapper" style="width: 100px; height: 100px; border-radius: 50%; border: 2px solid <?php echo $is_active ? 'var(--tp-primary)' : 'rgba(128,128,128,0.3)'; ?>; overflow: hidden; margin: 0 auto 10px auto; background: var(--tp-bg-soft); box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
							<a href="<?php echo esc_url( $sub_link ); ?>">
								<img src="<?php echo esc_url( $sub_img ); ?>" alt="<?php echo esc_attr( $display_name ); ?>" style="width: 100%; height: 100%; object-fit: cover; display: block;">
							</a>
						</div>
						<div class="subcat-name" style="font-size: 13px; font-weight: <?php echo $is_active ? '700' : '500'; ?>; line-height: 1.3;">
							<a href="<?php echo esc_url( $sub_link ); ?>" style="color: <?php echo $is_active ? 'var(--tp-primary)' : 'var(--tp-text)'; ?>; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--tp-primary)'" onmouseout="this.style.color='<?php echo $is_active ? 'var(--tp-primary)' : 'var(--tp-text)'; ?>'"><?php echo esc_html( $display_name ); ?></a>
						</div>
					</div>
					<?php
				}
				?>
			</div>
			<?php endif; ?>
			<!-- 分类大促通栏横幅 (Ad Banner) -->
			<div style="margin-bottom: 24px; border-radius: 8px; overflow: hidden; position: relative; background: #1e293b; box-shadow: 0 4px 14px rgba(0,0,0,0.06);">
				<a href="<?php echo esc_url( tp_get_shop_url() ); ?>" style="display: block; position: relative; aspect-ratio: 21 / 5; max-height: 180px; overflow: hidden; text-decoration: none;">
					<img src="<?php echo esc_url( 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1800&q=80' ); ?>" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.85;" alt="Category Promo Banner">
					<div style="position: absolute; inset: 0; background: linear-gradient(90deg, rgba(15,23,42,0.85) 0%, rgba(15,23,42,0.4) 60%, transparent 100%); display: flex; flex-direction: column; justify-content: center; padding: 0 35px; color: #fff;">
						<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
							<span style="background: #2563eb; color: #fff; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 3px; letter-spacing: 0.5px;">年中狂欢季</span>
							<span style="font-size: 12px; color: #94a3b8;">全场顺丰包邮 · 领券立减</span>
						</div>
						<div style="font-size: 22px; font-weight: 800; color: #fff; letter-spacing: 0.5px;">甄选生活美学好物 · 限时领券折上折</div>
						<div style="font-size: 13px; color: #cbd5e1; margin-top: 4px;">满 100 减 20 · 满 200 享 9 折 · 新客首单送 ¥50 礼包</div>
					</div>
				</a>
			</div>
			
			<div class="category-header" style="margin-bottom: 20px;">
				<h1 class="category-heading page-heading" style="font-family: 'Source Sans Pro', sans-serif; font-size: 32px; font-weight: bold; margin: 0; color: var(--tp-primary); text-transform: uppercase;">
					<?php echo esc_html( single_term_title('', false) ); ?>
				</h1>
				<?php if ( $term && ! empty( $term->description ) ) : ?>
					<div class="category-description" style="margin-top: 15px; font-size: 14px; color: var(--tp-text); opacity: 0.8; line-height: 1.7;">
						<?php echo wp_kses_post( $term->description ); ?>
					</div>
				<?php else: ?>
					<div class="category-description" style="margin-top: 15px; font-size: 14px; color: var(--tp-text); opacity: 0.8; line-height: 1.7;">
						<?php echo esc_html( tp_opt( 'tp_desktop_logo_text', 'CITIZENRY' ) ); ?> 甄选全球工坊手工打造的高端轻奢家居系列，为注重生活品味的您提供天然亲肤、触感温润的舒适体验。探索极简原木家具、法国亚麻家纺、手工陶艺餐具与治愈香氛。
					</div>
				<?php endif; ?>
			</div>
			
			<!-- Sorting Toolbar -->
			<div class="category-toolbar" style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--tp-bg-soft); border-bottom: 1px solid var(--tp-bg-soft); padding: 15px 0; margin-bottom: 30px;">
				<div class="items-count" style="font-size: 13px; color: var(--tp-text); opacity: 0.8;">
					<?php 
					global $wp_query;
					$total = $wp_query->found_posts;
					$current = $wp_query->post_count;
					$paged = max( 1, get_query_var('paged') );
					$per_page = $wp_query->query_vars['posts_per_page'] ? $wp_query->query_vars['posts_per_page'] : 60;
					$start = ( $paged - 1 ) * $per_page + 1;
					$end = min( $start + $current - 1, $total );
					if ($total > 0) {
						echo '显示商品: ' . $start . ' - ' . $end . ' 共 ' . $total . ' 件';
					} else {
						echo '显示商品: 0 件';
					}
					?>
				</div>
				<div class="sort-options" style="font-size: 13px; color: var(--tp-text); opacity: 0.8; display: flex; align-items: center; gap: 15px;">
						<div class="tp-sorter" style="display:flex; align-items:center; gap:10px;">
							<span style="font-size:12px; font-weight:600; color:#888;">排序方式:</span>
							<?php $curr_order = isset( $_GET['orderby'] ) ? sanitize_text_field( $_GET['orderby'] ) : ''; ?>
							<select onchange="var url=new URL(window.location.href); if(this.value) { url.searchParams.set('orderby', this.value); } else { url.searchParams.delete('orderby'); } window.location.href=url.href;" style="background:var(--tp-bg-soft); color:var(--tp-text); border:1px solid rgba(128,128,128,0.3); padding:6px 12px; font-size:12px; border-radius:4px; outline:none; cursor:pointer;">
								<option value="" <?php selected( $curr_order, '' ); ?>>推荐排序</option>
								<option value="price_asc" <?php selected( $curr_order, 'price_asc' ); ?>>价格: 从低到高</option>
								<option value="price_desc" <?php selected( $curr_order, 'price_desc' ); ?>>价格: 从高到低</option>
							</select>
						</div>
				</div>
			</div>
			
			<?php if ( have_posts() ) : ?>
				<!-- 5-column layout -->
				<div class="category-grid" style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 1.5%;">
					<?php 
					while ( have_posts() ) {
						the_post();
						tp_product_card( get_the_ID() );
					} 
					?>
				</div>
				
				<!-- Custom Pagination -->
				<?php 
				global $wp_query;
				if ( $wp_query->max_num_pages > 1 ) :
				?>
				<div class="pagination-controls" style="display: flex; justify-content: center; align-items: center; gap: 20px; margin-top: 36px; padding: 15px 0; background: var(--tp-bg-soft); border-radius: 2px;">
					<ul class="pages" style="display: flex; list-style: none; padding: 0; margin: 0; gap: 15px; align-items: center;">
					<?php
					$pages = paginate_links( array(
						'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
						'format'    => '?paged=%#%',
						'current'   => max( 1, get_query_var( 'paged' ) ),
						'total'     => $wp_query->max_num_pages,
						'type'      => 'array',
						'prev_next' => false,
					) );
					if ( is_array( $pages ) ) {
						foreach ( $pages as $page ) {
							$page = str_replace( 'page-numbers', 'page-numbers-link', $page );
							if ( strpos($page, 'current') !== false ) {
								$page = str_replace( 'current', 'current" style="color: var(--tp-primary); font-weight: bold; font-size: 14px;"', $page );
							} else {
								$page = str_replace( '<a', '<a style="color: var(--tp-text); text-decoration: none; font-size: 14px; transition: color 0.2s;" onmouseover="this.style.color=\'var(--tp-primary)\'" onmouseout="this.style.color=\'var(--tp-text)\'"', $page );
							}
							echo '<li style="list-style:none;">' . $page . '</li>';
						}
					}
					?>
					</ul>
					<div style="display: flex; gap: 10px;">
						<?php $current_page = max( 1, get_query_var( 'paged' ) ); ?>
						<?php if ( $current_page < $wp_query->max_num_pages ) : ?>
						<a class="generic-btn next" href="<?php echo esc_url( get_pagenum_link( $current_page + 1 ) ); ?>" style="display: flex; align-items: center; justify-content: center; background: var(--tp-primary); color: var(--tp-primary-text); text-decoration: none; padding: 0 15px; height: 30px; text-transform: uppercase; font-size: 11px; font-weight: bold; gap: 5px;">
							<span>下一页</span> <span style="font-size: 12px;">&#9656;</span>
						</a>
						<?php endif; ?>
					</div>
				</div>
				<?php endif; ?>
				
			<?php else : ?>
				<p style="text-align:center; color: #999; padding:60px 0"><?php _e( '该分类下暂无商品', 'tradepro' ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<!-- Top Sellers -->
	<div class="top-sellers-section" style="margin-top: 60px; position: relative;">
		<h2 style="color: var(--tp-text); font-weight: bold; font-size: 22px; text-align: center; margin-bottom: 30px; text-transform: uppercase;">畅销推荐</h2>
		<div class="ts-wrapper" style="position: relative; max-width: 1860px; margin: 0 auto; padding: 0 15px;">
			<button class="tp-carousel-arrow prev ts-prev" aria-label="上一页" style="left: 8px;">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
			</button>
			<button class="tp-carousel-arrow next ts-next" aria-label="下一页" style="right: 8px;">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
			</button>
			<div class="top-sellers-carousel" style="display: flex; gap: 15px; overflow-x: auto; padding-bottom: 20px; scrollbar-width: none; scroll-snap-type: x mandatory;">
				<?php
				$top_query = new WP_Query([
					'post_type' => 'products',
					'posts_per_page' => 12,
					'orderby' => 'rand'
				]);
				if ($top_query->have_posts()) {
					while ($top_query->have_posts()) {
						$top_query->the_post();
						echo '<div style="flex: 0 0 12.5%; min-width: 150px; scroll-snap-align: start;">';
						tp_product_card( get_the_ID() );
						echo '</div>';
					}
					wp_reset_postdata();
				}
				?>
			</div>
			<script>
			document.addEventListener('DOMContentLoaded', function() {
				const c = document.querySelector('.top-sellers-carousel');
				const p = document.querySelector('.ts-prev');
				const n = document.querySelector('.ts-next');
				if (c && p) p.addEventListener('click', () => c.scrollBy({ left: -Math.max(300, c.clientWidth * 0.7), behavior: 'smooth' }));
				if (c && n) n.addEventListener('click', () => c.scrollBy({ left: Math.max(300, c.clientWidth * 0.7), behavior: 'smooth' }));
			});
			</script>
		</div>
	</div>
</div>
