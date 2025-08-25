<?php 

    // Inclusion du fichier de connexion à la base de données
    require "../back/database.php";

    // Démarrage de la session
    session_start();

    // Vérifie si un responsable est connecté, sinon redirige vers la page de connexion
    if (!isset($_SESSION['responsable_id'])) {
        header("Location: signin.php");
        exit();
    }

    // Récupération de l'ID de la classe depuis l'URL (GET)
    $id_classe = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    // Récupérer un compte
    $sql_compte = "SELECT image FROM responsable WHERE responsable_id = ?";
    $stmt_compte = $pdo->prepare($sql_compte);
    $stmt_compte->execute([$_SESSION['responsable_id']]);
    $comptes = $stmt_compte->fetchAll();

    // Requête pour récupérer les informations de la classe
    $sql_classes = "SELECT * FROM classes WHERE classe_id = ? ";
    $stmt_classes = $pdo->prepare($sql_classes);
    $stmt_classes->execute([$id_classe]);
    $classes = $stmt_classes->fetchAll();

    // Requête pour récupérer les élèves de la classe
    $sql_eleves = "SELECT eleve_id, numero, nom_eleve, prenom_eleve, sexe_eleve FROM eleves WHERE classe_id = ? ORDER BY eleve_id ASC";
    $stmt_eleves = $pdo->prepare($sql_eleves);
    $stmt_eleves->execute([$id_classe]);
    $eleves = $stmt_eleves->fetchAll();


   // Récupérer les heures d'absences par élève (somme des minutes / 60)
    $sql_absences = "SELECT eleve_id, SUM(minutes) AS total_minutes 
    FROM absences 
    WHERE classe_id = ?
    GROUP BY eleve_id";
    $stmt_absences = $pdo->prepare($sql_absences);
    $stmt_absences->execute([$id_classe]);
    $absences_data = $stmt_absences->fetchAll(PDO::FETCH_ASSOC);

    // Transformer les minutes en heures arrondies à 1 chiffre après la virgule
    $absences_par_heure = [];
    foreach ($absences_data as $row) {
    $absences_par_heure[$row['eleve_id']] = round($row['total_minutes'] / 60, 1);
    }

    // Encodage pour JS
    $absences_json = json_encode($absences_par_heure);

?>


<!DOCTYPE html>
<html lang="en">
<?php require '../includes/head.php' ?>
    <body>

        <?php require '../includes/navbar.php' ?>

        <div class="container-xxl position-relative d-flex p-0" style="margin-top: 100px;">

            <!-- Barre latérale avec les liens du menu -->
            <div class="sidebar" style="width: 200px; padding: 0 20px;">
            <nav class="navbar bg-light">
                <div class="navbar-nav w-100" style="margin-top: 25px">
                    <div class="nav-top">
                        <div class="nav-l">
                            <h3>Classe</h3>
                        </div>
                        <div class="nav-r">
                            <a class="df-jc-ac" href="./">X</a>
                        </div>
                    </div>
                    <ul>
                        <!-- Liens vers les différentes pages liées à la classe -->
                        <li>
                            <a href="./eleves.php?id=<?php echo $id_classe ?>" class="nav-link">Eleves</a>
                        </li>
                        <?php if ($_SESSION['compte'] == "Surveillant"):  ?>
                            <li>
                                <a href="./numbers.php?id=<?php echo $id_classe ?>" class="nav-link">Numéros</a>
                            </li>
                        <?php endif; ?>
                        <li>
                            <a href="./absences.php?id=<?php echo $id_classe ?>" class="nav-link">Absences</a>
                        </li>
                        <li>
                            <a href="./cours.php?id=<?php echo $id_classe ?>" class="nav-link">Cours</a>
                        </li>
                        <li>
                            <a href="./notes.php?id=<?php echo $id_classe ?>&s=1" class="nav-link">Notes</a>
                        </li>
                        <li>
                            <a href="./renvoyer.php?id=<?php echo $id_classe ?>" class="nav-link">Renvoyer</a>
                        </li>
                        <li>
                            <a href="./bulletins.php?id=<?php echo $id_classe ?>&s=1" class="nav-link">Bulletins</a>
                        </li>
                        <li>
                            <a href="./supprimer.php?id=<?php echo $id_classe ?>" class="nav-link active">Supprimer</a>
                        </li>
                    </ul>
                </div>
            </nav>
            </div>

            <div class="col-right">
            <?php if (count($classes) > 0):  ?>
                <div class="tp">
                    <div class="col-classe-l">
                        <?php foreach ( $classes as $classe ): ?>
                            <!-- Informations générales de la classe -->
                            <h1>Supprimer des Eleves dans la Classe <?php echo $classe['nom_classe'] ?></h1>
                            <h3>Année Scolaire: <?php echo $classe['annee_debut'] ?> - <?php echo $classe['annee_fin'] ?> </h3>
                            <h3>Salle: <?php echo $classe['salle'] ?></h3>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bd">
                    <?php if (count($eleves) > 0):  ?>
                        <form action="../back/eleves/deleteEleves.php?id=<?= $id_classe ?>" method="POST" class="d-block w-100 auto">
                            
                            <div class="form-top">
                                <button class="btn btn-primary" type="submit">
                                    <span style="color: blue; margin-right: 10px">0</span>
                                    Supprimer
                                </button>
                            </div>
                        
                            <table class="table table-hover" style="margin-top: 20px">
                                <thead>
                                            <tr>
                                                <th class="col"></th>
                                                <th class="col">#</th>
                                                <th class="col">Matricule</th>
                                                <th class="col">Nom & Prénom</th>
                                                <th class="col">Sexe</th>
                                                <th class="col"></th>
                                            </tr>
                                </thead>
                                <tbody>
                                            
                                            <?php foreach ( $eleves as $eleve ): ?>
                                                <tr>
                                                    <th>
                                                        <button type="button" class="select"></button>
                                                    </th>
                                                    <th><?= $eleve['numero'] ?: 0 ?></th>
                                                    <td><?= $eleve['eleve_id'] ?></td>
                                                    <td><?= $eleve['nom_eleve'] ?> <?= $eleve['prenom_eleve'] ?></td>
                                                    <td><?= $eleve['sexe_eleve'] ?></td>
                                                   
                                                </tr>
                                            
                                            <?php endforeach; ?>
                                        
                                </tbody>
                            </table>
                            
                        </form> 

                    <?php else: ?>
                        <h5>Aucun élève trouvé</h5>
                    <?php endif; ?>  
                </div>
                           
                            
            <?php else: ?>
                <!-- Message si aucune classe trouvée -->
                <h5>Aucun classe trouvé</h5>
            <?php endif; ?>
            </div>
        </div>


        <!-- Inclusion du JavaScript principal -->
        <script src="../assets/js/main.js"></script>

        <script>
            // Objet contenant les heures d'absence par élève
            const absencesParHeure = <?= $absences_json ?>;

            document.addEventListener("DOMContentLoaded", function () {
                const absencesCells = document.querySelectorAll('.absences-cell');

                absencesCells.forEach(cell => {
                    const eleveId = cell.getAttribute('data-eleve-id');
                    const heures = absencesParHeure[eleveId] || 0;
                    cell.textContent = heures + ' h';
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const selectButtons = document.querySelectorAll('button.select');
                const compteurSpan = document.querySelector('.form-top span');
                const form = document.querySelector('form');
                let selectedEleves = new Set(); // pour stocker les eleve_id sélectionnés

                console.log(selectedEleves)

                selectButtons.forEach(button => {
                    button.addEventListener('click', function () {
                        const row = button.closest('tr');
                        const eleveId = row.querySelector('td:nth-child(3)').textContent;
                    
                        if (button.classList.contains('active')) {
                            button.classList.remove('active');
                            selectedEleves.delete(eleveId);
                        } else {
                            button.classList.add('active');
                            selectedEleves.add(eleveId);
                        }
                    
                        // Mettre à jour le compteur
                        compteurSpan.textContent = selectedEleves.size;
                    });
                });

                // Avant la soumission du formulaire, ajouter les eleve_id sélectionnés en input hidden
                form.addEventListener('submit', function(e) {
                    // Supprimer les anciens inputs si existants
                    const oldInputs = form.querySelectorAll('input[name="eleves[]"]');
                    oldInputs.forEach(input => input.remove());
                
                    // Ajouter un input hidden pour chaque eleve_id sélectionné
                    selectedEleves.forEach(id => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'eleves[]';
                        input.value = id;
                        form.appendChild(input);
                    });
                
                    // Si aucun élève sélectionné, empêcher la soumission
                    if (selectedEleves.size === 0) {
                        e.preventDefault();
                        alert("Veuillez sélectionner au moins un élève à supprimer.");
                    }
                });
            });
        </script>



    </body>
</html>

