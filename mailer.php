<?php
/**
 * Mailer Configuration
 * Configures PHPMailer with SMTP settings
 */

require_once __DIR__ . '/env.php';
require_once dirname(dirname(__DIR__)) . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class MailerConfig {
    
    public static function getInstance() {
        $mail = new PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = EnvLoader::required('SMTP_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = EnvLoader::required('SMTP_USER');
            $mail->Password   = EnvLoader::required('SMTP_PASS');
            $mail->SMTPSecure = EnvLoader::get('SMTP_ENCRYPTION', 'tls');
            $mail->Port       = EnvLoader::get('SMTP_PORT', 587);
            
            // Default sender
            $mail->setFrom(
                EnvLoader::get('SMTP_FROM', 'noreply@bloom.local'),
                EnvLoader::get('SMTP_FROM_NAME', 'Bloom Constructions')
            );
            
            // Content settings
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            
            // Debug settings (only in development)
            if (EnvLoader::get('APP_ENV') === 'local') {
                $mail->SMTPDebug = SMTP::DEBUG_OFF; // Change to DEBUG_SERVER for debugging
            }
            
        } catch (Exception $e) {
            error_log("Mailer configuration failed: " . $e->getMessage());
            throw new Exception("Email configuration failed");
        }
        
        return $mail;
    }
    
    public static function sendInquiryNotification($inquiryData) {
        try {
            $mail = self::getInstance();
            
            // Recipients
            $mail->addAddress(EnvLoader::required('SMTP_TO'));
            
            // Content
            $mail->Subject = "New Inquiry from {$inquiryData['name']} - {$inquiryData['service_required']}";
            
            $htmlBody = self::getInquiryEmailTemplate($inquiryData);
            $textBody = self::getInquiryEmailTextTemplate($inquiryData);
            
            $mail->Body = $htmlBody;
            $mail->AltBody = $textBody;
            
            $success = $mail->send();
            
            return [
                'success' => $success,
                'error' => null
            ];
            
        } catch (Exception $e) {
            error_log("Email sending failed: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    private static function getInquiryEmailTemplate($data) {
        $timestamp = date('Y-m-d H:i:s');
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>New Inquiry - Bloom Constructions</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #2563eb; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .field { margin-bottom: 15px; }
                .label { font-weight: bold; color: #555; }
                .value { margin-top: 5px; padding: 8px; background-color: white; border-radius: 4px; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🏗️ New Inquiry Received</h1>
                    <p>Bloom Constructions</p>
                </div>
                <div class='content'>
                    <p>A new inquiry has been submitted through your website:</p>
                    
                    <div class='field'>
                        <div class='label'>Name:</div>
                        <div class='value'>" . htmlspecialchars($data['name']) . "</div>
                    </div>
                    
                    <div class='field'>
                        <div class='label'>Email:</div>
                        <div class='value'>" . htmlspecialchars($data['email']) . "</div>
                    </div>
                    
                    <div class='field'>
                        <div class='label'>Phone:</div>
                        <div class='value'>" . htmlspecialchars($data['phone']) . "</div>
                    </div>
                    
                    <div class='field'>
                        <div class='label'>Service Required:</div>
                        <div class='value'>" . htmlspecialchars($data['service_required']) . "</div>
                    </div>
                    
                    <div class='field'>
                        <div class='label'>Message:</div>
                        <div class='value'>" . nl2br(htmlspecialchars($data['message'])) . "</div>
                    </div>
                    
                    <div class='field'>
                        <div class='label'>Submitted At:</div>
                        <div class='value'>{$timestamp}</div>
                    </div>
                </div>
                <div class='footer'>
                    <p>© 2025 Bloom Constructions - Peravurani</p>
                    <p>This is an automated notification from your website contact form.</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    private static function getInquiryEmailTextTemplate($data) {
        $timestamp = date('Y-m-d H:i:s');
        
        return "
NEW INQUIRY - BLOOM CONSTRUCTIONS
================================

A new inquiry has been submitted through your website:

Name: {$data['name']}
Email: {$data['email']}
Phone: {$data['phone']}
Service Required: {$data['service_required']}
Message: {$data['message']}
Submitted At: {$timestamp}

---
© 2025 Bloom Constructions - Peravurani
This is an automated notification from your website contact form.
        ";
    }
}
