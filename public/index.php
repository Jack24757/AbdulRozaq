<?php
require_once __DIR__ . '/../config/config.php';

require_once BASE_PATH . '/app/Controllers/HomeController.php';

$Controller = new HomeController();
$Controller->index();