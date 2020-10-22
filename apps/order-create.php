<?php

$form_errors = [];

// 2D Array of fields to be checked, their required status and Min/Max field lengths
$fields = [
    ["NAME" => "ARTWORK_ID",       "REQUIRED" => true,  "MIN" => 1, "MAX" => 4294967295, "ERROR_MISSING" => "Artwork ID is required"],
    ["NAME" => "F_NAME",           "REQUIRED" => true,  "MIN" => 2, "MAX" => 60, "ERROR_MISSING" => "First Name is required"],
    ["NAME" => "S_NAME",           "REQUIRED" => true,  "MIN" => 2, "MAX" => 60, "ERROR_MISSING" => "Last Name is required"],
    ["NAME" => "PHONE_NUMBER",     "REQUIRED" => true,  "MIN" => 7, "MAX" => 15, "ERROR_MISSING" => "Phone Number is required"],
    ["NAME" => "EMAIL",            "REQUIRED" => true,  "MIN" => 3, "MAX" => 320, "ERROR_MISSING" => "Email Address is required"],
    ["NAME" => "ADDRESS_1",        "REQUIRED" => true,  "MIN" => 1, "MAX" => 100, "ERROR_MISSING" => "Address Line 1 is required"],
    ["NAME" => "ADDRESS_2",        "REQUIRED" => false, "MIN" => 0, "MAX" => 100],
    ["NAME" => "ADDRESS_CITY",     "REQUIRED" => true,  "MIN" => 1, "MAX" => 100, "ERROR_MISSING" => "City is required"],
    ["NAME" => "ADDRESS_COUNTRY",  "REQUIRED" => true,  "MIN" => 1, "MAX" => 100, "ERROR_MISSING" => "Country is required"],
    ["NAME" => "ADDRESS_POSTCODE", "REQUIRED" => true,  "MIN" => 1, "MAX" => 10, "ERROR_MISSING" => "Postcode is required"]
];

if (isset($_POST['submit'])) {
    // For each field, run it's validation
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

    // Validate Email, don't bother validating if there has been a previous error
    if (!formFieldIsError("EMAIL") && !validateEmail($_POST['EMAIL'])) {
        addFormError("EMAIL", "To receive mail you must provide a valid email address. You entered: {$_POST['EMAIL']}");
        $_POST['EMAIL'] = "";
    }

    // Validation passed, create order
    if (!areFormErrors()) {
        $orderID = createArtworkOrder($_POST["ARTWORK_ID"], $_POST["F_NAME"], $_POST["S_NAME"], $_POST["PHONE_NUMBER"], $_POST["EMAIL"],
            $_POST["ADDRESS_1"], $_POST["ADDRESS_2"], $_POST["ADDRESS_CITY"], $_POST["ADDRESS_COUNTRY"], $_POST["ADDRESS_POSTCODE"]);

        // If we're unable to save the order, display an error. Else display a confirmation + Order No.
        if ($orderID === false) {
            $alert["MESSAGE"] = "Failed to save this order in the database. That's all we know.";
            $alert["STYLE"] = "alert-danger";

        } else {
            $alert["MESSAGE"] = "Thank you for your order! Your order number is: {$orderID}";
            $alert["STYLE"] = "alert-success";
        }

        // Display order confirmation
        include("apps/order-confirmed.php");
        exit();
    }
}