<?php

    $dbname = 'diplom_bd';


    try {
    $pdo = new PDO("mysql:host=127.0.1.15;port=3306;dbname=$dbname;charset=utf8mb4", "root", "", );

    
} catch(PDOException $e) {
    die("❌ Ошибка подключения к БД: " . $e->getMessage());
}

?>