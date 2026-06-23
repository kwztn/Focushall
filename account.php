<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$link = mysqli_connect('localhost', 'root', '', 'photostudio_for_events');

if (!$link) {
    die("Ошибка подключения к базе данных: " . mysqli_connect_error());
}

$user_id = $_SESSION['user_id'];

$user_query = "SELECT * FROM Users WHERE ID_Users = '$user_id' LIMIT 1";
$user_res = mysqli_query($link, $user_query);
$user_data = mysqli_fetch_assoc($user_res);

$bookings_query = "SELECT b.*, h.Name AS HallName 
                   FROM Booking b 
                   JOIN Hall h ON b.ID_Hall = h.ID_Hall 
                   WHERE b.ID_Users = '$user_id' 
                   ORDER BY b.Date DESC";
$bookings_res = mysqli_query($link, $bookings_query);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FocusHall — Личный кабинет</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <a href="index.html" class="logo-link">
            <img src="img/logo.png" alt="FocusHall" class="main-logo">
        </a>
        <nav class="main-nav">
            <input type="checkbox" id="burger-toggle" class="burger-toggle">
            <label for="burger-toggle" class="burger-btn">
                <span></span><span></span><span></span>
            </label>
            <ul class="nav-menu">
                <li><a href="interiors.html">Интерьеры и зоны</a></li>
                <li><a href="prices.html">Цены</a></li>
                <li><a href="booking.php">Бронирование</a></li>
                <li><a href="reviews.php">Отзывы</a></li>
                <li><a href="contacts.html">Контакты</a></li>
            </ul>
        </nav>
        <div class="user-profile">
            <a href="account.php" class="profile-link">
                <img src="img/account.png" alt="Профиль" class="profile-icon-img">
            </a>
        </div>
    </header>

    <main class="account-wrapper">
        <h2 class="account-title">Личный кабинет</h2>

        <div class="profile-info-block">
            <div class="profile-avatar-placeholder">
                <img src="img/account.png" alt="Аватар">
            </div>
            <div class="profile-fields">
                <div class="profile-static-field">
                    <span class="field-value"><?php echo htmlspecialchars($user_data['FIO']); ?></span>
                </div>
                <div class="profile-static-field">
                    <span class="field-value"><?php echo htmlspecialchars($user_data['Email'] . ' / ' . $user_data['Phone']); ?></span>
                </div>
                
                <div style="margin-top: 15px;">
                    <a href="logout.php" style="color: #ff4d4d; text-decoration: none; border-bottom: 1px dashed #ff4d4d; font-size: 14px;">Выйти из аккаунта</a>
                </div>
            </div>
        </div>

        <h3 class="history-section-title">История бронирований</h3>

        <div class="booking-history-grid" style="display: block;">
            <?php if (mysqli_num_rows($bookings_res) > 0): ?>
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px; background: #121110; border: 1px solid #222;">
                    <thead>
                        <tr style="background: #1a1917; color: #aaa; text-align: left;">
                            <th style="padding: 15px; border: 1px solid #222;">Зал</th>
                            <th style="padding: 15px; border: 1px solid #222;">Дата</th>
                            <th style="padding: 15px; border: 1px solid #222;">Время</th>
                            <th style="padding: 15px; border: 1px solid #222;">Стоимость</th>
                            <th style="padding: 15px; border: 1px solid #222;">Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($bookings_res)): ?>
                            <tr style="border-bottom: 1px solid #222;">
                                <td style="padding: 15px; border: 1px solid #222;"><?php echo htmlspecialchars($row['HallName']); ?></td>
                                <td style="padding: 15px; border: 1px solid #222;"><?php echo date('d.m.Y', strtotime($row['Date'])); ?></td>
                                <td style="padding: 15px; border: 1px solid #222;"><?php echo date('H:i', strtotime($row['Time'])); ?></td>
                                <td style="padding: 15px; border: 1px solid #222;"><?php echo number_format($row['Total_cost'], 0, '.', ' '); ?> ₽</td>
                                <td style="padding: 15px; border: 1px solid #222;">
                                    <span style="background: #333; padding: 4px 8px; border-radius: 4px; font-size: 13px;">
                                        <?php echo htmlspecialchars($row['Status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-history-message">У вас пока нет забронированных залов.</div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-copy">
                &copy; 2026 Все права защищены
            </div>
            <div class="footer-logo">
                <img src="img/logo.png" alt="FocusHall" class="footer-logo-img">
            </div>
            <div class="footer-links">
                <a href="#">Политика конфиденциальности</a>
            </div>
        </div>
    </footer>

</body>
</html>
<?php mysqli_close($link); ?>