<?php
/**
 * Template part for the Partners section
 */

$home_id = (int) get_option('page_on_front') ?: get_queried_object_id();

$title = get_field('partners_title', $home_id);
$description = get_field('partners_description', $home_id);

// Workaround for ACF Free: Fetch 2 individual groups
$partners = array();
for ($i = 1; $i <= 2; $i++) {
  $group = get_field('partner_' . $i, $home_id);
  if ($group && $group['logo']) {
    $partners[] = $group;
  }
}
?>

<section id="por-que" class="c-partners">
  <div class="l-container">

    <?php if ($title || $description): ?>
      <div class="c-partners__header">
        <?php if ($title): ?>
          <h2 class="c-partners__title">
            <?php
            echo wp_kses($title, array(
              'strong' => array(),
              'br' => array()
            ));
            ?>
          </h2>
        <?php endif; ?>
        <?php if ($description): ?>
          <p class="c-partners__description">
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

    <?php if (!empty($partners)): ?>
      <div class="c-partners__grid">
        <?php foreach ($partners as $partner):
          $logo = $partner['logo'];
          $logo_url = is_array($logo) ? $logo['url'] : wp_get_attachment_image_url($logo, 'full');
          $logo_alt = is_array($logo) ? $logo['alt'] : get_post_meta($logo, '_wp_attachment_image_alt', true);
          ?>
          <div class="c-partners__item">
            <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($logo_alt); ?>" class="c-partners__logo">
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</section>