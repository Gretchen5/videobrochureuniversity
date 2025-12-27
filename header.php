<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package zb-boilerplate
 */
$footer_logo = get_field('footer_logo', 'option') ? get_field('footer_logo', 'option') : '';
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site">
		<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'zb-boilerplate'); ?></a>

		<header id="masthead" class="site-header">
			<div class="site-branding">
				<?php

				if (is_front_page() && is_home()) :
				?>
					<h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></h1>
				<?php
				else :
				?>
					<p class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></p>
				<?php
				endif;
				$zb_boilerplate_description = get_bloginfo('description', 'display');
				if ($zb_boilerplate_description || is_customize_preview()) :
				?>
					<p class="site-description"><?php echo $zb_boilerplate_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
												?></p>
				<?php endif; ?>
			</div><!-- .site-branding -->
			<?php if (is_front_page()) { ?>
				<nav class="navbar navbar-expand-lg navbar-dark border-bottom" role="navigation">
				<?php } else { ?>
					<nav class="navbar navbar-expand-lg navbar-light bg-green border-bottom" role="navigation">
					<?php } ?>
					<div class="container d-flex justify-content-between">
						<a class="navbar-brand" href="/"><?php the_custom_logo(); ?></a>
						<!-- Brand and toggle get grouped for better mobile display -->
						<button id="navbar-toggler" class="navbar-toggler" type="button" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
							<span class="navbar-toggler-icon"></span>
						</button>

						<?php
						wp_nav_menu(array(
							'theme_location'  => 'primary',
							'depth'           => 2, // 1 = no dropdowns, 2 = with dropdowns.
							'container'       => 'div',
							'container_class' => 'navbar-collapse row',
							'container_id'    => 'navbar-collapse-1',
							'navbarSupportedContent', 'menu_class'      => 'nav navbar-nav justify-content-end w-100',
							'fallback_cb'     => 'WP_Bootstrap_Navwalker::fallback',
							'walker'          => new WP_Bootstrap_Navwalker(),
						));
						?>
						<div class="logo-container pb-4">
							<img width="250" src="<?php echo $footer_logo['url']; ?>" alt="<?php echo $footer_logo['alt']; ?>" style="max-width: 250px;">
						</div>
					</div>
					</nav><!-- #site-navigation -->
		</header><!-- #masthead -->