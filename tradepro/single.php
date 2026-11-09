<?php
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<div class="tp-page-head">
	<?php tp_breadcrumb(); ?>
</div>
<div class="container" style="padding-bottom:60px;max-width:820px">
	<?php
	while ( have_posts() ) {
		the_post();
		?>
		<article <?php post_class(); ?>>
			<h1><?php the_title(); ?></h1>
			<p style="color:var(--tp-muted);font-size:14px"><?php echo esc_html( get_the_date() ); ?> / <?php the_author(); ?></p>
			<div class="tp-content"><?php the_content(); ?></div>
		</article>
		<?php
	}
	?>
</div>
<?php
get_footer();