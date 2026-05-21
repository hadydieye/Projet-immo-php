<?php
// Script à exécuter UNE FOIS pour créer le compte admin
// Lance-le avec : php setup.php

require_once 'includes/config.php';

$email = 'admin@immo.com';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

// Vérifie si l'admin existe déjà
$stmt = $pdo->prepare("SELECT id FROM clients WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->rowCount() > 0) {
    echo "❌ L'admin existe déjà.\n";
} else {
    $stmt = $pdo->prepare("INSERT INTO clients (nom, prenom, email, telephone, password, role) VALUES (?, ?, ?, ?, ?, 'admin')");
    $stmt->execute(['Admin', 'Immo', $email, '0000000000', $hash]);
    echo "✅ Compte admin créé :\n";
    echo "   Email   : $email\n";
    echo "   Mot de passe : $password\n";
}
