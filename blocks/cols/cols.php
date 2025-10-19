<?php 
    $hide_margin = get_field('hide_margin'); 
    $background_color = get_field('background_color'); 
    $style = get_field('style');    
    $cols_count = get_field('cols_count');    
    $hide_padding = get_field('hide_padding');
    $just_cont_center = get_field('just_cont_center');
    $md = 4;
    $style2 = '';
    $style3 = '';
    $full_class = '';
    
    if($cols_count == 3) {
        $md = 4;
    } elseif($cols_count == 4) {
        $md = 3;
        $style3 = 'style3 ';
    }
    elseif($cols_count == 2) {
        $md = 6;
        $style2 = "padding-bottom: 0;";
    }
    $i = 100;
    
?>

<div id="<?php the_field('id'); ?>" class="cols <?php echo $style3; if($hide_margin == true) : ?>hide-margin <?php endif; ?><?php if(!empty($background_color)) : ?>no-padding <?php endif; ?><?php if(!empty($hide_padding)) : ?>hide-padding <?php endif; ?><?php if($style == 3) : ?>style4<?php endif; ?>" style="<?php if($background_color) : ?>background: <?php echo $background_color; ?><?php endif; ?><?php echo ' '.$style2; ?>">
    <div class="container-fluid">
        <div class="row cols-row <?php if($style == 2) : ?>style2<?php elseif($style == 3) : ?>style4<?php endif; ?>">
             
            <?php
            if( have_rows('cols') ):
                while( have_rows('cols') ) : the_row();

                $image = get_sub_field('ico');
                $link = get_sub_field('link');  
                $full_width = get_sub_field('full_width');  
                if($full_width == 1) {
                    $full_class = 'full-width';
                }
            ?>
            
                <?php if($image) : ?>

                    <div class="col-md-4 col-item" data-aos="fade-up" data-aos-delay="<?php echo $i; ?>">
                        <div class="item-image">
                            <img src="<?php echo get_sub_field('ico'); ?> " alt="">          
                        </div>
                        <div class="item-content">
                            <?php echo get_sub_field('col'); ?>           
                        </div>

                        <?php if(!empty($link)) : ?>                                
                            <div class="link">
                                <a href="<?php echo $link['url']; ?>">
                                    <?php echo $link['title']; ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                <?php else : ?>

                    <div class="item <?php if($style == 3) : ?>col-12 col-md-4 <?php endif; ?><?php if($style == 2) : ?>col-md-<?php echo $md; ?> col-12<?php else : ?>col<?php endif; ?><?php echo ' '.$full_class; ?>" data-aos="fade-up" data-aos-delay="<?php echo $i; ?>">
                        
                        <?php if($style == 2 && !empty($link)) : ?>
                            <a href="<?php echo $link['url']; ?>">
                        <?php endif; ?>

                            <div class="boxs2 <?php if(!empty($link)) : ?>space-beetwen<?php endif; ?> <?php if($just_cont_center == 1) : ?>justify-content-center<?php endif; ?>">
                                <?php echo get_sub_field('col'); ?>      
                                
                                <?php if($style == 2 && !empty($link)) : ?>                                
                                    <div class="link">
                                        <?php echo $link['title']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                        <?php if($style == 2 && !empty($link)) : ?>
                            </a>
                        <?php endif; ?>
                    </div>

                <?php endif; ?>

            <?php
                    $i = $i + 100;
                endwhile;
            endif;
            ?>       

        </div>
    </div>
</div>