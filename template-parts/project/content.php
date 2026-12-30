<?php
$tech_stack   = get_the_terms( get_the_ID(), 'jpt_technology' );
$date         = get_field( 'jpt_date' );
$github_url   = get_field( 'jpt_github_url' );
$github_url_2 = get_field( 'jpt_github_url_2' );
$live_url     = get_field( 'jpt_live_url' );
$content      = get_field( 'jpt_content' );
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'jpt-post' ); ?>>
	<section class="jpt-post-hero">
		<a class="jpt-project-back-home-link" href="<?php echo esc_url( get_home_url() ); ?>">← Home</a>

		<div>
			<h1><?php the_title(); ?></h1>

			<?php if ( $date ) : ?>
				<p class="jpt-subtext"><?php echo esc_html( $date ); ?></p>
			<?php endif; ?>
		</div>

		<?php
		the_post_thumbnail(
			'full',
			array(
				'class'         => 'jpt-project-thumb',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'decoding'      => 'sync',
			)
		);
		?>

		<div class="jpt-project-info">
			<div class="jpt-observe">
				<div class="jpt-project-info-block jpt-fade-in-up">
					<h2>Description</h2>
					<?php the_excerpt(); ?>
				</div>
			</div>

			<?php
			if ( ! is_wp_error( $tech_stack ) && ! empty( $tech_stack ) ) :
				?>
				<div class="jpt-observe">
					<div class="jpt-project-info-block jpt-fade-in-up">
						<h2>Tech Stack</h2>

						<ul class="jpt-project-tech">
							<?php foreach ( $tech_stack as $tech ) : ?>
								<li><?php echo esc_html( $tech->name ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
				<?php
			endif;
			?>

			<div class="jpt-observe">
				<div class="jpt-project-info-block jpt-fade-in-up">
					<h2>Links</h2>
					<?php
					jpt_print_link( $live_url, 'Live Site ↗' );
					jpt_print_link( $github_url, 'GitHub ↗' );
					jpt_print_link( $github_url_2, 'GitHub 2 ↗' );
					?>
				</div>
			</div>
		</div>
	</section>

	<hr />

	<section class="jpt-rich-text">
		<div><?php echo wp_kses_post( $content ); ?></div>
	</section>
</article>