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
    return ($min <= strlen($string) || strlen($string) > $max);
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

// @TODO Implement session
function isLoggedIn() {
    $return["LOGGED_IN"] = false;
    $return["MESSAGE"]  = "You must login to continue.";
    $return["ALERT"] = "alert-info";

    $PASSWORD = "letMEin2020";

    if (!isset($_POST["password"])) {
        return $return;

    } else if (strcmp($_POST["password"], $PASSWORD) === 0) {
        $return["LOGGED_IN"] = true;

    } else {
        $return["MESSAGE"]  = "Incorrect Password";
        $return["ALERT"] = "alert-danger";
    }

    return $return;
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