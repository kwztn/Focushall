<?php
session_start();

// 1. Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Для оставления отзыва необходимо войти в аккаунт!'); window.location.href='login.php';</script>";
    exit();
}

// 2. Подключение к БД
$link = mysqli_connect('localhost', 'root', '', 'photostudio_for_events');

if (!$link) {
    die("Ошибка подключения к БД: " . mysqli_connect_error());
}

$user_id = $_SESSION['user_id'];

// 3. ОБРАБОТКА ДОБАВЛЕНИЯ ОТЗЫВА
if (isset($_POST['submit_review'])) {
    $review_text = mysqli_real_escape_string($link, $_POST['review_text']);
    $review_date = date('Y-m-d');
    
    if (!empty($review_text) && strlen($review_text) <= 300) {
        $insert_query = "INSERT INTO `Review` (`Text`, `Date`, `ID_Users`) 
                         VALUES ('$review_text', '$review_date', '$user_id')";
        
        if (mysqli_query($link, $insert_query)) {
            echo "<script>alert('Отзыв успешно добавлен!'); window.location.href='reviews.php';</script>";
            exit();
        } else {
            echo "<script>alert('Ошибка: " . mysqli_error($link) . "');</script>";
        }
    } else {
        echo "<script>alert('Отзыв должен содержать от 1 до 300 символов!');</script>";
    }
}

// 4. ПОЛУЧЕНИЕ СПИСКА ОТЗЫВОВ (исправлено: Name -> FIO)
$reviews_query = "SELECT r.*, u.FIO as user_name 
                  FROM `Review` r 
                  JOIN `Users` u ON r.ID_Users = u.ID_Users 
                  ORDER BY r.Date DESC, r.ID_Review DESC";
$reviews_result = mysqli_query($link, $reviews_query);

$reviews = [];
if ($reviews_result) {
    while ($row = mysqli_fetch_assoc($reviews_result)) {
        $reviews[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FocusHall — Отзывы</title>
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
        <span></span>
        <span></span>
        <span></span>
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

    <main class="reviews-wrapper">
        <h2 class="reviews-main-title">Отзывы</h2>

        <div class="reviews-container">
            
            <div class="reviews-feed-column">
                <?php if (empty($reviews)): ?>
                    <p style="color: #888; text-align: center; padding: 40px;">Пока нет отзывов. Будьте первым!</p>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-card">
                            <h3 class="review-author"><?php echo htmlspecialchars($review['user_name']); ?></h3>
                            <p class="review-text">
                                <?php echo htmlspecialchars($review['Text']); ?>
                            </p>
                            <small style="color: #666; display: block; margin-top: 10px;">
                                <?php echo date('d.m.Y', strtotime($review['Date'])); ?>
                            </small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="reviews-form-column">
                <div class="review-form-card">
                    <h3 class="review-form-title">Оставьте свой отзыв о нас</h3>
                    
                    <form action="reviews.php" method="POST" id="add-review-form">
                        <div class="review-input-group">
                            <textarea class="review-textarea" name="review_text" placeholder="Введите текст..." required maxlength="300"></textarea>
                            <small style="color: #888; font-size: 12px;">Максимум 300 символов</small>
                        </div>
                        <div class="review-submit-box">
                            <button type="submit" name="submit_review" class="btn-submit-review">Отправить</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </main>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-copy">&copy; 2026 Все права защищены</div>
            <div class="footer-logo"><img src="img/logo.png" alt="FocusHall" class="footer-logo-img"></div>
            <div class="footer-links">
                <a href="#">Политика конфиденциальности</a>
                <a href="#">Согласие на обработку данных</a>
            </div>
        </div>
    </footer>

</body>
</html>
<?php mysqli_close($link); ?>