<?php
/**
 * TradePro 会员等级设置控制台
 * 完全参考高保真原型图设计，支持会员等级增删改查、默认等级切换、成长值门槛与 6 大会员专属特权管理
 * UI 配色：玫瑰粉红 #ff477e / #e03268
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册后台子菜单
 */
function tp_register_customer_levels_admin_menu() {
	add_submenu_page(
		'tp_customers',
		__( '会员等级设置', 'tradepro' ),
		__( '会员等级', 'tradepro' ),
		'manage_options',
		'tp_customer_levels',
		'tp_render_customer_levels_page'
	);
}
add_action( 'admin_menu', 'tp_register_customer_levels_admin_menu', 20 );

/**
 * 获取系统所有会员等级（如果未初始化则自动生成默认 4 级阶梯数据）
 */
function tp_get_customer_levels_data() {
	$levels = get_option( 'tp_customer_levels_data', null );
	if ( null === $levels || ! is_array( $levels ) || empty( $levels ) ) {
		$levels = array(
			'level_normal' => array(
				'id'                => 'level_normal',
				'name'              => __( '普通会员', 'tradepro' ),
				'is_default'        => 1,
				'growth_point'      => 1,
				'free_freight'      => 199,
				'comment_growth'    => 5,
				'priv_free_freight' => 1,
				'priv_sign_in'      => 1,
				'priv_comment'      => 1,
				'priv_event'        => 0,
				'priv_special_price'=> 0,
				'priv_birthday'     => 0,
				'note'              => __( '注册即送默认会员', 'tradepro' ),
			),
			'level_gold'   => array(
				'id'                => 'level_gold',
				'name'              => __( '黄金会员', 'tradepro' ),
				'is_default'        => 0,
				'growth_point'      => 1000,
				'free_freight'      => 199,
				'comment_growth'    => 10,
				'priv_free_freight' => 1,
				'priv_sign_in'      => 1,
				'priv_comment'      => 1,
				'priv_event'        => 1,
				'priv_special_price'=> 1,
				'priv_birthday'     => 0,
				'note'              => __( '无', 'tradepro' ),
			),
			'level_plat'   => array(
				'id'                => 'level_plat',
				'name'              => __( '白金会员', 'tradepro' ),
				'is_default'        => 0,
				'growth_point'      => 5000,
				'free_freight'      => 99,
				'comment_growth'    => 15,
				'priv_free_freight' => 1,
				'priv_sign_in'      => 1,
				'priv_comment'      => 1,
				'priv_event'        => 1,
				'priv_special_price'=> 1,
				'priv_birthday'     => 1,
				'note'              => __( '无', 'tradepro' ),
			),
			'level_diam'   => array(
				'id'                => 'level_diam',
				'name'              => __( '钻石会员', 'tradepro' ),
				'is_default'        => 0,
				'growth_point'      => 15000,
				'free_freight'      => 69,
				'comment_growth'    => 20,
				'priv_free_freight' => 1,
				'priv_sign_in'      => 1,
				'priv_comment'      => 1,
				'priv_event'        => 1,
				'priv_special_price'=> 1,
				'priv_birthday'     => 1,
				'note'              => __( '至尊VIP', 'tradepro' ),
			),
		);
		update_option( 'tp_customer_levels_data', $levels );
	}
	return $levels;
}

/**
 * 渲染会员等级设置主页面 (1:1 原型图 1 + SaaS 标准布局)
 */
function tp_render_customer_levels_page() {
	$levels = tp_get_customer_levels_data();
	?>
	<div class="wrap tp-level-hub-wrap">
		<style>
			:root {
				--tp-primary: #ff477e;
				--tp-primary-hover: #e03268;
				--tp-border: #e2e8f0;
				--tp-bg-subtle: #f8fafc;
				--tp-text: #1e293b;
				--tp-text-muted: #64748b;
			}
			.tp-level-hub-wrap {
				max-width: 100%;
				margin: 20px 20px 40px 0;
				box-sizing: border-box;
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
			}

			/* 顶部 Tab 导航 */
			.tp-nav-tabs {
				display: flex;
				gap: 8px;
				margin-bottom: 20px;
				border-bottom: 1px solid var(--tp-border);
				padding-bottom: 0;
			}
			.tp-tab-item {
				padding: 10px 20px;
				font-size: 14px;
				font-weight: 600;
				color: var(--tp-text-muted);
				text-decoration: none;
				border-bottom: 2px solid transparent;
				transition: all 0.2s;
				display: inline-flex;
				align-items: center;
				gap: 6px;
			}
			.tp-tab-item:hover {
				color: var(--tp-primary);
			}
			.tp-tab-item.active {
				color: var(--tp-primary);
				border-bottom-color: var(--tp-primary);
			}

			/* 顶部标题栏 */
			.tp-top-bar {
				display: flex;
				justify-content: space-between;
				align-items: center;
				margin-bottom: 20px;
			}
			.tp-top-title {
				font-size: 18px;
				font-weight: 700;
				color: var(--tp-text);
				display: flex;
				align-items: center;
				gap: 10px;
			}
			.tp-title-bar-accent {
				width: 4px;
				height: 18px;
				background: var(--tp-primary);
				border-radius: 2px;
				display: inline-block;
			}
			.tp-btn-refresh {
				background: #fff;
				border: 1px solid var(--tp-border);
				padding: 6px 14px;
				border-radius: 4px;
				cursor: pointer;
				font-size: 13px;
				font-weight: 600;
				color: var(--tp-text);
				display: inline-flex;
				align-items: center;
				gap: 6px;
				text-decoration: none;
				transition: all 0.2s;
			}
			.tp-btn-refresh:hover {
				background: #f8fafc;
				border-color: #cbd5e1;
			}

			/* 卡片面板 */
			.tp-level-card {
				background: #fff;
				border: 1px solid var(--tp-border);
				border-radius: 6px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.02);
				overflow: hidden;
			}
			.tp-card-header {
				padding: 14px 20px;
				background: #fff;
				border-bottom: 1px solid var(--tp-border);
				display: flex;
				justify-content: space-between;
				align-items: center;
			}
			.tp-card-title {
				font-size: 15px;
				font-weight: 700;
				color: var(--tp-text);
				display: flex;
				align-items: center;
				gap: 8px;
				margin: 0;
			}
			.tp-btn-add {
				background: var(--tp-primary);
				border: 1px solid var(--tp-primary);
				color: #fff;
				padding: 6px 18px;
				border-radius: 4px;
				font-size: 13px;
				font-weight: 600;
				cursor: pointer;
				transition: all 0.2s;
				display: inline-flex;
				align-items: center;
				gap: 4px;
			}
			.tp-btn-add:hover {
				background: var(--tp-primary-hover);
				border-color: var(--tp-primary-hover);
			}

			/* 表格 */
			.tp-level-table {
				width: 100%;
				border-collapse: collapse;
				text-align: center;
				font-size: 13px;
			}
			.tp-level-table th {
				background: #f8fafc;
				padding: 14px 16px;
				font-weight: 600;
				color: #475569;
				border-bottom: 1px solid var(--tp-border);
				white-space: nowrap;
			}
			.tp-level-table td {
				padding: 14px 16px;
				border-bottom: 1px solid #f1f5f9;
				vertical-align: middle;
				color: var(--tp-text);
			}
			.tp-level-table tr:hover td {
				background: #fafbfc;
			}

			/* iOS 风格 Toggle 开关 (玫瑰粉红) */
			.tp-switch {
				position: relative;
				display: inline-block;
				width: 44px;
				height: 24px;
				vertical-align: middle;
			}
			.tp-switch input { opacity: 0; width: 0; height: 0; }
			.tp-switch-slider {
				position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
				background-color: #cbd5e1;
				transition: .3s;
				border-radius: 24px;
			}
			.tp-switch-slider:before {
				position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px;
				background-color: white;
				transition: .3s;
				border-radius: 50%;
				box-shadow: 0 1px 3px rgba(0,0,0,0.15);
			}
			.tp-switch input:checked + .tp-switch-slider {
				background-color: var(--tp-primary);
			}
			.tp-switch input:checked + .tp-switch-slider:before {
				transform: translateX(20px);
			}

			/* 特权 Tags */
			.tp-priv-tag {
				display: inline-block;
				padding: 2px 6px;
				background: #fdf2f8;
				color: var(--tp-primary);
				border-radius: 4px;
				font-size: 11px;
				font-weight: 600;
				margin: 2px;
			}

			.tp-link-action {
				background: none;
				border: none;
				padding: 0 6px;
				font-size: 13px;
				font-weight: 600;
				cursor: pointer;
				text-decoration: none;
			}
			.tp-link-edit {
				color: var(--tp-primary) !important;
			}
			.tp-link-edit:hover {
				text-decoration: underline;
			}
			.tp-link-del {
				color: #ef4444 !important;
			}
			.tp-link-del:hover {
				text-decoration: underline;
			}

			/* Modal 弹窗 */
			.tp-modal-overlay {
				position: fixed;
				top: 0; left: 0; right: 0; bottom: 0;
				background: rgba(15, 23, 42, 0.6);
				backdrop-filter: blur(2px);
				z-index: 99999;
				display: none;
				align-items: center;
				justify-content: center;
			}
			.tp-modal-overlay.active {
				display: flex;
			}
			.tp-modal-box {
				background: #fff;
				border-radius: 14px;
				width: 92%;
				max-width: 680px;
				max-height: 92vh;
				display: flex;
				flex-direction: column;
				box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);
				overflow: hidden;
				animation: tpModalFade 0.2s ease-out;
			}
			@keyframes tpModalFade {
				from { opacity: 0; transform: scale(0.96); }
				to { opacity: 1; transform: scale(1); }
			}
			.tp-modal-header {
				padding: 16px 24px;
				border-bottom: 1px solid var(--tp-border);
				display: flex;
				justify-content: space-between;
				align-items: center;
				background: #f8fafc;
			}
			.tp-modal-header h3 {
				margin: 0; font-size: 16px; font-weight: 700; color: var(--tp-text); display: flex; align-items: center; gap: 8px;
			}
			.tp-modal-close {
				background: none; border: none; font-size: 22px; color: var(--tp-text-muted); cursor: pointer; line-height: 1;
			}
			.tp-modal-close:hover { color: var(--tp-text); }
			.tp-modal-body {
				padding: 20px 24px; overflow-y: auto; flex: 1;
			}
			.tp-modal-footer {
				padding: 14px 24px;
				border-top: 1px solid var(--tp-border);
				display: flex;
				justify-content: flex-end;
				gap: 12px;
				background: #f8fafc;
			}

			/* 现代 2 列表单布局 */
			.tp-form-grid-2 {
				display: grid;
				grid-template-columns: 1fr 1fr;
				gap: 16px;
				margin-bottom: 16px;
			}
			.tp-field-group {
				display: flex;
				flex-direction: column;
				gap: 6px;
			}
			.tp-field-label {
				font-size: 13px;
				font-weight: 600;
				color: var(--tp-text);
				display: flex;
				align-items: center;
				gap: 4px;
			}
			.tp-field-label .req { color: #ef4444; }
			.tp-input-text {
				width: 100%;
				height: 38px;
				padding: 0 12px;
				border: 1px solid var(--tp-border);
				border-radius: 6px;
				font-size: 13px;
				outline: none;
				box-sizing: border-box;
				transition: all 0.2s;
				background: #fff;
			}
			.tp-input-text:focus {
				border-color: var(--tp-primary);
				box-shadow: 0 0 0 2px rgba(255,71,126,0.15);
			}
			.tp-input-group {
				display: flex;
				align-items: center;
				width: 100%;
			}
			.tp-input-group .tp-input-text {
				border-radius: 6px 0 0 6px;
			}
			.tp-input-addon {
				background: #f1f5f9;
				border: 1px solid var(--tp-border);
				border-left: none;
				padding: 0 12px;
				height: 38px;
				line-height: 36px;
				font-size: 12px;
				color: #64748b;
				border-radius: 0 6px 6px 0;
				white-space: nowrap;
				box-sizing: border-box;
			}
			.tp-radio-group {
				display: flex;
				gap: 20px;
				align-items: center;
				height: 38px;
			}
			.tp-radio-label {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				cursor: pointer;
				font-size: 13px;
				font-weight: 500;
			}
			.tp-radio-label input[type="radio"] { accent-color: var(--tp-primary); width: 16px; height: 16px; margin: 0; }

			/* 特权卡片网格系统 */
			.tp-priv-section-title {
				font-size: 13px;
				font-weight: 700;
				color: #334155;
				margin: 18px 0 12px 0;
				display: flex;
				align-items: center;
				gap: 6px;
			}
			.tp-priv-grid {
				display: grid;
				grid-template-columns: 1fr 1fr;
				gap: 10px;
			}
			.tp-priv-card {
				border: 1px solid var(--tp-border);
				border-radius: 8px;
				padding: 10px 14px;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 10px;
				cursor: pointer;
				transition: all 0.2s ease;
				background: #fff;
				user-select: none;
			}
			.tp-priv-card:hover {
				border-color: #cbd5e1;
				background: #fafbfc;
			}
			.tp-priv-card.active {
				border-color: var(--tp-primary);
				background: #fff5f8;
			}
			.tp-priv-card-left {
				display: flex;
				align-items: center;
				gap: 10px;
			}
			.tp-priv-icon {
				width: 32px;
				height: 32px;
				border-radius: 6px;
				display: flex;
				align-items: center;
				justify-content: center;
				font-size: 16px;
				flex-shrink: 0;
			}
			.tp-priv-title {
				font-size: 13px;
				font-weight: 600;
				color: var(--tp-text);
				line-height: 1.2;
			}
			.tp-priv-desc {
				font-size: 11px;
				color: var(--tp-text-muted);
				margin-top: 2px;
			}
		</style>

		<!-- 顶部 Tab 导航 -->
		<div class="tp-nav-tabs">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customers' ) ); ?>" class="tp-tab-item">
				<span class="dashicons dashicons-admin-users"></span> <?php _e( '客户列表', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_levels' ) ); ?>" class="tp-tab-item active">
				<span class="dashicons dashicons-awards"></span> <?php _e( '会员等级设置', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_rules' ) ); ?>" class="tp-tab-item">
				<span class="dashicons dashicons-admin-generic"></span> <?php _e( '更多规则设置', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_tasks' ) ); ?>" class="tp-tab-item">
				<span class="dashicons dashicons-forms"></span> <?php _e( '任务奖励设置', 'tradepro' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_customer_points' ) ); ?>" class="tp-tab-item">
				<span class="dashicons dashicons-money-alt"></span> <?php _e( '成长值及优币查询', 'tradepro' ); ?>
			</a>
		</div>

		<!-- 顶部标题栏 -->
		<div class="tp-top-bar">
			<div class="tp-top-title">
				<span class="tp-title-bar-accent"></span>
				<span><?php _e( '会员等级设置', 'tradepro' ); ?></span>
			</div>
			<div>
				<a href="javascript:location.reload();" class="tp-btn-refresh">
					<span class="dashicons dashicons-update" style="font-size:16px; width:16px; height:16px;"></span>
					<span><?php _e( '刷新', 'tradepro' ); ?></span>
				</a>
			</div>
		</div>

		<!-- 数据列表卡片 -->
		<div class="tp-level-card">
			<div class="tp-card-header">
				<h3 class="tp-card-title">
					<span class="dashicons dashicons-list-view"></span>
					<span><?php _e( '数据列表', 'tradepro' ); ?></span>
				</h3>
				<button type="button" class="tp-btn-add" id="js-btn-add-level">
					<span class="dashicons dashicons-plus-alt2" style="font-size:16px; width:16px; height:16px;"></span>
					<span><?php _e( '添加', 'tradepro' ); ?></span>
				</button>
			</div>

			<div style="overflow-x:auto;">
				<table class="tp-level-table">
					<thead>
						<tr>
							<th style="width: 140px; text-align: left; padding-left: 24px;"><?php _e( '等级名称', 'tradepro' ); ?></th>
							<th style="width: 130px;"><?php _e( '默认会员等级', 'tradepro' ); ?></th>
							<th style="width: 130px;"><?php _e( '成长值满足点', 'tradepro' ); ?></th>
							<th style="width: 140px;"><?php _e( '免运费标准', 'tradepro' ); ?></th>
							<th style="width: 140px;"><?php _e( '评价奖励', 'tradepro' ); ?></th>
							<th><?php _e( '会员特权', 'tradepro' ); ?></th>
							<th style="width: 120px;"><?php _e( '备注', 'tradepro' ); ?></th>
							<th style="width: 120px;"><?php _e( '操作', 'tradepro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $levels as $key => $lvl ) :
							$is_def = ! empty( $lvl['is_default'] );
							?>
							<tr id="tp-level-row-<?php echo esc_attr( $key ); ?>">
								<td style="text-align: left; padding-left: 24px; font-weight: 700;">
									<span style="color:var(--tp-primary); font-size:14px;"><?php echo esc_html( $lvl['name'] ); ?></span>
								</td>
								<td>
									<label class="tp-switch">
										<input type="checkbox" class="js-toggle-default-level" data-id="<?php echo esc_attr( $key ); ?>" <?php checked( $is_def, true ); ?>>
										<span class="tp-switch-slider"></span>
									</label>
								</td>
								<td style="font-weight: 700; font-family: monospace; font-size: 14px;">
									<?php echo esc_html( $lvl['growth_point'] ); ?>
								</td>
								<td><?php echo esc_html( $lvl['free_freight'] ); ?><?php _e( '元/每笔', 'tradepro' ); ?></td>
								<td>+<?php echo esc_html( $lvl['comment_growth'] ); ?><?php _e( '成长值/条', 'tradepro' ); ?></td>
								<td>
									<div style="display:flex; flex-wrap:wrap; justify-content:center; gap:4px;">
										<?php if ( ! empty( $lvl['priv_free_freight'] ) ) : ?><span class="tp-priv-tag">包邮</span><?php endif; ?>
										<?php if ( ! empty( $lvl['priv_sign_in'] ) ) : ?><span class="tp-priv-tag">签到</span><?php endif; ?>
										<?php if ( ! empty( $lvl['priv_comment'] ) ) : ?><span class="tp-priv-tag">评价</span><?php endif; ?>
										<?php if ( ! empty( $lvl['priv_event'] ) ) : ?><span class="tp-priv-tag">专享活动</span><?php endif; ?>
										<?php if ( ! empty( $lvl['priv_special_price'] ) ) : ?><span class="tp-priv-tag">会员价</span><?php endif; ?>
										<?php if ( ! empty( $lvl['priv_birthday'] ) ) : ?><span class="tp-priv-tag">生日礼</span><?php endif; ?>
									</div>
								</td>
								<td style="color:#64748b; font-size:12px;"><?php echo esc_html( $lvl['note'] ?: '无' ); ?></td>
								<td>
									<button type="button" class="tp-link-action tp-link-edit js-btn-edit-level"
										data-id="<?php echo esc_attr( $key ); ?>"
										data-name="<?php echo esc_attr( $lvl['name'] ); ?>"
										data-growth="<?php echo esc_attr( $lvl['growth_point'] ); ?>"
										data-default="<?php echo $is_def ? '1' : '0'; ?>"
										data-freight="<?php echo esc_attr( $lvl['free_freight'] ); ?>"
										data-comment="<?php echo esc_attr( $lvl['comment_growth'] ); ?>"
										data-pfreight="<?php echo ! empty( $lvl['priv_free_freight'] ) ? '1' : '0'; ?>"
										data-psign="<?php echo ! empty( $lvl['priv_sign_in'] ) ? '1' : '0'; ?>"
										data-pcomment="<?php echo ! empty( $lvl['priv_comment'] ) ? '1' : '0'; ?>"
										data-pevent="<?php echo ! empty( $lvl['priv_event'] ) ? '1' : '0'; ?>"
										data-pprice="<?php echo ! empty( $lvl['priv_special_price'] ) ? '1' : '0'; ?>"
										data-pbirthday="<?php echo ! empty( $lvl['priv_birthday'] ) ? '1' : '0'; ?>"
										data-note="<?php echo esc_attr( $lvl['note'] ?? '' ); ?>">
										<?php _e( '编辑', 'tradepro' ); ?>
									</button>
									<?php if ( ! $is_def ) : ?>
										<button type="button" class="tp-link-action tp-link-del js-btn-del-level" data-id="<?php echo esc_attr( $key ); ?>" data-name="<?php echo esc_attr( $lvl['name'] ); ?>">
											<?php _e( '删除', 'tradepro' ); ?>
										</button>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>

		<!-- 模态框：添加 / 编辑会员类型 (现代化精致 2 列 + 卡片特权网格) -->
		<div id="tp-level-modal" class="tp-modal-overlay">
			<div class="tp-modal-box">
				<div class="tp-modal-header">
					<h3 id="tp-modal-level-title"><span class="dashicons dashicons-awards" style="color:var(--tp-primary);"></span> <span><?php _e( '添加会员类型', 'tradepro' ); ?></span></h3>
					<button type="button" class="tp-modal-close js-close-modal">&times;</button>
				</div>
				<div class="tp-modal-body">
					<form id="tp-level-form">
						<input type="hidden" name="level_id" id="tp-lvl-id" value="">
						<input type="hidden" name="action" value="tp_admin_save_customer_level">
						<input type="hidden" name="nonce" value="<?php echo wp_create_nonce( 'tp_customer_level_nonce' ); ?>">

						<!-- 第 1 行：等级名称 & 成长值满足点 -->
						<div class="tp-form-grid-2">
							<div class="tp-field-group">
								<label class="tp-field-label"><span class="req">*</span> <?php _e( '会员等级名称', 'tradepro' ); ?></label>
								<input type="text" name="name" id="tp-lvl-name" class="tp-input-text" required placeholder="<?php _e( '如：黄金会员', 'tradepro' ); ?>">
							</div>
							<div class="tp-field-group">
								<label class="tp-field-label"><span class="req">*</span> <?php _e( '成长值满足点', 'tradepro' ); ?></label>
								<input type="number" name="growth_point" id="tp-lvl-growth" class="tp-input-text" required placeholder="1000">
							</div>
						</div>

						<!-- 第 2 行：免运费标准 & 奖励评价 -->
						<div class="tp-form-grid-2">
							<div class="tp-field-group">
								<label class="tp-field-label"><span class="req">*</span> <?php _e( '免运费标准', 'tradepro' ); ?></label>
								<div class="tp-input-group">
									<input type="number" name="free_freight" id="tp-lvl-freight" class="tp-input-text" value="199" required>
									<span class="tp-input-addon"><?php _e( '元/每笔', 'tradepro' ); ?></span>
								</div>
							</div>
							<div class="tp-field-group">
								<label class="tp-field-label"><span class="req">*</span> <?php _e( '评价奖励', 'tradepro' ); ?></label>
								<div class="tp-input-group">
									<input type="number" name="comment_growth" id="tp-lvl-comment" class="tp-input-text" value="10" required>
									<span class="tp-input-addon"><?php _e( '成长值/条', 'tradepro' ); ?></span>
								</div>
							</div>
						</div>

						<!-- 第 3 行：设为默认等级 & 备注信息 -->
						<div class="tp-form-grid-2">
							<div class="tp-field-group">
								<label class="tp-field-label"><?php _e( '设为默认会员等级', 'tradepro' ); ?></label>
								<div class="tp-radio-group">
									<label class="tp-radio-label"><input type="radio" name="is_default" value="0" checked> <span>否</span></label>
									<label class="tp-radio-label"><input type="radio" name="is_default" value="1"> <span>是</span></label>
								</div>
							</div>
							<div class="tp-field-group">
								<label class="tp-field-label"><?php _e( '备注信息', 'tradepro' ); ?></label>
								<input type="text" name="note" id="tp-lvl-note" class="tp-input-text" placeholder="<?php _e( '可选备注', 'tradepro' ); ?>">
							</div>
						</div>

						<!-- 第 4 部分：专属特权卡片式网格 (2列并排卡片) -->
						<div class="tp-priv-section-title">
							<span>✨ <?php _e( '会员专属特权设置 (点击卡片快捷开关)', 'tradepro' ); ?></span>
						</div>
						<div class="tp-priv-grid">
							<!-- 1. 满免运费 -->
							<div class="tp-priv-card js-priv-card active" data-target="#tp-lvl-pfreight">
								<div class="tp-priv-card-left">
									<div class="tp-priv-icon" style="background:#eff6ff; color:#2563eb;">🚚</div>
									<div>
										<div class="tp-priv-title"><?php _e( '满免运费特权', 'tradepro' ); ?></div>
										<div class="tp-priv-desc"><?php _e( '订单满足标准免除邮费', 'tradepro' ); ?></div>
									</div>
								</div>
								<label class="tp-switch" onclick="event.stopPropagation();">
									<input type="checkbox" name="priv_free_freight" id="tp-lvl-pfreight" value="1" checked>
									<span class="tp-switch-slider"></span>
								</label>
							</div>

							<!-- 2. 签到奖励 -->
							<div class="tp-priv-card js-priv-card active" data-target="#tp-lvl-psign">
								<div class="tp-priv-card-left">
									<div class="tp-priv-icon" style="background:#f0fdf4; color:#16a34a;">📅</div>
									<div>
										<div class="tp-priv-title"><?php _e( '签到奖励特权', 'tradepro' ); ?></div>
										<div class="tp-priv-desc"><?php _e( '每日签到赠送成长值', 'tradepro' ); ?></div>
									</div>
								</div>
								<label class="tp-switch" onclick="event.stopPropagation();">
									<input type="checkbox" name="priv_sign_in" id="tp-lvl-psign" value="1" checked>
									<span class="tp-switch-slider"></span>
								</label>
							</div>

							<!-- 3. 评价奖励 -->
							<div class="tp-priv-card js-priv-card active" data-target="#tp-lvl-pcomment">
								<div class="tp-priv-card-left">
									<div class="tp-priv-icon" style="background:#fef3c7; color:#d97706;">✍️</div>
									<div>
										<div class="tp-priv-title"><?php _e( '评价奖励特权', 'tradepro' ); ?></div>
										<div class="tp-priv-desc"><?php _e( '评价商品获得额外成长值', 'tradepro' ); ?></div>
									</div>
								</div>
								<label class="tp-switch" onclick="event.stopPropagation();">
									<input type="checkbox" name="priv_comment" id="tp-lvl-pcomment" value="1" checked>
									<span class="tp-switch-slider"></span>
								</label>
							</div>

							<!-- 4. 专享活动 -->
							<div class="tp-priv-card js-priv-card" data-target="#tp-lvl-pevent">
								<div class="tp-priv-card-left">
									<div class="tp-priv-icon" style="background:#faf5ff; color:#9333ea;">🎁</div>
									<div>
										<div class="tp-priv-title"><?php _e( '专享活动特权', 'tradepro' ); ?></div>
										<div class="tp-priv-desc"><?php _e( '参与会员专属促销活动', 'tradepro' ); ?></div>
									</div>
								</div>
								<label class="tp-switch" onclick="event.stopPropagation();">
									<input type="checkbox" name="priv_event" id="tp-lvl-pevent" value="1">
									<span class="tp-switch-slider"></span>
								</label>
							</div>

							<!-- 5. 会员特价 -->
							<div class="tp-priv-card js-priv-card" data-target="#tp-lvl-pprice">
								<div class="tp-priv-card-left">
									<div class="tp-priv-icon" style="background:#fdf2f8; color:#db2777;">🏷️</div>
									<div>
										<div class="tp-priv-title"><?php _e( '会员特价特权', 'tradepro' ); ?></div>
										<div class="tp-priv-desc"><?php _e( '享受商品会员折扣专属价', 'tradepro' ); ?></div>
									</div>
								</div>
								<label class="tp-switch" onclick="event.stopPropagation();">
									<input type="checkbox" name="priv_special_price" id="tp-lvl-pprice" value="1">
									<span class="tp-switch-slider"></span>
								</label>
							</div>

							<!-- 6. 生日礼包 -->
							<div class="tp-priv-card js-priv-card" data-target="#tp-lvl-pbirthday">
								<div class="tp-priv-card-left">
									<div class="tp-priv-icon" style="background:#fff1f2; color:#e11d48;">🎂</div>
									<div>
										<div class="tp-priv-title"><?php _e( '生日礼包特权', 'tradepro' ); ?></div>
										<div class="tp-priv-desc"><?php _e( '生日当月发放专属福利券', 'tradepro' ); ?></div>
									</div>
								</div>
								<label class="tp-switch" onclick="event.stopPropagation();">
									<input type="checkbox" name="priv_birthday" id="tp-lvl-pbirthday" value="1">
									<span class="tp-switch-slider"></span>
								</label>
							</div>
						</div>
					</form>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn-refresh js-close-modal"><?php _e( '取消', 'tradepro' ); ?></button>
					<button type="button" class="tp-btn-add" id="js-btn-submit-level" style="padding:8px 24px; font-size:14px;"><?php _e( '保存等级', 'tradepro' ); ?></button>
				</div>
			</div>
		</div>

		<!-- JS 交互 -->
		<script>
		(function($){
			var ajaxNonce = '<?php echo wp_create_nonce( "tp_customer_level_nonce" ); ?>';

			function closeModal() {
				$('#tp-level-modal').removeClass('active');
			}
			$('.js-close-modal').on('click', closeModal);
			$('#tp-level-modal').on('click', function(e){
				if ($(e.target).hasClass('tp-modal-overlay')) closeModal();
			});

			function syncCardStates() {
				$('.js-priv-card').each(function(){
					var target = $(this).data('target');
					if ($(target).is(':checked')) {
						$(this).addClass('active');
					} else {
						$(this).removeClass('active');
					}
				});
			}

			// 点击卡片直接切换开关
			$('.js-priv-card').on('click', function(){
				var target = $(this).data('target');
				var $cb = $(target);
				$cb.prop('checked', !$cb.is(':checked'));
				syncCardStates();
			});
			$('.js-priv-card input[type="checkbox"]').on('change', function(){
				syncCardStates();
			});

			// 1. 新增等级
			$('#js-btn-add-level').on('click', function(){
				$('#tp-modal-level-title span:last').text('添加会员类型');
				$('#tp-lvl-id').val('');
				$('#tp-lvl-name').val('');
				$('#tp-lvl-growth').val('');
				$('input[name="is_default"][value="0"]').prop('checked', true);
				$('#tp-lvl-freight').val('199');
				$('#tp-lvl-comment').val('10');
				$('#tp-lvl-note').val('');
				$('#tp-lvl-pfreight').prop('checked', true);
				$('#tp-lvl-psign').prop('checked', true);
				$('#tp-lvl-pcomment').prop('checked', true);
				$('#tp-lvl-pevent').prop('checked', false);
				$('#tp-lvl-pprice').prop('checked', false);
				$('#tp-lvl-pbirthday').prop('checked', false);
				syncCardStates();
				$('#tp-level-modal').addClass('active');
			});

			// 2. 编辑等级
			$('.js-btn-edit-level').on('click', function(){
				var $btn = $(this);
				$('#tp-modal-level-title span:last').text('编辑会员等级 - ' + $btn.data('name'));
				$('#tp-lvl-id').val($btn.data('id'));
				$('#tp-lvl-name').val($btn.data('name'));
				$('#tp-lvl-growth').val($btn.data('growth'));
				$('input[name="is_default"][value="' + $btn.data('default') + '"]').prop('checked', true);
				$('#tp-lvl-freight').val($btn.data('freight'));
				$('#tp-lvl-comment').val($btn.data('comment'));
				$('#tp-lvl-note').val($btn.data('note'));
				$('#tp-lvl-pfreight').prop('checked', $btn.data('pfreight') == 1);
				$('#tp-lvl-psign').prop('checked', $btn.data('psign') == 1);
				$('#tp-lvl-pcomment').prop('checked', $btn.data('pcomment') == 1);
				$('#tp-lvl-pevent').prop('checked', $btn.data('pevent') == 1);
				$('#tp-lvl-pprice').prop('checked', $btn.data('pprice') == 1);
				$('#tp-lvl-pbirthday').prop('checked', $btn.data('pbirthday') == 1);
				syncCardStates();
				$('#tp-level-modal').addClass('active');
			});

			// 3. 提交保存
			$('#js-btn-submit-level').on('click', function(){
				var name = $.trim($('#tp-lvl-name').val());
				if (!name) {
					alert('请填写会员等级名称！');
					return;
				}
				var growth = $.trim($('#tp-lvl-growth').val());
				if (growth === '') {
					alert('请填写成长值满足点！');
					return;
				}

				var $btn = $(this);
				$btn.prop('disabled', true).text('保存中...');

				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: $('#tp-level-form').serialize(),
					success: function(res) {
						if (res.success) {
							location.reload();
						} else {
							alert(res.data.msg || '保存失败');
							$btn.prop('disabled', false).text('保存等级');
						}
					},
					error: function() {
						alert('请求失败');
						$btn.prop('disabled', false).text('保存等级');
					}
				});
			});

			// 4. 快捷切换默认等级
			$('.js-toggle-default-level').on('change', function(){
				var level_id = $(this).data('id');
				var is_checked = $(this).is(':checked');
				if (!is_checked) {
					alert('必须保留一个默认会员等级！');
					$(this).prop('checked', true);
					return;
				}
				$('.js-toggle-default-level').not(this).prop('checked', false);
				$.post(ajaxurl, {
					action: 'tp_admin_toggle_default_level',
					nonce: ajaxNonce,
					level_id: level_id
				});
			});

			// 5. 删除等级
			$('.js-btn-del-level').on('click', function(){
				var level_id = $(this).data('id');
				var name     = $(this).data('name');
				if (!confirm('确定要删除等级【' + name + '】吗？')) return;

				$.post(ajaxurl, {
					action: 'tp_admin_delete_customer_level',
					nonce: ajaxNonce,
					level_id: level_id
				}, function(res){
					if (res.success) {
						$('#tp-level-row-' + level_id).fadeOut(300, function(){ $(this).remove(); });
					} else {
						alert(res.data.msg || '删除失败');
					}
				});
			});
		})(jQuery);
		</script>
	</div>
	<?php
}

/**
 * AJAX 接口 1：切换默认等级
 */
function tp_ajax_admin_toggle_default_level() {
	check_ajax_referer( 'tp_customer_level_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$level_id = sanitize_key( $_POST['level_id'] ?? '' );
	$levels   = tp_get_customer_levels_data();

	foreach ( $levels as $k => &$lvl ) {
		$lvl['is_default'] = ( $k === $level_id ) ? 1 : 0;
	}
	update_option( 'tp_customer_levels_data', $levels );
	wp_send_json_success();
}
add_action( 'wp_ajax_tp_admin_toggle_default_level', 'tp_ajax_admin_toggle_default_level' );

/**
 * AJAX 接口 2：保存会员等级
 */
function tp_ajax_admin_save_customer_level() {
	check_ajax_referer( 'tp_customer_level_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$level_id     = sanitize_key( $_POST['level_id'] ?? '' );
	$name         = sanitize_text_field( $_POST['name'] ?? '' );
	$growth_point = intval( $_POST['growth_point'] ?? 0 );
	$is_default   = intval( $_POST['is_default'] ?? 0 );
	$free_freight = floatval( $_POST['free_freight'] ?? 0 );
	$comment_grow = intval( $_POST['comment_growth'] ?? 0 );
	$note         = sanitize_text_field( $_POST['note'] ?? '' );

	$priv_free_freight = ! empty( $_POST['priv_free_freight'] ) ? 1 : 0;
	$priv_sign_in      = ! empty( $_POST['priv_sign_in'] ) ? 1 : 0;
	$priv_comment      = ! empty( $_POST['priv_comment'] ) ? 1 : 0;
	$priv_event        = ! empty( $_POST['priv_event'] ) ? 1 : 0;
	$priv_special_price= ! empty( $_POST['priv_special_price'] ) ? 1 : 0;
	$priv_birthday     = ! empty( $_POST['priv_birthday'] ) ? 1 : 0;

	if ( empty( $name ) ) {
		wp_send_json_error( array( 'msg' => '请填写等级名称' ) );
	}

	$levels = tp_get_customer_levels_data();

	if ( empty( $level_id ) ) {
		$level_id = 'level_' . time() . '_' . wp_rand( 100, 999 );
	}

	if ( $is_default ) {
		foreach ( $levels as &$l ) {
			$l['is_default'] = 0;
		}
	}

	$levels[ $level_id ] = array(
		'id'                => $level_id,
		'name'              => $name,
		'is_default'        => $is_default,
		'growth_point'      => $growth_point,
		'free_freight'      => $free_freight,
		'comment_growth'    => $comment_grow,
		'priv_free_freight' => $priv_free_freight,
		'priv_sign_in'      => $priv_sign_in,
		'priv_comment'      => $priv_comment,
		'priv_event'        => $priv_event,
		'priv_special_price'=> $priv_special_price,
		'priv_birthday'     => $priv_birthday,
		'note'              => $note,
	);

	// 保证至少一个默认等级
	$has_default = false;
	foreach ( $levels as $lvl ) {
		if ( ! empty( $lvl['is_default'] ) ) {
			$has_default = true;
			break;
		}
	}
	if ( ! $has_default ) {
		$first_key = array_key_first( $levels );
		$levels[ $first_key ]['is_default'] = 1;
	}

	update_option( 'tp_customer_levels_data', $levels );
	wp_send_json_success();
}
add_action( 'wp_ajax_tp_admin_save_customer_level', 'tp_ajax_admin_save_customer_level' );

/**
 * AJAX 接口 3：删除会员等级
 */
function tp_ajax_admin_delete_customer_level() {
	check_ajax_referer( 'tp_customer_level_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'msg' => '权限不足' ) );
	}

	$level_id = sanitize_key( $_POST['level_id'] ?? '' );
	$levels   = tp_get_customer_levels_data();

	if ( isset( $levels[ $level_id ] ) ) {
		if ( ! empty( $levels[ $level_id ]['is_default'] ) ) {
			wp_send_json_error( array( 'msg' => '默认等级不能删除！' ) );
		}
		unset( $levels[ $level_id ] );
		update_option( 'tp_customer_levels_data', $levels );
	}

	wp_send_json_success();
}
add_action( 'wp_ajax_tp_admin_delete_customer_level', 'tp_ajax_admin_delete_customer_level' );
