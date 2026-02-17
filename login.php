<?php
// ============================================
// Страница входа (авторизация)
// ============================================
$pageTitle = 'Вход — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';

// Если уже авторизован — редирект в кабинет
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/user/dashboard.php');
    exit;
}

$errors = [];

// Обработка формы входа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Валидация полей
    if ($email === '') {
        $errors[] = 'Введите e-mail.';
    }
    if ($password === '') {
        $errors[] = 'Введите пароль.';
    }

    if (empty($errors)) {
        // Ищем пользователя по email (prepared statement)
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Проверяем пароль через password_verify
        if ($user && password_verify($password, $user['password_hash'])) {
            // Сохраняем данные в сессию
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['email']     = $user['email'];

            setFlash('success', 'Добро пожаловать, ' . $user['full_name'] . '!');
            header('Location: ' . BASE_URL . '/user/dashboard.php');
            exit;
        } else {
            $errors[] = 'Неверный e-mail или пароль.';
        }
    }
}
?>

<div class="container">
    <div class="auth-card fade-in">
        <h2>Вход в систему</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" name="email" id="email" class="form-control"
                       value="<?= e($email ?? '') ?>" required placeholder="example@mail.com">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Войти</button>
        </form>

        <p class="text-center mt-3 mb-0">
            Нет аккаунта? <a href="<?= BASE_URL ?>/user/register.php">Зарегистрироваться</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
