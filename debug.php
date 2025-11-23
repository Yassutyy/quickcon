<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
echo "<h1>🧪 Debug Test</h1>";
echo "<p>PHP is working!</p>";
echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";

// Check if main files exist
$files = ['index.php', 'includes/db.php', 'includes/config.php'];
foreach($files as $file) {
    echo "<p>" . ($file_exists($file) ? "✅" : "❌") . " $file</p>";
}
?>
