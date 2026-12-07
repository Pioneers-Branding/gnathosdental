<?php
/**
 * Gnathos Dental Blog - single article template.
 * Included by blog/<slug>/index.php, which sets $blog_slug to its folder name.
 */
require_once __DIR__ . '/blog-lib.php';

$path = '../../';
$post = isset($blog_slug) ? gnathos_blog_post($blog_slug) : null;

// Relative links on this page assume the URL ends in "/". Add it if a server did not.
$request_path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
if ($post && $request_path !== '' && substr($request_path, -1) !== '/' && basename($request_path) !== 'index.php') {
    $query = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
    header('Location: ' . $request_path . '/' . ($query !== '' ? '?' . $query : ''), true, 301);
    exit;
}

if (!$post) {
    http_response_code(404);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Article Not Found | Gnathos Dental Blog</title>
    <meta name="robots" content="noindex, follow">
    <link rel="icon" href="<?php echo $path; ?>assets/images/GNA Dental/Icons/fav.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { gnathos: '#00bbb0', dark: '#001817' } } } }</script>
    <link rel="stylesheet" href="<?php echo $path; ?>assets/css/styles.css">
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../../includes/header.php'; ?>
    <main class="pt-40 pb-24 text-center px-4">
        <h1 class="text-3xl font-black text-gray-900 mb-4">This article isn't available</h1>
        <p class="text-gray-600 mb-8">It may have moved. Browse all our dental guides instead.</p>
        <a href="<?php echo $path; ?>blog/" class="bg-gnathos text-white font-bold px-6 py-3 rounded-full">Go to the Blog</a>
    </main>
    <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>
<?php
    return;
}

/* ---------- Prepare article body ---------- */
$services     = gnathos_service_pages();
$primary_page = $post['primary_page'];
$primary_name = $services[$primary_page] ?? 'our dental treatments';
$post_url     = gnathos_blog_abs_url($post['slug']);
$image_url    = gnathos_asset_url($post['image'], $path);
$image_abs    = gnathos_asset_abs($post['image']);
$image_alt    = $post['image_alt'] ?: $post['title'];
$meta_title   = $post['meta_title'] ?: $post['title'] . ' | Gnathos Dental';
$meta_desc    = $post['meta_description'] ?: $post['excerpt'];
$wa_text      = rawurlencode('Hi Gnathos Dental, I read your article "' . $post['title'] . '" and would like to book an appointment.');
$wa_link      = 'https://wa.me/' . GNATHOS_WHATSAPP . '?text=' . $wa_text;

$content = $post['content'];
// Content is written with root-relative links (/root-canal.php); make them relative to this page.
$content = preg_replace('#(href|src)="/(?!/)#', '$1="' . $path, $content);

// Give every H2 an id and build the table of contents.
$toc = [];
$used_ids = [];
$content = preg_replace_callback('#<h2([^>]*)>(.*?)</h2>#is', function ($m) use (&$toc, &$used_ids) {
    $id = gnathos_heading_id($m[2], $used_ids);
    $toc[] = ['id' => $id, 'text' => trim(strip_tags($m[2]))];
    return '<h2 id="' . $id . '"' . $m[1] . '>' . $m[2] . '</h2>';
}, $content);

// Mid-article call to action, placed before the middle H2.
$mid_cta = '
<div class="cta-inline not-prose">
    <div class="cta-inline__text">
        <div class="cta-inline__title">' . gnathos_e($post['cta_heading']) . '</div>
        <div class="cta-inline__body">' . gnathos_e($post['cta_text']) . '</div>
    </div>
    <div class="cta-inline__actions">
        <a class="btn btn-primary" href="' . $path . 'contact.php">Book an Appointment</a>
        <a class="btn btn-ghost" href="tel:' . GNATHOS_PHONE_TEL . '">Call ' . GNATHOS_PHONE_DISPLAY . '</a>
    </div>
</div>';
$h2_positions = [];
$offset = 0;
while (($pos = stripos($content, '<h2', $offset)) !== false) {
    $h2_positions[] = $pos;
    $offset = $pos + 3;
}
if (count($h2_positions) >= 3) {
    $at = $h2_positions[(int) floor(count($h2_positions) / 2)];
    $content = substr($content, 0, $at) . $mid_cta . substr($content, $at);
}

/* ---------- Author display ---------- */
$author_photos = ['Dr. Pratyusha' => 'assets/images/GNA Dental/homepage2/Dr-Pratyusha_.jpg'];
$author_photo  = $author_photos[$post['author']] ?? null;

/* ---------- Structured data ---------- */
$published_iso = $post['date'] . 'T09:00:00+05:30';
$modified_iso  = ($post['updated'] ?: $post['date']) . 'T09:00:00+05:30';
$author_schema = strpos($post['author'], 'Dr.') === 0
    ? ['@type' => 'Person', 'name' => $post['author'], 'jobTitle' => $post['author_role']]
    : ['@type' => 'Organization', 'name' => $post['author'], 'url' => GNATHOS_SITE_URL . '/'];

$schema = [
    [
        '@context'         => 'https://schema.org',
        '@type'            => 'BlogPosting',
        '@id'              => $post_url . '#article',
        'headline'         => mb_substr($post['title'], 0, 110),
        'description'      => $meta_desc,
        'image'            => [$image_abs],
        'datePublished'    => $published_iso,
        'dateModified'     => $modified_iso,
        'author'           => $author_schema,
        'publisher'        => [
            '@type' => 'Organization',
            'name'  => 'Gnathos Dental',
            'url'   => GNATHOS_SITE_URL . '/',
            'logo'  => ['@type' => 'ImageObject', 'url' => gnathos_asset_abs(GNATHOS_LOGO)],
        ],
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $post_url],
        'articleSection'   => $post['category'],
        'wordCount'        => $post['word_count'],
        'inLanguage'       => 'en-IN',
    ],
    [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => GNATHOS_SITE_URL . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => GNATHOS_SITE_URL . '/blog/'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => $post_url],
        ],
    ],
];
if ($post['faqs']) {
    $schema[] = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(function ($f) {
            return [
                '@type'          => 'Question',
                'name'           => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ];
        }, $post['faqs']),
    ];
}

$related = gnathos_blog_related($post, 3);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo gnathos_e($meta_title); ?></title>
    <meta name="description" content="<?php echo gnathos_e($meta_desc); ?>">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="<?php echo gnathos_e($post_url); ?>">
    <link rel="icon" href="<?php echo $path; ?>assets/images/GNA Dental/Icons/fav.png" type="image/png">

    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Gnathos Dental">
    <meta property="og:locale" content="en_IN">
    <meta property="og:title" content="<?php echo gnathos_e($post['title']); ?>">
    <meta property="og:description" content="<?php echo gnathos_e($meta_desc); ?>">
    <meta property="og:url" content="<?php echo gnathos_e($post_url); ?>">
    <meta property="og:image" content="<?php echo gnathos_e($image_abs); ?>">
    <meta property="article:published_time" content="<?php echo $published_iso; ?>">
    <meta property="article:modified_time" content="<?php echo $modified_iso; ?>">
    <meta property="article:section" content="<?php echo gnathos_e($post['category']); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo gnathos_e($post['title']); ?>">
    <meta name="twitter:description" content="<?php echo gnathos_e($meta_desc); ?>">
    <meta name="twitter:image" content="<?php echo gnathos_e($image_abs); ?>">

    <?php foreach ($schema as $block): ?>
    <script type="application/ld+json"><?php echo json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
    <?php endforeach; ?>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { gnathos: '#00bbb0', 'gnathos-dark': '#009a91', dark: '#001817' } } } }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $path; ?>assets/css/styles.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .article-body { color: #374151; font-size: 1.075rem; line-height: 1.8; }
        .article-body > * + * { margin-top: 1.1rem; }
        .article-body h2 { font-size: 1.65rem; line-height: 1.3; font-weight: 800; color: #111827; margin-top: 2.6rem; scroll-margin-top: 7rem; }
        .article-body h3 { font-size: 1.25rem; line-height: 1.4; font-weight: 700; color: #111827; margin-top: 1.8rem; }
        .article-body ul, .article-body ol { padding-left: 1.4rem; }
        .article-body ul { list-style: disc; }
        .article-body ol { list-style: decimal; }
        .article-body li + li { margin-top: .45rem; }
        .article-body li::marker { color: #00bbb0; font-weight: 700; }
        .article-body strong { color: #111827; }
        .article-body a:not(.btn) { color: #009a91; font-weight: 600; text-decoration: underline; text-underline-offset: 3px; }
        .article-body a:not(.btn):hover { color: #00756e; }
        .article-body blockquote { border-left: 4px solid #00bbb0; background: #ecfdf5; padding: 1rem 1.25rem; border-radius: .75rem; font-style: italic; }
        .article-body table { width: 100%; border-collapse: collapse; font-size: .95rem; display: block; overflow-x: auto; }
        .article-body th, .article-body td { border: 1px solid #e5e7eb; padding: .65rem .8rem; text-align: left; vertical-align: top; }
        .article-body th { background: #f0fdfa; color: #134e4a; font-weight: 700; }
        .article-body tr:nth-child(even) td { background: #f9fafb; }
        .cta-inline { margin: 2.4rem 0; padding: 1.5rem; border-radius: 1.25rem; background: linear-gradient(135deg, #001817, #134e4a); color: #fff; display: flex; flex-direction: column; gap: 1rem; }
        .cta-inline__title { font-size: 1.25rem; font-weight: 800; line-height: 1.35; }
        .cta-inline__body { color: #d1d5db; font-size: .95rem; line-height: 1.6; margin-top: .35rem; }
        .cta-inline__actions { display: flex; flex-wrap: wrap; gap: .75rem; }
        @media (min-width: 768px) { .cta-inline { flex-direction: row; align-items: center; justify-content: space-between; } .cta-inline__actions { flex-shrink: 0; flex-direction: column; } }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; font-weight: 700; font-size: .9rem; border-radius: 9999px; padding: .7rem 1.3rem; text-decoration: none; transition: all .2s; white-space: nowrap; }
        .btn-primary { background: #00bbb0; color: #001817; }
        .btn-primary:hover { background: #34d399; }
        .btn-ghost { border: 1px solid rgba(255,255,255,.3); color: #fff; }
        .btn-ghost:hover { background: rgba(255,255,255,.1); }
        .blog-faq summary { list-style: none; cursor: pointer; }
        .blog-faq summary::-webkit-details-marker { display: none; }
        .blog-faq[open] .faq-icon { transform: rotate(45deg); }
        @media (max-width: 1023px) { body { padding-bottom: 4.5rem; } }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased overflow-x-hidden">

    <?php include __DIR__ . '/../../includes/header.php'; ?>

    <main class="pt-28 pb-16">
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl">
            <!-- Breadcrumbs -->
            <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
                <a href="<?php echo $path; ?>index.php" class="hover:text-gnathos">Home</a><span>/</span>
                <a href="<?php echo $path; ?>blog/" class="hover:text-gnathos">Blog</a><span>/</span>
                <a href="<?php echo $path; ?>blog/?category=<?php echo rawurlencode($post['category']); ?>" class="hover:text-gnathos"><?php echo gnathos_e($post['category']); ?></a>
            </nav>

            <div class="grid lg:grid-cols-12 gap-10">
                <!-- ============ ARTICLE ============ -->
                <article class="lg:col-span-8 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <header class="p-6 md:p-10 pb-6">
                        <span class="inline-block bg-gnathos/10 text-gnathos-dark px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4"><?php echo gnathos_e($post['category']); ?></span>
                        <h1 class="text-3xl md:text-4xl lg:text-[2.6rem] font-black text-gray-900 leading-tight mb-5"><?php echo gnathos_e($post['title']); ?></h1>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-3 text-sm text-gray-500">
                            <div class="flex items-center gap-3">
                                <?php if ($author_photo): ?>
                                <img src="<?php echo gnathos_asset_url($author_photo, $path); ?>" alt="<?php echo gnathos_e($post['author']); ?>" class="w-10 h-10 rounded-full object-cover border-2 border-gnathos" width="40" height="40">
                                <?php else: ?>
                                <span class="w-10 h-10 rounded-full bg-gnathos/10 text-gnathos-dark font-black flex items-center justify-center">GD</span>
                                <?php endif; ?>
                                <div>
                                    <div class="font-semibold text-gray-900"><?php echo gnathos_e($post['author']); ?></div>
                                    <div class="text-xs"><?php echo gnathos_e($post['author_role']); ?></div>
                                </div>
                            </div>
                            <span class="hidden sm:inline text-gray-300">|</span>
                            <span>Published <time datetime="<?php echo $post['date']; ?>"><?php echo date('M j, Y', strtotime($post['date'])); ?></time></span>
                            <?php if ($post['updated']): ?><span>Updated <time datetime="<?php echo $post['updated']; ?>"><?php echo date('M j, Y', strtotime($post['updated'])); ?></time></span><?php endif; ?>
                            <span><?php echo gnathos_e($post['read_time']); ?></span>
                        </div>
                        <?php if (!empty($post['reviewed_by'])): ?>
                        <p class="mt-3 text-sm text-emerald-700 font-medium">Medically reviewed by <?php echo gnathos_e($post['reviewed_by']); ?></p>
                        <?php endif; ?>
                    </header>

                    <div class="w-full aspect-[16/9] bg-gray-100 overflow-hidden">
                        <img src="<?php echo $image_url; ?>" alt="<?php echo gnathos_e($image_alt); ?>" class="w-full h-full object-cover" fetchpriority="high">
                    </div>

                    <div class="p-6 md:p-10">
                        <?php if ($post['takeaways']): ?>
                        <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-5 md:p-6 mb-8">
                            <div class="font-bold text-gray-900 mb-3">Key takeaways</div>
                            <ul class="space-y-2 text-gray-700 text-[0.98rem]">
                                <?php foreach ($post['takeaways'] as $t): ?>
                                <li class="flex gap-2"><span class="text-gnathos font-black">&#10003;</span><span><?php echo gnathos_e($t); ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <?php if (count($toc) >= 3): ?>
                        <details class="lg:hidden bg-gray-50 border border-gray-200 rounded-2xl p-5 mb-8">
                            <summary class="font-bold text-gray-900 cursor-pointer">In this article</summary>
                            <ol class="mt-3 space-y-2 text-sm list-decimal pl-5">
                                <?php foreach ($toc as $item): ?>
                                <li><a href="#<?php echo $item['id']; ?>" class="text-gray-600 hover:text-gnathos"><?php echo gnathos_e($item['text']); ?></a></li>
                                <?php endforeach; ?>
                            </ol>
                        </details>
                        <?php endif; ?>

                        <div class="article-body">
                            <?php echo $content; ?>
                        </div>

                        <?php if ($post['faqs']): ?>
                        <section class="mt-12" aria-labelledby="faq-heading">
                            <h2 id="faq-heading" class="text-2xl md:text-[1.65rem] font-extrabold text-gray-900 mb-5">Frequently asked questions</h2>
                            <div class="space-y-3">
                                <?php foreach ($post['faqs'] as $faq): ?>
                                <details class="blog-faq bg-gray-50 border border-gray-200 rounded-2xl px-5 py-4">
                                    <summary class="flex items-start justify-between gap-4 font-semibold text-gray-900">
                                        <span><?php echo gnathos_e($faq['q']); ?></span>
                                        <span class="faq-icon text-gnathos text-2xl leading-none transition-transform">+</span>
                                    </summary>
                                    <p class="mt-3 text-gray-600 leading-relaxed"><?php echo gnathos_e($faq['a']); ?></p>
                                </details>
                                <?php endforeach; ?>
                            </div>
                        </section>
                        <?php endif; ?>

                        <p class="mt-10 text-xs text-gray-400 leading-relaxed border-t border-gray-100 pt-6">
                            This article is for general information and does not replace an examination by a qualified dentist.
                            Treatment suitability, timelines and costs vary from person to person. If you have severe pain, facial swelling,
                            fever or difficulty swallowing or breathing, seek urgent care.
                        </p>
                    </div>
                </article>

                <!-- ============ SIDEBAR ============ -->
                <aside class="lg:col-span-4">
                    <div class="lg:sticky lg:top-28 space-y-6">
                        <div class="bg-gradient-to-br from-dark to-teal-900 text-white rounded-3xl p-6 shadow-lg">
                            <div class="text-xs font-bold uppercase tracking-wider text-gnathos mb-2">Gnathos Dental, Hitech City</div>
                            <div class="text-xl font-extrabold mb-2 leading-snug"><?php echo gnathos_e($post['cta_heading']); ?></div>
                            <p class="text-sm text-gray-300 mb-5 leading-relaxed"><?php echo gnathos_e($post['cta_text']); ?></p>
                            <div class="flex flex-col gap-3">
                                <a href="<?php echo $path; ?>contact.php" class="btn btn-primary w-full">Book an Appointment</a>
                                <a href="tel:<?php echo GNATHOS_PHONE_TEL; ?>" class="btn btn-ghost w-full">Call <?php echo GNATHOS_PHONE_DISPLAY; ?></a>
                                <a href="<?php echo $wa_link; ?>" target="_blank" rel="noopener" class="btn btn-ghost w-full">Chat on WhatsApp</a>
                            </div>
                            <p class="text-xs text-gray-400 mt-4">Mon to Sat, 10 AM to 8 PM &middot; Inside Care Hospital, Hitech City</p>
                        </div>

                        <?php if (count($toc) >= 3): ?>
                        <nav class="hidden lg:block bg-white rounded-3xl border border-gray-100 shadow-sm p-6" aria-label="Table of contents">
                            <div class="font-bold text-gray-900 mb-3">In this article</div>
                            <ol class="space-y-2 text-sm">
                                <?php foreach ($toc as $item): ?>
                                <li><a href="#<?php echo $item['id']; ?>" class="text-gray-600 hover:text-gnathos leading-snug block"><?php echo gnathos_e($item['text']); ?></a></li>
                                <?php endforeach; ?>
                            </ol>
                        </nav>
                        <?php endif; ?>

                        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                            <div class="font-bold text-gray-900 mb-3">Our treatments in Hyderabad</div>
                            <ul class="space-y-1 text-sm">
                                <?php foreach ($services as $page => $label): ?>
                                <li><a href="<?php echo $path . $page; ?>" class="flex items-center justify-between rounded-xl px-3 py-2 <?php echo $page === $primary_page ? 'bg-gnathos/10 text-gnathos-dark font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gnathos'; ?>"><span><?php echo gnathos_e($label); ?></span><span aria-hidden="true">&rarr;</span></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </aside>
            </div>

            <!-- ============ END-OF-ARTICLE CTA ============ -->
            <section class="mt-12 bg-gradient-to-r from-teal-900 to-dark text-white rounded-3xl p-8 md:p-12 shadow-xl">
                <div class="grid md:grid-cols-5 gap-8 items-center">
                    <div class="md:col-span-3">
                        <span class="inline-block bg-gnathos/20 text-gnathos px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3"><?php echo gnathos_e($primary_name); ?> at Gnathos Dental</span>
                        <h2 class="text-2xl md:text-3xl font-black mb-3 leading-tight"><?php echo gnathos_e($post['cta_heading']); ?></h2>
                        <p class="text-gray-300 leading-relaxed"><?php echo gnathos_e($post['cta_text']); ?></p>
                        <?php if (isset($services[$primary_page])): ?>
                        <a href="<?php echo $path . $primary_page; ?>" class="inline-block mt-4 text-gnathos font-semibold underline underline-offset-4">Learn about <?php echo gnathos_e($primary_name); ?> in Hyderabad &rarr;</a>
                        <?php endif; ?>
                    </div>
                    <div class="md:col-span-2 flex flex-col gap-3">
                        <a href="<?php echo $path; ?>contact.php" class="btn btn-primary text-base py-4">Book an Appointment</a>
                        <a href="tel:<?php echo GNATHOS_PHONE_TEL; ?>" class="btn btn-ghost text-base py-4">Call <?php echo GNATHOS_PHONE_DISPLAY; ?></a>
                        <a href="<?php echo $wa_link; ?>" target="_blank" rel="noopener" class="btn btn-ghost text-base py-4">WhatsApp Us</a>
                    </div>
                </div>
            </section>

            <!-- ============ RELATED ARTICLES ============ -->
            <?php if ($related): ?>
            <section class="mt-16">
                <h2 class="text-2xl md:text-3xl font-black text-gray-900 mb-8">Related dental guides</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($related as $r): ?>
                    <article class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition overflow-hidden group flex flex-col">
                        <a href="<?php echo gnathos_blog_url($r['slug'], $path); ?>" class="block aspect-[16/10] overflow-hidden bg-gray-100">
                            <img src="<?php echo gnathos_asset_url($r['image'], $path); ?>" alt="<?php echo gnathos_e($r['image_alt'] ?: $r['title']); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </a>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-xs font-bold text-gnathos-dark uppercase tracking-wider mb-2"><?php echo gnathos_e($r['category']); ?></span>
                            <h3 class="font-bold text-gray-900 leading-snug mb-2 group-hover:text-gnathos"><a href="<?php echo gnathos_blog_url($r['slug'], $path); ?>"><?php echo gnathos_e($r['title']); ?></a></h3>
                            <p class="text-sm text-gray-500 mt-auto"><?php echo gnathos_e($r['read_time']); ?></p>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
        </div>
    </main>

    <!-- Sticky mobile call-to-action bar -->
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-gray-200 shadow-[0_-4px_20px_rgba(0,0,0,0.08)] grid grid-cols-3 text-center text-sm font-bold">
        <a href="tel:<?php echo GNATHOS_PHONE_TEL; ?>" class="py-3.5 text-gray-800">&#128222; Call</a>
        <a href="<?php echo $wa_link; ?>" target="_blank" rel="noopener" class="py-3.5 text-gray-800 border-x border-gray-200">&#128172; WhatsApp</a>
        <a href="<?php echo $path; ?>contact.php" class="py-3.5 bg-gnathos text-dark">Book Now</a>
    </div>

    <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>

</html>
