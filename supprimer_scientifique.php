<?php
// Inclusion des fichiers nécessaires
require_once 'includes/db_connect.php';
require_once 'classes/Scientifique.php';

// Connexion à la base de données
$connexion = connecter();
$zonePrincipale = "";

// Récupération de l'id depuis la requête POST
$id = isset($_POST['id']) ? trim($_POST['id']) : null;

// Vérification que l'id est fourni
if(!$id) {
    // Si l'id n'est pas fourni, afficher un message d'erreur
    $zonePrincipale = "<p class='error-message'>Vous devez fournir un identifiant dans l'URL.</p>";
} else {
    try {
        // Préparation de la requête SQL pour récupérer les données du scientifique
        $requete = "SELECT * FROM Scientifique WHERE id_s = :id";
        $stmt = $connexion->prepare($requete);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        // Récupération du résultat de la requête
        $result = $stmt->fetchAll();

        // Si aucun scientifique n'est trouvé, afficher un message d'erreur
        if (empty($result)) {
            $zonePrincipale = "<p class='error-message'>Aucun scientifique trouvé pour cet identifiant.</p>";
        } else {
            // Si un scientifique est trouvé, on crée un objet Scientifique
            $scientifique = new Scientifique(
                $id, 
                $result[0]['nom'], 
                $result[0]['date_naissance'], 
                $result[0]['date_deces'], 
                $result[0]['domaine_de_recherche'], 
                $result[0]['contribution_principale'], 
                $result[0]['chemin_image'], 
                $result[0]['lieu_de_naissance']
            );

            // Tentative de suppression du scientifique
            if ($scientifique->supprimer()) {
                $zonePrincipale = "<p class='success-message'>Le scientifique avec comme clé principale {$id} a été supprimé avec succès.</p>";
            } else {
                // Si l'opération échoue, afficher un message d'erreur
                $zonePrincipale = "<p class='error-message'>Il y a eu une erreur lors de la suppression du scientifique.</p>";
            }
        }
    } catch (Exception $e) {
        // Gestion des erreurs éventuelles
        $zonePrincipale = "<p class='error-message'>Une erreur s'est produite : " . $e->getMessage() . "</p>";
    }
}

// Inclusion du squelette (structure de la page)
include('squelette.php');
?>

