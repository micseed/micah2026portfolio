<?php
/**
 * REST API Directory Index & Specification Guide
 * ADS 133 - Web Content Management System (WCMS)
 */
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

echo json_encode([
    "api_name" => "ADS133 Portfolio WCMS REST API",
    "version" => "1.0.0",
    "author" => "Micah Sedigo",
    "base_url" => "http://localhost/ADS133Portfolio_WCMS/api/projects.php",
    "endpoints" => [
        [
            "method" => "GET",
            "url" => "http://localhost/ADS133Portfolio_WCMS/api/projects.php",
            "description" => "Get all showcase projects (supports ?category=webapp, ?search=query, ?limit=5)"
        ],
        [
            "method" => "GET",
            "url" => "http://localhost/ADS133Portfolio_WCMS/api/projects.php?id={id}",
            "description" => "Get single project by ID (e.g. ?id=1)"
        ],
        [
            "method" => "POST",
            "url" => "http://localhost/ADS133Portfolio_WCMS/api/projects.php",
            "description" => "Create new project (Requires JSON body with 'title')"
        ],
        [
            "method" => "PUT",
            "url" => "http://localhost/ADS133Portfolio_WCMS/api/projects.php?id={id}",
            "description" => "Update existing project by ID (JSON body with updated fields)"
        ],
        [
            "method" => "DELETE",
            "url" => "http://localhost/ADS133Portfolio_WCMS/api/projects.php?id={id}",
            "description" => "Permanently delete project by ID"
        ]
    ],
    "postman_collection" => "http://localhost/ADS133Portfolio_WCMS/api/ADS133_Portfolio_API.postman_collection.json"
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

