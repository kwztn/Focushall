<?php
session_start();

$link = mysqli_connect('localhost', 'root', '', 'photostudio_for_events');

if (!$link) {
    die("Ошибка подключения к БД: " . mysqli_connect_error());
}

if (isset($_POST['register_submit'])) {
    $fio = mysqli_real_escape_string($link, $_POST['fio']);
    $email = mysqli_real_escape_string($link, $_POST['email']);
    $phone = mysqli_real_escape_string($link, $_POST['phone']);
    $password = mysqli_real_escape_string($link, $_POST['password']);

    $check = mysqli_query($link, "SELECT * FROM Users WHERE Email = '$email' OR Phone = '$phone'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Пользователь с таким Email или Телефоном уже существует!'); window.location.href='register.php';</script>";
    } else {
        $query = "INSERT INTO Users (FIO, Phone, Email, Password) VALUES ('$fio', '$phone', '$email', '$password')";
        if (mysqli_query($link, $query)) {
            echo "<script>alert('Регистрация успешна!'); window.location.href='login.php';</script>";
        } else {
            echo "Ошибка: " . mysqli_error($link);
        }
    }
}

// АВТОРИЗАЦИЯ
if (isset($_POST['login_submit'])) {
    $login_data = mysqli_real_escape_string($link, $_POST['login_data']);
    $password = mysqli_real_escape_string($link, $_POST['password']);
    $role = $_POST['role']; // admin или client

    // Делаем имена таблиц и полей строчными
    $query = "SELECT * FROM `users` WHERE (`email` = '$login_data' OR `phone` = '$login_data') AND `password` = '$password' LIMIT 1";
    $result = mysqli_query($link, $query);

    // Если запрос сломался, выводим точную причину
    if (!$result) {
        die("Ошибка в SQL-запросе: " . mysqli_error($link) . ". Проверь названия столбцов в phpMyAdmin!");
    }

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Записываем сессию
        $_SESSION['user_id'] = $user['id_users'] ?? $user['ID_Users'] ?? $user['id']; 
        $_SESSION['user_name'] = $user['fio'] ?? $user['FIO'];
        $_SESSION['user_role'] = ($role === 'admin') ? 'admin' : 'client';

        session_write_close(); // Принудительно сохраняем сессию

        // Перенаправление
        if ($_SESSION['user_role'] === 'admin') {
            header('Location: admin.php');
        } else {
            header('Location: booking.php');
        }
        exit();
    } else {
        echo "<script>alert('Неверный логин или пароль!'); window.location.href='login.php';</script>";
    }
}

mysqli_close($link);
?>