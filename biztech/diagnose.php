<?php
/**
 * Comprehensive PHPMailer Diagnostic Script
 * This will help us find exactly what's wrong
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><style>
body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 20px; }
.success { color: green; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
.error { color: red; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0; }
.warning { color: orange; background: #fff3cd; padding: 10px; border-radius: 5px; margin: 10px 0; }
.info { color: blue; background: #d1ecf1; padding: 10px; border-radius: 5px; margin: 10px 0; }
code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
pre { background: #f4f4f4; padding: 15px; border-radius: 5px; overflow-x: auto; }
h2 { border-bottom: 2px solid #333; padding-bottom: 10px; }
</style></head><body>";

echo "<h1>🔍 PHPMailer Diagnostic Report</h1>";
echo "<p><strong>Time:</strong> " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

// ============================================
// STEP 1: Check PHP Version
// ============================================
echo "<h2>Step 1: PHP Environment</h2>";
echo "<div class='info'>";
echo "PHP Version: <strong>" . phpversion() . "</strong><br>";
if (version_compare(phpversion(), '5.5.0', '>=')) {
    echo "✅ PHP version is compatible with PHPMailer";
} else {
    echo "❌ PHP version too old. Need 5.5.0 or higher";
}
echo "</div>";

// Check required extensions
echo "<h3>Required PHP Extensions:</h3>";
$extensions = ['openssl', 'hash', 'mbstring'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ <code>$ext</code> is loaded<br>";
    } else {
        echo "⚠️ <code>$ext</code> is NOT loaded (may cause issues)<br>";
    }
}

// ============================================
// STEP 2: Check File Paths
// ============================================
echo "<hr><h2>Step 2: File Path Check</h2>";

$basePath = __DIR__;
echo "<div class='info'>Base Path: <code>$basePath</code></div>";

$requiredFiles = [
    'include/mailer.php',
    'include/PHPMailer/PHPMailer.php',
    'include/PHPMailer/SMTP.php',
    'include/PHPMailer/Exception.php'
];

$allFilesExist = true;
foreach ($requiredFiles as $file) {
    $fullPath = $basePath . '/' . $file;
    if (file_exists($fullPath)) {
        echo "✅ Found: <code>$file</code><br>";
    } else {
        echo "❌ <strong>MISSING:</strong> <code>$file</code><br>";
        echo "<div class='error'>Full path checked: $fullPath</div>";
        $allFilesExist = false;
    }
}

if (!$allFilesExist) {
    echo "<div class='error'><strong>CRITICAL:</strong> Some files are missing. Cannot proceed.</div>";
    echo "</body></html>";
    exit;
}

// ============================================
// STEP 3: Load and Test mailer.php
// ============================================
echo "<hr><h2>Step 3: Loading mailer.php</h2>";

try {
    require_once 'include/mailer.php';
    echo "<div class='success'>✅ mailer.php loaded successfully</div>";
} catch (Exception $e) {
    echo "<div class='error'>❌ Error loading mailer.php: " . $e->getMessage() . "</div>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    echo "</body></html>";
    exit;
} catch (Error $e) {
    echo "<div class='error'>❌ Fatal error loading mailer.php: " . $e->getMessage() . "</div>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    echo "</body></html>";
    exit;
}

// ============================================
// STEP 4: Check Configuration
// ============================================
echo "<hr><h2>Step 4: Email Configuration</h2>";

$configChecks = [
    'SMTP_HOST' => 'SMTP Host',
    'SMTP_PORT' => 'SMTP Port',
    'SMTP_USERNAME' => 'SMTP Username',
    'SMTP_PASSWORD' => 'SMTP Password',
    'SMTP_ENCRYPTION' => 'SMTP Encryption',
    'FROM_EMAIL' => 'From Email',
    'FROM_NAME' => 'From Name'
];

$configOk = true;
foreach ($configChecks as $const => $label) {
    if (defined($const)) {
        $value = constant($const);
        
        // Mask password
        if ($const === 'SMTP_PASSWORD') {
            $display = (strlen($value) > 0 && $value !== 'your-app-password') ? '***configured***' : '<span style="color:red;">NOT CONFIGURED</span>';
        } elseif ($const === 'SMTP_USERNAME') {
            $display = ($value !== 'your-email@gmail.com') ? $value : '<span style="color:red;">NOT CONFIGURED</span>';
        } else {
            $display = $value;
        }
        
        echo "✅ <strong>$label:</strong> $display<br>";
        
        // Check if still has default values
        if (($const === 'SMTP_USERNAME' && $value === 'your-email@gmail.com') ||
            ($const === 'SMTP_PASSWORD' && $value === 'your-app-password')) {
            $configOk = false;
        }
    } else {
        echo "❌ <strong>$label:</strong> NOT DEFINED<br>";
        $configOk = false;
    }
}

if (!$configOk) {
    echo "<div class='warning'><strong>WARNING:</strong> Some configuration values are still at default. Please update them in mailer.php</div>";
}

// ============================================
// STEP 5: Test SMTP Connection
// ============================================
echo "<hr><h2>Step 5: SMTP Connection Test</h2>";

if ($configOk) {
    echo "<p>Testing connection to SMTP server...</p>";
    
    $connection = @fsockopen(SMTP_HOST, SMTP_PORT, $errno, $errstr, 10);
    if ($connection) {
        echo "<div class='success'>✅ Successfully connected to " . SMTP_HOST . ":" . SMTP_PORT . "</div>";
        fclose($connection);
    } else {
        echo "<div class='error'>❌ Cannot connect to SMTP server<br>";
        echo "Error: $errstr ($errno)<br>";
        echo "This could mean:<br>";
        echo "- Your firewall is blocking port " . SMTP_PORT . "<br>";
        echo "- The SMTP host is incorrect<br>";
        echo "- Your internet connection is down</div>";
    }
} else {
    echo "<div class='warning'>⚠️ Skipping connection test due to configuration issues</div>";
}

// ============================================
// STEP 6: Test PHPMailer Class
// ============================================
echo "<hr><h2>Step 6: PHPMailer Class Test</h2>";

try {
    // Check if we can create PHPMailer instance
    $testMail = new PHPMailer\PHPMailer\PHPMailer(true);
    echo "<div class='success'>✅ PHPMailer class instantiated successfully</div>";
    
    // Show PHPMailer version
    echo "PHPMailer Version: <strong>" . $testMail->Version . "</strong><br>";
    
} catch (Exception $e) {
    echo "<div class='error'>❌ Cannot create PHPMailer instance: " . $e->getMessage() . "</div>";
}

// ============================================
// STEP 7: Send Actual Test Email
// ============================================
echo "<hr><h2>Step 7: Sending Test Email</h2>";

$testEmail = 'kenuba446@gmail.com';
$testName = 'Test User';
$testLink = 'http://localhost/biztech/reset-password.html?token=test123456';

echo "<div class='info'>";
echo "<strong>To:</strong> $testEmail<br>";
echo "<strong>Name:</strong> $testName<br>";
echo "<strong>Link:</strong> $testLink";
echo "</div>";

echo "<p>Attempting to send email...</p>";

// Enable detailed error capture
ob_start();

try {
    $result = Mailer::sendPasswordResetEmail($testEmail, $testName, $testLink);
    
    $output = ob_get_clean();
    
    if ($result) {
        echo "<div class='success'>";
        echo "<h3>🎉 SUCCESS!</h3>";
        echo "<p>Email sent successfully to <strong>$testEmail</strong></p>";
        echo "<p>Please check:</p>";
        echo "<ul>";
        echo "<li>Your inbox</li>";
        echo "<li>Spam/Junk folder</li>";
        echo "<li>Promotions tab (if using Gmail)</li>";
        echo "</ul>";
        echo "</div>";
    } else {
        echo "<div class='error'>";
        echo "<h3>❌ Email Failed to Send</h3>";
        echo "<p>The function returned FALSE but didn't throw an exception.</p>";
        echo "<p>Check the error log for details.</p>";
        echo "</div>";
        
        if ($output) {
            echo "<h4>Output:</h4>";
            echo "<pre>$output</pre>";
        }
    }
    
} catch (Exception $e) {
    ob_get_clean();
    
    echo "<div class='error'>";
    echo "<h3>❌ Exception Thrown</h3>";
    echo "<strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "<strong>Code:</strong> " . $e->getCode() . "<br>";
    echo "<strong>File:</strong> " . $e->getFile() . "<br>";
    echo "<strong>Line:</strong> " . $e->getLine() . "<br>";
    echo "</div>";
    
    echo "<h4>Stack Trace:</h4>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    
    // Common error solutions
    echo "<h3>💡 Common Solutions:</h3>";
    echo "<div class='info'>";
    
    $message = $e->getMessage();
    
    if (strpos($message, 'authenticate') !== false || strpos($message, 'Username and Password not accepted') !== false) {
        echo "<h4>Authentication Failed</h4>";
        echo "<p>Your SMTP username or password is incorrect.</p>";
        echo "<p><strong>If using Gmail:</strong></p>";
        echo "<ol>";
        echo "<li>Make sure you're using an <strong>App Password</strong>, not your regular Gmail password</li>";
        echo "<li>Go to: <a href='https://myaccount.google.com/apppasswords' target='_blank'>https://myaccount.google.com/apppasswords</a></li>";
        echo "<li>Generate a new app password for 'Mail'</li>";
        echo "<li>Copy the 16-character password (remove spaces)</li>";
        echo "<li>Update SMTP_PASSWORD in mailer.php</li>";
        echo "</ol>";
    } elseif (strpos($message, 'SMTP connect() failed') !== false) {
        echo "<h4>Cannot Connect to SMTP Server</h4>";
        echo "<p>Possible causes:</p>";
        echo "<ul>";
        echo "<li>Firewall blocking port " . SMTP_PORT . "</li>";
        echo "<li>Incorrect SMTP host</li>";
        echo "<li>Try different port/encryption combination:</li>";
        echo "</ul>";
        echo "<pre>Option 1: Port 587 with TLS
define('SMTP_PORT', 587);
define('SMTP_ENCRYPTION', 'tls');

Option 2: Port 465 with SSL
define('SMTP_PORT', 465);
define('SMTP_ENCRYPTION', 'ssl');</pre>";
    } elseif (strpos($message, 'Could not instantiate mail function') !== false) {
        echo "<h4>Mail Function Issue</h4>";
        echo "<p>Make sure you're using PHPMailer with SMTP (isSMTP()), not PHP's built-in mail() function.</p>";
    }
    
    echo "</div>";
}

// ============================================
// STEP 8: Recommendations
// ============================================
echo "<hr><h2>Step 8: Recommendations</h2>";

echo "<div class='info'>";
echo "<h3>📝 Next Steps:</h3>";
echo "<ol>";

if (!$configOk) {
    echo "<li><strong>Update Configuration:</strong> Edit <code>include/mailer.php</code> and set your SMTP credentials</li>";
}

echo "<li><strong>Gmail Users:</strong> Use App Password, not regular password</li>";
echo "<li><strong>Test with Mailtrap:</strong> For easier testing, try <a href='https://mailtrap.io' target='_blank'>Mailtrap.io</a> (free tier available)</li>";
echo "<li><strong>Check Error Logs:</strong> Look at your PHP error log for more details</li>";
echo "<li><strong>Try Different Port:</strong> If 587/TLS doesn't work, try 465/SSL</li>";
echo "</ol>";

echo "<h3>🔧 Mailtrap Configuration (For Testing):</h3>";
echo "<pre>define('SMTP_HOST', 'smtp.mailtrap.io');
define('SMTP_PORT', 2525);
define('SMTP_USERNAME', 'your-mailtrap-username');
define('SMTP_PASSWORD', 'your-mailtrap-password');
define('SMTP_ENCRYPTION', 'tls');</pre>";

echo "<p><a href='https://mailtrap.io/register/signup' target='_blank'>Sign up for Mailtrap</a> - It catches all emails so you can test without sending real emails.</p>";

echo "</div>";

// ============================================
// STEP 9: PHP Info (if needed)
// ============================================
echo "<hr>";
echo "<details>";
echo "<summary><strong>Click to view full PHP configuration (if needed for debugging)</strong></summary>";
echo "<hr>";
phpinfo();
echo "</details>";

echo "</body></html>";
?>