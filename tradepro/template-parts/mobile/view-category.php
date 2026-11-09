<style id="tp-m-category-styles">
#tp-m-category-view {
    background: var(--tp-bg);
    color: var(--tp-text);
}
.m-cat-nav-item {
    padding: 14px 10px;
    cursor: pointer;
    color: var(--tp-text);
    opacity: 0.7;
    background: transparent;
    border-left: 3px solid transparent;
    font-weight: 500;
    transition: all 0.2s ease;
    text-decoration: none;
    display: block;
}
.m-cat-nav-item.active {
    background: var(--tp-bg-soft) !important;
    color: var(--tp-primary) !important;
    border-left: 3px solid var(--tp-primary) !important;
    font-weight: 700 !important;
    opacity: 1;
}
</style>
<?php
/**
 * TradePro 移动端全部分类视图 (Dark Luxury Mobile Category View)
 * 动态加载 pcategory 分类与真实商品
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$terms = get_terms( array(
    'taxonomy'   => 'pcategory',
    'hide_empty' => false,
) );

$active_term_id = isset( $_GET['cat_id'] ) ? absint( $_GET['cat_id'] ) : ( ! empty( $terms ) && ! is_wp_error( $terms ) ? $terms[0]->term_id : 0 );
$active_term = $active_term_id ? get_term( $active_term_id, 'pcategory' ) : null;
$currency = tp_opt( 'tp_currency', '$' );
?>
<div class="tp-m-container" id="tp-m-category-view" style="display:flex; flex-direction:column; height:100vh; overflow:hidden;">
    <?php get_template_part( 'template-parts/mobile/mobile', 'header' ); ?>

    <!-- 筛选排序栏 -->
    <div id="m-cat-sort-bar" style="background:var(--tp-bg-soft); border-bottom:1px solid rgba(128,128,128,0.2); display:flex; justify-content:space-around; align-items:center; height:40px; font-size:12px; color:var(--tp-text); flex-shrink:0;">
        <span class="m-sort-tab active" style="color:var(--tp-primary); font-weight:700; cursor:pointer;" onclick="sortMobileProducts('default', this);">综合排序</span>
        <span class="m-sort-tab" style="cursor:pointer;" onclick="sortMobileProducts('sales', this);">销量优先 ▾</span>
        <span class="m-sort-tab" style="cursor:pointer;" onclick="sortMobileProducts('price', this);">价格 ↕</span>
        <span class="m-sort-tab" style="cursor:pointer;" onclick="sortMobileProducts('shipping', this);">顺丰包邮 ⚡</span>
    </div>

    <!-- 双栏联动布局 -->
    <div style="flex:1; display:flex; overflow:hidden;">
        <!-- 左侧一级大类导航 -->
        <div style="width:96px; background: var(--tp-bg); overflow-y:auto; flex-shrink:0; font-size:12px; color:#888888; border-right:1px solid rgba(128,128,128,0.2);" id="m-cat-left-list">
            <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
                <?php foreach ( $terms as $cat ) : 
                    $is_active = ( $cat->term_id === $active_term_id );
                    $cat_url = add_query_arg( array( 'tp_m_tab' => 'category', 'cat_id' => $cat->term_id ), home_url( '/' ) );
                ?>
                    <a href="<?php echo esc_url( $cat_url ); ?>" class="m-cat-nav-item <?php echo $is_active ? 'active' : ''; ?>">
                        <?php echo esc_html( $cat->name ); ?>
                    </a>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="m-cat-nav-item active">精选好物</div>
            <?php endif; ?>
        </div>

        <!-- 右侧分类商品网格区 -->
        <div style="flex:1; background:var(--tp-bg); overflow-y:auto; padding:12px; -webkit-overflow-scrolling:touch;" id="m-cat-right-content">
            <!-- 分类顶部大促通栏横幅 (Ad Banner) -->
            <div style="width:100%; border-radius:8px; overflow:hidden; margin-bottom:14px; position:relative; background:#1e293b; box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                <div style="position:relative; width:100%; height:80px; overflow:hidden;">
                    <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=800&q=80" style="width:100%; height:100%; object-fit:cover; opacity:0.85;" alt="Category Promo">
                    <div style="position:absolute; inset:0; background:linear-gradient(90deg, rgba(15,23,42,0.85) 0%, rgba(15,23,42,0.3) 100%); display:flex; align-items:center; justify-content:space-between; padding:0 14px; color:#fff;">
                        <div>
                            <div style="display:flex; align-items:center; gap:6px;">
                                <span style="background:#2563eb; color:#fff; font-size:9px; font-weight:800; padding:1px 5px; border-radius:2px;">大促季</span>
                                <span style="font-size:13px; font-weight:700; color:#fff;" id="m-cat-banner-title"><?php echo $active_term ? esc_html( $active_term->name ) : '工坊甄选专区'; ?></span>
                            </div>
                            <div style="font-size:10px; color:#cbd5e1; margin-top:2px;">满 99 顺丰包邮 · 领券满 100 减 20</div>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/account/?tab=coupons' ) ); ?>" style="background:#2563eb; color:#fff; font-size:10px; font-weight:700; padding:4px 10px; border-radius:12px; text-decoration:none; flex-shrink:0;">领券</a>
                    </div>
                </div>
            </div>

            <!-- 分类商品列表 -->
            <div style="font-size:13px; font-weight:700; color:var(--tp-text); margin-bottom:10px;">热销商品推荐</div>
            <div id="m-cat-product-list" style="display:flex; flex-direction:column; gap:12px; padding-bottom: calc(60px + env(safe-area-inset-bottom));">
                <?php
                $p_args = array(
                    'post_type'      => 'products',
                    'posts_per_page' => 12,
                    'post_status'    => 'publish',
                );
                if ( $active_term_id ) {
                    $p_args['tax_query'] = array(
                        array(
                            'taxonomy' => 'pcategory',
                            'field'    => 'term_id',
                            'terms'    => $active_term_id,
                        ),
                    );
                }
                $query = new WP_Query( $p_args );
                $idx = 0;
                if ( $query->have_posts() ) :
                    while ( $query->have_posts() ) : $query->the_post();
                        $idx++;
                        $pid   = get_the_ID();
                        $price = (float) get_post_meta( $pid, '_tp_price', true );
                        if ( ! $price ) $price = 199.00;
                        $sales = (int) get_post_meta( $pid, '_tp_sales', true );
                        if ( ! $sales ) {
                            $sales = 60 + ( ( $pid * 13 ) % 380 );
                        }
                        $thumb = get_the_post_thumbnail_url( $pid, 'thumbnail' ) ?: get_the_post_thumbnail_url( $pid, 'medium' );
                        if ( ! $thumb ) $thumb = tp_opt( 'tp_logo' );
                        $display_price = $currency . number_format( $price, 2 );
                        $is_free_shipping = ( $price >= 99 || get_post_meta( $pid, '_tp_free_shipping', true ) === '1' ) ? '1' : '0';
                ?>
                    <div class="m-cat-item" data-idx="<?php echo esc_attr( $idx ); ?>" data-price="<?php echo esc_attr( $price ); ?>" data-sales="<?php echo esc_attr( $sales ); ?>" data-free-shipping="<?php echo esc_attr( $is_free_shipping ); ?>" style="display:flex; gap:10px; padding-bottom:12px; border-bottom:1px solid rgba(128,128,128,0.15); cursor:pointer;" onclick="window.location.href='<?php echo esc_url( get_permalink() ); ?>';">
                        <img src="<?php echo esc_url( $thumb ); ?>" style="width:76px; height:76px; border-radius:6px; object-fit:cover; border:1px solid rgba(128,128,128,0.2);">
                        <div style="flex:1; display:flex; flex-direction:column; justify-content:space-between; min-width:0;">
                            <div style="font-size:12px; font-weight:600; color:var(--tp-text); line-height:1.3; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                <?php the_title(); ?>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:flex-end;">
                                <div>
                                    <span style="font-size:10px; color:#888;">工匠甄选 · 现货<?php if ( $is_free_shipping === '1' ) echo ' · 包邮'; ?></span>
                                    <div style="color:var(--tp-primary); font-size:15px; font-weight:700;"><?php echo esc_html( $display_price ); ?></div>
                                </div>
                                <button type="button" class="tp-m-add-cart-btn" onclick="event.stopPropagation(); openMSkuDrawer('cart', '<?php echo esc_js( get_the_title() ); ?>', '<?php echo esc_js( $display_price ); ?>', '<?php echo esc_url( $thumb ); ?>', <?php echo $pid; ?>);">+</button>
                            </div>
                        </div>
                    </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<div style="text-align:center; padding:30px; color:#888; font-size:12px;">该分类下暂无商品</div>';
                endif;
                ?>
            </div>
        </div>
    </div>
</div>

<script>
let tpMCatPriceAsc = false;
function sortMobileProducts(type, el) {
    const list = document.getElementById('m-cat-product-list');
    if (!list) return;
    const items = Array.from(list.querySelectorAll('.m-cat-item'));
    if (!items.length) return;

    const tabs = document.querySelectorAll('#m-cat-sort-bar .m-sort-tab');
    tabs.forEach(function(t) {
        t.style.color = 'var(--tp-text)';
        t.style.fontWeight = 'normal';
    });
    if (el) {
        el.style.color = 'var(--tp-primary)';
        el.style.fontWeight = '700';
    }

    if (type === 'default') {
        items.forEach(function(item) { item.style.display = 'flex'; });
        items.sort((a, b) => parseInt(a.dataset.idx) - parseInt(b.dataset.idx));
        tpMToast('已恢复综合推荐排序');
    } else if (type === 'sales') {
        items.forEach(function(item) { item.style.display = 'flex'; });
        items.sort((a, b) => parseInt(b.dataset.sales) - parseInt(a.dataset.sales));
        tpMToast('已按销量从高到低排序');
    } else if (type === 'price') {
        items.forEach(function(item) { item.style.display = 'flex'; });
        tpMCatPriceAsc = !tpMCatPriceAsc;
        if (tpMCatPriceAsc) {
            items.sort((a, b) => parseFloat(a.dataset.price) - parseFloat(b.dataset.price));
            if (el) el.textContent = '价格 ↑';
            tpMToast('已切换至价格从低到高');
        } else {
            items.sort((a, b) => parseFloat(b.dataset.price) - parseFloat(a.dataset.price));
            if (el) el.textContent = '价格 ↓';
            tpMToast('已切换至价格从高到低');
        }
    } else if (type === 'shipping') {
        let matchCount = 0;
        items.forEach(function(item) {
            if (item.dataset.freeShipping === '1') {
                item.style.display = 'flex';
                matchCount++;
            } else {
                item.style.display = 'none';
            }
        });
        if (matchCount > 0) {
            tpMToast('已筛选顺丰包邮好物（共 ' + matchCount + ' 件）');
        } else {
            tpMToast('当前分类暂无顺丰包邮商品');
        }
        return;
    }

    items.forEach(function(item) {
        list.appendChild(item);
    });
}
</script>
