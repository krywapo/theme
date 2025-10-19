<div class="latest-posts">
    <div class="owl-carousel owl-theme slider-posts">

        <?php
            $args = array(
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => 10,
            );

            $i = 1;

            $the_query = new WP_Query($args);

            if ($the_query->have_posts()) :
                while ($the_query->have_posts()) : $the_query->the_post();

                global $post;
                $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
            ?>  
                
                <div class="post-item item item-<?php echo $i; ?>" data-aos="fade-up">
                    <a  href="<?php the_permalink(); ?>">
                        <div class="post-container">
                            <div class="image">
                                <img src="<?php echo $image; ?>" alt="">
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
                                <?php echo wp_trim_words(get_the_title(), 8, '...'); ?>
                            </div>
                            
                            <div class="content">
                                <?php echo excerpt(25); ?>
                            </div>

                            <div class="link">
                                <div class="button">
                                    <?php the_field('read_more', 'options'); ?>
                                    </div>
                            </div>

                            <div class="date-container">
                                <div class="date">
                                    <?php echo get_the_date('Y-m-d'); ?>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

            <?php
                $i++;
                endwhile;
                wp_reset_postdata();
            endif;
        ?>

    </div>
</div>
