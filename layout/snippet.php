<?php
require_once 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user'][0]['id'];




// --- SELECT ---
$stmt = $db->prepare("SELECT id, title, language, code, created_at FROM snippets WHERE user_id = :uid ORDER BY created_at DESC");
$stmt->execute([':uid' => $user_id]);
$snippets = $stmt->fetchAll(PDO::FETCH_ASSOC);

$languages = ['javascript','php','python','html','css','sql','bash','json','typescript','cpp'];
?>

<div class="snippets-app">

  <!-- HEADER -->
  <div class="snippets-header">
    <div class="snippets-title">
      <h1>اسنیپت‌ها</h1>
      <p><?= count($snippets) ?> کد ذخیره شده</p>
    </div>
    <button type="button" class="create-snippet-btn" id="openSnippetModal">
      <i class="fas fa-plus"></i>اسنیپت جدید
    </button>
  </div>

  <!-- GRID -->
  <?php if (empty($snippets)): ?>
    <div class="snippet-empty">
      <div class="snippet-empty-icon"><i class="fas fa-code"></i></div>
      <h2>هنوز کدی نداری</h2>
      <p>اولین اسنیپتت رو ذخیره کن</p>
    </div>

  <?php else: ?>
    <div class="snippets-grid">
      <?php foreach ($snippets as $s): ?>
        <a href="snippet_single.php?id=<?= $s['id'] ?>" class="snippet-card-link">
        <div class="snippet-card">

          <!-- CARD HEADER -->
          <div class="snippet-card-header">
            <div class="snippet-card-info">
              <span class="lang-badge"><?= htmlspecialchars($s['language']) ?></span>
              <h3><?= htmlspecialchars($s['title']) ?></h3>
            </div>
            <div class="snippet-card-actions">
              <button class="snp-btn copy-btn" data-code="<?= htmlspecialchars($s['code']) ?>" title="کپی" id="copyBtn">
                <i class="fas fa-copy"></i>
              </button>
              <form method="post">
                <input type="hidden" name="delete_snippet_id" value="<?= $s['id'] ?>">
                <button type="submit" class="snp-btn delete-btn" title="حذف">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </div>
          </div>

          <!-- CODE BLOCK -->
          <div class="snippet-code-wrap">
            <pre><code class="language-<?= htmlspecialchars($s['language']) ?>"><?= htmlspecialchars($s['code']) ?></code></pre>
          </div>

          <!-- CARD FOOTER -->
          <div class="snippet-card-footer">
            <span><i class="fas fa-clock"></i><?= date('j F Y', strtotime($s['created_at'])) ?></span>
          </div>

        </div>
        </a>  
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>

<!-- MODAL -->
<div class="snippet-modal" id="snippetModal">
  <div class="snippet-modal-content">
    <div class="snippet-modal-header">
      <h3><i class="fas fa-code"></i>اسنیپت جدید</h3>
      <button type="button" id="closeSnippetModal"><i class="fas fa-xmark"></i></button>
    </div>
    <form method="post">

      <label class="snp-label">عنوان</label>
      <input type="text" name="title" placeholder="مثلاً: fetch با async/await" required autocomplete="off">

      <label class="snp-label">زبان</label>
      <select name="language" id="snippetLang">
        <?php foreach ($languages as $l): ?>
          <option value="<?= $l ?>"><?= $l ?></option>
        <?php endforeach; ?>
      </select>

      <label class="snp-label">کد</label>
      <textarea name="code" placeholder="کدت رو اینجا بنویس..." required rows="8"></textarea>

      <button type="submit" name="save_snippet" class="snp-submit">
        <i class="fas fa-floppy-disk"></i>ذخیره
      </button>

    </form>
  </div>
</div>