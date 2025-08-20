<?php
/**
 * AdminUser Model
 * Handles database operations for admin users
 */

require_once dirname(__DIR__) . '/config/database.php';

class AdminUser {
    
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    public function authenticate($username, $password) {
        $sql = "SELECT id, username, password_hash FROM admin_users WHERE username = :username";
        $user = $this->db->fetchOne($sql, [':username' => $username]);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            // Update last login
            $this->updateLastLogin($user['id']);
            return $user;
        }
        
        return false;
    }
    
    public function getById($id) {
        $sql = "SELECT id, username, created_at, last_login FROM admin_users WHERE id = :id";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }
    
    public function getByUsername($username) {
        $sql = "SELECT id, username, created_at, last_login FROM admin_users WHERE username = :username";
        return $this->db->fetchOne($sql, [':username' => $username]);
    }
    
    public function create($username, $password) {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        
        $sql = "INSERT INTO admin_users (username, password_hash) VALUES (:username, :password_hash)";
        $params = [
            ':username' => $username,
            ':password_hash' => $passwordHash
        ];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    public function updatePassword($id, $newPassword) {
        $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT);
        
        $sql = "UPDATE admin_users SET password_hash = :password_hash WHERE id = :id";
        $params = [
            ':id' => $id,
            ':password_hash' => $passwordHash
        ];
        
        return $this->db->execute($sql, $params) > 0;
    }
    
    public function updateLastLogin($id) {
        $sql = "UPDATE admin_users SET last_login = NOW() WHERE id = :id";
        return $this->db->execute($sql, [':id' => $id]);
    }
    
    public function getAll() {
        $sql = "SELECT id, username, created_at, last_login FROM admin_users ORDER BY created_at DESC";
        return $this->db->fetchAll($sql);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM admin_users WHERE id = :id";
        return $this->db->execute($sql, [':id' => $id]) > 0;
    }
    
    public function usernameExists($username, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM admin_users WHERE username = :username";
        $params = [':username' => $username];
        
        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return ($result['count'] ?? 0) > 0;
    }
}

// Email Log Model
class EmailLog {
    
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    public function create($inquiryId, $recipient, $subject, $status, $errorMessage = null) {
        $sql = "INSERT INTO email_log (inquiry_id, recipient, subject, status, error_message) 
                VALUES (:inquiry_id, :recipient, :subject, :status, :error_message)";
        
        $params = [
            ':inquiry_id' => $inquiryId,
            ':recipient' => $recipient,
            ':subject' => $subject,
            ':status' => $status,
            ':error_message' => $errorMessage
        ];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    public function getByInquiryId($inquiryId) {
        $sql = "SELECT * FROM email_log WHERE inquiry_id = :inquiry_id ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, [':inquiry_id' => $inquiryId]);
    }
    
    public function getAll($limit = 50, $offset = 0) {
        $sql = "SELECT el.*, i.name as inquiry_name 
                FROM email_log el 
                LEFT JOIN inquiries i ON el.inquiry_id = i.id 
                ORDER BY el.created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $params = [':limit' => $limit, ':offset' => $offset];
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getFailedEmails($limit = 50) {
        $sql = "SELECT el.*, i.name as inquiry_name 
                FROM email_log el 
                LEFT JOIN inquiries i ON el.inquiry_id = i.id 
                WHERE el.status = 'FAIL' 
                ORDER BY el.created_at DESC 
                LIMIT :limit";
        
        return $this->db->fetchAll($sql, [':limit' => $limit]);
    }
    
    public function getSuccessRate($days = 30) {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'SUCCESS' THEN 1 ELSE 0 END) as success_count
                FROM email_log 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)";
        
        $result = $this->db->fetchOne($sql, [':days' => $days]);
        
        if ($result['total'] > 0) {
            return ($result['success_count'] / $result['total']) * 100;
        }
        
        return 0;
    }
}
