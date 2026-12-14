  <?php
  require_once 'db.php';
  require_once 'jalali.php';


  if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
  }


  $colors = [
    'blue' => '#5b7cfa',
    'green' => '#10b981',
    'purple' => '#8b5cf6',
    'pink' => '#ec4899',
    'orange' => '#f97316',
    'cyan' => '#06b6d4',
  ];


  $user_id = $_SESSION['user'][0]['id'];
  // --- SELECT ---
  $sql = "SELECT id, title, decription, created_at, color FROM posts WHERE user_id = $user_id ORDER BY created_at DESC";
  $stmt = $db->prepare($sql);
  $stmt->execute();
  $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);


  ?>


  <div class="notion-app">

    <div class="notes-header">
      <div class="notes-title">
        <h1>یادداشت‌ها</h1>
        <p><?= count($posts) ?> یادداشت ذخیره شده</p>
      </div>
      <button type="button" class="create-note-btn" id="openCreateModal">
        <i class="fas fa-plus"></i>
        <span>یادداشت جدید</span>
      </button>
    </div>

    <?php if (count($posts) > 0): ?>
      <div class="notes-grid">
        <?php foreach ($posts as $post):
          $accent = $colors[$post['color']] ?? $colors['blue'];
          ?>

          <a href="single-post.php?select_id=<?= $post['id'] ?>" class="note-card" style="--accent: <?= $accent ?>">

            <div class="note-card-top">
              <div class="note-icon">
                <i class="fas fa-file-lines"></i>
              </div>
              <div>
                <h3><?= htmlspecialchars($post['title']) ?></h3>
                <div class="note-meta">
                  <i class="fas fa-clock"></i>


                  <?= Jalali::format($post['created_at'], 'j F Y') ?>
                </div>
                <?php
                $description = trim($post['decription'] ?? '');
                if ($description === '') {
                  echo "<p class='note-empty-text'>متنی وجود ندارد!</p>";
                } else {
                  $preview = mb_strlen($description, 'UTF-8') > 20
                    ? mb_substr($description, 0, 20, 'UTF-8') . '...'
                    : $description;
                  echo "<p class='note-preview'>" . htmlspecialchars($preview) . "</p>";
                }
                ?>
              </div>
            </div>


            <div class="note-actions">
              <button type="button" class="action-btn edit"
                onclick="event.preventDefault(); window.location='single-post.php?select_id=<?= $post['id'] ?>'">
                <i class="fas fa-pen"></i>ویرایش
              </button>
              <form style="display:inline">
                <input type="hidden" name="delete_id" value="<?= $post['id'] ?>">
                <button type="button" class="action-btn delete">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </div>
          </a>
          <!-- </div> -->
        <?php endforeach; ?>
        

      </div>

    <?php else: ?>
      <div class="empty-state">
        <div class="empty-state-icon">
          <i class="fas fa-note-sticky"></i>
        </div>
        <h2>هنوز یادداشتی نداری</h2>
        <p>اولین یادداشتت رو ایجاد کن</p>
      </div>
    <?php endif; ?>

  </div>

  <!-- CREATE MODAL -->
  <div class="create-modal" id="createModal">
    <div class="create-modal-content">
      <div class="modal-top">
        <h3>یادداشت جدید</h3>
        <button type="button" id="closeCreateModal">×</button>
      </div>
      
        <input type="text" name="title" id="title" placeholder="عنوان یادداشت..." required autocomplete="off">

        <div class="color-picker">
          <span data-color="blue" class="cp-dot active" style="--c:#5b7cfa"></span>
          <span data-color="green" class="cp-dot" style="--c:#10b981"></span>
          <span data-color="purple" class="cp-dot" style="--c:#8b5cf6"></span>
          <span data-color="pink" class="cp-dot" style="--c:#ec4899"></span>
          <span data-color="orange" class="cp-dot" style="--c:#f97316"></span>
          <span data-color="cyan" class="cp-dot" style="--c:#06b6d4"></span>
        </div>
        <input type="hidden" name="color" id="selectedColor" value="blue">

        <button name="notionBtn" id="sabt">ایجاد یادداشت</button>
      
    </div>
  </div>