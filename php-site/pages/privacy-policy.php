<?php
require_once __DIR__ . '/../includes/site-header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="dark-page">
<main class="page-main" id="main-content" style="max-width:960px;margin:0 auto;padding:calc(var(--header-height) + 3rem) 2rem 5rem;color:#fff;line-height:1.7;">
    <p style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.08em;color:rgba(255,255,255,0.6);margin-bottom:0.75rem;">Legal</p>
    <h1 style="font-size:clamp(2rem,4vw,3.25rem);line-height:1.15;margin:0 0 1rem;font-weight:500;">Privacy Policy</h1>
    <p style="color:rgba(255,255,255,0.6);font-size:0.9rem;margin-bottom:3rem;">Last updated: <?= date('F Y') ?></p>

    <section style="margin-bottom:2.25rem;">
        <h2 style="font-size:1.35rem;font-weight:500;margin-bottom:0.6rem;">1. Who We Are</h2>
        <p>De-iDEA Labs Ltd | [B.E.A.D] (“De-iDEA Labs”, “we”, “our”, “us”) is an architectural, urban design, structural engineering, industrial design, and computational research practice operating between London, United Kingdom and Haifa. If you have any questions about this Privacy Policy, please contact us at <a href="mailto:<?= htmlspecialchars($c['contact_london_email'] ?? 'London@deidea.net') ?>" style="color:#fff;text-decoration:underline;"><?= htmlspecialchars($c['contact_london_email'] ?? 'London@deidea.net') ?></a> or <a href="mailto:<?= htmlspecialchars($c['contact_haifa_email'] ?? 'Haifa@deidea.net') ?>" style="color:#fff;text-decoration:underline;"><?= htmlspecialchars($c['contact_haifa_email'] ?? 'Haifa@deidea.net') ?></a>.</p>
    </section>

    <section style="margin-bottom:2.25rem;">
        <h2 style="font-size:1.35rem;font-weight:500;margin-bottom:0.6rem;">2. Information We Collect</h2>
        <p>When you visit our website or submit an inquiry through our <a href="/contact" style="color:#fff;text-decoration:underline;">Contact</a> page, we may collect personal information that you voluntarily provide, including your name, email address, phone number, organisation, and message content. We may also collect standard technical data such as browser type and pages visited for site performance and security.</p>
    </section>

    <section style="margin-bottom:2.25rem;">
        <h2 style="font-size:1.35rem;font-weight:500;margin-bottom:0.6rem;">3. How We Use Your Information</h2>
        <p>We use the information we collect solely to respond to your inquiries, collaborate on architectural or design commissions, improve our website, and comply with applicable legal obligations. We do not sell, rent, or trade your personal data to third parties.</p>
    </section>

    <section style="margin-bottom:2.25rem;">
        <h2 style="font-size:1.35rem;font-weight:500;margin-bottom:0.6rem;">4. Data Retention &amp; Security</h2>
        <p>We retain personal information only for as long as necessary to fulfil the purposes for which it was collected or as required by law. We implement appropriate technical and organisational measures to protect your data against unauthorised access, loss, or misuse.</p>
    </section>

    <section style="margin-bottom:2.25rem;">
        <h2 style="font-size:1.35rem;font-weight:500;margin-bottom:0.6rem;">5. Your Rights</h2>
        <p>You may request access to, correction of, or deletion of your personal data at any time by contacting our London or Haifa studio.</p>
    </section>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
