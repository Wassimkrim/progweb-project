<?php
require "includes/db.php";
$categories = $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll();
require "includes/header.php";
?>
<h2>Catalogue</h2>
<input id="recherche" placeholder="Titre, auteur ou ISBN">
<select id="categorie">
    <option value="">Toutes les catégories</option>
    <?php foreach ($categories as $c) { ?>
        <option value="<?= $c["id"] ?>"><?= e($c["nom"]) ?></option>
    <?php } ?>
</select>
<select id="dispo">
    <option value="">Tous</option>
    <option value="1">Disponible</option>
    <option value="0">Indisponible</option>
</select>
<div id="resultats" class="cartes"></div>
<div id="pages"></div>
<?php require "includes/footer.php"; ?>
