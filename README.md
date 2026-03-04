
# Authentication System (PHP MVC + Email Verification + OTP + Google Login)This is a simple PHP MVC authentication system that supports:- Standard registration & login- Email verification via token- 2FA / OTP via email- Google OAuth login (Google account sign‑in)The project is designed to run on **Windows + XAMPP** using **Apache** and **MySQL**, and uses **Composer** for PHPMailer and Google API client.---## 1. Prerequisites- **XAMPP for Windows**  - Apache  - MySQL- **PHP** (comes with XAMPP; version 7.4+ recommended)- **Composer** installed globally    Download from `https://getcomposer.org/download/`---## 2. Project Location1. Open your XAMPP installation directory (usually `C:\xampp`).2. Navigate to the `htdocs` folder:   - `C:\xampp\htdocs\`3. Place this project folder inside `htdocs`:   - Final path should be:     - `C:\xampp\htdocs\project-folder`> If your folder name is different, update paths in the README steps accordingly.---## 3. Start Apache and MySQL1. Open **XAMPP Control Panel**.2. Start:   - **Apache**   - **MySQL**Make sure both are running (green status).---## 4. Create the Database1. Open your browser and go to:   - `http://localhost/phpmyadmin`2. Click **Databases** tab.3. Create a new database:   - **Database name**: `project-folder`       (This must match the name in `config/Database.php` or you’ll need to change it there.)   - Collation: `utf8mb4_general_ci` (or default).---## 5. Database TablesCreate the necessary tables manually in phpMyAdmin (SQL tab of the `project-folder` database).### 5.1 `users` table
sql
CREATE TABLE users (
id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
fullname VARCHAR(255) NOT NULL,
email VARCHAR(255) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
is_verified TINYINT(1) NOT NULL DEFAULT 0,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
### 5.2 `email_verifications` tableCREATE TABLE `email_verifications` (  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,  `user_id` INT UNSIGNED NOT NULL,  `token` VARCHAR(64) NOT NULL,  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,  CONSTRAINT `fk_ev_user`    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)    ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
5.3 otp_codes table
CREATE TABLE `otp_codes` (  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,  `user_id` INT UNSIGNED NOT NULL,  `otp_code` VARCHAR(6) NOT NULL,  `expires_at` DATETIME NOT NULL,  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,  CONSTRAINT `fk_otp_user`    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)    ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
6. Configure Database Connection
Check config/Database.php:
class Database {    private $host = 'localhost';    private $db_name = 'project-folder';    private $username = 'root';    private $password = '';    // ...}
If your database name is different, update $db_name.
If you set a password for user root, update $password.
If you use another MySQL user, change $username and $password accordingly.
7. Install PHP Dependencies (Composer)
This project expects Composer dependencies to be installed into vendor/:
PHPMailer
Google API Client
7.1 Open a terminal in the project folder
Press Win + R, type cmd, press Enter.
In the command prompt, navigate to the project directory:
cd C:\xampp\htdocs\project-folder
7.2 Run Composer install commands
Run:
composer require phpmailer/phpmailercomposer require google/apiclient:^2.0
This will create a vendor folder and vendor/autoload.php which is used in AuthController.
8. Configure Email (Gmail SMTP)
The app uses Gmail SMTP in AuthController.php to send:
Verification email
OTP code email
Open app/controllers/AuthController.php and find the sendEmail method:
$mail->Host       = 'smtp.gmail.com';$mail->SMTPAuth   = true;$mail->Username   = 'your-email@gmail.com';   // Replace$mail->Password   = 'your-app-password';      // Replace with App Password$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;$mail->Port       = 587;$mail->setFrom('your-email@gmail.com', 'Authentication System');
8.1 Gmail account setup
Use a Gmail account.
Enable 2‑Step Verification in your Google account.
Create an App Password (type: Mail, device: Windows or Other).
Use:
$mail->Username = your Gmail address
$mail->Password = the generated App Password
> Never commit your real credentials to a public repo.
9. Configure Google OAuth (Google Login)
The app uses Google OAuth via getGoogleClient() in AuthController.php:
$client->setClientId('YOUR_GOOGLE_CLIENT_ID');$client->setClientSecret('YOUR_GOOGLE_CLIENT_SECRET');$client->setRedirectUri('http://localhost/project-folder/public/index.php');$client->addScope("email");$client->addScope("profile");
9.1 Create a project in Google Cloud Console
Go to Google Cloud Console (search for “Google Cloud Console”).
Create or select a project.
Go to APIs & Services → Credentials.
Click Create Credentials → OAuth client ID.
Application type: Web application.
Authorized redirect URIs – add:
http://localhost/project-folder/public/index.php
Save and copy:
Client ID
Client Secret
9.2 Update the code
Replace the placeholder values in getGoogleClient():
$client->setClientId('YOUR_GOOGLE_CLIENT_ID');$client->setClientSecret('YOUR_GOOGLE_CLIENT_SECRET');$client->setRedirectUri('http://localhost/project-folder/public/index.php');
10. Apache Rewrite and Base URL
The entry point is public/index.php, and .htaccess is used to rewrite URLs:
public/.htaccess:
RewriteEngine OnRewriteCond %{REQUEST_FILENAME} !-fRewriteCond %{REQUEST_FILENAME} !-dRewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
Make sure:
Apache mod_rewrite is enabled:
In XAMPP Control Panel, click Config → Apache (httpd.conf) and/or httpd.conf / httpd-vhosts.conf as needed.
Ensure LoadModule rewrite_module modules/mod_rewrite.so is not commented out.
In httpd.conf or the relevant config, AllowOverride All is set for the htdocs directory so .htaccess rules are applied.
11. Running the Application
Once everything is configured:
Ensure Apache and MySQL are running in XAMPP.
Open a browser and go to:
http://localhost/project-folder/public/
Default route:
Without a url parameter, routing defaults to:
Controller: AuthController
Method: login
So you should see the login page.
12. Basic Usage Flow
Register
Go to the registration page (if not directly linked, URL might be something like):
http://localhost/project-folder/public/index.php?url=auth/register
Fill in fullname, email, password.
A verification email is sent to your email.
Email Verification
Click the link in the email.
This hits: auth/verify/{token}.
After verification, you can log in.
Login with Password + OTP
Log in with your email and password.
System checks:
Email exists
Password correct
is_verified == 1
An OTP is generated and emailed to you.
You are redirected to the OTP page (auth/otp).
Enter OTP to complete login.
Google Login
On the login page, click the “Login with Google” button (if present).
After Google authentication and redirect, the system:
Creates a user if they don’t exist (registerGoogleUser)
Logs them in directly.
Logout
Calls auth/logout, which destroys the session and redirects to login.
13. Changing Project Folder Name or Base URL
If you rename the project folder or move it:
Update all hard‑coded base paths like:
http://localhost/project-folder/public/index.php
Redirect URLs in AuthController.php.
Update database name in config/Database.php if changed.
14. Troubleshooting
Blank page / errors:
Turn on PHP error reporting in php.ini or at the top of public/index.php (for local dev only).
Database connection error:
Check config/Database.php credentials.
Confirm DB project-folder exists.
Emails not sending:
Verify Gmail App Password and less restrictive security settings.
Check your spam folder.
Google login redirect error:
Ensure redirect URI in Google Console matches exactly:
http://localhost/project-folder/public/index.php
404 / router issues:
Confirm .htaccess file is loaded.
Ensure mod_rewrite enabled and AllowOverride All configured.
15. Project Structure (High Level)
public/
index.php – front controller, starts session and bootstraps router.
.htaccess – URL rewriting.
core/
App.php – simple routing based on ?url= parameter.
Controller.php – base controller (not shown above but typically used).
app/controllers/
AuthController.php – handles auth, email verification, OTP, Google login.
HomeController.php – post‑login home/dashboard.
app/models/
User.php – all user, token, and OTP DB operations.
app/views/
login.php, register.php, otp.php, verify_email.php, home.php, etc.
config/
Database.php – DB connection.
vendor/
Composer packages (PHPMailer, Google API client).
16. Notes
This project is meant for learning / local use. If deploying to production:
Move secrets (DB password, Gmail credentials, client IDs) out of source (use env vars or a config file ignored by git).
Use HTTPS, stronger security headers, CSRF protection, etc.