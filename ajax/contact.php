<?php
require "../includes/db.php";
$d = [];
foreach (["nom", "email", "sujet", "message"] as $champ) {
    $d[] = trim($_POST[$champ] ?? "");
}
if (in_array("", $d) || !filter_var($d[1], FILTER_VALIDATE_EMAIL)) {
    json(["message" => "Vérifiez les champs."]);
}
$req = $pdo->prepare("INSERT INTO messages (nom, email, sujet, message) VALUES (?, ?, ?, ?)");
$req->execute($d);
json(["message" => "Message envoyé."]);
