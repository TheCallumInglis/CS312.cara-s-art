<?php
require_once("../php/config.php");

verifyLogin("You must login to view this page. You will be redirected after a successful login", "apps/get-testandprotect.php");

header('Content-Type: application/json');

echo json_encode(["data" => getTrackAndTrace(true)]);
?>