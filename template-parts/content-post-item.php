<div class="post-item col-md-6" data-aos="fade-up" data-aos-delay="300">
    <a  href="<?php the_permalink(); ?>">
        <div class="post-container">
            <div class="image">
                <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="">
            </div>

            <div class="cats">
                <?php
                    $cats = wp_get_post_terms( get_the_id(), 'category', array( 'parent' => 0 ) );
                    $cats = wp_list_filter($cats, array('slug'=>'wszystkie'), 'NOT');

                    if(!empty($cats)) : 
                        foreach($cats as $cat) {
                            echo '<div class="band">';
                            echo $cat->name;
                            echo '</div>';
                        }
                    endif; 
                ?>
            </div>
            
            <div class="title">
                <?php the_title(); ?>
            </div>

            <?php if(get_field('hide_desc') != 1 ) : ?>
                <div class="content">
                    <?php echo excerpt(25); ?>
                </div>

                <div class="link">
                    <div class="button">
                        Czytaj więcej
                    </div>
                </div>

                <div class="date-container">
                    <div class="date">
                        <?php echo get_the_date('Y-m-d'); ?>
                    </div>
                </div>
            <?php endif; ?>
            
        </div>
    </a>
</div>