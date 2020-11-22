<?php

/* Return a given date in the format Day/Month/Year */
function formatDate($date) {
    return date("d/m/Y", strtotime($date));
}

/* Return a given date in the format Hour:Minute */
function formatTime($date) {
    return date("H:i", strtotime($date));
}

/**
 * Trim an artwork description down to a reasonable length
 *
 * @param $description String full description
 * @param $maxLength int Desired max length of the trimmed description
 * @return string Trimmed description
 */
function trimDescription($description, $maxLength) {

    // Already of a valid length
    if (strlen($description) <= $maxLength) {
        return $description;
    }

    // Split on all spaces
    $splitWords = preg_split("/\s/", $description);
    $render = "";

    // Continue adding to render until we would exceed the desired max length
    for ($i = 0; $i <= count($splitWords); $i++) {

        if (strlen($render) + strlen($splitWords[$i]) > $maxLength) {
            break;
        }

        $render .= " " . $splitWords[$i];
    }

    if (strlen($render) < strlen($description)) {
        $render .= "...";
    }

    return $render;
}

function formatCurrency($value) {
    return "&pound;" . number_format($value, 2);
}

function formatAddress($artworkOrder) {
    $fields = ["ADDRESS_1", "ADDRESS_2", "ADDRESS_CITY", "ADDRESS_COUNTRY", "ADDRESS_POSTCODE"];

    $output = "";

    foreach ($fields as $field) {
        if ($artworkOrder[$field] != "") {
            if (strlen($output) > 0) {
                $output .= ", ";
            }

            $output .= $artworkOrder[$field];
        }
    }

    return $output;
}

function validLength($string, $min, $max) {
    if ($min != null && (strlen($string) < $min)) {
        return false;
    }

    if ($max != null && (strlen($string) > $max)) {
        return false;
    }

    return true;
//    return ($min <= strlen($string) || strlen($string) > $max);
}

function addFormError($field, $error) {
    global $form_errors;
    $form_errors[$field] = $error;
}

function areFormErrors() {
    global $form_errors;
    return (sizeof($form_errors) > 0);
}

function getErrorStatus($field) {
    global $form_errors;
    if (isset($form_errors[$field])) {
        echo $form_errors[$field];
    }
}

function formFieldIsError($field) {
    global $form_errors;
    return (isset($form_errors[$field]));
}

/* Used to display non-error fields if form validation partially fails */
function getValue($field) {
    global $form_errors;
    return (isset($form_errors[$field]) || !(isset($_POST[$field])) ? "" : $_POST[$field]);
}

function validateEmail($email) {
    return (filter_var($email, FILTER_VALIDATE_EMAIL));
}

function validateFormFields($fields) {
    foreach ($fields as $field) {
        // Required
        if ((isset($field["REQUIRED"]) && $field["REQUIRED"]) &&
            (!isset($_POST[$field["NAME"]]) || strlen($_POST[$field['NAME']]) === 0)) {
            addFormError($field["NAME"], $field["ERROR_MISSING"]);

        // Length Check
        } else if (!validLength($_POST[$field["NAME"]], $field["MIN"], $field["MAX"])) {
            addFormError($field["NAME"], "Invalid Field Length. Got " . strlen($_POST[$field["NAME"]]) .
                "; Expected >= " . $field["MIN"] . " and <= " . $field["MAX"]);
        }
    }
}

function artworkHasImage($artwork) {
    return (key_exists("IMAGE", $artwork) && $artwork["IMAGE"] != NULL && $artwork["IMAGE"] != "");
}

function getArtworkImage($artwork, $carousel = false) {
    if (artworkHasImage($artwork)) {
        if ($carousel) {
            echo "<img class='d-block' src='apps/get-image.php?artwork={$artwork['ARTWORK_ID']}' alt='{$artwork['NAME']}'>";
        } else {
            echo "<img class='img-fluid img-60v mb-3' src='apps/get-image.php?artwork={$artwork['ARTWORK_ID']}' alt='{$artwork['NAME']}'>";
        }
    } else {
        echo "<img class='img-fluid img-60v mb-3' src='https://via.placeholder.com/1920x1080.png?text=Image+Not+Found' alt='Image could not be found'>";
    }
}

function artworkHasSource($artwork) {
    return (key_exists("IMAGE_SOURCE", $artwork) && $artwork["IMAGE_SOURCE"] != NULL && $artwork["IMAGE_SOURCE"] != "");
}

function getArtworkSource($artwork) {
    if (filter_var($artwork["IMAGE_SOURCE"], FILTER_VALIDATE_URL)) {
        return "<a href='" . $artwork["IMAGE_SOURCE"] . "' target='_blank'>" . $artwork["IMAGE_SOURCE"] . "</a>";
    }
    return $artwork["IMAGE_SOURCE"];
}

function validateImage($IMAGE) {
    switch ($IMAGE['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            addFormError("IMAGE", "No Image Received");
            break;
        case UPLOAD_ERR_FORM_SIZE:
        case UPLOAD_ERR_INI_SIZE:
            addFormError("IMAGE", "Image too large.");
            break;
        default:
            addFormError("IMAGE", "Unspecified Image Upload error");
            break;
    }

    if (!formFieldIsError("IMAGE") && $IMAGE['size'] > MAX_IMAGE_SIZE) {
        addFormError("IMAGE", "Image too large. Got " . $IMAGE['size'] . "; Expected <= " . MAX_IMAGE_SIZE);
    }
}

function processImage($IMAGE) {
    $tmpName  = $IMAGE['tmp_name'];

    $fp = fopen($tmpName, 'r');
    $content = fread($fp, filesize($tmpName));
    fclose($fp);

    return [
        'mime' => getimageSize($tmpName)['mime'],
        'content' => $content
    ];
}