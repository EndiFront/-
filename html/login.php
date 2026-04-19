<?php 
  require_once '../db.php';
  session_start();

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $email = $_POST['username']; // Поле email в форме называется 'username'
      $password = $_POST['password'];

      // 1. Ищем пользователя в таблице 'users' по email
      $stmt = $conn->prepare("SELECT id, password FROM user WHERE email = ?");
      
      if ($stmt === false) {
          die("Ошибка запроса: " . $conn->error);
      }

      $stmt->bind_param("s", $email);
      $stmt->execute();
      $result = $stmt->get_result();

      // 2. Если пользователь найден
      if ($user = $result->fetch_assoc()) {
          // Проверяем, совпадает ли введенный пароль с хешем из базы
          if (password_verify($password, $user['password'])) {
              // Пароль верный! Сохраняем ID пользователя в сессию
              $_SESSION['user_id'] = $user['id'];
              
              echo "<script>alert('Вход выполнен!'); window.location.href = 'profile.php';</script>";
              exit();
          } else {
              echo "<script>alert('Неверный пароль!');</script>";
          }
      } else {
          echo "<script>alert('Пользователь с таким email не найден!');</script>";
      }

      $stmt->close();
  }
?>

<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../css/login.css" />
    <link rel="icon" href="../img/photo_2026-01-29_15-05-31-Photoroom.png">
    <title>Вход</title>
  </head>
  <body>
    <div class="login">
      <h1>Вход</h1>
      <form action="login.php" method="POST">
        <input type="email" name="username" placeholder="Электронная почта" required />
        <input type="password" name="password" placeholder="Пароль" required />
        <button type="submit">Войти</button>
        <div class="link">
          <a
            target="_blank"
            href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQs2Ukbi3yBfUSGM_BETyhRXrPDMGDeiWWb8A&s"
            >Забыли пароль</a
          >
          <span>/</span>
          <a href="register.html">Регистрация</a>
        </div>
      </form>
    </div>
  </body>
</html>

