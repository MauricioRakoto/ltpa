<?php
require_once "../database.php";

if (isset($_POST['enregistrer'])) {
    $matiere_id = $_POST['matiere_id'];
    $classe_id = $_POST['classe_id'];

    // Vérifie si cette matière est déjà associée à cette classe
    $check_sql = "SELECT * FROM cours WHERE matiere_id = ? AND classe_id = ?";
    $stmt_check = $pdo->prepare($check_sql);
    $stmt_check->execute([$matiere_id, $classe_id]);

    if ($stmt_check->rowCount() > 0) {

        $msg = "Cette matière est déjà ajoutée pour cette classe ";
        header("Location: ../../classes/addcours.php?id=" . $classe_id ."&msg=error&text=" .urlencode($msg));
    } else {
        // Insertion si pas encore ajoutée
        $insert_sql = "INSERT INTO cours (matiere_id, classe_id) VALUES (?, ?)";
        $stmt_insert = $pdo->prepare($insert_sql);
        $stmt_insert->execute([$matiere_id, $classe_id]);

        $msg = "Cours ajouté avec succès. ";
        header("Location: ../../classes/addcours.php?id=". $classe_id ."&msg=success&text=" .urlencode($msg));
    }
}

