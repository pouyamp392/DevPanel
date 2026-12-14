<?php
require_once './db.php';

// --- SELECT ---
$user_id = $_SESSION['user'][0]['id'];
$stmt = $db->prepare("SELECT id, title, status, priority, due_date, category FROM tasks WHERE  user_id = $user_id  ORDER BY id DESC");
$stmt->execute();
$all = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cols = ['todo' => [], 'doing' => [], 'done' => []];
foreach ($all as $t)
  $cols[$t['status'] ?? 'todo'][] = $t;

$colMeta = [
  'todo' => ['label' => 'انجام نشده', 'icon' => 'fa-circle-dot', 'next' => 'doing', 'nextLabel' => 'شروع کن'],
  'doing' => ['label' => 'در حال انجام', 'icon' => 'fa-circle-half-stroke', 'next' => 'done', 'nextLabel' => 'تموم شد'],
  'done' => ['label' => 'انجام شده', 'icon' => 'fa-circle-check', 'next' => null, 'nextLabel' => null],
];

$pColor = ['low' => '#10b981', 'medium' => '#f59e0b', 'high' => '#ef4444'];
$pLabel = ['low' => 'کم', 'medium' => 'متوسط', 'high' => 'زیاد'];
?>

<div class="tasks-app">

  <!-- HEADER -->
  <div class="tasks-header">
    <div class="tasks-title">
      <h1>تسک‌ها</h1>
      <div class="tasks-stats">
        <span class="tstat todo"><?= count($cols['todo']) ?> انجام نشده</span>
        <span class="tstat doing"><?= count($cols['doing']) ?> در جریان</span>
        <span class="tstat done"><?= count($cols['done']) ?> تموم شده</span>
      </div>
    </div>
    <button type="button" class="create-task-btn" id="openTaskModal">
      <i class="fas fa-plus"></i>تسک جدید
    </button>
  </div>

  <!-- KANBAN BOARD -->
  <div class="kanban-board">
    <?php foreach ($cols as $colKey => $tasks):
      $meta = $colMeta[$colKey];
      ?>
      <div class="kanban-col col-<?= $colKey ?>">

        <!-- COL HEADER -->
        <div class="col-header">
          <div class="col-title">
            <i class="fas <?= $meta['icon'] ?>"></i>
            <span><?= $meta['label'] ?></span>
          </div>
          <span class="col-count"><?= count($tasks) ?></span>
        </div>

        <!-- CARDS -->
        <div class="col-cards">
          <?php if (empty($tasks)): ?>
            <div class="col-empty" style="display:flex;">
              <i class="fas fa-inbox"></i>
              <span>خالیه</span>
            </div>
          <?php endif; ?>

          <?php foreach ($tasks as $task):
            $p = $task['priority'] ?? 'medium';
            $dueText = '';
            $overdue = false;
            if (!empty($task['due_date'])) {
              $dueTs = strtotime($task['due_date']);
              $dueText = date('j M', $dueTs);
              $overdue = $dueTs < strtotime('today') && $colKey !== 'done';
            }
            ?>
            <div class="kanban-card" style="--p:<?= $pColor[$p] ?>">

              <div class="card-top">
                <p class="card-title"><?= htmlspecialchars($task['title']) ?></p>
                <!-- delete -->
                <button class="card-delete" data-id="<?= $task['id'] ?>">
                  <i class="fas fa-xmark"></i>
                </button>
              </div>

              <div class="card-meta">
                <span class="card-priority" style="color:var(--p);border-color:color-mix(in srgb,var(--p) 30%,transparent)">
                  <?= $pLabel[$p] ?>
                </span>
                <?php if ($task['category']): ?>
                  <span class="card-tag"><i class="fas fa-tag"></i><?= htmlspecialchars($task['category']) ?></span>
                <?php endif; ?>
                <?php if ($dueText): ?>
                  <span class="card-due <?= $overdue ? 'overdue' : '' ?>">
                    <i class="fas fa-calendar-days"></i><?= $dueText ?>
                  </span>
                <?php endif; ?>
              </div>

              <?php if ($meta['next']): ?>
                <button type="button" class="card-move-btn" data-idd="<?= $task['id'] ?>" data-next="<?= $meta['next'] ?>">
                  <?= $meta['nextLabel'] ?><i class="fas fa-arrow-left"></i>
                </button>
              <?php endif; ?>

            </div>
          <?php endforeach; ?>
        </div>

      </div>
    <?php endforeach; ?>
  </div>

</div>

<!-- MODAL -->
<div class="task-modal" id="taskModal">
  <div class="task-modal-content">
    <div class="task-modal-header">
      <h3><i class="fas fa-plus"></i>تسک جدید</h3>
      <button type="button" id="closeTaskModal"><i class="fas fa-xmark"></i></button>
    </div>
    <!-- <form method="post"> -->
    <input type="text" name="title" placeholder="عنوان تسک..." required autocomplete="off" id="title-task">

    <label class="field-label">اولویت</label>
    <div class="priority-options">
      <label class="popt low"><input type="radio" name="priority" value="low"><span><i
            class="fas fa-arrow-down"></i>کم</span></label>
      <label class="popt medium"><input type="radio" name="priority" value="medium" checked><span><i
            class="fas fa-minus"></i>متوسط</span></label>
      <label class="popt high"><input type="radio" name="priority" value="high"><span><i
            class="fas fa-arrow-up"></i>زیاد</span></label>
    </div>

    <div class="modal-two-col">
      <div>
        <label class="field-label">سررسید</label>
        <input type="date" name="due_date">
      </div>
      <div>
        <label class="field-label">دسته‌بندی</label>
        <input type="text" name="category" placeholder="مثلاً: work">
      </div>
    </div>

    <!-- </form> -->
    <button name="sabt" class="modal-submit">
      <i class="fas fa-plus"></i>ایجاد تسک
    </button>
  </div>
</div>