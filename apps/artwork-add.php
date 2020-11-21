<?php

$form_errors = [];

$fields = [
    ["NAME" => "NAME",              "REQUIRED" => true,  "MIN" => 1,    "MAX" => 255,       "ERROR_MISSING" => "Artwork name is required"],
    ["NAME" => "DATE_COMPLETION",   "REQUIRED" => true,  "MIN" => 1,    "MAX" => 20,        "ERROR_MISSING" => "Completion date is required"],
    ["NAME" => "WIDTH",             "REQUIRED" => true,  "MIN" => 1,    "MAX" => null,      "ERROR_MISSING" => "With is required"],
    ["NAME" => "HEIGHT",            "REQUIRED" => true,  "MIN" => 1,    "MAX" => null,      "ERROR_MISSING" => "Height is required"],
    ["NAME" => "PRICE",             "REQUIRED" => true,  "MIN" => 1,    "MAX" => null,      "ERROR_MISSING" => "Price is required"],
    ["NAME" => "DESCRIPTION",       "REQUIRED" => true,  "MIN" => 1,    "MAX" => 1000000,   "ERROR_MISSING" => "Description is required"],
    ["NAME" => "IMAGE_SOURCE",      "REQUIRED" => false, "MIN" => null, "MAX" => 1000]
];

if (isset($_POST['submit'])) {

    // For each field, run it's validation
    validateFormFields($fields);

    // Validate Image
    if (!isset($_FILES['IMAGE'])) {
        addFormError("IMAGE", "Image is required");
        $_FILES['IMAGE'] = "";
    }

    if (!formFieldIsError("IMAGE")) {
        validateImage($_FILES['IMAGE']);
    }

    // Validation passed, create order
    if (!areFormErrors()) {
        $processedImage = processImage($_FILES['IMAGE']); // Process; [mime, content]

        $artworkID = createArtwork($_POST['NAME'], $_POST['DATE_COMPLETION'], $_POST['WIDTH'], $_POST['HEIGHT'],
            $_POST['PRICE'], $_POST['DESCRIPTION'], $processedImage['mime'], $processedImage['content'],
            $_POST['IMAGE_SOURCE']);

        // If we're unable to create the artwork, display an error. Else display a confirmation + Artwork ID.
        if ($artworkID === false) {
            $alert["MESSAGE"] = "Failed to save this artwork in the database. That's all we know.";
            $alert["STYLE"] = "alert-danger";

        } else {
            $alert["MESSAGE"] = "Artwork saved successfully! Artwork ID is: {$artworkID}";
            $alert["STYLE"] = "alert-success";
        }

        // Display artwork confirmation
        include("apps/artwork-created.php");
        exit();
    }
}