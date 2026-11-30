<?php
/**
 * Template Name: Front Page
 * The main homepage template
 */
get_header();

$theme_uri = get_template_directory_uri();
$line1 = get_theme_mod('deidea_hero_line1', 'Creation');
$line2 = get_theme_mod('deidea_hero_line2', 'Design');
$line3 = get_theme_mod('deidea_hero_line3', 'Excellence');
?>

<style>
.home-hero {
    position: relative;
    height: 100vh;
    min-height: 600px;
    display: flex;
    align-items: flex-end;
    padding-bottom: 5rem;
    overflow: hidden;
    background: #000;
}
.home-hero-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.55;
}
.home-hero-scrim {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.85) 100%);
}
.hero-taglines {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    gap: 0.1rem;
}
.hero-taglines h1 {
    font-size: clamp(3.2rem, 8vw, 7.5rem);
    font-weight: 300;
    line-height: 0.95;
    letter-spacing: -0.03em;
    text-transform: uppercase;
}
.home-intro {
    padding: 7rem 0 5rem;
    border-top: 1px solid rgba(255,255,255,0.12);
    border-bottom: 1px solid rgba(255,255,255,0.12);
}
.intro-grid {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 4rem;
}
@media (max-width: 900px) { .intro-grid { grid-template-columns: 1fr; gap: 2rem; } }
.intro-tag {
    font-size: 0.72rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.6);
}
.intro-text h2 {
    font-size: clamp(1.8rem, 3.2vw, 3rem);
    font-weight: 400;
    line-height: 1.15;
    margin-bottom: 1.5rem;
}
.intro-text p {
    font-size: 1.15rem;
    line-height: 1.7;
    color: rgba(255,255,255,0.75);
}
.home-featured-projects {
    padding: 6rem 0;
}
.section-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 3rem;
}
.section-head h2 {
    font-size: 2.2rem;
    font-weight: 400;
}
.projects-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}
@media (max-width: 1024px) { .projects-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px) { .projects-grid { grid-template-columns: 1fr; } }
.project-card {
    display: flex;
    flex-direction: column;
    border: 1px solid rgba(255,255,255,0.12);
    background: rgba(255,255,255,0.02);
    transition: transform 0.25s, border-color 0.25s;
}
.project-card:hover {
    transform: translateY(-4px);
    border-color: rgba(255,255,255,0.35);
}
.project-card-thumb {
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: #111;
}
.project-card-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.project-card:hover .project-card-thumb img {
    transform: scale(1.05);
}
.project-card-body {
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.project-meta {
    font-size: 0.72rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.55);
}
.project-card-body h3 {
    font-size: 1.25rem;
    font-weight: 400;
}
</style>

<section class="home-hero">
    <img class="home-hero-bg" src="<?php echo esc_url($theme_uri . '/assets/media-deidea/projects/a905fa9f64.jpg'); ?>" alt="De-iDEA Labs Architecture">
    <div class="home-hero-scrim"></div>
    <div class="container hero-taglines">
        <h1><?php echo esc_html($line1); ?></h1>
        <h1><?php echo esc_html($line2); ?></h1>
        <h1><?php echo esc_html($line3); ?></h1>
    </div>
</section>

<section class="home-intro">
    <div class="container intro-grid">
        <div class="intro-tag"><?php esc_html_e('Practice Profile', 'deidea'); ?></div>
        <div class="intro-text">
            <h2><?php esc_html_e('Emergent architecture and design between London & Haifa', 'deidea'); ?></h2>
            <p><?php esc_html_e('De-iDEA Labs Ltd | [B.E.A.D] is an emergent architectural and design practice based between London and Haifa. Established by Dr. Abed Badran in 2012, our team of architects, urban designers, structural engineers, industrial designers, and software engineers collaborates globally across post-typological and morphogenetic architectures.', 'deidea'); ?></p>
        </div>
    </div>
</section>

<section class="home-featured-projects">
    <div class="container">
        <div class="section-head">
            <h2><?php esc_html_e('Selected Works', 'deidea'); ?></h2>
            <a href="<?php echo esc_url(home_url('/projects/')); ?>" style="text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.1em;"><?php esc_html_e('View All Projects →', 'deidea'); ?></a>
        </div>

        <div class="projects-grid">
            <?php
            $projects_query = new WP_Query([
                'post_type'      => 'project',
                'posts_per_page' => 6,
            ]);

            if ($projects_query->have_posts()) :
                while ($projects_query->have_posts()) : $projects_query->the_post();
                    $loc = get_post_meta(get_the_ID(), 'location', true);
                    $year = get_post_meta(get_the_ID(), 'year', true);
                    $thumb = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'large') : ($theme_uri . '/assets/media-deidea/projects/943383347b.jpg');
                    ?>
                    <a class="project-card" href="<?php the_permalink(); ?>">
                        <div class="project-card-thumb">
                            <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>">
                        </div>
                        <div class="project-card-body">
                            <span class="project-meta"><?php echo esc_html($loc ? "$loc · $year" : 'De-iDEA Labs'); ?></span>
                            <h3><?php the_title(); ?></h3>
                        </div>
                    </a>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                // Default fallback cards if no posts are imported yet
                $fallbacks = [
                    ['title' => 'Kufr-Manda Intermediate School', 'loc' => 'Kufr-Manda · 2024', 'img' => '/assets/media-deidea/projects/kufr-manda/f527f4cb77.jpg'],
                    ['title' => 'Conservation & Conversion of Dahir El Omar Castle', 'loc' => 'Shafa-Amr · 2015', 'img' => '/assets/media-deidea/news/IMG_4901.jpg'],
                    ['title' => 'Jericho Gate Urban Masterplan', 'loc' => 'Jericho · 2015', 'img' => '/assets/media-deidea/news/IMG_2571.jpg'],
                ];
                foreach ($fallbacks as $fb) :
                    ?>
                    <div class="project-card">
                        <div class="project-card-thumb">
                            <img src="<?php echo esc_url($theme_uri . $fb['img']); ?>" alt="<?php echo esc_attr($fb['title']); ?>">
                        </div>
                        <div class="project-card-body">
                            <span class="project-meta"><?php echo esc_html($fb['loc']); ?></span>
                            <h3><?php echo esc_html($fb['title']); ?></h3>
                        </div>
                    </div>
                    <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
