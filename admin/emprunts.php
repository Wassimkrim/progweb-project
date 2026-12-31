<?php
require "../includes/auth.php";
exiger("admin");
if (isset($_POST["retour"])) {
    $p = lignes("SELECT livre_id FROM emprunts WHERE id = ? AND date_retour_effective IS NULL", [$_POST["retour"]]);
    if ($p) {
        lignes("UPDATE emprunts SET date_retour_effective = CURDATE(), statut = 'rendu' WHERE id = ?", [$_POST["retour"]]);
        lignes("UPDATE livres SET nb_disponibles = nb_disponibles + 1 WHERE id = ?", [$p[0]["livre_id"]]);
    }
}
lignes("UPDATE emprunts SET statut = 'en_retard' WHERE date_retour_effective IS NULL AND date_retour_prevue < CURDATE()");
$filtre = isset($_GET["retards"]) ? "AND e.statut = 'en_retard'" : "";
require "../includes/header.php";
require "menu.php";
?>
<p><a href="emprunts.php">Tous en cours</a> | <a href="emprunts.php?retards=1">Retards</a></p>
<table>
<?php foreach (lignes("SELECT e.*, u.nom, u.prenom, l.titre FROM emprunts e JOIN utilisateurs u ON u.id = e.utilisateur_id JOIN livres l ON l.id = e.livre_id WHERE e.date_retour_effective IS NULL $filtre") as $p) { ?>
    <tr class="<?= $p["statut"] === "en_retard" ? "retard" : "" ?>">
    <td><?= e($p["nom"] . " " . $p["prenom"]) ?></td><td><?= e($p["titre"]) ?></td><td><?= $p["date_retour_prevue"] ?></td>
    <td><form method="post"><button name="retour" value="<?= $p["id"] ?>">Retour</button></form></td></tr>
<?php } ?>
</table>
<?php require "../includes/footer.php"; ?>
