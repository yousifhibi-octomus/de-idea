<?php
require_once __DIR__ . '/overrides.php';
$fc = get_site_content();
$fLogo = trim((string)($fc['logo_url'] ?? '/media-deidea/logo.svg'));
$fCopy = trim((string)($fc['footer_copyright'] ?? ('© ' . date('Y') . ' De-iDEA Labs Ltd | [B.E.A.D] · Haifa: +972 (0) 4851 6001 · London: +44 (0) 2081 4440 90')));
?>
<style>
.deidea-footer-wrap{background:#000;padding:1.5rem 2rem 2rem;box-sizing:border-box;}
.deidea-footer-card{position:relative;overflow:hidden;border-radius:12px;background:#111;color:#fff;padding:2.5rem 3rem 2rem;min-height:460px;display:flex;flex-direction:column;justify-content:space-between;box-sizing:border-box;}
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
.deidea-footer-bottom-links{display:flex;flex-wrap:wrap;gap:1.5rem;align-items:center;}
.deidea-footer-copy{font-size:0.75rem;color:rgba(255,255,255,0.75);letter-spacing:0.03em;margin:0;}
</style>
<div class="deidea-footer-wrap">
    <footer class="deidea-footer-card">
        <img alt="" loading="lazy" decoding="async" class="deidea-footer-bg" src="/media-prod/zhweb-prod-media/media/adtpt3ck/6_zha_beeah-hq_sharjah_uae_-huftonpluscrow-2-1.jpg?w=1920&amp;g=0.5x0.5&amp;fm=webp">
        <div class="deidea-footer-top">
            <a href="/"><img alt="<?= htmlspecialchars((string)($fc['site_title'] ?? 'De-iDEA Labs')) ?>" src="<?= htmlspecialchars($fLogo) ?>"></a>
            <nav class="deidea-footer-nav">
                <a href="/contact">Contact</a>
                <a href="/media-hub/news/now-hiring" target="_blank" rel="noopener">Careers &#8599;</a>
                <a href="/reports">Reports</a>
                <a href="/expertise">Expertise</a>
            </nav>
        </div>
        <div class="deidea-footer-bottom">
            <p class="deidea-footer-disclaimer">De-iDEA Labs Ltd | [B.E.A.D] is an emergent architectural and design practice based between London and Haifa, established by Dr. Abed Badran in 2012.</p>
            <div class="deidea-footer-bar">
                <div class="deidea-footer-socials">
                    <a href="https://www.deidea.net/" target="_blank" rel="noopener">deidea.net</a>
                    <a href="https://www.facebook.com/DeideaLabs" target="_blank" rel="noopener">Facebook</a>
                    <a href="https://www.archilovers.com/teams/573492/de-idea-labs-b-e-a-d.html#projects" target="_blank" rel="noopener">Archilovers</a>
                    <a href="https://www.linkedin.com/in/166358685" target="_blank" rel="noopener">LinkedIn</a>
                    <a href="https://www.youtube.com/channel/UCey58hvt2N3rpmR0jDnnQvA" target="_blank" rel="noopener">YouTube</a>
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
