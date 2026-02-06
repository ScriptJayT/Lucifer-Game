<?php require_once "./bootstrap.php";

use Lucifer\Controllers\LuciferController;
use Lucifer\Services\SessionService;

if(
    isset($_POST["method"])
    && $_POST["method"] === "delete"
    && isset($_POST["resetSession"])
    && $_POST["resetSession"] === "resetGame"
) {
    SessionService::getInstance()->wipeOut();
    header("location: ./");
    die();
}

$gameController = new LuciferController();
$gameController->api($_POST);