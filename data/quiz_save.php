<?php
header("Content-Type: application/json");

$file = __DIR__ . "/quizzes.json";

// استقبل البيانات من الواجهة
$input = json_decode(file_get_contents("php://input"), true);

if (!$input || !isset($input["title"]) || !isset($input["index_name"])) {
    echo json_encode(["error" => "بيانات غير صالحة"]);
    exit;
}

// لو الملف مش موجود أنشئه كمصفوفة فاضية
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

// اقرأ البيانات القديمة
$quizzes = json_decode(file_get_contents($file), true);
if (!$quizzes) $quizzes = [];

// جهز الكويز الجديد
$newQuiz = [
    "title" => $input["title"],
    "description" => $input["description"] ?? "",
    "indexName" => $input["index_name"],
    "createdAt" => time() * 1000 // timestamp بالمللي ثانية
];

// ضيفه للمصفوفة
$quizzes[] = $newQuiz;

// احفظهم مرة تانية
file_put_contents($file, json_encode($quizzes, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

echo json_encode(["status" => "success", "quiz" => $newQuiz]);
