<?php
/**
 * Template part for the Banner section
 */

$home_id = (int) get_option('page_on_front') ?: get_queried_object_id();

$bg_image = get_field('banner_background', $home_id);
$title = get_field('banner_title', $home_id);
$description = get_field('banner_description', $home_id);

$bg_url = $bg_image ? (is_array($bg_image) ? $bg_image['url'] : wp_get_attachment_image_url($bg_image, 'full')) : '';
?>

<section id="banner" class="c-banner"
  style="<?php echo $bg_url ? 'background-image: url(' . esc_url($bg_url) . ');' : ''; ?>">
  <div class="l-container">
    <div class="c-banner__container">

      <?php if ($title): ?>
        <h2 class="c-banner__title">
          <?php
          echo wp_kses($title, array(
            'strong' => array(),
            'br' => array()
          ));
          ?>
        </h2>
      <?php endif; ?>

      <?php if ($description): ?>
        <p class="c-banner__description">
          <?php
          echo wp_kses($description, array(
            'br' => array(),
            'strong' => array()
          ));
          ?>
        </p>
      <?php endif; ?>

    </div>
  </div>
</section>