<?php
require_once '../db.php';
session_start();

if (!isset($_SESSION['user'])) { echo json_encode(['insert' => false]); exit; }

$user_id = $_SESSION['user'][0]['id'];

if (isset($_POST['save_bookmark'])) {
    $title      = trim($_POST['title'] ?? '');
    $url        = trim($_POST['url'] ?? '');
    $group_name = trim($_POST['group_name'] ?? 'عمومی') ?: 'عمومی';

    if ($title && $url) {
        if (!preg_match('/^https?:\/\//', $url)) {
            $url = 'https://' . $url;
        }
        $stmt = $db->prepare("INSERT INTO bookmarks (user_id, title, url, group_name) VALUES (:uid, :title, :url, :group)");
        $stmt->execute([':uid' => $user_id, ':title' => $title, ':url' => $url, ':group' => $group_name]);
        $lastId = $db->lastInsertId();

        echo json_encode([
            'insert'     => true,
            'id'         => $lastId,
            'title'      => $title,
            'url'        => $url,
            'group_name' => $group_name
        ]);
        exit;
    }
}

echo json_encode(['insert' => false]);