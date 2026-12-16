<?php
/**
 * Database Connection & Data Provider Template
 * ADS 133 - Web Content Management System (WCMS) Portfolio
 * 
 * Supports MySQL PDO connection with an automatic fallback mock dataset
 * so the portfolio works immediately out of the box even before database setup!
 */

// Database Configuration (Reads from environment variables in production, falls back to local XAMPP)
define('DB_HOST', getenv('DB_HOST') !== false ? getenv('DB_HOST') : 'localhost');
define('DB_PORT', getenv('DB_PORT') !== false ? getenv('DB_PORT') : '3306');
define('DB_USER', getenv('DB_USER') !== false ? getenv('DB_USER') : 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_NAME', getenv('DB_NAME') !== false ? getenv('DB_NAME') : 'portfolio_wcms');

/**
 * Returns a PDO database connection if available, or null on failure.
 */
function get_db_connection() {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        // Enable TLS/SSL for cloud MySQL providers like TiDB Cloud (port 4000)
        if (DB_PORT === '4000' || getenv('DB_SSL') === 'true') {
            $caPath = getenv('DB_SSL_CA') ?: '/etc/ssl/certs/ca-certificates.crt';
            if (defined('PDO::MYSQL_ATTR_SSL_CA') && file_exists($caPath)) {
                $options[PDO::MYSQL_ATTR_SSL_CA] = $caPath;
            } elseif (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            }
        }

        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // Database not configured yet, fallback gracefully to mock template data
        return null;
    }
}

/**
 * Default Project Showcase Template Data
 * 5 Projects Developed: 3 Web Applications & 2 UI/UX Mobile
 * Featuring authentic screenshots: dictsaro.png, businesspermit.png, gymcenter.png, wmsuielect.png, sorty.png
 */
function get_default_projects() {
    return [
        [
            'id' => 1,
            'title' => 'DICT SARO Management Portal',
            'slug' => 'dict-saro-portal',
            'category' => 'Web Applications',
            'category_slug' => 'webapp',
            'summary' => 'Internal government management portal designed for tracking, processing, and monitoring Special Allotment Release Orders (SARO).',
            'description' => 'Developed during internship at the Department of Information and Communications Technology (DICT) in Zamboanga City to streamline allotment tracking, record verification, and document auditing across administrative workflows.',
            'challenge' => 'Manual paperwork and fragmented spreadsheets made tracking allotment releases prone to delays and record discrepancies.',
            'solution' => 'Engineered an accessible web platform with secure user authentication, indexed status logs, and instant allotment summary dashboards.',
            'client' => 'Department of Information and Communications Technology (DICT)',
            'year' => '2026',
            'role' => 'Web Developer Intern',
            'image' => 'assets/images/dictsaro.png',
            'technologies' => ['PHP', 'MySQL', 'JavaScript', 'HTML5 & CSS3', 'Tailwind CSS'],
            'metrics' => [
                'Tracking Speed' => 'Real-Time',
                'Record Accuracy' => '100%',
                'Audit Readiness' => 'Instant'
            ],
            'features' => [
                'Allotment tracking with real-time status progression indicators',
                'Secure role-based dashboard for administrative staff and officers',
                'Downloadable allotment logs and reporting summaries',
                'Responsive UI optimized for desktop and tablet office workstations'
            ],
            'demo_url' => '#',
            'github_url' => 'https://github.com/micseed',
            'is_featured' => true
        ],
        [
            'id' => 2,
            'title' => 'Business Permit & Licensing System',
            'slug' => 'business-permit-licensing-system',
            'category' => 'Web Applications',
            'category_slug' => 'webapp',
            'summary' => 'Comprehensive municipal web application for automated business permit applications, tax assessments, and approval tracking.',
            'description' => 'A centralized web application enabling local business owners to register accounts, submit regulatory verification credentials, and track permit renewal schedules transparently.',
            'challenge' => 'Long queues and manual verification bottlenecks at local licensing offices created friction for entrepreneurs.',
            'solution' => 'Constructed an end-to-end digital submission flow with structured document upload checks, automated assessment calculators, and administrative approval queues.',
            'client' => 'Local Government Case Study',
            'year' => '2025',
            'role' => 'Web Developer',
            'image' => 'assets/images/businesspermit.png',
            'technologies' => ['PHP', 'MySQL', 'JavaScript', 'CSS Grid', 'HTML5'],
            'metrics' => [
                'Processing Time' => '-45% Wait',
                'Data Validation' => 'Automated',
                'Uptime' => '99.9%'
            ],
            'features' => [
                'Online permit application form with instant requirement validation',
                'Administrative review queue with approval and revision notes',
                'Automated permit generation with verifiable authorization details',
                'Responsive design accessible across all modern web browsers'
            ],
            'demo_url' => '#',
            'github_url' => 'https://github.com/micseed',
            'is_featured' => true
        ],
        [
            'id' => 5,
            'title' => 'Sorty Mobile Application',
            'slug' => 'sorty-mobile-app',
            'category' => 'UI/UX Mobile',
            'category_slug' => 'uiux',
            'summary' => 'Intuitive smart task classification and sorting mobile interface with tactile feedback and minimalist aesthetic.',
            'description' => 'A mobile product UI designed to streamline item organization and task prioritization through color-coded sorting buckets, fluid gestures, and instant feedback.',
            'challenge' => 'Traditional productivity tools feel cluttered and overwhelm users with too many configuration steps.',
            'solution' => 'Created a minimalist UI centered around intuitive categorization gestures, micro-feedback, and clean visual hierarchy.',
            'client' => 'Mobile Innovation Project',
            'year' => '2025',
            'role' => 'UI/UX Designer',
            'image' => 'assets/images/sorty.png',
            'technologies' => ['Figma', 'Mobile UI', 'Interaction Design', 'Wireframing'],
            'metrics' => [
                'Satisfaction' => '4.9 / 5.0',
                'Simplicity Score' => 'Top Rated',
                'Fidelity' => 'High-Fidelity'
            ],
            'features' => [
                'Gesture-driven category sorting and drag-and-drop workflows',
                'Minimalist visual aesthetic reducing cognitive load',
                'Adaptive dark and light color palettes',
                'Haptic-inspired tactile UI states and smooth transitions'
            ],
            'demo_url' => '#',
            'github_url' => 'https://github.com/micseed',
            'is_featured' => true
        ],
        [
            'id' => 3,
            'title' => 'Gym Center Management System',
            'slug' => 'gym-center-management-system',
            'category' => 'Web Applications',
            'category_slug' => 'webapp',
            'summary' => 'Member subscription tracker, workout scheduling, and fitness facility administration web portal.',
            'description' => 'A modern full-stack web application engineered to handle gym member enrollment, attendance check-ins, personal trainer slot reservations, and membership plan billing cycles.',
            'challenge' => 'Gym staff struggled to track expired memberships, trainer assignments, and facility capacity simultaneously.',
            'solution' => 'Implemented an intuitive web dashboard with member profile status cards, renewal reminders, and calendar booking slots.',
            'client' => 'Fitness & Health Business Project',
            'year' => '2024',
            'role' => 'Web Developer',
            'image' => 'assets/images/gymcenter.png',
            'technologies' => ['PHP', 'MySQL', 'JavaScript', 'Tailwind CSS', 'HTML5'],
            'metrics' => [
                'Booking Speed' => '< 30s',
                'Member Retention' => '94%',
                'Performance Score' => '98/100'
            ],
            'features' => [
                'Member database with active/expired subscription alerts',
                'Trainer appointment booking with slot availability locks',
                'Revenue and plan overview reporting dashboard',
                'Sleek dark and light mode interface for gym reception front desks'
            ],
            'demo_url' => '#',
            'github_url' => 'https://github.com/micseed',
            'is_featured' => true
        ],
        [
            'id' => 4,
            'title' => 'WMSU i-Elect Mobile Voting App',
            'slug' => 'wmsu-ielect-mobile-voting',
            'category' => 'UI/UX Mobile',
            'category_slug' => 'uiux',
            'summary' => 'Secure student council mobile voting interface designed for transparent, authenticated campus elections.',
            'description' => 'A human-centered mobile application UI crafted for Western Mindanao State University students to participate in campus elections seamlessly from their smartphones.',
            'challenge' => 'Low voter turnout caused by long ballot lines and lack of candidate information accessible on mobile devices.',
            'solution' => 'Designed a friction-free mobile experience with student biometric/ID verification, comprehensive candidate policy cards, and instant ballot confirmation.',
            'client' => 'Western Mindanao State University',
            'year' => '2024',
            'role' => 'UI/UX Designer',
            'image' => 'assets/images/wmsuielect.png',
            'technologies' => ['Figma', 'UI/UX Design', 'Mobile Prototyping', 'Design Systems'],
            'metrics' => [
                'Usability Score' => '98/100',
                'Vote Completion' => '< 2 Mins',
                'Fidelity' => 'High-Fidelity'
            ],
            'features' => [
                'One-tap student verification and ballot access',
                'Candidate platform browsing with position category tabs',
                'Visual ballot review before final submission',
                'Accessible high-contrast UI tailored for mobile screens'
            ],
            'demo_url' => '#',
            'github_url' => 'https://github.com/micseed',
            'is_featured' => true
        ]
    ];
}

define('PROJECTS_JSON_FILE', __DIR__ . '/../data/projects.json');

/**
 * Retrieve all projects from MySQL DB or persistent data/projects.json
 */
function get_all_projects($featured_only = false) {
    $db = get_db_connection();
    if ($db) {
        try {
            $query = "SELECT * FROM projects";
            if ($featured_only) {
                $query .= " WHERE is_featured = 1";
            }
            $query .= " ORDER BY year DESC, id ASC";
            $stmt = $db->query($query);
            $results = $stmt->fetchAll();
            if (!empty($results)) {
                foreach ($results as &$project) {
                    if (isset($project['technologies']) && is_string($project['technologies'])) {
                        $project['technologies'] = json_decode($project['technologies'], true) ?: explode(',', $project['technologies']);
                    }
                    if (isset($project['metrics']) && is_string($project['metrics'])) {
                        $project['metrics'] = json_decode($project['metrics'], true) ?: [];
                    }
                    if (isset($project['features']) && is_string($project['features'])) {
                        $project['features'] = json_decode($project['features'], true) ?: [];
                    }
                }
                return $results;
            }
        } catch (Exception $e) {
            // fallback to JSON
        }
    }

    // Persistent JSON Storage
    if (file_exists(PROJECTS_JSON_FILE)) {
        $raw = @file_get_contents(PROJECTS_JSON_FILE);
        if ($raw) {
            $items = json_decode($raw, true);
            if (is_array($items) && !empty($items)) {
                // Sort chronologically by year descending (newest first)
                usort($items, function($a, $b) {
                    $yearA = (int)preg_replace('/[^0-9]/', '', $a['year'] ?? '0');
                    $yearB = (int)preg_replace('/[^0-9]/', '', $b['year'] ?? '0');
                    if ($yearA === $yearB) {
                        return ($a['id'] ?? 0) <=> ($b['id'] ?? 0);
                    }
                    return $yearB <=> $yearA;
                });
                if ($featured_only) {
                    return array_values(array_filter($items, fn($p) => !empty($p['is_featured'])));
                }
                return $items;
            }
        }
    }

    // First run fallback: seed JSON file with defaults
    $all = get_default_projects();
    save_all_projects_to_json($all);

    if ($featured_only) {
        return array_values(array_filter($all, fn($p) => !empty($p['is_featured'])));
    }
    return $all;
}

/**
 * Save array of projects to data/projects.json
 */
function save_all_projects_to_json(array $projects) {
    $dir = dirname(PROJECTS_JSON_FILE);
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    return (bool)@file_put_contents(
        PROJECTS_JSON_FILE,
        json_encode(array_values($projects), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    );
}

/**
 * Fetch single project by ID or slug
 */
function get_project_by_id($id_or_slug) {
    $all = get_all_projects();
    foreach ($all as $item) {
        if (is_numeric($id_or_slug) && (int)$item['id'] === (int)$id_or_slug) {
            return $item;
        }
        if (isset($item['slug']) && $item['slug'] === $id_or_slug) {
            return $item;
        }
    }
    return $all[0] ?? null;
}

/**
 * Save a single project (Create or Update)
 */
function save_project(array $data, $id = null) {
    $projects = get_all_projects();
    $db = get_db_connection();

    // Ensure technology and feature arrays
    if (is_string($data['technologies'] ?? null)) {
        $data['technologies'] = array_values(array_filter(array_map('trim', explode(',', $data['technologies']))));
    }
    if (is_string($data['features'] ?? null)) {
        $data['features'] = array_values(array_filter(array_map('trim', explode("\n", $data['features']))));
    }

    // Auto-generate slug if missing
    if (empty($data['slug']) && !empty($data['title'])) {
        $data['slug'] = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['title']), '-'));
    }

    if ($id) {
        // UPDATE existing
        $found = false;
        foreach ($projects as $k => $item) {
            if ((int)$item['id'] === (int)$id) {
                $data['id'] = (int)$id;
                $projects[$k] = array_merge($item, $data);
                $found = true;
                break;
            }
        }
        if (!$found) {
            $data['id'] = (int)$id;
            $projects[] = $data;
        }

        // Also update in MySQL if available
        if ($db) {
            try {
                $stmt = $db->prepare("
                    UPDATE projects 
                    SET title = ?, slug = ?, category = ?, category_slug = ?, year = ?, client = ?, role = ?, 
                        image = ?, summary = ?, description = ?, challenge = ?, solution = ?, 
                        technologies = ?, features = ?, is_featured = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $data['title'] ?? '',
                    $data['slug'] ?? '',
                    $data['category'] ?? 'Web Applications',
                    $data['category_slug'] ?? 'webapp',
                    $data['year'] ?? date('Y'),
                    $data['client'] ?? '',
                    $data['role'] ?? '',
                    $data['image'] ?? '',
                    $data['summary'] ?? '',
                    $data['description'] ?? '',
                    $data['challenge'] ?? '',
                    $data['solution'] ?? '',
                    json_encode($data['technologies'] ?? []),
                    json_encode($data['features'] ?? []),
                    !empty($data['is_featured']) ? 1 : 0,
                    $id
                ]);
            } catch (Exception $e) {}
        }

    } else {
        // CREATE new
        $maxId = 0;
        foreach ($projects as $item) {
            if (isset($item['id']) && (int)$item['id'] > $maxId) {
                $maxId = (int)$item['id'];
            }
        }
        $newId = $maxId + 1;
        $data['id'] = $newId;
        $projects[] = $data;

        // Also insert to MySQL if available
        if ($db) {
            try {
                $stmt = $db->prepare("
                    INSERT INTO projects (id, title, slug, category, category_slug, year, client, role, image, summary, description, challenge, solution, technologies, features, is_featured)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $newId,
                    $data['title'] ?? '',
                    $data['slug'] ?? '',
                    $data['category'] ?? 'Web Applications',
                    $data['category_slug'] ?? 'webapp',
                    $data['year'] ?? date('Y'),
                    $data['client'] ?? '',
                    $data['role'] ?? '',
                    $data['image'] ?? '',
                    $data['summary'] ?? '',
                    $data['description'] ?? '',
                    $data['challenge'] ?? '',
                    $data['solution'] ?? '',
                    json_encode($data['technologies'] ?? []),
                    json_encode($data['features'] ?? []),
                    !empty($data['is_featured']) ? 1 : 0
                ]);
            } catch (Exception $e) {}
        }
    }

    save_all_projects_to_json($projects);
    return $data['id'] ?? $id;
}

/**
 * Delete a project by ID
 */
function delete_project($id) {
    $projects = get_all_projects();
    $filtered = array_values(array_filter($projects, fn($p) => (int)$p['id'] !== (int)$id));
    save_all_projects_to_json($filtered);

    $db = get_db_connection();
    if ($db) {
        try {
            $stmt = $db->prepare("DELETE FROM projects WHERE id = ?");
            $stmt->execute([$id]);
        } catch (Exception $e) {}
    }
    return true;
}

/**
 * Handle project photo upload and return path relative to web root
 */
function handle_project_image_upload($fieldName = 'project_image', $default = '') {
    if (!isset($_FILES[$fieldName]) || empty($_FILES[$fieldName]['name'])) {
        return $default;
    }

    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return $default;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
    if (!in_array($ext, $allowed)) {
        return $default;
    }

    $uploadDir = __DIR__ . '/../assets/images/';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0777, true);
    }

    $cleanName = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
    $filename = 'project_' . time() . '_' . substr($cleanName, 0, 20) . '.' . $ext;
    $targetPath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return 'assets/images/' . $filename;
    }

    return $default;
}
