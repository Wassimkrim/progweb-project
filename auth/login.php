<?php
require "../includes/db.php";
$erreur = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $req = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ? AND actif = 1");
    $req->execute([$_POST["email"]]);
    $u = $req->fetch();
    if ($u && password_verify($_POST["mdp"], $u["mot_de_passe"])) {
        session_regenerate_id(true);
        $_SESSION["id"] = $u["id"];
        $_SESSION["prenom"] = $u["prenom"];
        $_SESSION["role"] = $u["role"];
        $dossier = $u["role"] === "admin" ? "admin" : "etudiant";
        header("Location: ../$dossier/dashboard.php");
        exit;
    }
    $erreur = "E-mail ou mot de passe incorrect.";
}
$base = "../";
require "../includes/header.php";
?>
<h2>Connexion</h2>
<form method="post">
    <input type="email" name="email" placeholder="E-mail" required>
    <input type="password" name="mdp" placeholder="Mot de passe" required>
    <p class="erreur"><?= e($erreur) ?></p>
    <button>Se connecter</button>
</form>
<?php require "../includes/footer.php"; ?>
