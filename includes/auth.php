<?php
require __DIR__ . "/db.php";
function exiger($role) {
    if (($_SESSION["role"] ?? "") !== $role) {
        header("Location: ../auth/login.php");
        exit;
    }
}
function lignes($sql, $params = []) {
    global $pdo;
    $req = $pdo->prepare($sql);
    $req->execute($params);
    return $req->fetchAll();
}
$base = "../";
