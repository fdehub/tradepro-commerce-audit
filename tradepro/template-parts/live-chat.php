<?php
/**
 * TradePro 前台全站即时在线客服悬浮窗组件 (Live Chat Widget)
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div id="tp-livechat-widget" style="position:fixed; bottom:24px; right:24px; z-index:99990; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; pointer-events:none;">
	<!-- 右下角全局悬浮客服触发球 -->
	<div id="tp-chat-trigger" onclick="toggleLiveChat();" style="pointer-events:auto; width:52px; height:52px; border-radius:50%; background:#2563eb; color:#ffffff; display:flex; align-items:center; justify-content:center; box-shadow:0 8px 24px rgba(37,99,235,0.4); cursor:pointer; transition:all 0.25s cubic-bezier(0.4, 0, 0.2, 1); position:relative;" onmouseenter="this.style.transform='scale(1.08)'" onmouseleave="this.style.transform='scale(1)'" title="在线客服咨询">
		<svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M12 1a9 9 0 0 0-9 9v7c0 1.66 1.34 3 3 3h3v-8H5v-2a7 7 0 0 1 14 0v2h-4v8h3c1.66 0 3-1.34 3-3v-7a9 9 0 0 0-9-9z"/></svg>
		<span style="position:absolute; top:2px; right:2px; width:10px; height:10px; border-radius:50%; background:#10b981; border:2px solid #fff;"></span>
	</div>

	<!-- 展开的聊天面板 -->
	<div id="tp-chat-box" style="display:none; width:360px; max-width:calc(100vw - 40px); height:520px; max-height:80vh; background:var(--tp-bg-soft); border-radius:16px; box-shadow:0 20px 40px rgba(0,0,0,0.18); border:1px solid rgba(128,128,128,0.2); flex-direction:column; overflow:hidden; position:absolute; bottom:64px; right:0; pointer-events:auto;">
		
		<!-- 头部 -->
		<div style="background:var(--tp-primary); color:var(--tp-primary-text); padding:16px 20px; display:flex; justify-content:space-between; align-items:center;">
			<div style="display:flex; align-items:center; gap:10px;">
				<div style="width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,0.2); display:flex; align-items:center; justify-content:center; font-size:18px;">🎧</div>
				<div>
					<div style="font-weight:700; font-size:15px;">TradePro 官方客服</div>
					<div style="font-size:11px; opacity:0.85; display:flex; align-items:center; gap:4px;">
						<span style="width:6px; height:6px; border-radius:50%; background:#10b981;"></span>
						<span>在线 · 平均10秒响应</span>
					</div>
				</div>
			</div>
			<span style="cursor:pointer; font-size:22px; opacity:0.8;" onclick="toggleLiveChat();">&times;</span>
		</div>

		<!-- 快捷常见问题提问胶囊 -->
		<div style="background:var(--tp-bg); border-bottom:1px solid rgba(128,128,128,0.2); padding:8px 12px; display:flex; gap:6px; overflow-x:auto; white-space:nowrap; font-size:12px;">
			<span style="background:var(--tp-bg-soft); color:var(--tp-primary); padding:4px 10px; border-radius:12px; cursor:pointer; border:1px solid rgba(128,128,128,0.2);" onclick="sendQuickFAQ('发货时效');">🚀 发货时效</span>
			<span style="background:var(--tp-bg-soft); color:var(--tp-primary); padding:4px 10px; border-radius:12px; cursor:pointer; border:1px solid rgba(128,128,128,0.2);" onclick="sendQuickFAQ('退换货政策');">📦 退换货政策</span>
			<span style="background:var(--tp-bg-soft); color:var(--tp-primary); padding:4px 10px; border-radius:12px; cursor:pointer; border:1px solid rgba(128,128,128,0.2);" onclick="sendQuickFAQ('优惠券如何领');">🎟️ 优惠券领取</span>
			<span style="background:var(--tp-bg-soft); color:var(--tp-primary); padding:4px 10px; border-radius:12px; cursor:pointer; border:1px solid rgba(128,128,128,0.2);" onclick="sendQuickFAQ('人工客服');">👨‍💼 转人工客服</span>
		</div>

		<!-- 消息流展示区 -->
		<div id="tp-chat-messages" style="flex:1; padding:16px; overflow-y:auto; display:flex; flex-direction:column; gap:12px; background:var(--tp-bg);">
			<!-- 客服欢迎语 -->
			<div style="display:flex; gap:8px; align-items:flex-start;">
				<div style="width:28px; height:28px; border-radius:50%; background:var(--tp-primary); color:var(--tp-primary-text); display:flex; align-items:center; justify-content:center; font-size:12px; flex-shrink:0;">客</div>
				<div style="background:var(--tp-bg-soft); color:var(--tp-text); padding:10px 14px; border-radius:0 12px 12px 12px; font-size:13px; max-width:80%; line-height:1.5; box-shadow:0 1px 2px rgba(0,0,0,0.05);">
					您好！欢迎光临 TradePro 官方商城 👋<br>我是您的专属客服小助手，请问有什么可以为您效劳？
				</div>
			</div>
		</div>

		<!-- 输入区 -->
		<div style="padding:12px; background:var(--tp-bg-soft); border-top:1px solid rgba(128,128,128,0.2); display:flex; gap:8px; align-items:center;">
			<input type="text" id="tp-chat-input" placeholder="输入您的问题..." style="flex:1; height:36px; border:1px solid rgba(128,128,128,0.25); background:var(--tp-bg); color:var(--tp-text); border-radius:20px; padding:0 14px; font-size:13px; outline:none;" onkeypress="if(event.key==='Enter') sendChatMessage();">
			<button type="button" onclick="sendChatMessage();" style="height:36px; width:36px; border-radius:50%; background:var(--tp-primary); color:var(--tp-primary-text); border:none; display:flex; align-items:center; justify-content:center; cursor:pointer; flex-shrink:0;">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
			</button>
		</div>
	</div>
</div>

<style>
@media (max-width: 480px) {
	#tp-livechat-widget {
		bottom: calc(75px + env(safe-area-inset-bottom)) !important;
		right: 16px !important;
	}
	#tp-chat-box {
		width: calc(100vw - 32px) !important;
		right: 0 !important;
		bottom: 60px !important;
		max-height: 75vh !important;
	}
	#tp-chat-trigger {
		width: 46px !important;
		height: 46px !important;
	}
}
</style>

<script>
const TP_AJAX_URL = '<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>';
let tpChatSessionId = localStorage.getItem('tp_chat_session_id');
if (!tpChatSessionId || tpChatSessionId === 'session_daisy') {
	tpChatSessionId = 'guest_' + Math.random().toString(36).substring(2, 9) + '_' + Date.now();
	localStorage.setItem('tp_chat_session_id', tpChatSessionId);
}
let tpChatSenderName = '<?php echo esc_js( is_user_logged_in() ? ( wp_get_current_user()->display_name ?: wp_get_current_user()->user_login ) : "顾客" ); ?>';
let tpChatLastMsgId = 0;
let tpChatPollTimer = null;
let isChatSending = false;

function toggleLiveChat() {
	const box = document.getElementById('tp-chat-box');
	if (box) {
		const isHidden = (box.style.display === 'none' || !box.style.display);
		box.style.display = isHidden ? 'flex' : 'none';
		if (isHidden) {
			const inp = document.getElementById('tp-chat-input');
			if (inp) inp.focus();
			// 立即初次拉取历史消息
			pollChatMessages();
			// 启动 2.5s 轮询
			if (!tpChatPollTimer) {
				tpChatPollTimer = setInterval(pollChatMessages, 2500);
			}
		} else {
			// 关闭浮窗时立即清除轮询定时器，杜绝后台空转发包与资源泄露
			if (tpChatPollTimer) {
				clearInterval(tpChatPollTimer);
				tpChatPollTimer = null;
			}
		}
	}
}

let tpChatRenderedMsgIds = new Set();

function escChatText(str) {
	const d = document.createElement('div');
	d.textContent = str || '';
	return d.innerHTML;
}

function appendChatMessage(text, isUser, timeStr, msgId) {
	if (msgId) {
		if (tpChatRenderedMsgIds.has(msgId)) return;
		tpChatRenderedMsgIds.add(msgId);
	}
	const container = document.getElementById('tp-chat-messages');
	if (!container) return;
	const row = document.createElement('div');
	if (msgId) row.setAttribute('data-msg-id', msgId);
	row.style.display = 'flex';
	row.style.gap = '8px';
	row.style.alignItems = 'flex-start';
	row.style.justifyContent = isUser ? 'flex-end' : 'flex-start';

	const safeText = escChatText(text);
	const timeHtml = timeStr ? `<div style="font-size:10px; color:#94a3b8; text-align:${isUser?'right':'left'}; margin-top:2px;">${escChatText(timeStr)}</div>` : '';

	if (isUser) {
		row.innerHTML = `
			<div>
				<div style="background:#2563eb; color:#ffffff; padding:10px 14px; border-radius:12px 0 12px 12px; font-size:13px; max-width:80%; line-height:1.5; box-shadow:0 1px 2px rgba(0,0,0,0.05); margin-left:auto; word-break:break-word;">
					${safeText}
				</div>
				${timeHtml}
			</div>
		`;
	} else {
		row.innerHTML = `
			<div style="width:28px; height:28px; border-radius:50%; background:var(--tp-primary); color:var(--tp-primary-text); display:flex; align-items:center; justify-content:center; font-size:12px; flex-shrink:0;">客</div>
			<div>
				<div style="background:var(--tp-bg-soft); color:var(--tp-text); padding:10px 14px; border-radius:0 12px 12px 12px; font-size:13px; max-width:80%; line-height:1.5; box-shadow:0 1px 2px rgba(0,0,0,0.05); word-break:break-word;">
					${safeText}
				</div>
				${timeHtml}
			</div>
		`;
	}

	container.appendChild(row);
	container.scrollTop = container.scrollHeight;
}

function sendChatMessage() {
	if (isChatSending) return;
	const input = document.getElementById('tp-chat-input');
	if (!input) return;
	const val = input.value.trim();
	if (!val) return;
	
	isChatSending = true;
	const now = new Date();
	const timeStr = `${String(now.getHours()).padStart(2,'0')}:${String(now.getMinutes()).padStart(2,'0')}`;
	appendChatMessage(val, true, timeStr);
	input.value = '';

	// 发送到后端真正保存
	const params = new URLSearchParams();
	params.append('action', 'tp_livechat_send_message');
	params.append('session_id', tpChatSessionId);
	params.append('sender', 'buyer');
	params.append('sender_name', tpChatSenderName);
	params.append('text', val);

	fetch(TP_AJAX_URL, {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: params.toString()
	}).then(r => r.json()).then(res => {
		isChatSending = false;
		if (res.success && res.data && res.data.message) {
			tpChatLastMsgId = Math.max(tpChatLastMsgId, res.data.message.id);
			if (res.data.message.id) {
				tpChatRenderedMsgIds.add(res.data.message.id);
			}
		}
	}).catch(() => {
		isChatSending = false;
	});

	// 本地智能 FAQ 触发辅助
	setTimeout(() => {
		let autoReply = '';
		if (val.includes('发货') || val.includes('快递')) {
			autoReply = '【智能小助手】商城现货订单 24 小时内由顺丰速运发出，可在“个人中心 -> 我的订单”实时追踪！';
		} else if (val.includes('退款') || val.includes('售后')) {
			autoReply = '【智能小助手】商城支持 7 天无理由退换并赠送退运险，可在个人中心直接发起！';
		}
		if (autoReply) {
			appendChatMessage(autoReply, false, timeStr);
		}
	}, 600);
}

function pollChatMessages() {
	// 若浮窗处于隐藏状态，立即退出不发送网络请求
	const box = document.getElementById('tp-chat-box');
	if (!box || box.style.display === 'none') return;

	const params = new URLSearchParams();
	params.append('action', 'tp_livechat_poll_messages');
	params.append('session_id', tpChatSessionId);
	params.append('last_id', tpChatLastMsgId);
	params.append('role', 'buyer');

	fetch(TP_AJAX_URL, {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: params.toString()
	}).then(r => r.json()).then(res => {
		if (res.success && res.data && res.data.messages && res.data.messages.length > 0) {
			res.data.messages.forEach(m => {
				const isUser = (m.sender === 'buyer');
				appendChatMessage(m.text, isUser, m.time, m.id);
				tpChatLastMsgId = Math.max(tpChatLastMsgId, m.id);
			});
		}
	}).catch(e => { /* 降噪日志 */ });
}

function sendQuickFAQ(topic) {
	const inp = document.getElementById('tp-chat-input');
	if (inp) {
		inp.value = topic;
		sendChatMessage();
	}
}
</script>
