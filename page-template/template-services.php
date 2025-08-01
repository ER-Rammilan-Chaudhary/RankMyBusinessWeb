<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
   Template name: Services Page
 */

get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); 
	$featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full');
?>

<!-- main content start -->

<div class="main-content full_width ">
    <?php 
    $sub_title_service = get_field('sub_title_service');
    $title_services = get_field('title_services');
    $services_cards = get_field('services_cards');
    if($sub_title_service || $title_services || $services_cards):
    ?>
    <!-- service_sec start -->
    <div class="service_sec full_width" data-scroll-section>
        <div class="wrapper">
            <div class="top_title" data-scroll="">
                <h1><span class="enter-y"><?php echo $sub_title_service ?: ''; ?></span><br><span class="enter-y delay-2"><?php echo $title_services ?: ''; ?></span></h1>
            </div>
            <div class="inner_part" data-scroll="">
                <div class="left_part enter-y delay-9">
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
                <?php if(have_rows('services_cards')): ?>
               <div class="right_part enter-y delay-7">
                    <?php 
                    $services = get_field('services_cards');
                    if ($services):
                        $count = count($services);
                        $half = ceil($count / 2);

                        // Split into two halves
                        $first_half = array_slice($services, 0, $half);
                        $second_half = array_slice($services, $half);

                        function render_cards($cards) {
                        foreach ($cards as $card):
                            ?>
                            <div class="card">
                            <h3><?php echo esc_html($card['title']); ?></h3>
                            <p><?php echo esc_html($card['text']); ?></p>
                            <ul>
                                <?php if (!empty($card['link_list'])):
                                foreach ($card['link_list'] as $list_item):
                                    $link = $list_item['link'];
                                    if ($link):
                                    $url = $link['url'];
                                    $title = $link['title'];
                                    $target = $link['target'] ?? '_self'; ?>
                                    <li>
                                        <a href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>">
                                        <?php echo esc_html($title); ?>
                                        </a>
                                    </li>
                                    <?php endif;
                                endforeach;
                                endif; ?>
                            </ul>
                            <div class="button_box">
                                <?php 
                                $link = $card['link'];
                                if ($link): 
                                $url = $link['url'];
                                $title = $link['title'];
                                $target = $link['target'] ?? '_self'; ?>
                                <a class="btn_animation black_btn gray_btn" href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>">
                                    <div class="rounded_arrow hidden"></div>
                                    <div class="btn_text"><?php echo esc_html($title); ?></div>
                                    <div class="rounded_arrow withouthover"></div>
                                </a>
                                <?php endif; ?>
                            </div>
                            </div>
                            <?php
                        endforeach;
                        }
                    ?>

                    <div class="card_box mt">
                        <?php render_cards($first_half); ?>
                    </div>

                    <div class="card_box">
                        <?php render_cards($second_half); ?>
                    </div>
                    <?php endif; ?>
                    </div>

                <?php endif;  ?>
            </div>
        </div>
        <div class="top_img " data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="-1">
            <img src="<?php bloginfo('template_url');?>/images/top_img.png" alt="">
        </div>
        <div class="bottom_img" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="1">
            <img src="<?php bloginfo('template_url');?>/images/bottom_img.png" alt="">
        </div>
    </div>
    <!-- service_sec end -->
     <?php endif;?>

    <?php 
    $sub_title_comprehensive = get_field('sub_title_comprehensive');
    $title_comprehensive = get_field('title_comprehensive');
    $text_comprehensive = get_field('text_comprehensive');
    if($sub_title_comprehensive || $title_comprehensive || $link_comprehensive):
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
                        <path id="svgexport-23"
                            d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                            fill="#282728" fill-rule="evenodd" />
                    </svg>
                </div>

                <div class="left_part">
                    <span class="small_title"><?php echo $sub_title_comprehensive ?: ''; ?></span>
                </div>
                <div class="right_part">
                    <div class="maxwidth">
                        <?php if($title_comprehensive):?>
                        <div class="relative-box" data-scroll>
                            <h2 class="gradient-text"><?php echo $title_comprehensive ;?></h2>
                            <h2 class="gradient-text overlap_t"><?php echo $title_comprehensive;?></h2>
                        </div>
                        <?php endif; if($text_comprehensive):?>
                        <div class="relative-box" data-scroll>
                            <p class="gradient-text "><?php echo $text_comprehensive;?></p>
                            <p class="gradient-text overlap_t color_light"><?php echo $text_comprehensive;?></p>
                        </div>
                         <?php endif; ?>

                    </div>
                    <div class="button_box">
                        <?php 
                        $link = get_field('link_comprehensive');
                        if( $link ): 
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                            <a class="btn_animation black_btn" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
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
    $sub_title_why = get_field('sub_title_why');
    $text_why = get_field('text_why');
    $_why_choose_cards = get_field('_why_choose_cards');
    if($sub_title_why || $text_why || $_why_choose_cards):
    ?>
    <!-- why choose us start -->
    <div class="how_we_think two full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part full_width">
                <div class="rotate_star">
                    <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
                        <path id="svgexport-23"
                            d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                            fill="#FFFF05" fill-rule="evenodd" />
                    </svg>
                </div>
                <div class="left_part">
                    <span class="small_title"><?php echo  $sub_title_why ?: ''; ?></span>
                </div>
                <div class="right_part">
                    <div class="maxwidth">
                        <?php if($text_why) :?>
                        <div class="relative-box" data-scroll="">
                            <p class="gradient-text"><?php echo $text_why;?></p>
                            <p class="gradient-text overlap_t"><?php echo $text_why;?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php if(have_rows('_why_choose_cards')): ?>
            <div class="icon_with_text_cardblock full_width" data-scroll="">
                <?php while(have_rows('_why_choose_cards')): the_row(); ?>
                <div class="card enter-y">
                    <div class="icon">
                        <img src="<?php echo get_sub_field('icon');?>" alt="<?php echo esc_html(get_sub_field('title'));?>">
                    </div>
                    <div class="text">
                        <h3><?php echo get_sub_field('title');?></h3>
                        <p><?php echo get_sub_field('text');?></p>
                    </div>
                </div>
                <?php endwhile;  ?>

            </div>
            <?php endif;  ?>

            <div class="yellow_gradient_image">
                <img src="<?php bloginfo('template_url');?>/images/yellow-gradient.png" alt="">
            </div>
        </div>
    </div>
    <!-- why choose us end -->
    <?php endif;?>

    <?php 
    $title_happen = get_field('title_happen');
    $text_happen = get_field('text_happen');
    $link_happen = get_field('link_happen');
    if($title_happen || $text_happen || $link_happen):
    ?>
    <!-- business_sec start -->
    <div class="business_sec full_width" data-scroll-section>
        <div class="wrapper">
            <div class="inner_part" data-scroll="">
                <?php if( $title_happen):?>
                <div class="top_title enter-y delay-1">
                    <h2><?php echo  $title_happen; ?></h2>
                </div>
                <?php endif;?>
                <div class="text_box enter-y delay-2">
                    <?php if($text_happen) :?>
                    <p><?php echo  $text_happen; ?></p>
                    <?php endif;?>
                    <div class="button_box enter-y delay-3">
                        <?php 
                        $link = get_field('link_happen');
                        if( $link ): 
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                            <a class="btn_animation  black_btn gray_btn" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                                <div class="rounded_arrow hidden"></div>
                                <div class="btn_text"><?php echo esc_html( $link_title ); ?></div>
                                <div class="rounded_arrow withouthover"></div>
                            </a>
                        <?php endif; ?>

                    </div>
                   
                </div>
                <div class="right_img " data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="-1">
                    <img src="<?php bloginfo('template_url');?>/images/right_img.png" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- business_sec end -->
     <?php endif;?>
</div>
<!-- main content end -->

<?php endwhile; endif; ?>

<?php get_footer(); ?>