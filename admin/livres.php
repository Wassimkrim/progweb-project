<?php
require "../includes/auth.php";
exiger("admin");
$champs = ["titre", "auteur", "editeur", "annee", "isbn", "resume", "categorie_id", "nb_exemplaires"];
$id = (int) ($_GET["id"] ?? 0);
$livre = $id ? (lignes("SELECT * FROM livres WHERE id = ?", [$id])[0] ?? null) : null;
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $v = [];
    foreach ($champs as $c) $v[$c] = trim($_POST[$c] ?? "");
    $image = $livre["couverture"] ?? null;
    $f = $_FILES["couverture"];
    if ($f["error"] !== UPLOAD_ERR_NO_FILE) {
        $types = ["image/jpeg" => "jpg", "image/png" => "png"];
        $type = $f["error"] === UPLOAD_ERR_OK ? mime_content_type($f["tmp_name"]) : "";
        if (isset($types[$type]) && $f["size"] <= 2 * 1024 * 1024) {
            $image = uniqid() . "." . $types[$type];
            move_uploaded_file($f["tmp_name"], "../assets/uploads/" . $image);
        } else {
            $message = "Image JPG ou PNG, 2 Mo maximum.";
        }
    }
    $sortis = $livre ? $livre["nb_exemplaires"] - $livre["nb_disponibles"] : 0;
    if ($v["nb_exemplaires"] < $sortis) $message = "Des exemplaires sont empruntés.";
    if (!$message) {
        $valeurs = array_values($v);
        $valeurs[] = $v["nb_exemplaires"] - $sortis;
        $valeurs[] = $image;
        if ($livre) {
            $valeurs[] = $id;
            lignes("UPDATE livres SET titre=?, auteur=?, editeur=?, annee=?, isbn=?, resume=?, categorie_id=?, nb_exemplaires=?, nb_disponibles=?, couverture=? WHERE id=?", $valeurs);
        } else {
            lignes("INSERT INTO livres (titre, auteur, editeur, annee, isbn, resume, categorie_id, nb_exemplaires, nb_disponibles, couverture) VALUES (?,?,?,?,?,?,?,?,?,?)", $valeurs);
        }
        header("Location: livres.php");
        exit;
    }
}
require "../includes/header.php";
require "menu.php";
?>
<h3><?= $livre ? "Modifier" : "Ajouter" ?> un livre</h3>
<p class="erreur"><?= $message ?></p>
<form method="post" enctype="multipart/form-data">
    <input name="titre" placeholder="Titre" value="<?= e($livre["titre"] ?? "") ?>" required>
    <input name="auteur" placeholder="Auteur" value="<?= e($livre["auteur"] ?? "") ?>" required>
    <input name="editeur" placeholder="Éditeur" value="<?= e($livre["editeur"] ?? "") ?>">
    <input type="number" name="annee" placeholder="Année" value="<?= e($livre["annee"] ?? "") ?>" required>
    <input name="isbn" placeholder="ISBN" value="<?= e($livre["isbn"] ?? "") ?>">
    <textarea name="resume" placeholder="Résumé"><?= e($livre["resume"] ?? "") ?></textarea>
    <select name="categorie_id">
    <?php foreach (lignes("SELECT * FROM categories") as $c) { ?>
        <option value="<?= $c["id"] ?>" <?= ($livre["categorie_id"] ?? 0) == $c["id"] ? "selected" : "" ?>><?= e($c["nom"]) ?></option>
    <?php } ?>
    </select>
    <input type="number" name="nb_exemplaires" min="0" placeholder="Exemplaires" value="<?= e($livre["nb_exemplaires"] ?? "") ?>" required>
    <input type="file" name="couverture" accept=".jpg,.jpeg,.png">
    <button>Enregistrer</button>
</form>
<table>
<?php foreach (lignes("SELECT * FROM livres ORDER BY titre") as $l) { ?>
    <tr><td><?= e($l["titre"]) ?></td><td><?= $l["nb_disponibles"] ?> / <?= $l["nb_exemplaires"] ?></td>
    <td><a href="livres.php?id=<?= $l["id"] ?>">Modifier</a></td>
    <td><button class="supprimer" data-id="<?= $l["id"] ?>">Supprimer</button></td></tr>
<?php } ?>
</table>
<?php require "../includes/footer.php"; ?>
