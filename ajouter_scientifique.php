<?php

// Inclusion du fichier contenant la classe Scientifique pour pouvoir l'utiliser
require_once 'classes/Scientifique.php';

// Initialisation des variables utilisées pour stocker les valeurs du formulaire
$cible = 'saisir'; 
$id = null;
$nom = '';
$dateN = '';
$dateD = '';
$lieu = '';
$domaine = '';
$contr = '';
$image = '';
$zonePrincipale = '';

// Vérification si les données du formulaire sont envoyées via POST
if (!isset($_POST["nom"]) || !isset($_POST["dateN"])) {
    // Si le formulaire n'est pas soumis, on inclut la page de formulaire vide
    include("formulaireScientifique.html");
    $zonePrincipale = $corps;
} else {
    // Sinon, on récupère les valeurs soumises dans le formulaire
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : null;
    $dateN = isset($_POST['dateN']) ? trim($_POST['dateN']) : null;
    $dateD = isset($_POST['dateD']) ? trim($_POST['dateD']) : null;
    if ($dateD === '') $dateD = null;

    $lieu = isset($_POST['lieu']) ? trim($_POST['lieu']) : null;
    $domaine = isset($_POST['domaine']) ? trim($_POST['domaine']) : null;
    $contr = isset($_POST['contr']) ? trim($_POST['contr']) : null;

    // Initialisation d'un tableau d'erreurs
    $erreur = [];

    // Vérification que le nom est non vide et ne commence pas par un chiffre
    if (empty($nom)) {
        $erreur["nom"] = "Il manque un nom";
    } elseif (preg_match('/^[0-9]/', $nom)) {
        $erreur["nom"] = "Le nom ne doit pas commencer par un chiffre";
    }

    // Vérification que la date de naissance est valide
    if (empty($dateN)) {
        $erreur["dateN"] = "Il manque une date de naissance";
    } elseif (!validateDate($dateN)) {
        $erreur["dateN"] = "La date de naissance doit être au format DD-MM-YYYY";
    } elseif (!estDateValide($dateN)) {
        $erreur["dateN"] = "La date de naissance n'est pas une date valide";
    }

    // Si une date de décès est spécifiée, vérification de sa validité
    if (!empty($dateD)) {
        if (!validateDate($dateD)) {
            $erreur["dateD"] = "La date de décès doit être au format DD-MM-YYYY";
        } elseif (!estDateValide($dateD)) {
            $erreur["dateD"] = "La date de décès n'est pas une date valide";
        } elseif (strtotime(convertDateFormat($dateD)) <= strtotime(convertDateFormat($dateN))) {
            $erreur["dateD"] = "La date de décès doit être postérieure à la date de naissance.";
        }
    }

    // Vérification que le lieu de naissance n'est pas vide et qu'il ne contient pas de chiffres
    if (empty($lieu)) {
        $erreur["lieu"] = "Il manque un lieu de naissance";
    } elseif (preg_match('/^\d+$/', $lieu)) {
        $erreur["lieu"] = "Le lieu de naissance ne peut pas être un nombre";
    }

    // Vérification de la contribution principale
    if (empty($contr)) {
        $erreur["contribution"] = "Il manque une contribution principale";
    }

    // Vérification du domaine de recherche
    if (empty($domaine)) {
        $erreur["domaine"] = "Il manque un domaine de recherche";
    }

    // Si un fichier image est envoyé, on le traite
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = 'style/imgs/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true); // Création du répertoire d'upload si nécessaire
        }
        $imageName = basename($_FILES['image']['name']);
        $imagePath = $uploadDir . $imageName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
            $image = $imagePath;
        } else {
            $erreur["image"] = "Erreur lors du téléchargement de l'image.";
        }
    }

    // Si aucune erreur n'est trouvée, on procède à l'insertion dans la base de données
    if (count(array_filter($erreur)) === 0) {
        try {
            $dateN = convertDateFormat($dateN); // Conversion de la date de naissance au bon format
            $dateD = $dateD ? convertDateFormat($dateD) : null; // Conversion de la date de décès au bon format si elle est présente

            // Création d'un objet scientifique avec les données validées
            $scientifique = new Scientifique();
            $scientifique->setNom($nom);
            $scientifique->setDateNaissance($dateN);
            $scientifique->setDateDeces($dateD);
            $scientifique->setLieuNaissance($lieu);
            $scientifique->setContributionPrincipale($contr);
            $scientifique->setCheminImage($image);
            $scientifique->setDomaineRecherche($domaine);

            // Insertion dans la base de données
            if ($scientifique->inserer_scientifique()) {
                $idP = $scientifique->getID();
                $corps = "<p class='success-message'>Insertion de : " . htmlspecialchars($nom) . " né le " . htmlspecialchars($dateN) . " avec comme clé principale " . $idP . "</p>";
            } else {
                $corps = "<p class='error'>Erreur lors de l'insertion du scientifique.</p>";
                include("formulaireScientifique.html");
            }
        } catch (Exception $e) {
            // En cas d'exception, on affiche un message d'erreur
            $corps = "<p class='error'>Exception : " . htmlspecialchars($e->getMessage()) . "</p>";
            include("formulaireScientifique.html");
        }

        // On met à jour la zone principale avec le résultat de l'insertion
        $zonePrincipale = $corps;
    } else {
        // En cas d'erreur, on réaffiche le formulaire avec les messages d'erreur
        include('formulaireScientifique.html');

        foreach ($erreur as $cle => $valeur) {
            if ($valeur) {
                $zonePrincipale .= "<p class='error'>Erreur dans le champ {$cle} : {$valeur}</p>";
            }
        }

        // Ajout du corps au message final
        $zonePrincipale .= $corps;
    }
}
?>

