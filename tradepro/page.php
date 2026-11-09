<?php
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<div class="tp-page-head">
	<?php tp_breadcrumb(); ?>
</div>
<div class="container" style="padding-bottom:60px">
	<?php
	while ( have_posts() ) {
		the_post();
		?>
		<article <?php post_class(); ?>>
			<h1><?php the_title(); ?></h1>
			<div class="tp-content"><?php the_content(); ?></div>
		</article>
		<?php
	}
	?>
</div>
<?php
get_footer();