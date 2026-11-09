<style id="tp-auth-styles">
.tp-auth-box {
    background: var(--tp-bg) !important;
    color: var(--tp-text) !important;
    border: 1px solid rgba(128,128,128,0.2) !important;
}
.tp-auth-tab-btn {
    flex: 1;
    padding: 8px 0;
    font-size: 14px;
    font-weight: 600;
    color: var(--tp-text);
    opacity: 0.6;
    border: none;
    border-bottom: 2px solid transparent;
    background: transparent;
    cursor: pointer;
    transition: all 0.2s ease;
}
.tp-auth-tab-btn.active {
    color: var(--tp-primary) !important;
    border-bottom: 2px solid var(--tp-primary) !important;
    opacity: 1 !important;
}
.tp-auth-box .tp-frontend-input {
    background: var(--tp-bg-soft) !important;
    color: var(--tp-text) !important;
    border: 1px solid rgba(128,128,128,0.25) !important;
}
.tp-auth-box label {
    color: var(--tp-text) !important;
    opacity: 0.85;
}
</style>
<?php
/**
 * TradePro 前台统一买家登录 / 注册模态弹窗
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div id="tp-auth-modal" class="tp-auth-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:99999; justify-content:center; align-items:center; backdrop-filter:blur(3px);">
	<div class="tp-auth-box" style="background:var(--tp-bg); border-radius:12px; width:400px; max-width:92%; padding:30px; box-shadow:0 20px 25px -5px rgba(0,0,0,0.2); position:relative; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
		<span style="position:absolute; top:16px; right:20px; font-size:24px; color:#94a3b8; cursor:pointer; line-height:1;" onclick="tpCloseAuthModal();">&times;</span>
		
		<div style="text-align:center; margin-bottom:24px;">
			<h2 style="margin:0 0 6px; font-size:22px; font-weight:700; color:var(--tp-text);" id="auth-box-title">会员登录</h2>
			<p style="margin:0; font-size:13px; color:var(--tp-text); opacity:0.7;" id="auth-box-subtitle">登录开启专属会员折扣与积分特权</p>
		</div>

		<!-- 选项卡：密码登录 / 快捷注册 -->
		<div style="display:flex; border-bottom:1px solid #e2e8f0; margin-bottom:20px;">
			<button type="button" id="tab-login-btn" class="tp-auth-tab-btn active" onclick="switchAuthTab('login');">登录</button>
			<button type="button" id="tab-reg-btn" class="tp-auth-tab-btn" onclick="switchAuthTab('register');">免费注册</button>
		</div>

		<!-- 登录表单 -->
		<form id="tp-login-form" onsubmit="handleBuyerLogin(event);">
			<div style="margin-bottom:14px;">
				<label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:4px;">手机号码 / 用户名：</label>
				<input type="text" id="login-username" class="tp-frontend-input" style="width:100%; height:38px; border:1px solid #cbd5e1; border-radius:6px; padding:0 12px; font-size:14px; box-sizing:border-box; outline:none;" placeholder="请输入手机号" value="19200004486" required>
			</div>
			<div style="margin-bottom:18px;">
				<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
					<label style="font-size:12px; font-weight:600; color:#475569;">登录密码：</label>
					<a href="javascript:void(0);" style="font-size:11px; color:var(--tp-primary); text-decoration:none;" onclick="tpCloseAuthModal(); if(typeof toggleLiveChat==='function'){ toggleLiveChat(); } else if(typeof tpToast==='function'){ tpToast('请联系在线客服协助找回密码'); }">忘记密码？</a>
				</div>
				<input type="password" id="login-password" class="tp-frontend-input" style="width:100%; height:38px; border:1px solid #cbd5e1; border-radius:6px; padding:0 12px; font-size:14px; box-sizing:border-box; outline:none;" placeholder="请输入密码" value="123456" required>
			</div>
			<button type="submit" style="width:100%; height:40px; background:var(--tp-primary); color:var(--tp-primary-text); border:none; border-radius:6px; font-size:15px; font-weight:600; cursor:pointer; transition:background 0.2s;">立即登录</button>
		</form>

		<!-- 注册表单 -->
		<form id="tp-register-form" style="display:none;" onsubmit="handleBuyerRegister(event);">
			<div style="margin-bottom:12px;">
				<label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:4px;">设置昵称：</label>
				<input type="text" id="reg-nickname" class="tp-frontend-input" style="width:100%; height:38px; border:1px solid #cbd5e1; border-radius:6px; padding:0 12px; font-size:14px; box-sizing:border-box; outline:none;" placeholder="例如：Daisy" required>
			</div>
			<div style="margin-bottom:12px;">
				<label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:4px;">手机号码：</label>
				<input type="tel" id="reg-phone" class="tp-frontend-input" style="width:100%; height:38px; border:1px solid #cbd5e1; border-radius:6px; padding:0 12px; font-size:14px; box-sizing:border-box; outline:none;" placeholder="请输入11位手机号" required>
			</div>
			<div style="margin-bottom:18px;">
				<label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:4px;">设置登录密码：</label>
				<input type="password" id="reg-password" class="tp-frontend-input" style="width:100%; height:38px; border:1px solid #cbd5e1; border-radius:6px; padding:0 12px; font-size:14px; box-sizing:border-box; outline:none;" placeholder="不少于6位密码" required>
			</div>
			<div style="margin-bottom:14px; font-size:12px; color:#64748b;">
				<label style="display:flex; align-items:center; gap:6px; cursor:pointer;">
					<input type="checkbox" checked required>
					<span>我已阅读并同意《用户注册与服务协议》</span>
				</label>
			</div>
			<button type="submit" style="width:100%; height:40px; background:var(--tp-primary); color:var(--tp-primary-text); border:none; border-radius:6px; font-size:15px; font-weight:600; cursor:pointer; transition:background 0.2s;">立即注册并领新人大礼包</button>
		</form>
	</div>
</div>

<script>
function tpOpenAuthModal(tab) {
	const modal = document.getElementById('tp-auth-modal');
	if (modal) {
		modal.style.display = 'flex';
		switchAuthTab(tab || 'login');
	}
}
function tpCloseAuthModal() {
	const modal = document.getElementById('tp-auth-modal');
	if (modal) modal.style.display = 'none';
}
function switchAuthTab(tab) {
	const loginForm = document.getElementById('tp-login-form');
	const regForm = document.getElementById('tp-register-form');
	const tabLogin = document.getElementById('tab-login-btn');
	const tabReg = document.getElementById('tab-reg-btn');
	const title = document.getElementById('auth-box-title');
	const subtitle = document.getElementById('auth-box-subtitle');

	if (tab === 'register') {
		loginForm.style.display = 'none';
		regForm.style.display = 'block';
		tabLogin.classList.remove('active');
		tabReg.classList.add('active');
		title.innerText = '免费注册新会员';
		subtitle.innerText = '注册即送 50 元立减券 + 500 积分大礼包';
	} else {
		loginForm.style.display = 'block';
		regForm.style.display = 'none';
		tabReg.classList.remove('active');
		tabLogin.classList.add('active');
		title.innerText = '会员登录';
		subtitle.innerText = '登录开启专属会员折扣与积分特权';
	}
}
function handleBuyerLogin(e) {
	e.preventDefault();
	const u = document.getElementById('login-username').value;
	// 记录本地登录状态
	localStorage.setItem('tp_buyer_logged', '1');
	localStorage.setItem('tp_buyer_name', u || 'Daisy');
	if (window.tpToast) tpToast('登录成功！欢迎回来，' + u);
	else alert('登录成功！欢迎回来，' + u);
	tpCloseAuthModal();
	setTimeout(() => {
		window.location.href = '<?php echo esc_url( home_url( "/account/" ) ); ?>';
	}, 600);
}
function handleBuyerRegister(e) {
	e.preventDefault();
	const nick = document.getElementById('reg-nickname').value;
	const phone = document.getElementById('reg-phone').value;
	localStorage.setItem('tp_buyer_logged', '1');
	localStorage.setItem('tp_buyer_name', nick || phone);
	if (window.tpToast) tpToast('🎉 注册成功！50元新人立减券已发放至您的券包！');
	else alert('🎉 注册成功！50元新人立减券已发放至您的券包！');
	tpCloseAuthModal();
	setTimeout(() => {
		window.location.href = '<?php echo esc_url( home_url( "/account/?tab=coupons" ) ); ?>';
	}, 600);
}
</script>
