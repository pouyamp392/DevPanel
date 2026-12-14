<?php
require_once 'db.php';

if (!isset($_GET['select_id']) || strlen($_GET['select_id']) < 1) {
    header("Location: ./index.php");
    exit;
}

$id = $_GET['select_id'];

$sql = "SELECT id, title, decription FROM posts WHERE id = :id";
$stmt = $db->prepare($sql);
$stmt->execute([':id' => $id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    header("Location: ./index.php");
    exit;
}

if (isset($_POST['send'])) {
    $sql = "UPDATE posts SET title = :title, decription = :decription WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':id'         => $id,
        ':title'      => $_POST['title']     ?? '',
        ':decription' => $_POST['decription'] ?? '',
    ]);
    header("Location: ./index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title'] ?: 'یادداشت') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/single_post.css">
</head>
<body>

<div class="page">

    <!-- TOPBAR -->
    <div class="editor-topbar">
        <a href="index.php" class="back-btn">
            <i class="fas fa-arrow-right"></i>
            بازگشت به یادداشت‌ها
        </a>
        <div class="editor-meta">
            <span class="status-dot"></span>
            در حال ویرایش
        </div>
    </div>

    <!-- FORM -->
    <form method="post" class="editor-container" id="editorForm">

        <input
            type="text"
            name="title"
            class="title-input"
            placeholder="عنوان یادداشت..."
            value="<?= htmlspecialchars($post['title'] ?? '') ?>"
            autocomplete="off"
        >

        <div class="editor-divider">محتوا</div>

        <div
            id="editor"
            contenteditable="true"
            data-placeholder="متن یادداشت خود را اینجا بنویسید..."
        ><?= htmlspecialchars($post['decription'] ?? '') ?></div>

        <input type="hidden" name="decription" id="hiddenContent">

        <div class="editor-footer">
            <span class="word-count">
                <i class="fas fa-align-right"></i>
                <span id="wordCount">0</span> کلمه
            </span>
            <div class="footer-actions">
                <span class="shortcut-hint">Ctrl + S</span>
                <button type="submit" class="save-btn" name="send" value="1">
                    <i class="fas fa-floppy-disk"></i>
                    ذخیره
                </button>
            </div>
        </div>

    </form>
</div>

<script>
    // sync contenteditable to hidden input on submit
    document.getElementById('editorForm').addEventListener('submit', function () {
        document.getElementById('hiddenContent').value =
            document.getElementById('editor').innerText;
    });

    // Ctrl+S shortcut
    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            document.getElementById('hiddenContent').value =
                document.getElementById('editor').innerText;
            document.getElementById('editorForm').submit();
        }
    });

    // live word count
    const editor   = document.getElementById('editor');
    const counter  = document.getElementById('wordCount');

    function updateCount() {
        const text = editor.innerText.trim();
        counter.textContent = text ? text.split(/\s+/).length : 0;
    }

    editor.addEventListener('input', updateCount);
    updateCount();
</script>

</body>
</html>