<?php

require_once("../php/config.php");

// Artwork tag missing
if (!isset($_GET['artwork']) || strlen($_GET['artwork']) == 0) {
    http_response_code(404);
    exit();
}

$artwork = getArtworkByID($_GET['artwork']);

// Could not find artwork
if ($artwork == null || !artworkHasImage($artwork)) {
    http_response_code(404);
    exit();
}

header("Content-type: " . $artwork["IMAGE_TYPE"]);
echo $artwork["IMAGE"];