<?php
// ============================================
// Админ: Управление пациентами (CRUD)
// ============================================
$pageTitle = 'Управление пациентами — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';
requireRole('admin');

// Удаление
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM patients WHERE id = ?');
    $stmt->execute([$delId]);
    setFlash('success', 'Пациент удалён.');
    header('Location: ' . BASE_URL . '/admin/patients.php');
    exit;
}

$stmt = $pdo->query('SELECT * FROM patients ORDER BY created_at DESC');
$patients = $stmt->fetchAll();
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Управление пациентами</h2>
        <a href="<?= BASE_URL ?>/admin/patient_form.php" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Добавить пациента
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>E-mail</th>
                    <th>Телефон</th>
                    <th>Пол</th>
                    <th>Дата рождения</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($patients as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= e($p['name']) ?></td>
                    <td><?= e($p['email'] ?? '—') ?></td>
                    <td><?= e($p['phone'] ?? '—') ?></td>
                    <td>
                        <?= match($p['gender'] ?? '') {
                            'male'   => 'Мужской',
                            'female' => 'Женский',
                            'other'  => 'Другой',
                            default  => '—',
                        } ?>
                    </td>
                    <td><?= $p['dob'] ? date('d.m.Y', strtotime($p['dob'])) : '—' ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/admin/patient_form.php?id=<?= $p['id'] ?>"
                           class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <a href="<?= BASE_URL ?>/admin/patients.php?delete=<?= $p['id'] ?>"
                           class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($patients)): ?>
                <tr><td colspan="7" class="text-center text-muted">Пациентов не найдено</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
