<?php
/**
 * Gnathos Dental Blog - shared loader and helpers.
 *
 * How the blog is organised
 * -------------------------
 *  blog/posts/<slug>.php   One file per article. It returns a PHP array (see any existing post).
 *  blog/<slug>/index.php   A two-line stub that renders the article at the clean URL /blog/<slug>/.
 *                          Real folders mean no .htaccess rewrite rules are needed on the server.
 *  blog/includes/          This library and the article template.
 *
 * To add an article: create blog/posts/<slug>.php, then run  php tools/build-blog.php
 * (creates the stub folder, validates every post and refreshes the blog URLs in sitemap.xml).
 *
 * Posts dated in the future stay hidden until that date, so articles can be scheduled.
 */

define('GNATHOS_BLOG', true);

const GNATHOS_SITE_URL      = 'https://gnathosdental.in';
const GNATHOS_PHONE_DISPLAY = '+91 9955 708 885';
const GNATHOS_PHONE_TEL     = '+919955708885';
const GNATHOS_WHATSAPP      = '919955708885';
const GNATHOS_DEFAULT_IMAGE = 'assets/images/GNA Dental/Excellence in-Dental-Care.png';
const GNATHOS_LOGO          = 'assets/images/GNA Dental/Icons/logo.png';

/** Money pages shown in the article sidebar and used to label CTAs. */
function gnathos_service_pages()
{
    return [
        'dental-implant.php'       => 'Dental Implants',
        'root-canal.php'           => 'Root Canal Treatment',
        'aligners.php'             => 'Clear Aligners',
        'cosmetic-dentistry.php'   => 'Cosmetic Dentistry',
        'dental-crowns.php'        => 'Dental Crowns & Bridges',
        'wisdom-tooth-removal.php' => 'Wisdom Tooth Removal',
        'oral-surgeries.php'       => 'Oral Surgery',
        'laser-dentistry.php'      => 'Laser Dentistry',
        'general-dentistry.php'    => 'General Dentistry',
    ];
}

/** Today's date in the clinic's timezone (used to hide scheduled posts). */
function gnathos_blog_today()
{
    $tz = new DateTimeZone('Asia/Kolkata');
    return (new DateTime('now', $tz))->format('Y-m-d');
}

/**
 * Load every published post, newest first.
 *
 * @param bool $include_scheduled Also return posts dated in the future (used by the build tool).
 * @return array<int, array>
 */
function gnathos_blog_posts($include_scheduled = false)
{
    static $cache = [];
    $key = $include_scheduled ? 'all' : 'published';
    if (isset($cache[$key])) {
        return $cache[$key];
    }

    $today = gnathos_blog_today();
    $posts = [];
    foreach (glob(__DIR__ . '/../posts/*.php') ?: [] as $file) {
        try {
            $post = include $file;
        } catch (Throwable $e) {
            // One broken article file must never take the whole blog down.
            error_log('Gnathos blog: skipped ' . basename($file) . ': ' . $e->getMessage());
            continue;
        }
        if (!is_array($post) || empty($post['slug']) || empty($post['title'])) {
            continue;
        }
        $post += [
            'meta_title'       => '',
            'meta_description' => '',
            'category'         => 'Dental Care Guide',
            'date'             => $today,
            'updated'          => '',
            'author'           => 'Gnathos Dental Clinical Team',
            'author_role'      => 'Dental Care Team, Gnathos Dental Hyderabad',
            'image'            => GNATHOS_DEFAULT_IMAGE,
            'image_alt'        => '',
            'excerpt'          => '',
            'primary_page'     => 'contact.php',
            'cta_heading'      => 'Talk to a dentist about your concern',
            'cta_text'         => 'Book a consultation at our Hitech City clinic for a proper examination and a clear treatment plan.',
            'takeaways'        => [],
            'faqs'             => [],
            'featured'         => false,
            'content'          => '',
        ];
        if (!$include_scheduled && $post['date'] > $today) {
            continue;
        }
        $words = str_word_count(strip_tags($post['content']));
        $post['word_count'] = $words;
        $post['read_time']  = max(2, (int) ceil($words / 220)) . ' min read';
        $posts[] = $post;
    }

    usort($posts, function ($a, $b) {
        if ($a['date'] !== $b['date']) {
            return strcmp($b['date'], $a['date']);
        }
        return strcmp($a['title'], $b['title']);
    });

    return $cache[$key] = $posts;
}

/** Find one published post by slug. */
function gnathos_blog_post($slug)
{
    foreach (gnathos_blog_posts() as $post) {
        if ($post['slug'] === $slug) {
            return $post;
        }
    }
    return null;
}

/** Category list in a stable, sensible order (only categories that have posts). */
function gnathos_blog_categories()
{
    $order = ['Root Canal', 'Dental Implants', 'Aligners & Braces', 'Oral Surgery', 'Gum Care & Laser',
        'Cosmetic Dentistry', 'Crowns & Restorations', 'General Dentistry', 'Dental Care Guide'];
    $used = array_unique(array_column(gnathos_blog_posts(), 'category'));
    $cats = array_values(array_intersect($order, $used));
    foreach ($used as $c) {
        if (!in_array($c, $cats, true)) {
            $cats[] = $c;
        }
    }
    return $cats;
}

/** Related posts: same category first, then the newest of the rest. */
function gnathos_blog_related($post, $limit = 3)
{
    $same = $other = [];
    foreach (gnathos_blog_posts() as $p) {
        if ($p['slug'] === $post['slug']) {
            continue;
        }
        if ($p['category'] === $post['category']) {
            $same[] = $p;
        } else {
            $other[] = $p;
        }
    }
    return array_slice(array_merge($same, $other), 0, $limit);
}

/**
 * Articles written for one treatment page (their 'primary_page'), newest first.
 * With an empty $page, the newest articles overall.
 */
function gnathos_blog_posts_for_page($page, $limit = 6)
{
    $posts = gnathos_blog_posts();
    if ($page !== '') {
        $posts = array_values(array_filter($posts, function ($p) use ($page) {
            return $p['primary_page'] === $page;
        }));
    }
    return array_slice($posts, 0, $limit);
}

/** First $words words of a text, with an ellipsis when it was cut. */
function gnathos_trim_words($text, $words = 24)
{
    $parts = preg_split('/\s+/', trim((string) $text));
    return count($parts) > $words ? implode(' ', array_slice($parts, 0, $words)) . '…' : implode(' ', $parts);
}

/**
 * URL for an image shown on the page: the resized .webp copy when one exists, otherwise the
 * original. Open Graph and structured data keep using gnathos_asset_abs() with the original.
 */
function gnathos_img_url($rel, $path)
{
    $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $rel);
    if ($webp !== $rel && is_file(__DIR__ . '/../../' . $webp)) {
        $rel = $webp;
    }
    return gnathos_asset_url($rel, $path);
}

/** Relative link to a post from a page whose root path is $path. */
function gnathos_blog_url($slug, $path)
{
    return $path . 'blog/' . rawurlencode($slug) . '/';
}

/** Absolute (canonical) link to a post. */
function gnathos_blog_abs_url($slug)
{
    return GNATHOS_SITE_URL . '/blog/' . rawurlencode($slug) . '/';
}

/** Relative asset URL with each path segment encoded (images contain spaces and "&"). */
function gnathos_asset_url($rel, $path)
{
    return $path . implode('/', array_map('rawurlencode', explode('/', $rel)));
}

/** Absolute asset URL for Open Graph and schema. */
function gnathos_asset_abs($rel)
{
    return GNATHOS_SITE_URL . '/' . implode('/', array_map('rawurlencode', explode('/', $rel)));
}

/** HTML-escape shortcut. */
function gnathos_e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/** URL-safe id from heading text, for the table of contents. */
function gnathos_heading_id($text, array &$used)
{
    $id = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8')), '-'));
    $id = $id !== '' ? substr($id, 0, 60) : 'section';
    $base = $id;
    $n = 2;
    while (isset($used[$id])) {
        $id = $base . '-' . $n++;
    }
    $used[$id] = true;
    return $id;
}
