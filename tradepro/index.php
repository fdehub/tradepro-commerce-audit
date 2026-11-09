<?php
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<div class="tp-page-head">
	<?php tp_breadcrumb(); ?>
</div>
<div class="container" style="padding-bottom:60px">
	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			?>
			<article <?php post_class(); ?>>
				<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
				<p style="color:var(--tp-muted);font-size:14px"><?php echo esc_html( get_the_date() ); ?></p>
				<div><?php the_excerpt(); ?></div>
				<hr style="border:0;border-top:1px solid var(--tp-border);margin:26px 0">
			</article>
			<?php
		}
		the_posts_pagination( array( 'prev_text' => '&laquo;', 'next_text' => '&raquo;' ) );
	} else {
		echo '<p style="text-align:center;color:var(--tp-muted)">' . esc_html__( 'Nothing found.', 'tradepro' ) . '</p>';
	}
	?>
</div>
<?php
get_footer();