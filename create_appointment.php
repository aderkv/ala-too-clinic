<?php
// ============================================
// Пациент: Создание записи на приём
// Выбор врача, даты и времени с валидацией
// ============================================
$pageTitle = 'Записаться на приём — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';
requireRole('patient');

$userId = $_SESSION['user_id'];
$errors = [];

// Находим patient_id по user_id
$stmt = $pdo->prepare('SELECT id FROM patients WHERE user_id = ?');
$stmt->execute([$userId]);
$patient = $stmt->fetch();

if (!$patient) {
    echo '<div class="container py-4"><div class="alert alert-warning">
          Ваш профиль пациента не найден. Обратитесь к администратору.</div></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$patientId = $patient['id'];

// Загружаем список врачей
$doctors = $pdo->query('SELECT id, name, specialty FROM doctors ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id        = (int)($_POST['doctor_id'] ?? 0);
    $appointment_date = $_POST['appointment_date'] ?? '';
    $appointment_time = $_POST['appointment_time'] ?? '';

    if ($doctor_id <= 0)           $errors[] = 'Выберите врача.';
    if ($appointment_date === '')  $errors[] = 'Укажите дату приёма.';
    if ($appointment_time === '')  $errors[] = 'Укажите время приёма.';

    // Проверка: дата не в прошлом
    if ($appointment_date !== '' && $appointment_date < date('Y-m-d')) {
        $errors[] = 'Нельзя записаться на прошедшую дату.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status) VALUES (?,?,?,?,?)'
        );
        $stmt->execute([$patientId, $doctor_id, $appointment_date, $appointment_time, 'Pending']);

        setFlash('success', 'Вы успешно записаны на приём! Ожидайте подтверждения.');
        header('Location: ' . BASE_URL . '/patient/appointments.php');
        exit;
    }
}
?>

<div class="container py-4">
    <div class="auth-card fade-in" style="max-width:560px;">
        <h2>Записаться на приём</h2>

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
                <label class="form-label">Выберите врача</label>
                <select name="doctor_id" class="form-select" required>
                    <option value="">— Выберите специалиста —</option>
                    <?php foreach ($doctors as $d): ?>
                        <option value="<?= $d['id'] ?>"
                            <?= ((int)($doctor_id ?? 0) === $d['id']) ? 'selected' : '' ?>>
                            <?= e($d['name']) ?> — <?= e($d['specialty']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Дата приёма</label>
                <input type="date" name="appointment_date" class="form-control no-past"
                       value="<?= e($appointment_date ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Время приёма</label>
                <input type="time" name="appointment_time" class="form-control"
                       value="<?= e($appointment_time ?? '') ?>" required
                       min="08:00" max="18:00">
                <div class="form-text">Часы приёма: 08:00 — 18:00</div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Записаться</button>
        </form>

        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>/patient/appointments.php" class="text-muted">Мои записи</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
