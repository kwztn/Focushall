<?php
// Запускаем сессию без автоматических редиректов
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FocusHall — Авторизация</title>
    <link rel="stylesheet" href="style.css">
    <script src="img/script.js" defer></script>
</head>
<body>

    <header class="site-header">
        <a href="index.html" class="logo-link"><img src="img/logo.png" alt="FocusHall" class="main-logo"></a>
        <nav class="main-nav">
            <input type="checkbox" id="burger-toggle" class="burger-toggle">
            <label for="burger-toggle" class="burger-btn"><span></span><span></span><span></span></label>
            <ul class="nav-menu">
                <li><a href="interiors.html">Интерьеры и зоны</a></li>
                <li><a href="prices.html">Цены</a></li>
                <li><a href="booking.php">Бронирование</a></li>
                <li><a href="reviews.php">Отзывы</a></li>
                <li><a href="contacts.html">Контакты</a></li>
            </ul>
        </nav>
        <div class="user-profile">
            <a href="account.php" class="profile-link"><img src="img/account.png" alt="Профиль" class="profile-icon-img"></a>
        </div>
    </header>

    <div class="auth-wrapper" style="padding: 60px 20px; max-width: 450px; margin: 0 auto;">
        <h2 class="auth-title" style="text-align: center; margin-bottom: 20px;">Авторизация</h2>
        <div class="auth-card" style="background: #141210; padding: 30px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
            <form action="auth_handler.php" method="POST" id="loginForm">
                
                <div class="auth-tabs" style="display: flex; gap: 20px; margin-bottom: 25px; justify-content: center;">
                    <label style="cursor: pointer; color: #fff;">
                        <input type="radio" name="role" value="client" checked style="margin-right: 5px;"> Клиент
                    </label>
                    <label style="cursor: pointer; color: #fff;">
                        <input type="radio" name="role" value="admin" style="margin-right: 5px;"> Администратор
                    </label>
                </div>
            
                <div class="form-group" style="margin-bottom: 15px;">
                    <input type="text" name="login_data" placeholder="Ваш email или телефон" required style="width: 100%; padding: 12px; background: #1c1917; border: 1px solid rgba(255,255,255,0.1); color: #fff; border-radius: 4px;">
                </div>
                <div class="form-group" style="margin-bottom: 25px;">
                    <input type="password" name="password" placeholder="Пароль" required style="width: 100%; padding: 12px; background: #1c1917; border: 1px solid rgba(255,255,255,0.1); color: #fff; border-radius: 4px;">
                </div>
                <button type="submit" name="login_submit" class="auth-btn" style="width: 100%; background: #fff; color: #000; border: none; padding: 12px; font-weight: bold; border-radius: 4px; cursor: pointer;">Войти</button>
            </form>

            <p class="auth-switch" style="text-align: center; margin-top: 20px; color: #aaa;">Нет аккаунта? <a href="register.php" style="color: #fff;">Зарегистрироваться</a></p>
        </div>
    </div>

    <footer class="site-footer">
        <div class="footer-container" style="text-align: center; padding: 20px; color: #555;">
            &copy; 2026 Все права защищены
        </div>
    </footer>

</body>
</html>