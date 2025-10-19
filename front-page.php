<?php get_header(); ?>

	<main id="primary" class="site-main">

	<!-- <div class="breadcrumbs">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<span class="pink"><a href="<?php bloginfo('url'); ?>">Home</a> <span class="sep sep-pink"></span></span> Blog	
				</div>
			</div>
		</div>
	</div> -->

	<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', 'page' );

		endwhile; // End of the loop.
	?>

	</main><!-- #main -->

<?php get_footer();
