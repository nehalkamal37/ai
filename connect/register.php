<?php
require_once 'connect/connect.php'; // استدعاء ملف الاتصال بقاعدة البيانات

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استلام البيانات من الفورم
    $name = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm-password']);
    $educationalStage = trim($_POST['educationalStage']); // مرحلة التعليم

    // التحقق من صحة البيانات
    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($confirmPassword) || empty($educationalStage)) {
        die("خطأ: جميع الحقول مطلوبة!");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("خطأ: البريد الإلكتروني غير صالح!");
    }

    if ($password !== $confirmPassword) {
        die("خطأ: كلمتا المرور غير متطابقتين!");
    }

    // تشفير كلمة المرور
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        // التحقق مما إذا كان البريد الإلكتروني مسجلاً بالفعل
        $checkQuery = "SELECT id FROM users WHERE email = :email";
        $stmt = $pdo->prepare($checkQuery);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            die("خطأ: البريد الإلكتروني مسجل بالفعل!");
        }

        // إدخال البيانات في قاعدة البيانات
        $sql = "INSERT INTO users (name, phone, email, password, educationalStage, date, status) 
                VALUES (:name, :phone, :email, :password, :educationalStage, NOW(), 1)";
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':educationalStage', $educationalStage);

        if ($stmt->execute()) {
            // إعادة التوجيه إلى صفحة تسجيل الدخول بعد نجاح التسجيل
            header("Location: ../");
            exit(); // التأكد من إنهاء تنفيذ السكريبت بعد التوجيه
        } else {
            echo "حدث خطأ أثناء التسجيل!";
        }
    } catch (PDOException $e) {
        die("خطأ في قاعدة البيانات: " . $e->getMessage());
    }
} else {
    die("طلب غير صالح!");
}
?>
