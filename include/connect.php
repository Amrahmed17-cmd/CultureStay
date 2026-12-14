<?php
// Shared project settings used by Member 1 helpers and other project files.
if (!defined('BASE_URL')) define('BASE_URL', '/CultureStay/');
if (!defined('DB_NAME')) define('DB_NAME', 'culturestay_db');
if (!defined('UPLOAD_STAYS_DIR')) define('UPLOAD_STAYS_DIR', __DIR__ . '/../uploads/stays');
if (!defined('UPLOAD_PROFILES_DIR')) define('UPLOAD_PROFILES_DIR', __DIR__ . '/../uploads/profiles');
if (!defined('MAX_UPLOAD_BYTES')) define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024);
if (!defined('ALLOWED_IMAGE_TYPES')) define('ALLOWED_IMAGE_TYPES', array('jpg', 'jpeg', 'png', 'webp'));
if (!defined('PER_PAGE')) define('PER_PAGE', 9);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
