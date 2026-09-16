<?php
/**
 * Static page.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary">
	<?php
	while ( have_posts() ) :
		the_post();

		get_template_part( 'template-parts/content-page' );
	endwhile;
	?>
</main>

<?php
get_footer();
