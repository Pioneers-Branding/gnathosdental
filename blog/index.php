<?php
/**
 * Gnathos Dental - Blog listing (/blog/).
 * Articles are loaded from blog/posts/*.php by includes/blog-lib.php.
 */
require_once __DIR__ . '/includes/blog-lib.php';

$path = '../';

// Old article links used /blog/?slug=... (or ?post=...). Send them to the clean URL.
$legacy = $_GET['slug'] ?? ($_GET['post'] ?? null);
if ($legacy !== null) {
    $legacy = trim((string) $legacy);
    $target = $path . 'blog/';
    foreach (gnathos_blog_posts() as $p) {
        if ($p['slug'] === $legacy || (isset($p['legacy_id']) && (string) $p['legacy_id'] === $legacy)) {
            $target = gnathos_blog_url($p['slug'], $path);
            break;
        }
    }
    header('Location: ' . $target, true, 301);
    exit;
}

$all_posts  = gnathos_blog_posts();
$categories = gnathos_blog_categories();
$services   = gnathos_service_pages();

$spotlight = null;
foreach ($all_posts as $p) {
    if (!empty($p['featured'])) {
        $spotlight = $p;
        break;
    }
}
$spotlight = $spotlight ?: ($all_posts[0] ?? null);

$active_category = isset($_GET['category']) && in_array($_GET['category'], $categories, true) ? $_GET['category'] : 'All';

$page_title = 'Dental Health Blog: Patient Guides & FAQs | Gnathos Dental Hyderabad';
$page_desc  = 'Straight answers to common dental questions: tooth pain, root canals, implants, aligners, wisdom teeth, gum care and treatment costs, from the Gnathos Dental team in Hyderabad.';

$schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Blog',
    'name'        => 'Gnathos Dental Blog',
    'url'         => GNATHOS_SITE_URL . '/blog/',
    'description' => $page_desc,
    'publisher'   => ['@type' => 'Organization', 'name' => 'Gnathos Dental', 'url' => GNATHOS_SITE_URL . '/'],
    'blogPost'    => array_map(function ($p) {
        return [
            '@type'         => 'BlogPosting',
            'headline'      => mb_substr($p['title'], 0, 110),
            'url'           => gnathos_blog_abs_url($p['slug']),
            'datePublished' => $p['date'],
        ];
    }, array_slice($all_posts, 0, 30)),
];
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo gnathos_e($page_title); ?></title>
    <meta name="description" content="<?php echo gnathos_e($page_desc); ?>">
    <link rel="canonical" href="<?php echo GNATHOS_SITE_URL; ?>/blog/">
    <link rel="icon" href="<?php echo $path; ?>assets/images/GNA Dental/Icons/fav.png" type="image/png">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Gnathos Dental">
    <meta property="og:title" content="<?php echo gnathos_e($page_title); ?>">
    <meta property="og:description" content="<?php echo gnathos_e($page_desc); ?>">
    <meta property="og:url" content="<?php echo GNATHOS_SITE_URL; ?>/blog/">
    <meta property="og:image" content="<?php echo gnathos_e(gnathos_asset_abs(GNATHOS_DEFAULT_IMAGE)); ?>">
    <script type="application/ld+json"><?php echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { gnathos: '#00bbb0', 'gnathos-dark': '#009a91', dark: '#001817' } } } }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $path; ?>assets/css/styles.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased overflow-x-hidden">

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <!-- Hero -->
    <section class="pt-32 pb-14 bg-gradient-to-br from-emerald-50 via-white to-teal-50 border-b border-gray-100">
        <div class="container mx-auto px-4 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
                <a href="<?php echo $path; ?>index.php" class="hover:text-gnathos">Home</a><span>/</span>
                <span class="text-gray-900 font-semibold">Blog</span>
            </nav>
            <div class="grid lg:grid-cols-3 gap-10 items-end">
                <div class="lg:col-span-2">
                    <span class="inline-block bg-gnathos/10 text-gnathos-dark px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Patient guides &amp; dental FAQs</span>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-gray-900 tracking-tight mb-5">
                        Dental Health <span class="bg-gradient-to-r from-gnathos to-teal-600 bg-clip-text text-transparent">Blog</span>
                    </h1>
                    <p class="text-lg text-gray-600 leading-relaxed max-w-2xl">
                        Clear, practical answers to the questions patients ask us every day: tooth pain, root canals, implants,
                        aligners, wisdom teeth, gum problems and what treatment really involves.
                    </p>
                </div>
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                    <div class="font-bold text-gray-900 mb-1">Have a question about your teeth?</div>
                    <p class="text-sm text-gray-600 mb-4">Speak to our team at Gnathos Dental, Hitech City.</p>
                    <div class="flex flex-col sm:flex-row lg:flex-col gap-3">
                        <a href="<?php echo $path; ?>contact.php" class="bg-gnathos hover:bg-gnathos-dark text-white font-bold rounded-full px-5 py-3 text-center text-sm">Book an Appointment</a>
                        <a href="tel:<?php echo GNATHOS_PHONE_TEL; ?>" class="border border-gray-200 hover:border-gnathos text-gray-800 font-bold rounded-full px-5 py-3 text-center text-sm">Call <?php echo GNATHOS_PHONE_DISPLAY; ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if ($spotlight): ?>
    <!-- Spotlight article -->
    <section class="pt-12 pb-4">
        <div class="container mx-auto px-4 lg:px-8">
            <article class="bg-white rounded-3xl shadow-lg hover:shadow-xl transition border border-gray-100 overflow-hidden group grid lg:grid-cols-12">
                <a href="<?php echo gnathos_blog_url($spotlight['slug'], $path); ?>" class="lg:col-span-7 block aspect-video lg:aspect-auto bg-gray-100 overflow-hidden">
                    <img src="<?php echo gnathos_asset_url($spotlight['image'], $path); ?>" alt="<?php echo gnathos_e($spotlight['image_alt'] ?: $spotlight['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" fetchpriority="high">
                </a>
                <div class="lg:col-span-5 p-8 lg:p-10 flex flex-col justify-center">
                    <div class="flex items-center gap-3 text-xs mb-4">
                        <span class="bg-gnathos text-white font-bold px-3 py-1 rounded-full uppercase tracking-wider">Featured</span>
                        <span class="text-gnathos-dark font-bold uppercase tracking-wider"><?php echo gnathos_e($spotlight['category']); ?></span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight mb-4 group-hover:text-gnathos transition-colors">
                        <a href="<?php echo gnathos_blog_url($spotlight['slug'], $path); ?>"><?php echo gnathos_e($spotlight['title']); ?></a>
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-6"><?php echo gnathos_e($spotlight['excerpt']); ?></p>
                    <div class="flex items-center justify-between text-sm text-gray-500">
                        <span><?php echo date('M j, Y', strtotime($spotlight['date'])); ?> &middot; <?php echo gnathos_e($spotlight['read_time']); ?></span>
                        <a href="<?php echo gnathos_blog_url($spotlight['slug'], $path); ?>" class="bg-gnathos hover:bg-gnathos-dark text-white font-bold px-5 py-2.5 rounded-full">Read Article</a>
                    </div>
                </div>
            </article>
        </div>
    </section>
    <?php endif; ?>

    <!-- All articles -->
    <section class="py-12">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-10 space-y-4">
                <div class="flex flex-col md:flex-row gap-4 md:items-center md:justify-between">
                    <div class="relative w-full md:w-96">
                        <label for="postSearchInput" class="sr-only">Search articles</label>
                        <input type="search" id="postSearchInput" placeholder="Search e.g. root canal cost, bleeding gums..."
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:border-gnathos focus:ring-2 focus:ring-gnathos/20 outline-none text-sm">
                        <svg class="w-5 h-5 text-gray-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-500 font-medium">
                        <label for="sortOrderSelect">Sort by:</label>
                        <select id="sortOrderSelect" class="border border-gray-200 rounded-lg px-2.5 py-1.5 bg-white text-gray-700 font-semibold focus:outline-none focus:border-gnathos">
                            <option value="latest">Latest first</option>
                            <option value="oldest">Oldest first</option>
                        </select>
                        <span id="resultCount" class="ml-2 text-gray-400"></span>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <?php foreach (array_merge(['All'], $categories) as $cat): ?>
                    <button type="button" data-category="<?php echo gnathos_e($cat); ?>"
                        class="category-filter-btn px-4 py-2 rounded-full text-xs font-bold transition <?php echo $cat === $active_category ? 'bg-gnathos text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'; ?>"><?php echo gnathos_e($cat); ?></button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="postsGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($all_posts as $post): $url = gnathos_blog_url($post['slug'], $path); ?>
                <article class="post-card bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden flex flex-col group"
                    data-search="<?php echo gnathos_e(strtolower($post['title'] . ' ' . $post['excerpt'] . ' ' . $post['category'])); ?>"
                    data-category="<?php echo gnathos_e($post['category']); ?>"
                    data-date="<?php echo gnathos_e($post['date']); ?>">
                    <a href="<?php echo $url; ?>" class="block aspect-[16/10] bg-gray-100 relative overflow-hidden">
                        <img src="<?php echo gnathos_asset_url($post['image'], $path); ?>" alt="<?php echo gnathos_e($post['image_alt'] ?: $post['title']); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-white/95 text-gnathos-dark text-xs font-bold px-3 py-1 rounded-full shadow-sm"><?php echo gnathos_e($post['category']); ?></span>
                    </a>
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="text-xs text-gray-400 mb-3"><?php echo date('M j, Y', strtotime($post['date'])); ?> &middot; <?php echo gnathos_e($post['read_time']); ?></div>
                        <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-gnathos transition-colors leading-snug line-clamp-2">
                            <a href="<?php echo $url; ?>"><?php echo gnathos_e($post['title']); ?></a>
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4 line-clamp-3"><?php echo gnathos_e($post['excerpt']); ?></p>
                        <a href="<?php echo $url; ?>" class="mt-auto inline-flex items-center text-gnathos-dark font-bold text-sm hover:translate-x-1 transition-transform" aria-label="Read: <?php echo gnathos_e($post['title']); ?>">Read article &rarr;</a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <div id="noResultsState" class="hidden py-16 text-center">
                <h3 class="text-xl font-bold text-gray-800 mb-2">No matching articles found</h3>
                <p class="text-gray-500 text-sm max-w-sm mx-auto mb-6">Try another term such as "implants", "aligners" or "gums", or ask our team directly.</p>
                <button type="button" id="resetSearchBtn" class="bg-gnathos text-white px-6 py-2.5 rounded-full text-sm font-semibold">View all articles</button>
            </div>

            <div class="text-center mt-12">
                <button type="button" id="loadMoreBtn" class="hidden bg-white border-2 border-gnathos text-gnathos-dark hover:bg-gnathos hover:text-white font-bold px-8 py-3.5 rounded-full transition">Load more articles</button>
            </div>
        </div>
    </section>

    <!-- Treatments hub -->
    <section class="py-16 bg-white border-y border-gray-100">
        <div class="container mx-auto px-4 lg:px-8">
            <h2 class="text-3xl font-black text-gray-900 mb-2">Explore our treatments in Hyderabad</h2>
            <p class="text-gray-600 mb-8">Read about each treatment in detail, then book a consultation at our Hitech City clinic.</p>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($services as $page => $label): ?>
                <a href="<?php echo $path . $page; ?>" class="flex items-center justify-between rounded-2xl border border-gray-200 hover:border-gnathos hover:shadow-md px-5 py-4 transition group">
                    <span class="font-semibold text-gray-800 group-hover:text-gnathos-dark"><?php echo gnathos_e($label); ?> in Hyderabad</span>
                    <span class="text-gnathos" aria-hidden="true">&rarr;</span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Call to action -->
    <section class="py-20 bg-gradient-to-br from-teal-900 to-dark text-white">
        <div class="container mx-auto px-4 lg:px-8 text-center max-w-3xl">
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-black mb-5">Reading about a symptom you have right now?</h2>
            <p class="text-gray-300 text-lg leading-relaxed mb-8">An article can explain the options, but only an examination can tell you what your tooth needs. Book a visit at Gnathos Dental, inside Care Hospital, Hitech City. Open Monday to Saturday, 10 AM to 8 PM.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo $path; ?>contact.php" class="bg-gnathos hover:bg-emerald-400 text-dark font-black rounded-2xl h-14 px-8 flex items-center justify-center">Book an Appointment</a>
                <a href="https://wa.me/<?php echo GNATHOS_WHATSAPP; ?>?text=<?php echo rawurlencode('Hi Gnathos Dental, I have a question about my teeth.'); ?>" target="_blank" rel="noopener" class="border-2 border-white/25 hover:bg-white/10 rounded-2xl h-14 px-8 font-bold flex items-center justify-center">WhatsApp Us</a>
                <a href="tel:<?php echo GNATHOS_PHONE_TEL; ?>" class="border-2 border-white/25 hover:bg-white/10 rounded-2xl h-14 px-8 font-bold flex items-center justify-center">Call <?php echo GNATHOS_PHONE_DISPLAY; ?></a>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var PAGE_SIZE = 12;
            var grid = document.getElementById('postsGrid');
            var cards = Array.prototype.slice.call(grid.querySelectorAll('.post-card'));
            var searchInput = document.getElementById('postSearchInput');
            var sortSelect = document.getElementById('sortOrderSelect');
            var buttons = document.querySelectorAll('.category-filter-btn');
            var loadMoreBtn = document.getElementById('loadMoreBtn');
            var noResults = document.getElementById('noResultsState');
            var resultCount = document.getElementById('resultCount');
            var state = { category: <?php echo json_encode($active_category); ?>, search: '', shown: PAGE_SIZE };

            function render() {
                var dir = sortSelect.value === 'oldest' ? 1 : -1;
                cards.sort(function (a, b) {
                    return a.dataset.date === b.dataset.date ? 0 : (a.dataset.date > b.dataset.date ? dir : -dir);
                });
                var matches = cards.filter(function (card) {
                    var catOk = state.category === 'All' || card.dataset.category === state.category;
                    var searchOk = !state.search || state.search.split(/\s+/).every(function (w) { return card.dataset.search.indexOf(w) !== -1; });
                    return catOk && searchOk;
                });
                cards.forEach(function (card) { card.classList.add('hidden'); grid.appendChild(card); });
                matches.forEach(function (card, i) { if (i < state.shown) card.classList.remove('hidden'); });
                noResults.classList.toggle('hidden', matches.length > 0);
                loadMoreBtn.classList.toggle('hidden', matches.length <= state.shown);
                resultCount.textContent = matches.length + (matches.length === 1 ? ' article' : ' articles');
            }

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    buttons.forEach(function (b) {
                        b.classList.remove('bg-gnathos', 'text-white', 'shadow-md');
                        b.classList.add('bg-gray-100', 'text-gray-600');
                    });
                    btn.classList.add('bg-gnathos', 'text-white', 'shadow-md');
                    btn.classList.remove('bg-gray-100', 'text-gray-600');
                    state.category = btn.dataset.category;
                    state.shown = PAGE_SIZE;
                    render();
                });
            });
            searchInput.addEventListener('input', function () {
                state.search = searchInput.value.trim().toLowerCase();
                state.shown = PAGE_SIZE;
                render();
            });
            sortSelect.addEventListener('change', render);
            loadMoreBtn.addEventListener('click', function () { state.shown += PAGE_SIZE; render(); });
            document.getElementById('resetSearchBtn').addEventListener('click', function () {
                searchInput.value = '';
                state.search = '';
                document.querySelector('.category-filter-btn[data-category="All"]').click();
            });
            render();
        });
    </script>
</body>

</html>
