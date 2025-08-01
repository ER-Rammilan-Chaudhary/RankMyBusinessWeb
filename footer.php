<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
 */
?>



<!-- footer start -->
<footer class="footer full_width" data-scroll-section>
    <div class="footer_top">
        <div class="wrapper">
            <div class="inner_part full_width">
                <?php while( have_rows('left_text_group','option') ): the_row();
                $subtitle = get_sub_field('sub_title');
                $title = get_sub_field('title');
                ?>
                <div class="left_part">
                    <?php if($subtitle) :?>
                    <div class="top_title">
                        <span><?php echo $subtitle; ?></span>
                    </div>
                    <?php endif; if($title) :?>
                    <div class="relative-box" data-scroll="">
                        <h2 class="gradient-text"><?php echo $title; ?></h2>
                        <h2 class="gradient-text overlap_t"><?php echo $title; ?></h2>

                    </div>
                    <?php endif; ?>
                    <?php
                    $link = get_sub_field('link');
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
                <?php endwhile; ?>
                <?php while( have_rows('right_text_group' ,'option') ): the_row();
                    $subtitle = get_sub_field('sub_title');
                    $title = get_sub_field('title');
                    $image = get_sub_field('image');
                ?>
                <div class="right_part">
                    <div class="text_part">
                        <?php if($subtitle) :?>
                        <div class="top_title mobile_none">
                            <span><?php echo $subtitle; ?></span>
                        </div>
                        <?php endif; if($title):?>
                        <div class="relative-box" data-scroll="">
                            <h2 class="gradient-text"><?php echo $title; ?></h2>
                            <h2 class="gradient-text overlap_t"><?php echo $title; ?></h2>
                        </div>
                        <?php endif; ?>

                        <?php
                        $link = get_sub_field('link');
                        if( $link ):
                        $link_url = $link['url'];
                        $link_title = $link['title'];
                        $link_target = $link['target'] ? $link['target'] : '_self';
                        ?>
                        <a class="btn_animation black_btn" href="<?php echo esc_url( $link_url ); ?>"
                            target="<?php echo esc_attr( $link_target ); ?>">
                            <div class="rounded_arrow hidden"></div>
                            <div class="btn_text"><?php echo esc_html( $link_title ); ?></div>
                            <div class="rounded_arrow withouthover"></div>
                        </a>
                        <?php endif; ?>
                    </div>
                    <div class="img_part">
                        <?php if($subtitle) :?>
                        <div class="top_title desktop_none">
                            <span><?php echo $subtitle; ?></span>
                        </div>
                        <?php endif ;?>

                        <?php if( $image ):
                             $url = $image['url'];
                            $alt = $image['alt'];
                            ?>
                        <img src="<?php echo esc_url($url); ?>" alt="<?php echo esc_attr($alt); ?>">
                        <?php endif;?>
                    </div>

                </div>
                <?php endwhile; ?>
            </div>
            <?php
              $footerLogo = get_field('footer_logo','option');
            ?>
            <div class="link_box full_width">
                <div class="card _1">
                    <?php if($footerLogo) {?>
                    <a class="footer_logo" href="<?php echo get_option('home'); ?>/">
                        <img src="<?php echo $footerLogo; ?>" alt="<?php bloginfo('name'); ?>">
                    </a>
                    <?php } ?>
                </div>
                <div class="card _2">
                    <div class="main   border">
                        <p><strong><?php echo get_field('title_main','option');?></strong></p>
                        <?php wp_nav_menu( array( 'theme_location' => 'footerMain', 'container'  => false ) ); ?>
                    </div>
                    <div class="services  border">
                        <p><strong><?php echo get_field('title_services','option');?></strong></p>
                        <?php wp_nav_menu( array( 'theme_location' => 'servicesNav', 'container'  => false ) ); ?>
                    </div>
                    <div class="industries border">
                        <p><strong><?php echo get_field('title_industries_we_serve','option');?></strong></p>
                        <?php wp_nav_menu( array( 'theme_location' => 'industriesNav', 'container'  => false ) ); ?>
                    </div>

                </div>
                <div class="card _3">
                    <div class="rotate_star">
                        <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60"
                            viewBox="0 0 60 60">
                            <path id="svgexport-23"
                                d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                                fill="#fff" fill-rule="evenodd" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer_bottom full_width">
        <div class="wrapper">
            <div class="inner_part">
                <div class="left_part">
                    <div class="desktop_none">
                        <?php
                    $insta = get_field('instagram_url','option');
                    $facebook = get_field('facebook_url','option');
                    $linkedin = get_field('linkedin_url','option');
                    if($insta || $facebook || $linkedin) :
                    ?>
                        <ul class="social">
                            <?php if( $insta ) {?>
                            <li><a href="<?php echo $insta;?>" traget="_blank"><img
                                        src="<?php bloginfo('template_url');?>/images/insta.svg" alt=""></a></li>
                            <?php } if( $facebook ) {?>
                            <li><a href="<?php echo  $facebook;?>" traget="_blank"><img
                                        src="<?php bloginfo('template_url');?>/images/facebook.svg" alt=""></a>
                            </li>
                            <?php } if( $linkedin ) {?>
                            <li><a href="<?php echo  $linkedin;?>" traget="_blank"><img
                                        src="<?php bloginfo('template_url');?>/images/linkedin.svg" alt=""></a>
                            </li>
                            <?php } ?>
                        </ul>
                        <?php endif;?>
                    </div>

                    <?php wp_nav_menu( array( 'theme_location' => 'footerBottom', 'container'  => false ) ); ?>
                </div>
                <div class="right_part">
                    <?php echo get_field('crafted_by','option')?>
                    <div class="mobile_none">
                        <?php
                    $insta = get_field('instagram_url','option');
                    $facebook = get_field('facebook_url','option');
                    $linkedin = get_field('linkedin_url','option');
                    if($insta || $facebook || $linkedin) :
                    ?>
                        <ul class="social">
                            <?php if( $insta ) {?>
                            <li><a href="<?php echo $insta;?>" traget="_blank"><img
                                        src="<?php bloginfo('template_url');?>/images/insta.svg" alt=""></a></li>
                            <?php } if( $facebook ) {?>
                            <li><a href="<?php echo  $facebook;?>" traget="_blank"><img
                                        src="<?php bloginfo('template_url');?>/images/facebook.svg" alt=""></a>
                            </li>
                            <?php } if( $linkedin ) {?>
                            <li><a href="<?php echo  $linkedin;?>" traget="_blank"><img
                                        src="<?php bloginfo('template_url');?>/images/linkedin.svg" alt=""></a>
                            </li>
                            <?php } ?>
                        </ul>
                        <?php endif;?>
                    </div>

                </div>
            </div>
        </div>
    </div>

</footer>
<!-- footer end -->
<!-- top_arrow  -->
<div id="backToTop" class="top_arrow">
    <div class="inner_part">
        <svg width="14" height="18" viewBox="0 0 14 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_711_7856)">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M5.96517 17.959L5.96517 3.42L1.54517 8.013C1.17417 8.398 0.96317 7.966 0.57617 7.564C0.18917 7.162 -0.22383 6.942 0.14417 6.557L6.18417 0.279999C6.27448 0.188855 6.38241 0.11706 6.50137 0.0689847C6.62033 0.0209096 6.74784 -0.00243724 6.87612 0.000369725C7.0044 0.00317669 7.13076 0.0320788 7.2475 0.0853116C7.36425 0.138544 7.46893 0.214994 7.55517 0.310001L13.8552 6.86C14.2422 7.26 13.7462 7.56 13.4642 7.849C13.1822 8.138 12.8992 8.657 12.5132 8.255L7.90417 3.459L7.90417 18L5.96517 17.959Z"
                    fill="white" />
            </g>
            <defs>
                <clipPath id="clip0_711_7856">
                    <rect width="18" height="14" fill="white" transform="translate(0 18) rotate(-90)" />
                </clipPath>
            </defs>
        </svg>

    </div>
</div>



</div>
<!--content end!-->

<div class="popup_form">
    <div class="wrap_form">
        <div class="close">✖</div>
        <?php echo do_shortcode('[contact-form-7 id="fa62936" title="Popup Form"]');?>
    </div>
</div>

</section>
<!--layout end!-->

</section>
<!--wrapper end!-->
<?php wp_footer(); ?>
</body>

</html>