<?php 
$text = get_field( 'text' );
$background_color = get_field( 'background_color' );
$center = get_field( 'center' );
$width = get_field( 'width' );
?>

<div id="<?php the_field( 'id' ); ?>" class="text-block <?php if(!empty($background_color)) : ?>has-background<?php endif; ?> <?php if($center == 1) : ?>center<?php endif;?>" style="<?php if(!empty($background_color)) : ?>background-color: <?php echo $background_color; ?>;<?php endif; ?>">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-<?php echo $width; ?> content-container ms-auto me-auto" data-aos="fade-in" data-aos-duration="2000" data-aos-delay="200">
                <?php echo $text; ?>
            </div>
        </div>
    </div>
</div>