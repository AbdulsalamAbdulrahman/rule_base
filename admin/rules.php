<?php
session_start();
require_once '../config/database.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: ../auth/login.php');
    exit();
}

$message = '';
$errors = [];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add_rule') {
        $rule_name = trim($_POST['rule_name'] ?? '');
        $condition_field = $_POST['condition_field'] ?? '';
        $condition_operator = $_POST['condition_operator'] ?? 'contains';
        $condition_value = trim($_POST['condition_value'] ?? '');
        $output_career = trim($_POST['output_career'] ?? '');
        $career_description = trim($_POST['career_description'] ?? '');
        $explanation = trim($_POST['explanation'] ?? '');
        $priority = (int)($_POST['priority'] ?? 1);
        
        // Validation
        if (empty($rule_name)) $errors[] = 'Rule name is required';
        if (empty($condition_field)) $errors[] = 'Condition field is required';
        if (empty($condition_value)) $errors[] = 'Condition value is required';
        if (empty($output_career)) $errors[] = 'Output career is required';
        if (empty($explanation)) $errors[] = 'Explanation is required';
        
        if (empty($errors)) {
            $stmt = $pdo->prepare("
                INSERT INTO rules (rule_name, condition_field, condition_operator, condition_value, output_career, career_description, explanation, priority) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            if ($stmt->execute([$rule_name, $condition_field, $condition_operator, $condition_value, $output_career, $career_description, $explanation, $priority])) {
                $message = 'Rule added successfully!';
            } else {
                $errors[] = 'Failed to add rule';
            }
        }
    }
    
    elseif ($action == 'edit_rule') {
        $rule_id = (int)($_POST['rule_id'] ?? 0);
        $rule_name = trim($_POST['rule_name'] ?? '');
        $condition_field = $_POST['condition_field'] ?? '';
        $condition_operator = $_POST['condition_operator'] ?? 'contains';
        $condition_value = trim($_POST['condition_value'] ?? '');
        $output_career = trim($_POST['output_career'] ?? '');
        $career_description = trim($_POST['career_description'] ?? '');
        $explanation = trim($_POST['explanation'] ?? '');
        $priority = (int)($_POST['priority'] ?? 1);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Validation
        if (empty($rule_name)) $errors[] = 'Rule name is required';
        if (empty($condition_field)) $errors[] = 'Condition field is required';
        if (empty($condition_value)) $errors[] = 'Condition value is required';
        if (empty($output_career)) $errors[] = 'Output career is required';
        if (empty($explanation)) $errors[] = 'Explanation is required';
        
        if (empty($errors)) {
            $stmt = $pdo->prepare("
                UPDATE rules 
                SET rule_name = ?, condition_field = ?, condition_operator = ?, condition_value = ?, 
                    output_career = ?, career_description = ?, explanation = ?, priority = ?, is_active = ?, 
                    updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?
            ");
            if ($stmt->execute([$rule_name, $condition_field, $condition_operator, $condition_value, $output_career, $career_description, $explanation, $priority, $is_active, $rule_id])) {
                $message = 'Rule updated successfully!';
            } else {
                $errors[] = 'Failed to update rule';
            }
        }
    }
    
    elseif ($action == 'delete_rule') {
        $rule_id = (int)($_POST['rule_id'] ?? 0);
        if ($rule_id > 0) {
            $stmt = $pdo->prepare("DELETE FROM rules WHERE id = ?");
            if ($stmt->execute([$rule_id])) {
                $message = 'Rule deleted successfully!';
            } else {
                $errors[] = 'Failed to delete rule';
            }
        }
    }
    
    elseif ($action == 'toggle_status') {
        $rule_id = (int)($_POST['rule_id'] ?? 0);
        if ($rule_id > 0) {
            $stmt = $pdo->prepare("UPDATE rules SET is_active = NOT is_active WHERE id = ?");
            if ($stmt->execute([$rule_id])) {
                $message = 'Rule status updated successfully!';
            } else {
                $errors[] = 'Failed to update rule status';
            }
        }
    }
}

// Get rules with pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

$search = trim($_GET['search'] ?? '');
$filter = $_GET['filter'] ?? 'all';

$where_clause = "WHERE 1=1";
$params = [];

if (!empty($search)) {
    $where_clause .= " AND (rule_name LIKE ? OR output_career LIKE ? OR condition_value LIKE ?)";
    $search_term = "%$search%";
    $params = array_merge($params, [$search_term, $search_term, $search_term]);
}

if ($filter == 'active') {
    $where_clause .= " AND is_active = 1";
} elseif ($filter == 'inactive') {
    $where_clause .= " AND is_active = 0";
}

// Get total count
$count_stmt = $pdo->prepare("SELECT COUNT(*) FROM rules $where_clause");
$count_stmt->execute($params);
$total_rules = $count_stmt->fetchColumn();
$total_pages = ceil($total_rules / $per_page);

// Get rules
$rules_stmt = $pdo->prepare("
    SELECT * FROM rules 
    $where_clause 
    ORDER BY priority DESC, created_at DESC 
    LIMIT ? OFFSET ?
");
$rules_stmt->execute(array_merge($params, [$per_page, $offset]));
$rules = $rules_stmt->fetchAll();

// Get rule being edited
$edit_rule = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_stmt = $pdo->prepare("SELECT * FROM rules WHERE id = ?");
    $edit_stmt->execute([$edit_id]);
    $edit_rule = $edit_stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rules - Admin Dashboard</title>
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-british-racing-green text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div>
                        <h1 class="text-xl font-bold">Rule Management</h1>
                        <p class="text-gray-300 text-sm">Manage career recommendation rules</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="dashboard.php" class="bg-forest-green hover:bg-forest-green-600 px-4 py-2 rounded-lg transition duration-200">Dashboard</a>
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
                <a href="rules.php" class="py-4 px-2 border-b-2 border-forest-green text-forest-green font-medium">Manage Rules</a>
                <a href="users.php" class="py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Manage Users</a>
                <a href="reports.php" class="py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">Reports</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        <!-- Messages -->
        <?php if ($message): ?>
            <div class="bg-forest-green-100 border border-forest-green-400 text-forest-green-700 px-4 py-3 rounded mb-6">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="bg-rojo-100 border border-rojo-400 text-rojo-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Add/Edit Rule Form -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">
                <?php echo $edit_rule ? 'Edit Rule' : 'Add New Rule'; ?>
            </h2>
            
            <form method="POST" class="space-y-6">
                <input type="hidden" name="action" value="<?php echo $edit_rule ? 'edit_rule' : 'add_rule'; ?>">
                <?php if ($edit_rule): ?>
                    <input type="hidden" name="rule_id" value="<?php echo $edit_rule['id']; ?>">
                <?php endif; ?>
                
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="rule_name" class="block text-sm font-medium text-gray-700 mb-2">Rule Name *</label>
                        <input type="text" id="rule_name" name="rule_name" 
                               value="<?php echo htmlspecialchars($edit_rule['rule_name'] ?? ''); ?>" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" required>
                    </div>
                    
                    <div>
                        <label for="output_career" class="block text-sm font-medium text-gray-700 mb-2">Career Recommendation *</label>
                        <input type="text" id="output_career" name="output_career" 
                               value="<?php echo htmlspecialchars($edit_rule['output_career'] ?? ''); ?>" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" required>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label for="condition_field" class="block text-sm font-medium text-gray-700 mb-2">Condition Field *</label>
                        <select id="condition_field" name="condition_field" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" required>
                            <option value="">Select Field</option>
                            <option value="interests" <?php echo ($edit_rule['condition_field'] ?? '') == 'interests' ? 'selected' : ''; ?>>Interests</option>
                            <option value="academic_background" <?php echo ($edit_rule['condition_field'] ?? '') == 'academic_background' ? 'selected' : ''; ?>>Academic Background</option>
                            <option value="career_goals" <?php echo ($edit_rule['condition_field'] ?? '') == 'career_goals' ? 'selected' : ''; ?>>Career Goals</option>
                            <option value="programming_experience" <?php echo ($edit_rule['condition_field'] ?? '') == 'programming_experience' ? 'selected' : ''; ?>>Programming Experience</option>
                            <option value="preferred_work_environment" <?php echo ($edit_rule['condition_field'] ?? '') == 'preferred_work_environment' ? 'selected' : ''; ?>>Work Environment</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="condition_operator" class="block text-sm font-medium text-gray-700 mb-2">Operator</label>
                        <select id="condition_operator" name="condition_operator" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent">
                            <option value="contains" <?php echo ($edit_rule['condition_operator'] ?? '') == 'contains' ? 'selected' : ''; ?>>Contains</option>
                            <option value="equals" <?php echo ($edit_rule['condition_operator'] ?? '') == 'equals' ? 'selected' : ''; ?>>Equals</option>
                            <option value="starts_with" <?php echo ($edit_rule['condition_operator'] ?? '') == 'starts_with' ? 'selected' : ''; ?>>Starts With</option>
                            <option value="ends_with" <?php echo ($edit_rule['condition_operator'] ?? '') == 'ends_with' ? 'selected' : ''; ?>>Ends With</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="priority" class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                        <input type="number" id="priority" name="priority" min="1" max="10" 
                               value="<?php echo $edit_rule['priority'] ?? 1; ?>" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">1-10, higher = more important</p>
                    </div>
                </div>

                <div>
                    <label for="condition_value" class="block text-sm font-medium text-gray-700 mb-2">Condition Value *</label>
                    <input type="text" id="condition_value" name="condition_value" 
                           value="<?php echo htmlspecialchars($edit_rule['condition_value'] ?? ''); ?>" 
                           placeholder="e.g., artificial intelligence,machine learning,AI,ML" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" required>
                    <p class="text-xs text-gray-500 mt-1">For multiple values, separate with commas</p>
                </div>

                <div>
                    <label for="career_description" class="block text-sm font-medium text-gray-700 mb-2">Career Description</label>
                    <textarea id="career_description" name="career_description" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" 
                              placeholder="Detailed description of the career path"><?php echo htmlspecialchars($edit_rule['career_description'] ?? ''); ?></textarea>
                </div>

                <div>
                    <label for="explanation" class="block text-sm font-medium text-gray-700 mb-2">Explanation *</label>
                    <textarea id="explanation" name="explanation" rows="2" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent" 
                              placeholder="Explain why this career matches the condition" required><?php echo htmlspecialchars($edit_rule['explanation'] ?? ''); ?></textarea>
                </div>

                <?php if ($edit_rule): ?>
                <div class="flex items-center">
                    <input type="checkbox" id="is_active" name="is_active" <?php echo $edit_rule['is_active'] ? 'checked' : ''; ?> 
                           class="h-4 w-4 text-forest-green focus:ring-forest-green border-gray-300 rounded">
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">Active Rule</label>
                </div>
                <?php endif; ?>

                <div class="flex justify-between items-center">
                    <?php if ($edit_rule): ?>
                        <a href="rules.php" class="text-gray-600 hover:text-gray-800">Cancel Edit</a>
                    <?php else: ?>
                        <div></div>
                    <?php endif; ?>
                    
                    <button type="submit" 
                            class="bg-forest-green hover:bg-forest-green-600 text-white font-semibold py-2 px-6 rounded-lg transition duration-200">
                        <?php echo $edit_rule ? 'Update Rule' : 'Add Rule'; ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Search and Filter -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <form method="GET" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-64">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search Rules</label>
                    <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search by name, career, or condition..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent">
                </div>
                
                <div>
                    <label for="filter" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="filter" name="filter" 
                            class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-forest-green focus:border-transparent">
                        <option value="all" <?php echo $filter == 'all' ? 'selected' : ''; ?>>All Rules</option>
                        <option value="active" <?php echo $filter == 'active' ? 'selected' : ''; ?>>Active Only</option>
                        <option value="inactive" <?php echo $filter == 'inactive' ? 'selected' : ''; ?>>Inactive Only</option>
                    </select>
                </div>
                
                <button type="submit" class="bg-forest-green hover:bg-forest-green-600 text-white px-4 py-2 rounded-lg transition duration-200">
                    Search
                </button>
                
                <a href="rules.php" class="text-gray-600 hover:text-gray-800 px-4 py-2">Clear</a>
            </form>
        </div>

        <!-- Rules List -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-800">
                    Rules (<?php echo $total_rules; ?> total)
                </h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rule</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Condition</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Career</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Priority</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (!empty($rules)): ?>
                            <?php foreach ($rules as $rule): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($rule['rule_name']); ?></div>
                                        <div class="text-sm text-gray-500"><?php echo htmlspecialchars($rule['explanation']); ?></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">
                                        <span class="font-medium"><?php echo htmlspecialchars($rule['condition_field']); ?></span>
                                        <span class="text-gray-500"><?php echo htmlspecialchars($rule['condition_operator']); ?></span>
                                    </div>
                                    <div class="text-sm text-gray-500 truncate max-w-xs">
                                        "<?php echo htmlspecialchars($rule['condition_value']); ?>"
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($rule['output_career']); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-forest-green-100 text-forest-green">
                                        <?php echo $rule['priority']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full <?php echo $rule['is_active'] ? 'bg-forest-green-100 text-forest-green' : 'bg-gray-100 text-gray-800'; ?>">
                                        <?php echo $rule['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium space-x-2">
                                    <a href="rules.php?edit=<?php echo $rule['id']; ?>" 
                                       class="text-forest-green hover:text-forest-green-600">Edit</a>
                                    
                                    <form method="POST" class="inline" onsubmit="return confirm('Toggle rule status?')">
                                        <input type="hidden" name="action" value="toggle_status">
                                        <input type="hidden" name="rule_id" value="<?php echo $rule['id']; ?>">
                                        <button type="submit" class="text-yellow-600 hover:text-yellow-800">
                                            <?php echo $rule['is_active'] ? 'Disable' : 'Enable'; ?>
                                        </button>
                                    </form>
                                    
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this rule?')">
                                        <input type="hidden" name="action" value="delete_rule">
                                        <input type="hidden" name="rule_id" value="<?php echo $rule['id']; ?>">
                                        <button type="submit" class="text-rojo hover:text-rojo-600">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    No rules found. Create your first rule above.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing <?php echo (($page - 1) * $per_page) + 1; ?> to <?php echo min($page * $per_page, $total_rules); ?> of <?php echo $total_rules; ?> rules
                </div>
                <div class="flex space-x-2">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&filter=<?php echo urlencode($filter); ?>" 
                           class="px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Previous</a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&filter=<?php echo urlencode($filter); ?>" 
                           class="px-3 py-2 border rounded-lg text-sm <?php echo $i == $page ? 'bg-forest-green text-white border-forest-green' : 'border-gray-300 hover:bg-gray-50'; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&filter=<?php echo urlencode($filter); ?>" 
                           class="px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Next</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
