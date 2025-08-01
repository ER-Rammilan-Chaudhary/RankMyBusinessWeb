<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
 */

/* 
 * This is an example of how to override a default filter
 * for 'textarea' sanitization and $allowedposttags + embed and script.
 */

if (function_exists('add_theme_support')) {
	add_theme_support('menus');
}
$content_width = 450;
add_theme_support('post-thumbnails');



add_image_size( 'location-image', 451, 734, true );
add_image_size( 'user-image', 600, 600, true );
add_image_size( 'cases-overview', 1164, 576, true );
add_image_size( 'project-slider', 1400, 480, true );
add_image_size( 'blog-single', 1640, 908, true );
add_image_size( 'blog-large', 1140, 630, true );


if ( function_exists('register_sidebar') ) {
	register_sidebar(array(
		'id' => 'blog-sidebar',
		'name' => 'Blog Sidebar',
		'before_widget' => '<div id="%1$s" class="card_box widget %2$s">',
		'after_widget' => '</div>',
		'before_title' => '<h4 class="widgettitle">',
		'after_title' => '</h4>',
	));
}

function register_my_menus() {
	register_nav_menus(
		array(
			'primary' => __('Primary Navigation', 'twentyten'),
			'slideNav' => __('Slide Navigation', 'twentyten'),
			'footerMain' => __('Main Navigation', 'twentyten'),
			'servicesNav' => __('Services Navigation', 'twentyten'),
			'industriesNav' => __('Industries Navigation', 'twentyten'),
			'footerBottom' => __('Footer Bottom Navigation', 'twentyten'),
			'mobileMenu' => __('Mobile Navigation', 'twentyten'),
	)
	);
}
add_action( 'init', 'register_my_menus' );

function content($limit) {
  $content = explode(' ', get_the_content(), $limit);
  if (count($content)>=$limit) {
    array_pop($content);
    $content = implode(" ",$content).'...';
  } else {
    $content = implode(" ",$content);
  }	
  $content = preg_replace('/\[.+\]/','', $content);
  $content = apply_filters('the_content', $content); 
  $content = str_replace(']]>', ']]&gt;', $content);
  return $content;
}

/* 
 * Add CSS and javascipt 
 */
 
add_action('wp_enqueue_scripts', 'theme_scripts');
function theme_scripts() {
	wp_enqueue_style( 'swiper-css', get_template_directory_uri() . '/css/swiper.css',false,'1.1','all');
	wp_enqueue_style( 'locomotive-css', get_template_directory_uri() . '/css/locomotive-scroll.min.css',false,'1.1','all');
	   
	wp_enqueue_script( 'three-js', get_template_directory_uri() .'/js/three.min.js', array('jquery'), '1.0', TRUE);
	wp_enqueue_script( 'simplex-noise-js', get_template_directory_uri() .'/js/simplex-noise.js', array('jquery'), '1.0', TRUE);
	wp_enqueue_script( 'gsap-js', get_template_directory_uri() .'/js/gsap.min.js', array('jquery'), '1.0', TRUE);
	wp_enqueue_script( 'ScrollTrigger-js', get_template_directory_uri() .'/js/ScrollTrigger.min.js', array('jquery'), '1.0', TRUE);
	wp_enqueue_script( 'locomotive-js', get_template_directory_uri() .'/js/locomotive-scroll.min.js', array('jquery'), '1.0', TRUE);
	wp_enqueue_script( 'swiper-js', get_template_directory_uri() .'/js/swiper-bundle.min.js', array('jquery'), '1.0', TRUE);
	wp_enqueue_script( 'player.vimeo-js', 'https://player.vimeo.com/api/player.js', array('jquery'), '1.0', TRUE);
	wp_enqueue_script( 'custom', get_template_directory_uri() .'/js/custom.js', array('jquery'), '1.0', TRUE);
	
}



if( function_exists('acf_add_options_page') ) {
	
	acf_add_options_page(array(
		'page_title' 	=> 'Theme Setting',
		'menu_title'	=> 'Theme Setting',
		'menu_slug' 	=> 'theme-general-settings',
		'capability'	=> 'edit_posts',
		'redirect'		=> false
	)); 
}

// function custom_loginlogo() {
// echo '<style type="text/css">
// body.login { background: #d8e0e8 !important; }
// h1 a {background-image: url('.get_bloginfo('template_directory').'/images/logo.png) !important; width: 112px!important; height: 116px!important; background-size: 112px!important; }
// .login #backtoblog a, .login #nav a { color:#000}
// .login #backtoblog a:hover, .login #nav a:hover {text-decoration:underline;  color:#000}
// </style>';
// }
// add_action('login_head', 'custom_loginlogo');

// Create Custom post //

add_action('init', 'create_post_type');
function create_post_type(){
	register_post_type('cases', array(
		'labels' => array(
			'name' => __('Cases') ,
			'singular_name' => __('Cases')
		) ,
		'public' => true,
		'has_archive' => true,
		'menu_icon'   => 'dashicons-media-document',
		'rewrite' => array(
			'slug' => 'cases'
		) ,
		'supports' => array(
			'title',
			// 'editor',
			'thumbnail',
				 
		) ,
	)); 

}


// Create custom category in custom post type
function create_taxonomy() {  
	register_taxonomy(  
		'cases_category',  // category name
		'cases',  //post type name 
		array(  
			'hierarchical' => true,
			'label' => 'Cases Category',  
			'query_var' => true,
			'rewrite' => array('slug' => 'cases-category')   
			)
	);
}
add_action('init', 'create_taxonomy');


function enqueue_ajax_filter_script() {
    wp_enqueue_script('ajax-filter', get_template_directory_uri() . '/js/ajax-filter.js', [], null, true);
    wp_localize_script('ajax-filter', 'ajaxfilter', [
        'ajaxurl' => admin_url('admin-ajax.php')
    ]);
}
add_action('wp_enqueue_scripts', 'enqueue_ajax_filter_script');



add_action('wp_ajax_filter_posts', 'filter_posts_callback');
add_action('wp_ajax_nopriv_filter_posts', 'filter_posts_callback');

function filter_posts_callback() {
    $filters = json_decode(stripslashes($_POST['filters']), true);

    $args = [
        'post_type' => 'post',
        'posts_per_page' => -1,
    ];

    if (!empty($filters)) {
        $args['tax_query'] = [[
            'taxonomy' => 'category',
            'field'    => 'slug',
            'terms'    => $filters,
        ]];
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post(); ?>
            <a href="<?php the_permalink(); ?>" class="explore_card full_width">
				<div class="left">
					<p>by <?php the_author(); ?> <br> 
							<?php 
							$categories = get_the_terms( get_the_ID(), 'category' );
							if ( !empty($categories) && !is_wp_error($categories) ) {
							$names = wp_list_pluck($categories, 'name');
							echo implode(', ', $names);
							}
							?>
					</p>
				</div>
				<div class="mid">
					<h4><?php the_title();?></h4>
				</div>
				<div class="right">
					<p><?php echo get_the_date('M j, Y'); ?></p>
					<div class="rounded_arrows arrow_btn_yellow scroll-next two">
						<svg class="arrow_front" xmlns="http://www.w3.org/2000/svg" width="18" height="14" viewBox="0 0 18 14">
							<path id="Path_53" data-name="Path 53"
								d="M9.4,16.866H23.939l-4.593-4.42c-.385-.371.047-.582.449-.969s.622-.8,1.007-.432l6.277,6.04a.945.945,0,0,1-.03,1.371l-6.55,6.3c-.4.387-.7-.109-.989-.391s-.808-.565-.406-.951L23.9,18.805H9.359Z"
								transform="translate(-9.359 -10.901)" fill="#fff" fill-rule="evenodd" />
						</svg>

						<svg class="arrow_hover" xmlns="http://www.w3.org/2000/svg" width="18" height="14" viewBox="0 0 18 14">
							<path id="Path_53" data-name="Path 53"
								d="M9.4,16.866H23.939l-4.593-4.42c-.385-.371.047-.582.449-.969s.622-.8,1.007-.432l6.277,6.04a.945.945,0,0,1-.03,1.371l-6.55,6.3c-.4.387-.7-.109-.989-.391s-.808-.565-.406-.951L23.9,18.805H9.359Z"
								transform="translate(-9.359 -10.901)" fill="#fff" fill-rule="evenodd" />
						</svg>
					</div>
				</div>
			</a>
        <?php endwhile;
        wp_reset_postdata();
    else :
        echo '<p>No posts found.</p>';
    endif;

    wp_die();
}

add_action('wp_ajax_filter_cases', 'filter_cases_callback');
add_action('wp_ajax_nopriv_filter_cases', 'filter_cases_callback');

function filter_cases_callback() {
    $filters = json_decode(stripslashes($_POST['filters']), true);

    $args = [
        'post_type' => 'cases',
        'posts_per_page' => -1,
    ];

    if (!empty($filters)) {
        $args['tax_query'] = [[
            'taxonomy' => 'cases_category',
            'field'    => 'slug',
            'terms'    => $filters,
        ]];
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post(); ?>
             <div class="filter_box">
                        <div class="top_part">
                            <div class="image_box">
                            <?php if(get_field('overview_logo')):?>
                            <img src="<?php echo get_field('overview_logo')?>" alt="">
                            <?php endif?>
                            </div>
                            <div class="btn_box">
                                 <?php 
                               $category = get_the_terms( get_the_ID() , 'cases_category' );
                                
                                    if (!empty($category)) {
                                    foreach ($category as $term) {
                                    echo '<a class="btn_one" href="' . esc_url(get_term_link($term)) . '">' . esc_html($term->name) . '</a><br>';
                                    }}
                                ?>
                            </div>
                            <div class="text_box">
                            <?php if(get_field('overview_list')): echo get_field('overview_list'); endif;?>
                            </div>
                            <div class="button_box ">
                                <a href="<?php the_permalink(); ?>" class="btn_animation">
                                    <div class="rounded_arrow hidden"></div>
                                    <div class="btn_text">View project </div>
                                    <div class="rounded_arrow withouthover"></div>
                                </a>
                            </div>
                        </div>
                        <?php //the_post_thumbnail('cases-overview'); ?>
						<img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'cases-overview'); ?>" alt=""/>
        <?php endwhile;
        wp_reset_postdata();
    else :
        echo '<p>No cases found.</p>';
    endif;

    wp_die();
}






