<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class AuthController extends Controller {
    
    // ==========================================
    // EMAIL HELPER (PHPMailer)
    // ==========================================
    private function sendEmail($to, $subject, $body) {
        require_once '../vendor/autoload.php';
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; 
            $mail->SMTPAuth   = true;
            $mail->Username   = getenv('SMTP_USER');   
            $mail->Password   = getenv('SMTP_PASS');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Recipients
            $mail->setFrom('jasminedeporosduran@gmail.com', 'Authentication System');
            $mail->addAddress($to);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }

    // ==========================================
    // GOOGLE CLIENT HELPER
    // ==========================================
    private function getGoogleClient() {
        require_once '../vendor/autoload.php';
        
        $client = new \Google_Client();
        $clientID = getenv('GOOGLE_CLIENT_ID');
        $clientSecret = getenv('GOOGLE_CLIENT_SECRET');
        // Ensure this exact URL is registered in your Google Cloud Console Authorized Redirect URIs
        $client->setRedirectUri('http://localhost/project-folder/public/index.php');
        $client->addScope("email");
        $client->addScope("profile");
        
        return $client;
    }

    // ==========================================
    // REGISTRATION
    // ==========================================
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = $this->model('User');
            
            $fullname = htmlspecialchars(trim($_POST['fullname']));
            $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];

            if ($userModel->getUserByEmail($email)) {
                $this->view('register', ['error' => 'Email already exists.']);
                return;
            }

            $userId = $userModel->register($fullname, $email, $password);
            
            // Generate Email Verification Token
            $token = bin2hex(random_bytes(32));
            $userModel->createEmailToken($userId, $token);
            
            // Send Verification Email using PHPMailer
            $link = "http://localhost/project-folder/public/index.php?url=auth/verify/" . $token;

            $this->sendEmail($email, "Verify your account", "Click here to verify: <a href='$link'>$link</a>");

            $this->view('login', ['message' => 'Registration successful. Please check your email to verify your account.']);
        } else {
            $this->view('register');
        }
    }

    // ==========================================
    // EMAIL VERIFICATION
    // ==========================================
    public function verify($token = '') {
        $userModel = $this->model('User');
        if ($userModel->verifyEmailToken($token)) {
            $this->view('login', ['message' => 'Email verified! You can now login.']);
        } else {
            $this->view('login', ['error' => 'Invalid or expired token.']);
        }
    }

    // ==========================================
    // STANDARD LOGIN
    // ==========================================
    public function login() {
        $client = $this->getGoogleClient();
        $googleLoginUrl = $client->createAuthUrl();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = $this->model('User');
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            $user = $userModel->getUserByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                if ($user['is_verified'] == 0) {
                    $this->view('login', [
                        'error' => 'Please verify your email first.',
                        'googleLoginUrl' => $googleLoginUrl
                    ]);
                    return;
                }

                // Generate OTP
                $otp = rand(100000, 999999);
                $userModel->createOtp($user['id'], $otp);
                
                // Send OTP Email using PHPMailer
                $this->sendEmail($email, "Your OTP Code", "Your OTP is: <b>$otp</b>. It expires in 5 minutes.");

                $_SESSION['temp_user_id'] = $user['id'];
                $_SESSION['temp_fullname'] = $user['fullname'];
                
                header('Location: /project-folder/public/index.php?url=auth/otp');
                exit();
            } else {
                $this->view('login', [
                    'error' => 'Invalid credentials.',
                    'googleLoginUrl' => $googleLoginUrl
                ]);
            }
        } else {
            $this->view('login', ['googleLoginUrl' => $googleLoginUrl]);
        }
    }

    // ==========================================
    // GOOGLE OAUTH LOGIN
    // ==========================================
    public function googleCallback() {
        if (isset($_GET['code'])) {
            $client = $this->getGoogleClient();
            $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
            
            if (!isset($token['error'])) {
                $client->setAccessToken($token['access_token']);
                $google_oauth = new \Google_Service_Oauth2($client);
                $google_account_info = $google_oauth->userinfo->get();
                
                $email = $google_account_info->email;
                $fullname = $google_account_info->name;
                
                $userModel = $this->model('User');
                $user = $userModel->getUserByEmail($email);
                
                // If user doesn't exist, register them via Google
                if (!$user) {
                    $userModel->registerGoogleUser($fullname, $email);
                    $user = $userModel->getUserByEmail($email);
                }

                // Log the user in directly
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['fullname'] = $user['fullname'];
                
                header('Location: /project-folder/public/index.php');
                exit();
            }
        }
        
        header('Location: /project-folder/public/index.php?url=auth/login');
                exit();
    }

    // ==========================================
    // OTP VERIFICATION
    // ==========================================
    public function otp() {
        if (!isset($_SESSION['temp_user_id'])) {
            header('Location: /project-folder/public/index.php?url=auth/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = $this->model('User');
            $otp = trim($_POST['otp']);

            if ($userModel->verifyOtp($_SESSION['temp_user_id'], $otp)) {
                $_SESSION['user_id'] = $_SESSION['temp_user_id'];
                $_SESSION['fullname'] = $_SESSION['temp_fullname'];
                unset($_SESSION['temp_user_id']);
                unset($_SESSION['temp_fullname']);
                
                header('Location: /project-folder/public/index.php?url=home/index');

                exit();
            } else {
                $this->view('otp', ['error' => 'Invalid or expired OTP.']);
            }
        } else {
            $this->view('otp');
        }
    }

    // ==========================================
    // LOGOUT
    // ==========================================
    public function logout() {
        session_destroy();
        header('Location: /project-folder/public/index.php?url=auth/login');

        exit();
    }
}