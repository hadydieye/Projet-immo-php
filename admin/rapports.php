<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
include_once "../includes/config.php";

$nbClients = $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$nbProprietes = $pdo->query("SELECT COUNT(*) FROM proprietes")->fetchColumn();
$nbTransactions = $pdo->query("SELECT COUNT(*) FROM transactions")->fetchColumn();
$nbDemandes = $pdo->query("SELECT COUNT(*) FROM demandes")->fetchColumn();

$transactionsParMois = $pdo->query("
    SELECT DATE_FORMAT(date_transaction, '%Y-%m') as mois, COUNT(*) as total
    FROM transactions GROUP BY mois ORDER BY mois
")->fetchAll(PDO::FETCH_ASSOC);

$demandesParStatut = $pdo->query("
    SELECT statut, COUNT(*) as total FROM demandes GROUP BY statut
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.highcharts.com/highcharts.js"></script>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 bg-dark p-3">
            <?php include_once "../includes/sidebar.php"; ?>
        </div>
        <div class="col-md-9 p-4">
            <h2 class="mb-4">Rapports</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-3"><div class="card bg-primary text-white p-3"><h5>Clients</h5><p class="fs-3"><?= $nbClients ?></p></div></div>
                <div class="col-md-3"><div class="card bg-success text-white p-3"><h5>Propriétés</h5><p class="fs-3"><?= $nbProprietes ?></p></div></div>
                <div class="col-md-3"><div class="card bg-warning text-dark p-3"><h5>Transactions</h5><p class="fs-3"><?= $nbTransactions ?></p></div></div>
                <div class="col-md-3"><div class="card bg-info text-white p-3"><h5>Demandes</h5><p class="fs-3"><?= $nbDemandes ?></p></div></div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card p-3">
                        <h5>Transactions par mois</h5>
                        <div id="graph-mois"></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card p-3">
                        <h5>Demandes par statut</h5>
                        <div id="graph-statut"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    Highcharts.chart('graph-mois', {
        chart: { type: 'column' },
        title: { text: null },
        xAxis: { categories: <?= json_encode(array_column($transactionsParMois, 'mois')) ?> },
        series: [{ name: 'Transactions', data: <?= json_encode(array_map('intval', array_column($transactionsParMois, 'total'))) ?> }]
    });

    Highcharts.chart('graph-statut', {
        chart: { type: 'pie' },
        title: { text: null },
        series: [{
            name: 'Demandes',
            data: <?= json_encode(array_map(function($d) {
                return ['name' => $d['statut'], 'y' => (int)$d['total']];
            }, $demandesParStatut)) ?>
        }]
    });
</script>
</body>
</html>
