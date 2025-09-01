<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
// HTTP
define('HTTP_SERVER', 'http://localhost/mbk/boffice/'); 
define('HTTP_CATALOG', 'http://localhost/mbk/');

// HTTPS
define('HTTPS_SERVER', 'https://localhost/mbk/boffice/');
define('HTTPS_CATALOG', 'https://localhost/mbk/');

// DIR
define('DIR_APPLICATION', 'D:/xamp5.6/htdocs/mbk/boffice/');
define('DIR_APPLICATION2', 'D:/xamp5.6/htdocs/mbk/themes/admin/');
define('DIR_SYSTEM', 'D:/xamp5.6/htdocs/mbk/system/');
define('DIR_IMAGE', 'D:/xamp5.6/htdocs/mbk/image/');
define('DIR_STORAGE', DIR_SYSTEM . 'storage/');
define('DIR_CATALOG', 'D:/xamp5.6/htdocs/mbk/catalog/');
define('DIR_LANGUAGE', DIR_APPLICATION . 'language/');
define('DIR_TEMPLATE', 'D:/xamp5.6/htdocs/mbk/themes/admin/template/');
define('DIR_CONFIG', DIR_SYSTEM . 'config/');
define('DIR_CACHE', DIR_STORAGE . 'cache/');
define('DIR_DOWNLOAD', DIR_STORAGE . 'download/');
define('DIR_LOGS', DIR_STORAGE . 'logs/');
define('DIR_MODIFICATION', DIR_STORAGE . 'modification/');
define('DIR_SESSION', DIR_STORAGE . 'session/');
define('DIR_UPLOAD', DIR_STORAGE . 'upload/');
define('DIR_USER_FILES', DIR_IMAGE . 'user_files/');
// DB

// DB
define('DB_DRIVER', 'mpdo');
define('DB_HOSTNAME', 'localhost');
define('DB_DATABASE', 'mbk');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_PORT', '3306');
define('DB_PREFIX', '');

// OpenCart API
define('OPENCART_SERVER', 'https://www.spiralclick.com/');
