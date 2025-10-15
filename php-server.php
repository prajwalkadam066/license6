<?php
/**
 * PHP Development Server Router
 * This script handles routing for the PHP API in the Replit environment
 */

// Get the request URI
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Parse the URI
$uri = parse_url($requestUri, PHP_URL_PATH);

// Remove leading slash
$uri = ltrim($uri, '/');

// Set CORS headers for all requests
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, Accept, Origin');
header('Access-Control-Max-Age: 86400');

// Handle preflight OPTIONS requests
if ($requestMethod === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Route API requests
if (str_starts_with($uri, 'api/')) {
    // Extract the endpoint from the URI
    $endpoint = substr($uri, 4); // Remove 'api/' prefix
    
    // Map endpoints to PHP files
    $routes = [
        'licenses' => __DIR__ . '/api/licenses.php',
        'clients' => __DIR__ . '/api/clients.php',
        'login' => __DIR__ . '/api/login.php',
        'license_notifications' => __DIR__ . '/api/license_notifications.php',
        'notification_settings' => __DIR__ . '/api/notification_settings.php',
        'notificationmail' => __DIR__ . '/api/notificationmail.php',
        'test_email' => __DIR__ . '/api/test_email.php',
        'test-smtp' => __DIR__ . '/api/test-smtp.php',
    ];
    
    // Remove .php extension if present
    $endpoint = str_replace('.php', '', $endpoint);
    
    // Check if the endpoint exists
    if (isset($routes[$endpoint]) && file_exists($routes[$endpoint])) {
        // Include the corresponding PHP file
        require $routes[$endpoint];
        exit;
    } elseif ($endpoint === '' || $endpoint === 'index.php') {
        // API index/health check
        require __DIR__ . '/api/index.php';
        exit;
    } else {
        // Endpoint not found
        header('Content-Type: application/json');
        http_response_code(404);
        echo json_encode([
            'error' => 'Endpoint not found',
            'requested' => $endpoint,
            'available_endpoints' => array_keys($routes)
        ]);
        exit;
    }
}

// If not an API request, serve static files or return 404
if (file_exists(__DIR__ . '/' . $uri)) {
    return false; // Let PHP's built-in server handle it
} else {
    header('Content-Type: application/json');
    http_response_code(404);
    echo json_encode(['error' => 'Not found', 'uri' => $uri]);
    exit;
}
