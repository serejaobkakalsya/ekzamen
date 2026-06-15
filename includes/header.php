<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Учусь.РФ</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <a href="index.php" class="logo">Учусь.РФ</a>
      <nav>
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="cabinet.php">Личный кабинет</a>
          <a href="application.php">Заявка</a>
          <?php if (!empty($_SESSION['is_admin'])): ?>
            <a href="admin.php">Администрирование</a>
          <?php endif; ?>
          <a href="logout.php">Выход</a>
        <?php else: ?>
          <a href="login.php">Вход</a>
          <a href="register.php">Регистрация</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="container">
