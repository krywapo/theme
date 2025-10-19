<?php get_header(); ?>

	<main id="primary" class="site-main latest-posts">

		<div class="breadcrumbs">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<span class="pink"><a href="<?php bloginfo('url'); ?>">Home</a> <span class="sep sep-pink"></span></span>
						<span class="pink"><a href="<?php bloginfo('url'); ?>">Blog</a> <span class="sep sep-pink"></span></span> Wyszukiwana fraza: <?php echo get_search_query(); ?>
					</div>
				</div>
			</div>
		</div>

		<div class="title-row">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<h1 class="page-title" data-aos="fade-right">
							<?php
							/* translators: %s: search query. */
							printf( esc_html__( 'Wyniki wyszukiwania dla: %s', 'theme' ), '<span>' . get_search_query() . '</span>' );
							?>
						</h1>
					</div>
				</div>
			</div>
		</div>

		<div class="container-fluid">
			
			<div class="row">

				<?php
				if ( have_posts() ) :

					/* Start the Loop */
					while ( have_posts() ) :
						the_post();

						/*
						* Include the Post-Type-specific template for the content.
						* If you want to override this in a child theme, then include a file
						* called content-___.php (where ___ is the Post Type name) and that will be used instead.
						*/
						get_template_part( 'template-parts/content', 'search' );

					endwhile;

					pagination();

				else :

					get_template_part( 'template-parts/content', 'none' );

				endif;
				?>

			</div>

		</div>

	</main><!-- #main -->

<?php get_footer();
