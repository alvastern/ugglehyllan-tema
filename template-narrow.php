<?php
/**
 * Template Name: Smal sida
 *
 * @package Ugglehyllan
 */

get_header();
?>

<main class="container page-narrow" id="innehall">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<h1><?php the_title(); ?></h1>
		<?php the_content(); ?>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>