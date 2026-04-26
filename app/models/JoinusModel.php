<?php

/**
 * Joinus class
 */
class JoinusModel
{
    use Model;
    use Database;

    protected $table = 'joinus';

    protected $allowedColumns = [
        'Email',
        'FirstName',
        'LastName',
        'Profession',
        'Document'
    ];

    /**
     * Add a new joinus record
     * 
     * @param array $data The data to insert
     * @return bool True if successful, false otherwise
     */
    public function addJoinus($data)
    {
        return $this->insert($data);
    }

    /**
     * Approve a joinus application
     * 
     * @param string $id The email of the application to approve
     * @return bool True if successful, false otherwise
     */
    public function approve($id)
    {
        $query = "UPDATE " . $this->table . " SET Approval = 1 WHERE Email = :email";
        return $this->query($query, ['email' => $id]); 
    }

    /**
     * Get an applicant by email
     * 
     * @param string $email The email of the applicant
     * @return object|null The applicant data or null if not found
     */
    public function getApplicantByEmail($email)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE Email = :email LIMIT 1";
        $result = $this->query($query, ['email' => $email]);
        
        if (!empty($result)) {
            return $result[0];
        }
        
        return null;
    }

    /**
     * Send credentials to an approved applicant
     * 
     * @param string $id The email of the applicant
     * @return bool True if successful, false otherwise
     */
    public function send_credentials($id)
    {
        // Update the joinus table to mark credentials as sent
        $query = "UPDATE " . $this->table . " SET Credentials = 1 WHERE Email = :email";
        $this->query($query, ['email' => $id]);

        // Generate a secure random password
        $password = bin2hex(random_bytes(4)); // 8 characters
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Get user data from joinus table
        $user = $this->getApplicantByEmail($id);
        
        if (!$user) {
            error_log("User with email $id not found in joinus table");
            return false;
        }
        
        $firstName = $user->FirstName ?? 'User';
        $lastName = $user->LastName ?? '';

        // Insert into users table
        // Determine role based on profession (Trainer = 3, MC = 4)
        $roleID = ($user->Profession === 'MC') ? 4 : 3;
        $query = "INSERT INTO users (Email, UserName, Password, RoleID) VALUES (:email, :email, :password, :roleID)";
        $result = $this->query($query, [
            'email' => $id,
            'password' => $hashed_password,
            'roleID' => $roleID
        ]);

        $userid = $this->query("SELECT UserID FROM users WHERE Email = :email", ['email' => $id])[0]->UserID;

        if ($roleID == 3) {
            $query = "INSERT INTO Trainer (UserID) VALUES (:user_id)";
            $this->query($query, ['user_id' => $userid]);
        }

        if ($roleID == 4) {
            $query = "INSERT INTO medical_consultant (Specialization,UserID) VALUES ('both',:user_id)";
            $this->query($query, ['user_id' => $userid]);
        }
        
        if ($result) {
            // Prepare email content
            $subject = "Your Flexwell Account Credentials";
            $message = "
            <html>
            <head>
                <title>Your Flexwell Account Credentials</title>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #BFAFF2; color: white; padding: 10px 20px; border-radius: 5px; }
                    .content { padding: 20px; background-color: #f9f9f9; border-radius: 5px; }
                    .credentials { background-color: #eee; padding: 15px; border-radius: 5px; margin: 15px 0; }
                    .footer { font-size: 12px; color: #777; margin-top: 20px; }
                    .button { display: inline-block; background-color: #BFAFF2; color: white; padding: 10px 20px; 
                              text-decoration: none; border-radius: 5px; margin: 15px 0; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>Welcome to Flexwell!</h2>
                    </div>
                    <div class='content'>
                        <p>Dear $firstName $lastName,</p>
                        <p>Your application has been approved! You can now log in to your Flexwell account using the following credentials:</p>
                        
                        <div class='credentials'>
                            <p><strong>Username:</strong> $id</p>
                            <p><strong>Password:</strong> $password</p>
                        </div>
                        
                        <p>Please log in and change your password immediately for security reasons.</p>
                        
                        <a href='http://localhost/flexwell/login' class='button'>Log in to Flexwell</a>
                        
                        <p>If you have any questions, please don't hesitate to contact us.</p>
                        
                        <p>Best regards,<br>The Flexwell Team</p>
                    </div>
                    <div class='footer'>
                        <p>This is an automated message. Please do not reply to this email.</p>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            // Send email using PHPMailer
            $this->sendEmailWithPHPMailer($id, $subject, $message);
            
            // Save credentials to a file as backup
            $this->saveCredentialsToFile($id, $password);
            
            return true;
        }
        
        return false;
    }
    
    /**
     * Simple function to send email using PHPMailer with SMTP
     * 
     * @param string $to Recipient email
     * @param string $subject Email subject
     * @param string $message Email body (HTML)
     * @return bool True if sent, false otherwise
     */
    private function sendEmailWithPHPMailer($to, $subject, $message)
    {
        // Check if PHPMailer is available
        if (!file_exists(dirname(dirname(__DIR__)) . '/vendor/autoload.php')) {
            error_log("PHPMailer not available. Email not sent to $to");
            return false;
        }
        
        require_once dirname(dirname(__DIR__)) . '/vendor/autoload.php';
        
        if (!class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
            error_log("PHPMailer class not found. Email not sent to $to");
            return false;
        }
        
        // Load configuration
        $config_file = dirname(dirname(__DIR__)) . '/app/config/email_config.php';
        $config = file_exists($config_file) ? require $config_file : [];
        
        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            
            // Enable verbose debug output (0 = off, 2 = detailed)
            $mail->SMTPDebug = 0;
            
            // Use SMTP
            $mail->isSMTP();
            $mail->Host = $config['smtp']['host'] ?? 'smtp.gmail.com';
            $mail->SMTPAuth = $config['smtp']['auth'] ?? true;
            $mail->Username = $config['smtp']['username'] ?? 'flexwell720@gmail.com';
            $mail->Password = $config['smtp']['password'] ?? 'gxgr ywjd cmdh pscy';
            $mail->SMTPSecure = $config['smtp']['secure'] ?? 'tls';
            $mail->Port = $config['smtp']['port'] ?? 587;
            $mail->Timeout = $config['smtp']['timeout'] ?? 30;
            
            // Recipients
            $mail->setFrom($config['from_email'] ?? 'flexwell720@gmail.com', $config['from_name'] ?? 'Flexwell');
            $mail->addAddress($to);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;
            $mail->AltBody = strip_tags(str_replace(['<br>', '</p>'], ["\n", "\n\n"], $message));
            
            $mail->send();
            error_log("Email sent successfully to $to");
            return true;
        } catch (\Exception $e) {
            error_log("Failed to send email to $to: " . $e->getMessage());
            
            // Save email to file as a fallback
            if ($config['save_to_file'] ?? true) {
                $this->saveEmailToFile($to, $subject, $message, $config['email_dir'] ?? null);
            }
            
            return false;
        }
    }
    
    /**
     * Save email to a file as a fallback
     * 
     * @param string $to Recipient email
     * @param string $subject Email subject
     * @param string $message Email body
     * @param string $dir Custom directory to save the email (optional)
     * @return bool True if saved, false otherwise
     */
    private function saveEmailToFile($to, $subject, $message, $dir = null)
    {
        try {
            $emailDir = $dir ?: dirname(dirname(__DIR__)) . '/app/data/emails';
            if (!file_exists($emailDir)) {
                mkdir($emailDir, 0755, true);
            }
            
            $content = "To: $to\nSubject: $subject\nDate: " . date('Y-m-d H:i:s') . "\n\n$message";
            $filename = $emailDir . '/' . md5($to . time()) . '.html';
            
            file_put_contents($filename, $content);
            error_log("Email saved to file: $filename");
            return true;
        } catch (\Exception $e) {
            error_log("Failed to save email to file: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Save credentials to a file as backup
     * 
     * @param string $email User email
     * @param string $password Generated password
     * @return bool True if saved, false otherwise
     */
    private function saveCredentialsToFile($email, $password)
    {
        try {
            // Load configuration
            $config_file = dirname(dirname(__DIR__)) . '/app/config/email_config.php';
            $config = file_exists($config_file) ? require $config_file : [];
            
            $dir = $config['credentials_dir'] ?? dirname(dirname(__DIR__)) . '/app/data/credentials';
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
            
            $content = "Email: $email\nPassword: $password\nDate: " . date('Y-m-d H:i:s') . "\n";
            $filename = $dir . '/' . md5($email) . '.txt';
            
            file_put_contents($filename, $content);
            error_log("Credentials saved to file: $filename");
            return true;
        } catch (\Exception $e) {
            error_log("Failed to save credentials to file: " . $e->getMessage());
            return false;
        }
    }
}
