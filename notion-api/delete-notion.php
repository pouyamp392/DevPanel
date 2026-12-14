<?php
require_once '../db.php';
session_start();

if (isset($_POST['delete_id'])) {
    $user_id = $_SESSION['user'][0]['id'];
    
    // مطمئن میشیم فقط یادداشت خودش رو حذف کنه
    $sql = "DELETE FROM posts WHERE id = :id AND user_id = :user_id";
    $stmt = $db->prepare($sql);
    $stmt->execute([':id' => $_POST['delete_id'], ':user_id' => $user_id]);
    
    echo json_encode(['delete' => true]);
    exit;
}

echo json_encode(['delete' => false]);