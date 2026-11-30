<?php
/**
 * Template Name: Media Hub Page
 */
get_header();

$theme_uri = get_template_directory_uri();
?>

<style>
.media-hero {
    position: relative;
    min-height: 44vh;
    display: flex;
    align-items: flex-end;
    padding: 7.5rem 0 3.25rem;
    background: #080808;
    overflow: hidden;
    border-bottom: 1px solid rgba(255,255,255,0.12);
}
.media-hero-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.35;
}
.media-hero-content {
    position: relative;
    z-index: 2;
    max-width: 900px;
}
.kicker {
    font-size: 0.72rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.65);
    margin-bottom: 0.8rem;
}
.media-hero h1 {
    font-size: clamp(2.4rem, 5vw, 4.4rem);
    font-weight: 300;
    line-height: 1.05;
    margin-bottom: 1rem;
}
.media-hero p {
    font-size: 1.1rem;
    line-height: 1.65;
    color: rgba(255,255,255,0.8);
}
.media-section {
    padding: 5rem 0;
}
.media-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}
@media (max-width: 1024px) { .media-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px) { .media-grid { grid-template-columns: 1fr; } }
.media-card {
    border: 1px solid rgba(255,255,255,0.12);
    background: rgba(255,255,255,0.02);
    display: flex;
    flex-direction: column;
    transition: border-color 0.25s, transform 0.25s;
}
.media-card:hover {
    border-color: rgba(255,255,255,0.35);
    transform: translateY(-3px);
}
.card-thumb {
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: #111;
}
.card-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.media-card:hover .card-thumb img {
    transform: scale(1.04);
}
.card-body {
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 0.8rem;
    flex: 1;
}
.meta-row {
    font-size: 0.72rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.55);
}
.card-body h3 {
    font-size: 1.25rem;
    font-weight: 400;
    line-height: 1.3;
}
.card-body p {
    font-size: 0.92rem;
    line-height: 1.65;
    color: rgba(255,255,255,0.72);
    flex: 1;
}
.read-more {
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    padding-top: 0.8rem;
    border-top: 1px solid rgba(255,255,255,0.08);
}
</style>

<div class="media-hero">
    <img class="media-hero-bg" src="<?php echo esc_url($theme_uri . '/assets/media-deidea/projects/a905fa9f64.jpg'); ?>" alt="De-iDEA Labs Media Hub">
    <div class="container media-hero-content">
        <div class="kicker"><?php esc_html_e('Media Hub — Dispatches & Press', 'deidea'); ?></div>
        <h1><?php esc_html_e('News, Conferences & Publications', 'deidea'); ?></h1>
        <p><?php esc_html_e('Studio announcements, international conference proceedings, invited competitions, and architectural research dispatches from De-iDEA Labs | [B.E.A.D].', 'deidea'); ?></p>
    </div>
</div>

<div class="media-section">
    <div class="container">
        <div class="media-grid">
            <?php
            $posts = new WP_Query([
                'post_type'      => 'post',
                'posts_per_page' => 12,
            ]);

            if ($posts->have_posts()) :
                while ($posts->have_posts()) : $posts->the_post();
                    $thumb = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'large') : ($theme_uri . '/assets/media-deidea/projects/a905fa9f64.jpg');
                    ?>
                    <article class="media-card">
                        <a href="<?php the_permalink(); ?>" class="card-thumb">
                            <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>">
                        </a>
                        <div class="card-body">
                            <div class="meta-row"><?php echo esc_html(get_the_date()); ?></div>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 25)); ?></p>
                            <a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e('Read More →', 'deidea'); ?></a>
                        </div>
                    </article>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                // Default fallback news
                $fallbacks = [
                    ['title' => 'Now Hiring Architects & Structural Designers', 'date' => '2016-01-01', 'img' => '/assets/media-deidea/news/we-are-hiring3.jpg', 'desc' => 'Leading positions in Haifa and London for computational architects and structural designers.'],
                    ['title' => 'Presenting Conservation and Conversion of Dahir El Omar Castle', 'date' => '2015-12-03', 'img' => '/assets/media-deidea/news/IMG_4901.jpg', 'desc' => 'De-iDEA Labs team presented the conservation and conversion of Dahir El Omar Castle to council board.'],
                    ['title' => 'Design at the Boundary Conference', 'date' => '2015-09-19', 'img' => '/assets/media-deidea/projects/08088235ee.jpg', 'desc' => '1st International Conference examining relationships between spatial boundaries and contemporary architecture.'],
                    ['title' => 'De-iDEA Labs Invited to Jericho Gate Competition', 'date' => '2015-04-27', 'img' => '/assets/media-deidea/news/IMG_2571.jpg', 'desc' => 'Invited competition proposing a civic and landscape connector across divided geographies.'],
                ];
                foreach ($fallbacks as $fb) :
                    ?>
                    <article class="media-card">
                        <div class="card-thumb">
                            <img src="<?php echo esc_url($theme_uri . $fb['img']); ?>" alt="<?php echo esc_attr($fb['title']); ?>">
                        </div>
                        <div class="card-body">
                            <div class="meta-row"><?php echo esc_html($fb['date']); ?></div>
                            <h3><?php echo esc_html($fb['title']); ?></h3>
                            <p><?php echo esc_html($fb['desc']); ?></p>
                            <span class="read-more"><?php esc_html_e('Read Dispatch →', 'deidea'); ?></span>
                        </div>
                    </article>
                    <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
