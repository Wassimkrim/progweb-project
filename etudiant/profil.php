<?php
require "../includes/auth.php";
exiger("etudiant");
$id = $_SESSION["id"];
$u = lignes("SELECT * FROM utilisateurs WHERE id = ?", [$id])[0];
$message = "";
if (isset($_POST["infos"])) {
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $groupe = trim($_POST["groupe"]);
    $email = trim($_POST["email"]);
    if (!$nom || !$prenom || !$groupe || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Vérifiez les champs.";
    } elseif (lignes("SELECT id FROM utilisateurs WHERE email = ? AND id <> ?", [$email, $id])) {
        $message = "E-mail déjà utilisé.";
    } else {
        lignes("UPDATE utilisateurs SET nom = ?, prenom = ?, groupe = ?, email = ? WHERE id = ?", [$nom, $prenom, $groupe, $email, $id]);
        $u = lignes("SELECT * FROM utilisateurs WHERE id = ?", [$id])[0];
        $_SESSION["prenom"] = $prenom;
        $message = "Profil modifié.";
    }
}
if (isset($_POST["passe"])) {
    if (password_verify($_POST["ancien"], $u["mot_de_passe"]) && strlen($_POST["nouveau"]) >= 6) {
        lignes("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?", [password_hash($_POST["nouveau"], PASSWORD_DEFAULT), $id]);
        $message = "Mot de passe modifié.";
    } else {
        $message = "Ancien mot de passe incorrect ou nouveau trop court.";
    }
}
require "../includes/header.php";
?>
<h2>Mon profil</h2>
<p><?= e($message) ?></p>
<form method="post">
    <input name="nom" value="<?= e($u["nom"]) ?>" required>
    <input name="prenom" value="<?= e($u["prenom"]) ?>" required>
    <input name="groupe" value="<?= e($u["groupe"]) ?>" required>
    <input type="email" name="email" value="<?= e($u["email"]) ?>" required>
    <button name="infos">Modifier</button>
</form>
<form method="post">
    <input type="password" name="ancien" placeholder="Ancien mot de passe" required>
    <input type="password" name="nouveau" placeholder="Nouveau mot de passe" required>
    <button name="passe">Changer</button>
</form>
<?php require "../includes/footer.php"; ?>
