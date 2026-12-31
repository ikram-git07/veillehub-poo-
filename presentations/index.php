<?php
require_once '../database.php';

$sql = "SELECT p.id, p.date_presentation, p.note, p.feedback,
               a.nom, s.titre
        FROM presentations p
        INNER JOIN apprenants a ON p.apprenant_id = a.id
        INNER JOIN sujets s ON p.sujet_id = s.id";

$stmt = $pdo->query($sql);
$presentations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="../presentations/create.php">+ Planifier une présentation</a>
</div>

<!-- Message de succès -->
<div class="alert alert-success">La présentation a bien été enregistrée.</div>

<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
       <tbody>
<?php foreach ($presentations as $presentation): ?>
    <tr>
        <td><?= $presentation['date_presentation'] ?></td>
        <td><?= htmlspecialchars($presentation['nom']) ?></td>
        <td><?= htmlspecialchars($presentation['titre']) ?></td>
        <td><?= $presentation['note'] ?? 'Pas encore notée' ?></td>
        <td><?= htmlspecialchars($presentation['feedback'] ?? '—') ?></td>
        <td>
            <a href="../presentations/edit.php?id=<?= $presentation['id'] ?>">
                Noter
            </a>
        </td>
    </tr>
<?php endforeach; ?>
</tbody>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
