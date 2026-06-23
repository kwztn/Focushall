<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$link = mysqli_connect('localhost', 'root', '', 'photostudio_for_events');

if (!$link) {
    die("Ошибка подключения к БД: " . mysqli_connect_error());
}

// Удаление записей из таблиц
if (isset($_GET['delete_table']) && isset($_GET['delete_id'])) {
    $table = mysqli_real_escape_string($link, $_GET['delete_table']);
    $id = (int)$_GET['delete_id'];
    
    $pk = 'ID_' . $table;
    if ($table === 'Users') $pk = 'ID_Users';
    if ($table === 'Hall') $pk = 'ID_Hall';
    if ($table === 'Booking') $pk = 'ID_Booking';

    $delete_query = "DELETE FROM `$table` WHERE `$pk` = $id";
    mysqli_query($link, $delete_query);
    
    header('Location: admin.php');
    exit();
}

// Добавление зала
if (isset($_POST['add_hall'])) {
    $name = mysqli_real_escape_string($link, $_POST['name']);
    $price = (int)$_POST['price'];
    
    $insert_query = "INSERT INTO `Hall` (`Name`, `Price`) VALUES ('$name', '$price')";
    mysqli_query($link, $insert_query);
    
    header('Location: admin.php');
    exit();
}

// РЕДАКТИРОВАНИЕ ПОЛЬЗОВАТЕЛЯ
if (isset($_POST['edit_user'])) {
    $id = (int)$_POST['user_id'];
    $fio = mysqli_real_escape_string($link, $_POST['fio']);
    $phone = mysqli_real_escape_string($link, $_POST['phone']);
    $email = mysqli_real_escape_string($link, $_POST['email']);
    
    $update_query = "UPDATE `Users` SET `FIO` = '$fio', `Phone` = '$phone', `Email` = '$email' WHERE `ID_Users` = $id";
    mysqli_query($link, $update_query);
    
    header('Location: admin.php');
    exit();
}

// РЕДАКТИРОВАНИЕ ЗАЛА
if (isset($_POST['edit_hall'])) {
    $id = (int)$_POST['hall_id'];
    $name = mysqli_real_escape_string($link, $_POST['name']);
    $price = (int)$_POST['price'];
    
    $update_query = "UPDATE `Hall` SET `Name` = '$name', `Price` = '$price' WHERE `ID_Hall` = $id";
    mysqli_query($link, $update_query);
    
    header('Location: admin.php');
    exit();
}

// РЕДАКТИРОВАНИЕ БРОНИРОВАНИЯ
if (isset($_POST['edit_booking'])) {
    $id = (int)$_POST['booking_id'];
    $date = mysqli_real_escape_string($link, $_POST['date']);
    $time = mysqli_real_escape_string($link, $_POST['time']);
    $status = mysqli_real_escape_string($link, $_POST['status']);
    
    $update_query = "UPDATE `Booking` SET `Date` = '$date', `Time` = '$time', `Status` = '$status' WHERE `ID_Booking` = $id";
    mysqli_query($link, $update_query);
    
    header('Location: admin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>FocusHall — Панель Администратора</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { max-width: 1400px; margin: 40px auto; padding: 0 20px; color: #fff; }
        .admin-title { font-family: 'Kurale', serif; font-size: 32px; margin-bottom: 20px; color: #fff; }
        .table-section { background: #121110; padding: 20px; border: 1px solid #222; margin-bottom: 40px; }
        .table-section h3 { margin-bottom: 15px; font-size: 20px; color: #aaa; }
        .table-section h4 { margin: 20px 0 10px; font-size: 16px; color: #888; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { padding: 12px; text-align: left; border: 1px solid #333; font-size: 14px; }
        th { background: #1a1917; color: #ccc; font-weight: normal; }
        
        .btn-delete { color: #ff4d4d; text-decoration: none; font-weight: bold; margin-right: 10px; }
        .btn-delete:hover { text-decoration: underline; }
        .btn-edit { color: #4dabff; text-decoration: none; font-weight: bold; }
        .btn-edit:hover { text-decoration: underline; }
        
        .admin-form { display: flex; gap: 15px; margin-top: 15px; flex-wrap: wrap; }
        .admin-form input, .admin-form select { padding: 8px; background: #222; border: 1px solid #444; color: #fff; border-radius: 4px; }
        .btn-add { background: #fff; color: #000; border: none; padding: 8px 15px; cursor: pointer; font-weight: bold; }
        .btn-logout { background: #ff4d4d; color: #fff; padding: 10px 20px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        
        .views-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .view-card { background: #1a1917; padding: 15px; border: 1px solid #333; border-radius: 4px; }
        .view-card h4 { color: #fff; margin-bottom: 10px; }
        .view-card table { font-size: 12px; }
        .view-card th, .view-card td { padding: 6px; }
        
        /* Модальное окно */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.8); }
        .modal-content { background: #121110; margin: 5% auto; padding: 30px; border: 1px solid #333; border-radius: 8px; width: 90%; max-width: 600px; }
        .modal-content h3 { margin-bottom: 20px; color: #fff; }
        .modal-content label { display: block; margin-bottom: 5px; color: #aaa; }
        .modal-content input, .modal-content select { width: 100%; padding: 10px; margin-bottom: 15px; background: #222; border: 1px solid #444; color: #fff; border-radius: 4px; }
        .modal-buttons { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
        .btn-save { background: #4CAF50; color: #fff; border: none; padding: 10px 20px; cursor: pointer; font-weight: bold; border-radius: 4px; }
        .btn-cancel { background: #666; color: #fff; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; }
        .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close:hover { color: #fff; }
    </style>
</head>
<body>

    <div class="admin-container">
        <h2 class="admin-title">Панель администратора (CRUD)</h2>
        <a href="logout.php" class="btn-logout">Выйти из панели</a>

        <!-- ТАБЛИЦА: Пользователи -->
        <div class="table-section">
            <h3>Таблица: Пользователи (Users)</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ФИО</th>
                        <th>Телефон</th>
                        <th>Email</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($link, "SELECT * FROM `Users`");
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                                <td>{$row['ID_Users']}</td>
                                <td>{$row['FIO']}</td>
                                <td>{$row['Phone']}</td>
                                <td>{$row['Email']}</td>
                                <td>
                                    <a class='btn-edit' href='#' onclick='openEditUserModal({$row['ID_Users']}, \"{$row['FIO']}\", \"{$row['Phone']}\", \"{$row['Email']}\"); return false;'>Редактировать</a>
                                    <a class='btn-delete' href='admin.php?delete_table=Users&delete_id={$row['ID_Users']}' onclick='return confirm(\"Удалить?\")'>Удалить</a>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- ТАБЛИЦА: Залы -->
        <div class="table-section">
            <h3>Таблица: Залы (Hall)</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название зала</th>
                        <th>Цена за час</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($link, "SELECT * FROM `Hall`");
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                                <td>{$row['ID_Hall']}</td>
                                <td>{$row['Name']}</td>
                                <td>{$row['Price']} ₽</td>
                                <td>
                                    <a class='btn-edit' href='#' onclick='openEditHallModal({$row['ID_Hall']}, \"{$row['Name']}\", {$row['Price']}); return false;'>Редактировать</a>
                                    <a class='btn-delete' href='admin.php?delete_table=Hall&delete_id={$row['ID_Hall']}' onclick='return confirm(\"Удалить?\")'>Удалить</a>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>

            <h4>Быстрое добавление нового зала:</h4>
            <form class="admin-form" action="admin.php" method="POST">
                <input type="text" name="name" placeholder="Название зала" required>
                <input type="number" name="price" placeholder="Цена за час" required>
                <button type="submit" name="add_hall" class="btn-add">Добавить</button>
            </form>
        </div>

        <!-- ТАБЛИЦА: Бронирования -->
        <div class="table-section">
            <h3>Таблица: Бронирования (Booking)</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID Брони</th>
                        <th>ID Клиента</th>
                        <th>Дата</th>
                        <th>Время</th>
                        <th>Статус</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($link, "SELECT * FROM `Booking` ORDER BY `Date` DESC");
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                                <td>{$row['ID_Booking']}</td>
                                <td>{$row['ID_Users']}</td>
                                <td>{$row['Date']}</td>
                                <td>{$row['Time']}</td>
                                <td>{$row['Status']}</td>
                                <td>
                                    <a class='btn-edit' href='#' onclick='openEditBookingModal({$row['ID_Booking']}, \"{$row['Date']}\", \"{$row['Time']}\", \"{$row['Status']}\"); return false;'>Редактировать</a>
                                    <a class='btn-delete' href='admin.php?delete_table=Booking&delete_id={$row['ID_Booking']}' onclick='return confirm(\"Удалить?\")'>Удалить</a>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- ПРЕДСТАВЛЕНИЯ (VIEWS) -->
        <div class="table-section">
            <h3>ПРЕДСТАВЛЕНИЯ (Views)</h3>
            <div class="views-grid">
                
                <!-- View: booking_with_halls -->
                <div class="view-card">
                    <h4>Бронирования с залами</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Зал</th>
                                <th>Дата</th>
                                <th>Клиент</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $view_res = mysqli_query($link, "
                                SELECT b.ID_Booking, h.Name as hall_name, b.Date, u.FIO 
                                FROM Booking b 
                                LEFT JOIN Hall h ON b.ID_Hall = h.ID_Hall 
                                LEFT JOIN Users u ON b.ID_Users = u.ID_Users 
                                ORDER BY b.Date DESC 
                                LIMIT 5
                            ");
                            while ($view = mysqli_fetch_assoc($view_res)) {
                                echo "<tr>
                                        <td>{$view['ID_Booking']}</td>
                                        <td>{$view['hall_name']}</td>
                                        <td>{$view['Date']}</td>
                                        <td>{$view['FIO']}</td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- View: users_with_bookings -->
                <div class="view-card">
                    <h4>Пользователи с бронированиями</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>ФИО</th>
                                <th>Email</th>
                                <th>Кол-во броней</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $view_res = mysqli_query($link, "
                                SELECT u.FIO, u.Email, COUNT(b.ID_Booking) as booking_count 
                                FROM Users u 
                                LEFT JOIN Booking b ON u.ID_Users = b.ID_Users 
                                GROUP BY u.ID_Users 
                                ORDER BY booking_count DESC
                            ");
                            while ($view = mysqli_fetch_assoc($view_res)) {
                                echo "<tr>
                                        <td>{$view['FIO']}</td>
                                        <td>{$view['Email']}</td>
                                        <td>{$view['booking_count']}</td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- View: halls_statistics -->
                <div class="view-card">
                    <h4>Статистика залов</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>Зал</th>
                                <th>Цена</th>
                                <th>Бронирований</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $view_res = mysqli_query($link, "
                                SELECT h.Name, h.Price, COUNT(b.ID_Booking) as bookings_count 
                                FROM Hall h 
                                LEFT JOIN Booking b ON h.ID_Hall = b.ID_Hall 
                                GROUP BY h.ID_Hall
                            ");
                            while ($view = mysqli_fetch_assoc($view_res)) {
                                echo "<tr>
                                        <td>{$view['Name']}</td>
                                        <td>{$view['Price']} ₽</td>
                                        <td>{$view['bookings_count']}</td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- View: reviews_with_users -->
                <div class="view-card">
                    <h4>Отзывы с пользователями</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>Пользователь</th>
                                <th>Текст</th>
                                <th>Дата</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $view_res = mysqli_query($link, "
                                SELECT u.FIO, r.Text, r.Date 
                                FROM Review r 
                                LEFT JOIN Users u ON r.ID_Users = u.ID_Users 
                                ORDER BY r.Date DESC 
                                LIMIT 5
                            ");
                            while ($view = mysqli_fetch_assoc($view_res)) {
                                $text = mb_substr($view['Text'], 0, 30) . '...';
                                echo "<tr>
                                        <td>{$view['FIO']}</td>
                                        <td>{$text}</td>
                                        <td>{$view['Date']}</td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>

    <!-- МОДАЛЬНОЕ ОКНО: Редактирование пользователя -->
    <div id="editUserModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editUserModal')">&times;</span>
            <h3>Редактирование пользователя</h3>
            <form action="admin.php" method="POST">
                <input type="hidden" name="user_id" id="edit_user_id">
                <label>ФИО:</label>
                <input type="text" name="fio" id="edit_fio" required>
                <label>Телефон:</label>
                <input type="text" name="phone" id="edit_phone" required>
                <label>Email:</label>
                <input type="email" name="email" id="edit_email" required>
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeModal('editUserModal')">Отмена</button>
                    <button type="submit" name="edit_user" class="btn-save">Сохранить</button>
                </div>
            </form>
        </div>
    </div>

    <!-- МОДАЛЬНОЕ ОКНО: Редактирование зала -->
    <div id="editHallModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editHallModal')">&times;</span>
            <h3>Редактирование зала</h3>
            <form action="admin.php" method="POST">
                <input type="hidden" name="hall_id" id="edit_hall_id">
                <label>Название зала:</label>
                <input type="text" name="name" id="edit_hall_name" required>
                <label>Цена за час (₽):</label>
                <input type="number" name="price" id="edit_hall_price" required>
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeModal('editHallModal')">Отмена</button>
                    <button type="submit" name="edit_hall" class="btn-save">Сохранить</button>
                </div>
            </form>
        </div>
    </div>

    <!-- МОДАЛЬНОЕ ОКНО: Редактирование бронирования -->
    <div id="editBookingModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editBookingModal')">&times;</span>
            <h3>Редактирование бронирования</h3>
            <form action="admin.php" method="POST">
                <input type="hidden" name="booking_id" id="edit_booking_id">
                <label>Дата:</label>
                <input type="date" name="date" id="edit_booking_date" required>
                <label>Время:</label>
                <input type="time" name="time" id="edit_booking_time" required>
                <label>Статус:</label>
                <select name="status" id="edit_booking_status" required>
                    <option value="Подтверждено">Подтверждено</option>
                    <option value="В ожидании">В ожидании</option>
                    <option value="Отменено">Отменено</option>
                    <option value="Выполнено">Выполнено</option>
                </select>
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeModal('editBookingModal')">Отмена</button>
                    <button type="submit" name="edit_booking" class="btn-save">Сохранить</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Открытие модального окна для редактирования пользователя
        function openEditUserModal(id, fio, phone, email) {
            document.getElementById('edit_user_id').value = id;
            document.getElementById('edit_fio').value = fio;
            document.getElementById('edit_phone').value = phone;
            document.getElementById('edit_email').value = email;
            document.getElementById('editUserModal').style.display = 'block';
        }

        // Открытие модального окна для редактирования зала
        function openEditHallModal(id, name, price) {
            document.getElementById('edit_hall_id').value = id;
            document.getElementById('edit_hall_name').value = name;
            document.getElementById('edit_hall_price').value = price;
            document.getElementById('editHallModal').style.display = 'block';
        }

        // Открытие модального окна для редактирования бронирования
        function openEditBookingModal(id, date, time, status) {
            document.getElementById('edit_booking_id').value = id;
            document.getElementById('edit_booking_date').value = date;
            document.getElementById('edit_booking_time').value = time;
            document.getElementById('edit_booking_status').value = status;
            document.getElementById('editBookingModal').style.display = 'block';
        }

        // Закрытие модального окна
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Закрытие модального окна при клике вне его
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>

</body>
</html>
<?php mysqli_close($link); ?>