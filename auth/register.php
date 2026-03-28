<?php
session_start();
require_once '../config/database.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $academic_background = trim($_POST['academic_background'] ?? '');
    $interests = trim($_POST['interests'] ?? '');
    $career_goals = trim($_POST['career_goals'] ?? '');
    $programming_experience = $_POST['programming_experience'] ?? 'beginner';
    $preferred_work_environment = $_POST['preferred_work_environment'] ?? 'office';
    
    // Validation
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }
    
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
    }
    
    if (empty($academic_background)) {
        $errors[] = 'Academic background is required';
    }
    
    if (empty($interests)) {
        $errors[] = 'Interests are required';
    }
    
    // Check if email already exists
    if (empty($errors)) {
        $check_email = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check_email->execute([$email]);
        if ($check_email->rowCount() > 0) {
            $errors[] = 'Email already registered';
        }
    }
    
    // Register user if no errors
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $insert_user = $pdo->prepare("
            INSERT INTO users (name, email, password, academic_background, interests, career_goals, programming_experience, preferred_work_environment) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        if ($insert_user->execute([$name, $email, $hashed_password, $academic_background, $interests, $career_goals, $programming_experience, $preferred_work_environment])) {
            $success = 'Registration successful! You can now login.';
        } else {
            $errors[] = 'Registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Career Path Expert System</title>
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-british-racing-green text-white">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <a href="../index.php" class="text-xl font-bold">Career Path Expert System</a>
                </div>
                <a href="login.php" class="bg-forest-green hover:bg-forest-green-600 px-4 py-2 rounded-lg transition duration-200">
                    Already have an account? Login
                </a>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8 max-w-2xl">
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Student Registration</h1>
                <p class="text-gray-600">Join the Career Path Expert System</p>
            </div>
            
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
                    <a href="login.php" class="font-semibold underline">Click here to login</a>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <!-- Basic Information -->
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" required>
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" required>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                        <input type="password" id="password" name="password" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" required>
                        <p class="text-sm text-gray-500 mt-1">Minimum 6 characters</p>
                    </div>
                    
                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password *</label>
                        <input type="password" id="confirm_password" name="confirm_password" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" required>
                    </div>
                </div>

                <!-- Academic Information -->
                <div>
                    <label for="academic_background" class="block text-sm font-medium text-gray-700 mb-2">Academic Background *</label>
                    <textarea id="academic_background" name="academic_background" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" 
                              placeholder="Describe your educational background, degrees, certifications, etc." required><?php echo htmlspecialchars($_POST['academic_background'] ?? ''); ?></textarea>
                </div>

                <div>
                    <label for="interests" class="block text-sm font-medium text-gray-700 mb-2">Areas of Interest *</label>
                    <textarea id="interests" name="interests" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" 
                              placeholder="E.g., artificial intelligence, web development, mobile development, cybersecurity, data science, etc." required><?php echo htmlspecialchars($_POST['interests'] ?? ''); ?></textarea>
                </div>

                <div>
                    <label for="career_goals" class="block text-sm font-medium text-gray-700 mb-2">Career Goals</label>
                    <textarea id="career_goals" name="career_goals" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" 
                              placeholder="Describe your career aspirations and goals"><?php echo htmlspecialchars($_POST['career_goals'] ?? ''); ?></textarea>
                </div>

                <!-- Preferences -->
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="programming_experience" class="block text-sm font-medium text-gray-700 mb-2">Programming Experience</label>
                        <select id="programming_experience" name="programming_experience" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent">
                            <option value="beginner" <?php echo ($_POST['programming_experience'] ?? '') == 'beginner' ? 'selected' : ''; ?>>Beginner</option>
                            <option value="intermediate" <?php echo ($_POST['programming_experience'] ?? '') == 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                            <option value="advanced" <?php echo ($_POST['programming_experience'] ?? '') == 'advanced' ? 'selected' : ''; ?>>Advanced</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="preferred_work_environment" class="block text-sm font-medium text-gray-700 mb-2">Preferred Work Environment</label>
                        <select id="preferred_work_environment" name="preferred_work_environment" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent">
                            <option value="office" <?php echo ($_POST['preferred_work_environment'] ?? '') == 'office' ? 'selected' : ''; ?>>Office</option>
                            <option value="remote" <?php echo ($_POST['preferred_work_environment'] ?? '') == 'remote' ? 'selected' : ''; ?>>Remote</option>
                            <option value="hybrid" <?php echo ($_POST['preferred_work_environment'] ?? '') == 'hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                            <option value="field" <?php echo ($_POST['preferred_work_environment'] ?? '') == 'field' ? 'selected' : ''; ?>>Field Work</option>
                        </select>
                    </div>
                </div>

                <button type="submit" 
                        class="w-full bg-forest-green hover:bg-forest-green-600 text-white font-semibold py-3 px-4 rounded-lg transition duration-200">
                    Register
                </button>
            </form>
        </div>
    </main>
</body>
</html>
