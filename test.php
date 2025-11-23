<?php
// Test different username combinations
$host = 'localhost';
$database = 'u543055810_quiz_website';
$password = 'YOUR_ACTUAL_PASSWORD';  // Put your real password here

// Try these common username patterns:
$usernames = [
    'u543055810_quiz_user',      // Most likely
    'u543055810_quiz_website',   // What you tried (probably wrong)
    'u543055810_user', 
    "u543055810_quiz_website",
    "u543055810_quiz_user",
    "u543055810_quiz_website",// Alternative
    'u543055810_admin'           // Alternative
];

foreach($usernames as $user) {
    echo "Testing: $user... ";
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$database", $user, $password);
        echo "<span style='color:green'>✅ SUCCESS!</span><br>";
        echo "Use this username: <strong>$user</strong><br><br>";
        break;
    } catch(PDOException $e) {
        echo "<span style='color:red'>❌ Failed</span><br>";
    }
}
?>
