<?php
require_once __DIR__ . '/../src/config.php';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$errors = [];
$description = '';
$amount = '';
$expenseDate = date('Y-m-d');
$categoryId = '';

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
        $statement = $pdo->prepare(
            'INSERT INTO expenses (category_id, description, amount, expense_date)
             VALUES (?, ?, ?, ?)'
        );
        $statement->execute([
            (int) $categoryId,
            $description,
            (float) str_replace(',', '.', $amount),
            $expenseDate,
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
    <title>Ajouter une dépense</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">Mes dépenses</a>
    <nav>
        <a href="index.php">Tableau de bord</a>
        <a href="historique.php">Historique</a>
        <a class="button button-small" href="ajouter.php">+ Ajouter</a>
    </nav>
</header>
<main class="container narrow">
    <div class="page-heading">
        <div><p class="eyebrow">Nouvelle entrée</p><h1>Ajouter une dépense</h1></div>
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
                <option value="">Sélectionner une catégorie</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= (string) $category['id'] === $categoryId ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="button" type="submit">Enregistrer la dépense</button>
    </form>
</main>
</body>
</html>
