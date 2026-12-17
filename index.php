<?php
/**
 * Temats reservmall.
 *
 * @package Ugglehyllan
 */

get_header();
?>

<main class="container" id="innehall">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article <?php post_class(); ?>>
				<h2><?php the_title(); ?></h2>
				<?php the_content(); ?>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<h1><?php bloginfo( 'name' ); ?></h1>
		<p>Här kommer innehållet för Ugglehyllan.</p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>