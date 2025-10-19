<div class="slider-text-image">

<div class="owl-carousel owl-carousel-slider-text-image owl-theme">

        <?php
        if( have_rows('banners_text_image') ):
            while( have_rows('banners_text_image') ) : the_row();

            $content = get_sub_field( 'content' );
            $image_id = get_sub_field( 'image' );
        ?>

            <div class="item">
                <div class="container-fluid">
                    <div class="row">
                        
                        <div class="col-md-6">
                            <div class="image-container">
                                <div class="image">
                                    <img src="<?php echo wp_get_attachment_image_url($image_id, 'slider-ti-size'); ?>" alt="">
                                </div>
                            </div>                           
                        </div>

                        <div class="col-md-6">
                            <div class="content-container">
                                <div class="content">
                                    <?php echo $content; ?>
                                </div>
                            </div>                           
                        </div>

                    </div>
                </div>
            </div>

        <?php
            endwhile;
        endif;
        ?>

    </div>

</div>