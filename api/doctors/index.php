<?php
// Router for /doctors/{id}/availability RESTful endpoint
// This handles requests like: /doctors/3/availability

ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Get doctor ID from query parameter (set by .htaccess rewrite) or from URL path
$doctor_id = $_GET['doctorId'] ?? null;

// If not in query parameter, try to extract from URL path
if (!$doctor_id) {
    $request_uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = parse_url($request_uri, PHP_URL_PATH);
    $path_parts = explode('/', trim($path, '/'));
    
    // Find the position of 'doctors' in the path
    $doctors_index = array_search('doctors', $path_parts);
    if ($doctors_index !== false && isset($path_parts[$doctors_index + 1])) {
        $doctor_id = $path_parts[$doctors_index + 1];
    }
}

// Validate doctor ID
if ($doctor_id && is_numeric($doctor_id)) {
    // Set doctorId as GET parameter
    $_GET['doctorId'] = $doctor_id;
    
    // Preserve any existing query parameters (like date)
    if (isset($_SERVER['QUERY_STRING'])) {
        parse_str($_SERVER['QUERY_STRING'], $query_params);
        foreach ($query_params as $key => $value) {
            if ($key !== 'doctorId') { // Don't overwrite doctorId
                $_GET[$key] = $value;
            }
        }
    }
    
    // Include the main availability handler
    require_once '../availability.php';
    exit;
}

// If we get here, the route didn't match
http_response_code(404);
header("Content-Type: application/json");
echo json_encode(['message' => 'Route not found. Expected format: /doctors/{id}/availability']);
exit;
?>

