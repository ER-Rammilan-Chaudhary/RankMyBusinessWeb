<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
   Template name: About Us Page
 */

get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); 
	$featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full');
?>

<!-- main content start -->
<div class="main-content full_width about-us ">

  <?php
  $small_title_hero = get_field('small_title_hero');
  $hero_title = get_field('hero_title');
  $short_text_hero = get_field('short_text_hero');
  $hero_link = get_field('hero_link');
  if($hero_title || $short_text_hero ):
  ?>
  <!-- banner_sec start -->
  <div class="banner_sec black_bg about_us full_width" data-scroll-section>
    <div class="wrapper" data-scroll>
      <?php if($small_title_hero):?>
      <div class="sec_title enter-y"><?php echo $small_title_hero;?></div>
      <?php endif;?>
      <div class="inner_part">

        <div class="text_box" >
           <?php if($hero_title):?>
          <h1 class="enter-y delay-2"><?php echo $hero_title;?></h1>
          <?php endif;?>
          <?php if($short_text_hero):?>
          <p class="enter-y delay-3"><?php echo $short_text_hero;?></p>
            <?php endif;?>

          <div class="button_box enter-y delay-4">
              <?php 
              $link = get_field('hero_link');
              if( $link ): 
                  $link_url = $link['url'];
                  $link_title = $link['title'];
                  $link_target = $link['target'] ? $link['target'] : '_self';
                  ?>
                  <a class="btn_animation" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                    <span class="rounded_arrow hidden"></span>
                    <span class="btn_text"><?php echo esc_html( $link_title ); ?></span>
                    <span class="rounded_arrow withouthover"></span>
                  </a>
              <?php endif; ?>

          </div>

          <div class="rotate_star">
            <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
              <path id="svgexport-23"
                d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
                fill="#FFFF05" fill-rule="evenodd" />
            </svg>
          </div>

        </div>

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
    </div>

    <div class="top_img" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="-1">
      <img src="<?php bloginfo('template_url');?>/images/top_img.png" alt="">
    </div>
  </div>
  <!-- banner_sec end -->
  <?php endif; ?>

  <?php
  $small_title_principles = get_field('small_title_principles');
  $principles_cards = get_field('principles_cards');
  if($small_title_principles || $principles_cards ):
  ?>
  <!-- principles_sec start -->
  <div class="principles_sec full_width" data-scroll-section>
    <div class="wrapper">
      <div class="top_title">
        <?php if($small_title_principles):?>
        <p><?php echo $small_title_principles;?></p>
        <?php endif; ?>
      </div>
      <?php if(have_rows('principles_cards')): ?>
      <div class="inner_part">
        <?php $i=1; while(have_rows('principles_cards')): the_row(); ?>
        <div class="card">
          <div class="innertext">
            <h2> <span><?php echo sprintf("%02d", $i); ?></span></h2>
            <h3><?php echo get_sub_field('title');?></h3>
            <p><?php echo get_sub_field('text');?></p>
          </div>
        </div>
        <?php $i++; endwhile;  ?>
      </div>
      <?php endif;  ?>
    </div>
  </div>
  <!-- principles_sec end -->
  <?php endif; ?>

  <?php
  $leadership_title = get_field('leadership_title');
  $team_title = get_field('team_title');
  $short_text_team = get_field('short_text_team');
  $user_info_cards = get_field('user_info_cards');
  if($leadership_title || $team_title || $user_info_cards ):
  ?>
  <!-- innovative_result  start -->
  <div class="innovative_result two black_bg white_font full_width" data-scroll-section>
    <div class="inner_part full_width">
      <div class="scroll_moving_text">
        <div class="wrapper">
          <?php if($leadership_title):?>
          <div class="top_text" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="1">
            <h2><?php echo $leadership_title;?></h2>
          </div>
          <?php endif; if($team_title):?>
          <div class="bottom_text" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="-1">
            <h2><?php echo $team_title; ?></h2>
          </div>
          <?php endif;?>
        </div>
      </div>
      <div class="bottom_content" data-scroll="">
        <?php if($short_text_team):?>
        <p class="small_title enter-x-r delay-2"><?php echo $short_text_team; ?></p>
        <?php endif;?>
        <div class="rotate_star position_unset enter-x-r delay-3">
          <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
            <path id="svgexport-23"
              d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
              fill="#ffffff" fill-rule="evenodd" />
          </svg>
        </div>
      </div>

      <div class="wrapper">
        <?php if(have_rows('user_info_cards')): ?>
        <div class="swiper_slider full_width slider_arrow ">
          <div class="swiper person_img_slider  ">
            <div class="swiper-wrapper">
              <?php while(have_rows('user_info_cards')): the_row(); ?>
              <div class="swiper-slide">
                <div class="slide-content">
                  <div class="icon">
                    <?php
                    $image = get_sub_field('user_image');
                    if( $image ):
                    $size = 'user-image';
                    $thumb = $image['sizes'][ $size ];
                    ?>
                    <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_sub_field('title')); ?>">
                    <?php endif;?>
                  </div>
                  <div class="text-content">
                    <h3><?php echo get_sub_field('title');?></h3>
                    <p><?php echo get_sub_field('position');?></p>
                    <div class="social_acount">
                      <ul>
                        <?php if(get_sub_field('linkedin_url')) :?>
                        <li><a href="<?php echo get_sub_field('linkedin_url');?>" target="_blank"><img src="<?php bloginfo('template_url');?>/images/linkedin_white.svg"
                              alt=""></a>
                        </li>
                        <?php endif; if(get_sub_field('instagram_url')) :?>
                        <li><a href="<?php echo get_sub_field('instagram_url');?>" target="_blank"><img src="<?php bloginfo('template_url');?>/images/insta-white.svg" alt=""></a>
                        </li>
                        <?php endif; if(get_sub_field('facbook_url')) :?>
                        <li><a href="<?php echo get_sub_field('facbook_url');?>" target="_blank"><img src="<?php bloginfo('template_url');?>/images/facebook-white.svg"
                              alt=""></a>
                        </li>
                        <?php endif;?>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
             <?php endwhile;  ?>
            </div>
            <div class="swiper_arrow">
              <div class="swiper-button-prev person-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="18.97" height="16" viewBox="0 0 18.97 16" version="1.1"
                  xmlns:xlink="http://www.w3.org/1999/xlink" transform="matrix(-1,0,0,1,0,0)">
                  <path id="Union_1" data-name="Union 1"
                    d="M12.9,15.78a.78.78,0,0,1,0-1.063l5.682-5.981H2.676a.7.7,0,0,1-.645-.752.7.7,0,0,1,.645-.752H18.547L12.9,1.283a.78.78,0,0,1,0-1.063.689.689,0,0,1,1.01,0l6.735,7.09a.77.77,0,0,1,.359.66.785.785,0,0,1-.085.387.73.73,0,0,1-.18.233L13.906,15.78a.688.688,0,0,1-1.01,0Z"
                    transform="translate(-2.03 0)" fill="#2d2c2d"></path>
                </svg>

              </div>
              <div class="swiper-button-next person-next">
                <svg xmlns="http://www.w3.org/2000/svg" width="18.97" height="16" viewBox="0 0 18.97 16">
                  <path id="Union_1" data-name="Union 1"
                    d="M12.9,15.78a.78.78,0,0,1,0-1.063l5.682-5.981H2.676a.7.7,0,0,1-.645-.752.7.7,0,0,1,.645-.752H18.547L12.9,1.283a.78.78,0,0,1,0-1.063.689.689,0,0,1,1.01,0l6.735,7.09a.77.77,0,0,1,.359.66.785.785,0,0,1-.085.387.73.73,0,0,1-.18.233L13.906,15.78a.688.688,0,0,1-1.01,0Z"
                    transform="translate(-2.03 0)" fill="#2d2c2d" />
                </svg>
              </div>
            </div>
          </div>
        </div>
        <?php endif;  ?>
      </div>

    </div>
  </div>
  <!--  innovative_result  end -->
  <?php endif; ?>

  <?php
  $small_title_why_us = get_field('small_title_why_us');
  $left_title_why_us = get_field('left_title_why_us');
  $right_content_whyus = get_field('right_content_whyus');
  if($left_title_why_us || $right_content_whyus ):
  ?>
  <!-- why_work_sec start -->
  <div class="why_work_sec full_width" data-scroll-section>
    <div class="wrapper">
      <div class="inner_part">
        <div class="left_circle_bg">
          <img src="<?php bloginfo('template_url');?>/images/why_work_circle_img.svg" alt="">
        </div>
        <div class="left_part">
          <?php if($small_title_why_us): ?>
          <div class="small_title"><?php echo $small_title_why_us; ?></div>
          <?php endif; if($left_title_why_us):?>
          <h2><?php echo $left_title_why_us; ?></h2>
            <?php endif; ?>
        </div>
        <div class="right_part">
          <?php  if($right_content_whyus):?>
          <?php echo $right_content_whyus; ?>
            <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <!-- why_work_sec  end -->
  <?php endif; ?>

  <?php
  $title_our_people = get_field('title_our_people');
  $short_text_our_people = get_field('short_text_our_people');
  $our_peoples = get_field('our_peoples');
  if($short_text_our_people || $title_our_people ):
  ?>
  <!-- What truly start -->
  <div class="what_truly_dection full_width" data-scroll-section>
    <div class="wrapper">

      <div class="text_wrap">
        <?php if($title_our_people) :?>
        <h2><?php echo $title_our_people; ?></h2>
        <?php endif; if($title_our_people) :?>
        <p><?php echo $short_text_our_people;?></p>
          <?php endif?>
      </div>

    </div>
    <?php if(have_rows('our_peoples')): ?>
    <div class="floating-images">
      <?php while(have_rows('our_peoples')): the_row(); ?>
      <?php 
      $image = get_sub_field('image');
      if( !empty( $image ) ): ?>
      <img class="floating-img" src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
      <?php endif; ?>
      <?php endwhile;  ?>
    </div>
     <?php endif;  ?>
  </div>
  <!-- What truly end -->
  <?php endif; ?>

  <?php
  $small_title_we_offer = get_field('small_title_we_offer');
  $testimonial_slide = get_field('testimonial_slide');
  if($small_title_we_offer || $testimonial_slide ):
  ?>
  <!-- how_we_think start -->
  <div class="how_we_think  review_slider  full_width" data-scroll-section>
    <div class="wrapper">
      <div class="inner_part full_width">
        <div class="left_part">
         <?php if($small_title_we_offer) :?>
          <span class="small_title"><?php echo $small_title_we_offer; ?></span>
          <?php endif; ?>
        </div>
         <?php if(have_rows('testimonial_slide')): ?>
        <div class="right_part slider_arrow ">
          <div class="swiper-container   reviews_slider full_width">
            <div class="swiper-wrapper">
               <?php while(have_rows('testimonial_slide')): the_row(); ?>
              <div class="swiper-slide">
                <h2><?php echo get_sub_field('text');?></h2>
                <div class="reviewer_person">
                  <div class="icon">
                    <?php
                    $image = get_sub_field('user_image');
                    if( $image ):
                    $size = 'user-image';
                    $thumb = $image['sizes'][ $size ];
                    ?>
                    <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_sub_field('title')); ?>">
                    <?php endif;?>
                  </div>
                  <div class="review-box ">
                    <div class="right"><i><?php echo get_sub_field('star');?></i></div>
                    <h6><?php echo get_sub_field('name');?></h6>
                    <p><?php echo get_sub_field('position');?></p>
                  </div>
                </div>
              </div>
             <?php endwhile;  ?>
            </div>
          </div>
          <div class="swiper_arrow">
            <div class="swiper-button-prev review-prev" style="background: #282728;">
              <svg xmlns="http://www.w3.org/2000/svg" width="18.97" height="16" viewBox="0 0 18.97 16" version="1.1"
                xmlns:xlink="http://www.w3.org/1999/xlink" transform="matrix(-1,0,0,1,0,0)">
                <path id="Union_1" data-name="Union 1"
                  d="M12.9,15.78a.78.78,0,0,1,0-1.063l5.682-5.981H2.676a.7.7,0,0,1-.645-.752.7.7,0,0,1,.645-.752H18.547L12.9,1.283a.78.78,0,0,1,0-1.063.689.689,0,0,1,1.01,0l6.735,7.09a.77.77,0,0,1,.359.66.785.785,0,0,1-.085.387.73.73,0,0,1-.18.233L13.906,15.78a.688.688,0,0,1-1.01,0Z"
                  transform="translate(-2.03 0)" fill="#fff"></path>
              </svg>

            </div>
            <div class="swiper-button-next review-next" style="background: #282728;">
              <svg xmlns="http://www.w3.org/2000/svg" width="18.97" height="16" viewBox="0 0 18.97 16">
                <path id="Union_1" data-name="Union 1"
                  d="M12.9,15.78a.78.78,0,0,1,0-1.063l5.682-5.981H2.676a.7.7,0,0,1-.645-.752.7.7,0,0,1,.645-.752H18.547L12.9,1.283a.78.78,0,0,1,0-1.063.689.689,0,0,1,1.01,0l6.735,7.09a.77.77,0,0,1,.359.66.785.785,0,0,1-.085.387.73.73,0,0,1-.18.233L13.906,15.78a.688.688,0,0,1-1.01,0Z"
                  transform="translate(-2.03 0)" fill="#fff" />
              </svg>
            </div>
          </div>
        </div>
        <?php endif;  ?>
      </div>
    </div>
    <div class="bg_circle" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="-1">
      <img src="<?php bloginfo('template_url');?>/images/industres_circle_bg.png" alt="">
    </div>
  </div>
  <!-- how_we_think end -->
  <?php endif; ?>

  <?php
  $left_title_partner = get_field('left_title_partner');
  $partner_logo = get_field('partner_logo');
  if($left_title_partner || $partner_logo ):
  ?>
  <!-- how we think start -->
  <div class="how_we_think  two_card_slider  full_width" data-scroll-section>
    <div class="wrapper">
      <div class="circle_sec full_width">
        <div class="circle _1">
          <div class="text_box">
            <?php if($left_title_partner ): ?>
            <h5><?php echo $left_title_partner; ?></h5>
              <?php endif; ?>
          </div>
        </div>

        <div class="circle _2">
          <?php if(have_rows('partner_logo')): ?>
          <div class="swiper circleSwiper_text">
            <div class="swiper-wrapper">
              <?php while(have_rows('partner_logo')): the_row(); ?>
              <div class="swiper-slide">
                <div class="logo_box"><img src="<?php echo get_sub_field('logo');?>" alt="logo">
                </div>
              </div>
              <?php endwhile;  ?>
            </div>
          </div>
          <?php endif;  ?>
        </div>
      </div>
    </div>
  </div>
  <!-- how we think end -->
  <?php endif; ?>

  <?php
  $small_title_services = get_field('small_title_services');
  $title_services = get_field('title_services');
  $link_services = get_field('link_services');
  if($small_title_services || $title_services ):
  ?>
  <!-- how we think start -->
  <div class="how_we_think update black_bg full_width" data-scroll-section>
    <div class="wrapper">
      <div class="inner_part full_width">
        <div class="left_part">
          <?php if($small_title_services) : ?>
          <span class="small_title"><?php echo $small_title_services; ?></span>
          <?php endif;?>
        </div>
        <div class="right_part">
          <div class="maxwidth">
            <div class="relative-box" data-scroll>
              <?php if($title_services) : ?>
              <h2><?php echo $title_services; ?></h2>
               <?php endif;?>
            </div>
          </div>
          <div class="button_box">
              <?php 
              $link = get_field('link_services');
              if( $link ): 
                  $link_url = $link['url'];
                  $link_title = $link['title'];
                  $link_target = $link['target'] ? $link['target'] : '_self';
                  ?>
                  <a class="btn_animation" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                    <span class="rounded_arrow hidden"></span>
                    <span class="btn_text"><?php echo esc_html( $link_title ); ?></span>
                    <span class="rounded_arrow withouthover"></span>
                  </a>
              <?php endif; ?>

          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- how we think end -->
  <?php endif; ?>

</div>
<!-- main content end -->


<?php endwhile; endif; ?>

<?php get_footer(); ?>