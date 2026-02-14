<?php
/**
 * Email Configuration and Mailer Class
 * This file handles all email sending functionality for password resets
 */

// INCLUDE PHPMAILER FILES
require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

// Use PHPMailer namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// ===== CORRECTED EMAIL CONFIGURATION FOR PORT 465 =====
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 465); // Port 465 for SSL
define('SMTP_USERNAME', 'kenzydkenzy@gmail.com');
define('SMTP_PASSWORD', 'seakvjqsmuqqkpdh'); // App password without spaces
define('SMTP_ENCRYPTION', PHPMailer::ENCRYPTION_SMTPS); // SMTPS for port 465
define('FROM_EMAIL', 'kenzydkenzy@gmail.com');
define('FROM_NAME', 'BizTechPro Investment Portal');

class Mailer {
    
    /**
     * Send password reset email using PHPMailer
     */
    public static function sendPasswordResetEmail($toEmail, $toName, $resetLink) {
        $mail = new PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USERNAME;
            $mail->Password = SMTP_PASSWORD;
            $mail->SMTPSecure = SMTP_ENCRYPTION; // SSL encryption for port 465
            $mail->Port = SMTP_PORT; // Port 465
            
            // Timeout and connection settings
            $mail->Timeout = 30;
            $mail->SMTPKeepAlive = false;
            
            // Character set
            $mail->CharSet = 'UTF-8';
            
            // Recipients
            $mail->setFrom(FROM_EMAIL, FROM_NAME);
            $mail->addAddress($toEmail, $toName);
            $mail->addReplyTo(FROM_EMAIL, FROM_NAME);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request - BizTechPro';
            $mail->Body = self::getEmailTemplate($toName, $resetLink);
            $mail->AltBody = self::getPlainTextEmail($toName, $resetLink);
            
            // Send email
            $result = $mail->send();
            
            if ($result) {
                error_log("✓ Password reset email sent successfully to: {$toEmail}");
                return true;
            } else {
                error_log("✗ Email send returned false for: {$toEmail}");
                error_log("✗ PHPMailer ErrorInfo: " . $mail->ErrorInfo);
                return false;
            }
            
        } catch (Exception $e) {
            // Detailed error logging
            error_log("=====================================");
            error_log("✗ EMAIL SENDING FAILED");
            error_log("To: {$toEmail}");
            error_log("PHPMailer ErrorInfo: " . $mail->ErrorInfo);
            error_log("Exception Message: " . $e->getMessage());
            error_log("Exception Code: " . $e->getCode());
            error_log("File: " . $e->getFile() . " | Line: " . $e->getLine());
            error_log("=====================================");
            
            return false;
        }
    }
    
    /**
     * Test email configuration with detailed diagnostics
     */
    public static function testConnection() {
        echo "<h2>Email Configuration Test</h2>";
        echo "<pre>";
        
        try {
            echo "Testing SMTP connection...\n\n";
            
            // Configuration check
            echo "Configuration:\n";
            echo "- SMTP Host: " . SMTP_HOST . "\n";
            echo "- SMTP Port: " . SMTP_PORT . "\n";
            echo "- SMTP Encryption: " . (SMTP_ENCRYPTION === PHPMailer::ENCRYPTION_SMTPS ? 'SMTPS (SSL)' : 'STARTTLS (TLS)') . "\n";
            echo "- SMTP Username: " . SMTP_USERNAME . "\n";
            echo "- SMTP Password: " . (SMTP_PASSWORD ? str_repeat('*', strlen(SMTP_PASSWORD)) : 'NOT SET') . "\n";
            echo "- From Email: " . FROM_EMAIL . "\n\n";
            
            // Create PHPMailer instance
            $mail = new PHPMailer(true);
            
            // Enable verbose debug
            $mail->SMTPDebug = SMTP::DEBUG_SERVER;
            $mail->Debugoutput = 'html';
            
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USERNAME;
            $mail->Password = SMTP_PASSWORD;
            $mail->SMTPSecure = SMTP_ENCRYPTION;
            $mail->Port = SMTP_PORT;
            $mail->Timeout = 30;
            
            // Test connection
            echo "\n--- Testing SMTP Connection ---\n";
            if ($mail->smtpConnect()) {
                echo "\n✓✓✓ SMTP CONNECTION SUCCESSFUL! ✓✓✓\n\n";
                
                echo "--- Sending Test Email ---\n";
                // Send test email
                $mail->setFrom(FROM_EMAIL, FROM_NAME);
                $mail->addAddress(SMTP_USERNAME, 'Test Recipient');
                $mail->Subject = 'BizTechPro - Test Email - ' . date('Y-m-d H:i:s');
                $mail->Body = '<h1>✓ Email Configuration Test</h1><p>Congratulations! Your email configuration is working correctly.</p><p><strong>Configuration Details:</strong></p><ul><li>SMTP Host: ' . SMTP_HOST . '</li><li>Port: ' . SMTP_PORT . '</li><li>Encryption: SSL</li></ul>';
                $mail->AltBody = 'Email Configuration Test - If you receive this, your email configuration is working correctly!';
                $mail->isHTML(true);
                
                if ($mail->send()) {
                    echo "\n";
                    echo "================================================\n";
                    echo "   ✓✓✓ TEST EMAIL SENT SUCCESSFULLY! ✓✓✓\n";
                    echo "================================================\n";
                    echo "Check your inbox: " . SMTP_USERNAME . "\n";
                    echo "Your password reset emails will now work!\n";
                    echo "================================================\n";
                    $mail->smtpClose();
                    return true;
                } else {
                    echo "\n✗ Failed to send test email\n";
                    echo "Error: " . $mail->ErrorInfo . "\n";
                    $mail->smtpClose();
                    return false;
                }
            } else {
                echo "\n✗ SMTP Connection: FAILED\n";
                echo "Error: " . $mail->ErrorInfo . "\n";
                return false;
            }
            
        } catch (Exception $e) {
            echo "\n✗ EXCEPTION OCCURRED:\n";
            echo "Message: " . $e->getMessage() . "\n";
            echo "Code: " . $e->getCode() . "\n";
            echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
            echo "\nTroubleshooting:\n";
            echo "1. Verify your Gmail App Password is correct\n";
            echo "2. Make sure 2-Step Verification is enabled on your Google account\n";
            echo "3. Generate a new App Password at: https://myaccount.google.com/apppasswords\n";
            return false;
        } finally {
            echo "</pre>";
        }
    }
    
    /**
     * Quick diagnostic check
     */
    public static function diagnostics() {
        echo "<h2>System Diagnostics</h2><pre>";
        
        // Check if PHPMailer classes exist
        echo "PHPMailer Classes:\n";
        echo "- PHPMailer: " . (class_exists('PHPMailer\PHPMailer\PHPMailer') ? '✓ Found' : '✗ Not Found') . "\n";
        echo "- SMTP: " . (class_exists('PHPMailer\PHPMailer\SMTP') ? '✓ Found' : '✗ Not Found') . "\n";
        echo "- Exception: " . (class_exists('PHPMailer\PHPMailer\Exception') ? '✓ Found' : '✗ Not Found') . "\n\n";
        
        // Check PHP extensions
        echo "PHP Extensions:\n";
        echo "- OpenSSL: " . (extension_loaded('openssl') ? '✓ Enabled' : '✗ Disabled') . "\n";
        echo "- Sockets: " . (extension_loaded('sockets') ? '✓ Enabled (Not Required)' : '⚠ Disabled (Not Critical)') . "\n";
        echo "- MBString: " . (extension_loaded('mbstring') ? '✓ Enabled' : '✗ Disabled') . "\n\n";
        
        // Check mail function
        echo "Mail Function:\n";
        echo "- mail(): " . (function_exists('mail') ? '✓ Available' : '✗ Not Available') . "\n\n";
        
        // Check firewall/connectivity for both ports
        echo "Network Connectivity:\n";
        
        // Test port 587
        $connection587 = @fsockopen(SMTP_HOST, 587, $errno, $errstr, 10);
        if ($connection587) {
            echo "- Port 587 (TLS) to " . SMTP_HOST . ": ✓ Open\n";
            fclose($connection587);
        } else {
            echo "- Port 587 (TLS) to " . SMTP_HOST . ": ✗ Blocked\n";
        }
        
        // Test port 465
        $connection465 = @fsockopen(SMTP_HOST, 465, $errno, $errstr, 10);
        if ($connection465) {
            echo "- Port 465 (SSL) to " . SMTP_HOST . ": ✓ Open\n";
            fclose($connection465);
        } else {
            echo "- Port 465 (SSL) to " . SMTP_HOST . ": ✗ Blocked\n";
        }
        
        echo "\n";
        echo "</pre>";
    }
    
    /**
     * HTML email template
     */
    private static function getEmailTemplate($name, $resetLink) {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Password Reset</title>
        </head>
        <body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px;">
                <tr>
                    <td align="center">
                        <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <!-- Header -->
                            <tr>
                                <td style="background-color: #5b582f; padding: 30px 20px; text-align: center;">
                                    <h1 style="color: #ffffff; margin: 0; font-size: 28px;">BizTechPro</h1>
                                    <p style="color: #ffffff; margin: 5px 0 0 0; font-size: 14px;">Investment Portal</p>
                                </td>
                            </tr>
                            
                            <!-- Content -->
                            <tr>
                                <td style="padding: 40px 30px;">
                                    <h2 style="color: #333333; margin: 0 0 20px 0; font-size: 24px;">Password Reset Request</h2>
                                    
                                    <p style="color: #666666; line-height: 1.6; margin: 0 0 20px 0;">
                                        Hello ' . htmlspecialchars($name) . ',
                                    </p>
                                    
                                    <p style="color: #666666; line-height: 1.6; margin: 0 0 20px 0;">
                                        We received a request to reset your password for your BizTechPro Investment Portal account. 
                                        Click the button below to create a new password:
                                    </p>
                                    
                                    <table width="100%" cellpadding="0" cellspacing="0" style="margin: 30px 0;">
                                        <tr>
                                            <td align="center">
                                                <a href="' . $resetLink . '" style="display: inline-block; padding: 14px 30px; background-color: #5b582f; color: #ffffff; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 16px;">Reset Password</a>
                                            </td>
                                        </tr>
                                    </table>
                                    
                                    <p style="color: #666666; line-height: 1.6; margin: 0 0 10px 0; font-size: 14px;">
                                        Or copy and paste this link into your browser:
                                    </p>
                                    
                                    <p style="color: #5b582f; line-height: 1.6; margin: 0 0 20px 0; font-size: 14px; word-break: break-all;">
                                        ' . $resetLink . '
                                    </p>
                                    
                                    <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0;">
                                        <p style="color: #856404; margin: 0; font-size: 14px; line-height: 1.5;">
                                            <strong>Important:</strong> This link will expire in 1 hour for security reasons.
                                            If you did not request a password reset, please ignore this email or contact support if you have concerns.
                                        </p>
                                    </div>
                                    
                                    <p style="color: #999999; line-height: 1.6; margin: 20px 0 0 0; font-size: 13px;">
                                        For security reasons, never share your password with anyone. BizTechPro staff will never ask for your password.
                                    </p>
                                </td>
                            </tr>
                            
                            <!-- Footer -->
                            <tr>
                                <td style="background-color: #f8f9fa; padding: 20px 30px; text-align: center; border-top: 1px solid #dee2e6;">
                                    <p style="color: #999999; margin: 0 0 10px 0; font-size: 13px;">
                                        &copy; 2025 BizTechPro Investment Portal. All rights reserved.
                                    </p>
                                    <p style="color: #999999; margin: 0; font-size: 12px;">
                                        This is an automated email. Please do not reply to this message.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
        </html>
        ';
    }
    
    /**
     * Plain text version for email clients that don't support HTML
     */
    private static function getPlainTextEmail($name, $resetLink) {
        return "
BizTechPro Investment Portal - Password Reset Request

Hello {$name},

We received a request to reset your password for your BizTechPro Investment Portal account.

To reset your password, please visit the following link:
{$resetLink}

This link will expire in 1 hour for security reasons.

If you did not request a password reset, please ignore this email or contact support if you have concerns.

For security reasons, never share your password with anyone. BizTechPro staff will never ask for your password.

---
© 2025 BizTechPro Investment Portal. All rights reserved.
This is an automated email. Please do not reply to this message.
        ";
    }
}
?>