<?php
session_start();
require_once __DIR__ . '/../includes/overrides.php';
require_once __DIR__ . '/../config/database.php';
$c = get_site_content();
$logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo.svg'));

if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(24));
}

$sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['contact_csrf'], (string)($_POST['csrf_token'] ?? ''))) {
        $error = 'Security check failed. Please refresh and try again.';
    } else {
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $office = trim((string)($_POST['office'] ?? 'London'));
        $subject = trim((string)($_POST['subject'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
            $error = 'Please fill in your name, a valid email address, and your message.';
        } else {
            try {
                $pdo = get_db();
                $ins = $pdo->prepare('INSERT INTO contact_submissions (target_office, sender_name, sender_email, subject, message_body, ip_address) VALUES (?, ?, ?, ?, ?, ?)');
                $ins->execute([
                    strtolower($office),
                    $name,
                    $email,
                    $subject,
                    $message,
                    (string)($_SERVER['REMOTE_ADDR'] ?? ''),
                ]);
            } catch (Throwable $e) {
                // Fall back to messages.json when MySQL is unavailable
            }
            $msgFile = __DIR__ . '/../data/messages.json';
            $list = is_file($msgFile) ? json_decode((string)file_get_contents($msgFile), true) : [];
            if (!is_array($list)) {
                $list = [];
            }
            $list[] = [
                'date' => date('Y-m-d H:i:s'),
                'name' => $name,
                'email' => $email,
                'office' => $office,
                'subject' => $subject,
                'message' => $message,
            ];
            file_put_contents($msgFile, json_encode($list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n");
            $sent = true;
        }
    }
}

$heroImg = trim((string)($c['contact_hero_image'] ?? '/media-deidea/projects/a905fa9f64.jpg'));
if ($heroImg === '' || !is_file(__DIR__ . '/..' . $heroImg)) {
    $heroImg = '/media-deidea/projects/943383347b.jpg';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact | <?= htmlspecialchars($c['site_title']) ?></title>
    <link rel="icon" href="/favicon-32x32.png" type="image/png">
    <link rel="icon" href="/favicon-16x16.png" type="image/png">
    <link rel="stylesheet" href="/typekit/fbk4ivn.css">
    <link rel="stylesheet" href="/typekit/xak8gpm.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body {
            background: #000000;
            color: #ffffff;
            font-family: "neue-haas-unica", "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        a { color: inherit; text-decoration: none; }
        .container { max-width: 1680px; padding-inline: clamp(1.25rem, 3vw, 2.5rem); width: 100%; }

        .site-header {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100; height: 68px;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 clamp(1.25rem, 3vw, 2.5rem);
            background: rgba(0, 0, 0, 0.35); backdrop-filter: blur(10px);
            color: #ffffff; transition: background 0.25s, color 0.25s;
        }
        .site-header:hover { background: #ffffff; color: #111111; }
        .site-header img { height: 32px; width: auto; display: block; transition: filter 0.25s; }
        .site-header:hover img { filter: invert(100%); }
        .header-nav { display: flex; flex-wrap: wrap; gap: 1.4rem; font-size: 0.72rem; letter-spacing: 0.08em; text-transform: uppercase; }
        @media (max-width: 820px) { .header-nav { display: none; } }

        .contact-hero {
            position: relative;
            min-height: 46vh;
            display: flex;
            align-items: flex-end;
            padding: 7rem 0 3.5rem;
            background: #0a0a0a;
            overflow: hidden;
        }
        .contact-hero-bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.38; }
        .contact-hero::after {
            content: ""; position: absolute; inset: 0;
            background: linear-gradient(to top, #000000 0%, rgba(0,0,0,0.25) 65%, rgba(0,0,0,0.5) 100%);
        }
        .contact-hero-inner { position: relative; z-index: 2; }
        .section-tag { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; color: rgba(255,255,255,0.6); margin-bottom: 0.75rem; }
        .display-title { font-size: clamp(2.4rem, 5vw, 4.5rem); line-height: 1.06; letter-spacing: -0.025em; font-weight: 400; }

        .contact-body { padding: clamp(3rem, 6vw, 5.5rem) 0; border-top: 1px solid rgba(255,255,255,0.12); }
        .contact-grid { display: grid; grid-template-columns: 1fr; gap: 3.5rem; align-items: start; }
        @media (min-width: 960px) { .contact-grid { grid-template-columns: 1fr 1.35fr; gap: 5rem; } }

        .office-block { padding: 1.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.12); }
        .office-block:first-child { padding-top: 0; }
        .office-city { font-size: 1.5rem; font-weight: 400; letter-spacing: -0.02em; margin-bottom: 0.75rem; }
        .office-line { font-size: 1rem; color: rgba(255,255,255,0.82); margin-bottom: 0.35rem; }
        .office-line a { border-bottom: 1px solid rgba(255,255,255,0.35); padding-bottom: 1px; }
        .office-line a:hover { border-color: #ffffff; color: #ffffff; }

        .form-card { background: #0a0a0a; border: 1px solid rgba(255,255,255,0.14); padding: clamp(1.5rem, 3vw, 2.5rem); }
        .form-title { font-size: 1.5rem; font-weight: 400; letter-spacing: -0.02em; margin-bottom: 1.5rem; }
        .field-row { display: grid; grid-template-columns: 1fr; gap: 1.25rem; }
        @media (min-width: 640px) { .field-row { grid-template-columns: 1fr 1fr; } }
        .field { margin-bottom: 1.25rem; }
        .field label { display: block; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.06em; color: rgba(255,255,255,0.6); margin-bottom: 0.45rem; }
        .field input, .field select, .field textarea {
            width: 100%;
            background: #000000;
            border: 1px solid rgba(255,255,255,0.22);
            color: #ffffff;
            padding: 0.75rem 0.85rem;
            font: inherit;
            font-size: 0.96rem;
        }
        .field textarea { min-height: 130px; resize: vertical; }
        .field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: #ffffff; }
        .submit-btn {
            display: inline-flex; align-items: center; gap: 0.65rem;
            padding: 0.85rem 2rem;
            background: #ffffff; color: #000000;
            font: inherit; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.08em;
            border: 1px solid #ffffff; cursor: pointer; transition: background 0.2s, color 0.2s;
        }
        .submit-btn:hover { background: transparent; color: #ffffff; }

        .alert { padding: 0.9rem 1.1rem; margin-bottom: 1.5rem; font-size: 0.92rem; border: 1px solid; }
        .alert-ok { background: rgba(16, 185, 129, 0.12); border-color: rgba(16, 185, 129, 0.5); color: #a7f3d0; }
        .alert-err { background: rgba(239, 68, 68, 0.12); border-color: rgba(239, 68, 68, 0.5); color: #fecaca; }

        .deidea-footer { background: #0a0a0a; color: #fff; padding: 3.5rem 0 2.5rem; border-top: 1px solid rgba(255,255,255,0.12); }
        .deidea-footer-inner { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1.5rem; }
        .deidea-footer-links { display: flex; flex-wrap: wrap; gap: 1.5rem; font-size: 0.88rem; }
        .deidea-footer-links a { color: rgba(255,255,255,0.8); }
        .deidea-footer-copy { margin-top: 2rem; padding-top: 1.25rem; border-top: 1px solid rgba(255,255,255,0.12); font-size: 0.85rem; color: rgba(255,255,255,0.55); }
    </style>
</head>
<body>
<?php include __DIR__ . '/../includes/site-header.php'; ?>

<main style="background:#000;color:#fff;">
    <section class="contact-hero">
        <img src="<?= htmlspecialchars($heroImg) ?>" alt="De-iDEA Labs Studios" class="contact-hero-bg">
        <div class="container contact-hero-inner">
            <h1 class="display-title" style="font-size:clamp(2.75rem,6vw,5rem);font-weight:400;margin:0;">Contact Us</h1>
        </div>
    </section>

    <!-- Ask us anything -->
    <section style="padding:5rem 2.5rem;border-bottom:1px solid rgba(255,255,255,0.12);">
        <div class="container" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:3rem;align-items:start;">
            <div>
                <h2 style="font-size:clamp(1.75rem,3vw,2.5rem);font-weight:400;margin:0 0 0.75rem;">Ask us anything</h2>
                <p style="color:rgba(255,255,255,0.65);font-size:1rem;line-height:1.5;max-width:420px;margin:0;">Please use the form below to send us any questions and we will get back to you.</p>
            </div>
            <div>
                <?php if ($sent): ?>
                    <div class="alert alert-ok">Thank you — your message has been received by De-iDEA Labs.</div>
                <?php elseif ($error !== ''): ?>
                    <div class="alert alert-err"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form method="post" action="/contact" style="display:flex;flex-direction:column;gap:1.5rem;">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['contact_csrf']) ?>">
                    <div class="field">
                        <label for="name" style="font-size:0.75rem;letter-spacing:0.08em;text-transform:uppercase;color:rgba(255,255,255,0.7);">Full Name *</label>
                        <input id="name" type="text" name="name" placeholder="Enter your name" required style="background:transparent;border:none;border-bottom:1px solid rgba(255,255,255,0.25);padding:0.75rem 0;color:#fff;width:100%;">
                    </div>
                    <div class="field">
                        <label for="email" style="font-size:0.75rem;letter-spacing:0.08em;text-transform:uppercase;color:rgba(255,255,255,0.7);">Email Address *</label>
                        <input id="email" type="email" name="email" placeholder="Enter your email address" required style="background:transparent;border:none;border-bottom:1px solid rgba(255,255,255,0.25);padding:0.75rem 0;color:#fff;width:100%;">
                    </div>
                    <div class="field">
                        <label for="office" style="font-size:0.75rem;letter-spacing:0.08em;text-transform:uppercase;color:rgba(255,255,255,0.7);">Studio</label>
                        <select id="office" name="office" style="background:#000;border:none;border-bottom:1px solid rgba(255,255,255,0.25);padding:0.75rem 0;color:#fff;width:100%;">
                            <option value="London">London Studio (<?= htmlspecialchars((string)($c['contact_london_email'] ?? 'London@deidea.net')) ?>)</option>
                            <option value="Haifa">Haifa Studio (<?= htmlspecialchars((string)($c['contact_haifa_email'] ?? 'Haifa@deidea.net')) ?>)</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="message" style="font-size:0.75rem;letter-spacing:0.08em;text-transform:uppercase;color:rgba(255,255,255,0.7);">Your Enquiry *</label>
                        <textarea id="message" name="message" rows="4" required style="background:transparent;border:none;border-bottom:1px solid rgba(255,255,255,0.25);padding:0.75rem 0;color:#fff;width:100%;resize:vertical;"></textarea>
                    </div>
                    <div>
                        <button type="submit" class="submit-btn">Submit <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;flex-shrink:0;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Our locations -->
    <section style="padding:5rem 2.5rem;border-bottom:1px solid rgba(255,255,255,0.12);">
        <div class="container" style="display:grid;grid-template-columns:1fr 2fr;gap:3rem;align-items:start;">
            <p style="font-size:0.9rem;color:rgba(255,255,255,0.7);margin:0;">Our locations</p>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:2.5rem;">
                <div>
                    <img src="<?= htmlspecialchars((string)($c['about_img_1'] ?? '/media-deidea/projects/3766910fd9.jpg')) ?>" alt="London Studio" style="width:100%;aspect-ratio:16/10;object-fit:cover;margin-bottom:1.25rem;display:block;">
                    <h3 style="font-size:1.1rem;font-weight:500;margin:0 0 0.5rem;">London Studio</h3>
                    <p style="color:rgba(255,255,255,0.75);font-size:0.95rem;line-height:1.6;margin:0;">
                        <?= htmlspecialchars((string)($c['contact_london_location'] ?? 'United Kingdom')) ?><br>
                        Phone: <a href="tel:<?= htmlspecialchars(preg_replace('/[^+\d]/', '', (string)($c['contact_london_phone'] ?? ''))) ?>" style="color:#fff;"><?= htmlspecialchars((string)($c['contact_london_phone'] ?? '+44 (0) 2081 4440 90')) ?></a><br>
                        Email: <a href="mailto:<?= htmlspecialchars((string)($c['contact_london_email'] ?? 'London@deidea.net')) ?>" style="color:#fff;"><?= htmlspecialchars((string)($c['contact_london_email'] ?? 'London@deidea.net')) ?></a>
                    </p>
                </div>
                <div>
                    <img src="<?= htmlspecialchars((string)($c['about_img_2'] ?? '/media-deidea/projects/1fe5667ae4.jpg')) ?>" alt="Haifa Studio" style="width:100%;aspect-ratio:16/10;object-fit:cover;margin-bottom:1.25rem;display:block;">
                    <h3 style="font-size:1.1rem;font-weight:500;margin:0 0 0.5rem;">Haifa Studio</h3>
                    <p style="color:rgba(255,255,255,0.75);font-size:0.95rem;line-height:1.6;margin:0;">
                        <?= htmlspecialchars((string)($c['contact_haifa_location'] ?? 'Haifa')) ?><br>
                        Phone: <a href="tel:<?= htmlspecialchars(preg_replace('/[^+\d]/', '', (string)($c['contact_haifa_phone'] ?? ''))) ?>" style="color:#fff;"><?= htmlspecialchars((string)($c['contact_haifa_phone'] ?? '+972 (0) 4851 6001')) ?></a><br>
                        Email: <a href="mailto:<?= htmlspecialchars((string)($c['contact_haifa_email'] ?? 'Haifa@deidea.net')) ?>" style="color:#fff;"><?= htmlspecialchars((string)($c['contact_haifa_email'] ?? 'Haifa@deidea.net')) ?></a>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacts -->
    <section style="padding:5rem 2.5rem;border-bottom:1px solid rgba(255,255,255,0.12);">
        <div class="container" style="display:grid;grid-template-columns:1fr 2fr;gap:3rem;align-items:start;">
            <p style="font-size:0.9rem;color:rgba(255,255,255,0.7);margin:0;">Contacts</p>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:2.5rem;">
                <div>
                    <h3 style="font-size:1.35rem;font-weight:400;margin:0 0 0.5rem;">Press &amp; PR</h3>
                    <p style="color:rgba(255,255,255,0.65);font-size:0.9rem;line-height:1.5;margin:0 0 0.75rem;">If you would like to discuss a press enquiry or find out more about our practice, please contact us.</p>
                    <a href="mailto:<?= htmlspecialchars((string)($c['contact_london_email'] ?? 'London@deidea.net')) ?>" style="color:#fff;font-size:0.95rem;"><?= htmlspecialchars((string)($c['contact_london_email'] ?? 'London@deidea.net')) ?></a>
                </div>
                <div>
                    <h3 style="font-size:1.35rem;font-weight:400;margin:0 0 0.5rem;">New Business</h3>
                    <p style="color:rgba(255,255,255,0.65);font-size:0.9rem;line-height:1.5;margin:0 0 0.75rem;">If you would like to discuss a new project or commission, please contact our studio team.</p>
                    <a href="mailto:<?= htmlspecialchars((string)($c['contact_haifa_email'] ?? 'Haifa@deidea.net')) ?>" style="color:#fff;font-size:0.95rem;"><?= htmlspecialchars((string)($c['contact_haifa_email'] ?? 'Haifa@deidea.net')) ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Careers -->
    <section style="position:relative;padding:6rem 2.5rem;overflow:hidden;">
        <img src="<?= htmlspecialchars((string)($c['about_img_3'] ?? '/media-deidea/projects/a905fa9f64.jpg')) ?>" alt="Careers at De-iDEA Labs" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0.32;">
        <div class="container" style="position:relative;z-index:2;max-width:680px;">
            <h2 style="font-size:clamp(2rem,4vw,3rem);font-weight:400;margin:0 0 1rem;">Careers</h2>
            <p style="color:rgba(255,255,255,0.85);font-size:1rem;line-height:1.6;margin:0 0 2rem;">Our determination to continue the ongoing evolution of new discoveries is absolute, working relentlessly to progress new ideas and computational innovations across architecture, urbanism, and engineering.</p>
            <a href="/media-hub/news/now-hiring" class="submit-btn" style="text-decoration:none;">Careers <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;flex-shrink:0;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></a>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
