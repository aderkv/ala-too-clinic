<?php
// ============================================
// Пациент: Мои записи на приём
// Пациент видит свои записи и может отменить Pending
// ============================================
$pageTitle = 'Мои записи — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';
requireRole('patient');

$userId = $_SESSION['user_id'];

// Находим patient_id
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

// Отмена записи со статусом Pending
if (isset($_GET['cancel'])) {
    $cancelId = (int)$_GET['cancel'];
    // Проверяем принадлежность и статус
    $chk = $pdo->prepare('SELECT id FROM appointments WHERE id = ? AND patient_id = ? AND status = "Pending"');
    $chk->execute([$cancelId, $patientId]);
    if ($chk->fetch()) {
        $pdo->prepare('UPDATE appointments SET status = "Cancelled" WHERE id = ?')->execute([$cancelId]);
        setFlash('success', 'Запись отменена.');
    } else {
        setFlash('danger', 'Невозможно отменить эту запись.');
    }
    header('Location: ' . BASE_URL . '/patient/appointments.php');
    exit;
}

// Получаем записи этого пациента
$stmt = $pdo->prepare(
    'SELECT a.*, d.name AS doctor_name, d.specialty
     FROM appointments a
     JOIN doctors d ON a.doctor_id = d.id
     WHERE a.patient_id = ?
     ORDER BY a.appointment_date DESC, a.appointment_time DESC'
);
$stmt->execute([$patientId]);
$appointments = $stmt->fetchAll();
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Мои записи на приём</h2>
        <a href="<?= BASE_URL ?>/patient/create_appointment.php" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Новая запись
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Врач</th>
                    <th>Специальность</th>
                    <th>Дата</th>
                    <th>Время</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $a): ?>
                <tr>
                    <td><?= $a['id'] ?></td>
                    <td><?= e($a['doctor_name']) ?></td>
                    <td><?= e($a['specialty']) ?></td>
                    <td><?= date('d.m.Y', strtotime($a['appointment_date'])) ?></td>
                    <td><?= date('H:i', strtotime($a['appointment_time'])) ?></td>
                    <td>
                        <?php
                        echo match($a['status']) {
                            'Pending'   => '<span class="badge badge-pending">Ожидание</span>',
                            'Confirmed' => '<span class="badge badge-confirmed">Подтверждено</span>',
                            'Cancelled' => '<span class="badge badge-cancelled">Отменено</span>',
                            default     => e($a['status']),
                        };
                        ?>
                    </td>
                    <td>
                        <?php if ($a['status'] === 'Pending'): ?>
                            <a href="<?= BASE_URL ?>/patient/appointments.php?cancel=<?= $a['id'] ?>"
                               class="btn btn-sm btn-outline-danger btn-delete-confirm">
                                <i class="bi bi-x-lg"></i> Отменить
                            </a>
                        <?php else: ?>
                            <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($appointments)): ?>
                <tr><td colspan="7" class="text-center text-muted">У вас пока нет записей</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
