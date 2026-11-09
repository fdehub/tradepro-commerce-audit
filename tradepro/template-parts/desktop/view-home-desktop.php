<?php
/**
 * TradePro 桌面端 (PC Web) 专属首页视图
 * 包含：Top Banner + 左右栅格轮播 + 3列特惠 + 4列专区 + Shop By Category + Most Loved + What's New + #LOVESPICY + 底部继续购买
 * 所有横幅、图片与点击跳转链接均已接入【主题设置 -> 首页大图与专区分类】后台可视化配置
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$tp_slides = tp_slides_data();
$tp_hot    = get_posts( array( 'post_type' => 'products', 'posts_per_page' => 10, 'meta_key' => '_tp_hot', 'meta_value' => '1' ) );
if ( empty( $tp_hot ) ) {
	$tp_hot = get_posts( array( 'post_type' => 'products', 'posts_per_page' => 10 ) );
}
$tp_new = get_posts( array( 'post_type' => 'products', 'posts_per_page' => 10, 'orderby' => 'date', 'order' => 'DESC' ) );
$tp_trending = get_posts( array( 'post_type' => 'products', 'posts_per_page' => 10, 'orderby' => 'rand' ) );

// 1. 顶部通栏横幅
$home_top_banner_img  = tp_opt( 'tp_home_top_banner_img', 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1920&q=80' );
$home_top_banner_url  = tp_fix_banner_url( tp_opt( 'tp_home_top_banner_url', tp_get_shop_url() ) );

// 2. 首屏 Hero 3 块主推大图
$home_hero_img        = tp_opt( 'tp_home_hero_img', 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1400&q=80' );
$home_hero_url        = tp_fix_banner_url( tp_opt( 'tp_home_hero_url', tp_category_url( 'minimalist-furniture' ) ) );
$home_hero_r1_img     = tp_opt( 'tp_home_hero_r1_img', 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=700&q=80' );
$home_hero_r1_url     = tp_fix_banner_url( tp_opt( 'tp_home_hero_r1_url', tp_category_url( 'lighting-decor' ) ) );
$home_hero_r2_img     = tp_opt( 'tp_home_hero_r2_img', 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=700&q=80' );
$home_hero_r2_url     = tp_fix_banner_url( tp_opt( 'tp_home_hero_r2_url', tp_category_url( 'ceramics-tableware' ) ) );

// 3. 首页 3 列精选大图
$home_3col_1_img      = tp_opt( 'tp_home_3col_1_img', 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=800&q=80' );
$home_3col_1_url      = tp_fix_banner_url( tp_opt( 'tp_home_3col_1_url', tp_category_url( 'home-textiles' ) ) );
$home_3col_2_img      = tp_opt( 'tp_home_3col_2_img', 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=800&q=80' );
$home_3col_2_url      = tp_fix_banner_url( tp_opt( 'tp_home_3col_2_url', tp_category_url( 'minimalist-furniture' ) ) );
$home_3col_3_img      = tp_opt( 'tp_home_3col_3_img', 'https://images.unsplash.com/photo-1618221469555-7f3ad97540d6?auto=format&fit=crop&w=800&q=80' );
$home_3col_3_url      = tp_fix_banner_url( tp_opt( 'tp_home_3col_3_url', tp_category_url( 'aroma-candles' ) ) );

// 4. 首页 4 列促销大图
$home_4col_1_img      = tp_opt( 'tp_home_4col_1_img', 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=800&q=80' );
$home_4col_1_url      = tp_fix_banner_url( tp_opt( 'tp_home_4col_1_url', tp_category_url( 'ceramics-tableware' ) ) );
$home_4col_2_img      = tp_opt( 'tp_home_4col_2_img', 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80' );
$home_4col_2_url      = tp_fix_banner_url( tp_opt( 'tp_home_4col_2_url', tp_category_url( 'minimalist-furniture' ) ) );
$home_4col_3_img      = tp_opt( 'tp_home_4col_3_img', 'https://images.unsplash.com/photo-1615873968403-89e068629265?auto=format&fit=crop&w=800&q=80' );
$home_4col_3_url      = tp_fix_banner_url( tp_opt( 'tp_home_4col_3_url', tp_category_url( 'home-textiles' ) ) );
$home_4col_4_img      = tp_opt( 'tp_home_4col_4_img', 'https://images.unsplash.com/photo-1616046229478-9901c5536a45?auto=format&fit=crop&w=800&q=80' );
$home_4col_4_url      = tp_fix_banner_url( tp_opt( 'tp_home_4col_4_url', tp_category_url( 'lighting-decor' ) ) );

// 🔀 首页模块排序与开关动态引擎
$default_modules_order = array(
    'top_banner', 'hero_grid', 'flash_sales', 'brand_recommends', '3col_grid', 'hot_products',
    '4col_grid', 'shop_cats', 'trending_products', 'new_products', 'social_gallery'
);
$raw_order = tp_opt( 'tp_home_modules_order', '' );
$home_modules_order = array();
if ( ! empty( $raw_order ) ) {
    $decoded = json_decode( $raw_order, true );
    if ( is_array( $decoded ) && ! empty( $decoded ) ) {
        $home_modules_order = $decoded;
    }
}
if ( empty( $home_modules_order ) ) {
    $home_modules_order = $default_modules_order;
}
foreach ( $default_modules_order as $def_key ) {
    if ( ! in_array( $def_key, $home_modules_order, true ) ) {
        $home_modules_order[] = $def_key;
    }
}
?>

<style>
.tp-home-hero-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 15px; align-items: stretch; width: 100%; }
.tp-home-hero-left { position: relative; overflow: hidden; border-radius: 4px; width: 100%; aspect-ratio: 1.85 / 1; min-height: 420px; background: var(--tp-bg-soft); }
.tp-home-hero-left a { display: block; width: 100%; height: 100%; }
.tp-home-hero-left img { width: 100%; height: 100%; object-fit: cover; display: block; border-radius: 4px; transition: transform 0.35s ease; }
.tp-home-hero-left:hover img { transform: scale(1.02); }
.tp-home-hero-right { display: flex; flex-direction: column; gap: 15px; height: 100%; width: 100%; }
.tp-home-hero-right a { flex: 1 1 0; min-height: 0; width: 100%; display: block; overflow: hidden; border-radius: 4px; position: relative; background: var(--tp-bg-soft); }
.tp-home-hero-right a img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.35s ease; border-radius: 4px; }
.tp-home-hero-right a:hover img { transform: scale(1.03); }

.tp-home-3col { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
.tp-home-3col a { display: block; overflow: hidden; border-radius: 4px; aspect-ratio: 16 / 10; position: relative; background: var(--tp-bg-soft); }
.tp-home-3col a img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.35s ease; border-radius: 4px; }
.tp-home-3col a:hover img { transform: scale(1.04); }

.tp-home-4col { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
.tp-home-4col a { display: block; overflow: hidden; border-radius: 4px; aspect-ratio: 4 / 3; position: relative; background: var(--tp-bg-soft); }
.tp-home-4col a img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.35s ease; border-radius: 4px; }
.tp-home-4col a:hover img { transform: scale(1.04); }

@media (max-width: 1024px) {
    .tp-home-4col { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 768px) { 
    .tp-home-hero-grid { grid-template-columns: 1fr; }
    .tp-home-hero-left { aspect-ratio: 16 / 9; min-height: auto; max-height: none; }
    .tp-home-hero-right a { aspect-ratio: 16 / 9; flex: none; }
    .tp-home-3col { grid-template-columns: 1fr; } 
    .tp-home-4col { grid-template-columns: 1fr; }
}
</style>

<?php
// 遍历渲染各个已开启模块
foreach ( $home_modules_order as $module_id ) {
    switch ( $module_id ) {

        case 'top_banner':
            if ( tp_opt( 'tp_home_enable_top_banner', '1' ) === '1' ) : ?>
                <!-- 1. 顶部通栏大促横幅 -->
                <div style="background:var(--tp-bg); text-align:center; margin-bottom: 15px;">
                    <a href="<?php echo esc_url( $home_top_banner_url ); ?>">
                        <img src="<?php echo esc_url( $home_top_banner_img ); ?>" alt="Special Collection" style="width:100%; height:auto; display:block; margin:0 auto; border-radius:4px;">
                    </a>
                </div>
            <?php endif;
            break;

        case 'hero_grid':
            if ( tp_opt( 'tp_home_enable_hero', '1' ) === '1' ) : ?>
                <!-- 2. Hero 栅格主推轮播与右侧双图 -->
                <div style="max-width: 1920px; margin: 0 auto; padding: 0 15px;">
                    <div class="tp-home-hero-grid">
                        <div class="tp-home-hero-left">
                            <a href="<?php echo esc_url( $home_hero_url ); ?>" style="display:block; width:100%; height:100%;">
                                <img src="<?php echo esc_url( $home_hero_img ); ?>" alt="Hero Banner">
                            </a>
                        </div>

                        <div class="tp-home-hero-right">
                            <a href="<?php echo esc_url( $home_hero_r1_url ); ?>">
                                <img src="<?php echo esc_url( $home_hero_r1_img ); ?>" alt="Featured Item">
                            </a>
                            <a href="<?php echo esc_url( $home_hero_r2_url ); ?>">
                                <img src="<?php echo esc_url( $home_hero_r2_img ); ?>" alt="New Arrivals">
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif;
            break;

        case 'flash_sales':
            if ( tp_opt( 'tp_home_enable_flash_sales', '1' ) === '1' ) :
                $flash_query = new WP_Query( array(
                    'post_type'      => 'products',
                    'posts_per_page' => 5,
                    'post_status'    => 'publish',
                    'meta_key'       => '_tp_price',
                    'orderby'        => 'meta_value_num',
                    'order'          => 'ASC',
                ) );
                if ( $flash_query->have_posts() ) : ?>
                <!-- 限时秒杀专区 (Flash Sales) -->
                <section class="tp-section tp-flash-sales-section" style="max-width: 1920px; margin: 35px auto 15px; padding: 0 15px;">
                    <div style="background: var(--tp-bg-soft); border: 1px solid rgba(128,128,128,0.2); border-radius: 8px; padding: 22px 24px; box-shadow: 0 4px 18px rgba(0,0,0,0.03);">
                        <!-- 秒杀头部 -->
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px; flex-wrap:wrap; gap:12px;">
                            <div style="display:flex; align-items:center; gap:14px;">
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <span style="font-size:22px; color:#2563eb;">⚡</span>
                                    <h2 style="margin:0; font-size:20px; font-weight:800; color:var(--tp-text); letter-spacing:0.5px;">限时秒杀 · FLASH SALE</h2>
                                </div>
                                <div style="display:flex; align-items:center; gap:6px; background:#1e293b; color:#fff; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600;">
                                    <span style="color:#94a3b8;">10:00 场抢购中</span>
                                    <span>·</span>
                                    <span>距结束</span>
                                    <span style="background:#2563eb; color:#fff; padding:1px 5px; border-radius:3px; font-family:monospace; font-weight:700;" id="tp-pc-flash-h">01</span>:
                                    <span style="background:#2563eb; color:#fff; padding:1px 5px; border-radius:3px; font-family:monospace; font-weight:700;" id="tp-pc-flash-m">28</span>:
                                    <span style="background:#2563eb; color:#fff; padding:1px 5px; border-radius:3px; font-family:monospace; font-weight:700;" id="tp-pc-flash-s">45</span>
                                </div>
                            </div>
                            <div style="font-size:13px; color:#64748b;">
                                甄选大牌好物限时直降，每日 5 场限量开抢
                            </div>
                        </div>

                        <!-- 秒杀时间段导航条 -->
                        <div style="display:flex; gap:10px; margin-bottom:20px; border-bottom:1px solid rgba(128,128,128,0.2); padding-bottom:12px; overflow-x:auto;">
                            <?php 
                            $raw_slots = function_exists( 'tp_get_flash_time_slots' ) ? tp_get_flash_time_slots() : array();
                            $active_slots = array();
                            if ( ! empty( $raw_slots ) ) {
                                foreach ( $raw_slots as $r_sl ) {
                                    if ( ! empty( $r_sl['is_enabled'] ) ) {
                                        $active_slots[] = array(
                                            'time'   => $r_sl['name'] ?? ( substr( $r_sl['start_time'] ?? '', 0, 5 ) ),
                                            'status' => '抢购中',
                                            'active' => false,
                                        );
                                    }
                                }
                            }
                            if ( empty( $active_slots ) ) {
                                $active_slots = array(
                                    array( 'time' => '08:00', 'status' => '已结束', 'active' => false ),
                                    array( 'time' => '10:00', 'status' => '抢购中', 'active' => true ),
                                    array( 'time' => '14:00', 'status' => '即将开始', 'active' => false ),
                                    array( 'time' => '18:00', 'status' => '即将开始', 'active' => false ),
                                    array( 'time' => '22:00', 'status' => '明日开抢', 'active' => false ),
                                );
                            } else {
                                $mid_idx = count( $active_slots ) > 1 ? 1 : 0;
                                for ( $i = 0; $i < count( $active_slots ); $i++ ) {
                                    if ( $i < $mid_idx ) {
                                        $active_slots[$i]['status'] = '已结束';
                                    } elseif ( $i === $mid_idx ) {
                                        $active_slots[$i]['status'] = '抢购中';
                                        $active_slots[$i]['active'] = true;
                                    } else {
                                        $active_slots[$i]['status'] = '即将开始';
                                    }
                                }
                            }
                            foreach ( $active_slots as $dsl ) : ?>
                                <div style="padding:8px 18px; border-radius:6px; cursor:pointer; text-align:center; transition:all 0.2s; <?php echo $dsl['active'] ? 'background:#2563eb; color:#ffffff; font-weight:700;' : 'background:rgba(128,128,128,0.08); color:var(--tp-text);'; ?>">
                                    <div style="font-size:16px; font-weight:800;"><?php echo esc_html( $dsl['time'] ); ?></div>
                                    <div style="font-size:11px; opacity:0.9; margin-top:2px;"><?php echo esc_html( $dsl['status'] ); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- 秒杀商品网格 (5列) -->
                        <div style="display:grid; grid-template-columns:repeat(5, 1fr); gap:16px;">
                            <?php 
                            $fake_progress = array( 82, 65, 91, 45, 78 );
                            $idx = 0;
                            while ( $flash_query->have_posts() ) : $flash_query->the_post();
                                $f_id    = get_the_ID();
                                $f_price = (float) get_post_meta( $f_id, '_tp_price', true );
                                $f_reg   = (float) get_post_meta( $f_id, '_tp_regular', true );
                                if ( ! $f_price ) $f_price = 199.00;
                                if ( ! $f_reg || $f_reg <= $f_price ) $f_reg = round( $f_price * 1.35, 2 );
                                $f_thumb = get_the_post_thumbnail_url( $f_id, 'medium' ) ?: tp_opt( 'tp_home_hero_img', '' );
                                $prog    = $fake_progress[ $idx % 5 ];
                                $cur_sym = tp_opt( 'tp_currency', '$' );
                            ?>
                                <div class="tp-flash-card" style="background:var(--tp-bg); border:1px solid rgba(128,128,128,0.18); border-radius:6px; overflow:hidden; display:flex; flex-direction:column; justify-content:space-between; transition:transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                    <a href="<?php the_permalink(); ?>" style="display:block; position:relative; aspect-ratio:1/1; overflow:hidden; background:var(--tp-bg-soft);">
                                        <img src="<?php echo esc_url( $f_thumb ); ?>" style="width:100%; height:100%; object-fit:cover;" alt="<?php the_title_attribute(); ?>">
                                        <span style="position:absolute; top:8px; left:8px; background:#2563eb; color:#fff; font-size:11px; font-weight:800; padding:2px 8px; border-radius:3px;">⚡ 秒杀直降</span>
                                    </a>
                                    <div style="padding:14px; display:flex; flex-direction:column; flex:1; justify-content:space-between;">
                                        <div>
                                            <a href="<?php the_permalink(); ?>" style="text-decoration:none; color:var(--tp-text); font-size:13px; font-weight:600; line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                                <?php the_title(); ?>
                                            </a>
                                            <!-- 抢购进度条 -->
                                            <div style="margin:10px 0 6px;">
                                                <div style="display:flex; justify-content:space-between; font-size:11px; color:#64748b; margin-bottom:3px;">
                                                    <span>限量抢购</span>
                                                    <span>已抢 <?php echo $prog; ?>%</span>
                                                </div>
                                                <div style="height:6px; background:#e2e8f0; border-radius:3px; overflow:hidden;">
                                                    <div style="width:<?php echo $prog; ?>%; height:100%; background:linear-gradient(90deg, #2563eb, #3b82f6); border-radius:3px;"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div style="display:flex; align-items:baseline; justify-content:space-between; margin-top:12px;">
                                            <div>
                                                <span style="font-size:18px; font-weight:800; color:#2563eb;"><?php echo esc_html( $cur_sym . number_format( $f_price, 2 ) ); ?></span>
                                                <span style="font-size:11px; color:#94a3b8; text-decoration:line-through; margin-left:4px;"><?php echo esc_html( $cur_sym . number_format( $f_reg, 2 ) ); ?></span>
                                            </div>
                                            <a href="<?php the_permalink(); ?>" style="background:#2563eb; color:#ffffff; font-size:12px; font-weight:700; padding:5px 12px; border-radius:4px; text-decoration:none;">马上抢</a>
                                        </div>
                                    </div>
                                </div>
                            <?php 
                                $idx++;
                            endwhile; wp_reset_postdata(); ?>
                        </div>
                    </div>
                </section>
                <script>
                (function(){
                    if (window.tpPcFlashTimer) clearInterval(window.tpPcFlashTimer);
                    let s = 45, m = 28, h = 1;
                    window.tpPcFlashTimer = setInterval(function(){
                        s--;
                        if (s < 0) { s = 59; m--; }
                        if (m < 0) { m = 59; h--; }
                        if (h < 0) { h = 2; m = 0; s = 0; }
                        var eh = document.getElementById('tp-pc-flash-h');
                        var em = document.getElementById('tp-pc-flash-m');
                        var es = document.getElementById('tp-pc-flash-s');
                        if (eh) eh.innerText = String(h).padStart(2, '0');
                        if (em) em.innerText = String(m).padStart(2, '0');
                        if (es) es.innerText = String(s).padStart(2, '0');
                    }, 1000);
                })();
                </script>
            <?php endif; // have_posts
            endif; // tp_home_enable_flash_sales
            break;

        case 'brand_recommends':
            if ( tp_opt( 'tp_home_enable_brand_recommends', '1' ) === '1' ) :
                $home_rec_data = function_exists( 'tp_get_home_recommends_data' ) ? tp_get_home_recommends_data() : array();
                $brand_items = $home_rec_data['brands'] ?? array();
            $brand_images = array(
                'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=800&q=80'
            );
            $brand_sym = tp_opt( 'tp_currency', '$' );
            $brand_prices = array( $brand_sym . '39', $brand_sym . '99', $brand_sym . '159', $brand_sym . '299' );
            if ( ! empty( $brand_items ) ) : ?>
                <!-- 品牌制造商直供专区 (Brand Direct) -->
                <section class="tp-section" style="max-width: 1920px; margin: 30px auto 15px; padding: 0 15px;">
                    <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom: 18px;">
                        <div>
                            <div style="font-size:12px; font-weight:700; color:#2563eb; letter-spacing:1px; text-transform:uppercase; margin-bottom:4px;">Factory Direct · Quality Guaranteed</div>
                            <h2 style="margin:0; font-size:22px; font-weight:800; color:var(--tp-text);">品牌制造商直供</h2>
                        </div>
                        <a href="<?php echo esc_url( tp_get_shop_url() ); ?>" style="color:#2563eb; font-size:13px; font-weight:600; text-decoration:none;">更多直供好物 &rsaquo;</a>
                    </div>
                    <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:16px;">
                        <?php 
                        $b_idx = 0;
                        foreach ( $brand_items as $b_item ) : 
                            if ( empty( $b_item['is_recommend'] ) ) continue;
                            $bg_img = $brand_images[ $b_idx % count($brand_images) ];
                            $from_price = $brand_prices[ $b_idx % count($brand_prices) ];
                        ?>
                            <a href="<?php echo esc_url( tp_get_shop_url() ); ?>" style="display:block; position:relative; aspect-ratio:16/10; border-radius:6px; overflow:hidden; text-decoration:none; background:#1e293b; box-shadow:0 2px 10px rgba(0,0,0,0.04);" onmouseover="this.querySelector('img').style.transform='scale(1.04)';" onmouseout="this.querySelector('img').style.transform='scale(1)';">
                                <img src="<?php echo esc_url( $bg_img ); ?>" style="width:100%; height:100%; object-fit:cover; opacity:0.85; transition:transform 0.35s ease;" alt="<?php echo esc_attr( $b_item['name'] ); ?>">
                                <div style="position:absolute; inset:0; background:linear-gradient(180deg, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.7) 100%); display:flex; flex-direction:column; justify-content:space-between; padding:18px; box-sizing:border-box;">
                                    <span style="align-self:flex-start; background:rgba(255,255,255,0.9); color:#1e293b; font-size:10px; font-weight:800; padding:2px 8px; border-radius:3px; letter-spacing:0.5px;">甄选制造商</span>
                                    <div>
                                        <div style="font-size:16px; font-weight:700; color:#ffffff; text-shadow:0 1px 3px rgba(0,0,0,0.8);"><?php echo esc_html( $b_item['name'] ); ?></div>
                                        <div style="font-size:12px; color:#cbd5e1; margin-top:3px;"><?php echo esc_html( $from_price ); ?> 起 · 工厂直采去溢价</div>
                                    </div>
                                </div>
                            </a>
                        <?php 
                            $b_idx++;
                            if ($b_idx >= 4) break;
                        endforeach; ?>
                    </div>
                </section>
            <?php endif; // brand_items
            endif; // tp_home_enable_brand_recommends
            break;

        case '3col_grid':
            if ( tp_opt( 'tp_home_enable_3col', '1' ) === '1' ) : ?>
                <!-- 3. 首页 3 列精选专区 -->
                <div style="max-width: 1920px; margin: 15px auto 0; padding: 0 15px;">
                    <div class="tp-home-3col">
                        <a href="<?php echo esc_url( $home_3col_1_url ); ?>">
                            <img src="<?php echo esc_url( $home_3col_1_img ); ?>" alt="Featured Lifestyle">
                        </a>
                        <a href="<?php echo esc_url( $home_3col_2_url ); ?>">
                            <img src="<?php echo esc_url( $home_3col_2_img ); ?>" alt="Interior Design">
                        </a>
                        <a href="<?php echo esc_url( $home_3col_3_url ); ?>">
                            <img src="<?php echo esc_url( $home_3col_3_img ); ?>" alt="Home Decor">
                        </a>
                    </div>
                </div>
            <?php endif;
            break;

        case 'hot_products':
            if ( tp_opt( 'tp_home_enable_hot', '1' ) === '1' && ! empty( $tp_hot ) ) : ?>
                <!-- 猜你喜欢商品轮播 -->
                <section class="tp-section">
                    <div style="max-width: 1920px; margin: 0 auto; padding: 0 10px;">
                        <div class="tp-section-head">
                            <h2><?php _e( '猜你喜欢', 'tradepro' ); ?></h2>
                        </div>
                        <div class="tp-carousel" data-carousel>
                            <div class="tp-carousel-track" data-carousel-track>
                                <?php foreach ( $tp_hot as $p ) {
                                    setup_postdata( $p );
                                    tp_product_card( $p->ID );
                                } wp_reset_postdata(); ?>
                            </div>
                            <button class="tp-carousel-arrow prev" data-carousel-prev aria-label="Prev">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                            </button>
                            <button class="tp-carousel-arrow next" data-carousel-next aria-label="Next">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </button>
                        </div>
                    </div>
                </section>
            <?php endif;
            break;

        case '4col_grid':
            if ( tp_opt( 'tp_home_enable_4col', '1' ) === '1' ) : ?>
                <!-- 4. 首页 4 列大促优惠专区 -->
                <div style="max-width: 1920px; margin: 15px auto 0; padding: 0 15px;">
                    <div class="tp-home-4col">
                        <a href="<?php echo esc_url( $home_4col_1_url ); ?>">
                            <img src="<?php echo esc_url( $home_4col_1_img ); ?>" alt="Lifestyle Design">
                        </a>
                        <a href="<?php echo esc_url( $home_4col_2_url ); ?>">
                            <img src="<?php echo esc_url( $home_4col_2_img ); ?>" alt="Minimal Furniture">
                        </a>
                        <a href="<?php echo esc_url( $home_4col_3_url ); ?>">
                            <img src="<?php echo esc_url( $home_4col_3_img ); ?>" alt="Modern Ceramic">
                        </a>
                        <a href="<?php echo esc_url( $home_4col_4_url ); ?>">
                            <img src="<?php echo esc_url( $home_4col_4_img ); ?>" alt="Warm Lighting">
                        </a>
                    </div>
                </div>
            <?php endif;
            break;

        case 'shop_cats':
            if ( tp_opt( 'tp_home_enable_shop_cats', '1' ) === '1' ) : ?>
                <!-- 5. 首页【按分类选购】7 大图文专区 (Masonry) -->
                <section class="tp-shop-category-section">
                    <div class="tp-shop-category-container">
                        <h2 class="tp-shop-category-heading">按分类选购 (SHOP BY CATEGORY)</h2>
                        <div class="tp-shop-category-grid">
                            <a href="<?php echo esc_url( tp_fix_banner_url( tp_opt('tp_home_cat_1_url', tp_category_url('aroma-candles')) ) ); ?>" class="tp-shop-category-item">
                                <img src="<?php echo esc_url( tp_opt('tp_home_cat_1_img', 'https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=800&q=80') ); ?>" alt="<?php echo esc_attr( tp_opt('tp_home_cat_1_title', '居家香薰 & 蜡烛') ); ?>" loading="lazy">
                                <h3 class="title"><?php echo esc_html( tp_opt('tp_home_cat_1_title', '居家香薰 & 蜡烛') ); ?></h3>
                            </a>
                            <a href="<?php echo esc_url( tp_fix_banner_url( tp_opt('tp_home_cat_2_url', tp_category_url('ceramics-tableware')) ) ); ?>" class="tp-shop-category-item">
                                <img src="<?php echo esc_url( tp_opt('tp_home_cat_2_img', 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1000&q=80') ); ?>" alt="<?php echo esc_attr( tp_opt('tp_home_cat_2_title', '手工陶艺 & 餐具') ); ?>" loading="lazy">
                                <h3 class="title"><?php echo esc_html( tp_opt('tp_home_cat_2_title', '手工陶艺 & 餐具') ); ?></h3>
                            </a>
                            <a href="<?php echo esc_url( tp_fix_banner_url( tp_opt('tp_home_cat_3_url', tp_category_url('lighting-decor')) ) ); ?>" class="tp-shop-category-item">
                                <img src="<?php echo esc_url( tp_opt('tp_home_cat_3_img', 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=1000&q=80') ); ?>" alt="<?php echo esc_attr( tp_opt('tp_home_cat_3_title', '极简中古台灯') ); ?>" loading="lazy">
                                <h3 class="title"><?php echo esc_html( tp_opt('tp_home_cat_3_title', '极简中古台灯') ); ?></h3>
                            </a>
                            <a href="<?php echo esc_url( tp_fix_banner_url( tp_opt('tp_home_cat_4_url', tp_category_url('home-textiles')) ) ); ?>" class="tp-shop-category-item">
                                <img src="<?php echo esc_url( tp_opt('tp_home_cat_4_img', 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=600&q=80') ); ?>" alt="<?php echo esc_attr( tp_opt('tp_home_cat_4_title', '棉麻纯素家纺') ); ?>" loading="lazy">
                                <h3 class="title"><?php echo esc_html( tp_opt('tp_home_cat_4_title', '棉麻纯素家纺') ); ?></h3>
                            </a>
                            <a href="<?php echo esc_url( tp_fix_banner_url( tp_opt('tp_home_cat_5_url', tp_category_url('minimalist-furniture')) ) ); ?>" class="tp-shop-category-item">
                                <img src="<?php echo esc_url( tp_opt('tp_home_cat_5_img', 'https://images.unsplash.com/photo-1544457070-4cd773b4d71e?auto=format&fit=crop&w=600&q=80') ); ?>" alt="<?php echo esc_attr( tp_opt('tp_home_cat_5_title', '桌面收纳美学') ); ?>" loading="lazy">
                                <h3 class="title"><?php echo esc_html( tp_opt('tp_home_cat_5_title', '桌面收纳美学') ); ?></h3>
                            </a>
                            <a href="<?php echo esc_url( tp_fix_banner_url( tp_opt('tp_home_cat_6_url', tp_category_url('lighting-decor')) ) ); ?>" class="tp-shop-category-item">
                                <img src="<?php echo esc_url( tp_opt('tp_home_cat_6_img', 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=600&q=80') ); ?>" alt="<?php echo esc_attr( tp_opt('tp_home_cat_6_title', '手工皮具质感') ); ?>" loading="lazy">
                                <h3 class="title"><?php echo esc_html( tp_opt('tp_home_cat_6_title', '手工皮具质感') ); ?></h3>
                            </a>
                            <a href="<?php echo esc_url( tp_fix_banner_url( tp_opt('tp_home_cat_7_url', tp_category_url('ceramics-tableware')) ) ); ?>" class="tp-shop-category-item">
                                <img src="<?php echo esc_url( tp_opt('tp_home_cat_7_img', 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?auto=format&fit=crop&w=600&q=80') ); ?>" alt="<?php echo esc_attr( tp_opt('tp_home_cat_7_title', '天然绿植花器') ); ?>" loading="lazy">
                                <h3 class="title"><?php echo esc_html( tp_opt('tp_home_cat_7_title', '天然绿植花器') ); ?></h3>
                            </a>
                        </div>
                    </div>
                </section>
            <?php endif;
            break;

        case 'trending_products':
            if ( tp_opt( 'tp_home_enable_trending', '1' ) === '1' && ! empty( $tp_trending ) ) : ?>
                <!-- 当季热卖商品轮播 -->
                <section class="tp-section" style="background:var(--tp-bg-soft); padding-top:30px; padding-bottom:30px; margin-top:0;">
                    <div style="max-width: 1920px; margin: 0 auto; padding: 0 15px;">
                        <div class="tp-section-head">
                            <h2 style="color:var(--tp-text); text-transform:uppercase; font-weight:600; font-size:24px; letter-spacing:1px; margin-bottom:20px;"><?php _e( "当季热卖", 'tradepro' ); ?></h2>
                        </div>
                        <div class="tp-carousel" data-carousel>
                            <div class="tp-carousel-track" data-carousel-track>
                                <?php foreach ( $tp_trending as $p ) {
                                    setup_postdata( $p );
                                    tp_product_card( $p->ID );
                                } wp_reset_postdata(); ?>
                            </div>
                            <button class="tp-carousel-arrow prev" data-carousel-prev aria-label="Prev">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                            </button>
                            <button class="tp-carousel-arrow next" data-carousel-next aria-label="Next">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </button>
                        </div>
                    </div>
                </section>
            <?php endif;
            break;

        case 'new_products':
            if ( tp_opt( 'tp_home_enable_new', '1' ) === '1' && ! empty( $tp_new ) ) : ?>
                <!-- 什么是新的商品轮播 -->
                <section class="tp-section" style="background:var(--tp-bg-soft); padding-top:30px; padding-bottom:30px; margin-top:0;">
                    <div style="max-width: 1920px; margin: 0 auto; padding: 0 15px;">
                        <div class="tp-section-head">
                            <h2 style="color:var(--tp-text); text-transform:uppercase; font-weight:600; font-size:24px; letter-spacing:1px; margin-bottom:20px;"><?php _e( "什么是新的", 'tradepro' ); ?></h2>
                        </div>
                        <div class="tp-carousel" data-carousel>
                            <div class="tp-carousel-track" data-carousel-track>
                                <?php foreach ( $tp_new as $p ) {
                                    setup_postdata( $p );
                                    tp_product_card( $p->ID );
                                } wp_reset_postdata(); ?>
                            </div>
                            <button class="tp-carousel-arrow prev" data-carousel-prev aria-label="Prev">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                            </button>
                            <button class="tp-carousel-arrow next" data-carousel-next aria-label="Next">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </button>
                        </div>
                    </div>
                </section>
            <?php endif;
            break;

        case 'social_gallery':
            if ( tp_opt( 'tp_home_enable_social', '1' ) === '1' ) : ?>
                <!-- 社群生活买家秀专区 (#OURHOMES) -->
                <section class="tp-section" style="background:var(--tp-bg); padding-top:40px; padding-bottom:40px;">
                    <?php
                    $social_posts = get_posts( array(
                        'post_type'      => 'post',
                        'posts_per_page' => 12,
                        'post_status'    => 'publish',
                        'orderby'        => 'date',
                        'order'          => 'DESC'
                    ) );
                    $social_count = count( $social_posts );
                    $social_has_overflow = $social_count > 6;
                    ?>
                    <style>
                        .tp-lovespicy-carousel { position: relative; max-width: 1920px; margin: 0 auto; padding: 0 15px; }
                        .tp-lovespicy-track { display: flex; overflow-x: auto; scroll-behavior: smooth; scrollbar-width: none; gap: 8px; padding: 6px 0; }
                        .tp-lovespicy-track::-webkit-scrollbar { display: none; }
                        <?php if ( $social_count > 0 && $social_count <= 6 ) : ?>
                        .tp-lovespicy-item { flex: 1 1 0%; min-width: 0; }
                        <?php else : ?>
                        .tp-lovespicy-item { min-width: calc(16.666% - 6.7px); flex-shrink: 0; }
                        <?php endif; ?>
                        .tp-lovespicy-item a { display: block; overflow: hidden; position: relative; width: 100%; padding-top: 100%; border-radius: 4px; background: var(--tp-bg-soft); }
                        .tp-lovespicy-item img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.35s ease; display: block; border-radius: 4px; }
                        .tp-lovespicy-item:hover img { transform: scale(1.05); }
                        @media(max-width:1200px) { .tp-lovespicy-item { min-width: calc(25% - 6px); flex-shrink: 0; } }
                        @media(max-width:768px) { .tp-lovespicy-item { min-width: calc(33.333% - 5.3px); flex-shrink: 0; } }
                        @media(max-width:480px) { .tp-lovespicy-item { min-width: calc(50% - 4px); flex-shrink: 0; } }
                    </style>
                    <div class="tp-lovespicy-carousel">
                        <h2 style="color:var(--tp-text); text-align:center; text-transform:uppercase; font-size:32px; font-weight:700; margin-bottom:20px; letter-spacing:1px;"><?php echo esc_html( tp_opt( 'tp_home_social_title', '#OURHOMES 美学家居精选' ) ); ?></h2>
                        <div class="tp-carousel" data-carousel>
                            <div class="tp-carousel-track tp-lovespicy-track" data-carousel-track>
                                <?php
                                foreach ( $social_posts as $sp ) :
                                    $sp_thumb = get_the_post_thumbnail_url( $sp->ID, 'medium' ) ?: ( tp_opt( 'tp_home_hero_img' ) ?: 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=600&q=80' );
                                    $sp_link  = add_query_arg( 'post', $sp->ID, home_url( '/?tp_page=community' ) );
                                ?>
                                    <div class="tp-lovespicy-item">
                                        <a href="<?php echo esc_url( $sp_link ); ?>" title="<?php echo esc_attr( $sp->post_title ); ?>">
                                            <img src="<?php echo esc_url( $sp_thumb ); ?>" alt="<?php echo esc_attr( $sp->post_title ); ?>" loading="lazy">
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if ( $social_has_overflow ) : ?>
                            <button class="tp-carousel-arrow prev" data-carousel-prev aria-label="Prev">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                            </button>
                            <button class="tp-carousel-arrow next" data-carousel-next aria-label="Next">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>
            <?php endif;
            break;
    }
}
?>

<section class="tp-section" style="background:var(--tp-bg); padding:0 0 40px 0;">
    <style>
        .tp-benefits-grid { display:grid; grid-template-columns:repeat(3, 1fr); gap:15px; max-width:1200px; margin:0 auto; padding:0 15px; }
        .tp-benefit-card { background:var(--tp-bg-soft); padding:40px 20px; text-align:center; border-radius:4px; display:flex; flex-direction:column; align-items:center; }
        .tp-benefit-card h3 { color:var(--tp-text); font-size:22px; font-weight:700; margin:20px 0 5px; text-transform:uppercase; letter-spacing:0.5px; }
        .tp-benefit-card p { color:var(--tp-text); opacity:0.7; font-size:15px; margin:0; }
        @media(max-width:768px) { .tp-benefits-grid { grid-template-columns:1fr; } }
    </style>
    <div class="tp-benefits-grid">
        <div class="tp-benefit-card" onclick="window.location.href='<?php echo esc_url( home_url( '/?pcategory=minimalist-furniture' ) ); ?>';" style="cursor:pointer; transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'" title="查看极简实木与人体工学家具系列">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#777" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="10" width="20" height="6" rx="2"></rect>
                <path d="M22 10v6" stroke="var(--tp-primary)" stroke-width="4"></path>
                <line x1="6" y1="10" x2="6" y2="13"></line>
                <line x1="10" y1="10" x2="10" y2="12"></line>
                <line x1="14" y1="10" x2="14" y2="13"></line>
                <line x1="18" y1="10" x2="18" y2="12"></line>
                <path d="M10 6a4 4 0 0 0-8 0v4h8V6z"></path>
            </svg>
            <h3>完美契合</h3>
            <p>我们的在线尺码指南</p>
        </div>
        <div class="tp-benefit-card" onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=aftersales' ) ); ?>';" style="cursor:pointer; transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'" title="查看 7 天无理由退换政策">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#777" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" stroke="var(--tp-primary)" stroke-width="2"></path>
                <path d="M3 3v5h5" stroke="var(--tp-primary)" stroke-width="2"></path>
                <rect x="9" y="10" width="6" height="6"></rect>
            </svg>
            <h3>轻松退货</h3>
            <p>卓越的客户服务 (7天无理由)</p>
        </div>
        <div class="tp-benefit-card" onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=orders' ) ); ?>';" style="cursor:pointer; transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'" title="查看物流配送与订单追踪">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#777" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="3" width="14" height="14" rx="1"></rect>
                <path d="M16 8h4l3 3v6h-7"></path>
                <circle cx="6.5" cy="17.5" r="2.5"></circle>
                <circle cx="16.5" cy="17.5" r="2.5"></circle>
                <path d="M7 9a1.5 1.5 0 0 1 3 0c0 2-3 3.5-3 3.5s-3-1.5-3-3.5a1.5 1.5 0 0 1 3 0z" fill="var(--tp-primary)" stroke="var(--tp-primary)"></path>
            </svg>
            <h3>免费送货</h3>
            <p>快速发货和配送！</p>
        </div>
    </div>
</section>
<section class="tp-section" style="background:var(--tp-bg); padding:0 0 60px 0;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px; text-align: center; color: var(--tp-text); opacity: 0.7; font-size: 14px; line-height: 1.6;">
        <h2 style="color: var(--tp-primary); font-size: 20px; text-transform: uppercase; margin: 0 0 5px; font-weight: bold;">现代轻奢生活美学</h2>
        <h3 style="color: var(--tp-primary); font-size: 24px; margin: 0 0 15px; font-weight: bold;">灵感空间与高定生活精选馆</h3>
        <p style="margin: 0;">欢迎探索 TradePro 生活美学空间。我们致力于为您甄选全球高品质轻奢家居物件、手工陶艺餐具、天然植物精油香氛与艺术软装织物。让每一件充满设计温度的器物，融入日常生活的优雅时刻。</p>
        
        <div id="tp-seo-wrapper" style="display: grid; grid-template-rows: 0fr; transition: grid-template-rows 0.4s ease-out;">
            <div style="overflow: hidden;">
                <div style="padding-top: 20px;">
                    <p style="margin: 0 0 15px;">家不仅是栖身之所，更是个人审美与生活态度的凝结。我们精选法国诺曼底天然亚麻、景德镇老手艺人拉胚陶艺，以及严选格拉斯芳疗级植物精油，以纯粹质朴的材质构筑现代空间的静谧诗意。</p>
                    <h3 style="color: var(--tp-primary); font-size: 24px; text-transform: uppercase; margin: 30px 0 15px; font-weight: bold;">严选天然材质 · 匠心工艺</h3>
                    <p style="margin: 0 0 15px;">从意大利卡拉拉大理石到北美FAS级黑胡桃木，我们坚持选用天然可循环材料。每一件作品都经过严格的质量检验与设计把控，为您带来经久耐看的现代生活艺术。</p>
                    <p style="margin: 0;">无论是为温馨居所添置一件点睛之物，还是挑选一份传递心意的轻奢伴手礼，TradePro 都是您值得信赖的生活美学之选。</p>
                </div>
            </div>
        </div>
        
        <button id="tp-seo-toggle" style="background:none; border:none; color:var(--tp-primary); font-weight:bold; font-size:14px; cursor:pointer; margin-top:20px; padding:0;">阅读更多 +</button>
    </div>
</section>

<section class="tp-section" style="background:var(--tp-bg-soft); padding: 40px 0; margin-top: 20px;">
    <div style="max-width: 1920px; margin: 0 auto; padding: 0 15px;">
        <h2 style="color: var(--tp-text); font-weight: bold; font-size: 24px; text-align: center; margin-bottom: 30px; text-transform: uppercase;">继续选购这些产品</h2>
        
        <style>
        .home-continue-carousel::-webkit-scrollbar { display: none; }
        .hc-nav-btn {
            position: absolute;
            top: 38%;
            transform: translateY(-50%);
            z-index: 25;
            background: #ffffff;
            color: #111827;
            border: 1px solid rgba(0, 0, 0, 0.12);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.28), 0 2px 6px rgba(0, 0, 0, 0.12);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease;
        }
        .hc-nav-btn:hover {
            transform: translateY(-50%) scale(1.1);
            background: #ffffff;
            color: var(--tp-primary);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
        }
        .hc-nav-btn:active {
            transform: translateY(-50%) scale(0.95);
        }
        .hc-prev { left: 8px; }
        .hc-next { right: 8px; }
        </style>
        
        <div class="home-continue-wrapper" style="position: relative;">
            <button class="hc-nav-btn hc-prev" aria-label="上一页" title="向左滚动">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
            <button class="hc-nav-btn hc-next" aria-label="下一页" title="向右滚动">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>

            <div class="home-continue-carousel" style="display: flex; gap: 15px; overflow-x: auto; padding-bottom: 20px; scroll-snap-type: x mandatory; scrollbar-width: none; -ms-overflow-style: none;">
                <?php
                $continue_query = new WP_Query([
                    'post_type' => 'products',
                    'posts_per_page' => 12,
                    'orderby' => 'rand'
                ]);
                if ($continue_query->have_posts()) {
                    while ($continue_query->have_posts()) {
                        $continue_query->the_post();
                        echo '<div style="flex: 0 0 12.5%; min-width: 150px; scroll-snap-align: start;">';
                        tp_product_card( get_the_ID() );
                        echo '</div>';
                    }
                    wp_reset_postdata();
                }
                ?>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const carousels = document.querySelectorAll('.home-continue-carousel');
            carousels.forEach(c => {
                const wrapper = c.parentElement;
                const prev = wrapper.querySelector('.hc-prev');
                const next = wrapper.querySelector('.hc-next');
                
                if (prev) {
                    prev.addEventListener('click', () => {
                        const dist = Math.max(360, c.clientWidth * 0.7);
                        c.scrollBy({ left: -dist, behavior: 'smooth' });
                    });
                }
                if (next) {
                    next.addEventListener('click', () => {
                        const dist = Math.max(360, c.clientWidth * 0.7);
                        c.scrollBy({ left: dist, behavior: 'smooth' });
                    });
                }
            });
        });
        </script>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var toggleBtn = document.getElementById('tp-seo-toggle');
    var wrapper = document.getElementById('tp-seo-wrapper');
    if(toggleBtn && wrapper) {
        toggleBtn.addEventListener('click', function() {
            if (!wrapper.classList.contains('expanded')) {
                wrapper.classList.add('expanded');
                wrapper.style.gridTemplateRows = '1fr';
                this.textContent = '收起 —';
                this.style.color = 'var(--tp-primary)';
            } else {
                wrapper.classList.remove('expanded');
                wrapper.style.gridTemplateRows = '0fr';
                this.textContent = '阅读更多 +';
                this.style.color = 'var(--tp-primary)';
            }
        });
    }
});
</script>

<?php get_footer(); ?>
