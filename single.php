<?php get_header(); ?>

	<main id="primary" class="site-main">

		<div class="breadcrumbs">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<span class="pink"><a href="<?php bloginfo('url'); ?>">Home</a> <span class="sep sep-pink"></span></span>
						<span class="pink"><a href="<?php bloginfo('url'); ?>">Blog</a> <span class="sep sep-pink"></span></span>
						<?php 
							global $post;
							$postcats = get_the_category( $post->ID );
							foreach($postcats as $postcat) {
								if($postcat->parent == 0) {
									?>
										<span class="pink"><a href="<?php bloginfo('url'); ?>/category/<?php echo $postcat->slug; ?>"><?php echo $postcat->name; ?></a> <span class="sep sep-pink"></span></span>
									<?php
								}
							}
						?>
						<?php the_title(); ?> 
					</div>
				</div>
			</div>
		</div>

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content' );

		endwhile; // End of the loop.
		?>

		<div class="about-author">

			<?php
				global $post; 

				$author_id = $post->post_author; 
				$author_name = get_the_author_meta('display_name', $author_id);
				$author_url = get_the_author_meta('user_nicename', $author_id);
				$image = get_field('profil_image', 'user_'. $author_id );
				$desc = get_field('desc', 'user_'. $author_id );
				$mail = get_field('mail', 'user_'. $author_id );
				$position = get_field('position', 'user_'. $author_id );
				$linkedin = get_field('linkedin', 'user_'. $author_id );
				$author = get_field('author', 'user_'. $author_id );
			?>

			<div class="author">
				<div class="author-main">
					<div class="container-fluid">
						<div class="row align-items-center">
							
							<div class="col-md-5" data-aos="fade-right">
								<img src="<?php echo $image; ?>" alt="">
							</div>

							<div class="col-md-7 ms-auto" data-aos="fade-left">

								<div class="about-title">
									<?php the_field('about_title', 'options');?>
								</div>

								<div class="name">
									<?php echo $author_name; ?>
								</div>

								<div class="position">
									<?php echo $position; ?>
								</div>

								<div class="row buttons-row row buttons-row align-items-center">
									<div class="col">
										<?php //if($author == true) : ?>
											<?php if ( have_posts() ) :  ?>
												<a class="articles-button" href="<?php bloginfo('url'); ?>/author/<?php echo $author_url; ?>">
													<?php the_field('articles', 'options'); ?>
												</a>
											<?php endif; ?>
										<?php //endif; ?>
									</div>
									<div class="col">
										<?php if(!empty($linkedin)) : ?>
											<a class="linkedin-button" href="<?php echo $linkedin; ?>">
												<img src="<?php bloginfo('template_url'); ?>/assets/img/linkedin.svg" alt="mail">
											</a>
										<?php endif; ?>
									</div>
								</div>

								<div class="desc">
									<?php echo $desc; ?>
								</div>
								
							</div>

						</div>
					</div>
				</div>
			</div>

			<div class="newsletter" data-aos="fade-in" data-aos-duration="1000" data-aos-delay="200">
				<?php echo do_shortcode(get_field('shortcode_news', 'options')); ?>
			</div>

			<!-- <div class="know-more">
				<div class="container-fluid">
					<div class="row title">
						<h2><?php //the_field('know_more', 'options'); ?></h2>
					</div>

					<div class="row">
						<?php //get_template_part( 'template-parts/content', 'know-more-boxes' ); ?>
					</div>
				</div>
			</div> -->

			<div class="new-posts">
				<div class="container-fluid">
					<div class="row title">
						<h2><?php the_field('news_title', 'options'); ?></h2>
					</div>

					<div class="row">
						<?php get_template_part( 'template-parts/content', 'latest-posts' ); ?>
					</div>
				</div>
			</div>

		</div>

	</main><!-- #main -->

<?php get_footer();
