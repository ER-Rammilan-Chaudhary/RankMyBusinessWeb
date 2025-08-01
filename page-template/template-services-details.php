<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
   Template name: Services Details Page
 */

get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); 
	$featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full');
?>

<!-- main content start -->
<div class="main-content full_width ">

    <?php 
    $hero_title = get_field('hero_title');
    $short_text_hero = get_field('short_text_hero');
    $service_form = get_field('service_form');
    if($hero_title || $short_text_hero || $service_form  ):
    ?>
    <!-- banner_sec start -->
    <div class="banner_sec full_width " data-scroll-section>
        <div class="wrapper">

            <a href="<?php the_permalink(12); ?>" class="back_btn">
                <img src="<?php bloginfo('template_url');?>/images/go_to_back.svg" alt="">Back to services
            </a>

            <div class="inner_part">

                <div class="text_box" data-scroll>
                    <?php if($hero_title) :?>
                    <h1 class="enter-y delay-1"><?php echo $hero_title; ?></h1>
                    <?php endif; if($short_text_hero) :?>
                    <h3 class="enter-y delay-3"><?php echo $short_text_hero; ?></h3>
                    <?php endif; 
                        if($service_form):
                        echo do_shortcode($service_form);
                        endif;
                    ?>

                        

                </div>

                <div class="rotate_star">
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
    <?php endif; ?>

    <?php
    if (
        have_rows('satisfied_counter') ||
        have_rows('experience_counter') ||
        have_rows('return_counter') ||
        have_rows('generated_counter')
    ): ?>
    <!-- counter_sec start -->
    <div class="counter_sec full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part">
               <?php while( have_rows('satisfied_counter') ): the_row(); ?>
                <div class="card">
                    <h2><span data-number="<?php echo get_sub_field('number');?>">0</span>+</h2>
                    <div class="text_wrap">
                        <h4><?php echo get_sub_field('text');?></h4>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php while( have_rows('experience_counter') ): the_row(); ?>
                <div class="card">
                    <h2><span data-number="<?php echo get_sub_field('number');?>">0</span>+</h2>
                    <div class="text_wrap">
                        <h4><?php echo get_sub_field('text');?></h4>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php while( have_rows('return_counter') ): the_row(); ?>
                <div class="card">
                    <h2><span data-number="<?php echo get_sub_field('number');?>">0</span>X</h2>
                    <div class="text_wrap">
                        <h4><?php echo get_sub_field('text');?></h4>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php while( have_rows('generated_counter') ): the_row(); ?>
                <div class="card">
                    <h2>$<span data-number="<?php echo get_sub_field('number');?>">0</span>M+</h2>
                    <div class="text_wrap">
                        <h4><?php echo get_sub_field('text');?></h4>
                    </div>
                </div>
                <?php endwhile; ?>

            </div>
        </div>
    </div>
    <!-- counter_sec end -->
     <?php endif; ?>

    <?php
    $small_text_director = get_field('small_text_director');
    $title_director = get_field('title_director');
    $video_slider = get_field('video_slider');
    $overlap_link = get_field('overlap_link');
    if($title_director || $video_slider || $overlap_link):
    ?>
    <!-- leadership_sec  start -->
    <div class="leadership_sec full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part">
                <div class="rotate_star">
                    <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
                        <path id="svgexport-23"
                            d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                            fill="#ffffff" fill-rule="evenodd" />
                    </svg>
                    <?php if($small_text_director) :?>
                    <p><?php echo $small_text_director; ?></p>
                    <?php endif;?>
                </div>

                <div class="top_title">
                     <?php if($title_director) :?>
                    <h2><?php echo $title_director; ?></h2>
                    <?php endif;?>
                </div>
            </div>
            <?php if(have_rows('video_slider')): ?>
            <div class="right_part swiper_slider slider_arrow" data-scroll="">
                <div class="swiper mySwiper_video">
                    <div class="swiper-wrapper">
                        <?php while(have_rows('video_slider')): the_row(); ?>
                        <div class="swiper-slide">
                            <iframe src="<?php echo get_sub_field('vimeo_video_url');?>"  allow="autoplay; fullscreen" allowfullscreen></iframe>
                        </div>
                        <?php endwhile;  ?>
                    </div>
                </div>
                <div class="swiper_arrow">
                    <div class="swiper-button-prev video_prev">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18.97" height="16" viewBox="0 0 18.97 16"
                            version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" transform="matrix(-1,0,0,1,0,0)">
                            <path id="Union_1" data-name="Union 1"
                                d="M12.9,15.78a.78.78,0,0,1,0-1.063l5.682-5.981H2.676a.7.7,0,0,1-.645-.752.7.7,0,0,1,.645-.752H18.547L12.9,1.283a.78.78,0,0,1,0-1.063.689.689,0,0,1,1.01,0l6.735,7.09a.77.77,0,0,1,.359.66.785.785,0,0,1-.085.387.73.73,0,0,1-.18.233L13.906,15.78a.688.688,0,0,1-1.01,0Z"
                                transform="translate(-2.03 0)" fill="#2d2c2d"></path>
                        </svg>

                    </div>
                    <div class="swiper-button-next video_next">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18.97" height="16" viewBox="0 0 18.97 16">
                            <path id="Union_1" data-name="Union 1"
                                d="M12.9,15.78a.78.78,0,0,1,0-1.063l5.682-5.981H2.676a.7.7,0,0,1-.645-.752.7.7,0,0,1,.645-.752H18.547L12.9,1.283a.78.78,0,0,1,0-1.063.689.689,0,0,1,1.01,0l6.735,7.09a.77.77,0,0,1,.359.66.785.785,0,0,1-.085.387.73.73,0,0,1-.18.233L13.906,15.78a.688.688,0,0,1-1.01,0Z"
                                transform="translate(-2.03 0)" fill="#2d2c2d" />
                        </svg>
                    </div>
                </div>

                <div class="button_box">
                        <?php 
                        $link = get_field('overlap_link');
                        if( $link ): 
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                            <a class="btn_animation" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">   
                                <span class="rounded_arrow hidden"></span>
                                <span class="btn_text"><?php echo esc_html( $link_title ); ?></span>
                                <span class="rounded_arrow withouthover"></span>
                            </a>
                        <?php endif; ?>


                </div>
            </div>
            <?php endif;  ?>
        </div>


    </div>
    <!-- leadership_sec end  -->
    <?php endif; ?>

    <?php
    $small_title_help = get_field('small_title_help');
    $title_help = get_field('title_help');
    $help_cards = get_field('help_cards');
    if($title_director || $help_cards):
    ?>
    <!-- how_we_think start -->
    <div class="how_we_think white_bg full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="left_part">
                    <?php if($small_title_help) :?>
                    <span class="small_title"><?php echo $small_title_help;?></span>
                    <?php endif;?>
                </div>
                <div class="right_part">
                    <div class="maxwidth">
                        <?php if($title_help) :?>
                        <div class="relative-box" data-scroll>
                            <h2 class="gradient-text"><?php echo $title_help;?></h2>
                            <h2 class="gradient-text overlap_t"><?php echo $title_help;?></h2>
                        </div>
                        <?php endif;?>

                    </div>
                     <?php if(have_rows('help_cards')): ?>
                    <div class="icon_with_text_cardblock full_width" data-scroll="">
                        <?php while(have_rows('help_cards')): the_row(); ?>
                        <div class="card enter-y">
                            <div class="icon">
                                <img src="<?php echo get_sub_field('icon');?>" alt="<?php echo esc_html(get_field('text'));?>">
                            </div>
                            <div class="text">
                                <h4><?php echo get_sub_field('text');?></h4>
                            </div>
                        </div>
                        <?php endwhile;  ?>
                    </div>
                    <?php endif;  ?>

                </div>
            </div>


        </div>
    </div>
    <!-- how_we_think end -->
    <?php endif; ?>

    <?php
    $small_title_offer = get_field('small_title_offer');
    $title_offer = get_field('title_offer');
    $short_text_offer = get_field('short_text_offer');
    $offer_cards = get_field('offer_cards');
    $count = count( $offer_cards );
    if($title_offer || $offer_cards):
    ?>
    <!-- how_we_think start -->
    <div class="how_we_think two slider full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="left_part">
                    <?php if($small_title_offer) :?>
                    <span class="small_title"><?php echo $small_title_offer; ?></span>
                     <?php endif;?>
                </div>
                <div class="right_part">
                    <div class="maxwidth">
                        <?php if($title_offer) :?>
                        <div class="relative-box" data-scroll="">
                            <h2 class="gradient-text"><?php echo $title_offer; ?></h2>
                            <h2 class="gradient-text overlap_t"><?php echo $title_offer; ?></h2>
                        </div>
                         <?php endif;?>
                         <?php if($short_text_offer) :?>
                        <div class="relative-box" data-scroll="">
                            <p class="gradient-text"><?php echo $short_text_offer; ?></p>
                            <p class="gradient-text overlap_t"><?php echo $short_text_offer; ?></p>
                        </div>
                         <?php endif;?>

                    </div>
                    <?php if(have_rows('offer_cards')): ?>
                    <div class="swiper_slider slider_arrow full_width">
                        <div class="swiper mySwiper_text  ">
                            <div class="swiper-wrapper">
                                <?php $i=1; while(have_rows('offer_cards')): the_row(); ?>
                                <div class="swiper-slide">
                                    <div class="slide-content">
                                        <div class="icon">
                                            <img src="<?php echo get_sub_field('icon');?>"
                                                alt="<?php echo esc_html(get_sub_field('title'));?>">
                                        </div>
                                        <div class="text-content">
                                            <div class="count">
                                                <h2><?php echo sprintf("%02d", $i); ?> <sup><span>/<?php echo sprintf("%02d", $count); ?></span></sup></h2>
                                            </div>
                                            <h4><?php echo get_sub_field('title');?></h4>
                                            <p><?php echo get_sub_field('text');?></p>
                                        </div>
                                    </div>
                                </div>
                                <?php $i++; endwhile;  ?>
                            </div>
                        </div>

                        <div class="swiper_arrow">
                            <div class="swiper-button-prev text_prev">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18.97" height="16" viewBox="0 0 18.97 16"
                                    version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    transform="matrix(-1,0,0,1,0,0)">
                                    <path id="Union_1" data-name="Union 1"
                                        d="M12.9,15.78a.78.78,0,0,1,0-1.063l5.682-5.981H2.676a.7.7,0,0,1-.645-.752.7.7,0,0,1,.645-.752H18.547L12.9,1.283a.78.78,0,0,1,0-1.063.689.689,0,0,1,1.01,0l6.735,7.09a.77.77,0,0,1,.359.66.785.785,0,0,1-.085.387.73.73,0,0,1-.18.233L13.906,15.78a.688.688,0,0,1-1.01,0Z"
                                        transform="translate(-2.03 0)" fill="#2d2c2d"></path>
                                </svg>

                            </div>
                            <div class="swiper-button-next text_next">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18.97" height="16"
                                    viewBox="0 0 18.97 16">
                                    <path id="Union_1" data-name="Union 1"
                                        d="M12.9,15.78a.78.78,0,0,1,0-1.063l5.682-5.981H2.676a.7.7,0,0,1-.645-.752.7.7,0,0,1,.645-.752H18.547L12.9,1.283a.78.78,0,0,1,0-1.063.689.689,0,0,1,1.01,0l6.735,7.09a.77.77,0,0,1,.359.66.785.785,0,0,1-.085.387.73.73,0,0,1-.18.233L13.906,15.78a.688.688,0,0,1-1.01,0Z"
                                        transform="translate(-2.03 0)" fill="#2d2c2d" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <?php endif;  ?>

                </div>
            </div>


        </div>

    </div>
    <!-- how_we_think end -->
    <?php endif; ?>

    <?php
    $small_title_do = get_field('small_title_do');
    $title_do = get_field('title_do');
    $short_text_do = get_field('short_text_do');
    $we_do_cards = get_field('we_do_cards');
    if($title_do || $short_text_do || $we_do_cards ):
    ?>
    <!-- how to work start -->
    <div class="how_to_work full_width" data-scroll-section>
        <div class="top_title ">
            <div class="wrapper">
                <div class="inner_card" data-scroll="">
                    <div class="left_part">
                        <?php if($small_title_do) :?>
                        <p><?php echo $small_title_do; ?></p>
                        <?php endif;  ?>
                    </div>
                    <div class="right_part enter-x">
                         <?php if($title_do) :?>
                        <h4><?php echo $title_do; ?></h4>
                        <?php endif; if($short_text_do) :  ?>
                        <p><?php echo $short_text_do; ?></p>
                        <?php endif;  ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="outer_part">
            <?php while(have_rows('we_do_cards')): the_row(); ?>
            <div class="card">
                <div class="wrapper">
                    <div class="inner_card">
                        <div class="left_part">
                            <h4><?php echo get_sub_field('title');?></h4>
                        </div>
                        <div class="right_part">
                            <?php echo get_sub_field('body_content');?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile;  ?>
        </div>
    </div>
    <!-- how to work end -->
    <?php endif; ?>

    <?php
    $small_title_sustainable = get_field('small_title_sustainable');
    $title_sustainable = get_field('title_sustainable');
    $short_text_sustainable = get_field('short_text_sustainable');
    $process_step = get_field('process_step');
    if($title_sustainable || $short_text_sustainable || $process_step ):
    ?>
    <!-- how we deliver start -->
    <div class="how_we_deliver white_font full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="left_part" data-scroll="">
                    <?php if($small_title_sustainable) :?>
                          <span class="small_title enter-y delay-1"><?php echo $small_title_sustainable; ?></span>
                        <?php endif;  if($title_sustainable) : ?>
                    <h2 class="enter-y delay-2"><?php echo $title_sustainable; ?></h2>
                    <?php endif; ?>
                </div>
                <div class="right_part" data-scroll="">
                    <div class="maxwidth">
                        <div class="rotate_star position_unset">
                            <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60"
                                viewBox="0 0 60 60">
                                <path id="svgexport-23"
                                    d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                                    fill="#FFFFFF" fill-rule="evenodd" />
                            </svg>
                        </div>
                         <?php if($short_text_sustainable) :?>
                        <div class="enter-x delay-2">
                            <p><?php echo $short_text_sustainable; ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php if(have_rows('process_step')): ?>
        <div class="tab_section full_width">
            <div class="inner_max_width">
                <div class="step_image full_width">
                    <img src="<?php bloginfo('template_url');?>/images/bg-infinite-3.png" alt="">

                    <ul class="tab_header full_width" data-scroll="">
                        <?php $i=1; while(have_rows('process_step')): the_row(); ?>
                        <li class="<?php if($i == 1){ echo 'active';}?> tab-<?php echo $i;?> " data-tab="process-<?php echo $i;?>">
                            <span class="number_text"><?php echo sprintf("%02d", $i); ?></span>
                            <span class="textbtn enter-x-r delay-4"><?php echo get_sub_field('title');?></span>
                        </li>
                        <?php $i++; endwhile;  ?>

                    </ul>
                </div>

                <div class="tab_body full_width">
                    <div class="wrapper">
                        <div class="tab_inner_content full_width">
                            <?php $i=1; while(have_rows('process_step')): the_row(); ?>
                            <div class="content <?php if($i == 1){ echo 'show';}?> full_width" data-tabcontent="process-<?php echo $i;?>" data-scroll="">
                                <div class="left_content enter-x-r delay-2">
                                    <span class="step_btn">Step <?php echo sprintf("%02d", $i); ?></span>
                                    <h4><?php echo get_sub_field('title');?></h4>
                                </div>
                                <div class="right_content enter-x delay-2">
                                    <?php echo get_sub_field('content');?>
                                </div>
                            </div>
                            <?php $i++; endwhile;  ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif;  ?>
    </div>
    <!-- how we deliver end -->
    <?php endif; ?>

    <?php
    $title_we_help = get_field('title_we_help');
    $short_text_we_help = get_field('short_text_we_help');
    if($title_we_help || $short_text_we_help ):
    ?>
    <div class="text_img_sec full_width" data-scroll-section>
        <div class="wrapper">
            <div class="img_bg" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="-1">
                <img src="<?php bloginfo('template_url');?>/images/bg_circle_img.svg" alt="">
            </div>

            <div class="outer_part">
                <div class="rotate_star">
                    <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
                        <path id="svgexport-23"
                            d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                            fill="#282728" fill-rule="evenodd" />
                    </svg>
                </div>
                <div class="inner_part">
                    <div class="left_part">
                        <?php if($title_we_help) :?>
                        <h2><?php echo $title_we_help;?></h2>
                        <?php endif; ?>
                    </div>
                    <div class="right_part">
                        <?php if($short_text_we_help) :?>
                        <h6><?php echo $short_text_we_help;?></h6>
                            <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php
    $small_title_reviews = get_field('small_title_reviews');
    $text_reviews = get_field('text_reviews');
    $bottom_logo_reviews = get_field('bottom_logo_reviews');
    $reviews_text_left = get_field('reviews_text_left');
    $reviews_text_right = get_field('reviews_text_right');
    if($text_reviews || $reviews_text_left ):
    ?>
    <!-- how we think start -->
    <div class="how_we_think reviews  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="left_part">
                    <?php if($small_title_reviews) :?>
                      <span class="small_title"><?php echo $small_title_reviews;?></span>
                    <?php endif; ?>
                </div>
                <div class="right_part">
                    <div class="maxwidth">
                         <?php if($text_reviews) :?>
                        <div class="relative-box" data-scroll>
                            <p class="gradient-text "><?php echo $text_reviews;?></p>
                            <p class="gradient-text overlap_t color_light"><?php echo $text_reviews;?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="review-box ">
                        <?php if($bottom_logo_reviews) :?>
                        <div class="left"><img src="<?php echo $bottom_logo_reviews;?>" alt="">
                        </div>
                        <?php endif; if($reviews_text_left) :?>
                        <div class="right"><?php echo $reviews_text_left;?></div>
                        <?php endif; if($reviews_text_right) :?>
                        <div class="right"><?php echo $reviews_text_right;?></div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- how we think end -->
    <?php endif; ?>

    <?php if(have_rows('counter_cards_2')): ?>
    <!-- counter_sec start -->
    <div class="counter_sec three full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part">
                <?php while(have_rows('counter_cards_2')): the_row(); ?>
                <div class="card">
                    <h2><span data-number="<?php echo get_sub_field('number');?>">0</span> %</h2>
                    <div class="text_wrap">
                        <p><?php echo get_sub_field('text');?></p>
                    </div>
                </div>
                <?php endwhile;  ?>
            </div>
        </div>
    </div>
    <!-- counter_sec end -->
    <?php endif; ?>

    <?php
    $small_title_choose = get_field('small_title_choose');
    $short_text_choose = get_field('short_text_choose');
    $why_choose_cards = get_field('why_choose_cards');
    if($short_text_choose || $why_choose_cards ):
    ?>
    <!-- how_we_think  start -->
    <div class="how_we_think two full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="rotate_star">
                    <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
                        <path id="svgexport-23"
                            d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                            fill="#FFFF05" fill-rule="evenodd" />
                    </svg>
                </div>
                <div class="left_part">
                    <?php if($small_title_choose):?>
                    <span class="small_title"><?php echo $small_title_choose;?></span>
                    <?php endif; ?>
                </div>
                <div class="right_part">
                    <div class="maxwidth">
                        <?php if($short_text_choose):?>
                        <div class="relative-box" data-scroll="">
                            <p class="gradient-text"><?php echo $short_text_choose; ?></p>
                            <p class="gradient-text overlap_t"><?php echo $short_text_choose; ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if(have_rows('why_choose_cards')): ?>
                <div class="icon_with_text_cardblock  full_width" data-scroll="">
                     <?php while(have_rows('why_choose_cards')): the_row(); ?>
                    <div class="card enter-y">
                        <div class="icon">
                            <img src="<?php echo get_sub_field('icon');?>" alt="<?php echo esc_html(get_sub_field('title'));?>">
                        </div>
                        <div class="text">
                            <h3><?php echo get_sub_field('title');?></h3>
                            <p><?php echo get_sub_field('text');?></p>
                        </div>
                    </div>
                    <?php endwhile;  ?>
                </div>
                <?php endif;  ?>
            </div>


            <div class="yellow_gradient_image">
                <img src="<?php bloginfo('template_url');?>/images/yellow-gradient.png" alt="">
            </div>
        </div>
    </div>
    <!-- how_we_think  end -->
    <?php endif; ?>

    <?php
    $small_title_benifits = get_field('small_title_benifits');
    $title_benifits = get_field('title_benifits');
    $short_text_benifits = get_field('short_text_benifits');
    $benifits_cards = get_field('benifits_cards');
    if($title_benifits || $short_text_benifits || $benifits_cards ):
    ?>
    <!-- how to work start -->
    <div class="how_to_work benifits full_width" data-scroll-section>
        <div class="top_title ">
            <div class="wrapper">
                <div class="inner_card" data-scroll="">
                    <div class="left_part">
                        <?php if($small_title_benifits):?>
                        <p><?php echo $small_title_benifits;?></p>
                        <?php endif;?>
                    </div>
                    <div class="right_part enter-x">
                        <?php if($title_benifits):?>
                        <h4><?php echo $title_benifits;?></h4>
                        <?php endif; if($short_text_benifits):?>
                        <p><?php echo  $short_text_benifits;?></p>
                        <?php endif;?>
                    </div>
                </div>
            </div>
        </div>
        <?php if(have_rows('benifits_cards')): ?>
        <div class="outer_part">
            <?php while(have_rows('benifits_cards')): the_row(); ?>
            <div class="card">
                <div class="wrapper">
                    <div class="inner_card">
                        <div class="left_part">
                            <h4><?php echo get_sub_field('title');?></h4>
                        </div>
                        <div class="right_part">
                            <?php echo get_sub_field('content');?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile;  ?>
        </div>
        <?php endif;  ?>
    </div>
    <!-- how to work end -->
    <?php endif; ?>

    <?php
    $title_brand = get_field('title_brand');
    $logo_slider_1 = get_field('logo_slider_1');
    $logo_slider_2 = get_field('logo_slider_2');
    $logo_slider_3 = get_field('logo_slider_3');
    if($title_brand || $logo_slider_1 || $logo_slider_2 || $logo_slider_3):
    ?>
    <!-- brands_sec start -->
    <div class="brands_sec full_width" data-scroll-section>
        <div class="wrapper">
            <div class="top_title" data-scroll>
                <?php if($title_brand) :?>
                <h2 class="enter-y "><?php echo $title_brand; ?></h2>
                <?php endif; ?>
            </div>
            <div class="inner_part">
                    <?php
                    $sliders = ['logo_slider_1', 'logo_slider_2', 'logo_slider_3'];
                    foreach ($sliders as $index => $slider_field):
                        if(have_rows($slider_field)):
                            $rowId = 'marqueeRow' . ($index + 1);
                    ?>
                        <div class="brand_slider marquee-track" id="<?php echo esc_attr($rowId); ?>">
                            <?php while(have_rows($slider_field)): the_row(); 
                                $image = get_sub_field('logo');
                                if($image): ?>
                                    <div class="brand_logo">
                                        <img src="<?php echo $image; ?>" alt="logo">
                                    </div>
                                <?php endif;
                            endwhile; ?>
                        </div>
                    <?php 
                        endif;
                    endforeach;
                    ?>
            </div>
        </div>
    </div>
    <!-- brands_sec start -->
    <?php endif; ?>

   <?php
    $title_acc = get_field('title_accordion');
    $faq = get_field('accordion_cards');
    if($title_acc || $faq):
    ?>
    <!-- accordian_sec start -->
    <div class="accordian_sec accordian_trigger full_width" data-scroll-section>
        <div class="wrapper">
            <?php if($title_acc) :?>
            <div class="top_title" data-scroll="">
                <h2 class="enter-y delay-2"><?php echo $title_acc; ?></h2>
            </div>
            <?php endif;  ?>
            <div class="accordian">
                 <?php while(have_rows('accordion_cards')): the_row(); ?>
                <div class="acc-items"  data-scroll="">
                    <div class="acc-title enter-y delay-2">
                        <h4><?php echo get_sub_field('title');?></h4>
                    </div>
                    <div class="acc-content" style="display: none;">
                        <?php echo get_sub_field('body_content');?>
                    </div>
                </div>
                <?php endwhile;  ?>
            </div>
        </div>
    </div>
    <!-- accordian_sec end -->
   <?php endif; ?>

    <?php  get_template_part( 'partial/content', 'cta' ); ?>

</div>
<!-- main content end -->

<?php endwhile; endif; ?>

<?php get_footer(); ?>