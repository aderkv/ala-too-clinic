<?php
// ============================================
// Главная страница — Городская поликлиника
// ============================================
$pageTitle = 'Городская поликлиника «Ala-Too Clinic»';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero-секция -->
<section class="hero-section">
    <div class="container">
        <h1 class="fade-in">Городская поликлиника «Ala-Too Clinic»</h1>
        <p class="fade-in fade-in-delay-1">Современная медицинская помощь для вас и вашей семьи</p>
        <?php if (!isLoggedIn()): ?>
            <a href="<?= BASE_URL ?>/user/register.php" class="btn btn-light btn-lg fade-in fade-in-delay-2">Записаться на приём</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/user/dashboard.php" class="btn btn-light btn-lg fade-in fade-in-delay-2">Личный кабинет</a>
        <?php endif; ?>
    </div>
</section>

<!-- Карусель с фотографиями -->
<section class="py-5">
    <div class="container">
        <div id="clinicCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#clinicCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#clinicCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#clinicCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#clinicCarousel" data-bs-slide-to="3"></button>
                <button type="button" data-bs-target="#clinicCarousel" data-bs-slide-to="4"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="https://admin.zlt.group/uploads/01_k_b69dbb09e0.jpg"
                         class="d-block w-100" alt="Здание поликлиники">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Городская поликлиника «Ala-Too Clinic»</h5>
                        <p>Современная медицинская помощь для всей семьи</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://cdn.er.ru/media/news/August2023/R1XE2xIlg5L9XjMKa2Eh.jpg"
                         class="d-block w-100" alt="Приёмное отделение">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Комфортная обстановка</h5>
                        <p>Забота о вашем удобстве и здоровье</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://sokolgazeta.ru/wp-content/uploads/2023/07/mishin-polik.jpeg"
                         class="d-block w-100" alt="Поликлиника — фасад">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Современное оборудование</h5>
                        <p>Диагностика и лечение на высшем уровне</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://szaopressa.ru/wp-content/uploads/2023/05/photo1684845236-950x475.jpeg"
                         class="d-block w-100" alt="Поликлиника — интерьер">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Опытные специалисты</h5>
                        <p>Квалифицированные врачи всех направлений</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://gp12.moscow/upload/Pictures/%D0%BE%D1%82%D0%BA%D1%80%D1%8B%D1%82%D0%B8%D0%B5%D0%B1%D0%BE%D1%87%D0%BA%D0%BE%D0%B21907/1.jpeg"
                         class="d-block w-100" alt="Открытие поликлиники">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Доступная медицина</h5>
                        <p>Качественная помощь для каждого пациента</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#clinicCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#clinicCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
</section>

<!-- Блоки-карточки разделов -->
<section class="pb-5">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold">Наши разделы</h2>
        <div class="row g-4">
            <!-- Пациенты -->
            <div class="col-md-6 col-lg-3 fade-in fade-in-delay-1">
                <div class="card feature-card h-100 text-center">
                    <div class="card-body">
                        <div class="card-icon"><i class="bi bi-people"></i></div>
                        <h5 class="card-title">Пациенты</h5>
                        <p class="text-muted">Регистрация и управление данными пациентов</p>
                        <?php if (isLoggedIn() && getUserRole() === 'admin'): ?>
                            <a href="<?= BASE_URL ?>/admin/patients.php" class="btn btn-outline-primary btn-sm">Перейти</a>
                        <?php elseif (isLoggedIn() && getUserRole() === 'patient'): ?>
                            <a href="<?= BASE_URL ?>/user/profile.php" class="btn btn-outline-primary btn-sm">Мой профиль</a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/user/login.php" class="btn btn-outline-primary btn-sm">Войти</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- Врачи -->
            <div class="col-md-6 col-lg-3 fade-in fade-in-delay-2">
                <div class="card feature-card h-100 text-center">
                    <div class="card-body">
                        <div class="card-icon"><i class="bi bi-heart-pulse"></i></div>
                        <h5 class="card-title">Врачи</h5>
                        <p class="text-muted">Квалифицированные специалисты для вашего здоровья</p>
                        <?php if (isLoggedIn() && getUserRole() === 'admin'): ?>
                            <a href="<?= BASE_URL ?>/admin/doctors.php" class="btn btn-outline-primary btn-sm">Управление</a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/user/login.php" class="btn btn-outline-primary btn-sm">Подробнее</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- Записи -->
            <div class="col-md-6 col-lg-3 fade-in fade-in-delay-3">
                <div class="card feature-card h-100 text-center">
                    <div class="card-body">
                        <div class="card-icon"><i class="bi bi-calendar-check"></i></div>
                        <h5 class="card-title">Записи на приём</h5>
                        <p class="text-muted">Удобная онлайн-запись к нужному специалисту</p>
                        <?php if (isLoggedIn() && getUserRole() === 'patient'): ?>
                            <a href="<?= BASE_URL ?>/patient/create_appointment.php" class="btn btn-outline-primary btn-sm">Записаться</a>
                        <?php elseif (isLoggedIn()): ?>
                            <a href="<?= BASE_URL ?>/user/dashboard.php" class="btn btn-outline-primary btn-sm">Кабинет</a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/user/login.php" class="btn btn-outline-primary btn-sm">Войти</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- Вход / Регистрация -->
            <div class="col-md-6 col-lg-3 fade-in fade-in-delay-4">
                <div class="card feature-card h-100 text-center">
                    <div class="card-body">
                        <div class="card-icon"><i class="bi bi-box-arrow-in-right"></i></div>
                        <?php if (isLoggedIn()): ?>
                            <h5 class="card-title">Личный кабинет</h5>
                            <p class="text-muted">Управляйте записями и профилем</p>
                            <a href="<?= BASE_URL ?>/user/dashboard.php" class="btn btn-outline-primary btn-sm">Перейти</a>
                        <?php else: ?>
                            <h5 class="card-title">Вход / Регистрация</h5>
                            <p class="text-muted">Войдите или создайте аккаунт для записи</p>
                            <a href="<?= BASE_URL ?>/user/login.php" class="btn btn-outline-primary btn-sm me-1">Вход</a>
                            <a href="<?= BASE_URL ?>/user/register.php" class="btn btn-primary btn-sm">Регистрация</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div><!-- /.row -->
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
