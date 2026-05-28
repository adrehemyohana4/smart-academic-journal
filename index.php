<?php
/**
 * Smart Academic Journal System - Entry Point
 * Redirects to login page
 */

session_start();

require_once 'config/constants.php';

if (isset($_SESSION['user_id'])) {
    // User already logged in, redirect to dashboard
    header('Location: ' . APP_URL . '/public/dashboard.php');
} else {
    // Redirect to login
    header('Location: ' . APP_URL . '/public/login.php');
}
exit();

?>