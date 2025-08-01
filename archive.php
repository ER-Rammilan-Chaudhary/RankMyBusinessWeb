<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
 */

get_header();
?>

<div class="main-content ">
  <div class="blog_page">
    <div class="wrapper">
      <div class="blog-inner">
      
        <div class="left-part">
          <?php if (have_posts()) : ?>
          <?php while (have_posts()) : the_post(); ?>
          <div class="blog-card">
          <a href="<?php the_permalink() ?>" rel="bookmark" title="Permanent Link to <?php the_title_attribute(); ?>">
          	<?php the_post_thumbnail('blog-page'); ?>
          </a>
            <div class="text">
              <h2><a href="<?php the_permalink() ?>" rel="bookmark" title="Permanent Link to <?php the_title_attribute(); ?>"><?php the_title(); ?></a></h2>
              <span>Posted on <?php the_time('F jS, Y') ?> by <?php the_author() ?></span>
              <?php the_excerpt(); ?>
              <a class="btn_com" href="<?php the_permalink() ?>">READ more</a> </div>
          </div>
          
          <?php endwhile; ?>
    
            <nav class="navigation">
                <div class="alignleft"><?php next_posts_link('&laquo; Older Entries') ?></div>
                <div class="alignright"><?php previous_posts_link('Newer Entries &raquo;') ?></div>
            </nav>
            
            <?php else : ?>
            
            <h2 class="center">Not Found</h2>
            
            <p class="center">Sorry, but you are looking for something that isn't here.</p>
            
            <?php get_search_form(); ?>
            
            <?php endif; ?>
          
        </div>
      
        <div class="aside_bar">
          <?php dynamic_sidebar('blog-sidebar'); ?>
        </div>
        
      </div>
    </div>
  </div>
</div>
<?php get_footer(); ?>