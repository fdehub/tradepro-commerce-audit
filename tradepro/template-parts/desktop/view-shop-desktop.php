<?php
/**
 * TradePro 桌面端 (PC Web) 专属全部商品/商城归档页视图
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="tp-page-wrapper" style="background-color: var(--tp-bg); color: var(--tp-text); padding-bottom: 50px;">
	<div class="tp-pdp-fluid-container" style="max-width: 1860px; margin: 0 auto; padding: 0 40px; box-sizing: border-box; display: flex; width: 100%;">
		
		<!-- Left Sidebar (Category Filters) -->
		<aside class="tp-sidebar" style="flex: 0 0 300px;">
			<div class="tp-breadcrumb" style="font-size: 13px; margin-bottom: 20px; color: var(--tp-text); opacity: 0.6; margin-top: 10px; display: flex; align-items: center; gap: 6px;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: var(--tp-text); opacity: 0.6; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--tp-primary)'" onmouseout="this.style.color='var(--tp-text)'">首页</a>
				<span style="color: #555; font-size: 11px;">/</span>
				<span style="color: var(--tp-primary); font-weight: 600;">全部商品</span>
			</div>
			
			<?php get_template_part( 'template-parts/sidebar', 'category' ); ?>
		</aside>
		
		<!-- Main Content (page-content) -->
		<div class="tp-main-content" style="flex: 1; display: flex; flex-direction: column; padding-left: 48px; box-sizing: border-box; min-width: 0;">
			
			<div class="category-header" style="margin-top: 20px; margin-bottom: 20px;">
				<h1 class="category-heading page-heading" style="font-family: 'Source Sans Pro', sans-serif; font-size: 32px; font-weight: bold; margin: 0; color: var(--tp-primary); text-transform: uppercase;">
					全部商品
				</h1>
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
						echo '显示商品: 0';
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
				<p style="text-align:center; color: #999; padding:60px 0"><?php _e( '未找到任何商品', 'tradepro' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</div>
