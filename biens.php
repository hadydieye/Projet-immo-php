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

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$proprietes_db = $stmt->fetchAll(PDO::FETCH_ASSOC);

function format_gnf($montant) {
    return number_format($montant, 0, ',', ' ') . ' GNF';
}

// Données mockées si la base est vide
$mock_proprietes = [
    [
        'titre' => 'Villa haut standing - Minière',
        'description' => 'Superbe villa de 4 chambres avec piscine, jardin tropical et vue imprenable. Quartier calme et sécurisé, proche de toutes les commodités. Cuisine équipée, climatisation centrale, parking pour 2 voitures.',
        'ville' => 'Conakry',
        'adresse' => 'Quartier Minière, Ratoma',
        'prix_location' => 8500000,
        'prix_achat' => 850000000,
        'photo' => '',
        'id' => 0
    ],
    [
        'titre' => 'Appartement meublé - Kaloum',
        'description' => 'Appartement moderne 3 pièces au cœur du centre-ville. Idéal pour expatriés. Salon spacieux, 2 chambres, grande terrasse, groupe électrogène, internet fibre, sécurité 24h/24.',
        'ville' => 'Conakry',
        'adresse' => 'Centre-ville, Kaloum',
        'prix_location' => 5500000,
        'prix_achat' => 450000000,
        'photo' => '',
        'id' => 0
    ],
    [
        'titre' => 'Maison traditionnelle rénovée',
        'description' => 'Belle maison de type traditionnel entièrement rénovée. 3 chambres, grand salon, cour intérieure, puits et jardin potager. Idéal pour une famille. Proche du marché central.',
        'ville' => 'Kankan',
        'adresse' => 'Quartier Centre, Kankan',
        'prix_location' => 2500000,
        'prix_achat' => 180000000,
        'photo' => '',
        'id' => 0
    ],
    [
        'titre' => 'Terrain à bâtir - Nongo',
        'description' => 'Magnifique terrain plat de 600 m² dans un lotissement viabilisé. Titre foncier en règle. Idéal pour construction villa ou investissement. Eau, électricité et voirie disponibles.',
        'ville' => 'Conakry',
        'adresse' => 'Nongo, Ratoma',
        'prix_location' => 0,
        'prix_achat' => 350000000,
        'photo' => '',
        'id' => 0
    ],
    [
        'titre' => 'Duplex moderne - Cimenterie',
        'description' => 'Duplex contemporain de 5 pièces avec toit terrasse. Vue panoramique sur la ville. 3 chambres dont une suite parentale, grand salon lumineux, cuisine américaine, garage.',
        'ville' => 'Conakry',
        'adresse' => 'Cimenterie, Dixinn',
        'prix_location' => 7000000,
        'prix_achat' => 650000000,
        'photo' => '',
        'id' => 0
    ],
    [
        'titre' => 'Studio meublé - Taouyah',
        'description' => 'Studio tout équipé idéal pour étudiant ou jeune actif. Meublé, Wi-Fi, climatisation, accès plage à pied. Proche université et centre commercial. Charges incluses.',
        'ville' => 'Conakry',
        'adresse' => 'Taouyah, Ratoma',
        'prix_location' => 1800000,
        'prix_achat' => 95000000,
        'photo' => '',
        'id' => 0
    ],
    [
        'titre' => 'Villa avec piscine - Lambanyi',
        'description' => 'Magnifique villa de luxe avec grande piscine, jardin paysagé, dépendance pour gardien. 5 chambres, salon double, salle de cinéma, barbecue. Sécurité privée.',
        'ville' => 'Conakry',
        'adresse' => 'Lambanyi, Ratoma',
        'prix_location' => 12000000,
        'prix_achat' => 1200000000,
        'photo' => '',
        'id' => 0
    ],
    [
        'titre' => 'Maison de campagne - Faranah',
        'description' => 'Maison de vacances au calme, entourée de nature. 3 chambres, grande véranda, terrain arboré de 2000 m². Idéal week-end ou télétravail. Puits et groupe électrogène.',
        'ville' => 'Faranah',
        'adresse' => 'Route de Kissidougou, Faranah',
        'prix_location' => 1500000,
        'prix_achat' => 120000000,
        'photo' => '',
        'id' => 0
    ],
    [
        'titre' => 'Appartement vue mer - Kaporo',
        'description' => 'Superbe appartement de standing avec vue directe sur l\'océan Atlantique. 3 chambres, grand salon, terrasse aménagée, cuisine haut de gamme, parking souterrain.',
        'ville' => 'Conakry',
        'adresse' => 'Kaporo, Ratoma',
        'prix_location' => 9000000,
        'prix_achat' => 780000000,
        'photo' => '',
        'id' => 0
    ],
    [
        'titre' => 'Concession familiale - Labé',
        'description' => 'Grande concession traditionnelle au cœur du Fouta. 4 chambres, plusieurs salons, cour intérieure, mosquée à proximité. Idéal grande famille. Eau courante et électricité.',
        'ville' => 'Labé',
        'adresse' => 'Quartier Madina, Labé',
        'prix_location' => 1200000,
        'prix_achat' => 85000000,
        'photo' => '',
        'id' => 0
    ],
];

$proprietes = !empty($proprietes_db) ? $proprietes_db : $mock_proprietes;
$has_real_data = !empty($proprietes_db);

// Couleurs pour placeholders
$placeholder_colors = ['#3498db','#2ecc71','#e74c3c','#f39c12','#9b59b6','#1abc9c','#e67e22','#34495e'];
$ville_couleurs = array_combine($villes, array_slice(array_merge($placeholder_colors, $placeholder_colors, $placeholder_colors, $placeholder_colors), 0, count($villes)));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Immo Guinée - Votre agence immobilière en Guinée</title>
    <meta name="description" content="Trouvez votre maison, appartement, villa ou terrain en Guinée. Achat, location, investissement immobilier à Conakry et dans toute la Guinée.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',system-ui,-apple-system,sans-serif; background:#f8f9fa; }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 50%, #0d2137 100%);
            color: #fff;
            padding: 80px 0 60px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(52,152,219,0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(46,204,113,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero h1 { font-size:2.8rem; font-weight:800; }
        .hero p { font-size:1.2rem; opacity:.9; max-width:600px; }
        .hero-search { max-width:700px; }
        .hero-search .form-control,
        .hero-search .form-select {
            padding:14px 18px;
            font-size:1rem;
            border-radius:12px;
            border:none;
        }
        .hero-search .btn { padding:14px 28px; border-radius:12px; font-weight:600; }

        /* Sections */
        section { padding:70px 0; }
        .section-title { font-size:2rem; font-weight:700; margin-bottom:12px; }
        .section-subtitle { color:#6c757d; font-size:1.1rem; margin-bottom:40px; }

        /* Villes badges */
        .ville-badge {
            display:inline-block;
            padding:8px 20px;
            border-radius:50px;
            color:#fff;
            font-weight:600;
            font-size:.9rem;
            text-decoration:none;
            transition:transform .2s, box-shadow .2s;
            margin:5px;
        }
        .ville-badge:hover {
            transform:translateY(-2px);
            box-shadow:0 4px 12px rgba(0,0,0,0.2);
            color:#fff;
        }

        /* Property card */
        .property-card {
            border:none;
            border-radius:16px;
            overflow:hidden;
            transition:transform .25s, box-shadow .25s;
            background:#fff;
            height:100%;
            box-shadow:0 2px 8px rgba(0,0,0,0.06);
        }
        .property-card:hover {
            transform:translateY(-6px);
            box-shadow:0 12px 28px rgba(0,0,0,0.12);
        }
        .property-img {
            height:200px;
            object-fit:cover;
            width:100%;
        }
        .property-img-placeholder {
            height:200px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:rgba(255,255,255,0.6);
            font-size:3rem;
        }
        .price-achat { color:#0d6efd; font-weight:700; font-size:1.1rem; }
        .price-location { color:#198754; font-weight:600; font-size:.95rem; }
        .card-city-badge {
            position:absolute;
            top:12px;
            left:12px;
            background:rgba(0,0,0,0.6);
            color:#fff;
            padding:4px 14px;
            border-radius:20px;
            font-size:.8rem;
            backdrop-filter:blur(4px);
        }
        .card-img-wrap { position:relative; }

        /* Steps */
        .step-card {
            text-align:center;
            padding:30px 20px;
            border-radius:16px;
            background:#fff;
            box-shadow:0 2px 8px rgba(0,0,0,0.05);
            height:100%;
            transition:transform .2s;
        }
        .step-card:hover { transform:translateY(-4px); }
        .step-icon {
            width:70px;
            height:70px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:1.8rem;
            margin:0 auto 18px;
            color:#fff;
        }

        /* Stats */
        .stat-box {
            text-align:center;
            padding:30px 20px;
            border-radius:16px;
            color:#fff;
        }
        .stat-box .stat-number { font-size:2.5rem; font-weight:800; }
        .stat-box .stat-label { font-size:1rem; opacity:.9; }

        /* Footer */
        .footer { background:#1a2a3a; color:rgba(255,255,255,0.8); padding:50px 0 20px; }
        .footer h5 { color:#fff; font-weight:600; margin-bottom:18px; }
        .footer a { color:rgba(255,255,255,0.7); text-decoration:none; }
        .footer a:hover { color:#fff; }

        .badge-gnf {
            background:rgba(13,110,253,0.1);
            color:#0d6efd;
            padding:2px 10px;
            border-radius:20px;
            font-size:.75rem;
            font-weight:600;
        }

        @media (max-width:768px) {
            .hero { padding:50px 0 40px; }
            .hero h1 { font-size:1.8rem; }
            section { padding:40px 0; }
        }
    </style>
</head>
<body>

<!-- ==================== NAVBAR ==================== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="biens.php">
            <i class="fas fa-building me-2"></i>Immo Guinée
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="#biens">Biens</a></li>
                <li class="nav-item"><a class="nav-link" href="#villes">Villes</a></li>
                <li class="nav-item"><a class="nav-link" href="#comment">Fonctionnement</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
            <div>
                <a href="index.php" class="btn btn-outline-light btn-sm me-2"><i class="fas fa-sign-in-alt"></i> Connexion</a>
                <a href="auth.php" class="btn btn-light btn-sm"><i class="fas fa-user-plus"></i> S'inscrire</a>
            </div>
        </div>
    </div>
</nav>

<!-- ==================== HERO ==================== -->
<section class="hero">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <span class="badge bg-primary bg-opacity-25 text-white mb-3 px-3 py-2" style="font-size:.85rem;">
                    <i class="fas fa-check-circle me-1"></i> Agence immobilière n°1 en Guinée
                </span>
                <h1>Trouvez le bien immobilier<br>de vos rêves en Guinée</h1>
                <p>Appartements, villas, terrains, studios — achetez ou louez aux meilleurs prix dans toutes les villes de Guinée.</p>
            </div>
            <div class="col-lg-5">
                <div class="row g-2">
                    <div class="col-6"><div class="stat-box" style="background:rgba(255,255,255,0.08);backdrop-filter:blur(4px);"><div class="stat-number">+500</div><div class="stat-label">Biens disponibles</div></div></div>
                    <div class="col-6"><div class="stat-box" style="background:rgba(255,255,255,0.08);backdrop-filter:blur(4px);"><div class="stat-number">29</div><div class="stat-label">Villes couvertes</div></div></div>
                    <div class="col-6"><div class="stat-box" style="background:rgba(255,255,255,0.08);backdrop-filter:blur(4px);"><div class="stat-number">+200</div><div class="stat-label">Clients satisfaits</div></div></div>
                    <div class="col-6"><div class="stat-box" style="background:rgba(255,255,255,0.08);backdrop-filter:blur(4px);"><div class="stat-number">98%</div><div class="stat-label">Demandes traitées</div></div></div>
                </div>
            </div>
        </div>

        <!-- Barre de recherche hero -->
        <form method="GET" action="#biens" class="hero-search mx-auto mt-5">
            <div class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="titre" class="form-control" placeholder="Rechercher un bien (maison, villa, terrain...)" value="<?= htmlspecialchars($titre) ?>">
                </div>
                <div class="col-md-4">
                    <select name="ville" class="form-select">
                        <option value="">Toutes les villes</option>
                        <?php foreach ($villes as $v): ?>
                            <option value="<?= $v ?>" <?= $ville_filtre === $v ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i>Rechercher</button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- ==================== VILLES ==================== -->
<section id="villes" class="bg-white">
    <div class="container text-center">
        <h2 class="section-title">Nos villes</h2>
        <p class="section-subtitle">Recherchez par ville — de Conakry à Koundara, nous couvrons toute la Guinée</p>
        <div class="mt-3">
            <a href="biens.php" class="ville-badge" style="background:#6c757d">Toutes</a>
            <?php foreach (['Conakry','Kindia','Nzérékoré','Kankan','Labé','Boké','Faranah'] as $v): ?>
                <a href="biens.php?ville=<?= urlencode($v) ?>" class="ville-badge" style="background:<?= $ville_couleurs[$v] ?>">
                    <i class="fas fa-map-marker-alt me-1"></i><?= $v ?>
                </a>
            <?php endforeach; ?>
            <div class="mt-2">
            <?php foreach (array_slice($villes, 7) as $v): ?>
                <a href="biens.php?ville=<?= urlencode($v) ?>" class="ville-badge" style="background:<?= $ville_couleurs[$v] ?>;font-size:.8rem;padding:6px 14px;">
                    <?= $v ?>
                </a>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ==================== BIENS ==================== -->
<section id="biens" style="background:#f4f6f9;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="section-title mb-0">Nos biens disponibles</h2>
                <p class="text-muted"><?= count($proprietes) ?> bien<?= count($proprietes) > 1 ? 's' : '' ?> trouvé<?= count($proprietes) > 1 ? 's' : '' ?></p>
            </div>
            <?php if ($ville_filtre || $titre): ?>
                <a href="biens.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-times me-1"></i>Effacer filtres</a>
            <?php endif; ?>
        </div>

        <?php if (empty($proprietes)): ?>
            <div class="text-center py-5">
                <i class="fas fa-search fa-4x text-muted mb-3"></i>
                <h4>Aucun bien trouvé</h4>
                <p class="text-muted">Essayez de modifier vos filtres de recherche.</p>
            </div>
        <?php endif; ?>

        <?php if (!$has_real_data && !empty($proprietes)): ?>
            <div class="alert alert-info d-flex align-items-center">
                <i class="fas fa-info-circle me-2 fa-lg"></i>
                <span>Données d'exemple — <a href="index.php" class="alert-link">connectez-vous en tant qu'admin</a> pour ajouter de vraies propriétés avec photos.</span>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php foreach ($proprietes as $index => $p): ?>
                <?php
                    $ville = $p['ville'] ?? 'Conakry';
                    $color = $ville_couleurs[$ville] ?? '#6c757d';
                    $has_photo = !empty($p['photo']) && file_exists('assets/uploads/' . $p['photo']);
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="property-card">
                        <div class="card-img-wrap">
                            <?php if ($has_photo): ?>
                                <img src="assets/uploads/<?= $p['photo'] ?>" class="property-img" alt="<?= htmlspecialchars($p['titre']) ?>">
                            <?php else: ?>
                                <div class="property-img-placeholder" style="background:linear-gradient(135deg, <?= $color ?>, <?= $color ?>dd);">
                                    <i class="fas fa-home"></i>
                                </div>
                            <?php endif; ?>
                            <span class="card-city-badge"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($ville) ?></span>
                            <?php if ($p['prix_location'] > 0 && $p['prix_achat'] > 0): ?>
                                <span class="badge-gnf" style="position:absolute;top:12px;right:12px;background:rgba(255,255,255,0.9);color:#333;">
                                    <i class="fas fa-exchange-alt me-1"></i>Achat & Location
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold"><?= htmlspecialchars($p['titre']) ?></h5>
                            <p class="card-text text-muted small mb-2">
                                <i class="fas fa-map-pin text-danger me-1"></i><?= htmlspecialchars($p['adresse']) ?>
                            </p>
                            <p class="card-text text-muted small flex-grow-1">
                                <?= htmlspecialchars(mb_strlen($p['description']) > 120 ? mb_substr($p['description'], 0, 120) . '...' : $p['description']) ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <?php if ($p['prix_achat'] > 0): ?>
                                    <span class="price-achat"><i class="fas fa-tag me-1"></i><?= format_gnf($p['prix_achat']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                                <?php if ($p['prix_location'] > 0): ?>
                                    <span class="price-location"><i class="fas fa-calendar me-1"></i><?= format_gnf($p['prix_location']) ?><small>/mois</small></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== COMMENT ÇA MARCHE ==================== -->
<section id="comment" class="bg-white">
    <div class="container text-center">
        <h2 class="section-title">Comment ça marche ?</h2>
        <p class="section-subtitle">Trouvez votre bien immobilier en 3 étapes simples</p>
        <div class="row g-4 mt-2">
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-icon" style="background:linear-gradient(135deg,#3498db,#2980b9)"><i class="fas fa-search"></i></div>
                    <h5>1. Parcourez les biens</h5>
                    <p class="text-muted mb-0">Consultez notre catalogue de biens immobiliers dans toute la Guinée. Filtrez par ville, prix ou type de bien.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-icon" style="background:linear-gradient(135deg,#2ecc71,#27ae60)"><i class="fas fa-file-signature"></i></div>
                    <h5>2. Soumettez une demande</h5>
                    <p class="text-muted mb-0">Intéressé par un bien ? Envoyez une demande d'achat ou de location directement depuis la fiche du bien.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-icon" style="background:linear-gradient(135deg,#f39c12,#e67e22)"><i class="fas fa-handshake"></i></div>
                    <h5>3. L'admin vous répond</h5>
                    <p class="text-muted mb-0">Notre équipe examine votre demande et vous répond rapidement. Créez un compte pour suivre l'état de vos demandes.</p>
                </div>
            </div>
        </div>
        <div class="mt-5">
            <a href="auth.php" class="btn btn-primary btn-lg px-5"><i class="fas fa-user-plus me-2"></i>Créer un compte gratuit</a>
        </div>
    </div>
</section>

<!-- ==================== POURQUOI NOUS ==================== -->
<section style="background:#f4f6f9;">
    <div class="container text-center">
        <h2 class="section-title">Pourquoi nous choisir ?</h2>
        <p class="section-subtitle">L'agence immobilière de référence en Guinée</p>
        <div class="row g-4 mt-2">
            <div class="col-md-3">
                <div class="step-card">
                    <div class="step-icon" style="background:linear-gradient(135deg,#9b59b6,#8e44ad);width:60px;height:60px;font-size:1.4rem;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h6>Sécurisé</h6>
                    <p class="text-muted small mb-0">Titres fonciers vérifiés et transactions sécurisées.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card">
                    <div class="step-icon" style="background:linear-gradient(135deg,#1abc9c,#16a085);width:60px;height:60px;font-size:1.4rem;">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h6>Rapide</h6>
                    <p class="text-muted small mb-0">Traitement de vos demandes sous 48h maximum.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card">
                    <div class="step-icon" style="background:linear-gradient(135deg,#e74c3c,#c0392b);width:60px;height:60px;font-size:1.4rem;">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h6>Transparent</h6>
                    <p class="text-muted small mb-0">Prix affichés sans frais cachés.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card">
                    <div class="step-icon" style="background:linear-gradient(135deg,#34495e,#2c3e50);width:60px;height:60px;font-size:1.4rem;">
                        <i class="fas fa-users"></i>
                    </div>
                    <h6>Accompagnement</h6>
                    <p class="text-muted small mb-0">Une équipe dédiée pour vous guider à chaque étape.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== CONTACT ==================== -->
<section id="contact" class="bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <h2 class="section-title">Contactez-nous</h2>
                <p class="section-subtitle" style="margin-bottom:20px;">Une question ? Un projet immobilier ? Notre équipe est là pour vous.</p>
                <div class="mb-3">
                    <p class="mb-1"><i class="fas fa-map-marker-alt text-primary me-2"></i><strong>Adresse :</strong> Kaloum, Conakry, Guinée</p>
                    <p class="mb-1"><i class="fas fa-phone text-primary me-2"></i><strong>Téléphone :</strong> +224 621 00 00 00</p>
                    <p class="mb-1"><i class="fas fa-envelope text-primary me-2"></i><strong>Email :</strong> contact@immo-guinee.com</p>
                    <p class="mb-0"><i class="fas fa-clock text-primary me-2"></i><strong>Horaires :</strong> Lun-Ven 8h-18h · Sam 9h-13h</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="rounded-4 overflow-hidden shadow-sm">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.123456!2d-13.6789!3d9.5092!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOcKwMzAnMzMuMiJOIDEzwrA0MCczOC4yIlc!5e0!3m2!1sfr!2sgn!4v1"
                        width="100%" height="280" style="border:0;" allowfullscreen loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== FOOTER ==================== -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5><i class="fas fa-building me-2"></i>Immo Guinée</h5>
                <p class="small">Agence immobilière de référence en Guinée. Achat, location et investissement immobilier dans toutes les villes du pays.</p>
            </div>
            <div class="col-md-2">
                <h5>Liens</h5>
                <div class="small d-flex flex-column gap-1">
                    <a href="biens.php">Accueil</a>
                    <a href="#biens">Nos biens</a>
                    <a href="#villes">Villes</a>
                    <a href="index.php">Connexion</a>
                    <a href="auth.php">Inscription</a>
                </div>
            </div>
            <div class="col-md-3">
                <h5>Villes principales</h5>
                <div class="small d-flex flex-column gap-1">
                    <a href="biens.php?ville=Conakry">Conakry</a>
                    <a href="biens.php?ville=Kindia">Kindia</a>
                    <a href="biens.php?ville=Nz%C3%A9r%C3%A9kor%C3%A9">Nzérékoré</a>
                    <a href="biens.php?ville=Kankan">Kankan</a>
                    <a href="biens.php?ville=Lab%C3%A9">Labé</a>
                </div>
            </div>
            <div class="col-md-3">
                <h5>Contact</h5>
                <div class="small d-flex flex-column gap-1">
                    <span><i class="fas fa-phone me-2"></i>+224 621 00 00 00</span>
                    <span><i class="fas fa-envelope me-2"></i>contact@immo-guinee.com</span>
                    <span><i class="fas fa-map-marker-alt me-2"></i>Kaloum, Conakry</span>
                </div>
                <div class="mt-3">
                    <a href="#" class="text-white me-2"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-white me-2"><i class="fab fa-whatsapp fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
                </div>
            </div>
        </div>
        <hr class="mt-4 mb-3" style="border-color:rgba(255,255,255,0.1);">
        <p class="text-center small mb-0">&copy; 2026 Immo Guinée. Tous droits réservés. Développé avec <i class="fas fa-heart text-danger"></i> en Guinée.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
