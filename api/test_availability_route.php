<?php
// Test file to verify availability API routing works
// Access: /test_availability_route.php?doctorId=3

ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=UTF-8");

$doctor_id = $_GET['doctorId'] ?? null;
$test_url = $_GET['test_url'] ?? null;

echo json_encode([
    'message' => 'Availability Route Test',
    'doctorId_from_query' => $doctor_id,
    'request_uri' => $_SERVER['REQUEST_URI'] ?? 'N/A',
    'path_info' => $_SERVER['PATH_INFO'] ?? 'N/A',
    'script_name' => $_SERVER['SCRIPT_NAME'] ?? 'N/A',
    'query_string' => $_SERVER['QUERY_STRING'] ?? 'N/A',
    'server_name' => $_SERVER['SERVER_NAME'] ?? 'N/A',
    'test_urls' => [
        'query_param' => '/availability.php?doctorId=3',
        'restful' => '/doctors/3/availability',
        'with_date' => '/availability.php?doctorId=3&date=2024-01-01'
    ],
    'note' => 'If you see this, the API directory is accessible. Test the actual endpoints above.'
]);
?>

