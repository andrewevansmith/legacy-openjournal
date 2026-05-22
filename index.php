<?php

ini_set('display_errors', 1);

define("BASE_URL", "http://localhost/openjournal/");
define("BASE_DIR", $_SERVER['DOCUMENT_ROOT'] . '/openjournal/');
define("THEMES_DIR", "themes/");
define("MODULES_DIR", "modules/");
define("VIEWS_DIR", "app/views/");
define("APPLICATION_DIR", "app/");

define("ENVIRONMENT", "DEVELOPMENT");

require APPLICATION_DIR . 'router.php';
