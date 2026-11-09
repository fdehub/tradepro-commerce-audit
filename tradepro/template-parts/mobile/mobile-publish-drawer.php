<?php
/**
 * TradePro 移动端发布种草笔记抽屉 (Mobile Publish Note Drawer)
 * 1:1 对标轻奢社区交互，支持真实提交保存至 WordPress 文章库
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// 动态获取推荐关联带货商品列表
$rec_products = get_posts( array(
    'post_type'      => 'products',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
) );
$rec_p = ! empty( $rec_products ) ? $rec_products[0] : null;
$rec_p_id    = $rec_p ? $rec_p->ID : 0;
$rec_p_title = $rec_p ? $rec_p->post_title : 'Hari 原木与天然砂岩艺术摆件';
$rec_p_thumb = $rec_p ? ( get_the_post_thumbnail_url( $rec_p_id, 'medium' ) ?: tp_opt( 'tp_home_hero_img' ) ) : tp_opt( 'tp_home_hero_img' );
?>
<div id="tp-m-publish-overlay" class="tp-m-drawer-overlay" onclick="closeMPublishDrawer();">
    <div class="tp-m-drawer-body" onclick="event.stopPropagation();" style="max-height:90vh;">
        <div class="tp-m-drawer-header">
            <div style="font-weight:700; font-size:16px; color:#1e293b;">✨ 发布种草笔记</div>
            <button type="button" onclick="closeMPublishDrawer();" style="background:transparent; border:none; font-size:22px; color:#94a3b8; cursor:pointer;">&times;</button>
        </div>

        <div class="tp-m-drawer-content">
            <!-- 图片上传预览区 -->
            <div style="margin-bottom:16px;">
                <div style="font-size:13px; font-weight:600; color:#334155; margin-bottom:8px;">开箱实拍 / 美图上传</div>
                <div style="display:flex; gap:10px; overflow-x:auto; padding-bottom:5px;">
                    <input type="file" id="m-pub-file-input" accept="image/*" style="display:none;" onchange="handleMPubFileChange(this);">
                    <div style="width:80px; height:80px; border-radius:10px; border:1.5px dashed #cbd5e1; background:#f8fafc; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#94a3b8; cursor:pointer; flex-shrink:0;" onclick="document.getElementById('m-pub-file-input').click();" title="选取手机相册图片">
                        <span style="font-size:24px;">➕</span>
                        <span style="font-size:10px; margin-top:2px;">添加图片</span>
                    </div>
                    <img id="m-pub-thumb" src="<?php echo esc_url( $rec_p_thumb ); ?>" style="width:80px; height:80px; border-radius:10px; object-fit:cover; border:1px solid #e2e8f0; flex-shrink:0;" alt="预览图">
                </div>
            </div>

            <!-- 标题输入 -->
            <div style="margin-bottom:14px;">
                <input type="text" id="m-pub-title" placeholder="填写标题会有更多人点赞哦~" style="width:100%; border:none; border-bottom:1px solid #e2e8f0; padding:8px 0; font-size:14px; font-weight:600; outline:none; color:#1e293b; background:transparent;">
            </div>

            <!-- 正文输入 -->
            <div style="margin-bottom:16px;">
                <textarea id="m-pub-content" placeholder="分享你的穿搭/开箱心得，让更多人种草你的同款好物..." style="width:100%; height:90px; border:none; outline:none; font-size:13px; resize:none; line-height:1.5; color:#334155; background:#f8fafc; border-radius:8px; padding:10px; box-sizing:border-box;"></textarea>
            </div>

            <!-- 核心交互：添加关联带货商品卡片 -->
            <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:10px; padding:10px 14px; display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <div style="display:flex; align-items:center; gap:8px; min-width:0;">
                    <span style="font-size:18px; flex-shrink:0;">🛍️</span>
                    <div style="min-width:0;">
                        <div style="font-size:12px; font-weight:600; color:#1e293b;">已关联带货商品</div>
                        <div style="font-size:10px; color:#2563eb; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" id="m-pub-prod-name"><?php echo esc_html( $rec_p_title ); ?> · 赚 10% 佣金</div>
                    </div>
                </div>
                <input type="hidden" id="m-pub-prod-id" value="<?php echo esc_attr( $rec_p_id ); ?>">
                <span style="font-size:12px; color:#2563eb; font-weight:600; cursor:pointer; flex-shrink:0; margin-left:8px;" onclick="cycleMPubProduct();">更换 &rsaquo;</span>
            </div>

            <!-- 话题标签 -->
            <div style="display:flex; gap:6px; flex-wrap:wrap; font-size:11px;" id="m-pub-tags">
                <span class="m-pub-tag" onclick="selectMPubTag(this);" style="background:#fff1f2; color:#e11d48; border:1px solid #fecdd3; padding:4px 10px; border-radius:12px; cursor:pointer; font-weight:600;">#好物分享</span>
                <span class="m-pub-tag" onclick="selectMPubTag(this);" style="background:#f1f5f9; color:#475569; padding:4px 10px; border-radius:12px; cursor:pointer;">#开箱评测</span>
                <span class="m-pub-tag" onclick="selectMPubTag(this);" style="background:#f1f5f9; color:#475569; padding:4px 10px; border-radius:12px; cursor:pointer;">#家居美学</span>
            </div>
        </div>

        <div class="tp-m-drawer-footer">
            <button type="button" id="m-pub-submit-btn" onclick="submitMPublishNote();" style="width:100%; height:44px; border-radius:22px; background:linear-gradient(135deg, #ec4899, #f43f5e); color:#ffffff; font-size:15px; font-weight:700; border:none; cursor:pointer; box-shadow:0 4px 12px rgba(236,72,153,0.3);">
                立即发布笔记
            </button>
        </div>
    </div>
</div>

<script>
var selectedMPubTagVal = '#好物分享';
var mPubProds = <?php echo wp_json_encode( array_values( array_map( function( $p ) {
    return array(
        'id'    => $p->ID,
        'title' => $p->post_title,
        'thumb' => get_the_post_thumbnail_url( $p->ID, 'medium' ) ?: tp_opt( 'tp_home_hero_img' ),
    );
}, $rec_products ) ) ); ?>;
var mPubProdIdx = 0;

function cycleMPubProduct() {
    if (!mPubProds || mPubProds.length <= 1) {
        tpMToast('已是精选推荐商品');
        return;
    }
    mPubProdIdx = (mPubProdIdx + 1) % mPubProds.length;
    var cur = mPubProds[mPubProdIdx];
    document.getElementById('m-pub-prod-id').value = cur.id;
    document.getElementById('m-pub-prod-name').innerText = cur.title + ' · 赚 10% 佣金';
    var thumb = document.getElementById('m-pub-thumb');
    if (thumb) thumb.src = cur.thumb;
    tpMToast('已切换关联商品：' + cur.title);
}

function handleMPubFileChange(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var thumb = document.getElementById('m-pub-thumb');
            if (thumb) {
                thumb.src = e.target.result;
            }
            tpMToast('📸 图片选取成功，已加载预览');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function openMPublishDrawer() {
    const overlay = document.getElementById('tp-m-publish-overlay');
    if (overlay) {
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeMPublishDrawer() {
    const overlay = document.getElementById('tp-m-publish-overlay');
    if (overlay) {
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
}

function selectMPubTag(el) {
    document.querySelectorAll('#m-pub-tags .m-pub-tag').forEach(function(t) {
        t.style.background = '#f1f5f9';
        t.style.color = '#475569';
        t.style.border = 'none';
        t.style.fontWeight = 'normal';
    });
    el.style.background = '#fff1f2';
    el.style.color = '#e11d48';
    el.style.border = '1px solid #fecdd3';
    el.style.fontWeight = '600';
    selectedMPubTagVal = el.innerText.trim();
}

function submitMPublishNote() {
    const title = document.getElementById('m-pub-title').value.trim() || '我超爱的轻奢好物开箱分享！';
    const content = document.getElementById('m-pub-content').value.trim();
    if (!content) {
        tpMToast('⚠️ 请填写笔记心得或评测内容');
        const cInp = document.getElementById('m-pub-content');
        if (cInp) cInp.focus();
        return;
    }
    const prodId = document.getElementById('m-pub-prod-id').value;
    const btn = document.getElementById('m-pub-submit-btn');
    if (btn && btn.disabled) return;

    if (btn) {
        btn.disabled = true;
        btn.innerText = '正在安全发布中...';
    }

    const fd = new FormData();
    fd.append('action', 'tp_publish_note');
    fd.append('title', title);
    fd.append('content', content);
    fd.append('product_id', prodId);
    fd.append('tag', selectedMPubTagVal);

    const fileInput = document.getElementById('m-pub-file-input');
    if (fileInput && fileInput.files && fileInput.files[0]) {
        fd.append('image', fileInput.files[0]);
    }

    fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
        method: 'POST',
        body: fd,
        credentials: 'same-origin'
    })
    .then(r => r.json())
    .then(res => {
        if (btn) {
            btn.disabled = false;
            btn.innerText = '立即发布笔记';
        }
        if (res.success) {
            closeMPublishDrawer();
            tpMToast('🎉 ' + (res.data && res.data.message ? res.data.message : '笔记发布成功！'));
            setTimeout(function() {
                window.location.href = '<?php echo esc_url( home_url( "/?tp_page=community" ) ); ?>';
            }, 600);
        } else {
            tpMToast('❌ ' + (res.data?.message || '发布失败，请重试'));
        }
    })
    .catch(() => {
        if (btn) {
            btn.disabled = false;
            btn.innerText = '立即发布笔记';
        }
        tpMToast('❌ 网络连接异常，发布失败，请检查网络后重试');
    });
}
</script>
