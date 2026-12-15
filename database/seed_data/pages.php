<?php

declare(strict_types=1);

return [
    [
        'slug' => 'home',
        'title' => 'Home',
        'eyebrow' => 'ESTABLISHED 2004 · ERODE',
        'banner_description' => null,
        'meta_title' => 'KG Matric Hr. Sec. School – KG SCHOOLS | Erode, Tamil Nadu',
        'meta_description' => 'Established in 2004 in Erode, Komarasamy Gounder Matric Higher Secondary School offers quality education from Pre-Primary to Class XII.',
        'og_image_path' => 'images/campus.jpg',
        'template' => 'home',
        'sort_order' => 1,
        'sections' => [
            [
                'section_key' => 'hero',
                'section_type' => 'hero',
                'eyebrow' => 'ESTABLISHED 2004 · ERODE',
                'title' => 'Nurturing Excellence, Building Character.',
                'subtitle' => 'Established in 2004 in Erode, Komarasamy Gounder Matric Higher Secondary School is a leading institution dedicated to providing quality education from Pre-Primary to Class XII.',
                'cta_label' => 'Apply for Admission',
                'cta_url' => '/admission',
                'extra' => [
                    'secondary_cta_label' => 'Download Brochure',
                    'secondary_cta_url' => 'https://www.kgschools.org/wp-content/uploads/2026/04/kgschool_broucher.pdf',
                ],
                'sort_order' => 1,
            ],
            [
                'section_key' => 'about_split',
                'section_type' => 'split',
                'eyebrow' => 'ABOUT US',
                'title' => 'Welcome to KG Matric Hr. Sec. School',
                'body_html' => '<p>Established in 2004 in Erode, Komarasamy Gounder Matric Higher Secondary School is a leading institution dedicated to providing quality education from Pre-Primary to Class XII.</p>'
                    . '<p>Our modern infrastructure, dedicated faculty, and dynamic curriculum ensure a supportive environment where students are equipped not only with academic knowledge but also with the essential life skills and values to succeed in the future.</p>'
                    . '<p>We pride ourselves on a dedicated team of experienced educators who guide students towards academic success. We offer extensive opportunities for extracurricular participation, including arts, sports, and various club activities, ensuring every student discovers and nurtures their unique talent.</p>',
                'image_file' => 'yoga.jpg',
                'cta_label' => 'Read more about us',
                'cta_url' => '/about',
                'sort_order' => 2,
            ],
            [
                'section_key' => 'facilities_header',
                'section_type' => 'section_header',
                'eyebrow' => 'CAMPUS',
                'title' => 'Infrastructure & Facilities',
                'sort_order' => 3,
            ],
            [
                'section_key' => 'gallery_header',
                'section_type' => 'section_header',
                'eyebrow' => 'STUDENT LIFE',
                'title' => 'Beyond the Classroom: Life at KGMHSS',
                'sort_order' => 4,
            ],
            [
                'section_key' => 'parent_band',
                'section_type' => 'parent_band',
                'title' => 'Parent Connect App',
                'subtitle' => 'Attendance, progress and announcements — in real time.',
                'cta_label' => 'Get it on Google Play',
                'cta_url' => 'https://play.google.com/store/apps/details?id=com.vijayantech.komarasamy_gounder_mhss&hl=en_IN',
                'sort_order' => 5,
            ],
            [
                'section_key' => 'brochure',
                'section_type' => 'brochure',
                'eyebrow' => 'PROSPECTUS',
                'title' => 'School Brochure',
                'subtitle' => 'Explore our academic programs from Pre-Primary to Class XII, campus facilities, extra-curricular activities, and admission guidelines in our official school brochure.',
                'image_file' => 'brochure.webp',
                'cta_label' => 'Download Brochure',
                'cta_url' => 'https://www.kgschools.org/wp-content/uploads/2026/04/kgschool_broucher.pdf',
                'sort_order' => 6,
            ],
        ],
    ],
    [
        'slug' => 'about',
        'title' => 'About Us',
        'eyebrow' => 'ABOUT US',
        'banner_description' => null,
        'meta_title' => 'About Us – KG Matric Hr. Sec. School | KG SCHOOLS',
        'meta_description' => 'Learn about Komarasamy Gounder Matric Higher Secondary School, our vision, founder\'s message, and executive board.',
        'og_image_path' => 'images/about-campus.jpg',
        'template' => 'about',
        'sort_order' => 2,
        'sections' => [
            [
                'section_key' => 'overview_vision',
                'section_type' => 'split',
                'eyebrow' => 'ESTABLISHED 2004',
                'title' => 'KG Matric Hr. Sec. School',
                'body_html' => '<p>Established in 2004 in Erode, Komarasamy Gounder Matric Higher Secondary School is a leading institution dedicated to providing quality education from Pre-Primary to Class XII.</p>'
                    . '<p>Our modern infrastructure, dedicated faculty, and dynamic curriculum ensure a supportive environment where students are equipped not only with academic knowledge but also with the essential life skills and values to succeed in the future.</p>'
                    . '<p>We pride ourselves on a dedicated team of experienced educators who guide students towards academic success. We offer extensive opportunities for extracurricular participation, including arts, sports, and various club activities, ensuring every student discovers and nurtures their unique talent.</p>',
                'image_file' => 'about-campus.jpg',
                'extra' => [
                    'vision_title' => 'Our Vision: Fostering Responsible Global Citizens',
                    'vision_text' => 'Our vision extends beyond textbooks. We are committed to imparting a holistic education that focuses on overall excellence and transforming students into responsible, ethical, and global citizens. We strive to provide a positive, safe, and stimulating environment for children to become independent life-long learners.',
                ],
                'sort_order' => 1,
            ],
            [
                'section_key' => 'board_header',
                'section_type' => 'section_header',
                'eyebrow' => 'LEADERSHIP',
                'title' => 'Executive Board',
                'sort_order' => 2,
            ],
        ],
    ],
    [
        'slug' => 'academics',
        'title' => 'Learning Today. Leading Tomorrow.',
        'eyebrow' => 'OUR ACADEMIC PROGRAMMES',
        'banner_description' => 'From the first steps of discovery to higher secondary education, KG Schools provides a progressive learning journey focused on academic excellence, personal growth and strong values.',
        'meta_title' => 'Academic Programmes (Pre-Primary to Class XII) | KG Schools, Erode',
        'meta_description' => 'Explore our academic programmes from Pre-Primary and Primary to Secondary and Higher Secondary at Komarasamy Gounder Matric Higher Secondary School, Erode.',
        'og_image_path' => 'images/kindergarten.jpg',
        'template' => 'academics',
        'sort_order' => 3,
        'sections' => [
            [
                'section_key' => 'programmes_header',
                'section_type' => 'section_header',
                'eyebrow' => 'PRE-PRIMARY TO CLASS XII',
                'title' => 'Explore Our Academic Programmes',
                'subtitle' => 'Established in 2004 in Erode, Komarasamy Gounder Matric Higher Secondary School offers a structured, supportive educational pathway tailored to every stage of a student\'s growth.',
                'sort_order' => 1,
            ],
            [
                'section_key' => 'journey_header',
                'section_type' => 'section_header',
                'eyebrow' => 'LEARNING PROGRESSION',
                'title' => 'The KG Schools Academic Journey',
                'subtitle' => 'A continuous, purposeful progression from Kindergarten to Class XII, guiding every learner from foundational curiosity to higher education readiness.',
                'sort_order' => 2,
            ],
        ],
    ],
    [
        'slug' => 'infrastructure',
        'title' => 'Infrastructure',
        'eyebrow' => 'CAMPUS & FACILITIES',
        'banner_description' => null,
        'meta_title' => 'Infrastructure – KG Matric Hr. Sec. School | KG SCHOOLS',
        'meta_description' => 'Explore campus infrastructure at KG Matric Hr. Sec. School: Smart Classrooms, Grounds and Sports Facilities, Safe Transport, and Science & Computer Labs.',
        'og_image_path' => 'images/smart-class.jpg',
        'template' => 'infrastructure',
        'sort_order' => 4,
        'sections' => [
            [
                'section_key' => 'intro',
                'section_type' => 'intro',
                'eyebrow' => 'FOUNDATION FOR EXCELLENCE',
                'title' => 'Infrastructure: The Foundation for Excellence',
                'body_html' => '<p>Our school is designed to be a modern and safe learning environment where students can thrive academically, physically, and creatively. We are committed to providing state-of-the-art infrastructure that supports every aspect of holistic education. From expansive sports grounds to well-equipped, specialized labs and a secure transport system, our facilities are the robust foundation upon which our students build their future. We continuously invest in maintaining and upgrading our resources to ensure a premier learning experience.</p>',
                'sort_order' => 1,
            ],
        ],
    ],
    [
        'slug' => 'extracurricular',
        'title' => 'Extra Curricular',
        'eyebrow' => 'BEYOND ACADEMICS',
        'banner_description' => null,
        'meta_title' => 'Extra Curricular – KG Matric Hr. Sec. School | KG SCHOOLS',
        'meta_description' => 'Beyond Academics at KG Matric Hr. Sec. School: Yoga, Bharatanatyam, Skating, Karate, National Cadet Corps (NCC), and Silambam.',
        'og_image_path' => 'images/ncc.jpg',
        'template' => 'extracurricular',
        'sort_order' => 5,
        'sections' => [
            [
                'section_key' => 'intro',
                'section_type' => 'intro',
                'eyebrow' => 'STUDENT LIFE',
                'title' => 'Beyond Academics: Nurturing the Whole Child',
                'body_html' => '<p>At our school, education extends well beyond textbooks and classrooms. We are committed to holistic development, ensuring every student has the opportunity to explore passions, develop essential life skills, and cultivate physical and mental well-being. Our “Beyond Academics” programs are carefully designed to complement formal learning, fostering discipline, confidence, cultural appreciation, and fitness in a supportive and engaging environment. We encourage all students to participate and find their balance between intellectual rigor and personal growth.</p>',
                'sort_order' => 1,
            ],
        ],
    ],
    [
        'slug' => 'admission',
        'title' => 'Admission',
        'eyebrow' => 'ADMISSIONS OPEN',
        'banner_description' => null,
        'meta_title' => 'Admission – KG Matric Hr. Sec. School | KG SCHOOLS',
        'meta_description' => 'Apply online for admission from Pre-KG to Class XII at Komarasamy Gounder Matric Higher Secondary School, Erode.',
        'og_image_path' => 'images/campus.jpg',
        'template' => 'admission',
        'sort_order' => 6,
        'sections' => [
            [
                'section_key' => 'enquiry_intro',
                'section_type' => 'section_header',
                'eyebrow' => 'ENROLMENT',
                'title' => 'Online Admission Form',
                'subtitle' => 'Admissions are open from Pre-KG to Class XII. Complete the form below and our admissions office will reach out to guide you through the next steps.',
                'sort_order' => 1,
            ],
        ],
    ],
    [
        'slug' => 'join-the-team',
        'title' => 'Join the Team',
        'eyebrow' => 'CAREERS',
        'banner_description' => null,
        'meta_title' => 'Join the Team – KG Matric Hr. Sec. School | KG SCHOOLS',
        'meta_description' => 'Careers at Komarasamy Gounder Matric Hr. Sec. School, Erode. Join our team of passionate, dedicated educators.',
        'og_image_path' => 'images/campus.jpg',
        'template' => 'careers',
        'sort_order' => 7,
        'sections' => [
            [
                'section_key' => 'intro',
                'section_type' => 'intro',
                'eyebrow' => 'FACULTY & STAFF',
                'title' => 'Join Our Team of Educators',
                'body_html' => '<p>At Komarasamy Gounder Matric Hr. Sec. School, we believe that our faculty and staff are the most valuable asset in delivering our commitment to educational excellence. Joining our team means becoming part of a supportive, innovative, and dynamic environment dedicated to nurturing the next generation of leaders and thinkers.</p>'
                    . '<p>We are looking for passionate, dedicated individuals who share our vision for holistic education and possess a drive for continuous professional growth.</p>',
                'sort_order' => 1,
            ],
            [
                'section_key' => 'form_header',
                'section_type' => 'section_header',
                'eyebrow' => 'APPLY NOW',
                'title' => 'Submit Your Application',
                'sort_order' => 2,
            ],
        ],
    ],
    [
        'slug' => 'privacy-policy',
        'title' => 'Privacy Policy',
        'eyebrow' => 'LEGAL & COMPLIANCE',
        'banner_description' => null,
        'meta_title' => 'Privacy Policy – KG Matric Hr. Sec. School | KG SCHOOLS',
        'meta_description' => 'Privacy Policy for Komarasamy Gounder Matric Higher Secondary School (KG SCHOOLS), Erode.',
        'og_image_path' => 'images/campus.jpg',
        'template' => 'legal',
        'sort_order' => 8,
        'sections' => [
            [
                'section_key' => 'overview',
                'section_type' => 'legal_card',
                'eyebrow' => 'OVERVIEW',
                'title' => 'Commitment to Privacy',
                'body_html' => '<p>Komarasamy Gounder Matric Higher Secondary School (KG SCHOOLS), established in 2004 in Erode, Tamil Nadu, respects the privacy of students, parents, guardians, faculty applicants, and visitors to our website. This Privacy Policy explains how we collect, use, and safeguard information shared through our website and integrated school services.</p>',
                'sort_order' => 1,
            ],
            [
                'section_key' => 'information_collected',
                'section_type' => 'legal_card',
                'eyebrow' => 'INFORMATION WE COLLECT',
                'title' => 'Details Submitted Through Our Website',
                'body_html' => '<ul class="feature-list">'
                    . '<li><strong>Online Admission Form:</strong> When parents or guardians enquire about admission from Pre-KG to Class XII, we collect the student\'s name, father\'s name, phone number, grade of admission, and residential address.</li>'
                    . '<li><strong>Join the Team (Careers) Form:</strong> When educators or staff apply for positions, we collect applicant name, email address, phone number, address details (street, city, state, pincode), education history, work experience, and uploaded resume documents.</li>'
                    . '<li><strong>Direct Communication:</strong> Information provided when you contact our school office by phone or email at <a href="mailto:kgmatricschool@gmail.com" class="text-link">kgmatricschool@gmail.com</a>.</li>'
                    . '</ul>',
                'sort_order' => 2,
            ],
            [
                'section_key' => 'how_we_use',
                'section_type' => 'legal_card',
                'eyebrow' => 'HOW WE USE INFORMATION',
                'title' => 'Purpose of Data Processing',
                'body_html' => '<ul class="feature-list">'
                    . '<li>To process student admission enquiries and communicate with parents and guardians regarding enrolment from Pre-Primary to Class XII.</li>'
                    . '<li>To evaluate teaching and administrative applications submitted through our Join the Team portal.</li>'
                    . '<li>To support home-school communication, attendance tracking, academic progress updates, and school announcements via our Parent Connect App.</li>'
                    . '<li>To coordinate school transport routes, safety communication, and student welfare services.</li>'
                    . '</ul>',
                'sort_order' => 3,
            ],
            [
                'section_key' => 'third_party',
                'section_type' => 'legal_card',
                'eyebrow' => 'PARENT CONNECT APP & THIRD-PARTY SERVICES',
                'title' => 'App & External Links',
                'body_html' => '<p>Our integrated Parent Connect App (available on Google Play) provides authorized parents with real-time access to attendance, academic progress, and school announcements. Our website also links to external resources such as Google Maps for campus directions and Google Play for app downloads, which operate under their respective privacy policies.</p>',
                'sort_order' => 4,
            ],
            [
                'section_key' => 'data_protection',
                'section_type' => 'legal_card',
                'eyebrow' => 'DATA PROTECTION & CONTACT',
                'title' => 'Safeguarding & Questions',
                'body_html' => '<p>We do not sell, rent, or trade personal information of students, parents, or applicants to third parties. Access to submitted records is restricted to authorized school administration and admissions personnel.</p>'
                    . '<p>For any questions regarding this Privacy Policy or to update your contact details, please reach out to us at:</p>'
                    . '<p><strong>Komarasamy Gounder Matric Hr. Sec. School</strong><br>'
                    . 'VKC Thottam, Vettayampalayam, Kurumandur (PO), Nambiyur (TK), Erode (DT), Tamil Nadu – 638457.<br>'
                    . 'Phone: <a href="tel:+917806801025" class="text-link">+91 78068 01025</a> | Email: <a href="mailto:kgmatricschool@gmail.com" class="text-link">kgmatricschool@gmail.com</a></p>',
                'sort_order' => 5,
            ],
        ],
    ],
    [
        'slug' => 'terms-of-service',
        'title' => 'Terms of Service',
        'eyebrow' => 'LEGAL & GUIDELINES',
        'banner_description' => null,
        'meta_title' => 'Terms of Service – KG Matric Hr. Sec. School | KG SCHOOLS',
        'meta_description' => 'Terms of Service for Komarasamy Gounder Matric Higher Secondary School (KG SCHOOLS), Erode.',
        'og_image_path' => 'images/campus.jpg',
        'template' => 'legal',
        'sort_order' => 9,
        'sections' => [
            [
                'section_key' => 'acceptance',
                'section_type' => 'legal_card',
                'eyebrow' => 'ACCEPTANCE OF TERMS',
                'title' => 'Use of School Website',
                'body_html' => '<p>By accessing and using the official website of Komarasamy Gounder Matric Higher Secondary School (KG SCHOOLS), you agree to comply with these Terms of Service. The website provides information regarding our academic programs (Pre-Primary to Class XII), infrastructure, extracurricular activities, admissions, and career opportunities.</p>',
                'sort_order' => 1,
            ],
            [
                'section_key' => 'admissions_apps',
                'section_type' => 'legal_card',
                'eyebrow' => 'ADMISSIONS & APPLICATIONS',
                'title' => 'Online Forms & Accuracy of Information',
                'body_html' => '<ul class="feature-list">'
                    . '<li><strong>Admission Enquiries:</strong> Submitting the Online Admission Form indicates an enquiry for admission and does not automatically guarantee seat allotment. Final admission is subject to school verification, grade eligibility, and Tamil Nadu State Board / TNBHSE norms.</li>'
                    . '<li><strong>Faculty &amp; Staff Applications:</strong> Applicants using the Join the Team form must confirm that all personal, educational, and experience details provided are true and accurate.</li>'
                    . '</ul>',
                'sort_order' => 2,
            ],
            [
                'section_key' => 'intellectual_property',
                'section_type' => 'legal_card',
                'eyebrow' => 'CONTENT & INTELLECTUAL PROPERTY',
                'title' => 'School Materials & Media',
                'body_html' => '<p>All school names, logos, campus photographs, brochure PDFs, and written content published on this website belong to Komarasamy Gounder Matric Hr. Sec. School. Visitors may download the official school brochure for personal and family admission reference, but may not reproduce or redistribute website assets for commercial purposes without prior written permission.</p>',
                'sort_order' => 3,
            ],
            [
                'section_key' => 'external_links',
                'section_type' => 'legal_card',
                'eyebrow' => 'EXTERNAL LINKS & PARENT APP',
                'title' => 'Third-Party Platforms',
                'body_html' => '<p>Links to the Parent Connect App on Google Play, WhatsApp contact, and Google Maps are provided for parent and visitor convenience. Use of those external platforms is governed by the terms and policies of their respective providers.</p>',
                'sort_order' => 4,
            ],
            [
                'section_key' => 'contact',
                'section_type' => 'legal_card',
                'eyebrow' => 'CONTACT',
                'title' => 'School Office',
                'body_html' => '<p>For clarifications regarding school policies, admissions, or website content, please contact:</p>'
                    . '<p><strong>Komarasamy Gounder Matric Hr. Sec. School</strong><br>'
                    . 'VKC Thottam, Vettayampalayam, Kurumandur (PO), Nambiyur (TK), Erode (DT), Tamil Nadu – 638457.<br>'
                    . 'Phone: <a href="tel:+917806801025" class="text-link">+91 78068 01025</a>, <a href="tel:+919677582924" class="text-link">96775 82924</a> | Email: <a href="mailto:kgmatricschool@gmail.com" class="text-link">kgmatricschool@gmail.com</a></p>',
                'sort_order' => 5,
            ],
        ],
    ],
];
