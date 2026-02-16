<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
    // Enqueue Header-specific styles
    wp_enqueue_style('clicasa-header', get_template_directory_uri() . '/assets/css/header.css', array('clicasa-global'), '1.0.0');
    wp_enqueue_script('clicasa-scroll-spy', get_template_directory_uri() . '/assets/js/scroll-spy.js', array(), '1.0.0', true);
    wp_enqueue_script('clicasa-mobile-menu', get_template_directory_uri() . '/assets/js/mobile-menu.js', array(), '1.0.0', true);
    wp_head();
    ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header id="masthead" class="c-header">
        <div class="c-header__container l-container">
            
            <button class="c-header__menu-toggle js-mobile-menu-toggle" aria-label="Toggle Menu">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/menu.svg'); ?>" alt="Menu">
            </button>
            <div class="c-header__branding">
                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="c-header__logo-link">
                    <?php if (has_custom_logo()):
                        $logo_id = get_theme_mod('custom_logo');
                        $logo = wp_get_attachment_image_src($logo_id, 'full');
                        ?>
                        <img src="<?php echo esc_url($logo[0]); ?>" class="c-header__logo-img"
                            alt="<?php bloginfo('name'); ?>">
                    <?php endif; ?>

                </a>
            </div>

            <nav id="site-navigation" class="c-header__nav">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'container'      => false,
                    'menu_class'     => 'c-header__menu',
                    'fallback_cb'    => false,
                    'before'         => '',
                    'after'          => '',
                    'link_before'    => '<span class="c-header__menu-link">',
                    'link_after'     => '</span>',
                ));
                ?>
            </nav>

            <div class="c-header__contact">
                <?php if (function_exists('get_field')): ?>
                    <?php
                    $home_id       = (int) get_option('page_on_front') ?: get_queried_object_id();
                    $phone         = get_field('phone_number', $home_id);
                    $whatsapp      = get_field('whatsapp_number', $home_id);
                    $email         = get_field('contact_email', $home_id);

                    $phone_icon    = get_field('phone_icon', $home_id);
                    $whatsapp_icon = get_field('whatsapp_icon', $home_id);
                    $email_icon    = get_field('email_icon', $home_id);
                    ?>

                    <?php if ($phone): ?>
                        <a href="tel:<?php echo esc_attr($phone); ?>"
                            class="c-header__contact-item c-header__contact-item--phone">
                            <?php if ($phone_icon): ?>
                                <img src="<?php echo esc_url($phone_icon['url']); ?>" class="c-header__contact-icon" alt=""
                                    aria-hidden="true" width="60" height="60">
                            <?php endif; ?>
                            <span class="c-header__contact-label"><?php echo esc_html($phone); ?></span>
                        </a>
                    <?php endif; ?>

                    <?php if ($whatsapp): ?>
                        <a href="https://wa.me/<?php echo esc_attr(preg_replace('/[^0-9]/', '', $whatsapp)); ?>"
                            class="c-header__contact-item c-header__contact-item--whatsapp" target="_blank" rel="noopener">
                            <?php if ($whatsapp_icon): ?>
                                <img src="<?php echo esc_url($whatsapp_icon['url']); ?>" class="c-header__contact-icon" alt=""
                                    aria-hidden="true" width="60" height="60">
                            <?php endif; ?>
                            <span class="c-header__contact-label">WhatsApp</span>
                        </a>
                    <?php endif; ?>

                    <?php if ($email): ?>
                        <a href="mailto:<?php echo esc_attr($email); ?>"
                            class="c-header__contact-item c-header__contact-item--email">
                            <?php if ($email_icon): ?>
                                <img src="<?php echo esc_url($email_icon['url']); ?>" class="c-header__contact-icon" alt=""
                                    aria-hidden="true" width="60" height="60">
                            <?php endif; ?>
                            <span class="c-header__contact-label"><?php echo esc_html($email); ?></span>
                        </a>
                    <?php endif; ?>

                <?php else: ?>
                    <span class="c-header__contact-item">Setup ACF</span>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="c-mobile-nav js-mobile-nav">
        <div class="c-mobile-nav__overlay js-mobile-nav-overlay"></div>
        <div class="c-mobile-nav__drawer">
            <div class="c-mobile-nav__header">
                <button class="c-mobile-nav__close js-mobile-menu-close" aria-label="Close Menu">&times;</button>
            </div>
            <nav class="c-mobile-nav__menu">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'c-mobile-nav__menu-list',
                    'fallback_cb'    => false,
                ));
                ?>
            </nav>
        </div>
    </div>