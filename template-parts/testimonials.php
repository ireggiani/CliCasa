<?php
/**
 * Template part for the Testimonials Slider - Mobile Only
 * Using ACF Free (Group-based approach)
 */

$home_id = (int) get_option('page_on_front') ?: get_queried_object_id();

$title = get_field('testimonials_title', $home_id) ?: 'Lo que dicen nuestros clientes';
$description = get_field('testimonials_description', $home_id);

$testimonials = array();
for ($i = 1; $i <= 3; $i++) {
  $group = get_field('testimonial_' . $i, $home_id);
  if ($group && ($group['image'] || $group['quote'] || $group['author'])) {
    $testimonials[] = $group;
  }
}
?>

<section id="testimonios" class="c-testimonials">
  <div class="l-container">
    <div class="c-testimonials__header">
      <h2 class="c-testimonials__title">
        <?php echo esc_html($title); ?>
      </h2>
      <?php if ($description): ?>
        <p class="c-testimonials__description">
          <?php echo esc_html($description); ?>
        </p>
      <?php endif; ?>
    </div>

    <?php if (!empty($testimonials)): ?>
      <div class="c-testimonials__slider-container">
        <div class="c-testimonials__slider js-testimonials-slider">
          <?php foreach ($testimonials as $index => $item): ?>
            <div class="c-testimonials__slide js-testimonial-slide" data-slide="<?php echo $index; ?>">
              <div class="c-testimonials__image-wrapper">
                <?php if ($item['image']):
                  $img_url = is_array($item['image']) ? $item['image']['url'] : wp_get_attachment_image_url($item['image'], 'full');
                  ?>
                  <img src="<?php echo esc_url($img_url); ?>" alt="" class="c-testimonials__image">
                <?php endif; ?>
              </div>
              <div class="c-testimonials__content">
                <blockquote class="c-testimonials__quote">
                  <?php echo esc_html($item['quote']); ?>
                </blockquote>
                <cite class="c-testimonials__author">
                  <?php echo esc_html($item['author']); ?>
                </cite>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="c-testimonials__dots">
          <?php foreach ($testimonials as $index => $item): ?>
            <button class="c-testimonials__dot js-testimonial-dot <?php echo $index === 0 ? 'is-active' : ''; ?>"
              data-slide="<?php echo $index; ?>" aria-label="Ir al testimonio <?php echo $index + 1; ?>"></button>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>