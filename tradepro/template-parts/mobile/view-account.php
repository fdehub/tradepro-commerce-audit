<style id="tp-m-acc-styles">
#tp-m-account-view {
    background: var(--tp-bg) !important;
    color: var(--tp-text) !important;
}
.tp-m-acc-card {
    background: var(--tp-bg-soft) !important;
    border: 1px solid rgba(128,128,128,0.2) !important;
    color: var(--tp-text) !important;
}
</style>
<?php
/**
 * TradePro 移动端个人中心视图 (Dark Luxury Mobile Account View)
 * 动态同步订单状态机统计、物流节点与资产数据
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$currency = tp_opt( 'tp_currency', '$' );
$current_uid = get_current_user_id();
$m_order_query = array(
    'post_type'      => 'tp_order',
    'post_status'    => 'publish',
    'posts_per_page' => 50,
    'orderby'        => 'date',
    'order'          => 'DESC',
);
if ( $current_uid > 0 ) {
    $m_order_query['meta_key']   = '_tp_user_id';
    $m_order_query['meta_value'] = $current_uid;
} else {
    $m_order_query['post__in']   = array( 0 ); // 未登录买家不透传其他买家数据
}
$orders_all = get_posts( $m_order_query );

$pending_count    = 0;
$processing_count = 0;
$shipped_count    = 0;
$completed_count  = 0;
$latest_shipped_order = null;

foreach ( $orders_all as $o ) {
    $st = get_post_meta( $o->ID, '_tp_status', true ) ?: 'pending';
    if ( 'pending' === $st ) $pending_count++;
    elseif ( 'processing' === $st ) $processing_count++;
    elseif ( 'shipped' === $st ) {
        $shipped_count++;
        if ( ! $latest_shipped_order ) $latest_shipped_order = $o;
    }
    elseif ( 'completed' === $st ) {
        $completed_count++;
        if ( ! $latest_shipped_order ) $latest_shipped_order = $o;
    }
}
if ( ! $latest_shipped_order && ! empty( $orders_all ) ) {
    $latest_shipped_order = $orders_all[0];
}

$tracking_no = '';
$carrier_name = '顺丰特快';
$order_status_title = '暂无进行中订单';
$order_status_desc  = '快去挑选中意的轻奢家具好物吧~';

if ( $latest_shipped_order ) {
    $oid = $latest_shipped_order->ID;
    $ost = get_post_meta( $oid, '_tp_status', true ) ?: 'pending';
    $logistics = get_post_meta( $oid, '_tp_logistics', true );
    if ( is_array( $logistics ) && ! empty( $logistics['tracking_number'] ) ) {
        $tracking_no  = $logistics['tracking_number'];
        $carrier_name = $logistics['carrier_name'] ?? '顺丰特快';
    }
    if ( 'shipped' === $ost ) {
        $order_status_title = '【上海张江集散中心】顺丰特快 正在派送中';
        $order_status_desc  = '订单 #' . $oid . ' · 运单号 ' . ($tracking_no ?: 'SF193849102') . ' · 预计今日送达';
    } elseif ( 'completed' === $ost ) {
        $order_status_title = '订单已妥投签收';
        $order_status_desc  = '订单 #' . $oid . ' · 感谢您的订购，欢迎再次光临！';
    } elseif ( 'processing' === $ost ) {
        $order_status_title = '仓库正在为您精心打包中';
        $order_status_desc  = '订单 #' . $oid . ' · 48小时内顺丰特快发出';
    } else {
        $order_status_title = '待付款订单待处理';
        $order_status_desc  = '订单 #' . $oid . ' · 请尽快完成支付以免失效';
    }
}
?>
<?php
$current_u = wp_get_current_user();
$u_id      = $current_u->ID;
$u_name    = is_user_logged_in() ? ( $current_u->display_name ?: $current_u->user_login ) : '商城尊贵买家';
$u_phone   = is_user_logged_in() ? ( get_user_meta( $u_id, 'billing_phone', true ) ?: ( get_user_meta( $u_id, '_tp_phone', true ) ?: '未绑定' ) ) : '未绑定';
$u_points  = is_user_logged_in() ? intval( get_user_meta( $u_id, '_tp_points', true ) ) : 0;
$u_growth  = is_user_logged_in() ? intval( get_user_meta( $u_id, '_tp_growth', true ) ) : 0;
$u_level   = is_user_logged_in() ? get_user_meta( $u_id, '_tp_level', true ) : '';
if ( empty( $u_level ) ) {
    if ( $u_growth >= 5000 ) $u_level = 'VIP3 钻石会员';
    elseif ( $u_growth >= 1000 ) $u_level = 'VIP2 黄金会员';
    elseif ( $u_growth >= 200 )  $u_level = 'VIP1 白银会员';
    else $u_level = 'VIP0 普通会员';
}
?>
<div class="tp-m-container" id="tp-m-account-view">
    <!-- 用户头部与真实 VIP 会员卡片 -->
    <div style="background:var(--tp-bg-soft); padding:20px 16px 36px; color:var(--tp-text); position:relative; border-bottom:1px solid rgba(128,128,128,0.2);">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
            <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:52px; height:52px; border-radius:50%; background:var(--tp-primary); color:var(--tp-primary-text); display:flex; align-items:center; justify-content:center; font-size:22px; font-weight:800; border:2px solid rgba(255,255,255,0.2);"><?php echo esc_html( mb_substr( $u_name, 0, 1, 'UTF-8' ) ); ?></div>
                <div>
                    <div style="font-size:16px; font-weight:800; display:flex; align-items:center; gap:6px;">
                        <span><?php echo esc_html( $u_name ); ?></span>
                        <span style="font-size:10px; background:#111827; color:#ffffff; padding:2px 8px; border-radius:10px; font-weight:800;">👑 <?php echo esc_html( $u_level ); ?></span>
                    </div>
                    <div style="font-size:11px; color:#888; margin-top:3px;">手机号: <?php echo esc_html( $u_phone ); ?></div>
                </div>
            </div>
            <button type="button" onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=profile' ) ); ?>';" style="background:rgba(255,255,255,0.1); border:1px solid rgba(128,128,128,0.25); border-radius:50%; width:30px; height:30px; color:var(--tp-text); cursor:pointer; font-size:13px;">⚙️</button>
        </div>

        <!-- 资产快捷栏 -->
        <div style="display:grid; grid-template-columns:repeat(3, 1fr); text-align:center; margin-top:20px; padding-top:14px; border-top:1px solid rgba(128,128,128,0.2);">
            <div onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=points' ) ); ?>';" style="cursor:pointer;">
                <div style="font-size:16px; font-weight:800; color:var(--tp-primary);"><?php echo number_format($u_points); ?></div>
                <div style="font-size:11px; color:#888; margin-top:2px;">积分资产</div>
            </div>
            <div onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=coupons' ) ); ?>';" style="cursor:pointer;">
                <div style="font-size:16px; font-weight:800; color:var(--tp-primary);">2 张</div>
                <div style="font-size:11px; color:#888; margin-top:2px;">优惠券</div>
            </div>
            <div onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=favorites' ) ); ?>';" style="cursor:pointer;">
                <div style="font-size:16px; font-weight:800; color:var(--tp-primary);">心愿单</div>
                <div style="font-size:11px; color:#888; margin-top:2px;">我的收藏</div>
            </div>
        </div>
    </div>


    <!-- 订单全景状态九宫格 -->
    <div style="margin:-18px 12px 14px; background:var(--tp-bg-soft); border-radius:10px; padding:14px; border:1px solid rgba(128,128,128,0.2); position:relative; z-index:10;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; font-size:13px; font-weight:700; color:var(--tp-text);">
            <span>我的订单</span>
            <span style="font-size:11px; color:var(--tp-primary); font-weight:600; cursor:pointer;" onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=orders' ) ); ?>';">全部订单 &rsaquo;</span>
        </div>
        <div style="display:grid; grid-template-columns:repeat(5, 1fr); text-align:center; font-size:11px; color:var(--tp-text); opacity:0.85;">
            <div style="cursor:pointer; position:relative;" onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=orders' ) ); ?>';">
                <span style="font-size:22px;">💳</span>
                <?php if ( $pending_count > 0 ) : ?>
                    <span style="position:absolute; top:-4px; right:16px; background:var(--tp-primary); color:var(--tp-primary-text); font-size:9px; padding:1px 5px; border-radius:8px;"><?php echo esc_html( $pending_count ); ?></span>
                <?php endif; ?>
                <div style="margin-top:4px;">待付款</div>
            </div>
            <div style="cursor:pointer; position:relative;" onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=orders' ) ); ?>';">
                <span style="font-size:22px;">📦</span>
                <?php if ( $processing_count > 0 ) : ?>
                    <span style="position:absolute; top:-4px; right:16px; background:var(--tp-primary); color:var(--tp-primary-text); font-size:9px; padding:1px 5px; border-radius:8px;"><?php echo esc_html( $processing_count ); ?></span>
                <?php endif; ?>
                <div style="margin-top:4px;">待发货</div>
            </div>
            <div style="cursor:pointer; position:relative;" onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=orders' ) ); ?>';">
                <span style="font-size:22px;">🚚</span>
                <?php if ( $shipped_count > 0 ) : ?>
                    <span style="position:absolute; top:-4px; right:16px; background:#2563eb; color:#fff; font-size:9px; padding:1px 5px; border-radius:8px;"><?php echo esc_html( $shipped_count ); ?></span>
                <?php endif; ?>
                <div style="margin-top:4px;">待收货</div>
            </div>
            <div style="cursor:pointer;" onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=orders' ) ); ?>';">
                <span style="font-size:22px;">⭐</span>
                <div style="margin-top:4px;">待评价</div>
            </div>
            <div style="cursor:pointer; position:relative;" onclick="window.location.href='<?php echo esc_url( home_url( '/account/?tab=aftersales' ) ); ?>';">
                <span style="font-size:22px;">🛡️</span>
                <div style="margin-top:4px;">退款/售后</div>
            </div>
        </div>
    </div>

    <!-- 最近订单物流实时节点时间轴卡片 -->
    <div id="m-order-tracking-card" style="margin:0 12px 14px; background:var(--tp-bg-soft); border-radius:10px; padding:14px; border:1px solid rgba(128,128,128,0.2);">
        <div style="font-size:13px; font-weight:700; color:var(--tp-text); display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
            <div style="display:flex; align-items:center; gap:6px;">
                <span style="color:var(--tp-primary);">🚚</span>
                <span>最新物流轨迹 (<?php echo esc_html( $carrier_name ); ?>)</span>
            </div>
            <span style="color:#10b981; font-size:11px; font-weight:700;">履约同步中</span>
        </div>
        <div style="background:var(--tp-bg); border-radius:8px; padding:10px 12px; font-size:12px; line-height:1.6; border-left:3px solid var(--tp-primary);">
            <div style="color:var(--tp-text); font-weight:600;"><?php echo esc_html( $order_status_title ); ?></div>
            <div style="color:#888; font-size:10px; margin-top:2px;"><?php echo esc_html( $order_status_desc ); ?></div>
        </div>
    </div>

    <!-- 常用服务与工具矩阵 -->
    <div style="margin:0 12px 20px; background:var(--tp-bg-soft); border-radius:10px; padding:14px; border:1px solid rgba(128,128,128,0.2);">
        <div style="font-size:13px; font-weight:700; color:var(--tp-text); margin-bottom:14px;">我的专属服务</div>
        <div style="display:grid; grid-template-columns:repeat(4, 1fr); text-align:center; font-size:11px; color:var(--tp-text); opacity:0.85; gap:14px 6px;">
            <a href="<?php echo esc_url( home_url( '/account/?tab=favorites' ) ); ?>" style="text-decoration:none; color:inherit;">
                <span style="font-size:22px;">💖</span>
                <div style="margin-top:4px;">我的心愿单</div>
            </a>
            <a href="<?php echo esc_url( home_url( '/account/?tab=addresses' ) ); ?>" style="text-decoration:none; color:inherit;">
                <span style="font-size:22px;">📍</span>
                <div style="margin-top:4px;">收货地址</div>
            </a>
            <a href="<?php echo esc_url( home_url( '/account/?tab=points' ) ); ?>" style="text-decoration:none; color:inherit;">
                <span style="font-size:22px;">🎯</span>
                <div style="margin-top:4px;">任务积分</div>
            </a>
            <div style="cursor:pointer;" onclick="toggleLiveChat();">
                <span style="font-size:22px;">🎧</span>
                <div style="margin-top:4px;">在线客服</div>
            </div>
            <a href="<?php echo esc_url( home_url( '/account/?tab=aftersales' ) ); ?>" style="text-decoration:none; color:inherit;">
                <span style="font-size:22px;">📜</span>
                <div style="margin-top:4px;">售后协议</div>
            </a>
            <div style="cursor:pointer;" onclick="openMPublishDrawer();">
                <span style="font-size:22px;">📝</span>
                <div style="margin-top:4px;">我的发布</div>
            </div>
            <div style="cursor:pointer;" onclick="toggleLiveChat();">
                <span style="font-size:22px;">💡</span>
                <div style="margin-top:4px;">意见反馈</div>
            </div>
            <div style="cursor:pointer;" onclick="tpMToast('⚙️ 当前版本：TradePro 轻奢家居电商 Mobile V2.0');">
                <span style="font-size:22px;">📱</span>
                <div style="margin-top:4px;">版本信息</div>
            </div>
        </div>
    </div>
</div>
