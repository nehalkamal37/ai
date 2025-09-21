<?php
define('DB_SERVER', '127.0.0.1:3306');
define('DB_USERNAME', 'u945384669_GAI');
define('DB_PASSWORD', '#100100#aA');
define('DB_NAME', 'u945384669_GAI');

try{
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("ERROR: Could not connect. " . $e->getMessage());
}
?>