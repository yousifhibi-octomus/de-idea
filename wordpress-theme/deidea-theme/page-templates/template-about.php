<?php
/**
 * Template Name: About Us Page
 */
get_header();

$theme_uri = get_template_directory_uri();
?>

<style>
.about-hero {
    position: relative;
    min-height: 55vh;
    display: flex;
    align-items: flex-end;
    padding: 7rem 0 4rem;
    background: #0a0a0a;
    overflow: hidden;
    border-bottom: 1px solid rgba(255,255,255,0.12);
}
.about-hero-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.35;
}
.about-hero-inner {
    position: relative;
    z-index: 2;
}
.section-tag {
    font-size: 0.72rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.6);
    margin-bottom: 0.8rem;
}
.display-title {
    font-size: clamp(2.4rem, 5vw, 4.4rem);
    font-weight: 300;
    line-height: 1.05;
}
.split-section {
    padding: 5rem 0;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
.split-grid {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    gap: 4rem;
    align-items: center;
}
@media (max-width: 900px) { .split-grid { grid-template-columns: 1fr; gap: 2.5rem; } }
.split-heading {
    font-size: clamp(1.8rem, 2.5vw, 2.6rem);
    font-weight: 400;
    line-height: 1.18;
    margin-bottom: 1.5rem;
}
.split-body {
    font-size: 1.05rem;
    line-height: 1.75;
    color: rgba(255,255,255,0.78);
    margin-bottom: 1.25rem;
}
.founder-box {
    max-width: 440px;
    border: 1px solid rgba(255,255,255,0.15);
}
</style>

<div class="about-hero">
    <img src="<?php echo esc_url($theme_uri . '/assets/media-deidea/projects/kufr-manda/f527f4cb77.jpg'); ?>" class="about-hero-bg" alt="De-iDEA Labs Architecture">
    <div class="container about-hero-inner">
        <p class="section-tag"><?php esc_html_e('About Us', 'deidea'); ?></p>
        <h1 class="display-title"><?php esc_html_e('Creation and Excellence', 'deidea'); ?></h1>
    </div>
</div>

<section class="split-section">
    <div class="container split-grid">
        <div>
            <p class="section-tag"><?php esc_html_e('Profile', 'deidea'); ?></p>
            <h2 class="split-heading"><?php esc_html_e('De-iDEA Labs Ltd | [B.E.A.D]', 'deidea'); ?></h2>
            <p class="split-body"><?php esc_html_e('De-iDEA Labs Ltd | [B.E.A.D] is an emergent architectural and design practice based between London and Haifa. Established by Dr. Abed E. Badran in 2012, the practice operates in the post-geographical era as a cloud-based studio of architects, designers, and engineers collaborating globally.', 'deidea'); ?></p>
            <p class="split-body"><?php esc_html_e('Recognised for projects in architecture, urban design, structural engineering, industrial design, and research — spanning housing, commerce, fair yards, industrial parks, workspace, education, preservation, culture, and furniture design.', 'deidea'); ?></p>
            <p class="split-body"><?php esc_html_e('De-iDEA Labs is also the home developer of Octomus, a platform for collaboration intelligence, and Evolvectonic, an agent for morphogenesis processing.', 'deidea'); ?></p>
        </div>
        <div>
            <img src="<?php echo esc_url($theme_uri . '/assets/media-deidea/projects/3766910fd9.jpg'); ?>" alt="De-iDEA Design">
        </div>
    </div>
</section>

<section class="split-section">
    <div class="container split-grid">
        <div>
            <img src="<?php echo esc_url($theme_uri . '/assets/media-deidea/projects/a905fa9f64.jpg'); ?>" alt="De-iDEA Vision">
        </div>
        <div>
            <p class="section-tag"><?php esc_html_e('Vision', 'deidea'); ?></p>
            <h2 class="split-heading"><?php esc_html_e('Sensation in Motion', 'deidea'); ?></h2>
            <p class="split-body"><?php esc_html_e('"Architecture is something that you can see, you can touch, you can hear and you can smell." Architecture is also a lifeform that breathes, evolves, and transforms — because nature and design tempt, follow, and transcend one another.', 'deidea'); ?></p>
            <p class="split-body"><?php esc_html_e('Guided by interdisciplinary and experimental design, our team approaches every commission with parametric modeling and digital fabrication, crafting post-typological tectonics where structure and culture are woven together.', 'deidea'); ?></p>
        </div>
    </div>
</section>

<section class="split-section">
    <div class="container split-grid">
        <div>
            <p class="section-tag"><?php esc_html_e('Leadership', 'deidea'); ?></p>
            <h2 class="split-heading"><?php esc_html_e('Dr. Abed E. Badran', 'deidea'); ?></h2>
            <p class="split-body"><?php esc_html_e('Founder, Principal Architect & Structural Designer [PhD, MSc ID Hons., B.Arch Dist., BSc SE]. Dr. Badran holds a PhD in Architecture from the Welsh School of Architecture, Cardiff University, an M.Sc. in Industrial Design from the Technion, Haifa, a Diploma in Parametric Design from ControlMad, Madrid, and a B.Sc. in Civil & Structural Engineering from the Technion.', 'deidea'); ?></p>
        </div>
        <div class="founder-box">
            <img src="<?php echo esc_url($theme_uri . '/assets/media-deidea/people/51551fd23c.jpg'); ?>" alt="Dr. Abed E. Badran">
        </div>
    </div>
</section>

<?php get_footer(); ?>
