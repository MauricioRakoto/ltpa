<?php
// Inclusion du fichier de connexion à la base de données
require_once "../database.php";

// Vérifie si le formulaire a été soumis
if (isset($_POST['enregistrer'])) {
     // Récupération des données envoyées par le formulaire via la méthode POST
     $nom_classe = $_POST['nom_classe'];
     $niveau = $_POST['niveau'];
     $annee_debut = $_POST['annee_debut'];
     $annee_fin = $_POST['annee_fin'];
     $salle = $_POST['salle'];

     // Préparation d’une requête SQL pour vérifier si le nom de la classe existe déjà
     $sql_nom_classe = "SELECT nom_classe FROM classes WHERE nom_classe = ?";
     $stmt_nom_classe = $pdo->prepare($sql_nom_classe);
     $stmt_nom_classe->execute([$nom_classe]);

     // Si aucune classe avec ce nom n'existe, on procède à l'insertion
     if ( $stmt_nom_classe->rowCount() == 0 ) {
        // Préparation de la requête d'insertion
        $sql = "INSERT INTO classes (nom_classe, niveau, annee_debut, annee_fin, salle)
        VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        // Exécution de la requête avec les données du formulaire
        $stmt->execute([$nom_classe, $niveau, $annee_debut, $annee_fin, $salle]);

        // Affichage d’un message de succès

         $msg = "Classe ajoutée avec succès !";
         header("Location: ../../classes/add.php?msg=success&text=" .urlencode($msg));
         exit();
     } else {
        // Si le nom de la classe existe déjà, on affiche un message d'erreur


         $msg = "Le nom de la classe existe ";
         header("Location: ../../classes/add.php?msg=eror&text=" .urlencode($msg));
         exit();
     }
}
