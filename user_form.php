<?php
// ============================================
// Админ: Форма создания/редактирования пользователя
// ============================================
$pageTitle = 'Пользователь — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';
requireRole('admin');

$errors = [];
$isEdit = false;
$user   = [
    'full_name' => '', 'username' => '', 'email' => '',
    'phone' => '', 'role' => 'patient',
];

// Если передан id — режим редактирования
if (isset($_GET['id'])) {
    $isEdit = true;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([(int)$_GET['id']]);
    $user = $stmt->fetch();
    if (!$user) {
        setFlash('danger', 'Пользователь не найден.');
        header('Location: ' . BASE_URL . '/admin/users.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username  = trim($_POST['username'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $role      = $_POST['role'] ?? 'patient';
    $password  = $_POST['password'] ?? '';

    if ($full_name === '') $errors[] = 'Введите ФИО.';
    if ($username === '')  $errors[] = 'Введите логин.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный e-mail.';
    if (!in_array($role, ['admin','doctor','patient'], true)) $errors[] = 'Некорректная роль.';

    // Проверяем уникальность
    if (empty($errors)) {
        $sql = 'SELECT id FROM users WHERE (email = ? OR username = ?)';
        $params = [$email, $username];
        if ($isEdit) {
            $sql .= ' AND id != ?';
            $params[] = $user['id'];
        }
        $chk = $pdo->prepare($sql);
        $chk->execute($params);
        if ($chk->fetch()) {
            $errors[] = 'Пользователь с таким email или логином уже существует.';
        }
    }

    // При создании пароль обязателен
    if (!$isEdit && strlen($password) < 6) {
        $errors[] = 'Пароль должен быть не менее 6 символов.';
    }

    if (empty($errors)) {
        if ($isEdit) {
            $stmt = $pdo->prepare(
                'UPDATE users SET full_name=?, username=?, email=?, phone=?, role=? WHERE id=?'
            );
            $stmt->execute([$full_name, $username, $email, $phone, $role, $user['id']]);

            // Обновляем пароль если указан
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('UPDATE users SET password_hash=? WHERE id=?');
                $stmt->execute([$hash, $user['id']]);
            }

            setFlash('success', 'Пользователь обновлён.');
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, username, email, phone, password_hash, role) VALUES (?,?,?,?,?,?)'
            );
            $stmt->execute([$full_name, $username, $email, $phone, $hash, $role]);
            setFlash('success', 'Пользователь создан.');
        }
        header('Location: ' . BASE_URL . '/admin/users.php');
        exit;
    }

    // Сохраняем введённые данные
    $user['full_name'] = $full_name;
    $user['username']  = $username;
    $user['email']     = $email;
    $user['phone']     = $phone;
    $user['role']      = $role;
}
?>

<div class="container py-4">
    <div class="auth-card fade-in" style="max-width:560px;">
        <h2><?= $isEdit ? 'Редактирование пользователя' : 'Новый пользователь' ?></h2>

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
                <label class="form-label">ФИО</label>
                <input type="text" name="full_name" class="form-control"
                       value="<?= e($user['full_name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Логин</label>
                <input type="text" name="username" class="form-control"
                       value="<?= e($user['username']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control"
                       value="<?= e($user['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Телефон</label>
                <input type="text" name="phone" class="form-control"
                       value="<?= e($user['phone'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Роль</label>
                <select name="role" class="form-select">
                    <option value="patient" <?= $user['role']==='patient' ? 'selected' : '' ?>>Пациент</option>
                    <option value="doctor"  <?= $user['role']==='doctor'  ? 'selected' : '' ?>>Врач</option>
                    <option value="admin"   <?= $user['role']==='admin'   ? 'selected' : '' ?>>Администратор</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">
                    <?= $isEdit ? 'Новый пароль (оставьте пустым, чтобы не менять)' : 'Пароль' ?>
                </label>
                <input type="password" name="password" class="form-control"
                       <?= $isEdit ? '' : 'required minlength="6"' ?>>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <?= $isEdit ? 'Сохранить' : 'Создать' ?>
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>/admin/users.php" class="text-muted">Назад к списку</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
