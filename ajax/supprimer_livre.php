<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "admin") {
    json(["ok" => false, "message" => "Accès refusé."]);
}
try {
    $req = $pdo->prepare("DELETE FROM livres WHERE id = ?");
    $req->execute([$_POST["id"] ?? 0]);
    json(["ok" => true]);
} catch (PDOException $ex) {
    json(["ok" => false, "message" => "Ce livre a des emprunts ou des réservations."]);
}
