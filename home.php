<?php
/**
 * Nyhetssidan med utvalda bilder, utdrag och länkar.
 *
 * @package Ugglehyllan
 */

get_header();
?>

<main class="container" id="innehall">
	<h1>Nyheter</h1>

	<?php if ( have_posts() ) : ?>
		<div class="grid">
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>

				<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
					<?php the_post_thumbnail( 'medium', array( 'class' => 'book-cover' ) ); ?>

					<div class="card-content">
						<h2><?php the_title(); ?></h2>
						<?php the_content(); ?>

                        <?php $order_page = get_page_by_path( 'bestall-bocker' ); ?>

                        <?php if ( $order_page ) : ?>
                            <a href="<?php echo esc_url( get_permalink( $order_page ) ); ?>">
                                Beställ boken
                            </a>
                        <?php endif; ?>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p>Det finns inga publicerade nyheter ännu.</p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>