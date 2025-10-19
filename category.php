<?php get_header(); ?>

	<main id="primary" class="site-main latest-posts">

		<div class="breadcrumbs">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<span class="pink"><a href="<?php bloginfo('url'); ?>">Home</a> <span class="sep sep-pink"></span></span>
						<span class="pink"><a href="<?php bloginfo('url'); ?>">Blog</a> <span class="sep sep-pink"></span></span>
						<?php echo single_cat_title('', false); ?>
					</div>
				</div>
			</div>
		</div>

		<div class="title-row">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<header data-aos="fade-right">
							<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
						</header>
					</div>
				</div>
			</div>
		</div>
				
		<div class="container-fluid">
			<div class="row">

				<?php if ( have_posts() ) : ?>

					<?php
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

		<div class="categories-list">
			<div class="container-fluid">

				<div class="row">
					<div class="col-12">
						<h2>
							<?php the_field('more_cats', 'options'); ?>
						</h2>
					</div>
				</div>

				<div class="row">

					<?php
						$category = get_category( get_query_var( 'cat' ) );
						$cat_id = $category->cat_ID;

						$args = array(  
							'hide_empty'               => 1,    
							'exclude'                  =>array(1,1137, 1138, $cat_id, 1161) // desire id
						); 
						
						$cat_list = get_categories($args);
					?>

					<?php 
						$i = 100; 
						foreach($cat_list as $cat) :  
					?>

						<div class="col-md-4" data-aos="fade-up" data-aos-delay="<?php echo $i; ?>">
							<div class="cat">
								<a href="/category/<?php echo $cat->slug; ?>">
									<?php echo $cat->name; ?>
								</a>
							</div>
						</div>

					<?php 
						$i = $i + 100; 
						endforeach; 
					?>
				</div>
			</div>
		</div>

	</main><!-- #main -->

<?php get_footer();
