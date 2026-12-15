<?php

declare(strict_types=1);

use App\Core\Database;
use App\Repositories\AcademicLevelRepository;
use App\Repositories\ActivityLogRepository;
use App\Repositories\ActivityRepository;
use App\Repositories\AnnouncementRepository;
use App\Repositories\DownloadRepository;
use App\Repositories\FacilityRepository;
use App\Repositories\GalleryRepository;
use App\Repositories\LeaderRepository;
use App\Repositories\MediaRepository;
use App\Repositories\MenuRepository;
use App\Repositories\PageRepository;
use App\Repositories\RoleRepository;
use App\Repositories\SchoolRepository;
use App\Repositories\SettingRepository;
use App\Repositories\UserRepository;

require dirname(__DIR__) . '/app/Core/helpers.php';
spl_autoload_register(static function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $relative = str_replace('\\', '/', substr($class, 4));
        $file = dirname(__DIR__) . '/app/' . $relative . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

try {
    $pdo = Database::connection();
    $schoolRepo = new SchoolRepository($pdo);

    if ($schoolRepo->findBySlug('kg-schools') !== null) {
        echo "Database already seeded for kg-schools. Skipping.\n";
        exit(0);
    }

    // 1. School
    $schoolId = $schoolRepo->create([
        'name' => 'Komarasamy Gounder Matric Higher Secondary School',
        'short_name' => 'KG SCHOOLS',
        'slug' => 'kg-schools',
        'tagline' => 'Nurturing Excellence, Building Character.',
        'established_year' => 2004,
        'address' => 'VKC Thottam, Vettayampalayam, Kurumandur (PO), Nambiyur (TK), Erode (DT), Tamil Nadu – 638457.',
        'city' => 'Erode',
        'state' => 'Tamil Nadu',
        'pincode' => '638457',
        'phone_primary' => '+91 78068 01025',
        'phone_secondary' => '+91 96775 82924, 04285-258261, 04285-258271',
        'email' => 'kgmatricschool@gmail.com',
        'whatsapp_number' => '917806801025',
        'map_embed_url' => 'https://maps.google.com/maps?q=Komarasamy%20Gounder%20Matric%20Hr.sec.schoolV.K%2C%20C.THOTTAM%2C%20Nambiyur%2C%20Tamil%20Nadu%20638457&z=12&hl=en&t=m&output=embed&iwloc=near',
        'logo_path' => 'images/logo.png',
        'brochure_url' => 'https://www.kgschools.org/wp-content/uploads/2026/04/kgschool_broucher.pdf',
        'parent_app_url' => 'https://play.google.com/store/apps/details?id=com.vijayantech.komarasamy_gounder_mhss&hl=en_IN',
        'is_default' => 1,
        'is_active' => 1,
    ]);

    // 2. Roles & Admin User
    $roleRepo = new RoleRepository($pdo);
    $superAdminRoleId = $roleRepo->create('Super Admin', 'super_admin', ['*']);
    $roleRepo->create('School Admin', 'admin', ['dashboard.view', 'content.*', 'enquiries.*', 'applications.*', 'media.*', 'users.view', 'users.create', 'users.edit', 'users.delete', 'logs.view', 'settings.*']);
    $roleRepo->create('Content Editor', 'editor', ['dashboard.view', 'content.*', 'media.*']);
    $roleRepo->create('Office Staff', 'office_staff', ['dashboard.view', 'enquiries.*', 'applications.*']);

    $userRepo = new UserRepository($schoolId, $pdo);
    $adminUserId = $userRepo->create([
        'role_id' => $superAdminRoleId,
        'name' => 'KG School Admin',
        'email' => 'admin@kgschools.org',
        'password_hash' => password_hash('Admin@12345', PASSWORD_DEFAULT),
        'is_active' => 1,
    ]);

    // 3. Settings
    $settingRepo = new SettingRepository($schoolId, $pdo);
    $settings = [
        ['general', 'brand_subtitle', 'KG Matric Hr. Sec. School'],
        ['general', 'footer_about', 'Established in 2004 in Erode, Komarasamy Gounder Matric Higher Secondary School is dedicated to providing quality education from Pre-Primary to Class XII.'],
        ['general', 'copyright_text', 'Copyright © 2026 KG Matric Hr Sec School'],
        ['general', 'designed_by_label', 'vijayantech'],
        ['general', 'designed_by_url', 'https://vijayantech.com/'],
        ['parent_band', 'parent_band_title', 'Parent Connect App'],
        ['parent_band', 'parent_band_subtitle', 'Attendance, progress and announcements — in real time.'],
        ['parent_band', 'parent_band_cta', 'Get it on Google Play'],
        ['social', 'facebook_url', '#'],
        ['social', 'instagram_url', '#'],
        ['social', 'youtube_url', '#'],
        ['social', 'whatsapp_url', 'https://wa.me/917806801025'],
        ['social', 'playstore_url', 'https://play.google.com/store/apps/details?id=com.vijayantech.komarasamy_gounder_mhss&hl=en_IN'],
    ];
    foreach ($settings as [$group, $key, $value]) {
        $settingRepo->set($key, $value, $group);
    }

    // 4. Menus
    $menuRepo = new MenuRepository($schoolId, $pdo);
    $menuRepo->create(['location' => 'header', 'label' => 'Home', 'url' => '/', 'sort_order' => 1]);
    $menuRepo->create(['location' => 'header', 'label' => 'About Us', 'url' => '/about', 'sort_order' => 2]);

    $academicsMenuId = $menuRepo->create(['location' => 'header', 'label' => 'Academics', 'url' => '/academics', 'sort_order' => 3]);
    $menuRepo->create(['location' => 'header', 'parent_id' => $academicsMenuId, 'label' => 'Academic Overview', 'url' => '/academics', 'sort_order' => 1]);
    $menuRepo->create(['location' => 'header', 'parent_id' => $academicsMenuId, 'label' => 'Pre-Primary (Kindergarten)', 'url' => '/academics/pre-primary', 'sort_order' => 2]);
    $menuRepo->create(['location' => 'header', 'parent_id' => $academicsMenuId, 'label' => 'Primary (Classes I–V)', 'url' => '/academics/primary', 'sort_order' => 3]);
    $menuRepo->create(['location' => 'header', 'parent_id' => $academicsMenuId, 'label' => 'Secondary (Classes VI–X)', 'url' => '/academics/secondary', 'sort_order' => 4]);
    $menuRepo->create(['location' => 'header', 'parent_id' => $academicsMenuId, 'label' => 'Higher Secondary (Classes XI–XII)', 'url' => '/academics/higher-secondary', 'sort_order' => 5]);

    $facilitiesMenuId = $menuRepo->create(['location' => 'header', 'label' => 'Facilities', 'url' => '#', 'sort_order' => 4]);
    $menuRepo->create(['location' => 'header', 'parent_id' => $facilitiesMenuId, 'label' => 'Infrastructure & Facilities', 'url' => '/infrastructure', 'sort_order' => 1]);
    $menuRepo->create(['location' => 'header', 'parent_id' => $facilitiesMenuId, 'label' => 'Extra Curricular Activities', 'url' => '/extracurricular', 'sort_order' => 2]);

    $menuRepo->create(['location' => 'header', 'label' => 'Careers', 'url' => '/join-the-team', 'sort_order' => 5]);

    $footerLinks = [
        ['Home', '/'],
        ['About Us', '/about'],
        ['Academics', '/academics'],
        ['Facilities', '/infrastructure'],
        ['Careers', '/join-the-team'],
        ['Admission', '/admission'],
    ];
    foreach ($footerLinks as $i => [$label, $url]) {
        $menuRepo->create(['location' => 'footer', 'label' => $label, 'url' => $url, 'sort_order' => $i + 1]);
    }

    // 5. Media (all 27 images in public/images/)
    $mediaRepo = new MediaRepository($schoolId, $pdo);
    $imageAlts = [
        'about-campus.jpg' => 'KG Matric Hr. Sec. School Building and Campus',
        'activity.jpg' => 'Student activities at KG Matric Hr. Sec. School',
        'bharatanatyam.webp' => 'Bharatanatyam classical dance performance at KG Schools',
        'brochure.webp' => 'KG Matric Hr. Sec. School Brochure Preview',
        'campus.jpg' => 'KG Matric Hr. Sec. School Campus',
        'correspondent.jpg' => 'Mu. Uma MA., M.Sc., M.Phil., B.Ed. – Correspondent',
        'cs-lab.jpg' => 'Computer Studies Lab at KG Matric Hr. Sec. School',
        'fleet.jpg' => 'KG Matric Hr. Sec. School Transport Fleet',
        'founder.jpg' => 'V.K. Chinnasamy Ex MP., MLA. – School Founder',
        'hero-bg.webp' => 'KG Matric Hr. Sec. School Hero Campus Banner',
        'karate.webp' => 'Karate training at KG Matric Hr. Sec. School',
        'kindergarten.jpg' => 'Kindergarten children exploring Montessori and Play-Way learning at KG Schools',
        'lab.jpg' => 'Science Laboratories at KG Matric Hr. Sec. School',
        'library.jpg' => 'School Library at KG Matric Hr. Sec. School',
        'logo.png' => 'KG Matric Hr. Sec. School Logo',
        'ncc.jpg' => 'National Cadet Corps (NCC) cadets at KG Matric Hr. Sec. School',
        'parent-app.jpg' => 'KG Schools Parent Connect Mobile App',
        'playground.jpg' => 'Outdoor Playground and Sports Facility at KG Schools',
        'primary.avif' => 'Primary school students engaged in interactive classroom learning at KG Schools',
        'principal.jpg' => 'R. Easwari M.Sc., B.Ed. – Principal',
        'secondary.webp' => 'Secondary students studying sciences and collaborative projects at KG Matric Hr. Sec. School',
        'secretary.jpg' => 'V.C. Sivakumar BA., BL. – Secretary',
        'silambam.jpg' => 'Silambam training at KG Matric Hr. Sec. School',
        'skating-gallery.jpg' => 'Skating training at KG Matric Hr. Sec. School',
        'skating.jpg' => 'Skating practice at KG Matric Hr. Sec. School',
        'smart-class.jpg' => 'Smart Classrooms with interactive boards at KG Schools',
        'yoga.jpg' => 'Students practicing Yoga at KG Matric Hr. Sec. School',
    ];

    $mediaIds = [];
    $imageFiles = glob(base_path('public/images/*')) ?: [];
    sort($imageFiles, SORT_STRING);
    foreach ($imageFiles as $filePath) {
        if (!is_file($filePath)) {
            continue;
        }
        $filename = basename($filePath);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mimeMap = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'avif' => 'image/avif',
        ];
        $dims = @getimagesize($filePath);
        $mediaIds[$filename] = $mediaRepo->create([
            'filename' => $filename,
            'original_name' => $filename,
            'file_path' => 'images/' . $filename,
            'mime_type' => $mimeMap[$ext] ?? 'application/octet-stream',
            'file_size' => (int) filesize($filePath),
            'width' => is_array($dims) ? (int) $dims[0] : null,
            'height' => is_array($dims) ? (int) $dims[1] : null,
            'alt_text' => $imageAlts[$filename] ?? $filename,
            'folder' => 'images',
            'uploaded_by' => $adminUserId,
        ]);
    }

    // 6. Announcements (all 4 from js/announcements.js)
    $announcementRepo = new AnnouncementRepository($schoolId, $pdo);
    $announcements = [
        ['Admissions open for 2026–27 · Pre-Primary to Class XII', 'Apply now', '/admission', 1, 1],
        ['New Academic Year Begins — Welcome back, students!', null, null, 0, 2],
        ['Get the Parent Connect app on Google Play', 'Download', 'https://play.google.com/store/apps/details?id=com.vijayantech.komarasamy_gounder_mhss&hl=en_IN', 0, 3],
        ['We are hiring teachers', 'Join the team', '/join-the-team', 0, 4],
    ];
    foreach ($announcements as [$text, $linkText, $url, $isNew, $order]) {
        $announcementRepo->create([
            'text' => $text,
            'link_text' => $linkText,
            'url' => $url,
            'is_new' => $isNew,
            'is_active' => 1,
            'sort_order' => $order,
        ]);
    }

    // 7. Facilities (Home 6 cards + Infrastructure 4 detailed sections)
    $facilityRepo = new FacilityRepository($schoolId, $pdo);
    $facilities = [
        [
            'slug' => 'smart-classrooms',
            'eyebrow' => 'DIGITAL LEARNING',
            'title' => 'Smart Classrooms',
            'summary' => 'Classrooms are equipped with Smart Boards and projectors, transforming traditional teaching methods into interactive, engaging sessions that cater to visual and auditory learners.',
            'body_html' => '<p>Our classrooms are more than just physical spaces; they are dynamic learning hubs where traditional teaching meets cutting-edge technology. We believe that an interactive environment is key to student engagement and academic success.</p>',
            'features' => [
                ['label' => 'Interactive Digital Boards', 'detail' => 'Every classroom is equipped with high-definition interactive panels or smart boards. These tools allow teachers to integrate rich multimedia content—including 3D simulations, educational videos, and interactive maps—directly into the daily lesson.'],
                ['label' => 'Immersive Learning Environment', 'detail' => 'By transforming abstract concepts into visual realities, our smart classes cater to diverse learning styles, making complex topics easier to grasp and retain for visual and auditory learners alike.'],
                ['label' => 'Global Content Repository', 'detail' => 'Our systems are powered by an extensive digital library mapped to the curriculum. This provides students with access to a wealth of resources, including virtual experiments, real-time assessments, and global educational archives.'],
            ],
            'image_id' => $mediaIds['smart-class.jpg'] ?? null,
            'show_on_home' => 1,
            'show_on_infrastructure' => 1,
            'sort_order' => 1,
            'infra_sort_order' => 1,
        ],
        [
            'slug' => 'laboratories',
            'eyebrow' => 'HANDS-ON RESEARCH',
            'title' => 'Laboratories',
            'summary' => 'Each science lab is equipped with the necessary apparatus, chemicals, and safety features. Students are encouraged to perform experiments under the careful supervision of faculty to apply theoretical knowledge and develop a scientific temperament.',
            'body_html' => '<p>Our laboratories are crucial learning spaces where theoretical concepts are brought to life through hands-on experimentation, nurturing curiosity, critical thinking, and a scientific temper.</p>',
            'features' => [
                ['label' => 'Science Labs (Physics, Chemistry, and Biology)', 'detail' => 'Separate, well-ventilated, and spacious labs for each core science. They are stocked with the latest equipment, safety apparatus, and necessary chemicals/specimens required for the prescribed curriculum and advanced practical work up to the senior secondary level.'],
                ['label' => 'Computer Labs', 'detail' => 'Multiple modern computer labs equipped with high-speed internet, networked workstations, and up-to-date software. We provide dedicated sections for coding, multimedia development, and IT skills training.'],
            ],
            'closing_note' => 'Our labs adhere to the highest safety protocols, ensuring a secure and focused environment for experimentation and research under the strict guidance of experienced faculty.',
            'image_id' => $mediaIds['lab.jpg'] ?? null,
            'show_on_home' => 1,
            'show_on_infrastructure' => 1,
            'sort_order' => 2,
            'infra_sort_order' => 4,
        ],
        [
            'slug' => 'library',
            'title' => 'Library',
            'summary' => 'It houses a well-stocked and regularly updated collection of books, including academic texts, reference materials, fiction, non-fiction, and periodicals. The library provides a calm and comfortable atmosphere, promoting focused study and intellectual curiosity.',
            'image_id' => $mediaIds['library.jpg'] ?? null,
            'show_on_home' => 1,
            'show_on_infrastructure' => 0,
            'sort_order' => 3,
        ],
        [
            'slug' => 'computer-lab',
            'title' => 'Computer Lab',
            'summary' => 'Our dedicated Computer Studies Lab is equipped with modern, high-performance systems and features high-speed internet access. This facility ensures students from all grades receive hands-on training in digital literacy, programming fundamentals, and essential software applications.',
            'image_id' => $mediaIds['cs-lab.jpg'] ?? null,
            'show_on_home' => 1,
            'show_on_infrastructure' => 0,
            'sort_order' => 4,
        ],
        [
            'slug' => 'parent-connect',
            'title' => 'Parent Connect',
            'summary' => 'We modernize school administration through technology, with our integrated Parent App. This app offers parents real-time access to essential student data—attendance, academic progress, and school announcements—to enhance communication and support home-school collaboration for better child success.',
            'image_id' => $mediaIds['parent-app.jpg'] ?? null,
            'image_contain' => 1,
            'show_on_home' => 1,
            'show_on_infrastructure' => 0,
            'sort_order' => 5,
        ],
        [
            'slug' => 'playground',
            'eyebrow' => 'ATHLETICS & RECREATION',
            'title' => 'Playground',
            'summary' => 'Recognizing the importance of physical health and sportsmanship, the school maintains an excellent outdoor facility. Dedicated time and coaching facilities are provided to help students develop physical fitness, discipline, team spirit, and leadership qualities through sports and recreational activities.',
            'body_html' => '<p>We believe that physical activity is integral to mental sharpness and well-being. Our campus boasts vast, well-maintained grounds and specialized facilities that cater to a wide range of athletic pursuits.</p>',
            'features' => [
                ['label' => 'Main Sports Field', 'detail' => 'A multi-purpose field designed for football, cricket, and athletic events, offering ample space for large group activities and annual sports days.'],
                ['label' => 'Outdoor Play Area', 'detail' => 'Safe, engaging equipment for our younger students (Primary Wing), encouraging development of gross motor skills in a fun environment.'],
            ],
            'closing_note' => 'These facilities are utilized for regular Physical Education classes, competitive training, and recreational activities, fostering teamwork, discipline, and a healthy, active lifestyle.',
            'image_id' => $mediaIds['playground.jpg'] ?? null,
            'show_on_home' => 1,
            'show_on_infrastructure' => 1,
            'sort_order' => 6,
            'infra_sort_order' => 2,
        ],
        [
            'slug' => 'safe-transport',
            'eyebrow' => 'STUDENT COMMUTE',
            'title' => 'Safe and Reliable Transport',
            'summary' => 'A modern, GPS-tracked fleet of school buses and vans supervised by trained drivers and attendants.',
            'body_html' => '<p>Understanding the logistical needs of our families, we operate a comprehensive and secure transport network for easy commuting. Our priority is the safety, timeliness, and comfort of every student.</p>',
            'features' => [
                ['label' => 'Fleet', 'detail' => 'A modern fleet of buses and vans, all meeting stringent safety standards and regularly maintained.'],
                ['label' => 'Safety Features', 'detail' => 'Every vehicle is equipped with GPS tracking for real-time monitoring and is supervised by trained drivers and a dedicated attendant/conductor.'],
                ['label' => 'Route Planning', 'detail' => 'Efficient route planning ensures optimal pickup and drop-off times across designated areas, minimizing travel time for students.'],
                ['label' => 'Communication', 'detail' => 'We ensure clear communication regarding route schedules and any unforeseen delays, providing peace of mind to parents.'],
            ],
            'image_id' => $mediaIds['fleet.jpg'] ?? null,
            'show_on_home' => 0,
            'show_on_infrastructure' => 1,
            'sort_order' => 7,
            'infra_sort_order' => 3,
        ],
    ];
    foreach ($facilities as $facility) {
        $facilityRepo->create($facility);
    }

    // 8. Activities (all 6 from extracurricular.html)
    $activityRepo = new ActivityRepository($schoolId, $pdo);
    $activities = [
        [
            'slug' => 'yoga',
            'eyebrow' => 'WELL-BEING',
            'title' => 'Yoga: Harmony of Mind and Body',
            'body_html' => '<p>The Yoga program offers students a vital pathway to inner stillness and physical strength. Through the practice of asanas (postures), students significantly improve their flexibility, balance, and posture, contributing to long-term physical health.</p>'
                . '<p>Crucially, the program focuses on pranayama (breathing techniques) and meditation, which are powerful tools for enhancing concentration, managing stress, and reducing anxiety. By dedicating time to mindful movement, students develop the focus necessary to excel in their academic pursuits and navigate the challenges of daily life with greater calm and clarity.</p>',
            'image_id' => $mediaIds['yoga.jpg'] ?? null,
            'aspect_ratio' => '3x2',
            'sort_order' => 1,
        ],
        [
            'slug' => 'bharatanatyam',
            'eyebrow' => 'CLASSICAL ARTS',
            'title' => 'Bharatanatyam: Expressing Culture and Discipline',
            'body_html' => '<p>Bharatanatyam is one of the world’s most sophisticated classical dance forms, offering students a deep connection to Indian culture, mythology, and art. The training is highly disciplined, requiring dedicated practice to master the intricate Adavus (footwork) and precise hand gestures (Mudras).</p>'
                . '<p>Beyond the physical benefits of improved grace, coordination, and stamina, the program cultivates exceptional focus and memory as students learn complex choreographies and the art of Abhinaya (facial expression) to convey stories. Participation in this class allows students to showcase their talent in annual cultural programs, celebrating a rich artistic heritage.</p>',
            'image_id' => $mediaIds['bharatanatyam.webp'] ?? null,
            'aspect_ratio' => '3x2',
            'sort_order' => 2,
        ],
        [
            'slug' => 'skating',
            'eyebrow' => 'SPORTS & AGILITY',
            'title' => 'Skating: Developing Balance and Agility',
            'body_html' => '<p>Skating provides a dynamic and exhilarating way for students to build physical fitness while developing critical motor skills. It is an excellent cardiovascular workout that significantly improves endurance, balance, and core strength.</p>'
                . '<p>The nature of the sport demands concentration and quick reactions, helping to sharpen the students’ agility and reflexes. Importantly, as students overcome the initial challenges and master the skill of gliding and turning, their self-confidence and perseverance receive a significant boost. Safety is paramount, with instruction provided by certified coaches and the mandatory use of appropriate protective gear.</p>',
            'image_id' => $mediaIds['skating.jpg'] ?? null,
            'aspect_ratio' => '4x3',
            'sort_order' => 3,
        ],
        [
            'slug' => 'karate',
            'eyebrow' => 'MARTIAL ARTS',
            'title' => 'Karate: Fostering Respect and Self-Control',
            'body_html' => '<p>The Karate program instills the fundamental values of discipline, respect, and self-control that extend far beyond the dojo. Students learn techniques for self-defense, providing them with the confidence and ability to ensure their personal safety.</p>'
                . '<p>Training in Katas (forms) and sparring drills systematically improves physical strength, endurance, and mental toughness. More than just a physical activity, Karate teaches students to follow strict etiquette, respect their instructors and peers, and understand that true strength lies in humility and the mastery of one’s own impulses. Regular belt examinations mark their progress and commitment to the martial art.</p>',
            'image_id' => $mediaIds['karate.webp'] ?? null,
            'aspect_ratio' => '3x2',
            'sort_order' => 4,
        ],
        [
            'slug' => 'ncc',
            'eyebrow' => 'LEADERSHIP & SERVICE',
            'title' => 'National Cadet Corps (NCC): Building Tomorrow\'s Leaders',
            'body_html' => '<p>The National Cadet Corps (NCC) is a premier youth development movement dedicated to molding young students into disciplined, patriotic, and responsible citizens.</p>'
                . '<p>The NCC curriculum focuses on fostering key values, including leadership, character development, social service, and a strong sense of national duty. Training includes drill, basic military training, adventure sports, and community development programs.</p>',
            'image_id' => $mediaIds['ncc.jpg'] ?? null,
            'aspect_ratio' => '4x3',
            'sort_order' => 5,
        ],
        [
            'slug' => 'silambam',
            'eyebrow' => 'HERITAGE SPORT',
            'title' => 'Silambam: The Ancient Art of the Stick',
            'body_html' => '<p>Unleash your strength, precision, and focus with Silambam, one of the world’s oldest martial arts! Develops exceptional agility, speed, and endurance. It is a full-body workout that improves cardiovascular health and muscle tone. Mastering complex techniques and footwork boosts self-esteem and discipline, teaching students how to move with purpose and confidence.</p>'
                . '<p>Connects students directly to the ancient history and culture of South India, fostering a sense of pride and respect for tradition.</p>',
            'image_id' => $mediaIds['silambam.jpg'] ?? null,
            'aspect_ratio' => '3x2',
            'sort_order' => 6,
        ],
    ];
    foreach ($activities as $activity) {
        $activityRepo->create($activity);
    }

    // 9. Academic Levels (all 4 from seed_data/academic_levels.php)
    $levelRepo = new AcademicLevelRepository($schoolId, $pdo);
    $levelsData = require __DIR__ . '/seed_data/academic_levels.php';
    foreach ($levelsData as $level) {
        $imageFile = $level['image_file'] ?? '';
        unset($level['image_file']);
        $level['image_id'] = $mediaIds[$imageFile] ?? null;
        $levelRepo->create($level);
    }

    // 10. Leaders (Founder + 4 Executive Board members from about.html)
    $leaderRepo = new LeaderRepository($schoolId, $pdo);
    $leaders = [
        [
            'name' => 'V.K. Chinnasamy Ex MP., MLA.',
            'role_title' => 'School Founder',
            'quote_eyebrow' => 'FOUNDER\'S MESSAGE',
            'quote_title' => 'Message from the Founder',
            'quote_html' => '<p>“Education is no longer just about the transfer of information; it is about the development of character and the agility to thrive in a changing world. When we founded this institution, our goal was to move beyond the textbook.</p>'
                . '<p>We believe in fostering an environment where curiosity is celebrated and failure is viewed as a stepping stone to innovation. By integrating critical thinking with a strong ethical foundation, we are not just teaching students to pass exams—we are preparing them to lead with purpose.</p>'
                . '<p>Thank you for trusting us with your child’s journey. Together, we are building a legacy of excellence.”</p>',
            'photo_id' => $mediaIds['founder.jpg'] ?? null,
            'is_founder' => 1,
            'show_in_board' => 1,
            'sort_order' => 1,
        ],
        [
            'name' => 'V.C. Sivakumar BA., BL.',
            'role_title' => 'Secretary',
            'photo_id' => $mediaIds['secretary.jpg'] ?? null,
            'is_founder' => 0,
            'show_in_board' => 1,
            'sort_order' => 2,
        ],
        [
            'name' => 'Mu. Uma MA., M.Sc., M.Phil., B.Ed.',
            'role_title' => 'Correspondent',
            'photo_id' => $mediaIds['correspondent.jpg'] ?? null,
            'is_founder' => 0,
            'show_in_board' => 1,
            'sort_order' => 3,
        ],
        [
            'name' => 'R. Easwari M.Sc., B.Ed.',
            'role_title' => 'Principal',
            'photo_id' => $mediaIds['principal.jpg'] ?? null,
            'is_founder' => 0,
            'show_in_board' => 1,
            'sort_order' => 4,
        ],
    ];
    foreach ($leaders as $leader) {
        $leaderRepo->create($leader);
    }

    // 11. Galleries & Gallery Items (8 items from index.html)
    $galleryRepo = new GalleryRepository($schoolId, $pdo);
    $galleryId = $galleryRepo->createGallery([
        'slug' => 'home-student-life',
        'eyebrow' => 'STUDENT LIFE',
        'title' => 'Beyond the Classroom: Life at KGMHSS',
        'description' => 'Campus extracurricular activities and student life gallery.',
    ]);
    $galleryItems = [
        ['silambam.jpg', 'Silambam', 'Silambam – Traditional Martial Art'],
        ['ncc.jpg', 'NCC', 'National Cadet Corps (NCC)'],
        ['skating-gallery.jpg', 'Skating', 'Skating – Balance and Agility'],
        ['yoga.jpg', 'Yoga', 'Yoga – Harmony of Mind and Body'],
        ['bharatanatyam.webp', 'Bharatanatyam', 'Bharatanatyam – Classical Dance'],
        ['karate.webp', 'Karate', 'Karate – Discipline and Self-Control'],
        ['activity.jpg', 'Student Activities', 'Student Activities and Cultural Life'],
        ['skating.jpg', 'Skating Practice', 'Skating Practice on Campus'],
    ];
    foreach ($galleryItems as $idx => [$imgFile, $caption, $lightboxAlt]) {
        if (isset($mediaIds[$imgFile])) {
            $galleryRepo->addItem([
                'gallery_id' => $galleryId,
                'media_id' => $mediaIds[$imgFile],
                'caption' => $caption,
                'lightbox_alt' => $lightboxAlt,
                'sort_order' => $idx + 1,
            ]);
        }
    }

    // 12. Downloads (School Brochure)
    $downloadRepo = new DownloadRepository($schoolId, $pdo);
    $downloadRepo->create([
        'slug' => 'school-brochure',
        'eyebrow' => 'PROSPECTUS',
        'title' => 'School Brochure',
        'description' => 'Explore our academic programs from Pre-Primary to Class XII, campus facilities, extra-curricular activities, and admission guidelines in our official school brochure.',
        'file_url' => 'https://www.kgschools.org/wp-content/uploads/2026/04/kgschool_broucher.pdf',
        'preview_image_id' => $mediaIds['brochure.webp'] ?? null,
        'cta_label' => 'Download Brochure',
        'sort_order' => 1,
    ]);

    // 13. Pages & Page Sections
    $pageRepo = new PageRepository($schoolId, $pdo);
    $pagesData = require __DIR__ . '/seed_data/pages.php';
    foreach ($pagesData as $pageData) {
        $sections = $pageData['sections'] ?? [];
        unset($pageData['sections']);
        $pageId = $pageRepo->createPage($pageData);

        foreach ($sections as $section) {
            $imageFile = $section['image_file'] ?? '';
            unset($section['image_file']);
            $section['page_id'] = $pageId;
            $section['image_id'] = $imageFile !== '' ? ($mediaIds[$imageFile] ?? null) : null;
            $pageRepo->addSection($section);
        }
    }

    // 14. Activity Log
    $logRepo = new ActivityLogRepository($schoolId, $pdo);
    $logRepo->log('seed.completed', 'school', $schoolId, 'Initial KG Matric Hr. Sec. School content seeded.', $adminUserId);

    echo "Seeded KG Matric Hr. Sec. School (school_id={$schoolId}) successfully.\n";
} catch (Throwable $e) {
    fwrite(STDERR, 'Seed failed: ' . $e->getMessage() . "\n");
    exit(1);
}
