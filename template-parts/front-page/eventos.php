<?php

/**
 * Front page: "Próximos Eventos" — upcoming evento posters + ticket CTA.
 *
 * Each poster (featured image) already carries all display info, so cards
 * link straight out to their own evento_ticket_url — there is no
 * single-evento.php detail page in this pass. The shared CTA bar defaults to
 * the soonest upcoming event's ticket URL.
 *
 * evento_fecha is stored by ACF's date_time_picker as a fixed 'Y-m-d H:i:s'
 * string, which sorts correctly with a plain string comparison/orderby —
 * no numeric/date casting needed.
 *
 * @package Bootscore
 */

// Exit if accessed directly
defined('ABSPATH') || exit;

$ear_eventos_query = new WP_Query(array(
	'post_type'      => 'evento',
	'post_status'    => 'publish',
	'posts_per_page' => 3,
	'meta_key'       => 'evento_fecha',
	'orderby'        => 'meta_value',
	'order'          => 'ASC',
	'no_found_rows'  => true,
	'meta_query'     => array(
		array(
			'key'     => 'evento_fecha',
			'compare' => '>=',
			'value'   => current_time('Y-m-d H:i:s'),
		),
	),
));

if ($ear_eventos_query->have_posts()) :
	$ear_cta_url = get_field('evento_ticket_url', $ear_eventos_query->posts[0]->ID);
?>
	<section class="eventos-section">
		<div class="container">
			<h2 class="section-title">Próximos Eventos</h2>

			<div class="eventos-grid">
				<?php while ($ear_eventos_query->have_posts()) : $ear_eventos_query->the_post(); ?>
					<a href="<?php echo esc_url(get_field('evento_ticket_url')); ?>" target="_blank" rel="noopener noreferrer" class="evento-card">
						<?php the_post_thumbnail('large', array('class' => 'evento-card-img')); ?>
					</a>
				<?php endwhile; ?>
			</div>

			<?php if ($ear_cta_url) : ?>
				<a href="<?php echo esc_url($ear_cta_url); ?>" target="_blank" rel="noopener noreferrer" class="eventos-cta-bar">Adquirí tu ticket</a>
			<?php endif; ?>
		</div>
	</section>
<?php
endif;
wp_reset_postdata();
