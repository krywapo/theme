<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function theme_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'theme_body_classes' );

function custom_dequeue() {
	wp_dequeue_style('wpdm-front-bootstrap-css'); 
	wp_deregister_style('wpdm-front-bootstrap-css');
}

add_action( 'wp_enqueue_scripts', 'custom_dequeue', 9999 );
add_action( 'wp_head', 'custom_dequeue', 9999 );

/**
 * Remove after
 */
// show_admin_bar(false);

/**
 * Options page.
 */
function my_acf_op_init() {
    if( function_exists('acf_add_options_page') ) {

        $parent = acf_add_options_page(array(
            'page_title' 	=> 'Theme Settings',
            'menu_title'	=> 'Theme Settings',
            'menu_slug' 	=> 'theme-general-settings',
            'capability'	=> 'edit_posts',
            'post_id' => 'options',
            'redirect'		=> false
        ));

    }
}
add_action('acf/init', 'my_acf_op_init');

add_action('admin_head', 'custom_panel_css');
function custom_panel_css() {
  echo 
  '<style>
	.edit-post-sidebar, .interface-complementary-area__fill, .interface-complementary-area {
		min-width: 450px !important;
	}
	.editor-styles-wrapper a {
		text-decoration: none !important;
	}
	.editor-styles-wrapper .latest-posts .post-item a {
		color: #000 !important;
	}
	.mce-edit-area {
		padding: 10px !important;
	}
	.mce-toolbar-grp {
		position: relative !important;
	} 
	.item.opinion-item {
		-webkit-box-flex: 0;
		-ms-flex: 0 0 33%;
		flex: 0 0 33%;
		margin-bottom: 20px;
	}
	.owl-carousel.owl-theme {
		display: -webkit-box;
		display: -ms-flexbox;
		display: flex;
		-ms-flex-wrap: wrap;
    	flex-wrap: wrap;
	}
	.item.opinion-item {
		padding: 10px;
	}
	.editor-styles-wrapper .slider {
		margin-top: 0 !important;
	}
	.editor-styles-wrapper .slider .item, .editor-styles-wrapper .slider-text-image .item {
		display: none;
	}
	.editor-styles-wrapper .slider .item:first-child  {
		display: block;
		width: 100%;
	}
	.editor-styles-wrapper .slider-text-image .item:first-child {
		display: block;
		width: 100%;
	}
	.editor-styles-wrapper .slider .item {
		background-size: cover;
	}
	.text-block h1, .text-block h2, .text-block h4, .text-block h4, .text-block h5 {
		margin-bottom: 20px !important;
	}
	html :where(.wp-block) {
		margin-bottom: 0;
		margin-top: 0;
	}
  </style>'; 
}
  
/**
 * Allow svg
 */
function cc_mime_types( $mimes ){
$mimes['svg'] = 'image/svg+xml';
return $mimes;
}
add_filter( 'upload_mimes', 'cc_mime_types' );

/**
 * Custom excerpt length
 */
function excerpt($limit) {
	$excerpt = explode(' ', get_the_excerpt(), $limit);

	if (count($excerpt) >= $limit) {
		array_pop($excerpt);
		$excerpt = implode(" ", $excerpt) . '...';
	} else {
		$excerpt = implode(" ", $excerpt);
	}

	$excerpt = preg_replace('`\[[^\]]*\]`', '', $excerpt);

	return $excerpt;
}

/**
 * Custom pagination
 */
function pagination($pages = '', $range = 1) {
    $morepages = ($range * 1)+1;
    global $paged;
    if(empty($paged)) $paged = 1;
    if($pages == '') {
        global $wp_query;
        $pages = $wp_query->max_num_pages;
        if(!$pages) {
            $pages = 1;
        }
    }
    if(0 != $pages) {
        echo '<div class="pagination">';
        if($paged > 1 && $morepages < $pages) echo '<a class="prev-link" href="'.get_pagenum_link($paged - 1).'"><img src="'.get_bloginfo('template_url').'/assets/img/arrow-double-pink.svg" alt="prev"> Poprzednie</a>';
        if($paged > 2 && $paged > $range+1 && $morepages < $pages) echo '<a href="'.get_pagenum_link(1).'">1</a><span class="separate">...</span>';
        for ($i=1; $i <= $pages; $i++) {
            if (1 != $pages &&( !($i >= $paged+$range+1 || $i <= $paged-$range-1) || $pages <= $morepages )) {
                echo ($paged == $i)? '<span class="current">'.$i.'</span>':'<a href="'.get_pagenum_link($i).'">'.$i.'</a>';
            }
        }
        if ($paged < $pages-1 && $paged+$range-1 < $pages && $morepages < $pages) echo '<span class="separate">...</span><a class="last-link" href="'.get_pagenum_link($pages).'">'.$pages.'</a>';
        if ($paged < $pages && $morepages < $pages) echo '<a class="next-link" href="'.get_pagenum_link($paged + 1).'">Następne <img src="'.get_bloginfo('template_url').'/assets/img/arrow-double-pink.svg" alt="next"></a>';
        echo '</div>';
    }
}

/**
 * Disable pages from search results
 */
function searchfilter($query) {
 
    if ($query->is_search && !is_admin() ) {
        $query->set('post_type',array('post'));
    }
 
return $query;
}
 
add_filter('pre_get_posts','searchfilter');