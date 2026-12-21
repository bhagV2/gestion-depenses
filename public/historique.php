<?php
require_once __DIR__ . '/../src/config.php';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
$search = trim((string) ($_GET['search'] ?? ''));

$sql = 'SELECT e.*, c.name AS category_name
        FROM expenses e
        JOIN categories c ON c.id = e.category_id
        WHERE 1 = 1';
$params = [];

if ($categoryId) {
    $sql .= ' AND e.category_id = ?';
    $params[] = $categoryId;
}
if ($search !== '') {
    $sql .= ' AND e.description LIKE ?';
    $params[] = '%' . $search . '%';
}
$sql .= ' ORDER BY e.expense_date DESC, e.id DESC';

$statement = $pdo->prepare($sql);
$statement->execute($params);
$expenses = $statement->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Historique des dépenses</title>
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
<main class="container">
    <div class="page-heading">
        <div><p class="eyebrow">Toutes les entrées</p><h1>Historique</h1></div>
        <a class="button" href="ajouter.php">+ Nouvelle dépense</a>
    </div>

    <form class="filters" method="get">
        <label>Recherche
            <input type="search" name="search" value="<?= e($search) ?>" placeholder="Description">
        </label>
        <label>Catégorie
            <select name="category">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="button button-secondary" type="submit">Filtrer</button>
        <?php if ($search !== '' || $categoryId): ?>
            <a class="reset-link" href="historique.php">Réinitialiser</a>
        <?php endif; ?>
    </form>

    <section class="table-card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Catégorie</th>
                        <th>Date</th>
                        <th class="align-right">Montant</th>
                        <th class="align-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$expenses): ?>
                    <tr><td colspan="5" class="empty">Aucune dépense trouvée.</td></tr>
                <?php else: ?>
                    <?php foreach ($expenses as $expense): ?>
                        <tr>
                            <td><strong><?= e($expense['description']) ?></strong></td>
                            <td><span class="tag"><?= e($expense['category_name']) ?></span></td>
                            <td><?= e(date('d.m.Y', strtotime($expense['expense_date']))) ?></td>
                            <td class="align-right"><strong><?= e(chf((float) $expense['amount'])) ?></strong></td>
                            <td>
                                <div class="actions">
                                    <a class="action-link" href="modifier.php?id=<?= (int) $expense['id'] ?>">Modifier</a>
                                    <form method="post" action="supprimer.php" onsubmit="return confirm('Supprimer cette dépense ?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $expense['id'] ?>">
                                        <button class="action-link danger" type="submit">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
