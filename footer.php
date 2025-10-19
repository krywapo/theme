<footer id="colophon" class="site-footer">
    
    <div class="bottom-content">
            <div class="container-fluid">
                <div class="row">
                    
                    <div class="col-md-3">
                        <div class="logo">
                            <a href="<?php bloginfo('url'); ?>">
                                <img src="<?php echo get_field('logo', "options"); ?>" alt="theme" />
                            </a>
                        </div>

                        <div class="social-desc">
                            <?php echo get_field('social_desc', 'options'); ?>
                        </div>

                        <div class="socials">
                            <?php
                            if( have_rows('socials' , 'options' ) ):
                                while( have_rows('socials', 'options') ) : the_row();
                            ?>
                                <div class="col-auto social-ico item">
                                    <a target="_blank" href="<?php echo get_sub_field('ico_link') ?>">
                                        <img src="<?php echo get_sub_field('ico') ?>" alt="">
                                    </a>
                                </div>
                            <?php
                                endwhile;
                            endif;
                            ?>
                        </div>
                    </div>

                    <div class="col-md-9">
                        <div class="row menus">
                            <?php
                            if( have_rows('menu_foot' , 'options' ) ):
                                while( have_rows('menu_foot', 'options') ) : the_row();
                            ?>
                                <div class="col-md-4 menu_col">
                                    <?php echo get_sub_field('menu_col') ?>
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
    </div>

    <div class="bottom-info">
        <div class="container-fluid">
            
            <div class="row">
                <div class="col-md-12 copyright">
                    <?php echo get_field('copyright', 'options'); ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 privacy">
                    <?php $privacy =  get_field('privacy', 'options'); ?>

                    <a href="<?php echo $privacy['url']; ?>">
                        <?php echo $privacy['title']; ?>
                    </a>
                </div>
            </div>

        </div>
    </div>
</footer><!-- #colophon -->

<?php wp_footer(); ?>

</body>
</html>