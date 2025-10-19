<?php get_header(); ?>

	<main id="primary" class="site-main latest-posts">

		<div class="breadcrumbs">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<span class="pink"><a href="<?php bloginfo('url'); ?>">Home</a> <span class="sep sep-pink"></span></span>
						<span class="pink"><a href="<?php bloginfo('url'); ?>">Blog</a> <span class="sep sep-pink"></span></span> Wszystkie artykuły
					</div>
				</div>
			</div>
		</div>

		<div class="title-row">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<header data-aos="fade-right">
							<h1><?php echo apply_filters( 'the_title', get_the_title( get_option( 'page_for_posts' ) ) ); ?></h1>
						</header>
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
						get_template_part( 'template-parts/content', 'post-item' );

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
