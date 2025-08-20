<?php
/**
 * Input Validation Utilities
 * Provides validation and sanitization functions
 */

class Validators {
    
    public static function validateEmail($email) {
        $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false ? $email : false;
    }
    
    public static function validatePhone($phone) {
        // Remove all non-digit characters except + and spaces
        $phone = preg_replace('/[^\d\+\s\-\(\)]/', '', trim($phone));
        
        // Basic phone validation (at least 10 digits)
        if (preg_match('/[\d\+\-\(\)\s]{10,}/', $phone)) {
            return $phone;
        }
        
        return false;
    }
    
    public static function validateName($name) {
        $name = trim($name);
        
        // Check if name contains only letters, spaces, and common punctuation
        if (preg_match('/^[a-zA-Z\s\.\-\']{2,100}$/', $name)) {
            return htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        }
        
        return false;
    }
    
    public static function validateMessage($message) {
        $message = trim($message);
        
        if (strlen($message) >= 10 && strlen($message) <= 1000) {
            return htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        }
        
        return false;
    }
    
    public static function validateService($service) {
        $allowedServices = [
            'Residential Construction',
            'Commercial Construction',
            'Renovation',
            'Interiors',
            'Project Management'
        ];
        
        return in_array($service, $allowedServices) ? $service : false;
    }
    
    public static function sanitizeString($input, $maxLength = 255) {
        $input = trim($input);
        $input = substr($input, 0, $maxLength);
        return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }
    
    public static function validateInquiryData($data) {
        $errors = [];
        $sanitized = [];
        
        // Validate name
        if (empty($data['name'])) {
            $errors['name'] = 'Name is required';
        } else {
            $validName = self::validateName($data['name']);
            if ($validName === false) {
                $errors['name'] = 'Please enter a valid name (2-100 characters, letters only)';
            } else {
                $sanitized['name'] = $validName;
            }
        }
        
        // Validate email
        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } else {
            $validEmail = self::validateEmail($data['email']);
            if ($validEmail === false) {
                $errors['email'] = 'Please enter a valid email address';
            } else {
                $sanitized['email'] = $validEmail;
            }
        }
        
        // Validate phone
        if (empty($data['phone'])) {
            $errors['phone'] = 'Phone number is required';
        } else {
            $validPhone = self::validatePhone($data['phone']);
            if ($validPhone === false) {
                $errors['phone'] = 'Please enter a valid phone number (at least 10 digits)';
            } else {
                $sanitized['phone'] = $validPhone;
            }
        }
        
        // Validate service
        if (empty($data['service_required'])) {
            $errors['service_required'] = 'Please select a service';
        } else {
            $validService = self::validateService($data['service_required']);
            if ($validService === false) {
                $errors['service_required'] = 'Please select a valid service';
            } else {
                $sanitized['service_required'] = $validService;
            }
        }
        
        // Validate message
        if (empty($data['message'])) {
            $errors['message'] = 'Message is required';
        } else {
            $validMessage = self::validateMessage($data['message']);
            if ($validMessage === false) {
                $errors['message'] = 'Message must be between 10 and 1000 characters';
            } else {
                $sanitized['message'] = $validMessage;
            }
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'data' => $sanitized
        ];
    }
    
    public static function validateLoginData($data) {
        $errors = [];
        $sanitized = [];
        
        // Validate username
        if (empty($data['username'])) {
            $errors['username'] = 'Username is required';
        } else {
            $sanitized['username'] = self::sanitizeString($data['username'], 50);
        }
        
        // Validate password
        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        } else {
            $sanitized['password'] = $data['password']; // Don't sanitize passwords
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'data' => $sanitized
        ];
    }
}

// Rate limiting utility
class RateLimit {
    
    public static function checkLimit($identifier, $maxAttempts = 3, $timeWindow = 300) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $key = 'rate_limit_' . md5($identifier);
        $now = time();
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 1, 'first_attempt' => $now];
            return true;
        }
        
        $data = $_SESSION[$key];
        
        // Reset if time window has passed
        if ($now - $data['first_attempt'] > $timeWindow) {
            $_SESSION[$key] = ['count' => 1, 'first_attempt' => $now];
            return true;
        }
        
        // Check if limit exceeded
        if ($data['count'] >= $maxAttempts) {
            return false;
        }
        
        // Increment counter
        $_SESSION[$key]['count']++;
        return true;
    }
    
    public static function getRemainingTime($identifier, $timeWindow = 300) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $key = 'rate_limit_' . md5($identifier);
        
        if (!isset($_SESSION[$key])) {
            return 0;
        }
        
        $data = $_SESSION[$key];
        $elapsed = time() - $data['first_attempt'];
        
        return max(0, $timeWindow - $elapsed);
    }
}
