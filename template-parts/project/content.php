<?php
$tech_stack   = get_the_terms( get_the_ID(), 'jpt_technology' );
$date         = get_field( 'jpt_date' );
$next_project = jpt_get_next_project();

list( $content, $headings ) = jpt_get_project_content();

$allowed_html         = wp_kses_allowed_html( 'post' );
$allowed_html['img'] += array(
	'srcset'   => true,
	'sizes'    => true,
	'decoding' => true,
);
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'jpt-post' ); ?>>
	<a class="jpt-project-back-home-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">← Home</a>

	<div>
		<h1><?php the_title(); ?></h1>

		<?php if ( $date ) : ?>
			<p class="jpt-subtext"><?php echo esc_html( $date ); ?></p>
		<?php endif; ?>

		<div class="jpt-project-intro"><?php the_excerpt(); ?></div>
		<div class="jpt-project-top-links"><?php get_template_part( 'template-parts/project/links' ); ?></div>
	</div>

	<?php
	the_post_thumbnail(
		'full',
		array(
			'class'         => 'jpt-project-thumb',
			'style'         => 'view-transition-name: jpt-project-' . get_the_ID(),
			'loading'       => 'eager',
			'fetchpriority' => 'high',
			'decoding'      => 'sync',
			'sizes'         => '(min-width: 1024px) 960px, calc(100vw - 4rem)',
		)
	);
	?>

	<div class="jpt-project-body">
		<aside class="jpt-project-details">
			<div class="jpt-project-links">
				<h2>Links</h2>
				<?php get_template_part( 'template-parts/project/links' ); ?>
			</div>

			<?php if ( ! is_wp_error( $tech_stack ) && ! empty( $tech_stack ) ) : ?>
				<div>
					<h2>Tech Stack</h2>

					<ul class="jpt-inline-list">
						<?php foreach ( $tech_stack as $tech ) : ?>
							<li><?php echo esc_html( $tech->name ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( count( $headings ) > 2 ) : ?>
				<nav aria-labelledby="contents">
					<h2 id="contents">Contents</h2>

					<ul>
						<?php foreach ( $headings as $heading_id => $heading ) : ?>
							<li><a href="#<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $heading ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
		</aside>

		<div class="jpt-rich-text jpt-project-content"><?php echo wp_kses( $content, $allowed_html ); ?></div>
	</div>

	<hr />

	<nav class="jpt-next-project jpt-block-link" aria-label="Next project">
		<div>
			<p class="jpt-subtext">Next project</p>
			<p class="jpt-next-project-title">
				<a href="<?php the_permalink( $next_project ); ?>"><?php echo esc_html( get_the_title( $next_project ) ); ?></a>
			</p>
		</div>
		<div class="jpt-block-link-img">
			<?php
			echo get_the_post_thumbnail(
				$next_project,
				'medium_large',
				array(
					'alt'     => '',
					'loading' => 'lazy',
					'sizes'   => '(min-width: 800px) 256px, 128px',
				)
			);
			?>
		</div>
	</nav>

	<dialog class="jpt-lightbox" aria-labelledby="jpt-lightbox-caption">
		<div class="jpt-lightbox-bar">
			<p aria-live="polite">
				<span id="jpt-lightbox-caption"></span>
				<span class="jpt-lightbox-count"></span>
			</p>
			<button type="button" data-step="-1" aria-label="Previous screenshot">←</button>
			<button type="button" data-step="1" aria-label="Next screenshot">→</button>
			<form method="dialog"><button aria-label="Close">✕</button></form>
		</div>
		<div class="jpt-lightbox-stage" role="group" aria-labelledby="jpt-lightbox-caption" tabindex="0" autofocus></div>
	</dialog>
</article>
