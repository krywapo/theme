<div class="slider">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <div class="owl-carousel owl-theme slider-carousel">
                    <?php
                        if( have_rows('texts') ):
                            while( have_rows('texts') ) : the_row();
                    ?>

                        <div class="item">
                            <div class="row">
                                <div class="col-md-6" data-aos="fade-in" data-aos-delay="200">
                                    <div class="r-desc">
                                    <?php echo get_sub_field('text'); ?>
                                    </div>
                                </div>
                                <div class="col-md-6 image-container" data-aos="fade-in" data-aos-delay="800">
                                    <div class="image">
                                        <img src="<?php echo get_sub_field('image'); ?>" alt="">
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
        </div>    
    </div>    
</div>