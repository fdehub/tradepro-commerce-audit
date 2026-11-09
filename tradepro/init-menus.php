<?php
/**
 * 一键自动初始化并挂载 WordPress 菜单
 * 访问: https://rpg.pp.ua/?tp_action=init_menus
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function tp_init_default_sidebar_menus() {
    if ( ! function_exists( 'wp_update_nav_menu_item' ) ) {
        require_once ABSPATH . 'wp-admin/includes/nav-menu.php';
    }
    $locations = get_theme_mod( 'nav_menu_locations', array() );

    // 1. 特色精选菜单
    $featured_menu_name = 'PC左侧边栏 - 特色精选';
    $featured_menu = wp_get_nav_menu_object( $featured_menu_name );
    if ( ! $featured_menu ) {
        $featured_menu_id = wp_create_nav_menu( $featured_menu_name );
        $items = array(
            array('title' => '⚡ 24小时限时秒杀', 'url' => home_url( '/?pcategory=flash-sale' )),
            array('title' => '🌸 春季上新系列', 'url' => home_url( '/?pcategory=spring' )),
            array('title' => '🔥 热销爆款榜单', 'url' => home_url( '/?pcategory=best-sellers' )),
            array('title' => '🏷️ 清仓特惠 2折起', 'url' => home_url( '/?pcategory=clearance' )),
            array('title' => '👗 时尚连衣裙', 'url' => home_url( '/?pcategory=dresses' )),
            array('title' => '👙 泳装度假系列', 'url' => home_url( '/?pcategory=swimwear' )),
            array('title' => '🌙 舒适透气睡衣', 'url' => home_url( '/?pcategory=sleepwear' )),
            array('title' => '🏃 瑜伽运动服饰', 'url' => home_url( '/?pcategory=activewear' )),
            array('title' => '🎭 角色扮演制服', 'url' => home_url( '/?pcategory=costumes' )),
            array('title' => '💋 情趣诱惑专区', 'url' => home_url( '/?pcategory=lingerie' )),
        );
        foreach ( $items as $it ) {
            wp_update_nav_menu_item( $featured_menu_id, 0, array(
                'menu-item-title'  => $it['title'],
                'menu-item-url'    => $it['url'],
                'menu-item-status' => 'publish',
            ) );
        }
    } else {
        $featured_menu_id = $featured_menu->term_id;
    }
    $locations['sidebar_featured'] = $featured_menu_id;

    // 2. 热门趋势菜单
    $trending_menu_name = 'PC左侧边栏 - 热门趋势';
    $trending_menu = wp_get_nav_menu_object( $trending_menu_name );
    if ( ! $trending_menu ) {
        $trending_menu_id = wp_create_nav_menu( $trending_menu_name );
        $items_t = array(
            array('title' => '💎 大码丰满专区', 'url' => home_url( '/?pcategory=plus-size' )),
            array('title' => '🍸 派对夜店风', 'url' => home_url( '/?pcategory=clubwear' )),
            array('title' => '🎉 节日盛装系列', 'url' => home_url( '/?pcategory=festival' )),
            array('title' => '👰 新娘婚嫁精选', 'url' => home_url( '/?pcategory=bridal' )),
            array('title' => '⏳ 沙漏型束身衣', 'url' => home_url( '/?pcategory=corsets' )),
            array('title' => '👠 时尚性感高跟', 'url' => home_url( '/?pcategory=heels' )),
            array('title' => '🎪 主题变装派对', 'url' => home_url( '/?pcategory=costumes' )),
        );
        foreach ( $items_t as $it ) {
            wp_update_nav_menu_item( $trending_menu_id, 0, array(
                'menu-item-title'  => $it['title'],
                'menu-item-url'    => $it['url'],
                'menu-item-status' => 'publish',
            ) );
        }
    } else {
        $trending_menu_id = $trending_menu->term_id;
    }
    $locations['sidebar_trending'] = $trending_menu_id;

    set_theme_mod( 'nav_menu_locations', $locations );
}

add_action( 'init', function() {
    if ( isset( $_GET['tp_action'] ) && $_GET['tp_action'] === 'init_menus' ) {
        tp_init_default_sidebar_menus();
        wp_die( '<h1>🎉 边栏菜单初始化并挂载成功！</h1><p>请前往后台【外观 -> 菜单】查看与编辑。</p><p><a href="' . admin_url( 'nav-menus.php' ) . '">点击进入后台菜单管理</a></p>' );
    }
} );
