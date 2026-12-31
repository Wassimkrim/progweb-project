<?php
require "../includes/db.php";
$champ = ($_GET["champ"] ?? "") === "matricule" ? "matricule" : "email";
$req = $pdo->prepare("SELECT id FROM utilisateurs WHERE $champ = ?");
$req->execute([trim($_GET["valeur"] ?? "")]);
json(["pris" => (bool) $req->fetch()]);
