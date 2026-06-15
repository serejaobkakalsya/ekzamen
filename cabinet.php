<?php
session_start();
if (!isset($_SESSION['user_id']) || !empty($_SESSION['is_admin'])) {
  header('Location: login.php');
  exit;
}

require_once 'includes/db.php';
$db = Database::getInstance();
$user_id = $_SESSION['user_id'];

$applications = $db->query(
  'SELECT a.*, c.name AS course_name, c.type AS course_type
   FROM applications a
   JOIN courses c ON a.course_id = c.id
   WHERE a.user_id = ?
   ORDER BY a.created_at DESC',
  [$user_id]
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_text'], $_POST['application_id'])) {
  $app_id = (int)$_POST['application_id'];
  $text = trim($_POST['review_text']);

  if (!empty($text)) {
    $app = $db->query('SELECT * FROM applications WHERE id = ? AND user_id = ?', [$app_id, $user_id])->fetch();
    if ($app && $app['status'] === 'Обучение завершено') {
      $existing = $db->query('SELECT id FROM reviews WHERE application_id = ? AND user_id = ?', [$app_id, $user_id])->fetch();
      if (!$existing) {
        $db->query('INSERT INTO reviews (user_id, application_id, text) VALUES (?, ?, ?)', [$user_id, $app_id, $text]);
        $success_review = true;
      }
    }
  }
}
?>
<?php include 'includes/header.php'; ?>
<div class="cabinet">
  <h1>Личный кабинет</h1>
  <p class="welcome">Добро пожаловать, <?= htmlspecialchars($_SESSION['user_name'] ?? $_SESSION['login']) ?>!</p>

  <div class="slider">
    <div class="slider-wrapper">
      <div class="slide active" style="background:#667eea;">Онлайн-обучение — удобно и эффективно</div>
      <div class="slide" style="background:#764ba2;">Курсы повышения квалификации</div>
      <div class="slide" style="background:#f093fb;">Профессиональная переподготовка</div>
      <div class="slide" style="background:#4facfe;">Охрана труда и безопасность</div>
    </div>
    <button class="slider-btn prev" onclick="prevSlide()">&#10094;</button>
    <button class="slider-btn next" onclick="nextSlide()">&#10095;</button>
    <div class="slider-dots"></div>
  </div>

  <h2>Мои заявки</h2>

  <?php if (empty($applications)): ?>
    <p class="empty-state">У вас пока нет заявок. <a href="application.php">Подать заявку</a></p>
  <?php else: ?>
    <div class="applications-list">
      <?php foreach ($applications as $app): ?>
        <div class="application-card">
          <div class="app-header">
            <span class="app-course"><?= htmlspecialchars($app['course_name']) ?></span>
            <span class="app-status status-<?= htmlspecialchars(mb_strtolower(str_replace(' ', '-', $app['status']))) ?>">
              <?= htmlspecialchars($app['status']) ?>
            </span>
          </div>
          <div class="app-body">
            <p>Тип: <?= htmlspecialchars($app['course_type']) ?></p>
            <p>Старт: <?= date('d.m.Y', strtotime($app['start_date'])) ?></p>
            <p>Оплата: <?= htmlspecialchars($app['payment_method']) ?></p>
            <p>Дата заявки: <?= date('d.m.Y H:i', strtotime($app['created_at'])) ?></p>
          </div>

          <?php if ($app['status'] === 'Обучение завершено'): ?>
            <?php
            $review = $db->query('SELECT * FROM reviews WHERE application_id = ? AND user_id = ?', [$app['id'], $user_id])->fetch();
            ?>
            <div class="app-review">
              <?php if ($review): ?>
                <p class="review-text">Ваш отзыв: «<?= htmlspecialchars($review['text']) ?>»</p>
              <?php else: ?>
                <form method="post" class="review-form">
                  <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                  <textarea name="review_text" placeholder="Оставьте отзыв о курсе..." required></textarea>
                  <button type="submit" class="btn btn-small">Отправить отзыв</button>
                </form>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
