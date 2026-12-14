<?php
require_once '../db.php';
session_start();

if (!isset($_SESSION['user'])) { echo json_encode(['insert' => false]); exit; }

$user_id = $_SESSION['user'][0]['id'];

if (isset($_POST['save_snippet'])) {
    $title = trim($_POST['title'] ?? '');
    $lang  = trim($_POST['language'] ?? 'javascript');
    $code  = $_POST['code'] ?? '';

    if ($title !== '' && $code !== '') {
        $stmt = $db->prepare("INSERT INTO snippets (user_id, title, language, code) VALUES (:uid, :title, :lang, :code)");
        $stmt->execute([':uid' => $user_id, ':title' => $title, ':lang' => $lang, ':code' => $code]);
        $lastId = $db->lastInsertId();

        echo json_encode([
            'insert'   => true,
            'id'       => $lastId,
            'title'    => $title,
            'language' => $lang,
            'code'     => $code,
            'date'     => date('j F Y')
        ]);
        exit;
    }
}

echo json_encode(['insert' => false]);