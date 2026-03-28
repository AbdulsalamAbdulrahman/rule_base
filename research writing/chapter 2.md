**CHAPTER TWO**

**LITERATURE REVIEW**

**2.1 Introduction**

This chapter reviews relevant literature that forms the foundation for the development of a rule-based expert system for personalized career path recommendations. It examines the concepts of expert systems, recommendation systems, and their application in career guidance. Emphasis is placed on rule-based reasoning, existing systems, and gaps the proposed system seeks to fill.

**2.2 Concept of Expert Systems**

Expert systems are computer programs designed to simulate the decision-making abilities of human experts. They utilize a knowledge base, inference engine, and user interface to solve problems in specific domains. The knowledge base comprises domain-specific facts and heuristics, while the inference engine applies logical rules to derive conclusions (Aggarwal, 2019).

Expert systems are typically used where expert knowledge is scarce or expensive, and they offer consistency in decision-making. Rule-based expert systems, a subset, use clearly defined IF-THEN rules to map user inputs to conclusions. Their transparency and interpretability make them ideal for educational and advisory applications (Kardan & Ebrahimi, 2020).

**2.3 Recommendation Systems**

Recommendation systems are tools that assist users in discovering items or choices that match their preferences. These systems are commonly classified into three categories: content-based filtering, collaborative filtering, and rule-based (or knowledge-based) systems (Ricci et al., 2022).

Content-based filtering recommends items similar to those previously liked by the user, while collaborative filtering suggests items based on the preferences of similar users. Rule-based systems, on the other hand, utilize explicit rules and domain knowledge to make recommendations. Rule-based systems are particularly useful when user data is sparse or when explainability is a requirement (Goyal & Verma, 2021). Table 2.1 presents a comparison of these three recommendation system approaches, highlighting their key characteristics and typical application domains.

**Table 2.1: Comparison of Recommendation System Approaches**

| Filtering Approach | Description | Example Use Cases |
| --- | --- | --- |
| Content-Based | Recommends based on user's past preferences | News, Movies, Music Platforms |
| Collaborative Filtering | Recommends based on preferences of similar users | E-commerce, Streaming Services |
| Rule-Based | Recommends using IF-THEN rules and explicit logic | Educational/Career Advisory Tools |

**2.4 Career Guidance Systems**

Career guidance systems aim to support individuals in selecting academic or career paths that align with their goals, skills, and interests. Traditionally, career counseling has relied heavily on human advisors, paper-based psychometric assessments, and generalized advice sessions. These methods, while valuable, often suffer from constraints such as limited access to trained professionals, subjective bias, lack of personalization, and time constraints during counseling sessions (Watts, 2014; Khasawneh & Al-Azzam, 2020).

As the demand for scalable and consistent guidance has grown, particularly in higher education, these traditional methods have struggled to keep pace. Students may receive conflicting or insufficient advice, and those from non-traditional or interdisciplinary backgrounds are often underserved. Furthermore, career advisors may lack up-to-date labor market insights or the time to deliver deeply personalized advice to every student.

To address these shortcomings, intelligent career guidance systems have emerged. These systems leverage artificial intelligence, including machine learning and rule-based reasoning, to offer tailored career recommendations. While machine learning models can yield high-quality predictions, they are often criticized for their "black-box" nature, making them difficult to interpret and trust without substantial data (Kumar & Singh, 2021).

Rule-based expert systems offer an alternative by encoding expert logic into transparent IF-THEN rules. These systems can simulate the judgment of career counselors and provide recommendations that are both interpretable and customizable. This makes them especially valuable in academic environments where transparency and trust in the system's logic are critical (Shumba & Naong, 2021).

**2.5 Rule-Based Career Recommender Systems**

Rule-based career recommender systems rely on a predefined set of logical rules to map user attributes (e.g., educational background, interests, and goals) to suitable career paths. These systems emulate the logic of career counselors and are particularly useful in academic environments where transparency and trust are essential (Chukwudum & Eze, 2023).

For example, if a student has a background in statistics and an interest in technology, a rule-based system might recommend career paths such as data science or analytics. The rule might look like:

IF academic background = statistics AND interest = technology THEN recommend = data science, analytics.

The logic in rule-based systems can also be represented through decision trees or flowcharts. These visual tools enhance system explainability by showing the step-by-step reasoning behind each recommendation:

Start → Academic Background → Interest Area → Matching Career Fields → Display Recommendation

Such systems are straightforward to develop, maintain, and scale for specific institutions or departments, like the Department of Computer Science at the Nigerian Defence Academy.

**2.6 Review of Related Literature**

Several studies have proposed and implemented expert systems for career guidance:

- Chukwudum & Eze (2023) designed a rule-based decision support system for Nigerian secondary schools. Their system emphasized transparency and provided explainable guidance based on user inputs. However, the scope of their study was limited to secondary school students and did not address the more complex needs of postgraduate learners or departmental-level customization.
- Ramakrishnan et al. (2022) developed a knowledge-based system to enhance career decision-making among undergraduates. Their system integrated academic records and interests to provide tailored recommendations. However, their study did not address students at the postgraduate level or account for interdisciplinary academic backgrounds.
- Zhou et al. (2020) proposed a system that mines user interests and capabilities using data mining techniques, which was shown to improve career recommendation accuracy. Despite the effectiveness of their approach, their reliance on data mining introduces challenges related to explainability and interpretability of recommendations.

Among these, Chukwudum & Eze (2023) serves as a benchmark for this study because it demonstrates the power of rule-based expert systems in providing interpretable career guidance within the Nigerian context. However, their system lacks adaptability for postgraduate education and does not provide support for departmental specificity or customization of rules. Our proposed system builds upon this by targeting postgraduate students with diverse academic backgrounds and offering a rule-editable, department-aligned recommendation engine.

**2.7 Gaps in the Literature**

Despite advances in intelligent career guidance systems, several gaps remain:

1. **Postgraduate Focus:** Most existing systems are designed for secondary or undergraduate students. There is limited work addressing the unique needs of postgraduate students, especially those transitioning from unrelated disciplines.
2. **Department-Specific Recommendations:** Few systems are tailored to specific departments or programs, such as computer science postgraduate programs.
3. **Explainability and Usability:** Many modern systems sacrifice transparency for predictive accuracy. Rule-based systems, which offer greater interpretability, are underutilized in practical academic settings.
4. **Limited Use in Nigerian Institutions:** There is a lack of localized systems developed for the Nigerian educational context, especially for institutions like the Nigerian Defence Academy.

**2.8 Summary of the Literature**

This chapter has discussed the key concepts and studies related to expert systems, recommendation systems, and their application in career guidance. Rule-based expert systems stand out as a viable approach for delivering transparent and customizable career recommendations, particularly in resource-constrained or academically diverse environments. The review has also identified specific gaps that this study intends to address through the development of a rule-based expert system targeted at postgraduate students in the Department of Computer Science at the Nigerian Defence Academy.

**References**

- Aggarwal, C. C. (2019). _Recommender Systems: The Textbook_. Springer.
- Chukwudum, C., & Eze, C. (2023). A rule-based decision support system for career counseling in Nigerian secondary schools. _African Journal of Information Systems_, 15(1), 112–125.
- Goyal, P., & Verma, S. (2021). Interpretable recommendation models: Balancing accuracy and explainability. In _Proceedings of the 12th International Conference on Educational Data Mining (EDM)_, 215–224.
- Kardan, A. A., & Ebrahimi, M. (2020). A rule-based recommendation system for e-learning environments. _Education and Information Technologies_, 25(2), 1925–1947.
- Khasawneh, A. M., & Al-Azzam, A. A. (2020). Students’ perceptions of career counseling services in higher education. _International Journal of Higher Education_, 9(2), 83–91.
- Kumar, A., & Singh, V. (2021). Comparative analysis of rule-based and machine learning-based career guidance systems. _Journal of Computer and Cognitive Engineering_, 4(2), 89–98.
- Ricci, F., Rokach, L., & Shapira, B. (2022). _Recommender Systems Handbook_ (3rd ed.). Springer.
- Ramakrishnan, R., Pillai, S., & Joseph, A. (2022). Enhancing career guidance using intelligent expert systems: A knowledge-based approach. _International Journal of Computer Applications_, 184(10), 1–8.
- Shumba, A., & Naong, M. (2021). Career guidance and student decision making: Challenges and prospects. _African Journal of Career Development_, 3(1), 1–7.
- Watts, A. G. (2014). The role of career guidance in the development of the National Qualifications Framework in South Africa. _British Journal of Guidance & Counselling_, 42(2), 143–151.
- Zhou, Y., Wang, S., & Yang, L. (2020). Personalized career recommendation system based on user interest and capability mining. _Journal of Educational Computing Research_, 58(8), 1461–1484.