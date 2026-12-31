		<hr />
		<footer>
			<div class="jpt-footer-col">
				<p class="jpt-footer-title"><?php echo esc_html( get_theme_mod( 'jpt_footer_title' ) ); ?></p>
				<p class="jpt-subtext"><?php echo esc_html( get_theme_mod( 'jpt_footer_text' ) ); ?></p>
			</div>

			<div class="jpt-footer-col">
				<nav aria-label="Footer"><?php jpt_print_menu(); ?></nav>

				<?php if ( ! is_404() ) : ?>
					<a href="#top">↑ Top</a>
				<?php endif; ?>
			</div>
		</footer>

		<?php wp_footer(); ?>
	</body>
</html>