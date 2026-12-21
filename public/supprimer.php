<?php
require_once __DIR__ . '/../src/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('historique.php');
}

verifyCsrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $statement = $pdo->prepare('DELETE FROM expenses WHERE id = ?');
    $statement->execute([$id]);
}

redirect('historique.php');
