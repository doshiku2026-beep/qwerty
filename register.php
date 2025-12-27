<?php
include 'template/head.php';
include 'template/nav.php';

$mysqli = new mysqli("localhost", "root", "", "avtomagazin");


if ($mysqli->connect_error) {
    die("Ошибка подключения: " . $mysqli->connect_error);
}

$error_message = "";
$success_message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
  
    $username = $mysqli->real_escape_string(trim($_POST['username']));
    $password = $mysqli->real_escape_string(trim($_POST['password']));
    $email = $mysqli->real_escape_string(trim($_POST['email']));
    $first_name = $mysqli->real_escape_string(trim($_POST['first_name']));
    $last_name = $mysqli->real_escape_string(trim($_POST['last_name']));
    $phone = $mysqli->real_escape_string(trim($_POST['phone']));
    $address = $mysqli->real_escape_string(trim($_POST['address']));



    $role = 'client';
    $is_active = 1;
    $created_at = date('Y-m-d H:i:s');


    $check_query = "SELECT id FROM users WHERE username = '$username' OR email = '$email' LIMIT 1";
    $result = $mysqli->query($check_query);
    if ($result->num_rows > 0) {
        $error_message = "Пользователь с таким логином или email уже существует.";
    } else {
 
        $sql = "INSERT INTO users (username, password, email, first_name, last_name, phone, address, role, created_at, is_active) 
                VALUES ('$username', '$hashed_password', '$email', '$first_name', '$last_name', '$phone', '$address', '$role', '$created_at', '$is_active')";

        if ($mysqli->query($sql) === TRUE) {
            $success_message = "Новый аккаунт успешно создан! Вы можете войти.";
        } else {
            $error_message = "Ошибка при регистрации: " . $mysqli->error;
        }
    }
}
?>

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card mt-5">
            <div class="card-header">
                <h2 class="text-center">Регистрация нового пользователя</h2>
            </div>
            <div class="card-body">
                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>
                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="form-group mb-3">
                        <label for="username">Логин (username):</label>
                        <input type="text" class="form-control" name="username" placeholder="Введите ваш логин" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="password">Пароль:</label>
                        <input type="password" class="form-control" name="password" placeholder="Введите пароль" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="email">Email:</label>
                        <input type="email" class="form-control" name="email" placeholder="Введите ваш email" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="first_name">Имя:</label>
                        <input type="text" class="form-control" name="first_name" placeholder="Введите ваше имя">
                    </div>
                    <div class="form-group mb-3">
                        <label for="last_name">Фамилия:</label>
                        <input type="text" class="form-control" name="last_name" placeholder="Введите вашу фамилию">
                    </div>
                    <div class="form-group mb-3">
                        <label for="phone">Телефон:</label>
                        <input type="text" class="form-control" name="phone" placeholder="Введите номер телефона">
                    </div>
                    <div class="form-group mb-3">
                        <label for="address">Адрес:</label>
                        <input type="text" class="form-control" name="address" placeholder="Введите адрес">
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="register" class="btn btn-primary">Зарегистрироваться</button>
                    </div>
                    <div class="mt-3 text-center">
                        <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
