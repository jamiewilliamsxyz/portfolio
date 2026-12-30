<?php
get_header();

$projects = jpt_get_projects();
?>

<main class="jpt-front-page">
	<section>
		<h2>About Me <span class="jpt-heading-emoji">👨‍💻</span></h2>

		<div class="jpt-about-container">
			<?php get_template_part( 'template-parts/about-section/my-story' ); ?>
			<hr class="jpt-divider-mobile" />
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

				get_template_part( 'template-parts/about-section/skills-and-tools' );
				?>
			</div>
		</div>
	</section>

	<?php if ( $projects->have_posts() ) : ?>
		<hr />
		<section>
			<h2>Projects <span class="jpt-heading-emoji">📂</span></h2>

			<div>
				<?php
				while ( $projects->have_posts() ) :
					$projects->the_post();
					get_template_part( 'template-parts/project/card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>