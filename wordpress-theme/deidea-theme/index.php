<?php
/**
 * Generic Fallback Index Template
 */
get_header();
?>

<div style="padding: 9rem 0 6rem;">
    <div class="container">
        <h1 style="font-size: 2.5rem; margin-bottom: 2rem; font-weight: 300;"><?php esc_html_e('De-iDEA Labs', 'deidea'); ?></h1>
        <div style="font-size: 1.1rem; line-height: 1.8; color: rgba(255,255,255,0.8); max-width: 800px;">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
                    the_content();
                endwhile;
            else :
                echo '<p>' . esc_html__('No content found.', 'deidea') . '</p>';
            endif;
            ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
