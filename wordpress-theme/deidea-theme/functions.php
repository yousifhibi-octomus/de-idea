<?php
/**
 * De-iDEA Labs Theme Functions and Definitions
 */

if (!defined('ABSPATH')) {
    exit;
}

// 1. Theme Setup
function deidea_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'deidea'),
        'footer'  => __('Footer Menu', 'deidea'),
    ]);
}
add_action('after_setup_theme', 'deidea_theme_setup');

// 2. Enqueue Styles & Scripts
function deidea_enqueue_scripts() {
    $theme_uri = get_template_directory_uri();
    
    // Typekit fonts
    wp_enqueue_style('deidea-typekit-fbk', $theme_uri . '/assets/typekit/fbk4ivn.css', [], '1.0');
    wp_enqueue_style('deidea-typekit-xak', $theme_uri . '/assets/typekit/xak8gpm.css', [], '1.0');
    
    // Theme stylesheet
    wp_enqueue_style('deidea-main-style', get_stylesheet_uri(), ['deidea-typekit-fbk'], '1.0.0');
}
add_action('wp_enqueue_scripts', 'deidea_enqueue_scripts');

// 3. Register Custom Post Types (Projects & People)
function deidea_register_post_types() {
    // Projects CPT
    register_post_type('project', [
        'labels' => [
            'name'          => __('Projects', 'deidea'),
            'singular_name' => __('Project', 'deidea'),
            'add_new'       => __('Add New Project', 'deidea'),
            'add_new_item'  => __('Add New Project', 'deidea'),
            'edit_item'     => __('Edit Project', 'deidea'),
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'projects'],
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_icon'    => 'dashicons-building',
        'show_in_rest' => true,
    ]);

    // Project Category Taxonomy
    register_taxonomy('project_category', 'project', [
        'labels' => [
            'name'          => __('Project Categories', 'deidea'),
            'singular_name' => __('Project Category', 'deidea'),
        ],
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'project-category'],
        'show_in_rest' => true,
    ]);

    // Team Members CPT
    register_post_type('team_member', [
        'labels' => [
            'name'          => __('People / Team', 'deidea'),
            'singular_name' => __('Team Member', 'deidea'),
            'add_new'       => __('Add New Member', 'deidea'),
            'edit_item'     => __('Edit Member', 'deidea'),
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'people'],
        'supports'     => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'menu_icon'    => 'dashicons-groups',
        'show_in_rest' => true,
    ]);
}
add_action('init', 'deidea_register_post_types');

// 4. Customizer Settings for De-iDEA Brand
function deidea_customize_register($wp_customize) {
    // Brand & Studios Section
    $wp_customize->add_section('deidea_studios', [
        'title'    => __('De-iDEA Studios & Info', 'deidea'),
        'priority' => 30,
    ]);

    // Hero taglines
    $wp_customize->add_setting('deidea_hero_line1', ['default' => 'Creation']);
    $wp_customize->add_control('deidea_hero_line1', [
        'label'    => __('Hero Tagline 1', 'deidea'),
        'section'  => 'deidea_studios',
        'type'     => 'text',
    ]);

    $wp_customize->add_setting('deidea_hero_line2', ['default' => 'Design']);
    $wp_customize->add_control('deidea_hero_line2', [
        'label'    => __('Hero Tagline 2', 'deidea'),
        'section'  => 'deidea_studios',
        'type'     => 'text',
    ]);

    $wp_customize->add_setting('deidea_hero_line3', ['default' => 'Excellence']);
    $wp_customize->add_control('deidea_hero_line3', [
        'label'    => __('Hero Tagline 3', 'deidea'),
        'section'  => 'deidea_studios',
        'type'     => 'text',
    ]);

    // London Studio
    $wp_customize->add_setting('deidea_london_phone', ['default' => '+44 (0) 2081 4440 90']);
    $wp_customize->add_control('deidea_london_phone', [
        'label'    => __('London Phone', 'deidea'),
        'section'  => 'deidea_studios',
        'type'     => 'text',
    ]);

    $wp_customize->add_setting('deidea_london_email', ['default' => 'London@deidea.net']);
    $wp_customize->add_control('deidea_london_email', [
        'label'    => __('London Email', 'deidea'),
        'section'  => 'deidea_studios',
        'type'     => 'text',
    ]);

    // Haifa Studio
    $wp_customize->add_setting('deidea_haifa_phone', ['default' => '+972 (0) 4851 6001']);
    $wp_customize->add_control('deidea_haifa_phone', [
        'label'    => __('Haifa Phone', 'deidea'),
        'section'  => 'deidea_studios',
        'type'     => 'text',
    ]);

    $wp_customize->add_setting('deidea_haifa_email', ['default' => 'Haifa@deidea.net']);
    $wp_customize->add_control('deidea_haifa_email', [
        'label'    => __('Haifa Email', 'deidea'),
        'section'  => 'deidea_studios',
        'type'     => 'text',
    ]);

    // Copyright
    $wp_customize->add_setting('deidea_copyright', [
        'default' => '©2026 De-iDEA Labs Ltd | [B.E.A.D] · Haifa: +972 (0) 4851 6001 · London: +44 (0) 2081 4440 90'
    ]);
    $wp_customize->add_control('deidea_copyright', [
        'label'    => __('Footer Copyright', 'deidea'),
        'section'  => 'deidea_studios',
        'type'     => 'textarea',
    ]);
}
add_action('customize_register', 'deidea_customize_register');

// 5. Contact Form Handler (AJAX or POST)
function deidea_handle_contact_submission() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deidea_contact_submit'])) {
        if (!wp_verify_nonce($_POST['contact_nonce'] ?? '', 'deidea_contact_action')) {
            wp_die(__('Security verification failed', 'deidea'));
        }

        $name    = sanitize_text_field($_POST['name'] ?? '');
        $email   = sanitize_email($_POST['email'] ?? '');
        $office  = sanitize_text_field($_POST['office'] ?? 'London');
        $subject = sanitize_text_field($_POST['subject'] ?? 'Website Inquiry');
        $message = sanitize_textarea_field($_POST['message'] ?? '');

        $recipient = ($office === 'Haifa') 
            ? get_theme_mod('deidea_haifa_email', 'Haifa@deidea.net')
            : get_theme_mod('deidea_london_email', 'London@deidea.net');

        $headers = ['Content-Type: text/html; charset=UTF-8', "Reply-To: $name <$email>"];
        $body = "<h2>New Contact Message from De-iDEA Labs Website</h2>";
        $body .= "<p><strong>Name:</strong> $name</p>";
        $body .= "<p><strong>Email:</strong> $email</p>";
        $body .= "<p><strong>Studio:</strong> $office</p>";
        $body .= "<p><strong>Subject:</strong> $subject</p>";
        $body .= "<p><strong>Message:</strong><br>" . nl2br($message) . "</p>";

        wp_mail($recipient, "[$office Studio] $subject", $body, $headers);
        set_transient('deidea_contact_success_' . md5($email), true, 60);
        wp_safe_redirect(add_query_arg('sent', '1', wp_get_referer()));
        exit;
    }
}
add_action('init', 'deidea_handle_contact_submission');
