<?php
// Inclusion des fichiers nécessaires pour la gestion des scientifiques et des fonctions utilitaires
require_once 'classes/Scientifique.php'; 
require_once 'includes/functions.php'; 

// Récupération de l'action à partir de l'URL (paramètre GET 'action')
$action = key_exists('action', $_GET) ? trim($_GET['action']) : null;

// Selon l'action demandée, on inclut le fichier correspondant
switch ($action) {
    case "afficher":
        // Affichage de la liste des scientifiques
        include("afficher_scientifiques.php");
        break;

    case "confirmer_suppression":
        // Confirmation de la suppression d'un scientifique
        include('confirmer_suppression.php');
        break;
        
    case "update":
        // Mise à jour des informations d'un scientifique
        include('effectuer_modification.php');
        break;

    case "saisir": 
        // Formulaire d'ajout d'un scientifique
        include('ajouter_scientifique.php');
        break;
        
    case "modifier":
        // Formulaire de modification des informations d'un scientifique
        include('modifier_scientifique.php');
        break;
        
    case "supprimer": 
        // Suppression d'un scientifique
        include('supprimer_scientifique.php');
        break;
        
	case "aPropos":
		// Affichage de la page "À propos"
		include('aPropos.php');
		break;
		
    default:
        // Page d'accueil par défaut
        include('accueil.php');
        break;
}

// Inclusion du squelette pour l'affichage général du site
include('squelette.php');

?>

