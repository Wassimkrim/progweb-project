<?php
require "includes/db.php";
$livres = $pdo->query("SELECT * FROM livres ORDER BY date_ajout DESC, id DESC LIMIT 6")->fetchAll();
require "includes/header.php";
?>
<section>
    <h2>Bienvenue à la bibliothèque</h2>
    <p>Consultez le catalogue et réservez vos livres en ligne.</p>
    <p>Horaires : du dimanche au jeudi, de 8h à 16h.</p>
</section>
<section>
    <h2>Derniers livres ajoutés</h2>
    <div class="cartes">
    <?php foreach ($livres as $l) { ?>
        <div class="carte">
            <?php if ($l["couverture"]) { ?><img src="assets/uploads/<?= e($l["couverture"]) ?>" alt=""><?php } ?>
            <h3><a href="livre.php?id=<?= $l["id"] ?>"><?= e($l["titre"]) ?></a></h3>
            <p><?= e($l["auteur"]) ?></p>
        </div>
    <?php } ?>
    </div>
</section>
<?php require "includes/footer.php"; ?>
