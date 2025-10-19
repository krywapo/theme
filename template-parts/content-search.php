<?php
	global $post;
	$image = get_the_post_thumbnail_url();
?>

<div id="post-<?php the_ID(); ?>" <?php post_class('post-item col-md-6'); ?> data-aos="fade-up" data-aos-delay="300"> 

	<div class="post-container">
		<a href="<?php the_permalink(); ?>">
			<div class="image">
				<img src="<?php echo $image; ?>" alt="">
			</div>

			<div class="cats">
				<?php
					$cats = wp_get_post_terms( get_the_id(), 'category', array( 'parent' => 0 ) );
					$cats = wp_list_filter($cats, array('slug'=>'wszystkie'), 'NOT');
				?>
				<div class="band">
					<?php if(!empty($cats[0]->name)) : ?>
						<?php echo $cats[0]->name; ?>
					<?php endif; ?>
				</div>
			</div>
			
			<div class="title">
				<?php the_title(); ?>
			</div>
			
			<div class="content">
				<?php echo excerpt(25); ?>
			</div>

			<div class="link">
				<div class="button">
					Czytaj więcej
					</div>
			</div>

			<div class="date-container">
				<div class="date">
					<?php echo get_the_date('Y-m-d'); ?>
				</div>
			</div>
		</div>
	</a>

</div>
