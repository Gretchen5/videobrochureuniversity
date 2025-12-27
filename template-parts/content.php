<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package zb-boilerplate
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<div class="d-flex flex-column flex-md-row justify-content-center align-items-start gap-5 pb-4">
		<div class="blog-image-container col-12 col-md-6">
			<?php the_post_thumbnail($post->ID, 'large'); ?>
		</div>

		<div class="blog-image-container col-12 col-md-6 ps-md-4 ps-xl-0">
			<header class="entry-header">

				<?php
				the_title(
					sprintf('<h2 class="entry-title h2-basic"><a class="text-green blog-heading-link" href="%s" rel="bookmark">', esc_url(get_permalink())),
					'</a></h2>'
				);
				?>
				<?php if ('post' === get_post_type()) : ?>

					<div class="entry-meta">
						<?php
						zb_boilerplate_posted_on();

						?>
					</div><!-- .entry-meta -->

				<?php endif; ?>
			</header><!-- .entry-header -->
			<div class="entry-content">

				<?php
				the_excerpt();
				?>
				<a class="cta-btn-secondary" href="<?php the_permalink() ?>">Read More</a>

				<?php
				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . esc_html__('Pages:', 'zb-boilerplate'),
						'after'  => '</div>',
					)
				);
				?>

			</div><!-- .entry-content -->
		</div>
	</div>


</article><!-- #post-<?php the_ID(); ?> -->