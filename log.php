<?php
session_start();
require_once 'connect/connect.php'; // الاتصال بقاعدة البيانات

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        die("خطأ: البريد الإلكتروني وكلمة المرور مطلوبان!");
    }

    try {
        // أولاً: التحقق من جدول المسؤولين
        $adminQuery = "SELECT id, full_name, password, phone FROM admins WHERE email = :email";
        $adminStmt = $pdo->prepare($adminQuery);
        $adminStmt->bindParam(':email', $email);
        $adminStmt->execute();
        $admin = $adminStmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            // تسجيل دخول المسؤول
            $_SESSION["loggedin"] = true;
            $_SESSION["admin"] = true;
            $_SESSION["user_id"] = $admin['id'];
            $_SESSION["user_name"] = $admin['full_name'];
            $_SESSION["email"] = $email;
            $_SESSION["phone"] = $admin['phone']; // حفظ رقم الهاتف في الجلسة
            
            header("Location: dashboard/admin/index.php");
            exit();
        }

        // إذا لم يكن مسؤولاً، التحقق من جدول المستخدمين العاديين
        $userQuery = "SELECT id, name, password, educationalStage FROM users WHERE email = :email";
        $userStmt = $pdo->prepare($userQuery);
        $userStmt->bindParam(':email', $email);
        $userStmt->execute();
        $user = $userStmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // تسجيل الدخول ناجح للمستخدم العادي
            $_SESSION["loggedin"] = true;
            $_SESSION["admin"] = false;
            $_SESSION["user_id"] = $user['id'];
            $_SESSION["user_name"] = $user['name'];
            $_SESSION["email"] = $email;
            $_SESSION["educationalStage"] = $user['educationalStage'];

            // التوجيه حسب المرحلة التعليمية
            switch ($user['educationalStage']) {
                case "primary": // الابتدائي
                    header("Location: dashboard/primary/index.php");
                    break;
                 case "preparatory": // الاعدادى
                    header("Location: dashboard/preparatory/index.php");
                    break;
                case "Secondary": // اولى ثانوى
                    header("Location: dashboard/Secondary/index.php");
                    break;
                case "Secondary-Literature": // الثانوي أدبي
                    header("Location: dashboard/Secondary-Literature/index.php");
                    break; 
                case "Secondary-science": // الثانوي علمي
                    header("Location: dashboard/Secondary-science/index.php");
                    break;
                       case "parent": // الثانوي علمي
                    header("Location: dashboard/parent/index.php");
                    break;

                default:
                    header("Location: index.php");
                    break;
            }
            exit();
        } else {
            header("Location: index.php");
            exit();
        }
    } catch (PDOException $e) {
        die("خطأ في قاعدة البيانات: " . $e->getMessage());
    }
} else {
    die("طلب غير صالح!");
}
?>