<?php
require_once 'db.php';
session_start();

// Auth check
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user'][0]['id'];

// Validate ?id=
$snippet_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
// if ($snippet_id <= 0) {
//     header("Location: dashboard.php");   // یا هر صفحه‌ای که لیست اسنیپت‌ها داری
//     exit;
// }

// --- UPDATE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_snippet'])) {
    $title = trim($_POST['title'] ?? '');
    $lang  = trim($_POST['language'] ?? 'javascript');
    $code  = $_POST['code'] ?? '';

    if ($title !== '' && $code !== '') {
        $stmt = $db->prepare("
            UPDATE snippets
            SET title = :title, language = :lang, code = :code
            WHERE id = :id AND user_id = :uid
        ");
        $stmt->execute([
            ':title' => $title,
            ':lang'  => $lang,
            ':code'  => $code,
            ':id'    => $snippet_id,
            ':uid'   => $user_id,
        ]);
    }
    header("Location: snippet_single.php?id={$snippet_id}&saved=1");
    exit;
}

// --- SELECT ---
$stmt = $db->prepare("
    SELECT id, title, language, code, created_at
    FROM snippets
    WHERE id = :id AND user_id = :uid
    LIMIT 1
");
$stmt->execute([':id' => $snippet_id, ':uid' => $user_id]);
$snippet = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$snippet) {
    header("Location: index.php");
    exit;
}

$languages = [
    'javascript','typescript','php','python','html',
    'css','sql','bash','json','cpp','java','go','rust'
];
$saved = isset($_GET['saved']);
// die(print_r($snippet)); 
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($snippet['title']) ?> — snippet editor</title>

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <!-- Highlight.js -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/tokyo-night-dark.min.css" />

  <link rel="stylesheet" href="css/snippet-single.css"/>
</head>
<body>

<!-- ══════════════════ TOP BAR ══════════════════ -->
<header class="se-topbar">
  <a class="se-back" href="javascript:history.back()">
    <i class="fas fa-chevron-right"></i>
    <span>بازگشت</span>
  </a>

  <div class="se-topbar-center">
    <!-- Editable title inline -->
    <input
      type="text"
      class="se-title-input"
      id="titleInput"
      value="<?= htmlspecialchars($snippet['title']) ?>"
      autocomplete="off"
      spellcheck="false"
    />
    <span class="se-title-hint">عنوان رو اینجا ویرایش کن</span>
  </div>

  <div class="se-topbar-actions">
    <span class="se-saved-badge <?= $saved ? 'show' : '' ?>" id="savedBadge">
      <i class="fas fa-check"></i> ذخیره شد
    </span>
    <button class="se-btn se-btn-copy" id="copyCodeBtn">
      <i class="fas fa-copy"></i>
      <span>کپی</span>
    </button>
    <button class="se-btn se-btn-save" id="saveBtn" form="snippetForm" type="submit" name="save_snippet">
      <i class="fas fa-floppy-disk"></i>
      <span>ذخیره</span>
    </button>
  </div>
</header>

<!-- ══════════════════ MAIN ══════════════════ -->
<main class="se-main">

  <!-- SIDEBAR -->
  <aside class="se-sidebar">

    <div class="se-sidebar-section">
      <p class="se-sidebar-label">زبان</p>
      <div class="se-lang-list" id="langList">
        <?php foreach ($languages as $l): ?>
          <button
            type="button"
            class="se-lang-item <?= $l === $snippet['language'] ? 'active' : '' ?>"
            data-lang="<?= $l ?>"
          ><?= $l ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="se-sidebar-section se-sidebar-meta">
      <p class="se-sidebar-label">اطلاعات</p>
      <div class="se-meta-row"><i class="fas fa-calendar-alt"></i><?= date('j F Y', strtotime($snippet['created_at'])) ?></div>
      <div class="se-meta-row" id="metaLines"><i class="fas fa-list-ol"></i><span>—</span> خط</div>
      <div class="se-meta-row" id="metaChars"><i class="fas fa-font"></i><span>—</span> کاراکتر</div>
    </div>

  </aside>

  <!-- EDITOR -->
  <form class="se-editor-wrap" method="post" id="snippetForm">
    <!-- hidden fields that sync from JS -->
    <input type="hidden" name="title"    id="hiddenTitle"    value="<?= htmlspecialchars($snippet['title']) ?>" />
    <input type="hidden" name="language" id="hiddenLanguage" value="<?= htmlspecialchars($snippet['language']) ?>" />

    <!-- Top strip -->
    <div class="se-editor-strip">
      <div class="se-window-dots">
        <span class="dot-r"></span><span class="dot-y"></span><span class="dot-g"></span>
      </div>
      <span class="se-strip-lang" id="stripLang"><?= htmlspecialchars($snippet['language']) ?></span>
      <div class="se-strip-right">
        <span class="se-cursor-info" id="cursorInfo">Ln 1, Col 1</span>
      </div>
    </div>

    <!-- Editor body: line nums + textarea + highlight overlay -->
    <div class="se-editor-body">
      <div class="se-line-nums" id="lineNums"></div>

      <div class="se-code-wrap" id="codeWrap">
        <div class="se-highlight" id="highlightLayer"></div>
        <textarea
          class="se-textarea"
          id="codeTextarea"
          name="code"
          spellcheck="false"
          autocorrect="off"
          autocapitalize="off"
          autocomplete="off"
        ><?= htmlspecialchars($snippet['code']) ?></textarea>
      </div>
    </div>

    <!-- Status bar -->
    <div class="se-statusbar">
      <span class="se-status-dot"></span>
      <span class="se-status-lang" id="statusLang"><?= htmlspecialchars($snippet['language']) ?></span>
      <span id="statusCursor">Ln 1, Col 1</span>
      <div class="se-status-right">
        <span id="statusLines">—</span>
        <span>UTF-8</span>
      </div>
    </div>

  </form>

</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
<script src="js/snippet-editor.js"></script>

<!-- Auto-hide saved badge -->
<?php if ($saved): ?>
<script>
  setTimeout(() => {
    document.getElementById('savedBadge')?.classList.remove('show');
  }, 3000);
</script>
<?php endif; ?>



</body>
</html>