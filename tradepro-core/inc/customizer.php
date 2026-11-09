<?php
/**
 * TradePro 自定义器设置
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function tp_customize_register( $wp_customize ) {

	$wp_customize->add_panel( 'tp_theme', array(
		'title'    => __( 'TradePro 主题设置', 'tradepro' ),
		'priority' => 10,
	) );

	/* ---------- 联系方式 ---------- */
	$wp_customize->add_section( 'tp_contact', array(
		'title' => __( '联系方式', 'tradepro' ),
		'panel' => 'tp_theme',
	) );
	$contact_fields = array(
		'tp_phone'          => __( '电话(国际格式,+8613800138000)', 'tradepro' ),
		'tp_email'          => __( '联系邮箱', 'tradepro' ),
		'tp_whatsapp'       => __( 'WhatsApp 号码(数字,不含 + 号)', 'tradepro' ),
		'tp_inquiry_email'  => __( '订单/询盘收件邮箱(留空用管理员邮箱)', 'tradepro' ),
	);
	foreach ( $contact_fields as $key => $label ) {
		$wp_customize->add_setting( $key, array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $key, array( 'label' => $label, 'section' => 'tp_contact', 'type' => 'text' ) );
	}

	/* ---------- 商店设置 ---------- */
	$wp_customize->add_section( 'tp_shop', array(
		'title' => __( '商店设置', 'tradepro' ),
		'panel' => 'tp_theme',
	) );
	$wp_customize->add_setting( 'tp_currency', array( 'default' => '$', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'tp_currency', array( 'label' => __( '货币符号', 'tradepro' ), 'section' => 'tp_shop', 'type' => 'text' ) );
	$wp_customize->add_setting( 'tp_announce', array( 'default' => __( 'Free Shipping & GIFT with orders over $50', 'tradepro' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'tp_announce', array( 'label' => __( '顶部通告条文案', 'tradepro' ), 'section' => 'tp_shop', 'type' => 'text' ) );
	$wp_customize->add_setting( 'tp_search_ph', array( 'default' => __( 'Search products...', 'tradepro' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'tp_search_ph', array( 'label' => __( '搜索框占位文字', 'tradepro' ), 'section' => 'tp_shop', 'type' => 'text' ) );
	$wp_customize->add_setting( 'tp_archive_sub', array( 'default' => __( 'All products with fast worldwide shipping.', 'tradepro' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'tp_archive_sub', array( 'label' => __( '产品列表页副标题', 'tradepro' ), 'section' => 'tp_shop', 'type' => 'text' ) );

	/* ---------- 促销图标条 ---------- */
	$wp_customize->add_section( 'tp_benefits', array(
		'title' => __( '促销图标条(4个)', 'tradepro' ),
		'panel' => 'tp_theme',
	) );
	$benefits = array(
		'tp_benefit_1_t' => __( '图标 1 标题', 'tradepro' ),
		'tp_benefit_1_s' => __( '图标 1 副文案', 'tradepro' ),
		'tp_benefit_2_t' => __( '图标 2 标题', 'tradepro' ),
		'tp_benefit_2_s' => __( '图标 2 副文案', 'tradepro' ),
		'tp_benefit_3_t' => __( '图标 3 标题', 'tradepro' ),
		'tp_benefit_3_s' => __( '图标 3 副文案', 'tradepro' ),
		'tp_benefit_4_t' => __( '图标 4 标题', 'tradepro' ),
		'tp_benefit_4_s' => __( '图标 4 副文案', 'tradepro' ),
	);
	foreach ( $benefits as $key => $label ) {
		$wp_customize->add_setting( $key, array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $key, array( 'label' => $label, 'section' => 'tp_benefits', 'type' => 'text' ) );
	}

	/* ---------- 主轮播 ---------- */
	$wp_customize->add_section( 'tp_slides', array(
		'title' => __( '首页主轮播(最多3张)', 'tradepro' ),
		'panel' => 'tp_theme',
	) );
	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_setting( 'tp_slide_' . $i . '_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'tp_slide_' . $i . '_image', array(
			'label'   => sprintf( __( '轮播图 %d(建议 1200x520)', 'tradepro' ), $i ),
			'section' => 'tp_slides',
		) ) );
		$wp_customize->add_setting( 'tp_slide_' . $i . '_title', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'tp_slide_' . $i . '_title', array( 'label' => sprintf( __( '轮播图 %d 标题', 'tradepro' ), $i ), 'section' => 'tp_slides', 'type' => 'text' ) );
		$wp_customize->add_setting( 'tp_slide_' . $i . '_sub', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'tp_slide_' . $i . '_sub', array( 'label' => sprintf( __( '轮播图 %d 副标题', 'tradepro' ), $i ), 'section' => 'tp_slides', 'type' => 'text' ) );
		$wp_customize->add_setting( 'tp_slide_' . $i . '_link', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( 'tp_slide_' . $i . '_link', array( 'label' => sprintf( __( '轮播图 %d 链接', 'tradepro' ), $i ), 'section' => 'tp_slides', 'type' => 'url' ) );
	}

	/* ---------- 分类大图(2x2) ---------- */
	$wp_customize->add_section( 'tp_cat_tiles', array(
		'title' => __( '分类大图(4个)', 'tradepro' ),
		'panel' => 'tp_theme',
	) );
	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( 'tp_cat_tile_' . $i . '_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'tp_cat_tile_' . $i . '_image', array(
			'label'   => sprintf( __( '大图 %d(建议 880x440)', 'tradepro' ), $i ),
			'section' => 'tp_cat_tiles',
		) ) );
		$wp_customize->add_setting( 'tp_cat_tile_' . $i . '_title', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'tp_cat_tile_' . $i . '_title', array( 'label' => sprintf( __( '大图 %d 标题', 'tradepro' ), $i ), 'section' => 'tp_cat_tiles', 'type' => 'text' ) );
		$wp_customize->add_setting( 'tp_cat_tile_' . $i . '_link', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( 'tp_cat_tile_' . $i . '_link', array( 'label' => sprintf( __( '大图 %d 链接(分类页)', 'tradepro' ), $i ), 'section' => 'tp_cat_tiles', 'type' => 'url' ) );
	}

	/* ---------- 首页文案 ---------- */
	$wp_customize->add_section( 'tp_home', array(
		'title' => __( '首页文案', 'tradepro' ),
		'panel' => 'tp_theme',
	) );
	$home_texts = array(
		'tp_about_title'  => array( __( '品牌故事标题', 'tradepro' ), get_bloginfo( 'name' ) ),
		'tp_about_text'   => array( __( '品牌故事内容', 'tradepro' ), __( 'Welcome to our store. We offer premium products with fast worldwide shipping and professional customer service.', 'tradepro' ) ),
		'tp_footer_about' => array( __( '页脚公司简介', 'tradepro' ), get_bloginfo( 'description' ) ),
	);
	foreach ( $home_texts as $key => $cfg ) {
		$wp_customize->add_setting( $key, array( 'default' => $cfg[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $key, array( 'label' => $cfg[0], 'section' => 'tp_home', 'type' => 'text' ) );
	}
	$wp_customize->add_setting( 'tp_about_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'tp_about_image', array(
		'label'   => __( '品牌故事图片', 'tradepro' ),
		'section' => 'tp_home',
	) ) );

	/* ---------- 社交链接 ---------- */
	$wp_customize->add_section( 'tp_social', array(
		'title' => __( '社交链接', 'tradepro' ),
		'panel' => 'tp_theme',
	) );
	$socials = array(
		'tp_social_facebook'  => __( 'Facebook', 'tradepro' ),
		'tp_social_instagram' => __( 'Instagram', 'tradepro' ),
		'tp_social_pinterest' => __( 'Pinterest', 'tradepro' ),
		'tp_social_tiktok'    => __( 'TikTok', 'tradepro' ),
	);
	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting( $key, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( $key, array( 'label' => $label, 'section' => 'tp_social', 'type' => 'url' ) );
	}
}
add_action( 'customize_register', 'tp_customize_register' );

/**
 * 将轮播/大图设置组合成模板可用的数组
 */
function tp_slides_data() {
	$slides = array();
	for ( $i = 1; $i <= 3; $i++ ) {
		$img = get_theme_mod( 'tp_slide_' . $i . '_image' );
		if ( ! $img ) continue;
		$slides[] = array(
			'image' => $img,
			'title' => get_theme_mod( 'tp_slide_' . $i . '_title' ),
			'sub'   => get_theme_mod( 'tp_slide_' . $i . '_sub' ),
			'link'  => get_theme_mod( 'tp_slide_' . $i . '_link' ),
		);
	}
	return $slides;
}

function tp_cat_tiles_data() {
	$tiles = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$img = get_theme_mod( 'tp_cat_tile_' . $i . '_image' );
		if ( ! $img ) continue;
		$tiles[] = array(
			'image' => $img,
			'title' => get_theme_mod( 'tp_cat_tile_' . $i . '_title' ),
			'link'  => get_theme_mod( 'tp_cat_tile_' . $i . '_link' ),
		);
	}
	return $tiles;
}

/**
 * 分类图片字段(新建与编辑分类)
 */
function tp_cat_image_add_field() {
	?>
	<div class="form-field">
		<label for="tp_cat_image"><?php _e( '分类图片(圆图)', 'tradepro' ); ?></label>
		<input type="url" id="tp_cat_image" name="tp_cat_image" value="">
		<p class="description"><?php _e( '粘贴图片 URL，首页圆图网格使用(建议正方形)。', 'tradepro' ); ?></p>
	</div>
	<?php
}
add_action( 'pcategory_add_form_fields', 'tp_cat_image_add_field' );

function tp_cat_image_edit_field( $term ) {
	$term_id = is_object( $term ) ? $term->term_id : (int) $term;
	$img     = $term_id ? get_term_meta( $term_id, 'tp_cat_image', true ) : '';
	?>
	<tr class="form-field">
		<th scope="row"><label for="tp_cat_image"><?php _e( '分类图片(圆图)', 'tradepro' ); ?></label></th>
		<td>
			<input type="url" id="tp_cat_image" name="tp_cat_image" value="<?php echo esc_attr( $img ); ?>" class="regular-text">
			<p class="description"><?php _e( '粘贴图片 URL，首页圆图网格使用(建议正方形)。', 'tradepro' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'pcategory_edit_form_fields', 'tp_cat_image_edit_field' );

function tp_cat_image_save( $term_id ) {
	if ( isset( $_POST['tp_cat_image'] ) ) {
		$img = esc_url_raw( $_POST['tp_cat_image'] );
		if ( $img ) update_term_meta( $term_id, 'tp_cat_image', $img );
		else delete_term_meta( $term_id, 'tp_cat_image' );
	}
}
add_action( 'created_pcategory', 'tp_cat_image_save' );
add_action( 'edited_pcategory', 'tp_cat_image_save' );