<?php
get_header();

$projects = jpt_get_projects();
?>

<main class="jpt-front-page">
	<section class="jpt-intro">
		<?php
		echo wp_get_attachment_image(
			get_theme_mod( 'custom_logo' ),
			'full',
			false,
			array(
				'class' => 'jpt-intro-img',
				'alt'   => '',
				'sizes' => '(min-width: 800px) 216px, 64px',
			)
		);
		?>

		<div class="jpt-intro-title">
			<h1><?php bloginfo( 'name' ); ?> <span class="jpt-heading-emoji" aria-hidden="true">💻</span></h1>
			<p class="jpt-intro-tagline"><?php bloginfo( 'description' ); ?></p>
		</div>

		<div class="jpt-intro-content">
			<div class="jpt-intro-text"><?php echo wp_kses_post( get_field( 'jpt_intro' ) ); ?></div>
			<nav aria-label="Contact"><?php jpt_print_menu( 'jpt-footer-menu' ); ?></nav>
		</div>
	</section>
	<hr />

	<?php if ( $projects->have_posts() ) : ?>
		<section id="projects">
			<h2>Projects</h2>

			<div class="jpt-projects">
				<?php
				while ( $projects->have_posts() ) :
					$projects->the_post();
					get_template_part( 'template-parts/project/card', null, array( 'position' => $projects->current_post ) );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</section>
		<hr />
	<?php endif; ?>

	<section id="about">
		<h2>About Me</h2>

		<div class="jpt-about-container">
			<div class="jpt-about-col">
				<?php
				get_template_part( 'template-parts/about-section/my-story' );
				get_template_part( 'template-parts/about-section/skills-and-tools' );
				?>
			</div>
			<div class="jpt-about-col">
				<?php
				$lists = array(
					'jpt_experience'     => 'Experience',
					'jpt_certifications' => 'Certifications',
					'jpt_education'      => 'Education',
				);

				foreach ( $lists as $field => $heading ) {
					get_template_part(
						'template-parts/about-section/list',
						null,
						array(
							'field'   => $field,
							'heading' => $heading,
						)
					);
				}
				?>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
