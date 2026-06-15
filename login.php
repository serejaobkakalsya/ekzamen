<?php
session_start();
if (isset($_SESSION['user_id'])) {
  header('Location: cabinet.php');
  exit;
}

require_once 'includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $login = trim($_POST['login'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($login === 'Admin26' && $password === 'Demo20') {
    $_SESSION['user_id'] = 0;
    $_SESSION['login'] = 'Admin26';
    $_SESSION['is_admin'] = true;
    header('Location: admin.php');
    exit;
  }

  if (empty($login) || empty($password)) {
    $error = 'Заполните все поля';
  } else {
    try {
      $db = Database::getInstance();
      $user = $db->query('SELECT * FROM users WHERE login = ?', [$login])->fetch();

      if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];
        $_SESSION['is_admin'] = false;
        $_SESSION['user_name'] = $user['full_name'];
        header('Location: cabinet.php');
        exit;
      } else {
        $error = 'Неверный логин или пароль';
      }
    } catch (Exception $e) {
      $error = 'Ошибка сервера. Попробуйте позже.';
    }
  }
}
?>
<?php include 'includes/header.php'; ?>
<div class="auth-form">
  <h1>Вход в систему</h1>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" class="form">
    <div class="form-group">
      <label for="login">Логин</label>
      <input type="text" id="login" name="login" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
    </div>

    <div class="form-group">
      <label for="password">Пароль</label>
      <input type="password" id="password" name="password" required>
    </div>

    <button type="submit" class="btn btn-primary">Войти</button>
  </form>

  <p class="auth-link"><a href="register.php">Ещё не зарегистрированы? Регистрация</a></p>
</div>
<?php include 'includes/footer.php'; ?>
