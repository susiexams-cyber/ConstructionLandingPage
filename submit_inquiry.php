<?php
/**
 * Contact Form Submission Handler
 * Processes inquiry submissions with validation, database storage, and email notifications
 */

// Set error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors to users

// Include required files
require_once dirname(__DIR__) . '/app/controllers/InquiryController.php';

// Set content type to JSON
header('Content-Type: application/json');

try {
    // Only allow POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed'
        ]);
        exit;
    }
    
    // Initialize the inquiry controller
    $inquiryController = new InquiryController();
    
    // Process the inquiry submission
    $inquiryController->submitInquiry();
    
} catch (Exception $e) {
    // Log the error
    error_log("Contact form submission error: " . $e->getMessage());
    
    // Return generic error message to user
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An unexpected error occurred. Please try again later.'
    ]);
}
