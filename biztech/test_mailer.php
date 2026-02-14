
<?php
require_once 'include/mailer.php';

// Test email configuration
echo "=== Email Configuration Test ===\n";

try {
    // Test basic email sending
    $testEmail = 'your-email@example.com';
    $testName = 'Test User';
    $testLink = 'https://example.com/reset?token=test123';
    
    $result = Mailer::sendPasswordResetEmail($testEmail, $testName, $testLink);
    
    if ($result) {
        echo "✓ Email sent successfully!\n";
    } else {
        echo "✗ Email failed to send\n";
        echo "Check the following:\n";
        echo "1. SMTP credentials in your Mailer class\n";
        echo "2. Server firewall allows outbound email\n";
        echo "3. PHP mail() function is enabled\n";
        echo "4. Check error logs for details\n";
    }
    
} catch (Exception $e) {
    echo "✗ Exception occurred: " . $e->getMessage() . "\n";
}