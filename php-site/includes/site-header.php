<?php
require_once __DIR__ . '/overrides.php';
$shContent = get_site_content();
$shLogo = trim((string)($shContent['logo_url'] ?? '/media-deidea/logo.svg'));
$shTitle = (string)($shContent['site_title'] ?? 'De-iDEA Labs | [B.E.A.D]');
?>
<style>
    .deidea-site-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 64px;
        z-index: 9999;
        background: #09090B;
        border-bottom: 1px solid #27272A;
        padding: 0 2.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-sizing: border-box;
        font-family: 'neue-haas-grotesk-display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .deidea-site-header .deidea-header-logo {
        display: flex;
        align-items: center;
        text-decoration: none;
        flex-shrink: 0;
    }
    .deidea-site-header .deidea-header-logo img {
        height: 32px;
        width: auto;
        display: block;
    }
    .deidea-site-header .deidea-header-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        align-items: center;
    }
    .deidea-site-header .deidea-header-nav a {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        white-space: nowrap;
        transition: color 0.2s;
    }
    .deidea-site-header .deidea-header-nav a:hover {
        color: #FFFFFF;
    }
    .deidea-site-header .deidea-header-right {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }
    .deidea-search-btn {
        background: transparent;
        border: none;
        color: rgba(255, 255, 255, 0.85);
        cursor: pointer;
        padding: 0.35rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: color 0.2s;
    }
    .deidea-search-btn:hover {
        color: #FFFFFF;
    }
    .deidea-search-drawer {
        display: none;
        position: fixed;
        top: 64px;
        left: 0;
        right: 0;
        z-index: 9998;
        background: #09090B;
        border-bottom: 1px solid #27272A;
        padding: 1.25rem 2.5rem;
    }
    .deidea-search-drawer.is-open {
        display: block;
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
        border-radius: 0px;
        color: #FFFFFF;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        outline: none;
    }
    .deidea-search-input:focus {
        border-color: #FFFFFF;
    }
    .deidea-search-submit {
        background: #FFFFFF;
        color: #09090B;
        border: 1px solid #FFFFFF;
        border-radius: 0px;
        padding: 0.75rem 1.5rem;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        cursor: pointer;
    }
</style>
<header class="deidea-site-header">
    <a href="/" class="deidea-header-logo" aria-label="<?= htmlspecialchars($shTitle) ?>">
        <img src="<?= htmlspecialchars($shLogo) ?>" alt="<?= htmlspecialchars($shTitle) ?>" width="80" height="31">
    </a>
    <div class="deidea-header-right">
        <nav class="deidea-header-nav" aria-label="Primary navigation">
            <a href="/about-us">About Us</a>
            <a href="/people">People</a>
            <a href="/projects">Projects</a>
            <a href="/news-events">News &amp; Events</a>
            <a href="/awards">Awards</a>
            <a href="/conferences">Conferences</a>
            <a href="/publications">Publication</a>
            <a href="/contact-us">Contact Us</a>
        </nav>
        <button type="button" class="deidea-search-btn" id="deideaSearchToggle" aria-label="Search" aria-expanded="false">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 20 20" aria-hidden="true">
                <path fill="currentColor" d="M13.13 12.38h-.66l-.233-.225a5.4 5.4 0 0 0 1.309-3.525 5.417 5.417 0 1 0-5.417 5.416 5.4 5.4 0 0 0 3.525-1.308l.225.233v.659l4.167 4.158 1.241-1.242zm-5 0a3.745 3.745 0 0 1-3.75-3.75 3.745 3.745 0 0 1 3.75-3.75 3.745 3.745 0 0 1 3.75 3.75 3.745 3.745 0 0 1-3.75 3.75"/>
            </svg>
        </button>
    </div>
</header>
<div class="deidea-search-drawer" id="deideaSearchDrawer" aria-hidden="true">
    <form role="search" action="/search.php" method="get" class="deidea-search-form">
        <input type="text" name="keyword" class="deidea-search-input" placeholder="Search projects, news, people..." autocomplete="off">
        <button type="submit" class="deidea-search-submit">Search</button>
    </form>
</div>
<script>
(function () {
    var btn = document.getElementById('deideaSearchToggle');
    var drawer = document.getElementById('deideaSearchDrawer');
    if (!btn || !drawer) return;
    btn.addEventListener('click', function () {
        var open = drawer.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        if (open) {
            var input = drawer.querySelector('.deidea-search-input');
            if (input) input.focus();
        }
    });
})();
</script>
