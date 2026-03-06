<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Définition du charset UTF-8 pour la prise en charge des caractères spéciaux -->
    <meta charset="UTF-8">
    
    <!-- Adaptation de la page à la largeur de l'écran du dispositif -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Titre de la page affiché dans l'onglet du navigateur -->
    <title>Site des Scientifiques</title>
    
    <!-- Lien vers la feuille de style personnalisée -->
    <link rel="stylesheet" href="style/css/custom.css"> 
</head>
<body>

    <!-- Inclusion du squelette (header) du site -->
    <?php include('includes/header.php'); ?>

    <!-- Zone principale du contenu, générée dynamiquement avec PHP -->
    <div class="content">
        <?php echo $zonePrincipale; ?>
    </div>

    <!-- Inclusion du pied de page (footer) du site -->
    <?php include('includes/footer.php'); ?>

</body>
</html>

