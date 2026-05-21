<?php
include_once __DIR__ . '/../includes/config.php';

$villes = [
    'Conakry', 'Kindia', 'Nzérékoré', 'Kankan', 'Labé', 'Boké', 'Faranah',
    'Mamou', 'Kérouané', 'Siguiri', 'Kouroussa', 'Pita', 'Dalaba', 'Tougué',
    'Dinguiraye', 'Kissidougou', 'Guéckédou', 'Macenta', 'Beyla', 'Yomou',
    'Forécariah', 'Coyah', 'Dubréka', 'Boffa', 'Gaoual', 'Télimélé', 'Mali',
    'Koumbia', 'Koundara'
];

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $ville = $_POST['ville'];
    $adresse = $_POST['adresse'];
    $prix_location = $_POST['prix_location'];
    $prix_achat = $_POST['prix_achat'];
    $photo = '';

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo = uniqid('prop_') . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], '../assets/uploads/' . $photo);
    }

    $stmt = $pdo->prepare("INSERT INTO proprietes (titre, description, ville, adresse, prix_location, prix_achat, photo) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$titre, $description, $ville, $adresse, $prix_location, $prix_achat, $photo])) {
        header("Location: listeP.php?success=1");
        exit();
    } else {
        $message = "Erreur lors de l'ajout.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Propriété</title>
    <link rel="stylesheet" href="../assets/css/styleAP.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Ajouter une Propriété</h1>

        <?php if ($message): ?>
            <p class="message-erreur"><?= $message ?></p>
        <?php endif; ?>

        <form method="POST" class="form-ajout" enctype="multipart/form-data">
            <input type="text" name="titre" placeholder="Titre" required>
            <textarea name="description" placeholder="Description" required></textarea>

            <select name="ville" class="form-control mb-3" required>
                <option value="">Sélectionnez une ville</option>
                <?php foreach ($villes as $v): ?>
                    <option value="<?= $v ?>"><?= $v ?></option>
                <?php endforeach; ?>
            </select>

            <input type="text" name="adresse" placeholder="Adresse détaillée" required>
            <input type="number" step="0.01" name="prix_location" placeholder="Prix de location (GNF)" required>
            <input type="number" step="0.01" name="prix_achat" placeholder="Prix d'achat (GNF)" required>

            <div class="mb-3">
                <label class="form-label">Photo de la propriété</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>

            <div class="form-actions">
                <button type="submit">Ajouter</button>
                <a href="listeP.php" class="btn-retour">Retour</a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
