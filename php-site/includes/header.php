<?php
require_once __DIR__ . '/overrides.php';
$hc = get_site_content();
$hLogo = trim((string)($hc['logo_url'] ?? '/media-deidea/logo1.png'));
$pageTitle = $pageTitle ?? (string)($hc['site_title'] ?? 'De-iDEA Labs | [B.E.A.D]');
$pageDescription = $pageDescription ?? (string)($hc['intro_description'] ?? 'De-iDEA Labs Ltd | [B.E.A.D] is an emergent architectural and design practice based between London and Haifa.');
$arrowSvg = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M17.045 9.25h-2.329l-3.64-4.096Q11.73 4.579 12.378 4zM4.663 10.768v1.738h12.586l-6.965 6.191q.578.65 1.152 1.303l7.291-6.482c.264-.236.447-.484.54-.756.096-.279.083-.54.026-.77a1.6 1.6 0 0 0-.48-.815c-.263-.236-.614-.383-1.043-.408H4.663" clip-rule="evenodd"/></svg>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <link rel="icon" href="/media-deidea/logo1.png" type="image/png">
    <link rel="apple-touch-icon" href="/media-deidea/logo1.png">
    <link rel="stylesheet" href="/typekit/fbk4ivn.css">
    <link rel="stylesheet" href="/typekit/xak8gpm.css">
    <link rel="stylesheet" href="/fonts/fonts.css">
    <link rel="stylesheet" href="/css/style.css">
    <style>
        html,body,h1,h2,h3,h4,h5,h6,p,a,button,input,textarea,select{font-family:'HelveticaNeueLT-Light','HelveticaNeueLT-Roman','Helvetica Neue',Helvetica,Arial,sans-serif !important;}
        body{margin:0;background:#09090B;color:#ffffff;}
        .site-header{position:fixed;top:0;left:0;right:0;height:64px;z-index:50;background:#09090B;border-bottom:1px solid #27272A;padding:0 2.5rem;display:flex;align-items:center;box-sizing:border-box;}
        .site-header .header-content{width:100%;max-width:1920px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;}
        .site-header .header-logo img{height:31px;width:auto;display:block;}
        .site-header .header-nav{display:flex;flex-wrap:wrap;gap:1.5rem;align-items:center;}
        .site-header .header-nav a{color:rgba(255,255,255,0.85);text-decoration:none;font-size:0.85rem;letter-spacing:0.04em;}
        .site-header .header-nav a:hover{color:#fff;}
    </style>
</head>
<body>
<header class="site-header" id="siteHeader">
    <div class="header-content">
        <a href="/" class="header-logo" aria-label="De-iDEA Labs Home">
            <img src="<?= htmlspecialchars($hLogo) ?>" alt="<?= htmlspecialchars((string)($hc['site_title'] ?? 'De-iDEA Labs')) ?>" width="80" height="31">
        </a>
        <nav class="header-nav">
            <a href="/about-us">About Us</a>
            <a href="/people">People</a>
            <a href="/projects">Projects</a>
            <a href="/news-events">News &amp; Events</a>
            <a href="/awards">Awards</a>
            <a href="/conferences">Conferences</a>
            <a href="/publications">Publication</a>
            <a href="/contact-us">Contact Us</a>
        </nav>
        <div class="nav-toggle-wrapper">
            <div class="nav-divider"></div>
            <button type="button" class="button-nav-search" id="searchToggle" aria-label="Open search" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill="currentColor" d="M13.13 12.38h-.66l-.233-.225a5.4 5.4 0 0 0 1.309-3.525 5.417 5.417 0 1 0-5.417 5.416 5.4 5.4 0 0 0 3.525-1.308l.225.233v.659l4.167 4.158 1.241-1.242zm-5 0a3.745 3.745 0 0 1-3.75-3.75 3.745 3.745 0 0 1 3.75-3.75 3.745 3.745 0 0 1 3.75 3.75 3.745 3.745 0 0 1-3.75 3.75"/>
                </svg>
            </button>
            <button type="button" class="nav-toggle-open" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 12" width="18" height="12" aria-hidden="true">
                    <path fill="currentColor" d="M0 12h18v-1.5H0zm0-5h18V5.5H0zm0-7v1.5h18V0z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="search-drawer" id="searchDrawer" aria-hidden="true">
        <form role="search" action="/search.php" method="get" class="search-form">
            <input type="text" name="keyword" class="search-input" placeholder="Search projects, news, expertise..." autocomplete="off">
            <button type="submit" class="button-search">
                <span>Enter to search</span>
                <?= $arrowSvg ?>
            </button>
        </form>
    </div>

    <nav class="nav-drawer" id="navDrawer" aria-hidden="true">
        <div class="nav-drawer-inner">
            <ul class="nav-links">
                <li><a href="#news">News</a></li>
                <li><a href="#expertise">Expertise</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#research">Research &amp; Technology</a></li>
                <li><a href="#sustainability">Sustainability</a></li>
                <li><a href="/search.php">Search</a></li>
            </ul>
        </div>
    </nav>
</header>
