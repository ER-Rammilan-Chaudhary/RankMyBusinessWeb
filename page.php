<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
 */

get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); 
	   $featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full');
?>

<!-- main content start -->
<div class="main-content full_width">


	   
    <!-- text editor start -->
    <div class="text_editor full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width" data-scroll="">
               
                <div class="full_width enter-y delay-2">
                    <div class="maxwidth">
                        <?php the_content();?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- text editor end -->



    



</div>
<!-- main content end -->

<?php endwhile; endif; ?>

<?php get_footer(); ?>