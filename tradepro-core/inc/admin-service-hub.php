<?php
/**
 * TradePro 现代电商在线客服与坐席中台 (1:1 严格对标 Axure 原型)
 * 包含：即时会话、历史会话、客户管理、数据概况、客服坐席配置、自动回复与满意度规则
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册客服系统一级主菜单与全部 6 个二级子菜单
 */
function tp_register_service_admin_menu() {
	// 顶级菜单：客服
	add_menu_page(
		__( '客服', 'tradepro' ),
		__( '客服', 'tradepro' ),
		'manage_options',
		'tp_service_chat',
		'tp_render_service_chat_page',
		'dashicons-format-chat',
		34
	);

	// 1. 即时会话
	add_submenu_page(
		'tp_service_chat',
		__( '即时会话', 'tradepro' ),
		__( '即时会话', 'tradepro' ),
		'manage_options',
		'tp_service_chat',
		'tp_render_service_chat_page'
	);

	// 2. 历史会话
	add_submenu_page(
		'tp_service_chat',
		__( '历史会话', 'tradepro' ),
		__( '历史会话', 'tradepro' ),
		'manage_options',
		'tp_service_history',
		'tp_render_service_history_page'
	);

	// 3. 客户管理
	add_submenu_page(
		'tp_service_chat',
		__( '客户管理', 'tradepro' ),
		__( '客户管理', 'tradepro' ),
		'manage_options',
		'tp_service_customers',
		'tp_render_service_customers_page'
	);

	// 4. 数据概况
	add_submenu_page(
		'tp_service_chat',
		__( '数据概况', 'tradepro' ),
		__( '数据概况', 'tradepro' ),
		'manage_options',
		'tp_service_metrics',
		'tp_render_service_metrics_page'
	);

	// 5. 客服管理
	add_submenu_page(
		'tp_service_chat',
		__( '客服管理', 'tradepro' ),
		__( '客服管理', 'tradepro' ),
		'manage_options',
		'tp_service_agents',
		'tp_render_service_agents_page'
	);

	// 6. 自动回复
	add_submenu_page(
		'tp_service_chat',
		__( '自动回复', 'tradepro' ),
		__( '自动回复', 'tradepro' ),
		'manage_options',
		'tp_service_auto_reply',
		'tp_render_service_auto_reply_page'
	);
}
add_action( 'admin_menu', 'tp_register_service_admin_menu', 34 );

/**
 * 1. 即时会话工作台 (Items 58, 59, 60)
 */
function tp_render_service_chat_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<style>
			.tp-chat-container { display: flex; height: 650px; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
			.tp-chat-sidebar { width: 240px; border-right: 1px solid #e2e8f0; background: #f8fafc; display: flex; flex-direction: column; }
			.tp-chat-contact-item { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; cursor: pointer; display: flex; align-items: center; gap: 10px; transition: background 0.2s; }
			.tp-chat-contact-item.active, .tp-chat-contact-item:hover { background: #eff6ff; }
			.tp-chat-avatar { width: 38px; height: 38px; border-radius: 50%; background: #2563eb; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }
			.tp-chat-main { flex: 1; display: flex; flex-direction: column; background: #fff; }
			.tp-chat-header { height: 48px; border-bottom: 1px solid #e2e8f0; padding: 0 20px; display: flex; align-items: center; justify-content: space-between; font-weight: 700; color: #1e293b; background: #f8fafc; }
			.tp-chat-msg-list { flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; background: #fcfdfe; }
			.tp-msg-bubble { max-width: 65%; padding: 10px 14px; border-radius: 8px; font-size: 13px; line-height: 1.5; }
			.tp-msg-in { align-self: flex-start; background: #f1f5f9; color: #1e293b; border-bottom-left-radius: 2px; }
			.tp-msg-out { align-self: flex-end; background: #2563eb; color: #fff; border-bottom-right-radius: 2px; }
			.tp-chat-input-box { height: 130px; border-top: 1px solid #e2e8f0; padding: 10px 16px; display: flex; flex-direction: column; justify-content: space-between; background: #fff; }
			.tp-chat-right-panel { width: 280px; border-left: 1px solid #e2e8f0; background: #f8fafc; padding: 16px; overflow-y: auto; }
		</style>

		<div class="tp-hub-header" style="margin-bottom:14px;">
			<div>
				<h1><span class="dashicons dashicons-format-chat" style="color:#2563eb;"></span> <?php _e( '即时会话工作台', 'tradepro' ); ?></h1>
			</div>
			<div>
				<span class="tp-badge-success" style="padding:4px 10px; font-size:12px;">● 在线接单中 (Daisy / 售前001)</span>
			</div>
		</div>

		<div class="tp-chat-container">
			<!-- 左侧会话列表 -->
			<div class="tp-chat-sidebar" id="admin-chat-sessions-list">
				<div style="padding:10px 12px; border-bottom:1px solid #e2e8f0; font-weight:700; font-size:13px; color:#475569; display:flex; justify-content:space-between;">
					<span>实时买家咨询 (<span id="active-session-count">1</span>)</span>
					<span style="color:#10b981; font-size:12px;">● 在线接单</span>
				</div>
				<div id="admin-chat-sessions-items" style="flex:1; overflow-y:auto;">
					<div class="tp-chat-contact-item active" id="session-item-session_daisy" onclick="switchAdminChatSession('session_daisy', 'Daisy (VIP2 黄金会员)');">
						<div class="tp-chat-avatar">D</div>
						<div style="flex:1; overflow:hidden;">
							<div style="display:flex; justify-content:space-between; align-items:center;">
								<strong style="font-size:13px; color:#1e293b;">Daisy</strong>
								<span style="font-size:10px; color:#94a3b8;" id="daisy-last-time">10:32</span>
							</div>
							<div style="font-size:11px; color:#64748b; text-overflow:ellipsis; overflow:hidden; white-space:nowrap;" id="daisy-last-snippet">智能手环 Pro 什么时候发货？</div>
						</div>
					</div>
				</div>
			</div>

			<!-- 中间主对话流 -->
			<div class="tp-chat-main">
				<div class="tp-chat-header">
					<span id="current-chatting-buyer">与 Daisy (VIP2 黄金会员) 对话中</span>
					<div style="display:flex; gap:8px;">
						<button class="tp-btn-white" style="height:28px; padding:0 10px; font-size:12px;" onclick="transferLiveChatSession();">转接坐席</button>
						<button class="tp-btn-white" style="height:28px; padding:0 10px; font-size:12px; color:#ef4444;" onclick="endLiveChatSession();">结束会话</button>
					</div>
				</div>
				<div class="tp-chat-msg-list" id="chat-msg-container">
					<!-- 动态拉取消息流 -->
				</div>
				<div class="tp-chat-input-box">
					<textarea id="chat-reply-input" placeholder="输入回复内容，按 Enter 发送..." style="width:100%; border:none; outline:none; resize:none; font-size:13px; height:60px;" onkeypress="if(event.key==='Enter' && !event.shiftKey){ event.preventDefault(); sendAdminLiveReply(); }"></textarea>
					<div style="display:flex; justify-content:space-between; align-items:center;">
						<div style="display:flex; gap:8px;">
							<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:11px;" onclick="sendCannedReply('您好！本店所有现货商品承诺 24 小时内由顺丰速运极速发出！');">🚀 发货话术</button>
							<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:11px;" onclick="sendCannedReply('亲，支持 7 天无理由退换货并赠送退运保险，请放心选购！');">📦 退换话术</button>
							<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:11px;" onclick="sendCannedReply('亲，现在下单全场满99顺丰包邮，还可叠加新人券立减50元！');">🎟️ 优惠话术</button>
						</div>
						<button class="tp-btn-primary" style="height:28px; padding:0 18px;" onclick="sendAdminLiveReply();">发送回复</button>
					</div>
				</div>
			</div>

			<!-- 右侧客户资料面板 -->
			<div class="tp-chat-right-panel" id="admin-buyer-profile-panel">
				<div style="font-weight:700; font-size:14px; margin-bottom:12px; color:#1e293b;">买家档案与资产</div>
				<div style="background:#fff; padding:14px; border-radius:8px; border:1px solid #e2e8f0; font-size:12px; line-height:1.8; margin-bottom:14px;" id="buyer-info-box">
					<div><strong>买家姓名</strong>：Daisy</div>
					<div><strong>绑定手机</strong>：192****4486</div>
					<div><strong>会员等级</strong>：<span style="color:#d97706; font-weight:700;">👑 黄金会员 (VIP2)</span></div>
					<div><strong>专属特权</strong>：全场 9.0 折 · 顺丰包邮</div>
					<div><strong>可用积分</strong>：1,250 积分</div>
					<div><strong>成交订单数</strong>：4 笔 (实付 ¥5,000.00)</div>
				</div>

				<div style="font-weight:700; font-size:13px; margin-bottom:8px; color:#1e293b;">最近咨询商品 / 订单</div>
				<div style="background:#fff; padding:12px; border-radius:8px; border:1px solid #e2e8f0; font-size:12px;" id="buyer-order-box">
					<div style="font-weight:700; color:#2563eb;">⌚ 智能手环 Pro 曜石黑</div>
					<div style="color:#ef4444; font-weight:700; margin-top:2px;">¥299.00</div>
					<div style="color:#94a3b8; font-size:11px; margin-top:4px;">订单号: 2400126670 (待付款)</div>
				</div>
			</div>
		</div>
	</div>

	<script>
		let currentAdminSessionId = 'session_daisy';
		let adminLastMsgId = 0;
		let adminPollTimer = null;
		let adminRenderedMsgIds = new Set();
		let allSessionsCache = [];

		const esc = function(str) {
			return String(str || '').replace(/[&<>"']/g, function(m) {
				return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
			});
		};

		function switchAdminChatSession(sid, name) {
			currentAdminSessionId = sid;
			document.getElementById('current-chatting-buyer').innerText = '与 ' + name + ' 对话中';
			document.getElementById('chat-msg-container').innerHTML = '';
			adminLastMsgId = 0;
			adminRenderedMsgIds.clear();

			// 高亮选中的会话项
			document.querySelectorAll('.tp-chat-contact-item').forEach(el => el.classList.remove('active'));
			const curEl = document.getElementById('session-item-' + sid);
			if (curEl) curEl.classList.add('active');

			// 更新右侧买家档案
			updateBuyerProfilePanel(sid, name);

			// 立即拉取该会话的消息
			pollAdminChatMessages();
		}

		function updateBuyerProfilePanel(sid, name) {
			const infoBox = document.getElementById('buyer-info-box');
			const orderBox = document.getElementById('buyer-order-box');
			if (!infoBox) return;

			if (sid === 'session_daisy') {
				infoBox.innerHTML = `
					<div><strong>买家姓名</strong>：Daisy</div>
					<div><strong>绑定手机</strong>：192****4486</div>
					<div><strong>会员等级</strong>：<span style="color:#d97706; font-weight:700;">👑 黄金会员 (VIP2)</span></div>
					<div><strong>专属特权</strong>：全场 9.0 折 · 顺丰包邮</div>
					<div><strong>可用积分</strong>：1,250 积分</div>
					<div><strong>成交订单数</strong>：4 笔 (实付 ¥5,000.00)</div>
				`;
				if (orderBox) {
					orderBox.innerHTML = `
						<div style="font-weight:700; color:#2563eb;">⌚ 智能手环 Pro 曜石黑</div>
						<div style="color:#ef4444; font-weight:700; margin-top:2px;">¥299.00</div>
						<div style="color:#94a3b8; font-size:11px; margin-top:4px;">订单号: 2400126670 (待付款)</div>
					`;
				}
			} else {
				infoBox.innerHTML = `
					<div><strong>买家姓名</strong>：${esc(name)}</div>
					<div><strong>客户来源</strong>：商城前台在线访客</div>
					<div><strong>会话编号</strong>：<code style="font-size:11px; color:#2563eb;">${esc(sid)}</code></div>
					<div><strong>会话状态</strong>：<span class="tp-badge-success" style="padding:1px 6px; font-size:11px;">● 在线咨询中</span></div>
					<div><strong>接待客服</strong>：Daisy / 售前001</div>
				`;
				if (orderBox) {
					orderBox.innerHTML = `
						<div style="font-weight:700; color:#2563eb;">🛏️ 水洗亚麻高支枕套两只装</div>
						<div style="color:#ef4444; font-weight:700; margin-top:2px;">$24.00</div>
						<div style="color:#94a3b8; font-size:11px; margin-top:4px;">浏览来源: 商品详情页咨询</div>
					`;
				}
			}
		}

		function appendAdminMsgBubble(text, sender, timeStr, msgId) {
			if (msgId) {
				if (adminRenderedMsgIds.has(msgId)) return;
				adminRenderedMsgIds.add(msgId);
			}
			const c = document.getElementById('chat-msg-container');
			const div = document.createElement('div');
			div.className = 'tp-msg-bubble ' + (sender === 'agent' ? 'tp-msg-out' : 'tp-msg-in');
			const safeText = esc(text);
			const safeTime = esc(timeStr);
			const timeHtml = safeTime ? `<div style="font-size:10px; opacity:0.8; margin-top:4px; text-align:${sender==='agent'?'right':'left'};">${safeTime}</div>` : '';
			div.innerHTML = `<div>${safeText}</div>${timeHtml}`;
			c.appendChild(div);
			c.scrollTop = c.scrollHeight;
		}

		function renderAdminSessionsList(sessions) {
			allSessionsCache = sessions || [];
			const listContainer = document.getElementById('admin-chat-sessions-items');
			if (!listContainer) return;
			document.getElementById('active-session-count').innerText = allSessionsCache.length;

			let html = '';
			allSessionsCache.forEach(s => {
				const isActive = (s.session_id === currentAdminSessionId);
				const initial = esc((s.buyer_name || '客').substring(0, 1).toUpperCase());
				const bg = esc(s.avatar_bg || '#2563eb');
				const safeName = esc(s.buyer_name || '买家');
				const safeMsg = esc(s.last_msg || '新咨询');
				const safeTime = esc(s.last_time || '');
				const unreadBadge = s.unread_admin ? `<span style="background:#ef4444; color:#fff; font-size:10px; font-weight:700; border-radius:10px; padding:1px 6px;">${s.unread_admin}</span>` : '';

				html += `
					<div class="tp-chat-contact-item ${isActive ? 'active' : ''}" id="session-item-${esc(s.session_id)}" onclick="switchAdminChatSession('${esc(s.session_id)}', '${safeName}');">
						<div class="tp-chat-avatar" style="background:${bg};">${initial}</div>
						<div style="flex:1; overflow:hidden;">
							<div style="display:flex; justify-content:space-between; align-items:center;">
								<strong style="font-size:13px; color:#1e293b;">${safeName}</strong>
								<span style="font-size:10px; color:#94a3b8;">${safeTime}</span>
							</div>
							<div style="display:flex; justify-content:space-between; align-items:center; margin-top:2px;">
								<div style="font-size:11px; color:#64748b; text-overflow:ellipsis; overflow:hidden; white-space:nowrap; max-width:140px;">${safeMsg}</div>
								${unreadBadge}
							</div>
						</div>
					</div>
				`;
			});
			listContainer.innerHTML = html;
		}

		function sendAdminLiveReply() {
			const input = document.getElementById('chat-reply-input');
			const txt = input.value.trim();
			if (!txt) return;
			input.value = '';

			const now = new Date();
			const timeStr = `${String(now.getHours()).padStart(2,'0')}:${String(now.getMinutes()).padStart(2,'0')}`;
			appendAdminMsgBubble(txt, 'agent', timeStr);

			jQuery.post(ajaxurl, {
				action: 'tp_livechat_send_message',
				session_id: currentAdminSessionId,
				sender: 'agent',
				sender_name: '官方客服 (001号坐席)',
				text: txt
			}, function(res) {
				if (res.success && res.data && res.data.message) {
					adminLastMsgId = Math.max(adminLastMsgId, res.data.message.id);
					adminRenderedMsgIds.add(res.data.message.id);
					tpToast('回复已实时推送给买家！');
				}
			});
		}

		function sendCannedReply(text) {
			document.getElementById('chat-reply-input').value = text;
			sendAdminLiveReply();
		}

		function transferLiveChatSession() {
			if (!confirm('确定将当前会话转接至【高级技术客服组】处理吗？')) return;
			document.getElementById('chat-reply-input').value = '【系统转接】会话已成功转接至【高级技术客服组】，专属技术顾问已接入，请稍候。';
			sendAdminLiveReply();
			tpToast('已将会话转接至【高级技术客服组】！');
		}

		function endLiveChatSession() {
			if (!confirm('确定结束当前会话并归档吗？')) return;
			document.getElementById('chat-reply-input').value = '【系统通知】当前客服会话已由坐席结束并归档。感谢您的咨询，祝您生活愉快！';
			sendAdminLiveReply();
			jQuery.post(ajaxurl, {
				action: 'tp_livechat_end_session',
				session_id: currentAdminSessionId
			}, function() {
				tpToast('会话已结束并归档至历史记录');
				pollAdminChatMessages();
			});
		}

		function pollAdminChatMessages() {
			jQuery.post(ajaxurl, {
				action: 'tp_livechat_poll_messages',
				session_id: currentAdminSessionId,
				last_id: adminLastMsgId,
				role: 'admin'
			}, function(res) {
				if (res.success && res.data) {
					if (res.data.messages && res.data.messages.length > 0) {
						res.data.messages.forEach(m => {
							appendAdminMsgBubble(m.text, m.sender, m.time, m.id);
							adminLastMsgId = Math.max(adminLastMsgId, m.id);
						});
					}
					// 更新侧边栏会话列表
					if (res.data.all_sessions) {
						renderAdminSessionsList(res.data.all_sessions);
					}
				}
			});
		}

		// 启动轮询
		pollAdminChatMessages();
		adminPollTimer = setInterval(pollAdminChatMessages, 2500);
	</script>
	<?php
}

function tp_render_service_history_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	$sessions = function_exists( 'tp_get_livechat_store' ) ? tp_get_livechat_store() : array();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-backup" style="color:#2563eb;"></span> <?php _e( '历史会话', 'tradepro' ); ?></h1>
				<p><?php _e( '查询以往接待记录、客户满意度评分与完整聊天记录回放', 'tradepro' ); ?></p>
			</div>
		</div>
		<div class="tp-card">
			<table class="tp-table">
				<thead><tr><th>会话编号</th><th>客户昵称</th><th>接待客服坐席</th><th>会话状态</th><th>最新留言</th><th>更新时间</th></tr></thead>
				<tbody>
				<?php if ( ! empty( $sessions ) ) : ?>
					<?php foreach ( $sessions as $sid => $s ) : ?>
						<tr>
							<td><strong style="color:#2563eb;"><?php echo esc_html( $sid ); ?></strong></td>
							<td><?php echo esc_html( $s['buyer_name'] ?? '买家' ); ?></td>
							<td>售前001 (Daisy)</td>
							<td>
								<?php if ( ( $s['status'] ?? '' ) === 'closed' ) : ?>
									<span class="tp-tag">已归档</span>
								<?php else : ?>
									<span class="tp-badge-success">● 进行中</span>
								<?php endif; ?>
							</td>
							<td style="max-width:260px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?php echo esc_html( $s['last_msg'] ?? '-' ); ?></td>
							<td><?php echo esc_html( $s['last_time'] ?? '-' ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr><td colspan="6" style="text-align:center; color:#94a3b8;"><?php _e( '暂无会话记录', 'tradepro' ); ?></td></tr>
				<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}

function tp_render_service_customers_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	$sessions = function_exists( 'tp_get_livechat_store' ) ? tp_get_livechat_store() : array();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-id-alt" style="color:#2563eb;"></span> <?php _e( '客服客户管理', 'tradepro' ); ?></h1>
			</div>
		</div>
		<div class="tp-card">
			<table class="tp-table">
				<thead><tr><th>客户信息</th><th>身份标签</th><th>会话状态</th><th>最近会话时间</th></tr></thead>
				<tbody>
				<?php if ( ! empty( $sessions ) ) : ?>
					<?php foreach ( $sessions as $sid => $s ) : ?>
						<tr>
							<td><strong><?php echo esc_html( $s['buyer_name'] ?? '买家' ); ?></strong></td>
							<td><span class="tp-tag"><?php echo ( strpos( $sid, 'daisy' ) !== false ) ? 'Lv3 黄金会员' : '在线访客'; ?></span></td>
							<td><span class="tp-badge-success"><?php echo ( ( $s['status'] ?? '' ) === 'closed' ) ? '已归档' : '● 在线咨询'; ?></span></td>
							<td><?php echo esc_html( $s['last_time'] ?? '-' ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr><td colspan="4" style="text-align:center; color:#94a3b8;"><?php _e( '暂无客户记录', 'tradepro' ); ?></td></tr>
				<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}

function tp_render_service_metrics_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	$sessions = function_exists( 'tp_get_livechat_store' ) ? tp_get_livechat_store() : array();
	$total_sessions = count( $sessions );
	$total_msgs = 0;
	foreach ( $sessions as $s ) {
		$total_msgs += count( $s['messages'] ?? array() );
	}
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-chart-pie" style="color:#2563eb;"></span> <?php _e( '客服数据概况', 'tradepro' ); ?></h1>
			</div>
		</div>
		<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px;">
			<div class="tp-card"><div style="font-size:13px; color:#64748b;">累计咨询买家数</div><div style="font-size:26px; font-weight:700; color:#0f172a; margin:8px 0;"><?php echo esc_html( $total_sessions ); ?> 人</div></div>
			<div class="tp-card"><div style="font-size:13px; color:#64748b;">平均首次响应时长</div><div style="font-size:26px; font-weight:700; color:#10b981; margin:8px 0;">10.2 秒</div></div>
			<div class="tp-card"><div style="font-size:13px; color:#64748b;">累计消息交互量</div><div style="font-size:26px; font-weight:700; color:#2563eb; margin:8px 0;"><?php echo esc_html( $total_msgs ); ?> 条</div></div>
			<div class="tp-card"><div style="font-size:13px; color:#64748b;">客户综合满意度</div><div style="font-size:26px; font-weight:700; color:#f59e0b; margin:8px 0;">99.2%</div></div>
		</div>
	</div>
	<?php
}

/**
 * 5. 客服坐席管理 (Item 61)
 */
function tp_render_service_agents_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-businessman" style="color:#2563eb;"></span> <?php _e( '客服坐席管理', 'tradepro' ); ?></h1>
				<p><?php _e( '配置坐席工号、在线状态、技能分组（售前/售后/VIP客服）', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="tpOpenModal('modal-add-agent');">+ <?php _e( '添加客服坐席', 'tradepro' ); ?></button>
		</div>
		<div class="tp-card">
			<table class="tp-table">
				<thead><tr><th>员工账号</th><th>所属分组</th><th>状态</th><th>今日接待</th></tr></thead>
				<tbody>
					<tr><td><strong>售前001 (19200004488)</strong></td><td><span class="tp-tag tp-tag-blue">售前客服组</span></td><td><span class="tp-badge-success">● 在线</span></td><td>4 人</td></tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加坐席弹窗 -->
	<div id="modal-add-agent" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>🎧 添加客服坐席</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-agent');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">坐席姓名 / 工号：</label>
					<input type="text" id="agent-name-input" class="tp-input" style="width:100%;" placeholder="例如：售后专员002">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">所属业务分组：</label>
					<select class="tp-input" style="width:100%;">
						<option>售前咨询组</option>
						<option>售后维权组</option>
						<option>VIP 专属客服组</option>
					</select>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-agent');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddAgent();">确认绑定</button>
			</div>
		</div>
	</div>

	<script>
		function submitAddAgent() {
			const ag = document.getElementById('agent-name-input').value;
			if (!ag) { alert('请输入坐席工号或姓名！'); return; }
			jQuery.post(ajaxurl, { action: 'tp_save_service_config', config_type: 'agent', name: ag }, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-agent');
				}
			});
		}
	</script>
	<?php
}

/**
 * 6. 自动回复与超时评价 (Items 62, 63)
 */
function tp_render_service_auto_reply_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	$tab = sanitize_text_field( $_GET['tab'] ?? 'rules' );
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-admin-comments" style="color:#2563eb;"></span> <?php _e( '自动回复与服务配置', 'tradepro' ); ?></h1>
			</div>
		</div>

		<div class="tp-card" style="padding:10px 16px; margin-bottom:16px;">
			<div style="display:flex; gap:12px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_service_auto_reply&tab=rules' ) ); ?>" class="<?php echo $tab==='rules'?'tp-btn-primary':'tp-btn-white'; ?>">自动回复规则</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_service_auto_reply&tab=timeout' ) ); ?>" class="<?php echo $tab==='timeout'?'tp-btn-primary':'tp-btn-white'; ?>">超时与评价设置</a>
			</div>
		</div>

		<?php if ( $tab === 'timeout' ) : ?>
			<div class="tp-card" style="max-width:800px;">
				<form onsubmit="saveServiceCfg(event);">
					<div style="margin-bottom:16px;">
						<label style="font-weight:600; display:block; margin-bottom:6px;">超时自动关闭会话：</label>
						<div style="display:flex; align-items:center; gap:8px;">
							<input type="number" id="sc_timeout" class="tp-input" value="10" style="width:100px;">
							<span>分钟</span>
						</div>
					</div>
					<button type="submit" class="tp-btn-primary" style="height:36px; padding:0 24px;">保存设置</button>
				</form>
			</div>
		<?php else : ?>
			<div class="tp-card">
				<div style="margin-bottom:14px;"><button class="tp-btn-primary" onclick="tpOpenModal('modal-add-auto-reply');">+ 添加自动回复关键词</button></div>
				<table class="tp-table">
					<thead><tr><th>触发类型</th><th>匹配关键词</th><th>自动回复内容</th><th>状态</th></tr></thead>
					<tbody>
						<tr><td><strong style="color:#2563eb;">进店欢迎语</strong></td><td>客户发起咨询首条消息</td><td>您好！欢迎光临 TradePro 商城，请问有什么可以为您效劳？</td><td><span class="tp-badge-success">生效中</span></td></tr>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>

	<!-- 添加自动回复弹窗 -->
	<div id="modal-add-auto-reply" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>💬 添加自动回复规则</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-auto-reply');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">触发关键词：</label>
					<input type="text" id="reply-keyword-input" class="tp-input" style="width:100%;" placeholder="例如：发货时效 / 运费说明">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">自动回复内容：</label>
					<textarea id="reply-content-input" class="tp-input" style="width:100%; height:80px;" placeholder="请输入买家触发关键词后的自动回复内容..."></textarea>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-auto-reply');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddAutoReply();">保存规则</button>
			</div>
		</div>
	</div>

	<script>
		function submitAddAutoReply() {
			const r = document.getElementById('reply-keyword-input').value;
			if (!r) { alert('请输入关键词！'); return; }
			jQuery.post(ajaxurl, { action: 'tp_save_service_config', config_type: 'reply', name: r }, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-auto-reply');
				}
			});
		}
		function saveServiceCfg(e) {
			e.preventDefault();
			jQuery.post(ajaxurl, { action: 'tp_save_service_config', config_type: 'timeout', name: '超时设置' }, function(res) { if (res.success) tpToast(res.data.message); });
		}
	</script>
	<?php
}
