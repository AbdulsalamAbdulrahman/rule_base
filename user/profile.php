<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in and not admin
if (!isset($_SESSION['user_id']) || (isset($_SESSION['is_admin']) && $_SESSION['is_admin'])) {
    header('Location: ../auth/login.php');
    exit();
}

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: ../auth/logout.php');
    exit();
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $academic_background = trim($_POST['academic_background'] ?? '');
    $interests = trim($_POST['interests'] ?? '');
    $career_goals = trim($_POST['career_goals'] ?? '');
    $programming_experience = $_POST['programming_experience'] ?? 'beginner';
    $preferred_work_environment = $_POST['preferred_work_environment'] ?? 'office';
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    // Check if email is taken by another user
    if (empty($errors)) {
        $check_email = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check_email->execute([$email, $_SESSION['user_id']]);
        if ($check_email->rowCount() > 0) {
            $errors[] = 'Email already taken by another user';
        }
    }
    
    // Password validation (only if changing password)
    if (!empty($current_password) || !empty($new_password) || !empty($confirm_password)) {
        if (empty($current_password)) {
            $errors[] = 'Current password is required to change password';
        } elseif (!password_verify($current_password, $user['password'])) {
            $errors[] = 'Current password is incorrect';
        }
        
        if (empty($new_password)) {
            $errors[] = 'New password is required';
        } elseif (strlen($new_password) < 6) {
            $errors[] = 'New password must be at least 6 characters';
        }
        
        if ($new_password !== $confirm_password) {
            $errors[] = 'New passwords do not match';
        }
    }
    
    // Update profile if no errors
    if (empty($errors)) {
        if (!empty($new_password)) {
            // Update with new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $pdo->prepare("
                UPDATE users 
                SET name = ?, email = ?, password = ?, academic_background = ?, interests = ?, 
                    career_goals = ?, programming_experience = ?, preferred_work_environment = ?, 
                    updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?
            ");
            $update_stmt->execute([
                $name, $email, $hashed_password, $academic_background, $interests, 
                $career_goals, $programming_experience, $preferred_work_environment, 
                $_SESSION['user_id']
            ]);
        } else {
            // Update without changing password
            $update_stmt = $pdo->prepare("
                UPDATE users 
                SET name = ?, email = ?, academic_background = ?, interests = ?, 
                    career_goals = ?, programming_experience = ?, preferred_work_environment = ?, 
                    updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?
            ");
            $update_stmt->execute([
                $name, $email, $academic_background, $interests, 
                $career_goals, $programming_experience, $preferred_work_environment, 
                $_SESSION['user_id']
            ]);
        }
        
        if ($update_stmt->rowCount() > 0) {
            $success = 'Profile updated successfully!';
            $_SESSION['user_name'] = $name; // Update session name
            $_SESSION['user_email'] = $email; // Update session email
            
            // Refresh user data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
        } else {
            $errors[] = 'No changes were made to your profile.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Career Path Expert System</title>
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-british-racing-green text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div>
                        <h1 class="text-xl font-bold">Profile Management</h1>
                        <p class="text-gray-300 text-sm">Update your information</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="dashboard.php" class="bg-forest-green hover:bg-forest-green-600 px-4 py-2 rounded-lg transition duration-200">Dashboard</a>
                    <a href="../auth/logout.php" class="bg-rojo hover:bg-rojo-600 px-4 py-2 rounded-lg transition duration-200">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="bg-white rounded-lg shadow-md p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Update Your Profile</h1>
            
            <?php if (!empty($errors)): ?>
                <div class="bg-rojo-100 border border-rojo-400 text-rojo-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-forest-green-100 border border-forest-green-400 text-forest-green-700 px-4 py-3 rounded mb-6">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <!-- Basic Information -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Basic Information</h2>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" required>
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" required>
                        </div>
                    </div>
                </div>

                <!-- Academic & Career Information -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Academic & Career Information</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="academic_background" class="block text-sm font-medium text-gray-700 mb-2">Academic Background</label>
                            <textarea id="academic_background" name="academic_background" rows="3" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" 
                                      placeholder="Describe your educational background, degrees, certifications, etc."><?php echo htmlspecialchars($user['academic_background']); ?></textarea>
                        </div>

                        <div>
                            <label for="interests" class="block text-sm font-medium text-gray-700 mb-2">Areas of Interest</label>
                            <textarea id="interests" name="interests" rows="3" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" 
                                      placeholder="E.g., artificial intelligence, web development, mobile development, cybersecurity, data science, etc."><?php echo htmlspecialchars($user['interests']); ?></textarea>
                            <p class="text-sm text-gray-500 mt-1">Separate multiple interests with commas. Be specific to get better recommendations.</p>
                        </div>

                        <div>
                            <label for="career_goals" class="block text-sm font-medium text-gray-700 mb-2">Career Goals</label>
                            <textarea id="career_goals" name="career_goals" rows="3" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" 
                                      placeholder="Describe your career aspirations and goals"><?php echo htmlspecialchars($user['career_goals']); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Preferences -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Preferences</h2>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label for="programming_experience" class="block text-sm font-medium text-gray-700 mb-2">Programming Experience</label>
                            <select id="programming_experience" name="programming_experience" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent">
                                <option value="beginner" <?php echo $user['programming_experience'] == 'beginner' ? 'selected' : ''; ?>>Beginner</option>
                                <option value="intermediate" <?php echo $user['programming_experience'] == 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                                <option value="advanced" <?php echo $user['programming_experience'] == 'advanced' ? 'selected' : ''; ?>>Advanced</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="preferred_work_environment" class="block text-sm font-medium text-gray-700 mb-2">Preferred Work Environment</label>
                            <select id="preferred_work_environment" name="preferred_work_environment" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent">
                                <option value="office" <?php echo $user['preferred_work_environment'] == 'office' ? 'selected' : ''; ?>>Office</option>
                                <option value="remote" <?php echo $user['preferred_work_environment'] == 'remote' ? 'selected' : ''; ?>>Remote</option>
                                <option value="hybrid" <?php echo $user['preferred_work_environment'] == 'hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                                <option value="field" <?php echo $user['preferred_work_environment'] == 'field' ? 'selected' : ''; ?>>Field Work</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Password Change (Optional) -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Change Password (Optional)</h2>
                    <p class="text-sm text-gray-600 mb-4">Leave these fields empty if you don't want to change your password.</p>
                    
                    <div class="grid md:grid-cols-3 gap-4">
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                            <input type="password" id="current_password" name="current_password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent">
                        </div>
                        
                        <div>
                            <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                            <input type="password" id="new_password" name="new_password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent">
                            <p class="text-sm text-gray-500 mt-1">Minimum 6 characters</p>
                        </div>
                        
                        <div>
                            <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent">
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-between items-center pt-6">
                    <a href="dashboard.php" class="text-gray-600 hover:text-gray-800 font-medium">
                        ← Back to Dashboard
                    </a>
                    <div class="space-x-4">
                        <button type="button" onclick="window.location.reload()" 
                                class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                            Reset Changes
                        </button>
                        <button type="submit" 
                                class="bg-forest-green hover:bg-forest-green-600 text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                            Update Profile
                        </button>
                    </div>
                </div>
            </form>

            <!-- Profile Stats -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Profile Information</h3>
                <div class="grid md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">Member Since:</span>
                        <span class="font-medium"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></span>
                    </div>
                    <div>
                        <span class="text-gray-600">Last Updated:</span>
                        <span class="font-medium"><?php echo date('M j, Y', strtotime($user['updated_at'])); ?></span>
                    </div>
                    <div>
                        <span class="text-gray-600">Profile Status:</span>
                        <span class="font-medium text-forest-green">Active</span>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
