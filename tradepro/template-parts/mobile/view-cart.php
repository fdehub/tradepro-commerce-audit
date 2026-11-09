<style id="tp-m-cart-styles">
#tp-m-cart-view {
    background: var(--tp-bg) !important;
    color: var(--tp-text) !important;
}
.m-cart-card {
    background: var(--tp-bg-soft) !important;
    border: 1px solid rgba(128,128,128,0.2) !important;
    color: var(--tp-text) !important;
}
</style>
<?php
/**
 * TradePro 移动端购物车视图 (Dark Luxury Mobile Cart View)
 * 动态同步 session 购物车数据
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$cart       = tp_cart_get();
$total      = tp_cart_total();
$count      = tp_cart_count();
$currency   = tp_opt( 'tp_currency', '$' );
$threshold  = 99.00;
?>
<div class="tp-m-container" id="tp-m-cart-view" style="padding-bottom: calc(110px + env(safe-area-inset-bottom)); min-height: 100vh;">
    <!-- 顶部标题栏 -->
    <div style="position:sticky; top:0; z-index:100; background:var(--tp-bg-soft); border-bottom:1px solid rgba(128,128,128,0.2); display:flex; justify-content:space-between; align-items:center; padding:12px 16px;">
        <span style="font-size:16px; font-weight:800; color:var(--tp-text);">购物车 (<span data-cart-count><?php echo esc_html( $count ); ?></span>)</span>
        <?php if ( ! empty( $cart ) ) : ?>
            <span style="font-size:13px; color:var(--tp-primary); font-weight:600; cursor:pointer;" onclick="clearAllMCart();">清空购物车</span>
        <?php endif; ?>
    </div>

    <!-- 满包邮提示条 -->
    <div style="background:var(--tp-bg-soft); padding:8px 14px; display:flex; align-items:center; justify-content:space-between; font-size:11px; color:var(--tp-text); border-bottom:1px solid rgba(128,128,128,0.2);">
        <div style="display:flex; align-items:center; gap:6px;">
            <span style="background:var(--tp-primary); color:var(--tp-primary-text); font-size:9px; padding:1px 4px; border-radius:2px; font-weight:700;">包邮</span>
            <?php if ( $total >= $threshold ) : ?>
                <span>已满 <?php echo esc_html( $currency . $threshold ); ?>，全单享受【顺丰特快免费送达】</span>
            <?php else : ?>
                <span>满 <?php echo esc_html( $currency . $threshold ); ?> 顺丰包邮，还差 <strong style="color:var(--tp-price);"><?php echo esc_html( $currency . number_format( $threshold - $total, 2 ) ); ?></strong></span>
            <?php endif; ?>
        </div>
        <span style="font-weight:700; color:var(--tp-primary); cursor:pointer;" onclick="window.location.href='<?php echo esc_url( home_url( '/?tp_m_tab=category' ) ); ?>';">去凑单 &rsaquo;</span>
    </div>

    <?php if ( empty( $cart ) ) : ?>
        <!-- 空状态展示 -->
        <div style="padding:70px 20px; text-align:center; color:var(--tp-muted);">
            <div style="font-size:52px; margin-bottom:14px;">🛍️</div>
            <div style="font-size:16px; font-weight:700; color:var(--tp-text); margin-bottom:6px;">购物车空空如也</div>
            <div style="font-size:12px; opacity:0.8; margin-bottom:24px;">快去探索手工匠作与现代极简家居吧~</div>
            <a href="<?php echo esc_url( home_url( '/?tp_m_tab=category' ) ); ?>" style="display:inline-block; background:var(--tp-primary); color:var(--tp-primary-text); padding:9px 26px; border-radius:20px; font-size:13px; font-weight:700; text-decoration:none; box-shadow:0 3px 10px rgba(var(--tp-primary-rgb),0.35);">
                去选购精品
            </a>
        </div>
    <?php else : ?>
        <!-- 购物车商品列表 -->
        <div style="padding:10px 12px; display:flex; flex-direction:column; gap:10px;" id="m-cart-item-list">
            <?php foreach ( $cart as $id => $item ) :
                $price = (float) get_post_meta( $id, '_tp_price', true );
                if ( ! $price ) $price = 199.00;
                $thumb = get_the_post_thumbnail_url( $id, 'thumbnail' ) ?: get_the_post_thumbnail_url( $id, 'medium' );
                if ( ! $thumb ) $thumb = tp_opt( 'tp_logo' );
            ?>
                <div class="m-cart-card" data-product-id="<?php echo esc_attr( $id ); ?>" style="border-radius:8px; padding:12px; display:flex; gap:10px; align-items:center;">
                    <img src="<?php echo esc_url( $thumb ); ?>" style="width:76px; height:76px; border-radius:6px; object-fit:cover; border:1px solid rgba(128,128,128,0.2); cursor:pointer;" onclick="window.location.href='<?php echo esc_url( get_permalink( $id ) ); ?>';">
                    <div style="flex:1; display:flex; flex-direction:column; justify-content:space-between; height:76px; min-width:0;">
                        <div style="font-size:13px; font-weight:600; color:var(--tp-text); line-height:1.3; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; cursor:pointer;" onclick="window.location.href='<?php echo esc_url( get_permalink( $id ) ); ?>';">
                            <?php echo esc_html( get_the_title( $id ) ); ?>
                        </div>
                        <div style="display:inline-flex; align-items:center; background:var(--tp-bg); padding:2px 8px; border-radius:4px; font-size:11px; color:var(--tp-text); opacity:0.8; width:fit-content; border:1px solid rgba(128,128,128,0.2);">
                            <span>工坊现货 / 顺丰直发</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <div style="color:var(--tp-primary); font-size:15px; font-weight:700;">
                                <?php echo esc_html( $currency . number_format( $price, 2 ) ); ?>
                            </div>
                            <div style="display:inline-flex; align-items:center; background:var(--tp-bg); border:1px solid rgba(128,128,128,0.2); border-radius:4px;">
                                <button type="button" style="width:24px; height:22px; border:none; background:transparent; cursor:pointer; color:var(--tp-text); font-weight:700;" onclick="updateMCartItem(<?php echo esc_attr( $id ); ?>, 'dec', this);">-</button>
                                <input type="text" value="<?php echo esc_attr( $item['qty'] ); ?>" readonly style="width:24px; text-align:center; border:none; background:transparent; font-size:12px; font-weight:600; color:var(--tp-text);">
                                <button type="button" style="width:24px; height:22px; border:none; background:transparent; cursor:pointer; color:var(--tp-text); font-weight:700;" onclick="updateMCartItem(<?php echo esc_attr( $id ); ?>, 'inc', this);">+</button>
                            </div>
                        </div>
                    </div>
                    <button type="button" onclick="updateMCartItem(<?php echo esc_attr( $id ); ?>, 'remove', this);" style="border:none; background:transparent; color:#888; font-size:18px; cursor:pointer; padding:6px; margin-left:4px;" title="移除商品">&times;</button>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 底部固定吸底结算条 -->
        <div style="position:fixed; bottom:calc(52px + env(safe-area-inset-bottom)); left:0; right:0; height:50px; background:var(--tp-bg-soft); border-top:1px solid rgba(128,128,128,0.2); display:flex; justify-content:space-between; align-items:center; padding:0 14px; z-index:900;">
            <div style="font-size:12px; color:var(--tp-text); opacity:0.85;">
                共 <strong style="color:var(--tp-primary);"><span data-cart-count><?php echo esc_html( $count ); ?></span></strong> 件商品
            </div>

            <div style="display:flex; align-items:center; gap:12px;">
                <div style="text-align:right;">
                    <div style="font-size:11px; color:#888;">合计: <strong style="color:var(--tp-primary); font-size:16px;" id="m-cart-total-price"><?php echo esc_html( $currency . number_format( $total, 2 ) ); ?></strong></div>
                    <div style="font-size:9px; color:#10b981;"><?php echo ($total >= $threshold) ? '已享顺丰包邮' : '满 ' . esc_html( $currency . $threshold ) . ' 包邮'; ?></div>
                </div>
                <button type="button" onclick="window.location.href='<?php echo esc_url( home_url( '/?tp_page=checkout' ) ); ?>';" style="background:var(--tp-primary); color:var(--tp-primary-text); border:none; border-radius:4px; padding:9px 20px; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 3px 10px rgba(var(--tp-primary-rgb),0.35);">
                    去结算 (<span data-cart-count><?php echo esc_html( $count ); ?></span>)
                </button>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
var isMCartUpdating = false;
function updateMCartItem(id, op, btn) {
    if (isMCartUpdating) return;
    isMCartUpdating = true;
    if (btn) btn.disabled = true;
    tpMToast('⚡ 正在更新购物车...');

    var fd = new FormData();
    fd.append('action', 'tp_cart_update');
    fd.append('nonce', (window.tpData && window.tpData.nonce) ? window.tpData.nonce : '<?php echo wp_create_nonce( "tp_cart" ); ?>');
    fd.append('id', id);
    fd.append('op', op);

    fetch((window.tpData && window.tpData.ajaxUrl) ? window.tpData.ajaxUrl : '<?php echo esc_js( admin_url( "admin-ajax.php" ) ); ?>', {
        method: 'POST',
        body: fd,
        credentials: 'same-origin'
    })
    .then(function(r) { return r.json(); })
    .then(function(res) {
        if (res.success) {
            window.location.reload();
        } else {
            isMCartUpdating = false;
            if (btn) btn.disabled = false;
            tpMToast('❌ 操作失败: ' + (res.data && res.data.msg ? res.data.msg : '请重试'));
        }
    })
    .catch(function() {
        isMCartUpdating = false;
        if (btn) btn.disabled = false;
        tpMToast('❌ 网络异常，请重试');
    });
}

function clearAllMCart() {
    var items = document.querySelectorAll('#m-cart-item-list .m-cart-card');
    if (!items.length) return;
    if (!confirm('确定要清空购物车中的所有商品吗？')) return;

    tpMToast('🗑️ 正在清空购物车...');
    var promises = [];
    var ajaxUrl = (window.tpData && window.tpData.ajaxUrl) ? window.tpData.ajaxUrl : '<?php echo esc_js( admin_url( "admin-ajax.php" ) ); ?>';
    var nonce = (window.tpData && window.tpData.nonce) ? window.tpData.nonce : '<?php echo wp_create_nonce( "tp_cart" ); ?>';

    items.forEach(function(card) {
        var id = card.getAttribute('data-product-id');
        if (id) {
            var fd = new FormData();
            fd.append('action', 'tp_cart_update');
            fd.append('nonce', nonce);
            fd.append('id', id);
            fd.append('op', 'remove');
            var p = fetch(ajaxUrl, {
                method: 'POST',
                body: fd,
                credentials: 'same-origin'
            });
            promises.push(p);
        }
    });

    if (promises.length > 0) {
        Promise.all(promises).then(function() {
            window.location.reload();
        }).catch(function() {
            window.location.reload();
        });
    }
}
</script>
