<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
 */

get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); 
	$featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'blog-single');
?>

<!-- main content start -->
<div class="main-content full_width">
    <!-- banner_sec start -->
    <div class="banner_sec blog_details full_width" data-scroll-section>
        <div class="wrapper" data-scroll="">
            <div class="inner_part full_width">
                <div class="left_part enter-y delay-2">
                    <h5><?php the_author(); ?></h5>
                    <p><?php echo get_field('small_sub_text');?></p>
                </div>
                <div class="right_part enter-y delay-2">
                    <h1><?php the_title();?></h1>
                    <p> <?php 
                            $categories = get_the_terms( get_the_ID(), 'category' );
                            if ( !empty($categories) && !is_wp_error($categories) ) {
                            $names = wp_list_pluck($categories, 'name');
                            echo implode(', ', $names);
                            }
                            ?></p>
                </div>
            </div>
            <div class="blog_image full_width enter-y delay-3">
                <?php if($featured_img_url) :?>
                <img src="<?php echo $featured_img_url; ?>" alt="<?php the_title();?>">
                <?php endif;?>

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

            <a href="<?php the_permalink(16); ?>" class="back_btn enter-y delay-4">
                <img src="<?php bloginfo('template_url');?>/images/go_to_back.svg" alt="">Back to blogs
            </a>

        </div>
    </div>
    <!-- banner_sec end -->

    <!-- text editor start -->
    <div class="text_editor full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width" data-scroll="">
                <div class="left_title enter-x-r delay-2">
                    <h5><?php echo get_the_date('M j, Y'); ?></h5>
                </div>
                <div class="right_content enter-x delay-2">
                    <div class="maxwidth">
                        <?php the_content();?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- text editor end -->

    <?php if(get_field('content_black_bg')):?>
    <!-- text editor start -->
    <div class="text_editor white_font black_bg full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width" data-scroll="">
                <div class="left_title enter-y delay-2"> </div>
                <div class="right_content enter-y delay-2">
                    <div class="maxwidth">
                        <?php echo get_field('content_black_bg');?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- text editor end -->
    <?php endif;?>

    <?php if(get_field('content_white_bg')):?>
    <!-- text editor start -->
    <div class="text_editor full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width" data-scroll="">
                <div class="left_title enter-y delay-2"> </div>
                <div class="right_content enter-y delay-2">
                    <div class="maxwidth">
                        <?php echo get_field('content_white_bg');?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- text editor end -->
     <?php endif;?>

     <?php while(have_rows('user_box')): the_row(); 
     if(get_sub_field('user_image') || gat_sub_field('short_content')):
     ?>
    <!-- text with user start -->
    <div class="text_with_user full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width" data-scroll="">
                <div class="img_bg">
                <img src="<?php bloginfo('template_url');?>/images/circle-half-circle-bg.png" alt="">
                </div>
                <div class="left_text enter-y delay-2">
                    <p><?php echo get_sub_field('short_content');?></p>
                </div>
                <div class="right_user">
                    <div class="user">
                    <?php
                    $image = get_sub_field('user_image');
                    if( $image ):
                        $url = $image['url'];
                        $alt = $image['alt'];
                        $size = 'user-image';
                        $thumb = $image['sizes'][ $size ];
                    ?>
                    <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($title); ?>">
                    <?php endif;?>

                    </div>
                    <div class="text enter-y delay-2">
                        <p><?php echo get_sub_field('sub_text');?></p>
                        <h4><?php echo get_sub_field('name');?></h4>
                        <p><?php if(get_sub_field('linkedin_url')):?>
                        <a href="<?php echo get_sub_field('linkedin_url');?>" target="_blank">
                            <img src="<?php bloginfo('template_url');?>/images/linkedin.svg" alt=""></a>
                          <?php endif?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- text with user end -->
     <?php endif; endwhile;  ?>

    <!-- more explore start -->
    <div class="more_explore blog_details white_font black_bg full_width" data-scroll-section>
        <div class="wrapper">
            <!-- <h2>More to explore</h2> -->
            <div class="inner_part full_width">
                <div class="left_part" data-scroll="">
                    <div class="rotate_star position_unset  enter-x-r delay-2">
                        <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60"
                            viewBox="0 0 60 60">
                            <path id="svgexport-23"
                                d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                                fill="#ffffff" fill-rule="evenodd" />
                        </svg>
                    </div>
                    <h2 class=" enter-x-r delay-3">Recent Posts</h2>
                </div>
                <div class="right_part">
                    <?php $args = array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 9 );
                    $loop = new WP_Query( $args );
                    while ( $loop->have_posts() ) : $loop->the_post();
                    ?>
                    <a href="<?php the_permalink(); ?>" class="explore_card full_width">
                        <div class="left">
                            <p>by <?php the_author(); ?> <br> <?php 
                            $categories = get_the_terms( get_the_ID(), 'category' );
                            if ( !empty($categories) && !is_wp_error($categories) ) {
                            $names = wp_list_pluck($categories, 'name');
                            echo implode(', ', $names);
                            }
                            ?></p>
                        </div>
                        <div class="mid">
                            <h4><?php the_title();?></h4>
                        </div>
                        <div class="right">
                            <p><?php echo get_the_date('M j, Y'); ?></p>
                            <div class="rounded_arrows arrow_btn_yellow scroll-next two">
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
                                        transform="translate(-9.359 -10.901)" fill="#282728" fill-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </a>
                    <?php endwhile; wp_reset_query(); ?>

                 

                </div>
            </div>
        </div>
    </div>
    <!-- more explore end -->

</div>
<!-- main content end -->

<?php endwhile; endif; ?>

<?php get_footer(); ?>