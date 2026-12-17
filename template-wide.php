<?php
/**
 * Template Name: Bred sida
 *
 * @package Ugglehyllan
 */

get_header();
?>

<main class="container page-wide" id="innehall">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<h1><?php the_title(); ?></h1>
		<?php the_content(); ?>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>