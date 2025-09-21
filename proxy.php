<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Read JSON input
$input = json_decode(file_get_contents("php://input"), true);

if (!$input || !isset($input['question'])) {
    echo json_encode(["error" => "No question provided"]);
    exit();
}

$ch = curl_init("https://backend-geneses-ai.onrender.com/prompts/chemistry");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($input));

$response = curl_exec($ch);
curl_setopt($ch, CURLOPT_TIMEOUT, 120); // ثواني

if (curl_errno($ch)) {
    echo json_encode(["error" => curl_error($ch)]);
} else {
    echo $response; // Forward backend JSON directly to frontend
}

curl_close($ch);
?>
