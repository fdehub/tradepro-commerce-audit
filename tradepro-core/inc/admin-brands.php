<?php
/**
 * TradePro 现代电商品牌管理中心
 * 严格按照高保真原型规范构建：筛选查询、数据列表、品牌首字母生成、品牌制造商与显示状态开关、品牌档案录入与前台联动
 * 严格遵从 TradePro 原生品牌蓝规范 (#2563eb / #1d4ed8 / #eff6ff)，严禁修改为绿色
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 获取全部品牌列表数据 (若未初始化则自动生成高奢演示品牌)
 */
function tp_get_brands_list() {
	$brands = get_option( 'tp_brands_list', null );
	if ( null === $brands ) {
		$brands = array(
			array(
				'id'           => 1000001,
				'name'         => "Victoria's Secret",
				'first_letter' => 'V',
				'logo'         => 'http://127.0.0.1:8080/wp-content/themes/tradepro/assets/images/placeholder.svg',
				'banner'       => '',
				'story'        => '全球知名高奢女性贴身衣物与时尚设计品牌，创立于 1977 年。',
				'sort'         => 100,
				'is_show'      => 1,
				'is_maker'     => 1,
				'product_count'=> 100,
				'review_count' => 1000,
			),
			array(
				'id'           => 1000002,
				'name'         => 'TradePro 甄选工坊',
				'first_letter' => 'T',
				'logo'         => '',
				'banner'       => '',
				'story'        => 'TradePro 自营严选高奢家居与生活器物系列。',
				'sort'         => 99,
				'is_show'      => 1,
				'is_maker'     => 1,
				'product_count'=> 28,
				'review_count' => 320,
			),
			array(
				'id'           => 1000003,
				'name'         => 'MACHADO 葡萄牙百年亚麻工坊',
				'first_letter' => 'M',
				'logo'         => '',
				'banner'       => '',
				'story'        => '源自葡萄牙吉马良斯的世代织造工坊，专注欧洲原生天然亚麻家纺。',
				'sort'         => 98,
				'is_show'      => 1,
				'is_maker'     => 1,
				'product_count'=> 15,
				'review_count' => 180,
			),
			array(
				'id'           => 1000004,
				'name'         => 'KILN 侘寂粗陶手工窑坊',
				'first_letter' => 'K',
				'logo'         => '',
				'banner'       => '',
				'story'        => '传承柴烧古法与侘寂原矿美学的粗陶茶器窑坊。',
				'sort'         => 95,
				'is_show'      => 1,
				'is_maker'     => 1,
				'product_count'=> 12,
				'review_count' => 140,
			),
			array(
				'id'           => 1000005,
				'name'         => 'NORDIC 北美黑胡桃木作',
				'first_letter' => 'N',
				'logo'         => '',
				'banner'       => '',
				'story'        => '甄选 FAS 级北美黑胡桃原木，传统榫卯工艺手工打磨。',
				'sort'         => 90,
				'is_show'      => 1,
				'is_maker'     => 0,
				'product_count'=> 9,
				'review_count' => 88,
			),
			array(
				'id'           => 1000006,
				'name'         => 'BAUHAUS 包豪斯艺术光影',
				'first_letter' => 'B',
				'logo'         => '',
				'banner'       => '',
				'story'        => '致敬现代主义设计殿堂，形式追随功能的极简主义灯具。',
				'sort'         => 85,
				'is_show'      => 1,
				'is_maker'     => 0,
				'product_count'=> 18,
				'review_count' => 210,
			),
			array(
				'id'           => 1000007,
				'name'         => 'BOTANICAL 天然草本香氛',
				'first_letter' => 'B',
				'logo'         => '',
				'banner'       => '',
				'story'        => '萃取自然植萃植物精油，打造身心疗愈的高级生活气味。',
				'sort'         => 80,
				'is_show'      => 1,
				'is_maker'     => 0,
				'product_count'=> 22,
				'review_count' => 305,
			),
		);
		update_option( 'tp_brands_list', $brands );
	}
	return $brands;
}

/**
 * 智能首字母提取器 (支持英文首字母与中文拼音首字母)
 */
function tp_get_brand_first_letter( $str ) {
	$str = trim( (string) $str );
	if ( empty( $str ) ) return '';
	$first_char = mb_substr( $str, 0, 1, 'UTF-8' );
	if ( preg_match( '/^[a-zA-Z]$/', $first_char ) ) {
		return strtoupper( $first_char );
	}
	// 中文拼音首字母映射
	$s1 = @iconv( 'UTF-8', 'gb2312//IGNORE', $first_char );
	if ( ! empty( $s1 ) && strlen( $s1 ) >= 2 ) {
		$asc = ord( $s1[0] ) * 256 + ord( $s1[1] ) - 65536;
		if ( $asc >= -20319 && $asc <= -20284 ) return 'A';
		if ( $asc >= -20283 && $asc <= -19776 ) return 'B';
		if ( $asc >= -19775 && $asc <= -19219 ) return 'C';
		if ( $asc >= -19218 && $asc <= -18711 ) return 'D';
		if ( $asc >= -18710 && $asc <= -18527 ) return 'E';
		if ( $asc >= -18526 && $asc <= -18240 ) return 'F';
		if ( $asc >= -18239 && $asc <= -17923 ) return 'G';
		if ( $asc >= -17922 && $asc <= -17418 ) return 'H';
		if ( $asc >= -17417 && $asc <= -16475 ) return 'J';
		if ( $asc >= -16474 && $asc <= -16213 ) return 'K';
		if ( $asc >= -16212 && $asc <= -15641 ) return 'L';
		if ( $asc >= -15640 && $asc <= -15166 ) return 'M';
		if ( $asc >= -15165 && $asc <= -14923 ) return 'N';
		if ( $asc >= -14922 && $asc <= -14915 ) return 'O';
		if ( $asc >= -14914 && $asc <= -14631 ) return 'P';
		if ( $asc >= -14630 && $asc <= -14150 ) return 'Q';
		if ( $asc >= -14149 && $asc <= -14091 ) return 'R';
		if ( $asc >= -14090 && $asc <= -13319 ) return 'S';
		if ( $asc >= -13318 && $asc <= -12839 ) return 'T';
		if ( $asc >= -12838 && $asc <= -12557 ) return 'W';
		if ( $asc >= -12556 && $asc <= -11848 ) return 'X';
		if ( $asc >= -11847 && $asc <= -11056 ) return 'Y';
		if ( $asc >= -11055 && $asc <= -10247 ) return 'Z';
	}
	return strtoupper( $first_char );
}

/**
 * 品牌管理主路由分发渲染
 */
function tp_render_product_brands_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问此页面' );
	}
	if ( function_exists( 'tp_hub_common_styles' ) ) {
		tp_hub_common_styles();
	}
	wp_enqueue_media();

	$action = sanitize_text_field( $_GET['action'] ?? 'list' );
	$id     = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

	// 处理表单保存提交
	if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['tp_brand_nonce'] ) && wp_verify_nonce( $_POST['tp_brand_nonce'], 'tp_save_brand_action' ) ) {
		tp_handle_save_brand_submission();
		return;
	}

	// 处理单个删除
	if ( 'delete' === $action && $id > 0 && isset( $_GET['_wpnonce'] ) && wp_verify_nonce( $_GET['_wpnonce'], 'tp_delete_brand_' . $id ) ) {
		$brands = tp_get_brands_list();
		$new_brands = array();
		foreach ( $brands as $b ) {
			if ( intval( $b['id'] ) !== $id ) {
				$new_brands[] = $b;
			}
		}
		update_option( 'tp_brands_list', $new_brands );
		echo '<script>window.location.href="admin.php?page=tp_product_brands&msg=deleted";</script>';
		exit;
	}

	// 处理批量操作
	if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['tp_bulk_action_submit'] ) && isset( $_POST['tp_bulk_nonce'] ) && wp_verify_nonce( $_POST['tp_bulk_nonce'], 'tp_bulk_brands_action' ) ) {
		$bulk_op = sanitize_text_field( $_POST['tp_bulk_op'] ?? '' );
		$selected_ids = array_map( 'intval', (array)( $_POST['brand_ids'] ?? array() ) );
		if ( ! empty( $selected_ids ) && ! empty( $bulk_op ) ) {
			$brands = tp_get_brands_list();
			if ( 'delete' === $bulk_op ) {
				$brands = array_filter( $brands, function( $b ) use ( $selected_ids ) {
					return ! in_array( intval( $b['id'] ), $selected_ids, true );
				} );
			} elseif ( 'show' === $bulk_op ) {
				foreach ( $brands as &$b ) {
					if ( in_array( intval( $b['id'] ), $selected_ids, true ) ) {
						$b['is_show'] = 1;
					}
				}
			} elseif ( 'hide' === $bulk_op ) {
				foreach ( $brands as &$b ) {
					if ( in_array( intval( $b['id'] ), $selected_ids, true ) ) {
						$b['is_show'] = 0;
					}
				}
			}
			update_option( 'tp_brands_list', array_values( $brands ) );
			echo '<script>window.location.href="admin.php?page=tp_product_brands&msg=bulk_success";</script>';
			exit;
		}
	}

	// 注入品牌专属样式 (TradePro 规范：蓝色为主基调，严禁绿色)
	?>
	<style>
		/* 品牌管理专属样式体系 (TradePro Royal Brand Blue) */
		.tp-brand-wrap { max-width: 100% !important; margin: 15px 0 30px 0 !important; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; }
		.tp-card-header-bar { display: flex; justify-content: space-between; align-items: center; padding-bottom: 14px; margin-bottom: 16px; border-bottom: 1px solid #f1f5f9; }
		.tp-card-header-title { font-size: 14.5px; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 6px; }
		
		/* 现代蓝色平滑开关组件 (Switch Toggle) - 替换原型的绿色 */
		.tp-brand-switch {
			position: relative;
			display: inline-block;
			width: 44px;
			height: 22px;
			vertical-align: middle;
		}
		.tp-brand-switch input {
			opacity: 0;
			width: 0;
			height: 0;
		}
		.tp-brand-slider {
			position: absolute;
			cursor: pointer;
			top: 0; left: 0; right: 0; bottom: 0;
			background-color: #cbd5e1;
			transition: all .25s ease;
			border-radius: 22px;
		}
		.tp-brand-slider:before {
			position: absolute;
			content: "";
			height: 16px;
			width: 16px;
			left: 3px;
			bottom: 3px;
			background-color: white;
			transition: all .25s ease;
			border-radius: 50%;
			box-shadow: 0 1px 3px rgba(0,0,0,0.25);
		}
		.tp-brand-switch input:checked + .tp-brand-slider {
			background-color: #2563eb !important; /* TradePro 规范蓝，拒绝绿色 */
		}
		.tp-brand-switch input:checked + .tp-brand-slider:before {
			transform: translateX(22px);
		}

		/* 品牌首字母徽章 */
		.tp-letter-badge {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 24px;
			height: 24px;
			border-radius: 4px;
			background: #eff6ff;
			color: #2563eb;
			border: 1px solid #bfdbfe;
			font-weight: 700;
			font-size: 12px;
		}
		
		/* 面包屑导航条 (Breadcrumbs) */
		.tp-breadcrumbs-bar {
			display: flex;
			align-items: center;
			gap: 8px;
			font-size: 13px;
			color: #64748b;
			margin-bottom: 16px;
			padding: 0 2px;
		}
		.tp-bc-item {
			color: #64748b;
			text-decoration: none;
			display: inline-flex;
			align-items: center;
			gap: 5px;
			transition: color 0.15s ease;
		}
		.tp-bc-item:hover {
			color: #2563eb;
		}
		.tp-bc-sep {
			color: #cbd5e1;
			font-size: 12px;
			user-select: none;
		}
		.tp-bc-current {
			color: #0f172a;
			font-weight: 600;
		}

		/* 品牌表单大气布局 (全宽无拘束响应式卡片，拒绝局促狭窄) */
		.tp-brand-form-card {
			width: 100% !important;
			box-sizing: border-box !important;
			padding: 28px 36px !important;
			border-radius: 8px;
		}
		.tp-form-group {
			display: flex;
			align-items: flex-start;
			margin-bottom: 24px;
		}
		.tp-form-label-col {
			width: 170px;
			padding-top: 10px;
			text-align: right;
			padding-right: 24px;
			font-size: 14px;
			font-weight: 600;
			color: #1e293b;
			box-sizing: border-box;
			flex-shrink: 0;
		}
		.tp-form-label-col .req {
			color: #ef4444;
			margin-right: 4px;
		}
		.tp-form-input-col {
			flex: 1;
			max-width: 900px;
		}
		.tp-input {
			height: 42px;
			border: 1px solid #cbd5e1;
			border-radius: 6px;
			padding: 0 14px;
			font-size: 13.5px;
			color: #0f172a;
			box-sizing: border-box;
			transition: all .2s ease;
		}
		.tp-input:focus {
			border-color: #2563eb;
			box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
			outline: none;
		}
		.tp-img-preview-box {
			width: 110px;
			height: 110px;
			border: 1px solid #cbd5e1;
			border-radius: 8px;
			background: #f8fafc;
			display: flex;
			align-items: center;
			justify-content: center;
			overflow: hidden;
			margin-top: 10px;
			position: relative;
			box-shadow: 0 1px 3px rgba(0,0,0,0.03);
		}
		.tp-img-preview-box img {
			width: 100%;
			height: 100%;
			object-fit: contain;
		}
		.tp-banner-preview-box {
			width: 480px;
			height: 160px;
			border: 1px solid #cbd5e1;
			border-radius: 8px;
			background: #f8fafc;
			display: flex;
			align-items: center;
			justify-content: center;
			overflow: hidden;
			margin-top: 10px;
			position: relative;
			box-shadow: 0 1px 3px rgba(0,0,0,0.03);
		}
		.tp-banner-preview-box img {
			width: 100%;
			height: 100%;
			object-fit: cover;
		}
		.tp-radio-group label {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			margin-right: 24px;
			font-size: 14px;
			cursor: pointer;
			color: #334155;
		}
		.tp-radio-group input[type=radio] {
			accent-color: #2563eb;
			width: 16px;
			height: 16px;
		}
		.tp-form-actions-bar {
			padding-top: 24px;
			border-top: 1px solid #f1f5f9;
			display: flex;
			align-items: center;
			gap: 16px;
			margin-left: 170px;
		}
	</style>
	<?php

	if ( 'add' === $action || 'edit' === $action ) {
		tp_render_brand_form_view( $id );
	} else {
		tp_render_brand_list_view();
	}
}

/**
 * 视图 1：品牌列表页 (对标 media_1792036800247.png)
 */
function tp_render_brand_list_view() {
	$brands = tp_get_brands_list();
	$search_kw = sanitize_text_field( $_GET['s'] ?? '' );
	$sort_by   = sanitize_text_field( $_GET['orderby'] ?? 'sort' );
	$limit     = max( 5, intval( $_GET['limit'] ?? 20 ) );

	// 搜索过滤
	if ( ! empty( $search_kw ) ) {
		$brands = array_filter( $brands, function( $b ) use ( $search_kw ) {
			return false !== stripos( $b['name'], $search_kw ) || false !== stripos( $b['story'] ?? '', $search_kw ) || false !== stripos( $b['first_letter'] ?? '', $search_kw );
		} );
	}

	// 排序
	usort( $brands, function( $a, $b ) use ( $sort_by ) {
		if ( 'letter' === $sort_by ) {
			return strcmp( $a['first_letter'] ?? '', $b['first_letter'] ?? '' );
		} elseif ( 'product_count' === $sort_by ) {
			return ( $b['product_count'] ?? 0 ) - ( $a['product_count'] ?? 0 );
		}
		return ( $b['sort'] ?? 100 ) - ( $a['sort'] ?? 100 );
	} );

	$total_items = count( $brands );
	$brands_slice = array_slice( $brands, 0, $limit );
	?>
	<div class="wrap tp-hub-wrap tp-brand-wrap">
		<!-- 顶部面包屑导航 -->
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products_library' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-products" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '商品中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php _e( '品牌管理', 'tradepro' ); ?></span>
		</div>

		<!-- 顶部标题与快捷操作 -->
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-tag" style="color:#2563eb;"></span> <?php _e( '品牌管理 (Brand Management)', 'tradepro' ); ?></h1>
				<p><?php _e( '管理商城商品品牌档案、首字母检索索引、制造商资质打标与全站分类联动', 'tradepro' ); ?></p>
			</div>
			<div style="display:flex; gap:10px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_brands&action=add' ) ); ?>" class="tp-btn-primary">
					+ <?php _e( '添加品牌', 'tradepro' ); ?>
				</a>
			</div>
		</div>

		<?php if ( isset( $_GET['msg'] ) ) : ?>
			<div style="background:#eff6ff; border:1px solid #bfdbfe; color:#1e40af; padding:10px 16px; border-radius:6px; margin-bottom:16px; font-size:13px; font-weight:600;">
				<?php
				if ( 'saved' === $_GET['msg'] ) echo '✅ 品牌信息已成功保存生效！';
				elseif ( 'deleted' === $_GET['msg'] ) echo '🗑️ 选中的品牌档案已彻底删除！';
				elseif ( 'bulk_success' === $_GET['msg'] ) echo '⚡ 批量操作执行完毕！';
				?>
			</div>
		<?php endif; ?>

		<?php if ( isset( $_GET['err'] ) ) : ?>
			<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 18px; border-radius:6px; margin-bottom:16px; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:8px;">
				<span class="dashicons dashicons-warning" style="color:#ef4444; font-size:18px; line-height:18px;"></span>
				<?php
				if ( 'duplicate_brand_name' === $_GET['err'] ) echo '⚠️ 操作已拦截：已存在同名的品牌名称，请勿重复添加！';
				?>
			</div>
		<?php endif; ?>

		<!-- 1. 筛选查询卡片 (对标原型顶部) -->
		<div class="tp-card" id="tp-brand-filter-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					<span class="dashicons dashicons-search" style="font-size:16px; line-height:22px;"></span> 筛选查询
				</div>
				<div style="display:flex; align-items:center; gap:10px;">
					<button type="button" class="tp-btn-white" onclick="jQuery('#tp-brand-filter-form').slideToggle(150);" style="height:30px; font-size:12px;">
						^ 收起/展开筛选
					</button>
					<button type="button" class="tp-btn-primary" onclick="jQuery('#tp-brand-filter-form').submit();" style="height:30px; font-size:12px;">
						查询结果
					</button>
				</div>
			</div>
			<form method="get" action="admin.php" id="tp-brand-filter-form">
				<input type="hidden" name="page" value="tp_product_brands">
				<div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
					<label style="font-size:13px; font-weight:600; color:#475569;">输入搜索：</label>
					<input type="text" name="s" class="tp-input" value="<?php echo esc_attr( $search_kw ); ?>" placeholder="品牌名称 / 关键词 / 首字母" style="width:280px;">
					<button type="submit" class="tp-btn-primary" style="height:34px;">查询</button>
					<?php if ( ! empty( $search_kw ) ) : ?>
						<a href="admin.php?page=tp_product_brands" class="tp-btn-white" style="height:34px;">重置</a>
					<?php endif; ?>
				</div>
			</form>
		</div>

		<!-- 2. 数据列表卡片 (对标原型列表) -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					<span class="dashicons dashicons-list-view" style="font-size:16px; line-height:22px;"></span> 数据列表
				</div>
				<div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_brands&action=add' ) ); ?>" class="tp-btn-white" style="height:30px; font-size:12px;">
						添加
					</a>
					<button type="button" class="tp-btn-white" id="js-tp-btn-gen-letters" onclick="tpBatchGenerateLetters();" style="height:30px; font-size:12px;">
						生成品牌首字母
					</button>
					<select onchange="window.location.href='admin.php?page=tp_product_brands&limit=' + this.value;" style="height:30px; font-size:12px; padding:0 8px;">
						<option value="10" <?php selected( $limit, 10 ); ?>>显示 10 条</option>
						<option value="20" <?php selected( $limit, 20 ); ?>>显示 20 条</option>
						<option value="50" <?php selected( $limit, 50 ); ?>>显示 50 条</option>
						<option value="100" <?php selected( $limit, 100 ); ?>>显示 100 条</option>
					</select>
					<select onchange="window.location.href='admin.php?page=tp_product_brands&orderby=' + this.value;" style="height:30px; font-size:12px; padding:0 8px;">
						<option value="sort" <?php selected( $sort_by, 'sort' ); ?>>排序：权重从高到低</option>
						<option value="letter" <?php selected( $sort_by, 'letter' ); ?>>排序：首字母 A-Z</option>
						<option value="product_count" <?php selected( $sort_by, 'product_count' ); ?>>排序：商品数量</option>
					</select>
				</div>
			</div>

			<form method="post" action="admin.php?page=tp_product_brands" id="tp-bulk-brands-form">
				<?php wp_nonce_field( 'tp_bulk_brands_action', 'tp_bulk_nonce' ); ?>
				<table class="tp-table">
					<thead>
						<tr>
							<th style="width:40px; text-align:center;">
								<input type="checkbox" id="tp-check-all-brands" onchange="jQuery('.tp-brand-cb').prop('checked', this.checked);">
							</th>
							<th style="width:100px;">编号</th>
							<th>品牌名称</th>
							<th style="width:110px; text-align:center;">品牌首字母</th>
							<th style="width:90px; text-align:center;">排序</th>
							<th style="width:130px; text-align:center;">品牌制造商</th>
							<th style="width:120px; text-align:center;">是否显示</th>
							<th style="width:160px;">相关</th>
							<th style="width:140px; text-align:right;">操作</th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $brands_slice ) ) : ?>
							<tr>
								<td colspan="9" style="text-align:center; padding:30px; color:#94a3b8;">
									暂无符合条件的品牌记录
								</td>
							</tr>
						<?php else : ?>
							<?php foreach ( $brands_slice as $b ) : 
								$bid = intval( $b['id'] );
								$is_maker = ! empty( $b['is_maker'] );
								$is_show  = ! empty( $b['is_show'] );
							?>
							<tr id="tp-brand-row-<?php echo $bid; ?>">
								<td style="text-align:center;">
									<input type="checkbox" name="brand_ids[]" value="<?php echo $bid; ?>" class="tp-brand-cb">
								</td>
								<td style="font-family:monospace; color:#64748b; font-weight:600;"><?php echo $bid; ?></td>
								<td>
									<div style="display:flex; align-items:center; gap:10px;">
										<?php if ( ! empty( $b['logo'] ) ) : ?>
											<img src="<?php echo esc_url( $b['logo'] ); ?>" style="width:28px; height:28px; object-fit:contain; border-radius:4px; border:1px solid #e2e8f0; background:#fff;">
										<?php else : ?>
											<div style="width:28px; height:28px; border-radius:4px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; color:#94a3b8; font-size:10px; font-weight:700;">LOGO</div>
										<?php endif; ?>
										<strong><?php echo esc_html( $b['name'] ); ?></strong>
									</div>
								</td>
								<td style="text-align:center;">
									<span class="tp-letter-badge" id="tp-letter-val-<?php echo $bid; ?>"><?php echo esc_html( $b['first_letter'] ?: '-' ); ?></span>
								</td>
								<td style="text-align:center; font-weight:600; color:#334155;"><?php echo intval( $b['sort'] ?? 100 ); ?></td>
								<td style="text-align:center;">
									<label class="tp-brand-switch">
										<input type="checkbox" <?php checked( $is_maker, true ); ?> onchange="tpToggleBrandField(<?php echo $bid; ?>, 'is_maker', this.checked ? 1 : 0);">
										<span class="tp-brand-slider"></span>
									</label>
								</td>
								<td style="text-align:center;">
									<label class="tp-brand-switch">
										<input type="checkbox" <?php checked( $is_show, true ); ?> onchange="tpToggleBrandField(<?php echo $bid; ?>, 'is_show', this.checked ? 1 : 0);">
										<span class="tp-brand-slider"></span>
									</label>
								</td>
								<td>
									<span style="font-size:12px; color:#64748b;">
										商品: <a href="admin.php?page=tp_products_library&brand=<?php echo urlencode( $b['name'] ); ?>" style="color:#2563eb; font-weight:700; text-decoration:none;"><?php echo intval( $b['product_count'] ?? 0 ); ?></a>
										&nbsp; 评价: <strong style="color:#2563eb;"><?php echo intval( $b['review_count'] ?? 0 ); ?></strong>
									</span>
								</td>
								<td style="text-align:right;">
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_brands&action=edit&id=' . $bid ) ); ?>" style="color:#2563eb; font-weight:600; text-decoration:none; margin-right:12px;">编辑</a>
									<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=tp_product_brands&action=delete&id=' . $bid ), 'tp_delete_brand_' . $bid ) ); ?>" onclick="return confirm('确定要删除品牌「<?php echo esc_js( $b['name'] ); ?>」吗？');" style="color:#ef4444; text-decoration:none;">删除</a>
								</td>
							</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>

				<!-- 底部批量操作与统计条 -->
				<div style="display:flex; justify-content:space-between; align-items:center; padding:16px 0 0; margin-top:14px; border-top:1px solid #f1f5f9; flex-wrap:wrap; gap:10px;">
					<div style="display:flex; align-items:center; gap:8px;">
						<select name="tp_bulk_op" style="height:32px; font-size:12.5px;">
							<option value="">批量操作</option>
							<option value="show">批量显示</option>
							<option value="hide">批量隐藏</option>
							<option value="delete">批量删除</option>
						</select>
						<button type="submit" name="tp_bulk_action_submit" class="tp-btn-white" onclick="return confirm('确定要执行该批量操作吗？');" style="height:32px; font-size:12.5px;">确定</button>
					</div>
					<div style="font-size:13px; color:#64748b;">
						共 <strong style="color:#2563eb;"><?php echo $total_items; ?></strong> 条记录 · 当前展示前 <?php echo count( $brands_slice ); ?> 项
					</div>
				</div>
			</form>
		</div>
	</div>

	<script>
		// 切换品牌制造商与显示状态
		function tpToggleBrandField(brandId, field, val) {
			jQuery.post(ajaxurl, {
				action: 'tp_toggle_brand_field',
				brand_id: brandId,
				field: field,
				val: val,
				_ajax_nonce: '<?php echo wp_create_nonce( "tp_brand_toggle_nonce" ); ?>'
			}, function(res) {
				if (res && res.success) {
					if (typeof tpToast === 'function') {
						tpToast('✅ 品牌已成功更新状态！', 1800);
					}
				} else {
					alert('操作失败，请重试！');
				}
			});
		}

		// 批量生成所有品牌首字母
		function tpBatchGenerateLetters() {
			var $btn = jQuery('#js-tp-btn-gen-letters');
			$btn.prop('disabled', true).text('正在智能提取中...');
			jQuery.post(ajaxurl, {
				action: 'tp_batch_generate_brand_letters',
				_ajax_nonce: '<?php echo wp_create_nonce( "tp_brand_gen_nonce" ); ?>'
			}, function(res) {
				$btn.prop('disabled', false).text('生成品牌首字母');
				if (res && res.success) {
					alert('🎉 成功！已为 ' + res.data.count + ' 个品牌自动校准并生成了首字母！');
					window.location.reload();
				} else {
					alert('生成失败，请重试');
				}
			});
		}
	</script>
	<?php
}

/**
 * 视图 2：添加 / 编辑品牌表单页 (对标 media_1792036818275.png)
 */
function tp_render_brand_form_view( $id = 0 ) {
	$is_edit = ( $id > 0 );
	$brand = null;
	if ( $is_edit ) {
		$brands = tp_get_brands_list();
		foreach ( $brands as $b ) {
			if ( intval( $b['id'] ) === $id ) {
				$brand = $b;
				break;
			}
		}
	}

	$name         = $brand['name'] ?? '';
	$first_letter = $brand['first_letter'] ?? '';
	$logo         = $brand['logo'] ?? '';
	$banner       = $brand['banner'] ?? '';
	$story        = $brand['story'] ?? '';
	$sort         = intval( $brand['sort'] ?? 100 );
	$is_show      = isset( $brand['is_show'] ) ? intval( $brand['is_show'] ) : 1;
	$is_maker     = isset( $brand['is_maker'] ) ? intval( $brand['is_maker'] ) : 1;
	?>
	<div class="wrap tp-hub-wrap tp-brand-wrap">
		<!-- 顶部面包屑导航 -->
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products_library' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-products" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '商品中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_brands' ) ); ?>" class="tp-bc-item">
				<?php _e( '品牌管理', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php echo $is_edit ? '编辑品牌' . ( ! empty( $name ) ? '：' . esc_html( $name ) : '' ) : '添加新品牌'; ?></span>
		</div>

		<?php if ( isset( $_GET['err'] ) ) : ?>
			<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 18px; border-radius:6px; margin-bottom:16px; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:8px;">
				<span class="dashicons dashicons-warning" style="color:#ef4444; font-size:18px; line-height:18px;"></span>
				<?php
				if ( 'duplicate_brand_name' === $_GET['err'] ) echo '⚠️ 保存失败：已存在同名的品牌名称，请修改后重试！';
				?>
			</div>
		<?php endif; ?>

		<div class="tp-card tp-brand-form-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					<?php echo $is_edit ? '🏷️ 编辑品牌档案：' . esc_html( $name ) : '🏷️ 添加新品牌档案'; ?>
				</div>
			</div>

			<form method="post" action="admin.php?page=tp_product_brands">
				<?php wp_nonce_field( 'tp_save_brand_action', 'tp_brand_nonce' ); ?>
				<input type="hidden" name="id" value="<?php echo $id; ?>">

				<!-- 1. 品牌名称 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col"><span class="req">*</span>品牌名称：</div>
					<div class="tp-form-input-col">
						<input type="text" name="name" id="brand-name-input" class="tp-input" value="<?php echo esc_attr( $name ); ?>" required placeholder="请输入品牌全称" style="width:100%;" onblur="tpAutoFillFirstLetter();">
					</div>
				</div>

				<!-- 2. 品牌首字母 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">品牌首字母：</div>
					<div class="tp-form-input-col">
						<input type="text" name="first_letter" id="brand-letter-input" class="tp-input" value="<?php echo esc_attr( $first_letter ); ?>" placeholder="如: V / M，留空将根据品牌名称自动提取" style="width:100%;">
					</div>
				</div>

				<!-- 3. 品牌LOGO -->
				<div class="tp-form-group">
					<div class="tp-form-label-col"><span class="req">*</span>品牌LOGO：</div>
					<div class="tp-form-input-col">
						<div style="display:flex; align-items:center; gap:10px;">
							<button type="button" class="tp-btn-white" onclick="tpSelectBrandImage('brand-logo-input', 'brand-logo-preview');">
								<span class="dashicons dashicons-cloud-upload" style="font-size:16px; line-height:20px;"></span> 选择上传文件
							</button>
							<button type="button" class="tp-btn-white" style="color:#ef4444; border-color:#fecaca;" onclick="tpClearBrandImage('brand-logo-input', 'brand-logo-preview');">
								清空
							</button>
						</div>
						<input type="hidden" name="logo" id="brand-logo-input" value="<?php echo esc_attr( $logo ); ?>">
						<div class="tp-img-preview-box" id="brand-logo-preview" style="<?php echo empty( $logo ) ? 'display:none;' : 'display:flex;'; ?>">
							<?php if ( ! empty( $logo ) ) : ?>
								<img src="<?php echo esc_url( $logo ); ?>">
							<?php endif; ?>
						</div>
						<div style="font-size:12px; color:#94a3b8; margin-top:6px;">只能上传jpg/png/webp格式文件，文件建议不超过500kb，建议尺寸 200×200px 正方形</div>
					</div>
				</div>

				<!-- 4. 品牌专区大图 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">品牌专区大图：</div>
					<div class="tp-form-input-col">
						<div style="display:flex; align-items:center; gap:10px;">
							<button type="button" class="tp-btn-white" onclick="tpSelectBrandImage('brand-banner-input', 'brand-banner-preview', true);">
								<span class="dashicons dashicons-cloud-upload" style="font-size:16px; line-height:20px;"></span> 选择上传文件
							</button>
							<button type="button" class="tp-btn-white" style="color:#ef4444; border-color:#fecaca;" onclick="tpClearBrandImage('brand-banner-input', 'brand-banner-preview');">
								清空
							</button>
						</div>
						<input type="hidden" name="banner" id="brand-banner-input" value="<?php echo esc_attr( $banner ); ?>">
						<div class="tp-banner-preview-box" id="brand-banner-preview" style="<?php echo empty( $banner ) ? 'display:none;' : 'display:flex;'; ?>">
							<?php if ( ! empty( $banner ) ) : ?>
								<img src="<?php echo esc_url( $banner ); ?>">
							<?php endif; ?>
						</div>
						<div style="font-size:12px; color:#94a3b8; margin-top:6px;">只能上传jpg/png/webp格式文件，建议上传 1200×400px 横版高清专区海报大图</div>
					</div>
				</div>

				<!-- 5. 品牌故事 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">品牌故事：</div>
					<div class="tp-form-input-col">
						<textarea name="story" class="tp-input" placeholder="请输入内容" style="width:100%; height:130px; font-size:13px; line-height:1.6;"><?php echo esc_textarea( $story ); ?></textarea>
					</div>
				</div>

				<!-- 6. 排序 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">排序：</div>
					<div class="tp-form-input-col">
						<input type="number" name="sort" class="tp-input" value="<?php echo esc_attr( $sort ); ?>" style="width:140px;">
					</div>
				</div>

				<!-- 7. 是否显示 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">是否显示：</div>
					<div class="tp-form-input-col">
						<div class="tp-radio-group">
							<label><input type="radio" name="is_show" value="1" <?php checked( $is_show, 1 ); ?>> 是</label>
							<label><input type="radio" name="is_show" value="0" <?php checked( $is_show, 0 ); ?>> 否</label>
						</div>
						<div style="font-size:12px; color:#94a3b8; margin-top:4px;">当品牌下还没有商品的时候，分类页的品牌区将不会显示该品牌。</div>
					</div>
				</div>

				<!-- 8. 品牌制造商 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">品牌制造商：</div>
					<div class="tp-form-input-col">
						<div class="tp-radio-group">
							<label><input type="radio" name="is_maker" value="1" <?php checked( $is_maker, 1 ); ?>> 是</label>
							<label><input type="radio" name="is_maker" value="0" <?php checked( $is_maker, 0 ); ?>> 否</label>
						</div>
					</div>
				</div>

				<!-- 提交动作区 (严格 TradePro 品牌蓝，严禁使用原型中的浅绿色) -->
				<div class="tp-form-actions-bar">
					<button type="submit" class="tp-btn-primary" style="height:42px; padding:0 36px; font-size:14px; font-weight:600; border-radius:6px;">
						提交保存
					</button>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_brands' ) ); ?>" class="tp-btn-white" style="height:42px; padding:0 24px; font-size:14px; border-radius:6px; display:inline-flex; align-items:center;">
						取消返回
					</a>
				</div>
			</form>
		</div>
	</div>

	<script>
		// 自动提取首字母
		function tpAutoFillFirstLetter() {
			var $letterInput = jQuery('#brand-letter-input');
			if (!$letterInput.val().trim()) {
				var name = jQuery('#brand-name-input').val().trim();
				if (name) {
					var first = name.charAt(0).toUpperCase();
					$letterInput.val(first);
				}
			}
		}

		// WordPress 媒体库单选上传图片
		function tpSelectBrandImage(inputId, previewBoxId, isBanner) {
			var frame = wp.media({
				title: isBanner ? '选择或上传品牌专区横幅大图' : '选择或上传品牌 LOGO',
				button: { text: '使用此图片' },
				multiple: false
			});
			frame.on('select', function() {
				var attachment = frame.state().get('selection').first().toJSON();
				if (attachment && attachment.url) {
					jQuery('#' + inputId).val(attachment.url);
					var $box = jQuery('#' + previewBoxId);
					$box.html('<img src="' + attachment.url + '">').css('display', 'flex');
				}
			});
			frame.open();
		}

		// 清空图片
		function tpClearBrandImage(inputId, previewBoxId) {
			jQuery('#' + inputId).val('');
			jQuery('#' + previewBoxId).empty().hide();
		}
	</script>
	<?php
}

/**
 * 处理保存品牌表单提交
 */
function tp_handle_save_brand_submission() {
	$id           = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;
	$name         = sanitize_text_field( $_POST['name'] ?? '' );
	$first_letter = sanitize_text_field( $_POST['first_letter'] ?? '' );
	$logo         = esc_url_raw( $_POST['logo'] ?? '' );
	$banner       = esc_url_raw( $_POST['banner'] ?? '' );
	$story        = sanitize_textarea_field( $_POST['story'] ?? '' );
	$sort         = intval( $_POST['sort'] ?? 100 );
	$is_show      = intval( $_POST['is_show'] ?? 1 );
	$is_maker     = intval( $_POST['is_maker'] ?? 1 );

	if ( empty( $name ) ) {
		wp_die( '品牌名称不能为空！' );
	}

	if ( empty( $first_letter ) ) {
		$first_letter = tp_get_brand_first_letter( $name );
	}

	$brands = tp_get_brands_list();

	// 检查重复品牌名称 (不区分大小写)
	foreach ( $brands as $b ) {
		if ( intval( $b['id'] ) !== $id && mb_strtolower( trim( $b['name'] ) ) === mb_strtolower( trim( $name ) ) ) {
			$back_url = $id > 0
				? admin_url( 'admin.php?page=tp_product_brands&action=edit&id=' . $id . '&err=duplicate_brand_name' )
				: admin_url( 'admin.php?page=tp_product_brands&action=add&err=duplicate_brand_name' );
			echo '<script>window.location.href="' . esc_url_raw( $back_url ) . '";</script>';
			exit;
		}
	}

	$found = false;

	if ( $id > 0 ) {
		foreach ( $brands as &$b ) {
			if ( intval( $b['id'] ) === $id ) {
				$b['name']         = $name;
				$b['first_letter'] = strtoupper( $first_letter );
				$b['logo']         = $logo;
				$b['banner']       = $banner;
				$b['story']        = $story;
				$b['sort']         = $sort;
				$b['is_show']      = $is_show;
				$b['is_maker']     = $is_maker;
				$found = true;
				break;
			}
		}
	}

	if ( ! $found ) {
		// 生成新自增 ID (1000001 起步)
		$max_id = 1000000;
		foreach ( $brands as $b ) {
			if ( intval( $b['id'] ) > $max_id ) {
				$max_id = intval( $b['id'] );
			}
		}
		$new_id = $max_id + 1;

		$brands[] = array(
			'id'           => $new_id,
			'name'         => $name,
			'first_letter' => strtoupper( $first_letter ),
			'logo'         => $logo,
			'banner'       => $banner,
			'story'        => $story,
			'sort'         => $sort,
			'is_show'      => $is_show,
			'is_maker'     => $is_maker,
			'product_count'=> 0,
			'review_count' => 0,
		);
	}

	update_option( 'tp_brands_list', $brands );
	echo '<script>window.location.href="admin.php?page=tp_product_brands&msg=saved";</script>';
	exit;
}

/**
 * 注册 AJAX 接口：开关切换
 */
add_action( 'wp_ajax_tp_toggle_brand_field', 'tp_ajax_toggle_brand_field_handler' );
function tp_ajax_toggle_brand_field_handler() {
	check_ajax_referer( 'tp_brand_toggle_nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => '无权操作' ) );
	}
	$id    = isset( $_POST['brand_id'] ) ? intval( $_POST['brand_id'] ) : 0;
	$field = sanitize_text_field( $_POST['field'] ?? '' );
	$val   = intval( $_POST['val'] ?? 0 );

	if ( ! $id || ! in_array( $field, array( 'is_show', 'is_maker' ), true ) ) {
		wp_send_json_error( array( 'message' => '参数非法' ) );
	}

	$brands = tp_get_brands_list();
	foreach ( $brands as &$b ) {
		if ( intval( $b['id'] ) === $id ) {
			$b[ $field ] = $val;
			break;
		}
	}
	update_option( 'tp_brands_list', $brands );
	wp_send_json_success();
}

/**
 * 注册 AJAX 接口：一键批量提取并更新所有品牌首字母
 */
add_action( 'wp_ajax_tp_batch_generate_brand_letters', 'tp_ajax_batch_generate_brand_letters_handler' );
function tp_ajax_batch_generate_brand_letters_handler() {
	check_ajax_referer( 'tp_brand_gen_nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => '无权操作' ) );
	}

	$brands = tp_get_brands_list();
	$count = 0;
	foreach ( $brands as &$b ) {
		$letter = tp_get_brand_first_letter( $b['name'] );
		if ( ! empty( $letter ) ) {
			$b['first_letter'] = $letter;
			$count++;
		}
	}
	update_option( 'tp_brands_list', $brands );
	wp_send_json_success( array( 'count' => $count ) );
}
