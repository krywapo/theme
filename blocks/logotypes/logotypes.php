<?php 
    $hide_margin = get_field('hide_margin'); 
    $background_color = get_field('background_color'); 
    $max_height = get_field('max_height');
?>

<div class="logotypes" <?php if($background_color) : ?>style="background: <?php echo $background_color; ?>"<?php endif; ?>>
    <div class="container-fluid">
        <div class="row cols-row align-items-center">
            
            <?php
            if( have_rows('logotypes_repeater') ):
                while( have_rows('logotypes_repeater') ) : the_row();

                $logo = get_sub_field('logo');
                $width = get_sub_field('max_width');
                $height = get_sub_field('max_height');

                if(empty($height)) {
                    $height = $max_height;
                }
            ?>
            
                <?php if($logo) : ?>

                    <div class="col-lg-2 col-md-2 col-6 logo" data-aos="fade-in" data-aos-duration="2000" data-aos-delay="200">
                        <div class="item-image">
                            <img src="<?php echo $logo; ?> " alt="" style="max-height: <?php echo $height; ?>px; max-width: <?php echo $width; ?>px;">          
                        </div>
                    </div>

                <?php endif; ?>    

            <?php
                endwhile;
            endif;
            ?>       

        </div>
    </div>
</div>