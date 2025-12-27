<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package zb-boilerplate
 */

use WPForms\SmartTags\SmartTag\Date;

$container = get_theme_mod('understrap_container_type');
$footer_logo = get_field('footer_logo', 'option') ? get_field('footer_logo', 'option') : '';
$contact_info = get_field('contact_info', 'option');
?>

<footer id="colophon" class="site-footer bg-gray">
	<div class="footer-content container pt-5 d-flex flex-column justify-content-center align-items-center">
		<div class="col-12 company-info">
			<div class="footer-logo-container col-12 d-flex justify-content-center">
				<div class="logo pb-4">
					<a href="/"><img width="250" src="<?php echo $footer_logo['url']; ?>" alt="<?php echo $footer_logo['alt']; ?>" style="max-width: 250px;"></a>
				</div>
			</div>
		</div>
		<div class="col-12 footer-menu d-flex flex-column align-items-center">
			<?php if (have_rows('footer_menu_repeater', 'option')) { ?>
				<ul class="footer-menu-repeater d-flex flex-row gap-3 ms-0 ps-0 align-items-center">
					<?php while (have_rows('footer_menu_repeater', 'option')) {
						the_row();

						$menu_link = get_sub_field('menu_link') ? get_sub_field('menu_link') : '';
					?>
						<li class="">
							<a class="menu-link text-center text-md-start" href="<?php echo $menu_link['url']; ?>" target="<?php echo $menu_link['target']; ?>"><?php echo $menu_link['title']; ?></a>
						</li>

					<?php } ?>

				</ul>
			<?php } ?>
		</div>

	</div>
	<div class="site-info text-center pb-4">
		Copyright © Video Brochure University <?php echo date('Y'); ?> All rights reserved.
	</div><!-- .site-info -->
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

<!-- Modal -->
<div class="modal fade show" id="cookieBanner" tabindex="-1" aria-labelledby="cookieBannerLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-bottom-left">
		<div class="modal-content">
			<div class="modal-body text-center d-flex flex-column align-items-center">
				<p>We value your privacy. We use cookies to improve your experience and never sell your information. Learn more about our <a href="/privacy-policy">Privacy Policy</a>.</p>
				<button id="closeModal" type="button" class="btn cta-btn-cookies text-center" data-bs-dismiss="modal" aria-label="Close">Understood</button>
			</div>
		</div>
	</div>
</div>

</body>

</html>