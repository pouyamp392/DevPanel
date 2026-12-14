<?php
session_start()
?>

<!DOCTYPE html>

<html lang="en" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>DEV PANEL</title>
  <link rel="icon" type="image/svg+xml" href="./images/logo-removebg-preview (1) copy.svg">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- <link rel="stylesheet" href="./font-awesome/css/all.min.css"> -->


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-okaidia.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/notion.css">
  <link rel="stylesheet" href="css/task.css">
  <link rel="stylesheet" href="css/snippet.css">
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="css/bookmark.css">


</head>

<body>
  <div class="layout">

    <?php require_once './components/sidebar.php'; ?>


    <main class="main-content">
      <?php require_once './layout/dashboard.php'; ?>
      <?php require_once './layout/notion.php'; ?>
      <?php require_once './layout/task.php'; ?>
      <?php require_once './layout/snippet.php'; ?>
      <?php require_once './layout/bookmark.php'; ?>
    </main>
  </div>

  <div id="pageLoader">
    <div class="loader-logo">
        <img src="./images/logo-removebg-preview (1) copy.svg" alt="Dev Panel">
    </div>
    <div class="loader-spinner"></div>
</div>


  <script src="https://cdn.jsdelivr.net/npm/prismjs/prism.min.js"></script>
  <script src="./js/task.js"></script>
  <script src="./js/notion.js"></script>
  <script src="./js/snippet.js"></script>
  <script src="./js/bookmark.js"></script>
  <script src="./js/script.js"></script>


</body>

</html>