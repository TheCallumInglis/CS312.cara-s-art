<?php

$form_errors = [];

// 2D Array of fields to be checked, their required status and Min/Max field lengths
$fields = [
    ["NAME" => "F_NAME", "REQUIRED" => true, "MIN" => 2, "MAX" => 60, "ERROR_MISSING" => "First Name is required"],
    ["NAME" => "S_NAME", "REQUIRED" => true, "MIN" => 2, "MAX" => 60, "ERROR_MISSING" => "Last Name is required"],
    ["NAME" => "PHONE_NUMBER", "REQUIRED" => true, "MIN" => 7, "MAX" => 15, "ERROR_MISSING" => "Phone Number is required"],
    ["NAME" => "ADDRESS_1", "REQUIRED" => true, "MIN" => 1, "MAX" => 100, "ERROR_MISSING" => "Address Line 1 is required"],
    ["NAME" => "ADDRESS_2", "REQUIRED" => false, "MIN" => 0, "MAX" => 100],
    ["NAME" => "ADDRESS_CITY", "REQUIRED" => true, "MIN" => 1, "MAX" => 100, "ERROR_MISSING" => "City is required"],
    ["NAME" => "ADDRESS_COUNTRY", "REQUIRED" => true, "MIN" => 1, "MAX" => 100, "ERROR_MISSING" => "Country is required"],
    ["NAME" => "ADDRESS_POSTCODE", "REQUIRED" => true, "MIN" => 1, "MAX" => 10, "ERROR_MISSING" => "Postcode is required"],
    ["NAME" => "VISIT_DATE", "REQUIRED" => true, "MIN" => 10, "MAX" => 10, "ERROR_MISSING" => "Date of Visit is Required"],
    ["NAME" => "VISIT_TIME", "REQUIRED" => true, "MIN" => 3, "MAX" => 5, "ERROR_MISSING" => "Time of Visit is Required"]
];

if (isset($_POST['submit'])) {
    // For each field, run it's validation
    validateFormFields($fields);

    // Validation passed, save details
    if (!areFormErrors()) {
        $trackAndTraceID = saveTrackAndTrace($_POST["F_NAME"], $_POST["S_NAME"], $_POST["PHONE_NUMBER"], $_POST["ADDRESS_1"],
            $_POST["ADDRESS_2"], $_POST["ADDRESS_CITY"], $_POST["ADDRESS_COUNTRY"], $_POST["ADDRESS_POSTCODE"],
            $_POST["VISIT_DATE"], $_POST["VISIT_TIME"]);

        // If we're unable to save the details, display an error. Else display a confirmation No.
        if ($trackAndTraceID === false) {
            $alert["MESSAGE"] = "Failed to save your visit details in the database. That's all we know.";
            $alert["STYLE"] = "alert-danger";

        } else {
            $alert["MESSAGE"] = "Thank you, your details have been saved with reference: {$trackAndTraceID}. Enjoy your visit!";
            $alert["STYLE"] = "alert-success";
        }

        // Display order confirmation
        include("apps/track-and-trace-confirmed.php");
        exit();
    }
}