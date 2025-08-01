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

    <!-- banner_sec start -->
    <div class="banner_sec black_bg white_font  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part" data-scroll>
                <div class="bg_circle_center" data-scroll="" data-scroll-direction="vertical" data-scroll-speed="1">
                    <img src="<?php bloginfo('template_url');?>/images/cases_background.svg" alt="">
                </div>
                <div class="sec_title enter-y delay-1">
                    <h5>Case Study</h5>
                </div>
                <div class="text_box enter-y delay-2">
                    <h1>10 Years. Countless Industries. Real Results. </h1>
                    <p>Below are a few examples of case studies from clients we have worked with over time
                        that we’re exceptionally proud of:</p>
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
                            <ul>
                                <li>Car Services</li>
                                <li>Store</li>
                                <li>Food</li>
                                <li>Cosmetic</li>
                                <li>Dentist</li>
                                <li>Health</li>
                            </ul>
                        </div>

                    </div>

                </div>
                <div class="right_part">
                    <div class="filter_box">
                        <div class="top_part">
                            <img src="<?php bloginfo('template_url');?>/images/cases_logo.svg" alt="">
                            <div class="btn_box">
                                <a href="#" class="btn_one">Car Services</a>
                            </div>
                            <ul>
                                <li>Approximately 204,100 Ads created till date</li>
                                <li>Achieving consistent KPI of zero-error, 100%<br>
                                    quality and timely work</li>
                            </ul>
                            <div class="button_box ">
                                <a href="#" class="btn_animation">
                                    <div class="rounded_arrow hidden"></div>
                                    <div class="btn_text">View project </div>
                                    <div class="rounded_arrow withouthover"></div>
                                </a>
                            </div>
                        </div>
                        <img src="<?php bloginfo('template_url');?>/images/carsale_img.jpg" alt="">
                    </div>

                    <div class="filter_box">
                        <div class="top_part">
                            <img src="<?php bloginfo('template_url');?>/images/bulk_logo.svg" alt="">
                            <div class="btn_box">
                                <a href="#" class="btn_one">Stor</a>
                            </div>
                            <ul>
                                <li>1200% increase in organic traffic in 5 years</li>
                                <li>YOY growth in organic traffic over 250%</li>
                            </ul>
                            <div class="button_box ">
                                <a href="#" class="btn_animation">
                                    <div class="rounded_arrow hidden"></div>
                                    <div class="btn_text">View project </div>
                                    <div class="rounded_arrow withouthover"></div>
                                </a>
                            </div>
                        </div>
                        <img src="<?php bloginfo('template_url');?>/images/bulk_img.jpg" alt="">
                    </div>

                    <div class="filter_box">
                        <div class="top_part">
                            <img src="<?php bloginfo('template_url');?>/images/dosa_hunt.svg" alt="">
                            <div class="btn_box">
                                <a href="#" class="btn_one">food</a>
                            </div>
                            <ul>
                                <li>2004 organic leads in 31 months</li>
                                <li>6865 paid leads in 10 months</li>
                            </ul>
                            <div class="button_box ">
                                <a href="#" class="btn_animation">
                                    <div class="rounded_arrow hidden"></div>
                                    <div class="btn_text">View project </div>
                                    <div class="rounded_arrow withouthover"></div>
                                </a>
                            </div>
                        </div>
                        <img src="<?php bloginfo('template_url');?>/images/food_img.jpg" alt="">
                    </div>

                    <div class="filter_box">
                        <div class="top_part">
                            <img src="<?php bloginfo('template_url');?>/images/nitai_logo.svg" alt="">
                            <div class="btn_box">
                                <a href="#" class="btn_one">Cosmetic</a>
                            </div>
                            <ul>
                                <li>100% growth in online leads in 2.5 years</li>
                                <li>A 52% increase in website traffic</li>
                            </ul>
                            <div class="button_box ">
                                <a href="#" class="btn_animation">
                                    <div class="rounded_arrow hidden"></div>
                                    <div class="btn_text">View project </div>
                                    <div class="rounded_arrow withouthover"></div>
                                </a>
                            </div>
                        </div>
                        <img src="<?php bloginfo('template_url');?>/images/cosmetic_img.jpg" alt="">
                    </div>

                    <div class="filter_box">
                        <div class="top_part">
                            <img src="<?php bloginfo('template_url');?>/images/magical_logo.svg" alt="">
                            <div class="btn_box">
                                <a href="#" class="btn_one">Dentist</a>
                            </div>
                            <ul>
                                <li>1149% growth in organic traffic in 33 months</li>
                                <li>84% high volume keywords ranking on page 1</li>
                            </ul>
                            <div class="button_box ">
                                <a href="#" class="btn_animation">
                                    <div class="rounded_arrow hidden"></div>
                                    <div class="btn_text">View project </div>
                                    <div class="rounded_arrow withouthover"></div>
                                </a>
                            </div>
                        </div>
                        <img src="<?php bloginfo('template_url');?>/images/dentist.jpg" alt="">
                    </div>

                    <div class="filter_box">
                        <div class="top_part">
                            <img src="<?php bloginfo('template_url');?>/images/wsc_logo.svg" alt="">
                            <div class="btn_box">
                                <a href="#" class="btn_one">Health</a>
                            </div>
                            <ul>
                                <li>900% increase in organic traffic<br>growth in 2.5 years</li>
                                <li>Ranking on page 1 for 74% of keywords</li>
                            </ul>
                            <div class="button_box ">
                                <a href="#" class="btn_animation">
                                    <div class="rounded_arrow hidden"></div>
                                    <div class="btn_text">View project </div>
                                    <div class="rounded_arrow withouthover"></div>
                                </a>
                            </div>
                        </div>
                        <img src="<?php bloginfo('template_url');?>/images/health.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- how we think start -->
    <div class="how_we_think  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="left_part">
                    <span class="small_title">Highlights</span>
                </div>
                <div class="right_part">
                    <div class="maxwidth">
                        <div class="relative-box" data-scroll>

                            <p class="gradient-text ">“Design thinking methodologies
                                help us challenge our frame of
                                help us challenge our frame of
                                mind to find out-of-the-box ideas
                                that will reshape businesses,
                                processes and services across
                                different industries”.</p>

                            <p class="gradient-text overlap_t color_light">“Design thinking methodologies
                                help us challenge our frame of
                                help us challenge our frame of
                                mind to find out-of-the-box ideas
                                that will reshape businesses,
                                processes and services across
                                different industries”.</p>
                        </div>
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
                    <div class="text_box">
                        <h5>These are some of the companies we’ve collaborated with in this space.</h5>
                        <h5>Maybe yours could be next?</h5>
                    </div>
                </div>

                <div class="circle _2">

                    <div class="swiper circleSwiper_text">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="logo_box"><img src="<?php bloginfo('template_url');?>/images/01.png" alt=""></div>
                            </div>
                            <div class="swiper-slide">
                                <div class="logo_box"><img src="<?php bloginfo('template_url');?>/images/02.png" alt=""></div>
                            </div>
                            <div class="swiper-slide">
                                <div class="logo_box"><img src="<?php bloginfo('template_url');?>/images/03.png" alt=""></div>
                            </div>
                            <div class="swiper-slide">
                                <div class="logo_box"><img src="<?php bloginfo('template_url');?>/images/04.png" alt=""></div>
                            </div>
                            <div class="swiper-slide">
                                <div class="logo_box"><img src="<?php bloginfo('template_url');?>/images/01.png" alt=""></div>
                            </div>
                            <div class="swiper-slide">
                                <div class="logo_box"><img src="<?php bloginfo('template_url');?>/images/02.png" alt=""></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- how we think end -->
    <div class="quary_sec  full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part" data-scroll>
                <div class="left_part circle ">
                    <div class="text_wrap">
                        <h2>Do you <br> have any <span class="line"></span> questions?</h2>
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
                    <img src="<?php bloginfo('template_url');?>/images/quary_person_img.png" alt="">
                </div>
                <div class="right_part circle">
                    <p>Founder<br>
                        @ rankmybusiness</p>
                    <h4>Krunal Shah</h4>
                    <div class="social">
                        <img src="<?php bloginfo('template_url');?>/images/linkedin.svg" alt="">
                    </div>
                    <div class="circle_bg_right">
                        <img src="<?php bloginfo('template_url');?>/images/right_halp_circle.svg" alt="">
                    </div>

                    <div class="button_box ">
                        <a href="#" class="btn_animation">
                            <div class="rounded_arrow hidden"></div>
                            <div class="btn_text">Reach out to us</div>
                            <div class="rounded_arrow withouthover"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- main content end -->
</div>

<?php endwhile; endif; ?>

<?php get_footer(); ?>