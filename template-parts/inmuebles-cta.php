<?php
/**
 * Template part for the Inmuebles CTA section (Mobile Only)
 */

$home_id = (int) get_option('page_on_front') ?: get_queried_object_id();

$bg_image = get_field('inmuebles_background', $home_id);
$title = get_field('inmuebles_title', $home_id);
$description = get_field('inmuebles_description', $home_id);
$btn_text = get_field('inmuebles_button_text', $home_id);
$btn_url = get_field('inmuebles_button_url', $home_id);

$bg_url = $bg_image ? (is_array($bg_image) ? $bg_image['url'] : wp_get_attachment_image_url($bg_image, 'full')) : '';
?>

<section class="c-cta-block c-cta-block--mobile-only"
  style="<?php echo $bg_url ? 'background-image: url(' . esc_url($bg_url) . ');' : ''; ?>">
  <div class="l-container">
    <div class="c-cta-block__container">

      <?php if ($title): ?>
        <h2 class="c-cta-block__title">
          <?php
          echo wp_kses($title, array(
            'strong' => array(),
            'br' => array()
          ));
          ?>
        </h2>
      <?php endif; ?>

      <?php if ($description): ?>
        <p class="c-cta-block__description">
          <?php
          echo wp_kses($description, array(
            'br' => array(),
            'strong' => array()
          ));
          ?>
        </p>
      <?php endif; ?>

      <?php if ($btn_text && $btn_url): ?>
        <a href="<?php echo esc_url($btn_url); ?>" class="c-cta-block__button">
          <?php echo esc_html($btn_text); ?>
        </a>
      <?php endif; ?>

    </div>
  </div>
</section>