<?php 
  require_once '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Получаем данные из $_POST и сохраняем в переменные
    $email = $_POST['email'];
    $lastname = $_POST['lastname'];
    $name = $_POST['username']; // В форме поле называется 'username', в базу пишем как 'name'
    $date = $_POST['data_of_birth']; // В форме 'data_of_birth', в базу как 'date'
    $tell = $_POST['tel']; // В форме 'tel', в базу как 'tell'
    $password = $_POST['password'];
    $password_repeat = $_POST['password_repeat'];

    // Проверка совпадения паролей
    if ($password !== $password_repeat) {
        echo "<script>alert('Пароли не совпадают!');</script>";
    } else {
        // Хешируем пароль
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 2. Подготавливаем запрос СТРОГО по вашей структуре из phpMyAdmin
        // Колонки: email, lastname, name, date, tell, password
        $stmt = $conn->prepare("INSERT INTO user (email, lastname, name, date, tell, password) VALUES (?, ?, ?, ?, ?, ?)");

        if ($stmt === false) {
            // Если таблица называется иначе (например, без 's'), здесь выведется ошибка
            die("Ошибка базы данных: " . $conn->error);
        }

        // 3. Привязываем переменные (теперь все имена совпадают с объявленными выше)
        $stmt->bind_param("ssssss", 
            $email,            
            $lastname,         
            $name,         
            $date,              
            $tell,              
            $hashed_password   
        );

        // 4. Выполняем запрос
        if ($stmt->execute()) {
            echo "<script>alert('Регистрация прошла успешно!'); window.location.href = 'login.php';</script>";
        } else {
            echo "Ошибка выполнения запроса: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../css/register.css" />
    <link rel="icon" href="../img/photo_2026-01-29_15-05-31-Photoroom.png" />
    <title>Регистрация</title>
  </head>
  <body>
    <div class="register">
      <h1>Регистрация</h1>
      <form action="register.php" method="POST">
        <input
          type="email"
          name="email"
          placeholder="Электронная почта"
          required
        />
        <input type="text" name="lastname" placeholder="Фамилия" required />
        <input type="text" name="username" placeholder="Имя" required />
        <input
          type="date"
          name="data_of_birth"
          placeholder="Дата рождения"
          required
        />
        <input type="number" name="tel" placeholder="Номер телефона" required />
        <input type="password" name="password" placeholder="Пароль" required />
        <input
          type="password"
          name="password_repeat"
          placeholder="Повтор пароль"
          required
        />
        <div class="checkbox">
          <input type="checkbox" required/>
          <p>Я соглашаюсь на обработку персональных данных</p>
        </div>
        <button type="submit">Регистрация</button>
        <div class="link">
          <a href="login.php">Войти</a>
        </div>
      </form>
    </div>
  </body>
</html>

