<?php

/**
 * Template Name: Page Builder
 *
 * This is the template that displays the page builder.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package zb-boilerplate
 */

get_header();
?>

<div class="" id="content">

	<div class="row">

		<div class="col-md-12 content-area" id="primary">

			<main id="primary" class="site-main">


				<?php
				if (have_rows('components')) {
					// Loop through the components
					while (have_rows('components')) {
						// Setup section info
						the_row();
						get_template_part('template-parts/components/component-' . get_row_layout());
					}
				}

				?>

			</main><!-- #main -->

		</div><!-- #primary -->

	</div><!-- .row -->

</div><!-- #content -->

<?php
get_footer();
