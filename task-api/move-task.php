<?php
require_once '../db.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) { echo json_encode(['move' => false]); exit; }

$user_id = $_SESSION['user'][0]['id'];

if (isset($_POST['move_id'], $_POST['move_status'])) {
    $allowed = ['todo', 'doing', 'done'];
    if (in_array($_POST['move_status'], $allowed)) {
        $stmt = $db->prepare("UPDATE tasks SET status = :s WHERE id = :id AND user_id = :uid");
        $stmt->execute([
            ':s'   => $_POST['move_status'],
            ':id'  => $_POST['move_id'],
            ':uid' => $user_id
        ]);
        echo json_encode(['move' => true, 'move_status' => $_POST['move_status']]);
        exit;
    }
}
echo json_encode(['move' => false]);