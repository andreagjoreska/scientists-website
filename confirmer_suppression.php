<?php
// Inclusion des fichiers nécessaires pour la connexion à la base de données et la gestion des scientifiques
require_once 'includes/db_connect.php';
require_once 'classes/Scientifique.php';

// Connexion à la base de données
$connection = connecter();

// Récupération de l'ID du scientifique à supprimer à partir de l'URL (paramètre GET 'id')
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Préparation de la requête SQL pour récupérer le scientifique avec l'ID correspondant
$stmt = $connection->prepare("SELECT * FROM Scientifique WHERE id_s = :id");
$stmt->bindValue(":id", $id, PDO::PARAM_INT);
$stmt->execute();

// Récupération des données du scientifique
$scientifique = $stmt->fetch();

// Construction du contenu de la zone principale avec un formulaire de confirmation de suppression
$zonePrincipale = "
    <h2>Confirmation de suppression</h2>
    <p>Êtes-vous sûr de vouloir supprimer <strong>{$scientifique['nom']}</strong> ?</p>
    <form method='post' action='supprimer_scientifique.php'>
        <input type='hidden' name='id' value='{$scientifique['id_s']}'>
        <button type='submit'>Valider</button>
        <button type=\"button\" onclick=\"window.location.href='index.php?action=afficher'\">Retour</button>
    </form>
";

?>

