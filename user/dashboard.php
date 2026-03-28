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

// Get user's recommendations
$recommendations_stmt = $pdo->prepare("
    SELECT r.*, ru.rule_name, ru.career_description, ru.explanation 
    FROM recommendations r 
    JOIN rules ru ON r.rule_id = ru.id 
    WHERE r.user_id = ? 
    ORDER BY r.match_score DESC, r.created_at DESC
");
$recommendations_stmt->execute([$_SESSION['user_id']]);
$recommendations = $recommendations_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Career Path Expert System</title>
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-british-racing-green text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div>
                        <h1 class="text-xl font-bold">Career Path Expert System</h1>
                        <p class="text-gray-300 text-sm">Student Dashboard</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                    <a href="profile.php" class="bg-forest-green hover:bg-forest-green-600 px-4 py-2 rounded-lg transition duration-200">Profile</a>
                    <a href="../auth/logout.php" class="bg-rojo hover:bg-rojo-600 px-4 py-2 rounded-lg transition duration-200">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8">
        <!-- Quick Actions -->
        <div class="grid md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-forest-green rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800">Get Recommendations</h3>
                </div>
                <p class="text-gray-600 mb-4">Generate personalized career recommendations based on your profile</p>
                <a href="recommendations.php" class="bg-forest-green hover:bg-forest-green-600 text-white px-4 py-2 rounded-lg inline-block transition duration-200">
                    Generate Now
                </a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-yellow rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800">Update Profile</h3>
                </div>
                <p class="text-gray-600 mb-4">Keep your information current to get better recommendations</p>
                <a href="profile.php" class="bg-yellow hover:bg-yellow-600 text-black px-4 py-2 rounded-lg inline-block transition duration-200">
                    Edit Profile
                </a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-rojo rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800">View History</h3>
                </div>
                <p class="text-gray-600 mb-4">Review your past career recommendations and progress</p>
                <span class="text-gray-500 text-sm"><?php echo count($recommendations); ?> recommendations</span>
            </div>
        </div>

        <!-- Profile Summary -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Your Profile Summary</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Academic Background</h3>
                    <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($user['academic_background'] ?: 'Not provided'); ?></p>
                    
                    <h3 class="font-semibold text-gray-700 mb-2">Programming Experience</h3>
                    <span class="inline-block bg-forest-green-100 text-forest-green px-3 py-1 rounded-full text-sm font-medium">
                        <?php echo ucfirst($user['programming_experience']); ?>
                    </span>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Areas of Interest</h3>
                    <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($user['interests'] ?: 'Not provided'); ?></p>
                    
                    <h3 class="font-semibold text-gray-700 mb-2">Preferred Work Environment</h3>
                    <span class="inline-block bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-medium">
                        <?php echo ucfirst(str_replace('_', ' ', $user['preferred_work_environment'])); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Recent Recommendations -->
        <?php if (!empty($recommendations)): ?>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Your Career Recommendations</h2>
            <div class="space-y-4">
                <?php foreach (array_slice($recommendations, 0, 3) as $rec): ?>
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($rec['career_recommendation']); ?></h3>
                        <span class="bg-forest-green-100 text-forest-green px-2 py-1 rounded text-sm font-medium">
                            <?php echo round($rec['match_score'] * 100); ?>% match
                        </span>
                    </div>
                    <p class="text-gray-600 mb-2"><?php echo htmlspecialchars($rec['career_description']); ?></p>
                    <p class="text-sm text-gray-500"><strong>Why this matches:</strong> <?php echo htmlspecialchars($rec['explanation']); ?></p>
                    <p class="text-xs text-gray-400 mt-2">Generated on <?php echo date('M j, Y', strtotime($rec['created_at'])); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (count($recommendations) > 3): ?>
            <div class="mt-4 text-center">
                <a href="recommendations.php" class="text-forest-green hover:text-forest-green-600 font-medium">
                    View all <?php echo count($recommendations); ?> recommendations →
                </a>
            </div>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">No Recommendations Yet</h3>
            <p class="text-gray-600 mb-4">Generate your first career recommendations by clicking the button below.</p>
            <a href="recommendations.php" class="bg-forest-green hover:bg-forest-green-600 text-white px-6 py-2 rounded-lg inline-block transition duration-200">
                Get My Recommendations
            </a>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>
