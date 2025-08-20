<?php
/**
 * Admin Delete Inquiry
 * Handle inquiry deletion with CSRF protection
 */

require_once dirname(__DIR__) . '/app/controllers/AuthController.php';
require_once dirname(__DIR__) . '/app/controllers/InquiryController.php';

$authController = new AuthController();
$inquiryController = new InquiryController();

// Require authentication
$authController->requireAuth();

// Only allow GET requests for this action
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    $authController->setFlashMessage('Invalid request method.', 'error');
    header('Location: inquiries.php');
    exit;
}

// Validate CSRF token
if (!CSRF::validateToken()) {
    $authController->setFlashMessage('Invalid security token. Please try again.', 'error');
    header('Location: inquiries.php');
    exit;
}

// Get inquiry ID
$inquiryId = intval($_GET['id'] ?? 0);

if (!$inquiryId) {
    $authController->setFlashMessage('Invalid inquiry ID.', 'error');
    header('Location: inquiries.php');
    exit;
}

// Check if inquiry exists
$inquiry = $inquiryController->getInquiryById($inquiryId);

if (!$inquiry) {
    $authController->setFlashMessage('Inquiry not found.', 'error');
    header('Location: inquiries.php');
    exit;
}

// Delete the inquiry
$result = $inquiryController->deleteInquiry($inquiryId);

if ($result['success']) {
    $authController->setFlashMessage(
        'Inquiry from ' . htmlspecialchars($inquiry['name']) . ' has been deleted successfully.', 
        'success'
    );
} else {
    $authController->setFlashMessage(
        'Failed to delete inquiry: ' . ($result['error'] ?? 'Unknown error'), 
        'error'
    );
}

// Redirect back to inquiries list
header('Location: inquiries.php');
exit;
