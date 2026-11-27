<?php
require_once __DIR__ . '/config.php';
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM filmy WHERE id=?");
    $stmt->execute([$id]);
}
redirect('index.php?deleted=1');
