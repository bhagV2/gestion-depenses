<?php
require_once __DIR__ . '/../src/config.php';

$total = (float) $pdo->query(
    'SELECT COALESCE(SUM(amount), 0) FROM expenses'
)->fetchColumn();

$month = (float) $pdo->query(
    "SELECT COALESCE(SUM(amount), 0) FROM expenses
     WHERE expense_date >= DATE_FORMAT(CURRENT_DATE(), '%Y-%m-01')"
)->fetchColumn();

$count = (int) $pdo->query(
    'SELECT COUNT(*) FROM expenses'
)->fetchColumn();

$categoryTotals = $pdo->query(
    'SELECT c.name, COALESCE(SUM(e.amount), 0) AS total
     FROM categories c
     LEFT JOIN expenses e ON e.category_id = c.id
     GROUP BY c.id, c.name
     HAVING total > 0
     ORDER BY total DESC'
)->fetchAll();

$recentExpenses = $pdo->query(
    'SELECT e.*, c.name AS category_name
     FROM expenses e
     JOIN categories c ON c.id = e.category_id
     ORDER BY e.expense_date DESC, e.id DESC
     LIMIT 8'
)->fetchAll();

$categories = $pdo->query(
    'SELECT id, name FROM categories ORDER BY name'
)->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord - Gestion des dépenses</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">Mes dépenses</a>
    <nav>
        <a class="active" href="index.php">Tableau de bord</a>
        <a href="historique.php">Historique</a>
        <a class="button button-small" href="ajouter.php">+ Ajouter</a>
    </nav>
</header>

<main class="container">
    <div class="page-heading">
        <div>
            <p class="eyebrow">Vue générale</p>
            <h1>Tableau de bord</h1>
        </div>
    </div>

    <section class="stats">
        <article class="stat-card">
            <span>Total des dépenses</span>
            <strong><?= e(chf($total)) ?></strong>
        </article>
        <article class="stat-card">
            <span>Ce mois-ci</span>
            <strong><?= e(chf($month)) ?></strong>
        </article>
        <article class="stat-card">
            <span>Nombre d’entrées</span>
            <strong><?= $count ?></strong>
        </article>
    </section>

    <section class="grid">
        <article class="panel">
            <div class="panel-heading">
                <h2>Répartition par catégorie</h2>
            </div>
            <?php if (!$categoryTotals): ?>
                <p class="empty">Aucune dépense enregistrée.</p>
            <?php else: ?>
                <div class="category-list">
                    <?php foreach ($categoryTotals as $row):
                        $percentage = $total > 0 ? ((float) $row['total'] / $total) * 100 : 0;
                    ?>
                        <div class="category-row">
                            <div class="category-label">
                                <span><?= e($row['name']) ?></span>
                                <strong><?= e(chf((float) $row['total'])) ?></strong>
                            </div>
                            <div class="progress"><span style="width: <?= round($percentage, 1) ?>%"></span></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>

        <article class="panel">
            <div class="panel-heading">
                <h2>Dernières dépenses</h2>
                <a href="historique.php">Voir tout</a>
            </div>
            <?php if (!$recentExpenses): ?>
                <p class="empty">Aucune dépense pour le moment.</p>
            <?php else: ?>
                <div class="expense-list">
                    <?php foreach ($recentExpenses as $expense): ?>
                        <div class="expense-row">
                            <div>
                                <strong><?= e($expense['description']) ?></strong>
                                <span><?= e($expense['category_name']) ?> · <?= e(date('d.m.Y', strtotime($expense['expense_date']))) ?></span>
                            </div>
                            <strong class="amount"><?= e(chf((float) $expense['amount'])) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>
    </section>
</main>
</body>
</html>
