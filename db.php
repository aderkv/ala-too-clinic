<?php
// ============================================
// Подключение к базе данных MySQL (PDO)
// ============================================

$db_host = 'localhost';
$db_name = 'polyclinic';
$db_user = 'root';       // стандартный пользователь WAMP
$db_pass = '';            // по умолчанию пароль пустой

try {
    // Создаём PDO-соединение с кодировкой utf8mb4
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // бросать исключения при ошибках
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // по умолчанию ассоциативный массив
            PDO::ATTR_EMULATE_PREPARES   => false,                    // настоящие prepared statements
        ]
    );
} catch (PDOException $e) {
    // Показываем ошибку соединения
    die('Ошибка подключения к базе данных: ' . $e->getMessage());
}
