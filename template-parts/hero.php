<?php
/**
 * Template part for displaying the Hero section
 */

$home_id = (int) get_option('page_on_front') ?: get_queried_object_id();

$bg_image = get_field('hero_background', $home_id);
$title = get_field('hero_title', $home_id);
$description = get_field('hero_description', $home_id);
$video_url = get_field('hero_video_url', $home_id);
$search_placeholder = get_field('hero_search_placeholder', $home_id) ?: '¿En qué zona buscas casa?';
$button_text = get_field('hero_button_text', $home_id) ?: 'Buscar';

$bg_url = $bg_image ? $bg_image['url'] : '';
?>

<section id="hero" class="c-hero"
  style="<?php echo $bg_url ? 'background-image: url(' . esc_url($bg_url) . ');' : ''; ?>">
  <div class="c-hero__inner l-container">
    <div class="c-hero__container">

      <?php if ($title): ?>
        <h1 class="c-hero__title">
          <?php
          echo wp_kses($title, array(
            'strong' => array(),
            'span' => array('class' => array()),
            'br' => array()
          ));
          ?>
        </h1>
      <?php endif; ?>

      <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/arrow.png'); ?>" alt=""
        class="c-hero__image" />

      <div class="c-hero__search">
        <form role="search" method="get" class="c-hero__search-form" action="<?php echo esc_url(home_url('/')); ?>">
          <div class="c-hero__search-input-wrapper">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/house.svg'); ?>" alt=""
              class="c-hero__search-icon" />
            <input type="search" class="c-hero__search-input" placeholder="<?php echo esc_attr($search_placeholder); ?>"
              value="<?php echo get_search_query(); ?>" name="s" />
          </div>
          <button type="submit" class="c-hero__search-button">
            <?php echo esc_html($button_text); ?>
          </button>
        </form>
      </div>

      <?php if ($description): ?>
        <p class="c-hero__description">
          <?php
          echo wp_kses($description, array(
            'br' => array(),
            'strong' => array(),
            'span' => array('class' => array())
          ));
          ?>
        </p>
      <?php endif; ?>

      <?php if ($video_url): ?>
        <a href="<?php echo esc_url($video_url); ?>" class="c-hero__video-cta js-video-lightbox"
          data-video-url="<?php echo esc_url($video_url); ?>">
          <span class="c-hero__video-label">VER VÍDEO</span>
          <span class="c-hero__play-button">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor">
              <path d="M8 5v14l11-7z"></path>
            </svg>
          </span>
        </a>
      <?php endif; ?>

    </div>
  </div>
</section>