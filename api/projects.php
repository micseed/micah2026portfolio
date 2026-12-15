<?php
/**
 * RESTful API Endpoint for Projects Showcase
 * ADS 133 - Web Content Management System (WCMS)
 * Supports full CRUD: GET, POST, PUT, DELETE
 */

// Set CORS and JSON Response Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle Preflight OPTIONS Request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    echo json_encode(["status" => "success", "message" => "Preflight OK"]);
    exit;
}

require_once __DIR__ . '/../includes/db.php';

// Detect Method (Supports X-HTTP-Method-Override header or _method param)
$method = $_SERVER['REQUEST_METHOD'];
if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
    $method = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
} elseif ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
}

// Helper to find exact project by ID or slug without fallback
function find_project($id_or_slug) {
    $all = get_all_projects();
    foreach ($all as $item) {
        if (is_numeric($id_or_slug) && (int)$item['id'] === (int)$id_or_slug) {
            return $item;
        }
        if (isset($item['slug']) && $item['slug'] === $id_or_slug) {
            return $item;
        }
    }
    return null;
}

// Helper to parse input payload (JSON or Form Data)
function get_request_data() {
    $raw = file_get_contents('php://input');
    $jsonData = json_decode($raw, true);
    if (is_array($jsonData)) {
        return $jsonData;
    }
    if (!empty($_POST)) {
        return $_POST;
    }
    // Parse urlencoded raw body (for PUT/DELETE forms)
    parse_str($raw, $parsed);
    return is_array($parsed) ? $parsed : [];
}

try {
    switch ($method) {

        // =====================================================================
        // 1. GET: Retrieve All Projects or a Single Project by ID
        // =====================================================================
        case 'GET':
            // Check if specific ID is requested
            if (isset($_GET['id']) && trim($_GET['id']) !== '') {
                $id = $_GET['id'];
                $project = find_project($id);

                if (!$project) {
                    http_response_code(404);
                    echo json_encode([
                        "status" => "error",
                        "message" => "Project with ID '{$id}' was not found."
                    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                    exit;
                }

                http_response_code(200);
                echo json_encode([
                    "status" => "success",
                    "data" => $project
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                exit;
            }

            // Retrieve all projects with optional filtering
            $projects = get_all_projects();

            // Filter by category slug or name if provided
            if (isset($_GET['category']) && trim($_GET['category']) !== '' && $_GET['category'] !== 'all') {
                $catFilter = strtolower(trim($_GET['category']));
                $projects = array_values(array_filter($projects, function ($p) use ($catFilter) {
                    $pCat = strtolower($p['category'] ?? '');
                    $pSlug = strtolower($p['category_slug'] ?? '');
                    return ($pCat === $catFilter || $pSlug === $catFilter);
                }));
            }

            // Filter by search query if provided
            if (isset($_GET['search']) && trim($_GET['search']) !== '') {
                $q = strtolower(trim($_GET['search']));
                $projects = array_values(array_filter($projects, function ($p) use ($q) {
                    $techs = is_array($p['technologies'] ?? []) ? implode(' ', $p['technologies']) : '';
                    $searchable = strtolower(($p['title'] ?? '') . ' ' . ($p['summary'] ?? '') . ' ' . ($p['client'] ?? '') . ' ' . $techs);
                    return strpos($searchable, $q) !== false;
                }));
            }

            // Limit results if provided
            if (isset($_GET['limit']) && is_numeric($_GET['limit']) && (int)$_GET['limit'] > 0) {
                $projects = array_slice($projects, 0, (int)$_GET['limit']);
            }

            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "count" => count($projects),
                "data" => $projects
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            break;

        // =====================================================================
        // 2. POST: Create a New Project
        // =====================================================================
        case 'POST':
            $data = get_request_data();

            // Validation: Title is required
            if (empty($data['title']) || trim($data['title']) === '') {
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Validation failed: 'title' field is required."
                ], JSON_PRETTY_PRINT);
                exit;
            }

            // Default fields and sanitization
            $newProject = [
                'title'         => trim($data['title']),
                'category'      => trim($data['category'] ?? 'Web Applications'),
                'category_slug' => trim($data['category_slug'] ?? 'webapp'),
                'year'          => trim($data['year'] ?? date('Y')),
                'client'        => trim($data['client'] ?? 'Independent Project'),
                'role'          => trim($data['role'] ?? 'Developer & Designer'),
                'image'         => trim($data['image'] ?? 'assets/images/placeholder.png'),
                'summary'       => trim($data['summary'] ?? ''),
                'description'   => trim($data['description'] ?? ''),
                'challenge'     => trim($data['challenge'] ?? ''),
                'solution'      => trim($data['solution'] ?? ''),
                'technologies'  => is_array($data['technologies'] ?? null) 
                                    ? $data['technologies'] 
                                    : (is_string($data['technologies'] ?? null) ? array_map('trim', explode(',', $data['technologies'])) : ['PHP', 'MySQL', 'JavaScript']),
                'features'      => is_array($data['features'] ?? null) 
                                    ? $data['features'] 
                                    : (is_string($data['features'] ?? null) ? array_map('trim', explode("\n", $data['features'])) : []),
                'demo_url'      => trim($data['demo_url'] ?? '#'),
                'github_url'    => trim($data['github_url'] ?? 'https://github.com/micseed'),
                'is_featured'   => !empty($data['is_featured']) ? true : false
            ];

            // Persist through the existing system (handles both MySQL and JSON fallback)
            $createdId = save_project($newProject, null);
            $savedRecord = get_project_by_id($createdId);

            http_response_code(201); // 201 Created
            echo json_encode([
                "status" => "success",
                "message" => "Project successfully created with ID {$createdId}.",
                "data" => $savedRecord
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            break;

        // =====================================================================
        // 3. PUT: Update an Existing Project by ID
        // =====================================================================
        case 'PUT':
            $data = get_request_data();
            $id = $_GET['id'] ?? $data['id'] ?? null;

            if (!$id || trim($id) === '') {
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Validation failed: 'id' parameter is required to update a project. Example: /api/projects.php?id=1"
                ], JSON_PRETTY_PRINT);
                exit;
            }

            // Check if project exists
            $existing = find_project($id);
            if (!$existing) {
                http_response_code(404);
                echo json_encode([
                    "status" => "error",
                    "message" => "Cannot update: Project with ID '{$id}' does not exist."
                ], JSON_PRETTY_PRINT);
                exit;
            }

            // Merge updated fields with existing project attributes
            $merged = array_merge($existing, $data);
            $merged['id'] = (int)$id;

            // Ensure array formatting
            if (isset($data['technologies'])) {
                $merged['technologies'] = is_array($data['technologies']) 
                    ? $data['technologies'] 
                    : array_map('trim', explode(',', $data['technologies']));
            }
            if (isset($data['features'])) {
                $merged['features'] = is_array($data['features']) 
                    ? $data['features'] 
                    : array_map('trim', explode("\n", $data['features']));
            }

            save_project($merged, $id);
            $updatedRecord = find_project($id);

            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "message" => "Project ID {$id} was updated successfully.",
                "data" => $updatedRecord
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            break;

        // =====================================================================
        // 4. DELETE: Delete an Existing Project by ID
        // =====================================================================
        case 'DELETE':
            $data = get_request_data();
            $id = $_GET['id'] ?? $data['id'] ?? null;

            if (!$id || trim($id) === '') {
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Validation failed: 'id' parameter is required to delete a project. Example: /api/projects.php?id=1"
                ], JSON_PRETTY_PRINT);
                exit;
            }

            // Verify project existence
            $existing = find_project($id);
            if (!$existing) {
                http_response_code(404);
                echo json_encode([
                    "status" => "error",
                    "message" => "Cannot delete: Project with ID '{$id}' was not found."
                ], JSON_PRETTY_PRINT);
                exit;
            }

            // Perform deletion
            delete_project($id);

            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "message" => "Project '{$existing['title']}' (ID: {$id}) was permanently deleted.",
                "deleted_id" => (int)$id
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            break;

        default:
            http_response_code(405);
            echo json_encode([
                "status" => "error",
                "message" => "Method '{$method}' Not Allowed. Supported methods: GET, POST, PUT, DELETE."
            ], JSON_PRETTY_PRINT);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Internal Server Error: " . $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
