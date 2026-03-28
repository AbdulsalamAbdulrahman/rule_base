**CHAPTER THREE**

**METHODOLOGY**

**3.1 Introduction**

This chapter presents the methodology employed in the design and development of the rule-based expert system for personalized career path recommendations. It covers the system architecture, knowledge representation, rule formulation, implementation approach, and evaluation framework used to achieve the research objectives.

**3.2 Analysis of the Current System**

Currently, career guidance services at the Nigerian Defence Academy are delivered through traditional methods including in-person counselling sessions, generalized online resources, and paper-based assessment tools. The existing framework relies heavily on human counselors who conduct individual sessions with students seeking career direction.

The current system operates through manual counseling sessions, generic career resources via printed materials and basic online portals, and academic advisor consultations where faculty provide informal career advice based on their expertise. This human-dependent process restricts scalability through one-on-one sessions, is time-constrained with limited appointment slots, and features static information that is not regularly updated to reflect evolving industry demands.

**3.3 Problems of the Current System**

The existing career guidance framework reveals several critical limitations:

**Accessibility Issues:** Insufficient number of qualified career counselors, scheduling constraints due to conflicting academic schedules, and geographic limitations for students unable to attend physical sessions.

**Personalization Challenges:** Lack of systematic approach for personalized recommendations, difficulty addressing interdisciplinary needs, and insufficient depth in career exploration.

**Documentation Limitations:** Absence of systematic documentation, limited progress monitoring, and lack of structured feedback mechanisms.

**Resource Constraints:** High operational costs, limited coverage, and no 24/7 access for students outside regular office hours.

**3.4 Analysis of the Proposed System**

The proposed rule-based expert system addresses the identified limitations by introducing an intelligent, scalable, and consistent approach to career recommendations. The system leverages expert knowledge encoded in logical rules to provide personalized guidance to postgraduate students in the Computer Science department.

**Key Features:**
- Rule-based logic for systematic application of expert knowledge through IF-THEN rules
- Personalization through tailored career suggestions based on individual profiles
- Pattern matching algorithms to handle variations in user inputs
- 24/7 availability with web-based access from any device
- Standardized logic ensuring consistent advice quality
- Transparent reasoning with clear explanations for recommendations
- Unlimited concurrent users with reduced operational costs

The system complements rather than replaces existing career guidance services through a hybrid approach where students use the system for initial exploration and follow up with human counselors for detailed discussions.

**3.5 Research Design**

This study adopts Design Science Research Methodology (DSRM) combined with prototype development to create and evaluate a rule-based expert system. The research follows an iterative development approach with requirements analysis, knowledge engineering, system design, implementation, and testing phases.

**3.6 System Architecture**

The proposed expert system follows a three-tier architecture consisting of presentation layer (web-based responsive interface with authentication and dashboard components), application layer (PHP-based inference engine, rule matcher, and recommendation generator), and data layer (MySQL database storing rules, user profiles, and career information).

**PRESENTATION LAYER**

|  |  |  |
| --- | --- | --- |
| User Portal | Admin Portal | Authentication UI |

**APPLICATION LAYER**

|  |  |  |
| --- | --- | --- |
| Inference Engine | Rule Matcher Algorithm | Recommendation Generator |

**DATA LAYER**

|  |  |  |
| --- | --- | --- |
| Knowledge Base (Rules) | User Profile Database | Career Information Database |

**Fig 3.1 System Architecture**

**3.7 Implementation Technologies**

The system utilizes HTML5, CSS3 (Tailwind CSS v4+) and JavaScript for the frontend, PHP 8.x for backend processing, MySQL 8.x for database management, and Apache server (Laragon) for local development environment.

**3.8 Database Schema**

The system employs three core tables for storing IF-THEN rules logic, user profiles for recommendation matching, and recommendations history for tracking user interactions.

**3.9 System Workflow**

The user interaction flow follows a sequential process: user registration/login, profile creation/update, rule matching process, recommendation generation, and results display with explanations.

**3.10 System Design**

The system design phase involves creating detailed architectural blueprints that guide the implementation process. This section presents the key design artifacts including use case diagrams (Figure 3.2), activity diagrams (Figures 3.3-3.5), class diagrams (Figure 3.6), and comprehensive database design (Tables 3.1-3.3) that define the system's structure, behavior, and data organization.

**3.10.1 Use Case Diagram**

The use case diagram illustrates the functional requirements and describes the interaction between the system and its users (Admin and Student) as shown in Figure 3.2. The system supports two primary actor types:

**Primary Actors:**
- **Student User**: Postgraduate students seeking career guidance
- **Administrator**: System administrators managing rules and users

**Student Use Cases:**
- Register/Login to system
- Complete academic profile
- Input interests and career goals
- Generate career recommendations
- View recommendation history

**Administrator Use Cases:**
- Login to admin dashboard
- Manage career guidance rules (CRUD operations)
- View system analytics and reports
- Manage user accounts

**System Boundaries:** The system interacts with external entities including:
- Database server (for data persistence)
- Web browser (for user interface)

[Insert Figure 3.2: Use Case Diagram]

**3.10.2 Activity Diagram**

The activity diagrams (Figures 3.3-3.5) illustrate the step-by-step workflows from user login to career recommendation output, showing the logical flow of activities for different system processes:

**User Registration and Profile Setup Flow:**

Start → User Registration → Account Creation → Login →
Profile Setup → Academic Background Input → Interests Input →
Career Goals Input → Profile Validation → Profile Saved → End

**Career Recommendation Generation Flow:**

Start → User Login → Profile Verification → Rule Engine Activation →
Profile-Rule Matching → Confidence Calculation → Recommendation Ranking →
Results Generation → Explanation Creation → Display Results →
User Feedback Collection → End

**Administrative Rule Management Flow:**

Start → Admin Login → Rule Management Interface →
Rule Creation/Modification → Rule Validation → Database Update →
System Testing → Rule Activation → End

**Decision Points:**
- Profile completeness validation
- Rule matching confidence threshold
- User authentication verification
- Admin privilege verification

[Insert Figure 3.3: Activity Diagram – User Registration Flow]

[Insert Figure 3.4: Activity Diagram - Career Recommendation Generation Flow]

[Insert Figure 3.5: Activity Diagram - Admin Rule Management Flow]

**3.10.3 Class Diagram**

The class diagram (Figure 3.6) details the main classes and their relationships within the system architecture:

[Insert Figure 3.6: Class Diagram]

**3.11 Database Design**

The system utilizes MySQL database with a carefully designed schema to support efficient rule storage, user management, and recommendation tracking. The database contains three core tables as detailed in Tables 3.1-3.3:

**3.11.1 Core Database Tables**

**Table 3.1: Users Table**

Table 3.1 presents the Users Table structure, which stores all user account information and profile data for both students and administrators.

|  |  |  |  |
| --- | --- | --- | --- |
| Field Name | Data Type | Size | Constraints |
| id | INT | 4 bytes | PRIMARY KEY, AUTO_INCREMENT |
| name | VARCHAR | 100 | NOT NULL |
| email | VARCHAR | 100 | UNIQUE, NOT NULL, INDEX idx_email |
| password | VARCHAR | 255 | NOT NULL |
| academic_background | VARCHAR | 100 | NULL allowed |
| interests | TEXT | Variable (up to 65,535) | NULL allowed |
| career_goals | TEXT | Variable (up to 65,535) | NULL allowed |
| programming_experience | ENUM | 'beginner','intermediate','advanced' | NULL allowed |
| preferred_work_environment | VARCHAR | 100 | NULL allowed |
| is_admin | TINYINT | 1 byte | DEFAULT 0, INDEX idx_is_admin |
| created_at | TIMESTAMP | 4 bytes | DEFAULT CURRENT_TIMESTAMP |

**Table 3.2: Rules Table**

Table 3.2 details the Rules Table structure, which contains the expert knowledge encoded as IF-THEN rules for career guidance matching.

|  |  |  |  |
| --- | --- | --- | --- |
| Field Name | Data Type | Size | Constraints |
| id | INT | 4 bytes | PRIMARY KEY, AUTO_INCREMENT |
| rule_name | VARCHAR | 255 | NOT NULL |
| condition_field | VARCHAR | 100 | NOT NULL, INDEX idx_condition_field |
| condition_operator | ENUM | 'equals','contains','starts_with','ends_with' | DEFAULT 'contains' |
| condition_value | TEXT | Variable (up to 65,535) | NOT NULL |
| output_career | VARCHAR | 255 | NOT NULL, INDEX idx_output_career |
| career_description | TEXT | Variable (up to 65,535) | NULL allowed |
| explanation | TEXT | Variable (up to 65,535) | NULL allowed |
| priority | INT | 4 bytes | DEFAULT 1, INDEX idx_priority |
| is_active | TINYINT | 1 byte | DEFAULT 1, INDEX idx_is_active |
| created_at | TIMESTAMP | 4 bytes | DEFAULT CURRENT_TIMESTAMP |
| updated_at | TIMESTAMP | 4 bytes | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP |

**Table 3.3: Recommendations Table**

Table 3.3 shows the Recommendations Table structure, which logs all career recommendations generated for users along with their match scores.

|  |  |  |  |
| --- | --- | --- | --- |
| Field Name | Data Type | Size | Constraints |
| id | INT | 4 bytes | PRIMARY KEY, AUTO_INCREMENT |
| user_id | INT | 4 bytes | NOT NULL, FOREIGN KEY REFERENCES users(id) ON DELETE CASCADE, INDEX idx_user_id |
| rule_id | INT | 4 bytes | NOT NULL, FOREIGN KEY REFERENCES rules(id) ON DELETE CASCADE, INDEX idx_rule_id |
| career_recommendation | VARCHAR | 255 | NOT NULL, INDEX idx_career_recommendation |
| match_score | DECIMAL | 3,2 | NOT NULL |
| created_at | TIMESTAMP | 4 bytes | DEFAULT CURRENT_TIMESTAMP, INDEX idx_created_at |

**3.12 Development Environment**

The system was developed using the following environment:
- **Operating System**: Windows 11
- **Local Server**: Laragon (Apache 2.4, PHP 8.1, MySQL 8.0)
- **Development Tools**: Visual Studio Code, MySQL Workbench
- **Version Control**: Git for source code management
- **CSS Framework**: Tailwind CSS v4+ (standalone)

**3.13 Database Implementation**

The system's knowledge base is stored in a MySQL database comprising three core relational tables as illustrated in Figure 3.1:

```sql
-- Core database structure
Database: rule_base_system
Tables: users (14 fields), rules (12 fields), recommendations (9 fields)
Indexes: Optimized indexes for query performance on user_id, rule_id, and output_career fields
```

**System Statistics:**
- **Career Rules**: Multiple validated rules covering comprehensive career guidance
- **Career Categories**: Major technology and computing areas including:
  - AI & Data Science
  - Mobile Development  
  - Web Development
  - Software Engineering
  - UI/UX Design
  - Product Management
  - Cybersecurity
- **Database Size**: Optimized for efficient storage and retrieval
- **Rule Quality**: Validated and refined through expert review

**Sample Rule Implementation:**

The system implements career guidance rules following a structured format with multiple components as shown in Figure 3.2. Each rule consists of a unique identifier and descriptive name, condition specifications that define the matching criteria (including field name, operator type such as equals, contains, starts_with, or ends_with, and the condition value to match against), and output specifications that include the recommended career path, comprehensive career description, personalized explanation for the recommendation, priority level for ranking, and activation status. Example rules in the system include AI Research Scientist recommendations for students interested in artificial intelligence research, Machine Learning Engineer suggestions for those focused on ML model development and deployment, iOS Developer paths for students interested in mobile application development, and UX Designer recommendations for those interested in user experience and interface design.

[Insert Figure 3.2: Sample Rule Implementation Examples]

**3.14 Rule Engine Implementation**

The core inference engine was implemented in PHP using a RecommendationEngine class with the following key components:

**Rule Matching Algorithm:**

The system employs string-based pattern matching with multiple operators to evaluate rule conditions against user profile data as shown in Figure 3.3:

[Insert Figure 3.3: Rule Matching Algorithm Implementation]

```php
// Rule evaluation with multiple matching operators
private function evaluateRule($rule) {
    $field_value = $this->getUserFieldValue($rule['condition_field']);
    $condition_values = explode(',', strtolower($rule['condition_value']));
    
    switch ($rule['condition_operator']) {
        case 'equals':     // Exact match
        case 'contains':   // Substring match with relevance scoring
        case 'starts_with': // Prefix match
        case 'ends_with':  // Suffix match
    }
    
    return $match_score; // Returns 0.0 to 1.0
}
```

**Relevance Scoring System:**

For partial matches, the system calculates relevance based on word-level matching as illustrated in Figure 3.4:

[Insert Figure 3.4: Relevance Scoring System Implementation]

```php
// Calculate partial match relevance
private function calculateRelevance($field_value, $condition_value) {
    $field_words = explode(' ', $field_value);
    $condition_words = explode(' ', $condition_value);
    
    // Count matching words and calculate relevance ratio
    return min($matches / $total_condition_words, 1.0);
}
```

**3.15 Summary**

This chapter has outlined the comprehensive methodology for developing a rule-based expert system for career path recommendations. The methodology encompasses research design using Design Science Research Methodology with iterative prototype development, three-tier system architecture ensuring separation of concerns and maintainability, implementation technologies utilizing modern web stack with PHP and MySQL, and comprehensive system design including use case, activity, and class diagrams defining system behavior with optimized database schema supporting efficient career guidance operations.

The approach combines established expert system principles with modern web technologies to create a transparent, explainable, and practical solution for career guidance in academic settings. The systematic design methodology ensures the system meets both functional requirements and usability standards while maintaining scalability and maintainability. The next chapter will present the detailed implementation and results of this methodology, demonstrating how these theoretical designs translate into a functional expert system.

**References**

* Russell, S. J., & Norvig, P. (2021). *Artificial Intelligence: A Modern Approach* (4th ed.). Pearson Education.
* Sommerville, I. (2020). *Software Engineering* (10th ed.). Pearson.
