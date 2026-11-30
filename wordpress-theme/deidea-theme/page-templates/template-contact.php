<?php
/**
 * Template Name: Contact Page
 */
get_header();

$theme_uri = get_template_directory_uri();
$london_phone = get_theme_mod('deidea_london_phone', '+44 (0) 2081 4440 90');
$london_email = get_theme_mod('deidea_london_email', 'London@deidea.net');
$haifa_phone = get_theme_mod('deidea_haifa_phone', '+972 (0) 4851 6001');
$haifa_email = get_theme_mod('deidea_haifa_email', 'Haifa@deidea.net');
$sent = isset($_GET['sent']) && $_GET['sent'] === '1';
?>

<style>
.contact-hero {
    position: relative;
    min-height: 48vh;
    display: flex;
    align-items: flex-end;
    padding: 7rem 0 3.5rem;
    background: #0a0a0a;
    overflow: hidden;
    border-bottom: 1px solid rgba(255,255,255,0.12);
}
.contact-hero-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.38;
}
.contact-hero-inner {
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
.contact-body {
    padding: 5rem 0;
}
.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1.35fr;
    gap: 4rem;
}
@media (max-width: 900px) { .contact-grid { grid-template-columns: 1fr; gap: 3rem; } }
.office-block {
    padding-bottom: 2rem;
    margin-bottom: 2rem;
    border-bottom: 1px solid rgba(255,255,255,0.12);
}
.office-city {
    font-size: 1.4rem;
    font-weight: 400;
    margin-bottom: 0.8rem;
}
.office-line {
    font-size: 0.95rem;
    color: rgba(255,255,255,0.8);
    margin-bottom: 0.3rem;
}
.form-card {
    border: 1px solid rgba(255,255,255,0.12);
    padding: 2.5rem;
    background: rgba(255,255,255,0.02);
}
.field-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
}
@media (max-width: 600px) { .field-row { grid-template-columns: 1fr; gap: 0; } }
.field {
    margin-bottom: 1.25rem;
}
.field label {
    display: block;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: rgba(255,255,255,0.6);
    margin-bottom: 0.4rem;
}
.field input, .field select, .field textarea {
    width: 100%;
    padding: 0.75rem 0.9rem;
    background: #000;
    border: 1px solid rgba(255,255,255,0.2);
    color: #fff;
    font: inherit;
    font-size: 0.95rem;
}
.field textarea { min-height: 130px; }
.field input:focus, .field select:focus, .field textarea:focus {
    outline: none;
    border-color: #fff;
}
.submit-btn {
    display: inline-flex;
    padding: 0.85rem 2.2rem;
    background: #fff;
    color: #000;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    font-size: 0.8rem;
    border: 1px solid #fff;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
}
.submit-btn:hover {
    background: transparent;
    color: #fff;
}
.alert-ok {
    padding: 1rem;
    margin-bottom: 1.5rem;
    border: 1px solid rgba(16, 185, 129, 0.5);
    background: rgba(16, 185, 129, 0.1);
    color: #a7f3d0;
}
</style>

<div class="contact-hero">
    <img src="<?php echo esc_url($theme_uri . '/assets/media-deidea/projects/a905fa9f64.jpg'); ?>" class="contact-hero-bg" alt="De-iDEA Labs Studios">
    <div class="container contact-hero-inner">
        <p class="section-tag"><?php esc_html_e('Contact', 'deidea'); ?></p>
        <h1 class="display-title"><?php esc_html_e('London & Haifa Studios', 'deidea'); ?></h1>
    </div>
</div>

<div class="contact-body">
    <div class="container contact-grid">
        <div>
            <div class="office-block">
                <h2 class="office-city"><?php esc_html_e('London Studio', 'deidea'); ?></h2>
                <p class="office-line">Tel: <a href="tel:<?php echo esc_attr(preg_replace('/[^+\d]/', '', $london_phone)); ?>"><?php echo esc_html($london_phone); ?></a></p>
                <p class="office-line">Email: <a href="mailto:<?php echo esc_attr($london_email); ?>"><?php echo esc_html($london_email); ?></a></p>
                <p class="office-line" style="color:rgba(255,255,255,0.5); margin-top:0.4rem;">United Kingdom</p>
            </div>

            <div class="office-block">
                <h2 class="office-city"><?php esc_html_e('Haifa Studio', 'deidea'); ?></h2>
                <p class="office-line">Tel: <a href="tel:<?php echo esc_attr(preg_replace('/[^+\d]/', '', $haifa_phone)); ?>"><?php echo esc_html($haifa_phone); ?></a></p>
                <p class="office-line">Email: <a href="mailto:<?php echo esc_attr($haifa_email); ?>"><?php echo esc_html($haifa_email); ?></a></p>
                <p class="office-line" style="color:rgba(255,255,255,0.5); margin-top:0.4rem;">Haifa</p>
            </div>

            <div class="office-block" style="border-bottom:none;">
                <h2 class="office-city"><?php esc_html_e('General & Press', 'deidea'); ?></h2>
                <p class="office-line">Practice: De-iDEA Labs Ltd | [B.E.A.D]</p>
                <p class="office-line">Web: <a href="https://www.deidea.net/" target="_blank" rel="noopener">deidea.net</a></p>
            </div>
        </div>

        <div class="form-card">
            <?php if ($sent) : ?>
                <div class="alert-ok"><?php esc_html_e('Thank you — your enquiry has been sent to De-iDEA Labs.', 'deidea'); ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <?php wp_nonce_field('deidea_contact_action', 'contact_nonce'); ?>
                <input type="hidden" name="deidea_contact_submit" value="1">

                <div class="field-row">
                    <div class="field">
                        <label for="name"><?php esc_html_e('Name', 'deidea'); ?></label>
                        <input id="name" type="text" name="name" required>
                    </div>
                    <div class="field">
                        <label for="email"><?php esc_html_e('Email', 'deidea'); ?></label>
                        <input id="email" type="email" name="email" required>
                    </div>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="office"><?php esc_html_e('Studio', 'deidea'); ?></label>
                        <select id="office" name="office">
                            <option value="London"><?php esc_html_e('London Studio', 'deidea'); ?></option>
                            <option value="Haifa"><?php esc_html_e('Haifa Studio', 'deidea'); ?></option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="subject"><?php esc_html_e('Subject', 'deidea'); ?></label>
                        <input id="subject" type="text" name="subject" placeholder="Commission, Collaboration, Press...">
                    </div>
                </div>

                <div class="field">
                    <label for="message"><?php esc_html_e('Message', 'deidea'); ?></label>
                    <textarea id="message" name="message" required></textarea>
                </div>

                <button type="submit" class="submit-btn"><?php esc_html_e('Send Message →', 'deidea'); ?></button>
            </form>
        </div>
    </div>
</div>

<?php get_footer(); ?>
