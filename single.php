<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */


get_header();
?>

<?php
if (have_rows('components', 'option')) {
    while (have_rows('components', 'option')) {
        the_row();

        get_template_part('template-parts/components/component', get_row_layout());
    }
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div class="container py-5">

        <header class="entry-header alignwide d-flex flex-column">
            <?php the_post_thumbnail(); ?>
            <?php the_title('<h1 class="h2-basic entry-title text-green mb-0">', '</h1>'); ?>

        </header><!-- .entry-header -->

        <div class="entry-content">
            <?php
            the_content();

            wp_link_pages(
                array(
                    'before'   => '<nav class="page-links" aria-label="' . esc_attr__('Page', 'bigelow') . '">',
                    'after'    => '</nav>',
                    /* translators: %: Page number. */
                    'pagelink' => esc_html__('Page %', 'bigelow'),
                )
            );
            ?>
        </div><!-- .entry-content -->

        <footer class="entry-footer default-max-width">

        </footer><!-- .entry-footer -->

        <?php if (!is_singular('attachment')) : ?>
            <?php get_template_part('template-parts/post/author-bio'); ?>
        <?php endif; ?>
    </div>
</article><!-- #post-<?php the_ID(); ?> -->

<?php
the_post_navigation(
    array(
        'prev_text' => '<span class="nav-subtitle p-md-4">' . esc_html__('Previous:', 'zb-boilerplate') . '</span> <span class="nav-title">%title</span>',
        'next_text' => '<span class="nav-subtitle">' . esc_html__('Next:', 'zb-boilerplate') . '</span> <span class="nav-title p-md-4">%title</span>',
    )
);
?>

<?php get_footer(); ?>