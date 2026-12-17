<?php
/**
 * Startsida med redigerbart innehåll och senaste nyheterna.
 *
 * @package Ugglehyllan
 */

get_header();
?>

<main class="container" id="innehall">

	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>

	<section class="section">
		<h2>Nytt i bokhyllan</h2>

		<?php
		// Hämtar de två senaste publicerade nyheterna.
		$news = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 2,
				'ignore_sticky_posts' => true,
			)
		);
		?>

		<?php if ( $news->have_posts() ) : ?>
			<div class="grid">

				<?php while ( $news->have_posts() ) : ?>
					<?php $news->the_post(); ?>

					<article <?php post_class( 'card' ); ?>>
						<?php the_post_thumbnail( 'medium', array( 'class' => 'book-cover' ) ); ?>

						<div class="card-content">
							<h3><?php the_title(); ?></h3>
							<?php the_excerpt(); ?>

							<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) . '#post-' . get_the_ID() ); ?>">
                                Läs mer<span class="sr-only"> om <?php the_title(); ?></span>
                            </a>
						</div>
					</article>

				<?php endwhile; ?>

			</div>
		<?php endif; ?>

		<?php wp_reset_postdata(); ?>

	</section>

</main>

<?php get_footer(); ?>