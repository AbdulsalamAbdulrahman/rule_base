**CHAPTER ONE**

**INTRODUCTION**

**1.1 Background of the Study**

In recent years, the growth of digital content and the increasing reliance on information systems have necessitated the development of intelligent methods to aid decision-making and content discovery. Recommendation systems are one such solution, designed to filter and present relevant information to users based on preferences, behaviours, or predefined criteria. These systems are widely used in e-commerce, entertainment, education, and social platforms to enhance user experience by reducing information overload (Ricci et al., 2022).

Among various recommendation system methodologies, rule-based systems remain a practical and interpretable approach, especially in contexts where domain knowledge can be explicitly encoded and where data for machine learning is scarce or unavailable. Rule-based recommender systems rely on predefined IF-THEN rules to suggest relevant content or actions based on user inputs or system context (Jannach & Adomavicius, 2019).

In career guidance, where individuals seek informed suggestions aligned with their interests, skills, academic backgrounds, and personal goals, rule-based systems provide a structured mechanism for generating career recommendations. For instance, a student with a strong background in mathematics and analytical reasoning may be guided toward fields such as data science, actuarial science, or engineering. This approach supports individuals in making better-informed decisions about their future by presenting relevant and practical career options (Kardan & Ebrahimi, 2020).

While machine learning-based recommendation systems have gained popularity due to their adaptability and performance, they often require large volumes of training data and computational resources. In contrast, rule-based systems are more straightforward to implement, explainable, and suitable for smaller-scale applications, making them ideal for academic research projects with limited data and development time (Aggarwal, 2019).

This study proposes the design and development of a rule-based expert system tailored for personalized career path recommendations. The system will utilize a structured set of rules to suggest suitable career options to users based on their defined profiles and preferences.

**1.2 Statement of the Problem**

Choosing an appropriate career path is one of the most critical decisions individuals face, particularly for students transitioning from secondary or tertiary education into the workforce. However, many students often lack the necessary guidance, resources, or structured decision-making tools to explore viable career options that align with their personal attributes and goals. This absence of direction can lead to mismatched career choices, dissatisfaction, underemployment, or the need for costly mid-career transitions (Shumba & Naong, 2021).

Although career counselling services exist in many institutions, they are often limited in reach, under-resourced, or inaccessible to all students. Additionally, generic recommendations that do not consider the unique combination of an individual’s interests, academic strengths, and aspirations may not provide meaningful guidance. The lack of personalized, data-driven, and interpretable tools creates a gap in the provision of effective career advice (Zhou et al., 2020).

While machine learning approaches have been explored for career recommendation systems, their application is hindered by several factors, including the need for extensive training data, lack of explainability, and complexity in tuning and deployment. These challenges make them less feasible in environments with limited resources or where transparent reasoning is essential, such as in educational settings (Goyal & Verma, 2021).

There is a need for an expert system that leverages rule-based logic to provide personalized and interpretable career recommendations. Such a system can serve as an accessible and efficient decision-support tool, particularly for students and educators in academic institutions.

**1.3 Aim and Objectives of the Study**

The primary aim of this study is to develop a rule-based expert system capable of providing personalized career path recommendations for students based on their interests, strengths, and academic background.

**The objectives are:**

1. To design a knowledge base and rule set that encapsulates expert knowledge and logical reasoning used in career guidance.
2. To implement a rule-based expert system that processes student inputs and provides suitable career path recommendations.
3. To evaluate the performance and usability of the proposed system through testing and validation with real users.

**1.4 Motivation of the Study**

In today’s dynamic and increasingly competitive labor market, students often find it difficult to make informed career choices that align with their individual interests, strengths, and aspirations (Ramakrishnan et al., 2022). Traditional career counseling methods are often constrained by limited access to advisors, one-size-fits-all approaches, and subjective biases. There is a growing need for intelligent advisory systems that can support students in this critical decision-making process.

While machine learning models have been proposed for such tasks, their lack of transparency and the need for large, labeled datasets make them less practical for immediate implementation in academic institutions (Kumar & Singh, 2021). Rule-based expert systems, on the other hand, offer a transparent and explainable framework that can be easily maintained and adapted to different educational contexts.

This study is motivated by the potential of rule-based expert systems to democratize access to quality career guidance, especially in resource-constrained environments. By codifying expert knowledge into a set of logical rules, the system can simulate the reasoning of experienced career counselors and offer reliable recommendations to students. This approach provides not only decision support but also a learning opportunity for students to understand the rationale behind each recommendation (Chukwudum & Eze, 2023).

Moreover, the rapid digitalization of education and increasing student enrollment further highlight the need for scalable and intelligent tools to assist with academic and career planning. This project seeks to bridge the gap between student needs and available career advisory services by designing a robust and user-friendly expert system grounded in rule-based logic.

**1.5 Scope of the Study**

This study is focused on the development and implementation of a rule-based expert system to provide personalized career path recommendations. The system targets postgraduate students enrolled in the Department of Computer Science at the Nigerian Defence Academy who may come from a variety of undergraduate academic backgrounds.

The expert system is designed to offer tailored career advice based on user-provided inputs such as academic background, areas of interest, and professional aspirations. By leveraging rule-based logic, the system will generate recommendations aligned with contemporary career opportunities in domains such as information technology, data science, software engineering, and artificial intelligence.

The system will also focus on enhancing employability, providing transparency in recommendations, and supporting students from diverse academic foundations in making well-informed career decisions.

**1.6 Limitations of the Study**

This study is limited by several factors. First, the rule-based system relies heavily on the completeness and accuracy of the knowledge base, which may not account for every possible academic or professional scenario. Second, the scope of the system is restricted to career recommendations relevant to the Department of Computer Science and does not extend to other departments or disciplines. Third, the system does not incorporate real-time labour market data or adapt to dynamic changes in industry trends. Finally, user feedback and system evaluations are expected to be conducted on a small scale due to time and resource constraints.

**1.7 Definition of Terms**

**Expert System** – A computer-based system that emulates the decision-making ability of a human expert by applying logical rules to a knowledge base.

**Recommendation System** – A type of information filtering system that suggests items or decisions to users based on specific inputs or behaviours.

**Rule-Based System** – A system that uses conditional IF-THEN rules to derive conclusions or make decisions.

**Career Path** – A sequence of jobs or roles that an individual may pursue over time, often aligned with personal interests, education, and career goals.

**Knowledge Base** – A collection of structured information or facts used by an expert system to simulate human reasoning.

**Postgraduate Student** – An individual who has completed an undergraduate degree and is pursuing further education at a higher academic level.

**Academic Background** – The educational history and qualifications of a person, including degrees earned and subjects studied.

**References:**

- Ricci, F., Rokach, L., & Shapira, B. (2022). Recommender Systems Handbook (3rd ed.). Springer.
- Jannach, D., & Adomavicius, G. (2019). Recommendation systems: Challenges, insights and research opportunities. Journal of Intelligent Information Systems, 52(2), 251–264.
- Kardan, A. A., & Ebrahimi, M. (2020). A rule-based recommendation system for e-learning environments. Education and Information Technologies, 25(2), 1925–1947.
- Aggarwal, C. C. (2019). Recommender Systems: The Textbook. Springer.
- Shumba, A., & Naong, M. (2021). Career guidance and student decision making: Challenges and prospects. African Journal of Career Development, 3(1), 1–7.
- Zhou, Y., Wang, S., & Yang, L. (2020). Personalized career recommendation system based on user interest and capability mining. Journal of Educational Computing Research, 58(8), 1461–1484.
- Goyal, P., & Verma, S. (2021). Interpretable recommendation models: Balancing accuracy and explainability. In Proceedings of the 12th International Conference on Educational Data Mining (EDM), 215–224.
- Ramakrishnan, R., Pillai, S., & Joseph, A. (2022). Enhancing career guidance using intelligent expert systems: A knowledge-based approach. International Journal of Computer Applications, 184(10), 1–8.
- Kumar, A., & Singh, V. (2021). Comparative analysis of rule-based and machine learning-based career guidance systems. Journal of Computer and Cognitive Engineering, 4(2), 89–98.
- Chukwudum, C., & Eze, C. (2023). A rule-based decision support system for career counseling in Nigerian secondary schools. African Journal of Information Systems, 15(1), 112–125.