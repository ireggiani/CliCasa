<?php
/**
 * Template part for the Features section - Refactored for ACF Free
 */

$home_id = (int) get_option('page_on_front') ?: get_queried_object_id();

$title = get_field('features_title', $home_id);
$description = get_field('features_description', $home_id);

// Workaround for ACF Free: Fetch 4 individual groups
$features = array();
for ($i = 1; $i <= 4; $i++) {
  $group = get_field('feature_' . $i, $home_id);
  if ($group && ($group['image'] || $group['title'] || $group['text'])) {
    $features[] = $group;
  }
}
?>

<section id="vender" class="c-features">
  <div class="l-container">
    <div class="c-features__wrapper">

      <?php if ($title || $description): ?>
        <div class="c-features__header">
          <?php if ($title): ?>
            <h2 class="c-features__title">
              <?php
              echo wp_kses($title, array(
                'strong' => array(),
                'br' => array()
              ));
              ?>
            </h2>
          <?php endif; ?>

          <?php if ($description): ?>
            <p class="c-features__description">
              <?php
              echo wp_kses($description, array(
                'br' => array(),
                'strong' => array()
              ));
              ?>
            </p>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($features)): ?>
        <div class="c-features__grid">
          <?php foreach ($features as $feature):
            $image = isset($feature['image']) ? $feature['image'] : null;
            $item_title = isset($feature['title']) ? $feature['title'] : '';
            $item_text = isset($feature['text']) ? $feature['text'] : '';
            ?>
            <div class="c-features__item">
              <?php if ($image):
                $img_url = is_array($image) ? $image['url'] : wp_get_attachment_image_url($image, 'full');
                $img_alt = is_array($image) ? $image['alt'] : get_post_meta($image, '_wp_attachment_image_alt', true);
                ?>
                <div class="c-features__item-image-wrapper">
                  <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>"
                    class="c-features__item-image">
                </div>
              <?php endif; ?>

              <div class="c-features__item-content">
                <?php if ($item_title): ?>
                  <h3 class="c-features__item-title"><?php echo esc_html($item_title); ?></h3>
                <?php endif; ?>

                <?php if ($item_text): ?>
                  <p class="c-features__item-text"><?php echo esc_html($item_text); ?></p>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>
  </div>
</section>