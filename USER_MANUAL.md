# Career Guidance Expert System - User Manual

## Table of Contents
1. [System Overview](#system-overview)
2. [Student User Guide](#student-user-guide)
3. [Administrator Guide](#administrator-guide)
4. [Field Explanations](#field-explanations)
5. [Troubleshooting](#troubleshooting)

---

## System Overview

The **Career Guidance Expert System** is a rule-based application designed to provide personalized career recommendations for postgraduate Computer Science students at the Nigerian Defence Academy (NDA). The system uses intelligent IF-THEN rules to match student profiles with suitable career paths.

### Key Features:
- **Personalized Recommendations**: Based on academic background, interests, and experience
- **Rule-Based Logic**: Transparent and explainable career suggestions
- **24/7 Availability**: Access career guidance anytime
- **Admin Management**: Easy rule creation and system monitoring

---

## Student User Guide

### 1. **Registration Process**

#### Complete Registration with Profile Setup:
1. Visit the system homepage
2. Click **"Register"** button
3. Fill in the registration form with both account and profile information:

#### **Account Information:**
- **Name**: Your full name
- **Email**: Valid email address (will be your username)
- **Password**: Secure password (minimum 8 characters)

#### **Profile Information (Required during registration):**

**Academic Background:**
- Enter your previous degree field (e.g., "Mathematics", "Physics", "Engineering")
- This helps the system understand your foundational knowledge

**Areas of Interest:**
- List your technology interests separated by commas
- Examples: "artificial intelligence, machine learning, web development, mobile apps"
- Be specific - this is crucial for accurate recommendations

**Career Goals:**
- Describe your professional aspirations
- Examples: "I want to work in AI research", "I'm interested in software development for fintech"

**Programming Experience:**
- Select your skill level:
  - **Beginner**: Just starting with programming
  - **Intermediate**: Comfortable with basic programming concepts
  - **Advanced**: Experienced with multiple languages and frameworks

**Preferred Work Environment:**
- Choose your ideal workplace:
  - **Corporate**: Large companies, structured environment
  - **Startup**: Fast-paced, innovative companies
  - **Research**: Academic or R&D institutions
  - **Freelance**: Independent contractor work

4. Click **"Register"** to create your account with complete profile
5. You'll be redirected to the login page with your profile already set up

### 2. **Login Process**
1. Enter your **email** and **password**
2. Click **"Login"**
3. You'll be taken directly to your dashboard with career recommendations available

### 3. **Getting Career Recommendations**

Since your profile is complete from registration, you can immediately:

1. From your dashboard, click **"Get Career Recommendations"**
2. The system processes your profile against all available rules
3. View your personalized career suggestions

#### Understanding Your Results:
Each recommendation includes:
- **Career Title**: The suggested profession
- **Match Score**: Confidence level (0.00 to 1.00)
- **Explanation**: Why this career suits your profile
- **Career Description**: Detailed information about the role

#### Example Recommendation:
```
Career: Machine Learning Engineer
Match Score: 0.92 (92% confidence)
Explanation: Your interest in machine learning and intermediate programming experience make you ideal for ML engineering positions.
Description: Build and deploy ML models in production systems, focusing on scalable algorithms and model optimization.
```

### 4. **Updating Your Profile**

You can update your profile anytime after registration:
1. Go to **"Profile"** section
2. Modify any field as your interests evolve
3. Click **"Update Profile"**
4. Generate new recommendations to see updated results

---

## Administrator Guide

### 1. **Admin Access**

#### Login as Administrator:
1. Use your admin credentials to log in
2. You'll see the **Admin Dashboard** with system statistics

### 2. **Rule Management**

The heart of the expert system is the **"Manage Rules"** section where you can create, edit, and delete career guidance rules.

#### Accessing Rule Management:
1. From Admin Dashboard, click **"Manage Rules"**
2. You'll see a list of all existing rules
3. Use the action buttons to **Create**, **Edit**, or **Delete** rules

### 3. **Creating a New Rule**

Click **"Create New Rule"** and fill in the following fields:

#### **Rule Name** (Required)
- **Purpose**: Descriptive identifier for the rule
- **Format**: Clear, descriptive name
- **Examples**: 
  - "AI Research Scientist Rule"
  - "Mobile Developer - Android Focus"
  - "Cybersecurity Analyst Rule"
- **Best Practice**: Use consistent naming conventions

#### **Condition Field** (Required)
- **Purpose**: Specifies which user profile field to evaluate
- **Available Options**:
  - `academic_background`: User's previous degree field
  - `interests`: User's stated technology interests
  - `career_goals`: User's professional aspirations
  - `programming_experience`: User's skill level
  - `preferred_work_environment`: User's workplace preference

#### **Condition Operator** (Required)
- **Purpose**: Defines how to match the condition value against user data
- **Available Options**:

| Operator | Description | Use Case | Example |
|----------|-------------|----------|---------|
| **equals** | Exact match | Specific degree requirements | academic_background equals "Computer Science" |
| **contains** | Partial match anywhere | Flexible interest matching | interests contains "machine learning" |
| **starts_with** | Beginning match | Prefix matching | career_goals starts_with "I want to work in" |
| **ends_with** | Ending match | Suffix matching | academic_background ends_with "Engineering" |

#### **Condition Value** (Required)
- **Purpose**: The value to match against user data
- **Format**: Text that will be compared using the selected operator
- **Examples**:
  - For interests: "artificial intelligence"
  - For academic_background: "Mathematics"
  - For career_goals: "software development"
- **Case Sensitivity**: The system performs case-insensitive matching

#### **Output Career** (Required)
- **Purpose**: The career recommendation if the rule matches
- **Format**: Clear, professional job title
- **Examples**:
  - "Machine Learning Engineer"
  - "iOS Developer"
  - "Cybersecurity Analyst"
  - "Data Scientist"

#### **Career Description** (Optional but Recommended)
- **Purpose**: Detailed explanation of the career role
- **Content**: Job responsibilities, typical tasks, industry context
- **Example**:
```
Build and deploy ML models in production systems, focusing on scalable algorithms and model optimization. Work with data scientists to implement machine learning solutions in real-world applications.
```

#### **Explanation** (Required)
- **Purpose**: Justifies why this career matches the user's profile
- **Format**: User-friendly explanation linking their profile to the recommendation
- **Examples**:
  - "Your interest in artificial intelligence and strong mathematical background make you suitable for AI research roles."
  - "Your intermediate programming experience and interest in mobile development align well with iOS development positions."

#### **Priority** (Required)
- **Purpose**: Determines rule execution order when multiple rules match
- **Range**: Integer values (typically 1-10)
- **Logic**:
  - **Lower numbers = Higher priority** (executed first)
  - **Priority 1**: Most important rules (exact matches)
  - **Priority 5**: Standard rules (general matches)
  - **Priority 10**: Fallback rules (broad categories)

#### **Rule Status**
- **Active**: Rule is included in recommendation generation
- **Inactive**: Rule is ignored during processing

### 4. **Rule Examples**

#### High Priority Rule (Priority 1):
```
Rule Name: AI Research Scientist - PhD Background
Condition Field: academic_background
Operator: contains
Condition Value: PhD
Output Career: AI Research Scientist
Explanation: Your PhD background provides the research foundation needed for advanced AI research positions.
Priority: 1
```

#### Medium Priority Rule (Priority 5):
```
Rule Name: Web Developer - General Interest
Condition Field: interests
Operator: contains
Condition Value: web development
Output Career: Full Stack Web Developer
Explanation: Your interest in web development makes you suitable for full-stack development roles.
Priority: 5
```

#### Low Priority Rule (Priority 8):
```
Rule Name: Software Engineer - Programming Experience
Condition Field: programming_experience
Operator: equals
Condition Value: advanced
Output Career: Senior Software Engineer
Explanation: Your advanced programming skills qualify you for senior software engineering positions.
Priority: 8
```

### 5. **Rule Testing and Validation**

#### Before Activating a Rule:
1. **Test with Sample Profiles**: Ensure the rule matches expected user types
2. **Check for Conflicts**: Avoid rules that contradict each other
3. **Validate Output**: Ensure career recommendations are appropriate
4. **Set Correct Priority**: Place important rules before general ones

#### Best Practices:
- **Specific before General**: High-priority rules should be more specific
- **Avoid Overlaps**: Don't create rules that always trigger together
- **Regular Review**: Update rules as industry trends change
- **Test Thoroughly**: Validate rules with diverse user profiles

### 6. **User Management**

#### Managing Student Accounts:
1. From Admin Dashboard, click **"Manage Users"**
2. View all registered students
3. Access user profiles and recommendation history
4. Delete user accounts if necessary

#### User Profile Information Available:
- **Personal Details**: Name, email, registration date
- **Academic Background**: Previous degree information
- **Career Preferences**: Interests, goals, experience level
- **Recommendation History**: All career suggestions received

### 7. **System Analytics**

#### Available Reports:
- **User Registration Trends**: Track system adoption
- **Career Category Distribution**: See most recommended careers
- **Rule Usage Statistics**: Identify most/least triggered rules
- **User Activity Patterns**: Monitor system engagement
- **Academic Background Distribution**: Student demographics
- **Rule Effectiveness Analysis**: Performance metrics for each rule

---

## Field Explanations

### **Condition Field Options**

| Field | What It Stores | Example Values | Matching Tips |
|-------|----------------|----------------|---------------|
| `academic_background` | Previous degree field | "Mathematics", "Physics", "Engineering" | Use "contains" for flexibility |
| `interests` | Technology interests (comma-separated) | "machine learning, AI, data science" | Use "contains" to match any interest |
| `career_goals` | Professional aspirations | "I want to work in fintech" | Use "contains" for partial matching |
| `programming_experience` | Skill level | "beginner", "intermediate", "advanced" | Use "equals" for exact level matching |
| `preferred_work_environment` | Workplace preference | "Corporate", "Startup", "Research" | Use "equals" for specific environments |

### **Operator Detailed Explanation**

#### **Contains** (Most Common)
- **Use Case**: When you want to match if a word/phrase appears anywhere in the user's input
- **Example**: User interests = "web development, mobile apps"
- **Rule**: interests contains "mobile" → **MATCHES**
- **Rule**: interests contains "desktop" → **NO MATCH**

#### **Equals** (Exact Match)
- **Use Case**: When you need precise matching
- **Example**: User experience = "intermediate"
- **Rule**: programming_experience equals "intermediate" → **MATCHES**
- **Rule**: programming_experience equals "advanced" → **NO MATCH**

#### **Starts With**
- **Use Case**: Matching sentence beginnings or prefixes
- **Example**: User goals = "I want to become a data scientist"
- **Rule**: career_goals starts_with "I want to become" → **MATCHES**

#### **Ends With**
- **Use Case**: Matching suffixes or sentence endings
- **Example**: User background = "Computer Science Engineering"
- **Rule**: academic_background ends_with "Engineering" → **MATCHES**

### **Priority System**

The priority system ensures that more specific and important rules are evaluated before general ones:

#### **Priority 1-2**: **Critical/Specific Rules**
- PhD requirements
- Specific degree prerequisites
- Advanced skill requirements

#### **Priority 3-5**: **Standard Rules**
- General interest matching
- Common career paths
- Typical skill combinations

#### **Priority 6-8**: **Broad Rules**
- General categories
- Fallback recommendations
- Basic skill matching

#### **Priority 9-10**: **Default Rules**
- Very general recommendations
- Safety net rules
- Broad category matching

### **Match Score Calculation**

The system calculates match scores based on:
- **Rule Priority**: Higher priority rules get higher base scores
- **Match Quality**: How well the condition matches user data
- **Rule Specificity**: More specific rules score higher
- **Profile Completeness**: Complete profiles enable better matching

---

## Troubleshooting

### **Common Student Issues**

#### **No Recommendations Generated**
- **Cause**: Profile too vague or no matching rules
- **Solution**: Update profile with more specific interests and goals
- **Admin Action**: Create broader rules to catch more user profiles

#### **Irrelevant Recommendations**
- **Cause**: Profile information doesn't match available rules effectively
- **Solution**: Refine profile information or contact admin to add relevant rules
- **Admin Action**: Review rule effectiveness and add missing career paths

#### **Low Match Scores**
- **Cause**: Partial matches only, no exact matches found
- **Solution**: Update profile to be more specific about interests and goals
- **Admin Action**: Create more specific rules for common user patterns

#### **Can't Update Profile**
- **Cause**: System error or validation issues
- **Solution**: Contact administrator
- **Admin Action**: Check database integrity and form validation

### **Common Admin Issues**

#### **Rule Not Triggering**
- **Check**: Condition value exactly matches user input patterns
- **Check**: Rule is marked as "Active"
- **Check**: Operator is appropriate for the matching type needed
- **Check**: Priority allows rule to be processed

#### **Too Many Matches for One User**
- **Solution**: Increase specificity in condition values
- **Solution**: Adjust priorities to ensure best matches appear first
- **Solution**: Review rule overlaps and consolidate similar rules

#### **Rule Conflicts**
- **Solution**: Review priority settings
- **Solution**: Make rules more specific to avoid overlaps
- **Solution**: Test rule combinations with sample profiles

#### **Poor Match Quality**
- **Solution**: Review condition operators and values
- **Solution**: Analyze user profile patterns and adjust rules accordingly
- **Solution**: Use analytics to identify underperforming rules

### **System Performance**

#### **Slow Recommendation Generation**
- **Cause**: Too many active rules or complex conditions
- **Solution**: Deactivate unused rules or optimize rule conditions
- **Solution**: Review database performance and indexing

#### **Inaccurate Matches**
- **Cause**: Poor rule design or incorrect operators
- **Solution**: Review and refine rule logic
- **Solution**: Test rules with diverse user profiles

#### **Database Issues**
- **Cause**: Connection problems or data corruption
- **Solution**: Check database connectivity and backup status
- **Solution**: Contact system administrator

---

## Support and Maintenance

### **For Students**
- Contact your system administrator for profile or recommendation issues
- Regularly update your profile as your interests evolve
- Provide feedback on recommendation quality
- Report any system errors or unusual behavior

### **For Administrators**
- Regularly review rule performance using system analytics
- Update rules based on industry trends and student feedback
- Monitor system usage and optimize performance
- Back up rule configurations and user data regularly
- Review user feedback and system logs periodically

### **System Updates**
- **Career Information**: Should be updated quarterly to reflect industry changes
- **Rules**: Should be reviewed semi-annually for effectiveness
- **User Feedback**: Should be incorporated into rule improvements monthly
- **System Maintenance**: Regular database optimization and security updates

### **Data Management**
- **User Privacy**: Ensure student data is handled according to institutional policies
- **Data Backup**: Regular automated backups of all system data
- **Rule Versioning**: Keep track of rule changes and their impact
- **Performance Monitoring**: Regular monitoring of system performance metrics

---

## Quick Reference

### **Student Quick Start**
1. Register with complete profile information
2. Login to access dashboard
3. Click "Get Career Recommendations"
4. Review results and match scores
5. Update profile as needed

### **Admin Quick Actions**
1. **Create Rule**: Admin → Manage Rules → Create New Rule
2. **View Analytics**: Admin → Reports → Select date range
3. **Manage Users**: Admin → Manage Users → View/Edit/Delete
4. **Monitor System**: Admin → Dashboard → Review statistics

### **Common Rule Patterns**
- **Interest Matching**: `interests contains "keyword"`
- **Experience Level**: `programming_experience equals "level"`
- **Academic Background**: `academic_background contains "field"`
- **Career Goals**: `career_goals contains "objective"`

---

This comprehensive guide should help both students and administrators effectively use the Career Guidance Expert System. The rule-based approach ensures transparent, explainable recommendations while providing administrators with powerful tools to customize and improve the system's guidance quality.

For technical support or additional questions, please contact the system administrator.

---

**System Version**: 1.0  
**Last Updated**: August 2025  
**Institution**: Nigerian Defence Academy (NDA)  
**Department**: Computer Science Postgraduate Program
