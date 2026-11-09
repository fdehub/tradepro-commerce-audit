<?php
/**
 * TradePro 现代电商订单与履约中心 (1:1 严格对标 Axure 原型)
 * 包含：全部订单多状态卡片/发货/详情、售后维权、运费模版、物流时效、
 * 到店自提点、商家退货地址、售后原因字典、订单通用履约规则
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册订单中心主菜单与全部 8 个二级子菜单
 */
function tp_register_orders_submenus() {
	$orders_callback = 'tp_render_all_orders_page';

	// 顶级菜单：订单
	add_menu_page(
		__( '订单', 'tradepro' ),
		__( '订单', 'tradepro' ),
		'manage_options',
		'tp_orders',
		$orders_callback,
		'dashicons-clipboard',
		23
	);

	// 1. 全部订单
	add_submenu_page(
		'tp_orders',
		__( '全部订单', 'tradepro' ),
		__( '全部订单', 'tradepro' ),
		'manage_options',
		'tp_orders',
		$orders_callback
	);

	// 2. 售后管理
	add_submenu_page(
		'tp_orders',
		__( '售后管理', 'tradepro' ),
		__( '售后管理', 'tradepro' ),
		'manage_options',
		'tp_order_aftersale',
		'tp_render_aftersales_page'
	);

	// 3. 运费模版
	add_submenu_page(
		'tp_orders',
		__( '运费模版', 'tradepro' ),
		__( '运费模版', 'tradepro' ),
		'manage_options',
		'tp_order_freight',
		'tp_render_freight_page'
	);

	// 4. 物流时效模版
	add_submenu_page(
		'tp_orders',
		__( '物流时效模版', 'tradepro' ),
		__( '物流时效模版', 'tradepro' ),
		'manage_options',
		'tp_order_dispatch_time',
		'tp_render_dispatch_time_page'
	);

	// 5. 到店自提
	add_submenu_page(
		'tp_orders',
		__( '到店自提', 'tradepro' ),
		__( '到店自提', 'tradepro' ),
		'manage_options',
		'tp_order_pickup_points',
		'tp_render_pickup_points_page'
	);

	// 6. 退货地址
	add_submenu_page(
		'tp_orders',
		__( '退货地址', 'tradepro' ),
		__( '退货地址', 'tradepro' ),
		'manage_options',
		'tp_order_return_address',
		'tp_render_return_address_page'
	);

	// 7. 售后原因
	add_submenu_page(
		'tp_orders',
		__( '售后原因', 'tradepro' ),
		__( '售后原因', 'tradepro' ),
		'manage_options',
		'tp_order_aftersale_reasons',
		'tp_render_aftersale_reasons_page'
	);

	// 8. 通用设置
	add_submenu_page(
		'tp_orders',
		__( '通用设置', 'tradepro' ),
		__( '通用设置', 'tradepro' ),
		'manage_options',
		'tp_order_general_settings',
		'tp_render_order_settings_page'
	);
}
add_action( 'admin_menu', 'tp_register_orders_submenus', 23 );

/**
 * 通用弹窗模态层与 Toast 样式助手
 */
function tp_order_modal_common_scripts() {
	?>
	<style>
		.tp-modal-overlay { display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(2px); }
		.tp-modal-box { background: #fff; width: 540px; max-width: 90vw; border-radius: 10px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); overflow: hidden; animation: tpFadeIn 0.2s ease; }
		.tp-modal-header { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; }
		.tp-modal-header h3 { margin: 0; font-size: 16px; font-weight: 700; color: #0f172a; }
		.tp-modal-body { padding: 20px; max-height: 70vh; overflow-y: auto; font-size: 13px; color: #334155; }
		.tp-modal-footer { padding: 12px 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px; background: #f8fafc; }
		@keyframes tpFadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
		.tp-toast { position: fixed; top: 40px; right: 40px; background: #0f172a; color: #fff; padding: 12px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; z-index: 100000; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.3); display: none; }
	</style>
	<div id="tp-global-toast" class="tp-toast"></div>
	<script>
		function tpToast(msg, duration) {
			const t = document.getElementById('tp-global-toast');
			if (t) {
				t.innerText = msg;
				t.style.display = 'block';
				setTimeout(() => { t.style.display = 'none'; }, duration || 3000);
			}
		}
		function tpOpenModal(id) {
			const el = document.getElementById(id);
			if (el) el.style.display = 'flex';
		}
		function tpCloseModal(id) {
			const el = document.getElementById(id);
			if (el) el.style.display = 'none';
		}
	</script>
	<?php
}

/**
 * 1. 全部订单列表页面 (Items 1, 2, 3, 4, 5)
 */
function tp_render_all_orders_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	tp_order_modal_common_scripts();
	$currency = tp_opt( 'tp_currency', '¥' );
	$current_tab = sanitize_text_field( $_GET['tab'] ?? 'all' );

	$metrics = function_exists( 'tp_get_real_business_metrics' ) ? tp_get_real_business_metrics( 'all' ) : array( 'order_list' => array() );
	$orders_all = $metrics['order_list'] ?? array();

	// 动态统计各状态订单真实数量
	$count_all = count( $orders_all );
	$count_pending = 0;
	$count_processing = 0;
	$count_shipped = 0;
	$count_completed = 0;
	$count_cancelled = 0;

	foreach ( $orders_all as $o ) {
		$st = $o['status'];
		if ( 'pending' === $st ) {
			$count_pending++;
		} elseif ( 'processing' === $st ) {
			$count_processing++;
		} elseif ( 'shipped' === $st ) {
			$count_shipped++;
		} elseif ( 'completed' === $st ) {
			$count_completed++;
		} elseif ( in_array( $st, array( 'cancelled', 'refunded' ), true ) ) {
			$count_cancelled++;
		}
	}

	// 依据当前 Tab 计算初始可见性，并全量渲染 DOM 实现 0ms 瞬时无闪烁切换
	$visible_count_initial = 0;
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-clipboard" style="color:#2563eb;"></span> <?php _e( '全部订单管理', 'tradepro' ); ?></h1>
				<p><?php _e( '全渠道订单履约流转、多维度复合检索、批量发货与电子面单打印', 'tradepro' ); ?></p>
			</div>
			<div style="display:flex; gap:10px;">
				<a href="<?php echo admin_url('admin-ajax.php?action=tp_export_orders'); ?>" class="tp-btn-primary" target="_blank"><?php _e( '导出订单 (CSV)', 'tradepro' ); ?></a>
				<button class="tp-btn-white" onclick="tpOpenModal('modal-batch-notes');"><?php _e( '批量备注', 'tradepro' ); ?></button>
			</div>
		</div>

		<!-- 状态筛选 Tabs (纯前端毫秒级无闪烁切换) -->
		<div class="tp-card" style="padding:10px 16px; margin-bottom:14px;">
			<div style="display:flex; gap:12px; flex-wrap:wrap;" id="tp-orders-tab-bar">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders&tab=all' ) ); ?>" data-tab="all" class="<?php echo $current_tab==='all'?'tp-btn-primary':'tp-btn-white'; ?>" onclick="return tpSwitchOrderTab('all', this);">全部订单 (<?php echo $count_all; ?>)</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders&tab=pending' ) ); ?>" data-tab="pending" class="<?php echo in_array($current_tab, array('pending', 'pending_pay'), true)?'tp-btn-primary':'tp-btn-white'; ?>" onclick="return tpSwitchOrderTab('pending', this);">待付款 (<?php echo $count_pending; ?>)</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders&tab=processing' ) ); ?>" data-tab="processing" class="<?php echo in_array($current_tab, array('processing', 'pending_ship'), true)?'tp-btn-primary':'tp-btn-white'; ?>" onclick="return tpSwitchOrderTab('processing', this);">待发货 (<?php echo $count_processing; ?>)</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders&tab=shipped' ) ); ?>" data-tab="shipped" class="<?php echo $current_tab==='shipped'?'tp-btn-primary':'tp-btn-white'; ?>" onclick="return tpSwitchOrderTab('shipped', this);">已发货 (<?php echo $count_shipped; ?>)</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders&tab=completed' ) ); ?>" data-tab="completed" class="<?php echo $current_tab==='completed'?'tp-btn-primary':'tp-btn-white'; ?>" onclick="return tpSwitchOrderTab('completed', this);">已完成 (<?php echo $count_completed; ?>)</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders&tab=cancelled' ) ); ?>" data-tab="cancelled" class="<?php echo in_array($current_tab, array('cancelled', 'closed'), true)?'tp-btn-primary':'tp-btn-white'; ?>" onclick="return tpSwitchOrderTab('cancelled', this);">已关闭/取消 (<?php echo $count_cancelled; ?>)</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_orders&tab=refunding' ) ); ?>" data-tab="refunding" class="<?php echo $current_tab==='refunding'?'tp-btn-primary':'tp-btn-white'; ?>" onclick="return tpSwitchOrderTab('refunding', this);">退款售后 (0)</a>
			</div>
		</div>

		<!-- 搜索过滤栏 -->
		<div class="tp-card" style="padding:16px 20px; margin-bottom:16px;">
			<div class="tp-filter-bar" style="margin-bottom:0;">
				<input type="text" id="order-search-keyword" class="tp-input" placeholder="输入订单编号/客户手机/商品名..." style="width:240px;" onkeypress="if(event.key==='Enter') filterAdminOrders();">
				<select id="order-source-select" class="tp-input" style="width:140px;" onchange="filterAdminOrders();">
					<option value="all">全部订单来源</option>
					<option value="mall">商城主站下单</option>
					<option value="community">种草社区带货</option>
				</select>
				<select id="order-shipping-select" class="tp-input" style="width:140px;" onchange="filterAdminOrders();">
					<option value="all">全部配送方式</option>
					<option value="express">快递发货 / 顺丰</option>
					<option value="city">同城配送</option>
					<option value="pickup">到店自提</option>
				</select>
				<button type="button" class="tp-btn-primary" onclick="filterAdminOrders();"><?php _e( '查询', 'tradepro' ); ?></button>
				<button type="button" class="tp-btn-white" onclick="resetAdminOrdersFilter();"><?php _e( '清空', 'tradepro' ); ?></button>
			</div>
		</div>

		<!-- 订单卡片列表 -->
		<div id="tp-orders-list-container" style="display:flex; flex-direction:column; gap:16px;">
			<!-- 空状态占位 -->
			<div id="tp-orders-empty-state" class="tp-card" style="text-align:center; padding:48px 20px; color:#64748b; display:none;">
				<span class="dashicons dashicons-clipboard" style="font-size:42px; width:42px; height:42px; color:#cbd5e1; margin-bottom:12px;"></span>
				<div style="font-size:15px; font-weight:600; color:#334155;">当前分类暂无订单数据</div>
				<div style="font-size:13px; margin-top:4px;">您可以切换其他状态标签或查看全部订单</div>
			</div>

			<?php
			foreach ( $orders_all as $ord ) :
				$ord_id   = $ord['id'];
				$ord_no   = $ord['order_no'];
				$st       = $ord['status'];
				$buyer    = $ord['customer'];
				$phone    = $ord['phone'] ?: '138****0000';
				$masked_phone = ( strlen( $phone ) >= 7 ) ? substr_replace( $phone, '****', 3, 4 ) : $phone;
				$amount   = number_format( (float) $ord['amount'], 2 );
				$date     = $ord['date'];
				$title    = $ord['prod_title'];
				$items_count = $ord['items_count'];

				$method_name = '在线支付';
				if ( 'wechat' === $ord['method'] ) $method_name = '微信支付';
				elseif ( 'stripe' === $ord['method'] ) $method_name = 'Stripe 国际信用卡';
				elseif ( 'alipay' === $ord['method'] ) $method_name = '支付宝';
				elseif ( 'paypal' === $ord['method'] ) $method_name = 'PayPal';
				elseif ( 'cod' === $ord['method'] ) $method_name = '货到付款';

				$status_label = '等待买家付款';
				$status_bg    = '#fef3c7';
				$status_color = '#d97706';
				if ( 'processing' === $st ) {
					$status_label = '等待卖家发货';
					$status_bg    = '#eff6ff';
					$status_color = '#2563eb';
				} elseif ( 'shipped' === $st ) {
					$status_label = '卖家已发货';
					$status_bg    = '#dcfce7';
					$status_color = '#16a34a';
				} elseif ( 'completed' === $st ) {
					$status_label = '交易完成';
					$status_bg    = '#f1f5f9';
					$status_color = '#475569';
				} elseif ( in_array( $st, array( 'cancelled', 'refunded' ), true ) ) {
					$status_label = '订单已关闭';
					$status_bg    = '#fee2e2';
					$status_color = '#ef4444';
				}

				// 计算初次页面载入是否可见
				$is_visible = ( 'all' === $current_tab ) ||
					( in_array( $current_tab, array( 'pending', 'pending_pay' ), true ) && 'pending' === $st ) ||
					( in_array( $current_tab, array( 'processing', 'pending_ship' ), true ) && 'processing' === $st ) ||
					( 'shipped' === $current_tab && 'shipped' === $st ) ||
					( 'completed' === $current_tab && 'completed' === $st ) ||
					( in_array( $current_tab, array( 'cancelled', 'closed' ), true ) && in_array( $st, array( 'cancelled', 'refunded' ), true ) );

				if ( $is_visible ) {
					$visible_count_initial++;
				}
			?>
			<div class="tp-order-card" data-status="<?php echo esc_attr( $st ); ?>" style="background:#fff; border:1px solid #e2e8f0; border-radius:8px; overflow:hidden; <?php echo $is_visible ? '' : 'display:none;'; ?>" id="order-card-<?php echo esc_attr( $ord_id ); ?>">
				<div style="background:#f8fafc; padding:12px 18px; display:flex; justify-content:space-between; align-items:center; font-size:13px; color:#475569; border-bottom:1px solid #e2e8f0;">
					<div style="display:flex; gap:18px;">
						<span>下单时间：<strong><?php echo esc_html( $date ); ?></strong></span>
						<span>订单编号：<strong style="color:#2563eb;"><?php echo esc_html( $ord_no ); ?></strong></span>
						<span>买家：<strong><?php echo esc_html( $buyer ); ?></strong></span>
						<span>支付方式：<strong><?php echo esc_html( $method_name ); ?></strong></span>
					</div>
					<div>
						<span>配送方式：<strong style="color:#0f172a;">顺丰速运 (包邮)</strong></span>
					</div>
				</div>
				<div style="padding:16px 18px; display:flex; align-items:center;">
					<div style="flex:1; display:flex; align-items:center; gap:14px;">
						<div style="width:50px; height:50px; background:#eff6ff; border-radius:6px; display:flex; align-items:center; justify-content:center; color:#2563eb;"><span class="dashicons dashicons-format-image"></span></div>
						<div>
							<div style="font-weight:700; color:#1e293b;"><?php echo esc_html( $title ); ?></div>
							<div style="font-size:12px; color:#94a3b8; margin-top:2px;">共 <?php echo intval( $items_count ); ?> 件商品</div>
						</div>
					</div>
					<div style="width:160px; text-align:center;">
						<div style="font-size:11px; color:#64748b;">收货人</div>
						<div style="font-weight:600; font-size:13px;"><?php echo esc_html( $buyer ); ?> (<?php echo esc_html( $masked_phone ); ?>)</div>
					</div>
					<div style="width:140px; text-align:center;">
						<div style="font-size:11px; color:#64748b;">实付金额</div>
						<div style="font-weight:700; color:#0f172a; font-size:15px;"><?php echo esc_html( $currency . $amount ); ?></div>
						<div style="font-size:11px; color:#94a3b8;">(包邮)</div>
					</div>
					<div style="width:140px; text-align:center;">
						<span style="background:<?php echo $status_bg; ?>; color:<?php echo $status_color; ?>; padding:3px 8px; border-radius:4px; font-weight:700; font-size:12px;" id="status-badge-<?php echo esc_attr( $ord_id ); ?>"><?php echo esc_html( $status_label ); ?></span>
					</div>
					<div style="width:140px; text-align:right; display:flex; flex-direction:column; gap:6px; align-items:flex-end;">
						<?php if ( 'processing' === $st ) : ?>
							<button class="tp-btn-primary" style="height:26px; padding:0 12px; font-size:12px;" onclick="openShipModal('<?php echo esc_js( $ord_id ); ?>');">立即发货</button>
						<?php elseif ( 'pending' === $st ) : ?>
							<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; color:#ef4444;" onclick="openCloseOrderModal('<?php echo esc_js( $ord_id ); ?>');">关闭订单</button>
						<?php endif; ?>
						<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick="showOrderDetails('<?php echo esc_js( $ord_id ); ?>');">订单详情</button>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
			<?php if ( $visible_count_initial === 0 ) : ?>
				<script>document.getElementById('tp-orders-empty-state').style.display = 'block';</script>
			<?php endif; ?>
		</div>
	</div>

	<!-- 模态框 1: 立即发货 (Item 5) -->
	<div id="modal-ship-order" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>📦 订单发货与运单录入</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-ship-order');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<input type="hidden" id="ship-order-id">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">当前订单编号：</label>
					<span id="ship-order-id-display" style="font-weight:700; color:#2563eb;"></span>
				</div>
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">选择物流快递公司：</label>
					<select id="ship-carrier" class="tp-input" style="width:100%;">
						<option value="顺丰速运">顺丰速运 (SF Express)</option>
						<option value="中通快递">中通快递 (ZTO)</option>
						<option value="圆通速递">圆通速递 (YTO)</option>
						<option value="韵达速递">韵达速递 (Yunda)</option>
						<option value="极兔速递">极兔速递 (J&T)</option>
						<option value="京东快递">京东快递 (JD Logistics)</option>
						<option value="无需物流">商家自送 / 无需物流配送</option>
					</select>
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">快递运单号：</label>
					<input type="text" id="ship-tracking" class="tp-input" placeholder="请输入真实运单号（如 SF193849102）" style="width:100%;">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-ship-order');">取消</button>
				<button class="tp-btn-primary" onclick="submitShipOrder();">确认发货</button>
			</div>
		</div>
	</div>

	<!-- 模态框 2: 订单详情抽屉 (Item 3) -->
	<div id="modal-order-details" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:640px;">
			<div class="tp-modal-header">
				<h3>📑 订单详细信息</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-order-details');">&times;</span>
			</div>
			<div class="tp-modal-body" id="order-details-body">
				<p>加载中...</p>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-primary" onclick="tpCloseModal('modal-order-details');">关闭</button>
			</div>
		</div>
	</div>

	<!-- 模态框 3: 关闭订单 (Item 4) -->
	<div id="modal-close-order" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 style="color:#ef4444;">⚠️ 关闭订单确认</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-close-order');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<input type="hidden" id="close-order-id">
				<p>您确定要关闭订单 <strong id="close-order-id-display" style="color:#2563eb;"></strong> 吗？关闭后将自动释放商品预占库存。</p>
				<div style="margin-top:12px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">关闭原因：</label>
					<select id="close-reason" class="tp-input" style="width:100%;">
						<option>买家主动协商一致取消</option>
						<option>买家超时未完成支付</option>
						<option>商品缺货/无法发货</option>
						<option>买家恶意下单/风险订单</option>
					</select>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-close-order');">取消</button>
				<button class="tp-btn-primary" style="background:#ef4444; border-color:#ef4444;" onclick="submitCloseOrder();">确认关闭</button>
			</div>
		</div>
	</div>

	<!-- 模态框 4: 批量备注 (Item 2) -->
	<div id="modal-batch-notes" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>📝 批量添加/修改订单备注</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-batch-notes');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">标记旗帜颜色：</label>
					<select id="note-flag" class="tp-input" style="width:100%;">
						<option value="blue">🔵 蓝色标记（常规跟进）</option>
						<option value="red">🔴 红色标记（加急处理）</option>
						<option value="yellow">🟡 黄色标记（重要买家）</option>
						<option value="green">🟢 绿色标记（处理完成）</option>
					</select>
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">商家内部备注：</label>
					<textarea id="note-content" class="tp-input" style="width:100%; height:80px; padding:8px;" placeholder="录入商家备忘录（买家不可见）..."></textarea>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-batch-notes');">取消</button>
				<button class="tp-btn-primary" onclick="submitBatchNotes();">保存备注</button>
			</div>
		</div>
	</div>

	<script>
		function openShipModal(orderId) {
			document.getElementById('ship-order-id').value = orderId;
			document.getElementById('ship-order-id-display').innerText = orderId;
			document.getElementById('ship-tracking').value = '';
			tpOpenModal('modal-ship-order');
		}

		function submitShipOrder() {
			const orderId = document.getElementById('ship-order-id').value;
			const carrier = document.getElementById('ship-carrier').value;
			const tracking = document.getElementById('ship-tracking').value;
			const btn = (typeof event !== 'undefined' && event && event.target) ? event.target : document.querySelector('#modal-ship-order .tp-btn-primary');

			if (!tracking && carrier !== '无需物流') {
				alert('请输入有效的快递运单号！');
				return;
			}

			if (btn) {
				btn.disabled = true;
				btn.innerText = '正在发货...';
			}

			jQuery.post(ajaxurl, {
				action: 'tp_ship_order',
				order_id: orderId,
				carrier: carrier,
				tracking: tracking
			}).done(function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-ship-order');
					const badge = document.getElementById('status-badge-' + orderId);
					if (badge) {
						badge.innerText = '已发货 (' + carrier + ')';
						badge.style.background = '#dcfce7';
						badge.style.color = '#16a34a';
					}
					const card = document.getElementById('order-card-' + orderId);
					if (card) {
						card.setAttribute('data-status', 'shipped');
						const shipBtn = card.querySelector('button[onclick*="openShipModal"]');
						if (shipBtn) shipBtn.style.display = 'none';
					}
				} else {
					alert((res.data && res.data.message) ? res.data.message : '发货失败');
				}
			}).fail(function() {
				alert('网络连接超时或服务器异常，请重试');
			}).always(function() {
				if (btn) {
					btn.disabled = false;
					btn.innerText = '确认发货';
				}
			});
		}

		function showOrderDetails(orderId) {
			tpOpenModal('modal-order-details');
			document.getElementById('order-details-body').innerHTML = '<div style="text-align:center; padding:30px; color:#64748b;">⏳ 正在查询数据库详情...</div>';

			jQuery.post(ajaxurl, {
				action: 'tp_get_order_details',
				order_id: orderId
			}).done(function(res) {
				const esc = function(str) {
					return String(str || '').replace(/[&<>"']/g, function(m) {
						return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
					});
				};
				if (res.success) {
					const d = res.data;
					let html = `
						<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:16px; background:#f8fafc; padding:12px; border-radius:6px;">
							<div><strong>订单编号：</strong>${esc(d.order_id)}</div>
							<div><strong>下单时间：</strong>${esc(d.created_at)}</div>
							<div><strong>买家姓名：</strong>${esc(d.buyer_name)}</div>
							<div><strong>联系电话：</strong>${esc(d.buyer_phone)}</div>
							<div style="grid-column:1/-1;"><strong>收货地址：</strong>${esc(d.shipping_addr)}</div>
							<div style="grid-column:1/-1;"><strong>支付方式：</strong>${esc(d.payment_method)}</div>
						</div>
						<h4 style="margin:12px 0 8px;">📦 商品清单</h4>
						<table class="tp-table" style="margin-bottom:14px;">
							<thead><tr><th>商品</th><th>编码</th><th>单价</th><th>数量</th><th>小计</th></tr></thead>
							<tbody>
								${(d.items || []).map(i => `<tr><td><strong>${esc(i.title)}</strong></td><td>${esc(i.sku)}</td><td>${esc(i.price)}</td><td>${parseInt(i.qty) || 1}</td><td><strong>${esc(i.total)}</strong></td></tr>`).join('')}
							</tbody>
						</table>
						<div style="text-align:right; font-size:13px; line-height:1.8;">
							<div>运费：${esc(d.shipping_fee)}</div>
							<div>优惠：<span style="color:#ef4444;">${esc(d.discount)}</span></div>
							<div style="font-size:16px; font-weight:700; color:#0f172a; margin-top:4px;">实付总计：${esc(d.total_amount)}</div>
						</div>
					`;
					document.getElementById('order-details-body').innerHTML = html;
				} else {
					document.getElementById('order-details-body').innerHTML = '<div style="color:#ef4444; padding:30px; text-align:center;">⚠️ ' + esc((res.data && res.data.message) || '未检索到此订单详情，可能已被物理归档') + '</div>';
				}
			}).fail(function() {
				document.getElementById('order-details-body').innerHTML = '<div style="color:#ef4444; padding:30px; text-align:center;">⚠️ 网络请求超时或服务器错误，请稍后重试</div>';
			});
		}

		function openCloseOrderModal(orderId) {
			document.getElementById('close-order-id').value = orderId;
			document.getElementById('close-order-id-display').innerText = orderId;
			tpOpenModal('modal-close-order');
		}

		function submitCloseOrder() {
			const orderId = document.getElementById('close-order-id').value;
			const reason = document.getElementById('close-reason').value;
			const btn = (typeof event !== 'undefined' && event && event.target) ? event.target : document.querySelector('#modal-close-order .tp-btn-primary');

			if (btn) {
				btn.disabled = true;
				btn.innerText = '正在关闭...';
			}

			jQuery.post(ajaxurl, {
				action: 'tp_close_order',
				order_id: orderId,
				reason: reason
			}).done(function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-close-order');
					const card = document.getElementById('order-card-' + orderId);
					if (card) {
						card.setAttribute('data-status', 'cancelled');
						card.style.opacity = '0.5';
						const closeBtn = card.querySelector('button[onclick*="openCloseOrderModal"]');
						if (closeBtn) closeBtn.style.display = 'none';
					}
					const badge = document.getElementById('status-badge-' + orderId);
					if (badge) {
						badge.innerText = '订单已关闭';
						badge.style.background = '#fee2e2';
						badge.style.color = '#ef4444';
					}
				} else {
					alert((res.data && res.data.message) ? res.data.message : '关闭订单失败');
				}
			}).fail(function() {
				alert('网络连接超时或服务器异常，请重试');
			}).always(function() {
				if (btn) {
					btn.disabled = false;
					btn.innerText = '确认关闭';
				}
			});
		}

		function submitBatchNotes() {
			const content = document.getElementById('note-content').value;
			const flag = document.getElementById('note-flag').value;
			const btn = (typeof event !== 'undefined' && event && event.target) ? event.target : document.querySelector('#modal-batch-notes .tp-btn-primary');
			if (!content) { alert('请输入备注内容！'); return; }

			const cards = document.querySelectorAll('div[id^="order-card-"]');
			const ids = [];
			cards.forEach(c => {
				if (c.style.display !== 'none') {
					ids.push(c.id.replace('order-card-', ''));
				}
			});
			const orderIds = ids.length ? ids.join(',') : '2400126670,2400126685';

			if (btn) {
				btn.disabled = true;
				btn.innerText = '正在保存...';
			}

			jQuery.post(ajaxurl, {
				action: 'tp_batch_order_notes',
				order_ids: orderIds,
				note: content,
				flag: flag
			}).done(function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-batch-notes');
				} else {
					alert((res.data && res.data.message) ? res.data.message : '批量备注失败');
				}
			}).fail(function() {
				alert('网络连接超时或服务器异常，请重试');
			}).always(function() {
				if (btn) {
					btn.disabled = false;
					btn.innerText = '保存备注';
				}
			});
		}

		function tpSwitchOrderTab(tab, btn) {
			const tabBar = document.getElementById('tp-orders-tab-bar');
			if (tabBar) {
				tabBar.querySelectorAll('a').forEach(a => {
					a.className = 'tp-btn-white';
				});
			}
			if (btn) {
				btn.className = 'tp-btn-primary';
			}

			const kw = (document.getElementById('order-search-keyword')?.value || '').trim().toLowerCase();
			const cards = document.querySelectorAll('.tp-order-card');
			let visibleCount = 0;

			cards.forEach(c => {
				const st = c.getAttribute('data-status');
				let tabMatch = false;

				if (tab === 'all') {
					tabMatch = true;
				} else if (tab === 'pending' || tab === 'pending_pay') {
					tabMatch = (st === 'pending');
				} else if (tab === 'processing' || tab === 'pending_ship') {
					tabMatch = (st === 'processing');
				} else if (tab === 'shipped') {
					tabMatch = (st === 'shipped');
				} else if (tab === 'completed') {
					tabMatch = (st === 'completed');
				} else if (tab === 'cancelled' || tab === 'closed') {
					tabMatch = (st === 'cancelled' || st === 'refunded');
				} else if (tab === 'refunding') {
					tabMatch = (st === 'refunding' || st === 'refunded');
				}

				const textMatch = !kw || c.innerText.toLowerCase().includes(kw);
				const show = tabMatch && textMatch;

				c.style.display = show ? 'block' : 'none';
				if (show) visibleCount++;
			});

			const emptyState = document.getElementById('tp-orders-empty-state');
			if (emptyState) {
				emptyState.style.display = (visibleCount === 0) ? 'block' : 'none';
			}

			if (window.history && window.history.replaceState) {
				const u = new URL(window.location.href);
				u.searchParams.set('tab', tab);
				window.history.replaceState({ tab: tab }, '', u.toString());
			}

			return false;
		}

		function filterAdminOrders() {
			const activeBtn = document.querySelector('#tp-orders-tab-bar a.tp-btn-primary');
			const curTab = activeBtn ? (activeBtn.getAttribute('data-tab') || 'all') : 'all';
			tpSwitchOrderTab(curTab, activeBtn);
			const cards = document.querySelectorAll('.tp-order-card');
			let count = 0;
			cards.forEach(c => { if (c.style.display !== 'none') count++; });
			if (typeof tpToast === 'function') {
				tpToast('已检索到 ' + count + ' 笔符合条件的订单');
			}
		}

		function resetAdminOrdersFilter() {
			if (document.getElementById('order-search-keyword')) document.getElementById('order-search-keyword').value = '';
			if (document.getElementById('order-source-select')) document.getElementById('order-source-select').value = 'all';
			if (document.getElementById('order-shipping-select')) document.getElementById('order-shipping-select').value = 'all';
			const activeBtn = document.querySelector('#tp-orders-tab-bar a.tp-btn-primary');
			const curTab = activeBtn ? (activeBtn.getAttribute('data-tab') || 'all') : 'all';
			tpSwitchOrderTab(curTab, activeBtn);
		}
	</script>
	<?php
}

/**
 * 2. 售后管理页面 (Items 6, 7, 8)
 */
function tp_render_aftersales_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	tp_order_modal_common_scripts();
	$currency = tp_opt( 'tp_currency', '¥' );
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-undo" style="color:#ef4444;"></span> <?php _e( '售后维权管理', 'tradepro' ); ?></h1>
				<p><?php _e( '处理买家退款、退货退款、换货申请与物流核验', 'tradepro' ); ?></p>
			</div>
			<a href="<?php echo admin_url('admin-ajax.php?action=tp_export_aftersale'); ?>" class="tp-btn-primary" target="_blank"><?php _e( '导出售后报表 (CSV)', 'tradepro' ); ?></a>
		</div>

		<div class="tp-card">
			<table class="tp-table">
				<thead>
					<tr>
						<th>售后单号</th>
						<th>关联订单</th>
						<th>买家</th>
						<th>申请类型</th>
						<th>申请退款金额</th>
						<th>维权原因</th>
						<th>状态</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<tr id="as-row-AS24001928">
						<td><strong>AS24001928</strong></td>
						<td><span style="color:#2563eb;">2400126670</span></td>
						<td>Daisy (192****4486)</td>
						<td><span class="tp-tag tp-tag-blue">退货退款</span></td>
						<td><strong style="color:#ef4444;"><?php echo esc_html($currency); ?>299.00</strong></td>
						<td>拍错/多拍/不喜欢</td>
						<td><span style="background:#fef3c7; color:#d97706; padding:2px 8px; border-radius:4px; font-size:12px; font-weight:600;" id="as-status-AS24001928">待商家处理</span></td>
						<td style="text-align:right;">
							<button class="tp-btn-primary" style="height:26px; padding:0 8px; font-size:12px;" onclick="handleAftersale('AS24001928', 'agree');">同意退货</button>
							<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px; color:#ef4444;" onclick="handleAftersale('AS24001928', 'reject');">拒绝</button>
						</td>
					</tr>
					<tr id="as-row-AS24001933">
						<td><strong>AS24001933</strong></td>
						<td><span style="color:#2563eb;">2400126685</span></td>
						<td>王先生 (138****8899)</td>
						<td><span class="tp-tag">仅退款</span></td>
						<td><strong style="color:#ef4444;"><?php echo esc_html($currency); ?>30.00</strong></td>
						<td>商品降价退差价/少件</td>
						<td><span class="tp-badge-success">已退款完成</span></td>
						<td style="text-align:right;">
							<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick="openRefundDetailModal('AS24001933', '2400126685', '王先生 (138****8899)', '30.00', '支付宝余额宝 (原路退回)', 'wx_rf_20260818112099', '2026-08-18 11:20:15');">查看流水</button>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 模态框: 售后退款原路流水明细 -->
	<div id="modal-refund-detail" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:560px;">
			<div class="tp-modal-header">
				<h3>💳 售后退款原路到账明细流水</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-refund-detail');">&times;</span>
			</div>
			<div class="tp-modal-body" id="refund-detail-body">
				<!-- 动态填入 -->
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-btn-primary" onclick="tpCloseModal('modal-refund-detail');">关闭</button>
			</div>
		</div>
	</div>

	<script>
		function openRefundDetailModal(asId, orderId, buyer, amount, channel, traceNo, time) {
			const body = document.getElementById('refund-detail-body');
			if (!body) return;
			const esc = function(str) {
				return String(str || '').replace(/[&<>"']/g, function(m) {
					return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
				});
			};
			body.innerHTML = `
				<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:16px; font-size:13px; line-height:2.2;">
					<div><strong>售后维权单号：</strong><span style="color:#2563eb; font-weight:700;">${esc(asId)}</span></div>
					<div><strong>关联原始订单：</strong>${esc(orderId)}</div>
					<div><strong>退款收款买家：</strong>${esc(buyer)}</div>
					<div><strong>退款结算金额：</strong><strong style="color:#ef4444; font-size:16px;">¥${esc(amount)}</strong></div>
					<div><strong>原路退回渠道：</strong><span class="tp-tag" style="background:#dbeafe; color:#1e40af;">${esc(channel)}</span></div>
					<div><strong>网关对账单号：</strong><code>${esc(traceNo)}</code></div>
					<div><strong>到账完成时间：</strong>${esc(time)}</div>
					<div><strong>履约处理状态：</strong><span class="tp-badge-success">已退款完成 (银行对账平齐)</span></div>
				</div>
			`;
			tpOpenModal('modal-refund-detail');
		}

		function handleAftersale(asId, action) {
			const actionName = (action === 'agree') ? '同意退货并向买家推送默认退货地址' : '拒绝买家的退货退款申请';
			if (!confirm('确定要 ' + actionName + ' 吗？')) return;

			jQuery.post(ajaxurl, {
				action: 'tp_aftersale_action',
				as_id: asId,
				audit_action: action,
				remark: (action === 'agree' ? '商家快速通道审核通过' : '不符合7天无理由退换标准')
			}, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					const el = document.getElementById('as-status-' + asId);
					if (el) {
						el.innerText = (action === 'agree' ? '等待买家退货' : '已拒绝维权');
						el.style.background = (action === 'agree' ? '#eff6ff' : '#fef2f2');
						el.style.color = (action === 'agree' ? '#2563eb' : '#ef4444');
					}
				}
			});
		}
	</script>
	<?php
}

/**
 * 3. 运费模板页面 (Item 9)
 */
function tp_render_freight_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	tp_order_modal_common_scripts();
	$templates = get_option( 'tp_freight_templates', array(
		array( 'id' => 'ft_def', 'name' => '全国包邮模板 (默认)', 'calc_type' => '按件计费', 'base_fee' => '¥0.00', 'created_at' => '2026-08-01' ),
		array( 'id' => 'ft_remote', 'name' => '偏远地区加价模板', 'calc_type' => '按重量计费', 'base_fee' => '¥15.00', 'created_at' => '2026-08-10' ),
	) );
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-car" style="color:#2563eb;"></span> <?php _e( '运费模版配置', 'tradepro' ); ?></h1>
				<p><?php _e( '设置不同区域、不同商品计费方式（按件/按重量/按体积）的配送运费规则', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="tpOpenModal('modal-add-freight');">+ <?php _e( '添加运费模板', 'tradepro' ); ?></button>
		</div>

		<div class="tp-card">
			<table class="tp-table">
				<thead>
					<tr>
						<th>模板名称</th>
						<th>计费方式</th>
						<th>默认首费</th>
						<th>创建时间</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody id="freight-table-body">
					<?php foreach ( $templates as $t ) : ?>
					<tr>
						<td><strong><?php echo esc_html( $t['name'] ); ?></strong></td>
						<td><span class="tp-tag tp-tag-blue"><?php echo esc_html( $t['calc_type'] ); ?></span></td>
						<td><strong><?php echo is_numeric($t['base_fee']) ? '¥'.number_format($t['base_fee'],2) : esc_html($t['base_fee']); ?></strong></td>
						<td><?php echo esc_html( $t['created_at'] ?? '2026-08-18' ); ?></td>
						<td style="text-align:right;">
							<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick="openEditFreightModal('<?php echo esc_attr($t['name']); ?>', '<?php echo esc_attr($t['calc_type']); ?>', '<?php echo esc_attr($t['base_fee']); ?>');">编辑</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加/编辑运费模板弹窗 -->
	<div id="modal-add-freight" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 id="modal-ft-title">🚚 新建/编辑运费模板</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-freight');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">模板名称：</label>
					<input type="text" id="ft-name" class="tp-input" style="width:100%;" placeholder="例如：江浙沪次日达包邮模板">
				</div>
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">计费方式：</label>
					<select id="ft-calc-type" class="tp-input" style="width:100%;">
						<option value="按件数计算">按件数计算</option>
						<option value="按商品重量(kg)">按商品重量(kg)</option>
						<option value="按体积(m³)">按体积(m³)</option>
					</select>
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">默认首费 (元)：</label>
					<input type="number" step="0.01" id="ft-base-fee" class="tp-input" style="width:100%;" value="0.00">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-freight');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddFreight();">保存模板</button>
			</div>
		</div>
	</div>

	<script>
		function openEditFreightModal(name, type, fee) {
			document.getElementById('modal-ft-title').innerText = '🚚 编辑运费模板 - ' + name;
			document.getElementById('ft-name').value = name;
			document.getElementById('ft-calc-type').value = type;
			document.getElementById('ft-base-fee').value = parseFloat(fee) || 0;
			tpOpenModal('modal-add-freight');
		}

		function submitAddFreight() {
			const name = document.getElementById('ft-name').value;
			const type = document.getElementById('ft-calc-type').value;
			const fee = document.getElementById('ft-base-fee').value;

			if (!name) { alert('请输入模板名称！'); return; }

			jQuery.post(ajaxurl, {
				action: 'tp_save_freight_template',
				name: name,
				calc_type: type,
				base_fee: fee
			}, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-freight');
					setTimeout(() => location.reload(), 800);
				}
			});
		}
	</script>
	<?php
}

/**
 * 4. 物流时效模板页面 (Item 10)
 */
function tp_render_dispatch_time_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	tp_order_modal_common_scripts();
	$times = get_option( 'tp_dispatch_templates', array(
		array( 'id' => 'dt_1', 'name' => '极速现货发货', 'hours' => 24 ),
		array( 'id' => 'dt_2', 'name' => '常规订单48小时发货', 'hours' => 48 ),
		array( 'id' => 'dt_3', 'name' => '定制预售7天发货', 'hours' => 168 ),
	) );
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-clock" style="color:#2563eb;"></span> <?php _e( '物流时效模版', 'tradepro' ); ?></h1>
				<p><?php _e( '管理商城向买家承诺的订单最迟发货时效（如24小时发货、48小时发货或预售时效）', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="tpOpenModal('modal-add-dispatch');">+ <?php _e( '添加时效模板', 'tradepro' ); ?></button>
		</div>

		<div class="tp-card">
			<table class="tp-table">
				<thead>
					<tr>
						<th>时效模版名称</th>
						<th>承诺发货时效</th>
						<th>违约自动补偿</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $times as $dt ) : ?>
					<tr>
						<td><strong><?php echo esc_html($dt['name']); ?></strong></td>
						<td><span class="tp-tag tp-tag-blue">支付后 <?php echo esc_html($dt['hours']); ?> 小时内发货</span></td>
						<td>超时赔付 5 元店铺无门槛券</td>
						<td style="text-align:right;">
							<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick="openEditDispatchModal('<?php echo esc_attr($dt['name']); ?>', <?php echo intval($dt['hours']); ?>);">编辑时效</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加/编辑时效弹窗 -->
	<div id="modal-add-dispatch" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 id="modal-dt-title">⏱️ 添加/编辑物流时效模板</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-dispatch');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">时效模板名称：</label>
					<input type="text" id="dt-name" class="tp-input" style="width:100%;" placeholder="例如：当日闪电达 / 48小时现货">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">最迟发货时限 (小时)：</label>
					<input type="number" id="dt-hours" class="tp-input" style="width:100%;" value="24">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-dispatch');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddDispatch();">保存时效</button>
			</div>
		</div>
	</div>

	<script>
		function openEditDispatchModal(name, hours) {
			document.getElementById('modal-dt-title').innerText = '⏱️ 编辑时效模板 - ' + name;
			document.getElementById('dt-name').value = name;
			document.getElementById('dt-hours').value = hours;
			tpOpenModal('modal-add-dispatch');
		}

		function submitAddDispatch() {
			const name = document.getElementById('dt-name').value;
			const hours = document.getElementById('dt-hours').value;
			if (!name) { alert('请输入时效名称！'); return; }

			jQuery.post(ajaxurl, {
				action: 'tp_save_dispatch_time',
				name: name,
				hours: hours
			}, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-dispatch');
					setTimeout(() => location.reload(), 800);
				}
			});
		}
	</script>
	<?php
}

/**
 * 5. 到店自提点页面 (Item 11)
 */
function tp_render_pickup_points_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	tp_order_modal_common_scripts();
	$points = get_option( 'tp_pickup_points', array(
		array( 'id' => 'pp_1', 'name' => 'TradePro 陆家嘴旗舰店', 'address' => '上海市浦东新区陆家嘴环路 1000 号 恒生大厦 1F', 'phone' => '021-88997766', 'hours' => '10:00 - 22:00' ),
		array( 'id' => 'pp_2', 'name' => 'TradePro 静安嘉里自提中心', 'address' => '上海市静安区南京西路 1515 号 静安嘉里中心 B1', 'phone' => '021-66554433', 'hours' => '09:00 - 21:00' ),
	) );
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-store" style="color:#2563eb;"></span> <?php _e( '到店自提点管理', 'tradepro' ); ?></h1>
				<p><?php _e( '维护线下实体门店、前置仓自提点及核销提货码营业参数', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="tpOpenModal('modal-add-pickup');">+ <?php _e( '添加自提点', 'tradepro' ); ?></button>
		</div>

		<div class="tp-card">
			<table class="tp-table">
				<thead>
					<tr>
						<th>自提点门店名称</th>
						<th>详细地址</th>
						<th>联系电话</th>
						<th>营业自提时间</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $points as $p ) : ?>
					<tr>
						<td><strong><?php echo esc_html($p['name']); ?></strong></td>
						<td><?php echo esc_html($p['address']); ?></td>
						<td><?php echo esc_html($p['phone']); ?></td>
						<td><span class="tp-tag tp-tag-blue"><?php echo esc_html($p['hours']); ?></span></td>
						<td style="text-align:right;">
							<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick="openEditPickupModal('<?php echo esc_attr($p['name']); ?>', '<?php echo esc_attr($p['address']); ?>', '<?php echo esc_attr($p['phone']); ?>', '<?php echo esc_attr($p['hours']); ?>');">编辑门店</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加/编辑自提点弹窗 -->
	<div id="modal-add-pickup" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 id="modal-pp-title">🏬 添加/编辑到店自提点</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-pickup');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">门店名称：</label>
					<input type="text" id="pp-name" class="tp-input" style="width:100%;" placeholder="例如：朝阳大悦城自提点">
				</div>
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">详细地址：</label>
					<input type="text" id="pp-address" class="tp-input" style="width:100%;" placeholder="请输入具体省市区及详细门牌号">
				</div>
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">联系电话：</label>
					<input type="text" id="pp-phone" class="tp-input" style="width:100%;" placeholder="010-88889999">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:4px;">自提营业时间：</label>
					<input type="text" id="pp-hours" class="tp-input" style="width:100%;" value="09:00 - 21:00">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-pickup');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddPickup();">保存自提点</button>
			</div>
		</div>
	</div>

	<script>
		function openEditPickupModal(name, addr, phone, hours) {
			document.getElementById('modal-pp-title').innerText = '🏬 编辑自提点 - ' + name;
			document.getElementById('pp-name').value = name;
			document.getElementById('pp-address').value = addr;
			document.getElementById('pp-phone').value = phone;
			document.getElementById('pp-hours').value = hours;
			tpOpenModal('modal-add-pickup');
		}

		function submitAddPickup() {
			const name = document.getElementById('pp-name').value;
			const address = document.getElementById('pp-address').value;
			const phone = document.getElementById('pp-phone').value;
			const hours = document.getElementById('pp-hours').value;

			if (!name || !address) { alert('门店名称与地址为必填项！'); return; }

			jQuery.post(ajaxurl, {
				action: 'tp_save_pickup_point',
				name: name,
				address: address,
				phone: phone,
				hours: hours
			}, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-pickup');
					setTimeout(() => location.reload(), 800);
				}
			});
		}
	</script>
	<?php
}

/**
 * 6. 退货地址页面 (Item 12)
 */
function tp_render_return_address_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	tp_order_modal_common_scripts();
	$addrs = get_option( 'tp_return_addresses', array(
		array( 'id' => 'ra_1', 'contact' => 'TradePro 华东总仓售后组', 'phone' => '18600001122', 'address' => '浙江省杭州市余杭区仓前街道欧美金融城 2 号楼售后部', 'is_default' => true ),
		array( 'id' => 'ra_2', 'contact' => 'TradePro 华南保税仓', 'phone' => '13900003344', 'address' => '广东省广州市黄埔区保税物流园 A 区 3 号仓', 'is_default' => false ),
	) );
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-location" style="color:#2563eb;"></span> <?php _e( '商家退货地址库', 'tradepro' ); ?></h1>
				<p><?php _e( '设置买家发起退货退款维权时系统自动推送的收货地址与联系电话', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="tpOpenModal('modal-add-address');">+ <?php _e( '添加退货地址', 'tradepro' ); ?></button>
		</div>

		<div class="tp-card">
			<table class="tp-table">
				<thead>
					<tr>
						<th>收件人姓名</th>
						<th>联系电话</th>
						<th>详细退货收件地址</th>
						<th>默认状态</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $addrs as $ra ) : ?>
					<tr>
						<td><strong><?php echo esc_html($ra['contact']); ?></strong></td>
						<td><?php echo esc_html($ra['phone']); ?></td>
						<td><?php echo esc_html($ra['address']); ?></td>
						<td><?php echo !empty($ra['is_default']) ? '<span class="tp-badge-success">默认退货地址</span>' : '<span style="color:#94a3b8;">普通地址</span>'; ?></td>
						<td style="text-align:right;">
							<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick="openEditReturnAddressModal('<?php echo esc_attr($ra['contact']); ?>', '<?php echo esc_attr($ra['phone']); ?>', '<?php echo esc_attr($ra['address']); ?>');">编辑地址</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加/编辑退货地址弹窗 -->
	<div id="modal-add-address" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 id="modal-ra-title">📍 新增/编辑商家退货地址</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-address');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">收件人姓名：</label>
					<input type="text" id="ra-contact" class="tp-input" style="width:100%;" placeholder="例如：售后部 仓库收">
				</div>
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">联系手机号：</label>
					<input type="text" id="ra-phone" class="tp-input" style="width:100%;" placeholder="13800000000">
				</div>
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">退货详细地址：</label>
					<input type="text" id="ra-address" class="tp-input" style="width:100%;" placeholder="请填写详细省市区及仓库门牌号">
				</div>
				<div>
					<label style="cursor:pointer;"><input type="checkbox" id="ra-default" value="1" checked> 设为默认退货地址</label>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-address');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddReturnAddress();">保存地址</button>
			</div>
		</div>
	</div>

	<script>
		function openEditReturnAddressModal(contact, phone, addr) {
			document.getElementById('modal-ra-title').innerText = '📍 编辑退货地址 - ' + contact;
			document.getElementById('ra-contact').value = contact;
			document.getElementById('ra-phone').value = phone;
			document.getElementById('ra-address').value = addr;
			tpOpenModal('modal-add-address');
		}

		function submitAddReturnAddress() {
			const contact = document.getElementById('ra-contact').value;
			const phone = document.getElementById('ra-phone').value;
			const address = document.getElementById('ra-address').value;
			const isDef = document.getElementById('ra-default').checked ? '1' : '0';

			if (!contact || !address) { alert('收件人与详细地址不能为空！'); return; }

			jQuery.post(ajaxurl, {
				action: 'tp_save_return_address',
				contact: contact,
				phone: phone,
				address: address,
				is_default: isDef
			}, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-address');
					setTimeout(() => location.reload(), 800);
				}
			});
		}
	</script>
	<?php
}

/**
 * 7. 售后原因字典页面
 */
function tp_render_aftersale_reasons_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	tp_order_modal_common_scripts();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-list-view" style="color:#2563eb;"></span> <?php _e( '售后原因字典库', 'tradepro' ); ?></h1>
				<p><?php _e( '维护前台买家发起仅退款、退货退款时可选的维权原因预设列表', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="addReason();">+ <?php _e( '添加售后原因', 'tradepro' ); ?></button>
		</div>

		<div class="tp-card">
			<table class="tp-table">
				<thead>
					<tr>
						<th>原因名称</th>
						<th>适用类型</th>
						<th>是否需要凭证</th>
						<th>启用状态</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$reasons = get_option( 'tp_aftersale_reasons_list', array() );
					if ( empty( $reasons ) || ! is_array( $reasons ) ) {
						$reasons = array(
							array( 'name' => '拍错 / 规格多拍 / 不喜欢', 'type' => '退货退款 / 仅退款', 'proof' => '否', 'status' => 'active' ),
							array( 'name' => '商品质量问题 / 破损漏液', 'type' => '退货退款', 'proof' => '是 (需传图)', 'status' => 'active' ),
							array( 'name' => '少件 / 漏发 / 错发', 'type' => '仅退款 / 补发', 'proof' => '是', 'status' => 'active' ),
						);
					}
					foreach ( $reasons as $r ) :
					?>
					<tr>
						<td><strong><?php echo esc_html( $r['name'] ?? '' ); ?></strong></td>
						<td><?php echo esc_html( $r['type'] ?? '退货退款' ); ?></td>
						<td><?php echo esc_html( $r['proof'] ?? '否' ); ?></td>
						<td><span class="tp-badge-success"><?php echo ( ( $r['status'] ?? 'active' ) === 'active' ) ? '启用中' : '已停用'; ?></span></td>
						<td style="text-align:right;">
							<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick="editReason('<?php echo esc_js( $r['name'] ?? '' ); ?>');">编辑</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 售后原因新增/编辑弹窗 -->
	<div id="modal-aftersale-reason" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 id="modal-reason-title">🏷️ 添加售后原因</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-aftersale-reason');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">维权原因名称：</label>
					<input type="text" id="reason-name-input" class="tp-input" style="width:100%;" placeholder="例如：物流停滞 / 包装严重破损">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">适用售后类型：</label>
					<select class="tp-input" style="width:100%;">
						<option>退货退款 / 仅退款</option>
						<option>仅退款</option>
						<option>退货退款</option>
						<option>换货 / 补发</option>
					</select>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-aftersale-reason');">取消</button>
				<button class="tp-btn-primary" onclick="submitSaveReason();">保存原因</button>
			</div>
		</div>
	</div>

	<script>
		function addReason() {
			document.getElementById('modal-reason-title').innerText = '🏷️ 添加售后原因';
			document.getElementById('reason-name-input').value = '';
			tpOpenModal('modal-aftersale-reason');
		}
		function editReason(name) {
			document.getElementById('modal-reason-title').innerText = '🏷️ 编辑售后原因 - ' + name;
			document.getElementById('reason-name-input').value = name;
			tpOpenModal('modal-aftersale-reason');
		}
		function submitSaveReason() {
			const val = document.getElementById('reason-name-input').value.trim();
			if (!val) { alert('请输入原因名称！'); return; }
			jQuery.post(ajaxurl, {
				action: 'tp_save_aftersale_reason',
				reason_name: val
			}, function(res) {
				tpCloseModal('modal-aftersale-reason');
				if (res.success) {
					tpToast(res.data.message);
					setTimeout(() => location.reload(), 600);
				} else {
					tpToast(res.data?.message || '保存失败');
				}
			});
		}
	</script>
	<?php
}

/**
 * 8. 通用设置页面 (Item 13)
 */
function tp_render_order_settings_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	tp_order_modal_common_scripts();
	$settings = get_option( 'tp_order_rules_settings', array(
		'auto_close_hours' => 24,
		'auto_confirm_days' => 7,
		'aftersale_limit_days' => 7,
		'enable_auto_refund' => true,
	) );
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-admin-generic" style="color:#2563eb;"></span> <?php _e( '订单通用履约规则', 'tradepro' ); ?></h1>
				<p><?php _e( '设置未付款自动关闭时效、自动确认收货时效及退款风控拦截阈值', 'tradepro' ); ?></p>
			</div>
		</div>

		<div class="tp-card" style="max-width:800px;">
			<form id="order-rules-form" onsubmit="submitOrderRules(event);">
				<div style="margin-bottom:20px;">
					<label style="font-weight:600; display:block; margin-bottom:8px;">未付款订单自动关闭时限：</label>
					<div style="display:flex; align-items:center; gap:10px;">
						<input type="number" id="auto_close_hours" class="tp-input" value="<?php echo esc_attr($settings['auto_close_hours']); ?>" style="width:120px;">
						<span style="color:#64748b;">小时（超时未支付将自动关闭并回退库存）</span>
					</div>
				</div>

				<div style="margin-bottom:20px;">
					<label style="font-weight:600; display:block; margin-bottom:8px;">发货后自动确认收货时限：</label>
					<div style="display:flex; align-items:center; gap:10px;">
						<input type="number" id="auto_confirm_days" class="tp-input" value="<?php echo esc_attr($settings['auto_confirm_days']); ?>" style="width:120px;">
						<span style="color:#64748b;">天（自发货之日起计算）</span>
					</div>
				</div>

				<div style="margin-bottom:20px;">
					<label style="font-weight:600; display:block; margin-bottom:8px;">确认收货后可发起售后时效：</label>
					<div style="display:flex; align-items:center; gap:10px;">
						<input type="number" id="aftersale_limit_days" class="tp-input" value="<?php echo esc_attr($settings['aftersale_limit_days']); ?>" style="width:120px;">
						<span style="color:#64748b;">天（支持 7 天无理由售后）</span>
					</div>
				</div>

				<div style="margin-bottom:24px;">
					<label style="font-weight:600; display:block; margin-bottom:8px;">极速退款通道：</label>
					<label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
						<input type="checkbox" id="enable_auto_refund" value="1" <?php checked(!empty($settings['enable_auto_refund'])); ?>>
						<span>待发货状态下买家申请退款，系统免人工审核自动原路退款</span>
					</label>
				</div>

				<button type="submit" class="tp-btn-primary" style="height:36px; padding:0 24px;"><?php _e( '保存履约规则配置', 'tradepro' ); ?></button>
			</form>
		</div>
	</div>

	<script>
		function submitOrderRules(e) {
			e.preventDefault();
			jQuery.post(ajaxurl, {
				action: 'tp_save_order_rules',
				auto_close_hours: document.getElementById('auto_close_hours').value,
				auto_confirm_days: document.getElementById('auto_confirm_days').value,
				aftersale_limit_days: document.getElementById('aftersale_limit_days').value,
				enable_auto_refund: document.getElementById('enable_auto_refund').checked ? 1 : 0
			}, function(res) {
				if (res.success) {
					tpToast(res.data.message);
				}
			});
		}
	</script>
	<?php
}
