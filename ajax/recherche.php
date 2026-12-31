<?php
require "../includes/db.php";
$q = "%" . trim($_GET["q"] ?? "") . "%";
$where = "WHERE (l.titre LIKE ? OR l.auteur LIKE ? OR l.isbn LIKE ?)";
$params = [$q, $q, $q];

if (!empty($_GET["categorie"])) {
    $where .= " AND l.categorie_id = ?";
    $params[] = $_GET["categorie"];
}
$dispo = $_GET["dispo"] ?? "";
if ($dispo === "1") {
    $where .= " AND l.nb_disponibles > 0";
}
if ($dispo === "0") {
    $where .= " AND l.nb_disponibles = 0";
}

$req = $pdo->prepare("SELECT COUNT(*) FROM livres l $where");
$req->execute($params);
$pages = ceil($req->fetchColumn() / 9);

$page = max(1, (int) ($_GET["page"] ?? 1));
$debut = ($page - 1) * 9;
$req = $pdo->prepare("SELECT l.id, l.titre, l.auteur, l.couverture, l.nb_disponibles, c.nom AS categorie
    FROM livres l JOIN categories c ON c.id = l.categorie_id
    $where ORDER BY l.titre LIMIT $debut, 9");
$req->execute($params);
json(["livres" => $req->fetchAll(PDO::FETCH_ASSOC), "pages" => $pages]);
