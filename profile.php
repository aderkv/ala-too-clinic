<?php
// ============================================
// Профиль пользователя
// Редактирование имени, email, телефона, пароля
// ============================================
$pageTitle = 'Мой профиль — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$userId = $_SESSION['user_id'];
$errors = [];
$success = false;

// Загружаем текущие данные пользователя
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    setFlash('danger', 'Пользователь не найден.');
    header('Location: ' . BASE_URL . '/user/dashboard.php');
    exit;
}

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $new_pass  = $_POST['new_password'] ?? '';
    $new_pass2 = $_POST['new_password2'] ?? '';

    if ($full_name === '') $errors[] = 'Имя не может быть пустым.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите корректный e-mail.';

    // Проверяем уникальность email (если изменился)
    if ($email !== $user['email']) {
        $chk = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $chk->execute([$email, $userId]);
        if ($chk->fetch()) {
            $errors[] = 'Этот e-mail уже используется другим пользователем.';
        }
    }

    // Если введён новый пароль
    if ($new_pass !== '') {
        if (strlen($new_pass) < 6) {
            $errors[] = 'Новый пароль должен содержать минимум 6 символов.';
        } elseif ($new_pass !== $new_pass2) {
            $errors[] = 'Пароли не совпадают.';
        }
    }

    if (empty($errors)) {
        // Обновляем основные данные
        $stmt = $pdo->prepare('UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?');
        $stmt->execute([$full_name, $email, $phone, $userId]);

        // Обновляем пароль (если указан)
        if ($new_pass !== '') {
            $hash = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $stmt->execute([$hash, $userId]);
        }

        // Обновляем данные в сессии
        $_SESSION['full_name'] = $full_name;
        $_SESSION['email']     = $email;

        // Обновляем связанную запись пациента (если есть)
        if ($user['role'] === 'patient') {
            $stmt = $pdo->prepare('UPDATE patients SET name = ?, email = ?, phone = ? WHERE user_id = ?');
            $stmt->execute([$full_name, $email, $phone, $userId]);
        }

        setFlash('success', 'Профиль успешно обновлён.');
        header('Location: ' . BASE_URL . '/user/profile.php');
        exit;
    }

    // Если ошибки — оставляем введённые значения
    $user['full_name'] = $full_name;
    $user['email']     = $email;
    $user['phone']     = $phone;
}
?>

<div class="container py-4">
    <div class="auth-card fade-in" style="max-width:560px;">
        <h2>Мой профиль</h2>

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
                       value="<?= e($user['full_name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Логин</label>
                <input type="text" class="form-control" value="<?= e($user['username']) ?>" disabled>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" name="email" id="email" class="form-control"
                       value="<?= e($user['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Телефон</label>
                <input type="text" name="phone" id="phone" class="form-control"
                       value="<?= e($user['phone'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Роль</label>
                <input type="text" class="form-control" value="<?= e(
                    match($user['role']) {
                        'admin'   => 'Администратор',
                        'doctor'  => 'Врач',
                        'patient' => 'Пациент',
                        default   => $user['role']
                    }
                ) ?>" disabled>
            </div>
            <hr>
            <p class="text-muted small">Оставьте поля пароля пустыми, если не хотите его менять.</p>
            <div class="mb-3">
                <label for="new_password" class="form-label">Новый пароль</label>
                <input type="password" name="new_password" id="new_password" class="form-control" minlength="6">
            </div>
            <div class="mb-3">
                <label for="new_password2" class="form-label">Подтверждение нового пароля</label>
                <input type="password" name="new_password2" id="new_password2" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">Сохранить изменения</button>
        </form>

        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>/user/dashboard.php" class="text-muted">Вернуться в личный кабинет</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
