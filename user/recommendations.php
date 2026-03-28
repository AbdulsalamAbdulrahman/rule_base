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

// Recommendation Engine
class RecommendationEngine {
    private $pdo;
    private $user;
    
    public function __construct($pdo, $user) {
        $this->pdo = $pdo;
        $this->user = $user;
    }
    
    /**
     * Generate recommendations for the user based on rules
     */
    public function generateRecommendations() {
        // Get all active rules
        $rules_stmt = $this->pdo->prepare("SELECT * FROM rules WHERE is_active = 1 ORDER BY priority DESC");
        $rules_stmt->execute();
        $rules = $rules_stmt->fetchAll();
        
        $matching_rules = [];
        
        foreach ($rules as $rule) {
            $match_score = $this->evaluateRule($rule);
            if ($match_score > 0) {
                $matching_rules[] = [
                    'rule' => $rule,
                    'match_score' => $match_score
                ];
            }
        }
        
        // Sort by match score (highest first)
        usort($matching_rules, function($a, $b) {
            return $b['match_score'] <=> $a['match_score'];
        });
        
        return $matching_rules;
    }
    
    /**
     * Evaluate if a rule matches the user's profile
     */
    private function evaluateRule($rule) {
        $field_value = $this->getUserFieldValue($rule['condition_field']);
        $condition_values = explode(',', strtolower($rule['condition_value']));
        
        if (!$field_value) {
            return 0;
        }
        
        $field_value_lower = strtolower($field_value);
        $match_score = 0;
        
        foreach ($condition_values as $condition_value) {
            $condition_value = trim($condition_value);
            
            switch ($rule['condition_operator']) {
                case 'equals':
                    if ($field_value_lower === $condition_value) {
                        $match_score = 1.0;
                    }
                    break;
                    
                case 'contains':
                    if (strpos($field_value_lower, $condition_value) !== false) {
                        // Calculate partial match based on relevance
                        $relevance = $this->calculateRelevance($field_value_lower, $condition_value);
                        $match_score = max($match_score, $relevance);
                    }
                    break;
                    
                case 'starts_with':
                    if (strpos($field_value_lower, $condition_value) === 0) {
                        $match_score = 1.0;
                    }
                    break;
                    
                case 'ends_with':
                    if (substr($field_value_lower, -strlen($condition_value)) === $condition_value) {
                        $match_score = 1.0;
                    }
                    break;
            }
            
            // If we have a perfect match, no need to check other conditions
            if ($match_score >= 1.0) {
                break;
            }
        }
        
        return $match_score;
    }
    
    /**
     * Get user field value by field name
     */
    private function getUserFieldValue($field_name) {
        switch ($field_name) {
            case 'interests':
                return $this->user['interests'];
            case 'academic_background':
                return $this->user['academic_background'];
            case 'career_goals':
                return $this->user['career_goals'];
            case 'programming_experience':
                return $this->user['programming_experience'];
            case 'preferred_work_environment':
                return $this->user['preferred_work_environment'];
            default:
                return null;
        }
    }
    
    /**
     * Calculate relevance score for partial matches
     */
    private function calculateRelevance($field_value, $condition_value) {
        $field_words = explode(' ', $field_value);
        $condition_words = explode(' ', $condition_value);
        
        $matches = 0;
        $total_condition_words = count($condition_words);
        
        foreach ($condition_words as $condition_word) {
            foreach ($field_words as $field_word) {
                if (strpos($field_word, $condition_word) !== false || strpos($condition_word, $field_word) !== false) {
                    $matches++;
                    break;
                }
            }
        }
        
        // Return a score between 0.1 and 1.0 based on word matches
        return max(0.1, min(1.0, $matches / $total_condition_words));
    }
    
    /**
     * Save recommendations to database
     */
    public function saveRecommendations($matching_rules) {
        // Clear existing recommendations for this user
        $clear_stmt = $this->pdo->prepare("DELETE FROM recommendations WHERE user_id = ?");
        $clear_stmt->execute([$this->user['id']]);
        
        // Insert new recommendations
        $insert_stmt = $this->pdo->prepare("
            INSERT INTO recommendations (user_id, rule_id, career_recommendation, match_score) 
            VALUES (?, ?, ?, ?)
        ");
        
        foreach ($matching_rules as $match) {
            $insert_stmt->execute([
                $this->user['id'],
                $match['rule']['id'],
                $match['rule']['output_career'],
                $match['match_score']
            ]);
        }
    }
}

// Handle form submission
$message = '';
$recommendations = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $engine = new RecommendationEngine($pdo, $user);
    $matching_rules = $engine->generateRecommendations();
    
    if (!empty($matching_rules)) {
        $engine->saveRecommendations($matching_rules);
        $message = 'Recommendations generated successfully!';
        $recommendations = $matching_rules;
    } else {
        $message = 'No matching career paths found. Please update your profile with more detailed information.';
    }
}

// Get existing recommendations
$existing_stmt = $pdo->prepare("
    SELECT r.*, ru.rule_name, ru.career_description, ru.explanation 
    FROM recommendations r 
    JOIN rules ru ON r.rule_id = ru.id 
    WHERE r.user_id = ? 
    ORDER BY r.match_score DESC, r.created_at DESC
");
$existing_stmt->execute([$_SESSION['user_id']]);
$existing_recommendations = $existing_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Recommendations - Career Path Expert System</title>
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-british-racing-green text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div>
                        <h1 class="text-xl font-bold">Career Recommendations</h1>
                        <p class="text-gray-300 text-sm">Discover your perfect career path</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="dashboard.php" class="bg-forest-green hover:bg-forest-green-600 px-4 py-2 rounded-lg transition duration-200">Dashboard</a>
                    <a href="../auth/logout.php" class="bg-rojo hover:bg-rojo-600 px-4 py-2 rounded-lg transition duration-200">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8">
        <!-- Generate Recommendations Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Generate New Recommendations</h2>
            <p class="text-gray-600 mb-6">
                Our expert system will analyze your profile and match you with the most suitable career paths 
                based on your interests, academic background, and preferences.
            </p>
            
            <?php if ($message): ?>
                <div class="<?php echo strpos($message, 'successfully') !== false ? 'bg-forest-green-100 border-forest-green-400 text-forest-green-700' : 'bg-yellow-100 border-yellow-400 text-yellow-700'; ?> border px-4 py-3 rounded mb-6">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="text-center">
                <button type="submit" 
                        class="bg-forest-green hover:bg-forest-green-600 text-white font-semibold py-3 px-8 rounded-lg transition duration-200 inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                    Generate Recommendations
                </button>
            </form>
        </div>

        <!-- Current Profile Summary -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Your Current Profile</h3>
            <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="font-medium text-gray-700">Programming Experience:</span>
                    <span class="ml-2 bg-forest-green-100 text-forest-green px-2 py-1 rounded text-xs">
                        <?php echo ucfirst($user['programming_experience']); ?>
                    </span>
                </div>
                <div>
                    <span class="font-medium text-gray-700">Work Environment:</span>
                    <span class="ml-2 bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">
                        <?php echo ucfirst(str_replace('_', ' ', $user['preferred_work_environment'])); ?>
                    </span>
                </div>
            </div>
            <div class="mt-4">
                <span class="font-medium text-gray-700">Interests:</span>
                <p class="text-gray-600 mt-1"><?php echo htmlspecialchars($user['interests'] ?: 'Not specified'); ?></p>
            </div>
            <div class="mt-2 text-right">
                <a href="profile.php" class="text-forest-green hover:text-forest-green-600 text-sm font-medium">
                    Update Profile →
                </a>
            </div>
        </div>

        <!-- Recommendations Results -->
        <?php if (!empty($existing_recommendations)): ?>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Your Career Recommendations</h2>
            <div class="space-y-6">
                <?php foreach ($existing_recommendations as $rec): ?>
                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition duration-200">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-semibold text-gray-800"><?php echo htmlspecialchars($rec['career_recommendation']); ?></h3>
                        <div class="text-right">
                            <div class="bg-forest-green text-white px-3 py-1 rounded-full text-sm font-medium mb-1">
                                <?php echo round($rec['match_score'] * 100); ?>% Match
                            </div>
                            <div class="text-xs text-gray-500">
                                <?php echo date('M j, Y', strtotime($rec['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-700 mb-2">Career Description</h4>
                        <p class="text-gray-600"><?php echo htmlspecialchars($rec['career_description']); ?></p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-medium text-gray-700 mb-2">Why This Matches You</h4>
                        <p class="text-gray-600"><?php echo htmlspecialchars($rec['explanation']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">No Recommendations Yet</h3>
            <p class="text-gray-600 mb-4">
                Generate your first career recommendations by clicking the "Generate Recommendations" button above.
            </p>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>
