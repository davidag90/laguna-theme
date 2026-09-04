<?php

/**
 * The template for displaying the homepage.
 *
 * Takes priority over page_on_front's assigned page template per the WP
 * template hierarchy. Fully custom/query-driven — no the_content() loop.
 *
 * @package Bootscore
 */

// Exit if accessed directly
defined('ABSPATH') || exit;

get_header();
?>

<div id="content" class="site-content front-page">
	<main id="primary" class="site-main">

		<?php
		get_template_part('template-parts/front-page/hero');
		get_template_part('template-parts/front-page/quick-links');
		get_template_part('template-parts/front-page/eventos');
		get_template_part('template-parts/front-page/novedades');
		?>

	</main>
</div>

<?php
get_footer();
