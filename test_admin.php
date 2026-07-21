<?php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "Checking admin user...\n";

try {
    $stmt = $db->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute(['admin']);
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "Admin user found:\n";
        echo "ID: " . $admin['id'] . "\n";
        echo "Username: " . $admin['username'] . "\n";
        echo "Password Hash: " . $admin['password'] . "\n";
        echo "Role: " . $admin['role'] . "\n";
        
        // Test password verification
        $testPassword = 'admin123';
        if (password_verify($testPassword, $admin['password'])) {
            echo "Password 'admin123' VERIFIED successfully!\n";
        } else {
            echo "Password 'admin123' FAILED verification!\n";
            
            // Create new hash for admin123
            $newHash = password_hash('admin123', PASSWORD_DEFAULT);
            echo "New hash for 'admin123': " . $newHash . "\n";
            
            // Update the password
            $updateStmt = $db->prepare("UPDATE admins SET password = ? WHERE username = ?");
            $updateStmt->execute([$newHash, 'admin']);
            echo "Password updated in database!\n";
        }
    } else {
        echo "Admin user NOT found!\n";
        
        // Create admin user
        $password = 'admin123';
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        $insertStmt = $db->prepare("INSERT INTO admins (username, password, role) VALUES (?, ?, 'admin')");
        $insertStmt->execute(['admin', $hash]);
        echo "Admin user created with password 'admin123'\n";
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
?>
