<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

    <!--Meta Viewport code for Responsive !-->
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="Content-Type" content="<?php bloginfo('html_type'); ?>; charset=<?php bloginfo('charset'); ?>" />

    <!-- Site Title !-->
    <title><?php wp_title('&laquo;', true, 'right'); ?> <?php bloginfo('name'); ?></title>
    <!-- <title><?php wp_title('&laquo;', true, 'right'); ?></title> -->

    <!-- Include Css !-->
    <link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>" type="text/css" media="screen" />
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>" />
    <?php if ( is_singular() ) wp_enqueue_script( 'comment-reply' ); ?>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <!-- wrapper start!-->
    <section id="wrapper" class="mm-page mm-slideout layout">

        <!-- layout start!-->
        <section id="layout">
            <?php if(is_page_template( 'page-template/template-services.php' ) || is_page_template( 'page-template/template-about.php' ) || is_page_template( 'page-template/template-contact.php' ) || is_page_template( 'page-template/template-case.php' )){
                 $headerClass =  'header_black';
            }
            else{
                $headerClass =  '';
            }
            ?>


            <!-- header start -->
            <header class="header full_width <?php echo $headerClass; ?>">
                <div class="wrapper">
                    <div class="outer_part full_width">
                        <div class="logo">
                            <a href="<?php echo get_option('home'); ?>/">
                                <div class="l_icon">
                                    <img src="<?php bloginfo('template_url');?>/images/logo-icon.svg" alt="icon">
                                </div>
                                <div class="l_text">
                                    <img src="<?php bloginfo('template_url');?>/images/logo-text.svg"
                                        alt="<?php bloginfo('name'); ?>">
                                </div>
                            </a>
                        </div>
                        <div class="right_part">
                            <div class="navigation">
                                <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container'  => false ) ); ?>
                            </div>
                            <div class="contact_bar">
                                <?php 
                                $link = get_field('free_seo_audit','option');
                                if( $link ): 
                                $link_url = $link['url'];
                                $link_title = $link['title'];
                                $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                                <a class="btn_black" href="<?php echo esc_url( $link_url ); ?>"
                                    target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
                                <?php endif; ?>

                                <?php 
                                $header_tel = get_field('tel','option');
                                $header_mail = get_field('mail','option');
                                if( $header_tel ||$header_mail ){
                                ?>

                                <div class="more_details">
                                    <?php if( $header_tel ) {?>
                                    <a class="tel"
                                        href="tel:<?php echo preg_replace('/\s+/', '', $header_tel); ?>"><?php echo $header_tel; ?></a>
                                    <?php }if($header_mail ) {?>
                                    <br>
                                    <a class="mail"
                                        href="mailto:<?php echo $header_mail; ?>"><?php echo $header_mail; ?></a>
                                    <?php } ?>

                                    <div class="mobile_menubar desktop_none">
                                        <div class="bar">
                                            <span></span>
                                            <span></span>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>


            </header>
            <div class="sticky-bar">
                <?php 
                $link = get_field('contact_sticky','option');
                if( $link ): 
                $link_url = $link['url'];
                $link_title = $link['title'];
                $link_target = $link['target'] ? $link['target'] : '_self';
                ?>
                <a class="btn_black" href="<?php echo esc_url( $link_url ); ?>"
                    target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
                <?php endif; ?>
                <div class="mobile_bar">
                    <div class="bar">
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
            <div class="slide-menu-section full_width">
                <div class="wrapper">

                    <div class="top_nav full_width">
                        <?php wp_nav_menu( array( 'theme_location' => 'slideNav', 'container'  => false ) ); ?>
                    </div>

                    <div class="bottom_bar full_width">
                        <div class="bottom_flex">
                            <div class="left">
                                <?php if(have_rows('header_bottom_link','option')): ?>
                                <ul>
                                    <?php while(have_rows('header_bottom_link','option')): the_row(); ?>
                                    <li>
                                        <?php 
                                        $link = get_sub_field('link');
                                        if( $link ): 
                                        $link_url = $link['url'];
                                        $link_title = $link['title'];
                                        $link_target = $link['target'] ? $link['target'] : '_self';
                                        ?>
                                        <a class="button" href="<?php echo esc_url( $link_url ); ?>"
                                            target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
                                        <?php endif; ?>
                                    </li>
                                    <?php endwhile;  ?>
                                </ul>
                                <?php endif;  ?>
                            </div>
                            <div class="right">
                                <?php 
                                $insta = get_field('instagram_url','option');
                                $facebook = get_field('facebook_url','option');
                                $linkedin = get_field('linkedin_url','option');
                                if($insta || $facebook || $linkedin) {
                                ?>
                                <p><?php _e('Follow us on:'); ?></p>
                                <div class="social">
                                    <ul>
                                        <?php if( $insta ) {?>
                                        <li><a href="<?php echo $insta;?>" traget="_blank"><img
                                                    src="<?php bloginfo('template_url');?>/images/insta.svg" alt=""></a>
                                        </li>
                                        <?php } if( $facebook ) {?>
                                        <li><a href="<?php echo  $facebook;?>" traget="_blank"><img
                                                    src="<?php bloginfo('template_url');?>/images/facebook.svg"
                                                    alt=""></a>
                                        </li>
                                        <?php } if( $linkedin ) {?>
                                        <li><a href="<?php echo  $linkedin;?>" traget="_blank"><img
                                                    src="<?php bloginfo('template_url');?>/images/linkedin.svg"
                                                    alt=""></a>
                                        </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mobile_menu_slide">
                <div class="inner_height">
                    <div class="wrapper">
                        <div class="text_wrap">
                            <div class="top_menu">
                                <?php wp_nav_menu( array( 'theme_location' => 'mobileMenu', 'container'  => false ) ); ?>
                            </div>
                            <div class="bottom_menu">
                                <?php 
                                $insta = get_field('instagram_url','option');
                                $facebook = get_field('facebook_url','option');
                                $linkedin = get_field('linkedin_url','option');
                                if($insta || $facebook || $linkedin) {
                                ?>
                                <div class="social">
                                    <ul>
                                        <?php if( $insta ) {?>
                                        <li><a href="<?php echo $insta;?>" traget="_blank"><img
                                                    src="<?php bloginfo('template_url');?>/images/insta-white.svg"
                                                    alt=""></a>
                                        </li>
                                        <?php } if( $facebook ) {?>
                                        <li><a href="<?php echo  $facebook;?>" traget="_blank"><img
                                                    src="<?php bloginfo('template_url');?>/images/facebook-white.svg"
                                                    alt=""></a>
                                        </li>
                                        <?php } if( $linkedin ) {?>
                                        <li><a href="<?php echo  $linkedin;?>" traget="_blank"><img
                                                    src="<?php bloginfo('template_url');?>/images/linkedin_white.svg"
                                                    alt=""></a>
                                        </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                                <?php } ?>
                                <div class="bottom_menu">
                                    <?php wp_nav_menu( array( 'theme_location' => 'footerBottom', 'container'  => false ) ); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- header end -->


            <!--  / content \ -->
            <div id="js-scroll" class=" o-scroll full_width" data-scroll-container="">