<?php
require_once __DIR__ . '/../config/db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function isParent() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'parent';
}

function isHospital() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'hospital';
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: ../login.php");
        exit();
    }
}

function redirectIfNotAdmin() {
    redirectIfNotLoggedIn();
    if (!isAdmin()) {
        header("Location: ../login.php");
        exit();
    }
}

function redirectIfNotParent() {
    redirectIfNotLoggedIn();
    if (!isParent()) {
        header("Location: ../login.php");
        exit();
    }
}

function redirectIfNotHospital() {
    redirectIfNotLoggedIn();
    if (!isHospital()) {
        header("Location: ../login.php");
        exit();
    }
}
?>