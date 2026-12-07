<?php
/**
 * Where old gnathosdental.in addresses should go now.
 *
 * The domain has been a WordPress site (2023-2025), a JavaScript app (2025) and, in early 2026,
 * a PHP site served without ".php". Google and other websites still link to those addresses,
 * and in August 2025 the domain also served about 230 spam pages (legal guides, car laws and
 * so on) that never belonged to the clinic.
 *
 * gnathos_legacy_redirect() returns [301, '/new-address'] for an old page we can place,
 * [410, null] for spam and old system files (tells Google they are gone for good), or
 * [404, null] for anything else. It is used by /404.php, which .htaccess sends every
 * request for a missing file to.
 */

/** Exact old addresses (lowercase, no trailing slash). */
function gnathos_legacy_exact(): array
{
    return [
        '/about-us'                         => '/about.php',
        '/contact-us'                       => '/contact.php',
        '/appointment'                      => '/contact.php',
        '/book-appointment'                 => '/contact.php',
        '/custom-calendar/book-appointment' => '/contact.php',
        '/faqs'                             => '/',
        '/our-services'                     => '/',
        '/dental-services'                  => '/',
        '/dentist'                          => '/',
        '/best-dental-hospital'             => '/',
        '/dental-clinic-in-hyderabad'       => '/',
        '/dental-clinic-in-hyderabad-2'     => '/',
        '/coming-soon'                      => '/',
        '/terms-of-services'                => '/',
        '/health-videos'                    => '/',
        '/smile-gallery'                    => '/cosmetic-dentistry.php',
        '/best-dental-implant-clinic'       => '/dental-implant.php',
        '/single-tooth-implant-cost'        => '/blog/dental-implant-cost-in-hyderabad/',
        '/invisible-braces-cost-in-hyderabad' => '/blog/clear-aligners-cost-in-hyderabad/',
        '/teeth-gap-filling-cost'           => '/blog/gap-between-front-teeth-treatment/',
        '/dental-filling-cost'              => '/blog/tooth-coloured-fillings-vs-silver-fillings/',
        '/blog/dental-filling-cost'         => '/blog/tooth-coloured-fillings-vs-silver-fillings/',
        '/dental-bridge-cost-in-hyderabad'  => '/blog/dental-implants-vs-bridge-vs-dentures/',
        '/blog/dental-bridge-cost-in-hyderabad' => '/blog/dental-implants-vs-bridge-vs-dentures/',
        '/dental-calculus-bridge'           => '/blog/deep-teeth-cleaning-scaling-root-planing/',
        '/blog/dental-calculus-bridge'      => '/blog/deep-teeth-cleaning-scaling-root-planing/',
        '/cost-of-dental-surgeries'         => '/oral-surgeries.php',
        '/blog/cost-of-dental-surgeries'    => '/oral-surgeries.php',
        '/can-braces-fix-an-asymmetrical-face' => '/blog/overbite-underbite-crossbite-treatment/',
        '/difference-between-milk-teeth-and-permanent-teeth' => '/blog/childs-first-dental-visit/',
        '/how-salt-keeps-dental-problems-away' => '/blog/essential-oral-hygiene-habits/',
        '/blog/doctor-post/dr-pratyusha'    => '/about.php',
        '/blog/doctor-post/dr-nawatha'      => '/about.php',
        '/sitemap_index.xml'                => '/sitemap.xml',
    ];
}

/**
 * Slug keywords, most specific first: [pattern, new address].
 * Applied to the last part of an old address such as /blog/<slug>/ or /<slug>/.
 */
function gnathos_legacy_rules(): array
{
    return [
        // Wisdom teeth
        ['#wisdom.*(cost|price)#', '/blog/wisdom-tooth-removal-cost-in-hyderabad/'],
        ['#(wisdom.*(food|eat)|(food|eat).*wisdom)#', '/blog/what-to-eat-after-tooth-extraction/'],
        ['#(wisdom.*(recover|care|home-care|after|heal))|((recover|care).*wisdom)#', '/blog/wisdom-tooth-removal-recovery-tips/'],
        ['#impacted#', '/blog/impacted-wisdom-tooth-symptoms/'],
        ['#wisdom.*(pain|problem|when-to)#', '/blog/wisdom-tooth-pain-relief/'],
        ['#(wisdom.*(myth|painless|recommend|signs|why)|(myth|painless|recommend|signs|why).*wisdom)#', '/blog/should-you-remove-wisdom-teeth-without-pain/'],
        ['#wisdom#', '/wisdom-tooth-removal.php'],
        // Root canals
        ['#(root-canal|rct).*(cost|price)#', '/blog/root-canal-treatment-cost-in-hyderabad/'],
        ['#root-canal.*extraction#', '/blog/root-canal-vs-tooth-extraction/'],
        ['#root-canal.*myth#', '/blog/painless-root-canal-treatment-myths-facts/'],
        ['#(post-root-canal|root-canal.*(care|recover|heal|after))#', '/blog/pain-after-root-canal-treatment/'],
        ['#(how-long.*root-canal|root-canal.*how-long)#', '/blog/single-sitting-root-canal-treatment/'],
        ['#(need-a-root-canal|root-canal.*(necessary|signs|need))#', '/blog/do-i-need-a-root-canal-signs/'],
        ['#(root-canal|rct|periapical)#', '/root-canal.php'],
        // Implants
        ['#implant.*(cost|price)#', '/blog/dental-implant-cost-in-hyderabad/'],
        ['#(implant.*(heal|after|recover)|(heal|recover).*implant)#', '/blog/what-to-eat-after-dental-implant-surgery/'],
        ['#(osseointegration|implant.*(long|life|longevity|last))#', '/blog/how-long-do-dental-implants-last/'],
        ['#(implant.*(safe|cancer|myth|misconception)|(myth|misconception).*implant)#', '/blog/are-dental-implants-painful/'],
        ['#(implant.*(take|step|procedure)|how-long.*implant)#', '/blog/dental-implant-procedure-step-by-step/'],
        ['#(types.*implant|implant.*(types|guide|know|benefit|health))#', '/blog/guide-to-dental-implants-hyderabad/'],
        ['#(implant|single-tooth-replacement)#', '/dental-implant.php'],
        // Crowns and bridges
        ['#crown.*(cost|price)#', '/blog/dental-crown-cost-in-hyderabad/'],
        ['#(crown.*(life|long|care)|(life|long|care).*crown)#', '/blog/how-long-do-dental-crowns-last/'],
        ['#(crowns?-(in-)?hyderabad|^zirconia-crowns?$|^dental-crowns-(and-)?bridges$)#', '/dental-crowns.php'],
        ['#(zirconia|porcelain|ceramic|crown)#', '/blog/types-of-dental-crowns/'],
        ['#bridge#', '/blog/dental-implants-vs-bridge-vs-dentures/'],
        // Aligners and braces
        ['#(aligner|invisible-braces).*(cost|price)#', '/blog/clear-aligners-cost-in-hyderabad/'],
        ['#(vs-conventional|types-of-dental-braces|different-types-of-dental-braces|best-invisible-braces)#', '/blog/clear-aligners-vs-metal-braces/'],
        ['#(aligner|invisible-braces|braces|orthodont)#', '/aligners.php'],
        // Cosmetic
        ['#^(smile-designing(-in-hyderabad)?|dental-veneers-in-hyderabad)$#', '/cosmetic-dentistry.php'],
        ['#(smile-design|simle-design|smile-designing)#', '/blog/digital-smile-design-explained/'],
        ['#bonding#', '/blog/composite-bonding-vs-veneers/'],
        ['#veneer#', '/blog/smile-makeover-veneers-and-bonding/'],
        ['#(black-stains|yellow|whiten)#', '/blog/why-are-my-teeth-yellow/'],
        ['#(diastema|gap)#', '/blog/gap-between-front-teeth-treatment/'],
        // Gums
        ['#gingivitis|types-of-gum|gum-disease#', '/blog/gingivitis-vs-periodontitis/'],
        ['#periodont#', '/blog/gingivitis-vs-periodontitis/'],
        ['#reced#', '/blog/receding-gums-treatment/'],
        ['#flap-surgery#', '/blog/deep-teeth-cleaning-scaling-root-planing/'],
        ['#gum#', '/blog/bleeding-gums-causes-and-treatment/'],
        // General dentistry and common problems
        ['#(bad-breath|halitosis)#', '/blog/bad-breath-causes-and-treatment/'],
        ['#(bruxism|grinding)#', '/blog/teeth-grinding-bruxism/'],
        ['#(sensitive|enamel)#', '/blog/sensitive-teeth-causes-and-treatment/'],
        ['#caries-in-children#', '/blog/cavities-in-baby-teeth/'],
        ['#pediatric#', '/general-dentistry.php'],
        ['#(cavit|caries)#', '/blog/tooth-decay-stages/'],
        ['#filling#', '/blog/tooth-coloured-fillings-vs-silver-fillings/'],
        ['#pregnan#', '/blog/dental-treatment-during-pregnancy/'],
        ['#diabet#', '/blog/diabetes-and-oral-health/'],
        ['#(smoking|vaping)#', '/blog/early-signs-of-oral-cancer/'],
        ['#toothache#', '/blog/how-to-stop-toothache-at-night/'],
        ['#(bleeding-after-tooth-removal|tooth-extraction|tooth-removal)#', '/blog/tooth-extraction-what-to-expect/'],
        ['#(check-up|checkup|when-to-visit)#', '/blog/how-often-should-you-visit-the-dentist/'],
        ['#avoiding-dentist#', '/blog/how-to-overcome-dental-anxiety/'],
        ['#(teeth-cleaning|scaling)#', '/blog/deep-teeth-cleaning-scaling-root-planing/'],
        ['#(oral-hygiene|oral-health|keep-your-teeth|teeth-healthy|common-dental-problems|affordable-dental)#', '/blog/essential-oral-hygiene-habits/'],
        ['#(hyperdontia|too-many-teeth|burning-mouth|dry-mouth|future-of)#', '/general-dentistry.php'],
        // Old service pages
        ['#(cosmetic|smile)#', '/cosmetic-dentistry.php'],
        ['#(pre-prosthetic|surgery|surger)#', '/oral-surgeries.php'],
        ['#laser#', '/laser-dentistry.php'],
        ['#general-dentistry#', '/general-dentistry.php'],
        ['#(patient-care|personalized|safety|certified|technology|rechnology|highest-level)#', '/about.php'],
    ];
}

/** Words that mark the spam pages: no dental article used them. */
function gnathos_legacy_is_spam(string $slug): bool
{
    return (bool) preg_match(
        '#(^|-)(legal|legally|legality|law|laws|lawyer|lawyers|attorney|attorneys|court|courthouse|tax|taxes|'
        . 'agreement|agreements|contract|contracts|contractor|contractors|regulation|regulations|license|lease|'
        . 'rental|finance|financial|business|company|credit|marriage|rights|template|forms|tenant|firm|'
        . 'compliance|requirements|thermodynamics|gratuity|cartels|1040|rules|shipping|perpetuities|government|form)(-|$)#',
        $slug
    );
}

/** @return array{0:int,1:?string} */
function gnathos_legacy_redirect(string $uri): array
{
    $path = strtolower(rawurldecode((string) parse_url($uri, PHP_URL_PATH)));
    $path = '/' . trim($path, '/');

    $exact = gnathos_legacy_exact();
    if (isset($exact[$path])) {
        return [301, $exact[$path]];
    }

    // Old WordPress system files, feeds, sitemaps and theme leftovers.
    if (preg_match('#^/(wp-|xmlrpc|feed|feeds/|elementor-hf|cart|checkout|my-account|shop|pricing|home-two|our-projects|doctors/|testimonials|patient-testimonials|reviews/|vediotestimonial)#', $path)
        || preg_match('#^/(atom|index|feed)\.xml$|-sitemap\.xml$|/feed$#', $path)
        || preg_match('#^/(blog/)?(doctor-post|doctor-category)(/|$)#', $path)
        || preg_match('#^/[0-9,]+$#', $path)) {
        return [410, null];
    }

    // Old blog archive pages: categories, tags, authors and page 2, 3...
    if (preg_match('#^/(blogs?/)?(category|tag|author|page)(/|$)#', $path) || preg_match('#^/blogs?/page/\d+$#', $path)) {
        return [301, '/blog/'];
    }

    $slug = basename($path);
    if ($slug === '' || $slug === '.') {
        return [404, null];
    }
    if (gnathos_legacy_is_spam($slug)) {
        return [410, null];
    }

    foreach (gnathos_legacy_rules() as [$pattern, $target]) {
        if (preg_match($pattern, $slug)) {
            return [301, $target];
        }
    }

    // Anything else under the old service sections goes to the homepage; an old blog
    // post we cannot match goes to the blog.
    if (preg_match('#^/(our-services|service-post|blog/service-post|blog/service-category)(/|$)#', $path)) {
        return [301, '/'];
    }
    if (preg_match('#^/blogs?/[a-z0-9-]+$#', $path)) {
        return [301, '/blog/'];
    }
    return [404, null];
}
