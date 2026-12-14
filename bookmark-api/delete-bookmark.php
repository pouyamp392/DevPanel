<?php
require_once '../db.php';
session_start();

if (!isset($_SESSION['user'])) { echo json_encode(['delete' => false]); exit; }

$user_id = $_SESSION['user'][0]['id'];

if (isset($_POST['delete_bookmark_id'])) {
    $stmt = $db->prepare("DELETE FROM bookmarks WHERE id = :id AND user_id = :uid");
    $stmt->execute([':id' => $_POST['delete_bookmark_id'], ':uid' => $user_id]);
    echo json_encode(['delete' => true]);
    exit;
}

echo json_encode(['delete' => false]);