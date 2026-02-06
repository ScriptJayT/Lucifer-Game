<?php
error_reporting(E_ALL & ~E_NOTICE);
ini_set('display_errors', 'On');

define('APP', true);
define("APP_ROOT", __DIR__);
require_once APP_ROOT . "/vendor/autoload.php";

use Lucifer\Services\SessionService;
SessionService::init("__lucifer");