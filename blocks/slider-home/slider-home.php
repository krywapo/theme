<div class="slider-home">

    <?php 
        $content = get_field( 'content' );
        $image = get_field( 'image' );
        $button = get_field( 'button' );
        $button2 = get_field( 'button2' );
    ?>

    <div class="slider-container" style="background-image: url('<?php echo $image; ?>');">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    <div class="content" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                        <?php echo $content; ?>
                    </div>

                    <div class="slider-texts" data-aos="fade-right" data-aos-duration="1000" data-aos-delay="400">
                        <div class="owl-carousel owl-carousel-slider owl-theme slider-main">

                            <?php
                            if( have_rows('texts') ):
                                while( have_rows('texts') ) : the_row();
                            ?>

                                <div class="item">
                                    <?php the_sub_field('text'); ?>
                                </div>

                            <?php
                                endwhile;
                            endif;
                            ?>

                        </div>
                    </div>

                    <div class="buttons" data-aos="fade-in" data-aos-duration="2000" data-aos-delay="400">
                        <?php if($button) : ?>
                            <div class="button-container">
                                <a class="button" href="<?php echo $button['url']; ?>">
                                    <?php echo $button['title']; ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <?php if($button2) : ?>
                            <div class="button-container">
                                <a class="button" href="<?php echo $button2['url']; ?>">
                                    <?php echo $button2['title']; ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>