<?php
// Router for /doctors/{id}/availability
// Handles: /doctors.php/{id}/availability or /doctors/{id}/availability

ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Extract doctor ID from URL
$request_uri = $_SERVER['REQUEST_URI'] ?? '';
$path = parse_url($request_uri, PHP_URL_PATH);

// Match patterns: /doctors/3/availability or /doctors.php/3/availability
$doctor_id = null;
if (preg_match('#/doctors(?:\.php)?/(\d+)/availability#', $path, $matches)) {
    $doctor_id = $matches[1];
} elseif (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $doctor_id = $_GET['id'];
}

// If we found a doctor ID, route to availability.php
if ($doctor_id && is_numeric($doctor_id)) {
    $_GET['doctorId'] = $doctor_id;
    
    // Preserve query parameters (like date)
    if (isset($_SERVER['QUERY_STRING'])) {
        parse_str($_SERVER['QUERY_STRING'], $query_params);
        foreach ($query_params as $key => $value) {
            if ($key !== 'doctorId' && $key !== 'id') {
                $_GET[$key] = $value;
            }
        }
    }
    
    // Include the main availability handler
    require_once __DIR__ . '/availability.php';
    exit;
}

// If no match, return 404
http_response_code(404);
header("Content-Type: application/json");
echo json_encode(['message' => 'Route not found. Expected: /doctors/{id}/availability']);
exit;
?>
