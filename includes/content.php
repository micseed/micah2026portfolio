<?php
/**
 * Site Content Provider & Persistence Layer
 * ADS 133 - Web Content Management System (WCMS)
 * 
 * Handles persistent storage of site section contents (Hero, About, Skills, Experience, Education)
 * with dual-sync: MySQL Database (when connected) + persistent data/content.json fallback.
 */

require_once __DIR__ . '/db.php';

define('CONTENT_JSON_FILE', __DIR__ . '/../data/content.json');

/**
 * Default content dictionary
 */
function get_default_site_content() {
    return [
        'hero' => [
            'name' => 'Micah Sedigo',
            'role_headline' => 'Web Developer & UI/UX Designer',
            'intro' => "Hello! I'm Micah Sedigo, a Web Developer & UI/UX Designer.",
            'bio' => "I bridge the gap between robust server-side architecture and refined, human-centric user interfaces.",
            'years_exp' => '3+',
            'years_label' => 'Years Experience',
            'projects_count' => '5',
            'projects_label' => 'Projects Developed',
            'location' => 'Zamboanga City, Philippines',
            'availability' => 'Direct availability from Zamboanga City, Philippines',
            'email' => 'micahsedigo200615@gmail.com',
            'github' => 'https://github.com/micseed',
            'linkedin' => 'https://www.linkedin.com/in/micah-sedigo-6b2926383?utm_source=share_via&utm_content=profile&utm_medium=member_android',
            'avatar' => 'assets/images/MicahSedigo_Photo.jpg'
        ],
        'about' => [
            'bio_title' => 'Driven by Craftsmanship & Precision',
            'bio_p1' => "I specialize in building full-stack web applications that don't compromise on speed, accessibility, or visual elegance. From conceptualizing responsive interface workflows to optimizing database query executions in PHP and MySQL, I strive for clean, maintainable architecture.",
            'bio_p2' => "Currently expanding my expertise in progressive UI frameworks to deliver digital experiences that delight users and scale seamlessly.",
            'principles' => [
                'Clean Architecture',
                'High Performance First',
                'Accessible & Responsive',
                'Secure by Design'
            ],
            'key_tech' => [
                'PHP',
                'MySQL',
                'JavaScript',
                'HTML5 & CSS3',
                'Tailwind CSS',
                'Git & GitHub'
            ]
        ],
        'skills' => [
            [
                'id' => 1,
                'slug' => 'frontend',
                'title' => 'Frontend Engineering',
                'subtitle' => 'UI, UX & Interactivity',
                'skills' => [
                    'HTML5 / Semantic Markup',
                    'Modern CSS3 & Grid',
                    'JavaScript',
                    'Responsive Web Design',
                    'Tailwind CSS'
                ]
            ],
            [
                'id' => 2,
                'slug' => 'backend',
                'title' => 'Backend & Database',
                'subtitle' => 'Data, Logic & Security',
                'skills' => [
                    'PHP',
                    'MySQL & MariaDB',
                    'PDO Prepared Statements',
                    'Session & Auth Tokens',
                    'CRUD Management'
                ]
            ],
            [
                'id' => 3,
                'slug' => 'tools',
                'title' => 'Tools & Best Practices',
                'subtitle' => 'DevOps & Prototyping',
                'skills' => [
                    'Git / GitHub Versioning',
                    'XAMPP / Apache',
                    'VS Code & Extensions',
                    'Postman API Testing',
                    'Figma Wireframing'
                ]
            ]
        ],
        'experience' => [
            [
                'id' => 1,
                'tag' => 'Internship',
                'title' => 'Web Developer Intern',
                'year' => '2026',
                'org' => 'Department of Information and Communications Technology (DICT)',
                'location' => 'Barangay Talon-Talon, Zamboanga City',
                'duties' => [
                    'Collaborated on government web systems, contributing to frontend interactivity and backend data flow.',
                    'Built and styled responsive page components using HTML5, modern CSS, JavaScript, and PHP.',
                    'Participated in code reviews and standardizing digital service delivery interfaces.'
                ]
            ],
            [
                'id' => 2,
                'tag' => 'Internship',
                'title' => 'UI/UX Designer Intern',
                'year' => '2026',
                'org' => 'Department of Information and Communications Technology (DICT)',
                'location' => 'Barangay Talon-Talon, Zamboanga City',
                'duties' => [
                    'Formulated user flows, wireframes, and high-fidelity prototypes in Figma for digital government tools.',
                    'Conducted usability walkthroughs to ensure human-centered accessibility and intuitive navigation.',
                    'Created consistent visual design system tokens, typography scales, and interface component kits.'
                ]
            ]
        ],
        'education' => [
            'degree' => [
                'tag' => 'Degree Program',
                'title' => 'Bachelor of Science in Computer Science',
                'year' => 'Undergraduate',
                'org' => 'Western Mindanao State University',
                'location' => 'Normal Road, Barangay Baliwasan, Zamboanga City',
                'points' => [
                    'Comprehensive study of software engineering principles, algorithms, data structures, and database systems.',
                    'Active involvement in web development coursework, interface design research, and computer systems architecture.'
                ]
            ],
            'achievement' => [
                'tag' => 'Hackathon Achievement',
                'badge' => 'Hackathon Champion',
                'title' => 'Champion — "Build With A.I Hackathon"',
                'year' => '2026',
                'org' => 'Google Developer Groups Zamboanga',
                'location' => 'KCC Mall de Zamboanga, Zamboanga City',
                'points' => [
                    'Awarded 1st Place Champion for developing an innovative artificial intelligence solution addressing community workflow challenges.',
                    'Engineered an interactive product prototype under competitive time constraints, presenting to technical judges and industry leaders.'
                ]
            ]
        ]
    ];
}

/**
 * Ensure database tables exist if MySQL is active
 */
function ensure_content_tables($db) {
    if (!$db) return;
    try {
        $db->exec("
            CREATE TABLE IF NOT EXISTS `site_profile` (
              `id` INT PRIMARY KEY DEFAULT 1,
              `name` VARCHAR(150) NOT NULL,
              `role_headline` VARCHAR(255) NOT NULL,
              `intro` TEXT NOT NULL,
              `bio` TEXT NOT NULL,
              `years_exp` VARCHAR(50) DEFAULT '3+',
              `years_label` VARCHAR(100) DEFAULT 'Years Experience',
              `projects_count` VARCHAR(50) DEFAULT '5',
              `projects_label` VARCHAR(100) DEFAULT 'Projects Developed',
              `location` VARCHAR(150) DEFAULT 'Zamboanga City, Philippines',
              `availability` VARCHAR(255) DEFAULT 'Direct availability from Zamboanga City, Philippines',
              `email` VARCHAR(150) DEFAULT 'micahsedigo200615@gmail.com',
              `github` VARCHAR(255) DEFAULT 'https://github.com/micseed',
              `linkedin` VARCHAR(255) DEFAULT NULL,
              `avatar` VARCHAR(255) DEFAULT 'assets/images/MicahSedigo_Photo.jpg',
              `bio_title` VARCHAR(255) DEFAULT 'Driven by Craftsmanship & Precision',
              `bio_p1` TEXT DEFAULT NULL,
              `bio_p2` TEXT DEFAULT NULL,
              `principles` JSON DEFAULT NULL,
              `key_tech` JSON DEFAULT NULL,
              `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            CREATE TABLE IF NOT EXISTS `skill_categories` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `slug` VARCHAR(50) DEFAULT NULL,
              `title` VARCHAR(150) NOT NULL,
              `subtitle` VARCHAR(255) DEFAULT NULL,
              `skills` JSON NOT NULL,
              `sort_order` INT DEFAULT 0
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            CREATE TABLE IF NOT EXISTS `experiences` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `tag` VARCHAR(50) DEFAULT 'Internship',
              `title` VARCHAR(150) NOT NULL,
              `org` VARCHAR(255) NOT NULL,
              `location` VARCHAR(255) DEFAULT 'Zamboanga City, Philippines',
              `year` VARCHAR(50) DEFAULT '2026',
              `duties` JSON NOT NULL,
              `sort_order` INT DEFAULT 0
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            CREATE TABLE IF NOT EXISTS `education_credentials` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `section_type` ENUM('degree', 'achievement', 'credential') NOT NULL DEFAULT 'degree',
              `tag` VARCHAR(100) DEFAULT 'Degree Program',
              `badge` VARCHAR(100) DEFAULT NULL,
              `title` VARCHAR(255) NOT NULL,
              `org` VARCHAR(255) NOT NULL,
              `location` VARCHAR(255) DEFAULT NULL,
              `year` VARCHAR(50) DEFAULT '2026',
              `points` JSON DEFAULT NULL,
              `sort_order` INT DEFAULT 0
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
    } catch (Exception $e) {}
}

/**
 * Retrieve site content from MySQL Database or JSON file fallback
 */
function get_site_content() {
    $db = get_db_connection();
    if ($db) {
        try {
            ensure_content_tables($db);

            // Fetch Profile
            $stmt = $db->query("SELECT * FROM site_profile WHERE id = 1 LIMIT 1");
            $profRow = $stmt->fetch();

            // Fetch Skills
            $stmt = $db->query("SELECT * FROM skill_categories ORDER BY sort_order ASC, id ASC");
            $skillRows = $stmt->fetchAll();

            // Fetch Experiences
            $stmt = $db->query("SELECT * FROM experiences ORDER BY sort_order ASC, id ASC");
            $expRows = $stmt->fetchAll();

            // Fetch Education
            $stmt = $db->query("SELECT * FROM education_credentials ORDER BY sort_order ASC, id ASC");
            $eduRows = $stmt->fetchAll();

            if ($profRow) {
                $assembled = [
                    'hero' => [
                        'name' => $profRow['name'],
                        'role_headline' => $profRow['role_headline'],
                        'intro' => $profRow['intro'],
                        'bio' => $profRow['bio'],
                        'years_exp' => $profRow['years_exp'],
                        'years_label' => $profRow['years_label'],
                        'projects_count' => $profRow['projects_count'],
                        'projects_label' => $profRow['projects_label'],
                        'location' => $profRow['location'],
                        'availability' => $profRow['availability'],
                        'email' => $profRow['email'],
                        'github' => $profRow['github'],
                        'linkedin' => $profRow['linkedin'],
                        'avatar' => $profRow['avatar']
                    ],
                    'about' => [
                        'bio_title' => $profRow['bio_title'],
                        'bio_p1' => $profRow['bio_p1'],
                        'bio_p2' => $profRow['bio_p2'],
                        'principles' => json_decode($profRow['principles'], true) ?: [],
                        'key_tech' => json_decode($profRow['key_tech'], true) ?: []
                    ],
                    'skills' => [],
                    'experience' => [],
                    'education' => ['degree' => null, 'achievement' => null, 'extra' => []]
                ];

                foreach ($skillRows as $sr) {
                    $assembled['skills'][] = [
                        'id' => $sr['id'],
                        'slug' => $sr['slug'] ?? ('cat_' . $sr['id']),
                        'title' => $sr['title'],
                        'subtitle' => $sr['subtitle'],
                        'skills' => json_decode($sr['skills'], true) ?: []
                    ];
                }

                foreach ($expRows as $er) {
                    $assembled['experience'][] = [
                        'id' => $er['id'],
                        'tag' => $er['tag'],
                        'title' => $er['title'],
                        'year' => $er['year'],
                        'org' => $er['org'],
                        'location' => $er['location'],
                        'duties' => json_decode($er['duties'], true) ?: []
                    ];
                }

                foreach ($eduRows as $ed) {
                    $item = [
                        'id' => $ed['id'],
                        'tag' => $ed['tag'],
                        'badge' => $ed['badge'],
                        'title' => $ed['title'],
                        'year' => $ed['year'],
                        'org' => $ed['org'],
                        'location' => $ed['location'],
                        'points' => json_decode($ed['points'], true) ?: []
                    ];
                    if ($ed['section_type'] === 'degree') {
                        $assembled['education']['degree'] = $item;
                    } elseif ($ed['section_type'] === 'achievement') {
                        $assembled['education']['achievement'] = $item;
                    } else {
                        $assembled['education']['extra'][] = $item;
                    }
                }

                return $assembled;
            }
        } catch (Exception $e) {}
    }

    // JSON file retrieval
    if (file_exists(CONTENT_JSON_FILE)) {
        $raw = @file_get_contents(CONTENT_JSON_FILE);
        if ($raw) {
            $data = json_decode($raw, true);
            if (is_array($data)) {
                $defaults = get_default_site_content();
                return array_replace_recursive($defaults, $data);
            }
        }
    }

    // Default initialization
    $defaults = get_default_site_content();
    save_site_content($defaults);
    return $defaults;
}

/**
 * Save site content to JSON file AND MySQL Database
 */
function save_site_content(array $data) {
    // 1. Save to JSON File
    $dir = dirname(CONTENT_JSON_FILE);
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    $fileSaved = (bool)@file_put_contents(
        CONTENT_JSON_FILE,
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    );

    // 2. Sync to MySQL Database if connected
    $db = get_db_connection();
    if ($db) {
        try {
            ensure_content_tables($db);

            // Sync Profile
            if (!empty($data['hero'])) {
                $h = $data['hero'];
                $a = $data['about'] ?? [];
                $stmt = $db->prepare("
                    INSERT INTO site_profile (id, name, role_headline, intro, bio, years_exp, years_label, projects_count, projects_label, location, availability, email, github, linkedin, avatar, bio_title, bio_p1, bio_p2, principles, key_tech)
                    VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        name = VALUES(name), role_headline = VALUES(role_headline), intro = VALUES(intro), bio = VALUES(bio),
                        years_exp = VALUES(years_exp), years_label = VALUES(years_label), projects_count = VALUES(projects_count), projects_label = VALUES(projects_label),
                        location = VALUES(location), availability = VALUES(availability), email = VALUES(email), github = VALUES(github),
                        linkedin = VALUES(linkedin), avatar = VALUES(avatar), bio_title = VALUES(bio_title), bio_p1 = VALUES(bio_p1),
                        bio_p2 = VALUES(bio_p2), principles = VALUES(principles), key_tech = VALUES(key_tech)
                ");
                $stmt->execute([
                    $h['name'] ?? '',
                    $h['role_headline'] ?? '',
                    $h['intro'] ?? '',
                    $h['bio'] ?? '',
                    $h['years_exp'] ?? '3+',
                    $h['years_label'] ?? 'Years Experience',
                    $h['projects_count'] ?? '5',
                    $h['projects_label'] ?? 'Projects Developed',
                    $h['location'] ?? '',
                    $h['availability'] ?? '',
                    $h['email'] ?? '',
                    $h['github'] ?? '',
                    $h['linkedin'] ?? '',
                    $h['avatar'] ?? 'assets/images/MicahSedigo_Photo.jpg',
                    $a['bio_title'] ?? '',
                    $a['bio_p1'] ?? '',
                    $a['bio_p2'] ?? '',
                    json_encode($a['principles'] ?? []),
                    json_encode($a['key_tech'] ?? [])
                ]);
            }

            // Sync Skills
            if (isset($data['skills']) && is_array($data['skills'])) {
                $db->exec("TRUNCATE TABLE skill_categories");
                $stmt = $db->prepare("
                    INSERT INTO skill_categories (slug, title, subtitle, skills, sort_order)
                    VALUES (?, ?, ?, ?, ?)
                ");
                foreach ($data['skills'] as $i => $cat) {
                    $stmt->execute([
                        $cat['slug'] ?? ('cat_' . ($i + 1)),
                        $cat['title'] ?? '',
                        $cat['subtitle'] ?? '',
                        json_encode($cat['skills'] ?? []),
                        $i + 1
                    ]);
                }
            }

            // Sync Experiences
            if (isset($data['experience']) && is_array($data['experience'])) {
                $db->exec("TRUNCATE TABLE experiences");
                $stmt = $db->prepare("
                    INSERT INTO experiences (tag, title, org, location, year, duties, sort_order)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                foreach ($data['experience'] as $i => $exp) {
                    $stmt->execute([
                        $exp['tag'] ?? 'Internship',
                        $exp['title'] ?? '',
                        $exp['org'] ?? '',
                        $exp['location'] ?? '',
                        $exp['year'] ?? '',
                        json_encode($exp['duties'] ?? []),
                        $i + 1
                    ]);
                }
            }

            // Sync Education
            if (isset($data['education']) && is_array($data['education'])) {
                $db->exec("TRUNCATE TABLE education_credentials");
                $stmt = $db->prepare("
                    INSERT INTO education_credentials (section_type, tag, badge, title, org, location, year, points, sort_order)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                if (!empty($data['education']['degree'])) {
                    $deg = $data['education']['degree'];
                    $stmt->execute([
                        'degree',
                        $deg['tag'] ?? 'Degree Program',
                        null,
                        $deg['title'] ?? '',
                        $deg['org'] ?? '',
                        $deg['location'] ?? '',
                        $deg['year'] ?? '',
                        json_encode($deg['points'] ?? []),
                        1
                    ]);
                }
                if (!empty($data['education']['achievement'])) {
                    $ach = $data['education']['achievement'];
                    $stmt->execute([
                        'achievement',
                        $ach['tag'] ?? 'Hackathon Achievement',
                        $ach['badge'] ?? '🏆 Hackathon Achievement',
                        $ach['title'] ?? '',
                        $ach['org'] ?? '',
                        $ach['location'] ?? '',
                        $ach['year'] ?? '',
                        json_encode($ach['points'] ?? []),
                        2
                    ]);
                }
                if (!empty($data['education']['extra']) && is_array($data['education']['extra'])) {
                    foreach ($data['education']['extra'] as $idx => $cred) {
                        $stmt->execute([
                            'credential',
                            $cred['tag'] ?? 'Professional Certification',
                            $cred['badge'] ?? '',
                            $cred['title'] ?? '',
                            $cred['org'] ?? '',
                            $cred['location'] ?? '',
                            $cred['year'] ?? '',
                            json_encode($cred['points'] ?? []),
                            3 + $idx
                        ]);
                    }
                }
            }

        } catch (Exception $e) {}
    }

    return $fileSaved;
}
