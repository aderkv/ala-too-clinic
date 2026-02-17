// ============================================
// Основной JS-файл приложения
// ============================================

document.addEventListener('DOMContentLoaded', function () {
    // Авто-скрытие alert-уведомлений через 4 секунды
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 4000);
    });

    // Подтверждение удаления
    const deleteButtons = document.querySelectorAll('.btn-delete-confirm');
    deleteButtons.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Вы уверены, что хотите удалить эту запись?')) {
                e.preventDefault();
            }
        });
    });

    // Валидация: дата не в прошлом
    const dateInputs = document.querySelectorAll('input[type="date"].no-past');
    dateInputs.forEach(function (input) {
        const today = new Date().toISOString().split('T')[0];
        input.setAttribute('min', today);
    });
});
