<?php get_header(); ?>

    <?php
        $curauth = (isset($_GET['author_name'])) ? get_user_by('slug', $author_name) : get_userdata(intval($author));

        $image = get_field('profil_image', 'user_'. $curauth->ID );
        $desc = get_field('desc', 'user_'. $curauth->ID );
        $mail = get_field('mail', 'user_'. $curauth->ID );
        $position = get_field('position', 'user_'. $curauth->ID );
        $linkedin = get_field('linkedin', 'user_'. $curauth->ID );
        $author = get_field('author', 'user_'. $curauth->ID );
    ?>

	<main id="primary" class="site-main">

        <div class="breadcrumbs">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <span class="pink"><a href="<?php bloginfo('url'); ?>">Home</a> <span class="sep sep-pink"></span></span>
                        <span class="pink"><a href="<?php bloginfo('url'); ?>">Blog</a> <span class="sep sep-pink"></span></span>
                        <span class="pink"><a href="<?php bloginfo('url'); ?>/#authors">Autorzy</a> <span class="sep sep-pink"></span></span>
                        <?php echo $curauth->display_name; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="author-main">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-5" data-aos="fade-right">
                        <img src="<?php echo $image; ?>" alt="">
                    </div>
                    <div class="col-md-7 ms-auto" data-aos="fade-left">

                        <div class="about-title">
                            <?php the_field('about_title', 'options');?>
                        </div>

                        <h1 class="name">
                            <?php echo esc_html( $curauth->display_name ); ?>
                        </h1>

                        <div class="position">
                            <?php echo $position; ?>
                        </div>

                        <div class="row buttons-row align-items-center">
                            <div class="col">
                                <?php //if($author == true) : ?>
                                    <?php if ( have_posts() ) :  ?>
                                        <a class="articles-button" href="#articles">
                                            <?php the_field('articles', 'options'); ?>
                                        </a>
                                    <?php endif; ?>
                                <?php //endif; ?>
                            </div>
                            <div class="col">
                                <?php if(!empty($linkedin)) : ?>
                                    <a class="linkedin-button" href="<?php echo $linkedin; ?>">
                                        <img src="<?php bloginfo('template_url'); ?>/assets/img/linkedin.svg" alt="mail">
                                    </a>
                                <?php endif; ?>
                            </div>
                            <div class="col">
                                <?php if(!empty($mail)) : ?>
                                <div class="mail">
                                    <a href="mailto:<?php echo $mail; ?>"> <img src="<?php bloginfo('template_url'); ?>/assets/img/mail.svg" alt="mail"> <?php echo $mail; ?></a>
                                </div>
                                <?php endif;  ?>
                            </div>
                        </div>

                        <div class="desc">
                            <?php echo $desc; ?>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

        <?php if ( have_posts() ) :  ?>
        
            <div id="articles" class="container-fluid">           

                <div class="row">
                    <div class="col-12">
                        <h2 data-aos="fade-in" data-aos-duration="2000" data-aos-delay="200">
                            <?php the_field('articles', 'options'); ?>
                        </h2>
                    </div>
                </div>

                <div class="row posts latest-posts">
                    <?php 
                        while ( have_posts() ) : the_post(); 
                        
                            get_template_part( 'template-parts/content', 'post-item' );
                        
                        endwhile; 

                        pagination();
                    ?>
                </div>

            </div>

        <?php endif; ?>

	</main>

<?php get_footer();
