<?php
/**
 * Logout Page
 * Smart Academic Journal System
 */

session_start();

require_once '../config/database.php';
require_once '../config/constants.php';
require_once '../classes/Database.php';
require_once '../classes/Auth.php';

$dbWrapper = new Database($pdo);
$auth = new Auth($dbWrapper);
$auth->logout();

header('Location: ' . APP_URL . '/public/login.php');
exit();
?>