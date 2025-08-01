<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
   Template name: Industries Details Page
 */

get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); 
	$featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full');
?>

<!-- main content start -->
<div class="main-content full_width ">



  <?php 
    $hero_title = get_field('hero_title');
    $short_text_hero = get_field('short_text_hero');
    $service_form = get_field('service_form');
    if($hero_title || $short_text_hero || $service_form  ):
    ?>
  <!-- banner_sec start -->
  <div class="banner_sec full_width " data-scroll-section>
    <div class="wrapper">
      <a href="<?php the_permalink(20); ?>" class="back_btn">
        <img src="<?php bloginfo('template_url');?>/images/go_to_back.svg" alt="">Back to services
      </a>
      <div class="inner_part">
        <div class="text_box" data-scroll>
          <?php if($hero_title) :?>
          <h1 class="enter-y delay-1"><?php echo $hero_title; ?></h1>
          <?php endif; if($short_text_hero) :?>
          <h3 class="enter-y delay-3"><?php echo $short_text_hero; ?></h3>
          <?php endif; 
                        if($service_form):
                        echo do_shortcode($service_form);
                        endif;
                    ?>
        </div>
        <div class="rotate_star">
          <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
            <path id="svgexport-23"
              d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
              fill="#282728" fill-rule="evenodd" />
          </svg>
        </div>

      </div>
      <?php if(have_rows('hero_icon_cards')): ?>
      <div class="bottom-icons" data-scroll>

        <?php while(have_rows('hero_icon_cards')): the_row(); ?>
        <div class="icon-card enter-y delay-4">
          <div class="icon">
            <img src="<?php echo get_sub_field('icon');?>" alt="<?php echo esc_html(get_sub_field('number'));?>">
          </div>
          <div class="text">
            <span class="number"><?php echo get_sub_field('number');?></span>
            <p><?php echo get_sub_field('text');?></p>
          </div>
        </div>
        <?php endwhile;  ?>

      </div>
      <?php endif;  ?>
    </div>
  </div>
  <!-- banner_sec end -->
  <?php endif; ?>


  <?php 
    $small_title_driven = get_field('small_title_driven');
    $short_text_driven = get_field('short_text_driven');
    $get_in_touch_driven = get_field('get_in_touch_driven');
    $icon_with_text = get_field('icon_with_text');
    $bottom_content_driven = get_field('bottom_content_driven');
    if($short_text_driven || $icon_with_text || $bottom_content_driven  ):
  ?>
  <!-- driven passion start -->
  <div class="driven_passion black_bg white_font full_width" data-scroll-section>
    <div class="wrapper">
      <div class="inner_part full_width">
        <div class="left_part" data-scroll>
          <?php if($small_title_driven) :?>
          <span class="small_title  enter-y delay-1"><?php echo $small_title_driven; ?></span>
          <?php endif;?>
        </div>
        <div class="right_part">
          <div class="top_section" data-scroll>
            <?php if($short_text_driven) :?>
            <div class="text  enter-y delay-1">
              <p><?php echo $short_text_driven; ?></p>
            </div>
            <?php endif;?>
            <div class="button_box  enter-y delay-1">
              <?php 
              $link = get_field('get_in_touch_driven');
              if( $link ): 
                  $link_url = $link['url'];
                  $link_title = $link['title'];
                  $link_target = $link['target'] ? $link['target'] : '_self';
                  ?>
              <a class="btn_animation" href="<?php echo esc_url( $link_url ); ?>"
                target="<?php echo esc_attr( $link_target ); ?>">
                <span class="rounded_arrow hidden"></span>
                <span class="btn_text"> <?php echo esc_html( $link_title ); ?></span>
                <span class="rounded_arrow withouthover"></span>
              </a>
              <?php endif; ?>

            </div>
          </div>

          <?php while(have_rows('icon_with_text')): the_row(); ?>
          <div class="mid_section">
            <div class="imagetextbox" data-scroll>
              <img class="enter-x-r delay-2" src="<?php echo get_sub_field('icon');?>" alt="">
              <h2 class=" enter-x delay-2"><?php echo get_sub_field('title');?></h2>
            </div>
            <div class="counter_box" data-scroll>
              <?php while(have_rows('number_card')): the_row(); ?>
              <div class="cardbox enter-y delay-3">
                <div class="grey_bar">
                  <span class="yellow_bar" style="width:76%"></span>
                </div>
                <div class="content">
                  <h1><?php echo get_sub_field('number');?></h1>
                  <p><?php echo get_sub_field('text');?></p>
                </div>
                <div class="hover_image">
                  <img src="<?php echo get_sub_field('logo');?>" alt="">
                </div>
              </div>
              <?php endwhile;  ?>
            </div>
          </div>
          <?php endwhile;  ?>

          <div class="bottom_section" data-scroll>
            <div class="enter-y delay-4">
              <?php if($bottom_content_driven):
                echo $bottom_content_driven;
              endif;
                ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- driven passion end -->
  <?php endif; ?>

  <?php 
    $small_title_cro = get_field('small_title_cro');
    $title_cro = get_field('title_cro');
    $focused_cards = get_field('focused_cards');
    if($title_cro  || $focused_cards  ):
  ?>
  <!-- cro focused start -->
  <div class="why_choose_us cro_focused white_bg full_width" data-scroll-section>
    <div class="wrapper">
      <div class="inner_part full_width">
        <div class="left_part" data-scroll>
          <?php if($small_title_cro):?>
          <span class="small_title enter-y delay-1"><?php echo $small_title_cro; ?></span>
          <?php endif;?>
        </div>
        <div class="right_part">
          <div class="maxwidth" data-scroll>
            <?php if($title_cro):?>
            <div class="relative-box enter-y delay-1">
              <h2><?php echo $title_cro; ?></h2>
            </div>
            <?php endif; ?>
          </div>

          <div class="icon_with_text_cardblock full_width" data-scroll="">
            <?php while(have_rows('focused_cards')): the_row(); ?>
            <div class="card enter-y delay-3">
              <div class="icon">
                <img src="<?php echo get_sub_field('icon');?>" alt="<?php echo esc_html(get_sub_field('title'));?>">
              </div>
              <div class="text">
                <h4><?php echo get_sub_field('title');?></h4>
                <?php 
                  $link = get_sub_field('link');
                  if( $link ): 
                      $link_url = $link['url'];
                      $link_title = $link['title'];
                      $link_target = $link['target'] ? $link['target'] : '_self';
                      ?>
                <a class="text_btn_arrow" href="<?php echo esc_url( $link_url ); ?>"
                  target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?> <span
                    class="btn_arrow"></span></a>
                <?php endif; ?>
              </div>
            </div>
            <?php endwhile;  ?>
          </div>

        </div>
      </div>
    </div>
  </div>
  <!-- cro focused end -->
  <?php endif; ?>

<?php 
  $services_title = get_field('services_title');
  $dentists_title = get_field('dentists_title');
  $short_text_seo = get_field('short_text_seo');
  $icon_text_slider_seo = get_field('icon_text_slider_seo');
  if($services_title  || $dentists_title || $icon_text_slider_seo ):
?>
  <!-- SEO services start -->
  <div class="innovative_result two black_bg white_font full_width slider_arrow" data-scroll-section>
    <div class="inner_part full_width">
      <div class="scroll_moving_text">
        <?php if($services_title ):?>
        <div class="top_text" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="1">
          <h2><?php echo $services_title; ?></h2>
        </div>
        <?php endif; if($dentists_title):?>

        <div class="bottom_text" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="-1">
          <h2><?php echo $dentists_title;?></h2>
        </div>
        <?php endif; ?>
      </div>
      <div class="bottom_content  " data-scroll="">
        <?php if($short_text_seo):?>
        <p class="small_title enter-x-r delay-2"><?php echo $short_text_seo; ?></p>
        <?php endif; ?>
      </div>
      <div class="wrapper">
        <?php if(have_rows('icon_text_slider_seo')): ?>
        <div class="swiper_slider icon_text_slider full_width">
          <div class="swiper reviews_slider  ">
            <div class="swiper-wrapper">
              <?php while(have_rows('icon_text_slider_seo')): the_row(); ?>
              <div class="swiper-slide">
                <div class="slide-content">
                  <div class="icon">
                    <img src="<?php echo get_sub_field('icon');?>" alt="<?php echo esc_html(get_sub_field('title'));?>">
                  </div>
                  <div class="text-content">
                    <div class="count">
                      <h3><?php echo get_sub_field('title');?></h3>
                      <p><?php echo get_sub_field('text');?></p>
                    </div>
                  </div>
                </div>
              </div>
              <?php endwhile;  ?>
            </div>
            <div class="swiper_arrow">
              <div class="swiper-button-prev text-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="18.97" height="16" viewBox="0 0 18.97 16" version="1.1"
                  xmlns:xlink="http://www.w3.org/1999/xlink" transform="matrix(-1,0,0,1,0,0)">
                  <path id="Union_1" data-name="Union 1"
                    d="M12.9,15.78a.78.78,0,0,1,0-1.063l5.682-5.981H2.676a.7.7,0,0,1-.645-.752.7.7,0,0,1,.645-.752H18.547L12.9,1.283a.78.78,0,0,1,0-1.063.689.689,0,0,1,1.01,0l6.735,7.09a.77.77,0,0,1,.359.66.785.785,0,0,1-.085.387.73.73,0,0,1-.18.233L13.906,15.78a.688.688,0,0,1-1.01,0Z"
                    transform="translate(-2.03 0)" fill="#2d2c2d"></path>
                </svg>

              </div>
              <div class="swiper-button-next text-next">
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
  <!-- SEO services end -->
  <?php endif; ?>

  <?php if(have_rows('text_card_boost')): ?>
  <!-- why choose us start -->
  <div class="why_choose_us white_bg full_width" data-scroll-section>
    <div class="image_box_move">
      <div class="image" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="1">
        <img src="<?php bloginfo('template_url');?>/images/structure1.png" alt="">
      </div>
      <div class="image" data-scroll="" data-scroll-direction="horizontal" data-scroll-speed="-1">
        <img src="<?php bloginfo('template_url');?>/images/structure2.png" alt="">
      </div>
    </div>

    <div class="wrapper">
      <div class="rotate_star">
        <svg class="image" xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60">
          <path id="svgexport-23"
            d="M26.811,0V7.235l2.367,20.542-.007,0L16.158,11.649,11.042,6.533,8.87,8.7h0L6.533,11.043l5.116,5.116L27.8,28.972l-.019.037-20.546-2.2H0v3.071H0v3.307H7.235l20.391-2.349q.014.046.029.091L11.649,43.843,6.533,48.959,8.7,51.13h0l2.339,2.339,5.116-5.116L28.872,32.328q.059.03.12.057l-2.18,20.379V60h6.378V52.765L30.848,32.45q.064-.023.126-.05L43.842,48.352l5.116,5.116L51.13,51.3h0l2.338-2.338-5.116-5.116L32.282,31.092q.019-.045.037-.091l20.446,2.187H60V26.811H52.765L32.292,29.17l-.018-.043,16.077-12.97,5.116-5.116L51.3,8.87h0L48.958,6.531l-5.116,5.116-12.851,16.2-.008,0,2.2-20.606V0H26.811Z"
            fill="#282728" fill-rule="evenodd" />
        </svg>
      </div>

      <?php while(have_rows('text_card_boost')): the_row(); ?>
      <!-- block repeated -->
      <div class="inner_part full_width">
        <div class="left_part" data-scroll>
          <span class="small_title enter-y delay-1"><?php echo get_sub_field('small_title');?></span>
        </div>
        <div class="right_part">
          <div class="maxwidth" data-scroll>
            <div class="relative-box enter-y delay-1">
              <?php echo get_sub_field('right_content');?>
              <?php if(have_rows('grid_content')): ?>

              <div class="card_inner">
                <?php while(have_rows('grid_content')): the_row(); ?>
                <div class="cardblock">
                  <h4><?php echo get_sub_field('title');?></h4>
                  <p><?php echo get_sub_field('text');?></p>
                </div>
                <?php endwhile;  ?>
              </div>
              <?php endif;  ?>

              <?php echo get_sub_field('right_bottom_content');?>
            </div>
          </div>

        </div>
      </div>
      <?php endwhile;  ?>
    </div>
 
  </div>
  <!-- why choose us end -->
  <?php endif; ?>

<?php 
  $small_title_benifits = get_field('small_title_benifits');
  $title_benifits = get_field('title_benifits');
  $short_text_benifits = get_field('short_text_benifits');
  $benifits_cards = get_field('benifits_cards');
  $bottom_content_benifits = get_field('bottom_content_benifits');
  if($title_benifits  || $short_text_benifits || $benifits_cards ):
?>
<!-- traffic_sec start -->
<div class="traffic_sec two black_bg white_font full_width" data-scroll-section>
  <div class="wrapper">
    <div class="top_content full_width">
      <div class="left_title" data-scroll="">
        <?php if($small_title_benifits):?>
        <h5 class="small_title enter-y delay"><?php echo $small_title_benifits; ?></h5>
        <?php endif;?>
      </div>
      <div class="right_content" data-scroll="">
        <?php if($title_benifits ) :?>
        <h2 class="enter-y"><?php echo $title_benifits; ?></h2>
        <?php endif; if($short_text_benifits ) :?>
        <p class="enter-y  delay-2"><?php echo $short_text_benifits; ?></p>
           <?php endif;?>
      </div>
    </div>

    <div class="inner_part full_width">
      <?php $i=1; while(have_rows('benifits_cards')): the_row(); ?>
      <div class="card_box" data-scroll="">
        <div class="card _1 enter-x-r delay-2">
          <div class="title">
            <span><?php echo sprintf("%02d", $i); ?></span>
            <h3><?php echo get_sub_field('title');?></h3>
          </div>
        </div>
        <div class="card _2 enter-y delay-2">
          <img src="<?php echo get_sub_field('icon');?>" alt="">
        </div>
        <div class="card _3 enter-x delay-2">
          <p><?php echo get_sub_field('text');?></p>
        </div>
      </div>
    <?php $i++; endwhile;  ?>
    </div>

    <?php if($bottom_content_benifits ) :?>
    <div class="bottom_content full_width" data-scroll="">
      <?php echo $bottom_content_benifits; ?>
    </div>
    <?php endif;?>

  </div>
</div>
<!-- traffic_sec end -->
  <?php endif; ?>

<?php
$title_brand = get_field('title_brand');
$logo_slider_1 = get_field('logo_slider_1');
$logo_slider_2 = get_field('logo_slider_2');
$logo_slider_3 = get_field('logo_slider_3');
if($title_brand || $logo_slider_1 || $logo_slider_2 || $logo_slider_3):
?>
<!-- brands_sec start -->
<div class="brands_sec full_width" data-scroll-section>
    <div class="wrapper">
        <div class="top_title" data-scroll>
            <?php if($title_brand) :?>
            <h2 class="enter-y "><?php echo $title_brand; ?></h2>
            <?php endif; ?>
        </div>
        <div class="inner_part">
                <?php
                $sliders = ['logo_slider_1', 'logo_slider_2', 'logo_slider_3'];
                foreach ($sliders as $index => $slider_field):
                    if(have_rows($slider_field)):
                        $rowId = 'marqueeRow' . ($index + 1);
                ?>
                    <div class="brand_slider marquee-track" id="<?php echo esc_attr($rowId); ?>">
                        <?php while(have_rows($slider_field)): the_row(); 
                            $image = get_sub_field('logo');
                            if($image): ?>
                                <div class="brand_logo">
                                    <img src="<?php echo $image; ?>" alt="logo">
                                </div>
                            <?php endif;
                        endwhile; ?>
                    </div>
                <?php 
                    endif;
                endforeach;
                ?>
        </div>
    </div>
</div>
<!-- brands_sec start -->
<?php endif; ?>

<?php
$small_title_experts = get_field('small_title_experts');
$title_experts = get_field('title_experts');
$seo_experts_faq = get_field('seo_experts_faq');
if($small_title_experts || $title_experts  || $seo_experts_faq ):
?>
<!-- accordian_sec start -->
<div class="faq_section accordian_trigger full_width" data-scroll-section>
  <div class="wrapper">
    <div class="inner_part full_width">
      <div class="left_part" data-scroll="">
        <?php if($small_title_experts):?>
        <span class="small_title enter-y delay-2"><??></span>
          <?php endif; if($title_experts):?>
        <h2 class="enter-y delay-2"><?php echo $title_experts;?></h2>
          <?php endif;?>
      </div>
      <?php if(have_rows('seo_experts_faq')): ?>
      <div class="accordian right_part">
        <?php while(have_rows('seo_experts_faq')): the_row(); ?>
        <div class="acc-items" data-aos="fade-up" data-aos="fade-up" data-scroll="">
          <div class="acc-title enter-y delay-2">
            <h4><?php echo get_sub_field('title');?></h4>
          </div>
          <div class="acc-content" style="display: none;">
            <?php echo get_sub_field('content');?>
          </div>
        </div>
       <?php endwhile;  ?>
      </div>
      <?php endif;  ?>
    </div>
  </div>
</div>
<!-- accordian_sec end -->
<?php endif; ?>

<?php
$small_title_offer = get_field('small_title_offer');
$testimonials = get_field('testimonials');
if($small_title_we_offer || $testimonials ):
?>
<!-- how_we_think start -->
<div class="how_we_think  review_slider  full_width" data-scroll-section style="background: #fff;">
  <div class="wrapper">
    <div class="inner_part full_width">
      <div class="left_part">
        <?php if($small_title_offer) :?>
        <span class="small_title"><?php echo $small_title_offer; ?></span>
        <?php endif; ?>
      </div>
        <?php if(have_rows('testimonials')): ?>
      <div class="right_part slider_arrow ">
        <div class="swiper-container   reviews_slider full_width">
          <div class="swiper-wrapper">
              <?php while(have_rows('testimonials')): the_row(); ?>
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
$title_acc = get_field('title_accordion');
$faq = get_field('accordion_cards');
if($title_acc || $faq):
?>
<!-- accordian_sec start -->
<div class="accordian_sec accordian_trigger full_width" data-scroll-section>
    <div class="wrapper">
        <?php if($title_acc) :?>
        <div class="top_title" data-scroll="">
            <h2 class="enter-y delay-2"><?php echo $title_acc; ?></h2>
        </div>
        <?php endif;  ?>
        <div class="accordian">
              <?php while(have_rows('accordion_cards')): the_row(); ?>
            <div class="acc-items"  data-scroll="">
                <div class="acc-title enter-y delay-2">
                    <h4><?php echo get_sub_field('title');?></h4>
                </div>
                <div class="acc-content" style="display: none;">
                    <?php echo get_sub_field('body_content');?>
                </div>
            </div>
            <?php endwhile;  ?>
        </div>
    </div>
</div>
<!-- accordian_sec end -->
<?php endif; ?>

<?php  get_template_part( 'partial/content', 'cta' ); ?>


</div>
<!-- main content end -->

<?php endwhile; endif; ?>

<?php get_footer(); ?>