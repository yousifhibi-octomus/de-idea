<?php
/**
 * De-iDEA Labs — Unified Site Header
 * Used across all PHP pages: about, contact, projects, people, media-hub, detail pages
 */
require_once __DIR__ . '/overrides.php';
$shContent = get_site_content();
$shLogo    = trim((string)($shContent['logo_url'] ?? '/media-deidea/logo.svg'));
$shTitle   = (string)($shContent['site_title'] ?? 'De-iDEA Labs | [B.E.A.D]');
?>
<!-- Skip Link -->
<a href="#main-content" class="skip-link" style="position:absolute;top:-100%;left:50%;transform:translateX(-50%);background:#fff;color:#09090b;padding:0.75rem 1.5rem;z-index:99999;font-size:0.875rem;text-decoration:none;border-radius:0 0 4px 4px;transition:top 0.15s;">Skip to main content</a>
<link rel="stylesheet" href="/fonts/fonts.css">
<style>
:root, html, body, .font-primary, .text, h1, h2, h3, h4, h5, h6, p, a, button, input, textarea, select {
    font-family: 'HelveticaNeueLT-Light', 'HelveticaNeueLT-Roman', 'Helvetica Neue', Helvetica, Arial, sans-serif !important;
}
.skip-link:focus { top:0; }
:root { --header-height: 64px; }
.deidea-site-header {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    height: 64px !important;
    z-index: 99999 !important;
    background: #09090B !important;
    border-bottom: 1px solid #27272A !important;
    padding: 0 2.5rem !important;
    display: flex !important;
    visibility: visible !important;
    opacity: 1 !important;
    transform: none !important;
    align-items: center !important;
    justify-content: space-between !important;
    box-sizing: border-box !important;
}
.deidea-site-header:hover {
    background: #FFFFFF !important;
    border-bottom-color: #E4E4E7 !important;
}
.deidea-site-header .deidea-header-logo {
    display: flex;
    align-items: center;
    text-decoration: none;
    flex-shrink: 0;
}
.deidea-site-header .deidea-header-logo img {
    height: 22px;
    width: auto;
    display: block;
}
.deidea-site-header .deidea-logo-text {
    margin-left: 4px;
    font-size: 0.9rem;
    font-weight: 300;
    line-height: 1.02;
    letter-spacing: 0.02em;
    color: #FFFFFF;
    white-space: normal;
}
.deidea-site-header:hover .deidea-logo-text {
    color: #000000 !important;
}
.deidea-site-header .deidea-header-right {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}
.deidea-site-header .deidea-desktop-nav {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
    align-items: center;
}
.deidea-site-header .deidea-desktop-nav a {
    color: rgba(255, 255, 255, 0.85);
    text-decoration: none;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    white-space: nowrap;
    transition: color 0.2s;
}
.deidea-site-header .deidea-desktop-nav a:hover { color: #FFFFFF; }
.deidea-site-header:hover .deidea-desktop-nav a,
.deidea-site-header:hover .deidea-search-btn,
.deidea-site-header:hover .deidea-mobile-toggle {
    color: #000000 !important;
}
.deidea-header-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.deidea-search-btn,
.deidea-mobile-toggle {
    background: transparent;
    border: none;
    color: rgba(255, 255, 255, 0.85);
    cursor: pointer;
    padding: 0.35rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.deidea-nav-drawer,
.deidea-search-drawer {
    display: none;
    position: fixed;
    top: 64px;
    left: 0;
    right: 0;
    z-index: 99998;
    background: #09090B;
    border-bottom: 1px solid #27272A;
    padding: 1.25rem 2.5rem;
}
.deidea-nav-drawer.is-open,
.deidea-search-drawer.is-open {
    display: block;
}
.deidea-nav-drawer-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}
.deidea-nav-drawer-list a {
    color: #FFFFFF;
    text-decoration: none;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}
.deidea-search-form {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    gap: 0.75rem;
    align-items: center;
}
.deidea-search-input {
    flex: 1;
    background: #18181B;
    border: 1px solid #27272A;
    color: #FFFFFF;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    outline: none;
}
.deidea-search-submit {
    background: #FFFFFF;
    color: #09090B;
    border: 1px solid #FFFFFF;
    padding: 0.75rem 1.5rem;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    cursor: pointer;
}
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip: rect(0,0,0,0);
    white-space: nowrap;
}
/* Desktop nav toggle — hidden on mobile, shown at >960px */
@media (max-width: 960px) {
    .deidea-desktop-nav { display: none !important; }
}
@media (min-width: 961px) {
    .deidea-desktop-nav { display: flex !important; }
    .deidea-mobile-toggle { display: none !important; }
}
</style>
<header class="deidea-site-header" role="banner">
    <a href="/" class="deidea-header-logo" aria-label="<?= htmlspecialchars($shTitle) ?>" title="<?= htmlspecialchars($shTitle) ?>">
        <img src="<?= htmlspecialchars($shLogo) ?>" alt="<?= htmlspecialchars($shTitle) ?>" title="<?= htmlspecialchars($shTitle) ?>" width="44" height="44" fetchpriority="high">
        <span class="deidea-logo-text">De-iDEA<br>Labs</span>
    </a>
    <div class="deidea-header-right">
        <!-- Desktop Navigation -->
        <nav class="deidea-desktop-nav" aria-label="Primary navigation">
            <a href="/about-us">About Us</a>
            <a href="/people">People</a>
            <a href="/projects">Projects</a>
            <a href="/news-events">News &amp; Events</a>
            <a href="/awards">Awards</a>
            <a href="/conferences">Conferences</a>
            <a href="/publications">Publications</a>
            <a href="/contact-us">Contact Us</a>
        </nav>
        <div class="deidea-header-actions">
            <button type="button" class="deidea-search-btn" id="deideaSearchToggle" aria-label="Search" aria-expanded="false" aria-controls="deideaSearchDrawer">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill="currentColor" d="M13.13 12.38h-.66l-.233-.225a5.4 5.4 0 0 0 1.309-3.525 5.417 5.417 0 1 0-5.417 5.416 5.4 5.4 0 0 0 3.525-1.308l.225.233v.659l4.167 4.158 1.241-1.242zm-5 0a3.745 3.745 0 0 1-3.75-3.75 3.745 3.745 0 0 1 3.75-3.75 3.745 3.745 0 0 1 3.75 3.75 3.745 3.745 0 0 1-3.75 3.75"/>
                </svg>
            </button>
            <button type="button" class="deidea-mobile-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="deideaNavDrawer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 12" width="22" height="18" aria-hidden="true">
                    <path fill="currentColor" d="M0 12h18v-1.5H0zm0-5h18V5.5H0zm0-7v1.5h18V0z"/>
                </svg>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Navigation Drawer -->
<div class="deidea-nav-drawer" id="deideaNavDrawer" aria-hidden="true" role="dialog" aria-label="Mobile navigation">
    <nav class="deidea-nav-drawer-inner" aria-label="Mobile navigation">
        <ul class="deidea-nav-drawer-list">
            <li><a href="/about-us">About Us</a></li>
            <li><a href="/people">People</a></li>
            <li><a href="/projects">Projects</a></li>
            <li><a href="/news-events">News &amp; Events</a></li>
            <li><a href="/awards">Awards</a></li>
            <li><a href="/conferences">Conferences</a></li>
            <li><a href="/publications">Publications</a></li>
            <li><a href="/contact-us">Contact Us</a></li>
        </ul>
    </nav>
</div>

<!-- Search Drawer -->
<div class="deidea-search-drawer" id="deideaSearchDrawer" aria-hidden="true" role="search">
    <form action="/search.php" method="get" class="deidea-search-form">
        <label for="deideaSearchInput" class="sr-only">Search</label>
        <input type="text" id="deideaSearchInput" name="keyword" class="deidea-search-input" placeholder="Search projects, news, people..." autocomplete="off">
        <button type="submit" class="deidea-search-submit">Search</button>
    </form>
</div>

<!-- Shared JavaScript (loaded via app.js) -->
<script defer src="/js/app.js"></script>
