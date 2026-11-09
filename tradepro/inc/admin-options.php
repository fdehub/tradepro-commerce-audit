<?php
/**
 * TradePro 三端独立控制与全站主题配色中台 (Theme Settings Hub)
 * 提供 12 大国际大牌色系（含黑白极简）、自定义调色板方案库、Web PC端、移动端 Web App、iPad 平板端的可视化控制
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * 注册后台【主题设置】菜单
 */
function tp_register_theme_options_admin_page() {
    $hook = add_menu_page(
        __( '主题设置', 'tradepro' ),
        __( '主题设置', 'tradepro' ),
        'manage_options',
        'tp_theme_options',
        'tp_render_theme_options_page',
        'dashicons-admin-customizer',
        25
    );
    add_action( "admin_print_scripts-{$hook}", function() {
        wp_enqueue_media();
    } );
}
add_action( 'admin_menu', 'tp_register_theme_options_admin_page' );

/**
 * 处理主题设置保存 (AJAX)
 */
function tp_ajax_save_theme_options() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( '无权限操作' );
    }
    check_ajax_referer( 'tp_options_verify', 'nonce' );

    $fields = array(
        // 🎨 主题色彩定制
        'tp_primary_color', 'tp_primary_text_color', 'tp_secondary_color', 'tp_accent_color', 'tp_price_color', 'tp_bg_color', 'tp_text_color', 'tp_bg_soft_color',

        // 全局基础
        'tp_currency', 'tp_site_mode', 'tp_enable_livechat',
        
        // 🖼️ 首页大图与专区分类配置 (Home Banners & Categories)
        'tp_home_modules_order',
        'tp_home_enable_top_banner', 'tp_home_top_banner_img', 'tp_home_top_banner_url',
        'tp_home_enable_hero', 'tp_home_hero_img', 'tp_home_hero_url',
        'tp_home_enable_flash_sales', 'tp_home_enable_brand_recommends',
        'tp_home_hero_r1_img', 'tp_home_hero_r1_url',
        'tp_home_hero_r2_img', 'tp_home_hero_r2_url',
        'tp_home_enable_3col', 'tp_home_3col_1_img', 'tp_home_3col_1_url',
        'tp_home_3col_2_img', 'tp_home_3col_2_url',
        'tp_home_3col_3_img', 'tp_home_3col_3_url',
        'tp_home_enable_4col', 'tp_home_4col_1_img', 'tp_home_4col_1_url',
        'tp_home_4col_2_img', 'tp_home_4col_2_url',
        'tp_home_4col_3_img', 'tp_home_4col_3_url',
        'tp_home_4col_4_img', 'tp_home_4col_4_url',
        'tp_home_enable_shop_cats',
        'tp_home_enable_hot', 'tp_home_enable_trending', 'tp_home_enable_new',
        'tp_home_enable_social', 'tp_home_social_title',
        'tp_home_cat_1_title', 'tp_home_cat_1_img', 'tp_home_cat_1_url',
        'tp_home_cat_2_title', 'tp_home_cat_2_img', 'tp_home_cat_2_url',
        'tp_home_cat_3_title', 'tp_home_cat_3_img', 'tp_home_cat_3_url',
        'tp_home_cat_4_title', 'tp_home_cat_4_img', 'tp_home_cat_4_url',
        'tp_home_cat_5_title', 'tp_home_cat_5_img', 'tp_home_cat_5_url',
        'tp_home_cat_6_title', 'tp_home_cat_6_img', 'tp_home_cat_6_url',
        'tp_home_cat_7_title', 'tp_home_cat_7_img', 'tp_home_cat_7_url',

        // 1. Web PC 桌面端
        'tp_announce', 'tp_desktop_logo_text', 'tp_desktop_slogan',
        'tp_search_ph', 'tp_desktop_sticky_nav', 'tp_desktop_hero_banner',
        'tp_desktop_hero_link', 'tp_desktop_grid_cols', 'tp_desktop_enable_ctl',
        'tp_sidebar_featured_title', 'tp_sidebar_trending_title',
        'tp_desktop_footer_phone', 'tp_desktop_footer_email', 'tp_desktop_footer_about',
        'tp_footer_col1_title', 'tp_footer_col2_title', 'tp_footer_col3_title',
        
        // 2. Mobile 移动端
        'tp_mobile_search_ph', 'tp_mobile_banner_img', 'tp_mobile_banner_title',
        'tp_mobile_banner_sub', 'tp_mobile_banner_tag', 'tp_mobile_banner_link',
        'tp_mobile_enable_video_btn', 'tp_mobile_enable_free_shipping_tag',
        'tp_m_nav_home_label', 'tp_m_nav_cat_label', 'tp_m_nav_community_label',
        'tp_m_nav_cart_label', 'tp_m_nav_user_label',
        
        // 3. iPad 平板端
        'tp_ipad_container_max_width', 'tp_ipad_grid_cols',
        'tp_ipad_touch_optimization', 'tp_ipad_center_action_bar',

        // 4. 💳 支付网关配置 (国内: 微信/支付宝; 国际: Stripe/PayPal; 线下: COD)
        'tp_pay_mode', 'tp_pay_default',
        'tp_pay_wechat_enable', 'tp_pay_wechat_appid', 'tp_pay_wechat_mchid', 'tp_pay_wechat_apiv3_key', 'tp_pay_wechat_serial_no', 'tp_pay_wechat_private_key',
        'tp_pay_alipay_enable', 'tp_pay_alipay_appid', 'tp_pay_alipay_private_key', 'tp_pay_alipay_public_key',
        'tp_pay_stripe_enable', 'tp_pay_stripe_pk', 'tp_pay_stripe_sk', 'tp_pay_stripe_webhook_secret',
        'tp_pay_paypal_enable', 'tp_pay_paypal_client_id', 'tp_pay_paypal_secret', 'tp_pay_paypal_mode',
        'tp_pay_cod_enable', 'tp_pay_cod_title', 'tp_pay_cod_desc'
    );


    foreach ( $fields as $f ) {
        if ( isset( $_POST[ $f ] ) ) {
            set_theme_mod( $f, stripslashes( $_POST[ $f ] ) );
            update_option( $f, stripslashes( $_POST[ $f ] ) ); // 双重持久化
        } else {
            remove_theme_mod( $f );
            delete_option( $f );
        }
    }

    wp_send_json_success( array( 'message' => '主题设置与色彩方案已成功保存并全端实时生效！' ) );
}
add_action( 'wp_ajax_tp_ajax_save_theme_options', 'tp_ajax_save_theme_options' );

/**
 * 处理自定义配色方案保存与删除 (AJAX)
 */
function tp_handle_custom_preset_action() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( 'Permission denied' );
    }
    check_ajax_referer( 'tp_options_verify', 'nonce' );

    $action_type = isset( $_POST['preset_action'] ) ? sanitize_text_field( $_POST['preset_action'] ) : '';
    $presets     = get_option( 'tp_custom_color_presets', array() );
    if ( ! is_array( $presets ) ) $presets = array();

    if ( $action_type === 'save' ) {
        $name      = sanitize_text_field( $_POST['preset_name'] );
        $primary   = sanitize_hex_color( $_POST['primary'] );
        $secondary = sanitize_hex_color( $_POST['secondary'] );
        $accent    = sanitize_hex_color( $_POST['accent'] );
        $price     = sanitize_hex_color( $_POST['price'] );

        if ( empty( $name ) ) $name = '自定义方案 ' . ( count( $presets ) + 1 );

        $presets[] = array(
            'id'        => 'preset_' . time() . '_' . wp_rand(100, 999),
            'name'      => $name,
            'primary'   => $primary ?: '#111111',
            'secondary' => $secondary ?: '#1f2937',
            'accent'    => $accent ?: '#e11d48',
            'price'     => $price ?: '#fbbf24',
        );
        update_option( 'tp_custom_color_presets', $presets );
        wp_send_json_success( array( 'presets' => $presets ) );
    } elseif ( $action_type === 'delete' ) {
        $id = sanitize_text_field( $_POST['preset_id'] );
        $presets = array_values( array_filter( $presets, function( $p ) use ( $id ) {
            return isset( $p['id'] ) && $p['id'] !== $id;
        } ) );
        update_option( 'tp_custom_color_presets', $presets );
        wp_send_json_success( array( 'presets' => $presets ) );
    }

    wp_send_json_error( 'Unknown action' );
}
add_action( 'wp_ajax_tp_custom_preset_action', 'tp_handle_custom_preset_action' );

/**
 * 主题设置页面渲染
 */
function tp_render_theme_options_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( __( '您没有权限访问此页面。', 'tradepro' ) );
    }

    // 🎨 读取色彩配置
    $primary_color              = tp_opt( 'tp_primary_color', '#111111' );
    $primary_text_color         = tp_opt( 'tp_primary_text_color', '#ffffff' );
    $secondary_color            = tp_opt( 'tp_secondary_color', '#ffffff' );
    $accent_color               = tp_opt( 'tp_accent_color', '#b91c1c' );
    $price_color                = tp_opt( 'tp_price_color', '#111111' );
    $bg_color                   = tp_opt( 'tp_bg_color', '#ffffff' );
    $text_color                 = tp_opt( 'tp_text_color', '#111827' );
    $bg_soft_color              = tp_opt( 'tp_bg_soft_color', '#f9fafb' );

    $custom_presets             = get_option( 'tp_custom_color_presets', array() );
    if ( ! is_array( $custom_presets ) ) $custom_presets = array();

    // 全局基础
    $currency                   = tp_opt( 'tp_currency', '$' );
    $enable_livechat            = tp_opt( 'tp_enable_livechat', '1' );

    // PC 桌面端
    $announce                   = tp_opt( 'tp_announce', '🌿 迎新特惠 · 全球工坊轻奢甄选 · 实付满 $99 尊享全球顺丰包邮' );
    $desktop_logo_text          = tp_opt( 'tp_desktop_logo_text', 'THE CITIZENRY' );
    $desktop_slogan             = tp_opt( 'tp_desktop_slogan', 'Artisan-Crafted Home Decor & Goods' );
    $search_ph                  = tp_opt( 'tp_search_ph', '探索极简原木家具、法国亚麻与手工陶艺...' );
    $desktop_sticky_nav         = tp_opt( 'tp_desktop_sticky_nav', '1' );
    $desktop_hero_banner        = tp_opt( 'tp_desktop_hero_banner', 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1920&q=80' );
    $desktop_grid_cols          = tp_opt( 'tp_desktop_grid_cols', '5' );
    $desktop_enable_ctl         = tp_opt( 'tp_desktop_enable_ctl', '1' );

    // 移动端
    $mobile_search_ph           = tp_opt( 'tp_mobile_search_ph', '探索极简家居、家纺与生活美学...' );
    $mobile_banner_img          = tp_opt( 'tp_mobile_banner_img', 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=800&q=80' );
    $mobile_banner_title        = tp_opt( 'tp_mobile_banner_title', 'SUMMER ARTISAN SALE · 全场满 $150 享额外 8 折' );
    $mobile_banner_tag          = tp_opt( 'tp_mobile_banner_tag', 'SEASON SPECIAL' );
    $m_nav_home_label           = tp_opt( 'tp_m_nav_home_label', '首页' );
    $m_nav_cat_label            = tp_opt( 'tp_m_nav_cat_label', '分类' );
    $m_nav_community_label      = tp_opt( 'tp_m_nav_community_label', '种草' );
    $m_nav_cart_label           = tp_opt( 'tp_m_nav_cart_label', '购物车' );
    $m_nav_user_label           = tp_opt( 'tp_m_nav_user_label', '我的' );

    // 🖼️ 首页大图与专区分类配置
    $home_enable_top_banner     = tp_opt( 'tp_home_enable_top_banner', '1' );
    $home_top_banner_img        = tp_opt( 'tp_home_top_banner_img', 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1920&q=80' );
    $home_top_banner_url        = tp_opt( 'tp_home_top_banner_url', tp_get_shop_url() );

    $home_enable_hero           = tp_opt( 'tp_home_enable_hero', '1' );
    $home_enable_flash_sales    = tp_opt( 'tp_home_enable_flash_sales', '1' );
    $home_enable_brand_recommends = tp_opt( 'tp_home_enable_brand_recommends', '1' );
    $home_hero_img              = tp_opt( 'tp_home_hero_img', 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1400&q=80' );
    $home_hero_url              = tp_opt( 'tp_home_hero_url', tp_category_url( 'minimalist-furniture' ) );
    $home_hero_r1_img           = tp_opt( 'tp_home_hero_r1_img', 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=700&q=80' );
    $home_hero_r1_url           = tp_opt( 'tp_home_hero_r1_url', tp_category_url( 'lighting-decor' ) );
    $home_hero_r2_img           = tp_opt( 'tp_home_hero_r2_img', 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=700&q=80' );
    $home_hero_r2_url           = tp_opt( 'tp_home_hero_r2_url', tp_category_url( 'ceramics-tableware' ) );

    $home_enable_3col           = tp_opt( 'tp_home_enable_3col', '1' );
    $home_3col_1_img            = tp_opt( 'tp_home_3col_1_img', 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=800&q=80' );
    $home_3col_1_url            = tp_opt( 'tp_home_3col_1_url', tp_category_url( 'home-textiles' ) );
    $home_3col_2_img            = tp_opt( 'tp_home_3col_2_img', 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=800&q=80' );
    $home_3col_2_url            = tp_opt( 'tp_home_3col_2_url', tp_category_url( 'minimalist-furniture' ) );
    $home_3col_3_img            = tp_opt( 'tp_home_3col_3_img', 'https://images.unsplash.com/photo-1618221469555-7f3ad97540d6?auto=format&fit=crop&w=800&q=80' );
    $home_3col_3_url            = tp_opt( 'tp_home_3col_3_url', tp_category_url( 'aroma-candles' ) );

    $home_enable_4col           = tp_opt( 'tp_home_enable_4col', '1' );
    $home_4col_1_img            = tp_opt( 'tp_home_4col_1_img', 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=800&q=80' );
    $home_4col_1_url            = tp_opt( 'tp_home_4col_1_url', tp_category_url( 'ceramics-tableware' ) );
    $home_4col_2_img            = tp_opt( 'tp_home_4col_2_img', 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80' );
    $home_4col_2_url            = tp_opt( 'tp_home_4col_2_url', tp_category_url( 'minimalist-furniture' ) );
    $home_4col_3_img            = tp_opt( 'tp_home_4col_3_img', 'https://images.unsplash.com/photo-1615873968403-89e068629265?auto=format&fit=crop&w=800&q=80' );
    $home_4col_3_url            = tp_opt( 'tp_home_4col_3_url', tp_category_url( 'home-textiles' ) );
    $home_4col_4_img            = tp_opt( 'tp_home_4col_4_img', 'https://images.unsplash.com/photo-1616046229478-9901c5536a45?auto=format&fit=crop&w=800&q=80' );
    $home_4col_4_url            = tp_opt( 'tp_home_4col_4_url', tp_category_url( 'lighting-decor' ) );

    $home_enable_social         = tp_opt( 'tp_home_enable_social', '1' );
    $home_social_title          = tp_opt( 'tp_home_social_title', '#OURHOMES 美学家居精选' );

    $home_enable_shop_cats      = tp_opt( 'tp_home_enable_shop_cats', '1' );
    $home_cat_1_title           = tp_opt( 'tp_home_cat_1_title', '居家香薰 & 蜡烛' );
    $home_cat_1_img             = tp_opt( 'tp_home_cat_1_img', 'https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=800&q=80' );
    $home_cat_1_url             = tp_opt( 'tp_home_cat_1_url', tp_category_url( 'aroma-candles' ) );

    $home_cat_2_title           = tp_opt( 'tp_home_cat_2_title', '手工陶艺 & 餐具' );
    $home_cat_2_img             = tp_opt( 'tp_home_cat_2_img', 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1000&q=80' );
    $home_cat_2_url             = tp_opt( 'tp_home_cat_2_url', tp_category_url( 'ceramics-tableware' ) );

    $home_cat_3_title           = tp_opt( 'tp_home_cat_3_title', '极简中古台灯' );
    $home_cat_3_img             = tp_opt( 'tp_home_cat_3_img', 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=1000&q=80' );
    $home_cat_3_url             = tp_opt( 'tp_home_cat_3_url', tp_category_url( 'lighting-decor' ) );

    $home_cat_4_title           = tp_opt( 'tp_home_cat_4_title', '棉麻纯素家纺' );
    $home_cat_4_img             = tp_opt( 'tp_home_cat_4_img', 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=600&q=80' );
    $home_cat_4_url             = tp_opt( 'tp_home_cat_4_url', tp_category_url( 'home-textiles' ) );

    $home_cat_5_title           = tp_opt( 'tp_home_cat_5_title', '桌面收纳美学' );
    $home_cat_5_img             = tp_opt( 'tp_home_cat_5_img', 'https://images.unsplash.com/photo-1544457070-4cd773b4d71e?auto=format&fit=crop&w=600&q=80' );
    $home_cat_5_url             = tp_opt( 'tp_home_cat_5_url', tp_category_url( 'minimalist-furniture' ) );

    $home_cat_6_title           = tp_opt( 'tp_home_cat_6_title', '手工皮具质感' );
    $home_cat_6_img             = tp_opt( 'tp_home_cat_6_img', 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=600&q=80' );
    $home_cat_6_url             = tp_opt( 'tp_home_cat_6_url', tp_category_url( 'lighting-decor' ) );

    $home_cat_7_title           = tp_opt( 'tp_home_cat_7_title', '天然绿植花器' );
    $home_cat_7_img             = tp_opt( 'tp_home_cat_7_img', 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?auto=format&fit=crop&w=600&q=80' );
    $home_cat_7_url             = tp_opt( 'tp_home_cat_7_url', tp_category_url( 'ceramics-tableware' ) );

    // 🔀 首页拖拽排版模块定义与当前排序
    $all_home_modules = array(
        'top_banner' => array(
            'title'       => '顶部通栏大促横幅',
            'desc'        => '全屏通栏展示活动主海报横幅',
            'badge'       => '大促横幅',
            'target_tab'  => 'tab-home-banners',
            'enabled_key' => 'tp_home_enable_top_banner',
        ),
        'hero_grid' => array(
            'title'       => '首屏 Hero 栅格 3 块主推大图',
            'desc'        => '左侧核心主轮播大图 + 右侧上下精选双图',
            'badge'       => 'Hero 矩阵',
            'target_tab'  => 'tab-home-banners',
            'enabled_key' => 'tp_home_enable_hero',
        ),
        'flash_sales' => array(
            'title'       => '限时秒杀专区 (Flash Deals)',
            'desc'        => '每日 5 场秒杀倒计时、限时直降爆款与抢购进度条',
            'badge'       => '限时秒杀',
            'target_tab'  => 'tab-home-banners',
            'enabled_key' => 'tp_home_enable_flash_sales',
        ),
        'brand_recommends' => array(
            'title'       => '品牌制造商直供专区 (Brand Direct)',
            'desc'        => '展示知名品牌代工厂、一线大牌质造直供',
            'badge'       => '品牌直供',
            'target_tab'  => 'tab-home-banners',
            'enabled_key' => 'tp_home_enable_brand_recommends',
        ),
        '3col_grid' => array(
            'title'       => '首页 3 列精选大图专区',
            'desc'        => '精选推荐、优选风格、灵感空间 3 列等宽橱窗',
            'badge'       => '3 列矩阵',
            'target_tab'  => 'tab-home-banners',
            'enabled_key' => 'tp_home_enable_3col',
        ),
        'hot_products' => array(
            'title'       => '猜你喜欢 (热门商品轮播)',
            'desc'        => '展示标注为 Hot 的爆款热卖商品横向滑动轮播',
            'badge'       => '商品轮播',
            'target_tab'  => 'tab-desktop',
            'enabled_key' => 'tp_home_enable_hot',
        ),
        '4col_grid' => array(
            'title'       => '首页 4 列大促优惠专区',
            'desc'        => '4 列促销矩阵大图专区',
            'badge'       => '4 列促销',
            'target_tab'  => 'tab-home-banners',
            'enabled_key' => 'tp_home_enable_4col',
        ),
        'shop_cats' => array(
            'title'       => '按分类选购 (Shop By Category - Masonry 7)',
            'desc'        => '7 大品类高低错落杂志式不规则瀑布流大图',
            'badge'       => '分类选购',
            'target_tab'  => 'tab-home-banners',
            'enabled_key' => 'tp_home_enable_shop_cats',
        ),
        'trending_products' => array(
            'title'       => '当季热卖 (热门商品轮播)',
            'desc'        => '当季推荐商品滑动卡片轮播',
            'badge'       => '商品轮播',
            'target_tab'  => 'tab-desktop',
            'enabled_key' => 'tp_home_enable_trending',
        ),
        'new_products' => array(
            'title'       => '什么是新的 (新品速递轮播)',
            'desc'        => '最新上架商品横向滑动轮播',
            'badge'       => '商品轮播',
            'target_tab'  => 'tab-desktop',
            'enabled_key' => 'tp_home_enable_new',
        ),
        'social_gallery' => array(
            'title'       => '社群生活秀场 (#OURHOMES 买家秀)',
            'desc'        => '8 张正方形极简生活美学多图画廊与社群互动展示',
            'badge'       => '社交秀场',
            'target_tab'  => 'tab-home-banners',
            'enabled_key' => 'tp_home_enable_social',
        ),
    );

    $raw_order = tp_opt( 'tp_home_modules_order', '' );
    $saved_order = array();
    if ( ! empty( $raw_order ) ) {
        $decoded = json_decode( $raw_order, true );
        if ( is_array( $decoded ) ) {
            $saved_order = $decoded;
        }
    }
    if ( empty( $saved_order ) ) {
        $saved_order = array_keys( $all_home_modules );
    } else {
        // 补全新增但未在旧 order 中的模块
        foreach ( array_keys( $all_home_modules ) as $m_key ) {
            if ( ! in_array( $m_key, $saved_order, true ) ) {
                $saved_order[] = $m_key;
            }
        }
    }


    $sidebar_featured_title     = tp_opt( 'tp_sidebar_featured_title', '特色精选 (FEATURED)' );
    $sidebar_trending_title     = tp_opt( 'tp_sidebar_trending_title', '热门趋势 (TRENDING)' );

    // 页尾配置
    $footer_col1_title          = tp_opt( 'tp_footer_col1_title', '我的账户' );
    $footer_col2_title          = tp_opt( 'tp_footer_col2_title', '客户服务' );
    $footer_col3_title          = tp_opt( 'tp_footer_col3_title', '关于我们' );

    $all_pcategories            = get_terms( array( 'taxonomy' => 'pcategory', 'hide_empty' => false ) );
    if ( is_wp_error( $all_pcategories ) || empty( $all_pcategories ) ) {
        $all_pcategories = array();
    }


    // iPad 平板端
    $ipad_max_width             = tp_opt( 'tp_ipad_container_max_width', '860' );
    $ipad_grid_cols             = tp_opt( 'tp_ipad_grid_cols', '3' );
    $ipad_touch_opt             = tp_opt( 'tp_ipad_touch_optimization', '1' );

    // 💳 支付网关变量
    $pay_mode                  = tp_opt( 'tp_pay_mode', 'mock' );
    $pay_default               = tp_opt( 'tp_pay_default', 'stripe' );
    $pay_wechat_enable         = tp_opt( 'tp_pay_wechat_enable', '1' );
    $pay_wechat_appid          = tp_opt( 'tp_pay_wechat_appid', '' );
    $pay_wechat_mchid          = tp_opt( 'tp_pay_wechat_mchid', '' );
    $pay_wechat_apiv3_key      = tp_opt( 'tp_pay_wechat_apiv3_key', '' );
    $pay_wechat_serial_no      = tp_opt( 'tp_pay_wechat_serial_no', '' );
    $pay_wechat_private_key    = tp_opt( 'tp_pay_wechat_private_key', '' );

    $pay_alipay_enable         = tp_opt( 'tp_pay_alipay_enable', '1' );
    $pay_alipay_appid          = tp_opt( 'tp_pay_alipay_appid', '' );
    $pay_alipay_private_key    = tp_opt( 'tp_pay_alipay_private_key', '' );
    $pay_alipay_public_key     = tp_opt( 'tp_pay_alipay_public_key', '' );

    $pay_stripe_enable         = tp_opt( 'tp_pay_stripe_enable', '1' );
    $pay_stripe_pk             = tp_opt( 'tp_pay_stripe_pk', '' );
    $pay_stripe_sk             = tp_opt( 'tp_pay_stripe_sk', '' );
    $pay_stripe_webhook_secret = tp_opt( 'tp_pay_stripe_webhook_secret', '' );

    $pay_paypal_enable         = tp_opt( 'tp_pay_paypal_enable', '0' );
    $pay_paypal_client_id      = tp_opt( 'tp_pay_paypal_client_id', '' );
    $pay_paypal_secret         = tp_opt( 'tp_pay_paypal_secret', '' );
    $pay_paypal_mode           = tp_opt( 'tp_pay_paypal_mode', 'sandbox' );

    $pay_cod_enable            = tp_opt( 'tp_pay_cod_enable', '0' );
    $pay_cod_title             = tp_opt( 'tp_pay_cod_title', '线下对公转账 / 货到付款' );
    $pay_cod_desc              = tp_opt( 'tp_pay_cod_desc', '下单后请在 24 小时内完成银行汇款，并在备注注明订单编号' );
    ?>

    <style>
        .tp-settings-wrap { margin: 20px 20px 0 0; display: flex; font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif; background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border-radius: 8px; overflow: hidden; min-height: 850px; }
        .tp-settings-sidebar { width: 240px; background: #1e293b; flex-shrink: 0; color: #fff; display: flex; flex-direction: column; }
        .tp-settings-header { padding: 24px 20px; font-size: 18px; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; gap: 12px; }
        .tp-settings-nav { list-style: none; margin: 0; padding: 12px 0; flex-grow: 1; }
        .tp-settings-nav li { margin: 0; }
        .tp-settings-nav li a { display: flex; align-items: center; gap: 10px; padding: 14px 20px; color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; border-left: 4px solid transparent; }
        .tp-settings-nav li a:hover { background: rgba(255,255,255,0.05); color: #fff; }
        .tp-settings-nav li.active a { background: #0f172a; color: #38bdf8; font-weight: 700; border-left-color: #38bdf8; }
        
        .tp-settings-content { flex-grow: 1; padding: 0; background: #f8fafc; display: flex; flex-direction: column; }
        .tp-settings-topbar { background: #fff; padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; position: sticky; top: 32px; z-index: 100; }
        .tp-settings-topbar h2 { margin: 0; font-size: 20px; font-weight: 700; color: #0f172a; }
        .tp-btn-primary { background: linear-gradient(135deg, #e11d48, #be123c); color: #fff; border: none; padding: 10px 26px; font-size: 14px; border-radius: 6px; cursor: pointer; font-weight: 700; transition: all 0.2s; box-shadow: 0 2px 10px rgba(225,29,72,0.3); display: flex; align-items: center; gap: 8px; }
        .tp-btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }
        
        .tp-tab-pane { display: none; padding: 32px; flex-grow: 1; }
        .tp-tab-pane.active { display: block; }
        .tp-card { background: #fff; padding: 24px 28px; border: 1px solid #e2e8f0; margin-bottom: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
        .tp-card-title { margin-top: 0; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9; margin-bottom: 20px; font-size: 16px; font-weight: 700; color: #0f172a; display: flex; align-items: center; justify-content: space-between; }
        
        .tp-form-group { margin-bottom: 22px; }
        .tp-form-group label { display: block; font-weight: 600; margin-bottom: 8px; color: #334155; font-size: 14px; }
        .tp-form-group input[type="text"], .tp-form-group input[type="url"], .tp-form-group input[type="number"], .tp-form-group select, .tp-form-group textarea { width: 100%; max-width: 640px; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; color: #0f172a; outline: none; transition: border-color 0.2s; }
        .tp-form-group input:focus, .tp-form-group select:focus, .tp-form-group textarea:focus { border-color: #e11d48; box-shadow: 0 0 0 3px rgba(225,29,72,0.1); }
        .tp-form-group .desc { font-size: 12px; color: #64748b; margin-top: 6px; display: block; line-height: 1.5; }
        
        .tp-badge-tag { display: inline-block; padding: 3px 8px; font-size: 11px; font-weight: 700; border-radius: 4px; }
        .tp-badge-colors { background: #fef08a; color: #854d0e; }
        .tp-badge-desktop { background: #e0f2fe; color: #0284c7; }
        .tp-badge-mobile { background: #ffe4e6; color: #e11d48; }
        .tp-badge-ipad { background: #f3e8ff; color: #9333ea; }
        
        .tp-switch-label { display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px; font-weight: 600; color: #334155; }
        .tp-switch-label input { width: 18px; height: 18px; cursor: pointer; accent-color: #e11d48; }
        
        /* 浮动 Toast 弹窗通知 */
        #tp-toast-notification {
            position: fixed;
            top: 50px;
            right: 40px;
            background: #0f172a;
            color: #fff;
            padding: 16px 24px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 999999;
            transform: translateY(-20px);
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            border-left: 5px solid #10b981;
        }
        #tp-toast-notification.show {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        /* 🎨 调色板预设卡片 */
        .tp-color-preset-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 14px; margin-bottom: 24px; }
        .tp-color-preset-card { border: 2px solid #e2e8f0; border-radius: 8px; padding: 12px 14px; cursor: pointer; transition: all 0.2s; background: #fff; position: relative; }
        .tp-color-preset-card:hover { border-color: #38bdf8; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
        .tp-color-bars { display: flex; height: 28px; border-radius: 4px; overflow: hidden; margin-bottom: 8px; box-shadow: inset 0 1px 2px rgba(0,0,0,0.1); }
        .tp-color-bar { flex: 1; height: 100%; }
        .tp-color-picker-row { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
        .tp-color-picker-row input[type="color"] { width: 48px; height: 40px; border: 1px solid #cbd5e1; border-radius: 6px; padding: 2px; cursor: pointer; background: #fff; }
        .tp-color-picker-row input[type="text"] { width: 140px; }

        /* ⭐ 自定义配色方案库卡片 */
        .tp-custom-preset-card { border: 2px dashed #94a3b8; border-radius: 8px; padding: 12px 14px; background: #f8fafc; position: relative; cursor: pointer; transition: all 0.2s; }
        .tp-custom-preset-card:hover { border-color: #0284c7; background: #fff; transform: translateY(-2px); }
        .tp-btn-del-preset { position: absolute; top: 6px; right: 6px; background: #fee2e2; color: #ef4444; border: none; border-radius: 4px; font-size: 11px; padding: 2px 6px; cursor: pointer; font-weight: bold; }
        .tp-btn-del-preset:hover { background: #ef4444; color: #fff; }
    </style>

    <!-- 浮动 Toast 弹窗提示 -->
    <div id="tp-toast-notification">
        <span style="font-size: 20px;">✅</span>
        <span id="tp-toast-message">主题设置已成功保存！</span>
    </div>

    <form id="tp-theme-options-form">
        <input type="hidden" name="tp_options_submit" value="1">
        
        <div class="tp-settings-wrap">
            <!-- 左侧导航 -->
            <div class="tp-settings-sidebar">
                <div class="tp-settings-header">
                    <span style="font-size: 22px;">⚙️</span>
                    <span>TradePro 主题设置</span>
                </div>
                <ul class="tp-settings-nav">
                    <li class="active"><a href="#tab-colors" onclick="switchThemeTab(event, 'tab-colors');">🎨 全站主题色彩定制</a></li>
                    <li><a href="#tab-home-layout" onclick="switchThemeTab(event, 'tab-home-layout');">🔀 首页模块拖拽排版</a></li>
                    <li><a href="#tab-home-banners" onclick="switchThemeTab(event, 'tab-home-banners');">🖼️ 首页大图与专区分类</a></li>
                    <li><a href="#tab-desktop" onclick="switchThemeTab(event, 'tab-desktop');">🖥️ Web 桌面端控制</a></li>
                    <li><a href="#tab-mobile" onclick="switchThemeTab(event, 'tab-mobile');">📱 移动端 (Web App) 控制</a></li>
                    <li><a href="#tab-ipad" onclick="switchThemeTab(event, 'tab-ipad');">📟 iPad 平板端控制</a></li>
                    <li><a href="#tab-payment" onclick="switchThemeTab(event, 'tab-payment');">💳 支付网关与密钥配置</a></li>
                    <li><a href="#tab-global" onclick="switchThemeTab(event, 'tab-global');">🌐 全端分流与全局开关</a></li>

                </ul>
                <div style="padding: 20px; font-size: 12px; color: #64748b; border-top: 1px solid rgba(255,255,255,0.05); margin-top: auto;">
                    <strong>TradePro 3-Tier Core</strong><br>
                    100% CSS Variables Engine
                </div>
            </div>

            <!-- 右侧设置面板 -->
            <div class="tp-settings-content">
                <div class="tp-settings-topbar">
                    <h2>主题可视化管理控制台</h2>
                    <div style="display: flex; gap: 12px; align-items: center;">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" style="font-size: 13px; color: #64748b; text-decoration: none;">🔍 访问网站首页</a>
                        <button type="button" id="tp-save-btn" onclick="saveAllThemeOptions();" class="tp-btn-primary">
                            <span>💾</span> <span>保存当前设置</span>
                        </button>
                    </div>
                </div>

                <!-- 0. 🎨 全站主题色彩定制 -->
                <div id="tab-colors" class="tp-tab-pane active">
                    
                    <!-- 12 大国际时尚大牌配色预设矩阵 (专业美学调色) -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <div>
                                <span class="tp-badge-tag tp-badge-colors">12 大大师级色系</span>
                                <span>国际大牌流行调色方案 (点击即可一键载入全套和谐配色)</span>
                            </div>
                        </div>
                        <div class="tp-color-preset-grid">
        <!-- 1. Minimalist White -->
        <div class="tp-color-preset-card" onclick="applyPreset('#000000', '#ffffff', '#dc2626', '#b91c1c', '#ffffff', '#111827', '#f9fafb', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#000000;"></div>
                <div class="tp-color-bar" style="background:#f9fafb;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">1. 极简纯白 (Minimalist)</div>
            <div style="font-size:11px; color:#64748b;">(干净通透白底电商)</div>
        </div>

        <!-- 2. Premium Slate -->
        <div class="tp-color-preset-card" onclick="applyPreset('#334155', '#f8fafc', '#0ea5e9', '#0f172a', '#f1f5f9', '#334155', '#ffffff', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#334155;"></div>
                <div class="tp-color-bar" style="background:#f1f5f9;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">2. 高级灰 (Premium Slate)</div>
            <div style="font-size:11px; color:#64748b;">(高级质感灰调)</div>
        </div>

        <!-- 3. Warm Milk Tea -->
        <div class="tp-color-preset-card" onclick="applyPreset('#9a7b4f', '#faf8f5', '#d97706', '#b45309', '#fdfbf7', '#4a3f35', '#f5f0e6', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#9a7b4f;"></div>
                <div class="tp-color-bar" style="background:#fdfbf7;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">3. 温柔奶茶 (Milk Tea)</div>
            <div style="font-size:11px; color:#64748b;">(日韩系暖色调)</div>
        </div>

        <!-- 4. Morandi Pink -->
        <div class="tp-color-preset-card" onclick="applyPreset('#e17055', '#fff0f5', '#ff7675', '#d63031', '#fffdfd', '#2d3436', '#fff0f5', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#e17055;"></div>
                <div class="tp-color-bar" style="background:#fffdfd;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">4. 莫兰迪粉 (Morandi Pink)</div>
            <div style="font-size:11px; color:#64748b;">(甜美清新少女系)</div>
        </div>

        <!-- 5. Klein Blue -->
        <div class="tp-color-preset-card" onclick="applyPreset('#002fa7', '#ffffff', '#ff0000', '#000000', '#f8f9fa', '#212529', '#ffffff', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#002fa7;"></div>
                <div class="tp-color-bar" style="background:#f8f9fa;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">5. 克莱因蓝 (Klein Blue)</div>
            <div style="font-size:11px; color:#64748b;">(艺术感高对比)</div>
        </div>

        <!-- 6. Nature Green -->
        <div class="tp-color-preset-card" onclick="applyPreset('#2d6a4f', '#f0fdec', '#fb8500', '#d00000', '#f8fff7', '#1b4332', '#ffffff', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#2d6a4f;"></div>
                <div class="tp-color-bar" style="background:#f8fff7;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">6. 自然森系 (Nature)</div>
            <div style="font-size:11px; color:#64748b;">(环保健康原生态)</div>
        </div>

        <!-- 7. Vibrant Orange -->
        <div class="tp-color-preset-card" onclick="applyPreset('#ff7e67', '#ffffff', '#ffbe0b', '#ff0054', '#fffaf9', '#3d405b', '#ffffff', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#ff7e67;"></div>
                <div class="tp-color-bar" style="background:#fffaf9;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">7. 活力橙 (Vibrant Orange)</div>
            <div style="font-size:11px; color:#64748b;">(年轻活泼运动系)</div>
        </div>

        <!-- 8. Lingerie Dark -->
        <div class="tp-color-preset-card" onclick="applyPreset('#e11d48', '#1f2937', '#f43f5e', '#ef4444', '#000000', '#ffffff', '#1a1a1a', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#e11d48;"></div>
                <div class="tp-color-bar" style="background:#000000;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">8. 诱惑午夜 (Midnight Rose)</div>
            <div style="font-size:11px; color:#64748b;">(原版情趣内衣黑)</div>
        </div>

        <!-- 9. Deep Sea -->
        <div class="tp-color-preset-card" onclick="applyPreset('#3b82f6', '#0f172a', '#10b981', '#60a5fa', '#020617', '#f1f5f9', '#1e293b', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#3b82f6;"></div>
                <div class="tp-color-bar" style="background:#020617;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">9. 深海暗蓝 (Deep Sea)</div>
            <div style="font-size:11px; color:#64748b;">(科技数码极客风)</div>
        </div>

        <!-- 10. Cyberpunk -->
        <div class="tp-color-preset-card" onclick="applyPreset('#ff003c', '#000000', '#00f0ff', '#fcee0a', '#000000', '#ffffff', '#111111', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#ff003c;"></div>
                <div class="tp-color-bar" style="background:#000000;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">10. 赛博朋克 (Cyberpunk)</div>
            <div style="font-size:11px; color:#64748b;">(霓虹高亮电竞风)</div>
        </div>

        <!-- 11. Lavender -->
        <div class="tp-color-preset-card" onclick="applyPreset('#8b5cf6', '#f5f3ff', '#ec4899', '#7c3aed', '#faf5ff', '#4c1d95', '#ffffff', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#8b5cf6;"></div>
                <div class="tp-color-bar" style="background:#faf5ff;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">11. 梦幻紫 (Lavender)</div>
            <div style="font-size:11px; color:#64748b;">(高级香氛美妆)</div>
        </div>

        <!-- 12. Coffee Latte -->
        <div class="tp-color-preset-card" onclick="applyPreset('#6f4e37', '#f5eedc', '#c89f7b', '#5c4033', '#faf8f5', '#3e2723', '#ffffff', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#6f4e37;"></div>
                <div class="tp-color-bar" style="background:#faf8f5;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">12. 咖啡拿铁 (Coffee)</div>
            <div style="font-size:11px; color:#64748b;">(复古手工皮具)</div>
        </div>

        <!-- 13. Aurora Teal -->
        <div class="tp-color-preset-card" onclick="applyPreset('#0d9488', '#f0fdfa', '#0ea5e9', '#0f766e', '#f8fafc', '#134e4a', '#ffffff', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#0d9488;"></div>
                <div class="tp-color-bar" style="background:#f8fafc;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">13. 极光青 (Aurora Teal)</div>
            <div style="font-size:11px; color:#64748b;">(现代简约医疗)</div>
        </div>

        <!-- 14. Sunset -->
        <div class="tp-color-preset-card" onclick="applyPreset('#f43f5e', '#fff1f2', '#f59e0b', '#e11d48', '#fffbfa', '#4c0519', '#ffffff', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#f43f5e;"></div>
                <div class="tp-color-bar" style="background:#fffbfa;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">14. 日落黄昏 (Sunset)</div>
            <div style="font-weight:400; font-size:11px; color:#64748b;">(美妆服饰高定)</div>
        </div>

        <!-- 15. Tech Silver -->
        <div class="tp-color-preset-card" onclick="applyPreset('#2563eb', '#ffffff', '#3b82f6', '#1d4ed8', '#f4f4f5', '#18181b', '#ffffff', '#ffffff');">
            <div class="tp-color-bars">
                <div class="tp-color-bar" style="background:#2563eb;"></div>
                <div class="tp-color-bar" style="background:#f4f4f5;"></div>
            </div>
            <div style="font-weight:700; font-size:13px; color:#0f172a;">15. 科技银 (Tech Silver)</div>
            <div style="font-size:11px; color:#64748b;">(3C数码家电)</div>
        </div>
        </div>
        </div>
<div class="tp-card">
                        <div class="tp-card-title">
                            <div>
                                <span class="tp-badge-tag" style="background:#dbeafe; color:#1d4ed8;">我的方案库</span>
                                <span>保存当前颜色为自定义方案</span>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <input type="text" id="custom_preset_name" placeholder="输入方案名称 (如: 我的盛夏大促)" style="width: 220px; font-size: 13px; padding: 6px 10px;">
                                <button type="button" class="button button-secondary" onclick="saveCustomPreset();" style="font-weight: 600;">⭐ 存入方案库</button>
                            </div>
                        </div>
                        
                        <div id="custom-presets-container" class="tp-color-preset-grid" style="margin-bottom: 0;">
                            <?php if ( ! empty( $custom_presets ) ) : ?>
                                <?php foreach ( $custom_presets as $cp ) : ?>
                                    <div class="tp-custom-preset-card" onclick="applyPreset('<?php echo esc_attr( $cp['primary'] ); ?>', '<?php echo esc_attr( $cp['secondary'] ); ?>', '<?php echo esc_attr( $cp['accent'] ); ?>', '<?php echo esc_attr( $cp['price'] ); ?>', '<?php echo esc_attr( isset($cp['bg']) ? $cp['bg'] : '' ); ?>', '<?php echo esc_attr( isset($cp['text']) ? $cp['text'] : '' ); ?>', '<?php echo esc_attr( isset($cp['bg_soft']) ? $cp['bg_soft'] : '' ); ?>');">
                                        <button type="button" class="tp-btn-del-preset" onclick="deleteCustomPreset(event, '<?php echo esc_attr( $cp['id'] ); ?>');" title="删除此方案">✕</button>
                                        <div class="tp-color-bars">
                                            <div class="tp-color-bar" style="background:<?php echo esc_attr( $cp['primary'] ); ?>;"></div>
                                            <div class="tp-color-bar" style="background:<?php echo esc_attr( $cp['secondary'] ); ?>;"></div>
                                        </div>
                                        <div style="font-weight:700; font-size:13px; color:#0f172a;"><?php echo esc_html( $cp['name'] ); ?></div>
                                        <div style="font-size:11px; color:#0284c7;">点击应用此方案</div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <div id="no-custom-presets-tip" style="grid-column: 1 / -1; padding: 20px; text-align: center; color: #94a3b8; font-size: 13px; background: #f8fafc; border-radius: 6px;">
                                    您尚未保存任何自定义配色。在下方调节色彩后，输入方案名点击【⭐ 存入方案库】即可永久保存随时调用！
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 🎨 精细取色器 -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span>🎨 精细色彩调色器 (HTML5 Color Picker & HEX 手动调配)</span>
                        </div>
                        
                        <div class="tp-form-group">
                            <label>主品牌色 (Primary Brand Color)</label>
                            <div class="tp-color-picker-row">
                                <input type="color" id="picker_primary" value="<?php echo esc_attr( $primary_color ); ?>" onchange="syncColorInput('picker_primary', 'input_primary');">
                                <input type="text" id="input_primary" name="tp_primary_color" value="<?php echo esc_attr( $primary_color ); ?>" onchange="syncColorPicker('input_primary', 'picker_primary');">
                                <span style="font-size:13px; color:#64748b;">应用范围：PC Logo/搜索栏背景、立即购买主按钮、高亮标签、移动端激活态 Tab 图标。</span>
                            </div>
                        </div>

                        <div class="tp-form-group">
                            <label>次级色 / 导航栏背景色 (Secondary Nav Color)</label>
                            <div class="tp-color-picker-row">
                                <input type="color" id="picker_secondary" value="<?php echo esc_attr( $secondary_color ); ?>" onchange="syncColorInput('picker_secondary', 'input_secondary');">
                                <input type="text" id="input_secondary" name="tp_secondary_color" value="<?php echo esc_attr( $secondary_color ); ?>" onchange="syncColorPicker('input_secondary', 'picker_secondary');">
                                <span style="font-size:13px; color:#64748b;">应用范围：桌面版分类文字吸顶导航条底色、深色过渡次要色。</span>
                            </div>
                        </div>

                        <div class="tp-form-group">
                            <label>强调色 / 秒杀促销徽章 (Accent / Sale Badge Color)</label>
                            <div class="tp-color-picker-row">
                                <input type="color" id="picker_accent" value="<?php echo esc_attr( $accent_color ); ?>" onchange="syncColorInput('picker_accent', 'input_accent');">
                                <input type="text" id="input_accent" name="tp_accent_color" value="<?php echo esc_attr( $accent_color ); ?>" onchange="syncColorPicker('input_accent', 'picker_accent');">
                                <span style="font-size:13px; color:#64748b;">应用范围：HOT 标签、限时秒杀倒计时条、限时折扣角标。</span>
                            </div>
                        </div>

                        <div class="tp-form-group">
                            <label>核心价格突出色 (Price Highlight Color)</label>
                            <div class="tp-color-picker-row">
                                <input type="color" id="picker_price" value="<?php echo esc_attr( $price_color ); ?>" onchange="syncColorInput('picker_price', 'input_price');">
                                <input type="text" id="input_price" name="tp_price_color" value="<?php echo esc_attr( $price_color ); ?>" onchange="syncColorPicker('input_price', 'picker_price');">
                                <span style="font-size:13px; color:#64748b;">应用范围：全站商品金额与优惠价格文字颜色（建议在暗黑背景下使用高对比度亮色如金色或纯白）。</span>
                            </div>
                        </div>

                        <div class="tp-form-group">
                            <label>全局页面背景色 (Global Background Color)</label>
                            <div class="tp-color-picker-row">
                                <input type="color" id="picker_bg" value="<?php echo esc_attr( $bg_color ); ?>" onchange="syncColorInput('picker_bg', 'input_bg');">
                                <input type="text" id="input_bg" name="tp_bg_color" value="<?php echo esc_attr( $bg_color ); ?>" onchange="syncColorPicker('input_bg', 'picker_bg');">
                                <span style="font-size:13px; color:#64748b;">应用范围：整个网站的底层大背景颜色。</span>
                            </div>
                        </div>

                        <div class="tp-form-group">
                            <label>全局次要背景/面板色 (Soft/Panel Background)</label>
                            <div class="tp-color-picker-row">
                                <input type="color" id="picker_bg_soft" value="<?php echo esc_attr( $bg_soft_color ); ?>" onchange="syncColorInput('picker_bg_soft', 'input_bg_soft');">
                                <input type="text" id="input_bg_soft" name="tp_bg_soft_color" value="<?php echo esc_attr( $bg_soft_color ); ?>" onchange="syncColorPicker('input_bg_soft', 'picker_bg_soft');">
                                <span style="font-size:13px; color:#64748b;">应用范围：商品详情描述面板、侧边栏面板、模块高亮底色。</span>
                            </div>
                        </div>

                        <div class="tp-form-group">
                            <label>全局通用文字颜色 (Global Text Color)</label>
                            <div class="tp-color-picker-row">
                                <input type="color" id="picker_text" value="<?php echo esc_attr( $text_color ); ?>" onchange="syncColorInput('picker_text', 'input_text');">
                                <input type="text" id="input_text" name="tp_text_color" value="<?php echo esc_attr( $text_color ); ?>" onchange="syncColorPicker('input_text', 'picker_text');">
                                <span style="font-size:13px; color:#64748b;">应用范围：全站通用描述性文字、标题文字。</span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- 0.3. 🔀 首页模块拖拽排版与独立开关 -->
                <div id="tab-home-layout" class="tp-tab-pane">
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <div>
                                <span class="tp-badge-tag tp-badge-desktop">自由编排</span>
                                <span>首页展示模块顺序与开关控制 (支持鼠标拖拽或按键微调)</span>
                            </div>
                            <div style="font-size: 13px; color: #64748b;">
                                💡 拖动左侧手柄或使用右侧【⬆ / ⬇】按钮即可调整首页板块排版顺序
                            </div>
                        </div>

                        <p style="margin: 0 0 16px 0; font-size: 13px; color: #475569; line-height: 1.6;">
                            您可以按需开启或隐藏任意板块，并自由调整它们在 PC 桌面端首页上的上下排列次序。调整后点击右上角<strong>【保存当前设置】</strong>即可全站实时生效。
                        </p>

                        <!-- 隐藏的排序数据，随表单一起提交 -->
                        <input type="hidden" id="tp_home_modules_order_input" name="tp_home_modules_order" value="<?php echo esc_attr( wp_json_encode( $saved_order ) ); ?>">

                        <!-- 拖拽列表容器 -->
                        <div id="tp-modules-sortable-list" style="display: flex; flex-direction: column; gap: 10px;">
                            <?php foreach ( $saved_order as $idx => $m_key ) : 
                                if ( ! isset( $all_home_modules[ $m_key ] ) ) continue;
                                $mod_info = $all_home_modules[ $m_key ];
                                $is_enabled = tp_opt( $mod_info['enabled_key'], '1' ) === '1';
                            ?>
                                <div class="tp-module-sort-item" data-module-id="<?php echo esc_attr( $m_key ); ?>" draggable="true" style="display: flex; align-items: center; justify-content: space-between; background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.03); transition: all 0.2s; cursor: grab;">
                                    <div style="display: flex; align-items: center; gap: 14px;">
                                        <!-- 拖拽手柄 -->
                                        <span class="tp-drag-handle" style="font-size: 18px; color: #94a3b8; cursor: grab; user-select: none;">☰</span>
                                        <span class="tp-badge-tag tp-badge-colors" style="font-size: 11px; padding: 3px 8px;"><?php echo esc_html( $mod_info['badge'] ); ?></span>
                                        <div>
                                            <div style="font-weight: 700; font-size: 14px; color: #0f172a; margin-bottom: 2px;">
                                                <?php echo esc_html( $mod_info['title'] ); ?>
                                            </div>
                                            <div style="font-size: 12px; color: #64748b;">
                                                <?php echo esc_html( $mod_info['desc'] ); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div style="display: flex; align-items: center; gap: 16px;">
                                        <a href="#<?php echo esc_attr( $mod_info['target_tab'] ); ?>" onclick="switchThemeTab(event, '<?php echo esc_js( $mod_info['target_tab'] ); ?>');" style="font-size: 12px; color: #0284c7; text-decoration: none; padding: 4px 8px; border-radius: 4px; background: #f0f9ff;">
                                            ⚙️ 编辑内容 &rsaquo;
                                        </a>

                                        <!-- 独立开关 -->
                                        <label style="display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; cursor: pointer; user-select: none;">
                                            <input type="checkbox" name="<?php echo esc_attr( $mod_info['enabled_key'] ); ?>" value="1" <?php checked( $is_enabled ); ?> style="accent-color: #e11d48; width: 16px; height: 16px;" onchange="updateSortItemVisual(this);">
                                            <span class="tp-enable-label" style="<?php echo $is_enabled ? 'color:#15803d;' : 'color:#94a3b8;'; ?>"><?php echo $is_enabled ? '已开启' : '已隐藏'; ?></span>
                                        </label>

                                        <!-- 移动按钮 -->
                                        <div style="display: flex; gap: 4px;">
                                            <button type="button" class="button button-small" onclick="moveModuleUp(this);" title="向上移动" style="padding: 2px 8px; height: 26px; line-height: 22px;">▲</button>
                                            <button type="button" class="button button-small" onclick="moveModuleDown(this);" title="向下移动" style="padding: 2px 8px; height: 26px; line-height: 22px;">▼</button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div style="margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px;">
                            <button type="button" class="button" onclick="resetModulesOrder();" style="color: #64748b;">🔄 恢复默认官方顺序</button>
                            <button type="button" class="button button-primary" onclick="saveAllThemeOptions();">💾 保存当前排版与开关</button>
                        </div>
                    </div>
                </div>

                <!-- 0.5. 🖼️ 首页大图与专区分类配置 -->
                <div id="tab-home-banners" class="tp-tab-pane">
                    
                    <!-- 1. 顶部通栏大促横幅 -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <div>
                                <span class="tp-badge-tag tp-badge-desktop">通栏大图</span>
                                <span>1. 首页最顶部通栏大促横幅 (Top Announcement Banner)</span>
                            </div>
                            <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer; user-select:none;">
                                <input type="checkbox" name="tp_home_enable_top_banner" value="1" <?php checked( $home_enable_top_banner, '1' ); ?> style="accent-color:#e11d48; width:16px; height:16px;">
                                <span>开启此横幅展示</span>
                            </label>
                        </div>
                        <div class="tp-form-group">
                            <label>横幅图片 URL (建议尺寸 1920x80px 或 1920x100px)</label>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <input type="url" id="tp_home_top_banner_img" name="tp_home_top_banner_img" value="<?php echo esc_attr( $home_top_banner_img ); ?>" style="flex: 1;">
                                <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_top_banner_img');" style="white-space: nowrap;">📷 媒体库选择</button>
                            </div>
                        </div>
                        <div class="tp-form-group">
                            <label>点击跳转目标 (可直接输入链接，或从右侧下拉框快速指定分类)</label>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <input type="url" id="tp_home_top_banner_url" name="tp_home_top_banner_url" value="<?php echo esc_attr( $home_top_banner_url ); ?>" style="flex: 1;" placeholder="https://...">
                                <select style="width: 200px; font-size: 13px;" onchange="if(this.value){ document.getElementById('tp_home_top_banner_url').value = this.value; }">
                                    <option value="">⚡ 快速指定分类...</option>
                                    <?php foreach ( $all_pcategories as $cat ) : ?>
                                        <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?> (<?php echo esc_html( $cat->slug ); ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Hero 栅格主推轮播/主图区 (左大图 + 右上小图 + 右下小图) -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <div>
                                <span class="tp-badge-tag tp-badge-colors">Hero 栅格</span>
                                <span>2. 首页核心首屏 3 块主推大图 (左侧主轮播大图 + 右侧双小图)</span>
                            </div>
                            <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer; user-select:none;">
                                <input type="checkbox" name="tp_home_enable_hero" value="1" <?php checked( $home_enable_hero, '1' ); ?> style="accent-color:#e11d48; width:16px; height:16px;">
                                <span>开启此专区展示</span>
                            </label>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 20px;">
                            <!-- 左侧主轮播大图 -->
                            <div style="background: #f8fafc; padding: 16px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <h4 style="margin: 0 0 12px 0; color: #0f172a; font-size: 14px;">🖼️ 左侧主轮播大图 (Main Hero Slide)</h4>
                                <div class="tp-form-group">
                                    <label>图片 URL (建议尺寸 1280x600px)</label>
                                    <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 10px;">
                                        <input type="url" id="tp_home_hero_img" name="tp_home_hero_img" value="<?php echo esc_attr( $home_hero_img ); ?>" style="flex: 1;">
                                        <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_hero_img');">📷 媒体库</button>
                                    </div>
                                </div>
                                <div class="tp-form-group">
                                    <label>点击跳转目标</label>
                                    <div style="display: flex; gap: 8px; align-items: center;">
                                        <input type="url" id="tp_home_hero_url" name="tp_home_hero_url" value="<?php echo esc_attr( $home_hero_url ); ?>" style="flex: 1;">
                                        <select style="width: 160px; font-size: 12px;" onchange="if(this.value){ document.getElementById('tp_home_hero_url').value = this.value; }">
                                            <option value="">⚡ 指定分类...</option>
                                            <?php foreach ( $all_pcategories as $cat ) : ?>
                                                <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- 右侧上下两张图 -->
                            <div style="display: flex; flex-direction: column; gap: 16px;">
                                <!-- 右上小图 -->
                                <div style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                    <h4 style="margin: 0 0 10px 0; color: #0f172a; font-size: 13px;">🎁 右上精选图 (Top Right Banner)</h4>
                                    <div style="display: flex; gap: 8px; margin-bottom: 8px;">
                                        <input type="url" id="tp_home_hero_r1_img" name="tp_home_hero_r1_img" value="<?php echo esc_attr( $home_hero_r1_img ); ?>" style="flex: 1;" placeholder="图片 URL">
                                        <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_hero_r1_img');">📷</button>
                                    </div>
                                    <div style="display: flex; gap: 8px;">
                                        <input type="url" id="tp_home_hero_r1_url" name="tp_home_hero_r1_url" value="<?php echo esc_attr( $home_hero_r1_url ); ?>" style="flex: 1;" placeholder="跳转链接">
                                        <select style="width: 140px; font-size: 12px;" onchange="if(this.value){ document.getElementById('tp_home_hero_r1_url').value = this.value; }">
                                            <option value="">⚡ 指定分类...</option>
                                            <?php foreach ( $all_pcategories as $cat ) : ?>
                                                <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- 右下小图 -->
                                <div style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                    <h4 style="margin: 0 0 10px 0; color: #0f172a; font-size: 13px;">✨ 右下上新图 (Bottom Right Banner)</h4>
                                    <div style="display: flex; gap: 8px; margin-bottom: 8px;">
                                        <input type="url" id="tp_home_hero_r2_img" name="tp_home_hero_r2_img" value="<?php echo esc_attr( $home_hero_r2_img ); ?>" style="flex: 1;" placeholder="图片 URL">
                                        <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_hero_r2_img');">📷</button>
                                    </div>
                                    <div style="display: flex; gap: 8px;">
                                        <input type="url" id="tp_home_hero_r2_url" name="tp_home_hero_r2_url" value="<?php echo esc_attr( $home_hero_r2_url ); ?>" style="flex: 1;" placeholder="跳转链接">
                                        <select style="width: 140px; font-size: 12px;" onchange="if(this.value){ document.getElementById('tp_home_hero_r2_url').value = this.value; }">
                                            <option value="">⚡ 指定分类...</option>
                                            <?php foreach ( $all_pcategories as $cat ) : ?>
                                                <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2.5 限时秒杀专区全局控制 -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <div>
                                <span class="tp-badge-tag tp-badge-colors" style="background:#eff6ff; color:#2563eb;">⚡ 秒杀专区</span>
                                <span>首页「限时秒杀 · Flash Deals」专区全域展示开关</span>
                            </div>
                            <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer; user-select:none;">
                                <input type="checkbox" name="tp_home_enable_flash_sales" value="1" <?php checked( $home_enable_flash_sales, '1' ); ?> style="accent-color:#2563eb; width:16px; height:16px;">
                                <span>开启此专区展示</span>
                            </label>
                        </div>
                        <div style="font-size:13px; color:#64748b; line-height:1.6;">
                            开启后将在 PC 桌面端、iPad 平板端与 Web App 移动端商城首页展示每日 5 场秒杀倒计时轴、限量抢购进度条与直降特惠卡片。具体场次与秒杀单品请在 <a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_promotions' ) ); ?>" style="color:#2563eb; font-weight:600;">促销 -> 秒杀专区</a> 统一管理与配置。
                        </div>
                    </div>

                    <!-- 2.6 品牌制造商直供全局控制 -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <div>
                                <span class="tp-badge-tag tp-badge-colors" style="background:#eff6ff; color:#2563eb;">🏛️ 品牌直供</span>
                                <span>首页「品牌制造商直供 · Brand Direct」专区全域展示开关</span>
                            </div>
                            <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer; user-select:none;">
                                <input type="checkbox" name="tp_home_enable_brand_recommends" value="1" <?php checked( $home_enable_brand_recommends, '1' ); ?> style="accent-color:#2563eb; width:16px; height:16px;">
                                <span>开启此专区展示</span>
                            </label>
                        </div>
                        <div style="font-size:13px; color:#64748b; line-height:1.6;">
                            开启后将在商城首页展示一线大牌制造商直采商品卡片（工厂价直出、去溢价）。具体推荐品牌与排序请在 <a href="<?php echo esc_url( admin_url( 'admin.php?page=tp_home_recommends' ) ); ?>" style="color:#2563eb; font-weight:600;">促销 -> 首页推荐</a> 统一勾选。
                        </div>
                    </div>

                    <!-- 3. 首页 3 列精选专区大图 -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <div>
                                <span class="tp-badge-tag tp-badge-desktop">3 列矩阵</span>
                                <span>3. 首页 3 列特色精选专区 (3-Column Featured Grid)</span>
                            </div>
                            <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer; user-select:none;">
                                <input type="checkbox" name="tp_home_enable_3col" value="1" <?php checked( $home_enable_3col, '1' ); ?> style="accent-color:#e11d48; width:16px; height:16px;">
                                <span>开启此专区展示</span>
                            </label>
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
                            <!-- 图 1: 热销爆款 -->
                            <div style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <h4 style="margin: 0 0 8px 0; font-size: 13px;">🔥 专区 1 (精选推荐)</h4>
                                <div style="display: flex; gap: 6px; margin-bottom: 8px;">
                                    <input type="url" id="tp_home_3col_1_img" name="tp_home_3col_1_img" value="<?php echo esc_attr( $home_3col_1_img ); ?>" style="flex: 1;" placeholder="图片 URL">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_3col_1_img');">📷</button>
                                </div>
                                <div style="display: flex; gap: 6px;">
                                    <input type="url" id="tp_home_3col_1_url" name="tp_home_3col_1_url" value="<?php echo esc_attr( $home_3col_1_url ); ?>" style="flex: 1;" placeholder="跳转链接">
                                    <select style="width: 110px; font-size: 11px;" onchange="if(this.value){ document.getElementById('tp_home_3col_1_url').value = this.value; }">
                                        <option value="">⚡ 分类...</option>
                                        <?php foreach ( $all_pcategories as $cat ) : ?>
                                            <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- 图 2: 优选风格 -->
                            <div style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <h4 style="margin: 0 0 8px 0; font-size: 13px;">🌿 专区 2 (优选风格)</h4>
                                <div style="display: flex; gap: 6px; margin-bottom: 8px;">
                                    <input type="url" id="tp_home_3col_2_img" name="tp_home_3col_2_img" value="<?php echo esc_attr( $home_3col_2_img ); ?>" style="flex: 1;" placeholder="图片 URL">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_3col_2_img');">📷</button>
                                </div>
                                <div style="display: flex; gap: 6px;">
                                    <input type="url" id="tp_home_3col_2_url" name="tp_home_3col_2_url" value="<?php echo esc_attr( $home_3col_2_url ); ?>" style="flex: 1;" placeholder="跳转链接">
                                    <select style="width: 110px; font-size: 11px;" onchange="if(this.value){ document.getElementById('tp_home_3col_2_url').value = this.value; }">
                                        <option value="">⚡ 分类...</option>
                                        <?php foreach ( $all_pcategories as $cat ) : ?>
                                            <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- 图 3: 灵感空间 -->
                            <div style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <h4 style="margin: 0 0 8px 0; font-size: 13px;">💎 专区 3 (灵感空间)</h4>
                                <div style="display: flex; gap: 6px; margin-bottom: 8px;">
                                    <input type="url" id="tp_home_3col_3_img" name="tp_home_3col_3_img" value="<?php echo esc_attr( $home_3col_3_img ); ?>" style="flex: 1;" placeholder="图片 URL">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_3col_3_img');">📷</button>
                                </div>
                                <div style="display: flex; gap: 6px;">
                                    <input type="url" id="tp_home_3col_3_url" name="tp_home_3col_3_url" value="<?php echo esc_attr( $home_3col_3_url ); ?>" style="flex: 1;" placeholder="跳转链接">
                                    <select style="width: 110px; font-size: 11px;" onchange="if(this.value){ document.getElementById('tp_home_3col_3_url').value = this.value; }">
                                        <option value="">⚡ 分类...</option>
                                        <?php foreach ( $all_pcategories as $cat ) : ?>
                                            <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. 首页 4 列大促优惠专区 -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <div>
                                <span class="tp-badge-tag tp-badge-desktop">4 列矩阵</span>
                                <span>4. 首页 4 列促销大图专区 (4-Column Deals Grid)</span>
                            </div>
                            <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer; user-select:none;">
                                <input type="checkbox" name="tp_home_enable_4col" value="1" <?php checked( $home_enable_4col, '1' ); ?> style="accent-color:#e11d48; width:16px; height:16px;">
                                <span>开启此专区展示</span>
                            </label>
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px;">
                            <!-- 促销 1: 陶艺餐具 -->
                            <div style="background: #f8fafc; padding: 12px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <h4 style="margin: 0 0 6px 0; font-size: 12px;">🏺 促销 1 (手工陶艺)</h4>
                                <div style="display: flex; gap: 4px; margin-bottom: 6px;">
                                    <input type="url" id="tp_home_4col_1_img" name="tp_home_4col_1_img" value="<?php echo esc_attr( $home_4col_1_img ); ?>" style="flex: 1;" placeholder="图片 URL">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_4col_1_img');">📷</button>
                                </div>
                                <div style="display: flex; gap: 4px;">
                                    <input type="url" id="tp_home_4col_1_url" name="tp_home_4col_1_url" value="<?php echo esc_attr( $home_4col_1_url ); ?>" style="flex: 1;" placeholder="跳转链接">
                                    <select style="width: 90px; font-size: 11px;" onchange="if(this.value){ document.getElementById('tp_home_4col_1_url').value = this.value; }">
                                        <option value="">⚡ 分类...</option>
                                        <?php foreach ( $all_pcategories as $cat ) : ?>
                                            <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- 促销 2: 原木家具 -->
                            <div style="background: #f8fafc; padding: 12px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <h4 style="margin: 0 0 6px 0; font-size: 12px;">🪑 促销 2 (极简家具)</h4>
                                <div style="display: flex; gap: 4px; margin-bottom: 6px;">
                                    <input type="url" id="tp_home_4col_2_img" name="tp_home_4col_2_img" value="<?php echo esc_attr( $home_4col_2_img ); ?>" style="flex: 1;" placeholder="图片 URL">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_4col_2_img');">📷</button>
                                </div>
                                <div style="display: flex; gap: 4px;">
                                    <input type="url" id="tp_home_4col_2_url" name="tp_home_4col_2_url" value="<?php echo esc_attr( $home_4col_2_url ); ?>" style="flex: 1;" placeholder="跳转链接">
                                    <select style="width: 90px; font-size: 11px;" onchange="if(this.value){ document.getElementById('tp_home_4col_2_url').value = this.value; }">
                                        <option value="">⚡ 分类...</option>
                                        <?php foreach ( $all_pcategories as $cat ) : ?>
                                            <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- 促销 3: 软装家纺 -->
                            <div style="background: #f8fafc; padding: 12px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <h4 style="margin: 0 0 6px 0; font-size: 12px;">🧵 促销 3 (轻奢家纺)</h4>
                                <div style="display: flex; gap: 4px; margin-bottom: 6px;">
                                    <input type="url" id="tp_home_4col_3_img" name="tp_home_4col_3_img" value="<?php echo esc_attr( $home_4col_3_img ); ?>" style="flex: 1;" placeholder="图片 URL">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_4col_3_img');">📷</button>
                                </div>
                                <div style="display: flex; gap: 4px;">
                                    <input type="url" id="tp_home_4col_3_url" name="tp_home_4col_3_url" value="<?php echo esc_attr( $home_4col_3_url ); ?>" style="flex: 1;" placeholder="跳转链接">
                                    <select style="width: 90px; font-size: 11px;" onchange="if(this.value){ document.getElementById('tp_home_4col_3_url').value = this.value; }">
                                        <option value="">⚡ 分类...</option>
                                        <?php foreach ( $all_pcategories as $cat ) : ?>
                                            <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- 促销 4: 艺术灯具 -->
                            <div style="background: #f8fafc; padding: 12px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <h4 style="margin: 0 0 6px 0; font-size: 12px;">💡 促销 4 (极简灯具)</h4>
                                <div style="display: flex; gap: 4px; margin-bottom: 6px;">
                                    <input type="url" id="tp_home_4col_4_img" name="tp_home_4col_4_img" value="<?php echo esc_attr( $home_4col_4_img ); ?>" style="flex: 1;" placeholder="图片 URL">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_4col_4_img');">📷</button>
                                </div>
                                <div style="display: flex; gap: 4px;">
                                    <input type="url" id="tp_home_4col_4_url" name="tp_home_4col_4_url" value="<?php echo esc_attr( $home_4col_4_url ); ?>" style="flex: 1;" placeholder="跳转链接">
                                    <select style="width: 90px; font-size: 11px;" onchange="if(this.value){ document.getElementById('tp_home_4col_4_url').value = this.value; }">
                                        <option value="">⚡ 分类...</option>
                                        <?php foreach ( $all_pcategories as $cat ) : ?>
                                            <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 5. 首页【按分类选购】7 大图文专区 (Masonry) -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <div>
                                <span class="tp-badge-tag tp-badge-colors">分类选购</span>
                                <span>5. 首页【按分类选购】7 大图文专区 (Shop By Category - Masonry)</span>
                            </div>
                            <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer; user-select:none;">
                                <input type="checkbox" name="tp_home_enable_shop_cats" value="1" <?php checked( $home_enable_shop_cats, '1' ); ?> style="accent-color:#e11d48; width:16px; height:16px;">
                                <span>开启此专区展示</span>
                            </label>
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
                            <!-- 分类专区 1 -->
                            <div style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">分类 1 标题</label>
                                <input type="text" name="tp_home_cat_1_title" value="<?php echo esc_attr( $home_cat_1_title ); ?>" style="width:100%; margin-bottom:8px;">
                                
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">图片 URL</label>
                                <div style="display: flex; gap: 4px; margin-bottom: 8px;">
                                    <input type="url" id="tp_home_cat_1_img" name="tp_home_cat_1_img" value="<?php echo esc_attr( $home_cat_1_img ); ?>" style="flex: 1;">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_cat_1_img');">📷</button>
                                </div>
                                
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">跳转分类/链接</label>
                                <div style="display: flex; gap: 4px;">
                                    <input type="url" id="tp_home_cat_1_url" name="tp_home_cat_1_url" value="<?php echo esc_attr( $home_cat_1_url ); ?>" style="flex: 1;">
                                    <select style="width: 90px; font-size: 11px;" onchange="if(this.value){ document.getElementById('tp_home_cat_1_url').value = this.value; }">
                                        <option value="">⚡ 分类...</option>
                                        <?php foreach ( $all_pcategories as $cat ) : ?>
                                            <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- 分类专区 2 -->
                            <div style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">分类 2 标题</label>
                                <input type="text" name="tp_home_cat_2_title" value="<?php echo esc_attr( $home_cat_2_title ); ?>" style="width:100%; margin-bottom:8px;">
                                
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">图片 URL</label>
                                <div style="display: flex; gap: 4px; margin-bottom: 8px;">
                                    <input type="url" id="tp_home_cat_2_img" name="tp_home_cat_2_img" value="<?php echo esc_attr( $home_cat_2_img ); ?>" style="flex: 1;">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_cat_2_img');">📷</button>
                                </div>
                                
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">跳转分类/链接</label>
                                <div style="display: flex; gap: 4px;">
                                    <input type="url" id="tp_home_cat_2_url" name="tp_home_cat_2_url" value="<?php echo esc_attr( $home_cat_2_url ); ?>" style="flex: 1;">
                                    <select style="width: 90px; font-size: 11px;" onchange="if(this.value){ document.getElementById('tp_home_cat_2_url').value = this.value; }">
                                        <option value="">⚡ 分类...</option>
                                        <?php foreach ( $all_pcategories as $cat ) : ?>
                                            <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- 分类专区 3 -->
                            <div style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">分类 3 标题</label>
                                <input type="text" name="tp_home_cat_3_title" value="<?php echo esc_attr( $home_cat_3_title ); ?>" style="width:100%; margin-bottom:8px;">
                                
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">图片 URL</label>
                                <div style="display: flex; gap: 4px; margin-bottom: 8px;">
                                    <input type="url" id="tp_home_cat_3_img" name="tp_home_cat_3_img" value="<?php echo esc_attr( $home_cat_3_img ); ?>" style="flex: 1;">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_cat_3_img');">📷</button>
                                </div>
                                
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">跳转分类/链接</label>
                                <div style="display: flex; gap: 4px;">
                                    <input type="url" id="tp_home_cat_3_url" name="tp_home_cat_3_url" value="<?php echo esc_attr( $home_cat_3_url ); ?>" style="flex: 1;">
                                    <select style="width: 90px; font-size: 11px;" onchange="if(this.value){ document.getElementById('tp_home_cat_3_url').value = this.value; }">
                                        <option value="">⚡ 分类...</option>
                                        <?php foreach ( $all_pcategories as $cat ) : ?>
                                            <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- 分类专区 4 -->
                            <div style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">分类 4 标题</label>
                                <input type="text" name="tp_home_cat_4_title" value="<?php echo esc_attr( $home_cat_4_title ); ?>" style="width:100%; margin-bottom:8px;">
                                
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">图片 URL</label>
                                <div style="display: flex; gap: 4px; margin-bottom: 8px;">
                                    <input type="url" id="tp_home_cat_4_img" name="tp_home_cat_4_img" value="<?php echo esc_attr( $home_cat_4_img ); ?>" style="flex: 1;">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_cat_4_img');">📷</button>
                                </div>
                                
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">跳转分类/链接</label>
                                <div style="display: flex; gap: 4px;">
                                    <input type="url" id="tp_home_cat_4_url" name="tp_home_cat_4_url" value="<?php echo esc_attr( $home_cat_4_url ); ?>" style="flex: 1;">
                                    <select style="width: 90px; font-size: 11px;" onchange="if(this.value){ document.getElementById('tp_home_cat_4_url').value = this.value; }">
                                        <option value="">⚡ 分类...</option>
                                        <?php foreach ( $all_pcategories as $cat ) : ?>
                                            <option value="<?php echo esc_url( home_url( '/?pcategory=' . $cat->slug ) ); ?>"><?php echo esc_html( $cat->name ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- 分类专区 5 -->
                            <div style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid #e2e8f0; margin-top: 10px;">
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">分类 5 标题</label>
                                <input type="text" name="tp_home_cat_5_title" value="<?php echo esc_attr( $home_cat_5_title ); ?>" style="width:100%; margin-bottom:8px;">
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">图片 URL</label>
                                <div style="display: flex; gap: 4px; margin-bottom: 8px;">
                                    <input type="url" id="tp_home_cat_5_img" name="tp_home_cat_5_img" value="<?php echo esc_attr( $home_cat_5_img ); ?>" style="flex: 1;">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_cat_5_img');">📷</button>
                                </div>
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">跳转分类/链接</label>
                                <div style="display: flex; gap: 4px;">
                                    <input type="url" id="tp_home_cat_5_url" name="tp_home_cat_5_url" value="<?php echo esc_attr( $home_cat_5_url ); ?>" style="flex: 1;">
                                </div>
                            </div>
                            <!-- 分类专区 6 -->
                            <div style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid #e2e8f0; margin-top: 10px;">
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">分类 6 标题</label>
                                <input type="text" name="tp_home_cat_6_title" value="<?php echo esc_attr( $home_cat_6_title ); ?>" style="width:100%; margin-bottom:8px;">
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">图片 URL</label>
                                <div style="display: flex; gap: 4px; margin-bottom: 8px;">
                                    <input type="url" id="tp_home_cat_6_img" name="tp_home_cat_6_img" value="<?php echo esc_attr( $home_cat_6_img ); ?>" style="flex: 1;">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_cat_6_img');">📷</button>
                                </div>
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">跳转分类/链接</label>
                                <div style="display: flex; gap: 4px;">
                                    <input type="url" id="tp_home_cat_6_url" name="tp_home_cat_6_url" value="<?php echo esc_attr( $home_cat_6_url ); ?>" style="flex: 1;">
                                </div>
                            </div>
                            <!-- 分类专区 7 -->
                            <div style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid #e2e8f0; margin-top: 10px;">
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">分类 7 标题</label>
                                <input type="text" name="tp_home_cat_7_title" value="<?php echo esc_attr( $home_cat_7_title ); ?>" style="width:100%; margin-bottom:8px;">
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">图片 URL</label>
                                <div style="display: flex; gap: 4px; margin-bottom: 8px;">
                                    <input type="url" id="tp_home_cat_7_img" name="tp_home_cat_7_img" value="<?php echo esc_attr( $home_cat_7_img ); ?>" style="flex: 1;">
                                    <button type="button" class="button" onclick="tpOpenMediaPicker('tp_home_cat_7_img');">📷</button>
                                </div>
                                <label style="font-weight:700; font-size:12px; display:block; margin-bottom:4px;">跳转分类/链接</label>
                                <div style="display: flex; gap: 4px;">
                                    <input type="url" id="tp_home_cat_7_url" name="tp_home_cat_7_url" value="<?php echo esc_attr( $home_cat_7_url ); ?>" style="flex: 1;">
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- 6. 首页社交买家秀精选专区 (#OURHOMES) -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <div>
                                <span class="tp-badge-tag tp-badge-colors">社交秀场</span>
                                <span>6. 首页社群生活精选专区 (Social Lifestyle Gallery)</span>
                            </div>
                            <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer; user-select:none;">
                                <input type="checkbox" name="tp_home_enable_social" value="1" <?php checked( $home_enable_social, '1' ); ?> style="accent-color:#e11d48; width:16px; height:16px;">
                                <span>开启此专区展示</span>
                            </label>
                        </div>
                        <div class="tp-form-group">
                            <label>专区主标题 (Social Section Title)</label>
                            <input type="text" name="tp_home_social_title" value="<?php echo esc_attr( $home_social_title ); ?>" style="max-width:400px;">
                            <span class="desc">默认标语为 “#OURHOMES 美学家居精选”。下方将展示 8 张极简生活质感方图。</span>
                        </div>
                    </div>

                </div>

                <!-- 1. Web 桌面端设置 -->
                <div id="tab-desktop" class="tp-tab-pane">
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span class="tp-badge-tag tp-badge-desktop">PC Web</span>
                            <span>桌面端顶部导航与通告栏</span>
                        </div>
                        <div class="tp-form-group">
                            <label>黑色通告栏通知文本 (Top Announcement)</label>
                            <input type="text" name="tp_announce" value="<?php echo esc_attr( $announce ); ?>">
                            <span class="desc">显示在桌面版屏幕最顶端的优惠提示，如“新客首单立减 ¥50 · 全场实付满 ¥99 免运费顺丰包邮”。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>品牌 Logo 文字 (Logo Text)</label>
                            <input type="text" name="tp_desktop_logo_text" value="<?php echo esc_attr( $desktop_logo_text ); ?>">
                            <span class="desc">默认显示为 SPICYLINGERIE。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>桌面端搜索框默认提示文字 (Search Placeholder)</label>
                            <input type="text" name="tp_search_ph" value="<?php echo esc_attr( $search_ph ); ?>">
                        </div>
                        <div class="tp-form-group">
                            <label class="tp-switch-label">
                                <input type="checkbox" name="tp_desktop_sticky_nav" value="1" <?php checked( $desktop_sticky_nav, '1' ); ?>>
                                <span>开启分类文字导航条屏幕最顶端唯一吸顶 (Sticky Navigation)</span>
                            </label>
                        </div>
                    </div>

                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span class="tp-badge-tag tp-badge-desktop">PC Web</span>
                            <span>桌面端首页与商品流配置</span>
                        </div>
                        <div class="tp-form-group">
                            <label>大屏首页顶部大促横幅图片 (Top Promo Banner URL)</label>
                            <input type="url" name="tp_desktop_hero_banner" value="<?php echo esc_attr( $desktop_hero_banner ); ?>">
                        </div>
                        <div class="tp-form-group">
                            <label>商品瀑布流每行展示列数 (Desktop Grid Columns)</label>
                            <select name="tp_desktop_grid_cols">
                                <option value="4" <?php selected( $desktop_grid_cols, '4' ); ?>>4 列 (大图高保真模式)</option>
                                <option value="5" <?php selected( $desktop_grid_cols, '5' ); ?>>5 列 (标准欧美电商模式 - 推荐)</option>
                                <option value="6" <?php selected( $desktop_grid_cols, '6' ); ?>>6 列 (宽屏紧凑展示模式)</option>
                            </select>
                        </div>
                        <div class="tp-form-group">
                            <label class="tp-switch-label">
                                <input type="checkbox" name="tp_desktop_enable_ctl" value="1" <?php checked( $desktop_enable_ctl, '1' ); ?>>
                                <span>在桌面端商品详情页底部展示搭配购与猜你喜欢 (Complete The Look)</span>
                            </label>
                        </div>
                    </div>
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span class="tp-badge-tag tp-badge-desktop">PC Web</span>
                            <span>桌面端页尾设置 (Footer)</span>
                        </div>
                        <div class="tp-form-group">
                            <label>页尾第一列标题 (默认：我的账户)</label>
                            <input type="text" name="tp_footer_col1_title" value="<?php echo esc_attr( $footer_col1_title ); ?>">
                            <span class="desc">提示：此列下方的链接请前往 <a href="<?php echo admin_url('nav-menus.php'); ?>" target="_blank" style="color:var(--tp-primary);">外观 ➡️ 菜单</a> 中，选择或创建菜单并分配至「页尾第一列」位置。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>页尾第二列标题 (默认：客户服务)</label>
                            <input type="text" name="tp_footer_col2_title" value="<?php echo esc_attr( $footer_col2_title ); ?>">
                            <span class="desc">提示：此列下方的链接请前往 <a href="<?php echo admin_url('nav-menus.php'); ?>" target="_blank" style="color:var(--tp-primary);">外观 ➡️ 菜单</a> 中，选择或创建菜单并分配至「页尾第二列」位置。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>页尾第三列标题 (默认：关于我们)</label>
                            <input type="text" name="tp_footer_col3_title" value="<?php echo esc_attr( $footer_col3_title ); ?>">
                            <span class="desc">提示：此列下方的链接请前往 <a href="<?php echo admin_url('nav-menus.php'); ?>" target="_blank" style="color:var(--tp-primary);">外观 ➡️ 菜单</a> 中，选择或创建菜单并分配至「页尾第三列」位置。</span>
                        </div>
                    </div>
                </div>

                <!-- 2. 移动端 (Web App) 设置 -->
                <div id="tab-mobile" class="tp-tab-pane">
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span class="tp-badge-tag tp-badge-mobile">Web App</span>
                            <span>移动端顶部与首页大促轮播</span>
                        </div>
                        <div class="tp-form-group">
                            <label>移动端顶部搜索胶囊占位提示语 (Mobile Search Placeholder)</label>
                            <input type="text" name="tp_mobile_search_ph" value="<?php echo esc_attr( $mobile_search_ph ); ?>">
                        </div>
                        <div class="tp-form-group">
                            <label>移动端轮播图图片 URL (Mobile Banner Image)</label>
                            <input type="url" name="tp_mobile_banner_img" value="<?php echo esc_attr( $mobile_banner_img ); ?>">
                        </div>
                        <div class="tp-form-group">
                            <label>移动端轮播主标题 (Banner Title)</label>
                            <input type="text" name="tp_mobile_banner_title" value="<?php echo esc_attr( $mobile_banner_title ); ?>">
                        </div>
                        <div class="tp-form-group">
                            <label>移动端轮播左下角粉色徽标 (Banner Tag)</label>
                            <input type="text" name="tp_mobile_banner_tag" value="<?php echo esc_attr( $mobile_banner_tag ); ?>">
                        </div>
                    </div>

                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span class="tp-badge-tag tp-badge-mobile">Web App</span>
                            <span>移动端底部 5 大 Tab 导航名称自定义</span>
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; max-width: 640px;">
                            <div>
                                <label style="font-size: 12px; font-weight: 600;">Tab 1</label>
                                <input type="text" name="tp_m_nav_home_label" value="<?php echo esc_attr( $m_nav_home_label ); ?>">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: 600;">Tab 2</label>
                                <input type="text" name="tp_m_nav_cat_label" value="<?php echo esc_attr( $m_nav_cat_label ); ?>">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: 600;">Tab 3</label>
                                <input type="text" name="tp_m_nav_community_label" value="<?php echo esc_attr( $m_nav_community_label ); ?>">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: 600;">Tab 4</label>
                                <input type="text" name="tp_m_nav_cart_label" value="<?php echo esc_attr( $m_nav_cart_label ); ?>">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: 600;">Tab 5</label>
                                <input type="text" name="tp_m_nav_user_label" value="<?php echo esc_attr( $m_nav_user_label ); ?>">
                            </div>
                        </div>
                        <span class="desc" style="margin-top: 8px;">严格遵循电商原型规范：Tab 导航仅在主频道显示，进入商品详情页与结算页自动隐藏。</span>
                    </div>
                </div>

                <!-- 3. iPad 平板端设置 -->
                <div id="tab-ipad" class="tp-tab-pane">
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span class="tp-badge-tag tp-badge-ipad">iPad Tablet</span>
                            <span>iPad 平板端触控大屏优化配置</span>
                        </div>
                        <div class="tp-form-group">
                            <label>iPad 平板端居中容器最大宽度 (Max Container Width in px)</label>
                            <input type="number" name="tp_ipad_container_max_width" value="<?php echo esc_attr( $ipad_max_width ); ?>" min="768" max="1200" step="10">
                            <span class="desc">默认推荐为 <strong>860px</strong>（在 iPad Pro 与 iPad Air 上呈现优雅居中、两边微阴影的轻奢放大版 Web App 视觉）。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>iPad 平板端商品流网格列数 (Product Grid Columns on Tablet)</label>
                            <select name="tp_ipad_grid_cols">
                                <option value="3" <?php selected( $ipad_grid_cols, '3' ); ?>>3 列 (大图高触控模式 - 推荐)</option>
                                <option value="4" <?php selected( $ipad_grid_cols, '4' ); ?>>4 列 (紧凑商品展示模式)</option>
                            </select>
                        </div>
                        <div class="tp-form-group">
                            <label class="tp-switch-label">
                                <input type="checkbox" name="tp_ipad_touch_optimization" value="1" <?php checked( $ipad_touch_opt, '1' ); ?>>
                                <span>启用 iPad 大屏触控优化（增大按钮触控热区、放大字体、半屏抽屉居中锁定）</span>
                            </label>
                        </div>
                    </div>
                <!-- 💳 支付网关与密钥配置 (Payment Gateways & API Keys) -->
                <div id="tab-payment" class="tp-tab-pane">
                    
                    <!-- 1. 全局运行环境与推荐方式 -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span class="tp-badge-tag" style="background:#e0e7ff; color:#3730a3;">Global Settings</span>
                            <span>⚙️ 支付运行环境与推荐支付方式</span>
                        </div>
                        <div class="tp-form-group">
                            <label>支付系统运行模式 (Payment Gateway Mode)</label>
                            <select name="tp_pay_mode" style="max-width:400px;">
                                <option value="mock" <?php selected( $pay_mode, 'mock' ); ?>>🧪 沙箱与模拟测试模式 (Sandbox / Mock - 推荐用于无真实Key测试)</option>
                                <option value="live" <?php selected( $pay_mode, 'live' ); ?>>🚀 商业正式生产环境 (Live Production - 必须填写下方有效真实Key)</option>
                            </select>
                            <span class="desc">在「沙箱模拟测试模式」下，买家下单不会调用真实扣款接口，系统将直接模拟成功生成待付款/已付款订单闭环；在「正式商业环境」下，系统将使用下方配置的真实凭据调用支付网关。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>收银台默认优先推荐方式 (Default Payment Method)</label>
                            <select name="tp_pay_default" style="max-width:400px;">
                                <option value="stripe" <?php selected( $pay_default, 'stripe' ); ?>>💳 国际信用卡 / Apple Pay (Stripe)</option>
                                <option value="wechat" <?php selected( $pay_default, 'wechat' ); ?>>🟢 微信支付 (WeChat Pay)</option>
                                <option value="alipay" <?php selected( $pay_default, 'alipay' ); ?>>🔵 支付宝 (Alipay)</option>
                                <option value="paypal" <?php selected( $pay_default, 'paypal' ); ?>>🅿️ PayPal (全球收单)</option>
                                <option value="cod" <?php selected( $pay_default, 'cod' ); ?>>📦 线下对公转账 / 货到付款 (COD)</option>
                            </select>
                        </div>
                    </div>

                    <!-- 2. 国际支付：Stripe (信用卡 / 借记卡 / Apple Pay) -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span class="tp-badge-tag" style="background:#f3e8ff; color:#7e22ce;">Global Cards</span>
                            <span>💳 Stripe 国际支付网关 (信用卡 / Apple Pay / Google Pay)</span>
                        </div>
                        <div class="tp-form-group">
                            <label class="tp-switch-label">
                                <input type="checkbox" name="tp_pay_stripe_enable" value="1" <?php checked( $pay_stripe_enable, '1' ); ?>>
                                <span>启用 Stripe 国际支付通道</span>
                            </label>
                            <span class="desc">适配全站轻奢美金定价，支持全球主流 Visa / MasterCard / Amex / Apple Pay / Google Pay 极速收单。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>Stripe 可发布密钥 (Publishable Key)</label>
                            <input type="text" name="tp_pay_stripe_pk" value="<?php echo esc_attr( $pay_stripe_pk ); ?>" placeholder="pk_live_... 或 pk_test_..." style="font-family:monospace;">
                            <span class="desc">可在 Stripe Dashboard &gt; Developers &gt; API keys 中获取。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>Stripe 秘密密钥 (Secret Key)</label>
                            <input type="password" name="tp_pay_stripe_sk" value="<?php echo esc_attr( $pay_stripe_sk ); ?>" placeholder="sk_live_... 或 sk_test_..." style="font-family:monospace;">
                            <span class="desc">用于服务端创建 PaymentIntent / Checkout Session，请妥善保管严禁泄露。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>Stripe Webhook 签名密钥 (Signing Secret)</label>
                            <input type="password" name="tp_pay_stripe_webhook_secret" value="<?php echo esc_attr( $pay_stripe_webhook_secret ); ?>" placeholder="whsec_..." style="font-family:monospace;">
                            <span class="desc">用于验证异步付款成功回调（Webhook 回调端点: <code><?php echo esc_url( home_url( '/wp-json/tradepro/v1/stripe-webhook' ) ); ?></code>）。</span>
                        </div>
                    </div>

                    <!-- 3. 国内支付：微信支付 (WeChat Pay APIv3) -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span class="tp-badge-tag" style="background:#dcfce7; color:#15803d;">Domestic CN</span>
                            <span>🟢 微信支付 (WeChat Pay APIv3)</span>
                        </div>
                        <div class="tp-form-group">
                            <label class="tp-switch-label">
                                <input type="checkbox" name="tp_pay_wechat_enable" value="1" <?php checked( $pay_wechat_enable, '1' ); ?>>
                                <span>启用微信支付</span>
                            </label>
                            <span class="desc">支持微信公众号 H5、微信小程序支付、PC 电脑端微信扫码支付 (Native)。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>微信应用 AppID (公众号/小程序/开放平台 AppID)</label>
                            <input type="text" name="tp_pay_wechat_appid" value="<?php echo esc_attr( $pay_wechat_appid ); ?>" placeholder="如：wx8888888888888888" style="font-family:monospace;">
                        </div>
                        <div class="tp-form-group">
                            <label>微信支付商户号 (MchID / Merchant ID)</label>
                            <input type="text" name="tp_pay_wechat_mchid" value="<?php echo esc_attr( $pay_wechat_mchid ); ?>" placeholder="如：1900000109" style="font-family:monospace;">
                        </div>
                        <div class="tp-form-group">
                            <label>APIv3 密钥 (APIv3 Secret Key)</label>
                            <input type="password" name="tp_pay_wechat_apiv3_key" value="<?php echo esc_attr( $pay_wechat_apiv3_key ); ?>" placeholder="32位由字母和数字组成的APIv3密钥" style="font-family:monospace;">
                            <span class="desc">在微信商户平台【账户中心】&gt;【API安全】中设置的 32 字符密钥。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>商户 API 证书序列号 (Certificate Serial No)</label>
                            <input type="text" name="tp_pay_wechat_serial_no" value="<?php echo esc_attr( $pay_wechat_serial_no ); ?>" placeholder="如：7C1B9204..." style="font-family:monospace;">
                        </div>
                        <div class="tp-form-group">
                            <label>商户 API 私钥 (apiclient_key.pem 内容)</label>
                            <textarea name="tp_pay_wechat_private_key" rows="3" style="font-family:monospace; font-size:12px;" placeholder="-----BEGIN PRIVATE KEY-----&#10;...&#10;-----END PRIVATE KEY-----"><?php echo esc_textarea( $pay_wechat_private_key ); ?></textarea>
                            <span class="desc">微信商户 API 证书解压后的私钥 pem 文本。</span>
                        </div>
                    </div>

                    <!-- 4. 国内支付：支付宝 (Alipay) -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span class="tp-badge-tag" style="background:#e0f2fe; color:#0369a1;">Domestic CN</span>
                            <span>🔵 支付宝 (Alipay 开放平台 RSA2)</span>
                        </div>
                        <div class="tp-form-group">
                            <label class="tp-switch-label">
                                <input type="checkbox" name="tp_pay_alipay_enable" value="1" <?php checked( $pay_alipay_enable, '1' ); ?>>
                                <span>启用支付宝支付</span>
                            </label>
                            <span class="desc">支持手机网页支付 (WAP)、电脑网站支付 (PC 收银台) 与支付宝扫码支付。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>支付宝应用 AppID</label>
                            <input type="text" name="tp_pay_alipay_appid" value="<?php echo esc_attr( $pay_alipay_appid ); ?>" placeholder="如：2021000122888888" style="font-family:monospace;">
                        </div>
                        <div class="tp-form-group">
                            <label>商户应用私钥 (Merchant Private Key - RSA2)</label>
                            <textarea name="tp_pay_alipay_private_key" rows="3" style="font-family:monospace; font-size:12px;" placeholder="-----BEGIN RSA PRIVATE KEY----- 或 Base64 格式的开发者私钥"><?php echo esc_textarea( $pay_alipay_private_key ); ?></textarea>
                            <span class="desc">由支付宝开放平台开发助手生成的 RSA2(SHA256withRSA) 私钥。</span>
                        </div>
                        <div class="tp-form-group">
                            <label>支付宝公钥 (Alipay Public Key)</label>
                            <textarea name="tp_pay_alipay_public_key" rows="3" style="font-family:monospace; font-size:12px;" placeholder="-----BEGIN PUBLIC KEY----- 或 Base64 格式的支付宝公钥"><?php echo esc_textarea( $pay_alipay_public_key ); ?></textarea>
                            <span class="desc">注意：请填写在开放平台上传应用公钥后系统生成的「支付宝公钥」，而非您自己生成的公钥。</span>
                        </div>
                    </div>

                    <!-- 5. 国际支付：PayPal -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span class="tp-badge-tag" style="background:#fef3c7; color:#b45309;">Global Express</span>
                            <span>🅿️ PayPal (全球收单网关)</span>
                        </div>
                        <div class="tp-form-group">
                            <label class="tp-switch-label">
                                <input type="checkbox" name="tp_pay_paypal_enable" value="1" <?php checked( $pay_paypal_enable, '1' ); ?>>
                                <span>启用 PayPal 快速结算通道</span>
                            </label>
                        </div>
                        <div class="tp-form-group">
                            <label>PayPal Client ID</label>
                            <input type="text" name="tp_pay_paypal_client_id" value="<?php echo esc_attr( $pay_paypal_client_id ); ?>" placeholder="Axxx..." style="font-family:monospace;">
                        </div>
                        <div class="tp-form-group">
                            <label>PayPal Client Secret</label>
                            <input type="password" name="tp_pay_paypal_secret" value="<?php echo esc_attr( $pay_paypal_secret ); ?>" placeholder="Exxx..." style="font-family:monospace;">
                        </div>
                        <div class="tp-form-group">
                            <label>PayPal 环境模式</label>
                            <select name="tp_pay_paypal_mode" style="max-width:240px;">
                                <option value="sandbox" <?php selected( $pay_paypal_mode, 'sandbox' ); ?>>沙箱环境 (Sandbox)</option>
                                <option value="live" <?php selected( $pay_paypal_mode, 'live' ); ?>>正式商业账号 (Live)</option>
                            </select>
                        </div>
                    </div>

                    <!-- 6. 线下结算与货到付款 -->
                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span class="tp-badge-tag" style="background:#f1f5f9; color:#475569;">Offline &amp; Wire</span>
                            <span>📦 货到付款 / 线下对公电汇 (Cash On Delivery)</span>
                        </div>
                        <div class="tp-form-group">
                            <label class="tp-switch-label">
                                <input type="checkbox" name="tp_pay_cod_enable" value="1" <?php checked( $pay_cod_enable, '1' ); ?>>
                                <span>启用货到付款 / 银行对公转账</span>
                            </label>
                        </div>
                        <div class="tp-form-group">
                            <label>前台展示标题</label>
                            <input type="text" name="tp_pay_cod_title" value="<?php echo esc_attr( $pay_cod_title ); ?>" placeholder="如：线下对公转账 / 货到付款">
                        </div>
                        <div class="tp-form-group">
                            <label>收款账号与说明文案 (Display Instructions)</label>
                            <textarea name="tp_pay_cod_desc" rows="3"><?php echo esc_textarea( $pay_cod_desc ); ?></textarea>
                            <span class="desc">结账页面选中该方式时为买家显示的开户行、公司账号及打款指引。</span>
                        </div>
                    </div>

                </div>

                <!-- 4. 全端分流与全局开关 -->
                <div id="tab-global" class="tp-tab-pane">

                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span>🌐 全局通用参数</span>
                        </div>
                        <div class="tp-form-group">
                            <label>全局货币符号 (Currency Symbol)</label>
                            <input type="text" name="tp_currency" value="<?php echo esc_attr( $currency ); ?>" style="max-width: 120px;">
                            <span class="desc">例如：¥ (人民币) 或 $ (美元)。</span>
                        </div>
                        <div class="tp-form-group">
                            <label class="tp-switch-label">
                                <input type="checkbox" name="tp_enable_livechat" value="1" <?php checked( $enable_livechat, '1' ); ?>>
                                <span>启用全站原生客服聊天组件 (Live Chat)</span>
                            </label>
                        </div>
                    </div>

                    <div class="tp-card">
                        <div class="tp-card-title">
                            <span>🔍 实时端系预览与调试</span>
                        </div>
                        <p style="font-size: 13px; color: #64748b;">您可以通过以下链接在当前浏览器中一键预览各端形态：</p>
                        <div style="display: flex; gap: 12px;">
                            <a href="<?php echo esc_url( home_url( '/?view=desktop' ) ); ?>" target="_blank" class="button button-secondary">🖥️ 强制预览 PC 桌面端</a>
                            <a href="<?php echo esc_url( home_url( '/?view=mobile' ) ); ?>" target="_blank" class="button button-secondary">📱 强制预览 移动端/iPad 端</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
    function showToast(msg, isError) {
        var toast = document.getElementById('tp-toast-notification');
        var msgEl = document.getElementById('tp-toast-message');
        if (!toast || !msgEl) return;

        msgEl.textContent = msg;
        if (isError) {
            toast.style.borderLeftColor = '#ef4444';
        } else {
            toast.style.borderLeftColor = '#10b981';
        }
        toast.classList.add('show');
        setTimeout(function() {
            toast.classList.remove('show');
        }, 3000);
    }

    function saveAllThemeOptions() {
        var btn = document.getElementById('tp-save-btn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span>⏳</span> <span>正在保存中...</span>';
        }

        var form = document.getElementById('tp-theme-options-form');
        var data = new FormData(form);
        data.append('action', 'tp_ajax_save_theme_options');
        data.append('nonce', '<?php echo wp_create_nonce( "tp_options_verify" ); ?>');

        fetch(ajaxurl, {
            method: 'POST',
            body: data
        }).then(function(r) { return r.json(); }).then(function(res) {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<span>💾</span> <span>保存当前设置</span>';
            }
            if (res.success) {
                showToast('🎉 ' + (res.data.message || '主题设置已成功保存！'), false);
            } else {
                showToast('❌ 保存失败：' + (res.data || '未知错误'), true);
            }
        }).catch(function(err) {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<span>💾</span> <span>保存当前设置</span>';
            }
            showToast('❌ 网络通信异常，请重试', true);
        });
    }

    function switchThemeTab(e, tabId) {
        if (e) e.preventDefault();
        document.querySelectorAll('.tp-settings-nav li').forEach(function(li) {
            li.classList.remove('active');
        });
        var clickedLink = document.querySelector('.tp-settings-nav a[href="#' + tabId + '"]');
        if (clickedLink) {
            clickedLink.parentElement.classList.add('active');
        }

        document.querySelectorAll('.tp-tab-pane').forEach(function(pane) {
            pane.classList.remove('active');
        });
        var target = document.getElementById(tabId);
        if (target) {
            target.classList.add('active');
        }
        localStorage.setItem('tp_active_theme_tab', tabId);
    }

    // 页面载入时恢复上次停留的 Tab
    window.addEventListener('DOMContentLoaded', function() {
        var lastTab = localStorage.getItem('tp_active_theme_tab');
        if (lastTab && document.getElementById(lastTab)) {
            switchThemeTab(null, lastTab);
        }
    });

    function syncColorInput(pickerId, inputId) {
        document.getElementById(inputId).value = document.getElementById(pickerId).value;
    }

    function syncColorPicker(inputId, pickerId) {
        document.getElementById(pickerId).value = document.getElementById(inputId).value;
    }

    function applyPreset(primary, secondary, accent, price, bg, text, bg_soft) {
        document.getElementById('input_primary').value = primary;
        document.getElementById('picker_primary').value = primary;

        document.getElementById('input_secondary').value = secondary;
        document.getElementById('picker_secondary').value = secondary;

        document.getElementById('input_accent').value = accent;
        document.getElementById('picker_accent').value = accent;

        document.getElementById('input_price').value = price;
        document.getElementById('picker_price').value = price;

        if (bg && document.getElementById('input_bg')) {
            document.getElementById('input_bg').value = bg;
            document.getElementById('picker_bg').value = bg;
        }
        if (text && document.getElementById('input_text')) {
            document.getElementById('input_text').value = text;
            document.getElementById('picker_text').value = text;
        }
        if (bg_soft && document.getElementById('input_bg_soft')) {
            document.getElementById('input_bg_soft').value = bg_soft;
            document.getElementById('picker_bg_soft').value = bg_soft;
        }

        saveAllThemeOptions();
    }

    function saveCustomPreset() {
        var name = document.getElementById('custom_preset_name').value.trim();
        var primary = document.getElementById('input_primary').value;
        var secondary = document.getElementById('input_secondary').value;
        var accent = document.getElementById('input_accent').value;
        var price = document.getElementById('input_price').value;
        var bg = document.getElementById('input_bg') ? document.getElementById('input_bg').value : '';
        var text = document.getElementById('input_text') ? document.getElementById('input_text').value : '';
        var bg_soft = document.getElementById('input_bg_soft') ? document.getElementById('input_bg_soft').value : '';

        if (!name) {
            alert('请输入自定义方案名称');
            return;
        }

        var data = new FormData();
        data.append('action', 'tp_custom_preset_action');
        data.append('preset_action', 'save');
        data.append('preset_name', name);
        data.append('primary', primary);
        data.append('secondary', secondary);
        data.append('accent', accent);
        data.append('price', price);
        data.append('bg', bg);
        data.append('text', text);
        data.append('bg_soft', bg_soft);
        data.append('nonce', '<?php echo wp_create_nonce( "tp_options_verify" ); ?>');

        fetch(ajaxurl, {
            method: 'POST',
            body: data
        }).then(function(r) { return r.json(); }).then(function(res) {
            if (res.success) {
                showToast('🎉 自定义配色方案 [' + name + '] 已成功保存！', false);
                setTimeout(function() { location.reload(); }, 800);
            } else {
                alert('保存失败：' + (res.data || '未知错误'));
            }
        });
    }

    function deleteCustomPreset(e, id) {
        e.stopPropagation();
        if (!confirm('确定要删除此自定义方案吗？')) return;

        var data = new FormData();
        data.append('action', 'tp_custom_preset_action');
        data.append('preset_action', 'delete');
        data.append('preset_id', id);
        data.append('nonce', '<?php echo wp_create_nonce( "tp_options_verify" ); ?>');

        fetch(ajaxurl, {
            method: 'POST',
            body: data
        }).then(function(r) { return r.json(); }).then(function(res) {
            if (res.success) {
                location.reload();
            }
        });
    }

    function tpOpenMediaPicker(targetInputId) {
        if (typeof wp === 'undefined' || !wp.media) {
            alert('媒体库正在加载，请稍候重试');
            return;
        }
        var customUploader = wp.media({
            title: '选择或上传横幅大图',
            button: { text: '使用所选图片' },
            multiple: false
        });
        customUploader.on('select', function() {
            var attachment = customUploader.state().get('selection').first().toJSON();
            var input = document.getElementById(targetInputId);
            if (input) {
                input.value = attachment.url;
            }
        });
        customUploader.open();
    }

    // 🔀 首页拖拽排序与移动逻辑
    function updateModulesOrderInput() {
        var list = document.getElementById('tp-modules-sortable-list');
        if (!list) return;
        var items = list.querySelectorAll('.tp-module-sort-item');
        var order = [];
        items.forEach(function(item) {
            var id = item.getAttribute('data-module-id');
            if (id) order.push(id);
        });
        var orderInput = document.getElementById('tp_home_modules_order_input');
        if (orderInput) {
            orderInput.value = JSON.stringify(order);
        }
    }

    function moveModuleUp(btn) {
        var item = btn.closest('.tp-module-sort-item');
        var prev = item.previousElementSibling;
        if (prev && prev.classList.contains('tp-module-sort-item')) {
            item.parentNode.insertBefore(item, prev);
            updateModulesOrderInput();
            highlightMovedItem(item);
        }
    }

    function moveModuleDown(btn) {
        var item = btn.closest('.tp-module-sort-item');
        var next = item.nextElementSibling;
        if (next && next.classList.contains('tp-module-sort-item')) {
            item.parentNode.insertBefore(next, item);
            updateModulesOrderInput();
            highlightMovedItem(item);
        }
    }

    function highlightMovedItem(item) {
        item.style.backgroundColor = '#f0fdf4';
        item.style.borderColor = '#86efac';
        setTimeout(function() {
            item.style.backgroundColor = '#ffffff';
            item.style.borderColor = '#e2e8f0';
        }, 500);
    }

    function updateSortItemVisual(checkbox) {
        var label = checkbox.parentNode.querySelector('.tp-enable-label');
        if (label) {
            if (checkbox.checked) {
                label.textContent = '已开启';
                label.style.color = '#15803d';
            } else {
                label.textContent = '已隐藏';
                label.style.color = '#94a3b8';
            }
        }
    }

    function resetModulesOrder() {
        if (!confirm('确定要恢复系统默认的模块排列顺序吗？')) return;
        var defaultOrder = ['top_banner', 'hero_grid', '3col_grid', 'hot_products', '4col_grid', 'shop_cats', 'trending_products', 'new_products', 'social_gallery'];
        var list = document.getElementById('tp-modules-sortable-list');
        if (!list) return;
        defaultOrder.forEach(function(key) {
            var item = list.querySelector('[data-module-id="' + key + '"]');
            if (item) list.appendChild(item);
        });
        updateModulesOrderInput();
        showToast('已重置为默认顺序，请点击右上角【保存】按钮生效', false);
    }

    // HTML5 原生拖拽事件绑定
    (function initDragAndDrop() {
        var list = document.getElementById('tp-modules-sortable-list');
        if (!list) return;
        var draggedItem = null;

        list.addEventListener('dragstart', function(e) {
            var target = e.target.closest('.tp-module-sort-item');
            if (!target) return;
            draggedItem = target;
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', '');
            target.style.opacity = '0.4';
        });

        list.addEventListener('dragend', function(e) {
            var target = e.target.closest('.tp-module-sort-item');
            if (target) target.style.opacity = '1';
            draggedItem = null;
            updateModulesOrderInput();
        });

        list.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            var target = e.target.closest('.tp-module-sort-item');
            if (!target || target === draggedItem) return;

            var bounding = target.getBoundingClientRect();
            var offset = bounding.y + (bounding.height / 2);
            if (e.clientY - offset > 0) {
                target.parentNode.insertBefore(draggedItem, target.nextSibling);
            } else {
                target.parentNode.insertBefore(draggedItem, target);
            }
        });
    })();
    </script>
    <?php
}
