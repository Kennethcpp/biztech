<?php
require_once 'include/process.php';

// Get the latest valid token
$stmt = $pdo->prepare("
    SELECT token, expires_at, used, user_id
    FROM password_resets 
    WHERE expires_at > NOW() AND used = 0 
    ORDER BY created_at DESC 
    LIMIT 1
");
$stmt->execute();
$reset = $stmt->fetch(PDO::FETCH_ASSOC);

if ($reset) {
    $resetUrl = "http://localhost/biztech/reset-password.html?token=" . $reset['token'];
    echo "<h2>✅ Latest Valid Reset Token</h2>";
    echo "<p><strong>User ID:</strong> " . $reset['user_id'] . "</p>";
    echo "<p><strong>Token:</strong> " . substr($reset['token'], 0, 20) . "...</p>";
    echo "<p><strong>Expires:</strong> " . $reset['expires_at'] . "</p>";
    echo "<p><strong>Full Reset Link:</strong></p>";
    echo "<p><a href='{$resetUrl}' style='color: #5b582f; font-size: 18px;'>{$resetUrl}</a></p>";
    echo "<br><br>";
    echo "<a href='{$resetUrl}' style='background: #5b582f; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block;'>Click Here to Reset Password</a>";
} else {
    echo "<h2>⚠️ No Valid Reset Tokens Found</h2>";
    echo "<p>All tokens are either expired or already used.</p>";
    echo "<p><a href='forgot-password.html'>Request a New Password Reset</a></p>";
}
?>
