# PowerPoint Presentation: Rule-Based Expert System for Personalized Career Path Recommendations

---

## Slide 1: Title Slide

**A Rule-Based Expert System for Personalized Career Path Recommendations**

*Nigerian Defence Academy, Department of Computer Science*

[Your Name]
[Matriculation Number]

---

## Slide 2: Introduction

- Generally, most institutions and educational organizations rely on traditional methods to provide career guidance to their students through in-person counseling sessions and paper-based assessments.

- These institutions most times do not have the capacity to provide career guidance services to all students due to limited number of qualified career counselors and scheduling constraints.

- One of the challenges linked with manual-based career guidance process is that students, especially those from interdisciplinary backgrounds, find it increasingly difficult to receive personalized guidance that aligns with their unique interests and academic strengths.

- Rule-based expert systems are applications which can be used by educational institutions to provide automated, personalized career recommendations to students through an intelligent system where the institution can create, manage, and deliver career guidance recommendations on demand.

- With a centralized and automated system, the challenges involved in traditional career guidance process are eliminated, providing transparent reasoning and 24/7 accessibility.

This work is aimed at the need to adopt intelligent, rule-based expert systems that will eliminate the hassles of manual career guidance methods in the Nigerian Defence Academy's Department of Computer Science.

---

## Slide 3: Statement of Problem

- Many students lack the necessary guidance, resources, and structured decision-making tools to explore viable career options that align with their personal interests, strengths, and aspirations.

- Existing career counselling services in many institutions are often limited in reach, under-resourced, and inaccessible to all students, leaving many without adequate support.

- Generic recommendations that do not consider the unique combination of an individual's interests, academic strengths, and aspirations fail to provide meaningful and personalized guidance.

- Machine learning approaches for career recommendations are hindered by the need for extensive training data, lack of explainability, and complexity in deployment, making them impractical for resource-constrained academic environments where transparent reasoning is essential.

---

## Slide 4: Aim and Objectives

**Primary Aim:**

- Develop a rule-based expert system capable of providing personalized career path recommendations for students based on their interests, strengths, and academic background.

**Specific Objectives:**

- To design a knowledge base and rule set that encapsulates expert knowledge and logical reasoning used in career guidance.

- To implement a rule-based expert system that processes student inputs and provides suitable career path recommendations.

- To evaluate the performance and usability of the proposed system through testing and validation with real users.

---

## Slide 5: Scope and Limitations

**Scope:**

- Focused on development and implementation of a rule-based expert system to provide personalized career path recommendations.

- Targets postgraduate students enrolled in the Department of Computer Science at the Nigerian Defence Academy who may come from various undergraduate academic backgrounds.

- System designed to offer tailored career advice based on user-provided inputs such as academic background, areas of interest, and professional aspirations.

- Recommendations aligned with contemporary career opportunities in domains such as information technology, data science, software engineering, and artificial intelligence.

**Limitations:**

- The rule-based system relies heavily on the completeness and accuracy of the knowledge base, which may not account for every possible academic or professional scenario.

- The scope of the system is restricted to career recommendations relevant to the Department of Computer Science and does not extend to other departments or disciplines.

- The system does not incorporate real-time labour market data or adapt to dynamic changes in industry trends.

- User feedback and system evaluations are expected to be conducted on a small scale due to time and resource constraints.

---

## Slide 6: Project Motivation

- In today's dynamic and increasingly competitive labor market, students often find it difficult to make informed career choices that align with their individual interests, strengths, and aspirations.

- Traditional career counseling methods are often constrained by limited access to advisors, one-size-fits-all approaches, and subjective biases, creating a need for intelligent advisory systems.

- While machine learning models have been proposed for career recommendations, their lack of transparency and need for large labeled datasets make them less practical for immediate implementation in academic institutions.

- Rule-based expert systems offer a transparent and explainable framework that can be easily maintained and adapted to different educational contexts, making them ideal for academic environments.

- This study is motivated by the potential of rule-based expert systems to democratize access to quality career guidance, especially in resource-constrained environments by codifying expert knowledge into logical rules.

- The rapid digitalization of education and increasing student enrollment highlight the need for scalable and intelligent tools to assist with academic and career planning in academic institutions.

---

## Slide 7: Review of Literature

| Author(s) & Year | Title | Methodology | Result Obtained | Limitation |
|---|---|---|---|---|
| Chukwudum & Eze (2023) | A rule-based decision support system for career counseling in Nigerian secondary schools | Rule-based expert system | Provided transparent, explainable career guidance | Limited to secondary school students; no postgraduate focus; no departmental customization |
| Ramakrishnan et al. (2022) | Enhancing career guidance using intelligent expert systems | Knowledge-based system with academic records integration | Improved career decision-making for undergraduates | No postgraduate support; did not account for interdisciplinary backgrounds |
| Zhou et al. (2020) | Personalized career recommendation system based on user interest and capability mining | Data mining techniques for interest/capability extraction | Improved recommendation accuracy through data mining | Poor explainability; challenges with interpretability |
| Ricci et al. (2022) | Recommender Systems Handbook | Comparative analysis of recommendation approaches (content-based, collaborative, rule-based) | Identified rule-based systems as suitable for explainability and sparse data | Generic overview; not specific to career guidance |
| Russell & Norvig (2021) | Artificial Intelligence: A Modern Approach | Expert systems and rule-based reasoning principles | Established theoretical foundation for rule-based AI | Academic reference; practical implementation details limited |

---

## Slide 8: Methodology

**Research Approach:**

- Design Science Research Methodology (DSRM) combined with iterative prototype development

- Iterative development approach with requirements analysis, knowledge engineering, system design, implementation, and testing phases

**System Architecture: Three-Tier Design**

- **Presentation Layer:** Web-based responsive interface with authentication and dashboard components

- **Application Layer:** PHP-based inference engine with rule matcher and recommendation generator

- **Data Layer:** MySQL database storing rules, user profiles, and career information

**Implementation Technologies:**

- Frontend: HTML5, CSS3 (Tailwind CSS v4+), JavaScript
- Backend: PHP 8.x
- Database: MySQL 8.x
- Server: Apache (Laragon)
- Development Environment: Windows 11, Visual Studio Code, MySQL Workbench

**Key System Components:**

- IF-THEN rule structure for knowledge representation with condition specifications and output definitions

- String-based pattern matching with multiple operators: equals, contains, starts_with, ends_with

- Relevance scoring system for partial matches based on word-level matching

- Three core database tables: Users (14 fields), Rules (12 fields), Recommendations (9 fields)

- Use case diagrams defining student and administrator interactions

- Activity diagrams illustrating user registration, recommendation generation, and rule management workflows

- Class diagrams detailing system classes and their relationships

---

## Slide 9: Results

**System Interface Screenshots**

[Placeholder for Results Section - Insert system interface images here]

**Recommended Screenshots to Include:**
- Figure 4.1: Landing Page Interface
- Figure 4.2: User Registration Page
- Figure 4.3: User and Admin Login Interface
- Figure 4.4: User Dashboard
- Figure 4.5: Profile Management Interface
- Figure 4.6: Career Recommendations Display
- Figure 4.7: Admin Dashboard
- Figure 4.8: Rule Management Interface
- Figure 4.9: User Management Interface
- Figure 4.10: Reports Interface

**Key Results Demonstrated:**
- Functional rule-based expert system meeting all requirements
- Personalized career recommendations through intelligent matching
- Comprehensive knowledge base covering major technology domains
- 24/7 accessibility with consistent recommendation logic
- User-friendly interface for both students and administrators

---

## Slide 10: Summary

**What Was Accomplished:**

1. **Comprehensive Knowledge Base**
   - Developed structured rule set covering major computer science career paths
   - Validated career guidance rules with expert review

2. **Functional Expert System**
   - Implemented web-based system with string-based pattern matching
   - Efficient recommendation generation with detailed explanations

3. **User-Friendly Interface**
   - Created responsive design with professional NDA branding
   - Accessible interfaces for students and administrators

4. **System Validation**
   - Expert validation completed
   - Positive user feedback received
   - Comprehensive technical documentation produced

**Key Achievement:** Successfully demonstrated viability of rule-based expert systems for career guidance in academic environments.

---

## Slide 11: Conclusion

**Major Findings:**

The rule-based expert system successfully provides automated, personalized career guidance to postgraduate students through an intelligent rule-based architecture. The system effectively addresses traditional career counseling limitations by offering:

- **Continuous availability** - 24/7 access from any device
- **Consistent quality** - Standardized recommendation logic
- **Scalability** - Serves multiple users without resource constraints
- **Transparency** - Clear explanations for each recommendation
- **Adaptability** - Knowledge base can expand with new career paths

**Viability Demonstrated:**
Rule-based expert systems offer a practical, effective solution for automating career guidance in academic environments, particularly in resource-constrained settings where explainability is valued.

---

## Slide 12: Recommendations

**For Future Development:**

- Conduct comprehensive testing with larger sample sizes and validate effectiveness across diverse user groups.

- Expand rules to include emerging technology careers such as quantum computing, blockchain, and edge computing paths.

- Connect the system with institutional student information systems and integrate with learning management platforms.

- Develop mobile application for increased accessibility and create career path visualization tools for progression tracking.

- Integrate real-time labor market data to enable dynamic updates reflecting current industry trends and demands.

- Extend the system to other academic departments within the Nigerian Defence Academy and develop framework for deployment in other institutions.

- Implement advanced caching mechanisms to optimize performance and enhance database efficiency for improved response times.

- Conduct long-term effectiveness assessments to measure the system's impact on student career outcomes and satisfaction.

---

## Slide 13: References

* Chukwudum, C., & Eze, C. (2023). A rule-based decision support system for career counseling in Nigerian secondary schools. *African Journal of Information Systems*, 15(1), 112–125.

* Ramakrishnan, R., Pillai, S., & Joseph, A. (2022). Enhancing career guidance using intelligent expert systems: A knowledge-based approach. *International Journal of Computer Applications*, 184(10), 1–8.

* Ricci, F., Rokach, L., & Shapira, B. (2022). *Recommender Systems Handbook* (3rd ed.). Springer.

* Russell, S. J., & Norvig, P. (2021). *Artificial Intelligence: A Modern Approach* (4th ed.). Pearson Education.

* Sommerville, I. (2020). *Software Engineering* (10th ed.). Pearson.

* Zhou, Y., Wang, S., & Yang, L. (2020). Personalized career recommendation system based on user interest and capability mining. *Journal of Educational Computing Research*, 58(8), 1461–1484.

---

## Slide 14: Thank You

**A Rule-Based Expert System for Personalized Career Path Recommendations**

**Nigerian Defence Academy**
Department of Computer Science

[Your Name]
[Matriculation Number]

**Contact:** [Your Email]

*Questions?*
