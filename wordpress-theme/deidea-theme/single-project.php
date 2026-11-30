<?php
/**
 * Single Project Template
 */
get_header();

$theme_uri = get_template_directory_uri();
$loc = get_post_meta(get_the_ID(), 'location', true);
$year = get_post_meta(get_the_ID(), 'year', true);
$thumb = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'full') : ($theme_uri . '/assets/media-deidea/projects/a905fa9f64.jpg');
?>

<style>
.project-single-hero {
    position: relative;
    min-height: 70vh;
    display: flex;
    align-items: flex-end;
    padding: 8rem 0 4rem;
    background: #000;
    overflow: hidden;
}
.hero-media-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.55;
}
.hero-scrim {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.85) 100%);
}
.project-hero-inner {
    position: relative;
    z-index: 2;
    max-width: 1100px;
}
.project-meta-pill {
    display: inline-block;
    padding: 0.25rem 0.65rem;
    border: 1px solid rgba(255,255,255,0.25);
    font-size: 0.72rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin-bottom: 1rem;
}
.project-single-hero h1 {
    font-size: clamp(2.4rem, 5.5vw, 4.8rem);
    font-weight: 300;
    line-height: 1.05;
    margin-bottom: 1rem;
}
.project-subhead {
    font-size: 1.15rem;
    color: rgba(255,255,255,0.75);
}
.project-content-section {
    padding: 5rem 0 7rem;
    border-top: 1px solid rgba(255,255,255,0.12);
}
.project-body-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 4rem;
}
@media (max-width: 900px) { .project-body-grid { grid-template-columns: 1fr; gap: 2rem; } }
.project-main-text {
    font-size: 1.15rem;
    line-height: 1.8;
    color: rgba(255,255,255,0.85);
}
.project-sidebar {
    border-left: 1px solid rgba(255,255,255,0.12);
    padding-left: 2rem;
}
@media (max-width: 900px) { .project-sidebar { border-left: none; padding-left: 0; border-top: 1px solid rgba(255,255,255,0.12); padding-top: 2rem; } }
.sidebar-item {
    margin-bottom: 1.5rem;
}
.sidebar-label {
    font-size: 0.72rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.5);
    margin-bottom: 0.3rem;
}
.sidebar-val {
    font-size: 1rem;
}
</style>

<div class="project-single-hero">
    <img src="<?php echo esc_url($thumb); ?>" class="hero-media-bg" alt="<?php the_title_attribute(); ?>">
    <div class="hero-scrim"></div>
    <div class="container project-hero-inner">
        <span class="project-meta-pill"><?php esc_html_e('De-iDEA Labs Portfolio', 'deidea'); ?></span>
        <h1><?php the_title(); ?></h1>
        <p class="project-subhead"><?php echo esc_html($loc ? "$loc · $year" : ''); ?></p>
    </div>
</div>

<div class="project-content-section">
    <div class="container project-body-grid">
        <div class="project-main-text">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
                    the_content();
                endwhile;
            endif;
            ?>
        </div>
        <div class="project-sidebar">
            <div class="sidebar-item">
                <div class="sidebar-label"><?php esc_html_e('Architect', 'deidea'); ?></div>
                <div class="sidebar-val">De-iDEA Labs Ltd | [B.E.A.D]</div>
            </div>
            <div class="sidebar-item">
                <div class="sidebar-label"><?php esc_html_e('Principal', 'deidea'); ?></div>
                <div class="sidebar-val">Dr. Abed E. Badran</div>
            </div>
            <?php if ($loc) : ?>
                <div class="sidebar-item">
                    <div class="sidebar-label"><?php esc_html_e('Location', 'deidea'); ?></div>
                    <div class="sidebar-val"><?php echo esc_html($loc); ?></div>
                </div>
            <?php endif; ?>
            <?php if ($year) : ?>
                <div class="sidebar-item">
                    <div class="sidebar-label"><?php esc_html_e('Year', 'deidea'); ?></div>
                    <div class="sidebar-val"><?php echo esc_html($year); ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
