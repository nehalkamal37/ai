<?php
header("Content-Type: application/json");
$file = __DIR__ . "/quizzes.json";

if (!file_exists($file)) {
    echo json_encode([]); // return empty array instead of nothing
    exit;
}

$content = file_get_contents($file);

// fallback if file is empty
if (!$content || trim($content) === "") {
    echo json_encode([]);
    exit;
}

// validate JSON before echo
$data = json_decode($content, true);
if ($data === null) {
    echo json_encode([]);
} else {
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
}
