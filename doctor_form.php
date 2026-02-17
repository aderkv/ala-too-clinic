<?php
// ============================================
// Админ: Форма создания/редактирования врача
// ============================================
$pageTitle = 'Врач — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';
requireRole('admin');

$errors = [];
$isEdit = false;
$doctor = ['name' => '', 'specialty' => '', 'email' => '', 'phone' => '', 'user_id' => ''];

if (isset($_GET['id'])) {
    $isEdit = true;
    $stmt = $pdo->prepare('SELECT * FROM doctors WHERE id = ?');
    $stmt->execute([(int)$_GET['id']]);
    $doctor = $stmt->fetch();
    if (!$doctor) {
        setFlash('danger', 'Врач не найден.');
        header('Location: ' . BASE_URL . '/admin/doctors.php');
        exit;
    }
}

// Список пользователей с ролью doctor для связки
$userDoctors = $pdo->query("SELECT id, full_name, email FROM users WHERE role='doctor' ORDER BY full_name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name'] ?? '');
    $specialty = trim($_POST['specialty'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $user_id   = ($_POST['user_id'] ?? '') !== '' ? (int)$_POST['user_id'] : null;

    if ($name === '')      $errors[] = 'Введите ФИО врача.';
    if ($specialty === '') $errors[] = 'Введите специальность.';

    if (empty($errors)) {
        if ($isEdit) {
            $stmt = $pdo->prepare('UPDATE doctors SET name=?, specialty=?, email=?, phone=?, user_id=? WHERE id=?');
            $stmt->execute([$name, $specialty, $email, $phone, $user_id, $doctor['id']]);
            setFlash('success', 'Данные врача обновлены.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO doctors (name, specialty, email, phone, user_id) VALUES (?,?,?,?,?)');
            $stmt->execute([$name, $specialty, $email, $phone, $user_id]);
            setFlash('success', 'Врач добавлен.');
        }
        header('Location: ' . BASE_URL . '/admin/doctors.php');
        exit;
    }

    $doctor['name']      = $name;
    $doctor['specialty'] = $specialty;
    $doctor['email']     = $email;
    $doctor['phone']     = $phone;
    $doctor['user_id']   = $user_id;
}
?>

<div class="container py-4">
    <div class="auth-card fade-in" style="max-width:560px;">
        <h2><?= $isEdit ? 'Редактирование врача' : 'Новый врач' ?></h2>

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
                <label class="form-label">ФИО врача</label>
                <input type="text" name="name" class="form-control"
                       value="<?= e($doctor['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Специальность</label>
                <input type="text" name="specialty" class="form-control"
                       value="<?= e($doctor['specialty']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control"
                       value="<?= e($doctor['email'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Телефон</label>
                <input type="text" name="phone" class="form-control"
                       value="<?= e($doctor['phone'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Привязка к аккаунту (необязательно)</label>
                <select name="user_id" class="form-select">
                    <option value="">— Не привязан —</option>
                    <?php foreach ($userDoctors as $ud): ?>
                        <option value="<?= $ud['id'] ?>"
                            <?= ((int)($doctor['user_id'] ?? 0) === $ud['id']) ? 'selected' : '' ?>>
                            <?= e($ud['full_name']) ?> (<?= e($ud['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <?= $isEdit ? 'Сохранить' : 'Добавить' ?>
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>/admin/doctors.php" class="text-muted">Назад к списку</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
