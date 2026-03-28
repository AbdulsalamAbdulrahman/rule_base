<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: ../auth/login.php');
    exit();
}

// Get user ID from URL
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$user_id) {
    header('Location: users.php?error=invalid_user');
    exit;
}

try {
    // Start transaction
    $pdo->beginTransaction();
    
    // Check if user exists and is not an admin
    $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ? AND is_admin = 0");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        $pdo->rollback();
        header('Location: users.php?error=user_not_found');
        exit;
    }
    
    // Delete user's recommendations first (foreign key constraint)
    $stmt = $pdo->prepare("DELETE FROM recommendations WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $recommendations_deleted = $stmt->rowCount();
    
    // Delete the user
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user_deleted = $stmt->rowCount();
    
    // Commit transaction
    $pdo->commit();
    
    if ($user_deleted > 0) {
        $success_message = "User '{$user['name']}' and {$recommendations_deleted} recommendations deleted successfully.";
        header('Location: users.php?success=' . urlencode($success_message));
    } else {
        header('Location: users.php?error=delete_failed');
    }
    
} catch (PDOException $e) {
    $pdo->rollback();
    error_log("Delete user error: " . $e->getMessage());
    header('Location: users.php?error=database_error');
}

exit;
?>
