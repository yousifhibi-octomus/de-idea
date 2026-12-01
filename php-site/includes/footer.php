<?php
require_once __DIR__ . '/overrides.php';
$fc = get_site_content();
$fLogo = trim((string)($fc['logo_url'] ?? '/media-deidea/logo.svg'));
$fCopy = trim((string)($fc['footer_copyright'] ?? ('© ' . date('Y') . ' De-iDEA Labs Ltd | [B.E.A.D] · Haifa: +972 (0) 4851 6001 · London: +44 (0) 2081 4440 90')));
?>
<style>
.deidea-footer-wrap{background:#09090B;padding:1.5rem 2rem 2rem;box-sizing:border-box;border-top:1px solid #27272A;}
.deidea-footer-card{position:relative;overflow:hidden;border-radius:0px;background:#18181B;border:1px solid #27272A;color:#fff;padding:2.5rem 3rem 2rem;min-height:460px;display:flex;flex-direction:column;justify-content:space-between;box-sizing:border-box;}
.deidea-footer-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0.42;pointer-events:none;z-index:0;}
.deidea-footer-top{position:relative;z-index:2;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:1.5rem;}
.deidea-footer-top img{height:30px;width:auto;object-fit:contain;display:block;}
.deidea-footer-nav{display:flex;flex-wrap:wrap;gap:2rem;align-items:center;}
.deidea-footer-nav a,.deidea-footer-bottom-links a,.deidea-footer-socials a{color:rgba(255,255,255,0.88);text-decoration:none;font-size:0.75rem;letter-spacing:0.08em;text-transform:uppercase;}
.deidea-footer-nav a:hover,.deidea-footer-bottom-links a:hover,.deidea-footer-socials a:hover{color:#fff;}
.deidea-footer-bottom{position:relative;z-index:2;margin-top:auto;}
.deidea-footer-disclaimer{max-width:780px;font-size:0.9rem;line-height:1.55;color:rgba(255,255,255,0.88);margin:0 0 1.5rem;}
.deidea-footer-bar{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:1rem 2rem;padding-top:1.5rem;border-top:1px solid rgba(255,255,255,0.2);}
.deidea-footer-socials{display:flex;flex-wrap:wrap;gap:1.25rem;align-items:center;}
.deidea-footer-socials a{display:inline-flex;align-items:center;justify-content:center;line-height:1;}
.deidea-footer-bottom-links{display:flex;flex-wrap:wrap;gap:1.5rem;align-items:center;}
.deidea-footer-copy{font-size:0.75rem;color:rgba(255,255,255,0.75);letter-spacing:0.03em;margin:0;line-height:1;}
</style>
<div class="deidea-footer-wrap">
    <footer class="deidea-footer-card">
        <img alt="" loading="lazy" decoding="async" class="deidea-footer-bg" src="/media-prod/zhweb-prod-media/media/adtpt3ck/6_zha_beeah-hq_sharjah_uae_-huftonpluscrow-2-1.jpg?w=1920&amp;g=0.5x0.5&amp;fm=webp">
        <div class="deidea-footer-top">
            <a href="/"><img alt="<?= htmlspecialchars((string)($fc['site_title'] ?? 'De-iDEA Labs')) ?>" src="<?= htmlspecialchars($fLogo) ?>"></a>
            <nav class="deidea-footer-nav">
                <a href="/about-us">About Us</a>
                <a href="/people">People</a>
                <a href="/projects">Projects</a>
                <a href="/news-events">News &amp; Events</a>
                <a href="/awards">Awards</a>
                <a href="/conferences">Conferences</a>
                <a href="/publications">Publication</a>
                <a href="/contact-us">Contact Us</a>
            </nav>
        </div>
        <div class="deidea-footer-bottom">
            <p class="deidea-footer-disclaimer">De-iDEA Labs Ltd | [B.E.A.D] is an emergent architectural and design practice based between London and Haifa, established by Dr. Abed Badran in 2012.</p>
            <div class="deidea-footer-bar">
                <div class="deidea-footer-socials">
                    <a href="https://www.deidea.net/" target="_blank" rel="noopener" aria-label="deidea.net" title="deidea.net">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    </a>
                    <a href="https://www.facebook.com/DeideaLabs" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4z"/></svg>
                    </a>
                    <a href="https://www.archilovers.com/teams/573492/de-idea-labs-b-e-a-d.html#projects" target="_blank" rel="noopener" aria-label="Archilovers" title="Archilovers">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2 2 22h4.2l2.1-4.5h7.4L17.8 22H22L12 2zm-2.1 12.2L12 9.4l2.1 4.8H9.9z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/in/166358685" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                    </a>
                    <a href="https://www.youtube.com/channel/UCey58hvt2N3rpmR0jDnnQvA" target="_blank" rel="noopener" aria-label="YouTube" title="YouTube">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.2 31.2 0 0 0 0 12a31.2 31.2 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.2 31.2 0 0 0 24 12a31.2 31.2 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                    </a>
                </div>
                <div class="deidea-footer-bottom-links">
                    <a href="/privacy-policy">Privacy Policy</a>
                    <a href="/terms-of-use">Terms of Use</a>
                    <a href="/sustainability">Sustainability</a>
                    <a href="/media-hub">Media Hub</a>
                    <span class="deidea-footer-copy"><?= htmlspecialchars($fCopy) ?></span>
                </div>
            </div>
        </div>
    </footer>
</div>
