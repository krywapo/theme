<?php get_header(); ?>

	<main id="primary" class="site-main">

		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title">404</h1>
			</header><!-- .page-header -->

			<div class="page-content">
				<p class="nf">Ups. Ta strona nie istnieje. <br/>Zgubiłeś się? Wróć do strony głównej.</p>

				<a class="button" href="<?php bloginfo('url'); ?>">STRONA GŁÓWNA</a>
			</div><!-- .page-content -->

		</section><!-- .error-404 -->

	</main><!-- #main -->

<?php get_footer();
