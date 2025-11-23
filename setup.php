<?php
/**
 * Setup Script
 * Run this once to generate proper password hash for test user
 * Then update database/social_network_db.sql with the generated hash
 */

$password = 'test123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: test123\n";
echo "Generated Hash: " . $hash . "\n\n";
echo "Update database/social_network_db.sql line 30 with this hash.\n";
echo "Or run this SQL command:\n\n";
echo "UPDATE users SET password = '" . $hash . "' WHERE username = 'testuser';\n";
?>

