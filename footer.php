		<hr />
		<footer id="contact">
			<div class="jpt-footer-col">
				<h2 class="jpt-footer-title"><?php echo esc_html( get_theme_mod( 'jpt_footer_title' ) ); ?></h2>
				<p><?php echo esc_html( get_theme_mod( 'jpt_footer_text' ) ); ?></p>
				<nav aria-label="Footer"><?php jpt_print_menu( 'jpt-footer-menu' ); ?></nav>
			</div>

			<?php if ( ! is_404() ) : ?>
				<a class="jpt-footer-top-link" href="#top">↑ Top</a>
			<?php endif; ?>
		</footer>

		<?php wp_footer(); ?>
	</body>
</html>