<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
 */

get_header(); ?>


<!-- main content start -->
<main class="main-content search_page">
    <!-- banner start -->
    <div class="banner">
    <img src="<?php bloginfo('template_url'); ?>/images/banner-1.jpg" alt="">
    </div>
    <!-- banner end -->

    <!-- content section start -->
    <div class="title_section full_width">
        <div class="wrapper">
            <div class="inner_text full_width">
            <h1>Search : <?php echo get_search_query(); ?></h1>
            </div>
        </div>
    </div>
    <!-- content section start -->

          <!-- blog section start -->
          <div class="blog_section full_width">
                <!-- pagination  -->
                <div class="pagination">
                    <?php wp_pagenavi(); ?>
                </div>
                <div class="outer_blog_section full_width">
                <?php if (have_posts()) : ?>
                     <?php while (have_posts()) : the_post(); ?>
                    <div class="blog_card full_width">
                        <div class="wrapper">
                            <div class="inner_content full_width">
                                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a> </h2>
                                <a href="<?php the_permalink(); ?>" class="image full_width">
                                <?php the_post_thumbnail(); ?>
                                </a>
                                <div class="content">
                                <p><?php the_excerpt(); ?></p>
                                    <div class="btn_box">
                                        <a href="<?php the_permalink(); ?>" class="btn_two">lees meer ></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>

                    <?php else : ?>
                        <div class="blog_card full_width">
                        <div class="wrapper">
                            <div class="inner_content full_width">
                    <h2 class="center">Not Found</h2>
                    <p class="center">Sorry, but you are looking for something that isn't here.</p>
                    </div>
                    </div>
                    </div>
                    <?php endif; ?>
                </div>
                <!-- pagination  -->
                <div class="pagination bottom">
                <?php wp_pagenavi(); ?>
                </div>
            </div>
            <!-- blog section end -->





 
</main>
 

 

<?php get_footer(); ?>