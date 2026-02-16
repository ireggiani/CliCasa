<?php
/**
 * Template part for the Steps section (Interactive Tabs) - ACF Free
 */

$home_id = (int) get_option('page_on_front') ?: get_queried_object_id();

// Fetch 4 individual groups for ACF Free
$steps = array();
for ($i = 1; $i <= 4; $i++) {
  $group = get_field('step_' . $i, $home_id);
  if ($group && ($group['image'] || $group['title'] || $group['text'])) {
    $steps[] = $group;
  }
}
?>

<?php if (!empty($steps)): ?>
  <section id="comprar" class="c-steps">
    <div class="l-container">
      <div class="c-steps__wrapper">

        <div class="c-steps__items">
          <?php foreach ($steps as $index => $step):
            $count = $index + 1;
            $active_class = ($index === 0) ? 'is-active' : '';
            $image = $step['image'];
            ?>
            <div class="c-steps__item js-step-item <?php echo $active_class; ?>" data-step="<?php echo $count; ?>">

              <!-- Card Content -->
              <div class="c-steps__card js-step-trigger" role="tab"
                aria-selected="<?php echo ($index === 0) ? 'true' : 'false'; ?>">
                <div class="c-steps__number"><?php echo $count; ?></div>
                <div class="c-steps__content-preview">
                  <h3 class="c-steps__nav-title"><?php echo esc_html($step['title']); ?></h3>
                  <p class="c-steps__nav-text"><?php echo esc_html($step['text']); ?></p>
                </div>
              </div>

              <!-- Image Content -->
              <?php if ($image):
                $img_url = is_array($image) ? $image['url'] : wp_get_attachment_image_url($image, 'full');
                $img_alt = is_array($image) ? $image['alt'] : get_post_meta($image, '_wp_attachment_image_alt', true);
                ?>
                <div class="c-steps__image-wrapper js-step-image-wrapper">
                  <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>" class="c-steps__image">
                </div>
              <?php endif; ?>

            </div>
          <?php endforeach; ?>
        </div>

      </div>
    </div>
  </section>
<?php endif; ?>