<?php 
    $content = get_field( 'content' );
    $image = get_field( 'image' );
    $button = get_field( 'button' );
    $height_banner = get_field( 'height_banner' );
?>

<div class="banner <?php if($height_banner) : ?>height-banner<?php endif; ?>" style="background-image: url('<?php echo $image; ?>');">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <div class="content">
                    <?php echo $content; ?>
                </div>

                <?php if($button) : ?>
                    <div class="button-container">
                        <a class="button" href="<?php echo $button['url']; ?>">
                            <?php echo $button['title']; ?>
                        </a>
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
    </div>

    <?php if($height_banner) : ?>
        <div class="wave" style="background-image: url(<?php echo get_bloginfo('template_url'); ?>/assets/img/wave.png"></div>
    <?php endif; ?>
</div>

<?php if($height_banner) : ?>
    <div class="logotypes">
        <div class="container-fluid">
            <div class="row">

                <?php
                if( have_rows('logs') ):
                    while( have_rows('logs') ) : the_row();
                ?>
                
                    <div class="col-md-4 col-lg-3 col-6 d-flex item">
                        <img src="<?php echo get_sub_field('logo'); ?>" alt="logo">
                    </div>

                <?php
                    endwhile;
                endif;
                ?>

            </div>
        </div>
    </div>
<?php endif; ?>