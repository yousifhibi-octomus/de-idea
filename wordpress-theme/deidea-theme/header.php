<?php
/**
 * De-iDEA Labs Theme Header
 */
$theme_uri = get_template_directory_uri();
$custom_logo_id = get_theme_mod('custom_logo');
$logo_img = $custom_logo_id ? wp_get_attachment_image_url($custom_logo_id, 'full') : ($theme_uri . '/assets/media-deidea/logo.svg');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?php echo esc_url($theme_uri . '/assets/media-deidea/logo.svg'); ?>" type="image/svg+xml">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?>">
        <img class="logo-img" src="<?php echo esc_url($logo_img); ?>" alt="<?php bloginfo('name'); ?>">
    </a>
    <nav class="header-nav" aria-label="<?php esc_attr_e('Primary Navigation', 'deidea'); ?>">
        <?php
        if (has_nav_menu('primary')) {
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'items_wrap'     => '%3$s',
                'depth'          => 1,
            ]);
        } else {
            // Default architectural navigation
            ?>
            <a href="<?php echo esc_url(home_url('/projects/')); ?>"><?php esc_html_e('Projects', 'deidea'); ?></a>
            <a href="<?php echo esc_url(home_url('/people/')); ?>"><?php esc_html_e('People', 'deidea'); ?></a>
            <a href="<?php echo esc_url(home_url('/about-us/')); ?>"><?php esc_html_e('About Us', 'deidea'); ?></a>
            <a href="<?php echo esc_url(home_url('/media-hub/')); ?>"><?php esc_html_e('Media Hub', 'deidea'); ?></a>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Contact', 'deidea'); ?></a>
            <?php
        }
        ?>
    </nav>
</header>
<main id="primary" class="site-main">
