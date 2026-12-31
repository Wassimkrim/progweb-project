<?php
require "../includes/auth.php";
exiger("admin");
$message = "";
if (isset($_POST["id"])) {
    $r = lignes("SELECT * FROM reservations WHERE id = ? AND statut = 'en_attente'", [$_POST["id"]]);
    if ($r && $_POST["action"] === "refuser") {
        lignes("UPDATE reservations SET statut = 'refusee' WHERE id = ?", [$r[0]["id"]]);
    } elseif ($r) {
        $pdo->beginTransaction();
        $req = $pdo->prepare("UPDATE livres SET nb_disponibles = nb_disponibles - 1 WHERE id = ? AND nb_disponibles > 0");
        $req->execute([$r[0]["livre_id"]]);
        if ($req->rowCount()) {
            lignes("INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt, date_retour_prevue) VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY))", [$r[0]["utilisateur_id"], $r[0]["livre_id"]]);
            lignes("UPDATE reservations SET statut = 'validee' WHERE id = ?", [$r[0]["id"]]);
        } else {
            $message = "Plus d'exemplaire disponible.";
        }
        $pdo->commit();
    }
}
require "../includes/header.php";
require "menu.php";
?>
<p class="erreur"><?= $message ?></p>
<table>
<?php foreach (lignes("SELECT r.id, u.nom, u.prenom, l.titre FROM reservations r JOIN utilisateurs u ON u.id = r.utilisateur_id JOIN livres l ON l.id = r.livre_id WHERE r.statut = 'en_attente'") as $r) { ?>
    <tr><td><?= e($r["nom"] . " " . $r["prenom"]) ?></td><td><?= e($r["titre"]) ?></td>
    <td><form method="post" style="flex-direction: row">
        <input type="hidden" name="id" value="<?= $r["id"] ?>">
        <button name="action" value="valider">Valider</button>
        <button name="action" value="refuser">Refuser</button>
    </form></td></tr>
<?php } ?>
</table>
<?php require "../includes/footer.php"; ?>
