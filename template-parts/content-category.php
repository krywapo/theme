<?php
	global $post;
	$image = get_the_post_thumbnail_url();
?>

<div id="post-<?php the_ID(); ?>" <?php post_class('post-item col-md-6'); ?>>

	<div class="post-container">
		<div class="image">
			<img src="<?php echo $image; ?>" alt="">
		</div>

		<div class="cats">
			<?php
				$cats = wp_get_post_terms( get_the_id(), 'category', array( 'parent' => 0 ) );
				$cats = wp_list_filter($cats, array('slug'=>'wszystkie'), 'NOT');
			?>
			<div class="band">
				<?php echo $cats[0]->name; ?>
			</div>
		</div>
		
		<div class="title">
			<?php the_title(); ?>
		</div>
		
		<div class="content">
			<?php echo excerpt(25); ?>
		</div>

		<div class="link">
			<a class="button" href="<?php the_permalink(); ?>">
				Czytaj więcej
			</a>
		</div>

		<div class="date-container">
			<div class="date">
				<?php echo get_the_date('Y-m-d'); ?>
			</div>
		</div>
	</div>

</div>
