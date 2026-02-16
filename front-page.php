<?php
/**
 * The front page template file
 */

// Enqueue Section Styles modularly
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style('clicasa-hero', get_template_directory_uri() . '/assets/css/hero.css', array('clicasa-global'), '1.0.0');
  wp_enqueue_style('clicasa-features', get_template_directory_uri() . '/assets/css/features.css', array('clicasa-global'), '1.0.0');
  wp_enqueue_style('clicasa-banner', get_template_directory_uri() . '/assets/css/banner.css', array('clicasa-global'), '1.0.0');
  wp_enqueue_style('clicasa-steps', get_template_directory_uri() . '/assets/css/steps.css', array('clicasa-global'), '1.0.0');
  wp_enqueue_style('clicasa-cta', get_template_directory_uri() . '/assets/css/cta-block.css', array('clicasa-global'), '1.0.0');
  wp_enqueue_style('clicasa-partners', get_template_directory_uri() . '/assets/css/partners.css', array('clicasa-global'), '1.0.0');
  wp_enqueue_style('clicasa-testimonials', get_template_directory_uri() . '/assets/css/testimonials.css', array('clicasa-global'), '1.0.0');
  wp_enqueue_script('clicasa-steps', get_template_directory_uri() . '/assets/js/steps.js', array(), '1.0.0', true);
  wp_enqueue_script('clicasa-testimonials', get_template_directory_uri() . '/assets/js/testimonials.js', array(), '1.0.0', true);
});

get_header(); ?>

<main id="primary" class="l-main">

  <?php get_template_part('template-parts/hero'); ?>
  <?php get_template_part('template-parts/features'); ?>
  <?php get_template_part('template-parts/banner'); ?>
  <?php get_template_part('template-parts/steps'); ?>
  <?php get_template_part('template-parts/cta-block'); ?>
  <?php get_template_part('template-parts/testimonials'); ?>
  <?php get_template_part('template-parts/inmuebles-cta'); ?>
  <?php get_template_part('template-parts/partners'); ?>

  <div class="l-container">
    <?php
    if (have_posts()):
      while (have_posts()):
        the_post();
        the_content();
      endwhile;
    endif;
    ?>
  </div>
</main>

<?php get_footer(); ?>