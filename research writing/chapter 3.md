**CHAPTER THREE (In Progress)**

**RESEARCH METHODOLOGY**

**3.1 Introduction**

This chapter outlines the research methodology adopted for designing and implementing a rule-based expert system for personalized career path recommendations. It describes the current system, identifies its limitations, and presents the design methodology, tools, and technologies selected. Furthermore, it details the functional and non-functional requirements, system diagrams, and database design.

**3.2 Analysis of the Current System**

Currently, most career advisory services are delivered through in-person counselling or generalized online resources. These systems often rely on manual processes, lack personalization, and do not leverage intelligent reasoning mechanisms. Many are static and fail to adapt to individual user profiles, academic backgrounds, or evolving career landscapes.

**3.3 Problems of the Current System**

- Lack of personalization in recommendations.
- Limited availability and accessibility of trained counsellors.
- Absence of transparent and explainable advisory logic.
- No integrated system for postgraduate-level career support.
- Generalized recommendations that do not consider interdisciplinary transitions.

**3.4 Analysis of the Proposed System**

The proposed rule-based expert system will address the shortcomings of the current system by:

- Capturing user data (academic background, interests, goals).
- Matching input against a dynamic rule base stored in a database.
- Generating personalized, explainable career path recommendations.
- Supporting admin management for rule editing and system oversight.
- Providing a user-friendly interface using Tailwind CSS for responsiveness.

**3.5 Methodology Adopted**

The Waterfall Software Development Life Cycle (SDLC) model is adopted due to its structured approach, which suits the clarity and predictability required in rule-based systems.

**3.5.1 Software Development Life Cycle (SDLC)**

- **Requirements Analysis:** Define system goals, actors, and inputs.
- **System Design:** Create use case diagrams, class diagrams, and data models.
- **Implementation:** Develop the application using PHP and MySQL.
- **Testing:** Conduct unit, integration, and user acceptance tests.
- **Deployment:** Install and configure the system on a local server using Laragon.
- **Maintenance:** Future updates via admin panel.

**3.5.2 Tools and Technologies**

- **Programming Language:** PHP (procedural style)
- **Database:** MySQL
- **Web Server Environment:** Laragon
- **Frontend Framework:** Tailwind CSS
- **Development Tool:** VSCode with GitHub Copilot assistance

**3.6 System Requirements**

**3.6.1 Functional Requirements**

- User registration and login
- Admin login and dashboard access
- Input collection: academic background, interests, goals
- Rule evaluation and recommendation generation
- Rule management (admin-only)
- View past recommendations

**3.6.2 Non-Functional Requirements**

- **Usability:** Clean and intuitive UI for students
- **Maintainability:** Modular codebase and editable rule structure
- **Scalability:** Easy to expand with new rules or categories
- **Security:** Password hashing, input validation, access control

**3.6.3 Hardware and Software Requirements**

- **Hardware:** Minimum 4GB RAM, 1.5GHz dual-core processor, 10GB HDD
- **Software:** Windows OS, Laragon, VSCode, MySQL, PHP 8+

**3.7 System Design**

**3.7.1 Use Case Diagram**

Describes the interaction between the system and its users (Admin and Student).

**3.7.2 Activity Diagram**

Illustrates the step-by-step workflow from user login to career recommendation output.

**3.7.3 Class Diagram**

Details the classes such as User, Admin, Rule, Recommendation, and their relationships.

**3.8 Database Design**

The system will utilize MySQL and contain the following tables:

- users (id, name, email, password, role)
- rules (id, condition, recommendation, status)
- recommendations (id, user_id, rule_id, created_at)
- user_inputs (id, user_id, academic_background, interest, goal, timestamp)