<?php
require_once '../config/Database.php';

class User {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // ==========================================
    // REGISTRATION & USER FETCHING
    // ==========================================

    public function register($fullname, $email, $password) {
        // Hash the password securely using BCRYPT
        $hash = password_hash($password, PASSWORD_BCRYPT);
        
        // is_verified defaults to 0 based on your database schema
        $stmt = $this->conn->prepare('INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)');
        $stmt->execute([$fullname, $email, $hash]);
        
        return $this->conn->lastInsertId();
    }

    public function registerGoogleUser($fullname, $email) {
        // Generate a random secure dummy password for database constraint compliance
        $dummyPassword = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);
        
        // Insert user and automatically set as verified (is_verified = 1) since Google verifies the email
        $stmt = $this->conn->prepare('INSERT INTO users (fullname, email, password, is_verified) VALUES (?, ?, ?, 1)');
        return $stmt->execute([$fullname, $email, $dummyPassword]);
    }

    public function getUserByEmail($email) {
        $stmt = $this->conn->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ==========================================
    // EMAIL VERIFICATION (ACCOUNT ACTIVATION)
    // ==========================================

    public function createEmailToken($user_id, $token) {
        $stmt = $this->conn->prepare('INSERT INTO email_verifications (user_id, token) VALUES (?, ?)');
        return $stmt->execute([$user_id, $token]);
    }

    public function verifyEmailToken($token) {
        $stmt = $this->conn->prepare('SELECT user_id FROM email_verifications WHERE token = ?');
        $stmt->execute([$token]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            // Mark user account as active
            $update = $this->conn->prepare('UPDATE users SET is_verified = 1 WHERE id = ?');
            $update->execute([$result['user_id']]);
            
            // Delete token after successful use to prevent reuse
            $del = $this->conn->prepare('DELETE FROM email_verifications WHERE token = ?');
            $del->execute([$token]);
            
            return true;
        }
        return false;
    }

    // ==========================================
    // 2FA / OTP VERIFICATION
    // ==========================================

    public function createOtp($user_id, $otp) {
        $del = $this->conn->prepare('DELETE FROM otp_codes WHERE user_id = ?');
        $del->execute([$user_id]);
    
        $stmt = $this->conn->prepare(
            'INSERT INTO otp_codes (user_id, otp_code, expires_at) 
             VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 5 MINUTE))'
        );
        return $stmt->execute([$user_id, $otp]);
    }  
    public function verifyOtp($user_id, $otp) {
        // Check if OTP matches AND if the current time is still before the expiration time
        $stmt = $this->conn->prepare('SELECT * FROM otp_codes WHERE user_id = ? AND otp_code = ? AND expires_at > NOW()');
        $stmt->execute([$user_id, $otp]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            // Delete OTP after successful verification to prevent reuse
            $del = $this->conn->prepare('DELETE FROM otp_codes WHERE user_id = ?');
            $del->execute([$user_id]);
            return true;
        }
        return false;
    }
}