<?php
session_start();
require_once '../config/database.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: ../auth/login.php');
    exit();
}

// Get date range from request
$date_range = isset($_GET['range']) ? $_GET['range'] : '30';
$start_date = date('Y-m-d', strtotime("-{$date_range} days"));

// Get system statistics
$stats = [];

// Total users
$stats['total_users'] = $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin = 0")->fetchColumn();

// Active users (all users are considered active since there's no is_active column)
$stats['active_users'] = $stats['total_users'];

// Total rules
$stats['total_rules'] = $pdo->query("SELECT COUNT(*) FROM rules WHERE is_active = 1")->fetchColumn();

// Total recommendations
$stats['total_recommendations'] = $pdo->query("SELECT COUNT(*) FROM recommendations")->fetchColumn();

// New users in date range
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE created_at >= ? AND is_admin = 0");
$stmt->execute([$start_date]);
$stats['new_users'] = $stmt->fetchColumn();

// Recommendations in date range
$stmt = $pdo->prepare("SELECT COUNT(*) FROM recommendations WHERE created_at >= ?");
$stmt->execute([$start_date]);
$stats['recent_recommendations'] = $stmt->fetchColumn();

// Most popular career recommendations
$popular_careers = $pdo->prepare("
    SELECT r.career_recommendation, COUNT(*) as count,
           AVG(r.match_score) as avg_confidence,
           MAX(ru.career_description) as career_description
    FROM recommendations r
    LEFT JOIN rules ru ON r.career_recommendation = ru.output_career
    WHERE r.created_at >= ?
    GROUP BY r.career_recommendation 
    ORDER BY count DESC 
    LIMIT 10
");
$popular_careers->execute([$start_date]);
$career_stats = $popular_careers->fetchAll();

// User registration trends (last 30 days)
$registration_trends = $pdo->prepare("
    SELECT DATE(created_at) as date, COUNT(*) as count
    FROM users 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) AND is_admin = 0
    GROUP BY DATE(created_at)
    ORDER BY date ASC
");
$registration_trends->execute();
$trends_data = $registration_trends->fetchAll();

// Academic background distribution
$academic_backgrounds = $pdo->query("
    SELECT 
        COALESCE(academic_background, 'Not Specified') as background, 
        COUNT(*) as count 
    FROM users 
    WHERE is_admin = 0 
    GROUP BY academic_background 
    ORDER BY count DESC
")->fetchAll();

// Rule effectiveness (rules that generate most recommendations)
$rule_effectiveness = $pdo->prepare("
    SELECT ru.rule_name, ru.output_career, COUNT(r.id) as usage_count,
           AVG(r.match_score) as avg_confidence
    FROM rules ru
    LEFT JOIN recommendations r ON ru.output_career = r.career_recommendation
    WHERE r.created_at >= ? OR r.created_at IS NULL
    GROUP BY ru.id
    ORDER BY usage_count DESC, avg_confidence DESC
    LIMIT 15
");
$rule_effectiveness->execute([$start_date]);
$rule_stats = $rule_effectiveness->fetchAll();

// User engagement metrics
$engagement_metrics = $pdo->query("
    SELECT 
        COUNT(DISTINCT u.id) as users_with_recommendations,
        AVG(rec_count.count) as avg_recommendations_per_user,
        MAX(rec_count.count) as max_recommendations_per_user
    FROM users u
    INNER JOIN (
        SELECT user_id, COUNT(*) as count
        FROM recommendations
        GROUP BY user_id
    ) rec_count ON u.id = rec_count.user_id
    WHERE u.is_admin = 0
")->fetch();

// Career category distribution
$category_distribution = $pdo->query("
    SELECT 
        CASE 
            WHEN career_recommendation IN ('AI Research Scientist', 'Machine Learning Engineer', 'Computer Vision Engineer', 'Data Scientist') THEN 'AI & Data Science'
            WHEN career_recommendation LIKE '%Mobile%' OR career_recommendation LIKE '%Android%' OR career_recommendation LIKE '%iOS%' THEN 'Mobile Development'
            WHEN career_recommendation LIKE '%Web%' THEN 'Web Development'
            WHEN career_recommendation LIKE '%Software%' THEN 'Software Engineering'
            WHEN career_recommendation LIKE '%UI%' OR career_recommendation LIKE '%UX%' OR career_recommendation LIKE '%Designer%' THEN 'UI/UX Design'
            WHEN career_recommendation LIKE '%Product%' THEN 'Product Management'
            WHEN career_recommendation LIKE '%Cybersecurity%' THEN 'Cybersecurity'
            ELSE 'Other'
        END as category,
        COUNT(*) as count
    FROM recommendations r
    GROUP BY category
    ORDER BY count DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Reports - Career Path Expert System</title>
    <link href="../assets/css/style.css" rel="stylesheet">
    <script src="../assets/js/chart.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-primary text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div>
                        <h1 class="text-xl font-bold">System Reports</h1>
                        <p class="text-gray-300 text-sm">Analytics and Insights Dashboard</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <!-- <a href="../index.php" class="bg-secondary hover:bg-warning px-4 py-2 rounded-lg transition duration-200 text-black font-semibold">View Site</a> -->
                    <a href="../auth/logout.php" class="bg-danger hover:bg-red-600 px-4 py-2 rounded-lg transition duration-200">Logout</a>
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
                <a href="users.php" class="py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Manage Users</a>
                <a href="reports.php" class="py-4 px-2 border-b-2 border-primary text-primary font-medium">Reports</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        <!-- Page Header with Date Range Selector -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">System Analytics</h2>
                <p class="text-gray-600 mt-1">Comprehensive insights into system performance and usage</p>
            </div>
            
            <div class="mt-4 md:mt-0">
                <form method="GET" class="flex items-center space-x-2">
                    <label for="range" class="text-sm font-medium text-gray-700">Date Range:</label>
                    <select name="range" id="range" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="7" <?php echo $date_range == '7' ? 'selected' : ''; ?>>Last 7 days</option>
                        <option value="30" <?php echo $date_range == '30' ? 'selected' : ''; ?>>Last 30 days</option>
                        <option value="90" <?php echo $date_range == '90' ? 'selected' : ''; ?>>Last 90 days</option>
                        <option value="365" <?php echo $date_range == '365' ? 'selected' : ''; ?>>Last year</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Users</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['total_users']); ?></p>
                        <p class="text-xs text-green-600">+<?php echo $stats['new_users']; ?> in last <?php echo $date_range; ?> days</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Recommendations</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['total_recommendations']); ?></p>
                        <p class="text-xs text-green-600">+<?php echo $stats['recent_recommendations']; ?> in last <?php echo $date_range; ?> days</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-warning rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Active Rules</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['total_rules']); ?></p>
                        <p class="text-xs text-gray-500">Career guidance rules</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-danger rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Engagement Rate</p>
                        <p class="text-2xl font-bold text-gray-900">
                            <?php 
                            $engagement_rate = $stats['total_users'] > 0 ? round(($engagement_metrics['users_with_recommendations'] ?? 0) / $stats['total_users'] * 100) : 0;
                            echo $engagement_rate; 
                            ?>%
                        </p>
                        <p class="text-xs text-gray-500">Users with recommendations</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Analytics -->
        <div class="grid lg:grid-cols-2 gap-8 mb-8">
            <!-- Career Category Distribution -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Career Category Distribution</h3>
                <div class="h-64">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>

            <!-- User Registration Trends -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">User Registration Trends (Last 30 Days)</h3>
                <div class="h-64">
                    <canvas id="trendsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Detailed Tables -->
        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Popular Career Recommendations -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Most Popular Career Paths</h3>
                <div class="space-y-3">
                    <?php if (!empty($career_stats)): ?>
                        <?php foreach ($career_stats as $index => $career): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center text-sm font-bold mr-3">
                                    <?php echo $index + 1; ?>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900"><?php echo htmlspecialchars($career['career_recommendation'] ?? 'N/A'); ?></p>
                                    <p class="text-sm text-gray-600"><?php echo $career['count']; ?> recommendations</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo round($career['avg_confidence'] * 100); ?>% avg
                                </div>
                                <div class="text-xs text-gray-500">confidence</div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">No recommendation data available</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Academic Background Distribution -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Academic Backgrounds</h3>
                <div class="space-y-3">
                    <?php if (!empty($academic_backgrounds)): ?>
                        <?php foreach ($academic_backgrounds as $background): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-secondary rounded-full mr-3"></div>
                                <p class="font-medium text-gray-900"><?php echo htmlspecialchars($background['background']); ?></p>
                            </div>
                            <span class="bg-primary text-white px-3 py-1 rounded-full text-sm">
                                <?php echo $background['count']; ?> users
                            </span>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">No academic background data available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Rule Effectiveness Table -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Rule Effectiveness Analysis</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rule Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Career Output</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usage Count</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avg Confidence</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Effectiveness</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (!empty($rule_stats)): ?>
                            <?php foreach ($rule_stats as $rule): ?>
                            <tr>
                                <td class="px-4 py-4 text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($rule['rule_name']); ?>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900">
                                    <?php echo htmlspecialchars($rule['output_career']); ?>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900">
                                    <?php echo $rule['usage_count'] ?? 0; ?>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900">
                                    <?php echo $rule['avg_confidence'] ? round($rule['avg_confidence'] * 100) . '%' : 'N/A'; ?>
                                </td>
                                <td class="px-4 py-4">
                                    <?php 
                                    $usage = $rule['usage_count'] ?? 0;
                                    $confidence = $rule['avg_confidence'] ?? 0;
                                    if ($usage > 5 && $confidence > 0.8): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">High</span>
                                    <?php elseif ($usage > 2 && $confidence > 0.6): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Medium</span>
                                    <?php elseif ($usage > 0): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Low</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Unused</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-gray-500">No rule data available</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        // Wait for DOM to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing charts...');
            
            // Check if Chart.js is loaded
            if (typeof Chart === 'undefined') {
                console.error('Chart.js is not loaded!');
                return;
            }
            
            console.log('Chart.js loaded successfully');
            
            // Career Category Distribution Chart
            const categoryCtx = document.getElementById('categoryChart');
            if (!categoryCtx) {
                console.error('Category chart canvas not found!');
                return;
            }
            
            const categoryData = <?php echo json_encode($category_distribution); ?>;
            console.log('Category data:', categoryData);
            
            new Chart(categoryCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: categoryData.map(item => item.category),
                    datasets: [{
                        data: categoryData.map(item => item.count),
                        backgroundColor: [
                            '#02923D', '#F9F50C', '#D9241A', '#004026', 
                            '#3B82F6', '#8B5CF6', '#10B981', '#F59E0B'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right'
                        }
                    }
                }
            });

            // Registration Trends Chart
            const trendsCtx = document.getElementById('trendsChart');
            if (!trendsCtx) {
                console.error('Trends chart canvas not found!');
                return;
            }
            
            const trendsData = <?php echo json_encode($trends_data); ?>;
            console.log('Trends data:', trendsData);
            
            new Chart(trendsCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: trendsData.map(item => {
                        const date = new Date(item.date);
                        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                    }),
                    datasets: [{
                        label: 'New Users',
                        data: trendsData.map(item => item.count),
                        borderColor: '#02923D',
                        backgroundColor: 'rgba(2, 146, 61, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
            
            console.log('Charts initialized successfully');
        });
    </script>
</body>
</html>
