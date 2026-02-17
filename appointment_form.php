<?php
// ============================================
// Админ: Форма создания/редактирования записи на приём
// ============================================
$pageTitle = 'Запись на приём — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';
requireRole('admin');

$errors = [];
$isEdit = false;
$appt = [
    'patient_id' => '', 'doctor_id' => '',
    'appointment_date' => '', 'appointment_time' => '', 'status' => 'Pending',
];

if (isset($_GET['id'])) {
    $isEdit = true;
    $stmt = $pdo->prepare('SELECT * FROM appointments WHERE id = ?');
    $stmt->execute([(int)$_GET['id']]);
    $appt = $stmt->fetch();
    if (!$appt) {
        setFlash('danger', 'Запись не найдена.');
        header('Location: ' . BASE_URL . '/admin/appointments.php');
        exit;
    }
}

$doctors  = $pdo->query('SELECT id, name, specialty FROM doctors ORDER BY name')->fetchAll();
$patients = $pdo->query('SELECT id, name FROM patients ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id       = (int)($_POST['patient_id'] ?? 0);
    $doctor_id        = (int)($_POST['doctor_id'] ?? 0);
    $appointment_date = $_POST['appointment_date'] ?? '';
    $appointment_time = $_POST['appointment_time'] ?? '';
    $status           = $_POST['status'] ?? 'Pending';

    if ($patient_id <= 0) $errors[] = 'Выберите пациента.';
    if ($doctor_id <= 0)  $errors[] = 'Выберите врача.';
    if ($appointment_date === '') $errors[] = 'Укажите дату приёма.';
    if ($appointment_time === '') $errors[] = 'Укажите время приёма.';

    // Проверяем, что дата не в прошлом
    if ($appointment_date !== '' && $appointment_date < date('Y-m-d')) {
        $errors[] = 'Дата приёма не может быть в прошлом.';
    }

    if (!in_array($status, ['Pending','Confirmed','Cancelled'], true)) {
        $status = 'Pending';
    }

    if (empty($errors)) {
        if ($isEdit) {
            $stmt = $pdo->prepare(
                'UPDATE appointments SET patient_id=?, doctor_id=?, appointment_date=?, appointment_time=?, status=? WHERE id=?'
            );
            $stmt->execute([$patient_id, $doctor_id, $appointment_date, $appointment_time, $status, $appt['id']]);
            setFlash('success', 'Запись обновлена.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status) VALUES (?,?,?,?,?)'
            );
            $stmt->execute([$patient_id, $doctor_id, $appointment_date, $appointment_time, $status]);
            setFlash('success', 'Запись создана.');
        }
        header('Location: ' . BASE_URL . '/admin/appointments.php');
        exit;
    }

    $appt = compact('patient_id','doctor_id','appointment_date','appointment_time','status');
}
?>

<div class="container py-4">
    <div class="auth-card fade-in" style="max-width:560px;">
        <h2><?= $isEdit ? 'Редактирование записи' : 'Новая запись на приём' ?></h2>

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
                <label class="form-label">Пациент</label>
                <select name="patient_id" class="form-select" required>
                    <option value="">— Выберите пациента —</option>
                    <?php foreach ($patients as $p): ?>
                        <option value="<?= $p['id'] ?>"
                            <?= ((int)($appt['patient_id'] ?? 0) === $p['id']) ? 'selected' : '' ?>>
                            <?= e($p['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Врач</label>
                <select name="doctor_id" class="form-select" required>
                    <option value="">— Выберите врача —</option>
                    <?php foreach ($doctors as $d): ?>
                        <option value="<?= $d['id'] ?>"
                            <?= ((int)($appt['doctor_id'] ?? 0) === $d['id']) ? 'selected' : '' ?>>
                            <?= e($d['name']) ?> — <?= e($d['specialty']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Дата приёма</label>
                <input type="date" name="appointment_date" class="form-control no-past"
                       value="<?= e($appt['appointment_date'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Время приёма</label>
                <input type="time" name="appointment_time" class="form-control"
                       value="<?= e($appt['appointment_time'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Статус</label>
                <select name="status" class="form-select">
                    <option value="Pending"   <?= ($appt['status'] ?? '')==='Pending'   ? 'selected' : '' ?>>Ожидание</option>
                    <option value="Confirmed" <?= ($appt['status'] ?? '')==='Confirmed' ? 'selected' : '' ?>>Подтверждено</option>
                    <option value="Cancelled" <?= ($appt['status'] ?? '')==='Cancelled' ? 'selected' : '' ?>>Отменено</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <?= $isEdit ? 'Сохранить' : 'Создать запись' ?>
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>/admin/appointments.php" class="text-muted">Назад к списку</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
