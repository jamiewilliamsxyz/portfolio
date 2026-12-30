<?php
$items     = jpt_get_lines( $args['field'] );
$list_link = get_field( $args['field'] . '_link' );

if ( ! $items ) {
	return;
}
?>

<div class="jpt-observe">
	<div class="jpt-about-subsection jpt-fade-in-left">
		<h3><?php echo esc_html( $args['heading'] ); ?></h3>

		<?php
		foreach ( $items as $item ) :
			list( $item_title, $item_dates, $item_url ) = array_pad( array_map( 'trim', explode( '|', $item ) ), 3, '' );
			?>
			<div class="jpt-about-subsection-content">
				<?php if ( $item_url ) : ?>
					<a href="<?php echo esc_url( $item_url ); ?>" target="_blank" rel="noopener">
						<p><?php echo esc_html( $item_title ); ?></p>
					</a>
				<?php else : ?>
					<p><?php echo esc_html( $item_title ); ?></p>
				<?php endif; ?>

				<p class="jpt-subtext"><?php echo esc_html( $item_dates ); ?></p>
			</div>
		<?php endforeach; ?>

		<?php
		if ( $list_link ) {
			jpt_print_link( $list_link['url'], $list_link['title'] );
		}
		?>
	</div>
</div>
