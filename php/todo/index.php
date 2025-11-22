<?php
session_start();

if (!isset($_SESSION['todos'])) {
    $_SESSION['todos'] = [];
}

$todos = $_SESSION['todos'];

require_once __DIR__ . '/../db/db.php';

$stmt = $pdo->query("SELECT * FROM todos ORDER BY due_date IS NULL, due_date ASC, created_at DESC");
$todos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// DBからTODOを全件取得
$stmt = $pdo->query("SELECT * FROM todos ORDER BY created_at DESC");
$todos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// クエリパラメータから絞り込み条件取得
$filter = $_GET['filter'] ?? 'all';

switch ($filter) {
    case 'completed':
        $stmt = $pdo->prepare("SELECT * FROM todos WHERE is_completed = 1 ORDER BY due_date IS NULL, due_date ASC");
        break;
    case 'active':
        $stmt = $pdo->prepare("SELECT * FROM todos WHERE is_completed = 0 ORDER BY due_date IS NULL, due_date ASC");
        break;
    default:
        $stmt = $pdo->prepare("SELECT * FROM todos ORDER BY due_date IS NULL, due_date ASC");
}

$stmt->execute();
$todos = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ビューに渡す
require_once __DIR__ . '/../views/todo.php';
