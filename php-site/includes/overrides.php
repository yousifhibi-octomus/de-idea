<?php
/**
 * Shared rebranding & text/media override engine for De-iDEA Labs.
 */
function get_site_defaults(): array
{
    return [
        'site_title' => 'De-iDEA Labs | [B.E.A.D] — Architecture & Design Practice',
        'logo_url' => '/media-deidea/logo1.png',
        'hero_line_1' => 'Creation',
        'hero_line_2' => 'Design',
        'hero_line_3' => 'Excellence',
        'intro_heading' => 'Emergent architecture and design between London & Haifa',
        'intro_description' => 'De-iDEA Labs Ltd | [B.E.A.D] is an emergent architectural and design practice based between London and Haifa. Established by Dr. Abed Badran in 2012, our team of architects, urban designers, structural engineers, industrial designers, and software engineers collaborates globally.',
        'news_heading' => 'Latest from De-iDEA Labs',
        'news_description' => 'Recognised for projects across architecture, urban design, structural engineering, industrial design, and research — explore our latest news, awards, conferences, and publications.',
        'expertise_heading' => 'Explore our disciplines',
        'about_heading' => 'About De-iDEA Labs',
        'research_heading' => 'Research & Computation',
        'sustainability_heading' => 'Designing for longevity',
        'footer_copyright' => '©2026 De-iDEA Labs Ltd | [B.E.A.D] · Haifa: +972 (0) 4851 6001 · London: +44 (0) 2081 4440 90',
        'about_title' => 'Creation and Excellence',
        'about_hero_image' => '/media-deidea/projects/kufr-manda/f527f4cb77.jpg',
        'about_profile_heading' => 'De-iDEA Labs Ltd | [B.E.A.D]',
        'about_profile_p1' => 'De-iDEA Labs Ltd | [B.E.A.D] is an emergent architectural and design practice based between London and Haifa. Established by Dr. Abed E. Badran in 2012, the practice operates in the post-geographical era as a cloud-based studio of architects, designers, and engineers collaborating globally.',
        'about_profile_p2' => 'Recognised for projects in architecture, urban design, structural engineering, industrial design, and research — spanning housing, commerce, fair yards, industrial parks, workspace, education, preservation, culture, and furniture design.',
        'about_profile_p3' => 'De-iDEA Labs is also the home developer of Octomus, a platform for collaboration intelligence, and Evolvectonic, an agent for morphogenesis processing.',
        'about_img_1' => '/media-deidea/projects/3766910fd9.jpg',
        'about_img_2' => '/media-deidea/projects/1fe5667ae4.jpg',
        'about_img_3' => '/media-deidea/projects/a905fa9f64.jpg',
        'about_vision_heading' => 'Sensation in Motion',
        'about_vision_p1' => '"Architecture is something that you can see, you can touch, you can hear and you can smell." Architecture is also a lifeform that breathes, evolves, and transforms — because nature and design tempt, follow, and transcend one another.',
        'about_vision_p2' => 'Guided by interdisciplinary and experimental design, our team approaches every commission with parametric modeling and digital fabrication, crafting post-typological tectonics where structure and culture are woven together.',
        'about_founder_name' => 'Dr. Abed E. Badran',
        'about_founder_bio' => 'Founder, Principal Architect & Structural Designer [PhD, MSc ID Hons., B.Arch Dist., BSc SE]. Dr. Badran holds a PhD in Architecture from the Welsh School of Architecture, Cardiff University, an M.Sc. in Industrial Design from the Technion, Haifa, a Diploma in Parametric Design from ControlMad, Madrid, and a B.Sc. in Civil & Structural Engineering from the Technion.',
        'about_founder_image' => '/media-deidea/people/51551fd23c.jpg',
        'contact_title' => 'London & Haifa Studios',
        'contact_hero_image' => '/media-deidea/projects/a905fa9f64.jpg',
        'contact_london_phone' => '+44 (0) 2081 4440 90',
        'contact_london_email' => 'London@deidea.net',
        'contact_london_location' => 'United Kingdom',
        'contact_haifa_phone' => '+972 (0) 4851 6001',
        'contact_haifa_email' => 'Haifa@deidea.net',
        'contact_haifa_location' => 'Haifa',
        'media_hub_heading' => 'The latest news from De-iDEA Labs',
        'media_hub_description' => 'With projects spanning architecture, urban design, structural engineering, and computational research across London and Haifa, explore our latest news, conferences, and dispatches.',
        'media_hub_events_description' => 'Explore De-iDEA Labs exhibitions, international conferences, and studio dispatches.',
        'media_hub_hero_image' => '/media-deidea/projects/a905fa9f64.jpg',
        'custom_replacements' => [],
    ];
}

require_once __DIR__ . '/../src/autoload.php';

use Deidea\Repository\SiteContentRepository;

function get_site_content(): array
{
    $defaults = get_site_defaults();
    $loaded = (new SiteContentRepository())->getContent();
    return array_merge($defaults, $loaded);
}

function apply_site_overrides(string $html): string
{
    $c = get_site_content();

    $orig = [
        'hero_line_1' => 'Forever',
        'hero_line_2' => 'Advancing',
        'hero_line_3' => 'Architecture',
        'intro_heading' => 'Over 40 years designing, building, innovating',
        'intro_description' => 'From London to Beijing, Rome to Rabat, Miami to the Metaverse, ZHA is building a better world. At every scale and in every sector, we work with our clients to create spaces of greater meaning and purpose. We imagine, we research, we innovate. We design a brighter future, together.',
        'news_heading' => 'Latest news from ZHA',
        'news_description' => 'With 36 projects under construction around the world and 22 more in design development, our insatiable appetite for research, and myriad collaborations both physical and virtual, there is always something exciting happening at ZHA. See the latest.',
        'expertise_heading' => 'Explore our wide range of expertise',
        'about_heading' => 'About the practice',
        'research_heading' => 'Always ahead of the curve',
        'sustainability_heading' => 'Designing for longevity',
    ];

    $search = [];
    $replace = [];

    $logoUrl = trim((string)($c['logo_url'] ?? '/media-deidea/logo.png'));
    if ($logoUrl !== '') {
        $html = preg_replace(
            '#/media-prod/zhweb-prod-media/media/3ouf2l0n/zha_logo_white\.svg[^"\'\s\\\\]*#',
            $logoUrl,
            $html
        );
        $html = str_replace('/media/3ouf2l0n/zha_logo_white.svg?rmode=crop', $logoUrl, $html);
        $html = str_replace(
            ['alt="Deidea"', '\\"ZHA Logo\\"'],
            ['alt="De-iDEA Labs | [B.E.A.D]" title="De-iDEA Labs | [B.E.A.D]"', '\\"De-iDEA Labs | [B.E.A.D]\\"'],
            $html
        );
    }

    $siteTitle = trim((string)($c['site_title'] ?? ''));
    if ($siteTitle !== '') {
        $safeTitle = htmlspecialchars($siteTitle, ENT_QUOTES, 'UTF-8');
        $safeDesc = htmlspecialchars((string)($c['intro_description'] ?? ''), ENT_QUOTES, 'UTF-8');
        $html = preg_replace('/<title>[^<]*<\/title>/', '<title>' . $safeTitle . '</title>', $html, 1);
        $html = preg_replace('/(<meta\s+(?:property|name)="(?:og:title|twitter:title)"\s+content=")[^"]*(")/i', '${1}' . $safeTitle . '${2}', $html);
        if ($safeDesc !== '') {
            $html = preg_replace('/(<meta\s+(?:property|name)="(?:description|og:description|twitter:description)"\s+content=")[^"]*(?:ZHA|Zaha Hadid)[^"]*(")/i', '${1}' . $safeDesc . '${2}', $html);
        }
        $jsonTitle = trim((string)json_encode($siteTitle), '"');
        $html = preg_replace('/"((?:og:|twitter:)?title)":"([^"]*?(?:ZHA|Zaha Hadid)[^"]*?)"/i', '"$1":"' . str_replace('"', '\\"', $jsonTitle) . '"', $html);
        if (!empty($c['intro_description'])) {
            $jsonDesc = trim((string)json_encode((string)$c['intro_description']), '"');
            $html = preg_replace('/"((?:og:|twitter:)?description)":"([^"]*?(?:ZHA|Zaha Hadid)[^"]*?)"/i', '"$1":"' . str_replace('"', '\\"', $jsonDesc) . '"', $html);
        }
    }
    $search[] = '©2026 ZHA';
    $replace[] = htmlspecialchars((string)($c['footer_copyright'] ?? '©2026 De-iDEA Labs Ltd'), ENT_QUOTES, 'UTF-8');
    $search[] = '“ZHA®” and “ZHA Architects™” are trade marks of ZHA Architects Limited, a company based in London, UK and owned by its employees. ZHA Architects Group previously traded under a trade mark licence from the Zaha Hadid Foundation. Following the termination of the licence in 2025 the ZHA Architects Group ceased all use of that trade mark and disclaims any connection with the Foundation.';
    $replace[] = 'De-iDEA Labs Ltd | [B.E.A.D] is an emergent architectural and design practice based between London and Haifa, established by Dr. Abed Badran in 2012.';
    $search[] = 'https://zha.jobs.personio.com/?language=en';
    $replace[] = '/media-hub/news/now-hiring';
    $search[] = 'https://zha.jobs.personio.com';
    $replace[] = '/media-hub/news/now-hiring';
    $search[] = 'https://www.instagram.com/zha.world/';
    $replace[] = 'https://www.deidea.net/';
    $search[] = 'The Legacy of Dame Zaha';
    $replace[] = 'De-iDEA Labs Story';
    $search[] = 'Zaha Hadid Architects';
    $replace[] = 'De-iDEA Labs';
    $search[] = 'Zaha Hadid Foundation';
    $replace[] = 'De-iDEA Labs';
    $search[] = 'ZHA Architects';
    $replace[] = 'De-iDEA Labs';
    $search[] = 'Inside ZHA';
    $replace[] = 'Inside De-iDEA';
    $search[] = 'ZHA Gallery';
    $replace[] = 'De-iDEA Gallery';
    $search[] = "ZHA's";
    $replace[] = "De-iDEA Labs'";
    $search[] = 'ZHA’s';
    $replace[] = 'De-iDEA Labs’';
    $search[] = 'at ZHA';
    $replace[] = 'at De-iDEA Labs';
    $search[] = 'with ZHA';
    $replace[] = 'with De-iDEA Labs';
    $search[] = 'by ZHA';
    $replace[] = 'by De-iDEA Labs';
    $search[] = 'of ZHA';
    $replace[] = 'of De-iDEA Labs';

    $h1 = trim((string)($c['hero_line_1'] ?? $orig['hero_line_1']));
    $h2 = trim((string)($c['hero_line_2'] ?? $orig['hero_line_2']));
    $h3 = trim((string)($c['hero_line_3'] ?? $orig['hero_line_3']));
    if ($h1 !== $orig['hero_line_1']) {
        $search[] = '>' . $orig['hero_line_1'] . '</p>';
        $replace[] = '>' . htmlspecialchars($h1, ENT_QUOTES, 'UTF-8') . '</p>';
    }
    if ($h2 !== $orig['hero_line_2']) {
        $search[] = '>' . $orig['hero_line_2'] . '</p>';
        $replace[] = '>' . htmlspecialchars($h2, ENT_QUOTES, 'UTF-8') . '</p>';
    }
    if ($h3 !== $orig['hero_line_3']) {
        $search[] = '>' . $orig['hero_line_3'] . '</p>';
        $replace[] = '>' . htmlspecialchars($h3, ENT_QUOTES, 'UTF-8') . '</p>';
    }
    if ($h1 !== $orig['hero_line_1'] || $h2 !== $orig['hero_line_2'] || $h3 !== $orig['hero_line_3']) {
        $search[] = '\\u003cp\\u003eForever Advancing Architecture\\u003c/p\\u003e';
        $combined = trim((string)json_encode($h1 . ' ' . $h2 . ' ' . $h3), '"');
        $replace[] = '\\u003cp\\u003e' . str_replace('"', '\\"', $combined) . '\\u003c/p\\u003e';
    }

    foreach (['intro_heading', 'intro_description', 'news_heading', 'news_description', 'expertise_heading', 'about_heading', 'research_heading', 'sustainability_heading'] as $key) {
        $val = (string)($c[$key] ?? $orig[$key]);
        if ($val !== '' && $val !== $orig[$key]) {
            $search[] = $orig[$key];
            $replace[] = htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
        }
    }

    $search[] = 'We are architects, designers, coders. Thinkers, creators, innovators. We are a diverse community of 500 people from 55 nations working across 5 global offices. We are ZHA.';
    $replace[] = 'Founded by Dr. Abed Badran in 2012, our cloud-based practice brings together architects, urban designers, structural engineers, industrial designers, and software engineers across London and Haifa.';
    $search[] = 'Led by a culture of research, ZHA is always ahead of the curve because we never stop learning: experimenting, testing, refining, seeking. Anticipating challenges and developing solutions. Envisioning new possibilities, and finding ways to build them.';
    $replace[] = 'Driven by computational design, parametric systems, and digital fabrication, De-iDEA Labs explores new possibilities across architecture, urbanism, structural engineering, and software.';
    $search[] = 'ZHA creates buildings of unparalleled quality and longevity. From our industry-leading Low Carbon Strategy Handbook to AI-assisted climate modelling, our commitment to sustainability is infused into every aspect of our practice.';
    $replace[] = 'De-iDEA Labs designs resilient, context-aware environments—from civic complexes and cultural centres to adaptive reuse and green urban masterplans.';
    $search[] = 'ZHA was founded by Dame Zaha. Since day one, the practice has been committed to advancing multidisciplinary research to address the challenges impacting communities around the world. For almost 50 years, we have been redefining architecture to build a better future.';
    $replace[] = 'De-iDEA Labs | [B.E.A.D] was founded by Dr. Abed E. Badran in 2012. Since day one, the practice has been committed to advancing multidisciplinary research across architecture, urbanism, engineering, and computation to address challenges impacting communities around the world.';
    $search[] = 'ZHA has been driven by research and experimentation since the practice was founded almost fifty years ago. Our research propels us to redefine the possible, forging innovative pathways that expand the frontiers of design and construction.';
    $replace[] = 'De-iDEA Labs | [B.E.A.D] has been driven by computational research and architectural experimentation since Dr. Abed E. Badran founded the practice in 2012. Our research—spanning Evolvectonic morphogenesis, parametric geometry, and digital fabrication—expands the frontiers of design and construction.';
    $search[] = 'ZHA uses digitisation to extend and update traditional architectural knowledge by promoting circular and sustainable design of buildings and cities.';
    $replace[] = 'De-iDEA Labs | [B.E.A.D] uses computational design and digital fabrication to extend traditional architectural knowledge by promoting resilient, circular, and sustainable buildings and cities.';
    $search[] = 'For almost half a century, ZHA has been revolutionising architecture. The rigour of our thinking and evolution of our practice is continuous. Our commitment to good design is unwavering.';
    $replace[] = 'For over a decade, De-iDEA Labs has been redefining what architecture can be. The rigour of our thinking and the evolution of our practice is continuous. Our commitment to meaningful, context-driven design is unwavering.';
    $search[] = 'ZHA is committed to pursuing more sustainable forms of design and construction to reduce our impact on the environment and play our part in the Race to Net Zero. Holistic design approaches, seamless project management, and full life-cycle planning are critical components of our efforts to create buildings that stand the test of time.';
    $replace[] = 'De-iDEA Labs is committed to pursuing resilient, sustainable forms of design and construction that reduce environmental impact and contribute to a low-carbon future. Holistic design thinking, rigorous project management, and full life-cycle planning are core to our efforts to create buildings and urban environments that stand the test of time.';
    $search[] = 'ZHA are revolutionizing office design using big data';
    $replace[] = 'De-iDEA Labs is transforming workplace design through computational analysis and data-driven spatial intelligence';
    $search[] = 'ArchDaily';
    $replace[] = '';
    $search[] = 'We are architects, designers, innovators. We’re creators, strategists, connectors. We’re a diverse community of 500 people from 55 nations working across five global offices. We are ZHA.';
    $replace[] = 'We are architects, urban designers, structural engineers, industrial designers, and software engineers. Founded by Dr. Abed E. Badran in 2012, our cloud-based practice operates between London and Haifa, collaborating globally.';
    $search[] = "We are architects, designers, innovators. We're creators, strategists, connectors. We're a diverse community of 500 people from 55 nations working across five global offices. We are ZHA.";
    $replace[] = 'We are architects, urban designers, structural engineers, industrial designers, and software engineers. Founded by Dr. Abed E. Badran in 2012, our cloud-based practice operates between London and Haifa, collaborating globally.';
    $search[] = 'ZHA has always been at the forefront of our discipline, developing technologies that allow for faster iteration. Our pioneering research and development into the world of virtual spaces is rapidly expanding the horizons of our practice.';
    $replace[] = 'De-iDEA Labs has always been at the forefront of computational design, developing tools such as Evolvectonic and Octomus that accelerate design iteration. Our ongoing research into parametric morphogenesis and virtual environments continues to expand the horizons of our practice.';
    $search[] = '“The firm’s myriad forays into analog and digital realms, provide new insights about the architectural possibilities in both spheres and how they interrelate.”';
    $replace[] = '';
    $search[] = "The firm's myriad forays into analog and digital realms, provide new insights about the architectural possibilities in both spheres and how they interrelate.";
    $replace[] = '';
    $search[] = 'The firm’s myriad forays into analog and digital realms, provide new insights about the architectural possibilities in both spheres and how they interrelate.';
    $replace[] = '';
    $search[] = 'Architect Magazine';
    $replace[] = '';

    $deideaFile = __DIR__ . '/../data/deidea.json';
    if (is_file($deideaFile)) {
        $deidea = json_decode((string)file_get_contents($deideaFile), true);
        $deideaItems = array_merge($deidea['news'] ?? [], $deidea['projects'] ?? []);
        $zhaNews = [
            ['Théâtre Royal de Rabat photography by Hufton &amp; Crow', 'Théâtre Royal de Rabat photography by Hufton & Crow', '/media-prod/zhweb-prod-media/media/ikjdhlzl/01615_cp_hc_nov26_n325907.jpg'],
            ['ISHKAR Rugs 10th Anniversary Collection', 'ISHKAR Rugs 10th Anniversary Collection', '/media-prod/zhweb-prod-media/media/ezwd3rtr/01_zha_ishkar_10th-anniversary_code-to-craft-narrative-patterns_photograph-by-noah-russell.jpg'],
            ['ZHA announces Baku Expo City masterplan', 'ZHA announces Baku Expo City masterplan', '/media-prod/zhweb-prod-media/media/fphlfg2u/c0200100_edit2123340.jpg'],
            ['Z8 Tower construction to begin', 'Z8 Tower construction to begin', '/media-prod/zhweb-prod-media/media/fleh1x10/04201_cr_n323852.jpg'],
            ['New ECHO Chair collection by ZHA for Nagami', 'New ECHO Chair collection by ZHA for Nagami', '/media-prod/zhweb-prod-media/media/2hnfbvi5/04490_cp_mdc_jul26_n323327.jpg'],
            ['The new National Bank of the Republic of Kazakhstan headquarters now fully operational', 'The new National Bank of the Republic of Kazakhstan headquarters now fully operational', '/media-prod/zhweb-prod-media/media/kg0khmsb/03170_cp_hc_jun26_n323119.jpg'],
            ['New Terminal 3B (T3B) at Chongqing Jiangbei International Airport photography by Hufton+Crow', 'New Terminal 3B (T3B) at Chongqing Jiangbei International Airport photography by Hufton+Crow', '/media-prod/zhweb-prod-media/media/hffotpjq/03222_cp_hc_apr26_n322904.jpg'],
            ['Songshan Lake Exhibition and Performance Centre hosts inaugural programme of events', 'Songshan Lake Exhibition and Performance Centre hosts inaugural programme of events', '/media-prod/zhweb-prod-media/media/p1zm1p0l/03654_cp_vsb_jun26_n322761.jpg'],
            ['ZHA announces the Nest and Cascades', 'ZHA announces the Nest and Cascades', '/media-prod/zhweb-prod-media/media/awub3yk2/01_zha_the-cascades_tirana_render-by-nightnurse.jpg'],
            ['Aeris Collection by ZHA for Citco', 'Aeris Collection by ZHA for Citco', '/media-prod/zhweb-prod-media/media/zvwfnaes/citco-cover.jpg'],
            ['Two new stadiums by ZHA nominated for Stadium of the Year 2026', 'Two new stadiums by ZHA nominated for Stadium of the Year 2026', '/media-prod/zhweb-prod-media/media/0iqdfk5z/03312_cp_hc_sep25_n317199.jpg'],
            ['ZHA &amp; CY Lee to design NICFC in Taipei', 'ZHA & CY Lee to design NICFC in Taipei', '/media-prod/zhweb-prod-media/media/c3ld3fxm/01_zha_nicfc_render-by-x-universe-visual-design.jpg'],
            ['ZHA to design Qiantang Bay Cultural District', 'ZHA to design Qiantang Bay Cultural District', '/media-prod/zhweb-prod-media/media/0gjplwpy/01_zha_library_qiantang-bay-cultural-district_render-by-atchain.jpg'],
            ['Bishoftu International Airport construction begins', 'Bishoftu International Airport construction begins', '/media-prod/zhweb-prod-media/media/kg3hwiza/04128_cr_n320014.jpg'],
            ['ZHA to design the first vertex hotel', 'ZHA to design the first vertex hotel', '/media-prod/zhweb-prod-media/media/ecpnl5vk/04383_cr_n318357.jpg'],
            ['ZHA and partners to design Malpensa Hospital', 'ZHA and partners to design Malpensa Hospital', '/media-prod/zhweb-prod-media/media/n4cebqlb/04378_cr_n318329.jpg'],
        ];
        foreach ($zhaNews as $idx => $zn) {
            if (isset($deideaItems[$idx])) {
                $item = $deideaItems[$idx];
                $newTitleHtml = htmlspecialchars((string)$item['title'], ENT_QUOTES, 'UTF-8');
                $newTitleJson = trim((string)json_encode((string)$item['title']), '"');
                $search[] = $zn[0];
                $replace[] = $newTitleHtml;
                if ($zn[1] !== $zn[0]) {
                    $search[] = $zn[1];
                    $replace[] = $newTitleJson;
                }
                if (!empty($item['image'])) {
                    $search[] = $zn[2];
                    $replace[] = $item['image'];
                }
            }
        }

        $zhaProjects = [
            ['NatPowerH Hydrogen Refuelling Stations', '/media-prod/zhweb-prod-media/media/wn0jd34x/04071_cr_n303960.jpg', '/projects/architecture/natpower-h-refuelling-stations'],
            ['The Nest', '/media-prod/zhweb-prod-media/media/0r2hzedf/04_zha_the-nest_tirana_render-by-engram.jpg', '/projects/architecture/the-nest'],
            ['MAXXI: Museum of XXI Century Arts', '/media-prod/zhweb-prod-media/media/udihov15/00965_cp_hb_n6.jpg', '/projects/architecture/maxxi-museum-of-xxi-century-arts'],
            ['National Innovation, Creativity and Finance Center', '/media-prod/zhweb-prod-media/media/zprmtwoi/04424_cr_n317047.jpg', '/projects/architecture/national-innovation-creativity-and-finance-center'],
            ['Napoli Porta Est', '/media-prod/zhweb-prod-media/media/rt3lyalr/2_zha_naples-porta-est_render-by-brickvisual-2.jpg', '/projects/architecture/napoli-porta-est'],
            ["'The New World' at Guardian Art Centre", '/media-prod/zhweb-prod-media/media/gelfikla/03761_cp_vsb_jul23_n299632.jpg', '/projects/architecture/the-new-world-at-guardian-art-centre'],
            ['Stuart Weitzman Flagship Store', '/media-prod/zhweb-prod-media/media/j1abg5jt/02904_cp_zha_mar18_n249039.jpg', '/projects/interior-architecture/stuart-weitzman-flagship-store'],
            ['Sheikh Zayed Bridge', '/media-prod/zhweb-prod-media/media/ql4p5xrd/01818_cp_js_sep13_n85428.jpg', '/projects/architecture/sheikh-zayed-bridge'],
            ['Aer Low Chair', '/media-prod/zhweb-prod-media/media/ulnpsmef/00944_cp_hc_oct15_n215171.jpg', '/projects/product-design/aer-low-chair'],
            ['Rise Chair', '/media-prod/zhweb-prod-media/media/gutfr0fw/04109b_cp_js_apr26_n321885.jpg', '/projects/product-design/rise-chair'],
        ];
        $deideaProjects = $deidea['projects'] ?? [];
        foreach ($zhaProjects as $idx => $zp) {
            if (isset($deideaProjects[$idx])) {
                $dp = $deideaProjects[$idx];
                $search[] = $zp[0];
                $replace[] = htmlspecialchars((string)$dp['title'], ENT_QUOTES, 'UTF-8');
                if (!empty($dp['image'])) {
                    $search[] = $zp[1];
                    $replace[] = $dp['image'];
                }
                if (!empty($zp[2])) {
                    $slug = trim((string)preg_replace('/[^a-z0-9]+/', '-', strtolower((string)$dp['title'])), '-');
                    $search[] = $zp[2];
                    $replace[] = '/projects/' . $slug;
                }
            }
        }

        // Media Hub page replacements (keeps original ZHA layout, swaps media & titles)
        $mhHeading = trim((string)($c['media_hub_heading'] ?? 'The latest news from De-iDEA Labs'));
        $mhDesc = trim((string)($c['media_hub_description'] ?? 'With projects spanning architecture, urban design, structural engineering, and computational research across London and Haifa, explore our latest news, conferences, and dispatches.'));
        $mhEventsDesc = trim((string)($c['media_hub_events_description'] ?? 'Explore De-iDEA Labs exhibitions, international conferences, and studio dispatches.'));
        $mhHero = trim((string)($c['media_hub_hero_image'] ?? '/media-deidea/projects/a905fa9f64.jpg'));

        $search[] = 'The latest news from ZHA';
        $replace[] = htmlspecialchars($mhHeading, ENT_QUOTES, 'UTF-8');
        $search[] = 'With projects under construction and in design phase around the world, our insatiable appetite for research, and myriad collaborations both physical and virtual, there is always something exciting happening at ZHA. See the latest.';
        $replace[] = htmlspecialchars($mhDesc, ENT_QUOTES, 'UTF-8');
        $search[] = 'With projects under construction and in design phase around the world, our insatiable appetite for research, and myriad collaborations both physical and virtual, there is always something exciting happening at ZHA.';
        $replace[] = htmlspecialchars($mhDesc, ENT_QUOTES, 'UTF-8');
        $search[] = 'Join our global programme of exhibitions, talks, and events, in person or online.';
        $replace[] = htmlspecialchars($mhEventsDesc, ENT_QUOTES, 'UTF-8');
        $search[] = '/media/lcej4iia/01825_cp_hc_jan25_n313292.jpg';
        $replace[] = $mhHero;
        $search[] = '/media/xw3noymh/beeah-headquarters-by-zaha-hadid-architects-09.jpg';
        $replace[] = '/media-deidea/projects/3766910fd9.jpg';
        $search[] = '/media/chjl5mmd/01187_cp_lg_jun21_n284713.jpg';
        $replace[] = '/media-deidea/projects/3766910fd9.jpg';
        $search[] = '/media/2sylbfis/01889_cp_lh_nov22_n299032.jpg';
        $replace[] = '/media-deidea/projects/1fe5667ae4.jpg';
        $search[] = '/media/lucf4vdb/03015_cp_mp_n278241.jpg';
        $replace[] = '/media-deidea/projects/a905fa9f64.jpg';

        $mediaFile = __DIR__ . '/../data/deidea_media.json';
        $mediaItems = [];
        if (is_file($mediaFile)) {
            $md = json_decode((string)file_get_contents($mediaFile), true);
            if (is_array($md['items'] ?? null)) {
                $mediaItems = $md['items'];
            }
        }
        $mediaPool = array_merge($mediaItems, $deideaProjects);

        $zhaMediaCards = [
            ['Business Stadium Central', '/media/ibblv1rh/03704_cp_nt_jan26_n320222.jpg', '/media-hub/news/2026-11-25-business-stadium-central'],
            ['ECHO Chair Limited Edition for M+', '/media/i31exp20/01_zha_echo-chair-mplus-edition_photography-courtesy-nagami.png', '/media-hub/news/2026-11-23-echo-chair-limited-edition-for-mplus'],
            ['Théâtre Royal de Rabat photography by Hufton &amp; Crow', '/media/ikjdhlzl/01615_cp_hc_nov26_n325907.jpg', '/media-hub/news/2026-11-20-theatre-royal-de-rabat-photography-by-hufton-crow'],
            ['ISHKAR Rugs 10th Anniversary Collection', '/media/ezwd3rtr/01_zha_ishkar_10th-anniversary_code-to-craft-narrative-patterns_photograph-by-noah-russell.jpg', '/media-hub/news/2026-11-05-ishkar-rugs-10th-anniversary-collection'],
            ['Four ZHA projects named finalists in Archello Awards 2026&nbsp; - Voting NOW OPEN', '/media/ejxdn3o3/archello-awards.jpg', '/media-hub/news/2026-11-02-four-zha-projects-named-finalists-in-archello-awards-2026-voting-now-open'],
            ['Four ZHA projects shortlisted for THE PLAN Award 2026', '/media/4wtgt5zg/the-plan.jpg', '/media-hub/news/2026-10-22-four-zha-projects-shortlisted-for-the-plan-award-2026'],
            ['Benghazi 2050: Vision and Digital Planning Hub', '/media/abilpwsv/14_scenario_central-souk_corner-entry_-zha.jpg', '/media-hub/news/2026-09-16-benghazi-2050-vision-and-digital-planning-hub'],
            ['ZHA announces Baku Expo City masterplan', '/media/fphlfg2u/c0200100_edit2123340.jpg', '/media-hub/news/2026-08-19-zha-announces-baku-expo-city-masterplan'],
            ['The Grand Canal Gateway Bridge wins 2026 ‘Rethinking the Future’ Awards', '/media/zbole5ba/03154_cp_xl_oct25_n317550.jpg', '/media-hub/news/2026-08-05-the-grand-canal-gateway-bridge-wins-2026-rethinking-the-future-awards'],
            ['London Creates', '/media/dx4ffped/londonpluscreatesplus2026_all-logos.jpg', '/media-hub/events/london-creates'],
            ['Constructing Home: A Creative Collage &amp; 3D‑Making Workshop', '/media/beglrmmw/2026-06-30_constructing-home.png', '/media-hub/events/constructing-home-a-creative-collage-3d-making-workshop'],
            ['What Endures: From Local Knowledge to Global Futures', '/media/lfflfe5a/2026-06-24_what-endures.jpg', '/media-hub/events/what-endures-from-local-knowledge-to-global-futures'],
            ['AADRL: Work in Progress Exhibition at ZHA Gallery', '/media/ne5o4bum/002-schumacher_emergence03.jpg', '/media-hub/events/aadrl-work-in-progress-exhibition-at-zha-gallery'],
            ["'Architecture of Possibility’ exhibition at MOCAUP", '/media/cnzbatjy/04359_cp_moc_dec25_n319973.jpg', '/media-hub/events/architecture-of-possibility-exhibition-at-mocaup'],
            ["'How can the built environment sector authentically integrate co-design with young people?' conversation session", '/media/1riebz2r/people-s-pavilion-2023-luke-o-donovan-low-res-19-of-25.jpg', '/media-hub/events/how-can-the-built-environment-sector-authentically-integrate-co-design-with-young-people'],
            ["'Designing in Hybrid Realms' panel discussion", '/media/u3tnwphu/5-combine-1920x1497.jpg', '/media-hub/events/designing-in-hybrid-realms'],
            ['LFA Studio Lates 2025', '/media/qzlgajge/03461-cp-gp-aug23-n301142-screen-1.jpg', '/media-hub/events/lfa-studio-lates-2025'],
            ["'Function Through Form’ exhibition at ZHA Gallery", '/media/lgansoxm/01_zha_function-through-form-exhibition_luke-hayesjpg.jpg', '/media-hub/events/function-through-form-exhibition-at-zha-gallery'],
            ['Inside ZHA: A Guided London Office Tour', '/media/xgqa51zt/17052024-zha-studio188-lukehayes.jpg', '/media-hub/events/inside-zha-a-guided-london-office-tour'],
            ['ZHA', '/media/gy2bpjvq/1-zha-by-frederic-aranda.jpg', '/media-hub/news/behind-the-lens-frederic-aranda-on-photographing-the-people-of-zha'],
        ];
        foreach ($zhaMediaCards as $idx => $zm) {
            if (isset($mediaPool[$idx])) {
                $mp = $mediaPool[$idx];
                $newTitle = trim((string)($mp['title'] ?? ''));
                if ($newTitle !== '' && $zm[0] !== 'ZHA') {
                    $search[] = $zm[0];
                    $replace[] = htmlspecialchars($newTitle, ENT_QUOTES, 'UTF-8');
                }
                $newImg = trim((string)($mp['image'] ?? ''));
                if ($newImg === '') {
                    $newImg = '/media-deidea/projects/943383347b.jpg';
                }
                $search[] = $zm[1];
                $replace[] = $newImg;
                if (!empty($zm[2]) && !empty($mp['slug'])) {
                    $isNewsItem = isset($mp['categories']) || isset($mp['date']);
                    $targetHref = $isNewsItem ? ('/media-hub/news/' . $mp['slug']) : ('/projects/' . $mp['slug']);
                    $search[] = $zm[2];
                    $replace[] = $targetHref;
                }
            }
        }
    }

    if (!empty($c['custom_replacements']) && is_array($c['custom_replacements'])) {
        foreach ($c['custom_replacements'] as $rule) {
            $from = (string)($rule['from'] ?? '');
            $to = (string)($rule['to'] ?? '');
            if ($from !== '' && $from !== $to) {
                $search[] = $from;
                $replace[] = $to;
            }
        }
    }

    $html = str_replace($search, $replace, $html);

    $logoCss = '<style>section:has(.card-focus),.quote-container,section:has(.quote-container){display:none!important;}header:hover,header:hover .nav-item,header:hover .nav-item p,header:hover a,header:hover button{color:#000000!important;}header.show-nav .header-logo{display:flex;align-items:center;}header.show-nav{height:64px!important;background:#09090B!important;border-bottom:1px solid #27272A!important;padding:0 2.5rem!important;display:flex!important;align-items:center!important;}header.show-nav .header-content{width:100%!important;justify-content:space-between!important;align-items:center!important;}header .nav.meganav{align-items:center!important;margin:0 auto!important;justify-content:center!important;}header.show-nav .header-logo img,header .header-logo img{display:block!important;opacity:1!important;visibility:visible!important;height:44px!important;width:44px!important;max-width:none!important;object-fit:contain;background-image:none!important;}.card-generic-wrapper{position:relative;cursor:pointer;}.listing-grid-content{display:grid!important;width:100%!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;}@media(min-width:768px){.listing-grid-content{grid-template-columns:repeat(3,minmax(0,1fr))!important;}}@media(min-width:1024px){.listing-grid-content{grid-template-columns:repeat(4,minmax(0,1fr))!important;}}.listing-grid-content>.box{display:block!important;width:100%!important;min-width:0!important;height:100%!important;}.listing-grid-content .card-generic-wrapper,.listing-grid-content .card-generic{width:100%!important;height:100%!important;}</style><script>document.addEventListener("click",function(e){if(e.target.closest("a,button"))return;var w=e.target.closest(".card-generic-wrapper");if(!w)return;var a=w.querySelector("a.primary-cta");if(a&&a.getAttribute("href")){window.location.href=a.getAttribute("href");}});</script>';
    $logoCss .= '<style>header .header-logo{display:flex!important;align-items:center!important;gap:0!important;}header.show-nav .header-logo img,header .header-logo img{height:22px!important;}header .header-logo .deidea-logo-text{display:block!important;width:60px!important;margin-left:4px!important;font-size:0.9rem!important;font-weight:300!important;line-height:1.02!important;letter-spacing:0.02em!important;color:#b4b4b4!important;white-space:normal!important;}header .header-logo .deidea-logo-text:hover{color:#000!important;}</style>';
    $logoCss .= '<style>.nav-button.md.nav-item.main-nav{padding:0.5rem 0.75rem!important;margin:0.15rem 0.25rem!important;}</style>';
    $logoCss .= '<style>@media(min-width:768px){header.show-nav .nav.meganav{align-items:center!important;}}</style>';
    $docNavJs = '<script>(function(){function syncNav(){var hr=document.querySelector(".home-reference");if(hr&&!hr.querySelector("iframe.deidea-hero-yt")){var hf=document.createElement("iframe");hf.className="deidea-hero-yt";hf.src="https://www.youtube.com/embed/eqp4rK-zjfY?start=26&autoplay=1&mute=1&loop=1&playlist=eqp4rK-zjfY&controls=0&rel=0";hf.allow="autoplay; encrypted-media";hf.allowFullscreen=true;hf.style.cssText="position:absolute;inset:0;width:100%;height:100%;border:0;z-index:1;pointer-events:none;";hr.style.position="relative";hr.appendChild(hf);}var bb=document.querySelector(".content-block-bannerFullBleed");if(bb){var sec=bb.closest("section, .module, .card-generic, .banner-full-bleed")||bb.parentElement;var bmh=(sec?sec.querySelector(".media-holder"):null)||sec;if(bmh&&!bmh.querySelector("iframe.deidea-yt-vid")){var f=document.createElement("iframe");f.className="deidea-yt-vid";f.src="https://www.youtube.com/embed/eqp4rK-zjfY?start=26&autoplay=1&mute=1&loop=1&playlist=eqp4rK-zjfY&controls=0&rel=0";f.allow="autoplay; encrypted-media";f.allowFullscreen=true;f.style.cssText="position:absolute;inset:0;width:100%;height:100%;border:0;z-index:2;";bmh.appendChild(f);}}var logoLink=document.querySelector("header .header-logo");if(logoLink){var lImg=logoLink.querySelector("img");if(lImg){lImg.alt="De-iDEA Labs | [B.E.A.D]";lImg.title="De-iDEA Labs | [B.E.A.D]";if(lImg.getAttribute("src")!=="/media-deidea/logo1.png"){lImg.removeAttribute("srcset");lImg.src="/media-deidea/logo1.png";}}if(!logoLink.querySelector(".deidea-logo-text")){var sp=document.createElement("span");sp.className="deidea-logo-text";sp.textContent="De-iDEA Labs";sp.style.cssText="margin-left:0.65rem;font-size:0.95rem;font-weight:400;letter-spacing:0.04em;color:inherit;white-space:nowrap;";logoLink.appendChild(sp);}}var nav=document.querySelector("header .nav.meganav");if(nav&&!nav.dataset.docNav){nav.dataset.docNav="1";var links=[["About Us","/about-us"],["People","/people"],["Projects","/projects"],["News & Events","/news-events"],["Awards","/awards"],["Conferences","/conferences"],["Publication","/publications"],["Contact Us","/contact-us"]];nav.innerHTML=links.map(function(l){return \'<a href="\'+l[1]+\'" class="button nav-button md nav-item main-nav" style="text-decoration:none;color:inherit;display:inline-flex;align-items:center;"><p class="text text-i-xs" style="margin:0;">\'+l[0]+\'</p></a>\';}).join("");}var fTop=document.querySelector("footer .footer-top-links");if(fTop&&!fTop.dataset.docFooter){fTop.dataset.docFooter="1";var fLinks=[["About Us","/about-us"],["People","/people"],["Projects","/projects"],["News & Events","/news-events"],["Awards","/awards"],["Conferences","/conferences"],["Publication","/publications"],["Contact Us","/contact-us"]];fTop.innerHTML=fLinks.map(function(l){return \'<a class="text font-primary text-i-xs text-link footer-top-links-item" href="\'+l[1]+\'">\'+l[0]+\'</a>\';}).join("");}var fBot=document.querySelector("footer .footer-bottom-links");if(fBot&&!fBot.dataset.docFooterBot){fBot.dataset.docFooterBot="1";fBot.innerHTML=\'<a class="text font-primary text-i-xs text-link footer-bottom-links-item" href="/privacy-policy">Privacy Policy</a><a class="text font-primary text-i-xs text-link footer-bottom-links-item" href="/terms-of-use">Terms of Use</a>\';}}setTimeout(syncNav,50);setInterval(syncNav,500);})();</script>';
    $socialLinks = [
        [
            'href' => 'https://www.deidea.net/',
            'label' => 'Website',
            'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
        ],
        [
            'href' => 'https://www.facebook.com/DeideaLabs',
            'label' => 'Facebook',
            'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4z"/></svg>',
        ],
        [
            'href' => 'https://www.archilovers.com/teams/573492/de-idea-labs-b-e-a-d.html#projects',
            'label' => 'Archilovers',
            'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2 2 22h4.2l2.1-4.5h7.4L17.8 22H22L12 2zm-2.1 12.2L12 9.4l2.1 4.8H9.9z"/></svg>',
        ],
        [
            'href' => 'https://www.linkedin.com/in/166358685',
            'label' => 'LinkedIn',
            'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>',
        ],
        [
            'href' => 'https://www.youtube.com/channel/UCey58hvt2N3rpmR0jDnnQvA',
            'label' => 'YouTube',
            'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.2 31.2 0 0 0 0 12a31.2 31.2 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.2 31.2 0 0 0 24 12a31.2 31.2 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>',
        ],
    ];
    $socialMarkup = implode('', array_map(static function (array $social): string {
        return '<a class="footer-social-links-item" data-deidea-social-link="1" href="' . htmlspecialchars($social['href'], ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer" aria-label="' . htmlspecialchars($social['label'], ENT_QUOTES, 'UTF-8') . '" title="' . htmlspecialchars($social['label'], ENT_QUOTES, 'UTF-8') . '">' . $social['icon'] . '</a>';
    }, $socialLinks));
    $socialMarkupJson = json_encode($socialMarkup, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES);
    if (!is_string($socialMarkupJson)) {
        throw new RuntimeException('Unable to encode footer social links.');
    }
    $socialLinksJs = '<script>(function(){var markup=' . $socialMarkupJson . ';function sync(){var container=document.querySelector("footer .footer-social-links");if(!container||container.querySelector("a[data-deidea-social-link]"))return;container.innerHTML=markup;}if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",sync);}else{sync();}var observer=new MutationObserver(sync);observer.observe(document.documentElement,{childList:true,subtree:true});})();</script>';
    $filterCss = '<style>@media(min-width:768px){.listing-grid.project .filter-wrapper:not(.compact){display:flex!important;flex-wrap:wrap;align-items:flex-start;justify-content:flex-start;gap:.65rem;min-width:0;}.listing-grid.project .filter-wrapper .popover-wrapper{width:max-content;flex:0 0 auto;}}.listing-grid.project .filter-wrapper .popover-wrapper{min-width:0;max-width:max-content;}.listing-grid.project .filter-wrapper .popover-wrapper .popover-content{width:max-content!important;min-width:100%!important;max-width:calc(100vw - 24px)!important;}#deideaFilterMenu{display:none;position:fixed;min-width:220px;max-height:320px;overflow-y:auto;background:#18181B;border:1px solid #27272A;padding:0.4rem 0;z-index:999999;font-family:inherit;}#deideaFilterMenu.is-open{display:block;}#deideaFilterMenu .dfm-item{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:0.55rem 1rem;color:#fff;font-size:0.85rem;cursor:pointer;}#deideaFilterMenu .dfm-item:hover{background:#27272A;}#deideaFilterMenu .dfm-item svg{opacity:0;width:16px;height:16px;flex-shrink:0;}#deideaFilterMenu .dfm-item.checked svg{opacity:1;}</style>';
    $filterPositioningJs = '<script>(function(){var activeButton=null;function positionMenu(){var menu=document.getElementById("deideaFilterMenu");if(!menu||!menu.classList.contains("is-open")||!activeButton)return;var rect=activeButton.getBoundingClientRect();var margin=12;if(rect.bottom<=margin||rect.top>=window.innerHeight-margin){menu.classList.remove("is-open");activeButton=null;return;}var maxWidth=Math.max(1,window.innerWidth-margin*2);menu.style.width="max-content";menu.style.minWidth=Math.min(Math.max(220,rect.width),maxWidth)+"px";menu.style.maxWidth=maxWidth+"px";var menuWidth=menu.getBoundingClientRect().width;var left=Math.min(Math.max(margin,rect.left),window.innerWidth-margin-menuWidth);var below=Math.max(0,window.innerHeight-rect.bottom-margin);var above=Math.max(0,rect.top-margin);var maxHeight=Math.min(320,Math.max(80,window.innerHeight-margin*2));var openAbove=below<maxHeight&&above>below;var maxMenuHeight=Math.max(80,Math.min(maxHeight,openAbove?above:below));menu.style.maxHeight=maxMenuHeight+"px";var menuHeight=menu.getBoundingClientRect().height;menu.style.top=(openAbove?Math.max(margin,rect.top-menuHeight-2):Math.min(rect.bottom+2,window.innerHeight-margin-menuHeight))+"px";menu.style.left=left+"px";}window.addEventListener("click",function(event){var target=event.target;var button=target&&target.closest?target.closest(".filter-wrapper .popover-wrapper > button"):null;if(button){activeButton=button;requestAnimationFrame(positionMenu);return;}if(!target||!target.closest||!target.closest("#deideaFilterMenu"))activeButton=null;},true);window.addEventListener("scroll",positionMenu,{passive:true});window.addEventListener("resize",positionMenu);})();</script>';
    $projectCategories = require __DIR__ . '/../config/project_categories.php';
    $projectCategoriesJson = json_encode($projectCategories, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    if (!is_string($projectCategoriesJson)) {
        throw new RuntimeException('Unable to encode project categories.');
    }
    $filterJs = '<script>(function(){var deideaFilters={"expertise":["Architecture","Urban Design","Structural Design","Interior","Parametric Design","Product Design","Landscape","Conservation","Research"],"category":__PROJECT_CATEGORIES__,"construction status":["Complete","Under Construction","Design","Concept"],"country":["Israel","United Kingdom"],"region":["Middle East","Europe"]};var selectedMap={};var selectedCategoryMap={};(function(){var qs=new URLSearchParams(window.location.search);["expertise","typology","status","country","region"].forEach(function(k){var v=qs.get(k);if(v)selectedMap[v.trim().toLowerCase()]=true;});var category=qs.get("category");if(category)selectedCategoryMap[category.trim().toLowerCase()]=true;})();var activeKey=null;var allProjects=[];var checkSvg=\'<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16"><path fill="currentColor" d="M6 10.78 3.22 8l-.947.94L6 12.667l8-8-.94-.94z"></path></svg>\';function esc(s){return String(s||"").replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;");}function getMenu(){var m=document.getElementById("deideaFilterMenu");if(!m){m=document.createElement("div");m.id="deideaFilterMenu";document.body.appendChild(m);}return m;}function renderMenu(key,btn){var m=getMenu();var opts=deideaFilters[key]||[];m.innerHTML=opts.map(function(o){var optionValue=o.toLowerCase();var isChk=key==="category"?!!selectedCategoryMap[optionValue]:!!selectedMap[optionValue];return \'<div class="dfm-item\'+(isChk?" checked":"")+\'" data-val="\'+esc(o)+\'"><span>\'+esc(o)+\'</span>\'+checkSvg+\'</div>\';}).join("");var r=btn.getBoundingClientRect();var margin=12;var maxWidth=Math.max(1,window.innerWidth-margin*2);var menuWidth=Math.min(Math.max(200,r.width),maxWidth);var left=Math.min(Math.max(margin,r.left),window.innerWidth-margin-menuWidth);var below=Math.max(0,window.innerHeight-r.bottom-margin);var above=Math.max(0,r.top-margin);var maxHeight=Math.min(320,Math.max(80,window.innerHeight-margin*2));var openAbove=below<maxHeight&&above>below;var menuHeight=Math.max(80,Math.min(maxHeight,openAbove?above:below));m.style.width=menuWidth+"px";m.style.minWidth=Math.min(220,menuWidth)+"px";m.style.maxWidth=maxWidth+"px";m.style.maxHeight=menuHeight+"px";m.style.top=(openAbove?Math.max(margin,r.top-menuHeight-2):Math.min(r.bottom+2,window.innerHeight-margin-menuHeight))+"px";m.style.left=left+"px";m.classList.add("is-open");activeKey=key;}var currentPage=1;var perPage=8;function renderExpertiseGrid(grid){var cats=deideaFilters.expertise.slice(0,8);var arrowSvg=\'<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M17.045 9.25h-2.329l-3.64-4.096Q11.73 4.579 12.378 4zM4.663 10.768v1.738h12.586l-6.965 6.191q.578.65 1.152 1.303l7.291-6.482c.264-.236.447-.484.54-.756.096-.279.083-.54.026-.77a1.6 1.6 0 0 0-.48-.815c-.263-.236-.614-.383-1.043-.408H4.663" clip-rule="evenodd"></path></svg>\';grid.innerHTML=cats.map(function(cat){var match=allProjects.find(function(p){return (p.expertise||"").toLowerCase().indexOf(cat.toLowerCase())!==-1;})||allProjects[0]||{};var img=esc(cat==="Structural Design"?"/media-deidea/structural-design-card.png":(cat==="Interior"?"/media-deidea/interior-card.jpg":(cat==="Product Design"?"/media-deidea/product-design-card.jpg":(cat==="Landscape"?"/media-deidea/landscape-card.png":(cat==="Parametric Design"?"/media-deidea/parametric-design-card.png":(match.image||"/media-deidea/projects/943383347b.jpg"))))));var href="/projects?expertise="+encodeURIComponent(cat);return \'<div class="box" style="display:block!important;opacity:1!important;"><div class="card-generic-wrapper" style="cursor:pointer;" onclick="window.location.href=\\\'\'+href+\'\\\'"><div class="card card-generic"><div class="box flex flex-initial shrink-0 media-holder card-media-holder"><img src="\'+img+\'" alt="\'+esc(cat)+\'" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block;"></div><div class="stack flex flex-col items-start text-left content-block content-block-generic card-content"><div class="stack flex flex-row items-start pre-content"><div class="stack flex flex-row items-start info"></div></div><h4 class="text font-primary text-h4 heading-title"><span class="clamp">\'+esc(cat)+\'</span></h4><div class="stack flex flex-row items-start button-group row"><a class="button button-primary md primary-cta" href="\'+href+\'" aria-label="View More" title="View More"><div class="stack flex flex-row items-start">View More<div class="box flex flex-initial shrink-0 arrow"><div class="box flex flex-initial shrink-0 arrow-1" style="opacity:1;transform:none;">\'+arrowSvg+\'</div></div></div></a></div></div></div></div></div>\';}).join("");var pag=document.getElementById("deideaGridPag");if(pag){pag.innerHTML="";pag.style.display="none";}}function renderGrid(){var grid=document.querySelector(".listing-grid-content");if(!grid||allProjects.length===0)return;if(grid.classList.contains("expertisecardmodel")&&window.location.pathname==="/"){renderExpertiseGrid(grid);return;}var selected=Object.keys(selectedMap).filter(function(k){return selectedMap[k];});var selectedCategories=Object.keys(selectedCategoryMap).filter(function(k){return selectedCategoryMap[k];});var clearAllButton=Array.from(document.querySelectorAll(".result-count-wrapper button")).find(function(button){return /clear\s*all/i.test(button.textContent||"");});if(clearAllButton)clearAllButton.disabled=selected.length===0&&selectedCategories.length===0;var filtered=allProjects.filter(function(p){var category=String(p.category||"").trim().toLowerCase();if(selectedCategories.length&&!selectedCategories.some(function(selectedCategory){return category===selectedCategory;}))return false;if(selected.length===0)return true;var hay=[p.title,p.category,p.expertise,p.typology,p.construction_status,p.country,p.region,p.city].join(" ").toLowerCase();return selected.some(function(s){return hay.indexOf(s)!==-1;});});var totalPages=Math.max(1,Math.ceil(filtered.length/perPage));if(currentPage>totalPages)currentPage=1;var pageItems=filtered.slice((currentPage-1)*perPage,currentPage*perPage);var arrowSvg=\'<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M17.045 9.25h-2.329l-3.64-4.096Q11.73 4.579 12.378 4zM4.663 10.768v1.738h12.586l-6.965 6.191q.578.65 1.152 1.303l7.291-6.482c.264-.236.447-.484.54-.756.096-.279.083-.54.026-.77a1.6 1.6 0 0 0-.48-.815c-.263-.236-.614-.383-1.043-.408H4.663" clip-rule="evenodd"></path></svg>\';grid.innerHTML=pageItems.map(function(p){var tag=esc(p.expertise||"Architecture");var img=esc(p.image||"/media-deidea/projects/943383347b.jpg");var href="/projects/"+esc(p.slug);var desc=esc(p.description||((p.title||"")+" — architectural and design project by De-iDEA Labs | [B.E.A.D]."));return \'<div class="box" style="display:block!important;opacity:1!important;"><div class="card-generic-wrapper" style="cursor:pointer;" onclick="window.location.href=\\\'\'+href+\'\\\'"><div class="card card-generic"><div class="box flex flex-initial shrink-0 media-holder card-media-holder"><img src="\'+img+\'" alt="\'+esc(p.title)+\'" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block;"></div><div class="stack flex flex-col items-start text-left content-block content-block-generic card-content"><div class="stack flex flex-row items-start pre-content"><div class="stack flex flex-row items-start info"><p class="text font-primary text-i-xs info-tag">\'+tag+\'</p></div></div><h4 class="text font-primary text-h4 heading-title"><span class="clamp">\'+esc(p.title)+\'</span></h4><p class="text font-primary text-p-sm description"><span class="clamp">\'+desc+\'</span></p><div class="stack flex flex-row items-start button-group row"><a class="button button-primary md primary-cta" href="\'+href+\'" aria-label="View Project" title="View Project"><div class="stack flex flex-row items-start">View Project<div class="box flex flex-initial shrink-0 arrow"><div class="box flex flex-initial shrink-0 arrow-1" style="opacity:1;transform:none;">\'+arrowSvg+\'</div></div></div></a></div></div></div></div></div>\';}).join("");var pag=document.getElementById("deideaGridPag");if(!pag){pag=document.createElement("div");pag.id="deideaGridPag";pag.style.cssText="display:flex;justify-content:center;align-items:center;gap:0.5rem;margin:2.5rem 0 1rem;flex-wrap:wrap;";grid.parentNode.insertBefore(pag,grid.nextSibling);}if(totalPages>1){var btns="";if(currentPage>1)btns+=\'<button type="button" data-pg="\'+(currentPage-1)+\'" style="padding:0.55rem 1rem;background:#18181B;color:#fff;border:1px solid #27272A;cursor:pointer;font-size:0.8rem;">Previous</button>\';for(var i=1;i<=totalPages;i++){btns+=\'<button type="button" data-pg="\'+i+\'" style="padding:0.55rem 0.9rem;background:\'+(i===currentPage?"#fff":"#18181B")+\';color:\'+(i===currentPage?"#09090B":"#fff")+\';border:1px solid #27272A;cursor:pointer;font-size:0.8rem;">\'+i+\'</button>\';}if(currentPage<totalPages)btns+=\'<button type="button" data-pg="\'+(currentPage+1)+\'" style="padding:0.55rem 1rem;background:#18181B;color:#fff;border:1px solid #27272A;cursor:pointer;font-size:0.8rem;">Next</button>\';pag.innerHTML=btns;pag.style.display="flex";}else{pag.innerHTML="";pag.style.display="none";}var cnt=Array.from(document.querySelectorAll("p,span")).find(function(el){return /^\d+\s+PROJECTS$/i.test((el.textContent||"").trim());});if(cnt)cnt.textContent=filtered.length+" PROJECTS";}function loadProjects(){var grid=document.querySelector(".listing-grid-content");if(!grid||grid.dataset.dbLoaded)return;grid.dataset.dbLoaded="1";fetch("/api-projects.php").then(function(r){return r.json();}).then(function(d){if(d&&Array.isArray(d.projects)&&d.projects.length>0){allProjects=d.projects;renderGrid();}}).catch(function(){});}document.addEventListener("click",function(e){var btn=e.target.closest(".filter-wrapper .popover-wrapper > button");if(btn){e.preventDefault();e.stopPropagation();e.stopImmediatePropagation();var lbl=btn.querySelector("p.text");var key=(lbl?lbl.textContent:"").trim().toLowerCase();var m=getMenu();if(m.classList.contains("is-open")&&activeKey===key){m.classList.remove("is-open");activeKey=null;}else if(deideaFilters[key]){renderMenu(key,btn);}return;}var item=e.target.closest("#deideaFilterMenu .dfm-item");if(item){e.preventDefault();e.stopPropagation();var val=(item.getAttribute("data-val")||"").toLowerCase();var selectedOptions=activeKey==="category"?selectedCategoryMap:selectedMap;selectedOptions[val]=!selectedOptions[val];item.classList.toggle("checked",!!selectedOptions[val]);currentPage=1;renderGrid();return;}var pgBtn=e.target.closest("#deideaGridPag button[data-pg]");if(pgBtn){e.preventDefault();e.stopPropagation();currentPage=parseInt(pgBtn.getAttribute("data-pg"),10)||1;renderGrid();window.scrollTo({top:320,behavior:"smooth"});return;}var clr=e.target.closest("button,a");if(clr&&/clear\s*all/i.test(clr.textContent||"")){e.preventDefault();e.stopPropagation();selectedMap={};selectedCategoryMap={};var m=getMenu();m.classList.remove("is-open");renderGrid();return;}if(!e.target.closest("#deideaFilterMenu")){var m=document.getElementById("deideaFilterMenu");if(m)m.classList.remove("is-open");activeKey=null;}},true);setTimeout(loadProjects,200);setInterval(loadProjects,800);})();</script>';
    $html = str_replace(
        [
            '/media/adtpt3ck/6_zha_beeah-hq_sharjah_uae_-huftonpluscrow-2-1.jpg',
            '/media/0pbhfkh4/projects-video-screenshot.jpg',
            '/media/phmjyvqp/people-header-screenshot.jpg',
            '/media/mvdhc2b0/zha-brand-screenshot-suggestion.jpg',
            '/media/xfnbc5ft/02455_cp_vsb_dec23_n302923.jpg',
            'href="/media-deidea/logo1.png" type="image/png"',
            'href="/media-deidea/logo1.png" type="image/png"',
            '/favicon-32x32.png',
            '/favicon-16x16.png',
            '/apple-touch-icon.png',
            'Global Architecture Studio | ZHA Architects',
            'ZHA Architects',
            '191 PROJECTS',
            '191 projects',
        ],
        [
            '/media-deidea/projects/943383347b.jpg',
            '/media-deidea/projects/3766910fd9.jpg',
            '/media-deidea/people-hero.jpg',
            '/media-deidea/about-card.jpg',
            '/media-deidea/about-card.jpg',
            'href="/media-deidea/logo1.png" type="image/png"',
            'href="/media-deidea/logo1.png" type="image/png"',
            '/media-deidea/logo1.png',
            '/media-deidea/logo1.png',
            '/media-deidea/logo1.png',
            'De-iDEA Labs | [B.E.A.D] — Architecture & Design Practice',
            'De-iDEA Labs | [B.E.A.D]',
            '28 PROJECTS',
            '28 projects',
        ],
        $html
    );
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $projectCarouselJs = '';
    if ($requestPath === '/') {
        ob_start();
        include __DIR__ . '/components/projects-carousel.php';
        $projectsCarousel = (string)ob_get_clean();
        $projectsCarouselJson = json_encode($projectsCarousel, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        if ($projectsCarouselJson === false) {
            throw new RuntimeException('Unable to encode the homepage projects carousel.');
        }
        $projectCarouselScript = <<<'JS'
<script>
(function () {
    var markup = __PROJECTS_CAROUSEL_MARKUP__;

    function initializeCarousel(section) {
        var viewport = section.querySelector(".projects-carousel-viewport");
        var slides = Array.from(section.querySelectorAll(".projects-carousel-card"));
        var currentIndex = slides.length > 1 ? 1 : 0;
        if (!viewport || slides.length === 0) return;

        function updateCount() {
            slides.forEach(function (slide, index) {
                slide.classList.toggle("is-active", index === currentIndex);
                var count = slide.querySelector(".projects-carousel-count");
                if (count) {
                    var projectNumber = Number(slide.getAttribute("data-project-number")) || index + 1;
                    count.textContent = String(projectNumber).padStart(2, "0") + " / " + String(slides.length).padStart(2, "0");
                }
            });
        }

        function goTo(index, behavior) {
            currentIndex = (index + slides.length) % slides.length;
            var viewportRect = viewport.getBoundingClientRect();
            var slideRect = slides[currentIndex].getBoundingClientRect();
            var left = viewport.scrollLeft + slideRect.left - viewportRect.left - (viewport.clientWidth - slideRect.width) / 2;
            viewport.scrollTo({ left: left, behavior: behavior || "smooth" });
            updateCount();
        }

        section.querySelector(".projects-carousel-control.prev").addEventListener("click", function () {
            goTo(currentIndex - 1);
        });
        section.querySelector(".projects-carousel-control.next").addEventListener("click", function () {
            goTo(currentIndex + 1);
        });
        viewport.addEventListener("keydown", function (event) {
            if (event.key === "ArrowLeft") goTo(currentIndex - 1);
            if (event.key === "ArrowRight") goTo(currentIndex + 1);
        });
        viewport.addEventListener("scroll", function () {
            var center = viewport.getBoundingClientRect().left + viewport.clientWidth / 2;
            var nearest = 0;
            var nearestDistance = Infinity;
            slides.forEach(function (slide, index) {
                var rect = slide.getBoundingClientRect();
                var distance = Math.abs(rect.left + rect.width / 2 - center);
                if (distance < nearestDistance) {
                    nearest = index;
                    nearestDistance = distance;
                }
            });
            currentIndex = nearest;
            updateCount();
        }, { passive: true });

        updateCount();
        if (slides.length > 1) {
            window.requestAnimationFrame(function () {
                goTo(currentIndex, "auto");
            });
        } else {
            section.querySelector(".projects-carousel-control.prev").hidden = true;
            section.querySelector(".projects-carousel-control.next").hidden = true;
        }
    }

    function mountCarousel() {
        if (window.location.pathname !== "/") return false;
        if (document.querySelector(".projects-carousel-section")) return true;

        var originalCarousel = document.querySelector("section.focus-carousel");
        if (!originalCarousel) return false;

        originalCarousel.insertAdjacentHTML("beforebegin", markup);
        var section = document.querySelector(".projects-carousel-section");
        if (!section) return false;
        initializeCarousel(section);
        return true;
    }

    function startMounting() {
        var attempts = 0;
        var stableChecks = 0;
        var timer = window.setInterval(function () {
            attempts += 1;
            if (window.location.pathname !== "/") {
                window.clearInterval(timer);
                return;
            }
            if (mountCarousel()) {
                stableChecks += 1;
            } else {
                stableChecks = 0;
            }
            if (stableChecks >= 6 || attempts >= 40) {
                window.clearInterval(timer);
            }
        }, 500);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", function () {
            window.setTimeout(startMounting, 1200);
        }, { once: true });
    } else {
        window.setTimeout(startMounting, 1200);
    }
})();
</script>
JS;
        $projectCarouselJs = str_replace('__PROJECTS_CAROUSEL_MARKUP__', $projectsCarouselJson, $projectCarouselScript);
    }
    $heroVideoJs = <<<'HTML'
<script>
(function () {
    function mountVideo(el, src, cls, poster) {
        if (!el) return;
        var existingVideo = el.querySelector("video." + cls);
        if (existingVideo) {
            if (existingVideo.paused && document.visibilityState === "visible") {
                existingVideo.play().catch(function (error) {
                    console.warn("Unable to resume background video playback.", error);
                });
            }
            return;
        }
        var video = document.createElement("video");
        video.className = cls;
        if (poster) video.poster = poster;
        video.src = src;
        video.autoplay = true;
        video.muted = true;
        video.loop = true;
        video.playsInline = true;
        video.setAttribute("muted", "");
        video.setAttribute("playsinline", "");
        video.style.cssText = "position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:2;pointer-events:none;";
        el.appendChild(video);
        video.play().catch(function () {});
    }

    function mountProjectsHeroVideo() {
        if (window.location.pathname !== "/projects") return;
        var heroMedia = document.querySelector(".hero-left-aligned .media-holder-background");
        var heroImage = heroMedia ? heroMedia.querySelector("img") : null;
        mountVideo(
            heroMedia,
            "/media-deidea/hero-video.mp4",
            "deidea-projects-hero-vid",
            heroImage ? heroImage.currentSrc || heroImage.src : ""
        );
    }

    function mountHeroVideo() {
        mountProjectsHeroVideo();
        if (window.location.pathname !== "/") return;
        var heroMedia = document.querySelector(
            ".hero-home .media-holder, main section:first-of-type .media-holder, .hero-container .media-holder"
        );
        var heroImage = heroMedia ? heroMedia.querySelector("img") : null;
        if (heroImage && heroImage.getAttribute("src") !== "/media-deidea/banner-poster.jpg") {
            heroImage.removeAttribute("srcset");
            heroImage.src = "/media-deidea/banner-poster.jpg";
            heroImage.alt = "De-iDEA Labs architectural design visualization";
        }
        mountVideo(
            heroMedia,
            "/media-deidea/site-hero-video.mp4",
            "deidea-hero-vid",
            "/media-deidea/banner-poster.jpg"
        );

        var bannerContent = document.querySelector(".content-block-bannerFullBleed");
        if (bannerContent) {
            var banner = bannerContent.closest("section, .module, .card-generic, .banner-full-bleed") || bannerContent.parentElement;
            var bannerMedia = banner ? banner.querySelector(".media-holder") : null;
            var bannerImage = bannerMedia ? bannerMedia.querySelector("img") : null;
            if (bannerImage && bannerImage.getAttribute("src") !== "/media-deidea/banner-poster.jpg") {
                bannerImage.removeAttribute("srcset");
                bannerImage.src = "/media-deidea/banner-poster.jpg";
                bannerImage.alt = "Architectural project by De-iDEA Labs";
            }
            var sustainabilityVideoImage = document.querySelector(
                ".card-rich-text-and-two-media .media-holder.left .video-wrapper img"
            );
            if (sustainabilityVideoImage && sustainabilityVideoImage.getAttribute("src") !== "/media-deidea/sustainability-bridge.jpg") {
                sustainabilityVideoImage.removeAttribute("srcset");
                sustainabilityVideoImage.src = "/media-deidea/sustainability-bridge.jpg";
                sustainabilityVideoImage.alt = "Landscape bridge rendering";
            }
            var sustainabilityImage = document.querySelector(
                'img[src*="1_striatus_video_full-version00_04_03_07still003.jpg"]'
            );
            if (sustainabilityImage) {
                sustainabilityImage.removeAttribute("srcset");
                sustainabilityImage.src = "/media-deidea/sustainability-top-view.jpg";
                sustainabilityImage.alt = "Top view of a landscaped outdoor project";
            }
            mountVideo(
                bannerMedia || banner,
                "/media-deidea/arab-culture-centre-video.mp4",
                "deidea-banner-vid",
                "/media-deidea/banner-poster.jpg"
            );
        }

        var aboutMedia = document.querySelector(".card-rich-text-and-two-media .video-wrapper");
        if (aboutMedia && !aboutMedia.dataset.replaced) {
            aboutMedia.dataset.replaced = "1";
            aboutMedia.innerHTML = '<img src="/media-deidea/about-card.jpg" alt="About De-iDEA Labs" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block;">';
        }
    }

    setTimeout(mountHeroVideo, 150);
    setInterval(mountHeroVideo, 1000);
})();
</script>
HTML;
    $homeCss = '<style>.content-block-bannerFullBleed .tag{display:none!important;}section.focus-carousel{display:none!important;}.home-reference,.home-heading,.home-heading-item,main.page-main section.module,main.page-main section.module [style*="opacity"]{opacity:1!important;transform:none!important;}.home-reference,.home-heading-wrapper{z-index:10!important;}</style>';
    $peopleCss = '<style>.deidea-person-card,.deidea-person-card *{opacity:1!important;visibility:visible!important;}</style>';
    $peopleJs = '<script>(function(){var cachedTeam=null;function renderDeideaPeople(){if(window.location.pathname!=="/people")return;if(document.querySelector(".deidea-person-card"))return;var firstBlock=document.querySelector(".content-block-teamMember");if(!firstBlock)return;var firstCard=firstBlock.closest(".card")||firstBlock.parentElement;var grid=firstCard?firstCard.parentElement:null;if(!grid)return;var allGroups=Array.from(document.querySelectorAll("section, .module")).filter(function(s){return s.querySelector(".content-block-teamMember");});allGroups.forEach(function(s,idx){if(idx===0){var h=s.querySelector("h1,h2,h3");if(h)h.textContent="Team";}else{s.style.setProperty("display","none","important");}});function applyTeam(team){if(!team||!team.length)return;var tpl=firstCard.outerHTML;grid.innerHTML=team.map(function(m){var parts=(m.name||"").trim().split(/\s+/);var last=parts.length>1?parts.pop():"";var first=parts.join(" ");var el=document.createElement("div");el.innerHTML=tpl;var c=el.firstElementChild;c.classList.add("deidea-person-card");c.style.setProperty("opacity","1","important");c.style.setProperty("transform","none","important");var img=c.querySelector("img");if(img){img.removeAttribute("srcset");img.src=m.image||"/media-deidea/people/51551fd23c.jpg";img.alt=m.name||"";img.style.filter="grayscale(100%)";}c.querySelectorAll(".caption").forEach(function(cap){cap.textContent="";});var ht=c.querySelector(".heading-title");if(ht){ht.innerHTML=first+(last?"<br>"+last:"");}c.style.cursor="pointer";return c.outerHTML;}).join("");}if(cachedTeam){applyTeam(cachedTeam);return;}fetch("/api-people.php").then(function(r){return r.json();}).then(function(d){cachedTeam=(d&&d.team)||[];applyTeam(cachedTeam);}).catch(function(){});}setTimeout(renderDeideaPeople,50);setInterval(renderDeideaPeople,400);})();</script>';
    $fontHead = '<link rel="stylesheet" href="/fonts/fonts.css"><style>:root,html,body,.font-primary,.text,h1,h2,h3,h4,h5,h6,p,a,button,input,textarea,select{font-family:"HelveticaNeueLT-Light","HelveticaNeueLT-Roman","Helvetica Neue",Helvetica,Arial,sans-serif!important;}</style>';
    $filterJs = str_replace('__PROJECT_CATEGORIES__', $projectCategoriesJson, $filterJs);
    $html = str_replace('</head>', '<link rel="icon" href="/media-deidea/logo1.png" type="image/png">' . $fontHead . $logoCss . $filterCss . $filterPositioningJs . $homeCss . $peopleCss . $docNavJs . $socialLinksJs . $filterJs . $heroVideoJs . $peopleJs . $projectCarouselJs . '</head>', $html);

    return $html;
}
