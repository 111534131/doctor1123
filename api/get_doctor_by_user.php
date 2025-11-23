<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../Backend/config/database.php';
require_once 'jwt_helper.php';

function send_json_response($code, $data) {
    http_response_code($code);
    echo json_encode($data);
    exit();
}

// Determine target user (defaults to authenticated user)
$target_user_id = null;

// Authenticate the user
try {
    $auth_header = $_SERVER['HTTP_AUTHORIZATION'] ?? null;
    if (!$auth_header) {
        send_json_response(401, ['message' => 'Access denied. No token provided.']);
    }

    $token = null;
    if (preg_match('/Bearer\s(\S+)/', $auth_header, $matches)) {
        $token = $matches[1];
    } else {
        send_json_response(401, ['message' => 'Access denied. Token format is invalid.']);
    }
    
    $jwt_key = "a_super_secret_key_that_is_long_enough_to_be_secure_1234567890";
    $decoded_payload = validate_jwt($token, $jwt_key);

    $auth_user_id = get_jwt_user_id($decoded_payload);
    if ($auth_user_id === null) {
        send_json_response(401, ['message' => 'Access denied. Unable to extract user ID from token.']);
    }
    
    $requested_user_id = $_GET['id'] ?? null;
    $target_user_id = is_numeric($requested_user_id) ? intval($requested_user_id) : $auth_user_id;

    if (!is_numeric($target_user_id)) {
        send_json_response(400, ['message' => 'Invalid or missing User ID specified.']);
    }

    // Authorization check: User can only access their own doctor data, or Admin can access any.
    $user_role = $decoded_payload->role ?? null;
    if ($user_role !== 'Admin' && $auth_user_id !== $target_user_id) {
        send_json_response(403, ['message' => 'Forbidden. You do not have permission to access this resource.']);
    }

} catch (Exception $e) {
    send_json_response(401, ['message' => 'Access denied. ' . $e->getMessage()]);
}

// Fetch doctor data from the database
try {
    $database = new Database();
    $db = $database->getConnection();

    $query = "SELECT 
                Id AS id, 
                Name AS name, 
                Specialty AS specialty, 
                UserId AS userId, 
                CancellationPolicyHours AS cancellationPolicyHours 
            FROM Doctors WHERE UserId = ?";
    
    $stmt = $db->prepare($query);
    if ($stmt === false) {
        throw new Exception("Database prepare failed: " . $db->error);
    }

    $stmt->bind_param("i", $target_user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $doctor = $result->fetch_assoc();
        send_json_response(200, $doctor);
    } else {
        send_json_response(404, ['message' => 'Doctor not found for the specified User ID.']);
    }

    $stmt->close();
    $db->close();

} catch (Exception $e) {
    send_json_response(500, ['message' => 'An internal server error occurred.', 'error' => $e->getMessage()]);
}
?>
