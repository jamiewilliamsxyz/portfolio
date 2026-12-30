<?php
$skills = jpt_get_lines( 'jpt_skills' );

if ( ! $skills ) {
	return;
}
?>

<div class="jpt-observe">
	<div class="jpt-about-subsection jpt-fade-in-left">
		<h3>Skills &amp; Tools</h3>

		<ul class="jpt-skills-and-tools">
			<?php foreach ( $skills as $skill ) : ?>
				<li><?php echo esc_html( $skill ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</div>
