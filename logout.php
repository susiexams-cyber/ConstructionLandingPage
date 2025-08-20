<?php
/**
 * Admin Logout
 * Handle admin session destruction and logout
 */

require_once dirname(__DIR__) . '/app/controllers/AuthController.php';

$authController = new AuthController();

// Logout the user (destroys session)
$authController->logout();

// Redirect to login page
header('Location: login.php');
exit;
