<?php
// ============================================
// Админ: Форма создания/редактирования пациента
// ============================================
$pageTitle = 'Пациент — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';
requireRole('admin');

$errors  = [];
$isEdit  = false;
$patient = [
    'name' => '', 'email' => '', 'phone' => '',
    'gender' => '', 'dob' => '', 'address' => '', 'user_id' => '',
];

if (isset($_GET['id'])) {
    $isEdit = true;
    $stmt = $pdo->prepare('SELECT * FROM patients WHERE id = ?');
    $stmt->execute([(int)$_GET['id']]);
    $patient = $stmt->fetch();
    if (!$patient) {
        setFlash('danger', 'Пациент не найден.');
        header('Location: ' . BASE_URL . '/admin/patients.php');
        exit;
    }
}

// Пользователи-пациенты для привязки
$userPatients = $pdo->query("SELECT id, full_name, email FROM users WHERE role='patient' ORDER BY full_name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $gender  = $_POST['gender'] ?? '';
    $dob     = $_POST['dob'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $user_id = ($_POST['user_id'] ?? '') !== '' ? (int)$_POST['user_id'] : null;

    if ($name === '') $errors[] = 'Введите ФИО пациента.';
    if (!in_array($gender, ['male','female','other',''], true)) $gender = '';

    if (empty($errors)) {
        if ($isEdit) {
            $stmt = $pdo->prepare(
                'UPDATE patients SET name=?, email=?, phone=?, gender=?, dob=?, address=?, user_id=? WHERE id=?'
            );
            $stmt->execute([$name, $email, $phone, $gender ?: null, $dob ?: null, $address, $user_id, $patient['id']]);
            setFlash('success', 'Данные пациента обновлены.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO patients (name, email, phone, gender, dob, address, user_id) VALUES (?,?,?,?,?,?,?)'
            );
            $stmt->execute([$name, $email, $phone, $gender ?: null, $dob ?: null, $address, $user_id]);
            setFlash('success', 'Пациент добавлен.');
        }
        header('Location: ' . BASE_URL . '/admin/patients.php');
        exit;
    }

    $patient = compact('name','email','phone','gender','dob','address','user_id');
}
?>

<div class="container py-4">
    <div class="auth-card fade-in" style="max-width:560px;">
        <h2><?= $isEdit ? 'Редактирование пациента' : 'Новый пациент' ?></h2>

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
                <label class="form-label">ФИО пациента</label>
                <input type="text" name="name" class="form-control"
                       value="<?= e($patient['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control"
                       value="<?= e($patient['email'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Телефон</label>
                <input type="text" name="phone" class="form-control"
                       value="<?= e($patient['phone'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Пол</label>
                <select name="gender" class="form-select">
                    <option value="">— Не указан —</option>
                    <option value="male"   <?= ($patient['gender'] ?? '')==='male'   ? 'selected' : '' ?>>Мужской</option>
                    <option value="female" <?= ($patient['gender'] ?? '')==='female' ? 'selected' : '' ?>>Женский</option>
                    <option value="other"  <?= ($patient['gender'] ?? '')==='other'  ? 'selected' : '' ?>>Другой</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Дата рождения</label>
                <input type="date" name="dob" class="form-control"
                       value="<?= e($patient['dob'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Адрес</label>
                <textarea name="address" class="form-control" rows="2"><?= e($patient['address'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Привязка к аккаунту (необязательно)</label>
                <select name="user_id" class="form-select">
                    <option value="">— Не привязан —</option>
                    <?php foreach ($userPatients as $up): ?>
                        <option value="<?= $up['id'] ?>"
                            <?= ((int)($patient['user_id'] ?? 0) === $up['id']) ? 'selected' : '' ?>>
                            <?= e($up['full_name']) ?> (<?= e($up['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <?= $isEdit ? 'Сохранить' : 'Добавить' ?>
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>/admin/patients.php" class="text-muted">Назад к списку</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
