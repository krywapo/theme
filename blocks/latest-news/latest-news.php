<?php 
$hide_margin = get_field('hide_margin');
$post_number = get_field('post_number'); 
$link = get_field('link'); 
$hide_desc = get_field('hide_desc'); 
$category = get_field('category_post');
?>

<div class="latest-posts <?php if($hide_margin == true) : ?>hide-margin<?php endif; ?>">
    <div class="container-fluid">
        <div class="row">

            <?php
                $args = array(
                    'post_type' => 'post',
                    'post_status' => 'publish',
                    'posts_per_page' => $post_number,
                    'cat' => $category
                );

                $i = 1;

                $the_query = new WP_Query($args);

                if ($the_query->have_posts()) :
                    while ($the_query->have_posts()) : $the_query->the_post();

                    global $post;
                    $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
                    
                        get_template_part( 'template-parts/content', 'post-item' );

                    $i++;
                    endwhile;
                    wp_reset_postdata();
                endif;
            ?>

            <?php if(!empty($link)) : ?>
                <div class="col-12">
                    <a class="more-button" href="<?php echo $link['url']; ?>">
                        <?php echo $link['title']; ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
