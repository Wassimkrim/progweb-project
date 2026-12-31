<?php $base = $base ?? ""; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BiblioUniv</title>
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="<?= $base ?>assets/js/app.js"></script>
</head>
<body>
<header>
    <h1>BiblioUniv</h1>
    <nav>
        <a href="<?= $base ?>index.php">Accueil</a>
        <a href="<?= $base ?>catalogue.php">Catalogue</a>
        <a href="<?= $base ?>contact.php">Contact</a>
        <?php if (isset($_SESSION["id"])) { ?>
            <a href="<?= $base ?><?= $_SESSION["role"] === "admin" ? "admin" : "etudiant" ?>/dashboard.php">Mon espace</a>
            <a href="<?= $base ?>auth/logout.php">Déconnexion (<?= e($_SESSION["prenom"]) ?>)</a>
        <?php } else { ?>
            <a href="<?= $base ?>auth/login.php">Connexion</a>
            <a href="<?= $base ?>auth/register.php">Inscription</a>
        <?php } ?>
    </nav>
</header>
<main>
