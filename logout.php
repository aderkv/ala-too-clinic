<?php
// ============================================
// Выход из системы (уничтожение сессии)
// ============================================
require_once __DIR__ . '/../config.php';

$_SESSION = [];
session_destroy();

header('Location: ' . BASE_URL . '/user/login.php');
exit;
