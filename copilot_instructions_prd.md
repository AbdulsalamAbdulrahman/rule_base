# copilot.instruction.md / PRD.md

## 📌 Project Overview
A rule-based expert system web application for personalized career path recommendations. The application is designed to support postgraduate students (with diverse academic backgrounds) in the Faculty of Computer Science at the Nigerian Defence Academy. Users are guided based on academic background, interests, and goals.

The system relies on **IF-THEN rules stored in a database**, not code, allowing administrators to manage and modify rules dynamically via an admin panel.

---

## 🧑‍💼 User Roles
1. **Student (User)**
   - Register and log in
   - Input academic background, interests, aspirations
   - View personalized career recommendations
   - View explanations behind recommendations
   - Update profile

2. **Admin**
   - Login securely
   - Add/edit/delete rules (IF-THEN logic)
   - View all users and their profiles
   - Manage user accounts (view/delete)
   - View system activity logs (optional)

---

## 🧱 Tech Stack
- **Backend**: PHP (No Laravel)
- **Frontend**: Tailwind CSS
- **Database**: MySQL
- **Environment**: Laragon (local)

---

## 🎯 Functional Requirements

### ✅ Authentication
- Secure student registration and login
- Admin login (no registration route for admin)

### ✅ Rule Management
- Rules stored in DB (table: `rules`)
- Each rule contains:
  - Conditions: Academic background, interests, etc.
  - Output: Career recommendation(s)
  - Explanation: Optional text to justify result

### ✅ Career Recommendation Engine
- Parse user profile inputs against rule base
- Match and display best career options
- Show reasoning/explanation (from rule metadata)

### ✅ Admin Panel
- Manage rules (CRUD)
- View all student profiles
- View/delete users
- View feedback logs (optional future feature)

### ✅ Student Dashboard
- Update profile
- View career suggestions
- Leave feedback (optional future feature)

---

## 🧩 Non-Functional Requirements
- Responsive layout using Tailwind CSS
- Minimalist, clean UI design
- Secure password handling (hashed storage)
- Error and success messages displayed via modals or alerts

---

## 📋 Database Tables (Initial Sketch)

### `users`
| id | name | email | password | academic_background | interests | is_admin |
|----|------|-------|----------|----------------------|-----------|----------|

### `rules`
| id | condition_field | condition_value | output_career | explanation |
|----|------------------|------------------|----------------|--------------|

(Condition fields could be normalized later for flexibility.)

---

## 🧠 Business Logic Summary
- Use profile inputs to match against `rules`
- Return matching careers based on field/value match
- Admin can edit/add rules anytime without touching code

---

## 🧪 Development Approach
We will build this system **incrementally** using Copilot in VSCode.

You (Copilot) are expected to:
- Provide **step-by-step codes**
- Ensure use of **Tailwind CSS for UI**
- Comment code where helpful
- Avoid using frameworks like Laravel
- Assume local development with MySQL and PHP (Laragon stack)

---

## ✅ Post-Setup To-Do Checklist (Track Progress)
- [ ] User registration (students only)
- [ ] User login/logout
- [ ] Admin login
- [ ] Dashboard (user)
- [ ] Dashboard (admin)
- [ ] Rule storage (DB design + CRUD)
- [ ] Career recommendation logic (rule matching)
- [ ] Recommendation result page
- [ ] Profile update page (student)
- [ ] Styling with Tailwind CSS
- [ ] Authentication and session security
- [ ] Deployment-ready export script (optional)

---

## 👋 Notes to Copilot
Please provide solutions in **simple, modular steps**. Avoid bloated code. Favor reusability and simplicity. Comment code with clear purpose. All interfaces must be built with Tailwind CSS.

We will run one task at a time. Don’t assume you’re building the full app at once.

