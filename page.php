<?php get_header(); ?>

	<main id="primary" class="site-main">

		<div class="breadcrumbs">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<span class="pink"><a href="<?php bloginfo('url'); ?>">Home</a> <span class="sep sep-pink"></span></span> 
						<?php $post = $wp_query->get_queried_object(); 
						
						if(!empty($post->post_parent)) :
							echo '<a href="'.get_the_permalink($post->post_parent).'">'.get_the_title($post->post_parent).'</a>';
							echo '<span class="sep sep-pink"></span>';
						endif;
						
						echo $pagename = $post->post_title; ?>
					</div>
				</div>
			</div>
		</div>

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', 'page' );

		endwhile; // End of the loop.
		?>

	</main><!-- #main -->

<?php get_footer();
