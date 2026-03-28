<?php
session_start();
require_once '../config/database.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: ../auth/login.php');
    exit();
}

// Get statistics
$stats = [];

// Total users
$user_count = $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin = 0")->fetchColumn();
$stats['total_users'] = $user_count;

// Total rules
$rule_count = $pdo->query("SELECT COUNT(*) FROM rules WHERE is_active = 1")->fetchColumn();
$stats['total_rules'] = $rule_count;

// Total recommendations generated
$recommendation_count = $pdo->query("SELECT COUNT(*) FROM recommendations")->fetchColumn();
$stats['total_recommendations'] = $recommendation_count;

// Recent users (last 7 days)
$recent_users = $pdo->query("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) AND is_admin = 0")->fetchColumn();
$stats['recent_users'] = $recent_users;

// Get recent registrations
$recent_registrations = $pdo->query("
    SELECT name, email, created_at 
    FROM users 
    WHERE is_admin = 0 
    ORDER BY created_at DESC 
    LIMIT 5
")->fetchAll();

// Get most popular career recommendations
$popular_careers = $pdo->query("
    SELECT career_recommendation, COUNT(*) as count 
    FROM recommendations 
    GROUP BY career_recommendation 
    ORDER BY count DESC 
    LIMIT 5
")->fetchAll();

// Get recent recommendations
$recent_recommendations = $pdo->query("
    SELECT r.career_recommendation, r.match_score, r.created_at, u.name as user_name
    FROM recommendations r
    JOIN users u ON r.user_id = u.id
    ORDER BY r.created_at DESC
    LIMIT 10
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Career Path Expert System</title>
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
                    <!-- <a href="../index.php" class="bg-forest-green hover:bg-forest-green-600 px-4 py-2 rounded-lg transition duration-200">View Site</a> -->
                    <a href="../auth/logout.php" class="bg-rojo hover:bg-rojo-600 px-4 py-2 rounded-lg transition duration-200">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="container mx-auto px-4">
            <div class="flex space-x-8">
                <a href="dashboard.php" class="py-4 px-2 border-b-2 border-forest-green text-forest-green font-medium">Dashboard</a>
                <a href="rules.php" class="py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Manage Rules</a>
                <a href="users.php" class="py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Manage Users</a>
                <a href="reports.php" class="py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Reports</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-forest-green-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-forest-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Students</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['total_users']; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Active Rules</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['total_rules']; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-rojo-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-rojo" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Recommendations</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['total_recommendations']; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-british-racing-green-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-british-racing-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">New This Week</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['recent_users']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Recent User Registrations -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Recent Registrations</h2>
                <div class="space-y-3">
                    <?php if (!empty($recent_registrations)): ?>
                        <?php foreach ($recent_registrations as $user): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900"><?php echo htmlspecialchars($user['name']); ?></p>
                                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($user['email']); ?></p>
                            </div>
                            <span class="text-sm text-gray-500"><?php echo date('M j', strtotime($user['created_at'])); ?></span>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">No recent registrations</p>
                    <?php endif; ?>
                </div>
                <div class="mt-4">
                    <a href="users.php" class="text-forest-green hover:text-forest-green-600 font-medium text-sm">
                        View all users →
                    </a>
                </div>
            </div>

            <!-- Popular Career Recommendations -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Popular Career Paths</h2>
                <div class="space-y-3">
                    <?php if (!empty($popular_careers)): ?>
                        <?php foreach ($popular_careers as $career): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <p class="font-medium text-gray-900"><?php echo htmlspecialchars($career['career_recommendation']); ?></p>
                            <span class="bg-forest-green text-white px-2 py-1 rounded-full text-sm">
                                <?php echo $career['count']; ?> users
                            </span>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">No recommendations generated yet</p>
                    <?php endif; ?>
                </div>
                <div class="mt-4">
                    <a href="reports.php" class="text-forest-green hover:text-forest-green-600 font-medium text-sm">
                        View detailed reports →
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Recommendations -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Recent Recommendations</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Career Recommendation</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Match Score</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (!empty($recent_recommendations)): ?>
                            <?php foreach ($recent_recommendations as $rec): ?>
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($rec['user_name']); ?>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($rec['career_recommendation']); ?>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-forest-green-100 text-forest-green">
                                        <?php echo round($rec['match_score'] * 100); ?>%
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo date('M j, Y', strtotime($rec['created_at'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">No recommendations generated yet</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 grid md:grid-cols-3 gap-6">
            <a href="rules.php" class="bg-forest-green hover:bg-forest-green-600 text-white p-6 rounded-lg transition duration-200">
                <div class="flex items-center">
                    <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    <div>
                        <h3 class="font-semibold">Manage Rules</h3>
                        <p class="text-sm opacity-90">Add, edit, or delete career rules</p>
                    </div>
                </div>
            </a>

            <a href="users.php" class="bg-yellow hover:bg-yellow-600 text-black p-6 rounded-lg transition duration-200">
                <div class="flex items-center">
                    <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    <div>
                        <h3 class="font-semibold">Manage Users</h3>
                        <p class="text-sm opacity-90">View and manage student accounts</p>
                    </div>
                </div>
            </a>

            <a href="reports.php" class="bg-rojo hover:bg-rojo-600 text-white p-6 rounded-lg transition duration-200">
                <div class="flex items-center">
                    <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <div>
                        <h3 class="font-semibold">View Reports</h3>
                        <p class="text-sm opacity-90">System analytics and insights</p>
                    </div>
                </div>
            </a>
        </div>
    </main>
</body>
</html>
