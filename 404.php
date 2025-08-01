<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
 */

get_header();
?>

<!-- main content start -->
<div class="main-content">
    <div class="error_section full_width" data-scroll-section>
        <div class="wrapper">
            <h1><?php echo get_field('error_title','option')?></h1>
            <img src="<?php echo get_field('error_image','option')?>" alt="404">
            <?php echo get_field('error_content','option')?>
            <div class="button_box">
                <?php 
                    $link = get_field('back_to_home_lonk','option');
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
<?php get_footer(); ?>