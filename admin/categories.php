<?php
require "../includes/auth.php";
exiger("admin");
$message = "";
$nom = trim($_POST["nom"] ?? "");
$description = trim($_POST["description"] ?? "");
if (isset($_POST["ajouter"]) && $nom) {
    lignes("INSERT INTO categories (nom, description) VALUES (?, ?)", [$nom, $description]);
}
if (isset($_POST["modifier"]) && $nom) {
    lignes("UPDATE categories SET nom = ?, description = ? WHERE id = ?", [$nom, $description, $_POST["modifier"]]);
}
if (isset($_POST["supprimer"])) {
    try {
        lignes("DELETE FROM categories WHERE id = ?", [$_POST["supprimer"]]);
    } catch (PDOException $ex) {
        $message = "Cette catégorie contient des livres.";
    }
}
require "../includes/header.php";
require "menu.php";
?>
<p class="erreur"><?= $message ?></p>
<form method="post">
    <input name="nom" placeholder="Nom" required>
    <input name="description" placeholder="Description">
    <button name="ajouter">Ajouter</button>
</form>
<?php foreach (lignes("SELECT * FROM categories") as $c) { ?>
<div>
    <form method="post" style="flex-direction: row; max-width: none">
        <input name="nom" value="<?= e($c["nom"]) ?>">
        <input name="description" value="<?= e($c["description"]) ?>">
        <button name="modifier" value="<?= $c["id"] ?>">Modifier</button>
        <button name="supprimer" value="<?= $c["id"] ?>">Supprimer</button>
    </form>
</div>
<?php } ?>
<?php require "../includes/footer.php"; ?>
