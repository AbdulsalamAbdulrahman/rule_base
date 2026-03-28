<?php
/**
 * Database Setup Script
 * Run this script to create the database and tables for the Rule-Based Expert System
 */

require_once '../config/database.php';

echo "<h1>Setting up Rule-Based Expert System Database</h1>";

try {
    // Create database if it doesn't exist
    $pdo_temp = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo_temp->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color: green;'>✓ Database created/verified successfully</p>";
    
    // Use the database
    $pdo = getDatabaseConnection();
    
    // Create users table
    $sql_users = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        academic_background TEXT,
        interests TEXT,
        career_goals TEXT,
        programming_experience ENUM('beginner', 'intermediate', 'advanced') DEFAULT 'beginner',
        preferred_work_environment ENUM('office', 'remote', 'hybrid', 'field') DEFAULT 'office',
        is_admin BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql_users);
    echo "<p style='color: green;'>✓ Users table created successfully</p>";
    
    // Create rules table
    $sql_rules = "
    CREATE TABLE IF NOT EXISTS rules (
        id INT AUTO_INCREMENT PRIMARY KEY,
        rule_name VARCHAR(255) NOT NULL,
        condition_field VARCHAR(100) NOT NULL,
        condition_operator ENUM('equals', 'contains', 'starts_with', 'ends_with') DEFAULT 'contains',
        condition_value TEXT NOT NULL,
        output_career VARCHAR(255) NOT NULL,
        career_description TEXT,
        explanation TEXT,
        priority INT DEFAULT 1,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql_rules);
    echo "<p style='color: green;'>✓ Rules table created successfully</p>";
    
    // Create recommendations table (to track user recommendations)
    $sql_recommendations = "
    CREATE TABLE IF NOT EXISTS recommendations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        rule_id INT NOT NULL,
        career_recommendation VARCHAR(255) NOT NULL,
        match_score DECIMAL(3,2) DEFAULT 1.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (rule_id) REFERENCES rules(id) ON DELETE CASCADE
    )";
    
    $pdo->exec($sql_recommendations);
    echo "<p style='color: green;'>✓ Recommendations table created successfully</p>";
    
    // Insert default admin user
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $check_admin = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check_admin->execute(['admin@nda.edu.ng']);
    
    if ($check_admin->rowCount() == 0) {
        $insert_admin = $pdo->prepare("
            INSERT INTO users (name, email, password, is_admin) 
            VALUES (?, ?, ?, ?)
        ");
        $insert_admin->execute([
            'System Administrator',
            'admin@nda.edu.ng',
            $admin_password,
            1
        ]);
        echo "<p style='color: green;'>✓ Default admin user created (email: admin@nda.edu.ng, password: admin123)</p>";
    } else {
        echo "<p style='color: blue;'>ℹ Admin user already exists</p>";
    }
    
    // Insert sample rules
    $sample_rules = [
        [
            'rule_name' => 'AI Research Interest',
            'condition_field' => 'interests',
            'condition_operator' => 'contains',
            'condition_value' => 'artificial intelligence,machine learning,AI,ML',
            'output_career' => 'AI Research Scientist',
            'career_description' => 'Focus on developing advanced AI algorithms and conducting research in machine learning, neural networks, and cognitive computing.',
            'explanation' => 'Your interest in AI and machine learning aligns perfectly with research roles in artificial intelligence.',
            'priority' => 5
        ],
        [
            'rule_name' => 'Web Development Interest',
            'condition_field' => 'interests',
            'condition_operator' => 'contains',
            'condition_value' => 'web development,frontend,backend,full stack,javascript,php,html,css',
            'output_career' => 'Full Stack Web Developer',
            'career_description' => 'Design and develop complete web applications using modern frameworks and technologies.',
            'explanation' => 'Your interest in web technologies makes you a great candidate for full-stack development roles.',
            'priority' => 4
        ],
        [
            'rule_name' => 'Mobile Development Interest',
            'condition_field' => 'interests',
            'condition_operator' => 'contains',
            'condition_value' => 'mobile development,ios,android,mobile apps,react native,flutter,swift,kotlin',
            'output_career' => 'Mobile App Developer',
            'career_description' => 'Create native and cross-platform mobile applications for iOS and Android platforms using modern development frameworks.',
            'explanation' => 'Your interest in mobile technologies aligns perfectly with the growing mobile app development industry.',
            'priority' => 4
        ],
        [
            'rule_name' => 'iOS Development Specialization',
            'condition_field' => 'interests',
            'condition_operator' => 'contains',
            'condition_value' => 'ios development,swift,xcode,iphone apps,ipad apps,apple development',
            'output_career' => 'iOS Developer',
            'career_description' => 'Specialize in developing native iOS applications using Swift and Xcode for iPhone and iPad platforms.',
            'explanation' => 'Your specific interest in iOS development makes you ideal for Apple ecosystem development roles.',
            'priority' => 5
        ],
        [
            'rule_name' => 'Android Development Specialization',
            'condition_field' => 'interests',
            'condition_operator' => 'contains',
            'condition_value' => 'android development,kotlin,java,android studio,google play',
            'output_career' => 'Android Developer',
            'career_description' => 'Focus on developing native Android applications using Kotlin/Java and Android Studio for Google Play Store.',
            'explanation' => 'Your interest in Android development aligns with the largest mobile platform globally.',
            'priority' => 5
        ],
        [
            'rule_name' => 'Cross-Platform Mobile Development',
            'condition_field' => 'interests',
            'condition_operator' => 'contains',
            'condition_value' => 'react native,flutter,cross platform,hybrid apps,xamarin',
            'output_career' => 'Cross-Platform Mobile Developer',
            'career_description' => 'Build mobile applications that work on both iOS and Android using frameworks like React Native or Flutter.',
            'explanation' => 'Your interest in cross-platform technologies enables efficient development for multiple mobile platforms.',
            'priority' => 4
        ],
        [
            'rule_name' => 'Cybersecurity Interest',
            'condition_field' => 'interests',
            'condition_operator' => 'contains',
            'condition_value' => 'cybersecurity,security,ethical hacking,penetration testing',
            'output_career' => 'Cybersecurity Specialist',
            'career_description' => 'Protect organizations from cyber threats through security analysis, ethical hacking, and security system design.',
            'explanation' => 'Your interest in cybersecurity aligns with the growing demand for security professionals.',
            'priority' => 5
        ],
        [
            'rule_name' => 'Data Science Interest',
            'condition_field' => 'interests',
            'condition_operator' => 'contains',
            'condition_value' => 'data science,data analysis,statistics,python,r programming',
            'output_career' => 'Data Scientist',
            'career_description' => 'Analyze large datasets to extract insights and build predictive models for business decisions.',
            'explanation' => 'Your interest in data analysis and statistics makes you suitable for data science roles.',
            'priority' => 4
        ],
        [
            'rule_name' => 'Advanced Programming Experience',
            'condition_field' => 'programming_experience',
            'condition_operator' => 'equals',
            'condition_value' => 'advanced',
            'output_career' => 'Senior Software Engineer',
            'career_description' => 'Lead software development teams and architect complex software solutions.',
            'explanation' => 'Your advanced programming skills qualify you for senior engineering positions.',
            'priority' => 3
        ],
        [
            'rule_name' => 'Remote Work Preference',
            'condition_field' => 'preferred_work_environment',
            'condition_operator' => 'equals',
            'condition_value' => 'remote',
            'output_career' => 'Remote Software Developer',
            'career_description' => 'Work remotely for global companies developing software applications and systems.',
            'explanation' => 'Your preference for remote work opens opportunities with distributed teams worldwide.',
            'priority' => 2
        ],
        [
            'rule_name' => 'Mobile Development with Advanced Programming',
            'condition_field' => 'programming_experience',
            'condition_operator' => 'equals',
            'condition_value' => 'advanced',
            'output_career' => 'Senior Mobile Developer',
            'career_description' => 'Lead mobile development teams and architect complex mobile applications with advanced features.',
            'explanation' => 'Your advanced programming skills combined with mobile focus qualify you for senior mobile positions.',
            'priority' => 4
        ],
        [
            'rule_name' => 'Computer Science Background for Mobile',
            'condition_field' => 'academic_background',
            'condition_operator' => 'contains',
            'condition_value' => 'Computer Science',
            'output_career' => 'Mobile Software Engineer',
            'career_description' => 'Apply computer science principles to design and develop efficient mobile applications.',
            'explanation' => 'Your Computer Science background provides the foundation for mobile software engineering roles.',
            'priority' => 3
        ],
        [
            'rule_name' => 'Mobile Game Development',
            'condition_field' => 'interests',
            'condition_operator' => 'contains',
            'condition_value' => 'game development,mobile games,unity,gaming,game design',
            'output_career' => 'Mobile Game Developer',
            'career_description' => 'Create engaging mobile games for iOS and Android platforms using game engines like Unity or native frameworks.',
            'explanation' => 'Your interest in game development combined with mobile focus opens opportunities in the mobile gaming industry.',
            'priority' => 4
        ]
    ];
    
    $insert_rule = $pdo->prepare("
        INSERT INTO rules (rule_name, condition_field, condition_operator, condition_value, output_career, career_description, explanation, priority) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($sample_rules as $rule) {
        $insert_rule->execute([
            $rule['rule_name'],
            $rule['condition_field'],
            $rule['condition_operator'],
            $rule['condition_value'],
            $rule['output_career'],
            $rule['career_description'],
            $rule['explanation'],
            $rule['priority']
        ]);
    }
    
    echo "<p style='color: green;'>✓ Sample rules inserted successfully</p>";
    
    echo "<h2 style='color: green;'>Database setup completed successfully!</h2>";
    echo "<p><strong>Next steps:</strong></p>";
    echo "<ul>";
    echo "<li>Go to <a href='../index.php'>Homepage</a></li>";
    echo "<li>Login as admin: admin@nda.edu.ng / admin123</li>";
    echo "<li>Or register as a new student user</li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
