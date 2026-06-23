<?php
session_start();

// 1. Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Для бронирования необходимо войти в аккаунт!'); window.location.href='login.php';</script>";
    exit();
}

// 2. Подключение к БД
$link = mysqli_connect('localhost', 'root', '', 'photostudio_for_events');

if (!$link) {
    die("Ошибка подключения к БД: " . mysqli_connect_error());
}

$user_id = $_SESSION['user_id'];
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Клиент';

// 3. ОБРАБОТКА БРОНИРОВАНИЯ
if (isset($_POST['submit_booking'])) {
    $id_hall = (int)$_POST['hall'];
    $date = mysqli_real_escape_string($link, $_POST['booking_date']);
    $time = mysqli_real_escape_string($link, $_POST['booking_time']);
    $event_type = isset($_POST['event_type']) ? mysqli_real_escape_string($link, $_POST['event_type']) : 'Фотосессия';
    $status = "Подтверждено";

    if ($id_hall > 0 && !empty($date) && !empty($time)) {
        
        // Получаем цену зала
        $price_query = mysqli_query($link, "SELECT `Price` FROM `Hall` WHERE `ID_Hall` = '$id_hall' LIMIT 1");
        $total_cost = 0;
        
        if ($price_query && mysqli_num_rows($price_query) > 0) {
            $hall_data = mysqli_fetch_assoc($price_query);
            $total_cost = $hall_data['Price'];
        }
        
        // INSERT с ID_Photographer = NULL
        $insert_query = "INSERT INTO `Booking` (`ID_Users`, `ID_Hall`, `Date`, `Time`, `Status`, `Event_type`, `Total_cost`, `ID_Photographer`) 
                         VALUES ('$user_id', '$id_hall', '$date', '$time', '$status', '$event_type', '$total_cost', NULL)";
        
        if (mysqli_query($link, $insert_query)) {
            echo "<script>alert('Зал успешно забронирован! Стоимость: " . $total_cost . " руб.'); window.location.href='account.php';</script>";
            exit();
        } else {
            echo "<script>alert('Ошибка: " . mysqli_error($link) . "');</script>";
        }
    } else {
        echo "<script>alert('Пожалуйста, заполните все обязательные поля!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FocusHall — Бронирование</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <a href="index.html" class="logo-link">
            <img src="img/logo.png" alt="FocusHall Logo" class="main-logo">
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

    <main class="booking-wrapper" style="padding: 40px 20px; max-width: 800px; margin: 0 auto;">
        <h2 style="font-size: 32px; margin-bottom: 10px; text-align: center;">Онлайн-бронирование</h2>
        <p style="text-align: center; margin-bottom: 40px; color: #aaa;">Рады видеть вас, <?php echo htmlspecialchars($user_name); ?>! Выберите параметры вашей съемки.</p>

        <form action="booking.php" method="POST" style="background: #141210; padding: 30px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
            
            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 10px; color: #fff;">Выберите интерьерный зал:</label>
                <select name="hall" required style="width: 100%; padding: 12px; background: #1c1917; border: 1px solid rgba(255,255,255,0.1); color: #fff; border-radius: 4px;">
                    <option value="">-- Выберите локацию --</option>
                    <?php
                    $halls_res = mysqli_query($link, "SELECT * FROM `Hall`");
                    while ($hall = mysqli_fetch_assoc($halls_res)) {
                        echo "<option value='{$hall['ID_Hall']}'>{$hall['Name']} — {$hall['Price']} руб./час</option>";
                    }
                    ?>
                </select>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 10px; color: #fff;">Выберите дату съемки:</label>
                <input type="date" name="booking_date" required min="<?php echo date('Y-m-d'); ?>" style="width: 100%; padding: 12px; background: #1c1917; border: 1px solid rgba(255,255,255,0.1); color: #fff; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 10px; color: #fff;">Выберите желаемое время:</label>
                <select name="booking_time" required style="width: 100%; padding: 12px; background: #1c1917; border: 1px solid rgba(255,255,255,0.1); color: #fff; border-radius: 4px;">
                    <option value="">-- Выберите временной интервал --</option>
                    <option value="09:00:00">09:00 — 10:00</option>
                    <option value="10:00:00">10:00 — 11:00</option>
                    <option value="11:00:00">11:00 — 12:00</option>
                    <option value="12:00:00">12:00 — 13:00</option>
                    <option value="13:00:00">13:00 — 14:00</option>
                    <option value="14:00:00">14:00 — 15:00</option>
                    <option value="15:00:00">15:00 — 16:00</option>
                    <option value="16:00:00">16:00 — 17:00</option>
                    <option value="17:00:00">17:00 — 18:00</option>
                    <option value="18:00:00">18:00 — 19:00</option>
                    <option value="19:00:00">19:00 — 20:00</option>
                    <option value="20:00:00">20:00 — 21:00</option>
                    <option value="21:00:00">21:00 — 22:00</option>
                </select>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 10px; color: #fff;">Тип мероприятия:</label>
                <select name="event_type" required style="width: 100%; padding: 12px; background: #1c1917; border: 1px solid rgba(255,255,255,0.1); color: #fff; border-radius: 4px;">
                    <option value="">-- Выберите тип --</option>
                    <option value="Фотосессия">Фотосессия</option>
                    <option value="Видеосъемка">Видеосъемка</option>
                    <option value="Презентация">Презентация</option>
                    <option value="Лекция">Лекция</option>
                    <option value="Мастер-класс">Мастер-класс</option>
                    <option value="Другое">Другое</option>
                </select>
            </div>

            <div style="text-align: center;">
                <button type="submit" name="submit_booking" style="background: #fff; color: #000; border: none; padding: 15px 40px; font-size: 16px; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.3s;">
                    Подтвердить и забронировать
                </button>
            </div>

        </form>
    </main>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-copy">&copy; 2026 Все права защищены</div>
            <div class="footer-logo"><img src="img/logo.png" alt="FocusHall" class="footer-logo-img"></div>
            <div class="footer-links"><a href="#">Политика конфиденциальности</a></div>
        </div>
    </footer>

</body>
</html>
<?php mysqli_close($link); ?>