<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "etudiant") {
    json(["ok" => false, "message" => "Connectez-vous comme étudiant."]);
}
$id = $_SESSION["id"];
$livre = (int) ($_POST["livre_id"] ?? 0);

function compter($pdo, $sql, $params) {
    $req = $pdo->prepare($sql);
    $req->execute($params);
    return $req->fetchColumn();
}

if (!compter($pdo, "SELECT COUNT(*) FROM livres WHERE id = ? AND nb_disponibles > 0", [$livre])) {
    json(["ok" => false, "message" => "Livre indisponible."]);
}
if (compter($pdo, "SELECT COUNT(*) FROM emprunts WHERE utilisateur_id = ? AND date_retour_effective IS NULL AND date_retour_prevue < CURDATE()", [$id])) {
    json(["ok" => false, "message" => "Vous avez un retard non réglé."]);
}
$deja = compter($pdo, "SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND livre_id = ? AND statut = 'en_attente'", [$id, $livre])
    + compter($pdo, "SELECT COUNT(*) FROM emprunts WHERE utilisateur_id = ? AND livre_id = ? AND date_retour_effective IS NULL", [$id, $livre]);
if ($deja) {
    json(["ok" => false, "message" => "Vous avez déjà ce livre."]);
}
$total = compter($pdo, "SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND statut = 'en_attente'", [$id])
    + compter($pdo, "SELECT COUNT(*) FROM emprunts WHERE utilisateur_id = ? AND date_retour_effective IS NULL", [$id]);
if ($total >= 3) {
    json(["ok" => false, "message" => "Maximum 3 emprunts ou réservations."]);
}
$req = $pdo->prepare("INSERT INTO reservations (utilisateur_id, livre_id) VALUES (?, ?)");
$req->execute([$id, $livre]);
json(["ok" => true, "message" => "Réservation enregistrée."]);
