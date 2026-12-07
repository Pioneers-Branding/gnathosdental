<?php
// Gnathos Dental blog article. Its content lives in blog/posts/<this folder's name>.php
$blog_slug = basename(__DIR__);
require dirname(__DIR__) . '/includes/post-template.php';
