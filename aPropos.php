<?php
// Initialisation de la variable $zonePrincipale qui contient le contenu HTML de la section "À propos du projet".
$zonePrincipale = "
<main>
    <h1>À propos du projet</h1>

    <h2>Informations personnelles</h2>
    <p><strong>Numéro étudiant :</strong> 22310619</p>
    <p><strong>Nom :</strong> Gjoreska</p>
    <p><strong>Prénom :</strong> Andrea</p>
    <p><strong>Groupe de TP :</strong> 4A</p>

    <h2>Présentation du mini-site</h2>
    <p>Ce site a été réalisé dans le cadre du module TW3 – Programmation en PHP. Il s'agit d'un mini-site SCRUD permettant de gérer une liste de scientifiques célèbres, avec une base de données MySQL en arrière-plan.</p>

    <h2>Fonctionnalités principales réalisées</h2>
    <ul>
        <li>Création d'une base de données et d'une table <em>scientifiques</em> sur le serveur du département.</li>
        <li>Affichage de la liste complète des scientifiques enregistrés.</li>
        <li>Affichage individuel de chaque scientifique sur une page dédiée.</li>
        <li>Ajout d’un nouveau scientifique via un formulaire sécurisé.</li>
        <li>Modification des informations d’un scientifique avec un système de confirmation.</li>
        <li>Suppression d’un scientifique avec vérification.</li>
        <li>Utilisation de classes PHP pour manipuler les objets (scientifiques).</li>
    </ul>

    <h2>Compléments réalisés</h2>
    <ul>
        <li>Ajout des champs de recherche pour filtrer les scientifiques.</li>
        <li>Mise en place d’un tri dynamique (ordre alphabétique, ou par date de naissance/décès).</li>
        <li>Possibilité d’uploader une image pour illustrer chaque scientifique.</li>
        <li>Conservation des données saisies en cas d’erreur dans les formulaires.</li>
        <li>Affichage d’une page de confirmation avant modification définitive des données.</li>
    </ul>

    <h2>Autres informations utiles</h2>
	<p>Le site suit une architecture simple, conforme aux principes abordés en cours : chaque fonctionnalité est clairement séparée dans des fichiers distincts afin de garantir la clarté du code et sa maintenance facile. L'organisation du projet permet de retrouver rapidement les différentes parties (affichage, traitement, base de données, etc.).</p>

</main>
";

?>

