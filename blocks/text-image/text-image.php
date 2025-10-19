<?php 
$text = get_field( 'text' );
$sub_text = get_field( 'sub_text' );
$image = get_field( 'image' );
$button = get_field( 'button' );
$image_position = get_field( 'image_position' );
$background_color = get_field( 'background_color' );
$hide_bottom_margin = get_field( 'hide_bottom_margin' );
?>

<div class="text-image <?php if(!empty($hide_bottom_margin)) : ?>hide-bottom-margin<?php endif; ?>" style="<?php if(!empty($background_color)) : ?>background-color: <?php echo $background_color; ?>;<?php endif; ?>">
    <div class="container-fluid <?php echo $image_position; ?>">
        <div class="row align-items-center">
            <div class="col-md-6 text-container" data-aos="fade-right">
                <div class="text">
                    <?php echo $text; ?>

                    <?php if(!empty($button)) : ?>
                        <div class="button-container">
                            <a class="button" href="<?php echo $button['url']; ?>">
                                <?php echo $button['title']; ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if(!empty($sub_text)) : ?>
                        <div class="sub-text">
                            <?php echo $sub_text; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6 image-container" data-aos="fade-left">
                <div class="image">
                    <img src="<?php echo $image; ?>" alt="">
                </div>
            </div>
        </div>
    </div>
</div>