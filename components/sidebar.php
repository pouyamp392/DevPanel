<?php
require_once './db.php';
$id   = $_SESSION['user'][0]['id'];
$stmt = $db->prepare("SELECT id, name FROM users WHERE id = :id");
$stmt->execute([':id' => $id]);
$user  = $stmt->fetch(PDO::FETCH_ASSOC);
$name  = $user['name'];
$fName = mb_substr($name, 0, 1, 'UTF-8');
?>

<aside class="sidebar" id="sidebar">

  <!-- BRAND -->
  <div class="sidebar-header">
    <div class="brand">
      <div class="brand-logo"><img src="./images/logo-removebg-preview (1).svg" alt="" class="img-logo"></div>
      <div class="brand-text">
        <h3>Dev Panel</h3>
        <span>Workspace</span>
      </div>
    </div>
    <button class="toggle-btn" id="toggleSidebar">
      <i class="fas fa-bars"></i>
    </button>
  </div>

  <!-- MENU -->
  <nav class="menu">
    <a href="#" class="menu-item" id="dashboard">
      <i class="fas fa-house"></i>
      <span>داشبورد</span>
    </a>
    <a href="#" class="menu-item" id="notes">
      <i class="fas fa-note-sticky"></i>
      <span>یادداشت‌ها</span>
    </a>
    <a href="#" class="menu-item" id="tasks">
      <i class="fas fa-list-check"></i>
      <span>تسک‌ها</span>
    </a>
    <a href="#" class="menu-item" id="snippet">
      <i class="fas fa-code"></i>
      <span>اسنیپت‌ها</span>
    </a>
    <a href="#" class="menu-item" id="bookmarks">
      <i class="fas fa-bookmark"></i>
      <span>بوک مارک ها</span>
    </a>
    <!-- <a href="#" class="menu-item">
      <i class="fas fa-gear"></i>
      <span>تنظیمات</span>
    </a> -->
  </nav>

  <!-- FOOTER -->
  <div class="sidebar-footer">
    <div class="user-box" id="userBox">
      <div class="avatar"><?= strtoupper($fName) ?></div>
      <div class="user-info">
        <strong><?= htmlspecialchars($name) ?></strong>
        <span>Developer</span>
      </div>
      <div class="more">
      <i class="fas fa-ellipsis user-more"></i>
      </div>
    </div>
  </div>

</aside>

<!-- POPUP — خارج از sidebar تا overflow مشکل نسازه -->
<div class="user-popup" id="userPopup">
  <div class="user-popup-header">
    <div class="avatar sm"><?= strtoupper($fName) ?></div>
    <div>
      <strong><?= htmlspecialchars($name) ?></strong>
      <span>Developer</span>
    </div>
  </div>
  <div class="user-popup-divider"></div>
  <a href="logout.php" class="user-popup-item danger">
    <i class="fas fa-right-from-bracket"></i>خروج از حساب
  </a>
</div>