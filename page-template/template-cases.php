<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
   Template name: Case Page
 */

get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); 
	$featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full');
?>

<div class="main-content full_width caeses ">

    <?php 
      $hero_sub_title = get_field('hero_sub_title');
      $hero_title = get_field('hero_title');
      $hero_short_text = get_field('hero_short_text');
      if($hero_sub_title || $hero_title || $hero_short_text):
    ?>
    <!-- banner_sec start -->
    <div class="banner_sec black_bg white_font  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part" data-scroll>
                <div class="bg_circle_center" data-scroll="" data-scroll-direction="vertical" data-scroll-speed="1">
                    <img src="<?php bloginfo('template_url');?>/images/cases_background.svg" alt="">
                </div>
                <?php if($hero_sub_title) :?>
                <div class="sec_title enter-y delay-1">
                   <?php echo $hero_sub_title; ?>
                </div>
                <?php endif;?>
                <div class="text_box enter-y delay-2">
                    <?php if($hero_title) :?>
                    <h1><?php echo $hero_title; ?></h1>
                    <?php endif; if($hero_short_text) :?>
                    <p><?php echo $hero_short_text; ?></p>
                    <?php endif;?>
                </div>
                <div class="rotate_star center">
                    <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
                        <path id="svgexport-23"
                            d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                            fill="#FFFF05" fill-rule="evenodd" />
                    </svg>
                </div>

            </div>
        </div>
    </div>
    <!-- banner_sec end -->
     <?php endif;?>


     <!-- case start -->
    <div class="filter_sec  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part">
                <div class="left_part">
                    <div class="filter_title">
                        <h3>All projects</h3>
                    </div>
                    <div class="filter_tag">
                        <div class="flt_heading">
                            <p>Industries</p>
                            <span> <svg xmlns="http://www.w3.org/2000/svg" width="22.941" height="12.47"
                                    viewBox="0 0 22.941 12.47">
                                    <path id="Path_339" data-name="Path 339"
                                        d="M2740.6-3794.795l10.056,10.056,4.19-4.19,5.866-5.866"
                                        transform="translate(-2739.184 3796.209)" fill="none" stroke="#707070"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                </svg>
                            </span>
                        </div>

                        <div class="flt_sub_title">
                        
                        <div id="filters-cases">
                           
                                 <div class="option-group ">
                                <input class="cases-filter"  type="checkbox" id="view-all" value="all" checked >
                                <label for="view-all">View all</label>
                                </div>
                            
                        <?php
                        $cases = get_terms(array(
                        'taxonomy' => 'cases_category',
                        'hide_empty' => false,
                        ));
                        ?>
                         <?php foreach ($cases as $term): ?>
                            <div class="option-group">
                                <input  class="cases-filter" type="checkbox" id="<?php echo $term->slug; ?>"  value="<?php echo $term->slug; ?>">
                                <label  for="<?php echo $term->slug; ?>"><?php echo $term->name; ?></label>
                            </div>
                        
                             <?php endforeach; ?>
                         </div>
                       
                        
                        </div>

                    </div>

                </div>
                <div class="right_part" id="cases-results">

                    <?php $args = array( 'post_type' => 'cases', 'post_status' => 'publish', 'posts_per_page' => -1 );
                    $loop = new WP_Query( $args );
                    while ( $loop->have_posts() ) : $loop->the_post();
                    ?>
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
                        <?php the_post_thumbnail('cases-overview'); ?>
                    </div>
                    <?php endwhile; wp_reset_query(); ?>

               
                </div>
            </div>
        </div>
    </div>
     <!-- case end -->

    <?php 
      $small_title = get_field('small_title');
      $text_highlights = get_field('text_highlights');
      $left_circle_text = get_field('left_circle_text');
      $right_circle_slider = get_field('right_circle_slider');
      if($small_title || $text_highlights || $left_circle_text || $right_circle_slider  ):
    ?>
    <!-- how we think start -->
    <div class="how_we_think  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="left_part">
                    <?php if($small_title ) :?>
                    <span class="small_title"><?php echo $small_title; ?></span>
                    <?php endif;?>
                </div>
                <div class="right_part">
                    <div class="maxwidth">
                        <?php if($text_highlights ) :?>
                        <div class="relative-box" data-scroll>

                            <p class="gradient-text "><?php echo $text_highlights; ?></p>

                            <p class="gradient-text overlap_t color_light"><?php echo $text_highlights; ?></p>
                        </div>
                        <?php endif;?>
                    </div>
                </div>
                <div class="rotate_star center">
                    <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
                        <path id="svgexport-23"
                            d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                            fill="#282728" fill-rule="evenodd" />
                    </svg>
                </div>
            </div>

            <div class="circle_sec full_width">
                <div class="circle _1">
                    <?php if($left_circle_text) :?>
                    <div class="text_box">
                       <?php echo $left_circle_text; ?>
                    </div>
                    <?php endif;?>
                </div>

                <div class="circle _2">
                   <?php if(have_rows('right_circle_slider')): ?>
                    <div class="swiper circleSwiper_text">
                        <div class="swiper-wrapper">
                            <?php while(have_rows('right_circle_slider')): the_row(); ?>
                            <div class="swiper-slide">
                                <div class="logo_box"><img src="<?php echo get_sub_field('logo');;?>" alt=""></div>
                            </div>
                           <?php endwhile;  ?>
                        </div>
                    </div>
                      <?php endif;?>
                </div>
            </div>
        </div>
    </div>
    <!-- how we think end -->
    <?php endif;?>

    <?php 
      $title_user = get_field('title_user');
      $image_user = get_field('image_user');
      $position = get_field('position');
      $sub_text = get_field('sub_text');
      $name_user = get_field('name_user');
      $linkdin_url = get_field('linkdin_url');
      $reach_out_to_us = get_field('reach_out_to_us');
      if($title_user || $image_user || $name_user || $reach_out_to_us  ):
    ?>
    <div class="quary_sec  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part" data-scroll>
                <div class="left_part circle ">
                    <div class="text_wrap">
                        <?php if($title_user ) :?>
                        <h2><?php echo $title_user ; ?></h2>
                        <?php endif;?>
                    </div>
                    <div class="rotate_star ">
                        <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60"
                            viewBox="0 0 60 60">
                            <path id="svgexport-23"
                                d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                                fill="#282728" fill-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="circle_bg">
                        <img src="<?php bloginfo('template_url');?>/images/left_circle_bg.svg" alt="">
                    </div>
                </div>
                <div class="center_part circle">
                    <?php
                  $image = get_field('image_user');
                  if( $image ):
                  $size = 'user-image';
                  $thumb = $image['sizes'][ $size ];
                  ?>
                  <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_sub_field('title')); ?>">
                  <?php endif;?>
                </div>
                <div class="right_part circle">
                    <p><?php if($position) : echo $position; endif; if( $sub_text) :?><br>
                       <?php echo  $sub_text; endif;?></p>
                       <?php if($name_user):?>
                    <h4><?php echo $name_user; ?></h4>
                    <?php endif;?>
                    <div class="social">
                        <?php if( $linkdin_url) :?>
                        <a href="<?php echo $linkdin_url; ?>" target="_blank"> <img src="<?php bloginfo('template_url');?>/images/linkedin.svg" alt=""></a>
                        <?php endif;?>
                       
                    </div>
                    <div class="circle_bg_right">
                        <img src="<?php bloginfo('template_url');?>/images/right_halp_circle.svg" alt="">
                    </div>

                    <div class="button_box ">
                        <?php 
                        $link = get_field('reach_out_to_us');
                        if( $link ): 
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                        <a class="btn_animation" href="<?php echo esc_url( $link_url ); ?>"
                            target="<?php echo esc_attr( $link_target ); ?>">
                            <span class="rounded_arrow hidden"></span>
                            <span class="btn_text"> <?php echo esc_html( $link_title ); ?></span>
                            <span class="rounded_arrow withouthover"></span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif;?>

    <!-- main content end -->
</div>

<?php endwhile; endif; ?>

<?php get_footer(); ?>