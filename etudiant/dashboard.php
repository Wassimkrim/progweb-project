<?php
require "../includes/auth.php";
exiger("etudiant");
$id = $_SESSION["id"];
if (isset($_POST["annuler"])) {
    lignes("UPDATE reservations SET statut = 'annulee' WHERE id = ? AND utilisateur_id = ? AND statut = 'en_attente'", [$_POST["annuler"], $id]);
}
$reservations = lignes("SELECT r.id, l.titre FROM reservations r JOIN livres l ON l.id = r.livre_id WHERE r.utilisateur_id = ? AND r.statut = 'en_attente'", [$id]);
$emprunts = lignes("SELECT e.*, l.titre FROM emprunts e JOIN livres l ON l.id = e.livre_id WHERE e.utilisateur_id = ? ORDER BY e.date_emprunt DESC", [$id]);
$cours = 0;
$retards = 0;
foreach ($emprunts as $p) {
    if (!$p["date_retour_effective"]) {
        $cours++;
        if ($p["date_retour_prevue"] < date("Y-m-d")) $retards++;
    }
}
require "../includes/header.php";
?>
<h2>Tableau de bord</h2>
<p><a href="profil.php">Mon profil</a></p>
<p>Emprunts en cours : <?= $cours ?> | Réservations en attente : <?= count($reservations) ?> | Retards : <?= $retards ?></p>
<h3>Mes réservations</h3>
<table>
<?php foreach ($reservations as $r) { ?>
    <tr><td><?= e($r["titre"]) ?></td>
    <td><form method="post"><button name="annuler" value="<?= $r["id"] ?>">Annuler</button></form></td></tr>
<?php } ?>
</table>
<?php foreach (["Mes emprunts" => false, "Historique" => true] as $nom => $rendu) { ?>
<h3><?= $nom ?></h3>
<table>
    <tr><th>Livre</th><th>Emprunté le</th><th><?= $rendu ? "Rendu le" : "Retour prévu" ?></th></tr>
<?php foreach ($emprunts as $p) {
    if ((bool) $p["date_retour_effective"] !== $rendu) continue; ?>
    <tr class="<?= !$rendu && $p["date_retour_prevue"] < date("Y-m-d") ? "retard" : "" ?>">
        <td><?= e($p["titre"]) ?></td><td><?= $p["date_emprunt"] ?></td>
        <td><?= $rendu ? $p["date_retour_effective"] : $p["date_retour_prevue"] ?></td></tr>
<?php } ?>
</table>
<?php } ?>
<?php require "../includes/footer.php"; ?>
