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

if (!isset($_FILES['file'])) {
    echo json_encode(["error" => "No file uploaded"]);
    exit();
}

$question = isset($_POST['question']) ? $_POST['question'] : "";

// Prepare CURL
$ch = curl_init("https://backend-geneses-ai.onrender.com/prompts/image-analysis");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);

$cfile = new CURLFile($_FILES['file']['tmp_name'], $_FILES['file']['type'], $_FILES['file']['name']);
$postFields = ["file" => $cfile];
if (!empty($question)) {
    $postFields["question"] = $question;
}

curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);

$response = curl_exec($ch);
//curl_setopt($ch, CURLOPT_TIMEOUT, 120); // ثواني

if (curl_errno($ch)) {
    echo json_encode(["error" => curl_error($ch)]);
} else {
    echo $response; // Forward backend JSON directly to frontend
}

curl_close($ch);
?>
