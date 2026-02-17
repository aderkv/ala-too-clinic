<?php
// ============================================
// Админ: Управление врачами (CRUD)
// ============================================
$pageTitle = 'Управление врачами — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';
requireRole('admin');

// Удаление врача
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM doctors WHERE id = ?');
    $stmt->execute([$delId]);
    setFlash('success', 'Врач удалён.');
    header('Location: ' . BASE_URL . '/admin/doctors.php');
    exit;
}

// Получаем всех врачей
$stmt = $pdo->query('SELECT * FROM doctors ORDER BY name');
$doctors = $stmt->fetchAll();
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Управление врачами</h2>
        <a href="<?= BASE_URL ?>/admin/doctor_form.php" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Добавить врача
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО врача</th>
                    <th>Специальность</th>
                    <th>E-mail</th>
                    <th>Телефон</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($doctors as $d): ?>
                <tr>
                    <td><?= $d['id'] ?></td>
                    <td><?= e($d['name']) ?></td>
                    <td><?= e($d['specialty']) ?></td>
                    <td><?= e($d['email'] ?? '—') ?></td>
                    <td><?= e($d['phone'] ?? '—') ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/admin/doctor_form.php?id=<?= $d['id'] ?>"
                           class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <a href="<?= BASE_URL ?>/admin/doctors.php?delete=<?= $d['id'] ?>"
                           class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($doctors)): ?>
                <tr><td colspan="6" class="text-center text-muted">Врачей не найдено</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
