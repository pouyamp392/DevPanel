<?php
require_once '../db.php';
session_start();


// --- INSERT ---
if (isset($_POST['sabt'])) {
  $title = trim($_POST['title'] ?? '');
  $priority = in_array($_POST['priority'] ?? '', ['low', 'medium', 'high']) ? $_POST['priority'] : 'medium';
  $due_date = !empty($_POST['due_date']) ? $_POST['due_date'] : null;
  $category = trim($_POST['category'] ?? '') ?: null;
  $user_id = $_SESSION['user'][0]['id'];
  
    $stmt = $db->prepare("INSERT INTO tasks (title, status, priority, due_date, category,user_id)VALUES (:title, 'todo', :priority, :due_date, :category, :user_id)");
    $stmt->execute([':title' => $title, ':priority' => $priority, ':due_date' => $due_date, ':category' => $category, ':user_id' => $user_id]);
    $lastId = $db->lastInsertId();

  echo json_encode(['insert' => true, 'title' => $title, 'popt' => $priority,'date' => $due_date, 'category' => $category,'id' => $lastId]);
  exit;
}

echo json_encode(['insert' => false]);
