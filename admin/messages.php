<?php
require "../includes/auth.php";
exiger("admin");
$liste = lignes("SELECT * FROM messages ORDER BY date_envoi DESC");
require "../includes/header.php";
require "menu.php";
foreach ($liste as $m) { ?>
    <div class="carte">
        <h3><?= e($m["sujet"]) ?></h3>
        <p><?= e($m["nom"]) ?> (<?= e($m["email"]) ?>) le <?= $m["date_envoi"] ?></p>
        <p><?= e($m["message"]) ?></p>
    </div>
<?php }
require "../includes/footer.php";
