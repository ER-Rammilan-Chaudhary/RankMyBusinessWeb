<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
   Template name: Contact Page
 */

get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); 
	$featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full');
?>

<!-- main content start -->
<div class="main-content full_width mt_top_0 ">
    
    <?php
    $hero_title = get_field('hero_title');
    $hero_sub_text = get_field('hero_sub_text');
    $hero_link = get_field('hero_link');
    $hero_form = get_field('hero_form');
    if($hero_title || $hero_sub_text || $hero_link):
    ?>
    <!-- banner_sec start -->
    <div class="banner_sec contact_banner black_bg  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part">
                <div class="left_part" data-scroll>
                    <?php if($hero_title):?>
                    <h1 class="enter-y delay-1"><?php echo $hero_title; ?></h1>
                      <?php endif; ?>  
                    <div class="bottom_text enter-y delay-2">
                        <?php if($hero_sub_text):?>
                        <h3><?php echo $hero_sub_text; ?></h3>
                            <?php endif; ?> 
                            <?php 
                            $link = get_field('hero_link');
                            if( $link ): 
                                $link_url = $link['url'];
                                $link_title = $link['title'];
                                $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                                <div class="mail">
                                <a  href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
                                </div>
                            <?php endif; ?>

                    </div>
                </div>
                <div class="right_part">

                <?php
                if($hero_form) :
                echo do_shortcode($hero_form);
                endif;
                ?>

                </div>
            </div>

        </div>
    </div>
    <!-- banner_sec end -->
     <?php endif;?>
    
    <?php
    $title_expert = get_field('title_expert');
    $short_text_expert = get_field('short_text_expert');
    $link_expert = get_field('link_expert');
    if($title_expert || $short_text_expert || $link_expert):
    ?>
    <!-- business_sec start -->
    <div class="business_sec full_bg_img  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part" data-scroll="">
                <div class="top_title enter-y delay-2">
                    <?php if($title_expert) :?>
                    <h1><?php echo $title_expert; ?></h1>
                    <?php endif; ?>

                    <div class="text_wrap enter-y delay-4">
                       <?php if($short_text_expert) :
                          echo $short_text_expert;
                        endif;
                        ?>

                        <div class="button_box enter-y delay-3">
                            <?php 
                            $link = get_field('link_expert');
                            if( $link ): 
                                $link_url = $link['url'];
                                $link_title = $link['title'];
                                $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                                <a class="btn_animation  black_btn gray_btn" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                                <div class="rounded_arrow hidden"></div>
                                <div class="btn_text"><?php echo esc_html( $link_title ); ?></div>
                                <div class="rounded_arrow withouthover"></div>
                                </a>
                            <?php endif; ?>
                    </div>
                </div>
                <div class="rotate_star">
                    <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
                        <path id="svgexport-23"
                            d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                            fill="#282728" fill-rule="evenodd" />
                    </svg>
                </div>
            </div>
            <div class="right_img " data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="-1">
                <img src="<?php bloginfo('template_url');?>/images/full_circle_bg_img.svg" alt="">
            </div>
        </div>
       </div>
    </div>
    <!-- business_sec end -->
    <?php endif;?>

    <?php
    $title_remove_damaging = get_field('title_remove_damaging');
    $location_cards = get_field('location_cards');
    if($title_remove_damaging || $location_cards):
    ?>
    <!-- damaging section start -->
    <div class="damaging_section full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="left_part ">
                    <div id="globe_three" data-scroll="" data-scroll-speed="1.5" data-scroll-repeat="true">
                    </div>
                    <div class="text_box">
                        <?php if($title_remove_damaging):?>
                        <h2><?php echo $title_remove_damaging; ?></h2>
                        <?php endif; ?>

                        <div class="btn_box">
                            <?php 
                            $link = get_field('link_one');
                            if( $link ): 
                                $link_url = $link['url'];
                                $link_title = $link['title'];
                                $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                                <a class="btn_black" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
                            <?php endif; ?>

                            <?php 
                            $link = get_field('link_two');
                            if( $link ): 
                                $link_url = $link['url'];
                                $link_title = $link['title'];
                                $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                                <a class="btn_black" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
                            <?php endif; ?>

                        </div>
                        <div class="rotate_star">
                            <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60"
                                viewBox="0 0 60 60">
                                <path id="svgexport-23"
                                    d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                                    fill="#FFFF05" fill-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>


                </div>
                <div class="right_part">

                    <div class="our_offices_animation">
                        <?php while(have_rows('location_cards')): the_row(); ?>
                        <div class="office_card">
                            <div class="wrap">
                                <div class="left">
                                    <p><?php echo get_sub_field('short_text');?></p>
                                </div>
                                <div class="right"><?php echo get_sub_field('title');?>
                                    <div class="fix_img">
                                        <?php 
                                        $image = get_sub_field('image');
                                        if( !empty( $image ) ):
                                        $url = $image['url'];
                                        $size = 'location-image';
                                        $thumb = $image['sizes'][ $size ];
                                        ?>
                                        <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <?php endwhile;  ?>
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- damaging section end -->
    <?php endif;?>




</div>
<!-- main content end -->

<?php endwhile; endif; ?>

<?php get_footer(); ?>