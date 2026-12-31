<?php
$date       = get_field( 'jpt_date' );
$tech_stack = get_the_terms( get_the_ID(), 'jpt_technology' );
$is_lead    = 0 === $args['position'];
$img_width  = $args['position'] < 3 ? '464px' : '299px';
$img_attrs  = array(
	'alt'     => '',
	'loading' => 'lazy',
	'sizes'   => '(min-width: 1024px) ' . $img_width . ', (min-width: 800px) 50vw, calc(100vw - 4rem)',
);

if ( $is_lead ) {
	$img_attrs = array(
		'alt'           => '',
		'loading'       => 'eager',
		'fetchpriority' => 'high',
		'sizes'         => '(min-width: 1024px) 960px, calc(100vw - 4rem)',
	);
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( $is_lead ? 'jpt-card' : 'jpt-card jpt-observe' ); ?>>
	<div class="jpt-card-content-wrapper<?php echo $is_lead ? '' : ' jpt-fade-in-up'; ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="jpt-card-img" style="view-transition-name: jpt-project-<?php the_ID(); ?>">
				<?php the_post_thumbnail( 'full', $img_attrs ); ?>
			</div>
		<?php endif; ?>

		<div class="jpt-card-title-date-container">
			<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

			<?php if ( $date ) : ?>
				<p class="jpt-subtext"><?php echo esc_html( $date ); ?></p>
			<?php endif; ?>
		</div>

		<?php the_excerpt(); ?>

		<?php if ( ! is_wp_error( $tech_stack ) && ! empty( $tech_stack ) ) : ?>
			<ul class="jpt-inline-list jpt-subtext">
				<?php foreach ( $tech_stack as $tech ) : ?>
					<li><?php echo esc_html( $tech->name ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</article>
