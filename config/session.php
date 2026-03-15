<?php
session_start();

/* 2 minutes = 120 seconds */
$timeout_duration = 40;

/* Check last activity time */
if (isset($_SESSION['LAST_ACTIVITY'])) {
    if (time() - $_SESSION['LAST_ACTIVITY'] > $timeout_duration) {
        /* Session expired */
        session_unset();
        session_destroy();
        header("Location: ../nurse-login.html?timeout=1");
        exit;
    }
}

/* Update last activity time */
$_SESSION['LAST_ACTIVITY'] = time();
?>
