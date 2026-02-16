<?php
/**
 * The template for displaying the footer
 */

$home_id = (int) get_option('page_on_front') ?: get_queried_object_id();

$phone_group = get_field('footer_phone', $home_id);
$email_group = get_field('footer_email', $home_id);
$copyright = get_field('footer_copyright', $home_id);

/**
 * Helper to inline SVG from ACF field (ID, Array, or String)
 */
function clicasa_inline_svg($svg_data)
{
  if (empty($svg_data))
    return;

  $attachment_id = 0;
  if (is_array($svg_data)) {
    $attachment_id = isset($svg_data['ID']) ? $svg_data['ID'] : (isset($svg_data['id']) ? $svg_data['id'] : 0);
  } elseif (is_numeric($svg_data)) {
    $attachment_id = (int) $svg_data;
  }

  if ($attachment_id > 0) {
    $file_path = get_attached_file($attachment_id);
    if ($file_path && file_exists($file_path)) {
      echo file_get_contents($file_path);
      return;
    }
  }
  echo $svg_data; // Raw string fallback
}

// Social Icons Logic (ACF Groups on Front Page)
$socials = array(
  'facebook' => get_field('social_facebook', $home_id),
  'twitter' => get_field('social_twitter', $home_id),
  'linkedin' => get_field('social_linkedin', $home_id),
  'youtube' => get_field('social_youtube', $home_id)
);
?>

<footer id="colophon" class="c-footer">
  <div class="l-container">

    <div class="c-footer__inner">
      <hr class="c-footer__line c-footer__line--thick">

      <div class="c-footer__branding-wrapper">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="c-footer__branding">
          <?php if (has_custom_logo()):
            $custom_logo_id = get_theme_mod('custom_logo');
            $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
            ?>
            <img src="<?php echo esc_url($logo[0]); ?>" alt="<?php bloginfo('name'); ?>" class="c-footer__logo-img">
          <?php endif; ?>
        </a>
      </div>

      <nav class="c-footer__menu" aria-label="Footer Menu">
        <?php
        wp_nav_menu(array(
          'theme_location' => 'footer-menu',
          'container' => false,
          'menu_class' => 'c-footer__menu-list',
          'fallback_cb' => false,
          'depth' => 1,
          'link_before' => '<span class="c-footer__menu-link">',
          'link_after' => '</span>',
        ));
        ?>
      </nav>

      <hr class="c-footer__line c-footer__line--desktop">
      <hr class="c-footer__line c-footer__line--mobile">

      <div class="c-footer__contact">
        <?php if (!empty($phone_group['text'])): ?>
          <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone_group['text'])); ?>"
            class="c-footer__contact-item">
            <span class="c-footer__contact-icon">
              <?php clicasa_inline_svg($phone_group['icon']); ?>
            </span>
            <span class="c-footer__contact-text"><?php echo esc_html($phone_group['text']); ?></span>
          </a>
        <?php endif; ?>

        <?php if (!empty($email_group['text'])): ?>
          <a href="mailto:<?php echo esc_attr($email_group['text']); ?>" class="c-footer__contact-item">
            <span class="c-footer__contact-icon">
              <?php clicasa_inline_svg($email_group['icon']); ?>
            </span>
            <span class="c-footer__contact-text"><?php echo esc_html($email_group['text']); ?></span>
          </a>
        <?php endif; ?>
      </div>

      <hr class="c-footer__line c-footer__line--mobile">

      <div class="c-footer__copyright">
        <?php echo esc_html($copyright ?: '© ' . date('Y') . ' Clicasa. Todos los derechos reservados.'); ?>
      </div>

      <hr class="c-footer__line c-footer__line--mobile">

      <div class="c-footer__social">
        <?php foreach ($socials as $key => $social):
          if ($social && !empty($social['url'])): ?>
            <a href="<?php echo esc_url($social['url']); ?>"
              class="c-footer__social-link c-footer__social-link--<?php echo esc_attr($key); ?>" target="_blank"
              rel="noopener noreferrer">
              <?php clicasa_inline_svg($social['svg']); ?>
            </a>
          <?php endif;
        endforeach; ?>
      </div>

      <hr class="c-footer__line c-footer__line--tiny">
    </div>

  </div>
</footer>

<?php wp_footer(); ?>

</body>

</html>