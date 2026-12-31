<?php
require "../includes/auth.php";
exiger("admin");
$stats = [
    "Livres" => "SELECT COUNT(*) n FROM livres",
    "Étudiants" => "SELECT COUNT(*) n FROM utilisateurs WHERE role = 'etudiant'",
    "Emprunts en cours" => "SELECT COUNT(*) n FROM emprunts WHERE date_retour_effective IS NULL",
    "Retards" => "SELECT COUNT(*) n FROM emprunts WHERE date_retour_effective IS NULL AND date_retour_prevue < CURDATE()",
    "Réservations en attente" => "SELECT COUNT(*) n FROM reservations WHERE statut = 'en_attente'"
];
$graphe = lignes("SELECT c.nom, COUNT(e.id) n FROM categories c LEFT JOIN livres l ON l.categorie_id = c.id LEFT JOIN emprunts e ON e.livre_id = l.id GROUP BY c.id, c.nom");
require "../includes/header.php";
require "menu.php";
foreach ($stats as $nom => $sql) { ?>
    <p><?= $nom ?> : <?= lignes($sql)[0]["n"] ?></p>
<?php } ?>
<h3>Emprunts par catégorie</h3>
<canvas id="graphe"></canvas>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script>
new Chart(document.getElementById("graphe"), {
    type: "bar",
    data: {
        labels: <?= json_encode(array_column($graphe, "nom")) ?>,
        datasets: [{ label: "Emprunts", data: <?= json_encode(array_column($graphe, "n")) ?> }]
    }
});
</script>
<?php require "../includes/footer.php"; ?>
