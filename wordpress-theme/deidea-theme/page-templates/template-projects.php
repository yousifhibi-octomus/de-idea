<?php
/**
 * Template Name: Projects Page
 */
get_header();

$theme_uri = get_template_directory_uri();
?>

<style>
.page-hero {
    padding: 8rem 0 3.5rem;
    background: #080808;
    border-bottom: 1px solid rgba(255,255,255,0.12);
}
.kicker {
    font-size: 0.72rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.6);
    margin-bottom: 0.8rem;
}
.page-hero h1 {
    font-size: clamp(2.5rem, 5vw, 4.5rem);
    font-weight: 300;
    line-height: 1.05;
}
.projects-archive {
    padding: 5rem 0;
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

<div class="page-hero">
    <div class="container">
        <div class="kicker"><?php esc_html_e('Architecture & Design Practice', 'deidea'); ?></div>
        <h1><?php esc_html_e('All Projects', 'deidea'); ?></h1>
    </div>
</div>

<div class="projects-archive">
    <div class="container">
        <div class="projects-grid">
            <?php
            $projects = new WP_Query([
                'post_type'      => 'project',
                'posts_per_page' => -1,
            ]);

            if ($projects->have_posts()) :
                while ($projects->have_posts()) : $projects->the_post();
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
                // Read from local json backup so theme renders immediately out of the box
                $json_file = get_template_directory() . '/assets/data/deidea.json';
                $data = file_exists($json_file) ? json_decode(file_get_contents($json_file), true) : [];
                $items = $data['projects'] ?? [];

                foreach ($items as $item) :
                    $img = !empty($item['image']) ? ($theme_uri . '/assets' . $item['image']) : ($theme_uri . '/assets/media-deidea/projects/943383347b.jpg');
                    ?>
                    <div class="project-card">
                        <div class="project-card-thumb">
                            <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($item['title']); ?>">
                        </div>
                        <div class="project-card-body">
                            <span class="project-meta"><?php echo esc_html(($item['location'] ?? '') . ' · ' . ($item['year'] ?? '')); ?></span>
                            <h3><?php echo esc_html($item['title']); ?></h3>
                        </div>
                    </div>
                    <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
