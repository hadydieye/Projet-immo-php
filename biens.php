<?php
require_once 'includes/config.php';

$villes = [
    'Conakry', 'Kindia', 'Nzérékoré', 'Kankan', 'Labé', 'Boké', 'Faranah',
    'Mamou', 'Kérouané', 'Siguiri', 'Kouroussa', 'Pita', 'Dalaba', 'Tougué',
    'Dinguiraye', 'Kissidougou', 'Guéckédou', 'Macenta', 'Beyla', 'Yomou',
    'Forécariah', 'Coyah', 'Dubréka', 'Boffa', 'Gaoual', 'Télimélé', 'Mali',
    'Koumbia', 'Koundara'
];

$titre = $_GET['titre'] ?? '';
$ville_filtre = $_GET['ville'] ?? '';

$sql = "SELECT * FROM proprietes WHERE 1=1";
$params = [];

if (!empty($titre)) {
    $sql .= " AND titre LIKE :titre";
    $params['titre'] = "%$titre%";
}
if (!empty($ville_filtre)) {
    $sql .= " AND ville = :ville";
    $params['ville'] = $ville_filtre;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$proprietes = $stmt->fetchAll(PDO::FETCH_ASSOC);

function format_gnf($montant) {
    return number_format($montant, 0, ',', ' ') . ' GNF';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nos Biens Immobiliers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f6f9; }
        .property-card { transition: transform .2s; border: none; border-radius: 12px; overflow: hidden; }
        .property-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
        .property-img { height: 200px; object-fit: cover; width: 100%; }
        .price-tag { font-size: 1.15rem; font-weight: 700; color: #0d6efd; }
        .navbar-brand { font-weight: 700; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="biens.php"><i class="fas fa-building me-2"></i>Immo Guinée</a>
        <div>
            <a href="index.php" class="btn btn-outline-light btn-sm me-2"><i class="fas fa-sign-in-alt"></i> Connexion</a>
            <a href="auth.php" class="btn btn-light btn-sm"><i class="fas fa-user-plus"></i> S'inscrire</a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <h1 class="text-center mb-4">Nos biens immobiliers</h1>

    <form method="GET" class="row g-2 mb-4 justify-content-center">
        <div class="col-md-4">
            <input type="text" name="titre" class="form-control" placeholder="Rechercher par titre" value="<?= htmlspecialchars($titre) ?>">
        </div>
        <div class="col-md-3">
            <select name="ville" class="form-control">
                <option value="">Toutes les villes</option>
                <?php foreach ($villes as $v): ?>
                    <option value="<?= $v ?>" <?= $ville_filtre === $v ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Chercher</button>
        </div>
    </form>

    <?php if (empty($proprietes)): ?>
        <div class="alert alert-info text-center">Aucun bien trouvé.</div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($proprietes as $p): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card property-card shadow-sm h-100">
                    <?php if ($p['photo']): ?>
                        <img src="assets/uploads/<?= $p['photo'] ?>" class="property-img" alt="<?= htmlspecialchars($p['titre']) ?>">
                    <?php else: ?>
                        <div class="property-img bg-secondary d-flex align-items-center justify-content-center text-white">
                            <i class="fas fa-image fa-3x"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($p['titre']) ?></h5>
                        <p class="card-text text-muted small"><?= htmlspecialchars(mb_substr($p['description'], 0, 120)) ?>...</p>
                        <p class="mb-1"><i class="fas fa-map-marker-alt text-danger me-1"></i><?= htmlspecialchars($p['ville'] ?? '') ?>, <?= htmlspecialchars($p['adresse']) ?></p>
                        <div class="mt-auto pt-2">
                            <div class="d-flex justify-content-between">
                                <span class="price-tag"><i class="fas fa-shopping-cart me-1"></i><?= format_gnf($p['prix_achat']) ?></span>
                                <span class="text-success fw-bold"><i class="fas fa-home me-1"></i><?= format_gnf($p['prix_location']) ?>/mois</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-4">
    <small>&copy; 2026 Immo Guinée. Tous droits réservés.</small>
</footer>

</body>
</html>
