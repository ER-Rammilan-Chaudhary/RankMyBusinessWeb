<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
 */

get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); 
	$featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full');
?>

<!-- main content start -->
<div class="main-content full_width caeses_details ">


    <!-- banner_sec start -->
    <div class="banner_sec casedetail full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part" data-scroll>
                <div class="enter-y delay-1">
                    <a href="<?php the_permalink(28); ?>" class="back_btn">
                        <img src="<?php bloginfo('template_url');?>/images/go_to_back.svg" alt="">Case Studies
                    </a>
                </div>
              
                <div class="text_box enter-y delay-2">
                      <?php  if(get_field('hero_title')) :?>
                    <h1><?php echo get_field('hero_title'); ?></h1>
                    <?php else: ?>
                    <h1><?php the_title();?></h1>
                    <?php  endif; ?>
                </div>
                <div class="rotate_star center">
                    <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
                        <path id="svgexport-23"
                            d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                            fill="#282728" fill-rule="evenodd" />
                    </svg>
                </div>

            </div>
        </div>
    </div>
    <!-- banner_sec end -->

    <?php 
    $full_width_image = get_field('full_width_image');
    if($full_width_image):
    ?>
    <!-- full_img_sec start -->
    <div class="full_img_sec full_width" data-scroll-section>
        <div class="inner_part">
        <?php if( !empty( $full_width_image ) ): ?>
        <img src="<?php echo esc_url($full_width_image['url']); ?>" alt="<?php echo esc_attr($full_width_image['alt']); ?>" />
        <?php endif; ?>
        </div>
    </div>
    <!-- full_img_sec end -->
     <?php endif;?>

    <?php 
    $small_title_bg = get_field('small_title_bg');
    $content_bg = get_field('content_bg');
    $right_text_box = get_field('right_text_box');
    if($small_title_bg || $content_bg || $right_text_box):
    ?>
    <!--about_projet_sec start -->
    <div class="about_projet_sec black_bg white_font  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width" data-scroll>
                <div class="left_part">
                    <?php if($small_title_bg) :?>
                    <span class="small_title enter-x-r delay-1"><?php echo $small_title_bg; ?></span>
                    <?php endif;?>
                </div>
                <div class="canter_part enter-y dely-2">
                    <?php if($content_bg): echo $content_bg; endif;?>
                </div>

                <?php while(have_rows('right_text_box')): the_row(); ?>
                <div class="right_part enter-x delay-3">
                    <div class="p_title">
                        <p><?php echo get_sub_field('title');?></p>
                    </div>
                    <p><?php echo get_sub_field('text');?></p>
                </div>
                <?php endwhile;  ?>
            </div>
        </div>
    </div>
    <!-- about_projet_sec end  -->
    <?php endif;?>
    
    <?php 
    $small_title_climbing = get_field('small_title_climbing');
    $title_climbing = get_field('title_climbing');
    $left_image_climbing = get_field('left_image_climbing');
    $right_image_climbing = get_field('right_image_climbing');
    if($left_image_climbing || $title_climbing || $right_image_climbing):
    ?>
    <!-- img_text_sec Start -->
    <div class="img_text_sec  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="outer_part" data-scroll>
                <div class="top_title">
                    <?php if($small_title_climbing ):?>
                    <div class="left_part enter-x-r delay-1">
                        <div class="small_title"><?php echo $small_title_climbing; ?></div>
                    </div>
                    <?php endif;?>
                    <?php if($title_climbing ):?>
                    <div class="right_part enter-x delay-2">
                        <h2><?php echo $title_climbing; ?></h2>
                    </div>
                     <?php endif;?>
                </div>
                <div class="inner_part">
                    <?php if( !empty( $left_image_climbing ) ): ?>
                        <div class="img_part">
                        <img src="<?php echo esc_url($left_image_climbing['url']); ?>" alt="<?php echo esc_attr($left_image_climbing['alt']); ?>" />
                        </div>
                    <?php endif; ?>
                   
                    <div class="content_part">
                        
                        <?php if( !empty( $right_image_climbing ) ): ?>
                            <div class="img_box">
                               <img src="<?php echo esc_url($right_image_climbing['url']); ?>" alt="<?php echo esc_attr($right_image_climbing['alt']); ?>" />
                            </div>
                        <?php endif; ?>
                        
                        <div class="card_box">
                            <?php while(have_rows('icon_text_cards')): the_row(); ?>
                            <div class="card">
                                <div class="icon">
                                    <img src="<?php echo get_sub_field('icon');?>" alt="<?php echo esc_html(get_sub_field('title'));?>">
                                </div>
                                <div class="text_box">
                                    <h3><?php echo get_sub_field('title');?></h3>
                                    <p><?php echo get_sub_field('text');?></p>
                                </div>
                            </div>
                            <?php endwhile;  ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- img_text_sec end -->
   <?php endif;?>

    <?php 
    $background_image = get_field('background_image');
    $cta_title = get_field('cta_title');
    $cta_link = get_field('cta_link');
    if($background_image || $cta_title || $cta_link):
    ?>
    <!-- service_seo_sec start -->
    <div class="service_seo_sec  full_width" data-scroll-section
        style="background: url(<?php if($background_image): echo $background_image; endif;?>) center no-repeat; background-size: cover;">
        <div class="wrapper">
            <div class="inner_part" data-scroll>
                <?php if($cta_title):?>
                <h2 class="enter-y delay-2"><?php echo $cta_title;?></h2>
                <?php endif;?>
                <div class="button_box" data-scroll="">
                    <?php 
                    $link = get_field('cta_link');
                    if( $link ): 
                        $link_url = $link['url'];
                        $link_title = $link['title'];
                        $link_target = $link['target'] ? $link['target'] : '_self';
                        ?>
                        <a class="btn_animation  enter-y delay-3" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                            <span class="rounded_arrow hidden"> </span>
                            <span class="btn_text"><?php echo esc_html( $link_title ); ?></span>
                            <span class="rounded_arrow withouthover"></span>
                        </a>
                    <?php endif; ?>
         
                </div>
            </div>
        </div>
    </div>
    <!-- service_seo_sec end -->
     <?php endif;?>

    <?php 
    $samll_title_proof = get_field('samll_title_proof');
    $title_proof = get_field('title_proof');
    $left_image_proof = get_field('left_image_proof');
    $right_image_proof = get_field('right_image_proof');
    if($title_proof || $left_image_proof || $right_image_proof):
    ?>
    <!-- img_text_sec Start -->
    <div class="img_text_sec opposite full_width" data-scroll-section>
        <div class="wrapper">
            <div class="outer_part" data-scroll>
                <div class="top_title">
                    <?php if($samll_title_proof):?>
                    <div class="left_part enter-x-r delay-1">
                        <div class="small_title"><?php echo $samll_title_proof; ?></div>
                    </div>
                    <?php endif;?>
                    <?php if($title_proof):?>
                    <div class="right_part enter-x delay-2">
                        <h2><?php echo $title_proof; ?></h2>
                    </div>
                    <?php endif;?>
                </div>
                <div class="inner_part">

                     <?php if( !empty( $right_image_proof ) ): ?>
                    <div class="img_part">
                        <div class="scroll_ani height-large">
                            <img data-scroll="" data-scroll-speed="-2" src="<?php echo esc_url($right_image_proof['url']); ?>" alt="<?php echo esc_attr($right_image_proof['alt']); ?>" />
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="content_part">
                         <?php if( !empty( $left_image_proof ) ): ?>
                        <div class="img_box">
                            <div class="scroll_ani height-small">
                                <img data-scroll="" data-scroll-speed="-2" src="<?php echo esc_url($left_image_proof['url']); ?>" alt="<?php echo esc_attr($left_image_proof['alt']); ?>" />
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="card_box">
                            <?php while(have_rows('icon_text_cards_2')): the_row(); ?>
                            <div class="card">
                                <div class="icon">
                                    <img src="<?php echo get_sub_field('icon');?>" alt="<?php echo esc_html(get_sub_field('title'));?>">
                                </div>
                                <div class="text_box">
                                    <h3><?php echo get_sub_field('title');?></h3>
                                    <p><?php echo get_sub_field('text');?></p>
                                </div>
                            </div>
                            <?php endwhile;  ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- img_text_sec end -->
   <?php endif;?>

    <?php 
    $background_image_2 = get_field('background_image_2');
    $cta_title_2 = get_field('cta_title_2');
    $cta_link_2 = get_field('cta_link_2');
    if($background_image_2 || $cta_link_2 || $cta_link_2):
    ?>
    <!-- service_seo_sec start -->
    <div class="service_seo_sec bg_gray  full_width" data-scroll-section
            style="background: #F4F4F4 url(<?php if($background_image_2): echo $background_image_2; endif;?>) center no-repeat; background-size: cover;">
            <div class="wrapper">
                <div class="inner_part" data-scroll>
                    <?php if($cta_title_2):?>
                    <h2 class="enter-y delay-2"><?php echo $cta_title_2;?></h2>
                    <?php endif;?>
                    <div class="button_box" data-scroll="">
                        <?php 
                        $link = get_field('cta_link_2');
                        if( $link ): 
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                            <a class="btn_animation  enter-y delay-3" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                                <span class="rounded_arrow hidden"> </span>
                                <span class="btn_text"><?php echo esc_html( $link_title ); ?></span>
                                <span class="rounded_arrow withouthover"></span>
                            </a>
                        <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- service_seo_sec end -->
    <?php endif;?>

    <?php 
    $full_width_image_2 = get_field('full_width_image_2');
    if($full_width_image_2):
    ?>
    <!-- full_img_sec start -->
    <div class="full_img_sec two full_width" data-scroll-section>
        <div class="inner_part">
            <?php if( !empty( $full_width_image_2 ) ): ?>
        <img src="<?php echo esc_url($full_width_image_2['url']); ?>" alt="<?php echo esc_attr($full_width_image_2['alt']); ?>" />
        <?php endif; ?>
        </div>
    </div>
    <!-- full_img_sec end -->
    <?php endif;?>

    <?php 
    $small_title_conclusion = get_field('small_title_conclusion');
    $title_conclusion = get_field('title_conclusion');
    $link_conclusion = get_field('link_conclusion');
    if($small_title_conclusion || $title_conclusion || $link_conclusion):
    ?>
    <!-- how_we_think start -->
    <div class="how_we_think conclusion two full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="left_part">
                    <?php if($small_title_conclusion):?>
                    <span class="small_title"><?php echo $small_title_conclusion; ?></span>
                    <?php endif; ?>
                </div>
                <div class="right_part">
                    <div class="maxwidth">
                        <?php if($title_conclusion):?>
                        <div class="relative-box" data-scroll="">
                            <h2 class="gradient-text"><?php echo $title_conclusion;?></h2>
                            <h2 class="gradient-text overlap_t"><?php echo $title_conclusion;?></h2>
                        </div>
                        <?php endif; ?>
                        <div class="button_box" data-scroll="">
                                <?php 
                                $link = get_field('link_conclusion');
                                if( $link ): 
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                    <a class="btn_animation  enter-x delay-2" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                                        <span class="rounded_arrow hidden"> </span>
                                        <span class="btn_text"> <?php echo esc_html( $link_title ); ?></span>
                                        <span class="rounded_arrow withouthover"></span>
                                    </a>
                                <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- how_we_think end -->
    <?php endif;?>

    <?php if(have_rows('project_slider')): ?>
    <!-- how_we_think start -->
    <div class="how_we_think two slider_img  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="left_part">
                    <span class="small_title"><?php echo get_field('small_title_project')?></span>
                </div>
                <div class="right_part relative-box slider_arrow ">
                    <div class="  slider-single-image full_width">
                        <div class="swiper-wrapper">
                            <?php while(have_rows('project_slider')): the_row(); ?>
                            <div class="swiper-slide">
                                <?php
                                $image = get_sub_field('image');
                                if( $image ):
                                $url = $image['url'];
                                $size = 'project-slider';
                                $thumb = $image['sizes'][ $size ];
                                 $alt = $image['alt'];
                                ?>
                                <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($alt); ?>">
                                <?php endif;?>
                            </div>
                             <?php endwhile;  ?>
                        </div>
                    </div>
                    <div class="swiper_arrow">
                        <div class="swiper-button-prev image_prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18.97" height="16" viewBox="0 0 18.97 16"
                                version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                                transform="matrix(-1,0,0,1,0,0)">
                                <path id="Union_1" data-name="Union 1"
                                    d="M12.9,15.78a.78.78,0,0,1,0-1.063l5.682-5.981H2.676a.7.7,0,0,1-.645-.752.7.7,0,0,1,.645-.752H18.547L12.9,1.283a.78.78,0,0,1,0-1.063.689.689,0,0,1,1.01,0l6.735,7.09a.77.77,0,0,1,.359.66.785.785,0,0,1-.085.387.73.73,0,0,1-.18.233L13.906,15.78a.688.688,0,0,1-1.01,0Z"
                                    transform="translate(-2.03 0)" fill="#2d2c2d"></path>
                            </svg>

                        </div>
                        <div class="swiper-button-next image_next">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18.97" height="16" viewBox="0 0 18.97 16">
                                <path id="Union_1" data-name="Union 1"
                                    d="M12.9,15.78a.78.78,0,0,1,0-1.063l5.682-5.981H2.676a.7.7,0,0,1-.645-.752.7.7,0,0,1,.645-.752H18.547L12.9,1.283a.78.78,0,0,1,0-1.063.689.689,0,0,1,1.01,0l6.735,7.09a.77.77,0,0,1,.359.66.785.785,0,0,1-.085.387.73.73,0,0,1-.18.233L13.906,15.78a.688.688,0,0,1-1.01,0Z"
                                    transform="translate(-2.03 0)" fill="#2d2c2d" />
                            </svg>
                        </div>
                    </div>

                </div>


            </div>

        </div>
        <!-- how_we_think end -->
    </div>
    <?php endif;  ?>
</div>
<!-- main content end -->
<?php endwhile; endif; ?>

<?php get_footer(); ?>