<?php
/**
 * Every request for a file that does not exist lands here (see .htaccess).
 * Old addresses from earlier versions of the site are sent to their new page, spam pages that
 * once lived on the domain get "410 Gone", and anything else gets a helpful 404 page.
 */
require __DIR__ . '/includes/legacy-redirects.php';

$request_uri = $_SERVER['REQUEST_URI'] ?? '/';
[$status, $location] = gnathos_legacy_redirect($request_uri);

if ($status === 301) {
    $query = parse_url($request_uri, PHP_URL_QUERY);
    header('Location: ' . $location . ($query ? '?' . $query : ''), true, 301);
    exit;
}
http_response_code($status);

$path = '/';
$treatments = [
    'root-canal.php'           => 'Root canal treatment',
    'dental-implant.php'       => 'Dental implants',
    'aligners.php'             => 'Clear aligners',
    'wisdom-tooth-removal.php' => 'Wisdom tooth removal',
    'dental-crowns.php'        => 'Crowns and bridges',
    'cosmetic-dentistry.php'   => 'Cosmetic dentistry',
    'laser-dentistry.php'      => 'Laser dentistry and gum care',
    'oral-surgeries.php'       => 'Oral surgery',
    'general-dentistry.php'    => 'General dentistry and check-ups',
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page not found | Gnathos Dental</title>
    <meta name="robots" content="noindex, follow">
    <link rel="icon" href="/assets/images/GNA Dental/Icons/fav.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { gnathos: '#00bbb0', 'gnathos-dark': '#008f87', dark: '#001817' } } } }</script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/styles.css">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>

<body class="bg-white overflow-x-hidden">
    <?php include_once __DIR__ . '/includes/header.php'; ?>

    <main class="pt-32 pb-20 px-4">
        <div class="max-w-3xl mx-auto text-center">
            <p class="text-gnathos font-bold tracking-wide uppercase text-sm mb-3">Page not found</p>
            <h1 class="text-3xl sm:text-4xl font-black text-gray-900 mb-4">This page has moved or no longer exists</h1>
            <p class="text-gray-600 text-lg mb-10">The link may be from an older version of our website. Pick a treatment below, read our patient guides, or call us and we will help.</p>

            <div class="grid sm:grid-cols-3 gap-3 text-left mb-10">
                <?php foreach ($treatments as $file => $label): ?>
                <a href="/<?php echo $file; ?>" class="block border border-gray-200 rounded-xl px-4 py-3 font-semibold text-gray-800 hover:border-gnathos hover:text-gnathos transition-colors"><?php echo $label; ?></a>
                <?php endforeach; ?>
            </div>

            <div class="flex flex-wrap justify-center gap-3">
                <a href="/blog/" class="bg-gnathos hover:bg-gnathos-dark text-white font-bold px-6 py-3 rounded-full">Read patient guides</a>
                <a href="/contact.php" class="border-2 border-gnathos text-gnathos font-bold px-6 py-3 rounded-full hover:bg-gnathos hover:text-white transition-colors">Book an appointment</a>
                <a href="tel:+919955708885" class="border-2 border-gray-300 text-gray-800 font-bold px-6 py-3 rounded-full hover:border-gnathos">Call +91 9955 708 885</a>
            </div>
        </div>
    </main>

    <?php include_once __DIR__ . '/includes/footer.php'; ?>
</body>

</html>
