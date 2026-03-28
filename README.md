# Rule-Based Expert System for Career Path Recommendations

## 📋 Project Overview

A comprehensive rule-based expert system designed to provide personalized career path recommendations for postgraduate students in the Department of Computer Science at Nigerian Defence Academy (NDA). This system employs transparent IF-THEN rule logic to generate explainable career suggestions based on user profiles.

## 🎯 Research Context

This system was developed as part of academic research focusing on intelligent career guidance systems. The research addresses gaps in career counseling services for postgraduate students and demonstrates the effectiveness of rule-based expert systems in educational contexts.

### Research Objectives
1. Design a knowledge base and rule set for career guidance
2. Implement a rule-based expert system for personalized recommendations
3. Evaluate system performance and usability through testing and validation

## 🏗️ System Architecture

### Three-Tier Architecture
```
┌─────────────────────────────────────────┐
│           PRESENTATION LAYER            │
│  Web Interface | Authentication | UI    │
└─────────────────────────────────────────┘
                    │
┌─────────────────────────────────────────┐
│           APPLICATION LAYER             │
│  Rule Engine | Inference | Matching    │
└─────────────────────────────────────────┘
                    │
┌─────────────────────────────────────────┐
│              DATA LAYER                 │
│  MySQL Database | Rules | User Profiles │
└─────────────────────────────────────────┘
```

## 💻 Technology Stack

| Component | Technology | Version |
|-----------|------------|---------|
| **Backend** | PHP | 8.1+ |
| **Database** | MySQL | 8.0+ |
| **Frontend** | HTML5, CSS3, JavaScript | Latest |
| **CSS Framework** | Tailwind CSS | v4+ (Standalone) |
| **Server** | Apache | 2.4+ |
| **Development Environment** | Laragon | Latest |

## 🚀 Features

### Student Features
- ✅ User registration and authentication
- ✅ Profile management with academic background, interests, and preferences
- ✅ AI-powered career recommendations based on rule matching
- ✅ Detailed explanations for each recommendation
- ✅ Match scores for recommendation relevance
- ✅ Recommendation history tracking

### Admin Features
- ✅ Admin dashboard with system statistics
- ✅ Rule management (CRUD operations)
- ✅ User management and oversight
- ✅ System reports and analytics
- ✅ Rule priority and status management

## 🎨 Custom Color Palette

The application uses a custom color scheme:
- **Forest Green**: `#02923D` - Primary actions
- **Rojo**: `#D9241A` - Alerts and warnings  
- **Yellow**: `#F9F50C` - Secondary actions
- **British Racing Green**: `#004026` - Headers and navigation
- **Forest Green 2**: `#039343` - Accents

## 📁 Project Structure

```
rule_base/
├── config/
│   └── database.php          # Database configuration
├── setup/
│   └── install.php           # Database setup script
├── auth/
│   ├── login.php            # User login
│   ├── register.php         # Student registration
│   └── logout.php           # Logout functionality
├── user/
│   ├── dashboard.php        # Student dashboard
│   ├── recommendations.php  # Recommendation engine
│   └── profile.php          # Profile management
├── admin/
│   ├── dashboard.php        # Admin dashboard
│   └── rules.php            # Rule management
└── index.php                # Homepage
```

## 🔧 Installation & Setup

### Prerequisites
- Laragon (or XAMPP/WAMP) running
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Step 1: Project Setup
1. Clone/copy the project to your Laragon `www` directory:
   ```
   c:\laragon\www\rule_base\
   ```

### Step 2: Database Configuration
1. Open `config/database.php`
2. Update database credentials if needed (default Laragon settings are already configured):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'rule_base_system');
   define('DB_USER', 'root');
   define('DB_PASS', ''); // Empty for Laragon
   ```

### Step 3: Database Setup
1. Start Laragon services (Apache & MySQL)
2. Visit: `http://localhost/rule_base/setup/install.php`
3. The script will:
   - Create the database `rule_base_system`
   - Create all necessary tables
   - Insert sample rules
   - Create default admin user

### Step 4: Access the Application
- **Homepage**: `http://localhost/rule_base/`
- **Admin Login**: 
  - Email: `admin@nda.edu.ng`
  - Password: `admin123`

## 📊 Database Schema

### Users Table
- Stores student and admin information
- Includes academic background, interests, preferences
- Password hashing for security

### Rules Table
- Stores IF-THEN rules for career matching
- Configurable conditions and operators
- Priority system for rule ordering
- Active/inactive status management

### Recommendations Table
- Tracks generated recommendations
- Links users to matched rules
- Stores match scores and timestamps

## 🧠 Recommendation Engine

The system uses a sophisticated rule-based engine that:

1. **Analyzes User Profile**: Academic background, interests, programming experience, work preferences
2. **Matches Against Rules**: Uses configurable operators (contains, equals, starts_with, ends_with)
3. **Calculates Scores**: Determines relevance based on keyword matching and rule priority
4. **Generates Explanations**: Provides reasoning for each recommendation
5. **Ranks Results**: Orders recommendations by match score and rule priority

### Rule Operators
- **Contains**: Field contains any of the specified keywords
- **Equals**: Exact match with field value
- **Starts With**: Field starts with specified text
- **Ends With**: Field ends with specified text

## 👨‍💼 Usage Guide

### For Students
1. **Register**: Create account with academic details
2. **Complete Profile**: Add interests, background, preferences
3. **Generate Recommendations**: Run the recommendation engine
4. **Review Results**: View career paths with explanations
5. **Update Profile**: Modify information for better matches

### For Administrators
1. **Login**: Use admin credentials
2. **Manage Rules**: 
   - Add new career rules
   - Edit existing conditions
   - Set priorities and status
   - Delete obsolete rules
3. **Monitor Users**: View registrations and activity
4. **View Reports**: Analyze system usage and trends

## 🔒 Security Features

- Password hashing with PHP's `password_hash()`
- SQL injection prevention with prepared statements
- Session management for authentication
- Input validation and sanitization
- Admin privilege separation

## 📈 Sample Rules

The system comes with pre-configured rules for:
- **AI Research Scientist** - Matches AI/ML interests
- **Full Stack Developer** - Matches web development interests
- **Cybersecurity Specialist** - Matches security interests
- **Data Scientist** - Matches data analysis interests
- **Senior Software Engineer** - Matches advanced programming skills
- **Remote Developer** - Matches remote work preferences

## 🎯 Customization

### Adding New Rules
1. Login as admin
2. Go to "Manage Rules"
3. Fill in the rule form:
   - **Rule Name**: Descriptive identifier
   - **Condition Field**: User profile field to check
   - **Operator**: How to match the condition
   - **Condition Value**: Keywords to match (comma-separated)
   - **Career Recommendation**: Output career title
   - **Description**: Detailed career information
   - **Explanation**: Why this matches the condition
   - **Priority**: 1-10 (higher = more important)

### Modifying Colors
Update the Tailwind configuration in each PHP file to change the color scheme.

## 🔄 Future Enhancements

Potential improvements for future versions:
- [ ] Advanced analytics and reporting
- [ ] Email notifications for recommendations
- [ ] Export recommendations to PDF
- [ ] Integration with job boards
- [ ] Machine learning for improved matching
- [ ] Multi-language support
- [ ] Mobile app version

## 📞 Support

For technical support or questions about the system:
- Review the code comments for implementation details
- Check the database schema for data relationships
- Examine sample rules for pattern examples

## 📄 License

This project is developed for educational purposes at the Nigerian Defence Academy.

---

**Created for**: Nigerian Defence Academy - Faculty of Computer Science  
**Purpose**: Postgraduate student career path guidance  
**Technology**: PHP + MySQL + Tailwind CSS  
**Year**: 2025
