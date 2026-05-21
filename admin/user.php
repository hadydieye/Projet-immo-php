<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
include_once "../includes/config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if (!empty($password)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO clients (nom, prenom, email, telephone, password, role) VALUES (?, ?, ?, '0000000000', ?, ?)");
        if ($stmt->execute([$nom, $prenom, $email, $hash, $role])) {
            $message = "<div class='alert alert-success'>Utilisateur créé avec succès.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Erreur lors de la création.</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Le mot de passe est obligatoire.</div>";
    }
}

$utilisateurs = $pdo->query("SELECT id, nom, prenom, email, role FROM clients ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 bg-dark p-3">
            <?php include_once "../includes/sidebar.php"; ?>
        </div>
        <div class="col-md-9 p-4">
            <h2>Gestion des Utilisateurs</h2>
            <?= $message ?>
            <form method="post" class="row g-3 mb-4 border p-3 rounded">
                <div class="col-md-4"><input type="text" name="nom" class="form-control" placeholder="Nom" required></div>
                <div class="col-md-4"><input type="text" name="prenom" class="form-control" placeholder="Prénom" required></div>
                <div class="col-md-4"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                <div class="col-md-4"><input type="password" name="password" class="form-control" placeholder="Mot de passe" required></div>
                <div class="col-md-4">
                    <select name="role" class="form-control">
                        <option value="client">Client</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>
                <div class="col-md-4"><button type="submit" class="btn btn-primary w-100">Créer</button></div>
            </form>

            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Rôle</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><?= htmlspecialchars($u['nom']) ?></td>
                            <td><?= htmlspecialchars($u['prenom']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><?= $u['role'] === 'admin' ? '<span class="badge bg-danger">Admin</span>' : '<span class="badge bg-secondary">Client</span>' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
