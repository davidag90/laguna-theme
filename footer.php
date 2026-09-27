<?php

/**
 * The footer for our theme.
 *
 * Full override of the parent's generic widget-area footer (same approach
 * already taken for header.php) to match the bespoke homepage design:
 * social row, blurb, logo + contact info, centered copyright. Reuses the
 * 'top-bar' widget area a second time for the social icons row so editing
 * Widgets > Top Bar updates both the header and this footer from one place.
 *
 * @package Bootscore
 */

// Exit if accessed directly
defined('ABSPATH') || exit;

?>

<?php do_action('bootscore_before_footer'); ?>

<footer id="footer" class="bootscore-footer site-footer">

	<div class="site-footer-social">
		<div class="container">
			<h2 class="site-footer-heading">Conectá con Laguna Larga</h2>

			<?php if (is_active_sidebar('top-bar')) : ?>
				<div class="site-footer-social-icons">
					<?php dynamic_sidebar('top-bar'); ?>
				</div>
			<?php endif; ?>

			<p class="site-footer-blurb">Seguí todas las novedades, eventos y servicios municipales<br>en nuestras redes sociales oficiales</p>
		</div>
	</div>

	<div class="site-footer-columns">
		<div class="container">
			<div class="row align-items-center">

				<div class="col-12 col-lg-4 site-footer-logo">
					<img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/logo/logo-laguna.webp'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?> Logo">
				</div>

				<div class="col-12 col-lg-8 site-footer-contact">
					<p><i class="fa-regular fa-clock" aria-hidden="true"></i> Lunes a Viernes de 7 a 13hs.</p>
					<p><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Libertad 8, Laguna Larga (5974)<br>Córdoba, Argentina</p>
					<p>
						<i class="fa-solid fa-phone" aria-hidden="true"></i> (+549) 03572480101<br>
						<i class="fa-solid fa-phone" aria-hidden="true"></i> (+549) 3572672982
					</p>
					<p><i class="fa-solid fa-envelope" aria-hidden="true"></i> municipiolagunalarga@gmail.com</p>
				</div>

			</div>
		</div>
	</div>

	<div class="<?= esc_attr(apply_filters('bootscore/class/footer/info', 'bg-body-tertiary text-body-secondary border-top py-2 text-center')); ?> bootscore-footer-info">
		<div class="<?= esc_attr(apply_filters('bootscore/class/container', 'container', 'footer-info')); ?>">
			<div class="small bootscore-copyright"><span class="cr-symbol">&copy;</span>&nbsp;<?= esc_html(date_i18n('Y')); ?> <?= esc_html(get_bloginfo('name')); ?> / Todos los derechos reservados</div>
		</div>
	</div>

</footer>

<!-- To top button -->
<a href="#" class="<?= esc_attr(apply_filters('bootscore/class/footer/to_top_button', 'btn btn-primary shadow')); ?> position-fixed zi-1000 top-button" role="button" aria-label="<?php esc_attr_e('Return to top', 'bootscore'); ?>"><?= wp_kses_post(apply_filters('bootscore/icon/chevron-up', '<i class="fa-solid fa-chevron-up" aria-hidden="true"></i>')); ?></a>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>
