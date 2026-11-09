<style id="tp-m-home-styles">
#tp-m-home-view {
    background: var(--tp-bg) !important;
    color: var(--tp-text) !important;
}
.tp-m-promo-card {
    background: var(--tp-bg-soft) !important;
    border: 1px solid rgba(128,128,128,0.2) !important;
    color: var(--tp-text) !important;
}
.tp-m-grid-icon {
    background: var(--tp-bg-soft) !important;
    border: 1px solid rgba(128,128,128,0.25) !important;
}
.tp-m-product-card {
    background: var(--tp-bg-soft) !important;
    border: 1px solid rgba(128,128,128,0.2) !important;
}
.tp-m-product-title {
    color: var(--tp-text) !important;
}
</style>
<?php
/**
 * TradePro 移动端首页视图 (Dark Luxury Mobile Home View)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$flash_sale_product = get_posts( array(
    'post_type'      => 'products',
    'posts_per_page' => 1,
    'meta_key'       => '_tp_price',
    'orderby'        => 'meta_value_num',
    'order'          => 'ASC',
) );
$flash_p_id    = ! empty( $flash_sale_product ) ? $flash_sale_product[0]->ID : 0;
$flash_p_title = $flash_p_id ? get_the_title( $flash_p_id ) : '工坊甄选爆款';
$flash_p_price = $flash_p_id ? ( tp_opt('tp_currency', '$') . ' ' . get_post_meta( $flash_p_id, '_tp_price', true ) ) : '$ 99.00';
$flash_p_thumb = $flash_p_id ? ( get_the_post_thumbnail_url( $flash_p_id, 'medium' ) ?: tp_opt( 'tp_home_hero_img', '' ) ) : tp_opt( 'tp_home_hero_img', '' );
?>
<div class="tp-m-container" id="tp-m-home-view">
    <?php get_template_part( 'template-parts/mobile/mobile', 'header' ); ?>

    <!-- 1. 移动端轮播图 (Hero Swiper) -->
    <div style="padding: 10px 14px 0;">
        <a href="<?php echo esc_url( tp_fix_banner_url( tp_opt( 'tp_home_hero_url', tp_category_url( 'minimalist-furniture' ) ) ) ); ?>" style="display:block; text-decoration:none;">
            <div style="position:relative; width:100%; height:180px; border-radius:10px; overflow:hidden; border:1px solid #262626; background: var(--tp-bg);">
                <img src="<?php echo esc_url( tp_opt( 'tp_home_hero_img', 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1400&q=80' ) ); ?>" style="width:100%; height:100%; object-fit:cover; opacity:0.9;">
                <div style="position:absolute; bottom:14px; left:16px; color:#fff;">
                    <span style="background:var(--tp-primary); font-size:11px; font-weight:800; padding:2px 8px; border-radius:3px; text-transform:uppercase;">BLACK FRIDAY SALE</span>
                    <div style="font-size:16px; font-weight:800; margin-top:5px; text-shadow:0 2px 4px rgba(0,0,0,0.8);">SUMMER SALE · 满 $150 享额外 8 折</div>
                </div>
            </div>
        </a>
    </div>

    <!-- 2. 移动端金刚区导航 (10大频道) -->
    <div class="tp-m-grid-nav">
        <a href="<?php echo esc_url( home_url( '/?tp_m_tab=category' ) ); ?>" class="tp-m-grid-item">
            <div class="tp-m-grid-icon" style="color:var(--tp-primary); border:1px solid rgba(128,128,128,0.25); background:var(--tp-bg-soft);">🔥</div>
            <span class="tp-m-grid-label">爆款热卖</span>
        </a>
        <a href="<?php echo esc_url( home_url( '/account/?tab=coupons' ) ); ?>" class="tp-m-grid-item">
            <div class="tp-m-grid-icon" style="color:#ffcc00; border:1px solid rgba(128,128,128,0.25); background:var(--tp-bg-soft);">🎁</div>
            <span class="tp-m-grid-label">新人立减</span>
        </a>
        <a href="<?php echo esc_url( home_url( '/?tp_m_tab=category' ) ); ?>" class="tp-m-grid-item">
            <div class="tp-m-grid-icon" style="color:#00ffff; border:1px solid rgba(128,128,128,0.25); background:var(--tp-bg-soft);">⚡</div>
            <span class="tp-m-grid-label">限时秒杀</span>
        </a>
        <a href="<?php echo esc_url( home_url( '/?tp_page=community' ) ); ?>" class="tp-m-grid-item">
            <div class="tp-m-grid-icon" style="color:#ff69b4; border:1px solid rgba(128,128,128,0.25); background:var(--tp-bg-soft);">✨</div>
            <span class="tp-m-grid-label">种草好物</span>
        </a>
        <a href="<?php echo esc_url( home_url( '/account/?tab=coupons' ) ); ?>" class="tp-m-grid-item">
            <div class="tp-m-grid-icon" style="color:#a855f7; border:1px solid rgba(128,128,128,0.25); background:var(--tp-bg-soft);">🎟️</div>
            <span class="tp-m-grid-label">领券中心</span>
        </a>
        <a href="<?php echo esc_url( home_url( '/?tp_page=account' ) ); ?>" class="tp-m-grid-item">
            <div class="tp-m-grid-icon" style="color:#eab308; border:1px solid rgba(128,128,128,0.25); background:var(--tp-bg-soft);">👑</div>
            <span class="tp-m-grid-label">会员中心</span>
        </a>
        <a href="<?php echo esc_url( home_url( '/?tp_m_tab=category' ) ); ?>" class="tp-m-grid-item">
            <div class="tp-m-grid-icon" style="color:#22c55e; border:1px solid rgba(128,128,128,0.25); background:var(--tp-bg-soft);">🏆</div>
            <span class="tp-m-grid-label">热销榜单</span>
        </a>
        <a href="<?php echo esc_url( home_url( '/account/?tab=favorites' ) ); ?>" class="tp-m-grid-item">
            <div class="tp-m-grid-icon" style="color:#f43f5e; border:1px solid rgba(128,128,128,0.25); background:var(--tp-bg-soft);">💖</div>
            <span class="tp-m-grid-label">心愿单</span>
        </a>
        <a href="<?php echo esc_url( home_url( '/account/?tab=aftersales' ) ); ?>" class="tp-m-grid-item">
            <div class="tp-m-grid-icon" style="color:#f97316; border:1px solid rgba(128,128,128,0.25); background:var(--tp-bg-soft);">🛡️</div>
            <span class="tp-m-grid-label">售后保障</span>
        </a>
        <a href="javascript:void(0);" onclick="toggleLiveChat();" class="tp-m-grid-item">
            <div class="tp-m-grid-icon" style="color:#06b6d4; border:1px solid rgba(128,128,128,0.25); background:var(--tp-bg-soft);">🎧</div>
            <span class="tp-m-grid-label">专属客服</span>
        </a>
    </div>

    <?php
    if ( tp_opt( 'tp_home_enable_flash_sales', '1' ) === '1' ) : ?>
    <!-- 3. 【限时秒杀 · Flash Sales】专属专区 (Web App & iPad 自适应) -->
    <?php
        $m_flash_query = new WP_Query( array(
            'post_type'      => 'products',
            'posts_per_page' => 5,
            'post_status'    => 'publish',
            'meta_key'       => '_tp_price',
            'orderby'        => 'meta_value_num',
            'order'          => 'ASC',
        ) );
        if ( $m_flash_query->have_posts() ) : ?>
        <div style="margin: 14px 14px 16px; background: var(--tp-bg-soft); border-radius: 10px; border: 1px solid rgba(128,128,128,0.2); padding: 12px 14px; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
            <!-- 秒杀顶栏 -->
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 10px;">
                <div style="display:flex; align-items:center; gap:8px;">
                    <span style="font-size:16px; color:#2563eb;">⚡</span>
                    <span style="font-size:14px; font-weight:800; color:var(--tp-text);">限时秒杀</span>
                    <div style="background:#1e293b; color:#fff; font-size:10px; font-weight:700; padding:2px 7px; border-radius:12px; display:flex; align-items:center; gap:3px;">
                        <span style="color:#94a3b8;">10:00场</span>
                        <span id="tp-m-flash-timer" style="font-family:monospace; color:#60a5fa;">01:28:45</span>
                    </div>
                </div>
                <a href="<?php echo esc_url( home_url( '/?tp_m_tab=category' ) ); ?>" style="font-size:11px; color:#888888; text-decoration:none;">好物直降 &rsaquo;</a>
            </div>

            <!-- 横向滚动秒杀商品流 (iPad 上自适应为网格) -->
            <div class="tp-m-flash-track" style="display:flex; gap:10px; overflow-x:auto; padding-bottom:6px; -webkit-overflow-scrolling:touch; scrollbar-width:none;">
                <?php 
                $m_prog_list = array( 85, 68, 92, 49, 76 );
                $m_f_idx = 0;
                while ( $m_flash_query->have_posts() ) : $m_flash_query->the_post();
                    $mf_id    = get_the_ID();
                    $mf_price = (float) get_post_meta( $mf_id, '_tp_price', true );
                    $mf_reg   = (float) get_post_meta( $mf_id, '_tp_regular', true );
                    if ( ! $mf_price ) $mf_price = 199.00;
                    if ( ! $mf_reg || $mf_reg <= $mf_price ) $mf_reg = round( $mf_price * 1.35, 2 );
                    $mf_thumb = get_the_post_thumbnail_url( $mf_id, 'medium' ) ?: tp_opt( 'tp_home_hero_img', '' );
                    $mf_sym   = tp_opt( 'tp_currency', '$' );
                    $mf_title = get_the_title();
                    $mf_prog  = $m_prog_list[ $m_f_idx % 5 ];
                ?>
                    <div class="tp-m-flash-card" style="flex:0 0 135px; width:135px; background:var(--tp-bg); border:1px solid rgba(128,128,128,0.18); border-radius:8px; overflow:hidden; display:flex; flex-direction:column; justify-content:space-between; cursor:pointer;" onclick="openMSkuDrawer('buy', '<?php echo esc_js( $mf_title ); ?>', '<?php echo esc_js( $mf_sym . number_format($mf_price,2) ); ?>', '<?php echo esc_url( $mf_thumb ); ?>', <?php echo esc_attr( $mf_id ); ?>);">
                        <div style="position:relative; width:100%; aspect-ratio:1/1; background:var(--tp-bg-soft); overflow:hidden;">
                            <img src="<?php echo esc_url( $mf_thumb ); ?>" style="width:100%; height:100%; object-fit:cover;" alt="<?php the_title_attribute(); ?>">
                            <span style="position:absolute; top:4px; left:4px; background:#2563eb; color:#ffffff; font-size:9px; font-weight:800; padding:1px 5px; border-radius:2px;">秒杀</span>
                        </div>
                        <div style="padding:8px; display:flex; flex-direction:column; justify-content:space-between; flex:1;">
                            <div style="font-size:11px; font-weight:600; color:var(--tp-text); line-height:1.3; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; margin-bottom:4px;">
                                <?php echo esc_html( $mf_title ); ?>
                            </div>
                            <!-- 抢购进度 -->
                            <div style="margin-bottom:6px;">
                                <div style="height:4px; background:#e2e8f0; border-radius:2px; overflow:hidden;">
                                    <div style="width:<?php echo $mf_prog; ?>%; height:100%; background:#2563eb; border-radius:2px;"></div>
                                </div>
                            </div>
                            <div style="display:flex; align-items:baseline; justify-content:space-between;">
                                <div>
                                    <span style="font-size:13px; font-weight:800; color:#2563eb;"><?php echo esc_html( $mf_sym . number_format($mf_price, 2) ); ?></span>
                                    <div style="font-size:9px; color:#94a3b8; text-decoration:line-through;"><?php echo esc_html( $mf_sym . number_format($mf_reg, 2) ); ?></div>
                                </div>
                                <button type="button" style="background:#2563eb; color:#ffffff; border:none; border-radius:12px; font-size:10px; font-weight:700; padding:3px 8px; cursor:pointer;">抢</button>
                            </div>
                        </div>
                    </div>
                <?php 
                    $m_f_idx++;
                endwhile; wp_reset_postdata(); ?>
            </div>
        </div>
        <script>
        (function(){
            if (window.tpMobileFlashTimer) clearInterval(window.tpMobileFlashTimer);
            let sec = 45, min = 28, hr = 1;
            window.tpMobileFlashTimer = setInterval(function(){
                sec--;
                if (sec < 0) { sec = 59; min--; }
                if (min < 0) { min = 59; hr--; }
                if (hr < 0) { hr = 2; min = 0; sec = 0; }
                const el = document.getElementById('tp-m-flash-timer');
                if (el) el.innerText = String(hr).padStart(2,'0') + ':' + String(min).padStart(2,'0') + ':' + String(sec).padStart(2,'0');
            }, 1000);
        })();
        </script>
    <?php endif; // have_posts
    endif; // tp_home_enable_flash_sales ?>

    <?php 
    if ( tp_opt( 'tp_home_enable_brand_recommends', '1' ) === '1' ) : ?>
    <!-- 4. 【品牌制造商直供】专区 (2x2 / iPad 4列) -->
    <?php
        $m_home_rec = function_exists( 'tp_get_home_recommends_data' ) ? tp_get_home_recommends_data() : array();
        $m_brand_items = $m_home_rec['brands'] ?? array();
        $m_brand_imgs = array(
            'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=600&q=80'
        );
        $m_brand_sym = tp_opt( 'tp_currency', '$' );
        $m_brand_prices = array( $m_brand_sym . '39', $m_brand_sym . '99', $m_brand_sym . '159', $m_brand_sym . '299' );
        if ( ! empty( $m_brand_items ) ) : ?>
            <div style="margin: 0 14px 16px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 10px;">
                    <div style="font-size:14px; font-weight:800; color:var(--tp-text); display:flex; align-items:center; gap:6px;">
                        <span style="color:#2563eb;">🏛️</span> 品牌制造商直供
                    </div>
                    <span style="font-size:11px; color:#888888;">一线品质 · 工厂价</span>
                </div>
                <div class="tp-m-brand-grid" style="display:grid; grid-template-columns:repeat(2, 1fr); gap:8px;">
                    <?php 
                    $mb_i = 0;
                    foreach ( $m_brand_items as $mb_item ) :
                        if ( empty( $mb_item['is_recommend'] ) ) continue;
                        $b_img = $m_brand_imgs[ $mb_i % count($m_brand_imgs) ];
                        $b_pri = $m_brand_prices[ $mb_i % count($m_brand_prices) ];
                    ?>
                        <a href="<?php echo esc_url( home_url( '/?tp_m_tab=category' ) ); ?>" style="display:block; position:relative; aspect-ratio:16/9; border-radius:6px; overflow:hidden; text-decoration:none; background:#1e293b;">
                            <img src="<?php echo esc_url( $b_img ); ?>" style="width:100%; height:100%; object-fit:cover; opacity:0.85;" alt="<?php echo esc_attr( $mb_item['name'] ); ?>">
                            <div style="position:absolute; inset:0; background:linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.7) 100%); padding:8px 10px; display:flex; flex-direction:column; justify-content:space-between; box-sizing:border-box;">
                                <span style="font-size:9px; background:rgba(255,255,255,0.9); color:#1e293b; font-weight:800; padding:1px 5px; border-radius:2px; align-self:flex-start;">直供商</span>
                                <div>
                                    <div style="font-size:11px; font-weight:700; color:#ffffff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?php echo esc_html( $mb_item['name'] ); ?></div>
                                    <div style="font-size:10px; color:#cbd5e1;"><?php echo esc_html( $b_pri ); ?> 起</div>
                                </div>
                            </div>
                        </a>
                    <?php 
                        $mb_i++;
                        if ($mb_i >= 4) break;
                    endforeach; ?>
                </div>
            </div>
        <?php endif; // empty brand items
    endif; // tp_home_enable_brand_recommends ?>

    <!-- 5. 新人专享礼遇通栏卡片 -->
    <div style="margin: 0 14px 16px;">
        <div onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=coupons' ) ); ?>';" style="background:linear-gradient(90deg, #1e293b, #0f172a); border:1px solid #334155; border-radius:8px; padding:10px 14px; display:flex; justify-content:space-between; align-items:center; cursor:pointer; color:#fff;">
            <div style="display:flex; align-items:center; gap:8px;">
                <span style="font-size:20px;">🧧</span>
                <div>
                    <div style="font-size:12.5px; font-weight:700; color:#fff;">新客首单立减 ¥50 · 顺丰免运费包邮</div>
                    <div style="font-size:10.5px; color:#94a3b8;">注册即送全场通用礼券，下单即时抵扣</div>
                </div>
            </div>
            <span style="background:#2563eb; color:#fff; font-size:11px; font-weight:700; padding:3px 10px; border-radius:12px;">去领券</span>
        </div>
    </div>

    <!-- 4. 推荐商品瀑布流 (动态真实商品数据) -->
    <div style="padding:0 14px 10px; display:flex; justify-content:space-between; align-items:center;">
        <div style="font-size:15px; font-weight:700; color:var(--tp-text); display:flex; align-items:center; gap:6px;">
            <span style="width:3px; height:15px; background:var(--tp-primary); display:inline-block;"></span>
            🔥 猜你喜欢 · 爆款精选
        </div>
        <a href="<?php echo esc_url( home_url( '/?tp_m_tab=category' ) ); ?>" style="font-size:12px; color:#888888; text-decoration:none;">查看更多 &rsaquo;</a>
    </div>

    <div class="tp-m-product-grid">
        <?php
        $m_query = new WP_Query( array(
            'post_type'      => 'products',
            'posts_per_page' => 12,
            'post_status'    => 'publish',
        ) );
        $rank = 1;
        if ( $m_query->have_posts() ) :
            while ( $m_query->have_posts() ) : $m_query->the_post();
                $p_id      = get_the_ID();
                $price_raw = get_post_meta( $p_id, '_tp_price', true );
                $reg_raw   = get_post_meta( $p_id, '_tp_regular', true );
                $symbol    = tp_opt( 'tp_currency', '$' );
                $cur_price = $price_raw ? $symbol . $price_raw : '$29.95';
                $org_price = $reg_raw ? $symbol . $reg_raw : '$39.95';
                $thumb     = get_the_post_thumbnail_url( $p_id, 'medium_large' );
                if ( empty( $thumb ) ) {
                    $thumb = tp_opt( 'tp_home_hero_img', '' ) ?: tp_opt( 'tp_logo', '' );
                }
                $link = get_permalink( $p_id );
        ?>
        <div class="tp-m-product-card" onclick="window.location.href='<?php echo esc_url( $link ); ?>';">
            <div class="tp-m-product-img-wrap">
                <img src="<?php echo esc_url( $thumb ); ?>" class="tp-m-product-img" alt="<?php the_title_attribute(); ?>">
                <?php if ( $rank <= 3 ) : ?>
                    <span style="position:absolute; top:6px; left:6px; background:var(--tp-primary); color:var(--tp-primary-text); font-size:10px; font-weight:800; padding:2px 6px; border-radius:3px;">TOP <?php echo $rank; ?></span>
                <?php else : ?>
                    <span style="position:absolute; top:6px; left:6px; background:var(--tp-secondary); color:var(--tp-primary-text); font-size:9px; font-weight:700; padding:1px 5px; border-radius:2px;">顺丰包邮</span>
                <?php endif; ?>
            </div>
            <div class="tp-m-product-body">
                <div class="tp-m-product-title"><?php the_title(); ?></div>
                <div class="tp-m-product-price-row">
                    <div>
                        <span class="tp-m-price-current"><?php echo esc_html( $cur_price ); ?></span>
                        <span class="tp-m-price-origin"><?php echo esc_html( $org_price ); ?></span>
                    </div>
                    <button type="button" class="tp-m-add-cart-btn" onclick="event.stopPropagation(); openMSkuDrawer('cart', '<?php echo esc_js( get_the_title() ); ?>', '<?php echo esc_js( $cur_price ); ?>', '<?php echo esc_url( $thumb ); ?>', <?php echo get_the_ID(); ?>);">+</button>
                </div>
            </div>
        </div>
        <?php
                $rank++;
            endwhile;
            wp_reset_postdata();
        else :
            echo '<div style="grid-column: 1 / -1; text-align:center; padding:40px; color:#888;">暂无商品数据</div>';
        endif;
        ?>
    </div>
</div>
