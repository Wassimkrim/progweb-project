<?php
require "../includes/db.php";
$erreur = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $d = array_map("trim", $_POST);
    $d["mdp"] = $_POST["mdp"];
    $d["confirmation"] = $_POST["confirmation"];
    if (in_array("", $d) || !filter_var($d["email"], FILTER_VALIDATE_EMAIL)) {
        $erreur = "Remplissez tous les champs avec un e-mail valide.";
    } elseif (strlen($d["mdp"]) < 6 || $d["mdp"] !== $d["confirmation"]) {
        $erreur = "Mot de passe : 6 caractères minimum et identique à la confirmation.";
    } else {
        $req = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ? OR matricule = ?");
        $req->execute([$d["email"], $d["matricule"]]);
        if ($req->fetch()) {
            $erreur = "E-mail ou matricule déjà utilisé.";
        } else {
            $req = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, matricule, groupe, email, mot_de_passe) VALUES (?, ?, ?, ?, ?, ?)");
            $req->execute([$d["nom"], $d["prenom"], $d["matricule"], $d["groupe"], $d["email"], password_hash($d["mdp"], PASSWORD_DEFAULT)]);
            header("Location: login.php");
            exit;
        }
    }
}
$base = "../";
require "../includes/header.php";
?>
<h2>Inscription</h2>
<form id="inscription" method="post">
    <input name="nom" placeholder="Nom" required>
    <input name="prenom" placeholder="Prénom" required>
    <input name="matricule" id="matricule" placeholder="Matricule" required>
    <input name="groupe" placeholder="Groupe" required>
    <input type="email" name="email" id="email" placeholder="E-mail" required>
    <input type="password" name="mdp" id="mdp" placeholder="Mot de passe" required>
    <input type="password" name="confirmation" id="confirmation" placeholder="Confirmation" required>
    <p class="erreur" id="erreur"><?= e($erreur) ?></p>
    <button>S'inscrire</button>
</form>
<?php require "../includes/footer.php"; ?>
