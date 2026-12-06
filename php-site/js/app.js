<?php
/**
 * De-iDEA Labs — Centralized Frontend Scripts
 * Loaded once per page via <script defer src="/js/app.js"></script>
 */
?>
<script>
(function () {
    'use strict';

    /* ── Focus Trap Utility ─────────────────────── */
    function trapFocus(container) {
        var selector = 'a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])';
        function getFocusables() {
            return Array.from(container.querySelectorAll(selector)).filter(function(el) {
                return el.offsetParent !== null;
            });
        }
        var first = getFocusables()[0];
        var last  = getFocusables()[getFocusables().length - 1];
        function onKey(e) {
            if (e.key !== 'Tab') return;
            if (e.shiftKey) {
                if (document.activeElement === first) { e.preventDefault(); last.focus(); }
            } else {
                if (document.activeElement === last)  { e.preventDefault(); first.focus(); }
            }
        }
        container.addEventListener('keydown', onKey);
        container._trapRestore = function() { container.removeEventListener('keydown', onKey); };
    }

    /* ── Search Drawer ──────────────────────────── */
    var searchToggle = document.getElementById('deideaSearchToggle');
    var searchDrawer = document.getElementById('deideaSearchDrawer');
    var searchInput  = searchDrawer ? searchDrawer.querySelector('.deidea-search-input') : null;
    var searchPrev   = null;
    if (searchToggle && searchDrawer) {
        searchToggle.addEventListener('click', function () {
            var open = searchDrawer.classList.toggle('is-open');
            searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            searchDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
            if (open) {
                searchPrev = document.activeElement;
                if (searchInput) searchInput.focus();
            } else {
                if (searchInput) searchInput.blur();
                if (searchPrev) searchPrev.focus();
            }
        });
    }

    /* ── Mobile Nav Drawer ──────────────────────── */
    var menuToggle  = document.getElementById('menuToggle');
    var navDrawer   = document.getElementById('navDrawer');
    var navPrev     = null;
    if (menuToggle && navDrawer) {
        menuToggle.addEventListener('click', function () {
            var open = navDrawer.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            navDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
            if (open) {
                navPrev = document.activeElement;
                var firstLink = navDrawer.querySelector('a');
                if (firstLink) firstLink.focus();
                trapFocus(navDrawer);
            } else {
                if (navDrawer._trapRestore) navDrawer._trapRestore();
                if (navPrev) navPrev.focus();
            }
        });
    }

    /* ── Nav / Footer Sync (replaces setInterval polling) ─── */
    function syncNavIfMissing() {
        var nav = document.querySelector('header .nav.meganav');
        if (!nav || nav.dataset.docNav) return;
        nav.dataset.docNav = '1';
        var links = [
            ['About Us','/about-us'],
            ['People','/people'],
            ['Projects','/projects'],
            ['News & Events','/news-events'],
            ['Awards','/awards'],
            ['Conferences','/conferences'],
            ['Publications','/publications'],
            ['Contact Us','/contact-us']
        ];
        nav.innerHTML = links.map(function(l){
            return '<a href="'+l[1]+'" class="button nav-button md nav-item main-nav" style="text-decoration:none;color:inherit;display:inline-flex;align-items:center;"><p class="text text-i-xs" style="margin:0;">'+l[0]+'</p></a>';
        }).join('');
    }
    function syncFooterIfMissing() {
        var topLinks = document.querySelector('footer .footer-top-links');
        if (!topLinks || topLinks.dataset.docFooter) return;
        topLinks.dataset.docFooter = '1';
        var links = [
            ['About Us','/about-us'],
            ['People','/people'],
            ['Projects','/projects'],
            ['News & Events','/news-events'],
            ['Awards','/awards'],
            ['Conferences','/conferences'],
            ['Publications','/publications'],
            ['Contact Us','/contact-us']
        ];
        topLinks.innerHTML = links.map(function(l){
            return '<a class="text font-primary text-i-xs text-link footer-top-links-item" href="'+l[1]+'">'+l[0]+'</a>';
        }).join('');
        var botLinks = document.querySelector('footer .footer-bottom-links');
        if (botLinks && !botLinks.dataset.docFooterBot) {
            botLinks.dataset.docFooterBot = '1';
            botLinks.innerHTML = '<a class="text font-primary text-i-xs text-link footer-bottom-links-item" href="/privacy-policy">Privacy Policy</a><a class="text font-primary text-i-xs text-link footer-bottom-links-item" href="/terms-of-use">Terms of Use</a>';
        }
    }
    // Run once on DOM ready — no intervals needed
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function(){ syncNavIfMissing(); syncFooterIfMissing(); });
    } else {
        syncNavIfMissing();
        syncFooterIfMissing();
    }

    /* ── Hero Video Mount (homepage only) ───────── */
    function mountHeroVideo() {
        if (window.location.pathname !== '/') return;
        var heroWrap = document.querySelector('.hero-home .media-holder, main section:first-of-type .media-holder, .hero-container .media-holder');
        if (!heroWrap || heroWrap.querySelector('video.deidea-hero-vid')) return;
        var v = document.createElement('video');
        v.className = 'deidea-hero-vid';
        v.src = '/media-deidea/hero-video.mp4';
        v.autoplay = true;
        v.muted = true;
        v.loop = true;
        v.playsInline = true;
        v.controls = false;
        v.setAttribute('muted', '');
        v.setAttribute('playsinline', '');
        v.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:2;pointer-events:none;opacity:0;transition:opacity 0.8s ease;';
        heroWrap.appendChild(v);
        requestAnimationFrame(function() { v.style.opacity = '1'; });
    }
    // Mount after fonts/images settle
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function(){ setTimeout(mountHeroVideo, 300); });
    } else {
        setTimeout(mountHeroVideo, 300);
    }

    /* ── People Grid Rebuild ────────────────────── */
    function renderDeideaPeople() {
        if (window.location.pathname !== '/people') return;
        if (document.querySelector('.deidea-person-card')) return;
        var firstBlock = document.querySelector('.content-block-teamMember');
        if (!firstBlock) return;
        var firstCard  = firstBlock.closest('.card') || firstBlock.parentElement;
        var grid       = firstCard ? firstCard.parentElement : null;
        if (!grid) return;
        var allGroups = Array.from(document.querySelectorAll('section, .module')).filter(function(s){
            return s.querySelector('.content-block-teamMember');
        });
        allGroups.forEach(function(s, idx) {
            if (idx === 0) {
                var h = s.querySelector('h1,h2,h3');
                if (h) h.textContent = 'Team';
            } else {
                s.style.setProperty('display', 'none', 'important');
            }
        });
        fetch('/api-people.php').then(function(r){ return r.json(); }).then(function(d){
            var team = (d && d.team) || [];
            var tpl = firstCard.outerHTML;
            grid.innerHTML = team.map(function(m){
                var parts = (m.name || '').trim().split(/\s+/);
                var last  = parts.length > 1 ? parts.pop() : '';
                var first = parts.join(' ');
                var el    = document.createElement('div');
                el.innerHTML = tpl;
                var c = el.firstElementChild;
                c.classList.add('deidea-person-card');
                c.style.setProperty('opacity','1','important');
                c.style.setProperty('transform','none','important');
                var img = c.querySelector('img');
                if (img) {
                    img.removeAttribute('srcset');
                    img.src = m.image || '/media-deidea/people/51551fd23c.jpg';
                    img.alt = m.name || '';
                    img.style.filter = 'grayscale(100%)';
                }
                c.querySelectorAll('.caption').forEach(function(cap){ cap.textContent = ''; });
                var ht = c.querySelector('.heading-title');
                if (ht) ht.innerHTML = first + (last ? '<br>' + last : '');
                c.style.cursor = 'pointer';
                return c.outerHTML;
            }).join('');
        }).catch(function(){});
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function(){ renderDeideaPeople(); });
    } else {
        renderDeideaPeople();
    }

    /* ── Banner Video Mount ─────────────────────── */
    function mountBannerVideo() {
        if (window.location.pathname !== '/') return;
        var bb = document.querySelector('.content-block-bannerFullBleed');
        if (!bb) return;
        var sec  = bb.closest('section, .module, .card-generic, .banner-full-bleed') || bb.parentElement;
        var bmh  = sec ? sec.querySelector('.media-holder') : null;
        if (!bmh || bmh.querySelector('video.deidea-banner-vid')) return;
        var v = document.createElement('video');
        v.className = 'deidea-banner-vid';
        v.src = '/media-deidea/banner-video.mp4';
        v.autoplay = true; v.muted = true; v.loop = true; v.playsInline = true;
        v.setAttribute('muted', ''); v.setAttribute('playsinline', '');
        v.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:2;pointer-events:none;';
        bmh.appendChild(v);
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', mountBannerVideo);
    } else {
        mountBannerVideo();
    }

    /* ── Project Filter Dropdown ────────────────── */
    var deideaFilters = {
        expertise:    ["Architecture","Urban Design","Structural Design","Interior","Parametric Design","Product Design","Landscape","Conservation","Research"],
        typologies:   ["Education","Civic","Culture","Residential","Office","Retail","Fair","Sport","Governance","Exhibitions","Competitions","Urban Design","Building Conservation","Urban Conservation","Product Design","Structure Design","Landscape","Conferences","Research"],
        "construction status": ["Complete","Under Construction","Design","Concept"],
        country:      ["Israel","United Kingdom"],
        region:       ["Middle East","Europe"]
    };
    var selectedMap = {};
    var activeKey   = null;
    var currentPage = 1;
    var perPage     = 8;
    var allProjects = [];
    var checkSvg    = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16"><path fill="currentColor" d="M6 10.78 3.22 8l-.947.94L6 12.667l8-8-.94-.94z"></path></svg>';
    function esc(s) { return String(s||"").replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;"); }
    function getMenu() {
        var m = document.getElementById("deideaFilterMenu");
        if (!m) { m = document.createElement("div"); m.id = "deideaFilterMenu"; document.body.appendChild(m); }
        return m;
    }
    function renderMenu(key, btn) {
        var m = getMenu();
        var opts = deideaFilters[key] || [];
        m.innerHTML = opts.map(function(o){
            var isChk = !!selectedMap[o.toLowerCase()];
            return '<div class="dfm-item" data-val="'+esc(o)+'"><span>'+esc(o)+'</span>'+checkSvg+'</div>';
        }).join("");
        var r = btn.getBoundingClientRect();
        m.style.top  = (r.bottom + 2) + "px";
        m.style.left = r.left + "px";
        m.style.minWidth = Math.max(200, r.width) + "px";
        m.classList.add("is-open");
        activeKey = key;
    }
    function renderGrid() {
        var grid = document.querySelector(".listing-grid-content");
        if (!grid || allProjects.length === 0) return;
        var selected = Object.keys(selectedMap).filter(function(k){ return selectedMap[k]; });
        var filtered = allProjects.filter(function(p){
            if (selected.length === 0) return true;
            var hay = [p.title,p.category,p.expertise,p.typology,p.construction_status,p.country,p.region,p.city].join(" ").toLowerCase();
            return selected.some(function(s){ return hay.indexOf(s) !== -1; });
        });
        var totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
        if (currentPage > totalPages) currentPage = 1;
        var pageItems = filtered.slice((currentPage-1)*perPage, currentPage*perPage);
        grid.innerHTML = pageItems.map(function(p){
            var tag = esc(p.typology || p.category || "Architecture");
            var img = esc(p.image || "/media-deidea/projects/943383347b.jpg");
            var href = "/projects/" + esc(p.slug);
            return '<div class="box" style="display:block!important;opacity:1!important;"><div class="card-generic-wrapper" style="cursor:pointer;" onclick="window.location.href=\''+href+'\'"><div class="card-generic" style="background:#18181B;border:1px solid #27272A;"><div class="media-holder" style="position:relative;aspect-ratio:16/10;overflow:hidden;"><img src="'+img+'" alt="'+esc(p.title)+'" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;"></div><div class="card-content" style="padding:1.25rem;"><p class="text font-primary text-p-sm" style="color:#71717A;margin:0 0 0.35rem;text-transform:uppercase;letter-spacing:0.06em;">'+tag+'</p><h3 class="text font-primary heading-title" style="color:#FFFFFF;margin:0 0 0.5rem;font-size:1.1rem;padding:0!important;">'+esc(p.title)+'</h3><a class="primary-cta" href="'+href+'" style="color:#A1A1AA;font-size:0.8rem;text-transform:uppercase;letter-spacing:0.08em;text-decoration:none;">View Project →</a></div></div></div></div>';
        }).join("");
        var pag = document.getElementById("deideaGridPag");
        if (!pag) {
            pag = document.createElement("div"); pag.id = "deideaGridPag";
            pag.style.cssText = "display:flex;justify-content:center;align-items:center;gap:0.5rem;margin:2.5rem 0 1rem;flex-wrap:wrap;";
            grid.parentNode.insertBefore(pag, grid.nextSibling);
        }
        if (totalPages > 1) {
            var btns = "";
            if (currentPage > 1) btns += '<button type="button" data-pg="'+(currentPage-1)+'" style="padding:0.55rem 1rem;background:#18181B;color:#fff;border:1px solid #27272A;cursor:pointer;font-size:0.8rem;">Previous</button>';
            for (var i = 1; i <= totalPages; i++) {
                btns += '<button type="button" data-pg="'+i+'" style="padding:0.55rem 0.9rem;background:'+(i===currentPage?"#fff":"#18181B")+';color:'+(i===currentPage?"#09090B":"#fff")+';border:1px solid #27272A;cursor:pointer;font-size:0.8rem;">'+i+'</button>';
            }
            if (currentPage < totalPages) btns += '<button type="button" data-pg="'+(currentPage+1)+'" style="padding:0.55rem 1rem;background:#18181B;color:#fff;border:1px solid #27272A;cursor:pointer;font-size:0.8rem;">Next</button>';
            pag.innerHTML = btns; pag.style.display = "flex";
        } else { pag.innerHTML = ""; pag.style.display = "none"; }
        var cnt = Array.from(document.querySelectorAll("p,span")).find(function(el){
            return /^\d+\s+PROJECTS$/i.test((el.textContent||"").trim());
        });
        if (cnt) cnt.textContent = filtered.length + " PROJECTS";
    }
    document.addEventListener("click", function(e) {
        var btn = e.target.closest(".filter-wrapper .popover-wrapper > button");
        if (btn) {
            e.preventDefault(); e.stopPropagation(); e.stopImmediatePropagation();
            var lbl = btn.querySelector("p.text");
            var key = (lbl ? lbl.textContent : "").trim().toLowerCase();
            var m = getMenu();
            if (m.classList.contains("is-open") && activeKey === key) { m.classList.remove("is-open"); activeKey = null; return; }
            if (deideaFilters[key]) renderMenu(key, btn);
            return;
        }
        var item = e.target.closest("#deideaFilterMenu .dfm-item");
        if (item) {
            e.preventDefault(); e.stopPropagation();
            var val = (item.getAttribute("data-val")||"").toLowerCase();
            selectedMap[val] = !selectedMap[val];
            item.classList.toggle("checked", !!selectedMap[val]);
            currentPage = 1;
            renderGrid();
            return;
        }
        var pgBtn = e.target.closest("#deideaGridPag button[data-pg]");
        if (pgBtn) {
            e.preventDefault(); e.stopPropagation();
            currentPage = parseInt(pgBtn.getAttribute("data-pg"), 10) || 1;
            renderGrid();
            window.scrollTo({top:320, behavior:"smooth"});
            return;
        }
        var clr = e.target.closest("button,a");
        if (clr && /clear\s*all/i.test(clr.textContent||"")) {
            e.preventDefault(); e.stopPropagation();
            selectedMap = {};
            var m2 = getMenu(); m2.classList.remove("is-open");
            renderGrid();
            return;
        }
        if (!e.target.closest("#deideaFilterMenu")) {
            var m3 = document.getElementById("deideaFilterMenu");
            if (m3) m3.classList.remove("is-open");
            activeKey = null;
        }
    }, true);
    function loadProjects() {
        var grid = document.querySelector(".listing-grid-content");
        if (!grid || grid.dataset.dbLoaded) return;
        grid.dataset.dbLoaded = "1";
        fetch("/api-projects.php").then(function(r){ return r.json(); }).then(function(d){
            if (d && Array.isArray(d.projects) && d.projects.length > 0) {
                allProjects = d.projects;
                renderGrid();
            }
        }).catch(function(){});
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function(){ setTimeout(loadProjects, 200); });
    } else {
        setTimeout(loadProjects, 200);
    }

})();
</script>
