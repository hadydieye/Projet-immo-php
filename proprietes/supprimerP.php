<?php
include_once "../includes/config.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT photo FROM proprietes WHERE id = ?");
    $stmt->execute([$id]);
    $photo = $stmt->fetchColumn();

    if ($photo && file_exists('../assets/uploads/' . $photo)) {
        unlink('../assets/uploads/' . $photo);
    }

    $stmt = $pdo->prepare("DELETE FROM proprietes WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: listeP.php?deleted=1");
    exit();
} else {
    header("Location: listeP.php");
    exit();
}
?>
