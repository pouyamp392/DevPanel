<?php
// session_start();
require_once 'db.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user'][0]['id'];


// --- SELECT ---
$stmt = $db->prepare("SELECT id, title, url, group_name FROM bookmarks WHERE user_id = :uid ORDER BY group_name, id DESC");
$stmt->execute([':uid' => $user_id]);
$all = $stmt->fetchAll(PDO::FETCH_ASSOC);

// گروپ‌بندی
$groups = [];
foreach ($all as $b) {
    $groups[$b['group_name']][] = $b;
}

// گرفتن domain از URL
function getDomain($url) {
    $host = parse_url($url, PHP_URL_HOST);
    return $host ?? $url;
}
?>

<div class="bookmarks-app">

  <!-- HEADER -->
  <div class="bm-header">
    <div class="bm-title">
      <h1>بوک‌مارک‌ها</h1>
      <p><?= count($all) ?> لینک ذخیره شده</p>
    </div>
    <button type="button" class="bm-add-btn" id="openBookmarkModal">
      <i class="fas fa-plus"></i>لینک جدید
    </button>
  </div>

  <!-- GROUPS -->
  <?php if (empty($groups)): ?>
    <div class="bm-empty">
      <div class="bm-empty-icon"><i class="fas fa-bookmark"></i></div>
      <h2>هنوز لینکی نداری</h2>
      <p>لینک‌های پرکاربردت رو اینجا ذخیره کن</p>
    </div>

  <?php else: ?>
    <div class="bm-groups">
      <?php foreach ($groups as $groupName => $links): ?>
        <div class="bm-group">

          <div class="bm-group-header">
            <div class="bm-group-title">
              <i class="fas fa-folder"></i>
              <?= htmlspecialchars($groupName) ?>
            </div>
            <div class="bm-group-actions">
              <span class="bm-group-count"><?= count($links) ?> لینک</span>
              <button class="bm-open-all" data-links="<?= htmlspecialchars(json_encode(array_column($links, 'url'))) ?>">
                <i class="fas fa-arrow-up-right-from-square"></i>باز کردن همه
              </button>
            </div>
          </div>

          <div class="bm-links">
            <?php foreach ($links as $link):
              $domain = getDomain($link['url']);
              $favicon = "https://www.google.com/s2/favicons?domain={$domain}&sz=32";
            ?>
              <div class="bm-card">
                <a href="<?= htmlspecialchars($link['url']) ?>" target="_blank" class="bm-card-link">
                  <img src="<?= $favicon ?>" alt="" class="bm-favicon" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                  <div class="bm-favicon-fallback"><i class="fas fa-globe"></i></div>
                  <div class="bm-card-info">
                    <div class="bm-card-title"><?= htmlspecialchars($link['title']) ?></div>
                    <div class="bm-card-url"><?= $domain ?></div>
                  </div>
                </a>
                <form class="bm-delete-form">
                  <input type="hidden" name="delete_bookmark_id" value="<?= $link['id'] ?>">
                  <button type="submit" class="bm-delete-btn">
                    <i class="fas fa-xmark"></i>
                  </button>
                </form>
              </div>
            <?php endforeach; ?>
          </div>

        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>

<!-- MODAL -->
<div class="bm-modal" id="bookmarkModal">
  <div class="bm-modal-content">
    <div class="bm-modal-header">
      <h3><i class="fas fa-bookmark"></i>لینک جدید</h3>
      <button type="button" id="closeBookmarkModal"><i class="fas fa-xmark"></i></button>
    </div>
    <form>

      <label class="bm-label">عنوان</label>
      <input type="text" name="title" placeholder="مثلاً: GitHub" required autocomplete="off">

      <label class="bm-label">آدرس</label>
      <div class="bm-url-wrap">
        <input type="text" name="url" id="bmUrl" placeholder="https://github.com" required autocomplete="off">
        <div class="bm-url-preview">
          <img id="bmFaviconPreview" src="" alt="" style="display:none;">
          <i class="fas fa-globe" id="bmFaviconFallback"></i>
        </div>
      </div>

      <label class="bm-label">گروپ</label>
      <input type="text" name="group_name" placeholder="مثلاً: ابزارها" autocomplete="off" list="groupSuggestions">
      <datalist id="groupSuggestions">
        <?php foreach (array_keys($groups) as $g): ?>
          <option value="<?= htmlspecialchars($g) ?>">
        <?php endforeach; ?>
      </datalist>

      <button type="submit" name="save_bookmark" class="bm-submit">
        <i class="fas fa-floppy-disk"></i>ذخیره
      </button>

    </form>
  </div>
</div>