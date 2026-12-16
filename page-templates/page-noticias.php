<?php

/**
 * Template Name: Noticias
 *
 * News listing: the page's own content as an intro, then the latest posts in
 * the "Novedades" category. Page 1 opens with the newest post as a lead story
 * followed by a card grid; later pages show the grid only. Paginated at
 * /<page>/page/N/.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Bootscore
 */

// Exit if accessed directly
defined('ABSPATH') || exit;

// Posts shown in the grid on every page (page 1 adds the lead story on top).
$ear_noticias_per_page = 9;

$ear_noticias_paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
$ear_noticias_first = (1 === $ear_noticias_paged);

$ear_noticias_query = new WP_Query(array(
	'post_type'           => 'post',
	'category_name'       => 'novedades',
	'post_status'         => 'publish',
	'orderby'             => 'date',
	'order'               => 'DESC',
	'ignore_sticky_posts' => true,
	// Page 1 holds the lead story plus a full grid; later pages skip past it.
	'posts_per_page'      => $ear_noticias_first ? $ear_noticias_per_page + 1 : $ear_noticias_per_page,
	'offset'              => $ear_noticias_first ? 0 : 1 + ($ear_noticias_paged - 1) * $ear_noticias_per_page,
));

// "offset" breaks WP's own max_num_pages, so count pages from the grid size.
$ear_noticias_pages = (int) max(1, ceil(($ear_noticias_query->found_posts - 1) / $ear_noticias_per_page));

/**
 * Thumbnail (or a placeholder when the post has none), with the play-icon
 * overlay used on the front page when the post links a video.
 */
$ear_noticias_media = function ($size) {
	$video_url = function_exists('get_field') ? get_field('novedad_video_url') : '';
	?>
	<a href="<?php the_permalink(); ?>" class="noticia-media" tabindex="-1" aria-hidden="true">
		<?php if (has_post_thumbnail()) : ?>
			<?php the_post_thumbnail($size, array('class' => 'noticia-img', 'alt' => '')); ?>
		<?php else : ?>
			<span class="noticia-img-placeholder"><i class="fa-regular fa-newspaper"></i></span>
		<?php endif; ?>
		<?php if ($video_url) : ?>
			<span class="novedad-card-play-icon"><i class="fa-solid fa-play"></i></span>
		<?php endif; ?>
	</a>
	<?php
};

$ear_noticias_date = function () {
	?>
	<p class="noticia-date">
		<i class="fa-regular fa-calendar" aria-hidden="true"></i>
		<time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
	</p>
	<?php
};

get_header();
?>

<div id="content" class="site-content container pt-4 pb-5 noticias-page">
	<div id="primary" class="content-area">

		<main id="main" class="site-main">

			<?php the_post(); ?>

			<header class="noticias-header">
				<?php the_title('<h1 class="entry-title noticias-title">', '</h1>'); ?>
				<?php if ($ear_noticias_first && '' !== trim(get_the_content())) : ?>
					<div class="noticias-intro entry-content">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>
			</header>

			<?php if ($ear_noticias_query->have_posts()) : ?>

				<?php
				if ($ear_noticias_first) :
					$ear_noticias_query->the_post();
				?>
					<article id="post-<?php the_ID(); ?>" <?php post_class('noticia-lead'); ?>>
						<div class="row g-0">
							<div class="col-lg-7">
								<?php $ear_noticias_media('large'); ?>
							</div>
							<div class="col-lg-5">
								<div class="noticia-lead-body">
									<?php $ear_noticias_date(); ?>
									<h2 class="noticia-lead-title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h2>
									<p class="noticia-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 40)); ?></p>
									<a href="<?php the_permalink(); ?>" class="btn btn-primary noticia-lead-btn">
										Leer noticia<span class="visually-hidden">: <?php the_title(); ?></span>
										<i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>
									</a>
								</div>
							</div>
						</div>
					</article>
				<?php endif; ?>

				<?php if ($ear_noticias_query->have_posts()) : ?>
					<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 noticias-grid">
						<?php
						while ($ear_noticias_query->have_posts()) :
							$ear_noticias_query->the_post();
						?>
							<div class="col">
								<article id="post-<?php the_ID(); ?>" <?php post_class('noticia-card'); ?>>
									<?php $ear_noticias_media('medium_large'); ?>
									<div class="noticia-card-body">
										<?php $ear_noticias_date(); ?>
										<h2 class="noticia-card-title">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h2>
										<p class="noticia-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
										<a href="<?php the_permalink(); ?>" class="noticia-read-more">
											Leer más<span class="visually-hidden">: <?php the_title(); ?></span>
											<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
										</a>
									</div>
								</article>
							</div>
						<?php endwhile; ?>
					</div>
				<?php endif; ?>

				<div class="noticias-pagination">
					<?php
					// bootscore_pagination() reads the current page from the $paged global.
					$GLOBALS['paged'] = $ear_noticias_paged;
					bootscore_pagination($ear_noticias_pages);
					?>
				</div>

			<?php else : ?>
				<p class="noticias-empty">Todavía no hay noticias publicadas.</p>
			<?php endif; ?>

			<?php wp_reset_postdata(); ?>

		</main>

	</div>
</div>

<?php
get_footer();
