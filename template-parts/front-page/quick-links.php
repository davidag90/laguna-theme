<?php

/**
 * Front page: row of "Acceso Rápido" pill buttons.
 *
 * Sourced from the acceso_rapido CPT (eventos-accesos-rapidos plugin),
 * ordered by the admin-editable menu_order. Not capped to a fixed count —
 * the .quick-links-row layout wraps gracefully for any number of entries.
 *
 * @package Bootscore
 */

// Exit if accessed directly
defined('ABSPATH') || exit;

$ear_accesos_query = new WP_Query(array(
	'post_type'      => 'acceso_rapido',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'no_found_rows'  => true,
));

if ($ear_accesos_query->have_posts()) :
?>
	<section class="quick-links">
		<div class="container">
			<div class="quick-links-row">
				<?php
				$ear_i = 0;
				while ($ear_accesos_query->have_posts()) :
					$ear_accesos_query->the_post();
					$ear_i++;

					$ear_icono = get_field('acceso_icono');
					$ear_url   = get_field('acceso_url');
					$ear_color = get_field('acceso_color');

					$ear_color_class = $ear_color
						? 'quick-link-' . $ear_color
						: 'quick-link-color-' . ((($ear_i - 1) % 6) + 1);
				?>
					<a href="<?php echo esc_url($ear_url); ?>" class="quick-link-pill <?php echo esc_attr($ear_color_class); ?>">
						<span class="quick-link-icon" aria-hidden="true"><i class="<?php echo esc_attr($ear_icono); ?>"></i></span>
						<span class="quick-link-label"><?php the_title(); ?></span>
					</a>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
<?php
endif;
wp_reset_postdata();
