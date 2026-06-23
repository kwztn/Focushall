<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FocusHall — Регистрация</title>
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
            <a href="login.php" class="profile-link"><img src="img/account.png" alt="Профиль" class="profile-icon-img"></a>
        </div>
    </header>

    <div class="auth-wrapper">
        <h2 class="auth-title">Регистрация</h2>
        <div class="auth-card">
            <form action="auth_handler.php" method="POST" id="regForm">
                <div class="form-group">
                    <input type="text" name="fio" placeholder="Ваше ФИО" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" id="regEmail" placeholder="Ваш email" required>
                </div>
                <div class="form-group">
                    <input type="text" name="phone" id="regPhone" placeholder="+7 (___) ___-__-__" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Пароль" required>
                </div>
                <button type="submit" name="register_submit" class="auth-btn">Зарегистрироваться</button>
            </form>
            <p class="auth-switch">Уже есть аккаунт? <a href="login.php">Войти</a></p>
        </div>
    </div>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-copy">&copy; 2023 Все права защищены</div>
            <div class="footer-logo"><img src="img/logo.png" alt="FocusHall" class="footer-logo-img"></div>
            <div class="footer-links"><a href="#">Политика конфиденциальности</a></div>
        </div>
    </footer>
</body>
</html>