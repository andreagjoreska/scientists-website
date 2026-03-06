<?php
// Inclusion des fichiers nécessaires pour la connexion à la base de données et la gestion des scientifiques
require_once 'includes/db_connect.php';
require_once 'classes/Scientifique.php';

// Connexion à la base de données
$connexion = connecter();
$zonePrincipale = "";

// Vérification si la requête est de type POST et qu'un 'id' est passé en paramètre GET
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
    // Récupération de l'id du scientifique à modifier
    $id = intval($_GET['id']);

    // Récupération des données envoyées par le formulaire
    $nom = $_POST['nom'];
    $dateN = $_POST['dateN'];
    $dateD = $_POST['dateD'] ?: null; // La date de décès est optionnelle
    $lieu = $_POST['lieu'];
    $contr = $_POST['contribution'];
    $domaine = $_POST['domaine'];
    $image = $_POST['image'] ?: null; // L'image est optionnelle

    // Création d'un objet Scientifique avec les nouvelles données
    $scientifique = new Scientifique($id, $nom, $dateN, $dateD, $domaine, $contr, $image, $lieu);

    // Tentative de modification des données du scientifique dans la base de données
    if ($scientifique->modifier($nom, $dateN, $dateD, $domaine, $contr, $image, $lieu)) {
        // Si la modification est réussie, on affiche un message de succès
        $zonePrincipale .= "<p class='success-message'>Le scientifique <strong>{$scientifique->getNom()}</strong> a été modifié avec succès !</p>";
    } else {
        // Si une erreur survient lors de la modification, on affiche un message d'erreur
        $zonePrincipale .= "<p class='error-message'>Erreur lors de la modification du scientifique.</p>";
    }
} else {
    // Si la requête n'est pas valide, on affiche un message d'erreur
    $zonePrincipale .= "<p class='error-message'>Requête invalide.</p>";
}

// Inclusion du squelette pour l'affichage général du site
include('squelette.php');
?>

