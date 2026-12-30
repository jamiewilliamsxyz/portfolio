		<hr />
		<footer>
			<?php if ( ! is_404() ) : ?>
				<a href="#top">↑ Top</a>
			<?php endif; ?>

			<p class="jpt-footer-title"><?php echo esc_html( get_theme_mod( 'jpt_footer_title' ) ); ?></p>
			<p class="jpt-subtext"><?php echo esc_html( get_theme_mod( 'jpt_footer_text' ) ); ?></p>
		</footer>

		<?php wp_footer(); ?>
	</body>
</html>