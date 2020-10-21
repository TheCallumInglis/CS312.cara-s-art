<?php

/* Return a given date in the format Day/Month/Year */
function formatDate($date) {
    return date("d/m/Y", strtotime($date));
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

function validLength($string, $min, $max) {
    return ($min <= strlen($string) || strlen($string) > $max);
}