<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
 */

get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); 
 $featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full');
?>

<div class="main-content full_width ">
    <?php
      $hero_video_mp4 = get_field('hero_video_mp4');
      $hero_title = get_field('hero_title');
      $hero_short_text = get_field('hero_short_text');
      $pinky_promise = get_field('pinky_promise');
      $google_rating = get_field('google_rating');
    if($hero_video_mp4 || $hero_title ):
    ?>
    <!-- hero start -->
    <div class="hero-home full_width" data-scroll-section>
        <?php if( $hero_video_mp4):?>
        <div class="video-banner">
            <video class="loop_video desktop_video" preload="none" playsinline autoplay muted loop>
                <source src="<?php echo $hero_video_mp4; ?>" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
        <?php endif; ?>
        <div class="wrapper">
            <div class="outer_part full_width">
                <div class="text_box full_width">
                    <div class="wrap" data-scroll="">
                        <?php if( $hero_title ) :?>
                        <h1><span class="enter-y"><?php echo $hero_title; ?></span></h1>
                        <?php endif; if( $hero_short_text ) :?>
                        <p><span class="enter-y delay-1"><?php echo  $hero_short_text; ?></span></p>
                        <?php endif?>
                        <div class="form-box enter-y delay-2">
                            <div class="top-select">
                                <select>
                                    <option value="I need more revenue for my business">I need more revenue
                                        for
                                        my
                                        business</option>
                                    <option value="I need more traffic to my website">I need more traffic to
                                        my
                                        website</option>
                                    <option value="I need more customers">I need more customers</option>
                                    <option value="I need more leads">I need more leads</option>
                                    <option value="I need more sales">I need more sales</option>
                                    <option value="I need help with brand awareness">I need help with brand
                                        awareness</option>
                                    <option value="All of the above">All of the above</option>
                                </select>
                                <button class="btn_black radius-none">Hit Me <svg xmlns="http://www.w3.org/2000/svg"
                                        width="30" height="22" viewBox="0 0 30 22">
                                        <path id="Union_1" data-name="Union 1"
                                            d="M18.423,21.7a1.044,1.044,0,0,1,0-1.462l8.116-8.224H1.02a1.034,1.034,0,0,1,0-2.067H26.5l-8.072-8.18a1.044,1.044,0,0,1,0-1.462,1.012,1.012,0,0,1,1.442,0l9.7,9.829a1.036,1.036,0,0,1,.436.847c0,.011,0,.023,0,.034a1.037,1.037,0,0,1-.3.719L19.865,21.7a1.011,1.011,0,0,1-1.442,0Z"
                                            transform="translate(0 0)" fill="#fff" />
                                    </svg>
                                </button>
                            </div>

                            <div class="review-box enter-y delay-3">
                                <?php if($pinky_promise) :?>
                                <div class="left"><?php echo $pinky_promise;?></div>
                                <?php endif; if($google_rating) : ?>
                                <div class="right"><?php echo $google_rating; ?></div>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                    <?php if(have_rows('icon_text_cards')): ?>
                    <div class="bottom-icons">
                        <?php while(have_rows('icon_text_cards')): the_row(); ?>
                        <div class="icon-card">
                            <div class="icon">
                                <?php 
                                $image = get_sub_field('icon');
                                if( $image ):
                                    $url = $image['url'];
                                    $alt = $image['alt'];
                                ?>
                                <img src="<?php echo esc_url($url); ?>" alt="<?php echo esc_attr($alt); ?>">
                                <?php endif;?>
                            </div>
                            <div class="text">
                                <span class="number"><?php echo get_sub_field('number');?></span>
                                <p><?php echo get_sub_field('text');?></p>
                            </div>
                        </div>
                        <?php endwhile;  ?>
                    </div>
                    <?php endif;  ?>

                </div>

            </div>
        </div>

        <div class="scroll-down scroll-next">
            <div class="div-scroll">
                <svg data-v-7a6cd066="" width="16" height="64" viewBox="0 0 16 64" fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    class="hidden m:inline-block relative z-2 button-fit-arrow-svg to-arrow-black">
                    <path data-v-7a6cd066="" fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.28027 0.27636L9.27713 59.9036L13.9743 55.2064C14.3682 54.8125 14.5929 55.2542 15.0039 55.6652C15.4149 56.0763 15.8567 56.301 15.4628 56.6949L9.04372 63.1139C8.64981 63.5078 7.99728 63.4939 7.58625 63.0829L0.888126 56.3848C0.477094 55.9737 1.00354 55.6737 1.30354 55.3737C1.60355 55.0737 1.90355 54.5473 2.31458 54.9583L7.21596 59.8597L7.21587 0.280228L9.28027 0.27636Z"
                        fill="#FFFFFF"></path>
                </svg>
            </div>
        </div>

    </div>
    <!-- hero end -->
    <?php endif;?>
    <?php 
     $sub_title_think = get_field('sub_title_think');
     $title_think = get_field('title_think');
     $text_think = get_field('text_think');
     if($title_think ||  $text_think):
    ?>
    <!-- how we think start -->
    <div class="how_we_think full_width" data-scroll-section>
        <div class="scroll_moving_image" data-scroll data-scroll-direction="horizontal" data-scroll-speed="1">
            <img src="<?php bloginfo('template_url');?>/images/moving-image.png" alt="">
        </div>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="rotate_star">
                    <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
                        <path
                            d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                            fill="#282728" fill-rule="evenodd" />
                    </svg>
                </div>

                <div class="left_part">
                    <?php if($sub_title_think ):?>
                    <span class="small_title"><?php echo $sub_title_think; ?></span>
                    <?php endif;?>
                </div>
                <div class="right_part">
                    <div class="maxwidth">
                        <?php if($title_think ):?>
                        <div class="relative-box" data-scroll>
                            <h2 class="gradient-text"><?php echo $title_think; ?></h2>
                            <h2 class="gradient-text overlap_t"><?php echo $title_think; ?></h2>
                        </div>
                        <?php endif;?>
                        <?php if($text_think ):?>
                        <div class="relative-box" data-scroll>
                            <p class="gradient-text "><?php echo $text_think;?></p>
                            <p class="gradient-text overlap_t color_light"><?php echo $text_think;?></p>
                        </div>
                        <?php endif;?>
                    </div>

                    <div class="button_box">
                        <?php 
                    $link = get_field('link_think');
                    if( $link ): 
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                        <a class="btn_animation" href="<?php echo esc_url( $link_url ); ?>"
                            target="<?php echo esc_attr( $link_target ); ?>">
                            <div class="rounded_arrow hidden"></div>
                            <div class="btn_text"><?php echo esc_html( $link_title ); ?></div>
                            <div class="rounded_arrow withouthover"></div>
                        </a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- how we think end -->
    <?php endif;?>

    <?php
     $innovative_title = get_field('innovative_title') ;
     $driven_title = get_field('driven_title');
     $short_text_innovative = get_field('short_text_innovative');
     $expertise_text = get_field('expertise_text');
     $what_we_do = get_field('what_we_do');
    if($innovative_title ||  $driven_title || $short_text_innovative ):
    ?>
    <!-- innovative result start -->
    <div class="innovative_result full_width" data-scroll-section>
        <div id="threejs-container" class="three_d_image full_width">
        </div>
        <div class="inner_part full_width">
            <div class="top_content" data-scroll="">
                <?php if($short_text_innovative) :?>
                <div class="maxwidth enter-x delay-6">
                    <?php echo $short_text_innovative; ?>
                </div>
                <?php endif; ?>
                <div class="button_box desktop_none" data-scroll="">

                    <?php 
                    $link = get_field('what_we_do');
                    if( $link ): 
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a class="btn_animation black_btn enter-x delay-2" href="<?php echo esc_url( $link_url ); ?>"
                        target="<?php echo esc_attr( $link_target ); ?>">
                        <div class="rounded_arrow hidden"></div>
                        <div class="btn_text"><?php echo esc_html( $link_title ); ?></div>
                        <div class="rounded_arrow withouthover"></div>
                    </a>
                    <?php endif; ?>

                </div>
            </div>
            <div class="scroll_moving_text">
                <?php if( $innovative_title) {?>
                <div class="top_text" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="1">
                    <h2><?php echo $innovative_title; ?></h2>
                </div>
                <?php } if($driven_title) {?>
                <div class="bottom_text" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="-1">
                    <span class="rotate_star position_unset">
                        <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60"
                            viewBox="0 0 60 60">
                            <path
                                d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                                fill="#ffff05" fill-rule="evenodd" />
                        </svg>
                    </span>
                    <h2><?php echo $driven_title; ?></h2>
                </div>
                <?php } ?>
            </div>
            <div class="bottom_content">
                <?php if($expertise_text) {?>
                <p class="small_title"><?php echo $expertise_text; ?></p>
                <?php } ?>
                <div class="button_box mobile_none" data-scroll="">

                    <?php 
                    $link = get_field('what_we_do');
                    if( $link ): 
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a class="btn_animation black_btn enter-x delay-2" href="<?php echo esc_url( $link_url ); ?>"
                        target="<?php echo esc_attr( $link_target ); ?>">
                        <div class="rounded_arrow hidden"></div>
                        <div class="btn_text"><?php echo esc_html( $link_title ); ?></div>
                        <div class="rounded_arrow withouthover"></div>
                    </a>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <?php if(have_rows('we_do_cards')): ?>
        <div id="services_card_hover" class="services_card full_width">
            <?php while(have_rows('we_do_cards')): the_row();
            $link = get_sub_field('link');
            ?>
            <a href="<?php echo esc_url( $link ); ?>" class="card">
                <h3><?php echo get_sub_field('title');?></h3>
                <div class="rounded_arrow arrow_btn"> </div>
                <p><?php echo get_sub_field('text');?></p>
            </a>
            <?php endwhile;  ?>
        </div>
        <?php endif;  ?>
    </div>
    <!-- innovative result end -->
    <?php endif;?>

    <?php
    $who_we_are_cards = get_field('who_we_are_cards');
    $sub_title_we_are = get_field('sub_title_we_are');
    $title_we_are = get_field('title_we_are');
    $short_text_we_are = get_field('short_text_we_are');
    if($who_we_are_cards ||  $sub_title_we_are || $title_we_are || $short_text_we_are):
    ?>
    <!-- counter section start -->
    <div class="how_we_think two full_width background-change" data-scroll-section>
        <div class="wrapper" style="position: relative;">
            <?php if(have_rows('who_we_are_cards')): ?>
            <div class="card-scroll-section full_width">
                <div class="counter-animation full_width">
                    <?php $i=1; while(have_rows('who_we_are_cards')): the_row(); ?>
                    <div class="counter_card counter_<?php echo $i;?>"
                        data-target="<?php echo get_sub_field('count');?>">
                        <?php if($i == 2) {
                            $suffix = "K";
                            }else if($i == 3){
                                $suffix = "M";
                            }else{
                                $suffix = "";
                            }
                        ?>
                        <div class="wrap">
                            <div class="image">
                                <?php 
                                $image = get_sub_field('image');
                                if( $image ):
                                    $url = $image['url'];
                                    $alt = $image['alt'];
                                ?>
                                <img src="<?php echo esc_url($url); ?>" alt="<?php echo esc_attr($alt); ?>">
                                <?php endif;?>
                            </div>
                            <div class="text">
                                <span class="count" data-count="<?php echo get_sub_field('count');?>">0</span><?php echo $suffix;?>
                                <small><?php echo get_sub_field('title');?></small>
                            </div>
                        </div>
                    </div>
                    <?php $i++; endwhile;  ?>

                </div>

                <div class="bottom_border_ab full_width">
                    <div class="blank"></div>
                    <div class="blank"></div>
                    <div class="blank"></div>
                    <div class="blank"></div>
                    <div class="blank"></div>
                </div>
                <?php endif;  ?>

            </div>

        </div>

        <div class="full_width">
            <div class="wrapper">
                <div class="inner_part full_width">
                    <div class="rotate_star">
                        <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60"
                            viewBox="0 0 60 60">
                            <path
                                d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                                fill="#FFFF05" fill-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="left_part">
                        <?php if( $sub_title_we_are) :?>
                        <span class="small_title"><?php echo $sub_title_we_are; ?></span>
                        <?php endif;?>
                    </div>
                    <div class="right_part">
                        <div class="maxwidth">
                            <?php if($title_we_are) :?>
                            <div class="relative-box" data-scroll="">
                                <h2 class="gradient-text"><?php echo $title_we_are;?></h2>
                                <h2 class="gradient-text overlap_t"><?php echo $title_we_are;?></h2>
                            </div>
                            <?php endif; if($short_text_we_are) :?>
                            <div class="relative-box" data-scroll="">
                                <p class="gradient-text"><?php echo $short_text_we_are;?></p>
                                <p class="gradient-text overlap_t"><?php echo $short_text_we_are;?></p>
                            </div>
                            <?php endif;?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- counter section end -->
    <?php endif;?>

    <?php
    $sub_title_how_we = get_field('sub_title_how_we');
    $short_text_how_we = get_field('short_text_how_we');
    $how_work_cards = get_field('how_work_cards');
    if($sub_title_how_we ||  $short_text_how_we || $how_work_cards):
    ?>
    <!-- how to work start -->
    <div class="how_to_work full_width" data-scroll-section>
        <div class="top_title ">
            <div class="wrapper">
                <div class="inner_card" data-scroll="">
                    <div class="left_part">
                        <?php if($sub_title_how_we) :?>
                        <p><?php echo $sub_title_how_we; ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="right_part enter-x">
                        <?php if( $sub_title_we_are) :?>
                        <p><?php echo $short_text_how_we; ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php if(have_rows('how_work_cards')): ?>
        <div class="outer_part">
            <?php while(have_rows('how_work_cards')): the_row(); ?>
            <div class="card">
                <div class="wrapper">
                    <div class="inner_card">
                        <div class="left_part">
                            <h4><?php echo get_sub_field('title');?></h4>
                        </div>
                        <div class="right_part">
                            <?php echo get_sub_field('text');?>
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
    $small_text_exp = get_field('small_text_exp');
    $large_title_exp = get_field('large_title_exp');
    $large_title_bottom_exp = get_field('large_title_bottom_exp');
    $video_mp4_exp = get_field('video_mp4_exp');
    $right_title_exp = get_field('right_title_exp');
    $right_text_exp = get_field('right_text_exp');
    if($large_title_exp ||  $video_mp4_exp || $right_title_exp):
    ?>
    <!-- industries we know start -->
    <div class="industries_we_know full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="left_part">
                    <?php if($small_text_exp) {?>
                    <span class="small_title"><?php echo $small_text_exp; ?></span>
                    <?php } ?>
                    <div class="scroll_moving_text two">
                        <?php if($large_title_exp) :?>
                        <div class="top_text" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed=".5">
                            <h2><?php echo $large_title_exp; ?></h2>
                        </div>
                        <?php endif; if($large_title_bottom_exp):?>
                        <div class="bottom_text" data-scroll="" data-scroll-direction="horizontal"
                            data-scroll-speed="-.5">
                            <h2><?php echo $large_title_bottom_exp; ?></h2>
                        </div>
                        <?php endif;?>
                    </div>
                    <div class="rounded_arrows arrow_btn_yellow scroll-next">
                        <svg class="arrow_front" xmlns="http://www.w3.org/2000/svg" width="18" height="14"
                            viewBox="0 0 18 14">
                            <path id="Path_53" data-name="Path 53"
                                d="M9.4,16.866H23.939l-4.593-4.42c-.385-.371.047-.582.449-.969s.622-.8,1.007-.432l6.277,6.04a.945.945,0,0,1-.03,1.371l-6.55,6.3c-.4.387-.7-.109-.989-.391s-.808-.565-.406-.951L23.9,18.805H9.359Z"
                                transform="translate(-9.359 -10.901)" fill="#282728" fill-rule="evenodd" />
                        </svg>

                        <svg class="arrow_hover" xmlns="http://www.w3.org/2000/svg" width="18" height="14"
                            viewBox="0 0 18 14">
                            <path id="Path_53" data-name="Path 53"
                                d="M9.4,16.866H23.939l-4.593-4.42c-.385-.371.047-.582.449-.969s.622-.8,1.007-.432l6.277,6.04a.945.945,0,0,1-.03,1.371l-6.55,6.3c-.4.387-.7-.109-.989-.391s-.808-.565-.406-.951L23.9,18.805H9.359Z"
                                transform="translate(-9.359 -10.901)" fill="#FFFF05" fill-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <div class="mid_part">
                    <?php if($video_mp4_exp) :?>
                    <video src="<?php echo $video_mp4_exp; ?>"
                        muted="muted" autoplay="autoplay" playsinline="" loop="loop"></video>
                        <?php endif;?>
                </div>
                <div class="right_part" data-scroll="">
                    <div class="rotate_star position_unset">
                        <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60"
                            viewBox="0 0 60 60">
                            <path
                                d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                                fill="#282728" fill-rule="evenodd" />
                        </svg>
                    </div>
                    <h4 class="enter-y delay-10"><?php echo $right_title_exp; ?></h4>
                    <div class="enter-y delay-12">
                      <?php echo $right_text_exp; ?>
                    </div>
                    
                </div>
            </div>
        </div>
        <?php if(have_rows('icon_slide')): ?>
        <div class="industries_slider_card full_width rail" id="logoTrack">
            <?php while(have_rows('icon_slide')): the_row(); ?>
            <div class="card">
                <div class="icon">
                    <?php
                    $image = get_sub_field('icon');
                    if( $image ):
                    $alt = $image['alt'];
                    $url = $image['url'];
                    ?>
                    <img src="<?php echo esc_url($url); ?>" alt="<?php echo esc_attr($alt); ?>">
                    <?php endif; ?>
                </div>
                <h5><?php echo get_sub_field('title');?></h5>
            </div>
           <?php endwhile;  ?>
        </div>
	   <?php endif;  ?>

        <div class="button_box full_width">
            <?php 
            $link = get_field('explore_all_industries');
            if( $link ): 
            $link_url = $link['url'];
            $link_title = $link['title'];
            $link_target = $link['target'] ? $link['target'] : '_self';
            ?>
            <a class="btn_animation black_btn" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
            <div class="rounded_arrow hidden"> </div>    
            <div class="btn_text"><?php echo esc_html( $link_title ); ?></div>
            <div class="rounded_arrow withouthover"></div>
            </a>
            <?php endif; ?>

        </div>

    </div>
    <!-- industries we know end -->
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
                                $image = get_sub_field('image');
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
    $title_strategy = get_field('title_strategy');
    $strategy_cards = get_field('strategy_cards');
    if($title_strategy || $strategy_cards):
    ?>
    <!-- traffic_sec start -->
    <div class="traffic_sec  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="top_title" data-scroll="">
                <?php if($title_strategy ) {?>
                <h2 class="enter-y"><?php echo $title_strategy; ?></h2>
                <?php } ?>
            </div>
            <?php if(have_rows('strategy_cards')): ?>
            <div class="inner_part full_width">
                <?php $i=1; while(have_rows('strategy_cards')): the_row(); ?>
                <div class="card_box" data-scroll="">
                    <div class="card _1 enter-x-r delay-2">
                        <div class="title">
                            <span><?php echo sprintf("%02d", $i); ?></span>
                            <h3><?php echo get_sub_field('title');?></h3>
                        </div>
                        <p><?php echo get_sub_field('short_text');?></p>
                    </div>
                    <div class="card _2 enter-y delay-2">
                        <img src="<?php echo get_sub_field('icon');?>" alt="<?php echo esc_html( get_sub_field('title') ); ?>">
                    </div>
                    <div class="card _3 enter-x delay-2">
                        <?php echo get_sub_field('right_content');?>
                    </div>
                </div>
                <?php $i++; endwhile;  ?>
            </div>
            <?php endif;  ?>
        </div>
    </div>
    <!-- traffic_sec end -->
   <?php endif; ?>


    <?php
    $title_acc = get_field('title_acc');
    $faq = get_field('faq');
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
                 <?php while(have_rows('faq')): the_row(); ?>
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

    <!-- main content end -->
</div>

<?php endwhile; endif; ?>

<?php get_footer(); ?>