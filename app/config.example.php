<?php
// Copy this file to app/config.local.php (git-ignored) or to ../foundation_private/config.php
// (outside the web root) and fill in your own values.

define('DB_HOST', 'localhost');   // MySQL / MariaDB host
define('DB_NAME', 'foundation');  // database name
define('DB_USER', 'CHANGE_ME');   // database user (needs SELECT/INSERT/UPDATE/DELETE/CREATE)
define('DB_PASS', 'CHANGE_ME');   // database password

// Leave empty when the site is served from the domain root.
// Use '/folder' if it is installed in a subfolder, e.g. http://localhost/foundation-cms -> '/foundation-cms'.
define('BASE_URL', '');
