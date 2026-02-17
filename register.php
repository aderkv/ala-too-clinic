<?php
// ============================================
// Страница регистрации
// Роль admin нельзя выбрать через форму
// ============================================
$pageTitle = 'Регистрация — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/user/dashboard.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username  = trim($_POST['username'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    $role      = $_POST['role'] ?? 'patient';

    // Валидация
    if ($full_name === '') $errors[] = 'Введите полное имя.';
    if ($username === '')  $errors[] = 'Введите имя пользователя (логин).';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите корректный e-mail.';
    if (strlen($password) < 6)  $errors[] = 'Пароль должен содержать не менее 6 символов.';
    if ($password !== $password2) $errors[] = 'Пароли не совпадают.';

    // Роль admin запрещена для регистрации через форму
    if (!in_array($role, ['doctor', 'patient'], true)) {
        $role = 'patient';
    }

    // Проверка уникальности email и username
    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            $errors[] = 'Пользователь с таким e-mail или логином уже существует.';
        }
    }

    if (empty($errors)) {
        // Хэшируем пароль
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Вставляем нового пользователя
        $stmt = $pdo->prepare(
            'INSERT INTO users (full_name, username, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$full_name, $username, $email, $phone, $hash, $role]);
        $newUserId = $pdo->lastInsertId();

        // Если регистрируется как пациент — создаём запись в patients
        if ($role === 'patient') {
            $stmt = $pdo->prepare(
                'INSERT INTO patients (user_id, name, email, phone) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$newUserId, $full_name, $email, $phone]);
        }

        setFlash('success', 'Регистрация прошла успешно! Войдите в систему.');
        header('Location: ' . BASE_URL . '/user/login.php');
        exit;
    }
}
?>

<div class="container">
    <div class="auth-card fade-in">
        <h2>Регистрация</h2>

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
                <label for="full_name" class="form-label">Полное имя (ФИО)</label>
                <input type="text" name="full_name" id="full_name" class="form-control"
                       value="<?= e($full_name ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Логин</label>
                <input type="text" name="username" id="username" class="form-control"
                       value="<?= e($username ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" name="email" id="email" class="form-control"
                       value="<?= e($email ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Телефон</label>
                <input type="text" name="phone" id="phone" class="form-control"
                       value="<?= e($phone ?? '') ?>">
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Роль</label>
                <select name="role" id="role" class="form-select">
                    <option value="patient" <?= ($role ?? '') === 'patient' ? 'selected' : '' ?>>Пациент</option>
                    <option value="doctor"  <?= ($role ?? '') === 'doctor'  ? 'selected' : '' ?>>Врач</option>
                </select>
                <div class="form-text">Администратор создаётся только через базу данных.</div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" name="password" id="password" class="form-control" required minlength="6">
            </div>
            <div class="mb-3">
                <label for="password2" class="form-label">Подтверждение пароля</label>
                <input type="password" name="password2" id="password2" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Зарегистрироваться</button>
        </form>

        <p class="text-center mt-3 mb-0">
            Уже есть аккаунт? <a href="<?= BASE_URL ?>/user/login.php">Войти</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
