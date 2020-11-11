<?php

require_once("../php/config.php");

verifyLogin("You must login to view this page. You will be redirected after a successful login.", "admin-artwork-add.php");

// @TODO Validation

if (count($_FILES) == 0) {
    echo "0";
    exit();
}

if (!is_uploaded_file($_FILES['IMAGE']['tmp_name'])) {
    echo "0";
    exit();
}

// Process; [mime, content]
$processedImage = processImage($_FILES['IMAGE']);

// Save [Success - Record ID; Failure - false]
$createArtwork = createArtwork($_POST['NAME'], $_POST['DATE_COMPLETION'], $_POST['WIDTH'], $_POST['HEIGHT'], $_POST['PRICE'], $_POST['DESCRIPTION'], $processedImage['mime'], $processedImage['content'], $_POST['IMAGE_SOURCE']);

echo $createArtwork;