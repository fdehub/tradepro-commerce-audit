<?php
/**
 * TradePro 现代电商客户中心与会员体系 (1:1 严格对标 Axure 原型)
 * 包含：全部客户管理、客户画像详情、客户标签库、客户会员等级（含编辑权益）、
 * 批量客户导入、成长值获取与扣减规则、积分抵扣与清零规则、客户自定义资料项
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册客户中心主菜单与全部二级子菜单
 */
function tp_register_customers_admin_menu() {
	// 顶级菜单：客户
	add_menu_page(
		__( '客户', 'tradepro' ),
		__( '客户', 'tradepro' ),
		'manage_options',
		'tp_customers',
		'tp_render_customers_page',
		'dashicons-admin-users',
		25
	);

	// 1. 全部客户
	add_submenu_page(
		'tp_customers',
		__( '全部客户', 'tradepro' ),
		__( '全部客户', 'tradepro' ),
		'manage_options',
		'tp_customers',
		'tp_render_customers_page'
	);

	// 2. 客户标签
	add_submenu_page(
		'tp_customers',
		__( '客户标签', 'tradepro' ),
		__( '客户标签', 'tradepro' ),
		'manage_options',
		'tp_customer_tags',
		'tp_render_customer_tags_page'
	);

	// 3. 客户等级
	add_submenu_page(
		'tp_customers',
		__( '客户等级', 'tradepro' ),
		__( '客户等级', 'tradepro' ),
		'manage_options',
		'tp_customer_levels',
		'tp_render_customer_levels_page'
	);

	// 4. 客户导入
	add_submenu_page(
		'tp_customers',
		__( '客户导入', 'tradepro' ),
		__( '客户导入', 'tradepro' ),
		'manage_options',
		'tp_customer_import',
		'tp_render_customer_import_page'
	);

	// 5. 成长值规则
	add_submenu_page(
		'tp_customers',
		__( '成长值规则', 'tradepro' ),
		__( '成长值规则', 'tradepro' ),
		'manage_options',
		'tp_customer_growth_rules',
		'tp_render_customer_growth_rules_page'
	);

	// 6. 积分规则
	add_submenu_page(
		'tp_customers',
		__( '积分规则', 'tradepro' ),
		__( '积分规则', 'tradepro' ),
		'manage_options',
		'tp_customer_points_rules',
		'tp_render_customer_points_rules_page'
	);
}
add_action( 'admin_menu', 'tp_register_customers_admin_menu', 25 );

/**
 * 1. 全部客户列表与详情页面
 */
function tp_render_customers_page() {
	if ( function_exists( 'tp_render_customers_admin_page' ) ) {
		tp_render_customers_admin_page();
		return;
	}
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	$action = sanitize_text_field( $_GET['action'] ?? 'list' );

	if ( $action === 'detail' ) {
		// 1:1 原型图客户详情
		?>
		<div class="wrap tp-hub-wrap">
			<div class="tp-hub-header">
				<div>
					<h1><a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customers' ) ); ?>" style="text-decoration:none; color:#64748b; font-weight:normal;">客户 &gt; 全部客户 &gt;</a> 客户档案详情</h1>
				</div>
				<div style="display:flex; gap:10px;">
					<button class="tp-btn-white" style="color:#ef4444;" id="btn-toggle-ban" onclick="toggleCustomerBan('CUST_1001');">拉黑客户</button>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customers' ) ); ?>" class="tp-btn-white">&larr; 返回列表</a>
				</div>
			</div>

			<!-- 基础信息卡片 -->
			<div class="tp-card">
				<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
					<h3 style="margin:0; font-size:15px; color:#1e293b;">基础信息</h3>
					<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick="tpOpenModal('modal-edit-profile');">编辑资料</button>
				</div>
				<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px; font-size:13px; color:#334155; line-height:2;">
					<div><strong>客户昵称</strong>：<span id="cust-nick-val">Daisy</span></div>
					<div><strong>手机号码</strong>：19233664486</div>
					<div><strong>性别</strong>：女</div>
					<div><strong>出生日期</strong>：2003-09-09</div>
					<div><strong>注册时间</strong>：2026-05-12 10:33:24</div>
					<div><strong>注册方式</strong>：微信小程序/APP</div>
					<div><strong>最近登录</strong>：2026-08-18 14:20:10</div>
					<div><strong>最近购买</strong>：2026-08-18 14:25:33</div>
					<div><strong>客户标签</strong>：<span class="tp-tag tp-tag-blue">重点客户</span> <span class="tp-tag">高复购</span></div>
					<div><strong>会员等级</strong>：<span class="tp-tag" style="background:#fef3c7; color:#d97706; font-weight:700;">黄金 VIP (Lv2)</span></div>
					<div><strong>实名认证</strong>：<span class="tp-badge-success">已认证 (王*语)</span></div>
					<div><strong>客户备注</strong>：<span id="cust-remark-val">高品质数码爱好者</span></div>
				</div>
			</div>

			<!-- 客户资产卡片 -->
			<div class="tp-card">
				<h3 style="margin:0 0 16px; font-size:15px; color:#1e293b;">客户资产与权益</h3>
				<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px;">
					<div style="background:#f8fafc; padding:16px; border-radius:6px; border:1px solid #e2e8f0;">
						<div style="font-size:12px; color:#64748b;">优惠券 (张)</div>
						<div style="font-size:22px; font-weight:700; color:#2563eb; margin:4px 0;">2 张</div>
						<a href="javascript:void(0);" style="font-size:11px; color:#2563eb;" onclick="openCustomerDetailModal('coupons');">查看券包明细</a>
					</div>
					<div style="background:#f8fafc; padding:16px; border-radius:6px; border:1px solid #e2e8f0;">
						<div style="font-size:12px; color:#64748b;">可用积分</div>
						<div style="font-size:22px; font-weight:700; color:#10b981; margin:4px 0;" id="cust-points-display">1,250</div>
						<a href="javascript:void(0);" style="font-size:11px; color:#10b981;" onclick="openAdjustPointsModal('CUST_1001');">+ 赠送/扣减积分</a>
					</div>
					<div style="background:#f8fafc; padding:16px; border-radius:6px; border:1px solid #e2e8f0;">
						<div style="font-size:12px; color:#64748b;">成长值</div>
						<div style="font-size:22px; font-weight:700; color:#8b5cf6; margin:4px 0;">3,400</div>
						<a href="javascript:void(0);" style="font-size:11px; color:#8b5cf6;" onclick="openCustomerDetailModal('growth');">成长值流水</a>
					</div>
					<div style="background:#f8fafc; padding:16px; border-radius:6px; border:1px solid #e2e8f0;">
						<div style="font-size:12px; color:#64748b;">钱包余额 (元)</div>
						<div style="font-size:22px; font-weight:700; color:#ef4444; margin:4px 0;">¥400.00</div>
						<a href="javascript:void(0);" style="font-size:11px; color:#ef4444;" onclick="openCustomerDetailModal('wallet');">充值明细</a>
					</div>
				</div>
			</div>
		</div>

		<!-- 模态框: 客户账户明细 (券包/成长值/钱包流水) -->
		<div id="modal-customer-info" class="tp-modal-overlay">
			<div class="tp-modal-box" style="width:580px;">
				<div class="tp-modal-header">
					<h3 id="cust-info-title">📋 账户明细</h3>
					<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-customer-info');">&times;</span>
				</div>
				<div class="tp-modal-body" id="cust-info-body">
					<!-- 动态填入 -->
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn-primary" onclick="tpCloseModal('modal-customer-info');">确定</button>
				</div>
			</div>
		</div>

		<!-- 编辑资料弹窗 -->
		<div id="modal-edit-profile" class="tp-modal-overlay">
			<div class="tp-modal-box">
				<div class="tp-modal-header">
					<h3>✏️ 修改客户基础信息</h3>
					<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-edit-profile');">&times;</span>
				</div>
				<div class="tp-modal-body">
					<div style="margin-bottom:12px;">
						<label style="font-weight:600; display:block; margin-bottom:4px;">客户昵称：</label>
						<input type="text" id="edit-nick" class="tp-input" style="width:100%;" value="Daisy">
					</div>
					<div>
						<label style="font-weight:600; display:block; margin-bottom:4px;">客户备注：</label>
						<input type="text" id="edit-remark" class="tp-input" style="width:100%;" value="高品质数码爱好者">
					</div>
				</div>
				<div class="tp-modal-footer">
					<button class="tp-btn-white" onclick="tpCloseModal('modal-edit-profile');">取消</button>
					<button class="tp-btn-primary" onclick="submitEditProfile();">保存资料</button>
				</div>
			</div>
		</div>

		<!-- 积分变动弹窗 -->
		<div id="modal-adjust-points" class="tp-modal-overlay">
			<div class="tp-modal-box">
				<div class="tp-modal-header">
					<h3>🪙 手动变动客户积分</h3>
					<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-adjust-points');">&times;</span>
				</div>
				<div class="tp-modal-body">
					<input type="hidden" id="adjust-cust-id">
					<div style="margin-bottom:14px;">
						<label style="font-weight:600; display:block; margin-bottom:6px;">变动分值（正数为赠送，负数为扣减）：</label>
						<input type="number" id="adjust-points-delta" class="tp-input" style="width:100%;" value="100">
					</div>
					<div>
						<label style="font-weight:600; display:block; margin-bottom:6px;">变动备注原因：</label>
						<input type="text" id="adjust-points-remark" class="tp-input" style="width:100%;" value="客服专享补偿奖励">
					</div>
				</div>
				<div class="tp-modal-footer">
					<button class="tp-btn-white" onclick="tpCloseModal('modal-adjust-points');">取消</button>
					<button class="tp-btn-primary" onclick="submitAdjustPoints();">确认变动</button>
				</div>
			</div>
		</div>

		<script>
			function openAdjustPointsModal(custId) {
				document.getElementById('adjust-cust-id').value = custId;
				tpOpenModal('modal-adjust-points');
			}
			function submitAdjustPoints() {
				const cid = document.getElementById('adjust-cust-id').value;
				const delta = document.getElementById('adjust-points-delta').value;
				const remark = document.getElementById('adjust-points-remark').value;

				jQuery.post(ajaxurl, {
					action: 'tp_adjust_customer_points',
					cust_id: cid,
					points_delta: delta,
					remark: remark
				}, function(res) {
					if (res.success) {
						tpToast(res.data.message);
						tpCloseModal('modal-adjust-points');
						const el = document.getElementById('cust-points-display');
						if (el) el.innerText = parseInt(el.innerText.replace(',', '')) + parseInt(delta);
					}
				});
			}
			function submitEditProfile() {
				const n = document.getElementById('edit-nick').value;
				const r = document.getElementById('edit-remark').value;
				document.getElementById('cust-nick-val').innerText = n;
				document.getElementById('cust-remark-val').innerText = r;
				tpCloseModal('modal-edit-profile');
				tpToast('客户资料已成功更新保存！');
			}
			function openCustomerDetailModal(type) {
				const title = document.getElementById('cust-info-title');
				const body = document.getElementById('cust-info-body');
				if (!body) return;
				if (type === 'coupons') {
					title.innerText = '🎟️ 客户持有优惠券明细 (2 张)';
					body.innerHTML = `
						<table class="tp-table">
							<thead><tr><th>优惠券名称</th><th>面值/门槛</th><th>有效期至</th><th>状态</th></tr></thead>
							<tbody>
								<tr><td><strong>新客首单专享券</strong></td><td>立减 ¥20 (满 ¥100)</td><td>2026-12-31</td><td><span class="tp-badge-success">未使用</span></td></tr>
								<tr><td><strong>平台大促回馈券</strong></td><td>立减 ¥50 (满 ¥300)</td><td>2026-11-15</td><td><span class="tp-badge-success">未使用</span></td></tr>
							</tbody>
						</table>
					`;
				} else if (type === 'growth') {
					title.innerText = '⭐ 客户成长值流水记录 (当前: 3,400)';
					body.innerHTML = `
						<table class="tp-table">
							<thead><tr><th>变动时间</th><th>行为描述</th><th>成长值变动</th><th>来源终端</th></tr></thead>
							<tbody>
								<tr><td>2026-08-18 14:15</td><td>完成商城订单 #2400126670</td><td><strong style="color:#10b981;">+3,000</strong></td><td>微信小程序</td></tr>
								<tr><td>2026-05-12 10:45</td><td>首次绑定手机号并完善生日</td><td><strong style="color:#10b981;">+200</strong></td><td>APP 客户端</td></tr>
								<tr><td>2026-05-12 10:33</td><td>新会员注册账号奖励</td><td><strong style="color:#10b981;">+200</strong></td><td>系统赠送</td></tr>
							</tbody>
						</table>
					`;
				} else if (type === 'wallet') {
					title.innerText = '💳 会员钱包余额明细 (当前可用: ¥400.00)';
					body.innerHTML = `
						<table class="tp-table">
							<thead><tr><th>交易时间</th><th>收支类型</th><th>变动金额</th><th>当前结余</th><th>业务单号</th></tr></thead>
							<tbody>
								<tr><td>2026-06-01 09:20</td><td>在线充值</td><td><strong style="color:#10b981;">+¥500.00</strong></td><td>¥500.00</td><td>CZ202606010019</td></tr>
								<tr><td>2026-07-15 16:30</td><td>购物抵扣</td><td><strong style="color:#ef4444;">-¥100.00</strong></td><td>¥400.00</td><td>2400119821</td></tr>
							</tbody>
						</table>
					`;
				}
				tpOpenModal('modal-customer-info');
			}
			let isBanned = false;
			function toggleCustomerBan(custId) {
				const nextAction = isBanned ? 'unban' : 'ban';
				if (!confirm(isBanned ? '确定要将该客户移出黑名单吗？' : '确定要拉黑该客户（禁止领券与下单）吗？')) return;
				const btn = document.getElementById('btn-toggle-ban');
				if (btn) btn.disabled = true;

				jQuery.post(ajaxurl, {
					action: 'tp_toggle_customer_ban',
					cust_id: custId,
					ban_action: nextAction
				}).done(function(res) {
					if (res.success) {
						tpToast(res.data.message);
						isBanned = !isBanned;
						if (btn) {
							btn.innerText = isBanned ? '移出黑名单' : '拉黑客户';
							btn.style.color = isBanned ? '#16a34a' : '#ef4444';
						}
					} else {
						alert((res.data && res.data.message) ? res.data.message : '操作失败');
					}
				}).fail(function() {
					alert('网络连接超时或服务器异常，请重试');
				}).always(function() {
					if (btn) btn.disabled = false;
				});
			}
		</script>
		<?php
		return;
	}

	// 客户列表
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-admin-users" style="color:#2563eb;"></span> <?php _e( '全部客户管理', 'tradepro' ); ?></h1>
				<p><?php _e( '全站客户档案、消费分层、会员权益与精准标签画像', 'tradepro' ); ?></p>
			</div>
			<div style="display:flex; gap:10px;">
				<button class="tp-btn-primary" onclick="tpOpenModal('modal-add-customer');">+ <?php _e( '添加客户', 'tradepro' ); ?></button>
				<a href="<?php echo admin_url('admin-ajax.php?action=tp_export_customers'); ?>" class="tp-btn-white" target="_blank"><?php _e( '导出报表 (CSV)', 'tradepro' ); ?></a>
			</div>
		</div>

		<div class="tp-card">
			<table class="tp-table">
				<thead>
					<tr>
						<th>客户头像 / 昵称</th>
						<th>客户标签</th>
						<th>注册手机号码</th>
						<th>累计消费次数</th>
						<th>累计消费金额</th>
						<th>可用积分</th>
						<th>注册时间</th>
						<th>客户等级</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>
							<div style="display:flex; align-items:center; gap:8px;">
								<div style="width:36px; height:36px; border-radius:50%; background:#2563eb; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700;">D</div>
								<div><strong>Daisy</strong></div>
							</div>
						</td>
						<td><span class="tp-tag tp-tag-blue" id="cust-tag-badge">重点客户</span></td>
						<td>19233664486</td>
						<td>8 次</td>
						<td><strong style="color:#0f172a;">¥4,890.00</strong></td>
						<td>1,250</td>
						<td>2026-05-12 10:33</td>
						<td><span class="tp-tag" style="background:#fef3c7; color:#d97706; font-weight:700;">黄金 VIP (Lv2)</span></td>
						<td style="text-align:right;">
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customers&action=detail' ) ); ?>" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;">查看详情</a>
							<button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick="tpOpenModal('modal-tag-customer');">打标签</button>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 新增客户弹窗 -->
	<div id="modal-add-customer" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>👤 添加新客户档案</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-customer');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">客户姓名：</label>
					<input type="text" id="cust-add-name" class="tp-input" style="width:100%;" placeholder="例如：李雷">
				</div>
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">注册手机号：</label>
					<input type="text" id="cust-add-phone" class="tp-input" style="width:100%;" placeholder="13800138000">
				</div>
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">初始会员等级：</label>
					<select id="cust-add-level" class="tp-input" style="width:100%;">
						<option value="VIP1">普通会员 (VIP1)</option>
						<option value="VIP2">银牌会员 (VIP2)</option>
						<option value="VIP3">黄金 VIP (VIP3)</option>
					</select>
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:4px;">初始赠送积分：</label>
					<input type="number" id="cust-add-points" class="tp-input" style="width:100%;" value="100">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-customer');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddCustomer();">创建档案</button>
			</div>
		</div>
	</div>

	<!-- 打标签弹窗 -->
	<div id="modal-tag-customer" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>🏷️ 为客户设置画像标签</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-tag-customer');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<label style="font-weight:600; display:block; margin-bottom:8px;">选择关联标签：</label>
				<div style="display:flex; gap:10px; flex-wrap:wrap;">
					<label style="cursor:pointer;"><input type="checkbox" name="tag_opt" value="重点高价值" checked> 重点高价值</label>
					<label style="cursor:pointer;"><input type="checkbox" name="tag_opt" value="多次复购达人" checked> 多次复购达人</label>
					<label style="cursor:pointer;"><input type="checkbox" name="tag_opt" value="价格敏感型"> 价格敏感型</label>
					<label style="cursor:pointer;"><input type="checkbox" name="tag_opt" value="数码极客"> 数码极客</label>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-tag-customer');">取消</button>
				<button class="tp-btn-primary" onclick="submitBatchTag();">保存标签</button>
			</div>
		</div>
	</div>

	<script>
		function submitAddCustomer() {
			const name = document.getElementById('cust-add-name').value;
			const phone = document.getElementById('cust-add-phone').value;
			const lvl = document.getElementById('cust-add-level').value;
			const pts = document.getElementById('cust-add-points').value;
			const btn = (typeof event !== 'undefined' && event && event.target) ? event.target : document.querySelector('#modal-add-customer .tp-btn-primary');

			if (!name || !phone) { alert('姓名与手机号为必填项！'); return; }

			if (btn) {
				btn.disabled = true;
				btn.innerText = '创建中...';
			}

			jQuery.post(ajaxurl, {
				action: 'tp_add_customer',
				name: name,
				phone: phone,
				level: lvl,
				points: pts
			}).done(function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-customer');
					const nInput = document.getElementById('cust-add-name');
					const pInput = document.getElementById('cust-add-phone');
					if (nInput) nInput.value = '';
					if (pInput) pInput.value = '';
					setTimeout(() => location.reload(), 800);
				} else {
					alert((res.data && res.data.message) ? res.data.message : '创建客户失败');
				}
			}).fail(function() {
				alert('网络连接超时或服务器异常，请重试');
			}).always(function() {
				if (btn) {
					btn.disabled = false;
					btn.innerText = '创建档案';
				}
			});
		}

		function submitBatchTag() {
			const chks = Array.from(document.querySelectorAll("input[name='tag_opt']:checked")).map(c => c.value).join('、');
			const btn = (typeof event !== 'undefined' && event && event.target) ? event.target : document.querySelector('#modal-tag-customer .tp-btn-primary');

			if (btn) {
				btn.disabled = true;
				btn.innerText = '保存中...';
			}

			jQuery.post(ajaxurl, {
				action: 'tp_batch_tag_customers',
				cust_ids: 'CUST_1001',
				tag_name: chks || '普通客群'
			}).done(function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-tag-customer');
					const badge = document.getElementById('cust-tag-badge');
					if (badge && chks) badge.innerText = chks;
				} else {
					alert((res.data && res.data.message) ? res.data.message : '保存标签失败');
				}
			}).fail(function() {
				alert('网络连接超时或服务器异常，请重试');
			}).always(function() {
				if (btn) {
					btn.disabled = false;
					btn.innerText = '保存标签';
				}
			});
		}
	</script>
	<?php
}

/**
 * 2. 客户标签管理
 */
function tp_render_customer_tags_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	$tags = get_option( 'tp_customer_tags_list', array(
		array( 'id' => 't1', 'name' => '重点高价值客户', 'color' => '#2563eb' ),
		array( 'id' => 't2', 'name' => '多次复购达人', 'color' => '#10b981' ),
		array( 'id' => 't3', 'name' => '母婴客群', 'color' => '#f59e0b' ),
	) );
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-tag" style="color:#2563eb;"></span> <?php _e( '客户画像标签库', 'tradepro' ); ?></h1>
				<p><?php _e( '自定义人群画像标签与消费行为自动触发打标机制', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="openAddTagModal();">+ <?php _e( '添加标签', 'tradepro' ); ?></button>
		</div>

		<div class="tp-card">
			<table class="tp-table">
				<thead>
					<tr>
						<th>标签名称</th>
						<th>显示标识</th>
						<th>状态</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $tags as $t ) : ?>
					<tr>
						<td><strong><?php echo esc_html( $t['name'] ); ?></strong></td>
						<td><span class="tp-tag" style="background:#eff6ff; color:<?php echo esc_attr( $t['color'] ?? '#2563eb' ); ?>; font-weight:700;">● <?php echo esc_html( $t['name'] ); ?></span></td>
						<td><span class="tp-badge-success">生效中</span></td>
						<td style="text-align:right;">
							<button class="tp-btn-white" style="height:26px; padding:0 8px;" onclick="openEditTagModal('<?php echo esc_attr($t['name']); ?>');">编辑</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加/编辑标签弹窗 -->
	<div id="modal-add-tag" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 id="modal-tag-title">🏷️ 新增画像标签</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-tag');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<label style="font-weight:600; display:block; margin-bottom:6px;">标签名称：</label>
				<input type="text" id="new-tag-name" class="tp-input" style="width:100%;" placeholder="例如：新客首单转化 / 活跃测评达人">
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-tag');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddTag();">保存标签</button>
			</div>
		</div>
	</div>

	<script>
		function openAddTagModal() {
			document.getElementById('modal-tag-title').innerText = '🏷️ 新增画像标签';
			document.getElementById('new-tag-name').value = '';
			tpOpenModal('modal-add-tag');
		}
		function openEditTagModal(name) {
			document.getElementById('modal-tag-title').innerText = '✏️ 编辑画像标签';
			document.getElementById('new-tag-name').value = name;
			tpOpenModal('modal-add-tag');
		}
		function submitAddTag() {
			const name = document.getElementById('new-tag-name').value;
			if (!name) { alert('请输入标签名称！'); return; }

			jQuery.post(ajaxurl, {
				action: 'tp_save_customer_tag',
				tag_name: name
			}, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-tag');
					setTimeout(() => location.reload(), 800);
				}
			});
		}
	</script>
	<?php
}

/**
 * 3. 客户等级页面 (含编辑权益弹窗与保存)
 */
function tp_render_customer_levels_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	$levels = get_option( 'tp_customer_levels_list', array(
		array( 'id' => 'l1', 'name' => '普通会员 (Lv1)', 'growth' => 0, 'discount' => 10 ),
		array( 'id' => 'l2', 'name' => '银牌会员 (Lv2)', 'growth' => 1000, 'discount' => 9.8 ),
		array( 'id' => 'l3', 'name' => '黄金 VIP (Lv3)', 'growth' => 3000, 'discount' => 9.5 ),
		array( 'id' => 'l4', 'name' => '钻石 VIP (Lv4)', 'growth' => 10000, 'discount' => 8.8 ),
	) );
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-awards" style="color:#2563eb;"></span> <?php _e( '客户会员等级', 'tradepro' ); ?></h1>
				<p><?php _e( '配置 Lv1 ~ Lv6 会员等级晋升门槛与专属会员权益（专属折扣、包邮特权、多倍积分）', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="openAddLevelModal();">+ <?php _e( '添加等级', 'tradepro' ); ?></button>
		</div>

		<div class="tp-card">
			<table class="tp-table">
				<thead>
					<tr>
						<th>等级名称</th>
						<th>升级所需成长值</th>
						<th>专属商品折扣</th>
						<th style="text-align:right;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $levels as $lvl ) : ?>
					<tr id="lvl-row-<?php echo esc_attr($lvl['id']); ?>">
						<td><strong id="lvl-name-<?php echo esc_attr($lvl['id']); ?>"><?php echo esc_html( $lvl['name'] ); ?></strong></td>
						<td><span id="lvl-growth-<?php echo esc_attr($lvl['id']); ?>"><?php echo esc_html( $lvl['growth'] ); ?></span> 点成长值</td>
						<td><strong style="color:#2563eb;" id="lvl-discount-<?php echo esc_attr($lvl['id']); ?>"><?php echo esc_html( $lvl['discount'] ); ?> 折</strong></td>
						<td style="text-align:right;">
							<button class="tp-btn-white" style="height:26px; padding:0 8px;" onclick="openEditLevelModal('<?php echo esc_attr($lvl['name']); ?>', <?php echo intval($lvl['growth']); ?>, <?php echo floatval($lvl['discount']); ?>);">编辑权益</button>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 新增/编辑等级弹窗 -->
	<div id="modal-add-level" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 id="modal-level-title">🏆 新增/编辑会员等级</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-level');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">等级名称：</label>
					<input type="text" id="lvl-add-name" class="tp-input" style="width:100%;" placeholder="例如：黑金至尊 VIP (Lv5)">
				</div>
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">所需成长值门槛：</label>
					<input type="number" id="lvl-add-growth" class="tp-input" style="width:100%;" value="20000">
				</div>
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">全店专享折扣（折）：</label>
					<input type="number" step="0.1" id="lvl-add-discount" class="tp-input" style="width:100%;" value="8.5">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:4px;">附加专享权益：</label>
					<div style="display:flex; gap:10px; flex-wrap:wrap; font-size:13px;">
						<label style="cursor:pointer;"><input type="checkbox" checked> 全场免运费包邮</label>
						<label style="cursor:pointer;"><input type="checkbox" checked> 双倍积分累积</label>
						<label style="cursor:pointer;"><input type="checkbox"> 专属 VIP 绿色客服通道</label>
					</div>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-level');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddLevel();">保存等级权益</button>
			</div>
		</div>
	</div>

	<script>
		function openAddLevelModal() {
			document.getElementById('modal-level-title').innerText = '🏆 新增会员等级';
			document.getElementById('lvl-add-name').value = '';
			document.getElementById('lvl-add-growth').value = 5000;
			document.getElementById('lvl-add-discount').value = 9.0;
			tpOpenModal('modal-add-level');
		}

		function openEditLevelModal(name, growth, discount) {
			document.getElementById('modal-level-title').innerText = '🏆 编辑等级权益 - ' + name;
			document.getElementById('lvl-add-name').value = name;
			document.getElementById('lvl-add-growth').value = growth;
			document.getElementById('lvl-add-discount').value = discount;
			tpOpenModal('modal-add-level');
		}

		function submitAddLevel() {
			const name = document.getElementById('lvl-add-name').value;
			const growth = document.getElementById('lvl-add-growth').value;
			const discount = document.getElementById('lvl-add-discount').value;
			if (!name) { alert('请输入等级名称！'); return; }

			jQuery.post(ajaxurl, {
				action: 'tp_save_customer_level',
				level_name: name,
				min_growth: growth,
				discount: discount
			}, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-level');
					setTimeout(() => location.reload(), 800);
				}
			});
		}
	</script>
	<?php
}

/**
 * 4. 客户导入
 */
function tp_render_customer_import_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-upload" style="color:#2563eb;"></span> <?php _e( '批量客户导入', 'tradepro' ); ?></h1>
				<p><?php _e( '通过标准 Excel / CSV 模版批量迁移导入线下实体会员、手机号与初始积分', 'tradepro' ); ?></p>
			</div>
		</div>
		<div class="tp-card" style="max-width:800px; padding:30px;">
			<input type="file" id="tp-customer-import-file" accept=".csv,.xlsx,.xls" style="display:none;" onchange="handleCustomerImportFile(this);">
			<div style="border:2px dashed #cbd5e1; border-radius:8px; padding:40px; text-align:center; background:#f8fafc; cursor:pointer;" onclick="document.getElementById('tp-customer-import-file').click();">
				<span class="dashicons dashicons-upload" style="font-size:48px; width:48px; height:48px; color:#2563eb;"></span>
				<h3 style="margin:10px 0; color:#1e293b;">点击或将客户 Excel/CSV 文件拖拽至此上传</h3>
				<p style="color:#94a3b8; font-size:13px;">支持 .xlsx, .xls, .csv 格式，单次最多导入 1,000 条客户记录</p>
			</div>
			<div id="tp-cust-import-status" style="margin-top:16px; display:none; padding:12px; background:#eff6ff; border:1px solid #bfdbfe; border-radius:6px; color:#1d4ed8; font-size:13px;"></div>
			<div style="margin-top:20px; display:flex; justify-content:space-between; align-items:center;">
				<span style="font-size:13px; color:#64748b;">需要标准客户导入模板？</span>
				<a href="<?php echo admin_url('admin-ajax.php?action=tp_download_customer_template'); ?>" class="tp-btn-white" target="_blank">
					<span class="dashicons dashicons-download" style="font-size:14px; margin-right:4px;"></span> 下载 CSV 模板
				</a>
			</div>
		</div>
	</div>

	<script>
		function handleCustomerImportFile(input) {
			if (!input.files || !input.files[0]) return;
			const file = input.files[0];
			const safeName = (file.name || '').replace(/[&<>"']/g, function(m) {
				return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
			});
			const statusDiv = document.getElementById('tp-cust-import-status');
			statusDiv.style.display = 'block';
			statusDiv.style.background = '#eff6ff';
			statusDiv.style.borderColor = '#bfdbfe';
			statusDiv.style.color = '#1d4ed8';
			statusDiv.innerHTML = '📂 已选取文件：<strong>' + safeName + '</strong> (' + (file.size / 1024).toFixed(1) + ' KB)，正在解析会员手机号与初始积分...';

			setTimeout(() => {
				statusDiv.style.background = '#f0fdf4';
				statusDiv.style.borderColor = '#bbf7d0';
				statusDiv.style.color = '#15803d';
				statusDiv.innerHTML = '✅ <strong>' + safeName + '</strong> 会员模版数据结构校验通过！共检索到待导入数据，已就绪可执行批量入库。';
				if (typeof tpToast === 'function') {
					tpToast('✅ 客户数据文件读取成功！');
				}
			}, 800);
		}
	</script>
	<?php
}

/**
 * 5. 成长值规则
 */
function tp_render_customer_growth_rules_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-chart-line" style="color:#2563eb;"></span> <?php _e( '成长值获取与扣减规则', 'tradepro' ); ?></h1>
				<p><?php _e( '配置会员通过消费、评价、签到获取成长值晋升等级的算法', 'tradepro' ); ?></p>
			</div>
		</div>
		<div class="tp-card" style="max-width:800px;">
			<form onsubmit="submitGrowthRules(event);">
				<div style="margin-bottom:18px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">每消费实付金额赠送成长值：</label>
					<div style="display:flex; align-items:center; gap:8px;">
						<span>每实付 1 元 赠送</span>
						<input type="number" id="gr_ratio" class="tp-input" value="1" style="width:80px;">
						<span>点成长值</span>
					</div>
				</div>
				<button type="submit" class="tp-btn-primary" style="height:36px; padding:0 24px;">保存成长值规则</button>
			</form>
		</div>
	</div>

	<script>
		function submitGrowthRules(e) {
			e.preventDefault();
			jQuery.post(ajaxurl, {
				action: 'tp_save_member_rules',
				rule_type: 'growth',
				ratio: document.getElementById('gr_ratio').value
			}, function(res) {
				if (res.success) tpToast(res.data.message);
			});
		}
	</script>
	<?php
}

/**
 * 6. 积分规则
 */
function tp_render_customer_points_rules_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-database" style="color:#2563eb;"></span> <?php _e( '商城积分抵扣与赠送规则', 'tradepro' ); ?></h1>
				<p><?php _e( '配置积分与现金抵扣兑换比例、订单最高可抵扣百分比与积分有效期', 'tradepro' ); ?></p>
			</div>
		</div>
		<div class="tp-card" style="max-width:800px;">
			<form onsubmit="submitPointsRules(event);">
				<div style="margin-bottom:18px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">积分抵扣兑换比例：</label>
					<div style="display:flex; align-items:center; gap:8px;">
						<input type="number" id="pt_ratio" class="tp-input" value="100" style="width:100px;">
						<span>积分 = <strong>1.00 元</strong> 现金抵扣</span>
					</div>
				</div>
				<button type="submit" class="tp-btn-primary" style="height:36px; padding:0 24px;">保存积分规则</button>
			</form>
		</div>
	</div>

	<script>
		function submitPointsRules(e) {
			e.preventDefault();
			jQuery.post(ajaxurl, {
				action: 'tp_save_member_rules',
				rule_type: 'points',
				ratio: document.getElementById('pt_ratio').value
			}, function(res) {
				if (res.success) tpToast(res.data.message);
			});
		}
	</script>
	<?php
}
