<?php
// ============================================
// Личный кабинет (Dashboard)
// Содержимое зависит от роли пользователя
// ============================================
$pageTitle = 'Личный кабинет — Ala-Too Clinic';
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$role     = getUserRole();
$userId   = $_SESSION['user_id'];
$fullName = $_SESSION['full_name'];

// Для отображения названия роли на русском
$roleNames = [
    'admin'   => 'Администратор',
    'doctor'  => 'Врач',
    'patient' => 'Пациент',
];
$roleName = $roleNames[$role] ?? $role;
?>

<div class="container py-4">
    <div class="mb-4 fade-in">
        <h2>Добро пожаловать, <?= e($fullName) ?>!</h2>
        <p class="text-muted">Ваша роль: <strong><?= e($roleName) ?></strong></p>
    </div>

    <div class="row g-4">
        <!-- Общие карточки для всех -->
        <div class="col-md-4 fade-in fade-in-delay-1">
            <a href="<?= BASE_URL ?>/user/profile.php" class="dash-card">
                <div class="dash-icon"><i class="bi bi-person-gear"></i></div>
                <h5>Мой профиль</h5>
                <p class="text-muted mb-0">Редактировать личные данные</p>
            </a>
        </div>

        <?php if ($role === 'admin'): ?>
            <!-- Карточки администратора -->
            <div class="col-md-4 fade-in fade-in-delay-2">
                <a href="<?= BASE_URL ?>/admin/users.php" class="dash-card">
                    <div class="dash-icon"><i class="bi bi-people"></i></div>
                    <h5>Пользователи</h5>
                    <p class="text-muted mb-0">Управление учётными записями</p>
                </a>
            </div>
            <div class="col-md-4 fade-in fade-in-delay-3">
                <a href="<?= BASE_URL ?>/admin/doctors.php" class="dash-card">
                    <div class="dash-icon"><i class="bi bi-heart-pulse"></i></div>
                    <h5>Врачи</h5>
                    <p class="text-muted mb-0">Список и управление врачами</p>
                </a>
            </div>
            <div class="col-md-4 fade-in fade-in-delay-1">
                <a href="<?= BASE_URL ?>/admin/patients.php" class="dash-card">
                    <div class="dash-icon"><i class="bi bi-clipboard2-pulse"></i></div>
                    <h5>Пациенты</h5>
                    <p class="text-muted mb-0">Список и управление пациентами</p>
                </a>
            </div>
            <div class="col-md-4 fade-in fade-in-delay-2">
                <a href="<?= BASE_URL ?>/admin/appointments.php" class="dash-card">
                    <div class="dash-icon"><i class="bi bi-calendar-check"></i></div>
                    <h5>Записи на приём</h5>
                    <p class="text-muted mb-0">Все записи, фильтры, статусы</p>
                </a>
            </div>

        <?php elseif ($role === 'doctor'): ?>
            <!-- Карточки врача -->
            <div class="col-md-4 fade-in fade-in-delay-2">
                <a href="<?= BASE_URL ?>/doctor/appointments.php" class="dash-card">
                    <div class="dash-icon"><i class="bi bi-calendar-check"></i></div>
                    <h5>Мои записи</h5>
                    <p class="text-muted mb-0">Просмотр и управление приёмами</p>
                </a>
            </div>

        <?php elseif ($role === 'patient'): ?>
            <!-- Карточки пациента -->
            <div class="col-md-4 fade-in fade-in-delay-2">
                <a href="<?= BASE_URL ?>/patient/create_appointment.php" class="dash-card">
                    <div class="dash-icon"><i class="bi bi-calendar-plus"></i></div>
                    <h5>Записаться на приём</h5>
                    <p class="text-muted mb-0">Выбрать врача, дату и время</p>
                </a>
            </div>
            <div class="col-md-4 fade-in fade-in-delay-3">
                <a href="<?= BASE_URL ?>/patient/appointments.php" class="dash-card">
                    <div class="dash-icon"><i class="bi bi-list-check"></i></div>
                    <h5>Мои записи</h5>
                    <p class="text-muted mb-0">История и статусы приёмов</p>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
