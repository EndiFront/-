<?php
require_once '../db.php';
session_start();

// 1. Проверяем тот же ключ, который задали в login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Убедитесь, что имя таблицы совпадает (user или users)
$stmt = $conn->prepare("SELECT email, lastname, name, date, tell FROM user WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();

if (!$user_data) {
    die("Пользователь не найден.");
}
?>

<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../css/profile.css" />
    <link rel="icon" href="../img/photo_2026-01-29_15-05-31-Photoroom.png" />
    <title>Мой Аккаунт</title>
  </head>
  <body>
    <header id="header">
      <div class="container">
        <div class="header__inner">
          <div class="header_content">
            <div class="header__logo">
              <a href="../index.html">
                <img src="../img/photo_2026-01-29_15-05-31-Photoroom.png" alt="logo" class="header__logo-img" />
              </a>
            </div>
            <div class="header_right">
              <div class="login">
                  <a href="login.php" style="color: #E3E3E3; text-decoration: none; margin-right: 15px;">Выход</a>
              </div>
              <div class="profile">
                <a href="./profile.php">
                  <img src="../img/account_circle_24dp_E3E3E3_FILL0_wght400_GRAD0_opsz24.svg" alt="profile" class="profile__img" />
                </a>
                <div class="login">
                  <a href="./profile.php">Мой Аккаунт</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>
    <main>
      <div class="container">
        <h1 class="title">Мой Аккаунт</h1>
        <div class="content">
          <div class="info">
            <h1 class="name">Данные</h1>
            <h4>E-mail: <?php echo htmlspecialchars($user_data['email']); ?></h4>
            <h4>Фамилия: <?php echo htmlspecialchars($user_data['lastname']); ?></h4>
            <h4>Имя: <?php echo htmlspecialchars($user_data['name']); ?></h4>
            <h4>Дата рождения: <?php echo htmlspecialchars($user_data['date']); ?></h4>
            <h4>Телефон: <?php echo htmlspecialchars($user_data['tell']); ?></h4>
            <div class="passwor">
              <h4>Пароль: ********</h4>
              <img src="../img/edit.png" alt="edit password" />
            </div>
          </div>
          
          <div class="my_plays">
            <h1 class="title">Мои покупки</h1>
            <div class="list">
              <div class="list_one">
                <img src="../img/image 4-4.png" alt="rdr 2" />
                <h1 class="name">
                  Red Dead <br />
                  Redemption 2
                </h1>
                <div class="price">
                  <h1>3756₽</h1>
                </div>
                <p class="description">Дата покупки:1.12.25</p>
                <a href="#" class="link">
                  <button>Подробнее</button>
                </a>
              </div>
              <div class="list_one">
                <img src="../img/v-buks.png" alt="v-buks" />
                <h1 class="name">
                  100 v-buks
                </h1>
                <div class="price">
                  <h1>1200₽</h1>
                </div>
                <p class="description">Дата покупки: 30.11.25</p>
                <a href="#" class="link">
                  <button>Подробнее</button>
                </a>
              </div>
              <div class="list_one">
                <img src="../img/cyberpanc.png" alt="cyberpanc" />
                <h1 class="name">
                  Cyberpanc 2077
                </h1>
                <div class="price">
                  <h1>2389₽</h1>
                </div>
                <p class="description">Дата покупки: 3.02.26</p>
                <a href="#" class="link">
                  <button>Подробнее</button>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
    <footer id="footer">
      <div class="container">
        <div class="footer__inner">
          <div class="footer__content">
            <div class="stol_one">
              <p>+7 900-899-33-77</p>
              <p>game@grad.ru</p>
            </div>
            <div class="stol_two">
              <p>Клиентам</p>
              <p>Партнерам</p>
              <p>О нас</p>
              <p>Контакты</p>
            </div>
            <div class="stol_three">
              <p>Главная</p>
              <p>Регистрация</p>
              <p>Авторизация</p>
              <p>Личный кабинет</p>
              <p>Поиск</p>
            </div>
          </div>
        </div>
      </div>
    </footer>
    </body>
</html>