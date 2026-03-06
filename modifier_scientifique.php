<?php
// Inclusion des fichiers nécessaires pour la connexion à la base de données, les fonctions et la gestion des scientifiques
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
require_once 'classes/Scientifique.php';

try {
    // Connexion à la base de données
    $connexion = connecter();
    $zonePrincipale = "";
    $cible = "modifier";

    // Récupération de l'id passé dans l'URL
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;

    // Vérification si un id est présent dans l'URL
    if (!$id) {
        $zonePrincipale .= 'Vous devez mettre un id dans l\'URL.';
    } else {
        // Récupération des données du scientifique avec l'id fourni
        $stmt = $connexion->prepare("SELECT * FROM Scientifique WHERE id_s = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();

        // Vérification si le scientifique existe dans la base de données
        if (!$result) {
            $zonePrincipale .= "<p>Aucun scientifique avec cet ID.</p>";
        } else {
            // Si la requête est de type POST et le formulaire de modification est soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider_modif'])) {
                // Récupération des valeurs soumises par le formulaire
                $nom = $_POST['nom'];
                $dateN = $_POST['dateN'];
                $dateD = $_POST['dateD'] ?: null;
                $lieu = $_POST['lieu'];
                $contr = $_POST['contr'];
                $domaine = $_POST['domaine'];

                // Tableau pour stocker les erreurs
                $erreur = [];

                // Validation des champs du formulaire
                if (empty($nom)) {
                    $erreur["nom"] = "Il manque un nom";
                } elseif (preg_match('/^[0-9]/', $nom)) {
                    $erreur["nom"] = "Le nom ne doit pas commencer par un chiffre";
                }

                if (empty($dateN)) {
                    $erreur["dateN"] = "Il manque une date de naissance";
                } elseif (!validateDate($dateN)) {
                    $erreur["dateN"] = "La date de naissance doit être au format DD-MM-YYYY";
                } elseif (!estDateValide($dateN)) {
                    $erreur["dateN"] = "La date de naissance n'est pas une date valide";
                }

                // Validation de la date de décès si elle est fournie
                if (!empty($dateD) && !validateDate($dateD)) {
                    $erreur["dateD"] = "La date de décès doit être au format DD-MM-YYYY (si elle est fournie)";
                } elseif (!empty($dateD) && !estDateValide($dateD)) {
                    $erreur["dateD"] = "La date de décès n'est pas une date valide";
                } elseif (!empty($dateD) && strtotime(convertDateFormat($dateD)) <= strtotime(convertDateFormat($dateN))) {
                    $erreur["dateD"] = "La date de décès doit être postérieure à la date de naissance.";
                }

                // Validation du lieu de naissance
                if (empty($lieu)) {
                    $erreur["lieu"] = "Il manque un lieu de naissance";
                } elseif (preg_match('/^\d+$/', $lieu)) {
                    $erreur["lieu"] = "Le lieu de naissance ne peut pas être un nombre";
                }

                // Validation de la contribution principale
                if (empty($contr)) {
                    $erreur["contribution"] = "Il manque une contribution principale";
                }

                // Validation du domaine de recherche
                if (empty($domaine)) {
                    $erreur["domaine"] = "Il manque un domaine de recherche";
                }

                // Gestion du téléchargement de l'image
                $image = null;
                if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
                    $uploadDir = 'style/imgs/';

                    // Création du dossier d'upload si nécessaire
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }

                    // Nom du fichier image et chemin d'upload
                    $imageName = basename($_FILES['image']['name']);
                    $imagePath = $uploadDir . $imageName;

                    // Déplacement du fichier téléchargé dans le dossier cible
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
                        $image = $imagePath;
                    } else {
                        $erreur["image"] = "Erreur lors du téléchargement de l'image.";
                    }
                }

                // Comptage du nombre d'erreurs
                $compteur_erreur = count($erreur);

                // Suppression des erreurs nulles
                foreach ($erreur as $cle => $valeur) {
                    if ($valeur == null) $compteur_erreur = $compteur_erreur - 1;
                }

                // Conversion de la date de décès si elle est présente
                if($dateD){
                    $dateD = convertDateFormat($dateD);
                }

                // Si aucune erreur, afficher la confirmation
                if ($compteur_erreur == 0) {
                    $zonePrincipale .= "
                        <h2>Confirmation de modification</h2>
                        <p>Êtes-vous sûr de vouloir modifier <strong>{$nom}</strong> ?</p>
                        <form method='post' action='effectuer_modification.php?id={$id}'>
                            <input type='hidden' name='nom' value='{$nom}'>
                            <input type='hidden' name='dateN' value='".convertDateFormat($dateN)."'>
                            <input type='hidden' name='dateD' value='{$dateD}'>
                            <input type='hidden' name='lieu' value='{$lieu}'>
                            <input type='hidden' name='contribution' value='{$contr}'>
                            <input type='hidden' name='domaine' value='{$domaine}'>
                            <input type='hidden' name='image' value='{$image}'>
                            <button type='submit'>Valider</button>
                            <button type=\"button\" onclick=\"window.location.href='index.php?action=afficher'\">Retour</button>
                        </form>
                    ";
                } else {
                    // Si des erreurs, afficher le formulaire à nouveau avec les messages d'erreur
                    $dateD = convertDateFormat($result['date_deces']);
                    
                    include('formulaireScientifique.html');

                    foreach ($erreur as $cle => $valeur) {
                        if ($valeur) {
                            $zonePrincipale .= "<p class='error'>Erreur dans le champ {$cle}: {$valeur}</p>";
                        }
                    }

                    $zonePrincipale .= $corps;
                }
            } else {
                // Si aucune soumission de formulaire, pré-remplir le formulaire avec les données actuelles du scientifique
                $nom = $result['nom'];
                $dateN = convertDateFormat($result['date_naissance']);
                if($result['date_deces']){
                    $dateD = convertDateFormat($result['date_deces']);
                } else {
                    $dateD = null;
                }
                $lieu = $result['lieu_de_naissance'];
                $contr = $result['contribution_principale'];
                $domaine = $result['domaine_de_recherche'];
                $image = $result['chemin_image'];
                
                include('formulaireScientifique.html'); 

                $zonePrincipale .= $corps;
            }
        }
    }
} catch (PDOException $e) {
    // Gestion des erreurs liées à la base de données
    $zonePrincipale .= "Erreur de base de données : " . $e->getMessage();
} catch (Exception $e) {
    // Gestion des erreurs générales
    $zonePrincipale .= "Une erreur est survenue : " . $e->getMessage();
}
?>

