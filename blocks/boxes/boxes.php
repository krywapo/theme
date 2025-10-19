
<div class="boxes">
    <div class="container-fluid">
        <div class="row boxes-row">

            <?php
            if( have_rows('logotypes') ):
                while( have_rows('logotypes') ) : the_row();
            ?>
            
                <div class="col-md-4">
                    
                    <div class="item">
                        <?php 
                            $image_id = get_sub_field('image'); 
                            $button = get_sub_field('link'); 
                        ?>

                        <img src="<?php echo wp_get_attachment_image_url($image_id, 'box-size'); ?>" alt="item">

                        <?php if($button) : ?>
                        <a class="button" target="<?php echo $button['target']; ?>" href="<?php echo $button['url']; ?>">
                            <?php echo $button['title']; ?>
                        </a>
                        <?php endif; ?>
                    </div>
               
                </div>

            <?php
                endwhile;
            endif;
            ?>

        </div>
    </div>
</div>