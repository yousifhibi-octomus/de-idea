<?php
session_start();
require_once __DIR__ . '/../includes/overrides.php';
require_once __DIR__ . '/../config/database.php';
$c = get_site_content();
$logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo1.png'));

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
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="dark-page">
<?php include __DIR__ . '/../includes/site-header.php'; ?>

<main style="background:#000;color:#fff;">
    <!-- Unified Hero -->
    <section class="hero-band" style="min-height:46vh;">
        <img src="<?= htmlspecialchars($heroImg) ?>" alt="De-iDEA Labs Studios" class="hero-bg">
        <div class="hero-scrim"></div>
        <div class="hero-inner">
            <h1 class="display-title">Contact Us</h1>
        </div>
    </section>

    <!-- Ask us anything -->
    <section class="section-pad container section-divider">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:3rem;align-items:start;">
            <div>
                <h2 class="text-h1">Ask us anything</h2>
                <p class="text-p" style="color:var(--fg-muted);font-size:1rem;line-height:1.5;max-width:420px;margin-top:0.75rem;">Please use the form below to send us any questions and we will get back to you.</p>
            </div>
            <div>
                <?php if ($sent): ?>
                    <div class="alert alert-ok" role="alert" style="padding:0.9rem 1.1rem;margin-bottom:1.5rem;font-size:0.92rem;border:1px solid rgba(16,185,129,0.5);background:rgba(16,185,129,0.12);color:#a7f3d0;">Thank you — your message has been received by De-iDEA Labs.</div>
                <?php elseif ($error !== ''): ?>
                    <div class="alert alert-err" role="alert" style="padding:0.9rem 1.1rem;margin-bottom:1.5rem;font-size:0.92rem;border:1px solid rgba(239,68,68,0.5);background:rgba(239,68,68,0.12);color:#fecaca;"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form method="post" action="/contact" style="display:flex;flex-direction:column;gap:1.5rem;">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['contact_csrf']) ?>">
                    <div style="margin-bottom:1.25rem;">
                        <label for="name" style="display:block;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--fg-muted);margin-bottom:0.45rem;">Full Name *</label>
                        <input id="name" type="text" name="name" placeholder="Enter your name" required style="width:100%;background:transparent;border:none;border-bottom:1px solid var(--border-medium);padding:0.75rem 0;color:var(--fg-light);font:inherit;font-size:0.96rem;outline:none;">
                    </div>
                    <div style="margin-bottom:1.25rem;">
                        <label for="email" style="display:block;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--fg-muted);margin-bottom:0.45rem;">Email Address *</label>
                        <input id="email" type="email" name="email" placeholder="Enter your email address" required style="width:100%;background:transparent;border:none;border-bottom:1px solid var(--border-medium);padding:0.75rem 0;color:var(--fg-light);font:inherit;font-size:0.96rem;outline:none;">
                    </div>
                    <div style="margin-bottom:1.25rem;">
                        <label for="office" style="display:block;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--fg-muted);margin-bottom:0.45rem;">Studio</label>
                        <select id="office" name="office" style="background:transparent;border:none;border-bottom:1px solid var(--border-medium);padding:0.75rem 0;color:var(--fg-light);font:inherit;font-size:0.96rem;width:100%;cursor:pointer;outline:none;">
                            <option value="London">London Studio (<?= htmlspecialchars((string)($c['contact_london_email'] ?? 'London@deidea.net')) ?>)</option>
                            <option value="Haifa">Haifa Studio (<?= htmlspecialchars((string)($c['contact_haifa_email'] ?? 'Haifa@deidea.net')) ?>)</option>
                        </select>
                    </div>
                    <div style="margin-bottom:1.25rem;">
                        <label for="message" style="display:block;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--fg-muted);margin-bottom:0.45rem;">Your Enquiry *</label>
                        <textarea id="message" name="message" rows="4" required style="width:100%;background:transparent;border:none;border-bottom:1px solid var(--border-medium);padding:0.75rem 0;color:var(--fg-light);font:inherit;font-size:0.96rem;resize:vertical;outline:none;"></textarea>
                    </div>
                    <div>
                        <button type="submit" class="btn-primary">Submit <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;flex-shrink:0;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Our locations -->
    <section class="section-pad container section-divider">
        <div style="display:grid;grid-template-columns:1fr 2fr;gap:3rem;align-items:start;">
            <p class="text-p-sm" style="color:var(--fg-muted);margin:0;text-transform:uppercase;letter-spacing:0.06em;">Our locations</p>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:2.5rem;">
                <div>
                    <img src="<?= htmlspecialchars((string)($c['about_img_1'] ?? '/media-deidea/projects/3766910fd9.jpg')) ?>" alt="London Studio" style="width:100%;aspect-ratio:16/10;object-fit:cover;margin-bottom:1.25rem;display:block;">
                    <h3 class="text-p" style="font-size:1.1rem;font-weight:500;margin:0 0 0.5rem;">London Studio</h3>
                    <p class="text-p" style="color:var(--fg-muted);font-size:0.95rem;line-height:1.6;margin:0;">
                        <?= htmlspecialchars((string)($c['contact_london_location'] ?? 'United Kingdom')) ?><br>
                        Phone: <a href="tel:<?= htmlspecialchars(preg_replace('/[^+\d]/', '', (string)($c['contact_london_phone'] ?? ''))) ?>" style="color:var(--fg-light);"><?php echo htmlspecialchars((string)($c['contact_london_phone'] ?? '+44 (0) 2081 4440 90')); ?></a><br>
                        Email: <a href="mailto:<?= htmlspecialchars((string)($c['contact_london_email'] ?? 'London@deidea.net')) ?>" style="color:var(--fg-light);"><?php echo htmlspecialchars((string)($c['contact_london_email'] ?? 'London@deidea.net')); ?></a>
                    </p>
                </div>
                <div>
                    <img src="<?= htmlspecialchars((string)($c['about_img_2'] ?? '/media-deidea/projects/1fe5667ae4.jpg')) ?>" alt="Haifa Studio" style="width:100%;aspect-ratio:16/10;object-fit:cover;margin-bottom:1.25rem;display:block;">
                    <h3 class="text-p" style="font-size:1.1rem;font-weight:500;margin:0 0 0.5rem;">Haifa Studio</h3>
                    <p class="text-p" style="color:var(--fg-muted);font-size:0.95rem;line-height:1.6;margin:0;">
                        <?= htmlspecialchars((string)($c['contact_haifa_location'] ?? 'Haifa')) ?><br>
                        Phone: <a href="tel:<?= htmlspecialchars(preg_replace('/[^+\d]/', '', (string)($c['contact_haifa_phone'] ?? ''))) ?>" style="color:var(--fg-light);"><?php echo htmlspecialchars((string)($c['contact_haifa_phone'] ?? '+972 (0) 4851 6001')); ?></a><br>
                        Email: <a href="mailto:<?= htmlspecialchars((string)($c['contact_haifa_email'] ?? 'Haifa@deidea.net')) ?>" style="color:var(--fg-light);"><?php echo htmlspecialchars((string)($c['contact_haifa_email'] ?? 'Haifa@deidea.net')); ?></a>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacts -->
    <section class="section-pad container section-divider">
        <div style="display:grid;grid-template-columns:1fr 2fr;gap:3rem;align-items:start;">
            <p class="text-p-sm" style="color:var(--fg-muted);margin:0;text-transform:uppercase;letter-spacing:0.06em;">Contacts</p>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:2.5rem;">
                <div>
                    <h3 class="text-p" style="font-size:1.35rem;font-weight:400;margin:0 0 0.5rem;">Press &amp; PR</h3>
                    <p class="text-p" style="color:var(--fg-muted);font-size:0.9rem;line-height:1.5;margin:0 0 0.75rem;">If you would like to discuss a press enquiry or find out more about our practice, please contact us.</p>
                    <a href="mailto:<?= htmlspecialchars((string)($c['contact_london_email'] ?? 'London@deidea.net')) ?>" class="btn-link" style="color:var(--fg-light);font-size:0.95rem;"><?php echo htmlspecialchars((string)($c['contact_london_email'] ?? 'London@deidea.net')); ?></a>
                </div>
                <div>
                    <h3 class="text-p" style="font-size:1.35rem;font-weight:400;margin:0 0 0.5rem;">New Business</h3>
                    <p class="text-p" style="color:var(--fg-muted);font-size:0.9rem;line-height:1.5;margin:0 0 0.75rem;">If you would like to discuss a new project or commission, please contact our studio team.</p>
                    <a href="mailto:<?= htmlspecialchars((string)($c['contact_haifa_email'] ?? 'Haifa@deidea.net')) ?>" class="btn-link" style="color:var(--fg-light);font-size:0.95rem;"><?php echo htmlspecialchars((string)($c['contact_haifa_email'] ?? 'Haifa@deidea.net')); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Careers -->
    <section style="position:relative;padding:6rem 2.5rem;overflow:hidden;">
        <img src="<?= htmlspecialchars((string)($c['about_img_3'] ?? '/media-deidea/projects/a905fa9f64.jpg')) ?>" alt="Careers at De-iDEA Labs" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0.32;display:block;">
        <div class="container" style="position:relative;z-index:2;max-width:680px;">
            <h2 class="text-h1" style="margin:0 0 1rem;">Careers</h2>
            <p class="text-p" style="color:rgba(255,255,255,0.85);font-size:1rem;line-height:1.6;margin:0 0 2rem;">Our determination to continue the ongoing evolution of new discoveries is absolute, working relentlessly to progress new ideas and computational innovations across architecture, urbanism, and engineering.</p>
            <a href="/media-hub/news/now-hiring" class="btn-primary" style="text-decoration:none;">Careers <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;flex-shrink:0;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></a>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
