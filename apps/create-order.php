<?php

require_once("../php/config.php");

function createOrder($artwork_id, $f_name, $s_name, $phone_number, $email, $address_1, $address_2, $address_city, $address_country, $address_postcode) {
    $conn = getDBConn();

    $insert = $conn->prepare("INSERT INTO `CS312_2_ORDER` (ARTWORK_ID, F_NAME, S_NAME, PHONE_NUMBER, EMAIL, ADDRESS_1, ADDRESS_2, ADDRESS_CITY, ADDRESS_COUNTRY, ADDRESS_POSTCODE) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $insert->bind_param("isssssssss", $artwork_id, $f_name, $s_name, $phone_number, $email, $address_1, $address_2, $address_city, $address_country, $address_postcode);

    // @TODO Proper error handling
    if (!$insert->execute()) { die("Failed to create order - " . $insert->error); }

    echo "Order Saved!";

    $conn->close();
}

function requiredCheck($errors, $field_name) {
    if (!isset($_POST[$field_name]) || strlen($_POST[$field_name]) === 0) {
        array_push($errors, [
            "FIELD" => $field_name,
            "ERROR" => "Field required but missing"
        ]);
    }

    return $errors;
}

$fields = [
    ["FIELD" => "ARTWORK_ID",       "REQUIRED" => true, "MIN" => 1, "MAX" => 4294967295],
    ["FIELD" => "F_NAME",           "REQUIRED" => true, "MIN" => 2, "MAX" => 60],
    ["FIELD" => "S_NAME",           "REQUIRED" => true, "MIN" => 2, "MAX" => 60],
    ["FIELD" => "PHONE_NUMBER",     "REQUIRED" => true, "MIN" => 7, "MAX" => 15],
    ["FIELD" => "EMAIL",            "REQUIRED" => true, "MIN" => 3, "MAX" => 320],
    ["FIELD" => "ADDRESS_1",        "REQUIRED" => true, "MIN" => 1, "MAX" => 100],
    ["FIELD" => "ADDRESS_2",        "REQUIRED" => false, "MIN" => 0, "MAX" => 100],
    ["FIELD" => "ADDRESS_CITY",     "REQUIRED" => true, "MIN" => 1, "MAX" => 100],
    ["FIELD" => "ADDRESS_COUNTRY",  "REQUIRED" => true, "MIN" => 1, "MAX" => 100],
    ["FIELD" => "ADDRESS_POSTCODE", "REQUIRED" => true, "MIN" => 1, "MAX" => 10],
];

$errors = [];

foreach ($fields as $field) {
    if ($field["REQUIRED"]) { $errors = requiredCheck($errors, $field["FIELD"]); }

    if (!validLength($_POST[$field["FIELD"]], $field["MIN"], $field["MAX"])) {
        array_push($errors, [
            "FIELD" => $field["FIELD"],
            "ERROR" => "Invalid Field Length. Got " . strlen($_POST[$field["FIELD"]]) . "; Expected >= " . $field["MIN"] . " and <= " . $field["MAX"]
        ]);
    }
}

// There are errors, do not continue
if (count($errors) > 0) {
    // @TODO Handle
    var_dump($errors);
    die();
}

createOrder($_POST["ARTWORK_ID"], $_POST["F_NAME"], $_POST["S_NAME"], $_POST["PHONE_NUMBER"], $_POST["EMAIL"], $_POST["ADDRESS_1"], $_POST["ADDRESS_2"], $_POST["ADDRESS_CITY"], $_POST["ADDRESS_COUNTRY"], $_POST["ADDRESS_POSTCODE"]);