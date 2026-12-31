<?php
require "includes/db.php";
$req = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
$req->execute([$_GET["id"] ?? 0]);
$livre = $req->fetch();
require "includes/header.php";
if (!$livre) {
    echo "<p>Livre introuvable.</p>";
} else {
?>
<h2><?= e($livre["titre"]) ?></h2>
<p>Auteur : <?= e($livre["auteur"]) ?></p>
<p>Éditeur : <?= e($livre["editeur"]) ?></p>
<p>Année : <?= e($livre["annee"]) ?></p>
<p>ISBN : <?= e($livre["isbn"]) ?></p>
<p><?= e($livre["resume"]) ?></p>
<p>Exemplaires disponibles : <?= $livre["nb_disponibles"] ?></p>
<?php if (($_SESSION["role"] ?? "") === "etudiant" && $livre["nb_disponibles"] > 0) { ?>
    <button id="reserver" data-id="<?= $livre["id"] ?>">Réserver</button>
<?php } ?>
<p id="message"></p>
<?php
}
require "includes/footer.php";
