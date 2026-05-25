<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];
    include('db.php');
    $query = $con->query("SELECT * FROM users WHERE login='$login' AND password='$password'");
    if (!$query) die('query error: ' . $con->error);
    $user = $query->fetch_assoc();
    if (!$user) {
        echo 'Неверный логин или пароль';
        die();
    }
    session_start();
    $_SESSION['user_id'] = $user['id'];
    // Проверка на администратора
    if ($user['login'] == 'Admin26') {
        $_SESSION['admin'] = true;
        header('Location: admin.php');
    } else {
        header('Location: create.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Вход - Конференции.РФ</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 400px;
            margin: 0 auto;
            background: #FFFFFF;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            font-size: 36px;
            font-weight: 700;
            color: #343A40;
            margin-bottom: 10px;
        }

        .container > p {
            text-align: center;
            font-size: 16px;
            color: #343A40;
            margin-bottom: 20px;
        }

        form label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #343A40;
        }

        form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #CED4DA;
            border-radius: 4px;
            font-family: 'Roboto', sans-serif;
            font-size: 16px;
            transition: border 0.2s, box-shadow 0.2s;
        }

        form input:focus {
            outline: none;
            border-color: #28A745;
            box-shadow: 0 0 0 2px rgba(40,167,69,0.2);
        }

        form button {
            width: 100%;
            padding: 12px;
            background-color: #28A745;
            color: white;
            font-weight: 700;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.2s;
        }

        form button:hover {
            background-color: #218838;
        }

        .link {
            text-align: center;
            margin-top: 20px;
        }

        .link a {
            color: #28A745;
            text-decoration: none;
            font-weight: 500;
        }

        .link a:hover {
            text-decoration: underline;
        }

        /* Адаптив для мобильных 390px */
        @media (max-width: 390px) {
            body {
                padding: 15px;
            }
            .container {
                padding: 20px;
            }
            h1 {
                font-size: 28px;
            }
            form input,
            form button {
                padding: 8px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Вход в систему</h1>
        <p>Войдите в свой аккаунт</p>

        <form method="POST" action="">
            <label for="login">Логин</label>
            <input type="text" id="login" name="login" required>

            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Войти</button>
        </form>

        <div class="link">
            <p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
        </div>
    </div>
</body>
</html>