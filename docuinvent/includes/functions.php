<?php
// includes/functions.php
session_start();

function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /docuinvent/login.php');
        exit;
    }
}

function flash($key, $value = null) {
    if ($value === null) {
        if (!empty($_SESSION['flash'][$key])) {
            $v = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $v;
        }
        return null;
    }
    $_SESSION['flash'][$key] = $value;
}
