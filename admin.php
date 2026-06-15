<?php
session_start();
if (empty($_SESSION['is_admin'])) {
  header('Location: login.php');
  exit;
}

require_once 'includes/db.php';
$db = Database::getInstance();

if (isset($_GET['change_status'], $_GET['id'], $_GET['status'])) {
  $id = (int)$_GET['id'];
  $status = $_GET['status'];
  $allowed = ['Новая', 'Идет обучение', 'Обучение завершено'];
  if (in_array($status, $allowed)) {
    $db->query('UPDATE applications SET status = ? WHERE id = ?', [$status, $id]);
  }
  header('Location: admin.php');
  exit;
}

$filter_status = $_GET['filter_status'] ?? '';
$sort_by = $_GET['sort_by'] ?? 'created_at';
$sort_order = $_GET['sort_order'] ?? 'DESC';

$allowed_sorts = ['created_at', 'start_date', 'status'];
if (!in_array($sort_by, $allowed_sorts)) $sort_by = 'created_at';
if (!in_array($sort_order, ['ASC', 'DESC'])) $sort_order = 'DESC';

$sql = 'SELECT a.*, u.full_name, u.login, u.email, u.phone, c.name AS course_name, c.type AS course_type
        FROM applications a
        JOIN users u ON a.user_id = u.id
        JOIN courses c ON a.course_id = c.id';

$params = [];
$conditions = [];

if ($filter_status !== '') {
  $conditions[] = 'a.status = ?';
  $params[] = $filter_status;
}
if (!empty($conditions)) {
  $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= " ORDER BY $sort_by $sort_order";

$applications = $db->query($sql, $params)->fetchAll();

$stats = $db->query("
  SELECT status, COUNT(*) as cnt FROM applications GROUP BY status
")->fetchAll();
$stat_map = ['Новая' => 0, 'Идет обучение' => 0, 'Обучение завершено' => 0];
foreach ($stats as $s) $stat_map[$s['status']] = $s['cnt'];
?>
<?php include 'includes/header.php'; ?>
<div class="admin-panel">
  <h1>Панель управления администратора</h1>

  <div class="admin-stats">
    <div class="stat-card new">Новых: <?= $stat_map['Новая'] ?></div>
    <div class="stat-card active">В обучении: <?= $stat_map['Идет обучение'] ?></div>
    <div class="stat-card done">Завершено: <?= $stat_map['Обучение завершено'] ?></div>
  </div>

  <div class="admin-tools">
    <form method="get" class="filter-form">
      <label>Фильтр по статусу:</label>
      <select name="filter_status" onchange="this.form.submit()">
        <option value="">Все</option>
        <option value="Новая" <?= $filter_status === 'Новая' ? 'selected' : '' ?>>Новая</option>
        <option value="Идет обучение" <?= $filter_status === 'Идет обучение' ? 'selected' : '' ?>>Идет обучение</option>
        <option value="Обучение завершено" <?= $filter_status === 'Обучение завершено' ? 'selected' : '' ?>>Обучение завершено</option>
      </select>

      <label>Сортировка:</label>
      <select name="sort_by" onchange="this.form.submit()">
        <option value="created_at" <?= $sort_by === 'created_at' ? 'selected' : '' ?>>По дате создания</option>
        <option value="start_date" <?= $sort_by === 'start_date' ? 'selected' : '' ?>>По дате старта</option>
        <option value="status" <?= $sort_by === 'status' ? 'selected' : '' ?>>По статусу</option>
      </select>

      <select name="sort_order" onchange="this.form.submit()">
        <option value="DESC" <?= $sort_order === 'DESC' ? 'selected' : '' ?>>По убыванию</option>
        <option value="ASC" <?= $sort_order === 'ASC' ? 'selected' : '' ?>>По возрастанию</option>
      </select>
    </form>
  </div>

  <?php if (empty($applications)): ?>
    <p class="empty-state">Нет заявок для отображения.</p>
  <?php else: ?>
    <div class="admin-table-wrapper">
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Пользователь</th>
            <th>Курс</th>
            <th>Старт</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Действия</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($applications as $app): ?>
            <tr>
              <td><?= $app['id'] ?></td>
              <td>
                <strong><?= htmlspecialchars($app['full_name']) ?></strong><br>
                <small><?= htmlspecialchars($app['login']) ?><br><?= htmlspecialchars($app['email']) ?><br><?= htmlspecialchars($app['phone']) ?></small>
              </td>
              <td><?= htmlspecialchars($app['course_name']) ?><br><small><?= htmlspecialchars($app['course_type']) ?></small></td>
              <td><?= date('d.m.Y', strtotime($app['start_date'])) ?></td>
              <td><?= htmlspecialchars($app['payment_method']) ?></td>
              <td>
                <span class="status-badge status-<?= htmlspecialchars(mb_strtolower(str_replace(' ', '-', $app['status']))) ?>">
                  <?= htmlspecialchars($app['status']) ?>
                </span>
              </td>
              <td class="actions-cell">
                <?php if ($app['status'] !== 'Новая'): ?>
                  <a href="?change_status=1&id=<?= $app['id'] ?>&status=Новая" class="btn btn-small btn-outline">Новая</a>
                <?php endif; ?>
                <?php if ($app['status'] !== 'Идет обучение'): ?>
                  <a href="?change_status=1&id=<?= $app['id'] ?>&status=Идет обучение" class="btn btn-small btn-outline">В обучение</a>
                <?php endif; ?>
                <?php if ($app['status'] !== 'Обучение завершено'): ?>
                  <a href="?change_status=1&id=<?= $app['id'] ?>&status=Обучение завершено" class="btn btn-small btn-outline">Завершено</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
