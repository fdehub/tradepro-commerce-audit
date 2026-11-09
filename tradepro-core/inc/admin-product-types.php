<?php
/**
 * TradePro 现代电商商品类型、规格属性库与结构化参数库管理系统
 * 严格按照高保真原型规范 (media_1792039408032 ~ media_1792039464787) 深度构建：
 * 包含：商品类型列表、属性列表、参数列表、添加/编辑属性、添加/编辑参数
 * 严格遵从 TradePro 原生品牌蓝规范 (#2563eb / #1d4ed8 / #eff6ff)，严禁使用绿色
 * 全屏 100% 满宽响应式卡片排版，杜绝局促收缩，全链路集成面包屑导航
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. 获取商品类型字典列表
 */
function tp_get_product_types() {
	$types = get_option( 'tp_product_types_list', null );
	if ( null === $types ) {
		$types = array(
			array(
				'id'          => 1000001,
				'name'        => '服装',
				'attr_count'  => 2,
				'param_count' => 2,
				'sort'        => 100,
			),
			array(
				'id'          => 1000002,
				'name'        => '数码家电',
				'attr_count'  => 2,
				'param_count' => 2,
				'sort'        => 95,
			),
			array(
				'id'          => 1000003,
				'name'        => '居家生活',
				'attr_count'  => 1,
				'param_count' => 1,
				'sort'        => 90,
			),
			array(
				'id'          => 1000004,
				'name'        => '美妆个护',
				'attr_count'  => 1,
				'param_count' => 2,
				'sort'        => 85,
			),
			array(
				'id'          => 1000005,
				'name'        => '箱包鞋履',
				'attr_count'  => 2,
				'param_count' => 1,
				'sort'        => 80,
			),
		);
		update_option( 'tp_product_types_list', $types );
	}
	return (array) $types;
}

/**
 * 2. 获取属性库列表
 */
function tp_get_product_type_attrs( $type_id = 0 ) {
	$attrs = get_option( 'tp_product_type_attrs_list', null );
	if ( null === $attrs ) {
		$attrs = array(
			array(
				'id'           => 1000001,
				'name'         => '尺寸',
				'type_id'      => 1000001,
				'type_name'    => '服装',
				'filter_style' => '普通',
				'search_type'  => '不需要检索',
				'is_related'   => 0,
				'select_type'  => '单选属性',
				'input_type'   => '从下面的列表中选择（一行代表一个可选值）',
				'values'       => array( 'M', 'X', 'XL', '2XL', '3XL', '4XL' ),
				'can_add'      => 0,
				'sort'         => 1,
			),
			array(
				'id'           => 1000002,
				'name'         => '颜色',
				'type_id'      => 1000001,
				'type_name'    => '服装',
				'filter_style' => '颜色',
				'search_type'  => '不需要检索',
				'is_related'   => 0,
				'select_type'  => '单选属性',
				'input_type'   => '从下面的列表中选择（一行代表一个可选值）',
				'values'       => array( '黑色', '红色', '白色', '粉色' ),
				'can_add'      => 0,
				'sort'         => 2,
			),
			array(
				'id'           => 1000003,
				'name'         => '机身存储',
				'type_id'      => 1000002,
				'type_name'    => '数码家电',
				'filter_style' => '普通',
				'search_type'  => '不需要检索',
				'is_related'   => 0,
				'select_type'  => '单选属性',
				'input_type'   => '从下面的列表中选择（一行代表一个可选值）',
				'values'       => array( '128GB', '256GB', '512GB', '1TB' ),
				'can_add'      => 0,
				'sort'         => 1,
			),
			array(
				'id'           => 1000004,
				'name'         => '网络版本',
				'type_id'      => 1000002,
				'type_name'    => '数码家电',
				'filter_style' => '普通',
				'search_type'  => '不需要检索',
				'is_related'   => 0,
				'select_type'  => '单选属性',
				'input_type'   => '从下面的列表中选择（一行代表一个可选值）',
				'values'       => array( '全网通5G', 'WiFi双频版' ),
				'can_add'      => 0,
				'sort'         => 2,
			),
			array(
				'id'           => 1000005,
				'name'         => '器物规格',
				'type_id'      => 1000003,
				'type_name'    => '居家生活',
				'filter_style' => '普通',
				'search_type'  => '不需要检索',
				'is_related'   => 0,
				'select_type'  => '单选属性',
				'input_type'   => '从下面的列表中选择（一行代表一个可选值）',
				'values'       => array( '单壶入', '一壶两杯礼盒装', '一壶四杯整套礼盒' ),
				'can_add'      => 0,
				'sort'         => 1,
			),
			array(
				'id'           => 1000006,
				'name'         => '色号/香型',
				'type_id'      => 1000004,
				'type_name'    => '美妆个护',
				'filter_style' => '颜色',
				'search_type'  => '不需要检索',
				'is_related'   => 0,
				'select_type'  => '单选属性',
				'input_type'   => '从下面的列表中选择（一行代表一个可选值）',
				'values'       => array( '#01 丝绒复古红', '#02 蜜桃乌龙', '#03 暖阳赤茶' ),
				'can_add'      => 0,
				'sort'         => 1,
			),
			array(
				'id'           => 1000007,
				'name'         => '鞋码',
				'type_id'      => 1000005,
				'type_name'    => '箱包鞋履',
				'filter_style' => '普通',
				'search_type'  => '不需要检索',
				'is_related'   => 0,
				'select_type'  => '单选属性',
				'input_type'   => '从下面的列表中选择（一行代表一个可选值）',
				'values'       => array( '36', '37', '38', '39', '40', '41', '42', '43' ),
				'can_add'      => 0,
				'sort'         => 1,
			),
			array(
				'id'           => 1000008,
				'name'         => '皮质颜色',
				'type_id'      => 1000005,
				'type_name'    => '箱包鞋履',
				'filter_style' => '颜色',
				'search_type'  => '不需要检索',
				'is_related'   => 0,
				'select_type'  => '单选属性',
				'input_type'   => '从下面的列表中选择（一行代表一个可选值）',
				'values'       => array( '复古焦糖棕', '极简墨黑', '复古奶杏' ),
				'can_add'      => 0,
				'sort'         => 2,
			),
		);
		update_option( 'tp_product_type_attrs_list', $attrs );
	}

	if ( $type_id > 0 ) {
		return array_values( array_filter( $attrs, function( $item ) use ( $type_id ) {
			return intval( $item['type_id'] ) === intval( $type_id );
		} ) );
	}
	return (array) $attrs;
}

/**
 * 3. 获取参数库列表
 */
function tp_get_product_type_params( $type_id = 0 ) {
	$params = get_option( 'tp_product_type_params_list', null );
	if ( null === $params ) {
		$params = array(
			array(
				'id'          => 1000001,
				'name'        => '上市年份',
				'type_id'     => 1000001,
				'type_name'   => '服装',
				'input_type'  => '单选参数',
				'values'      => array( '2023年', '2024年', '2025年', '2026年' ),
				'sort'        => 1,
			),
			array(
				'id'          => 1000002,
				'name'        => '适用对象',
				'type_id'     => 1000001,
				'type_name'   => '服装',
				'input_type'  => '复选参数',
				'values'      => array( '青年女性', '中年女性', '通用人群' ),
				'sort'        => 2,
			),
			array(
				'id'          => 1000003,
				'name'        => '处理器CPU型号',
				'type_id'     => 1000002,
				'type_name'   => '数码家电',
				'input_type'  => '单选参数',
				'values'      => array( '高通骁龙 8 Gen 3', 'Apple A17 Pro', '天玑 9300' ),
				'sort'        => 1,
			),
			array(
				'id'          => 1000004,
				'name'        => '屏幕尺寸',
				'type_id'     => 1000002,
				'type_name'   => '数码家电',
				'input_type'  => '单选参数',
				'values'      => array( '6.1英寸', '6.7英寸', '6.8英寸', '10.9英寸', '13.3英寸' ),
				'sort'        => 2,
			),
			array(
				'id'          => 1000005,
				'name'        => '主要材质',
				'type_id'     => 1000003,
				'type_name'   => '居家生活',
				'input_type'  => '单选参数',
				'values'      => array( '天然粗陶', '高岭土白瓷', '北美黑胡桃木', '天然亚麻' ),
				'sort'        => 1,
			),
			array(
				'id'          => 1000006,
				'name'        => '保质期',
				'type_id'     => 1000004,
				'type_name'   => '美妆个护',
				'input_type'  => '单选参数',
				'values'      => array( '24个月', '36个月' ),
				'sort'        => 1,
			),
			array(
				'id'          => 1000007,
				'name'        => '适用肤质',
				'type_id'     => 1000004,
				'type_name'   => '美妆个护',
				'input_type'  => '复选参数',
				'values'      => array( '所有肤质', '干性肤质', '油性肤质', '敏感肌可用' ),
				'sort'        => 2,
			),
			array(
				'id'          => 1000008,
				'name'        => '闭合方式',
				'type_id'     => 1000005,
				'type_name'   => '箱包鞋履',
				'input_type'  => '单选参数',
				'values'      => array( '磁吸扣', '拉链闭合', '系带式', '套脚' ),
				'sort'        => 1,
			),
		);
		update_option( 'tp_product_type_params_list', $params );
	}

	if ( $type_id > 0 ) {
		return array_values( array_filter( $params, function( $item ) use ( $type_id ) {
			return intval( $item['type_id'] ) === intval( $type_id );
		} ) );
	}
	return (array) $params;
}

/**
 * 4. 统计更新商品类型中的属性和参数数量
 */
function tp_sync_product_type_counts() {
	$types = tp_get_product_types();
	$attrs = tp_get_product_type_attrs();
	$params = tp_get_product_type_params();

	foreach ( $types as &$t ) {
		$tid = intval( $t['id'] );
		$t['attr_count'] = count( array_filter( $attrs, function( $a ) use ( $tid ) {
			return intval( $a['type_id'] ) === $tid;
		} ) );
		$t['param_count'] = count( array_filter( $params, function( $p ) use ( $tid ) {
			return intval( $p['type_id'] ) === $tid;
		} ) );
	}
	update_option( 'tp_product_types_list', $types );
}

/**
 * 5. 商品类型总路由控制器
 */
function tp_render_product_types_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '无权访问此页面' );
	}
	$action = sanitize_text_field( $_GET['action'] ?? 'list' );
	$type_id = isset( $_GET['type_id'] ) ? intval( $_GET['type_id'] ) : 0;
	$id      = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

	// 处理删除与保存 POST 请求
	tp_handle_product_types_requests();

	// 注入统一样式
	tp_render_product_types_styles();

	if ( 'attrs' === $action ) {
		tp_render_type_attrs_view( $type_id );
	} elseif ( 'params' === $action ) {
		tp_render_type_params_view( $type_id );
	} elseif ( 'add_attr' === $action || 'edit_attr' === $action ) {
		tp_render_attr_form_view( $id, $type_id );
	} elseif ( 'add_param' === $action || 'edit_param' === $action ) {
		tp_render_param_form_view( $id, $type_id );
	} else {
		tp_render_type_list_view();
	}
}

/**
 * 请求处理核心逻辑 (增删改)
 */
function tp_handle_product_types_requests() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	// 1. 删除商品类型 (含级联防御安全保护)
	if ( isset( $_GET['delete_type'] ) && check_admin_referer( 'tp_del_type_action' ) ) {
		$del_id = intval( $_GET['delete_type'] );
		$types = tp_get_product_types();
		$attrs = tp_get_product_type_attrs();
		$params = tp_get_product_type_params();

		// 安全防御：检查该类型下是否存在关联规格属性或结构化参数
		$has_attrs  = count( array_filter( $attrs, function( $a ) use ( $del_id ) { return intval( $a['type_id'] ) === $del_id; } ) );
		$has_params = count( array_filter( $params, function( $p ) use ( $del_id ) { return intval( $p['type_id'] ) === $del_id; } ) );

		if ( $has_attrs > 0 || $has_params > 0 ) {
			echo '<script>window.location.href="admin.php?page=tp_product_types&err=type_has_children&attr_c=' . $has_attrs . '&param_c=' . $has_params . '";</script>';
			exit;
		}

		$types = array_filter( $types, function( $t ) use ( $del_id ) {
			return intval( $t['id'] ) !== $del_id;
		} );
		update_option( 'tp_product_types_list', array_values( $types ) );
		echo '<script>window.location.href="admin.php?page=tp_product_types&msg=type_deleted";</script>';
		exit;
	}

	// 2. 删除属性
	if ( isset( $_GET['delete_attr'] ) && check_admin_referer( 'tp_del_attr_action' ) ) {
		$del_id = intval( $_GET['delete_attr'] );
		$type_id = intval( $_GET['type_id'] ?? 0 );
		$attrs = tp_get_product_type_attrs();
		$attrs = array_filter( $attrs, function( $a ) use ( $del_id ) {
			return intval( $a['id'] ) !== $del_id;
		} );
		update_option( 'tp_product_type_attrs_list', array_values( $attrs ) );
		tp_sync_product_type_counts();
		$redirect = $type_id > 0 ? "admin.php?page=tp_product_types&action=attrs&type_id={$type_id}&msg=attr_deleted" : "admin.php?page=tp_product_types&action=attrs&msg=attr_deleted";
		echo '<script>window.location.href="' . esc_url_raw( $redirect ) . '";</script>';
		exit;
	}

	// 3. 删除参数
	if ( isset( $_GET['delete_param'] ) && check_admin_referer( 'tp_del_param_action' ) ) {
		$del_id = intval( $_GET['delete_param'] );
		$type_id = intval( $_GET['type_id'] ?? 0 );
		$params = tp_get_product_type_params();
		$params = array_filter( $params, function( $p ) use ( $del_id ) {
			return intval( $p['id'] ) !== $del_id;
		} );
		update_option( 'tp_product_type_params_list', array_values( $params ) );
		tp_sync_product_type_counts();
		$redirect = $type_id > 0 ? "admin.php?page=tp_product_types&action=params&type_id={$type_id}&msg=param_deleted" : "admin.php?page=tp_product_types&action=params&msg=param_deleted";
		echo '<script>window.location.href="' . esc_url_raw( $redirect ) . '";</script>';
		exit;
	}

	// 4. 保存/添加类型 POST (含同名防重校验)
	if ( isset( $_POST['tp_save_type_submit'] ) && check_admin_referer( 'tp_save_type_nonce' ) ) {
		$type_name = sanitize_text_field( $_POST['type_name'] ?? '' );
		$type_sort = intval( $_POST['type_sort'] ?? 100 );
		$type_id   = intval( $_POST['type_id'] ?? 0 );

		if ( ! empty( $type_name ) ) {
			$types = tp_get_product_types();

			// 防重名检测
			foreach ( $types as $t ) {
				if ( $t['name'] === $type_name && intval( $t['id'] ) !== $type_id ) {
					echo '<script>window.location.href="admin.php?page=tp_product_types&err=duplicate_type_name";</script>';
					exit;
				}
			}

			$found = false;
			if ( $type_id > 0 ) {
				foreach ( $types as &$t ) {
					if ( intval( $t['id'] ) === $type_id ) {
						$t['name'] = $type_name;
						$t['sort'] = $type_sort;
						$found = true;
						break;
					}
				}
			}
			if ( ! $found ) {
				$max_id = 1000000;
				foreach ( $types as $t ) {
					if ( intval( $t['id'] ) > $max_id ) {
						$max_id = intval( $t['id'] );
					}
				}
				$types[] = array(
					'id'          => $max_id + 1,
					'name'        => $type_name,
					'attr_count'  => 0,
					'param_count' => 0,
					'sort'        => $type_sort,
				);
			}
			update_option( 'tp_product_types_list', array_values( $types ) );
			echo '<script>window.location.href="admin.php?page=tp_product_types&msg=type_saved";</script>';
			exit;
		}
	}

	// 5. 保存/添加属性 POST (含同类型下同名防重校验)
	if ( isset( $_POST['tp_save_attr_submit'] ) && check_admin_referer( 'tp_save_attr_nonce' ) ) {
		$attr_id      = intval( $_POST['attr_id'] ?? 0 );
		$attr_name    = sanitize_text_field( $_POST['attr_name'] ?? '' );
		$type_id      = intval( $_POST['type_id'] ?? 0 );
		$filter_style = sanitize_text_field( $_POST['filter_style'] ?? '普通' );
		$search_type  = sanitize_text_field( $_POST['search_type'] ?? '不需要检索' );
		$is_related   = intval( $_POST['is_related'] ?? 0 );
		$select_type  = sanitize_text_field( $_POST['select_type'] ?? '单选属性' );
		$input_type   = sanitize_text_field( $_POST['input_type'] ?? '从下面的列表中选择（一行代表一个可选值）' );
		$values_raw   = sanitize_textarea_field( $_POST['values_raw'] ?? '' );
		$can_add      = intval( $_POST['can_add'] ?? 0 );
		$sort         = intval( $_POST['sort'] ?? 1 );

		// 防同名属性重复
		$attrs = tp_get_product_type_attrs();
		foreach ( $attrs as $a ) {
			if ( intval( $a['type_id'] ) === $type_id && $a['name'] === $attr_name && intval( $a['id'] ) !== $attr_id ) {
				$redirect = $type_id > 0 ? "admin.php?page=tp_product_types&action=attrs&type_id={$type_id}&err=duplicate_attr_name" : "admin.php?page=tp_product_types&action=attrs&err=duplicate_attr_name";
				echo '<script>window.location.href="' . esc_url_raw( $redirect ) . '";</script>';
				exit;
			}
		}

		// 解析可选值列表
		$values = array();
		if ( ! empty( $values_raw ) ) {
			$lines = explode( "\n", str_replace( "\r", "", $values_raw ) );
			foreach ( $lines as $l ) {
				$trimmed = trim( $l );
				if ( '' !== $trimmed ) {
					$values[] = $trimmed;
				}
			}
		}

		// 获取类型名称
		$types = tp_get_product_types();
		$type_name = '通用';
		foreach ( $types as $t ) {
			if ( intval( $t['id'] ) === $type_id ) {
				$type_name = $t['name'];
				break;
			}
		}

		$found = false;
		if ( $attr_id > 0 ) {
			foreach ( $attrs as &$a ) {
				if ( intval( $a['id'] ) === $attr_id ) {
					$a['name']         = $attr_name;
					$a['type_id']      = $type_id;
					$a['type_name']    = $type_name;
					$a['filter_style'] = $filter_style;
					$a['search_type']  = $search_type;
					$a['is_related']   = $is_related;
					$a['select_type']  = $select_type;
					$a['input_type']   = $input_type;
					$a['values']       = $values;
					$a['can_add']      = $can_add;
					$a['sort']         = $sort;
					$found = true;
					break;
				}
			}
		}
		if ( ! $found ) {
			$max_id = 1000000;
			foreach ( $attrs as $a ) {
				if ( intval( $a['id'] ) > $max_id ) {
					$max_id = intval( $a['id'] );
				}
			}
			$attrs[] = array(
				'id'           => $max_id + 1,
				'name'         => $attr_name,
				'type_id'      => $type_id,
				'type_name'    => $type_name,
				'filter_style' => $filter_style,
				'search_type'  => $search_type,
				'is_related'   => $is_related,
				'select_type'  => $select_type,
				'input_type'   => $input_type,
				'values'       => $values,
				'can_add'      => $can_add,
				'sort'         => $sort,
			);
		}
		update_option( 'tp_product_type_attrs_list', array_values( $attrs ) );
		tp_sync_product_type_counts();

		$redirect = $type_id > 0 ? "admin.php?page=tp_product_types&action=attrs&type_id={$type_id}&msg=attr_saved" : "admin.php?page=tp_product_types&action=attrs&msg=attr_saved";
		echo '<script>window.location.href="' . esc_url_raw( $redirect ) . '";</script>';
		exit;
	}

	// 6. 保存/添加参数 POST (含同类型下同名防重校验)
	if ( isset( $_POST['tp_save_param_submit'] ) && check_admin_referer( 'tp_save_param_nonce' ) ) {
		$param_id    = intval( $_POST['param_id'] ?? 0 );
		$param_name  = sanitize_text_field( $_POST['param_name'] ?? '' );
		$type_id     = intval( $_POST['type_id'] ?? 0 );
		$input_type  = sanitize_text_field( $_POST['input_type'] ?? '单选参数' );
		$values_raw  = sanitize_textarea_field( $_POST['values_raw'] ?? '' );
		$sort        = intval( $_POST['sort'] ?? 1 );

		// 防同名参数重复
		$params = tp_get_product_type_params();
		foreach ( $params as $p ) {
			if ( intval( $p['type_id'] ) === $type_id && $p['name'] === $param_name && intval( $p['id'] ) !== $param_id ) {
				$redirect = $type_id > 0 ? "admin.php?page=tp_product_types&action=params&type_id={$type_id}&err=duplicate_param_name" : "admin.php?page=tp_product_types&action=params&err=duplicate_param_name";
				echo '<script>window.location.href="' . esc_url_raw( $redirect ) . '";</script>';
				exit;
			}
		}

		$values = array();
		if ( ! empty( $values_raw ) ) {
			$lines = explode( "\n", str_replace( "\r", "", $values_raw ) );
			foreach ( $lines as $l ) {
				$trimmed = trim( $l );
				if ( '' !== $trimmed ) {
					$values[] = $trimmed;
				}
			}
		}

		$types = tp_get_product_types();
		$type_name = '通用';
		foreach ( $types as $t ) {
			if ( intval( $t['id'] ) === $type_id ) {
				$type_name = $t['name'];
				break;
			}
		}

		$found = false;
		if ( $param_id > 0 ) {
			foreach ( $params as &$p ) {
				if ( intval( $p['id'] ) === $param_id ) {
					$p['name']       = $param_name;
					$p['type_id']    = $type_id;
					$p['type_name']  = $type_name;
					$p['input_type'] = $input_type;
					$p['values']     = $values;
					$p['sort']       = $sort;
					$found = true;
					break;
				}
			}
		}
		if ( ! $found ) {
			$max_id = 1000000;
			foreach ( $params as $p ) {
				if ( intval( $p['id'] ) > $max_id ) {
					$max_id = intval( $p['id'] );
				}
			}
			$params[] = array(
				'id'         => $max_id + 1,
				'name'       => $param_name,
				'type_id'    => $type_id,
				'type_name'  => $type_name,
				'input_type' => $input_type,
				'values'     => $values,
				'sort'       => $sort,
			);
		}
		update_option( 'tp_product_type_params_list', array_values( $params ) );
		tp_sync_product_type_counts();

		$redirect = $type_id > 0 ? "admin.php?page=tp_product_types&action=params&type_id={$type_id}&msg=param_saved" : "admin.php?page=tp_product_types&action=params&msg=param_saved";
		echo '<script>window.location.href="' . esc_url_raw( $redirect ) . '";</script>';
		exit;
	}

	// 7. 批量删除属性 POST
	if ( isset( $_POST['tp_bulk_attrs_submit'] ) && check_admin_referer( 'tp_bulk_attrs_nonce' ) ) {
		$selected_ids = array_map( 'intval', (array)( $_POST['attr_ids'] ?? array() ) );
		$type_id      = intval( $_POST['type_id'] ?? 0 );
		if ( ! empty( $selected_ids ) && 'delete' === ( $_POST['tp_bulk_op'] ?? '' ) ) {
			$attrs = tp_get_product_type_attrs();
			$attrs = array_filter( $attrs, function( $a ) use ( $selected_ids ) {
				return ! in_array( intval( $a['id'] ), $selected_ids, true );
			} );
			update_option( 'tp_product_type_attrs_list', array_values( $attrs ) );
			tp_sync_product_type_counts();
			$redirect = $type_id > 0 ? "admin.php?page=tp_product_types&action=attrs&type_id={$type_id}&msg=bulk_attr_deleted" : "admin.php?page=tp_product_types&action=attrs&msg=bulk_attr_deleted";
			echo '<script>window.location.href="' . esc_url_raw( $redirect ) . '";</script>';
			exit;
		}
	}

	// 8. 批量删除参数 POST
	if ( isset( $_POST['tp_bulk_params_submit'] ) && check_admin_referer( 'tp_bulk_params_nonce' ) ) {
		$selected_ids = array_map( 'intval', (array)( $_POST['param_ids'] ?? array() ) );
		$type_id      = intval( $_POST['type_id'] ?? 0 );
		if ( ! empty( $selected_ids ) && 'delete' === ( $_POST['tp_bulk_op'] ?? '' ) ) {
			$params = tp_get_product_type_params();
			$params = array_filter( $params, function( $p ) use ( $selected_ids ) {
				return ! in_array( intval( $p['id'] ), $selected_ids, true );
			} );
			update_option( 'tp_product_type_params_list', array_values( $params ) );
			tp_sync_product_type_counts();
			$redirect = $type_id > 0 ? "admin.php?page=tp_product_types&action=params&type_id={$type_id}&msg=bulk_param_deleted" : "admin.php?page=tp_product_types&action=params&msg=bulk_param_deleted";
			echo '<script>window.location.href="' . esc_url_raw( $redirect ) . '";</script>';
			exit;
		}
	}
}

/**
 * 统一样式系统 (TradePro 皇家蓝 #2563eb，全屏 100% 满宽大气排版)
 */
function tp_render_product_types_styles() {
	?>
	<style>
		/* 全屏 100% 满宽容器，拒绝局促狭小 */
		.tp-types-wrap {
			width: 100% !important;
			max-width: 100% !important;
			box-sizing: border-box !important;
			margin: 15px 0 35px 0 !important;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
		}

		/* 面包屑导航体系 */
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

		/* 顶部标题栏 */
		.tp-hub-header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 20px;
		}
		.tp-hub-header h1 {
			margin: 0;
			font-size: 22px;
			font-weight: 700;
			color: #0f172a;
			display: flex;
			align-items: center;
			gap: 8px;
		}
		.tp-hub-header p {
			margin: 4px 0 0;
			color: #64748b;
			font-size: 13px;
		}

		/* 全宽卡片与头部工具栏 */
		.tp-card {
			background: #fff;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 24px 30px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.02);
			margin-bottom: 20px;
			width: 100% !important;
			box-sizing: border-box !important;
		}
		.tp-card-header-bar {
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding-bottom: 14px;
			margin-bottom: 16px;
			border-bottom: 1px solid #f1f5f9;
		}
		.tp-card-header-title {
			font-size: 14.5px;
			font-weight: 700;
			color: #0f172a;
			display: flex;
			align-items: center;
			gap: 6px;
		}

		/* 表格 */
		.tp-table {
			width: 100%;
			border-collapse: collapse;
			font-size: 13.5px;
		}
		.tp-table th {
			background: #f8fafc;
			color: #475569;
			font-weight: 600;
			text-align: left;
			padding: 12px 14px;
			border-bottom: 1px solid #e2e8f0;
		}
		.tp-table td {
			padding: 13px 14px;
			border-bottom: 1px solid #f1f5f9;
			color: #334155;
			vertical-align: middle;
		}
		.tp-table tr:hover td {
			background: #f8fafc;
		}

		/* 按钮体系 (严格皇家蓝，严禁绿色) */
		.tp-btn-primary {
			background: #2563eb !important;
			color: #fff !important;
			border: 1px solid #1d4ed8 !important;
			padding: 0 20px;
			height: 34px;
			line-height: 32px;
			border-radius: 6px;
			font-size: 13px;
			font-weight: 600;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
			text-decoration: none;
			transition: all .2s ease;
		}
		.tp-btn-primary:hover {
			background: #1d4ed8 !important;
			color: #fff !important;
		}
		.tp-btn-white {
			background: #fff !important;
			color: #475569 !important;
			border: 1px solid #cbd5e1 !important;
			padding: 0 16px;
			height: 34px;
			line-height: 32px;
			border-radius: 6px;
			font-size: 13px;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 5px;
			text-decoration: none;
			transition: all .2s ease;
		}
		.tp-btn-white:hover {
			border-color: #94a3b8 !important;
			color: #0f172a !important;
		}

		/* 标签徽章 */
		.tp-tag-blue {
			display: inline-block;
			background: #eff6ff;
			color: #2563eb;
			border: 1px solid #bfdbfe;
			padding: 2px 8px;
			border-radius: 4px;
			font-size: 12px;
			margin: 2px 4px 2px 0;
		}

		/* 表单项排版 (全屏大气扩展) */
		.tp-form-group {
			display: flex;
			align-items: flex-start;
			margin-bottom: 24px;
		}
		.tp-form-label-col {
			width: 200px;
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
		.tp-radio-group label {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			margin-right: 26px;
			font-size: 14px;
			cursor: pointer;
			color: #334155;
			margin-bottom: 6px;
		}
		.tp-radio-group input[type=radio] {
			accent-color: #2563eb;
			width: 16px;
			height: 16px;
		}
		.tp-form-tip {
			font-size: 12.5px;
			color: #94a3b8;
			line-height: 1.6;
			margin-top: 6px;
		}
		.tp-form-actions-bar {
			padding-top: 26px;
			border-top: 1px solid #f1f5f9;
			display: flex;
			align-items: center;
			gap: 16px;
			margin-left: 200px;
		}

		/* 简易弹窗 */
		.tp-modal-overlay {
			display: none;
			position: fixed;
			top: 0; left: 0; right: 0; bottom: 0;
			background: rgba(15,23,42,0.5);
			z-index: 100000;
			align-items: center;
			justify-content: center;
		}
		.tp-modal-box {
			background: #fff;
			border-radius: 8px;
			width: 480px;
			max-width: 92%;
			box-shadow: 0 10px 25px rgba(0,0,0,0.15);
			overflow: hidden;
		}
		.tp-modal-header {
			padding: 16px 20px;
			background: #f8fafc;
			border-bottom: 1px solid #e2e8f0;
			display: flex;
			justify-content: space-between;
			align-items: center;
		}
		.tp-modal-header h3 {
			margin: 0;
			font-size: 15px;
			color: #0f172a;
		}
		.tp-modal-body {
			padding: 20px;
		}
		.tp-modal-footer {
			padding: 14px 20px;
			background: #f8fafc;
			border-top: 1px solid #e2e8f0;
			display: flex;
			justify-content: flex-end;
			gap: 10px;
		}
	</style>
	<?php
}

/**
 * 视图 1：商品类型列表页 (对标 media_1792039408032.png)
 */
function tp_render_type_list_view() {
	$types = tp_get_product_types();
	?>
	<div class="wrap tp-types-wrap">
		<!-- 顶部面包屑导航 -->
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products_library' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-products" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '商品中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php _e( '商品类型', 'tradepro' ); ?></span>
		</div>

		<!-- 顶部标题与操作栏 -->
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-category" style="color:#2563eb;"></span> <?php _e( '商品类型', 'tradepro' ); ?></h1>
				<p><?php _e( '商品类型用于聚合管理不同品类的规格属性库（SKU维度）与结构化技术参数模版', 'tradepro' ); ?></p>
			</div>
			<div style="display:flex; gap:10px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types' ) ); ?>" class="tp-btn-white">
					<span class="dashicons dashicons-update" style="font-size:15px; line-height:16px;"></span> 刷新
				</a>
				<button type="button" class="tp-btn-primary" onclick="tpOpenAddTypeModal();">
					+ 添加商品类型
				</button>
			</div>
		</div>

		<?php if ( isset( $_GET['msg'] ) ) : ?>
			<div style="background:#eff6ff; border:1px solid #bfdbfe; color:#1e40af; padding:10px 16px; border-radius:6px; margin-bottom:16px; font-size:13px; font-weight:600;">
				<?php
				if ( 'type_saved' === $_GET['msg'] ) echo '✅ 商品类型已成功保存生效！';
				elseif ( 'type_deleted' === $_GET['msg'] ) echo '🗑️ 选中的商品类型已删除！';
				?>
			</div>
		<?php endif; ?>

		<?php if ( isset( $_GET['err'] ) ) : ?>
			<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 18px; border-radius:6px; margin-bottom:16px; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:8px;">
				<span class="dashicons dashicons-warning" style="color:#ef4444; font-size:18px; line-height:18px;"></span>
				<?php
				if ( 'type_has_children' === $_GET['err'] ) {
					$ac = intval( $_GET['attr_c'] ?? 0 );
					$pc = intval( $_GET['param_c'] ?? 0 );
					echo "⚠️ 级联删除保护拦截：该商品类型下仍包含关联项（{$ac} 项规格属性、{$pc} 项结构化参数）。为保证商品数据完整性，请先清空或解绑其下属属性与参数后再删除！";
				} elseif ( 'duplicate_type_name' === $_GET['err'] ) {
					echo '⚠️ 操作已拦截：已存在同名的商品类型，请更换名称后重试！';
				}
				?>
			</div>
		<?php endif; ?>

		<!-- 数据列表卡片 -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					<span class="dashicons dashicons-list-view" style="font-size:16px; line-height:22px;"></span> 数据列表
				</div>
				<div>
					<button type="button" class="tp-btn-white" onclick="tpOpenAddTypeModal();" style="height:30px; font-size:12px;">
						添加
					</button>
				</div>
			</div>

			<table class="tp-table">
				<thead>
					<tr>
						<th style="width:120px; text-align:center;">编号</th>
						<th style="width:240px; text-align:center;">类型名称</th>
						<th style="width:140px; text-align:center;">属性数量</th>
						<th style="width:140px; text-align:center;">参数数量</th>
						<th style="width:200px; text-align:center;">设置</th>
						<th style="width:140px; text-align:center;">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $types ) ) : ?>
						<tr><td colspan="6" style="text-align:center; padding:30px; color:#94a3b8;">暂无商品类型，请点击右上角添加。</td></tr>
					<?php else : ?>
						<?php foreach ( $types as $t ) : ?>
							<tr>
								<td style="text-align:center; color:#64748b; font-family:monospace;"><?php echo esc_html( $t['id'] ); ?></td>
								<td style="text-align:center; font-weight:600; color:#0f172a;"><?php echo esc_html( $t['name'] ); ?></td>
								<td style="text-align:center; font-weight:600; color:#2563eb;"><?php echo intval( $t['attr_count'] ); ?></td>
								<td style="text-align:center; font-weight:600; color:#0f172a;"><?php echo intval( $t['param_count'] ); ?></td>
								<td style="text-align:center;">
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=attrs&type_id=' . $t['id'] ) ); ?>" style="color:#2563eb; text-decoration:none; margin-right:12px; font-size:13px; font-weight:500;">属性列表</a>
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=params&type_id=' . $t['id'] ) ); ?>" style="color:#2563eb; text-decoration:none; font-size:13px; font-weight:500;">参数列表</a>
								</td>
								<td style="text-align:center;">
									<a href="javascript:void(0);" onclick="tpOpenEditTypeModal(<?php echo $t['id']; ?>, '<?php echo esc_attr( $t['name'] ); ?>', <?php echo intval( $t['sort'] ?? 100 ); ?>);" style="color:#2563eb; text-decoration:none; margin-right:10px; font-size:13px;">编辑</a>
									<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=tp_product_types&delete_type=' . $t['id'] ), 'tp_del_type_action' ) ); ?>" onclick="return confirm('确定彻底删除该商品类型吗？');" style="color:#ef4444; text-decoration:none; font-size:13px;">删除</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 添加/编辑商品类型弹窗 -->
	<div id="tp-type-modal" class="tp-modal-overlay">
		<div class="tp-modal-box">
			<form method="post" action="admin.php?page=tp_product_types">
				<?php wp_nonce_field( 'tp_save_type_nonce' ); ?>
				<input type="hidden" name="type_id" id="modal-type-id" value="0">
				<div class="tp-modal-header">
					<h3 id="modal-type-title">🏷️ 添加商品类型</h3>
					<span style="cursor:pointer; font-size:20px; line-height:1;" onclick="tpCloseTypeModal();">&times;</span>
				</div>
				<div class="tp-modal-body">
					<div style="margin-bottom:16px;">
						<label style="font-weight:600; display:block; margin-bottom:6px; color:#334155;"><span style="color:#ef4444;">*</span> 类型名称：</label>
						<input type="text" name="type_name" id="modal-type-name" class="tp-input" style="width:100%;" required placeholder="如：服装 / 数码家电 / 珠宝首饰">
					</div>
					<div>
						<label style="font-weight:600; display:block; margin-bottom:6px; color:#334155;">排序权重：</label>
						<input type="number" name="type_sort" id="modal-type-sort" class="tp-input" style="width:100%;" value="100">
					</div>
				</div>
				<div class="tp-modal-footer">
					<button type="button" class="tp-btn-white" onclick="tpCloseTypeModal();">取消</button>
					<button type="submit" name="tp_save_type_submit" class="tp-btn-primary">保存类型</button>
				</div>
			</form>
		</div>
	</div>

	<script>
		function tpOpenAddTypeModal() {
			document.getElementById('modal-type-id').value = '0';
			document.getElementById('modal-type-title').innerText = '🏷️ 添加商品类型';
			document.getElementById('modal-type-name').value = '';
			document.getElementById('modal-type-sort').value = '100';
			document.getElementById('tp-type-modal').style.display = 'flex';
		}
		function tpOpenEditTypeModal(id, name, sort) {
			document.getElementById('modal-type-id').value = id;
			document.getElementById('modal-type-title').innerText = '🏷️ 编辑商品类型';
			document.getElementById('modal-type-name').value = name;
			document.getElementById('modal-type-sort').value = sort;
			document.getElementById('tp-type-modal').style.display = 'flex';
		}
		function tpCloseTypeModal() {
			document.getElementById('tp-type-modal').style.display = 'none';
		}
	</script>
	<?php
}

/**
 * 视图 2：属性列表页 (对标 media_1792039435386.png)
 */
function tp_render_type_attrs_view( $type_id = 0 ) {
	$attrs = tp_get_product_type_attrs( $type_id );
	$types = tp_get_product_types();
	$current_type = null;
	if ( $type_id > 0 ) {
		foreach ( $types as $t ) {
			if ( intval( $t['id'] ) === $type_id ) {
				$current_type = $t;
				break;
			}
		}
	}
	?>
	<div class="wrap tp-types-wrap">
		<!-- 顶部面包屑导航 -->
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products_library' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-products" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '商品中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types' ) ); ?>" class="tp-bc-item">
				<?php _e( '商品类型', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php echo $current_type ? esc_html( $current_type['name'] ) . ' - ' : ''; ?><?php _e( '属性列表', 'tradepro' ); ?></span>
		</div>

		<!-- 顶部标题与操作栏 -->
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-admin-settings" style="color:#2563eb;"></span> <?php echo $current_type ? esc_html( $current_type['name'] ) . ' - ' : ''; ?><?php _e( '属性列表', 'tradepro' ); ?></h1>
				<p><?php _e( '规格属性是决定商品多 SKU 拆分与加价体系的核心维度（如颜色、尺寸、存储容量等）', 'tradepro' ); ?></p>
			</div>
			<div style="display:flex; gap:10px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types' ) ); ?>" class="tp-btn-white">
					&lt; 返回商品类型
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=attrs' . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ) ); ?>" class="tp-btn-white">
					<span class="dashicons dashicons-update" style="font-size:15px; line-height:16px;"></span> 刷新
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=add_attr' . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ) ); ?>" class="tp-btn-primary">
					+ 添加属性
				</a>
			</div>
		</div>

		<?php if ( isset( $_GET['msg'] ) ) : ?>
			<div style="background:#eff6ff; border:1px solid #bfdbfe; color:#1e40af; padding:10px 16px; border-radius:6px; margin-bottom:16px; font-size:13px; font-weight:600;">
				<?php
				if ( 'attr_saved' === $_GET['msg'] ) echo '✅ 规格属性已成功保存生效！';
				elseif ( 'attr_deleted' === $_GET['msg'] ) echo '🗑️ 选中的属性已删除！';
				elseif ( 'bulk_attr_deleted' === $_GET['msg'] ) echo '⚡ 选中的多项规格属性已批量删除！';
				?>
			</div>
		<?php endif; ?>

		<?php if ( isset( $_GET['err'] ) ) : ?>
			<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 18px; border-radius:6px; margin-bottom:16px; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:8px;">
				<span class="dashicons dashicons-warning" style="color:#ef4444; font-size:18px; line-height:18px;"></span>
				<?php
				if ( 'duplicate_attr_name' === $_GET['err'] ) {
					echo '⚠️ 操作已拦截：该商品类型下已存在同名的规格属性，请勿重复添加！';
				}
				?>
			</div>
		<?php endif; ?>

		<!-- 数据列表卡片 -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					<span class="dashicons dashicons-list-view" style="font-size:16px; line-height:22px;"></span> 数据列表
				</div>
				<div style="display:flex; align-items:center; gap:10px;">
					<select onchange="window.location.href='admin.php?page=tp_product_types&action=attrs' + (this.value ? '&type_id=' + this.value : '');" style="height:32px; font-size:12.5px; padding:0 8px;">
						<option value="">全部商品类型</option>
						<?php foreach ( $types as $t ) : ?>
							<option value="<?php echo $t['id']; ?>" <?php selected( $type_id, $t['id'] ); ?>><?php echo esc_html( $t['name'] ); ?></option>
						<?php endforeach; ?>
					</select>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=add_attr' . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ) ); ?>" class="tp-btn-white" style="height:30px; font-size:12px;">
						添加
					</a>
				</div>
			</div>

			<form method="post" action="admin.php?page=tp_product_types" id="tp-bulk-attrs-form">
				<?php wp_nonce_field( 'tp_bulk_attrs_nonce' ); ?>
				<input type="hidden" name="type_id" value="<?php echo esc_attr( $type_id ); ?>">

				<table class="tp-table">
					<thead>
						<tr>
							<th style="width:40px; text-align:center;">
								<input type="checkbox" id="tp-check-all-attrs" onchange="jQuery('.tp-attr-cb').prop('checked', this.checked);">
							</th>
							<th style="width:110px; text-align:center;">编号</th>
							<th style="width:130px; text-align:center;">属性名称</th>
							<th style="width:130px; text-align:center;">商品类型</th>
							<th style="width:130px; text-align:center;">属性是否可选</th>
							<th style="width:160px; text-align:center;">属性值的录入方式</th>
							<th style="text-align:left;">可选值列表</th>
							<th style="width:80px; text-align:center;">排序</th>
							<th style="width:120px; text-align:center;">操作</th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $attrs ) ) : ?>
							<tr><td colspan="9" style="text-align:center; padding:30px; color:#94a3b8;">暂无规格属性，请点击右上角添加。</td></tr>
						<?php else : ?>
							<?php foreach ( $attrs as $a ) : ?>
								<tr>
									<td style="text-align:center;">
										<input type="checkbox" name="attr_ids[]" class="tp-attr-cb" value="<?php echo $a['id']; ?>">
									</td>
									<td style="text-align:center; color:#64748b; font-family:monospace;"><?php echo esc_html( $a['id'] ); ?></td>
									<td style="text-align:center; font-weight:600; color:#0f172a;"><?php echo esc_html( $a['name'] ); ?></td>
									<td style="text-align:center; color:#475569;"><?php echo esc_html( $a['type_name'] ); ?></td>
									<td style="text-align:center; color:#2563eb; font-weight:500;"><?php echo esc_html( $a['select_type'] ?? '单选属性' ); ?></td>
									<td style="text-align:center; color:#64748b; font-size:12.5px;">
										<?php echo ( false !== strpos( $a['input_type'] ?? '', '列表' ) ) ? '从列表中选择' : '手工录入'; ?>
									</td>
									<td style="text-align:left;">
										<?php
										$vals = (array) ( $a['values'] ?? array() );
										if ( empty( $vals ) ) {
											echo '<span style="color:#94a3b8;">未设定可选值</span>';
										} else {
											echo esc_html( implode( ', ', $vals ) );
										}
										?>
									</td>
									<td style="text-align:center; font-weight:600; color:#0f172a;"><?php echo intval( $a['sort'] ?? 1 ); ?></td>
									<td style="text-align:center;">
										<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=edit_attr&id=' . $a['id'] . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ) ); ?>" style="color:#2563eb; text-decoration:none; margin-right:10px; font-size:13px;">编辑</a>
										<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=tp_product_types&action=attrs&delete_attr=' . $a['id'] . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ), 'tp_del_attr_action' ) ); ?>" onclick="return confirm('确定删除该属性吗？');" style="color:#ef4444; text-decoration:none; font-size:13px;">删除</a>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>

				<!-- 底部批量操作栏 -->
				<div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px; padding-top:16px; border-top:1px solid #f1f5f9; flex-wrap:wrap; gap:12px;">
					<div style="display:flex; align-items:center; gap:10px;">
						<select name="tp_bulk_op" style="height:32px; font-size:12.5px; padding:0 8px;">
							<option value="">批量操作</option>
							<option value="delete">批量删除</option>
						</select>
						<button type="submit" name="tp_bulk_attrs_submit" class="tp-btn-primary" style="height:32px; line-height:30px; padding:0 16px; font-size:12.5px;" onclick="return confirm('确定执行选中的批量操作吗？');">
							确定
						</button>
					</div>
					<div style="font-size:13px; color:#64748b;">
						共 <strong style="color:#2563eb;"><?php echo count( $attrs ); ?></strong> 项规格属性
					</div>
				</div>
			</form>
		</div>
	</div>
	<?php
}

/**
 * 视图 3：参数列表页 (对标 media_1792039445754.png)
 */
function tp_render_type_params_view( $type_id = 0 ) {
	$params = tp_get_product_type_params( $type_id );
	$types = tp_get_product_types();
	$current_type = null;
	if ( $type_id > 0 ) {
		foreach ( $types as $t ) {
			if ( intval( $t['id'] ) === $type_id ) {
				$current_type = $t;
				break;
			}
		}
	}
	?>
	<div class="wrap tp-types-wrap">
		<!-- 顶部面包屑导航 -->
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products_library' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-products" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '商品中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types' ) ); ?>" class="tp-bc-item">
				<?php _e( '商品类型', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php echo $current_type ? esc_html( $current_type['name'] ) . ' - ' : ''; ?><?php _e( '参数列表', 'tradepro' ); ?></span>
		</div>

		<!-- 顶部标题与操作栏 -->
		<div class="tp-hub-header">
			<div>
				<h1><span class="dashicons dashicons-list-view" style="color:#2563eb;"></span> <?php echo $current_type ? esc_html( $current_type['name'] ) . ' - ' : ''; ?><?php _e( '参数列表', 'tradepro' ); ?></h1>
				<p><?php _e( '结构化参数用于展示在商品详情页底部的「商品参数规格卡」，辅助顾客做出精准选购决策', 'tradepro' ); ?></p>
			</div>
			<div style="display:flex; gap:10px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types' ) ); ?>" class="tp-btn-white">
					&lt; 返回商品类型
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=params' . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ) ); ?>" class="tp-btn-white">
					<span class="dashicons dashicons-update" style="font-size:15px; line-height:16px;"></span> 刷新
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=add_param' . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ) ); ?>" class="tp-btn-primary">
					+ 添加参数
				</a>
			</div>
		</div>

		<?php if ( isset( $_GET['msg'] ) ) : ?>
			<div style="background:#eff6ff; border:1px solid #bfdbfe; color:#1e40af; padding:10px 16px; border-radius:6px; margin-bottom:16px; font-size:13px; font-weight:600;">
				<?php
				if ( 'param_saved' === $_GET['msg'] ) echo '✅ 结构化参数已成功保存生效！';
				elseif ( 'param_deleted' === $_GET['msg'] ) echo '🗑️ 选中的参数已删除！';
				elseif ( 'bulk_param_deleted' === $_GET['msg'] ) echo '⚡ 选中的多项结构化参数已批量删除！';
				?>
			</div>
		<?php endif; ?>

		<?php if ( isset( $_GET['err'] ) ) : ?>
			<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 18px; border-radius:6px; margin-bottom:16px; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:8px;">
				<span class="dashicons dashicons-warning" style="color:#ef4444; font-size:18px; line-height:18px;"></span>
				<?php
				if ( 'duplicate_param_name' === $_GET['err'] ) {
					echo '⚠️ 操作已拦截：该商品类型下已存在同名的结构化参数，请勿重复添加！';
				}
				?>
			</div>
		<?php endif; ?>

		<!-- 数据列表卡片 -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					<span class="dashicons dashicons-list-view" style="font-size:16px; line-height:22px;"></span> 数据列表
				</div>
				<div style="display:flex; align-items:center; gap:10px;">
					<select onchange="window.location.href='admin.php?page=tp_product_types&action=params' + (this.value ? '&type_id=' + this.value : '');" style="height:32px; font-size:12.5px; padding:0 8px;">
						<option value="">全部商品类型</option>
						<?php foreach ( $types as $t ) : ?>
							<option value="<?php echo $t['id']; ?>" <?php selected( $type_id, $t['id'] ); ?>><?php echo esc_html( $t['name'] ); ?></option>
						<?php endforeach; ?>
					</select>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=add_param' . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ) ); ?>" class="tp-btn-white" style="height:30px; font-size:12px;">
						添加
					</a>
				</div>
			</div>

			<form method="post" action="admin.php?page=tp_product_types" id="tp-bulk-params-form">
				<?php wp_nonce_field( 'tp_bulk_params_nonce' ); ?>
				<input type="hidden" name="type_id" value="<?php echo esc_attr( $type_id ); ?>">

				<table class="tp-table">
					<thead>
						<tr>
							<th style="width:40px; text-align:center;">
								<input type="checkbox" id="tp-check-all-params" onchange="jQuery('.tp-param-cb').prop('checked', this.checked);">
							</th>
							<th style="width:110px; text-align:center;">编号</th>
							<th style="width:150px; text-align:center;">参数名称</th>
							<th style="width:130px; text-align:center;">商品类型</th>
							<th style="width:150px; text-align:center;">参数录入方式</th>
							<th style="text-align:left;">可选值列表</th>
							<th style="width:80px; text-align:center;">排序</th>
							<th style="width:120px; text-align:center;">操作</th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $params ) ) : ?>
							<tr><td colspan="8" style="text-align:center; padding:30px; color:#94a3b8;">暂无结构化参数，请点击右上角添加。</td></tr>
						<?php else : ?>
							<?php foreach ( $params as $p ) : ?>
								<tr>
									<td style="text-align:center;">
										<input type="checkbox" name="param_ids[]" class="tp-param-cb" value="<?php echo $p['id']; ?>">
									</td>
									<td style="text-align:center; color:#64748b; font-family:monospace;"><?php echo esc_html( $p['id'] ); ?></td>
									<td style="text-align:center; font-weight:600; color:#0f172a;"><?php echo esc_html( $p['name'] ); ?></td>
									<td style="text-align:center; color:#475569;"><?php echo esc_html( $p['type_name'] ); ?></td>
									<td style="text-align:center; color:#2563eb; font-weight:500;"><?php echo esc_html( $p['input_type'] ?? '单选参数' ); ?></td>
									<td style="text-align:left;">
										<?php
										$vals = (array) ( $p['values'] ?? array() );
										if ( empty( $vals ) ) {
											echo '<span style="color:#94a3b8;">未设定可选值</span>';
										} else {
											echo esc_html( implode( ', ', $vals ) );
										}
										?>
									</td>
									<td style="text-align:center; font-weight:600; color:#0f172a;"><?php echo intval( $p['sort'] ?? 1 ); ?></td>
									<td style="text-align:center;">
										<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=edit_param&id=' . $p['id'] . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ) ); ?>" style="color:#2563eb; text-decoration:none; margin-right:10px; font-size:13px;">编辑</a>
										<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=tp_product_types&action=params&delete_param=' . $p['id'] . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ), 'tp_del_param_action' ) ); ?>" onclick="return confirm('确定删除该参数吗？');" style="color:#ef4444; text-decoration:none; font-size:13px;">删除</a>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>

				<!-- 底部批量操作栏 -->
				<div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px; padding-top:16px; border-top:1px solid #f1f5f9; flex-wrap:wrap; gap:12px;">
					<div style="display:flex; align-items:center; gap:10px;">
						<select name="tp_bulk_op" style="height:32px; font-size:12.5px; padding:0 8px;">
							<option value="">批量操作</option>
							<option value="delete">批量删除</option>
						</select>
						<button type="submit" name="tp_bulk_params_submit" class="tp-btn-primary" style="height:32px; line-height:30px; padding:0 16px; font-size:12.5px;" onclick="return confirm('确定执行选中的批量操作吗？');">
							确定
						</button>
					</div>
					<div style="font-size:13px; color:#64748b;">
						共 <strong style="color:#2563eb;"><?php echo count( $params ); ?></strong> 项结构化参数
					</div>
				</div>
			</form>
		</div>
	</div>
	<?php
}

/**
 * 视图 4：添加 / 编辑属性表单页 (1:1 高保真对标 media_1792039459255.png 与 media_1792039464787.png)
 */
function tp_render_attr_form_view( $id = 0, $default_type_id = 0 ) {
	$is_edit = ( $id > 0 );
	$attr    = null;
	if ( $is_edit ) {
		$all_attrs = tp_get_product_type_attrs();
		foreach ( $all_attrs as $a ) {
			if ( intval( $a['id'] ) === $id ) {
				$attr = $a;
				break;
			}
		}
	}

	$types = tp_get_product_types();
	$name         = $attr['name'] ?? '';
	$type_id      = isset( $attr['type_id'] ) ? intval( $attr['type_id'] ) : ( $default_type_id ?: ( $types[0]['id'] ?? 0 ) );
	$filter_style = $attr['filter_style'] ?? '普通';
	$search_type  = $attr['search_type'] ?? '不需要检索';
	$is_related   = isset( $attr['is_related'] ) ? intval( $attr['is_related'] ) : 0;
	$select_type  = $attr['select_type'] ?? '单选属性';
	$input_type   = $attr['input_type'] ?? '从下面的列表中选择（一行代表一个可选值）';
	$values       = (array) ( $attr['values'] ?? array() );
	$values_text  = implode( "\n", $values );
	$can_add      = isset( $attr['can_add'] ) ? intval( $attr['can_add'] ) : 0;
	$sort         = intval( $attr['sort'] ?? 1 );
	?>
	<div class="wrap tp-types-wrap">
		<!-- 顶部面包屑导航 -->
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products_library' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-products" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '商品中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types' ) ); ?>" class="tp-bc-item">
				<?php _e( '商品类型', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=attrs' . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ) ); ?>" class="tp-bc-item">
				<?php _e( '属性列表', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php echo $is_edit ? '编辑属性' . ( ! empty( $name ) ? '：' . esc_html( $name ) : '' ) : '添加属性'; ?></span>
		</div>

		<?php if ( isset( $_GET['err'] ) ) : ?>
			<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 18px; border-radius:6px; margin-bottom:16px; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:8px;">
				<span class="dashicons dashicons-warning" style="color:#ef4444; font-size:18px; line-height:18px;"></span>
				<?php
				if ( 'duplicate_attr_name' === $_GET['err'] ) echo '⚠️ 保存失败：该商品类型下已存在同名的规格属性，请修改后重试！';
				?>
			</div>
		<?php endif; ?>

		<!-- 全屏 100% 满宽表单卡片 -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					🏷️ <?php echo $is_edit ? '编辑属性' : '添加属性'; ?>
				</div>
			</div>

			<form method="post" action="admin.php?page=tp_product_types">
				<?php wp_nonce_field( 'tp_save_attr_nonce' ); ?>
				<input type="hidden" name="attr_id" value="<?php echo $id; ?>">

				<!-- 1. 属性名称 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col"><span class="req">*</span>属性名称：</div>
					<div class="tp-form-input-col">
						<input type="text" name="attr_name" class="tp-input" value="<?php echo esc_attr( $name ); ?>" required placeholder="如：颜色 / 尺寸 / 存储容量" style="width:100%;">
					</div>
				</div>

				<!-- 2. 商品类型 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">商品类型：</div>
					<div class="tp-form-input-col">
						<select name="type_id" class="tp-input" style="width:100%;">
							<option value="">请选择类型</option>
							<?php foreach ( $types as $t ) : ?>
								<option value="<?php echo $t['id']; ?>" <?php selected( $type_id, $t['id'] ); ?>><?php echo esc_html( $t['name'] ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>

				<!-- 3. 分类筛选样式 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">分类筛选样式：</div>
					<div class="tp-form-input-col">
						<div class="tp-radio-group">
							<label><input type="radio" name="filter_style" value="普通" <?php checked( $filter_style, '普通' ); ?>> 普通</label>
							<label><input type="radio" name="filter_style" value="颜色" <?php checked( $filter_style, '颜色' ); ?>> 颜色</label>
						</div>
					</div>
				</div>

				<!-- 4. 能否进行检索 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">能否进行检索：</div>
					<div class="tp-form-input-col">
						<div class="tp-radio-group">
							<label><input type="radio" name="search_type" value="不需要检索" <?php checked( $search_type, '不需要检索' ); ?>> 不需要检索</label>
							<label><input type="radio" name="search_type" value="关键字检索" <?php checked( $search_type, '关键字检索' ); ?>> 关键字检索</label>
							<label><input type="radio" name="search_type" value="范围检索" <?php checked( $search_type, '范围检索' ); ?>> 范围检索</label>
						</div>
						<div class="tp-form-tip">不需要该属性成为检索商品条件的情况请选择不需要检索，需要该属性进行关键字检索商品时选择关键字检索，如果该属性检索时希望是指定某个范围时，选择范围检索。</div>
					</div>
				</div>

				<!-- 5. 相同属性值的商品是否关联 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">相同属性值的商品是否关联：</div>
					<div class="tp-form-input-col">
						<div class="tp-radio-group">
							<label><input type="radio" name="is_related" value="1" <?php checked( $is_related, 1 ); ?>> 是</label>
							<label><input type="radio" name="is_related" value="0" <?php checked( $is_related, 0 ); ?>> 否</label>
						</div>
					</div>
				</div>

				<!-- 6. 属性是否可选 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">属性是否可选：</div>
					<div class="tp-form-input-col">
						<div class="tp-radio-group">
							<label><input type="radio" name="select_type" value="唯一属性" <?php checked( $select_type, '唯一属性' ); ?>> 唯一属性</label>
							<label><input type="radio" name="select_type" value="单选属性" <?php checked( $select_type, '单选属性' ); ?>> 单选属性</label>
							<label><input type="radio" name="select_type" value="复选属性" <?php checked( $select_type, '复选属性' ); ?>> 复选属性</label>
						</div>
						<div class="tp-form-tip">选择“单选/复选属性”时，可以对商品该属性设置多个值，同时还能对不同属性值指定不同的价格加价，用户购买商品时需要选定具体的属性值。选择“唯一属性”时，商品的该属性值只能设置一个值，用户只能查看该值。</div>
					</div>
				</div>

				<!-- 7. 该属性值的录入方式 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">该属性值的录入方式：</div>
					<div class="tp-form-input-col">
						<div class="tp-radio-group">
							<label><input type="radio" name="input_type" value="手工录入" <?php checked( $input_type, '手工录入' ); ?>> 手工录入</label>
							<label><input type="radio" name="input_type" value="从下面的列表中选择（一行代表一个可选值）" <?php checked( $input_type, '从下面的列表中选择（一行代表一个可选值）' ); ?>> 从下面的列表中选择（一行代表一个可选值）</label>
						</div>
					</div>
				</div>

				<!-- 8. 属性值可选值列表 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">属性值可选值列表：</div>
					<div class="tp-form-input-col">
						<textarea name="values_raw" class="tp-input" placeholder="请输入可选属性值，每行一个可选值&#10;例如：&#10;黑色&#10;红色&#10;白色&#10;粉色" style="width:100%; height:140px; font-size:13.5px; line-height:1.6; padding:10px 14px;"><?php echo esc_textarea( $values_text ); ?></textarea>
						<div style="margin-top:8px;">
							<a href="javascript:void(0);" onclick="alert('提示：当前已启用现代颜色提取，在前台商品详情页中颜色属性将自动转换为色块徽标展示！');" style="color:#2563eb; text-decoration:none; font-size:13px; font-weight:500;">设置属性颜色</a>
						</div>
					</div>
				</div>

				<!-- 9. 是否支持手动新增 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">是否支持手动新增：</div>
					<div class="tp-form-input-col">
						<div class="tp-radio-group">
							<label><input type="radio" name="can_add" value="1" <?php checked( $can_add, 1 ); ?>> 是</label>
							<label><input type="radio" name="can_add" value="0" <?php checked( $can_add, 0 ); ?>> 否</label>
						</div>
					</div>
				</div>

				<!-- 10. 属性排序 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">属性排序：</div>
					<div class="tp-form-input-col">
						<input type="number" name="sort" class="tp-input" value="<?php echo esc_attr( $sort ); ?>" style="width:160px;">
						<div class="tp-form-tip">排序级别最高的属性可单独上传属性图片</div>
					</div>
				</div>

				<!-- 提交动作区 (纯正 TradePro 品牌蓝，严禁使用浅绿色，严格全宽左对齐) -->
				<div class="tp-form-actions-bar">
					<button type="submit" name="tp_save_attr_submit" class="tp-btn-primary" style="height:42px; padding:0 36px; font-size:14px; font-weight:600; border-radius:6px;">
						提交
					</button>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=attrs' . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ) ); ?>" class="tp-btn-white" style="height:42px; padding:0 24px; font-size:14px; border-radius:6px; display:inline-flex; align-items:center;">
						取消返回
					</a>
				</div>
			</form>
		</div>
	</div>
	<?php
}

/**
 * 视图 5：添加 / 编辑结构化参数表单页
 */
function tp_render_param_form_view( $id = 0, $default_type_id = 0 ) {
	$is_edit = ( $id > 0 );
	$param   = null;
	if ( $is_edit ) {
		$all_params = tp_get_product_type_params();
		foreach ( $all_params as $p ) {
			if ( intval( $p['id'] ) === $id ) {
				$param = $p;
				break;
			}
		}
	}

	$types = tp_get_product_types();
	$name        = $param['name'] ?? '';
	$type_id     = isset( $param['type_id'] ) ? intval( $param['type_id'] ) : ( $default_type_id ?: ( $types[0]['id'] ?? 0 ) );
	$input_type  = $param['input_type'] ?? '单选参数';
	$values      = (array) ( $param['values'] ?? array() );
	$values_text = implode( "\n", $values );
	$sort        = intval( $param['sort'] ?? 1 );
	?>
	<div class="wrap tp-types-wrap">
		<!-- 顶部面包屑导航 -->
		<div class="tp-breadcrumbs-bar">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_products_library' ) ); ?>" class="tp-bc-item">
				<span class="dashicons dashicons-products" style="font-size:15px; width:15px; height:15px; line-height:15px;"></span> <?php _e( '商品中心', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types' ) ); ?>" class="tp-bc-item">
				<?php _e( '商品类型', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=params' . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ) ); ?>" class="tp-bc-item">
				<?php _e( '参数列表', 'tradepro' ); ?>
			</a>
			<span class="tp-bc-sep">/</span>
			<span class="tp-bc-current"><?php echo $is_edit ? '编辑参数' . ( ! empty( $name ) ? '：' . esc_html( $name ) : '' ) : '添加参数'; ?></span>
		</div>

		<?php if ( isset( $_GET['err'] ) ) : ?>
			<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 18px; border-radius:6px; margin-bottom:16px; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:8px;">
				<span class="dashicons dashicons-warning" style="color:#ef4444; font-size:18px; line-height:18px;"></span>
				<?php
				if ( 'duplicate_param_name' === $_GET['err'] ) echo '⚠️ 保存失败：该商品类型下已存在同名的参数名称，请修改后重试！';
				?>
			</div>
		<?php endif; ?>

		<!-- 全屏 100% 满宽表单卡片 -->
		<div class="tp-card">
			<div class="tp-card-header-bar">
				<div class="tp-card-header-title">
					📋 <?php echo $is_edit ? '编辑参数' : '添加参数'; ?>
				</div>
			</div>

			<form method="post" action="admin.php?page=tp_product_types">
				<?php wp_nonce_field( 'tp_save_param_nonce' ); ?>
				<input type="hidden" name="param_id" value="<?php echo $id; ?>">

				<!-- 1. 参数名称 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col"><span class="req">*</span>参数名称：</div>
					<div class="tp-form-input-col">
						<input type="text" name="param_name" class="tp-input" value="<?php echo esc_attr( $name ); ?>" required placeholder="如：上市年份 / 适用对象 / CPU型号 / 产地" style="width:100%;">
					</div>
				</div>

				<!-- 2. 商品类型 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">商品类型：</div>
					<div class="tp-form-input-col">
						<select name="type_id" class="tp-input" style="width:100%;">
							<option value="">请选择类型</option>
							<?php foreach ( $types as $t ) : ?>
								<option value="<?php echo $t['id']; ?>" <?php selected( $type_id, $t['id'] ); ?>><?php echo esc_html( $t['name'] ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>

				<!-- 3. 参数录入方式 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">参数录入方式：</div>
					<div class="tp-form-input-col">
						<div class="tp-radio-group">
							<label><input type="radio" name="input_type" value="单选参数" <?php checked( $input_type, '单选参数' ); ?>> 单选参数</label>
							<label><input type="radio" name="input_type" value="复选参数" <?php checked( $input_type, '复选参数' ); ?>> 复选参数</label>
							<label><input type="radio" name="input_type" value="手工录入" <?php checked( $input_type, '手工录入' ); ?>> 手工录入</label>
						</div>
					</div>
				</div>

				<!-- 4. 参数值可选值列表 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">参数可选值列表：</div>
					<div class="tp-form-input-col">
						<textarea name="values_raw" class="tp-input" placeholder="请输入可选参数值，每行一个可选值&#10;例如：&#10;2024年&#10;2025年&#10;2026年" style="width:100%; height:130px; font-size:13.5px; line-height:1.6; padding:10px 14px;"><?php echo esc_textarea( $values_text ); ?></textarea>
					</div>
				</div>

				<!-- 5. 参数排序 -->
				<div class="tp-form-group">
					<div class="tp-form-label-col">参数排序：</div>
					<div class="tp-form-input-col">
						<input type="number" name="sort" class="tp-input" value="<?php echo esc_attr( $sort ); ?>" style="width:160px;">
					</div>
				</div>

				<!-- 提交动作区 (纯正 TradePro 品牌蓝，全宽左对齐) -->
				<div class="tp-form-actions-bar">
					<button type="submit" name="tp_save_param_submit" class="tp-btn-primary" style="height:42px; padding:0 36px; font-size:14px; font-weight:600; border-radius:6px;">
						提交
					</button>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_product_types&action=params' . ( $type_id > 0 ? '&type_id=' . $type_id : '' ) ) ); ?>" class="tp-btn-white" style="height:42px; padding:0 24px; font-size:14px; border-radius:6px; display:inline-flex; align-items:center;">
						取消返回
					</a>
				</div>
			</form>
		</div>
	</div>
	<?php
}
