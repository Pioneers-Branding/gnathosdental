// Builds assets/css/tailwind.css, the one stylesheet every page loads.
// The pages used to load the Tailwind "Play CDN" script, which compiles CSS in each
// visitor's browser and slows every page. After adding or changing Tailwind classes, rebuild:
//
//   npx tailwindcss@3 -c tools/tailwind/tailwind.config.js -i tools/tailwind/input.css -o assets/css/tailwind.css --minify
//
// (run from the repository root)
module.exports = {
    content: {
        relative: true,
        files: [
            '../../*.php',
            '../../includes/**/*.php',
            '../../blog/**/*.php',
            '../../assets/js/**/*.js',
        ],
    },
    theme: {
        extend: {
            colors: {
                gnathos: '#00bbb0',
                'gnathos-dark': '#009a91',
                dark: '#001817',
            },
        },
    },
};
