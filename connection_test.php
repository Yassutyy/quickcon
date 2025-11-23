<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 20px; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .code { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; padding: 15px; font-family: monospace; white-space: pre-wrap; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .step { background: #f8f9fa; border-left: 4px solid #007bff; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>🔧 Database Connection Troubleshooter</h1>
    
    <?php
    // Suppress errors initially to show our custom messages
    error_reporting(0);
    
    echo "<div class='step'>";
    echo "<h3>Step 1: Configuration File Check</h3>";
    
    // Check for config files
    $config_found = false;
    $config_path = '';
    
    if (file_exists('config.php')) {
        $config_path = 'config.php';
        $config_found = true;
    } elseif (file_exists('includes/config.php')) {
        $config_path = 'includes/config.php';
        $config_found = true;
    }
    
    if ($config_found) {
        echo "<div class='success'>✅ Configuration file found: {$config_path}</div>";
        require_once $config_path;
    } else {
        echo "<div class='error'>❌ Configuration file not found!</div>";
        echo "<div class='warning'>Create a config.php file with your database credentials.</div>";
    }
    echo "</div>";
    
    // Only proceed if config is found
    if ($config_found) {
        echo "<div class='step'>";
        echo "<h3>Step 2: Database Credentials Check</h3>";
        
        $required_constants = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'];
        $all_defined = true;
        
        echo "<table>";
        echo "<tr><th>Credential</th><th>Status</th><th>Value</th></tr>";
        
        foreach ($required_constants as $constant) {
            echo "<tr>";
            echo "<td>{$constant}</td>";
            if (defined($constant)) {
                echo "<td style='color: green;'>✅ Defined</td>";
                $value = constant($constant);
                if ($constant === 'DB_PASS') {
                    echo "<td>" . str_repeat('*', strlen($value)) . "</td>";
                } else {
                    echo "<td>" . htmlspecialchars($value) . "</td>";
                }
            } else {
                echo "<td style='color: red;'>❌ Missing</td>";
                echo "<td>-</td>";
                $all_defined = false;
            }
            echo "</tr>";
        }
        echo "</table>";
        
        if (!$all_defined) {
            echo "<div class='error'>❌ Some database credentials are missing!</div>";
        }
        echo "</div>";
        
        // Test connection if all credentials are present
        if ($all_defined) {
            echo "<div class='step'>";
            echo "<h3>Step 3: Connection Test</h3>";
            
            try {
                echo "<div class='info'>Attempting to connect to database...</div>";
                echo "<strong>Connection Details:</strong><br>";
                echo "• Host: " . DB_HOST . "<br>";
                echo "• Database: " . DB_NAME . "<br>";
                echo "• Username: " . DB_USER . "<br>";
                echo "• Password: " . str_repeat('*', strlen(DB_PASS)) . "<br><br>";
                
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_TIMEOUT => 10
                ];
                
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                
                echo "<div class='success'>✅ <strong>Database connection successful!</strong></div>";
                
                // Get MySQL info
                $stmt = $pdo->query("SELECT VERSION() as version, DATABASE() as db_name");
                $info = $stmt->fetch();
                
                echo "<div class='info'>";
                echo "<strong>Database Information:</strong><br>";
                echo "• MySQL Version: " . $info['version'] . "<br>";
                echo "• Connected Database: " . $info['db_name'] . "<br>";
                echo "</div>";
                
                // Check tables
                echo "<h4>Database Tables Check:</h4>";
                $required_tables = ['users', 'categories', 'quizzes', 'questions', 'results', 'responses', 'admin'];
                
                echo "<table>";
                echo "<tr><th>Table Name</th><th>Status</th><th>Row Count</th></tr>";
                
                foreach ($required_tables as $table) {
                    echo "<tr>";
                    echo "<td>{$table}</td>";
                    
                    try {
                        $stmt = $pdo->query("SHOW TABLES LIKE '{$table}'");
                        if ($stmt->rowCount() > 0) {
                            echo "<td style='color: green;'>✅ Exists</td>";
                            
                            // Get row count
                            try {
                                $stmt = $pdo->query("SELECT COUNT(*) as count FROM {$table}");
                                $count = $stmt->fetch()['count'];
                                echo "<td>{$count} rows</td>";
                            } catch (Exception $e) {
                                echo "<td>Unable to count</td>";
                            }
                        } else {
                            echo "<td style='color: red;'>❌ Missing</td>";
                            echo "<td>-</td>";
                        }
                    } catch (Exception $e) {
                        echo "<td style='color: red;'>❌ Error</td>";
                        echo "<td>" . htmlspecialchars($e->getMessage()) . "</td>";
                    }
                    echo "</tr>";
                }
                echo "</table>";
                
                // Test sample queries
                echo "<h4>Sample Queries Test:</h4>";
                
                $test_queries = [
                    "SELECT COUNT(*) as total FROM users" => "Count users",
                    "SELECT COUNT(*) as total FROM categories" => "Count categories", 
                    "SELECT COUNT(*) as total FROM quizzes" => "Count quizzes"
                ];
                
                foreach ($test_queries as $query => $description) {
                    try {
                        $stmt = $pdo->query($query);
                        $result = $stmt->fetch();
                        echo "<div class='success'>✅ {$description}: " . $result['total'] . "</div>";
                    } catch (Exception $e) {
                        echo "<div class='error'>❌ {$description}: " . htmlspecialchars($e->getMessage()) . "</div>";
                    }
                }
                
            } catch (PDOException $e) {
                echo "<div class='error'>❌ <strong>Connection Failed!</strong></div>";
                echo "<div class='error'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
                
                // Provide specific solutions based on error
                $error_msg = $e->getMessage();
                
                echo "<h4>🔧 Troubleshooting Solutions:</h4>";
                
                if (strpos($error_msg, 'Access denied') !== false) {
                    echo "<div class='warning'>";
                    echo "<strong>Access Denied Error Solutions:</strong><br>";
                    echo "1. Verify username and password in Hostinger database panel<br>";
                    echo "2. Check if database user has proper permissions<br>";
                    echo "3. Make sure user is assigned to the database<br>";
                    echo "4. Try recreating the database user<br>";
                    echo "</div>";
                }
                
                if (strpos($error_msg, 'Unknown database') !== false) {
                    echo "<div class='warning'>";
                    echo "<strong>Unknown Database Error Solutions:</strong><br>";
                    echo "1. Check database name spelling in config.php<br>";
                    echo "2. Verify database exists in Hostinger panel<br>";
                    echo "3. Create the database if it doesn't exist<br>";
                    echo "4. Check database name format (usually u######_name)<br>";
                    echo "</div>";
                }
                
                if (strpos($error_msg, 'Connection refused') !== false || strpos($error_msg, "Can't connect") !== false) {
                    echo "<div class='warning'>";
                    echo "<strong>Connection Refused Error Solutions:</strong><br>";
                    echo "1. Try 'localhost' instead of IP address<br>";
                    echo "2. Try '127.0.0.1' instead of 'localhost'<br>";
                    echo "3. Check if MySQL service is running<br>";
                    echo "4. Contact Hostinger support<br>";
                    echo "</div>";
                }
            }
            echo "</div>";
        }
    }
    
    // Show recommended config.php
    echo "<div class='step'>";
    echo "<h3>Step 4: Recommended Configuration</h3>";
    echo "<p>Create or update your <strong>config.php</strong> file with the following template:</p>";
    echo "<div class='code'>";
    echo htmlspecialchars('<?php
// Hostinger Database Configuration
define("DB_HOST", "localhost");                    // Usually localhost for Hostinger
define("DB_NAME", "u123456789_your_db_name");      // Your actual database name
define("DB_USER", "u123456789_your_username");     // Your actual username  
define("DB_PASS", "YourStrongPassword123!");       // Your actual password

// Application Settings
define("SITE_NAME", "Gov Exam Quiz Portal");
define("SESSION_TIMEOUT", 3600);
define("QUESTIONS_PER_QUIZ", 10);
define("QUIZ_TIME_LIMIT", 600);

// Error Handling
if ($_SERVER["HTTP_HOST"] === "localhost") {
    define("ENVIRONMENT", "development");
    error_reporting(E_ALL);
    ini_set("display_errors", 1);
} else {
    define("ENVIRONMENT", "production");
    error_reporting(0);
    ini_set("display_errors", 0);
}

date_default_timezone_set("Asia/Kolkata");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>');
    echo "</div>";
    echo "</div>";
    
    // Final recommendations
    echo "<div class='step'>";
    echo "<h3>📋 Final Checklist</h3>";
    echo "<ol>";
    echo "<li><strong>Update config.php</strong> with correct Hostinger database credentials</li>";
    echo "<li><strong>Upload database schema</strong> using phpMyAdmin or SQL import</li>";
    echo "<li><strong>Set proper file permissions</strong> (755 for folders, 644 for files)</li>";
    echo "<li><strong>Test connection</strong> by refreshing this page</li>";
    echo "<li><strong>Check error logs</strong> in your hosting panel if issues persist</li>";
    echo "</ol>";
    
    echo "<div class='info'>";
    echo "<strong>💡 Hostinger Pro Tips:</strong><br>";
    echo "• Database credentials are found in: Hosting Panel → Databases → Manage<br>";
    echo "• Use phpMyAdmin to import your SQL schema file<br>";
    echo "• Database names usually start with 'u' followed by numbers<br>";
    echo "• Contact Hostinger support if connection still fails<br>";
    echo "</div>";
    echo "</div>";
    ?>
    
    <div style="text-align: center; margin: 30px 0;">
        <button onclick="location.reload()" style="background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
            🔄 Test Again
        </button>
    </div>
</body>
</html>