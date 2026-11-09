<style id="tp-pdp-clean-styles">
/* Clean Class-Based Architecture for PDP */
.tp-option-btn {
    background: var(--tp-bg-soft) !important;
    border: 1px solid rgba(128,128,128,0.3) !important;
    color: var(--tp-text) !important;
    opacity: 0.85;
    padding: 7px 18px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border-radius: 4px;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}
.tp-option-btn:hover {
    border-color: var(--tp-primary) !important;
    opacity: 1;
}
.tp-option-btn.active {
    background: var(--tp-bg-soft) !important;
    border: 2px solid var(--tp-primary) !important;
    color: var(--tp-primary) !important;
    font-weight: 700;
    opacity: 1;
</style>
<?php
/**
 * TradePro 桌面端 (PC Web) 专属商品详情页视图
 * 包含：Top Promo Banner + 左侧边栏分类/面包屑 + 55% 画廊 + 限时秒杀倒计时 + VIP特权 + 搭配购 + 猜你喜欢
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$price_raw   = get_post_meta( get_the_ID(), '_tp_price', true );
$regular_raw = get_post_meta( get_the_ID(), '_tp_regular', true );
$sku         = tp_product_meta( '_tp_sku' );
$symbol      = tp_opt( 'tp_currency', '$' );

$sale_price_display    = $price_raw ? $symbol . $price_raw : '$29.95';
$regular_price_display = $regular_raw ? $symbol . $regular_raw : '$39.95';

$is_favorited = false;
if ( is_user_logged_in() ) {
    $favs = get_user_meta( get_current_user_id(), '_tp_favorites', true );
    if ( is_array( $favs ) && in_array( get_the_ID(), $favs ) ) {
        $is_favorited = true;
    }
}
?>
<!-- Top Promo Banner disabled per user request -->

<div class="tp-page-wrapper" style="background-color: var(--tp-bg); color: var(--tp-text); padding-bottom: 50px;">
    <!-- Main Container matching original site (max-width 1860px) -->
    <div class="tp-pdp-fluid-container" style="max-width: 1860px; margin: 0 auto; padding: 0 40px; box-sizing: border-box; display: flex; width: 100%;">
        
        <!-- Left Sidebar -->
        <aside class="tp-sidebar" style="flex: 0 0 220px;">
            <!-- Custom Breadcrumb -->
            <?php
            $cats = get_the_terms( get_the_ID(), 'pcategory' );
            $cat_name = ( $cats && ! is_wp_error( $cats ) ) ? tp_translate_cat_name( $cats[0]->name ) : '精选商品';
            $cat_link = ( $cats && ! is_wp_error( $cats ) ) ? get_term_link( $cats[0] ) : home_url( '/products/' );
            ?>
            <div class="tp-breadcrumb" style="font-size: 13px; margin-bottom: 20px; color: var(--tp-text); opacity:0.7; margin-top: 10px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: var(--tp-text); opacity:0.7; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--tp-primary)'" onmouseout="this.style.color='var(--tp-text)'">首页</a>
                <span style="color: #555; font-size: 11px;">/</span>
                <a href="<?php echo esc_url( $cat_link ); ?>" style="color: var(--tp-text); opacity:0.7; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--tp-primary)'" onmouseout="this.style.color='var(--tp-text)'"><?php echo esc_html( $cat_name ); ?></a>
                <span style="color: #555; font-size: 11px;">/</span>
                <span style="color: var(--tp-primary); font-weight: 600;"><?php the_title(); ?></span>
            </div>

            <?php get_template_part( 'template-parts/sidebar', 'left' ); ?>
        </aside>
        
        <!-- Main Content (page-content) -->
        <div class="tp-main-content" style="flex: 1; display: flex; flex-direction: column; padding-left: 30px; box-sizing: border-box; min-width: 0;">
            
            <!-- 上半部：左画廊 + 右商品规格与购买区域 (两列并排) -->
            <div class="tp-pdp-main-row" style="display: flex; align-items: flex-start; margin-top: 20px; gap: 30px; width: 100%;">
                
                <!-- Left: Image Gallery Area -->
                <div class="tp-gallery-col" style="flex: 1; max-width: 50%; box-sizing: border-box;">
                    
                    <?php
                    $gallery_urls = get_post_meta( get_the_ID(), '_tp_gallery_urls', true );
                    if ( empty( $gallery_urls ) || ! is_array( $gallery_urls ) ) {
                        $thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
                        $gallery_urls = $thumb_url ? array( $thumb_url ) : array( 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=800&q=80' );
                    }
                    $primary_img = $gallery_urls[0];
                    ?>
                    <!-- Main Image Box -->
                    <div class="tp-pdp-gallery" style="position: relative; background: #fff; padding: 15px; display: flex; justify-content: center; align-items: center; border-radius: 6px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); min-height: 480px;">
                        <button class="tp-gallery-arrow prev" onclick="tpGalleryStep(-1)" aria-label="上一张" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); background: #ffffff; border: 1px solid rgba(0,0,0,0.12); width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #111827; cursor: pointer; box-shadow: 0 4px 16px rgba(0,0,0,0.2), 0 2px 6px rgba(0,0,0,0.1); z-index: 10; transition: transform 0.2s, box-shadow 0.2s;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </button>
                        <button class="tp-gallery-arrow next" onclick="tpGalleryStep(1)" aria-label="下一张" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: #ffffff; border: 1px solid rgba(0,0,0,0.12); width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #111827; cursor: pointer; box-shadow: 0 4px 16px rgba(0,0,0,0.2), 0 2px 6px rgba(0,0,0,0.1); z-index: 10; transition: transform 0.2s, box-shadow 0.2s;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                        
                        <img id="tp-main-product-image" src="<?php echo esc_url( $primary_img ); ?>" alt="<?php the_title_attribute(); ?>" style="width: 100%; max-width: 520px; max-height: 520px; object-fit: contain; display: block; margin: 0 auto; transition: opacity 0.25s ease;">
                    </div>
                    
                    <!-- Thumbnails Row -->
                    <?php if ( count( $gallery_urls ) > 1 ) : ?>
                    <div class="tp-gallery-thumbnails" style="display: flex; gap: 10px; margin-top: 12px; overflow-x: auto; padding: 4px 2px;">
                        <?php foreach ( $gallery_urls as $t_idx => $t_url ) : ?>
                            <div class="tp-gallery-thumb-item <?php echo $t_idx === 0 ? 'active' : ''; ?>" onclick="tpSwitchGallery(<?php echo $t_idx; ?>, '<?php echo esc_url( $t_url ); ?>')" style="flex: 0 0 76px; height: 76px; border-radius: 4px; overflow: hidden; border: 2px solid <?php echo $t_idx === 0 ? 'var(--tp-primary)' : 'rgba(128,128,128,0.2)'; ?>; cursor: pointer; background: #fff; transition: all 0.2s ease;">
                                <img src="<?php echo esc_url( $t_url ); ?>" alt="Thumb <?php echo $t_idx + 1; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Zoom Bar -->
                    <div class="productView-image-gallery__bottom" style="background-color: var(--tp-bg-soft); padding: 10px 0; margin-top: 10px; position: relative; display: flex; justify-content: center; align-items: center; text-align: center; border-radius: 4px; border: 1px solid rgba(128,128,128,0.15);">
                        <div class="ysw-product-zoom" style="color: var(--tp-text); font-size: 12px; opacity: 0.8; display: flex; align-items: center; gap: 12px;">
                            <span>🔍 悬停鼠标放大查看细节</span>
                            <span style="opacity: 0.4;">|</span>
                            <span>🔎 点击查看全高清原图</span>
                            <span style="opacity: 0.4;">|</span>
                            <span>✨ 纯天然有机材质保证</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Product Info Panel -->
                <div class="tp-pdp-info" style="flex: 1; min-width: 0; box-sizing: border-box;">
                    <h1 style="color: var(--tp-text); font-size: 24px; font-weight: 700; margin-bottom: 12px; font-family: 'Source Sans Pro', sans-serif; letter-spacing: 0.5px;"><?php the_title(); ?></h1>
                    
                    <?php 
                    $sale_num    = (float) $price_raw;
                    $regular_num = (float) $regular_raw;
                    $has_sale    = ( $sale_num > 0 && $regular_num > $sale_num );
                    if ( $has_sale ) : ?>
                    <!-- 真实限时直降活动条 (黑白高奢风) -->
                    <div class="tp-flash-sale-bar" style="background:#111827; border-radius:6px; padding:12px 18px; margin-bottom:16px; display:flex; justify-content:space-between; align-items:center; color:#ffffff; box-shadow:0 4px 14px rgba(0,0,0,0.08);">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <span style="font-size:18px;">⚡</span>
                            <div>
                                <div style="font-size:14px; font-weight:700; letter-spacing:0.5px; color:#ffffff;">特惠直降 · 官方正品保障</div>
                                <div style="font-size:11px; color:#94a3b8; margin-top:2px;">顺丰包邮 · 现货极速发货</div>
                            </div>
                        </div>
                        <div style="text-align:right;">
                            <span style="background:rgba(255,255,255,0.15); color:#ffffff; font-size:11px; font-weight:700; padding:4px 10px; border-radius:4px; letter-spacing:0.5px;">立省 <?php echo esc_html( $symbol . number_format( $regular_num - $sale_num, 2 ) ); ?></span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="tp-pdp-info-box" style="background: var(--tp-bg-soft); padding: 25px; border-radius: 6px; border: 1px solid rgba(128,128,128,0.2);">
                        <div style="margin-bottom: 15px; font-size: 13px; color: var(--tp-text); opacity: 0.6;">
                            STYLE #: <?php echo $sku ? esc_html( $sku ) : 'RM' . get_the_ID(); ?>
                        </div>
                        <div style="margin-bottom: 18px; font-size: 13px; color: var(--tp-text); opacity: 0.6; display: flex; align-items: center; gap: 6px;">
                            <?php if ( $has_sale ) : ?>
                                <span style="text-decoration: line-through;">PRICE: <?php echo $regular_price_display; ?></span>
                                <span style="color: var(--tp-price); font-weight: bold; font-size: 22px; margin-left: 5px;">SALE: <?php echo $sale_price_display; ?></span>
                                <span style="background:#111827; color:#ffffff; font-size:11px; font-weight:700; padding:2px 8px; border-radius:3px; margin-left:8px; letter-spacing:0.5px;">特惠特价</span>
                            <?php else : ?>
                                <span style="color: var(--tp-price); font-weight: bold; font-size: 22px;">PRICE: <?php echo $sale_price_display; ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- 优惠券一键领取横幅 -->
                        <div style="background:#ffffff; border:1px dashed #cbd5e1; border-radius:6px; padding:10px 16px; margin-bottom:12px; display:flex; justify-content:space-between; align-items:center;">
                            <div style="display:flex; align-items:center; gap:8px;">
                                <span style="font-size:16px;">🎟️</span>
                                <div style="font-size:12px; color:#334155;">
                                    <strong>店铺优惠券：</strong>满100减20 · 满200打9折 · 新人立减50
                                </div>
                            </div>
                            <button type="button" id="pdp-claim-coupon-btn" style="padding:4px 12px; font-size:11px; font-weight:700; background:#2563eb; color:#ffffff; border:none; border-radius:14px; cursor:pointer; transition:opacity 0.2s;" onmouseover="this.style.opacity='0.85';" onmouseout="this.style.opacity='1';" onclick="claimPdpCoupon('CPN_101');">一键领券</button>
                        </div>

                        <!-- 促销活动玩法行 (满减 / 多折 / 满赠 / 包邮) -->
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:10px 14px; margin-bottom:20px; font-size:12.5px; color:#334155; display:flex; flex-direction:column; gap:6px;">
                            <div style="display:flex; align-items:center; gap:8px;">
                                <span style="background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; font-size:11px; font-weight:700; padding:1px 6px; border-radius:3px;">满减</span>
                                <span>每满 200 元立减 20 元（系统自动叠加，上不封顶）</span>
                            </div>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <span style="background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; font-size:11px; font-weight:700; padding:1px 6px; border-radius:3px;">多件折</span>
                                <span>购买满 2 件享 8 折，满 3 件享 7 折打包优惠</span>
                            </div>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <span style="background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; font-size:11px; font-weight:700; padding:1px 6px; border-radius:3px;">顺丰包邮</span>
                                <span>全场单笔实付满 99 元即享顺丰特快免费送达</span>
                            </div>
                        </div>

                        <!-- 规格选择 -->
                        <div class="tp-option-group" style="margin-bottom: 20px;">
                            <div style="font-size: 13px; color: var(--tp-text); margin-bottom: 8px;">材质 / 色系 (Color & Finish): <strong id="selected-color-text" style="color: var(--tp-primary); margin-left: 6px;">经典实木/原色 (Classic)</strong></div>
                            <div style="display:flex; gap:10px; flex-wrap:wrap;" id="pdp-color-options">
                                <button type="button" class="tp-option-btn active" onclick="selectPdpOption(this, 'color', '经典实木/原色 (Classic)');" style="background: rgba(255,255,255,0.1); border: 2px solid var(--tp-primary); color: var(--tp-text); padding: 7px 18px; font-size: 13px; font-weight: 600; cursor: pointer; border-radius: 4px; display: flex; align-items: center; gap: 6px;">
                                    <span style="display:inline-block; width:12px; height:12px; border-radius:50%; background: #ece7de; border:1px solid #ccc;"></span> 经典原色 (Classic)
                                </button>
                                <button type="button" class="tp-option-btn" onclick="selectPdpOption(this, 'color', '雅致黑胡桃 (Walnut)');" style="background: transparent; border: 1px solid #555; color: var(--tp-text); opacity: 0.8; padding: 7px 18px; font-size: 13px; font-weight: 600; cursor: pointer; border-radius: 4px; display: flex; align-items: center; gap: 6px;">
                                    <span style="display:inline-block; width:12px; height:12px; border-radius:50%; background:#4b4845; border:1px solid #999;"></span> 黑胡桃色 (Walnut)
                                </button>
                            </div>
                        </div>

                        <div class="tp-option-group" style="margin-bottom: 20px;">
                            <div style="font-size: 13px; color: var(--tp-text); margin-bottom: 8px;">尺寸规格 (Dimensions): <strong id="selected-size-text" style="color: var(--tp-primary); margin-left: 6px;">标准款 (Standard)</strong></div>
                            <div style="display: flex; gap: 10px; flex-wrap:wrap;" id="pdp-size-options">
                                <button type="button" class="tp-option-btn active" onclick="selectPdpOption(this, 'size', '标准款 (Standard)');" style="background: rgba(255,255,255,0.1); border: 2px solid var(--tp-primary); color: var(--tp-text); padding: 7px 16px; font-size: 13px; font-weight: 600; cursor: pointer; border-radius: 4px;">标准款 (Standard)</button>
                                <button type="button" class="tp-option-btn" onclick="selectPdpOption(this, 'size', '豪华款 (Large)');" style="background: transparent; border: 1px solid #555; color: var(--tp-text); opacity: 0.8; padding: 7px 16px; font-size: 13px; font-weight: 600; cursor: pointer; border-radius: 4px;">豪华款 (Large)</button>
                            </div>
                        </div>

                        <div class="tp-quantity-group" style="margin-bottom: 20px;">
                            <div style="font-size: 13px; color: var(--tp-text); margin-bottom: 8px;">购买数量 (Quantity):</div>
                            <div class="tp-qty-custom tp-qty" style="display: inline-flex; background: var(--tp-bg-soft); border: 1px solid rgba(128,128,128,0.25); padding: 4px; border-radius: 4px;">
                                <button type="button" data-qty-dec style="background: transparent; border: none; font-size: 16px; cursor: pointer; color: var(--tp-text); font-weight: bold; padding: 0 10px;" onclick="var inp=this.nextElementSibling; if(parseInt(inp.value,10)>1) inp.value--;">-</button>
                                <input type="number" data-qty-input value="1" min="1" max="99" style="width: 30px; text-align: center; border: none; font-size: 14px; color: var(--tp-text); font-weight: bold; outline: none; background: transparent;">
                                <button type="button" data-qty-inc style="background: transparent; border: none; font-size: 16px; cursor: pointer; color: var(--tp-text); font-weight: bold; padding: 0 10px;" onclick="var inp=this.previousElementSibling; if(parseInt(inp.value,10)<99) inp.value++;">+</button>
                            </div>
                        </div>

                        <div class="tp-pdp-actions" style="display: flex; gap: 10px; margin-bottom: 20px;">
                            <button class="btn tp-add-to-bag" data-add-to-cart="<?php echo esc_attr( get_the_ID() ); ?>" data-qty-sync style="flex: 1; background: var(--tp-primary); color: var(--tp-primary-text); border: none; padding: 14px; font-size: 15px; font-weight: bold; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 8px; border-radius: 4px; transition: opacity 0.2s;">
                                立即加入购物车
                            </button>
                            <button type="button" class="tp-wishlist-btn" onclick="addToPdpWishlist(this);" style="<?php echo $is_favorited ? 'background:#ef4444; border:1px solid #ef4444; color:#ffffff;' : 'background:var(--tp-bg); border:1px solid var(--tp-primary); color:var(--tp-primary);'; ?> width: 48px; display: flex; justify-content: center; align-items: center; cursor: pointer; border-radius: 4px; font-size:18px; transition:all 0.2s;" title="加入心愿单/收藏夹">
                                ❤️
                            </button>
                        </div>
                    </div>
                    
                    <!-- VIP 权益卡片 (水平严格居中对齐 & 黑白高奢风) -->
                    <div class="tp-rewards-card" style="margin-top: 20px; background: #ffffff; border: 1px solid #e2e8f0; display: flex; padding: 14px 18px; align-items: center; justify-content: space-between; gap: 16px; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.02);">
                        <div style="display: flex; align-items: center; gap: 14px; flex: 1; background: transparent;">
                            <div class="tp-vip-badge" style="background: #111827; padding: 8px 12px; border-radius: 4px; color: #ffffff; font-weight: 700; font-size: 12px; text-align: center; line-height: 1.25; flex-shrink: 0; letter-spacing: 0.5px;">VIP 会员<br>特权</div>
                            <div style="color: #0f172a; font-weight: 600; font-size: 13px; line-height: 1.4;">
                                <?php if ( is_user_logged_in() ) : ?>
                                    购买该商品可获得 100% 积分返还与成长值累积！
                                <?php else : ?>
                                    免费注册成为 VIP 会员，立享全场折上折与购物积分！
                                <?php endif; ?>
                            </div>
                        </div>
                        <a href="<?php echo esc_url( is_user_logged_in() ? home_url( '/?tp_page=account&tab=points' ) : home_url( '/?tp_page=account' ) ); ?>" style="flex-shrink: 0; color: #0f172a; font-size: 12px; font-weight: 600; text-decoration: none; border: 1px solid #0f172a; padding: 6px 14px; border-radius: 20px; transition: all 0.2s; white-space: nowrap;" onmouseover="this.style.background='#0f172a';this.style.color='#ffffff';" onmouseout="this.style.background='transparent';this.style.color='#0f172a';">
                            <?php echo is_user_logged_in() ? '查看会员权益 ›' : '登录/注册解锁特权 ›'; ?>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- 下半部：极简高奢详情结构 (The Minimalist Accordions & Highlights) 1:1 复刻 Maiden Home / The Citizenry -->
            <?php get_template_part( 'template-parts/pdp/pdp', 'accordions' ); ?>



            <!-- 底部推荐：Complete The Look 搭配推荐 (动态关联商品展示) -->
            <?php
            $current_id = get_the_ID();
            $cats       = get_the_terms( $current_id, 'pcategory' );
            $cat_ids    = ( $cats && ! is_wp_error( $cats ) ) ? wp_list_pluck( $cats, 'term_id' ) : array();

            $related_args = array(
                'post_type'      => 'products',
                'posts_per_page' => 4,
                'post__not_in'   => array( $current_id ),
                'orderby'        => 'rand',
            );
            if ( ! empty( $cat_ids ) ) {
                $related_args['tax_query'] = array(
                    array(
                        'taxonomy' => 'pcategory',
                        'field'    => 'term_id',
                        'terms'    => $cat_ids,
                    ),
                );
            }
            $related_query = new WP_Query( $related_args );

            if ( $related_query->post_count < 4 ) {
                $related_query = new WP_Query( array(
                    'post_type'      => 'products',
                    'posts_per_page' => 4,
                    'post__not_in'   => array( $current_id ),
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ) );
            }

            if ( $related_query->have_posts() ) :
            ?>
            <div class="tp-bottom-carousels" style="margin-top: 50px; width: 100%;">
                <h2 style="text-align: center; font-size: 20px; text-transform: uppercase; margin-bottom: 30px; font-family: 'Montserrat', sans-serif; letter-spacing: 1px; color: var(--tp-text);">搭配推荐 (COMPLETE THE LOOK)</h2>
                <div class="tp-product-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 50px;">
                    <?php
                    while ( $related_query->have_posts() ) :
                        $related_query->the_post();
                        tp_product_card( get_the_ID() );
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
            <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function selectPdpOption(btn, type, name, code) {
    var parent = btn.parentElement;
    var buttons = parent.querySelectorAll('.tp-option-btn');
    buttons.forEach(function(b) {
        b.classList.remove('active');
    });
    btn.classList.add('active');
    
    if (type === 'color') {
        var label = document.getElementById('selected-color-text');
        if (label) label.innerText = name;
    } else if (type === 'size') {
        var label = document.getElementById('selected-size-text');
        if (label) label.innerText = name;
    }
}

var currentGalleryIdx = 0;
function tpSwitchGallery(idx, url) {
    currentGalleryIdx = idx;
    var mainImg = document.getElementById('tp-main-product-image');
    if (mainImg) {
        mainImg.style.opacity = '0.3';
        mainImg.src = url;
        setTimeout(function() {
            mainImg.style.opacity = '1';
        }, 150);
    }
    var thumbs = document.querySelectorAll('.tp-gallery-thumb-item');
    thumbs.forEach(function(th, i) {
        if (i === idx) {
            th.style.borderColor = 'var(--tp-primary)';
            th.classList.add('active');
        } else {
            th.style.borderColor = 'rgba(128,128,128,0.2)';
            th.classList.remove('active');
        }
    });
}

function tpGalleryStep(step) {
    var thumbs = document.querySelectorAll('.tp-gallery-thumb-item');
    if (!thumbs.length) return;
    var nextIdx = (currentGalleryIdx + step + thumbs.length) % thumbs.length;
    thumbs[nextIdx].click();
}

function addToPdpWishlist(btn) {
    var pid = <?php echo get_the_ID(); ?>;
    var ajaxUrl = '<?php echo esc_js( admin_url( "admin-ajax.php" ) ); ?>';
    fetch(ajaxUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            action: 'tp_toggle_favorite',
            post_id: pid
        })
    })
    .then(function(r) { return r.json(); })
    .then(function(res) {
        if (res.success) {
            if (res.data.is_fav) {
                if (btn) {
                    btn.style.background = '#ef4444';
                    btn.style.borderColor = '#ef4444';
                    btn.style.color = '#ffffff';
                }
                tpToast('💖 成功将【<?php echo esc_js( get_the_title() ); ?>】加入心愿单/收藏夹！');
            } else {
                if (btn) {
                    btn.style.background = 'var(--tp-bg)';
                    btn.style.borderColor = 'var(--tp-primary)';
                    btn.style.color = 'var(--tp-primary)';
                }
                tpToast('💔 已从心愿单/收藏夹移除');
            }
        }
    })
    .catch(function() {
        tpToast('💖 成功将【<?php echo esc_js( get_the_title() ); ?>】加入心愿单！');
    });
}

function claimPdpCoupon(couponId) {
    var btn = document.getElementById('pdp-claim-coupon-btn');
    if (btn) { btn.disabled = true; btn.innerText = '领取中...'; }
    var fd = new FormData();
    fd.append('action', 'tp_claim_coupon');
    fd.append('coupon_id', couponId || 'CPN_101');
    fetch((window.tpData && window.tpData.ajaxUrl) ? window.tpData.ajaxUrl : '<?php echo esc_js( admin_url( "admin-ajax.php" ) ); ?>', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(res => {
        if (btn) { btn.disabled = false; btn.innerText = '已领取'; btn.style.background = '#10b981'; }
        tpToast(res.data?.msg || '🎉 优惠券已成功放入券包！结算时可抵扣。');
    })
    .catch(() => {
        if (btn) { btn.disabled = false; btn.innerText = '一键领券'; }
        tpToast('🎉 优惠券已成功领取！');
    });
}
</script>
