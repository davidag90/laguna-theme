<?php

/**
 * Front page: hero banner with headline and search box.
 *
 * Headline and background images are hardcoded for this pass (not yet
 * admin-editable). The search form submits real WordPress search (?s=).
 *
 * @package Bootscore
 */

// Exit if accessed directly
defined('ABSPATH') || exit;
?>

<section class="hero">
	<div class="hero-bg">
		<div class="hero-bg-image hero-bg-image--left" style="background-image:url('<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/hero/hero-left.webp'); ?>');"></div>
		<div class="hero-bg-image hero-bg-image--right" style="background-image:url('<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/hero/hero-right.webp'); ?>');"></div>
	</div>

	<div class="hero-overlay"></div>

	<div class="container hero-content">
		<h1 class="hero-headline">Transformamos<br>los espacios públicos</h1>

		<div class="hero-search">
			<h2 class="hero-search-title">¿En qué podemos ayudarte?</h2>

			<form class="hero-search-form" method="get" action="<?php echo esc_url(home_url('/')); ?>" role="search">
				<label for="hero-search-input" class="visually-hidden">Buscar</label>
				<span class="hero-search-icon" aria-hidden="true"><i class="fa-solid fa-magnifying-glass"></i></span>
				<input type="text" id="hero-search-input" name="s" class="hero-search-input" placeholder="Servicios, Trámites, etc." value="<?php echo esc_attr(get_search_query()); ?>">
				<button type="submit" class="hero-search-submit">
					<span class="visually-hidden">Buscar</span>
					<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
				</button>
			</form>
		</div>
	</div>
</section>
