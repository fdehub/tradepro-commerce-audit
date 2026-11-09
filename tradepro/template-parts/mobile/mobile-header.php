<?php
/**
 * TradePro 移动端顶部吸顶搜索胶囊栏 (Dark Luxury Header)
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="tp-m-header">
    <div class="tp-m-header-icon" onclick="document.getElementById('m-search-input').focus(); tpMToast('🔍 请输入关键词进行搜索');">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2m10 0h2a2 2 0 0 1 2 2v2m0 10v2a2 2 0 0 1-2 2h-2m-10 0H5a2 2 0 0 1-2-2v-2"/><path d="M7 12h10"/></svg>
    </div>

    <!-- 搜索胶囊 -->
    <div class="tp-m-search-capsule" onclick="document.getElementById('m-search-input').focus();">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="var(--tp-primary)" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="text" id="m-search-input" placeholder="<?php echo esc_attr( tp_opt( 'tp_mobile_search_ph', '搜索您喜欢的商品...' ) ); ?>" style="border:none; background:transparent; width:100%; font-size:12px; outline:none; color:var(--tp-text, #1e293b);" onkeypress="if(event.key==='Enter' && this.value.trim()){ window.location.href='<?php echo esc_url( home_url( '/' ) ); ?>?s=' + encodeURIComponent(this.value.trim()) + '&post_type=products&view=mobile'; }">
    </div>

    <!-- 消息与客服 -->
    <div class="tp-m-header-icon" onclick="toggleLiveChat();">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <span class="tp-m-badge-dot"></span>
    </div>
</div>
