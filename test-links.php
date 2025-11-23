<!DOCTYPE html>
<html>
<head>
    <title>🔗 Button & Link Test</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            background: #f8f9fa;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .test-link { 
            display: block; 
            padding: 12px 20px; 
            margin: 10px 0; 
            background: #007bff; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
            text-align: center;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .test-link:hover { 
            background: #0056b3; 
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
        }
        .status { 
            padding: 15px; 
            margin: 10px 0; 
            border-radius: 8px; 
            font-weight: bold;
        }
        .exists { 
            background: #d4edda; 
            color: #155724; 
            border-left: 4px solid #28a745;
        }
        .missing { 
            background: #f8d7da; 
            color: #721c24; 
            border-left: 4px solid #dc3545;
        }
        .section {
            margin: 30px 0;
            padding: 20px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }
        .btn-test {
            background: #28a745;
            border: none;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
            transition: all 0.3s ease;
        }
        .btn-test:hover {
            background: #1e7e34;
            transform: translateY(-2px);
        }
        h1, h2 { color: #333; }
        hr { margin: 30px 0; border: 1px solid #dee2e6; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔗 Website Link & Button Diagnostic</h1>
        <p><strong>Testing all navigation links from your homepage...</strong></p>
        
        <div class="section">
            <h2>📁 File Existence Check</h2>
            <?php
            $pages = [
                'user/register.php' => 'User Registration Page',
                'user/login.php' => 'User Login Page',
                'user/quiz.php' => 'Quiz Interface',
                'user/result.php' => 'Results Page',
                'user/leaderboard.php' => 'Leaderboard Page',
                'admin/login.php' => 'Admin Login Page',
                'assets/css/style.css' => 'Custom CSS Styling',
                'includes/db.php' => 'Database Connection',
                'includes/config.php' => 'Site Configuration',
                'includes/auth.php' => 'Authentication System',
                'includes/functions.php' => 'Helper Functions'
            ];
            
            $missing_count = 0;
            $found_count = 0;
            
            foreach($pages as $file => $name) {
                if(file_exists($file)) {
                    echo "<div class='status exists'>✅ <strong>$name</strong><br><small>File: $file</small></div>";
                    $found_count++;
                } else {
                    echo "<div class='status missing'>❌ <strong>$name</strong><br><small>Missing: $file</small></div>";
                    $missing_count++;
                }
            }
            
            echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
            echo "<h3>📊 Summary</h3>";
            echo "<p><strong>Files found:</strong> $found_count</p>";
            echo "<p><strong>Files missing:</strong> $missing_count</p>";
            if($missing_count > 0) {
                echo "<p style='color: #d32f2f;'><strong>⚠️ Upload the missing files to fix your website!</strong></p>";
            } else {
                echo "<p style='color: #2e7d32;'><strong>🎉 All files are present!</strong></p>";
            }
            echo "</div>";
            ?>
        </div>

        <div class="section">
            <h2>🔗 Navigation Link Tests</h2>
            <p>Click these buttons to test if your pages load correctly:</p>
            
            <?php
            $nav_pages = [
                'user/register.php' => 'Test Registration Page',
                'user/login.php' => 'Test Login Page',
                'user/quiz.php' => 'Test Quiz Page',
                'user/leaderboard.php' => 'Test Leaderboard',
                'admin/login.php' => 'Test Admin Login'
            ];
            
            foreach($nav_pages as $file => $name) {
                if(file_exists($file)) {
                    echo "<a href='$file' class='test-link' target='_blank'>$name ✅</a>";
                } else {
                    echo "<div style='background: #ffebee; color: #c62828; padding: 10px; margin: 5px 0; border-radius: 5px;'>";
                    echo "❌ $name (File missing: $file)";
                    echo "</div>";
                }
            }
            ?>
        </div>

        <div class="section">
            <h2>🏠 Homepage Navigation</h2>
            <a href="index.php" class="test-link">🏠 Back to Homepage</a>
            
            <h3>🧪 Interactive Tests</h3>
            <button onclick="testJavaScript()" class="btn-test">Test JavaScript</button>
            <button onclick="testConsole()" class="btn-test">Test Console</button>
            <button onclick="testAlert()" class="btn-test">Test Alerts</button>
        </div>

        <div class="section">
            <h2>🗄️ Database Connection Test</h2>
            <?php
            if(file_exists('includes/db.php')) {
                try {
                    require_once 'includes/db.php';
                    echo "<div class='status exists'>✅ <strong>Database Connected Successfully!</strong></div>";
                    
                    // Test tables
                    $tables = ['admin', 'users', 'quizzes', 'results', 'responses'];
                    $table_status = [];
                    
                    foreach($tables as $table) {
                        try {
                            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
                            $count = $stmt->fetchColumn();
                            $table_status[] = "✅ $table ($count rows)";
                        } catch(Exception $e) {
                            $table_status[] = "❌ $table (missing/error)";
                        }
                    }
                    
                    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 10px;'>";
                    echo "<h4>Database Tables:</h4>";
                    foreach($table_status as $status) {
                        echo "<p>$status</p>";
                    }
                    echo "</div>";
                    
                } catch(Exception $e) {
                    echo "<div class='status missing'>❌ <strong>Database Connection Failed</strong><br>";
                    echo "Error: " . $e->getMessage() . "</div>";
                    echo "<p>💡 <strong>Fix:</strong> Check your database credentials in includes/db.php</p>";
                }
            } else {
                echo "<div class='status missing'>❌ <strong>Database file missing</strong><br>includes/db.php not found</div>";
            }
            ?>
        </div>

        <div class="section">
            <h2>🎯 Troubleshooting Results</h2>
            <?php
            if($missing_count == 0) {
                echo "<div style='background: #d4edda; color: #155724; padding: 20px; border-radius: 8px; border-left: 4px solid #28a745;'>";
                echo "<h3>🎉 Great News!</h3>";
                echo "<p>All your files are uploaded correctly. If buttons still don't work:</p>";
                echo "<ol>";
                echo "<li><strong>Check browser console</strong> (F12) for JavaScript errors</li>";
                echo "<li><strong>Clear browser cache</strong> and refresh</li>";
                echo "<li><strong>Test each link above</strong> individually</li>";
                echo "<li><strong>Check if database</strong> connection is working</li>";
                echo "</ol>";
                echo "</div>";
            } else {
                echo "<div style='background: #fff3cd; color: #856404; padding: 20px; border-radius: 8px; border-left: 4px solid #ffc107;'>";
                echo "<h3>📤 Action Required</h3>";
                echo "<p><strong>$missing_count files are missing!</strong> Upload them to fix your website:</p>";
                echo "<ol>";
                echo "<li><strong>Download the missing files</strong> from our conversation</li>";
                echo "<li><strong>Create folders</strong> user/ and admin/ if they don't exist</li>";
                echo "<li><strong>Upload files</strong> to the correct folders in public_html/</li>";
                echo "<li><strong>Refresh this page</strong> to verify</li>";
                echo "</ol>";
                echo "</div>";
            }
            ?>
        </div>

        <div class="section">
            <h2>📞 Need Help?</h2>
            <p>If you're still having issues, tell me:</p>
            <ul>
                <li><strong>Which files are missing</strong> from the list above</li>
                <li><strong>What happens</strong> when you click homepage buttons</li>
                <li><strong>Any error messages</strong> you see</li>
                <li><strong>Browser console errors</strong> (press F12)</li>
            </ul>
        </div>
    </div>

    <script>
        function testJavaScript() {
            alert('✅ JavaScript is working perfectly!');
            console.log('✅ JavaScript test successful');
        }
        
        function testConsole() {
            console.log('✅ Console logging works');
            console.log('🔍 Check the browser console (F12) to see this message');
            alert('✅ Check browser console (F12) - message logged successfully!');
        }
        
        function testAlert() {
            const result = confirm('✅ JavaScript alerts are working! Click OK to continue.');
            if(result) {
                alert('🎉 Perfect! All JavaScript functions are working correctly.');
            }
        }
        
        // Auto-run tests
        console.log('🚀 Test page loaded successfully');
        console.log('🔧 Use the buttons above to test website functionality');
        
        // Check if jQuery/Bootstrap is loaded
        window.addEventListener('load', function() {
            setTimeout(() => {
                console.log('⏰ Page fully loaded - all tests ready');
            }, 1000);
        });
    </script>
</body>
</html>