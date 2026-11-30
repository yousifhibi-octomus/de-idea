<?php
/**
 * Single Post / Dispatch Template
 */
get_header();

$theme_uri = get_template_directory_uri();
$thumb = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'full') : ($theme_uri . '/assets/media-deidea/projects/a905fa9f64.jpg');
?>

<style>
.post-hero {
    padding: 8rem 0 3rem;
    border-bottom: 1px solid rgba(255,255,255,0.12);
}
.back-link {
    display: inline-block;
    font-size: 0.72rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.6);
    margin-bottom: 1.5rem;
}
.back-link:hover { color: #fff; }
.post-date {
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.5);
    margin-bottom: 0.8rem;
}
.post-hero h1 {
    font-size: clamp(2rem, 4vw, 3.8rem);
    font-weight: 300;
    line-height: 1.1;
    max-width: 1000px;
}
.post-media {
    padding: 2.5rem 0 0;
}
.post-media img {
    max-height: 70vh;
    width: 100%;
    object-fit: cover;
    border: 1px solid rgba(255,255,255,0.12);
}
.post-body {
    padding: 3rem 0 6rem;
}
.post-body-text {
    font-size: 1.15rem;
    line-height: 1.85;
    color: rgba(255,255,255,0.85);
    max-width: 850px;
}
</style>

<article>
    <div class="post-hero">
        <div class="container">
            <a class="back-link" href="<?php echo esc_url(home_url('/media-hub/')); ?>">← <?php esc_html_e('Back to Media Hub', 'deidea'); ?></a>
            <div class="post-date"><?php echo esc_html(get_the_date()); ?></div>
            <h1><?php the_title(); ?></h1>
        </div>
    </div>

    <div class="post-media">
        <div class="container">
            <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>">
        </div>
    </div>

    <div class="post-body">
        <div class="container post-body-text">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
                    the_content();
                endwhile;
            endif;
            ?>
        </div>
    </div>
</article>

<?php get_footer(); ?>
