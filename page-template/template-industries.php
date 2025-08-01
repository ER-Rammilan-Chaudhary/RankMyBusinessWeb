<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
   Template name: Industries Page
 */

get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); 
	$featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full');
?>

<!-- main content start -->
<div class="main-content full_width industries ">

    <?php
    $title = get_field('title');
    $short_text = get_field('short_text');
    if($title || $short_text) :
    ?>
    <!-- banner_sec start -->
    <div class="banner_sec full_width" data-scroll-section>
        <div class="bg_circle" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="-1">
            <img src="<?php bloginfo('template_url');?>/images/industres_circle_bg.png" alt="">
        </div>
        <div class="wrapper">

            <div class="inner_part">
                <div class="text_box" data-scroll="">
                    <?php if($title) :?>
                    <h1 class="enter-y delay-6"><?php echo $title ;?></h1>
                    <?php endif; if($short_text):?>
                    <p class="enter-y delay-8"><?php echo $short_text; ?></p>
                        <?php endif;?>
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
    <?php endif; ?>

    <?php if(have_rows('industries_cards')): ?>
    <div class="industries_expert full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part">
                <?php while(have_rows('industries_cards')): the_row(); ?>
                <div class="card">
                    <img src="<?php echo get_sub_field('icon');?>" alt="<?php echo esc_html(get_sub_field('title'));?>">
                    <div class="text_box">
                        <h5><?php echo get_sub_field('title');?></h5>
                        <p><?php echo get_sub_field('text');?></p>
                        <a href="<?php echo get_sub_field('link');?>">Learn more <span class="btn_arrow"></span></a>
                    </div>
                </div>
                <?php endwhile;  ?>
            </div>
        </div>
    </div>
     <?php endif;  ?>


</div>
<!-- main content end -->

<?php endwhile; endif; ?>

<?php get_footer(); ?>