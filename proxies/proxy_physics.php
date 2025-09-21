<?php
header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input["question"]) || empty($input["question"])) {
    echo json_encode(["error" => "Question is required"]);
    exit;
}

$question = $input["question"];

// ✅ Use full backend endpoint
$url = "https://backend-geneses-ai.onrender.com/prompts/math-physics";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["question" => $question]));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(["error" => curl_error($ch)]);
    curl_close($ch);
    exit;
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    echo json_encode([
        "error" => "Backend returned status $httpCode",
        "body" => $response
    ]);
    exit;
}

echo $response;
