<?php
/**
 * Template Name: 购物车(Cart)
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>

<!-- 移动端专属购物车视图 (Daisy 原型体系) -->
<div class="tp-mobile-only">
	<?php get_template_part( 'template-parts/mobile/view', 'cart' ); ?>
</div>

<!-- 桌面端专属购物车大屏视图 -->
<div class="tp-desktop-only">
<?php
$cart = tp_cart_get();
?>
<div class="container tp-cart-wrap">
	<h1 style="text-align:center;margin-bottom:30px;text-transform:uppercase;letter-spacing:1px">我的购物车</h1>

	<?php if ( empty( $cart ) ) : ?>
		<p style="text-align:center;color:var(--tp-muted);padding:50px 0">
			您的购物车空空如也，快去挑选中意的商品吧~
		</p>
		<div style="text-align:center">
			<a class="btn btn-primary" href="<?php echo esc_url( tp_get_shop_url() ); ?>">去商城选购</a>
		</div>
	<?php else : ?>
		<!-- 满额包邮与促销进度提示条 -->
		<div style="background:var(--tp-bg-soft); border:1px solid rgba(128,128,128,0.25); border-radius:8px; padding:12px 18px; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; font-size:13px; color:var(--tp-text);">
			<div style="display:flex; align-items:center; gap:8px;">
				<span style="font-size:18px;">🚚</span>
				<div>
					<strong>全场包邮福利：</strong>
					<?php 
					$total_now = tp_cart_total();
					$cur = tp_opt( 'tp_currency', '$' );
					$threshold = floatval( tp_opt( 'tp_free_shipping_threshold', 99.00 ) );
					if ($total_now >= $threshold) {
						echo '<span style="color:#16a34a; font-weight:700;">🎉 恭喜！您的订单已满足实付满 ' . esc_html( $cur . number_format($threshold, 2) ) . '，享受顺丰特快免运费包邮！</span>';
					} else {
						$diff = $threshold - $total_now;
						echo '再凑单 <strong style="color:var(--tp-price);">' . esc_html( $cur ) . number_format($diff, 2) . '</strong> 即可享顺丰特快免费包邮！';
					}
					?>
				</div>
			</div>
			<a href="<?php echo esc_url( tp_get_shop_url() ); ?>" style="color:var(--tp-primary); font-weight:600; text-decoration:none;">去凑单 &rsaquo;</a>
		</div>

		<table class="tp-cart-table">
			<thead>
				<tr>
					<th>商品信息</th>
					<th>单价</th>
					<th>数量</th>
					<th>小计</th>
					<th>操作</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $cart as $id => $item ) :
					$price = (float) get_post_meta( $id, '_tp_price', true );
					if (!$price) $price = 199.00;
					?>
					<tr data-cart-row="<?php echo esc_attr( $id ); ?>">
						<td>
							<div class="tp-cart-item">
								<?php echo get_the_post_thumbnail( $id, 'thumbnail' ); ?>
								<a href="<?php echo esc_url( get_permalink( $id ) ); ?>" style="color:var(--tp-text)"><?php echo esc_html( get_the_title( $id ) ); ?></a>
							</div>
						</td>
						<td><?php echo esc_html( tp_opt( 'tp_currency', '$' ) . $price ); ?></td>
						<td>
							<div class="tp-qty">
								<button type="button" data-cart-op="dec" data-product="<?php echo esc_attr( $id ); ?>" aria-label="-">&minus;</button>
								<input type="number" value="<?php echo esc_attr( $item['qty'] ); ?>" min="1" readonly style="width:40px">
								<button type="button" data-cart-op="inc" data-product="<?php echo esc_attr( $id ); ?>" aria-label="+">+</button>
							</div>
						</td>
						<td data-cart-line-total><?php echo esc_html( tp_opt( 'tp_currency', '$' ) . number_format( $price * $item['qty'], 2 ) ); ?></td>
						<td>
							<button class="tp-cart-remove" data-cart-op="remove" data-product="<?php echo esc_attr( $id ); ?>" aria-label="Remove">&times;</button>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<div class="tp-cart-summary">
			<h3>订单金额明细</h3>
			<div class="tp-cart-total-row"><span>商品件数</span><span data-cart-count><?php echo esc_html( tp_cart_count() ); ?> 件</span></div>
			<div class="tp-cart-total-row"><span>配送运费</span><span><?php echo ($total_now >= 99) ? '<strong style="color:#16a34a;">顺丰包邮 (免运费)</strong>' : tp_opt( 'tp_currency', '$' ) . '12.00 (满99包邮)'; ?></span></div>
			<div class="tp-cart-total-row total"><span>应付总额</span><span data-cart-total><?php echo esc_html( tp_opt( 'tp_currency', '$' ) . number_format( tp_cart_total(), 2 ) ); ?></span></div>
			<a class="btn btn-primary btn-block" href="<?php echo esc_url( home_url( '/checkout/' ) ); ?>" style="margin-top:14px; font-weight: 700;">前往安全结算</a>
		</div>
	<?php endif; ?>
</div>
</div><!-- /.tp-desktop-only -->
<?php get_footer(); ?>