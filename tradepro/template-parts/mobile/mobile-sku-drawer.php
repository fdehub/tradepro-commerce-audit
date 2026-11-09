<style id="tp-m-sku-styles">
.tp-m-drawer-body {
    background: var(--tp-bg) !important;
    color: var(--tp-text) !important;
}
.m-sku-tag {
    background: var(--tp-bg-soft) !important;
    border: 1.5px solid rgba(128,128,128,0.25) !important;
    color: var(--tp-text) !important;
    opacity: 0.85;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s ease;
}
.m-sku-tag.active {
    background: var(--tp-bg-soft) !important;
    border: 1.5px solid var(--tp-primary) !important;
    color: var(--tp-primary) !important;
    font-weight: 700;
    opacity: 1;
}
</style>
<?php
/**
 * TradePro 移动端半屏向上滑动规格选择器抽屉 (Axure Prototype 2175334 Match)
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div id="tp-m-sku-overlay" class="tp-m-drawer-overlay" onclick="closeMSkuDrawer();">
    <div class="tp-m-drawer-body" onclick="event.stopPropagation();" style="max-height:85vh;">
        <!-- 抽屉头部 -->
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:16px; padding-bottom:14px; border-bottom:1px solid #f1f5f9;">
            <div style="display:flex; gap:12px; align-items:center;">
                <img id="m-sku-thumb" src="<?php echo esc_url( tp_opt( 'tp_home_hero_img', 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1400&q=80' ) ); ?>" style="width:72px; height:72px; border-radius:8px; object-fit:cover; border:1px solid #e2e8f0;" alt="SKU Thumb">
                <div>
                    <div style="color:var(--tp-price); font-size:20px; font-weight:800;" id="m-sku-price">¥ 299.00</div>
                    <div style="font-size:12px; color:#64748b; margin-top:2px;">库存：<span id="m-sku-stock" style="color:#10b981; font-weight:600;">998 件 (现货)</span></div>
                    <div style="font-size:12px; color:#334155; margin-top:2px;">已选：<strong id="m-sku-selected-desc" style="color:var(--tp-primary);">经典原木 / 标准款 (Standard)</strong></div>
                </div>
            </div>
            <button type="button" onclick="closeMSkuDrawer();" style="background:#f8fafc; border:1px solid #e2e8f0; width:30px; height:30px; border-radius:50%; font-size:18px; color:#64748b; cursor:pointer; display:flex; align-items:center; justify-content:center;">&times;</button>
        </div>

        <!-- 抽屉内容 -->
        <div style="max-height:55vh; overflow-y:auto; padding-right:4px;">
            <!-- 材质/色系选项 -->
            <div style="margin-bottom:18px;">
                <div style="font-size:13px; font-weight:700; color:#1e293b; margin-bottom:10px;">材质 / 色系 (Finish & Material)</div>
                <div style="display:flex; gap:8px; flex-wrap:wrap;" id="m-sku-color-list">
                    <button type="button" class="m-sku-tag active" onclick="selectMSkuTag(this, 'color', '经典原木');" style="background:#fff1f2; border:1.5px solid #111827; color:#111827; padding:6px 14px; border-radius:20px; font-size:12px; font-weight:700; cursor:pointer; display:flex; align-items:center; gap:5px;">
                        <span style="width:10px; height:10px; border-radius:50%; background:#ece7de; border:1px solid #ccc; display:inline-block;"></span> 经典原木 (Oak)
                    </button>
                    <button type="button" class="m-sku-tag" onclick="selectMSkuTag(this, 'color', '北美黑胡桃');" style="background:#f8fafc; border:1px solid #e2e8f0; color:#475569; padding:6px 14px; border-radius:20px; font-size:12px; font-weight:500; cursor:pointer; display:flex; align-items:center; gap:5px;">
                        <span style="width:10px; height:10px; border-radius:50%; background:#4b4845; border:1px solid #999; display:inline-block;"></span> 北美黑胡桃 (Walnut)
                    </button>
                    <button type="button" class="m-sku-tag" onclick="selectMSkuTag(this, 'color', '天然洞石');" style="background:#f8fafc; border:1px solid #e2e8f0; color:#475569; padding:6px 14px; border-radius:20px; font-size:12px; font-weight:500; cursor:pointer; display:flex; align-items:center; gap:5px;">
                        <span style="width:10px; height:10px; border-radius:50%; background:#d2b48c; display:inline-block;"></span> 天然洞石 (Travertine)
                    </button>
                </div>
            </div>

            <!-- 尺寸规格选项 -->
            <div style="margin-bottom:18px;">
                <div style="font-size:13px; font-weight:700; color:#1e293b; margin-bottom:10px;">尺寸规格 (Dimensions)</div>
                <div style="display:flex; gap:8px; flex-wrap:wrap;" id="m-sku-size-list">
                    <button type="button" class="m-sku-tag active" onclick="selectMSkuTag(this, 'size', '标准款 (Standard)');" style="background:#fff1f2; border:1.5px solid #111827; color:#111827; padding:6px 16px; border-radius:20px; font-size:12px; font-weight:700; cursor:pointer;">标准款 (Standard)</button>
                    <button type="button" class="m-sku-tag" onclick="selectMSkuTag(this, 'size', '豪华款 (Large)');" style="background:#f8fafc; border:1px solid #e2e8f0; color:#475569; padding:6px 16px; border-radius:20px; font-size:12px; font-weight:500; cursor:pointer;">豪华款 (Large)</button>
                    <button type="button" class="m-sku-tag" onclick="selectMSkuTag(this, 'size', '高定款 (Custom)');" style="background:#f8fafc; border:1px solid #e2e8f0; color:#475569; padding:6px 16px; border-radius:20px; font-size:12px; font-weight:500; cursor:pointer;">高定款 (Custom)</button>
                </div>
            </div>

            <!-- 购买数量 -->
            <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid #f1f5f9; margin-bottom:18px;">
                <div>
                    <div style="font-size:13px; font-weight:700; color:#1e293b;">购买数量</div>
                    <div style="font-size:11px; color:#94a3b8;">每人限购 10 件</div>
                </div>
                <div style="display:inline-flex; align-items:center; background:#f8fafc; border:1px solid #cbd5e1; border-radius:6px; padding:2px;">
                    <button type="button" onclick="var inp=document.getElementById('m-sku-qty-inp'); if(inp.value>1) inp.value--;" style="width:30px; height:28px; border:none; background:transparent; font-size:16px; font-weight:700; cursor:pointer; color:#334155;">-</button>
                    <input type="number" id="m-sku-qty-inp" value="1" min="1" max="10" readonly style="width:36px; text-align:center; border:none; background:transparent; font-size:14px; font-weight:700; color:#1e293b;">
                    <button type="button" onclick="var inp=document.getElementById('m-sku-qty-inp'); if(inp.value<10) inp.value++;" style="width:30px; height:28px; border:none; background:transparent; font-size:16px; font-weight:700; cursor:pointer; color:#334155;">+</button>
                </div>
            </div>

            <!-- 底部确认大按钮 -->
            <button type="button" id="m-sku-confirm-btn" onclick="confirmMSkuSelection();" style="width:100%; height:44px; border-radius:22px; background:var(--tp-primary); color:var(--tp-primary-text); font-size:15px; font-weight:700; border:none; cursor:pointer; box-shadow:0 4px 12px rgba(244,63,94,0.35);">
                确认
            </button>
        </div>
    </div>
</div>

<script>
var currentMSkuAction = 'cart';
var selectedMSkuColor = '经典原木';
var selectedMSkuSize = '标准款 (Standard)';
var currentMSkuProductId = 0;

function openMSkuDrawer(action, title, price, thumb, productId) {
    currentMSkuAction = action || 'cart';
    currentMSkuProductId = productId || (window.tpCurrentProductId || 0);
    if (price) document.getElementById('m-sku-price').innerText = price;
    if (thumb) document.getElementById('m-sku-thumb').src = thumb;
    
    var btn = document.getElementById('m-sku-confirm-btn');
    if (currentMSkuAction === 'buy') {
        btn.innerText = '立即结算';
    } else {
        btn.innerText = '加入购物袋';
    }
    
    var overlay = document.getElementById('tp-m-sku-overlay');
    if (overlay) {
        overlay.classList.add('active');
    }
}

function closeMSkuDrawer() {
    var overlay = document.getElementById('tp-m-sku-overlay');
    if (overlay) {
        overlay.classList.remove('active');
    }
}

function selectMSkuTag(btn, type, val) {
    var container = btn.parentElement;
    var buttons = container.getElementsByClassName('m-sku-tag');
    for (var i = 0; i < buttons.length; i++) {
        buttons[i].classList.remove('active');
    }
    btn.classList.add('active');
    
    if (type === 'color') selectedMSkuColor = val;
    if (type === 'size') selectedMSkuSize = val;
    
    var desc = document.getElementById('m-sku-selected-desc');
    if (desc) desc.innerText = selectedMSkuColor + ' / ' + selectedMSkuSize;
    
    var pdpDesc = document.getElementById('m-pdp-selected-txt');
    if (pdpDesc) pdpDesc.innerText = '已选: ' + selectedMSkuColor + ' / ' + selectedMSkuSize + ', ' + document.getElementById('m-sku-qty-inp').value + '件';
}

function confirmMSkuSelection() {
    var qty = parseInt(document.getElementById('m-sku-qty-inp').value, 10) || 1;
    closeMSkuDrawer();

    var id = currentMSkuProductId || (window.tpCurrentProductId || 0);
    var ajaxUrl = (window.tpData && window.tpData.ajaxUrl) ? window.tpData.ajaxUrl : '<?php echo esc_js( admin_url( "admin-ajax.php" ) ); ?>';
    var nonce = (window.tpData && window.tpData.nonce) ? window.tpData.nonce : '<?php echo wp_create_nonce( "tp_cart" ); ?>';

    if (id) {
        var fd = new FormData();
        fd.append('action', 'tp_add_to_cart');
        fd.append('nonce', nonce);
        fd.append('id', id);
        fd.append('qty', qty);

        fetch(ajaxUrl, {
            method: 'POST',
            body: fd,
            credentials: 'same-origin'
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success) {
                document.querySelectorAll('[data-cart-count]').forEach(function(el) { 
                    el.textContent = res.data.count; 
                    if (res.data.count > 0) el.style.display = '';
                });
                if (currentMSkuAction === 'buy') {
                    tpMToast('⚡ 正在前往结算...');
                    setTimeout(function() {
                        window.location.href = '<?php echo esc_url( home_url( "/?tp_page=checkout" ) ); ?>';
                    }, 400);
                } else {
                    tpMToast('🛍️ 已成功将 ' + qty + ' 件加入购物袋！');
                }
            } else {
                tpMToast('❌ 加购失败: ' + (res.data && res.data.msg ? res.data.msg : '请重试'));
            }
        })
        .catch(function() {
            tpMToast('❌ 网络异常，请重试');
        });
    } else {
        if (currentMSkuAction === 'buy') {
            window.location.href = '<?php echo esc_url( home_url( "/?tp_page=checkout" ) ); ?>';
        } else {
            tpMToast('🛍️ 已成功将 ' + qty + ' 件加入购物袋！');
        }
    }
}
</script>
