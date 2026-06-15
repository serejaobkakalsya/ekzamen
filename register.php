<?php
session_start();
if (isset($_SESSION['user_id'])) {
  header('Location: cabinet.php');
  exit;
}

require_once 'includes/db.php';

$errors = [];
$success = false;

function validate_login($login) {
  if (strlen($login) < 6) return 'Логин должен содержать минимум 6 символов';
  if (!preg_match('/^[a-zA-Z0-9]+$/', $login)) return 'Логин должен содержать только латинские буквы и цифры';
  return null;
}

function validate_password($password) {
  if (strlen($password) < 6) return 'Пароль должен содержать минимум 6 символов';
  return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $login = trim($_POST['login'] ?? '');
  $password = $_POST['password'] ?? '';
  $full_name = trim($_POST['full_name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $email = trim($_POST['email'] ?? '');

  $err_login = validate_login($login);
  if ($err_login) $errors['login'] = $err_login;

  $err_password = validate_password($password);
  if ($err_password) $errors['password'] = $err_password;

  if (empty($full_name)) $errors['full_name'] = 'Укажите ФИО';
  if (empty($phone)) $errors['phone'] = 'Укажите номер телефона';
  if (empty($email)) $errors['email'] = 'Укажите e-mail';

  if (empty($errors)) {
    try {
      $db = Database::getInstance();

      $existing = $db->query('SELECT id FROM users WHERE login = ?', [$login])->fetch();
      if ($existing) {
        $errors['login'] = 'Пользователь с таким логином уже существует';
      } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $db->query(
          'INSERT INTO users (login, password, full_name, phone, email) VALUES (?, ?, ?, ?, ?)',
          [$login, $hash, $full_name, $phone, $email]
        );
        $success = true;
      }
    } catch (Exception $e) {
      $errors['general'] = 'Ошибка сервера. Попробуйте позже.';
    }
  }
}
?>
<?php include 'includes/header.php'; ?>
<div class="auth-form">
  <h1>Регистрация</h1>

  <?php if ($success): ?>
    <div class="alert alert-success">Регистрация прошла успешно! <a href="login.php">Войти</a></div>
  <?php else: ?>
    <?php if (!empty($errors['general'])): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($errors['general']) ?></div>
    <?php endif; ?>

    <form method="post" class="form" id="register-form">
      <div class="form-group">
        <label for="login">Логин</label>
        <input type="text" id="login" name="login" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
        <small class="hint">Латинские буквы и цифры, минимум 6 символов</small>
        <?php if (isset($errors['login'])): ?>
          <span class="error-text"><?= htmlspecialchars($errors['login']) ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="password">Пароль</label>
        <input type="password" id="password" name="password" required>
        <small class="hint">Минимум 6 символов</small>
        <?php if (isset($errors['password'])): ?>
          <span class="error-text"><?= htmlspecialchars($errors['password']) ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="full_name">ФИО</label>
        <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
        <small class="hint">Введите фамилию, имя и отчество</small>
        <?php if (isset($errors['full_name'])): ?>
          <span class="error-text"><?= htmlspecialchars($errors['full_name']) ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="phone">Телефон</label>
        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
        <small class="hint">Формат: +7 (XXX) XXX-XX-XX</small>
        <?php if (isset($errors['phone'])): ?>
          <span class="error-text"><?= htmlspecialchars($errors['phone']) ?></span>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        <small class="hint">Ваш действующий адрес электронной почты</small>
        <?php if (isset($errors['email'])): ?>
          <span class="error-text"><?= htmlspecialchars($errors['email']) ?></span>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
    </form>

    <p class="auth-link">Уже есть аккаунт? <a href="login.php">Войти</a></p>
  <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const hints = {
    login: 'Латинские буквы и цифры, минимум 6 символов',
    password: 'Минимум 6 символов',
    full_name: 'Введите фамилию, имя и отчество',
    phone: 'Формат: +7 (XXX) XXX-XX-XX',
    email: 'Ваш действующий адрес электронной почты'
  };

  document.querySelectorAll('#register-form .form-group input').forEach(function(input) {
    input.addEventListener('focus', function() {
      const hint = this.closest('.form-group').querySelector('.hint');
      if (hint) hint.style.opacity = '1';
    });
    input.addEventListener('blur', function() {
      const hint = this.closest('.form-group').querySelector('.hint');
      if (hint) hint.style.opacity = '0.5';
    });
  });
});
</script>
<?php include 'includes/footer.php'; ?>
