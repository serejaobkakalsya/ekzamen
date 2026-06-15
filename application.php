<?php
session_start();
if (!isset($_SESSION['user_id']) || !empty($_SESSION['is_admin'])) {
  header('Location: login.php');
  exit;
}

require_once 'includes/db.php';
$db = Database::getInstance();

$courses = $db->query('SELECT * FROM courses ORDER BY type, name')->fetchAll();

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $course_id = (int)($_POST['course_id'] ?? 0);
  $start_date = trim($_POST['start_date'] ?? '');
  $payment_method = trim($_POST['payment_method'] ?? '');

  if ($course_id <= 0) {
    $error = 'Выберите курс';
  } elseif (empty($start_date)) {
    $error = 'Укажите дату начала';
  } elseif (empty($payment_method)) {
    $error = 'Выберите способ оплаты';
  } else {
    $course_exists = $db->query('SELECT id FROM courses WHERE id = ?', [$course_id])->fetch();
    if (!$course_exists) {
      $error = 'Выбранный курс не найден';
    } else {
      $db->query(
        'INSERT INTO applications (user_id, course_id, start_date, payment_method) VALUES (?, ?, ?, ?)',
        [$_SESSION['user_id'], $course_id, date('Y-m-d', strtotime($start_date)), $payment_method]
      );
      $success = true;
    }
  }
}
?>
<?php include 'includes/header.php'; ?>
<div class="application-form">
  <h1>Оформление заявки</h1>

  <?php if ($success): ?>
    <div class="alert alert-success">Заявка успешно отправлена! <a href="cabinet.php">Вернуться в кабинет</a></div>
  <?php else: ?>
    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form">
      <div class="form-group">
        <label for="course_id">Выберите курс</label>
        <select id="course_id" name="course_id" required>
          <option value="">— Выберите курс —</option>
          <?php
          $current_type = '';
          foreach ($courses as $course):
            if ($current_type !== $course['type']):
              if ($current_type !== ''): ?>
                </optgroup>
              <?php endif;
              $current_type = $course['type']; ?>
              <optgroup label="<?= htmlspecialchars($course['type']) ?>">
            <?php endif; ?>
            <option value="<?= $course['id'] ?>" <?= (isset($_POST['course_id']) && (int)$_POST['course_id'] === $course['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($course['name']) ?>
            </option>
          <?php endforeach; ?>
          <?php if ($current_type !== ''): ?>
          </optgroup>
          <?php endif; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="start_date">Предпочтительная дата старта</label>
        <input type="text" id="start_date" name="start_date" placeholder="ДД.ММ.ГГГГ"
               value="<?= htmlspecialchars($_POST['start_date'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label for="payment_method">Способ оплаты</label>
        <select id="payment_method" name="payment_method" required>
          <option value="">— Выберите способ —</option>
          <option value="Банковская карта" <?= (isset($_POST['payment_method']) && $_POST['payment_method'] === 'Банковская карта') ? 'selected' : '' ?>>Банковская карта</option>
          <option value="Банковский перевод" <?= (isset($_POST['payment_method']) && $_POST['payment_method'] === 'Банковский перевод') ? 'selected' : '' ?>>Банковский перевод</option>
          <option value="Электронные деньги" <?= (isset($_POST['payment_method']) && $_POST['payment_method'] === 'Электронные деньги') ? 'selected' : '' ?>>Электронные деньги</option>
          <option value="Наличные" <?= (isset($_POST['payment_method']) && $_POST['payment_method'] === 'Наличные') ? 'selected' : '' ?>>Наличные</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary">Отправить заявку</button>
    </form>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
