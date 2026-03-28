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
    header('Location: users.php');
    exit;
}

try {
    // Get user details
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND is_admin = 0");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        header('Location: users.php');
        exit;
    }
    
    // Get user's recommendations
    $recommendations = $pdo->prepare("
        SELECT r.*, ru.rule_name, ru.career_description 
        FROM recommendations r
        LEFT JOIN rules ru ON r.career_recommendation = ru.output_career
        WHERE r.user_id = ? 
        ORDER BY r.created_at DESC
    ");
    $recommendations->execute([$user_id]);
    $user_recommendations = $recommendations->fetchAll();
    
    // Get user statistics
    $stats = [];
    $stats['total_recommendations'] = count($user_recommendations);
    $stats['avg_confidence'] = 0;
    $stats['most_recommended'] = '';
    
    if ($user_recommendations) {
        $total_confidence = 0;
        $career_counts = [];
        
        foreach ($user_recommendations as $rec) {
            $total_confidence += $rec['match_score'];
            $career = $rec['career_recommendation'];
            $career_counts[$career] = ($career_counts[$career] ?? 0) + 1;
        }
        
        $stats['avg_confidence'] = $total_confidence / count($user_recommendations);
        $stats['most_recommended'] = array_key_exists(max($career_counts), array_flip($career_counts)) ? 
                                   array_search(max($career_counts), $career_counts) : '';
    }
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - <?php echo htmlspecialchars($user['name']); ?> | Admin Dashboard</title>
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-british-racing-green text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div>
                        <h1 class="text-xl font-bold">Admin Dashboard</h1>
                        <p class="text-gray-300 text-sm">Career Path Expert System Management</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="../auth/logout.php" class="bg-rojo hover:bg-rojo-600 px-4 py-2 rounded-lg transition duration-200">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="container mx-auto px-4">
            <div class="flex space-x-8">
                <a href="dashboard.php" class="py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Dashboard</a>
                <a href="rules.php" class="py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Manage Rules</a>
                <a href="users.php" class="py-4 px-2 border-b-2 border-forest-green text-forest-green font-medium">Manage Users</a>
                <a href="reports.php" class="py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Reports</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Breadcrumb -->
        <div class="flex items-center space-x-2 text-sm text-gray-600 mb-6">
            <a href="dashboard.php" class="hover:text-forest-green">Dashboard</a>
            <span>›</span>
            <a href="users.php" class="hover:text-forest-green">Manage Users</a>
            <span>›</span>
            <span class="text-gray-900">User Profile</span>
        </div>

        <!-- User Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-forest-green text-white rounded-full flex items-center justify-center text-2xl font-bold">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900"><?php echo htmlspecialchars($user['name']); ?></h2>
                        <p class="text-gray-600"><?php echo htmlspecialchars($user['email']); ?></p>
                        <p class="text-sm text-gray-500">
                            Member since <?php echo date('F j, Y', strtotime($user['created_at'])); ?>
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-forest-green-100 text-forest-green">
                        Active User
                    </span>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            <!-- Left Column - User Details -->
            <div class="lg:col-span-1 space-y-6">
                <!-- User Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">User Information</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Academic Background</label>
                            <p class="text-gray-900"><?php echo htmlspecialchars($user['academic_background'] ?: 'Not specified'); ?></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Interests</label>
                            <p class="text-gray-900"><?php echo htmlspecialchars($user['interests'] ?: 'Not specified'); ?></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Career Goals</label>
                            <p class="text-gray-900"><?php echo htmlspecialchars($user['career_goals'] ?: 'Not specified'); ?></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Programming Experience</label>
                            <p class="text-gray-900"><?php echo htmlspecialchars($user['programming_experience'] ?: 'Not specified'); ?></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Preferred Work Environment</label>
                            <p class="text-gray-900"><?php echo htmlspecialchars($user['preferred_work_environment'] ?: 'Not specified'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Statistics Card -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">User Statistics</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Total Recommendations</span>
                            <span class="font-semibold text-forest-green"><?php echo $stats['total_recommendations']; ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Average Confidence</span>
                            <span class="font-semibold text-forest-green">
                                <?php echo $stats['avg_confidence'] ? round($stats['avg_confidence'] * 100) . '%' : 'N/A'; ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Most Recommended Career</span>
                            <span class="font-semibold text-forest-green text-sm">
                                <?php echo $stats['most_recommended'] ? htmlspecialchars($stats['most_recommended']) : 'N/A'; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Recommendations -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800">Recommendation History</h3>
                        <span class="text-sm text-gray-500"><?php echo count($user_recommendations); ?> recommendations</span>
                    </div>

                    <?php if (!empty($user_recommendations)): ?>
                        <div class="space-y-4">
                            <?php foreach ($user_recommendations as $rec): ?>
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900 text-lg">
                                            <?php echo htmlspecialchars($rec['career_recommendation']); ?>
                                        </h4>
                                        <?php if ($rec['career_description']): ?>
                                            <p class="text-gray-600 text-sm mt-1">
                                                <?php echo htmlspecialchars($rec['career_description']); ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-right ml-4">
                                        <div class="text-sm font-medium text-forest-green">
                                            <?php echo round($rec['match_score'] * 100); ?>% match
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            <?php echo date('M j, Y g:i A', strtotime($rec['created_at'])); ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <?php if ($rec['rule_name']): ?>
                                <div class="mt-3 pt-3 border-t border-gray-100">
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-cog mr-2"></i>
                                        <span>Generated by rule: <strong><?php echo htmlspecialchars($rec['rule_name']); ?></strong></span>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <i class="fas fa-chart-line text-4xl text-gray-300 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Recommendations Yet</h3>
                            <p class="text-gray-500">This user hasn't received any career recommendations yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="mt-8 flex justify-center space-x-4">
            <a href="users.php" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition-colors">
                ← Back to Users
            </a>
            <button onclick="if(confirm('Are you sure you want to delete this user and all their data? This action cannot be undone.')) { window.location.href='delete_user.php?id=<?php echo $user['id']; ?>'; }" 
                    class="bg-rojo text-white px-6 py-2 rounded-lg hover:bg-rojo-600 transition-colors">
                Delete User
            </button>
        </div>
    </main>
</body>
</html>
