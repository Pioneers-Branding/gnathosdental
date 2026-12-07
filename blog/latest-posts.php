<?php
/**
 * Gnathos Dental - Latest posts helper and JSON endpoint.
 *
 * Usage:
 * 1. In any PHP page:
 *    <?php include_once 'blog/latest-posts.php'; echo render_latest_posts_html(3, './'); ?>
 *
 * 2. Via JavaScript:
 *    fetch('blog/latest-posts.php?format=json&limit=3').then(r => r.json())
 *
 * Posts come from blog/posts/*.php (see blog/includes/blog-lib.php).
 */
require_once __DIR__ . '/includes/blog-lib.php';

/**
 * Latest published posts (newest first), without the article body.
 *
 * @param int $limit Max posts to return (0 for all)
 * @return array
 */
function get_gnathos_latest_posts($limit = 3)
{
    $posts = array_map(function ($p) {
        unset($p['content'], $p['faqs']);
        $p['url'] = gnathos_blog_abs_url($p['slug']);
        return $p;
    }, gnathos_blog_posts());
    return $limit > 0 ? array_slice($posts, 0, $limit) : $posts;
}

/**
 * Ready-to-use HTML grid of the latest posts.
 *
 * @param int    $limit Number of posts to show
 * @param string $path  Relative path to the site root from the calling page (e.g. './' or '../')
 * @return string
 */
function render_latest_posts_html($limit = 3, $path = './')
{
    ob_start();
    ?>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach (get_gnathos_latest_posts($limit) as $post): $url = gnathos_blog_url($post['slug'], $path); ?>
        <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden flex flex-col group">
            <a href="<?php echo $url; ?>" class="block aspect-video bg-gray-100 relative overflow-hidden">
                <img src="<?php echo gnathos_asset_url($post['image'], $path); ?>" alt="<?php echo gnathos_e($post['image_alt'] ?: $post['title']); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <span class="absolute top-3 left-3 bg-white/95 text-gnathos text-xs font-bold px-3 py-1 rounded-full shadow-sm"><?php echo gnathos_e($post['category']); ?></span>
            </a>
            <div class="p-6 flex-1 flex flex-col justify-between">
                <div>
                    <div class="text-xs text-gray-400 mb-2"><?php echo date('M j, Y', strtotime($post['date'])); ?> &middot; <?php echo gnathos_e($post['read_time']); ?></div>
                    <h4 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-gnathos transition-colors leading-snug">
                        <a href="<?php echo $url; ?>"><?php echo gnathos_e($post['title']); ?></a>
                    </h4>
                    <p class="text-gray-600 text-sm mb-4"><?php echo gnathos_e($post['excerpt']); ?></p>
                </div>
                <a href="<?php echo $url; ?>" class="text-gnathos font-bold text-sm">Read more &rarr;</a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}

// Direct request with ?format=json returns JSON.
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'latest-posts.php' && ($_GET['format'] ?? '') === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    $limit = isset($_GET['limit']) ? max(0, (int) $_GET['limit']) : 3;
    echo json_encode(get_gnathos_latest_posts($limit), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}
