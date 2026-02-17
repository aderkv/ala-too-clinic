<?php
// ============================================
// Главный конфигурационный файл
// Определяет BASE_URL для корректной работы ссылок
// ============================================

// Запускаем сессию, если ещё не запущена
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Автоматически определяем базовый URL проекта
// Вычисляем путь от DocumentRoot до папки, где лежит config.php
$doc_root = realpath($_SERVER['DOCUMENT_ROOT']);
$config_dir = realpath(__DIR__);
$base_url = '';
if ($doc_root && $config_dir && strpos($config_dir, $doc_root) === 0) {
    $base_url = str_replace('\\', '/', substr($config_dir, strlen($doc_root)));
}
$base_url = rtrim($base_url, '/');

// Если проект в корне — BASE_URL будет пустой строкой
define('BASE_URL', $base_url);

// Подключаем базу данных
require_once __DIR__ . '/db/db.php';

// ============================================
// Вспомогательные функции
// ============================================

/**
 * Проверяет, авторизован ли пользователь
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Возвращает роль текущего пользователя
 */
function getUserRole(): ?string
{
    return $_SESSION['role'] ?? null;
}

/**
 * Проверяет доступ по роли; если нет — редирект на логин
 */
function requireRole(string ...$roles): void
{
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/user/login.php');
        exit;
    }
    if (!in_array(getUserRole(), $roles, true)) {
        // Если роль не совпадает — показываем ошибку доступа
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Доступ запрещён</title>
              <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
              <body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh">
              <div class="text-center"><h1 class="display-4 text-danger">403</h1><p class="lead">Доступ запрещён</p>
              <a href="' . BASE_URL . '/user/dashboard.php" class="btn btn-primary">На главную</a></div></body></html>';
        exit;
    }
}

/**
 * Требует авторизации (любая роль)
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/user/login.php');
        exit;
    }
}

/**
 * Безопасный вывод (защита от XSS)
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Устанавливает flash-сообщение для вывода после редиректа
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Получает и удаляет flash-сообщение
 */
function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
