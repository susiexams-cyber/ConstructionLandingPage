<?php
/**
 * Inquiry Model
 * Handles database operations for customer inquiries
 */

require_once dirname(__DIR__) . '/config/database.php';

class Inquiry {
    
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    public function create($data) {
        $sql = "INSERT INTO inquiries (name, email, phone, service_required, message, ip_address, user_agent) 
                VALUES (:name, :email, :phone, :service_required, :message, :ip_address, :user_agent)";
        
        $params = [
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':service_required' => $data['service_required'],
            ':message' => $data['message'],
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    public function getAll($limit = 50, $offset = 0) {
        $sql = "SELECT * FROM inquiries ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        $params = [':limit' => $limit, ':offset' => $offset];
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM inquiries WHERE id = :id";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }
    
    public function getByDateRange($startDate, $endDate, $limit = 50, $offset = 0) {
        $sql = "SELECT * FROM inquiries 
                WHERE DATE(created_at) BETWEEN :start_date AND :end_date 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $params = [
            ':start_date' => $startDate,
            ':end_date' => $endDate,
            ':limit' => $limit,
            ':offset' => $offset
        ];
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getByService($service, $limit = 50, $offset = 0) {
        $sql = "SELECT * FROM inquiries 
                WHERE service_required = :service 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $params = [
            ':service' => $service,
            ':limit' => $limit,
            ':offset' => $offset
        ];
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function search($searchTerm, $limit = 50, $offset = 0) {
        $sql = "SELECT * FROM inquiries 
                WHERE name LIKE :search 
                   OR email LIKE :search 
                   OR phone LIKE :search 
                   OR message LIKE :search
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $searchParam = '%' . $searchTerm . '%';
        $params = [
            ':search' => $searchParam,
            ':limit' => $limit,
            ':offset' => $offset
        ];
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM inquiries WHERE id = :id";
        return $this->db->execute($sql, [':id' => $id]) > 0;
    }
    
    public function getTotalCount() {
        $sql = "SELECT COUNT(*) as count FROM inquiries";
        $result = $this->db->fetchOne($sql);
        return $result['count'] ?? 0;
    }
    
    public function getCountByDateRange($startDate, $endDate) {
        $sql = "SELECT COUNT(*) as count FROM inquiries 
                WHERE DATE(created_at) BETWEEN :start_date AND :end_date";
        
        $params = [
            ':start_date' => $startDate,
            ':end_date' => $endDate
        ];
        
        $result = $this->db->fetchOne($sql, $params);
        return $result['count'] ?? 0;
    }
    
    public function getThisWeekCount() {
        $sql = "SELECT COUNT(*) as count FROM inquiries 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        
        $result = $this->db->fetchOne($sql);
        return $result['count'] ?? 0;
    }
    
    public function getLatest($limit = 5) {
        $sql = "SELECT * FROM inquiries ORDER BY created_at DESC LIMIT :limit";
        return $this->db->fetchAll($sql, [':limit' => $limit]);
    }
    
    public function getServiceStats() {
        $sql = "SELECT service_required, COUNT(*) as count 
                FROM inquiries 
                GROUP BY service_required 
                ORDER BY count DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    public function getMonthlyStats($year = null) {
        if ($year === null) {
            $year = date('Y');
        }
        
        $sql = "SELECT 
                    MONTH(created_at) as month,
                    MONTHNAME(created_at) as month_name,
                    COUNT(*) as count
                FROM inquiries 
                WHERE YEAR(created_at) = :year
                GROUP BY MONTH(created_at), MONTHNAME(created_at)
                ORDER BY MONTH(created_at)";
        
        return $this->db->fetchAll($sql, [':year' => $year]);
    }
}
