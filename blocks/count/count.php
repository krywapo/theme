<?php 
    $background_color = get_field('background_color');  
    $i = 100;
    $j = 1;
?>

<div id="<?php the_field('id'); ?>" class="count" <?php if($background_color) : ?>style="background: <?php echo $background_color; ?>"<?php endif; ?>>
    <div class="container-fluid">
        <div class="row count-row">
            
            <?php
            if( have_rows('count') ):
                while( have_rows('count') ) : the_row();
            ?>
             
                <div class="col-md-6 count-item" data-aos="fade-up" data-aos-delay="<?php echo $i; ?>">
                    <div class="row">
                        <div class="col-1 number-col">
                            <div class="number">
                                <?php echo $j; ?>
                            </div>
                        </div>

                        <div class="col-11 text-col">
                            <div class="count-content">
                                <?php echo get_sub_field('col'); ?>           
                            </div>
                        </div>
                    </div>
                </div>

            <?php
                if($i < 800) {
                    $i = $i + 100;
                } else {
                    $i = 200;
                }
                $j++;
                endwhile;
            endif;
            ?>       

        </div>
    </div>
</div>