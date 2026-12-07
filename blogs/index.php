<?php
// The blog used to live at /blogs/. It now lives at /blog/, so send visitors and search engines there.
header('Location: /blog/', true, 301);
exit;
