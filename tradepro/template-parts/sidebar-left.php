<?php
/**
 * Shared Left Sidebar for Products and Categories
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<!-- Categories Menu: Featured -->
<div class="tp-sidebar-widget" style="margin-bottom: 25px;">
	<h3 onclick="toggleSidebarMenu(this)" style="background: var(--tp-primary); color: var(--tp-primary-text); padding: 10px 15px; font-size: 15px; margin: 0; display: flex; justify-content: space-between; align-items: center; font-weight: bold; cursor: pointer; border-radius: 4px;">
		<?php echo esc_html( tp_opt( 'tp_sidebar_featured_title', '特色精选 (FEATURED)' ) ); ?> <span class="toggle-icon" style="display: inline-block; width: 18px; height: 18px; border: 2px solid #fff; border-radius: 2px; text-align: center; line-height: 14px; font-size: 16px; font-weight: bold;">+</span>
	</h3>
	<div class="tp-sidebar-list" style="padding: 15px 10px; margin: 0; background: transparent; display: none;">
		<?php
		if ( has_nav_menu( 'sidebar_featured' ) ) {
			wp_nav_menu( array(
				'theme_location' => 'sidebar_featured',
				'container'      => false,
				'menu_class'     => 'tp-sidebar-menu-items',
				'depth'          => 1,
			) );
		} else {
		?>
		<ul style="list-style: none; padding: 0; margin: 0;">
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?pcategory=home-textiles' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">✨ 轻奢家纺 &amp; 软装</a></li>
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?pcategory=minimalist-furniture' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">🪑 极简家具 &amp; 原木</a></li>
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?pcategory=lighting-decor' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">💡 极简灯具 &amp; 摆件</a></li>
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?pcategory=ceramics-tableware' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">🏺 手工陶艺 &amp; 餐具</a></li>
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?pcategory=aroma-candles' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">🕯️ 轻奢香氛 &amp; 蜡烛</a></li>
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?post_type=products&orderby=price_desc' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">🔥 当季热销榜单</a></li>
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?post_type=products&orderby=date' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">🌿 工艺大师新作</a></li>
		</ul>
		<?php } ?>
	</div>
</div>

<!-- Categories Menu: Trending -->
<div class="tp-sidebar-widget" style="margin-bottom: 30px;">
	<h3 onclick="toggleSidebarMenu(this)" style="background: var(--tp-primary); color: var(--tp-primary-text); padding: 10px 15px; font-size: 15px; margin: 0; display: flex; justify-content: space-between; align-items: center; font-weight: bold; cursor: pointer; border-radius: 4px;">
		<?php echo esc_html( tp_opt( 'tp_sidebar_trending_title', '热门趋势 (TRENDING)' ) ); ?> <span class="toggle-icon" style="display: inline-block; width: 18px; height: 18px; border: 2px solid #fff; border-radius: 2px; text-align: center; line-height: 14px; font-size: 16px; font-weight: bold;">+</span>
	</h3>
	<div class="tp-sidebar-list" style="padding: 15px 10px; margin: 0; background: transparent; display: none;">
		<?php
		if ( has_nav_menu( 'sidebar_trending' ) ) {
			wp_nav_menu( array(
				'theme_location' => 'sidebar_trending',
				'container'      => false,
				'menu_class'     => 'tp-sidebar-menu-items',
				'depth'          => 1,
			) );
		} else {
		?>
		<ul style="list-style: none; padding: 0; margin: 0;">
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?pcategory=home-textiles' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">🧵 法国水洗亚麻</a></li>
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?pcategory=minimalist-furniture' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">🪵 橡木雕塑长凳</a></li>
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?pcategory=lighting-decor' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">🗿 大理石几何雕塑</a></li>
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?pcategory=ceramics-tableware' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">☕ 手工砂岩托盘</a></li>
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?pcategory=home-textiles' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">🕊️ 有机天然纯棉</a></li>
			<li style="margin-bottom: 12px; font-size: 13px;"><a href="<?php echo esc_url( home_url( '/?pcategory=minimalist-furniture' ) ); ?>" style="color: var(--tp-text); opacity: 0.85; text-decoration: none;">🛋️ 包豪斯单人扶手椅</a></li>
		</ul>
		<?php } ?>
	</div>
</div>

<div class="tp-sidebar-banner" style="margin-bottom: 20px;">
	<img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=400&q=80" alt="Artisan Craftsmanship" style="width: 100%; height: auto; display: block; border-radius: 4px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
</div>
<div class="tp-sidebar-banner" style="margin-bottom: 20px;">
	<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=400&q=80" alt="Sustainable Living" style="width: 100%; height: auto; display: block; border-radius: 4px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
</div>

<div class="tp-sidebar-payments" style="margin-top: 30px; margin-bottom: 30px;">
	<h2 style="color: #8c9b9d; font-size: 20px; font-weight: 700; font-family: 'Source Sans Pro', sans-serif; margin-bottom: 15px; line-height: 1.2; margin-top: 0; padding-right: 15px;">支付与安全保障<br><span style="font-size:13px; font-weight:400; color:#666;">PAYMENTS &amp; SECURITY</span></h2>
	<div style="display: flex; gap: 6px; flex-wrap: wrap;">
		<div style="width: 50px; height: 32px; background: #fff; border-radius: 3px; display: flex; justify-content: center; align-items: center; padding: 4px; box-sizing: border-box;">
			<img src="https://upload.wikimedia.org/wikipedia/commons/3/30/American_Express_logo.svg" style="width: 100%; height: 100%; object-fit: contain;">
		</div>
		<div style="width: 50px; height: 32px; background: #fff; border-radius: 3px; display: flex; justify-content: center; align-items: center; padding: 4px; box-sizing: border-box;">
			<img src="https://upload.wikimedia.org/wikipedia/commons/5/57/Discover_Card_logo.svg" style="width: 100%; height: 100%; object-fit: contain;">
		</div>
		<div style="width: 50px; height: 32px; background: #fff; border-radius: 3px; display: flex; justify-content: center; align-items: center; padding: 4px; box-sizing: border-box;">
			<img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" style="width: 100%; height: 100%; object-fit: contain;">
		</div>
		<div style="width: 50px; height: 32px; background: #fff; border-radius: 3px; display: flex; justify-content: center; align-items: center; padding: 4px; box-sizing: border-box;">
			<img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" style="width: 100%; height: 100%; object-fit: contain;">
		</div>
	</div>
</div>

<script>
function toggleSidebarMenu(element) {
	var list = element.nextElementSibling;
	var icon = element.querySelector('.toggle-icon');
	if (list.style.display === "none" || list.style.display === "") {
		list.style.display = "block";
		if(icon) {
			icon.innerHTML = "-";
		}
	} else {
		list.style.display = "none";
		if(icon) {
			icon.innerHTML = "+";
		}
	}
}
</script>
