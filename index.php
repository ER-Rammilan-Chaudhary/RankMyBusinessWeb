<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
 */

get_header(); ?>


<!-- main content start -->
<div class="main-content full_width">
    <?php
    $blog_sub_title = get_field('blog_sub_title', 'option');
    $blog_title = get_field('blog_title', 'option');
    $blog_shor_text = get_field('blog_shor_text', 'option');
    if($blog_sub_title || $blog_title || $blog_shor_text):
    ?>
    <!-- banner_sec start -->
    <div class="banner_sec full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="img_bg" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="1">
                    <img src="<?php bloginfo('template_url');?>/images/hero-lines.png" alt="">
                </div>
                <div class="text_box" data-scroll="">
                    <?php if($blog_sub_title):?>
                    <h6 class="small_title enter-y delay-2"><?php echo $blog_sub_title; ?></h6>
                     <?php endif; if($blog_title):?>
                    <h1 class="enter-y delay-3"><?php echo $blog_title; ?></h1>
                         <?php endif; if($blog_shor_text):?>
                    <p class="enter-y delay-4"><?php echo $blog_shor_text; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- banner_sec end -->
     <?php endif;?>

    <?php
    $featured_posts = get_field('select_banner_post','option');
    if( $featured_posts ):
    foreach( $featured_posts as $post ):
    setup_postdata($post); ?>
    
    <!-- blog section start -->
    <div class="blog_section full_width" data-scroll-section>
        <a href="<?php the_permalink(); ?>" class="blog_card_link full_width">
            <div class="wrapper">
                <div class="blog_card full_width" data-scroll="">
                    <div class="left_part">
                        <ul class="enter-y">
                            <li>By <?php the_author(); ?></li>
                            <li>
                            <?php 
                            $categories = get_the_terms( get_the_ID(), 'category' );
                            if ( !empty($categories) && !is_wp_error($categories) ) {
                            $names = wp_list_pluck($categories, 'name');
                            echo implode(', ', $names);
                            }
                            ?>
                            </li>
                            <li><?php echo get_the_date('M j, Y'); ?></li>
                        </ul>
                        <h3 class="enter-y delay-3"><?php the_title();?></h3>
                        <div class="button_box enter-y delay-4">
                            <span class="btn_animation black_btn gray_btn">
                                <div class="rounded_arrow hidden"></div>
                                <div class="btn_text">Read article</div>
                                <div class="rounded_arrow withouthover"></div>
                            </span>
                        </div>
                    </div>
                    <div class="right_part enter-y delay-5">
                        <?php the_post_thumbnail('blog-large'); ?>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <!-- blog section end -->
    <?php endforeach;  wp_reset_postdata(); endif; ?>

    
    <?php
    $featured_posts_two = get_field('featured_blogs','option');
    if( $featured_posts_two ):
     ?>
    
    <!-- blog section start -->
    <div class="featured_blog full_width" data-scroll-section>
        <div class="wrapper">
            <div class="top_content full_width" data-scroll="">
                <div class="img_bg" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="1">
                    <img src="<?php bloginfo('template_url');?>/images/hero-lines.png" alt="">
                </div>
                <div class="rotate_star position_unset enter-x-r delay-2">
                    <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
                        <path id="svgexport-23"
                            d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                            fill="#282728" fill-rule="evenodd" />
                    </svg>
                </div>
                <h2 class=" enter-x-r delay-5">Featured Blogs</h2>
            </div>
            <div class="inner_part full_width">
                <?php foreach( $featured_posts_two as $post ): setup_postdata($post);?>
                <a href="<?php the_permalink(); ?>" class="blog_card blog_card_link full_width">
                    <div class="left_part">
                        <ul>
                            <li>By <?php the_author(); ?></li>
                            <li><?php 
                            $categories = get_the_terms( get_the_ID(), 'category' );
                            if ( !empty($categories) && !is_wp_error($categories) ) {
                            $names = wp_list_pluck($categories, 'name');
                            echo implode(', ', $names);
                            }
                            ?></li>
                            <li><?php echo get_the_date('M j, Y'); ?></li>
                        </ul>
                        <h3><?php the_title();?></h3>
                        <div class="button_box">
                            <span class="btn_animation black_btn gray_btn">
                                <div class="rounded_arrow hidden"></div>
                                <div class="btn_text">Read article</div>
                                <div class="rounded_arrow withouthover"></div>
                            </span>
                        </div>
                    </div>
                    <div class="right_part">
                        <div class="scrollimage" data-scroll="" data-scroll-speed="-2">
                            <?php the_post_thumbnail('blog-single'); ?>
                            </div>
                    </div>
                </a>
                <?php endforeach;  ?>
            </div>
        </div>
    </div>
    <!-- blog section end -->
   <?php wp_reset_postdata(); endif; ?>
    <!-- more explore start -->
    <div class="more_explore full_width" data-scroll-section>
        <div class="wrapper">
            <h2>More to explore</h2>
            <div class="inner_part full_width">
                <div class="left_part">
                    <div class="filter full_width">
                        <h4>Categories</h4>

                        <div class="filter_option full_width">
                            <div id="filters-post">
                                <div class="checkbox_group full_width">
                                <input class="post-filter"  type="checkbox" id="view-all" value="all" checked >
                                <label for="view-all">View all</label>
                                </div>
                        <?php
                        $cases = get_terms(array(
                        'taxonomy' => 'category',
                        'hide_empty' => false,
                        ));
                        ?>
                            <?php foreach ($cases as $term): ?>
                            <div class="checkbox_group full_width">
                                <input class="post-filter" type="checkbox" id="<?php echo $term->slug; ?>" value="<?php echo $term->slug; ?>">
                                <label for="<?php echo $term->slug; ?>"><?php echo $term->name; ?></label>
                            </div>
                            <?php endforeach; ?>
                            </div>
                            
                        </div>



                    </div>
                </div>
                <div class="right_part" id="post-results">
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
                                        transform="translate(-9.359 -10.901)" fill="#fff" fill-rule="evenodd" />
                                </svg>

                                <svg class="arrow_hover" xmlns="http://www.w3.org/2000/svg" width="18" height="14"
                                    viewBox="0 0 18 14">
                                    <path id="Path_53" data-name="Path 53"
                                        d="M9.4,16.866H23.939l-4.593-4.42c-.385-.371.047-.582.449-.969s.622-.8,1.007-.432l6.277,6.04a.945.945,0,0,1-.03,1.371l-6.55,6.3c-.4.387-.7-.109-.989-.391s-.808-.565-.406-.951L23.9,18.805H9.359Z"
                                        transform="translate(-9.359 -10.901)" fill="#fff" fill-rule="evenodd" />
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


<?php get_footer(); ?>