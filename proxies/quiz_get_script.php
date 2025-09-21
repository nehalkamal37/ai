<?php
header("Content-Type: application/json");

$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data || !isset($data["input_link"]) || !isset($data["language"]) || !isset($data["index_name"])) {
    echo json_encode(["error" => "Missing required fields"]);
    exit;
}

$ch = curl_init("https://quiz-maker-1-58cg.onrender.com/quiz/get_script");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpcode !== 200) {
    echo json_encode([
        "error" => "Backend returned HTTP $httpcode",
        "response" => $response
    ]);
    exit;
}

echo $response;
