<?php
/**
 * De-iDEA Labs Theme Footer
 */
$theme_uri = get_template_directory_uri();
$copyright = get_theme_mod('deidea_copyright', '©2026 De-iDEA Labs Ltd | [B.E.A.D] · Haifa: +972 (0) 4851 6001 · London: +44 (0) 2081 4440 90');
?>
</main><!-- #primary -->

<footer class="site-footer">
    <div class="container footer-inner">
        <span><?php echo esc_html($copyright); ?></span>
        <div class="footer-links">
            <?php
            if (has_nav_menu('footer')) {
                wp_nav_menu([
                    'theme_location' => 'footer',
                    'container'      => false,
                    'items_wrap'     => '%3$s',
                    'depth'          => 1,
                ]);
            } else {
                ?>
                <a href="<?php echo esc_url(home_url('/projects/')); ?>">Projects</a>
                <a href="<?php echo esc_url(home_url('/people/')); ?>">People</a>
                <a href="<?php echo esc_url(home_url('/about-us/')); ?>">About Us</a>
                <a href="<?php echo esc_url(home_url('/media-hub/')); ?>">Media Hub</a>
                <a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a>
                <?php
            }
            ?>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
