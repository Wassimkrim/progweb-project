<?php
require "../includes/auth.php";
exiger("admin");
if (isset($_POST["changer"])) {
    lignes("UPDATE utilisateurs SET actif = 1 - actif WHERE id = ? AND role = 'etudiant'", [$_POST["changer"]]);
}
$q = "%" . trim($_GET["q"] ?? "") . "%";
$liste = lignes("SELECT * FROM utilisateurs WHERE role = 'etudiant' AND (nom LIKE ? OR prenom LIKE ? OR matricule LIKE ?)", [$q, $q, $q]);
require "../includes/header.php";
require "menu.php";
?>
<form><input name="q" placeholder="Nom ou matricule"><button>Chercher</button></form>
<table>
<?php foreach ($liste as $u) { ?>
    <tr><td><?= e($u["nom"] . " " . $u["prenom"]) ?></td><td><?= e($u["matricule"]) ?></td><td><?= e($u["groupe"]) ?></td>
    <td><form method="post"><button name="changer" value="<?= $u["id"] ?>"><?= $u["actif"] ? "Désactiver" : "Activer" ?></button></form></td></tr>
<?php } ?>
</table>
<?php require "../includes/footer.php"; ?>
