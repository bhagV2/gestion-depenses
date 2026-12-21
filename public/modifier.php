<?php
require_once __DIR__ . '/../src/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirect('historique.php');
}

$statement = $pdo->prepare('SELECT * FROM expenses WHERE id = ?');
$statement->execute([$id]);
$expense = $statement->fetch();
if (!$expense) {
    redirect('historique.php');
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$errors = [];
$description = $expense['description'];
$amount = $expense['amount'];
$expenseDate = $expense['expense_date'];
$categoryId = (string) $expense['category_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $description = trim((string) ($_POST['description'] ?? ''));
    $amount = trim((string) ($_POST['amount'] ?? ''));
    $expenseDate = trim((string) ($_POST['expense_date'] ?? ''));
    $categoryId = (string) ($_POST['category_id'] ?? '');

    if ($description === '') {
        $errors[] = 'La description est obligatoire.';
    }
    if (!is_numeric(str_replace(',', '.', $amount)) || (float) str_replace(',', '.', $amount) <= 0) {
        $errors[] = 'Le montant doit être supérieur à zéro.';
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $expenseDate)) {
        $errors[] = 'La date est invalide.';
    }
    if ($categoryId === '' || !filter_var($categoryId, FILTER_VALIDATE_INT)) {
        $errors[] = 'La catégorie est obligatoire.';
    }

    if (!$errors) {
        $update = $pdo->prepare(
            'UPDATE expenses
             SET category_id = ?, description = ?, amount = ?, expense_date = ?
             WHERE id = ?'
        );
        $update->execute([
            (int) $categoryId,
            $description,
            (float) str_replace(',', '.', $amount),
            $expenseDate,
            $id,
        ]);
        redirect('historique.php');
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier une dépense</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">Mes dépenses</a>
    <nav>
        <a href="index.php">Tableau de bord</a>
        <a class="active" href="historique.php">Historique</a>
        <a class="button button-small" href="ajouter.php">+ Ajouter</a>
    </nav>
</header>
<main class="container narrow">
    <div class="page-heading">
        <div><p class="eyebrow">Modification</p><h1>Modifier la dépense</h1></div>
        <a class="button button-secondary" href="historique.php">Annuler</a>
    </div>
    <?php if ($errors): ?>
        <div class="alert"><?= implode('<br>', array_map('e', $errors)) ?></div>
    <?php endif; ?>
    <form class="form-card" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Description
            <input type="text" name="description" maxlength="255" required value="<?= e($description) ?>">
        </label>
        <div class="form-grid">
            <label>Montant (CHF)
                <input type="number" name="amount" min="0.01" step="0.01" required value="<?= e($amount) ?>">
            </label>
            <label>Date
                <input type="date" name="expense_date" required value="<?= e($expenseDate) ?>">
            </label>
        </div>
        <label>Catégorie
            <select name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= (string) $category['id'] === $categoryId ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="button" type="submit">Mettre à jour</button>
    </form>
</main>
</body>
</html>
