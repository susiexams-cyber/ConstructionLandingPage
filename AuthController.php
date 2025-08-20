<?php
/**
 * Auth Controller
 * Handles admin authentication and session management
 */

require_once dirname(__DIR__) . '/models/AdminUser.php';
require_once dirname(__DIR__) . '/utils/validators.php';
require_once dirname(__DIR__) . '/utils/csrf.php';
require_once dirname(__DIR__) . '/config/env.php';

class AuthController {
    
    private $adminUserModel;
    
    public function __construct() {
        $this->adminUserModel = new AdminUser();
        $this->initializeSession();
    }
    
    private function initializeSession() {
        if (session_status() === PHP_SESSION_NONE) {
            // Session security settings
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_strict_mode', 1);
            ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
            
            $sessionLifetime = EnvLoader::get('SESSION_LIFETIME', 3600);
            ini_set('session.gc_maxlifetime', $sessionLifetime);
            
            session_start();
            
            // Regenerate session ID periodically for security
            if (!isset($_SESSION['last_regeneration'])) {
                $_SESSION['last_regeneration'] = time();
            } elseif (time() - $_SESSION['last_regeneration'] > 300) { // 5 minutes
                session_regenerate_id(true);
                $_SESSION['last_regeneration'] = time();
            }
        }
    }
    
    public function login() {
        try {
            // Check if already logged in
            if ($this->isLoggedIn()) {
                return $this->redirectResponse('/admin/dashboard.php');
            }
            
            // Handle POST request (login attempt)
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                return $this->processLogin();
            }
            
            // Show login form (handled by the login.php view)
            return true;
            
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            return $this->redirectResponse('/admin/login.php', 'An error occurred. Please try again.', 'error');
        }
    }
    
    private function processLogin() {
        // Validate CSRF token
        if (!CSRF::validateRequest('POST')) {
            return $this->redirectResponse('/admin/login.php', 'Invalid security token. Please try again.', 'error');
        }
        
        // Rate limiting for login attempts
        $clientIP = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (!RateLimit::checkLimit('login_' . $clientIP, 5, 900)) { // 5 attempts per 15 minutes
            $remainingTime = RateLimit::getRemainingTime('login_' . $clientIP, 900);
            $minutes = ceil($remainingTime / 60);
            return $this->redirectResponse('/admin/login.php', "Too many login attempts. Please try again in {$minutes} minutes.", 'error');
        }
        
        // Validate input
        $validation = Validators::validateLoginData($_POST);
        
        if (!$validation['valid']) {
            $errors = implode(', ', $validation['errors']);
            return $this->redirectResponse('/admin/login.php', $errors, 'error');
        }
        
        // Attempt authentication
        $user = $this->adminUserModel->authenticate(
            $validation['data']['username'],
            $validation['data']['password']
        );
        
        if ($user) {
            // Successful login
            session_regenerate_id(true);
            $_SESSION['admin_user_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['login_time'] = time();
            $_SESSION['last_activity'] = time();
            
            // Generate new CSRF token
            CSRF::regenerateToken();
            
            return $this->redirectResponse('/admin/dashboard.php', 'Welcome back!', 'success');
        } else {
            // Failed login
            return $this->redirectResponse('/admin/login.php', 'Invalid username or password.', 'error');
        }
    }
    
    public function logout() {
        try {
            // Destroy session
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_unset();
                session_destroy();
            }
            
            // Clear session cookie
            if (isset($_COOKIE[session_name()])) {
                setcookie(session_name(), '', time() - 3600, '/');
            }
            
            return $this->redirectResponse('/admin/login.php', 'You have been logged out successfully.', 'success');
            
        } catch (Exception $e) {
            error_log("Logout error: " . $e->getMessage());
            return $this->redirectResponse('/admin/login.php', 'Logged out.', 'success');
        }
    }
    
    public function isLoggedIn() {
        if (!isset($_SESSION['admin_user_id'])) {
            return false;
        }
        
        // Check session timeout
        $sessionLifetime = EnvLoader::get('SESSION_LIFETIME', 3600);
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $sessionLifetime)) {
            $this->logout();
            return false;
        }
        
        // Update last activity
        $_SESSION['last_activity'] = time();
        
        return true;
    }
    
    public function requireAuth() {
        if (!$this->isLoggedIn()) {
            return $this->redirectResponse('/admin/login.php', 'Please log in to access this page.', 'error');
        }
        return true;
    }
    
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return $this->adminUserModel->getById($_SESSION['admin_user_id']);
    }
    
    public function changePassword($currentPassword, $newPassword) {
        try {
            if (!$this->isLoggedIn()) {
                return ['success' => false, 'message' => 'Not authenticated'];
            }
            
            $userId = $_SESSION['admin_user_id'];
            $user = $this->adminUserModel->getById($userId);
            
            if (!$user) {
                return ['success' => false, 'message' => 'User not found'];
            }
            
            // Verify current password
            $fullUser = $this->adminUserModel->authenticate($user['username'], $currentPassword);
            if (!$fullUser) {
                return ['success' => false, 'message' => 'Current password is incorrect'];
            }
            
            // Validate new password
            if (strlen($newPassword) < 8) {
                return ['success' => false, 'message' => 'New password must be at least 8 characters long'];
            }
            
            // Update password
            $success = $this->adminUserModel->updatePassword($userId, $newPassword);
            
            if ($success) {
                return ['success' => true, 'message' => 'Password updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to update password'];
            }
            
        } catch (Exception $e) {
            error_log("Password change error: " . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred while updating password'];
        }
    }
    
    public function getFlashMessage() {
        $message = $_SESSION['flash_message'] ?? null;
        $type = $_SESSION['flash_type'] ?? 'info';
        
        // Clear flash message after reading
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        
        return $message ? ['message' => $message, 'type' => $type] : null;
    }
    
    private function redirectResponse($url, $message = null, $type = 'success') {
        if ($message) {
            $_SESSION['flash_message'] = $message;
            $_SESSION['flash_type'] = $type;
        }
        
        header("Location: $url");
        exit;
    }
}
