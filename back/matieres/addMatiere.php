<?php
// Inclusion du fichier de connexion à la base de données
require_once "../database.php";

// Vérifie si le formulaire a été soumis
if (isset($_POST['enregistrer'])) {
     // Récupération des données envoyées par le formulaire via la méthode POST
     $nom_matiere = $_POST['nom_matiere'];
     $coefficient = $_POST['coefficient'];

     // Préparation d’une requête SQL pour vérifier si le nom de la classe existe déjà
     $sql_nom_matiere = "SELECT nom_matiere FROM matieres WHERE nom_matiere = ?";
     $stmt_nom_matiere = $pdo->prepare($sql_nom_matiere);
     $stmt_nom_matiere->execute([$nom_matiere]);

     // Si aucune classe avec ce nom n'existe, on procède à l'insertion
     if ( $stmt_nom_matiere->rowCount() == 0 ) {
        // Préparation de la requête d'insertion
        $sql = "INSERT INTO matieres (nom_matiere, coefficient)
        VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);

        // Exécution de la requête avec les données du formulaire
        $stmt->execute([
                $nom_matiere,
                $coefficient
        ]);

        // Affichage d’un message de succès

         $msg = "Matière ajoutée avec succès ! ";
         header("Location: ../../classes/add.php?msg=success&text=" .urlencode($msg));
     } else {

         $msg = "Le nom de la Matière existe ";
         header("Location: ../../matieres/add.php?msg=eror&text=" .urlencode($msg));
     }
}
