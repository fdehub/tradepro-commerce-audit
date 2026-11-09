<?php
/**
 * TradePro 现代电商内容中心与种草分销中台 (1:1 严格对标 Axure 原型)
 * 包含：种草内容管理、种草商品池、话题管理、话题分类、轮播 Banner、
 * 商品评价与晒单、种草官管理、推广订单记录、提现审核管理、常见问题 FAQ、分销推广设置
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册内容中心主菜单与全部二级子菜单
 */
function tp_register_content_submenus() {
	// 顶级菜单：内容
	add_menu_page(
		__( '内容', 'tradepro' ),
		__( '内容', 'tradepro' ),
		'manage_options',
		'tp_content_posts',
		'tp_render_content_posts_page',
		'dashicons-format-image',
		26
	);

	// 1. 种草内容
	add_submenu_page(
		'tp_content_posts',
		__( '种草内容', 'tradepro' ),
		__( '种草内容', 'tradepro' ),
		'manage_options',
		'tp_content_posts',
		'tp_render_content_posts_page'
	);

	// 2. 种草商品
	add_submenu_page(
		'tp_content_posts',
		__( '种草商品', 'tradepro' ),
		__( '种草商品', 'tradepro' ),
		'manage_options',
		'tp_content_products',
		'tp_render_content_products_page'
	);

	// 3. 话题管理
	add_submenu_page(
		'tp_content_posts',
		__( '话题管理', 'tradepro' ),
		__( '话题管理', 'tradepro' ),
		'manage_options',
		'tp_content_topics',
		'tp_render_content_topics_page'
	);

	// 4. 话题分类
	add_submenu_page(
		'tp_content_posts',
		__( '话题分类', 'tradepro' ),
		__( '话题分类', 'tradepro' ),
		'manage_options',
		'tp_content_topic_cats',
		'tp_render_content_topic_cats_page'
	);

	// 5. Banner 管理
	add_submenu_page(
		'tp_content_posts',
		__( 'Banner 管理', 'tradepro' ),
		__( 'Banner 管理', 'tradepro' ),
		'manage_options',
		'tp_content_banners',
		'tp_render_content_banners_page'
	);

	// 6. 评价管理
	add_submenu_page(
		'tp_content_posts',
		__( '评价管理', 'tradepro' ),
		__( '评价管理', 'tradepro' ),
		'manage_options',
		'tp_product_reviews',
		'tp_render_product_reviews_page'
	);

	// 7. 种草官管理
	add_submenu_page(
		'tp_content_posts',
		__( '种草官管理', 'tradepro' ),
		__( '种草官管理', 'tradepro' ),
		'manage_options',
		'tp_influencer_ambassadors',
		'tp_render_influencer_ambassadors_page'
	);

	// 8. 推广订单
	add_submenu_page(
		'tp_content_posts',
		__( '推广订单', 'tradepro' ),
		__( '推广订单', 'tradepro' ),
		'manage_options',
		'tp_affiliate_orders',
		'tp_render_affiliate_orders_page'
	);

	// 9. 提现管理
	add_submenu_page(
		'tp_content_posts',
		__( '提现管理', 'tradepro' ),
		__( '提现管理', 'tradepro' ),
		'manage_options',
		'tp_withdrawal_requests',
		'tp_render_withdrawal_requests_page'
	);

	// 10. 常见问题
	add_submenu_page(
		'tp_content_posts',
		__( '常见问题', 'tradepro' ),
		__( '常见问题', 'tradepro' ),
		'manage_options',
		'tp_content_faqs',
		'tp_render_content_faqs_page'
	);

	// 11. 推广设置
	add_submenu_page(
		'tp_content_posts',
		__( '推广设置', 'tradepro' ),
		__( '推广设置', 'tradepro' ),
		'manage_options',
		'tp_affiliate_settings',
		'tp_render_affiliate_settings_page'
	);

	// 12. 举报管理 (对标原型: 举报列表.html)
	add_submenu_page(
		'tp_content_posts',
		__( '举报管理', 'tradepro' ),
		__( '举报管理', 'tradepro' ),
		'manage_options',
		'tp_content_reports',
		'tp_render_content_reports_page'
	);
}
add_action( 'admin_menu', 'tp_register_content_submenus', 26 );

/**
 * 1. 种草内容管理页面 (Item 50)
 */
function tp_render_content_posts_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-format-image" style="color:#2563eb;"></span> <?php _e( '种草内容管理', 'tradepro' ); ?></h1>
				<p><?php _e( '管理商城种草社区图文笔记、短视频、带货商品关联与互动数据', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="tpOpenModal('modal-add-note');">+ <?php _e( '发布种草内容', 'tradepro' ); ?></button>
		</div>

		<div class="tp-card">
			<table class="tp-table">
				<thead>
					<tr>
						<th>封面 / 标题</th>
						<th>种草官 / 作者</th>
						<th>关联带货商品</th>
						<th>所属话题</th>
						<th>互动数据</th>
						<th>发布时间</th>
						<th>状态</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>
							<div style="display:flex; align-items:center; gap:10px;">
								<div style="width:48px; height:48px; background:#e0e7ff; border-radius:6px; display:flex; align-items:center; justify-content:center; color:#2563eb;"><span class="dashicons dashicons-camera"></span></div>
								<div>
									<strong style="color:#1e293b;">沉浸式开箱：用了三周的真实体验测评！</strong>
									<div style="font-size:11px; color:#94a3b8;">图文笔记 · 6张实拍</div>
								</div>
							</div>
						</td>
						<td>小鹿爱数码 (KOL)</td>
						<td><span class="tp-tag tp-tag-blue">智能手环 Pro (带货中)</span></td>
						<td>#智能生活新主张</td>
						<td>点赞 1,240 / 收藏 480</td>
						<td>2026-08-18 12:30</td>
						<td><span class="tp-badge-success">已推荐发布</span></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 发布种草笔记弹窗 -->
	<div id="modal-add-note" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>✍️ 发布种草笔记</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-note');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:12px;">
					<label style="font-weight:600; display:block; margin-bottom:4px;">笔记标题：</label>
					<input type="text" id="note-title" class="tp-input" style="width:100%;" placeholder="例如：超好用的蓝牙耳机降噪实测！">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:4px;">正文内容：</label>
					<textarea id="note-content" class="tp-input" style="width:100%; height:100px; padding:8px;" placeholder="分享你的真实好物心得..."></textarea>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-note');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddNote();">立即发布</button>
			</div>
		</div>
	</div>

	<script>
		function submitAddNote() {
			const title = document.getElementById('note-title').value;
			const content = document.getElementById('note-content').value;
			const btn = (typeof event !== 'undefined' && event && event.target) ? event.target : document.querySelector('#modal-add-note .tp-btn-primary');
			if (!title) { alert('请输入笔记标题！'); return; }

			if (btn) {
				btn.disabled = true;
				btn.innerText = '发布中...';
			}

			jQuery.post(ajaxurl, {
				action: 'tp_save_content_note',
				title: title,
				content: content
			}).done(function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-note');
					setTimeout(() => location.reload(), 800);
				} else {
					alert((res.data && res.data.message) ? res.data.message : '发布笔记失败');
				}
			}).fail(function() {
				alert('网络连接超时或服务器异常，请重试');
			}).always(function() {
				if (btn) {
					btn.disabled = false;
					btn.innerText = '发布笔记';
				}
			});
		}
	</script>
	<?php
}

/**
 * 2. 种草商品管理 (Item 51)
 */
function tp_render_content_products_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-cart" style="color:#2563eb;"></span> <?php _e( '种草带货商品池', 'tradepro' ); ?></h1>
				<p><?php _e( '维护供种草官插入笔记带货的专属商品库与佣金比率', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="tpOpenModal('modal-add-content-product');">+ <?php _e( '添加种草商品', 'tradepro' ); ?></button>
		</div>
		<div class="tp-card">
			<table class="tp-table">
				<thead><tr><th>商品名称</th><th>零售价</th><th>带货佣金率</th><th>关联笔记数</th><th>状态</th></tr></thead>
				<tbody>
					<tr>
						<td><strong>智能手环 Pro 曜石黑</strong></td>
						<td>¥299.00</td>
						<td><strong style="color:#ef4444;">15% (¥44.85/单)</strong></td>
						<td>18 篇</td>
						<td><span class="tp-badge-success">推广中</span></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加种草商品弹窗 -->
	<div id="modal-add-content-product" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>🛍️ 加入种草选品池</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-content-product');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">商品名称：</label>
					<input type="text" id="cp-name" class="tp-input" style="width:100%;" value="高保真降噪蓝牙耳机 月光银">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">带货佣金分成比率 (%)：</label>
					<input type="number" id="cp-commission" class="tp-input" style="width:100%;" value="15">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-content-product');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddContentProd();">确认加入</button>
			</div>
		</div>
	</div>

	<script>
		function submitAddContentProd() {
			const n = document.getElementById('cp-name').value;
			const r = document.getElementById('cp-commission').value;
			if (!n) { alert('请输入商品名称！'); return; }

			jQuery.post(ajaxurl, {
				action: 'tp_add_content_product',
				product_name: n,
				commission_rate: r
			}, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-content-product');
					setTimeout(() => location.reload(), 800);
				}
			});
		}
	</script>
	<?php
}

/**
 * 3. 话题管理 / 分类 / Banner (Items 52, 53, 54)
 */
function tp_render_content_topics_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-tagcloud" style="color:#2563eb;"></span> <?php _e( '种草话题管理', 'tradepro' ); ?></h1>
				<p><?php _e( '社区热门话题引导与内容聚合标签', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="tpOpenModal('modal-add-topic');">+ <?php _e( '添加话题', 'tradepro' ); ?></button>
		</div>
		<div class="tp-card">
			<table class="tp-table">
				<thead><tr><th>话题名称</th><th>话题分类</th><th>关联笔记数</th><th>状态</th></tr></thead>
				<tbody>
					<tr><td><strong style="color:#2563eb;">#智能生活新主张</strong></td><td>科技数码</td><td>156 篇</td><td><span class="tp-badge-success">首页精选推荐</span></td></tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加话题弹窗 -->
	<div id="modal-add-topic" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>#️⃣ 添加种草话题</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-topic');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<label style="font-weight:600; display:block; margin-bottom:6px;">话题名称：</label>
				<input type="text" id="topic-name-input" class="tp-input" style="width:100%;" placeholder="例如：#夏日穿搭指南">
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-topic');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddTopic();">保存话题</button>
			</div>
		</div>
	</div>

	<script>
		function submitAddTopic() {
			const t = document.getElementById('topic-name-input').value;
			if (!t) { alert('请输入话题名称！'); return; }
			jQuery.post(ajaxurl, { action: 'tp_save_content_meta', meta_type: 'topic', name: t }, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-topic');
					setTimeout(() => location.reload(), 800);
				}
			});
		}
	</script>
	<?php
}

function tp_render_content_topic_cats_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-category" style="color:#2563eb;"></span> <?php _e( '话题分类管理', 'tradepro' ); ?></h1>
				<p><?php _e( '维护社区话题所属大类（如科技数码、潮流穿搭等）', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="tpOpenModal('modal-add-cat');">+ <?php _e( '添加分类', 'tradepro' ); ?></button>
		</div>
		<div class="tp-card">
			<table class="tp-table">
				<thead><tr><th>分类名称</th><th>状态</th></tr></thead>
				<tbody>
					<tr><td><strong>科技数码</strong></td><td><span class="tp-badge-success">启用</span></td></tr>
					<tr><td><strong>居家好物</strong></td><td><span class="tp-badge-success">启用</span></td></tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加分类弹窗 -->
	<div id="modal-add-cat" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>📁 新建话题分类</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-cat');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<label style="font-weight:600; display:block; margin-bottom:6px;">分类名称：</label>
				<input type="text" id="cat-name-input" class="tp-input" style="width:100%;" placeholder="例如：美妆护肤">
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-cat');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddCat();">保存分类</button>
			</div>
		</div>
	</div>

	<script>
		function submitAddCat() {
			const c = document.getElementById('cat-name-input').value;
			if (!c) { alert('请输入分类名称！'); return; }
			jQuery.post(ajaxurl, { action: 'tp_save_content_meta', meta_type: 'category', name: c }, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-cat');
					setTimeout(() => location.reload(), 800);
				}
			});
		}
	</script>
	<?php
}

function tp_render_content_banners_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-images-alt2" style="color:#2563eb;"></span> <?php _e( 'Banner 轮播管理', 'tradepro' ); ?></h1>
				<p><?php _e( '商城首页顶部大焦点图与种草频道轮播图配置', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="tpOpenModal('modal-add-banner');">+ <?php _e( '添加 Banner', 'tradepro' ); ?></button>
		</div>
		<div class="tp-card">
			<table class="tp-table">
				<thead><tr><th>Banner 标题</th><th>投放位置</th><th>状态</th></tr></thead>
				<tbody>
					<tr><td><strong>秋季上新智能旗舰狂欢节</strong></td><td>商城首页主焦点图</td><td><span class="tp-badge-success">展示中</span></td></tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加 Banner 弹窗 -->
	<div id="modal-add-banner" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>🖼️ 添加轮播 Banner</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-banner');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">Banner 标题：</label>
					<input type="text" id="banner-title-input" class="tp-input" style="width:100%;" placeholder="例如：新品首发狂欢周">
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">投放位置：</label>
					<select class="tp-input" style="width:100%;">
						<option>商城首页主焦点图</option>
						<option>种草社区频道顶部</option>
						<option>分类专区活动横幅</option>
					</select>
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-banner');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddBanner();">确认添加</button>
			</div>
		</div>
	</div>

	<script>
		function submitAddBanner() {
			const b = document.getElementById('banner-title-input').value;
			if (!b) { alert('请输入 Banner 标题！'); return; }
			jQuery.post(ajaxurl, { action: 'tp_save_content_meta', meta_type: 'banner', name: b }, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					tpCloseModal('modal-add-banner');
					setTimeout(() => location.reload(), 800);
				}
			});
		}
	</script>
	<?php
}

function tp_render_product_reviews_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-star-filled" style="color:#f59e0b;"></span> <?php _e( '商品评价与晒单管理', 'tradepro' ); ?></h1>
			</div>
		</div>
		<div class="tp-card">
			<table class="tp-table">
				<thead><tr><th>商品信息</th><th>买家</th><th>评分</th><th>评价心得</th><th>状态</th><th style="text-align:right;">操作</th></tr></thead>
				<tbody>
					<tr>
						<td><strong>智能手环 Pro</strong></td>
						<td>张**</td>
						<td><span style="color:#f59e0b;">★★★★★</span></td>
						<td>手感细腻，续航很棒！</td>
						<td><span class="tp-badge-success">精选置顶</span></td>
						<td style="text-align:right;"><button class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick="openReplyModal('张**');">官方回复</button></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 评价回复弹窗 -->
	<div id="modal-reply-review" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3 id="modal-reply-title">💬 回复买家评价</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-reply-review');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<label style="font-weight:600; display:block; margin-bottom:6px;">官方回复内容：</label>
				<textarea id="reply-text-input" class="tp-input" style="width:100%; height:90px;" placeholder="感谢您的支持与厚爱..."></textarea>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-reply-review');">取消</button>
				<button class="tp-btn-primary" onclick="submitReply();">发送回复</button>
			</div>
		</div>
	</div>

	<script>
		function openReplyModal(user) {
			document.getElementById('modal-reply-title').innerText = '💬 回复买家评价 - ' + user;
			document.getElementById('reply-text-input').value = '感谢您的支持与认可，祝您生活愉快！';
			tpOpenModal('modal-reply-review');
		}
		function submitReply() {
			const rep = document.getElementById('reply-text-input').value;
			if (!rep) { alert('请输入回复内容！'); return; }
			tpCloseModal('modal-reply-review');
			tpToast('已成功回复买家评价！');
		}
	</script>
	<?php
}

function tp_render_influencer_ambassadors_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-awards" style="color:#2563eb;"></span> <?php _e( '种草官管理', 'tradepro' ); ?></h1>
			</div>
		</div>
		<div class="tp-card">
			<table class="tp-table">
				<thead><tr><th>种草官昵称</th><th>手机号码</th><th>达人等级</th><th>带货总 GMV</th><th>累计佣金</th><th>状态</th><th style="text-align:right;">操作</th></tr></thead>
				<tbody>
					<tr>
						<td><strong>小鹿爱数码</strong></td>
						<td>138****0001</td>
						<td><span class="tp-tag" style="background:#fef3c7; color:#d97706; font-weight:700;">金牌种草官</span></td>
						<td>¥98,400.00</td>
						<td><strong style="color:#ef4444;">¥14,760.00</strong></td>
						<td><span class="tp-badge-success">正常合作</span></td>
						<td style="text-align:right;">
							<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick="openCreatorProfileModal('小鹿爱数码', '138****0001', '金牌种草官', '¥98,400.00', '8.4%', '24.6 万', '数码科技 / 青年白领 / 家居生活');">达人画像</button>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 模态框: 种草官达人画像深度分析 -->
	<div id="modal-creator-profile" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:580px;">
			<div class="tp-modal-header">
				<h3>🌟 种草达人深度画像与带货分析</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-creator-profile');">&times;</span>
			</div>
			<div class="tp-modal-body" id="creator-profile-body">
				<!-- 动态填入 -->
			</div>
			<div class="tp-modal-footer">
				<button type="button" class="tp-btn-primary" onclick="tpCloseModal('modal-creator-profile');">确定</button>
			</div>
		</div>
	</div>

	<script>
		function openCreatorProfileModal(name, phone, level, gmv, cvr, fans, tag) {
			const body = document.getElementById('creator-profile-body');
			if (!body) return;
			const esc = function(str) {
				return String(str || '').replace(/[&<>"']/g, function(m) {
					return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
				});
			};
			body.innerHTML = `
				<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:16px; font-size:13px; line-height:2.2;">
					<div style="display:flex; justify-content:space-between; border-bottom:1px solid #e2e8f0; padding-bottom:8px; margin-bottom:10px;">
						<div><strong>达人昵称：</strong><span style="font-weight:700; color:#2563eb; font-size:15px;">${esc(name)}</span> (${esc(phone)})</div>
						<div><span class="tp-tag" style="background:#fef3c7; color:#d97706; font-weight:700;">${esc(level)}</span></div>
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
						<div><strong>带货转化率 (CVR)：</strong><span style="color:#10b981; font-weight:700;">${esc(cvr)}</span></div>
						<div><strong>全网覆盖粉丝：</strong><span style="font-weight:700;">${esc(fans)}</span></div>
						<div><strong>累计带货 GMV：</strong><span style="color:#2563eb; font-weight:700;">${esc(gmv)}</span></div>
						<div><strong>合作履约信用：</strong><span class="tp-badge-success">⭐⭐⭐⭐⭐ 极佳 (5.0)</span></div>
					</div>
					<div style="margin-top:8px;"><strong>受众群体画像：</strong><span class="tp-tag">${esc(tag)}</span></div>
					<div style="margin-top:4px; font-size:12px; color:#64748b;">该种草官带货转化率显著高于平台类目均值 (8.4% vs 4.2%)，复购驱动力强，建议加大新品独家评测样件寄送与专享券投放力度。</div>
				</div>
			`;
			tpOpenModal('modal-creator-profile');
		}
	</script>
	<?php
}

function tp_render_affiliate_orders_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-list-view" style="color:#2563eb;"></span> <?php _e( '推广订单记录', 'tradepro' ); ?></h1>
			</div>
		</div>
		<div class="tp-card">
			<table class="tp-table">
				<thead><tr><th>订单号</th><th>购买商品</th><th>实付金额</th><th>关联种草官</th><th>预计佣金</th><th>结算状态</th></tr></thead>
				<tbody>
					<tr><td><strong style="color:#2563eb;">ORD20260818991</strong></td><td>智能手环 Pro x 1</td><td>¥299.00</td><td>小鹿爱数码</td><td><strong style="color:#ef4444;">¥44.85</strong></td><td><span class="tp-badge-success">已结算到账</span></td></tr>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}

/**
 * 9. 提现管理 (Item 55)
 */
function tp_render_withdrawal_requests_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-money-alt" style="color:#2563eb;"></span> <?php _e( '提现管理', 'tradepro' ); ?></h1>
				<p><?php _e( '审核种草官佣金提现申请并执行财务打款', 'tradepro' ); ?></p>
			</div>
		</div>
		<div class="tp-card">
			<table class="tp-table">
				<thead><tr><th>提现单号</th><th>种草官</th><th>提现金额</th><th>收款账号</th><th>状态</th><th style="text-align:right;">操作</th></tr></thead>
				<tbody>
					<tr id="wd-row-1">
						<td><strong style="color:#2563eb;">TX20260818001</strong></td>
						<td>小鹿爱数码</td>
						<td><strong style="color:#ef4444; font-size:15px;">¥2,000.00</strong></td>
						<td>支付宝 138****0001 (鹿*)</td>
						<td><span style="background:#fef3c7; color:#d97706; padding:2px 6px; border-radius:4px; font-weight:700;" id="wd-status-1">待财务打款</span></td>
						<td style="text-align:right;">
							<button class="tp-btn-primary" style="height:26px; padding:0 8px; font-size:12px;" onclick="confirmWithdrawal(1);">确认打款</button>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

	<script>
		function confirmWithdrawal(id) {
			if (!confirm('确定已通过银行/支付宝向该种草官完成打款吗？')) return;
			jQuery.post(ajaxurl, {
				action: 'tp_confirm_withdrawal',
				withdraw_id: 'TX20260818001'
			}, function(res) {
				if (res.success) {
					tpToast(res.data.message);
					const st = document.getElementById('wd-status-' + id);
					if (st) {
						st.innerText = '打款完成';
						st.style.background = '#dcfce7';
						st.style.color = '#16a34a';
					}
				}
			});
		}
	</script>
	<?php
}

/**
 * 10. 常见问题 (Item 56)
 */
function tp_render_content_faqs_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-editor-help" style="color:#2563eb;"></span> <?php _e( '常见问题 FAQ', 'tradepro' ); ?></h1>
				<p><?php _e( '维护购物流程、配送时效、退换货指南与种草规则说明文章', 'tradepro' ); ?></p>
			</div>
			<button class="tp-btn-primary" onclick="tpOpenModal('modal-add-faq');">+ <?php _e( '添加问答', 'tradepro' ); ?></button>
		</div>
		<div class="tp-card">
			<table class="tp-table">
				<thead><tr><th>问题分类</th><th>问题标题</th><th>浏览次数</th><th>状态</th></tr></thead>
				<tbody>
					<tr><td>售后与退换</td><td><strong>如何申请退货退款？退货运费由谁承担？</strong></td><td>3,420 次</td><td><span class="tp-badge-success">正常展示</span></td></tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加问答弹窗 -->
	<div id="modal-add-faq" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<div class="tp-modal-header">
				<h3>❓ 新增常见问题</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-add-faq');">&times;</span>
			</div>
			<div class="tp-modal-body">
				<div style="margin-bottom:14px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">所属问题分类：</label>
					<select class="tp-input" style="width:100%;">
						<option>售后与退换</option>
						<option>配送与物流</option>
						<option>支付与结算</option>
						<option>种草官合作</option>
					</select>
				</div>
				<div>
					<label style="font-weight:600; display:block; margin-bottom:6px;">问题标题：</label>
					<input type="text" id="faq-title-input" class="tp-input" style="width:100%;" placeholder="例如：如何修改已提交订单的收货地址？">
				</div>
			</div>
			<div class="tp-modal-footer">
				<button class="tp-btn-white" onclick="tpCloseModal('modal-add-faq');">取消</button>
				<button class="tp-btn-primary" onclick="submitAddFAQ();">保存问答</button>
			</div>
		</div>
	</div>

	<script>
		function submitAddFAQ() {
			const q = document.getElementById('faq-title-input').value;
			if (!q) { alert('请输入问答标题！'); return; }
			tpCloseModal('modal-add-faq');
			tpToast('问答文章 [' + q + '] 已成功收录！');
		}
	</script>
	<?php
}

/**
 * 11. 推广设置 (Item 57)
 */
function tp_render_affiliate_settings_page() {
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();
	?>
	<div class="wrap tp-hub-wrap">
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-admin-generic" style="color:#2563eb;"></span> <?php _e( '分销推广设置', 'tradepro' ); ?></h1>
				<p><?php _e( '配置默认佣金率、结算安全冻结天数与最低提现起提线', 'tradepro' ); ?></p>
			</div>
		</div>
		<div class="tp-card" style="max-width:800px;">
			<form onsubmit="saveAffiliateSettings(event);">
				<div style="margin-bottom:16px;">
					<label style="font-weight:600; display:block; margin-bottom:6px;">默认商品分销佣金率：</label>
					<div style="display:flex; align-items:center; gap:8px;">
						<input type="number" id="aff_rate" class="tp-input" value="10" style="width:100px;">
						<span>%</span>
					</div>
				</div>
				<button type="submit" class="tp-btn-primary" style="height:36px; padding:0 24px;">保存推广规则</button>
			</form>
		</div>
	</div>

	<script>
		function saveAffiliateSettings(e) {
			e.preventDefault();
			jQuery.post(ajaxurl, {
				action: 'tp_save_affiliate_settings',
				rate: document.getElementById('aff_rate').value
			}, function(res) {
				if (res.success) tpToast(res.data.message);
			});
		}
	</script>
	<?php
}

/**
 * =========================================================================
 * 12. 举报管理页面 (tp_content_reports) - 严格对标原型 举报列表.html
 * =========================================================================
 */
function tp_render_content_reports_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问' );
	}
	if ( function_exists( 'tp_hub_common_styles' ) ) tp_hub_common_styles();

	// 初始举报种子数据
	$reports = get_option( 'tp_content_reports_list', null );
	if ( null === $reports || empty( $reports ) ) {
		$reports = array(
			array(
				'id'         => 1000001,
				'type'       => '商品评价',
				'reporter'   => 'Windir (官方超级会员)',
				'target'     => '手作粗陶手工茶器 #108 评价：涉嫌辱骂与虚假广告刷单',
				'created_at' => date( 'Y-m-d 11:05:22', strtotime( '-1 days' ) ),
				'status'     => 'pending',
				'result'     => 'N/A',
				'reason'     => '买家在商品评价区恶意粘贴第三方联系方式引导外部诈骗。',
			),
			array(
				'id'         => 1000002,
				'type'       => '种草笔记',
				'reporter'   => 'Daisy',
				'target'     => '种草笔记 #204《极简原木家居软装避坑全指南》',
				'created_at' => date( 'Y-m-d 14:20:00', strtotime( '-2 days' ) ),
				'status'     => 'processed',
				'result'     => '恶意举报 (已驳回)',
				'reason'     => '举报人称笔记内容盗图，经原图对比为博主自主拍摄原创作品。',
			),
			array(
				'id'         => 1000003,
				'type'       => '社区评论',
				'reporter'   => '李静',
				'target'     => '用户「匿名客」在美学生活圈的侮辱性言论',
				'created_at' => date( 'Y-m-d 09:15:30', strtotime( '-3 days' ) ),
				'status'     => 'processed',
				'result'     => '有效举报 (已下架屏蔽)',
				'reason'     => '违规言论包含人身攻击，已触发违规词过滤系统。',
			),
			array(
				'id'         => 1000004,
				'type'       => '商品评价',
				'reporter'   => '陈大伟',
				'target'     => '智能手环 Pro 评论区涉嫌引战违规发言',
				'created_at' => date( 'Y-m-d 16:40:11', strtotime( '-4 days' ) ),
				'status'     => 'processed',
				'result'     => '有效举报 (已删除屏蔽)',
				'reason'     => '无实质使用体验，纯恶意灌水引流。',
			),
		);
		update_option( 'tp_content_reports_list', $reports, false );
	}

	$search_kw  = isset( $_GET['kw'] ) ? sanitize_text_field( trim( $_GET['kw'] ) ) : '';
	$filter_type = isset( $_GET['type'] ) ? sanitize_text_field( $_GET['type'] ) : '';
	$filter_st  = isset( $_GET['status'] ) ? sanitize_text_field( $_GET['status'] ) : '';

	$filtered = array();
	$pending_count = 0;
	$valid_count = 0;

	foreach ( $reports as $r ) {
		if ( $r['status'] === 'pending' ) $pending_count++;
		if ( strpos( $r['result'], '有效举报' ) !== false ) $valid_count++;

		if ( ! empty( $search_kw ) && false === stripos( $r['reporter'] . $r['target'], $search_kw ) ) {
			continue;
		}
		if ( ! empty( $filter_type ) && $r['type'] !== $filter_type ) {
			continue;
		}
		if ( ! empty( $filter_st ) && $r['status'] !== $filter_st ) {
			continue;
		}
		$filtered[] = $r;
	}
	?>
	<div class="wrap tp-hub-wrap" style="width:100% !important; max-width:100% !important; padding:20px 24px 60px 24px !important; margin:0 !important; background:#f8fafc;">
		<!-- 面包屑 -->
		<div style="display:flex; align-items:center; gap:8px; font-size:13px; color:#64748b; margin-bottom:16px;">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_content_posts' ) ); ?>" style="color:#64748b; text-decoration:none;">内容中心</a>
			<span style="color:#cbd5e1;">/</span>
			<span>举报管理与内容风控审核</span>
		</div>

		<!-- 标题栏 -->
		<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-bottom:20px;">
			<div>
				<h1 style="font-size:24px; font-weight:700; color:#0f172a; margin:0 0 6px 0; display:flex; align-items:center; gap:10px;">
					<span class="dashicons dashicons-flag" style="color:#ef4444; font-size:28px;"></span> 社区举报与内容风控中心
				</h1>
				<p style="font-size:13px; color:#64748b; margin:0;">对全网商品评价、种草笔记、用户社区动态与侵权投诉进行集中闭环研判与违规治理</p>
			</div>
			<div style="display:flex; gap:10px;">
				<button type="button" class="tp-btn-white" onclick="tpToast('举报风控规则已刷新生效！');">
					<span class="dashicons dashicons-admin-generic"></span> 举报规则设置
				</button>
			</div>
		</div>

		<!-- 4 大风控指标卡片 -->
		<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px; margin-bottom:20px;">
			<div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:18px 20px; box-shadow:0 1px 3px rgba(0,0,0,0.02); position:relative; overflow:hidden;">
				<div style="font-size:13px; color:#64748b; margin-bottom:8px; display:flex; justify-content:space-between;">
					<span>待处理举报事件</span>
					<span class="dashicons dashicons-warning" style="color:#f59e0b;"></span>
				</div>
				<div style="font-size:26px; font-weight:700; color:#f59e0b; margin-bottom:6px;"><?php echo $pending_count; ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">件紧急</span></div>
				<div style="font-size:12px; color:#64748b;">需在 24 小时内完成研判处置</div>
			</div>

			<div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:18px 20px; box-shadow:0 1px 3px rgba(0,0,0,0.02); position:relative; overflow:hidden;">
				<div style="font-size:13px; color:#64748b; margin-bottom:8px; display:flex; justify-content:space-between;">
					<span>累计判定有效违规</span>
					<span class="dashicons dashicons-yes-alt" style="color:#ef4444;"></span>
				</div>
				<div style="font-size:26px; font-weight:700; color:#ef4444; margin-bottom:6px;"><?php echo $valid_count; ?> <span style="font-size:14px; font-weight:normal; color:#64748b;">条已下架</span></div>
				<div style="font-size:12px; color:#64748b;">已同步扣减违规发布者成长值</div>
			</div>

			<div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:18px 20px; box-shadow:0 1px 3px rgba(0,0,0,0.02); position:relative; overflow:hidden;">
				<div style="font-size:13px; color:#64748b; margin-bottom:8px; display:flex; justify-content:space-between;">
					<span>驳回恶意举报</span>
					<span class="dashicons dashicons-dismiss" style="color:#10b981;"></span>
				</div>
				<div style="font-size:26px; font-weight:700; color:#10b981; margin-bottom:6px;">1 <span style="font-size:14px; font-weight:normal; color:#64748b;">条已驳回</span></div>
				<div style="font-size:12px; color:#64748b;">保护原创博主健康声誉与权益</div>
			</div>

			<div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:18px 20px; box-shadow:0 1px 3px rgba(0,0,0,0.02); position:relative; overflow:hidden;">
				<div style="font-size:13px; color:#64748b; margin-bottom:8px; display:flex; justify-content:space-between;">
					<span>社区内容合规率</span>
					<span class="dashicons dashicons-shield" style="color:#2563eb;"></span>
				</div>
				<div style="font-size:26px; font-weight:700; color:#2563eb; margin-bottom:6px;">99.2%</div>
				<div style="font-size:12px; color:#64748b;">AI 敏感词巡检与人工复审结合</div>
			</div>
		</div>

		<!-- 筛选查询卡片 (对标原型 举报列表.html) -->
		<div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:18px 20px; margin-bottom:20px;">
			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
				<input type="hidden" name="page" value="tp_content_reports">
				<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:14px 20px; align-items:flex-end;">
					<div>
						<label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:6px;">举报人 / 举报对象：</label>
						<input type="text" name="kw" class="tp-input" style="width:100%;" placeholder="请输入举报人账号或对象关键词" value="<?php echo esc_attr( $search_kw ); ?>">
					</div>
					<div>
						<label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:6px;">举报类型：</label>
						<select name="type" class="tp-input" style="width:100%;">
							<option value="">全部类型</option>
							<option value="商品评价" <?php selected( $filter_type, '商品评价' ); ?>>商品评价</option>
							<option value="种草笔记" <?php selected( $filter_type, '种草笔记' ); ?>>种草笔记</option>
							<option value="社区评论" <?php selected( $filter_type, '社区评论' ); ?>>社区评论</option>
							<option value="违规用户" <?php selected( $filter_type, '违规用户' ); ?>>违规用户</option>
						</select>
					</div>
					<div>
						<label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:6px;">举报状态：</label>
						<select name="status" class="tp-input" style="width:100%;">
							<option value="">全部状态</option>
							<option value="pending" <?php selected( $filter_st, 'pending' ); ?>>未处理</option>
							<option value="processed" <?php selected( $filter_st, 'processed' ); ?>>已处理</option>
						</select>
					</div>
					<div style="display:flex; gap:10px;">
						<button type="submit" class="tp-btn-primary" style="height:34px;">查询结果</button>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_content_reports' ) ); ?>" class="tp-btn-white" style="height:34px; line-height:32px;">重置</a>
					</div>
				</div>
			</form>
		</div>

		<!-- 数据列表 (严格对标原型 举报列表.html 字段) -->
		<div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,0.02);">
			<div style="padding:16px 20px; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
				<div style="font-weight:700; color:#0f172a; display:flex; align-items:center; gap:8px;">
					<span class="dashicons dashicons-list-view" style="color:#2563eb;"></span>
					<span>举报审核记录列表 (共 <?php echo count( $filtered ); ?> 条)</span>
				</div>
			</div>

			<table class="tp-table" style="width:100%; border-collapse:collapse;">
				<thead>
					<tr>
						<th style="width:40px; text-align:center;"><input type="checkbox"></th>
						<th style="width:90px;">编号</th>
						<th>举报类型</th>
						<th>举报人</th>
						<th>举报时间</th>
						<th>举报对象 / 违规内容</th>
						<th>举报状态</th>
						<th>处理结果</th>
						<th style="text-align:center;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $filtered ) ) : ?>
						<tr><td colspan="9" style="text-align:center; padding:40px; color:#94a3b8;">暂无符合条件的举报记录</td></tr>
					<?php else : ?>
						<?php foreach ( $filtered as $r ) : $rid = intval( $r['id'] ); ?>
							<tr id="report-row-<?php echo $rid; ?>">
								<td style="text-align:center;"><input type="checkbox"></td>
								<td><strong style="color:#64748b; font-family:monospace;"><?php echo $rid; ?></strong></td>
								<td>
									<span class="tp-badge" style="background:#eff6ff; color:#1d4ed8; font-weight:600; padding:2px 8px; border-radius:4px; font-size:12px;">
										<?php echo esc_html( $r['type'] ); ?>
									</span>
								</td>
								<td><strong><?php echo esc_html( $r['reporter'] ); ?></strong></td>
								<td><?php echo esc_html( $r['created_at'] ); ?></td>
								<td>
									<div style="font-weight:600; color:#0f172a;"><?php echo esc_html( $r['target'] ); ?></div>
									<div style="font-size:12px; color:#64748b; margin-top:2px;">理由：<?php echo esc_html( $r['reason'] ); ?></div>
								</td>
								<td>
									<?php if ( 'pending' === $r['status'] ) : ?>
										<span style="background:#fef3c7; color:#d97706; font-size:11px; padding:2px 8px; border-radius:4px; font-weight:700;">未处理</span>
									<?php else : ?>
										<span style="background:#dcfce7; color:#15803d; font-size:11px; padding:2px 8px; border-radius:4px; font-weight:700;">已处理</span>
									<?php endif; ?>
								</td>
								<td>
									<?php if ( strpos( $r['result'], '有效' ) !== false ) : ?>
										<span style="color:#ef4444; font-weight:600;"><?php echo esc_html( $r['result'] ); ?></span>
									<?php elseif ( strpos( $r['result'], '驳回' ) !== false ) : ?>
										<span style="color:#10b981; font-weight:600;"><?php echo esc_html( $r['result'] ); ?></span>
									<?php else : ?>
										<span style="color:#94a3b8;">待研判</span>
									<?php endif; ?>
								</td>
								<td style="text-align:center;">
									<div style="display:inline-flex; align-items:center; gap:6px;">
										<?php if ( 'pending' === $r['status'] ) : ?>
											<button type="button" class="tp-btn-primary" style="height:26px; padding:0 8px; font-size:12px;" onclick='tpAuditReportModal(<?php echo json_encode( $r, JSON_UNESCAPED_UNICODE ); ?>);'>审核处理</button>
										<?php else : ?>
											<button type="button" class="tp-btn-white" style="height:26px; padding:0 8px; font-size:12px;" onclick='tpViewReportDetail(<?php echo json_encode( $r, JSON_UNESCAPED_UNICODE ); ?>);'>查看</button>
										<?php endif; ?>
										<button type="button" class="tp-btn-danger" style="height:26px; padding:0 8px; font-size:12px;" onclick="tpDeleteReport(<?php echo $rid; ?>);">删除</button>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 审核处理模态框 -->
	<div id="modal-audit-report" class="tp-modal-overlay">
		<div class="tp-modal-box" style="width:580px;">
			<div class="tp-modal-header">
				<h3>⚖️ 举报内容处置研判</h3>
				<span style="cursor:pointer; font-size:20px;" onclick="tpCloseModal('modal-audit-report');">&times;</span>
			</div>
			<form onsubmit="tpSubmitAuditReport(event);">
				<input type="hidden" id="audit-rep-id" value="0">
				<div class="tp-modal-body">
					<div style="background:#f8fafc; padding:12px 16px; border-radius:6px; border:1px solid #e2e8f0; margin-bottom:14px; font-size:13px; line-height:1.6;">
						<div><strong>举报对象：</strong><span id="audit-rep-target"></span></div>
						<div><strong>举报说明：</strong><span id="audit-rep-reason"></span></div>
					</div>

					<div class="tp-form-row">
						<label><span class="req">*</span> 研判判定结论：</label>
						<select id="audit-rep-decision" class="tp-input" style="width:100%;" required>
							<option value="valid_takedown">判定有效举报：立即下架屏蔽违规内容，并扣除发布者成长值</option>
							<option value="malicious_dismiss">判定恶意举报：内容合规无异常，驳回该举报请求</option>
						</select>
					</div>

					<div class="tp-form-row" style="margin-bottom:0;">
						<label>官方处理答复（将同步告知举报人与被举报人）：</label>
						<textarea id="audit-rep-reply" class="tp-input" style="width:100%; height:80px; padding:8px 12px; resize:vertical;">经平台安全风控中心核实，该内容已构成违规，平台现已执行强制屏蔽并对发布者予以严正告诫。</textarea>
					</div>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn-white" onclick="tpCloseModal('modal-audit-report');">取消</button>
					<button type="submit" class="tp-btn-primary" id="btn-submit-rep-audit">确认执行处置</button>
				</div>
			</form>
		</div>
	</div>

	<script>
		function tpAuditReportModal(r) {
			document.getElementById('audit-rep-id').value = r.id;
			document.getElementById('audit-rep-target').innerText = r.target;
			document.getElementById('audit-rep-reason').innerText = r.reason;
			tpOpenModal('modal-audit-report');
		}

		function tpSubmitAuditReport(e) {
			e.preventDefault();
			var btn = document.getElementById('btn-submit-rep-audit');
			btn.disabled = true;
			btn.innerText = '正在执行处置...';

			var rid = document.getElementById('audit-rep-id').value;
			var dec = document.getElementById('audit-rep-decision').value;
			var reply = document.getElementById('audit-rep-reply').value;

			jQuery.post(ajaxurl, {
				action: 'tp_ajax_handle_content_report',
				id: rid,
				decision: dec,
				reply: reply
			}, function(res) {
				btn.disabled = false;
				btn.innerText = '确认执行处置';
				if (res.success) {
					tpToast('✅ 举报处置判定已执行，违规内容与用户已被管控！');
					tpCloseModal('modal-audit-report');
					setTimeout(function() { location.reload(); }, 600);
				} else {
					alert((res.data && res.data.message) ? res.data.message : '处置失败');
				}
			});
		}

		function tpViewReportDetail(r) {
			alert('举报编号 #' + r.id + '\n举报人：' + r.reporter + '\n类型：' + r.type + '\n对象：' + r.target + '\n处理结果：' + r.result + '\n理由：' + r.reason);
		}

		function tpDeleteReport(rid) {
			if (!confirm('确定要删除此条举报记录吗？')) return;
			jQuery.post(ajaxurl, {
				action: 'tp_ajax_delete_content_report',
				id: rid
			}, function(res) {
				if (res.success) {
					tpToast('记录已删除！');
					var row = document.getElementById('report-row-' + rid);
					if (row) row.remove();
				}
			});
		}
	</script>
	<?php
}

