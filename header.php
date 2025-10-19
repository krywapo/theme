<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="head" class="site-header">

	<div class="header-main">
		<div class="container-fluid">
			<div class="row align-items-center">
				
				<div class="col-4 col-lg-2">
					<div class="logo">
						<a href="<?php bloginfo('url'); ?>">
							<img src="<?php echo get_field('logo', "options"); ?>" alt="theme" />
						</a>
					</div>
				</div>
				
				<div class="col-6 col-lg-7 menu-container-desktop">
					<nav id="site-navigation" class="main-navigation">
						<?php
							wp_nav_menu(
								array(
									'theme_location' => 'menu-1',
									'menu_id'        => 'primary-menu',
								)
							);
						?>
					</nav>
				</div>

				<div class="col-md-3 ms-auto col-lg-1 col-3 lang">
					<!-- lang switcher -->
				</div>

				<div class="col-md-1 col-2 search">
					<!-- Serach -->
					<div id="search-run">
						<img src="<?php bloginfo('template_url'); ?>/assets/img/search-white.svg" alt="search">
					</div> 
				</div>

				<div class="col-md-3 col-lg-1 col-2 justify-content-end text-right desktop-hamburger">
					<div id="desktop-button">
						<span></span>
						<span></span>
						<span></span>
					</div>
				</div>

			</div>

			<div class="subsidiary-menu">
				<div class="close">
					<span></span>
					<span></span>
				</div>
				<nav id="site-navigation-mobile" class="main-navigation-mobile">
					<?php
						wp_nav_menu(
							array(
								'theme_location' => 'menu-1',
								'menu_id'        => 'primary-menu',
							)
						);
					?>
				</nav>
			</div>
			<div class="overlay"></div>
			
		</div>
	</div>

	<div class="search-box">
		<div id="close-form">
			<img src="<?php bloginfo('template_url'); ?>/assets/img/close-white.svg" alt="search">
		</div>
		<div class="form-container">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>