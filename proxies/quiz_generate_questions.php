<?php
// proxies/quiz_generate_questions.php
header("Content-Type: application/json");

$input = file_get_contents("php://input"); // already JSON from frontend

$ch = curl_init("https://backend-geneses-ai.onrender.com/backend/quiz/generate_questions");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $input); // raw JSON string
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Content-Length: " . strlen($input)
]);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo json_encode(["error" => $error]);
} else {
    echo $response;
}
?>
