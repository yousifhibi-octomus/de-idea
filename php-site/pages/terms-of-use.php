<?php
require_once __DIR__ . '/../includes/overrides.php';
$c = get_site_content();
$pageTitle = 'Terms of Use | ' . ($c['site_title'] ?? 'De-iDEA Labs | [B.E.A.D]');
include __DIR__ . '/../includes/header.php';
?>
<main class="page-main" id="main-content" style="max-width:960px;margin:0 auto;padding:8rem 2rem 5rem;color:#fff;line-height:1.7;">
    <p style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.08em;color:rgba(255,255,255,0.6);margin-bottom:0.75rem;">Legal</p>
    <h1 style="font-size:clamp(2rem,4vw,3.25rem);line-height:1.15;margin:0 0 1rem;font-weight:500;">Terms of Use</h1>
    <p style="color:rgba(255,255,255,0.6);font-size:0.9rem;margin-bottom:3rem;">Last updated: <?= date('F Y') ?></p>

    <section style="margin-bottom:2.25rem;">
        <h2 style="font-size:1.35rem;font-weight:500;margin-bottom:0.6rem;">1. Acceptance of Terms</h2>
        <p>By accessing and using this website, you agree to be bound by these Terms of Use and all applicable laws and regulations. If you do not agree with any part of these terms, please refrain from using this site.</p>
    </section>

    <section style="margin-bottom:2.25rem;">
        <h2 style="font-size:1.35rem;font-weight:500;margin-bottom:0.6rem;">2. Intellectual Property</h2>
        <p>All architectural designs, drawings, photographs, 3D visualisations, text, software concepts (including Octomus and Evolvectonic), graphics, and trademarks displayed on this website are the intellectual property of De-iDEA Labs Ltd | [B.E.A.D] or its respective licensors. You may not reproduce, distribute, modify, or republish any material from this site without prior written permission.</p>
    </section>

    <section style="margin-bottom:2.25rem;">
        <h2 style="font-size:1.35rem;font-weight:500;margin-bottom:0.6rem;">3. Use of Website</h2>
        <p>This website is provided for informational and portfolio purposes only. You agree not to use the site for any unlawful purpose or in any way that could damage, disable, or impair its operation.</p>
    </section>

    <section style="margin-bottom:2.25rem;">
        <h2 style="font-size:1.35rem;font-weight:500;margin-bottom:0.6rem;">4. Limitation of Liability</h2>
        <p>De-iDEA Labs Ltd | [B.E.A.D] provides this website on an “as is” basis and makes no warranties, express or implied, regarding the accuracy or completeness of its content. To the fullest extent permitted by law, we shall not be liable for any direct, indirect, or consequential damages arising from your use of this website.</p>
    </section>

    <section style="margin-bottom:2.25rem;">
        <h2 style="font-size:1.35rem;font-weight:500;margin-bottom:0.6rem;">5. Contact</h2>
        <p>For permissions, legal inquiries, or questions regarding these Terms of Use, please reach out via our <a href="/contact" style="color:#fff;text-decoration:underline;">Contact</a> page.</p>
    </section>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
