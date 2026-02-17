<?php
// ============================================
// Админ: Управление пользователями (CRUD)
// ============================================
$pageTitle = 'Управление пользователями — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';
requireRole('admin');

// Удаление пользователя
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    // Нельзя удалить самого себя
    if ($delId === (int)$_SESSION['user_id']) {
        setFlash('danger', 'Нельзя удалить свой собственный аккаунт.');
    } else {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$delId]);
        setFlash('success', 'Пользователь удалён.');
    }
    header('Location: ' . BASE_URL . '/admin/users.php');
    exit;
}

// Получаем всех пользователей
$stmt = $pdo->query('SELECT * FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll();
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Управление пользователями</h2>
        <a href="<?= BASE_URL ?>/admin/user_form.php" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Добавить пользователя
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Логин</th>
                    <th>E-mail</th>
                    <th>Телефон</th>
                    <th>Роль</th>
                    <th>Дата регистрации</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= e($u['full_name']) ?></td>
                    <td><?= e($u['username']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e($u['phone'] ?? '—') ?></td>
                    <td>
                        <?php
                        echo match($u['role']) {
                            'admin'   => '<span class="badge bg-danger">Админ</span>',
                            'doctor'  => '<span class="badge bg-success">Врач</span>',
                            'patient' => '<span class="badge bg-info text-dark">Пациент</span>',
                            default   => e($u['role']),
                        };
                        ?>
                    </td>
                    <td><?= date('d.m.Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/admin/user_form.php?id=<?= $u['id'] ?>"
                           class="btn btn-sm btn-outline-primary" title="Редактировать">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                        <a href="<?= BASE_URL ?>/admin/users.php?delete=<?= $u['id'] ?>"
                           class="btn btn-sm btn-outline-danger btn-delete-confirm" title="Удалить">
                            <i class="bi bi-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($users)): ?>
                <tr><td colspan="8" class="text-center text-muted">Пользователей не найдено</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
