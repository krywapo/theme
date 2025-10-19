<div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

<?php
	global $post; 

	$author_id = $post->post_author; 
	$author_url = get_the_author_meta('user_nicename', $author_id);
?>
	
	<div class="post-header">
		<div class="container-fluid">
			
			<div class="row">
				<div class="col-md-6" data-aos="fade-right">
					<div class="entry-title">
						<h1><?php the_title(); ?></h1>
					</div>

					<div class="row">
						<div class="col date">
							<?php echo get_the_date('d F, Y'); ?>
						</div>
						<div class="col author">
							<a href="<?php bloginfo('url'); ?>/author/<?php echo $author_url; ?>">
								<?php 
									$author_id = get_the_author_meta( 'ID' );
									echo get_the_author_meta( 'display_name', $author_id );
								?>
							</a>
						</div>
					</div>

					<div class="row">
						<div class="col-12 excerpt">
							<?php the_excerpt(); ?>
						</div>
					</div>

					<div class="row">
						<div class="col-12">
							<a class="button" href="#content">
								<?php the_field('more', 'options'); ?>
							</a>
						</div>
					</div>
				</div>

				<div class="col-md-6" data-aos="fade-left">
					<img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>" alt="">
				</div>
			</div>

		</div>
	</div>

	<div class="container-fluid table-container" data-aos="fade-up" data-aos-delay="300">
		<div class="row">
			<div class="col-12">
				<div class="table-of-contents">
					<div class="row">
						<div class="col-md-10 col-lg-8 ms-auto me-auto">
							<div class="table-title">
								<?php the_field('toc', 'options'); ?>
							</div>
							<div class="table-content">

							</div>
						</div>
					</div>
				</div>		
			</div>	
		</div>
	</div>

	<div id="content" class="container-fluid" data-aos="fade-in" data-aos-duration="2000" data-aos-delay="200">
		<div class="row">
			<div class="col-md-10 col-lg-8 ms-auto me-auto entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</div>
	
</div>