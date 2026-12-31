<?php
require_once '../database.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $classe = $_POST['classe'];

    $sql = "UPDATE apprenants SET nom = ?, email = ?, classe = ? WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $email, $classe, $id]);

    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM apprenants WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$apprenant = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un apprenant · VeilleHub</title>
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
        <h1>Modifier un apprenant</h1>
        <p class="subtitle">Mettre à jour les informations de l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
      

        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom"
value="<?= htmlspecialchars($apprenant['nom']) ?>">
           
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
value="<?= htmlspecialchars($apprenant['email']) ?>">
        </div>

        <div>
            <label for="classe">Classe</label>
            <input type="text" id="classe" name="classe"
value="<?= htmlspecialchars($apprenant['classe']) ?>">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
