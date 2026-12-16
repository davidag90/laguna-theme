<?php

/**
 * Front page: "Novedades" — latest posts in the Novedades category.
 *
 * A card shows a play-icon overlay when its novedad_video_url ACF field
 * (only present on posts tagged Novedades) is set.
 *
 * @package Bootscore
 */

// Exit if accessed directly
defined('ABSPATH') || exit;

$ear_novedades_query = new WP_Query(array(
	'post_type'      => 'post',
	'category_name'  => 'novedades',
	'post_status'    => 'publish',
	'posts_per_page' => 3,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'no_found_rows'  => true,
));

if ($ear_novedades_query->have_posts()) :
?>
	<section class="novedades-section">
		<div class="container">
			<h2 class="section-title">Novedades</h2>

			<div class="novedades-grid">
				<?php
				while ($ear_novedades_query->have_posts()) :
					$ear_novedades_query->the_post();
					$ear_video_url = get_field('novedad_video_url');
				?>
					<a href="<?php the_permalink(); ?>" class="novedad-card">
						<span class="novedad-card-img-wrap">
							<?php the_post_thumbnail('large', array('class' => 'novedad-card-img')); ?>
							<?php if ($ear_video_url) : ?>
								<span class="novedad-card-play-icon" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
							<?php endif; ?>
						</span>
						<span class="novedad-card-caption"><?php the_title(); ?></span>
					</a>
				<?php endwhile; ?>
			</div>

			<?php
			// Link to the page that uses the "Noticias" template, if one exists.
			$ear_noticias_page_ids = get_posts(array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'meta_key'      => '_wp_page_template',
				'meta_value'    => 'page-templates/page-noticias.php',
				'numberposts'   => 1,
				'fields'        => 'ids',
				'no_found_rows' => true,
			));
			if ($ear_noticias_page_ids) :
			?>
				<a href="<?php echo esc_url(get_permalink($ear_noticias_page_ids[0])); ?>" class="btn btn-outline-primary novedades-more-btn">
					Ver todas las noticias <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>
				</a>
			<?php endif; ?>
		</div>
	</section>
<?php
endif;
wp_reset_postdata();
