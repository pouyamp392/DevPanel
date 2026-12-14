<?php
require_once '../db.php';
session_start();


// --- INSERT ---
if (isset($_POST['notionBtn'])) {
    $title = trim($_POST['title'] ?? '');
    if (strlen($title) >= 1) {
        $color = isset($_POST['color']) ? $_POST['color'] : 'blue';
        $user_id = $_SESSION['user'][0]['id'];
        $sql = "INSERT INTO posts (title, color,user_id) VALUES (:title, :color, :user_id)";
        $stmt = $db->prepare($sql);
        $stmt->execute([':title' => $title, ':color' => $color, ':user_id' => $user_id]);
        $lastId = $db->lastInsertId();

        echo json_encode([
            'insert' => true,
            'id' => $lastId,
            'title' => $title,
            'color' => $color,
            'date' => date('Y-m-d H:i:s')
        ]);
        exit;
    }
}

echo json_encode(['insert' => false]);