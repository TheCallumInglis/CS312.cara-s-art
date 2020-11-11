<?php

session_start();

function defaultMessage() {
    $_SESSION["LOGIN"]["LOGGED_IN"] = false;
    $_SESSION["LOGIN"]["MESSAGE"] = "You must login to continue.";
    $_SESSION["LOGIN"]["ALERT"] = "alert-info";

    return $_SESSION["LOGIN"];
}

function setLoginMessage($message) {
    $_SESSION["LOGIN"]["MESSAGE"] = $message;
}

function setLoginRedirect($url) {
    $_SESSION["LOGIN"]["REDIRECT"] = $url;
}

function getLoginRedirect() {
    return (isset($_SESSION["LOGIN"]["REDIRECT"]) ? $_SESSION["LOGIN"]["REDIRECT"] : "admin.php");
}

function loginStatus() {
    return (isset($_SESSION["LOGIN"]) ? $_SESSION["LOGIN"] : defaultMessage());
}

function isLoggedIn() {
    return loginStatus()["LOGGED_IN"];
}

function verifyLogin($message, $redirect) {
    if (!isLoggedIn()) {
        setLoginMessage($message);
        setLoginRedirect($redirect);

        header("Location: " . ROOT . "admin.php");
        exit();
    }
}

// Validate password, create session on successful login, otherwise return error
function login($password) {
    defaultMessage();

    // No password set
    if (!isset($password)) {
        $_SESSION["LOGIN"]["LOGGED_IN"] = false;

    } else if (strcmp($password, ADMIN_PASSWORD) === 0) {
        $_SESSION["LOGIN"]["LOGGED_IN"] = true;
        header("Location: " . getLoginRedirect());

    } else {
        $_SESSION["LOGIN"]["LOGGED_IN"] = false;

        $_SESSION["LOGIN"]["MESSAGE"]  = "Incorrect Password";
        $_SESSION["LOGIN"]["ALERT"] = "alert-danger";
    }

    return $_SESSION["LOGIN"];
}

function logout() {
    $wasLoggedIn = isLoggedIn();

    unset($_SESSION["LOGIN"]);

    defaultMessage();
    if ($wasLoggedIn) {
        $_SESSION["LOGIN"]["MESSAGE"] = "Successfully logged out";
    }
}