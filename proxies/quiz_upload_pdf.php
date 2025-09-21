<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['file'])) {
        echo json_encode(["error" => "No file uploaded"]);
        exit;
    }

    $file = $_FILES['file']['tmp_name'];
    $cFile = new CURLFile($file, $_FILES['file']['type'], $_FILES['file']['name']);

    $post = [
        'file' => $cFile,
        'index_name' => $_POST['index_name'] ?? 'default_index',
        'detail' => $_POST['detail'] ?? ''
    ];

    $ch = curl_init('https://quiz-maker-1-58cg.onrender.com/quiz/upload_pdf');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        echo json_encode(["error" => $error]);
    } else {
        header('Content-Type: application/json');
        echo $response;
    }
}
