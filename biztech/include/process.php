<?php
// include/process.php
session_start();
header('Content-Type: application/json');

// Database configuration
$host = 'localhost';
$dbname = 'investment_portal';
$username = 'root';
$password = '';

require_once 'mailer.php';

// Paystack Configuration
define('PAYSTACK_SECRET_KEY', 'sk_test_977532c639081c9c4aa254d6faeb394556789d2d');
define('PAYSTACK_PUBLIC_KEY', 'pk_test_982cb713cec6e02c53663539891b5232eaea16ef');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Get action from POST
$action = $_POST['action'] ?? '';

// Switch case for all server-side logic
switch($action) {
    
    case 'register':
        register($pdo);
        break;
    
    case 'login':
        login($pdo);
        break;
    
    case 'get_user_data':
        getUserData($pdo);
        break;
    
    case 'get_plans':
        getPlans($pdo);
        break;
    
    case 'create_investment':
        createInvestment($pdo);
        break;
    
    case 'get_investments':
        getInvestments($pdo);
        break;
    
    case 'get_transactions':
        getTransactions($pdo);
        break;
    
    case 'create_withdrawal':
        createWithdrawal($pdo);
        break;
    
    case 'process_completed_investments':
        processCompletedInvestments($pdo);
        break;
    
    case 'initialize_deposit':
        initializeDeposit($pdo);
        break;
    
    case 'verify_deposit':
        verifyDeposit($pdo);
        break;
    
    case 'get_deposits':
        getDeposits($pdo);
        break;
    
    case 'get_paystack_public_key':
        echo json_encode(['success' => true, 'public_key' => PAYSTACK_PUBLIC_KEY]);
        break;
    
    case 'forgot_password':
        forgotPassword($pdo);
        break;

    case 'verify_reset_token':
        verifyResetToken($pdo);
        break;

    case 'reset_password':
        resetPassword($pdo);
        break;
    
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action', 'received_action' => $action]);
        break;
}

// Register Function
function register($pdo) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($name) || empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        return;
    }
    
    if (strlen($name) < 3) {
        echo json_encode(['success' => false, 'message' => 'Name must be at least 3 characters']);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        return;
    }
    
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
        return;
    }
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Email already registered']);
        return;
    }
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, balance) VALUES (?, ?, ?, 1000.00)");
    
    if ($stmt->execute([$name, $email, $hashedPassword])) {
        echo json_encode(['success' => true, 'message' => 'Registration successful']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
    }
}

// Login Function
function login($pdo) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        return;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        unset($user['password']);
        $_SESSION['user_id'] = $user['id'];
        
        echo json_encode([
            'success' => true, 
            'message' => 'Login successful',
            'user' => $user
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
    }
}

// Get User Data
function getUserData($pdo) {
    $userId = $_POST['user_id'] ?? 0;
    
    $stmt = $pdo->prepare("SELECT id, full_name, email, balance, total_invested, total_withdrawn FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo json_encode(['success' => true, 'user' => $user]);
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
}

// Get Investment Plans
function getPlans($pdo) {
    $stmt = $pdo->query("SELECT * FROM investment_plans WHERE is_active = 1 ORDER BY min_amount ASC");
    $plans = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'plans' => $plans]);
}

// Create Investment
function createInvestment($pdo) {
    $userId = $_POST['user_id'] ?? 0;
    $planId = $_POST['plan_id'] ?? 0;
    $amount = $_POST['amount'] ?? 0;
    $duration = $_POST['duration'] ?? 0;
    
    $stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        return;
    }
    
    if ($user['balance'] < $amount) {
        echo json_encode(['success' => false, 'message' => 'Insufficient balance']);
        return;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM investment_plans WHERE id = ?");
    $stmt->execute([$planId]);
    $plan = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$plan) {
        echo json_encode(['success' => false, 'message' => 'Invalid plan']);
        return;
    }
    
    if ($amount < $plan['min_amount'] || $amount > $plan['max_amount']) {
        echo json_encode(['success' => false, 'message' => 'Amount outside plan range']);
        return;
    }
    
    try {
        $pdo->beginTransaction();
        
        $roiAmount = ($amount * $plan['roi_percentage']) / 100;
        $endDate = date('Y-m-d H:i:s', strtotime("+$duration days"));
        
        $stmt = $pdo->prepare("INSERT INTO user_investments (user_id, plan_id, amount, duration_days, roi_amount, end_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $planId, $amount, $duration, $roiAmount, $endDate]);
        
        $investmentId = $pdo->lastInsertId();
        
        $newBalance = $user['balance'] - $amount;
        $stmt = $pdo->prepare("UPDATE users SET balance = balance - ?, total_invested = total_invested + ? WHERE id = ?");
        $stmt->execute([$amount, $amount, $userId]);
        
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, transaction_type, amount, balance_before, balance_after, description, reference_id) VALUES (?, 'investment', ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $amount, $user['balance'], $newBalance, "Investment in {$plan['plan_name']}", $investmentId]);
        
        $pdo->commit();
        
        echo json_encode(['success' => true, 'message' => 'Investment created successfully']);
        
    } catch(Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Transaction failed: ' . $e->getMessage()]);
    }
}

// Get User Investments
function getInvestments($pdo) {
    $userId = $_POST['user_id'] ?? 0;
    
    $stmt = $pdo->prepare("
        SELECT ui.*, ip.plan_name 
        FROM user_investments ui 
        JOIN investment_plans ip ON ui.plan_id = ip.id 
        WHERE ui.user_id = ? 
        ORDER BY ui.created_at DESC
    ");
    $stmt->execute([$userId]);
    $investments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'investments' => $investments]);
}

// Get Transactions
function getTransactions($pdo) {
    $userId = $_POST['user_id'] ?? 0;
    
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 50");
    $stmt->execute([$userId]);
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'transactions' => $transactions]);
}

// Create Withdrawal Request
function createWithdrawal($pdo) {
    $userId = $_POST['user_id'] ?? 0;
    $amount = $_POST['amount'] ?? 0;
    $method = $_POST['method'] ?? '';
    $details = $_POST['details'] ?? '';
    
    $stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        return;
    }
    
    if ($user['balance'] < $amount) {
        echo json_encode(['success' => false, 'message' => 'Insufficient balance']);
        return;
    }
    
    if ($amount < 10) {
        echo json_encode(['success' => false, 'message' => 'Minimum withdrawal is $10']);
        return;
    }
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO withdrawals (user_id, amount, withdrawal_method, account_details, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->execute([$userId, $amount, $method, $details]);
        
        $withdrawalId = $pdo->lastInsertId();
        
        $newBalance = $user['balance'] - $amount;
        $stmt = $pdo->prepare("UPDATE users SET balance = balance - ?, total_withdrawn = total_withdrawn + ? WHERE id = ?");
        $stmt->execute([$amount, $amount, $userId]);
        
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, transaction_type, amount, balance_before, balance_after, description, reference_id) VALUES (?, 'withdrawal', ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $amount, $user['balance'], $newBalance, "Withdrawal via $method", $withdrawalId]);
        
        $pdo->commit();
        
        echo json_encode(['success' => true, 'message' => 'Withdrawal request submitted']);
        
    } catch(Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Transaction failed: ' . $e->getMessage()]);
    }
}

// Process Completed Investments
function processCompletedInvestments($pdo) {
    $userId = $_POST['user_id'] ?? 0;
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("
            SELECT * FROM user_investments 
            WHERE user_id = ? 
            AND status = 'active' 
            AND end_date <= NOW()
        ");
        $stmt->execute([$userId]);
        $completedInvestments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $processed = 0;
        
        foreach ($completedInvestments as $investment) {
            $stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $totalReturn = $investment['amount'] + $investment['roi_amount'];
            $newBalance = $user['balance'] + $totalReturn;
            
            $stmt = $pdo->prepare("UPDATE user_investments SET status = 'completed', completed_at = NOW() WHERE id = ?");
            $stmt->execute([$investment['id']]);
            
            $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
            $stmt->execute([$totalReturn, $userId]);
            
            $stmt = $pdo->prepare("INSERT INTO transactions (user_id, transaction_type, amount, balance_before, balance_after, description, reference_id) VALUES (?, 'roi_credit', ?, ?, ?, ?, ?)");
            $stmt->execute([
                $userId, 
                $investment['amount'], 
                $user['balance'], 
                $user['balance'] + $investment['amount'], 
                "Principal return from investment #{$investment['id']}", 
                $investment['id']
            ]);
            
            $stmt = $pdo->prepare("INSERT INTO transactions (user_id, transaction_type, amount, balance_before, balance_after, description, reference_id) VALUES (?, 'roi_credit', ?, ?, ?, ?, ?)");
            $stmt->execute([
                $userId, 
                $investment['roi_amount'], 
                $user['balance'] + $investment['amount'], 
                $newBalance, 
                "ROI credit from investment #{$investment['id']}", 
                $investment['id']
            ]);
            
            $processed++;
        }
        
        $pdo->commit();
        
        echo json_encode(['success' => true, 'processed' => $processed]);
        
    } catch(Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Processing failed: ' . $e->getMessage()]);
    }
}

// Initialize Deposit (Paystack)
function initializeDeposit($pdo) {
    $userId = $_POST['user_id'] ?? 0;
    $amount = $_POST['amount'] ?? 0;
    
    if ($amount < 10) {
        echo json_encode(['success' => false, 'message' => 'Minimum deposit is $10']);
        return;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        return;
    }
    
    $reference = 'DEP_' . time() . '_' . $userId;
    $amountInKobo = $amount * 100;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO deposits (user_id, amount, transaction_reference, status) VALUES (?, ?, ?, 'pending')");
        $stmt->execute([$userId, $amount, $reference]);
        
        $url = "https://api.paystack.co/transaction/initialize";
        
        $fields = [
            'email' => $user['email'],
            'amount' => $amountInKobo,
            'reference' => $reference,
            'callback_url' => 'http://' . $_SERVER['HTTP_HOST'] . '/dashboard.html?verify_deposit=true',
            'metadata' => json_encode([
                'user_id' => $userId,
                'full_name' => $user['full_name']
            ])
        ];
        
        $fields_string = http_build_query($fields);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
            "Cache-Control: no-cache",
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $result = curl_exec($ch);
        curl_close($ch);
        
        $response = json_decode($result, true);
        
        if ($response && $response['status'] === true) {
            $stmt = $pdo->prepare("UPDATE deposits SET paystack_reference = ? WHERE transaction_reference = ?");
            $stmt->execute([$response['data']['reference'], $reference]);
            
            echo json_encode([
                'success' => true,
                'authorization_url' => $response['data']['authorization_url'],
                'access_code' => $response['data']['access_code'],
                'reference' => $reference
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to initialize payment']);
        }
        
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

// Verify Deposit (Paystack)
function verifyDeposit($pdo) {
    $reference = $_POST['reference'] ?? '';
    
    if (empty($reference)) {
        echo json_encode(['success' => false, 'message' => 'Reference is required']);
        return;
    }
    
    try {
        $url = "https://api.paystack.co/transaction/verify/" . $reference;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
            "Cache-Control: no-cache",
        ]);
        
        $result = curl_exec($ch);
        curl_close($ch);
        
        $response = json_decode($result, true);
        
        if ($response && $response['status'] === true && $response['data']['status'] === 'success') {
            $stmt = $pdo->prepare("SELECT * FROM deposits WHERE transaction_reference = ? OR paystack_reference = ?");
            $stmt->execute([$reference, $reference]);
            $deposit = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$deposit) {
                echo json_encode(['success' => false, 'message' => 'Deposit record not found']);
                return;
            }
            
            if ($deposit['status'] === 'successful') {
                echo json_encode(['success' => true, 'message' => 'Payment already processed']);
                return;
            }
            
            $pdo->beginTransaction();
            
            $stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
            $stmt->execute([$deposit['user_id']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $amount = $deposit['amount'];
            $newBalance = $user['balance'] + $amount;
            
            $stmt = $pdo->prepare("UPDATE deposits SET status = 'successful', payment_channel = ?, paid_at = NOW() WHERE id = ?");
            $stmt->execute([$response['data']['channel'] ?? 'card', $deposit['id']]);
            
            $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
            $stmt->execute([$amount, $deposit['user_id']]);
            
            $stmt = $pdo->prepare("INSERT INTO transactions (user_id, transaction_type, amount, balance_before, balance_after, description, reference_id, status) VALUES (?, 'deposit', ?, ?, ?, ?, ?, 'completed')");
            $stmt->execute([
                $deposit['user_id'],
                $amount,
                $user['balance'],
                $newBalance,
                "Deposit via Paystack",
                $deposit['id']
            ]);
            
            $pdo->commit();
            
            echo json_encode([
                'success' => true,
                'message' => 'Deposit successful',
                'amount' => $amount,
                'new_balance' => $newBalance
            ]);
        } else {
            $stmt = $pdo->prepare("UPDATE deposits SET status = 'failed' WHERE transaction_reference = ? OR paystack_reference = ?");
            $stmt->execute([$reference, $reference]);
            
            echo json_encode(['success' => false, 'message' => 'Payment verification failed']);
        }
        
    } catch(Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode(['success' => false, 'message' => 'Verification error: ' . $e->getMessage()]);
    }
}

// Get User Deposits
function getDeposits($pdo) {
    $userId = $_POST['user_id'] ?? 0;
    
    $stmt = $pdo->prepare("SELECT * FROM deposits WHERE user_id = ? ORDER BY created_at DESC LIMIT 50");
    $stmt->execute([$userId]);
    $deposits = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'deposits' => $deposits]);
}

// Forgot Password Function
function forgotPassword($pdo) {
    try {
        $email = trim($_POST['email'] ?? '');
        
        if (empty($email)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Email address is required.'
            ]);
            return;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Invalid email format.'
            ]);
            return;
        }
        
        $stmt = $pdo->prepare("SELECT id, full_name, email FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            echo json_encode([
                'success' => true, 
                'message' => 'If an account exists with that email, a password reset link has been sent.'
            ]);
            return;
        }
        
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        $deleteStmt = $pdo->prepare("DELETE FROM password_resets WHERE user_id = ?");
        $deleteStmt->execute([$user['id']]);
        
        $insertStmt = $pdo->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
        $insertStmt->execute([$user['id'], $token, $expiry]);
        
        // UPDATED: Build correct URL with subdirectory
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        
        // Get the current directory path
        $scriptPath = dirname($_SERVER['PHP_SELF']);
        $baseUrl = rtrim($scriptPath, '/include');
        
        $resetLink = "{$protocol}://{$host}{$baseUrl}/reset-password.html?token={$token}";
        
        try {
            $emailSent = Mailer::sendPasswordResetEmail($user['email'], $user['full_name'], $resetLink);
            
            if ($emailSent) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Password reset link has been sent to your email.',
                    'debug_link' => $resetLink // Remove this in production
                ]);
            } else {
                error_log("Password reset email failed for: {$user['email']}");
                echo json_encode([
                    'success' => false,
                    'message' => 'Unable to send email. Please try again later.',
                    'debug_link' => $resetLink // For testing only
                ]);
            }
        } catch (Exception $mailException) {
            error_log("Mailer exception: " . $mailException->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Email service error. Please try again later.'
            ]);
        }
        
    } catch (Exception $e) {
        error_log("Forgot password error: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'An error occurred. Please try again.'
        ]);
    }
}

// Verify Reset Token Function
function verifyResetToken($pdo) {
    $token = $_POST['token'] ?? '';
    
    if (empty($token)) {
        echo json_encode(['success' => false, 'message' => 'Token is required']);
        return;
    }
    
    $stmt = $pdo->prepare("
        SELECT pr.*, u.email, u.full_name 
        FROM password_resets pr 
        JOIN users u ON pr.user_id = u.id 
        WHERE pr.token = ? AND pr.expires_at > NOW() AND pr.used = 0
    ");
    $stmt->execute([$token]);
    $reset = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($reset) {
        echo json_encode(['success' => true, 'message' => 'Token is valid']);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'This reset link is invalid or has expired.'
        ]);
    }
}

// Reset Password Function
function resetPassword($pdo) {
    $token = $_POST['token'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    
    if (empty($token) || empty($newPassword)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        return;
    }
    
    if (strlen($newPassword) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
        return;
    }
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("
            SELECT pr.*, u.email, u.full_name 
            FROM password_resets pr 
            JOIN users u ON pr.user_id = u.id 
            WHERE pr.token = ? AND pr.expires_at > NOW() AND pr.used = 0
        ");
        $stmt->execute([$token]);
        $reset = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$reset) {
            $pdo->rollBack();
            echo json_encode([
                'success' => false,
                'message' => 'This reset link is invalid or has expired.'
            ]);
            return;
        }
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $reset['user_id']]);
        
        $stmt = $pdo->prepare("UPDATE password_resets SET used = 1 WHERE id = ?");
        $stmt->execute([$reset['id']]);
        
        $stmt = $pdo->prepare("DELETE FROM password_resets WHERE user_id = ? AND id != ?");
        $stmt->execute([$reset['user_id'], $reset['id']]);
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Password has been reset successfully! You can now login.'
        ]);
        
    } catch(Exception $e) {
        $pdo->rollBack();
        error_log("Reset password error: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'An error occurred. Please try again.'
        ]);
    }
}
?>
