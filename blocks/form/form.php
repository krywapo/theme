<?php 
$background_color = get_field( 'background_color' );
?>

<div id="<?php echo get_field( 'id' ); ?>" class="form" style="<?php if(!empty($background_color)) : ?>background-color: <?php echo $background_color; ?>;<?php endif; ?>" data-aos="fade-in" data-aos-duration="1000" data-aos-delay="200">
    <div class="container-fluid"> 
        <div class="row">
            <div class="col-md-5 me-auto">  
                <div class="form-content">
                    <?php the_field('form_desc') ?>
                </div>
                
                <img src="<?php the_field('form_image') ?>" alt="">
            </div>
            <div class="col-md-6">
                <?php echo do_shortcode(get_field('form_shortcode')); ?>    
            </div>
        </div>
    </div>
</div>