<?php
/**
 * Template Name: People / Team Page
 */
get_header();

$theme_uri = get_template_directory_uri();
?>

<style>
.people-hero {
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
.people-hero h1 {
    font-size: clamp(2.5rem, 5vw, 4.5rem);
    font-weight: 300;
    line-height: 1.05;
}
.people-archive {
    padding: 5rem 0;
}
.people-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2.5rem;
}
@media (max-width: 1024px) { .people-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px) { .people-grid { grid-template-columns: 1fr; } }
.person-card {
    border: 1px solid rgba(255,255,255,0.12);
    background: rgba(255,255,255,0.02);
    display: flex;
    flex-direction: column;
}
.person-thumb {
    aspect-ratio: 4 / 5;
    overflow: hidden;
    background: #111;
}
.person-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    filter: grayscale(100%);
    transition: filter 0.3s;
}
.person-card:hover .person-thumb img {
    filter: grayscale(0%);
}
.person-body {
    padding: 1.5rem;
}
.person-role {
    font-size: 0.72rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.55);
    margin-bottom: 0.4rem;
}
.person-body h3 {
    font-size: 1.3rem;
    font-weight: 400;
    margin-bottom: 0.6rem;
}
.person-body p {
    font-size: 0.9rem;
    line-height: 1.6;
    color: rgba(255,255,255,0.7);
}
</style>

<div class="people-hero">
    <div class="container">
        <div class="kicker"><?php esc_html_e('De-iDEA Labs Team', 'deidea'); ?></div>
        <h1><?php esc_html_e('People', 'deidea'); ?></h1>
    </div>
</div>

<div class="people-archive">
    <div class="container">
        <div class="people-grid">
            <?php
            $team_query = new WP_Query([
                'post_type'      => 'team_member',
                'posts_per_page' => -1,
            ]);

            if ($team_query->have_posts()) :
                while ($team_query->have_posts()) : $team_query->the_post();
                    $role = get_post_meta(get_the_ID(), 'role', true);
                    $thumb = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'large') : ($theme_uri . '/assets/media-deidea/people/51551fd23c.jpg');
                    ?>
                    <div class="person-card">
                        <div class="person-thumb">
                            <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>">
                        </div>
                        <div class="person-body">
                            <div class="person-role"><?php echo esc_html($role ?: 'Architect & Designer'); ?></div>
                            <h3><?php the_title(); ?></h3>
                            <p><?php the_excerpt(); ?></p>
                        </div>
                    </div>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                // Default fallback team members
                $fallbacks = [
                    ['name' => 'Dr. Abed E. Badran', 'role' => 'Principal Architect & Structural Designer', 'img' => '/assets/media-deidea/people/51551fd23c.jpg', 'bio' => 'Founder of De-iDEA Labs. PhD WSA, M.Sc. ID Technion, Diploma Parametric Design Madrid, B.Sc. Civil & Structural Engineering Technion.'],
                    ['name' => 'Dr. Robert Phillips', 'role' => 'Senior Design Researcher', 'img' => '/assets/media-deidea/people/3506009193.jpg', 'bio' => 'Design researcher specializing in smart materials and circular architectural methodologies.'],
                    ['name' => 'Abeer Badran', 'role' => 'Director of Operations', 'img' => '/assets/media-deidea/people/646462c2e4.jpg', 'bio' => 'Directing studio operations and international commissions across London and Haifa.'],
                    ['name' => 'Baraa Badran', 'role' => 'Architect & Computational Designer', 'img' => '/assets/media-deidea/people/7192a5ad4a.jpg', 'bio' => 'Leading parametric computational geometry, algorithmic structural optimization, and digital prototyping.'],
                    ['name' => 'Jad Badran', 'role' => 'Software Engineer & AI Researcher', 'img' => '/assets/media-deidea/people/8c4c8efa25.jpg', 'bio' => 'Developing Octomus AI collaboration models and Evolvectonic morphogenesis automation.'],
                ];
                foreach ($fallbacks as $fb) :
                    ?>
                    <div class="person-card">
                        <div class="person-thumb">
                            <img src="<?php echo esc_url($theme_uri . $fb['img']); ?>" alt="<?php echo esc_attr($fb['name']); ?>">
                        </div>
                        <div class="person-body">
                            <div class="person-role"><?php echo esc_html($fb['role']); ?></div>
                            <h3><?php echo esc_html($fb['name']); ?></h3>
                            <p><?php echo esc_html($fb['bio']); ?></p>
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
