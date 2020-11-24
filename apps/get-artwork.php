<?php
require_once("../php/config.php");
header('Content-Type: application/json');

echo json_encode(["data" => getArtwork(true, true)]);
?>