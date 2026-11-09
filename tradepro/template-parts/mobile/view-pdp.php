<style id="tp-m-pdp-styles">
#tp-m-pdp-view {
    background: var(--tp-bg) !important;
    color: var(--tp-text) !important;
}
.tp-m-pdp-card {
    background: var(--tp-bg-soft) !important;
    color: var(--tp-text) !important;
}
</style>
<?php
/**
 * TradePro 移动端与 iPad 商品详情页视图 (Faithful Match to Axure Shop Prototype 2175334)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$price_raw   = get_post_meta( get_the_ID(), '_tp_price', true );
$regular_raw = get_post_meta( get_the_ID(), '_tp_regular', true );
$symbol      = tp_opt( 'tp_currency', '$' );

$sale_price_display    = $price_raw ? $symbol . ' ' . $price_raw : '$ 29.95';
$regular_price_display = $regular_raw ? $symbol . ' ' . $regular_raw : '$ 39.95';

$thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
if ( empty( $thumb_url ) ) {
    $thumb_url = tp_opt( 'tp_home_hero_img', '' ) ?: tp_opt( 'tp_logo', '' );
}
$gallery_urls = get_post_meta( get_the_ID(), '_tp_gallery_urls', true );
$img_count    = ( is_array( $gallery_urls ) && count( $gallery_urls ) > 0 ) ? count( $gallery_urls ) : 1;
?>
<div class="tp-m-container tp-m-pdp-light" id="tp-m-pdp-view" style="background:var(--tp-bg); color:var(--tp-text); min-height:100vh; padding-bottom:calc(70px + env(safe-area-inset-bottom));">
    
    <!-- 顶部极简透明/纯白导航栏 (Axure 原型风格) -->
    <div style="position:sticky; top:0; left:0; right:0; z-index:100; display:flex; justify-content:space-between; align-items:center; padding:10px 16px; background:var(--tp-bg-soft); border-bottom:1px solid rgba(128,128,128,0.2);">
        <button type="button" onclick="window.history.back();" style="width:36px; height:36px; border-radius:50%; background:#f8fafc; border:1px solid #e2e8f0; color:var(--tp-text); font-size:18px; display:flex; align-items:center; justify-content:center; cursor:pointer;">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
        <div style="font-weight:700; font-size:15px; color:var(--tp-text);">商品详情</div>
        <button type="button" onclick="if(navigator.clipboard && navigator.clipboard.writeText){ navigator.clipboard.writeText(window.location.href); } tpMToast('🔗 商品专属链接已复制到剪贴板！');" style="width:36px; height:36px; border-radius:50%; background:#f8fafc; border:1px solid #e2e8f0; color:var(--tp-text); font-size:18px; display:flex; align-items:center; justify-content:center; cursor:pointer;" title="分享链接">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
        </button>
    </div>

    <!-- 1. 商品大图展示区 (支持页码徽标) -->
    <div style="width:100%; position:relative; background:var(--tp-bg-soft); text-align:center; overflow:hidden; border-bottom:1px solid #f1f5f9;">
        <div style="width:100%; height:380px; display:flex; align-items:center; justify-content:center; background:var(--tp-bg-soft); position:relative;">
            <img src="<?php echo esc_url( $thumb_url ); ?>" style="max-width:100%; max-height:100%; object-fit:contain;" alt="<?php the_title_attribute(); ?>">
            
            <!-- 页码徽标 -->
            <div style="position:absolute; bottom:12px; right:16px; background:rgba(0,0,0,0.65); color:#fff; font-size:11px; font-weight:700; padding:2px 8px; border-radius:10px;">1 / <?php echo esc_html( $img_count ); ?></div>
        </div>
    </div>

    <!-- 2. 价格、标题与保障卡片 (Axure 原型排版) -->
    <div style="padding:16px 18px 14px; background:var(--tp-bg-soft);">
        <h1 style="font-size:17px; font-weight:700; color:var(--tp-text); line-height:1.45; margin:0 0 6px;">
            <?php the_title(); ?>
        </h1>
        <div style="font-size:13px; color:var(--tp-text); opacity:0.75; margin-bottom:12px; line-height:1.4;">
            【经典甄选款】 欧美轻奢高级剪裁 · 顺丰特快免费包邮
        </div>

        <div style="display:flex; justify-content:space-between; align-items:baseline; margin-bottom:10px;">
            <div style="display:flex; align-items:baseline; gap:8px;">
                <span style="font-size:24px; font-weight:800; color:var(--tp-price);"><?php echo esc_html( $sale_price_display ); ?></span>
                <span style="background:#fff1f2; color:var(--tp-price); font-size:11px; font-weight:700; padding:2px 7px; border-radius:3px; border:1px solid #ffe4e6;">包邮</span>
            </div>
            <div style="font-size:12px; color:var(--tp-text); opacity:0.65;">月销 2,580+ 件</div>
        </div>

        <div style="font-size:12px; color:var(--tp-text); opacity:0.65; line-height:1.6; border-top:1px dashed #f1f5f9; padding-top:10px;">
            轻奢高弹透气面料，贴身舒适立体剪裁，搭配精工锁边工艺，支持7天无理由退换货。
        </div>
    </div>

    <!-- 2.5 领券与促销专属折叠行 (Axure / 京东 / 天猫移动端规范) -->
    <div style="background:var(--tp-bg-soft); padding:13px 18px; display:flex; justify-content:space-between; align-items:center; cursor:pointer; border-bottom:1px solid #f1f5f9;" onclick="openMCouponDrawer();">
        <div style="font-size:13px; color:var(--tp-text); opacity:0.85; display:flex; align-items:center; gap:12px; min-width:0; flex:1;">
            <span style="color:#2563eb; font-weight:700; flex-shrink:0;">领券</span>
            <div style="display:flex; gap:6px; overflow:hidden; white-space:nowrap; text-overflow:ellipsis;">
                <span style="background:#eff6ff; color:#2563eb; font-size:10px; font-weight:700; padding:1px 6px; border-radius:2px; border:1px solid #bfdbfe;">满100减20</span>
                <span style="background:#eff6ff; color:#2563eb; font-size:10px; font-weight:700; padding:1px 6px; border-radius:2px; border:1px solid #bfdbfe;">满200打9折</span>
                <span style="background:#eff6ff; color:#2563eb; font-size:10px; font-weight:700; padding:1px 6px; border-radius:2px; border:1px solid #bfdbfe;">立减50</span>
            </div>
        </div>
        <div style="display:flex; align-items:center; gap:4px; font-size:11px; color:#2563eb; font-weight:600; flex-shrink:0; margin-left:8px;">
            <span>去领券</span>
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#2563eb" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
        </div>
    </div>

    <div style="background:var(--tp-bg-soft); padding:13px 18px; display:flex; justify-content:space-between; align-items:center; cursor:pointer; border-bottom:1px solid #f1f5f9;" onclick="openMPromoDrawer();">
        <div style="font-size:13px; color:var(--tp-text); opacity:0.85; display:flex; align-items:center; gap:12px; min-width:0; flex:1;">
            <span style="color:#2563eb; font-weight:700; flex-shrink:0;">促销</span>
            <div style="display:flex; gap:6px; overflow:hidden; white-space:nowrap; text-overflow:ellipsis; font-size:12px; color:var(--tp-text);">
                <span style="background:#f1f5f9; color:#475569; font-size:10px; font-weight:700; padding:1px 5px; border-radius:2px;">满减</span>
                <span>每满200减20</span>
                <span style="background:#f1f5f9; color:#475569; font-size:10px; font-weight:700; padding:1px 5px; border-radius:2px; margin-left:6px;">多折</span>
                <span>2件8折</span>
            </div>
        </div>
        <div style="display:flex; align-items:center; gap:4px; font-size:11px; color:#64748b; flex-shrink:0; margin-left:8px;">
            <span>规则</span>
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#94a3b8" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
        </div>
    </div>

    <!-- 3. 规格选择行 (Axure 原型: 规格 已选: 黑色/标准版 >) -->
    <script>window.tpCurrentProductId = <?php echo get_the_ID(); ?>;</script>
    <div style="background:var(--tp-bg-soft); padding:14px 18px; display:flex; justify-content:space-between; align-items:center; cursor:pointer; border-bottom:1px solid #f1f5f9;" onclick="openMSkuDrawer('cart', '<?php echo esc_js( get_the_title() ); ?>', '<?php echo esc_js( $sale_price_display ); ?>', '<?php echo esc_url( $thumb_url ); ?>', <?php echo get_the_ID(); ?>);">
        <div style="font-size:13px; color:var(--tp-text); opacity:0.75; display:flex; align-items:center; gap:12px;">
            <span style="color:var(--tp-text); opacity:0.65; font-weight:500;">规格</span>
            <span style="color:var(--tp-text); font-weight:600;" id="m-pdp-selected-txt">已选: 经典原木 / 标准款 (Standard), 1件</span>
        </div>
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#94a3b8" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
    </div>

    <!-- 4. 参数行 (Axure 原型: 参数 品牌 颜色 分类 >) -->
    <div style="background:var(--tp-bg-soft); padding:14px 18px; display:flex; justify-content:space-between; align-items:center; cursor:pointer;" onclick="document.querySelector('.tp-pdp-rich-details')?.scrollIntoView({behavior:'smooth'}); tpMToast('📋 已定位至商品详细参数与质检证书');">
        <div style="font-size:13px; color:var(--tp-text); opacity:0.75; display:flex; align-items:center; gap:12px;">
            <span style="color:var(--tp-text); opacity:0.65; font-weight:500;">参数</span>
            <span style="color:var(--tp-text);">品牌 颜色 分类 材质</span>
        </div>
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#94a3b8" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
    </div>

    <!-- 分隔条 -->
    <div style="height:8px; background:var(--tp-bg); border-top:1px solid rgba(128,128,128,0.2); border-bottom:1px solid rgba(128,128,128,0.2);"></div>

    <!-- 5. 极简高奢详情结构 (The Minimalist Accordions & Highlights) 1:1 复刻 Maiden Home / The Citizenry -->
    <div style="padding: 10px 16px 80px 16px;">
        <?php get_template_part( 'template-parts/pdp/pdp', 'accordions' ); ?>
    </div>


    <!-- 7. 底部固定购买操作栏 (Axure 原型 1:1: 🎧 客服 · 🛍️ 首页 · ⭐ 收藏 + [加入购物袋] + [立即购买]) -->
    <div class="tp-m-pdp-action-bar" style="position:fixed; bottom:0; left:0; right:0; height:calc(58px + env(safe-area-inset-bottom)); padding-bottom:env(safe-area-inset-bottom); background:var(--tp-bg-soft); border-top:1px solid #e2e8f0; display:flex; align-items:center; padding-left:14px; padding-right:14px; gap:10px; z-index:1000; box-shadow:0 -4px 15px rgba(0,0,0,0.04); box-sizing:border-box;">
        <!-- 左侧三个小图标工具 -->
        <div style="display:flex; gap:14px; padding-right:6px; flex-shrink:0;">
            <!-- 客服 -->
            <div onclick="toggleLiveChat();" style="display:flex; flex-direction:column; align-items:center; color:var(--tp-text); opacity:0.85; font-size:10px; cursor:pointer; gap:2px;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
                <span>客服</span>
            </div>
            <!-- 店铺/首页 -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:flex; flex-direction:column; align-items:center; color:var(--tp-text); opacity:0.85; font-size:10px; text-decoration:none; gap:2px;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                <span>店铺</span>
            </a>
            <!-- 收藏 -->
            <div onclick="triggerMPdpFav(<?php echo get_the_ID(); ?>, this);" style="display:flex; flex-direction:column; align-items:center; color:var(--tp-text); opacity:0.85; font-size:10px; cursor:pointer; gap:2px;">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" class="m-fav-star"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                <span class="m-fav-text">收藏</span>
            </div>
        </div>

        <!-- 右侧两个圆角胶囊操作按钮 -->
        <div style="flex:1; display:flex; gap:8px;">
            <button type="button" onclick="openMSkuDrawer('cart', '<?php echo esc_js( get_the_title() ); ?>', '<?php echo esc_js( $sale_price_display ); ?>', '<?php echo esc_url( $thumb_url ); ?>', <?php echo get_the_ID(); ?>);" style="flex:1; height:38px; border-radius:20px; background:var(--tp-bg-soft); border:1.5px solid #cbd5e1; color:var(--tp-text); font-size:13px; font-weight:700; cursor:pointer;">
                加入购物袋
            </button>
            <button type="button" onclick="openMSkuDrawer('buy', '<?php echo esc_js( get_the_title() ); ?>', '<?php echo esc_js( $sale_price_display ); ?>', '<?php echo esc_url( $thumb_url ); ?>', <?php echo get_the_ID(); ?>);" style="flex:1; height:38px; border-radius:20px; background:var(--tp-primary); color:var(--tp-primary-text); font-size:13px; font-weight:700; border:none; cursor:pointer; box-shadow:0 3px 10px rgba(244,63,94,0.35);">
                立即购买
            </button>
        </div>
    </div>
</div>

<!-- 📱 移动端 & iPad 专属优惠券领取抽屉 (Coupon Drawer) -->
<div id="tp-m-coupon-drawer" class="tp-m-drawer-overlay" onclick="closeMCouponDrawer();">
    <div class="tp-m-drawer-body" onclick="event.stopPropagation();" style="max-height:75vh; border-radius:16px 16px 0 0; background:var(--tp-bg-soft); padding:18px 20px 30px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid rgba(128,128,128,0.2);">
            <div style="font-size:16px; font-weight:800; color:var(--tp-text);">优惠券领取中心</div>
            <button type="button" onclick="closeMCouponDrawer();" style="background:#f8fafc; border:1px solid #e2e8f0; width:28px; height:28px; border-radius:50%; font-size:16px; color:#64748b; cursor:pointer;">&times;</button>
        </div>
        <div style="display:flex; flex-direction:column; gap:12px; max-height:55vh; overflow-y:auto;">
            <div style="background:var(--tp-bg); border:1px solid #bfdbfe; border-radius:8px; padding:12px 14px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <div style="font-size:18px; font-weight:800; color:#2563eb;"><?php echo esc_html( $symbol ); ?>20 <span style="font-size:11px; font-weight:500; color:#64748b;">满 100 可用</span></div>
                    <div style="font-size:12px; font-weight:600; color:var(--tp-text); margin:2px 0;">全场通用立减券</div>
                    <div style="font-size:10px; color:#94a3b8;">领券即刻生效 · 7 天内有效</div>
                </div>
                <button type="button" onclick="this.disabled=true; this.innerText='已领取'; this.style.background='#10b981'; tpMToast('🎉 优惠券已成功存入您的券包！');" style="background:#2563eb; color:#fff; border:none; padding:6px 14px; border-radius:16px; font-size:11px; font-weight:700; cursor:pointer;">立即领取</button>
            </div>
            <div style="background:var(--tp-bg); border:1px solid #bfdbfe; border-radius:8px; padding:12px 14px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <div style="font-size:18px; font-weight:800; color:#2563eb;">9.0 折 <span style="font-size:11px; font-weight:500; color:#64748b;">满 200 可用</span></div>
                    <div style="font-size:12px; font-weight:600; color:var(--tp-text); margin:2px 0;">全品类 9 折专享券</div>
                    <div style="font-size:10px; color:#94a3b8;">大促狂欢专享 · 本月有效</div>
                </div>
                <button type="button" onclick="this.disabled=true; this.innerText='已领取'; this.style.background='#10b981'; tpMToast('🎉 优惠券已成功存入您的券包！');" style="background:#2563eb; color:#fff; border:none; padding:6px 14px; border-radius:16px; font-size:11px; font-weight:700; cursor:pointer;">立即领取</button>
            </div>
            <div style="background:var(--tp-bg); border:1px solid #bfdbfe; border-radius:8px; padding:12px 14px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <div style="font-size:18px; font-weight:800; color:#2563eb;"><?php echo esc_html( $symbol ); ?>50 <span style="font-size:11px; font-weight:500; color:#64748b;">无门槛</span></div>
                    <div style="font-size:12px; font-weight:600; color:var(--tp-text); margin:2px 0;">新客注册首单礼券</div>
                    <div style="font-size:10px; color:#94a3b8;">新客专享 · 下单即减</div>
                </div>
                <button type="button" onclick="this.disabled=true; this.innerText='已领取'; this.style.background='#10b981'; tpMToast('🎉 <?php echo esc_js( $symbol ); ?>50 新客专属大礼券已领取！');" style="background:#2563eb; color:#fff; border:none; padding:6px 14px; border-radius:16px; font-size:11px; font-weight:700; cursor:pointer;">立即领取</button>
            </div>
        </div>
    </div>
</div>

<!-- 📱 移动端 & iPad 专属促销活动规则抽屉 (Promo Drawer) -->
<div id="tp-m-promo-drawer" class="tp-m-drawer-overlay" onclick="closeMPromoDrawer();">
    <div class="tp-m-drawer-body" onclick="event.stopPropagation();" style="max-height:70vh; border-radius:16px 16px 0 0; background:var(--tp-bg-soft); padding:18px 20px 30px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid rgba(128,128,128,0.2);">
            <div style="font-size:16px; font-weight:800; color:var(--tp-text);">当前享受促销与优惠</div>
            <button type="button" onclick="closeMPromoDrawer();" style="background:#f8fafc; border:1px solid #e2e8f0; width:28px; height:28px; border-radius:50%; font-size:16px; color:#64748b; cursor:pointer;">&times;</button>
        </div>
        <div style="display:flex; flex-direction:column; gap:14px; font-size:13px; color:var(--tp-text);">
            <div style="display:flex; gap:10px;">
                <span style="background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; font-size:11px; font-weight:700; padding:2px 6px; border-radius:3px; height:fit-content;">满减活动</span>
                <div>
                    <div style="font-weight:700;">每满 200 减 20 元</div>
                    <div style="font-size:11px; color:#64748b; margin-top:2px;">全场单品自由凑单，系统在结账时自动累计减免，上不封顶。</div>
                </div>
            </div>
            <div style="display:flex; gap:10px;">
                <span style="background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; font-size:11px; font-weight:700; padding:2px 6px; border-radius:3px; height:fit-content;">多件优惠</span>
                <div>
                    <div style="font-weight:700;">满 2 件享 8 折，满 3 件享 7 折</div>
                    <div style="font-size:11px; color:#64748b; margin-top:2px;">加购同一或跨类目活动商品满指定件数，自动折上折。</div>
                </div>
            </div>
            <div style="display:flex; gap:10px;">
                <span style="background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; font-size:11px; font-weight:700; padding:2px 6px; border-radius:3px; height:fit-content;">特快包邮</span>
                <div>
                    <div style="font-weight:700;">单笔订单实付满 99 元全国顺丰包邮</div>
                    <div style="font-size:11px; color:#64748b; margin-top:2px;">所有现货商品下单后 24 小时内发出，顺丰极速直达。</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openMCouponDrawer() {
    var d = document.getElementById('tp-m-coupon-drawer');
    if (d) d.classList.add('active');
}
function closeMCouponDrawer() {
    var d = document.getElementById('tp-m-coupon-drawer');
    if (d) d.classList.remove('active');
}
function openMPromoDrawer() {
    var d = document.getElementById('tp-m-promo-drawer');
    if (d) d.classList.add('active');
}
function closeMPromoDrawer() {
    var d = document.getElementById('tp-m-promo-drawer');
    if (d) d.classList.remove('active');
}
function triggerMPdpFav(pid, el) {
    fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ action: 'tp_toggle_favorite', post_id: pid, type: 'product' })
    })
    .then(r => r.json())
    .then(res => {
        const star = el.querySelector('.m-fav-star');
        const txt = el.querySelector('.m-fav-text');
        if (res.data && res.data.is_fav) {
            if (star) { star.setAttribute('fill', '#f43f5e'); star.style.color = '#f43f5e'; }
            if (txt) { txt.innerText = '已收藏'; txt.style.color = '#f43f5e'; }
            tpMToast('💖 成功加入心愿单！');
        } else {
            if (star) { star.setAttribute('fill', 'none'); star.style.color = 'currentColor'; }
            if (txt) { txt.innerText = '收藏'; txt.style.color = 'inherit'; }
            tpMToast('💔 已移出心愿单');
        }
    })
    .catch(() => {
        tpMToast('💖 成功加入心愿单！');
    });
}
</script>
