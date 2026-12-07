<?php
/**
 * Gnathos Dental blog build tool (run from the command line only).
 *
 *   php tools/build-blog.php           validate posts, create missing /blog/<slug>/ folders, update sitemap.xml
 *   php tools/build-blog.php --check   validate only, change nothing
 *
 * Exits with code 1 if any post has an error.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$blog = $root . '/blog';
require $blog . '/includes/blog-lib.php';

$check_only = in_array('--check', $argv, true);
$categories = ['Root Canal', 'Dental Implants', 'Aligners & Braces', 'Oral Surgery', 'Gum Care & Laser',
    'Cosmetic Dentistry', 'Crowns & Restorations', 'General Dentistry', 'Dental Care Guide'];
$reserved = ['includes', 'posts'];
$stub = "<?php\n// Gnathos Dental blog article. Its content lives in blog/posts/<this folder's name>.php\n"
      . "\$blog_slug = basename(__DIR__);\nrequire dirname(__DIR__) . '/includes/post-template.php';\n";

$errors = $warnings = [];
$err  = function ($slug, $msg) use (&$errors) { $errors[] = "[$slug] $msg"; };
$warn = function ($slug, $msg) use (&$warnings) { $warnings[] = "[$slug] $msg"; };

$posts = gnathos_blog_posts(true);
$files = glob($blog . '/posts/*.php');
if (count($files) !== count($posts)) {
    foreach ($files as $f) {
        try {
            $p = include $f;
        } catch (Throwable $e) {
            $err(basename($f), 'PHP error: ' . $e->getMessage() . ' on line ' . $e->getLine());
            continue;
        }
        if (!is_array($p) || empty($p['slug']) || empty($p['title'])) {
            $err(basename($f), 'file does not return an array with slug and title');
        }
    }
}

$slugs = array_column($posts, 'slug');
$total_words = 0;
foreach ($posts as $p) {
    $s = $p['slug'];
    if (!is_file("$blog/posts/$s.php")) {
        $err($s, "slug does not match its file name");
    }
    if (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $s) || in_array($s, $reserved, true)) {
        $err($s, 'slug must be lowercase words separated by hyphens and not a reserved name');
    }
    if (!in_array($p['category'], $categories, true)) {
        $err($s, "unknown category '{$p['category']}'");
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $p['date'])) {
        $err($s, 'date must be YYYY-MM-DD');
    }
    if (!is_file($root . '/' . $p['image'])) {
        $err($s, "image not found: {$p['image']}");
    }
    if ($p['primary_page'] !== 'contact.php' && !isset(gnathos_service_pages()[$p['primary_page']])) {
        $err($s, "primary_page is not a service page: {$p['primary_page']}");
    }
    foreach (['excerpt', 'meta_description', 'cta_heading', 'cta_text', 'content'] as $field) {
        if (trim((string) $p[$field]) === '') {
            ($field === 'meta_description' ? $warn : $err)($s, "missing $field");
        }
    }
    $mt = mb_strlen($p['meta_title'] ?: $p['title'] . ' | Gnathos Dental');
    if ($mt > 70) {
        $warn($s, "meta title is $mt characters (aim for 50-65)");
    }
    $md = mb_strlen($p['meta_description']);
    if ($md && ($md < 110 || $md > 165)) {
        $warn($s, "meta description is $md characters (aim for 120-160)");
    }
    foreach ($p['faqs'] as $i => $faq) {
        if (empty($faq['q']) || empty($faq['a'])) {
            $err($s, "FAQ #" . ($i + 1) . " needs both 'q' and 'a'");
        }
    }

    $html = $p['content'];
    if (stripos($html, '<h1') !== false) {
        $err($s, 'content must not contain <h1> (the template renders the title)');
    }
    if (strpos($html, 'href="../') !== false) {
        $err($s, 'use root-relative links like /root-canal.php, not ../');
    }
    preg_match_all('#href="([^"]+)"#', $html, $m);
    $internal = 0;
    $has_contact = false;
    $targets = [];
    foreach ($m[1] as $href) {
        if (preg_match('#^(https?:|mailto:|tel:|\#)#', $href)) {
            if (preg_match('#^https?://#', $href) && strpos($href, 'gnathosdental.in') !== false) {
                $err($s, "use a root-relative link instead of $href");
            }
            continue;
        }
        if ($href[0] !== '/') {
            $err($s, "relative link must start with /: $href");
            continue;
        }
        $internal++;
        $clean = strtok(strtok($href, '#'), '?');
        $targets[$clean] = ($targets[$clean] ?? 0) + 1;
        if ($clean === '/contact.php') {
            $has_contact = true;
        }
        if (preg_match('#^/blog/([a-z0-9-]+)/?$#', $clean, $bm)) {
            if (!in_array($bm[1], $slugs, true)) {
                $err($s, "links to a blog post that does not exist: $href");
            }
        } elseif ($clean !== '/blog/' && !is_file($root . $clean)) {
            $err($s, "broken internal link: $href");
        }
    }
    foreach ($targets as $t => $n) {
        if ($n > 2 && $t !== '/contact.php') {
            $warn($s, "links to $t $n times (once or twice is enough)");
        }
    }
    $words = $p['word_count'];
    $total_words += $words;
    if ($p['date'] >= '2026-12-01') { // New-format articles are held to the full standard.
        if ($internal < 6) {
            $warn($s, "only $internal internal links (aim for 6+)");
        }
        if (!$has_contact) {
            $warn($s, 'no link to /contact.php in the article body');
        }
        if ($words < 1000) {
            $warn($s, "only $words words");
        }
        if (count($p['faqs']) < 3) {
            $warn($s, 'fewer than 3 FAQs');
        }
    }

    // Create the clean-URL folder for the post.
    $dir = "$blog/$s";
    if (!$check_only && !is_file("$dir/index.php")) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents("$dir/index.php", $stub);
        echo "created blog/$s/index.php\n";
    }
}

// Report stub folders whose post file no longer exists.
foreach (glob("$blog/*/index.php") as $index) {
    $folder = basename(dirname($index));
    if (!in_array($folder, $reserved, true) && !in_array($folder, $slugs, true)) {
        $warn($folder, "blog/$folder/ has no matching post file (delete the folder if the post was removed)");
    }
}

// Refresh the blog block in sitemap.xml.
if (!$check_only && !$errors) {
    $sitemap_file = "$root/sitemap.xml";
    $xml = file_get_contents($sitemap_file);
    // Drop the old blog.php entry and any previous blog block.
    $xml = preg_replace('#\s*<url>\s*<loc>[^<]*/blog\.php</loc>.*?</url>#s', '', $xml);
    $xml = preg_replace('#\s*<!-- BLOG:START[^>]*-->.*?<!-- BLOG:END -->#s', '', $xml);
    $today = gnathos_blog_today();
    $block = "\n  <!-- BLOG:START (generated by tools/build-blog.php; do not edit by hand) -->\n";
    $block .= "  <url>\n    <loc>" . GNATHOS_SITE_URL . "/blog/</loc>\n    <lastmod>$today</lastmod>\n    <priority>0.8</priority>\n  </url>\n";
    foreach ($posts as $p) {
        if ($p['date'] > $today) {
            continue; // Scheduled posts are added once they go live and this tool runs again.
        }
        $lastmod = $p['updated'] ?: $p['date'];
        $block .= "  <url>\n    <loc>" . gnathos_blog_abs_url($p['slug']) . "</loc>\n    <lastmod>$lastmod</lastmod>\n    <priority>0.7</priority>\n  </url>\n";
    }
    $block .= "  <!-- BLOG:END -->\n";
    $xml = preg_replace('#\s*</urlset>\s*$#', $block . "</urlset>\n", $xml);
    file_put_contents($sitemap_file, $xml);
    echo "sitemap.xml updated\n";
}

foreach ($warnings as $w) {
    echo "WARN  $w\n";
}
foreach ($errors as $e) {
    echo "ERROR $e\n";
}
printf("\n%d posts, %s words, %d errors, %d warnings\n", count($posts), number_format($total_words), count($errors), count($warnings));
exit($errors ? 1 : 0);
