<?php
session_start();
require __DIR__ . "/config.php";
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_SESSION["id"])) {
    $req = $pdo->prepare("SELECT actif FROM utilisateurs WHERE id = ?");
    $req->execute([$_SESSION["id"]]);
    if (!$req->fetchColumn()) {
        $_SESSION = [];
        session_destroy();
    }
}

function e($texte) {
    return htmlspecialchars($texte ?? "");
}

function json($data) {
    header("Content-Type: application/json");
    echo json_encode($data);
    exit;
}
