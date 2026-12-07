<?php
// The blog lives at /blog/. Permanently redirect the old /blog.php address.
header('Location: /blog/', true, 301);
exit;
