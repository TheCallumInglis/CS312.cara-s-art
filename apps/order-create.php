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
    validateFormFields($fields);

    // Validate Email, don't bother validating if there has been a previous error
    if (!formFieldIsError("EMAIL") && !validateEmail($_POST['EMAIL'])) {
        addFormError("EMAIL", "To receive mail you must provide a valid email address. You entered: {$_POST['EMAIL']}");
        $_POST['EMAIL'] = "";
    }

    // Verify artwork exists
    $ARTWORK = getArtworkByID($_POST['ARTWORK_ID']);
    if (is_null($ARTWORK)) {
        addFormError("ARTWORK_ID", "");
        $alert["MESSAGE"] = "Failed to save create order. This apiece could not be found.";
        $alert["STYLE"] = "alert-danger";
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
            // Email order confirmation
            $subject = "Cara's Art - Order Confirmation [#{$orderID}]";
            $message = "<!doctype html><html lang='en'><head><title>{$subject}</title></head><body>Hi {$_POST['F_NAME']}, this is confirmation of your recent order. Your order ID is #{$orderID} for the art piece titled <a href='" . DOMAIN . ROOT . "listing-view.php?artwork={$ARTWORK['ARTWORK_ID']}'>{$ARTWORK['NAME']}</a>. Thank you for your custom.<br><br><small>Disclaimer: This is part of my CS312 Web Applications Development course at the University of Strathclyde. This email was sent automatically when you submitted the \"Order\" form. The information contained in this email does not necessarily reflect nor represent the views or beliefs I may hold. If you believe you have received this email in error, please email callum.inglis.2018@uni.strath.ac.uk</small></body></html>";
            $headers = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\nCC: callum.inglis.2018@uni.strath.ac.uk\r\n";
            $emailStatus = mail($_POST['EMAIL'], $subject, wordwrap($message,70), $headers);

            $_POST = array();

            $alert["STYLE"] = "alert-success";
            $alert["MESSAGE"] = "Thank you for your order! Your order number is: {$orderID}.";
            $alert["MESSAGE"] .= ($emailStatus) ? " An order confirmation has been emailed for your records." : $alert["MESSAGE"] .= " Failed to send an email confirmation.";
        }
    }
}