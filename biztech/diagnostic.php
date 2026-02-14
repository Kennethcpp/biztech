<?php
/**
 * Diagnostic file to check server configuration and file paths
 * Access this file first to troubleshoot issues
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Diagnostic</title>
    <style>
        body {
            font-family: monospace;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 5px;
            max-width: 800px;
            margin: 0 auto;
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .success {
            color: green;
            font-weight: bold;
        }
        .error {
            color: red;
            font-weight: bold;
        }
        .info {
            background: #e3f2fd;
            padding: 10px;
            margin: 10px 0;
            border-left: 4px solid #2196F3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        td, th {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #667eea;
            color: white;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 System Diagnostic</h1>
        
        <h2>1. PHP Configuration</h2>
        <table>
            <tr>
                <th>Setting</th>
                <th>Value</th>
            </tr>
            <tr>
                <td>PHP Version</td>
                <td><?php echo phpversion(); ?></td>
            </tr>
            <tr>
                <td>Server Software</td>
                <td><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></td>
            </tr>
            <tr>
                <td>Document Root</td>
                <td><?php echo $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown'; ?></td>
            </tr>
            <tr>
                <td>Current Script Path</td>
                <td><?php echo __FILE__; ?></td>
            </tr>
            <tr>
                <td>Current Directory</td>
                <td><?php echo __DIR__; ?></td>
            </tr>
        </table>

        <h2>2. Required Files Check</h2>
        <table>
            <tr>
                <th>File</th>
                <th>Status</th>
                <th>Path</th>
            </tr>
            <?php
            $files_to_check = [
                'login.php',
                'register.php',
                'dashboard.php',
                'config/db.php',
                'include/process.php'
            ];
            
            foreach ($files_to_check as $file) {
                $full_path = __DIR__ . '/' . $file;
                $exists = file_exists($full_path);
                $status = $exists ? '<span class="success">✓ Found</span>' : '<span class="error">✗ Missing</span>';
                echo "<tr>";
                echo "<td>$file</td>";
                echo "<td>$status</td>";
                echo "<td>" . ($exists ? $full_path : 'Not found') . "</td>";
                echo "</tr>";
            }
            ?>
        </table>

        <h2>3. Database Connection Test</h2>
        <?php
        if (file_exists(__DIR__ . '/config/db.php')) {
            try {
                include_once __DIR__ . '/config/db.php';
                if (isset($conn) && $conn->ping()) {
                    echo '<div class="info"><span class="success">✓ Database connected successfully!</span></div>';
                    
                    // Check if users table exists
                    $result = $conn->query("SHOW TABLES LIKE 'users'");
                    if ($result->num_rows > 0) {
                        echo '<div class="info"><span class="success">✓ Users table exists</span></div>';
                        
                        // Count users
                        $count_result = $conn->query("SELECT COUNT(*) as count FROM users");
                        $count = $count_result->fetch_assoc()['count'];
                        echo '<div class="info">Total registered users: ' . $count . '</div>';
                    } else {
                        echo '<div class="info"><span class="error">✗ Users table not found</span><br>Please run database_setup.sql</div>';
                    }
                } else {
                    echo '<div class="info"><span class="error">✗ Database connection failed</span></div>';
                }
            } catch (Exception $e) {
                echo '<div class="info"><span class="error">✗ Database error: ' . htmlspecialchars($e->getMessage()) . '</span></div>';
            }
        } else {
            echo '<div class="info"><span class="error">✗ config/db.php not found</span></div>';
        }
        ?>

        <h2>4. Session Check</h2>
        <?php
        if (session_status() === PHP_SESSION_ACTIVE || session_start()) {
            echo '<div class="info"><span class="success">✓ Sessions are working</span></div>';
        } else {
            echo '<div class="info"><span class="error">✗ Session error</span></div>';
        }
        ?>

        <h2>5. File Permissions</h2>
        <table>
            <tr>
                <th>Directory/File</th>
                <th>Readable</th>
                <th>Writable</th>
            </tr>
            <?php
            $paths = [
                '.' => 'Root Directory',
                'config' => 'Config Directory',
                'include' => 'Include Directory'
            ];
            
            foreach ($paths as $path => $label) {
                $full_path = __DIR__ . '/' . $path;
                if (file_exists($full_path)) {
                    $readable = is_readable($full_path) ? '✓' : '✗';
                    $writable = is_writable($full_path) ? '✓' : '✗';
                    echo "<tr><td>$label</td><td>$readable</td><td>$writable</td></tr>";
                }
            }
            ?>
        </table>

        <h2>6. Quick Actions</h2>
        <div>
            <a href="register.php" class="btn">Go to Register</a>
            <a href="login.php" class="btn">Go to Login</a>
            <a href="dashboard.php" class="btn">Go to Dashboard</a>
        </div>

        <div class="info" style="margin-top: 20px;">
            <strong>💡 Common Issues:</strong><br>
            1. If files are missing, upload them to the correct directory<br>
            2. If database fails, check config/db.php credentials<br>
            3. If 404 errors occur, check your .htaccess or server configuration<br>
            4. Make sure mod_rewrite is enabled if using Apache
        </div>
    </div>
</body>
</html>