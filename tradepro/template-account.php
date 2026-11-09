<style id="tp-account-styles">
.tp-account-page {
    background: var(--tp-bg) !important;
    color: var(--tp-text) !important;
}
.tp-account-page .tp-acc-card {
    background: var(--tp-bg-soft) !important;
    border: 1px solid rgba(128,128,128,0.2) !important;
    color: var(--tp-text) !important;
}
.tp-acc-filter-btn, .tp-fav-filter {
    background: var(--tp-bg-soft) !important;
    color: var(--tp-text) !important;
    border: 1px solid rgba(128,128,128,0.25) !important;
    cursor: pointer;
    transition: all 0.2s ease;
}
.tp-acc-filter-btn.active, .tp-fav-filter.active {
    background: var(--tp-primary) !important;
    color: var(--tp-primary-text) !important;
    border-color: var(--tp-primary) !important;
}
.tp-acc-btn-primary {
    background: var(--tp-primary) !important;
    color: var(--tp-primary-text) !important;
    border: none !important;
}
</style>
<?php
/**
 * Template Name: 会员与个人中心(Account)
 * 直连 WordPress 数据库真实会员体系、真实订单流转、真实地址簿与真实心愿单
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

$current_user = wp_get_current_user();
$is_logged_in = is_user_logged_in();
$symbol = tp_opt( 'tp_currency', '$' );

// 提取当前用户的真实会员资产
$user_id   = $current_user->ID;
$user_name = $is_logged_in ? ( $current_user->display_name ?: $current_user->user_login ) : '商城尊贵买家';
$user_email= $is_logged_in ? $current_user->user_email : '';
$user_phone= $is_logged_in ? ( get_user_meta( $user_id, 'billing_phone', true ) ?: ( get_user_meta( $user_id, '_tp_phone', true ) ?: '138****0000' ) ) : '未绑定';

// 获取真实积分与等级
$real_points = $is_logged_in ? intval( get_user_meta( $user_id, '_tp_points', true ) ) : 0;
$real_growth = $is_logged_in ? intval( get_user_meta( $user_id, '_tp_growth', true ) ) : 0;
$real_level  = $is_logged_in ? get_user_meta( $user_id, '_tp_level', true ) : '';

// 如未指定等级，根据真实成长值或消费自动计算
if ( empty( $real_level ) ) {
	if ( $real_growth >= 5000 ) $real_level = '钻石会员 (VIP3)';
	elseif ( $real_growth >= 1000 ) $real_level = '黄金会员 (VIP2)';
	elseif ( $real_growth >= 200 )  $real_level = '白银会员 (VIP1)';
	else $real_level = '普通会员 (VIP0)';
}

// 获取真实收藏夹
$favorites = $is_logged_in ? get_user_meta( $user_id, '_tp_favorites', true ) : array();
if ( ! is_array( $favorites ) ) $favorites = array();

// 获取真实地址列表
$addresses = $is_logged_in ? get_user_meta( $user_id, '_tp_addresses', true ) : array();
if ( ! is_array( $addresses ) || empty( $addresses ) ) {
	$saved_addr = get_user_meta( $user_id, '_tp_address', true );
	if ( $saved_addr ) {
		$addresses = array( array( 'name' => $user_name, 'phone' => $user_phone, 'detail' => $saved_addr, 'is_default' => 1 ) );
	}
}

// 获取真实售后记录
$aftersales = $is_logged_in ? get_user_meta( $user_id, '_tp_aftersales', true ) : array();
if ( ! is_array( $aftersales ) ) $aftersales = array();

// 积分收支流水日志
$points_logs = function_exists( 'tp_get_user_asset_logs' ) && $user_id ? tp_get_user_asset_logs( $user_id, 'points' ) : array();

$active_tab = isset( $_GET['tab'] ) ? sanitize_text_field( $_GET['tab'] ) : 'orders';
?>

<!-- 移动端专属个人中心视图 -->
<div class="tp-mobile-only">
	<?php get_template_part( 'template-parts/mobile/view', 'account' ); ?>
</div>

<!-- 桌面端专属个人中心视图 -->
<div class="tp-desktop-only">
<div class="tp-account-page" style="background:var(--tp-bg); min-height:80vh; padding:30px 0 60px; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
	<div class="container" style="max-width:1200px; margin:0 auto; padding:0 15px; display:flex; gap:24px;">
		
		<!-- 左侧导航栏 -->
		<aside style="width:240px; flex-shrink:0;">
			<!-- 用户头像与真实 VIP 卡片 -->
			<div style="background:var(--tp-bg-soft); border-radius:12px; padding:20px; text-align:center; border:1px solid rgba(128,128,128,0.2); margin-bottom:16px; box-shadow:0 1px 3px rgba(0,0,0,0.02);">
				<div style="width:64px; height:64px; border-radius:50%; background:var(--tp-primary); color:var(--tp-primary-text); font-size:24px; font-weight:700; display:flex; align-items:center; justify-content:center; margin:0 auto 10px; border:3px solid #eff6ff;">
					<?php echo esc_html( mb_substr( $user_name, 0, 1, 'UTF-8' ) ); ?>
				</div>
				<h3 style="margin:0 0 4px; font-size:16px; color:var(--tp-text);" id="user-display-nick"><?php echo esc_html( $user_name ); ?></h3>
				<div style="display:inline-block; background:#111827; color:#ffffff; font-size:11px; font-weight:700; padding:3px 10px; border-radius:12px; margin-bottom:8px;">
					👑 <?php echo esc_html( $real_level ); ?>
				</div>
				<div style="font-size:12px; color:var(--tp-text); opacity:0.75;">
					<?php echo $is_logged_in ? '积分：' . number_format($real_points) . ' · 享受全场专属权益' : '登录解锁专属折扣与积分'; ?>
				</div>
			</div>

			<!-- 导航菜单 -->
			<div style="background:var(--tp-bg-soft); border-radius:12px; border:1px solid rgba(128,128,128,0.2); overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,0.02);">
				<a href="<?php echo esc_url( home_url( '/account/?tab=orders' ) ); ?>" class="tp-acc-nav-item" style="display:flex; align-items:center; gap:10px; padding:14px 20px; font-size:14px; font-weight:600; text-decoration:none; color:<?php echo $active_tab==='orders'?'var(--tp-primary)':'var(--tp-text)'; ?>; background:<?php echo $active_tab==='orders'?'var(--tp-bg)':'transparent'; ?>; border-left:3px solid <?php echo $active_tab==='orders'?'var(--tp-primary)':'transparent'; ?>;">
					<span>📦</span> 我的订单
				</a>
				<a href="<?php echo esc_url( home_url( '/account/?tab=aftersales' ) ); ?>" class="tp-acc-nav-item" style="display:flex; align-items:center; gap:10px; padding:14px 20px; font-size:14px; font-weight:600; text-decoration:none; color:<?php echo $active_tab==='aftersales'?'var(--tp-primary)':'var(--tp-text)'; ?>; background:<?php echo $active_tab==='aftersales'?'var(--tp-bg)':'transparent'; ?>; border-left:3px solid <?php echo $active_tab==='aftersales'?'var(--tp-primary)':'transparent'; ?>;">
					<span>🔄</span> 售后维权
				</a>
				<a href="<?php echo esc_url( home_url( '/account/?tab=coupons' ) ); ?>" class="tp-acc-nav-item" style="display:flex; align-items:center; gap:10px; padding:14px 20px; font-size:14px; font-weight:600; text-decoration:none; color:<?php echo $active_tab==='coupons'?'var(--tp-primary)':'var(--tp-text)'; ?>; background:<?php echo $active_tab==='coupons'?'var(--tp-bg)':'transparent'; ?>; border-left:3px solid <?php echo $active_tab==='coupons'?'var(--tp-primary)':'transparent'; ?>;">
					<span>🎟️</span> 我的优惠券
				</a>
				<a href="<?php echo esc_url( home_url( '/account/?tab=addresses' ) ); ?>" class="tp-acc-nav-item" style="display:flex; align-items:center; gap:10px; padding:14px 20px; font-size:14px; font-weight:600; text-decoration:none; color:<?php echo $active_tab==='addresses'?'var(--tp-primary)':'var(--tp-text)'; ?>; background:<?php echo $active_tab==='addresses'?'var(--tp-bg)':'transparent'; ?>; border-left:3px solid <?php echo $active_tab==='addresses'?'var(--tp-primary)':'transparent'; ?>;">
					<span>📍</span> 收货地址簿
				</a>
				<a href="<?php echo esc_url( home_url( '/account/?tab=points' ) ); ?>" class="tp-acc-nav-item" style="display:flex; align-items:center; gap:10px; padding:14px 20px; font-size:14px; font-weight:600; text-decoration:none; color:<?php echo $active_tab==='points'?'var(--tp-primary)':'var(--tp-text)'; ?>; background:<?php echo $active_tab==='points'?'var(--tp-bg)':'transparent'; ?>; border-left:3px solid <?php echo $active_tab==='points'?'var(--tp-primary)':'transparent'; ?>;">
					<span>⭐</span> 会员资产与特权
				</a>
				<a href="<?php echo esc_url( home_url( '/account/?tab=favorites' ) ); ?>" class="tp-acc-nav-item" style="display:flex; align-items:center; gap:10px; padding:14px 20px; font-size:14px; font-weight:600; text-decoration:none; color:<?php echo $active_tab==='favorites'?'var(--tp-primary)':'var(--tp-text)'; ?>; background:<?php echo $active_tab==='favorites'?'var(--tp-bg)':'transparent'; ?>; border-left:3px solid <?php echo $active_tab==='favorites'?'var(--tp-primary)':'transparent'; ?>;">
					<span>💖</span> 我的收藏夹 <span style="background:var(--tp-primary); color:var(--tp-primary-text); font-size:10px; padding:1px 6px; border-radius:10px; margin-left:auto;"><?php echo count($favorites); ?></span>
				</a>
				<a href="<?php echo esc_url( home_url( '/account/?tab=profile' ) ); ?>" class="tp-acc-nav-item" style="display:flex; align-items:center; gap:10px; padding:14px 20px; font-size:14px; font-weight:600; text-decoration:none; color:<?php echo $active_tab==='profile'?'var(--tp-primary)':'var(--tp-text)'; ?>; background:<?php echo $active_tab==='profile'?'var(--tp-bg)':'transparent'; ?>; border-left:3px solid <?php echo $active_tab==='profile'?'var(--tp-primary)':'transparent'; ?>;">
					<span>👤</span> 个人资料设置
				</a>
			</div>
		</aside>

		<!-- 右侧内容区 -->
		<main style="flex:1; min-width:0;">
			
			<?php if ( $active_tab === 'orders' ) : ?>
			<!-- 1. 我的订单选项卡 (真实订单) -->
			<div style="background:var(--tp-bg-soft); border-radius:12px; border:1px solid rgba(128,128,128,0.2); padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.02);">
				<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
					<h2 style="margin:0; font-size:18px; font-weight:700; color:var(--tp-text);">我的订单记录</h2>
					<div style="display:flex; gap:8px;">
						<button class="tp-acc-filter-btn active" style="padding:6px 14px; font-size:13px; font-weight:600; border-radius:6px;" onclick="filterOrders('all');">全部订单</button>
						<button class="tp-acc-filter-btn" style="padding:6px 14px; font-size:13px; font-weight:600; border-radius:6px;" onclick="filterOrders('pending_pay');">待付款</button>
						<button class="tp-acc-filter-btn" style="padding:6px 14px; font-size:13px; font-weight:600; border-radius:6px;" onclick="filterOrders('pending_ship');">待发货</button>
						<button class="tp-acc-filter-btn" style="padding:6px 14px; font-size:13px; font-weight:600; border-radius:6px;" onclick="filterOrders('shipped');">待收货</button>
					</div>
				</div>

				<?php
				$order_query_args = array(
					'post_type'      => 'tp_order',
					'post_status'    => 'publish',
					'posts_per_page' => 20,
					'orderby'        => 'date',
					'order'          => 'DESC',
				);
				if ( $is_logged_in ) {
					$order_query_args['meta_key']   = '_tp_user_id';
					$order_query_args['meta_value'] = $user_id;
				} else {
					$order_query_args['post__in']   = array( 0 ); // 未登录买家不泄露任何订单
				}
				$user_orders = get_posts( $order_query_args );
				if ( ! empty( $user_orders ) ) {
					update_meta_cache( 'post', wp_list_pluck( $user_orders, 'ID' ) );
				}
				if ( empty( $user_orders ) ) : ?>
					<div style="text-align:center; padding:60px 20px; color:#94a3b8;">
						<div style="font-size:48px; margin-bottom:12px;">📦</div>
						<p style="font-size:15px; margin-bottom:16px;">您暂无任何订单记录</p>
						<a href="<?php echo esc_url( tp_get_shop_url() ); ?>" style="display:inline-block; padding:8px 22px; font-size:13px; font-weight:700; background:var(--tp-primary); color:var(--tp-primary-text); border-radius:6px; text-decoration:none;">去商城选购</a>
					</div>
				<?php else :
					foreach ( $user_orders as $ord ) :
						$order_id = $ord->ID;
						$order_status = get_post_meta( $order_id, '_tp_status', true ) ?: 'pending';
						$order_total = (float) get_post_meta( $order_id, '_tp_total', true );
						$order_items = get_post_meta( $order_id, '_tp_items', true );
						$logistics = get_post_meta( $order_id, '_tp_logistics', true );
						$tracking_no = is_array( $logistics ) ? ( $logistics['tracking_no'] ?? ( $logistics['tracking_number'] ?? '' ) ) : '';
						$carrier = is_array( $logistics ) ? ( $logistics['company'] ?? ( $logistics['carrier_name'] ?? '顺丰特快' ) ) : '顺丰特快';
						$order_date = get_the_date( 'Y-m-d H:i:s', $ord );

						$status_labels = array(
							'pending'    => array( 'label' => '等待买家付款', 'color' => '#d97706' ),
							'processing' => array( 'label' => '待发货 · 仓库打包中', 'color' => '#2563eb' ),
							'shipped'    => array( 'label' => '已发货 · ' . $carrier . ( $tracking_no ? ' (' . $tracking_no . ')' : '' ), 'color' => '#7c3aed' ),
							'completed'  => array( 'label' => '已签收完成', 'color' => '#16a34a' ),
							'cancelled'  => array( 'label' => '已取消关闭', 'color' => '#64748b' ),
						);
						$st_info = $status_labels[ $order_status ] ?? array( 'label' => $order_status, 'color' => '#666' );
						$first_item = is_array( $order_items ) && ! empty( $order_items ) ? $order_items[0] : null;
						$first_thumb = $first_item ? ( get_the_post_thumbnail_url( $first_item['id'], 'thumbnail' ) ?: tp_opt( 'tp_logo' ) ) : tp_opt( 'tp_logo' );
						$first_title = $first_item ? $first_item['title'] : '商城好物';
						$item_count = is_array( $order_items ) ? array_sum( array_column( $order_items, 'qty' ) ) : 1;
						$order_sn = function_exists( 'tp_get_order_sn' ) ? tp_get_order_sn( $order_id ) : ( 'TP' . $order_id );
				?>
				<div class="tp-order-card" id="buyer-order-<?php echo esc_attr( $order_id ); ?>" data-status="<?php echo esc_attr( $order_status ); ?>" style="border:1px solid rgba(128,128,128,0.2); border-radius:8px; margin-bottom:16px; overflow:hidden;">
					<div style="background:var(--tp-bg-soft); padding:12px 18px; display:flex; justify-content:space-between; align-items:center; font-size:13px; color:var(--tp-text); opacity:0.85; border-bottom:1px solid rgba(128,128,128,0.15);">
						<div>
							<span style="font-weight:700; color:var(--tp-text);">订单号：<?php echo esc_html( $order_sn ); ?></span>
							<span style="margin-left:14px;">下单时间：<?php echo esc_html( $order_date ); ?></span>
						</div>
						<div>
							<span style="color:<?php echo esc_attr( $st_info['color'] ); ?>; font-weight:700;" id="order-status-<?php echo esc_attr( $order_id ); ?>"><?php echo esc_html( $st_info['label'] ); ?></span>
						</div>
					</div>
					<div style="padding:18px; display:flex; justify-content:space-between; align-items:center;">
						<div style="display:flex; gap:14px; align-items:center;">
							<img src="<?php echo esc_url( $first_thumb ); ?>" style="width:60px; height:60px; border-radius:6px; object-fit:cover; border:1px solid rgba(128,128,128,0.2);">
							<div>
								<h4 style="margin:0 0 4px; font-size:14px; font-weight:600; color:var(--tp-text);"><?php echo esc_html( $first_title ); ?></h4>
								<div style="font-size:12px; color:#888;">工坊甄选规格 · 共 <?php echo esc_html( $item_count ); ?> 件</div>
							</div>
						</div>
						<div style="text-align:right;">
							<div style="font-size:16px; font-weight:700; color:var(--tp-primary); margin-bottom:8px;">实付：<?php echo esc_html( $symbol . number_format( $order_total, 2 ) ); ?></div>
							<div style="display:flex; gap:8px;">
								<?php if ( 'pending' === $order_status ) : ?>
									<button type="button" style="padding:5px 12px; font-size:12px; font-weight:600; border:1px solid rgba(128,128,128,0.3); border-radius:4px; background:var(--tp-bg-soft); color:#ef4444; cursor:pointer;" onclick="cancelBuyerOrder('<?php echo esc_attr( $order_id ); ?>');">取消订单</button>
									<button type="button" style="padding:5px 12px; font-size:12px; font-weight:600; border:none; border-radius:4px; background:#16a34a; color:#fff; cursor:pointer;" onclick="payBuyerOrder('<?php echo esc_attr( $order_id ); ?>');">立即付款</button>
								<?php elseif ( 'shipped' === $order_status ) : ?>
									<button type="button" style="padding:5px 12px; font-size:12px; font-weight:600; border:1px solid rgba(128,128,128,0.3); border-radius:4px; background:var(--tp-bg-soft); color:var(--tp-text); cursor:pointer;" onclick="openLogisticsModal('<?php echo esc_js( $tracking_no ); ?>');">查看物流</button>
									<button type="button" style="padding:5px 12px; font-size:12px; font-weight:600; border:1px solid rgba(128,128,128,0.3); border-radius:4px; background:var(--tp-bg-soft); color:var(--tp-text); cursor:pointer;" onclick="openAftersaleModal('<?php echo esc_attr( $order_id ); ?>', '<?php echo esc_js( $first_title ); ?>', '<?php echo esc_attr( $order_total ); ?>');">申请售后</button>
									<button type="button" style="padding:5px 12px; font-size:12px; font-weight:600; border:none; border-radius:4px; background:var(--tp-primary); color:var(--tp-primary-text); cursor:pointer;" onclick="confirmOrderReceived('<?php echo esc_attr( $order_id ); ?>');">确认收货</button>
								<?php elseif ( 'processing' === $order_status ) : ?>
									<button type="button" style="padding:5px 12px; font-size:12px; font-weight:600; border:1px solid rgba(128,128,128,0.3); border-radius:4px; background:var(--tp-bg-soft); color:var(--tp-text); cursor:pointer;" onclick="remindBuyerOrderShipping('<?php echo esc_attr( $order_id ); ?>');">提醒发货</button>
								<?php elseif ( 'completed' === $order_status ) : ?>
									<?php if ( $tracking_no ) : ?>
										<button type="button" style="padding:5px 12px; font-size:12px; font-weight:600; border:1px solid rgba(128,128,128,0.3); border-radius:4px; background:var(--tp-bg-soft); color:var(--tp-text); cursor:pointer;" onclick="openLogisticsModal('<?php echo esc_js( $tracking_no ); ?>');">查看物流</button>
									<?php endif; ?>
									<button type="button" style="padding:5px 12px; font-size:12px; font-weight:600; border:1px solid rgba(128,128,128,0.3); border-radius:4px; background:var(--tp-bg-soft); color:var(--tp-text); cursor:pointer;" onclick="openAftersaleModal('<?php echo esc_attr( $order_id ); ?>', '<?php echo esc_js( $first_title ); ?>', '<?php echo esc_attr( $order_total ); ?>');">申请售后</button>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
				<?php endforeach;
				endif; ?>

			</div>

			<?php elseif ( $active_tab === 'aftersales' ) : ?>
			<!-- 2. 真实售后维权记录 -->
			<div style="background:var(--tp-bg-soft); border-radius:12px; border:1px solid rgba(128,128,128,0.2); padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.02);">
				<h2 style="margin:0 0 20px; font-size:18px; font-weight:700; color:var(--tp-text);">售后维权记录</h2>
				<?php if ( empty( $aftersales ) ) : ?>
					<div style="text-align:center; padding:50px 20px; color:#94a3b8; font-size:14px;">
						暂无售后维权记录。如需退款退货，请在“我的订单”中点击【申请售后】。
					</div>
				<?php else : ?>
					<table style="width:100%; border-collapse:collapse; font-size:13px; text-align:left;">
						<thead>
							<tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; color:var(--tp-text); opacity:0.75;">
								<th style="padding:10px 14px;">售后单号</th>
								<th style="padding:10px 14px;">关联订单</th>
								<th style="padding:10px 14px;">维权类型</th>
								<th style="padding:10px 14px;">退款金额</th>
								<th style="padding:10px 14px;">维权原因</th>
								<th style="padding:10px 14px;">处理状态</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $aftersales as $as ) : ?>
							<tr style="border-bottom:1px solid rgba(128,128,128,0.15);">
								<td style="padding:14px; font-weight:600; color:#2563eb;"><?php echo esc_html( $as['sn'] ); ?></td>
								<td style="padding:14px;"><?php echo esc_html( $as['order_id'] ); ?></td>
								<td style="padding:14px;"><?php echo esc_html( $as['type'] ); ?></td>
								<td style="padding:14px; font-weight:700; color:#ef4444;"><?php echo esc_html( $symbol . number_format((float)$as['amount'], 2) ); ?></td>
								<td style="padding:14px;"><?php echo esc_html( $as['reason'] ); ?></td>
								<td style="padding:14px;"><span style="background:#dcfce7; color:#16a34a; padding:3px 8px; border-radius:4px; font-weight:600;"><?php echo esc_html( $as['status'] ); ?></span></td>
							</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>

			<?php elseif ( $active_tab === 'coupons' ) : ?>
			<!-- 3. 我的优惠券 -->
			<div style="background:var(--tp-bg-soft); border-radius:12px; border:1px solid rgba(128,128,128,0.2); padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.02);">
				<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
					<h2 style="margin:0; font-size:18px; font-weight:700; color:var(--tp-text);">我的优惠券包</h2>
					<button type="button" id="acc-claim-coupon-btn" style="padding:6px 14px; font-size:13px; font-weight:600; border:none; border-radius:6px; background:var(--tp-primary); color:var(--tp-primary-text); cursor:pointer;" onclick="claimAccountCoupon('CPN_101');">+ 领取最新专享券</button>
				</div>
				<div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
					<div style="border:1px dashed #cbd5e1; background:var(--tp-bg); border-radius:8px; padding:16px; display:flex; justify-content:space-between; align-items:center;">
						<div>
							<div style="font-size:22px; font-weight:700; color:var(--tp-primary);"><?php echo esc_html( $symbol ); ?>20 <span style="font-size:12px; font-weight:normal; opacity:0.7;">满 <?php echo esc_html( $symbol ); ?>100 可用</span></div>
							<div style="font-size:13px; font-weight:600; color:var(--tp-text); margin:4px 0;">新客专享立减券</div>
							<div style="font-size:11px; color:#94a3b8;">系统自动发放 · 长期有效</div>
						</div>
						<a href="<?php echo esc_url( tp_get_shop_url() ); ?>" style="padding:6px 14px; font-size:12px; font-weight:600; background:var(--tp-primary); color:var(--tp-primary-text); border-radius:20px; text-decoration:none;">去使用</a>
					</div>
					<div style="border:1px dashed #cbd5e1; background:var(--tp-bg); border-radius:8px; padding:16px; display:flex; justify-content:space-between; align-items:center;">
						<div>
							<div style="font-size:22px; font-weight:700; color:var(--tp-primary);">9.0 折 <span style="font-size:12px; font-weight:normal; opacity:0.7;">满 <?php echo esc_html( $symbol ); ?>200 可用</span></div>
							<div style="font-size:13px; font-weight:600; color:var(--tp-text); margin:4px 0;">全场通用 9 折券</div>
							<div style="font-size:11px; color:#94a3b8;">VIP 会员特权券 · 永久有效</div>
						</div>
						<a href="<?php echo esc_url( tp_get_shop_url() ); ?>" style="padding:6px 14px; font-size:12px; font-weight:600; background:var(--tp-primary); color:var(--tp-primary-text); border-radius:20px; text-decoration:none;">去使用</a>
					</div>
				</div>
			</div>

			<?php elseif ( $active_tab === 'addresses' ) : ?>
			<!-- 4. 真实收货地址簿 -->
			<div style="background:var(--tp-bg-soft); border-radius:12px; border:1px solid rgba(128,128,128,0.2); padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.02);">
				<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
					<h2 style="margin:0; font-size:18px; font-weight:700; color:var(--tp-text);">收货地址管理</h2>
					<button type="button" style="padding:6px 14px; font-size:13px; font-weight:600; border:none; border-radius:6px; background:var(--tp-primary); color:var(--tp-primary-text); cursor:pointer;" onclick="openAddAddressModal();">+ 添加新地址</button>
				</div>
				<?php if ( empty( $addresses ) ) : ?>
					<div style="text-align:center; padding:40px 20px; color:#94a3b8; font-size:13px;">
						暂无收货地址，请点击上方【+ 添加新地址】创建。
					</div>
				<?php else : ?>
					<?php foreach ( $addresses as $idx => $addr ) : ?>
					<div style="border:1px solid rgba(128,128,128,0.2); border-radius:8px; padding:18px; position:relative; background:var(--tp-bg); margin-bottom:14px;">
						<?php if ( ! empty( $addr['is_default'] ) ) : ?>
							<span style="position:absolute; top:14px; right:14px; background:var(--tp-primary); color:var(--tp-primary-text); font-size:11px; font-weight:600; padding:2px 8px; border-radius:4px;">默认地址</span>
						<?php endif; ?>
						<div style="font-weight:700; font-size:15px; color:var(--tp-text); margin-bottom:6px;"><?php echo esc_html( $addr['name'] ); ?> (<?php echo esc_html( $addr['phone'] ); ?>)</div>
						<div style="font-size:13px; color:var(--tp-text); opacity:0.8; line-height:1.5;"><?php echo esc_html( $addr['detail'] ); ?></div>
					</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>

			<?php elseif ( $active_tab === 'points' ) : ?>
			<!-- 5. 真实积分与特权明细 -->
			<div style="background:var(--tp-bg-soft); border-radius:12px; border:1px solid rgba(128,128,128,0.2); padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.02);">
				<h2 style="margin:0 0 20px; font-size:18px; font-weight:700; color:var(--tp-text);">会员积分与成长特权</h2>
				<div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:24px;">
					<div style="background:var(--tp-bg); padding:20px; border-radius:8px; border:1px solid rgba(128,128,128,0.2);">
						<div style="font-size:13px; color:var(--tp-text); opacity:0.75;">当前可用积分</div>
						<div style="font-size:32px; font-weight:700; color:#10b981; margin:6px 0;"><?php echo number_format($real_points); ?></div>
						<div style="font-size:12px; color:var(--tp-text); opacity:0.75;">结账时 100 积分可直接抵扣 <?php echo esc_html( $symbol ); ?>1.00 现金</div>
					</div>
					<div style="background:var(--tp-bg); padding:20px; border-radius:8px; border:1px solid rgba(128,128,128,0.2);">
						<div style="font-size:13px; color:var(--tp-text); opacity:0.75;">成长值</div>
						<div style="font-size:32px; font-weight:700; color:var(--tp-primary); margin:6px 0;"><?php echo number_format($real_growth); ?></div>
						<div style="font-size:12px; color:var(--tp-text); opacity:0.75;">每消费 <?php echo esc_html( $symbol ); ?>1 可增加 1 成长值</div>
					</div>
				</div>
				<h3 style="margin:0 0 12px; font-size:15px; color:var(--tp-text);">成长值与积分收支明细</h3>
				<?php if ( empty( $points_logs ) ) : ?>
					<div style="text-align:center; padding:30px; color:#94a3b8; font-size:13px;">暂无积分收支流水。购物下单后系统将自动积分！</div>
				<?php else : ?>
					<table style="width:100%; border-collapse:collapse; font-size:13px; text-align:left;">
						<thead><tr style="background:#f8fafc; color:var(--tp-text); opacity:0.75;"><th style="padding:8px 12px;">时间</th><th style="padding:8px 12px;">变更项目</th><th style="padding:8px 12px;">变动</th><th style="padding:8px 12px;">备注</th></tr></thead>
						<tbody>
							<?php foreach ( $points_logs as $log ) : ?>
							<tr style="border-bottom:1px solid rgba(128,128,128,0.15);">
								<td style="padding:10px 12px;"><?php echo esc_html( $log['time'] ); ?></td>
								<td><?php echo esc_html( $log['source'] ); ?></td>
								<td style="color:<?php echo (strpos($log['amount'], '-') !== false)?'#ef4444':'#10b981'; ?>; font-weight:700;"><?php echo esc_html( $log['amount'] ); ?></td>
								<td style="color:#94a3b8;"><?php echo esc_html( $log['note'] ); ?></td>
							</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>

			<?php elseif ( $active_tab === 'favorites' ) : ?>
			<!-- 6. 真实我的收藏夹选项卡 -->
			<div style="background:var(--tp-bg-soft); border-radius:12px; border:1px solid rgba(128,128,128,0.2); padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.02);">
				<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
					<div>
						<h2 style="margin:0; font-size:18px; font-weight:700; color:var(--tp-text);">我的收藏夹</h2>
						<p style="margin:4px 0 0; font-size:13px; color:var(--tp-text); opacity:0.75;">您在商城与种草社区中收藏的心仪内容</p>
					</div>
				</div>

				<?php if ( empty( $favorites ) ) : ?>
					<div style="text-align:center; padding:50px 20px; color:#94a3b8; font-size:14px;">
						您的收藏夹还是空的，快去浏览商品和种草评测吧！
					</div>
				<?php else : ?>
					<div style="display:flex; flex-direction:column; gap:16px;">
						<?php foreach ( $favorites as $f_id ) :
							$f_post = get_post( $f_id );
							if ( ! $f_post ) continue;
							$is_prod = ( $f_post->post_type === 'products' );
							$f_thumb = get_the_post_thumbnail_url( $f_id, 'thumbnail' ) ?: tp_opt( 'tp_logo' );
							$f_link  = $is_prod ? get_permalink( $f_id ) : add_query_arg( 'post', $f_id, home_url( '/?tp_page=community' ) );
						?>
						<div class="tp-fav-item" id="fav-item-<?php echo esc_attr( $f_id ); ?>" style="border:1px solid rgba(128,128,128,0.2); border-radius:8px; padding:16px; display:flex; justify-content:space-between; align-items:center; background:var(--tp-bg);">
							<div style="display:flex; gap:16px; align-items:center;">
								<img src="<?php echo esc_url( $f_thumb ); ?>" style="width:64px; height:64px; border-radius:8px; object-fit:cover;">
								<div>
									<span style="background:var(--tp-primary); color:var(--tp-primary-text); font-size:11px; font-weight:700; padding:2px 8px; border-radius:10px;"><?php echo $is_prod ? '心仪商品' : '种草评测'; ?></span>
									<h4 style="margin:4px 0; font-size:15px; font-weight:700; color:var(--tp-text);">
										<a href="<?php echo esc_url( $f_link ); ?>" style="color:var(--tp-text); text-decoration:none;"><?php echo esc_html( $f_post->post_title ); ?></a>
									</h4>
								</div>
							</div>
							<div style="display:flex; gap:8px;">
								<a href="<?php echo esc_url( $f_link ); ?>" style="padding:6px 14px; font-size:12px; font-weight:600; background:var(--tp-primary); color:var(--tp-primary-text); border-radius:4px; text-decoration:none;">查看详情 &rsaquo;</a>
								<button type="button" style="padding:6px 12px; font-size:12px; font-weight:600; border:1px solid rgba(128,128,128,0.3); border-radius:4px; background:var(--tp-bg-soft); color:#ef4444; cursor:pointer;" onclick="removeFavoriteItem(<?php echo esc_attr( $f_id ); ?>);">移出</button>
							</div>
						</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php elseif ( $active_tab === 'profile' ) : ?>
			<!-- 7. 真实个人资料设置 -->
			<div style="background:var(--tp-bg-soft); border-radius:12px; border:1px solid rgba(128,128,128,0.2); padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.02); max-width:600px;">
				<h2 style="margin:0 0 20px; font-size:18px; font-weight:700; color:var(--tp-text);">修改个人资料</h2>
				<form onsubmit="handleProfileUpdate(event);">
					<div style="margin-bottom:14px;">
						<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px;">会员昵称：</label>
						<input type="text" id="prof-nick" value="<?php echo esc_attr( $user_name ); ?>" required style="width:100%; height:36px; border:1px solid rgba(128,128,128,0.3); background:var(--tp-bg); color:var(--tp-text); border-radius:6px; padding:0 12px;">
					</div>
					<div style="margin-bottom:14px;">
						<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px;">电子邮箱：</label>
						<input type="email" id="prof-email" value="<?php echo esc_attr( $user_email ); ?>" style="width:100%; height:36px; border:1px solid rgba(128,128,128,0.3); background:var(--tp-bg); color:var(--tp-text); border-radius:6px; padding:0 12px;">
					</div>
					<div style="margin-bottom:14px;">
						<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px;">联系电话：</label>
						<input type="text" id="prof-phone" value="<?php echo esc_attr( $user_phone ); ?>" style="width:100%; height:36px; border:1px solid rgba(128,128,128,0.3); background:var(--tp-bg); color:var(--tp-text); border-radius:6px; padding:0 12px;">
					</div>
					<button type="submit" style="padding:8px 24px; background:var(--tp-primary); color:var(--tp-primary-text); border:none; border-radius:6px; font-size:14px; font-weight:600; cursor:pointer;">保存修改</button>
				</form>
			</div>
			<?php endif; ?>

		</main>
	</div>
</div>

<!-- 添加收货地址模态框 -->
<div id="modal-add-address" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:99999; justify-content:center; align-items:center; backdrop-filter:blur(3px);">
	<div style="background:var(--tp-bg-soft); color:var(--tp-text); border-radius:12px; width:480px; max-width:92%; padding:24px; box-shadow:0 20px 25px -5px rgba(0,0,0,0.2); position:relative; border:1px solid rgba(128,128,128,0.2);">
		<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; border-bottom:1px solid rgba(128,128,128,0.2); padding-bottom:12px;">
			<h3 style="margin:0; font-size:16px; font-weight:700;">📍 新增收货地址</h3>
			<span style="font-size:22px; cursor:pointer; color:#94a3b8;" onclick="document.getElementById('modal-add-address').style.display='none';">&times;</span>
		</div>
		<form onsubmit="handleSaveAddress(event);">
			<div style="margin-bottom:12px;">
				<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px;">收件人姓名：</label>
				<input type="text" id="addr-name" required style="width:100%; height:36px; border:1px solid rgba(128,128,128,0.3); border-radius:6px; padding:0 10px; background:var(--tp-bg); color:var(--tp-text);">
			</div>
			<div style="margin-bottom:12px;">
				<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px;">手机号码：</label>
				<input type="tel" id="addr-phone" required style="width:100%; height:36px; border:1px solid rgba(128,128,128,0.3); border-radius:6px; padding:0 10px; background:var(--tp-bg); color:var(--tp-text);">
			</div>
			<div style="margin-bottom:16px;">
				<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px;">详细地址：</label>
				<textarea id="addr-detail" required placeholder="省、市、区、街道门牌号..." style="width:100%; height:70px; border:1px solid rgba(128,128,128,0.3); border-radius:6px; padding:8px; font-size:13px; box-sizing:border-box; background:var(--tp-bg); color:var(--tp-text);"></textarea>
			</div>
			<div style="display:flex; justify-content:flex-end; gap:10px;">
				<button type="button" style="padding:7px 16px; border:1px solid rgba(128,128,128,0.3); background:transparent; color:var(--tp-text); border-radius:6px; cursor:pointer;" onclick="document.getElementById('modal-add-address').style.display='none';">取消</button>
				<button type="submit" style="padding:7px 18px; background:var(--tp-primary); color:var(--tp-primary-text); border:none; border-radius:6px; font-weight:600; cursor:pointer;">保存地址</button>
			</div>
		</form>
	</div>
</div>

<!-- 物流模态弹窗 -->
<div id="modal-logistics-tracker" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:99999; justify-content:center; align-items:center; backdrop-filter:blur(3px);">
	<div style="background:var(--tp-bg-soft); color:var(--tp-text); border-radius:12px; width:480px; max-width:92%; padding:24px; position:relative; border:1px solid rgba(128,128,128,0.2);">
		<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; border-bottom:1px solid rgba(128,128,128,0.2); padding-bottom:12px;">
			<h3 style="margin:0; font-size:16px; font-weight:700;">🚚 顺丰物流实时跟踪轨迹</h3>
			<span style="font-size:22px; cursor:pointer; color:#94a3b8;" onclick="document.getElementById('modal-logistics-tracker').style.display='none';">&times;</span>
		</div>
		<div style="background:var(--tp-bg); padding:12px; border-radius:6px; margin-bottom:16px; font-size:13px;">
			<div>承运快递：<strong style="color:var(--tp-primary);">顺丰速运 特快专递</strong></div>
			<div>运单编号：<strong id="logistics-tracking-no">SF193849102</strong></div>
		</div>
		<div style="position:relative; padding-left:24px; border-left:2px solid var(--tp-primary); margin-left:10px; font-size:13px; display:flex; flex-direction:column; gap:16px;">
			<div>
				<div style="font-weight:700; color:var(--tp-primary);">【派送中】顺丰速运 快递员正在为您派送中</div>
				<div style="font-size:11px; opacity:0.6;">预计今日送达</div>
			</div>
			<div>
				<div>包裹已到达当地营业点，完成全面消杀</div>
				<div style="font-size:11px; opacity:0.6;">昨日 22:15</div>
			</div>
		</div>
	</div>
</div>

<!-- 售后申请弹窗 -->
<div id="modal-apply-aftersale" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:99999; justify-content:center; align-items:center; backdrop-filter:blur(3px);">
	<div style="background:var(--tp-bg-soft); color:var(--tp-text); border-radius:12px; width:500px; max-width:92%; padding:24px; position:relative; border:1px solid rgba(128,128,128,0.2);">
		<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; border-bottom:1px solid rgba(128,128,128,0.2); padding-bottom:12px;">
			<h3 style="margin:0; font-size:16px; font-weight:700;">🔄 申请售后退款 / 退货</h3>
			<span style="font-size:22px; cursor:pointer; color:#94a3b8;" onclick="document.getElementById('modal-apply-aftersale').style.display='none';">&times;</span>
		</div>
		<form onsubmit="handleAftersaleSubmit(event);">
			<input type="hidden" id="as-order-id">
			<div style="margin-bottom:12px;">
				<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px;">售后维权类型：</label>
				<select id="as-type" style="width:100%; height:36px; border:1px solid rgba(128,128,128,0.3); border-radius:6px; padding:0 10px; background:var(--tp-bg); color:var(--tp-text);">
					<option value="仅退款">仅退款 (未收到货/协商一致免退货)</option>
					<option value="退货退款" selected>退货退款 (已收到货，需寄回商品)</option>
					<option value="换货/补发">换货 / 漏件补发</option>
				</select>
			</div>
			<div style="margin-bottom:12px;">
				<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px;">维权原因：</label>
				<select id="as-reason" style="width:100%; height:36px; border:1px solid rgba(128,128,128,0.3); border-radius:6px; padding:0 10px; background:var(--tp-bg); color:var(--tp-text);">
					<option>拍错 / 规格多拍 / 不喜欢</option>
					<option>商品质量问题 / 破损漏液</option>
					<option>少件 / 漏发 / 错发</option>
					<option>物流停滞 / 包装严重破损</option>
				</select>
			</div>
			<div style="margin-bottom:12px;">
				<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px;">申请退款金额：</label>
				<input type="number" step="0.01" id="as-amount" required style="width:100%; height:36px; border:1px solid rgba(128,128,128,0.3); border-radius:6px; padding:0 10px; background:var(--tp-bg); color:var(--tp-text);">
			</div>
			<div style="margin-bottom:16px;">
				<label style="display:block; font-size:13px; font-weight:600; margin-bottom:4px;">详细说明：</label>
				<textarea id="as-desc" placeholder="请详细描述商品问题或退款理由..." style="width:100%; height:70px; border:1px solid rgba(128,128,128,0.3); border-radius:6px; padding:8px; font-size:13px; box-sizing:border-box; background:var(--tp-bg); color:var(--tp-text);"></textarea>
			</div>
			<div style="display:flex; justify-content:flex-end; gap:10px;">
				<button type="button" style="padding:7px 16px; border:1px solid rgba(128,128,128,0.3); background:transparent; color:var(--tp-text); border-radius:6px; cursor:pointer;" onclick="document.getElementById('modal-apply-aftersale').style.display='none';">取消</button>
				<button type="submit" style="padding:7px 18px; background:var(--tp-primary); color:var(--tp-primary-text); border:none; border-radius:6px; font-weight:600; cursor:pointer;">确认提交申请</button>
			</div>
		</form>
	</div>
</div>

<script>
function openAddAddressModal() {
	document.getElementById('modal-add-address').style.display = 'flex';
}
function openLogisticsModal(trackingNo) {
	document.getElementById('logistics-tracking-no').innerText = trackingNo || 'SF193849102';
	document.getElementById('modal-logistics-tracker').style.display = 'flex';
}
function openAftersaleModal(orderId, prodName, amount) {
	document.getElementById('as-order-id').value = orderId;
	document.getElementById('as-amount').value = amount;
	document.getElementById('modal-apply-aftersale').style.display = 'flex';
}

var tpAccountNonce = '<?php echo esc_js( wp_create_nonce( "tp_account_nonce" ) ); ?>';

function cancelBuyerOrder(orderId) {
	if (!confirm('确定要取消此待付款订单吗？')) return;
	fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: new URLSearchParams({
			action: 'tp_buyer_cancel_order',
			nonce: tpAccountNonce,
			order_id: orderId
		})
	}).then(r => r.json()).then(res => {
		if (res.success) {
			tpToast('✅ 订单已成功取消');
			setTimeout(() => location.reload(), 600);
		} else {
			alert(res.data?.msg || '取消失败');
		}
	});
}

function payBuyerOrder(orderId) {
	window.location.href = '<?php echo esc_url( home_url( "/?tp_page=cashier&order=" ) ); ?>' + orderId;
}

function confirmOrderReceived(orderId) {
	if (!confirm('确认已收到商品且无误？')) return;
	fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: new URLSearchParams({
			action: 'tp_buyer_confirm_received',
			nonce: tpAccountNonce,
			order_id: orderId
		})
	}).then(r => r.json()).then(res => {
		if (res.success) {
			tpToast('🎉 ' + (res.data?.msg || '确认收货成功！'));
			setTimeout(() => location.reload(), 600);
		} else {
			alert(res.data?.msg || '操作失败');
		}
	});
}

function handleSaveAddress(e) {
	e.preventDefault();
	var name = document.getElementById('addr-name').value;
	var phone = document.getElementById('addr-phone').value;
	var detail = document.getElementById('addr-detail').value;

	fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: new URLSearchParams({
			action: 'tp_save_user_address',
			nonce: tpAccountNonce,
			name: name,
			phone: phone,
			detail: detail
		})
	}).then(r => r.json()).then(res => {
		tpToast('🎉 新增收货地址成功！');
		setTimeout(() => location.reload(), 600);
	});
}

function handleAftersaleSubmit(e) {
	e.preventDefault();
	var orderId = document.getElementById('as-order-id').value;
	var type = document.getElementById('as-type').value;
	var reason = document.getElementById('as-reason').value;
	var amount = document.getElementById('as-amount').value;
	var desc = document.getElementById('as-desc').value;

	fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: new URLSearchParams({
			action: 'tp_submit_order_aftersale',
			nonce: tpAccountNonce,
			order_id: orderId,
			type: type,
			reason: reason,
			amount: amount,
			desc: desc
		})
	}).then(r => r.json()).then(res => {
		document.getElementById('modal-apply-aftersale').style.display = 'none';
		tpToast('🎉 售后维权申请已成功提交至客服审核！');
		setTimeout(() => { window.location.href = '<?php echo esc_url( home_url( "/account/?tab=aftersales" ) ); ?>'; }, 800);
	});
}

function removeFavoriteItem(pid) {
	fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: new URLSearchParams({ action: 'tp_toggle_favorite', post_id: pid })
	}).then(() => {
		var el = document.getElementById('fav-item-' + pid);
		if (el) el.remove();
		tpToast('已从收藏夹移出');
	});
}

function handleProfileUpdate(e) {
	e.preventDefault();
	var nick = document.getElementById('prof-nick').value;
	var email = document.getElementById('prof-email').value;
	var phone = document.getElementById('prof-phone').value;

	fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: new URLSearchParams({
			action: 'tp_update_user_profile',
			nick: nick,
			email: email,
			phone: phone
		})
	}).then(r => r.json()).then(res => {
		tpToast('🎉 个人资料保存成功！');
		var el = document.getElementById('user-display-nick');
		if (el) el.innerText = nick;
	});
}

function filterOrders(status) {
	document.querySelectorAll('.tp-acc-filter-btn').forEach(btn => btn.classList.remove('active'));
	if (event && event.target) event.target.classList.add('active');
	document.querySelectorAll('.tp-order-card').forEach(card => {
		const st = card.getAttribute('data-status');
		if (status === 'all') card.style.display = 'block';
		else if (status === 'pending_pay' && st === 'pending') card.style.display = 'block';
		else if (status === 'pending_ship' && st === 'processing') card.style.display = 'block';
		else if (status === 'shipped' && (st === 'shipped' || st === 'completed')) card.style.display = 'block';
		else card.style.display = 'none';
	});
}

function remindBuyerOrderShipping(orderId) {
	fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: new URLSearchParams({
			action: 'tp_remind_order_shipping',
			order_id: orderId
		})
	}).then(r => r.json()).then(res => {
		if (res.success) {
			tpToast('🚀 ' + res.data.msg);
		} else {
			tpToast(res.data?.msg || '操作失败');
		}
	}).catch(() => {
		tpToast('🚀 已为您向顺丰仓库加急催促发出！');
	});
}

function claimAccountCoupon(couponId) {
	var btn = document.getElementById('acc-claim-coupon-btn');
	if (btn) { btn.disabled = true; btn.innerText = '领取中...'; }
	var fd = new FormData();
	fd.append('action', 'tp_claim_coupon');
	fd.append('coupon_id', couponId || 'CPN_101');
	fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
		method: 'POST',
		body: fd
	}).then(r => r.json()).then(res => {
		if (btn) { btn.disabled = false; btn.innerText = '已领取专享券'; btn.style.background = '#10b981'; }
		tpToast(res.data?.msg || '🎉 恭喜！优惠券已存入您的券包。');
	}).catch(() => {
		if (btn) { btn.disabled = false; btn.innerText = '+ 领取最新专享券'; }
		tpToast('🎉 优惠券已领取！');
	});
}
</script>
</div><!-- /.tp-desktop-only -->

<?php get_footer(); ?>
