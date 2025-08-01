

<?php
$is_override = get_field('cta_overwrite');
$cta_sub_title = $is_override ? get_field('cta_sub_title') : get_field('cta_sub_title','option');
$ctaTitle = $is_override ? get_field('cta_title') : get_field('cta_title','option');
$cta_content = $is_override ? get_field('cta_content') : get_field('cta_content','option');
$form_shortcode = $is_override ? get_field('form_shortcode') : get_field('form_shortcode','option');
?>

<!-- contact_us_sec start -->
 <div id="free-quote" class="contact_us_sec full_width" data-scroll-section>
     <div class="wrapper">
         <div class="sec_heading">
             <span><?php echo !empty($cta_sub_title) ? $cta_sub_title : '';?></span>
         </div>
         <div class="inner_part" data-scroll="">
             <div class="left_part enter-x-r delay-2">
                 <h2><?php echo !empty($ctaTitle) ? $ctaTitle : ''; ?></h2>
                 <p><?php echo !empty($cta_content) ? $cta_content : ''; ?></p>
             </div>

             <?php while( have_rows('cta_user_info', 'option') ): the_row();?>
             <div class="right_part enter-x delay-2">
                 <div class="contact_person">
                     <div class="person_img">
                         <img src="<?php echo get_sub_field('user_image');?>" alt="<?php echo get_sub_field('name');?>">
                     </div>
                     <div class="person_details">
                         <h3><?php echo get_sub_field('name');?></h3>
                         <span><?php echo get_sub_field('position');?></span>
                         <div class="social_acount">
                             <p>Specialist</p>
                             <div class="social">
                                 <ul>
                                     <?php if(get_sub_field('instagram_url')) :?>
                                     <li><a href="<?php echo get_sub_field('instagram_url');?>" target="_blank"><img
                                                 src="<?php bloginfo('template_url');?>/images/insta.svg" alt=""></a>
                                     </li>
                                     <?php endif; if(get_sub_field('facebook_url')) :?>
                                     <li><a href="<?php echo get_sub_field('facebook_url');?>" target="_blank"><img
                                                 src="<?php bloginfo('template_url');?>/images/facebook.svg" alt=""></a>
                                     </li>
                                     <?php endif; if(get_sub_field('linkedin_url')) :?>
                                     <li><a href="<?php echo get_sub_field('linkedin_url');?>" target="_blank"><img
                                                 src="<?php bloginfo('template_url');?>/images/linkedin.svg" alt=""></a>
                                     </li>
                                     <?php endif; ?>
                                 </ul>
                             </div>
                         </div>

                     </div>
                 </div>
                 <?php if(get_sub_field('tel')) :?>
                 <a href="tel:tel:<?php echo preg_replace('/\s+/', '', get_sub_field('tel')); ?>" class="btn_animation">
                     <div class="rounded_arrow hidden"></div>
                     <div class="btn_text"><?php echo get_sub_field('tel')?></div>
                     <div class="rounded_arrow withouthover"></div>
                 </a>
                 <?php endif; ?>
             </div>
             <?php endwhile; ?>

         </div>
         <div class="full_width">
             <?php
             if($form_shortcode){
               echo do_shortcode($form_shortcode);
             }
         ?>
         </div>
     </div>
 </div>
 <!-- contact_us_sec start -->
