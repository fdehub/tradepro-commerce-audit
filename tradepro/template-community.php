<style id="tp-community-styles">
.tp-community-page {
    background: var(--tp-bg) !important;
    color: var(--tp-text) !important;
}
.tp-comm-card {
    background: var(--tp-bg-soft) !important;
    border: 1px solid rgba(128,128,128,0.2) !important;
    color: var(--tp-text) !important;
}
.tp-comm-btn-primary {
    background: var(--tp-primary) !important;
    color: var(--tp-primary-text) !important;
    border: none !important;
}
.tp-comm-action-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 24px;
    font-size: 15px;
    font-weight: 700;
    border-radius: 30px;
    border: 1px solid rgba(128,128,128,0.25);
    background: var(--tp-bg-soft);
    color: var(--tp-text);
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0,0,0,0.04);
    transition: all 0.2s ease;
}
.tp-comm-action-btn.liked {
    background: var(--tp-bg-soft) !important;
    color: var(--tp-price) !important;
    border-color: var(--tp-price) !important;
}
.tp-comm-action-btn.collected {
    background: var(--tp-bg-soft) !important;
    color: var(--tp-accent) !important;
    border-color: var(--tp-accent) !important;
}
</style>
<?php
/**
 * Template Name: 种草社区与发现频道(Community)
 * 基于 WordPress 真实文章系统 (post) 构建，支持分类筛选、图文内容渲染、真实评论互动与动态关联商品
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

$current_user = wp_get_current_user();
$symbol = tp_opt( 'tp_currency', '$' );
?>

<!-- 移动端专属种草社区视图 (Daisy 原型体系) -->
<div class="tp-mobile-only">
	<?php get_template_part( 'template-parts/mobile/view', 'community' ); ?>
</div>

<!-- 桌面端专属种草社区大屏视图 -->
<div class="tp-desktop-only">
<?php
$post_id = isset( $_GET['post'] ) ? intval( $_GET['post'] ) : 0;
$current_cat = isset( $_GET['cat'] ) ? sanitize_text_field( $_GET['cat'] ) : '';

if ( $post_id > 0 ) :
	$article = get_post( $post_id );
	if ( $article && $article->post_type === 'post' && $article->post_status === 'publish' ) :
		// 动态统计与元数据
		$views       = (int) get_post_meta( $post_id, '_tp_views', true );
		$likes       = (int) get_post_meta( $post_id, '_tp_likes', true );
		$author_name = get_post_meta( $post_id, '_tp_author_name', true ) ?: get_the_author_meta( 'display_name', $article->post_author );
		$author_tag  = get_post_meta( $post_id, '_tp_author_tag', true ) ?: '美学特邀评测官';
		$product_id  = (int) get_post_meta( $post_id, '_tp_product_id', true );
		$thumb_url   = get_the_post_thumbnail_url( $post_id, 'large' ) ?: tp_opt( 'tp_home_hero_img', '' );
		$cats        = get_the_category( $post_id );
		$cat_name    = ! empty( $cats ) ? $cats[0]->name : '品质生活';
		$comments    = get_comments( array( 'post_id' => $post_id, 'status' => 'approve', 'order' => 'DESC' ) );

		// 自增真实浏览量
		update_post_meta( $post_id, '_tp_views', $views + 1 );
?>
		<!-- ================== 1. 真实图文评测文章详情页 ================== -->
		<div class="tp-community-wrap" style="background:var(--tp-bg); min-height:80vh; padding:24px 0 60px;">
			<div class="container" style="max-width:1200px; margin:0 auto; padding:0 15px;">
				<div style="margin-bottom:16px;">
					<a href="<?php echo esc_url( home_url( '/?tp_page=community' ) ); ?>" style="display:inline-flex; align-items:center; gap:6px; color:#64748b; font-size:13px; font-weight:600; text-decoration:none;">
						&larr; 返回种草社区列表
					</a>
				</div>

				<div style="display:flex; gap:24px; align-items:flex-start;">
					<!-- 左侧：文章主体内容 -->
					<article style="flex:1; min-width:0; background:var(--tp-bg-soft); border-radius:12px; border:1px solid rgba(128,128,128,0.2); padding:32px; box-shadow:0 1px 3px rgba(0,0,0,0.02);">
						<!-- 话题分类 -->
						<span style="background:var(--tp-bg); color:var(--tp-primary); border:1px solid rgba(128,128,128,0.2); font-size:12px; font-weight:700; padding:4px 10px; border-radius:20px;">
							# <?php echo esc_html( $cat_name ); ?>
						</span>

						<!-- 主标题 -->
						<h1 style="margin:16px 0 18px; font-size:26px; font-weight:800; color:var(--tp-text); line-height:1.4;">
							<?php echo esc_html( $article->post_title ); ?>
						</h1>

						<!-- 作者信息条 -->
						<div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:20px; margin-bottom:24px; border-bottom:1px solid rgba(128,128,128,0.15);">
							<div style="display:flex; align-items:center; gap:12px;">
								<div style="width:44px; height:44px; border-radius:50%; background:#111827; color:#fff; font-size:18px; font-weight:700; display:flex; align-items:center; justify-content:center;">
									<?php echo esc_html( mb_substr( $author_name, 0, 1, 'UTF-8' ) ); ?>
								</div>
								<div>
									<div style="font-weight:700; font-size:15px; color:var(--tp-text);"><?php echo esc_html( $author_name ); ?></div>
									<div style="font-size:12px; color:var(--tp-text); opacity:0.7;"><?php echo esc_html( $author_tag ); ?> · <?php echo esc_html( get_the_date( 'Y-m-d H:i', $article ) ); ?></div>
								</div>
							</div>
							<button type="button" id="tp-author-follow-btn" style="padding:6px 16px; font-size:13px; font-weight:600; background:var(--tp-primary); color:var(--tp-primary-text); border:none; border-radius:20px; cursor:pointer;" onclick="toggleFollowAuthor('<?php echo esc_js( $author_name ); ?>', this);">+ 关注作者</button>
						</div>

						<!-- 文章封面图 -->
						<?php if ( $thumb_url ) : ?>
							<div style="border-radius:10px; overflow:hidden; margin-bottom:28px; max-height:480px;">
								<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $article->post_title ); ?>" style="width:100%; height:auto; display:block; object-fit:cover;">
							</div>
						<?php endif; ?>

						<!-- 文章正文内容 -->
						<div class="tp-article-body" style="font-size:15px; line-height:1.9; color:var(--tp-text);">
							<?php echo apply_filters( 'the_content', $article->post_content ); ?>
						</div>

						<!-- 底部互动点赞区 -->
						<div style="display:flex; justify-content:center; gap:20px; margin:40px 0 30px;">
							<button type="button" id="like-btn-<?php echo esc_attr( $post_id ); ?>" class="tp-comm-action-btn" onclick="toggleArticleLike(<?php echo esc_attr( $post_id ); ?>);">
								🤍 点赞 (<span id="like-count-<?php echo esc_attr( $post_id ); ?>"><?php echo esc_html( $likes ); ?></span>)
							</button>
							<button type="button" class="tp-comm-action-btn" onclick="toggleArticleFavorite(<?php echo esc_attr( $post_id ); ?>);">
								⭐ 收藏到心愿单
							</button>
							<button type="button" class="tp-comm-action-btn" onclick="navigator.clipboard.writeText(window.location.href); tpToast('🔗 文章评测链接已复制到剪贴板！');">
								🔗 分享
							</button>
						</div>

						<!-- 真实评论区 -->
						<div style="border-top:1px solid rgba(128,128,128,0.2); padding-top:28px;">
							<h3 style="margin:0 0 16px; font-size:17px; font-weight:700; color:var(--tp-text);">
								💬 全部讨论 (<span id="comments-count"><?php echo count( $comments ); ?></span> 条真实评论)
							</h3>

							<!-- 发布评论框 -->
							<form id="article-comment-form" onsubmit="handlePostCommentSubmit(event, <?php echo esc_attr( $post_id ); ?>);" style="display:flex; gap:12px; margin-bottom:24px;">
								<div style="width:36px; height:36px; border-radius:50%; background:var(--tp-primary); color:var(--tp-primary-text); font-size:14px; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
									<?php echo esc_html( mb_substr( $current_user->display_name ?: '买家', 0, 1, 'UTF-8' ) ); ?>
								</div>
								<div style="flex:1;">
									<textarea id="comment-input" required placeholder="<?php echo is_user_logged_in() ? '写下您的真实心得或向种草官提问...' : '写下您的评测心得或提问（支持免登录发表）...'; ?>" style="width:100%; height:70px; border:1px solid rgba(128,128,128,0.25); border-radius:8px; padding:10px 12px; font-size:13px; box-sizing:border-box; outline:none; font-family:inherit; background:var(--tp-bg); color:var(--tp-text);"></textarea>
									<div style="display:flex; justify-content:flex-end; margin-top:8px;">
										<button type="submit" style="padding:6px 20px; font-size:13px; font-weight:600; background:var(--tp-primary); color:var(--tp-primary-text); border:none; border-radius:6px; cursor:pointer;">发表评论</button>
									</div>
								</div>
							</form>

							<!-- 评论列表 -->
							<div id="comment-list" style="display:flex; flex-direction:column; gap:16px;">
								<?php if ( empty( $comments ) ) : ?>
									<div id="no-comments-tip" style="text-align:center; padding:20px; color:#94a3b8; font-size:13px;">暂无讨论，快来发表第一条评测心得吧！</div>
								<?php else : ?>
									<?php foreach ( $comments as $cm ) : ?>
										<div style="display:flex; gap:12px;">
											<div style="width:36px; height:36px; border-radius:50%; background:#475569; color:#fff; font-size:13px; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
												<?php echo esc_html( mb_substr( $cm->comment_author, 0, 1, 'UTF-8' ) ); ?>
											</div>
											<div style="flex:1; background:var(--tp-bg); border:1px solid rgba(128,128,128,0.15); border-radius:8px; padding:12px 14px;">
												<div style="display:flex; justify-content:space-between; margin-bottom:4px;">
													<span style="font-weight:700; font-size:13px; color:var(--tp-text);"><?php echo esc_html( $cm->comment_author ); ?></span>
													<span style="font-size:11px; color:var(--tp-text); opacity:0.6;"><?php echo esc_html( get_comment_date( 'Y-m-d H:i', $cm ) ); ?></span>
												</div>
												<div style="font-size:13px; color:var(--tp-text); opacity:0.85; line-height:1.5;">
													<?php echo esc_html( $cm->comment_content ); ?>
												</div>
											</div>
										</div>
									<?php endforeach; ?>
								<?php endif; ?>
							</div>
						</div>
					</article>

					<!-- 右侧：作者卡片与真实关联带货商品 -->
					<aside style="width:320px; flex-shrink:0;">
						<?php
						if ( $product_id > 0 ) :
							$prod = get_post( $product_id );
							if ( $prod && $prod->post_type === 'products' ) :
								$prod_price = get_post_meta( $product_id, '_tp_price', true );
								$prod_sale  = get_post_meta( $product_id, '_tp_sale_price', true ) ?: $prod_price;
								$prod_thumb = get_the_post_thumbnail_url( $product_id, 'medium' ) ?: tp_opt( 'tp_logo' );
						?>
							<div style="background:var(--tp-bg-soft); border-radius:12px; border:1px solid rgba(128,128,128,0.2); padding:20px; margin-bottom:20px; box-shadow:0 1px 3px rgba(0,0,0,0.02); position:sticky; top:80px;">
								<span style="background:#111827; color:#ffffff; font-size:11px; font-weight:700; padding:3px 8px; border-radius:4px;">🔥 种草官同款推荐</span>
								<div style="margin:12px 0; border-radius:8px; overflow:hidden; aspect-ratio:1/1; background:var(--tp-bg);">
									<img src="<?php echo esc_url( $prod_thumb ); ?>" alt="<?php echo esc_attr( $prod->post_title ); ?>" style="width:100%; height:100%; object-fit:cover;">
								</div>
								<h4 style="margin:0 0 6px; font-size:15px; font-weight:700; color:var(--tp-text); line-height:1.4;">
									<?php echo esc_html( $prod->post_title ); ?>
								</h4>
								<div style="display:flex; align-items:baseline; gap:8px; margin-bottom:16px;">
									<span style="font-size:20px; font-weight:800; color:var(--tp-primary);"><?php echo esc_html( $symbol . number_format( (float)$prod_sale, 2 ) ); ?></span>
									<?php if ( (float)$prod_price > (float)$prod_sale ) : ?>
										<span style="font-size:12px; color:var(--tp-text); opacity:0.6; text-decoration:line-through;"><?php echo esc_html( $symbol . number_format( (float)$prod_price, 2 ) ); ?></span>
									<?php endif; ?>
								</div>
								<button type="button" class="btn tp-add-to-bag" data-add-to-cart="<?php echo esc_attr( $product_id ); ?>" style="width:100%; padding:10px 0; background:var(--tp-primary); color:var(--tp-primary-text); border:none; border-radius:6px; font-size:14px; font-weight:700; cursor:pointer; margin-bottom:8px;">
									🛍️ 立即加购该好物
								</button>
								<a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" style="display:block; text-align:center; font-size:12px; color:#64748b; text-decoration:none;">查看该商品详情页 &rsaquo;</a>
							</div>
						<?php endif; endif; ?>
					</aside>
				</div>
			</div>
		</div>

	<?php else : ?>
		<div style="text-align:center; padding:100px 20px;">
			<h2>未找到该评测文章</h2>
			<a href="<?php echo esc_url( home_url( '/?tp_page=community' ) ); ?>" style="color:var(--tp-primary);">返回种草社区首页</a>
		</div>
	<?php endif; ?>

<?php else : ?>
	<!-- ================== 2. 真实种草社区瀑布流首页 ================== -->
	<div class="tp-community-wrap" style="background:var(--tp-bg); min-height:80vh; padding:24px 0 60px;">
		<div class="container" style="max-width:1200px; margin:0 auto; padding:0 15px;">
			<!-- 社区顶部 Banner -->
			<div style="background:linear-gradient(135deg, #111827, #1f2937); border-radius:16px; padding:36px 40px; color:#ffffff; margin-bottom:24px; position:relative; overflow:hidden;">
				<div style="max-width:600px; position:relative; z-index:2;">
					<span style="background:rgba(255,255,255,0.15); color:#ffffff; font-size:12px; font-weight:700; padding:4px 10px; border-radius:20px; text-transform:uppercase;">TradePro 发现频道</span>
					<h1 style="margin:10px 0 8px; font-size:28px; font-weight:800; letter-spacing:0.5px; color:#ffffff;">✨ 种草社区 · 真实好物开箱评测</h1>
					<p style="margin:0; font-size:14px; color:#94a3b8; line-height:1.6;">看达人实测经验，发现生活新灵感。每一篇评测均关联商城正品现货，享专属粉丝立减福利与保障！</p>
				</div>
				<div style="position:absolute; right:40px; top:50%; transform:translateY(-50%); font-size:80px; opacity:0.12;">📸</div>
			</div>

			<!-- 话题分类筛选 -->
			<?php
			$categories = get_categories( array( 'hide_empty' => false ) );
			?>
			<div style="display:flex; gap:10px; margin-bottom:24px; overflow-x:auto; padding-bottom:4px;">
				<a href="<?php echo esc_url( home_url( '/?tp_page=community' ) ); ?>" style="text-decoration:none; background:<?php echo empty($current_cat)?'var(--tp-primary)':'var(--tp-bg-soft)'; ?>; color:<?php echo empty($current_cat)?'var(--tp-primary-text)':'var(--tp-text)'; ?>; border:1px solid rgba(128,128,128,0.2); font-size:13px; font-weight:600; padding:6px 16px; border-radius:20px; white-space:nowrap;">
					🔥 全部推荐
				</a>
				<?php foreach ( $categories as $c ) : ?>
					<a href="<?php echo esc_url( add_query_arg( array( 'tp_page' => 'community', 'cat' => $c->slug ), home_url( '/' ) ) ); ?>" style="text-decoration:none; background:<?php echo ($current_cat === $c->slug)?'var(--tp-primary)':'var(--tp-bg-soft)'; ?>; color:<?php echo ($current_cat === $c->slug)?'var(--tp-primary-text)':'var(--tp-text)'; ?>; border:1px solid rgba(128,128,128,0.2); font-size:13px; font-weight:600; padding:6px 16px; border-radius:20px; white-space:nowrap;">
						# <?php echo esc_html( $c->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>

			<!-- 真实文章 WP_Query 瀑布流 -->
			<?php
			$query_args = array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => 12,
				'orderby'        => 'date',
				'order'          => 'DESC'
			);
			if ( ! empty( $current_cat ) ) {
				$query_args['category_name'] = $current_cat;
			}
			$feed_query = new WP_Query( $query_args );
			?>
			<div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:24px;">
				<?php
				if ( $feed_query->have_posts() ) :
					while ( $feed_query->have_posts() ) :
						$feed_query->the_post();
						$art_id    = get_the_ID();
						$art_views = (int) get_post_meta( $art_id, '_tp_views', true );
						$art_likes = (int) get_post_meta( $art_id, '_tp_likes', true );
						$art_author= get_post_meta( $art_id, '_tp_author_name', true ) ?: get_the_author();
						$art_thumb = get_the_post_thumbnail_url( $art_id, 'medium' ) ?: tp_opt( 'tp_home_hero_img', '' );
						$art_prod_id = (int) get_post_meta( $art_id, '_tp_product_id', true );
						$art_cm_cnt = get_comments_number( $art_id );
				?>
				<div class="tp-note-card" style="background:var(--tp-bg-soft); border-radius:12px; border:1px solid rgba(128,128,128,0.2); overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,0.02); transition:transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 15px -3px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.02)';">
					<!-- 封面卡片 -->
					<a href="<?php echo esc_url( add_query_arg( 'post', $art_id, home_url( '/?tp_page=community' ) ) ); ?>" style="display:block; height:220px; background:#f1f5f9; position:relative; text-decoration:none; overflow:hidden;">
						<img src="<?php echo esc_url( $art_thumb ); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;" onmouseover="this.style.transform='scale(1.05)';" onmouseout="this.style.transform='none';">
						<span style="position:absolute; top:12px; right:12px; background:rgba(0,0,0,0.65); color:#fff; font-size:11px; padding:3px 10px; border-radius:10px; backdrop-filter:blur(4px);">深度图文评测 &rsaquo;</span>
					</a>

					<div style="padding:20px;">
						<h3 style="margin:0 0 10px; font-size:16px; font-weight:700; color:var(--tp-text); line-height:1.4;">
							<a href="<?php echo esc_url( add_query_arg( 'post', $art_id, home_url( '/?tp_page=community' ) ) ); ?>" style="color:var(--tp-text); text-decoration:none;">
								<?php the_title(); ?>
							</a>
						</h3>
						<p style="margin:0 0 16px; font-size:13px; color:#64748b; line-height:1.6; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
							<?php echo esc_html( get_the_excerpt() ); ?>
						</p>

						<!-- 关联带货商品卡片 -->
						<?php
						if ( $art_prod_id > 0 ) :
							$link_prod = get_post( $art_prod_id );
							if ( $link_prod ) :
								$lp_price = get_post_meta( $art_prod_id, '_tp_price', true );
								$lp_sale  = get_post_meta( $art_prod_id, '_tp_sale_price', true ) ?: $lp_price;
								$lp_thumb = get_the_post_thumbnail_url( $art_prod_id, 'thumbnail' ) ?: tp_opt( 'tp_logo' );
						?>
							<div style="background:var(--tp-bg); border:1px solid rgba(128,128,128,0.15); border-radius:8px; padding:8px 12px; display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
								<div style="display:flex; align-items:center; gap:8px;">
									<img src="<?php echo esc_url( $lp_thumb ); ?>" style="width:36px; height:36px; border-radius:4px; object-fit:cover;">
									<div>
										<div style="font-size:12px; font-weight:700; color:var(--tp-text); max-width:130px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?php echo esc_html( $link_prod->post_title ); ?></div>
										<div style="font-size:13px; font-weight:800; color:var(--tp-primary);"><?php echo esc_html( $symbol . number_format( (float)$lp_sale, 2 ) ); ?></div>
									</div>
								</div>
								<button type="button" class="btn tp-add-to-bag" data-add-to-cart="<?php echo esc_attr( $art_prod_id ); ?>" style="padding:5px 12px; font-size:12px; font-weight:600; background:var(--tp-primary); color:var(--tp-primary-text); border:none; border-radius:4px; cursor:pointer;">去购买</button>
							</div>
						<?php endif; endif; ?>

						<!-- 作者信息与互动 -->
						<div style="display:flex; justify-content:space-between; align-items:center; font-size:12px; color:var(--tp-text); opacity:0.7; border-top:1px solid rgba(128,128,128,0.15); padding-top:12px;">
							<div style="display:flex; align-items:center; gap:8px;">
								<div style="width:24px; height:24px; border-radius:50%; background:#111827; color:#fff; font-size:11px; font-weight:700; display:flex; align-items:center; justify-content:center;">
									<?php echo esc_html( mb_substr( $art_author, 0, 1, 'UTF-8' ) ); ?>
								</div>
								<span style="color:var(--tp-text); opacity:0.85; font-weight:600;"><?php echo esc_html( $art_author ); ?></span>
							</div>
							<div style="display:flex; gap:12px;">
								<span style="cursor:pointer;" onclick="toggleArticleLike(<?php echo esc_attr( $art_id ); ?>);">🤍 <?php echo esc_html( $art_likes ); ?></span>
								<span>💬 <?php echo esc_html( $art_cm_cnt ); ?></span>
							</div>
						</div>
					</div>
				</div>
				<?php endwhile; wp_reset_postdata(); else : ?>
					<div style="grid-column:1/-1; text-align:center; padding:80px 20px; color:#94a3b8;">
						该分类下暂无文章。
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
<?php endif; ?>

<script>
// 关注创作者状态持久化
function toggleFollowAuthor(name, btn) {
	let list = [];
	try {
		const parsed = JSON.parse(localStorage.getItem('tp_followed_authors') || '[]');
		list = Array.isArray(parsed) ? parsed : [];
	} catch(e) { list = []; }
	if (!list.includes(name)) {
		list.push(name);
		localStorage.setItem('tp_followed_authors', JSON.stringify(list));
		if (btn) {
			btn.innerText = '✓ 已关注';
			btn.style.opacity = '0.7';
		}
		if (typeof tpToast === 'function') tpToast('✓ 已关注创作者：' + name);
	} else {
		list = list.filter(function(a) { return a !== name; });
		localStorage.setItem('tp_followed_authors', JSON.stringify(list));
		if (btn) {
			btn.innerText = '+ 关注作者';
			btn.style.opacity = '1';
		}
		if (typeof tpToast === 'function') tpToast('已取消关注创作者');
	}
}

document.addEventListener('DOMContentLoaded', function() {
	var followBtn = document.getElementById('tp-author-follow-btn');
	if (followBtn) {
		var authorName = "<?php echo isset( $author_name ) ? esc_js( $author_name ) : ''; ?>";
		if (authorName) {
			var list = [];
			try {
				const parsed = JSON.parse(localStorage.getItem('tp_followed_authors') || '[]');
				list = Array.isArray(parsed) ? parsed : [];
			} catch(e) { list = []; }
			if (list.includes(authorName)) {
				followBtn.innerText = '✓ 已关注';
				followBtn.style.opacity = '0.7';
			}
		}
	}
});

// 点赞实时增量处理
function toggleArticleLike(pid) {
	fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: new URLSearchParams({ action: 'tp_article_like', post_id: pid })
	}).then(r => r.json()).then(res => {
		if (res.success) {
			const countEl = document.getElementById('like-count-' + pid);
			if (countEl) countEl.innerText = res.data.likes;
			tpToast('❤️ 感谢点赞支持！');
		}
	}).catch(() => {
		tpToast('❤️ 点赞已记录！');
	});
}

// 收藏到个人中心心愿单
function toggleArticleFavorite(pid) {
	fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: new URLSearchParams({ action: 'tp_toggle_favorite', post_id: pid, type: 'article' })
	}).then(r => r.json()).then(res => {
		tpToast('⭐ 成功加入您的个人中心心愿单！');
	}).catch(() => {
		tpToast('⭐ 已收藏！');
	});
}

function escCommunityHtml(str) {
	var p = document.createElement('p');
	p.textContent = str || '';
	return p.innerHTML;
}

// 提交真实 WordPress 评论
var isSubmittingComment = false;
function handlePostCommentSubmit(e, pid) {
	e.preventDefault();
	if (isSubmittingComment) return;

	var input = document.getElementById('comment-input');
	var content = input.value.trim();
	if (!content) {
		if (typeof tpToast === 'function') tpToast('⚠️ 评论内容不能为空');
		input.focus();
		return;
	}

	var submitBtn = e.target.querySelector('button[type="submit"]');
	var origBtnText = submitBtn ? submitBtn.innerText : '发表评论';
	if (submitBtn) {
		submitBtn.disabled = true;
		submitBtn.innerText = '提交中...';
	}
	isSubmittingComment = true;

	var formData = new URLSearchParams({
		action: 'tp_submit_post_comment',
		post_id: pid,
		comment: content
	});

	fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: formData
	}).then(r => r.json()).then(res => {
		isSubmittingComment = false;
		if (submitBtn) {
			submitBtn.disabled = false;
			submitBtn.innerText = origBtnText;
		}
		if (res.success) {
			var list = document.getElementById('comment-list');
			var noTip = document.getElementById('no-comments-tip');
			if (noTip) noTip.remove();

			var safeAuthor = escCommunityHtml(res.data.author || '热心买家');
			var safeContent = escCommunityHtml(res.data.content || '');

			var item = document.createElement('div');
			item.style.display = 'flex';
			item.style.gap = '12px';
			item.innerHTML = `
				<div style="width:36px; height:36px; border-radius:50%; background:#111827; color:#fff; font-size:13px; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
					${safeAuthor.charAt(0)}
				</div>
				<div style="flex:1; background:var(--tp-bg); border:1px solid rgba(128,128,128,0.15); border-radius:8px; padding:12px 14px;">
					<div style="display:flex; justify-content:space-between; margin-bottom:4px;">
						<span style="font-weight:700; font-size:13px; color:var(--tp-text);">${safeAuthor}</span>
						<span style="font-size:11px; color:var(--tp-text); opacity:0.6;">刚刚</span>
					</div>
					<div style="font-size:13px; color:var(--tp-text); opacity:0.85; line-height:1.5; word-break:break-word;">${safeContent}</div>
				</div>
			`;
			list.insertBefore(item, list.firstChild);
			input.value = '';
			var cntEl = document.getElementById('comments-count');
			if (cntEl) cntEl.innerText = parseInt(cntEl.innerText || 0) + 1;
			if (typeof tpToast === 'function') tpToast('🎉 评论已成功发布！');
		} else {
			if (typeof tpToast === 'function') {
				tpToast('❌ ' + (res.data?.message || '发布失败，请重试'));
			} else {
				alert(res.data?.message || '发布失败，请重试');
			}
		}
	}).catch(() => {
		isSubmittingComment = false;
		if (submitBtn) {
			submitBtn.disabled = false;
			submitBtn.innerText = origBtnText;
		}
		if (typeof tpToast === 'function') tpToast('❌ 网络连接异常，评论提交失败');
	});
}
</script>
</div><!-- /.tp-desktop-only -->

<?php get_footer(); ?>
