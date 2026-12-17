<?php
/**
 * Temats gemensamma sidfot.
 *
 * @package Ugglehyllan
 */

?>

<footer class="site-footer">
	<div class="container footer-inner">

		<p>Ugglehyllan – en fiktiv bokhandel.</p>

		<?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
			<div class="footer-widgets">
				<?php dynamic_sidebar( 'footer-widgets' ); ?>
			</div>
		<?php endif; ?>

	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>