<?php
/**
 * "Patient guides" block: blog articles written for one treatment page.
 *
 * Usage in a page:
 *   <?php $guides_page = 'root-canal.php'; include __DIR__ . '/includes/related-guides.php'; ?>
 * Leave $guides_page empty ('') to show the newest articles instead.
 *
 * Each article links to its treatment page, and this block links the treatment page back to its
 * articles. Those two-way links help visitors find answers and help Google see which page
 * covers which treatment.
 */
require_once __DIR__ . '/../blog/includes/blog-lib.php';

$gnathos_guides_page  = isset($guides_page) ? (string) $guides_page : '';
$gnathos_guides       = gnathos_blog_posts_for_page($gnathos_guides_page, 6);
$gnathos_guides_label = gnathos_service_pages()[$gnathos_guides_page] ?? '';

if ($gnathos_guides): ?>
    <section class="py-16 bg-gray-50 border-t border-gray-100">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-3xl mx-auto text-center mb-10">
                <span class="inline-block bg-gnathos/10 text-gnathos px-4 py-1 rounded-full text-sm font-semibold mb-4">Patient Guides</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900"><?php echo $gnathos_guides_label ? 'Questions About ' . gnathos_e($gnathos_guides_label) . '?' : 'Answers to Common Dental Questions'; ?></h2>
                <p class="text-gray-600 mt-4">Plain-language articles from our clinical team.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($gnathos_guides as $gnathos_g): ?>
                    <a href="<?php echo gnathos_blog_url($gnathos_g['slug'], '/'); ?>" class="group block bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-lg transition">
                        <span class="text-xs font-semibold text-gnathos uppercase tracking-wide"><?php echo gnathos_e($gnathos_g['category']); ?></span>
                        <h3 class="mt-2 text-lg font-bold text-gray-900 group-hover:text-gnathos transition-colors leading-snug"><?php echo gnathos_e($gnathos_g['title']); ?></h3>
                        <p class="mt-2 text-sm text-gray-600 leading-relaxed"><?php echo gnathos_e(gnathos_trim_words($gnathos_g['excerpt'], 24)); ?></p>
                        <span class="mt-4 inline-block text-sm font-bold text-gnathos">Read the guide &rarr;</span>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-10">
                <a href="/blog/" class="inline-flex items-center gap-2 text-gnathos font-bold hover:underline">See all patient guides &rarr;</a>
            </div>
        </div>
    </section>
<?php endif;
unset($gnathos_guides_page, $gnathos_guides, $gnathos_guides_label, $gnathos_g);
