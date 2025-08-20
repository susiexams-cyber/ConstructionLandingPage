<?php
/**
 * Inquiry Controller
 * Handles contact form submissions and inquiry management
 */

require_once dirname(__DIR__) . '/models/Inquiry.php';
require_once dirname(__DIR__) . '/models/AdminUser.php';
require_once dirname(__DIR__) . '/utils/validators.php';
require_once dirname(__DIR__) . '/utils/csrf.php';
require_once dirname(__DIR__) . '/config/mailer.php';
require_once dirname(__DIR__) . '/config/env.php';

class InquiryController {
    
    private $inquiryModel;
    private $emailLogModel;
    
    public function __construct() {
        $this->inquiryModel = new Inquiry();
        $this->emailLogModel = new EmailLog();
    }
    
    public function submitInquiry() {
        try {
            // Start session for CSRF and rate limiting
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            // Check if request method is POST
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                return $this->jsonResponse(false, 'Invalid request method');
            }
            
            // Validate CSRF token
            if (!CSRF::validateRequest('POST')) {
                return $this->jsonResponse(false, 'Invalid security token. Please refresh the page and try again.');
            }
            
            // Rate limiting check
            $clientIP = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $maxAttempts = EnvLoader::get('RATE_LIMIT_MAX_ATTEMPTS', 3);
            $timeWindow = EnvLoader::get('RATE_LIMIT_TIME_WINDOW', 300);
            
            if (!RateLimit::checkLimit($clientIP, $maxAttempts, $timeWindow)) {
                $remainingTime = RateLimit::getRemainingTime($clientIP, $timeWindow);
                $minutes = ceil($remainingTime / 60);
                return $this->jsonResponse(false, "Too many submissions. Please try again in {$minutes} minutes.");
            }
            
            // Validate input data
            $validation = Validators::validateInquiryData($_POST);
            
            if (!$validation['valid']) {
                return $this->jsonResponse(false, 'Please correct the following errors:', $validation['errors']);
            }
            
            // Save inquiry to database
            $inquiryId = $this->inquiryModel->create($validation['data']);
            
            if (!$inquiryId) {
                error_log("Failed to save inquiry to database");
                return $this->jsonResponse(false, 'Failed to submit inquiry. Please try again.');
            }
            
            // Send email notification
            $emailResult = MailerConfig::sendInquiryNotification($validation['data']);
            
            // Log email attempt
            $emailStatus = $emailResult['success'] ? 'SUCCESS' : 'FAIL';
            $errorMessage = $emailResult['success'] ? null : $emailResult['error'];
            
            $this->emailLogModel->create(
                $inquiryId,
                EnvLoader::get('SMTP_TO'),
                "New Inquiry from {$validation['data']['name']} - {$validation['data']['service_required']}",
                $emailStatus,
                $errorMessage
            );
            
            // Generate new CSRF token for next submission
            CSRF::regenerateToken();
            
            if ($emailResult['success']) {
                return $this->jsonResponse(true, 'Thank you for your inquiry! We will contact you soon.');
            } else {
                // Inquiry saved but email failed - still show success to user
                error_log("Email notification failed for inquiry ID {$inquiryId}: " . $errorMessage);
                return $this->jsonResponse(true, 'Thank you for your inquiry! We will contact you soon.');
            }
            
        } catch (Exception $e) {
            error_log("Inquiry submission error: " . $e->getMessage());
            return $this->jsonResponse(false, 'An error occurred. Please try again later.');
        }
    }
    
    /**
     * Get inquiries with filtering, search, and pagination
     */
    public function getInquiries($page = 1, $limit = 20, $filters = [])
    {
        try {
            return $this->inquiryModel->getInquiries($page, $limit, $filters);
        } catch (Exception $e) {
            error_log("Error getting inquiries: " . $e->getMessage());
            return [
                'inquiries' => [],
                'pagination' => [
                    'current_page' => 1,
                    'total_pages' => 0,
                    'total_count' => 0,
                    'limit' => $limit
                ]
            ];
        }
    }
    
    /**
     * Get inquiry by ID
     */
    public function getInquiryById($id)
    {
        try {
            return $this->inquiryModel->getById($id);
        } catch (Exception $e) {
            error_log("Error getting inquiry by ID: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Delete inquiry by ID
     */
    public function deleteInquiry($id)
    {
        try {
            $result = $this->inquiryModel->delete($id);
            return ['success' => $result];
        } catch (Exception $e) {
            error_log("Error deleting inquiry: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    private function jsonResponse($success, $message, $errors = null, $data = null) {
        header('Content-Type: application/json');
        
        $response = [
            'success' => $success,
            'message' => $message
        ];
        
        if ($errors !== null) {
            $response['errors'] = $errors;
        }
        
        if ($data !== null) {
            $response['data'] = $data;
        }
        
        echo json_encode($response);
        exit;
    }
    
    private function redirectResponse($url, $message = null, $type = 'success') {
        if ($message) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['flash_message'] = $message;
            $_SESSION['flash_type'] = $type;
        }
        
        header("Location: $url");
        exit;
    }
}
