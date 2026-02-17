<?php
// ============================================
// Навигационная панель (Bootstrap Navbar)
// Меню меняется в зависимости от роли пользователя
// ============================================
$currentRole = getUserRole();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/">
            <i class="bi bi-hospital"></i> Ala-Too Clinic
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/">Главная</a>
                </li>

                <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/user/dashboard.php">Личный кабинет</a>
                    </li>
                <?php endif; ?>

                <!-- Меню администратора -->
                <?php if ($currentRole === 'admin'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Администрирование</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/users.php">Пользователи</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/doctors.php">Врачи</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/patients.php">Пациенты</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/appointments.php">Записи на приём</a></li>
                        </ul>
                    </li>
                <?php endif; ?>

                <!-- Меню врача -->
                <?php if ($currentRole === 'doctor'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/doctor/appointments.php">Мои записи</a>
                    </li>
                <?php endif; ?>

                <!-- Меню пациента -->
                <?php if ($currentRole === 'patient'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/patient/create_appointment.php">Записаться на приём</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/patient/appointments.php">Мои записи</a>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav">
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= e($_SESSION['full_name'] ?? 'Пользователь') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/profile.php">Профиль</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/user/logout.php">Выйти</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/user/login.php">Вход</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm ms-2 px-3" href="<?= BASE_URL ?>/user/register.php">Регистрация</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
