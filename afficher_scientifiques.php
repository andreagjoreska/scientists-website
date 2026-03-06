<?php 
// Inclusion de la connexion à la base de données
require_once 'includes/db_connect.php';

// Connexion à la base de données
$connexion = connecter();

// Initialisation de la zone principale pour l'affichage
$zonePrincipale = '<h1>Liste des scientifiques</h1>';
$zonePrincipale .= "<a href='index.php?action=saisir' class='btn-add'>Ajouter un(e) scientifique</a>";

// Récupération des valeurs du formulaire pour filtrer les résultats
$nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
$domaine = isset($_POST['domaine']) ? trim($_POST['domaine']) : '';
$alive = isset($_POST['alive']) ? $_POST['alive'] : null;
$max_id = isset($_POST['max_id']) ? (int)$_POST['max_id'] : null;
$pays = isset($_POST['pays']) ? trim($_POST['pays']) : '';
$sort = isset($_POST['sort']) ? $_POST['sort'] : '';

// Formulaire de filtrage des scientifiques
$zonePrincipale .= '
    <form method="POST" action="index.php?action=afficher">
        <fieldset class="filtrage-fieldset">
            <legend>Filtrage</legend>
            <div class="filtrage-group">
                <div class="form-group">
                    <label for="nom">Filtrer selon le nom:</label>
                    <input type="text" id="nom" name="nom" value="' . htmlspecialchars($nom) . '" placeholder="Nom du scientifique">
                </div>
                <div class="form-group">
                    <label for="domaine">Filtrer selon le domaine de recherche:</label>
                    <input type="text" id="domaine" name="domaine" value="' . htmlspecialchars($domaine) . '" placeholder="Domaine">
                </div>
                <div class="form-group">
                    <label for="pays">Filtrer selon le pays / lieu de naissance:</label>
                    <input type="text" id="pays" name="pays" value="' . htmlspecialchars($pays) . '" placeholder="Pays">
                </div>
                <div class="form-group">
                    <label for="alive">Scientifique vivant:</label>
                    <select name="alive" id="alive">
                        <option value="">--Tous--</option>
                        <option value="1" ' . ($alive === '1' ? 'selected' : '') . '>Oui</option>
                        <option value="0" ' . ($alive === '0' ? 'selected' : '') . '>Non</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="max_id">Filtrer selon l\'ID (jusqu\'à):</label>
                    <input type="number" id="max_id" name="max_id" value="' . htmlspecialchars($max_id) . '" placeholder="ID maximum">
                </div>
            </div>
        </fieldset>
        <div class="form-group">
            <label for="sort">Trier par:</label>
            <select name="sort" id="sort">
                <option value="">--Aucun--</option>
                <option value="name_asc" ' . ($sort === 'name_asc' ? 'selected' : '') . '>Nom (A–Z)</option>
                <option value="birth_asc" ' . ($sort === 'birth_asc' ? 'selected' : '') . '>Date de naissance (croissante)</option>
                <option value="death_asc" ' . ($sort === 'death_asc' ? 'selected' : '') . '>Date de décès (croissante)</option>
                <option value="id_desc" ' . ($sort === 'id_desc' ? 'selected' : '') . '>ID décroissant</option>
            </select>
        </div>
        <div class="form-group">
            <input type="submit" value="Filtrer">
        </div>
    </form>
';

// Récupération de l'ID passé par URL pour afficher les détails d'un scientifique spécifique
$id = isset($_GET['id']) ? trim($_GET['id']) : null;

// Vérification de la connexion à la base de données
if (!$connexion) {
    $zonePrincipale .= '<p>Erreur de connexion à la base de données.</p>';
} else {
    try {
        // Construction de la requête pour récupérer les scientifiques selon les filtres appliqués
        $requete = "SELECT * FROM Scientifique WHERE 1=1";

        // Ajout des conditions de filtrage à la requête
        if ($nom) $requete .= " AND LOWER(nom) LIKE :nom";
        if ($domaine) $requete .= " AND LOWER(domaine_de_recherche) LIKE :domaine";
        if ($pays) $requete .= " AND LOWER(lieu_de_naissance) LIKE :pays";
        if ($alive !== null && $alive !== '') {
            $requete .= $alive == '1' ? " AND date_deces IS NULL" : " AND date_deces IS NOT NULL";
        }
        if ($max_id) $requete .= " AND id_s <= :max_id";

        // Ajout de la condition de tri selon la sélection de l'utilisateur
        switch ($sort) {
            case "name_asc": $requete .= " ORDER BY nom ASC"; break;
            case "birth_asc": $requete .= " ORDER BY date_naissance ASC"; break;
            case "death_asc": $requete .= " ORDER BY date_deces ASC"; break;
            case "id_desc": $requete .= " ORDER BY id_s DESC"; break;
            default: $requete .= " ORDER BY id_s ASC";
        }

        // Préparation de la requête SQL
        $stmt = $connexion->prepare($requete);

        // Lier les paramètres si des valeurs ont été fournies
        if ($nom) $stmt->bindValue(":nom", "%" . strtolower($nom) . "%");
        if ($domaine) $stmt->bindValue(":domaine", "%" . strtolower($domaine) . "%");
        if ($pays) $stmt->bindValue(":pays", "%" . strtolower($pays) . "%");
        if ($max_id) $stmt->bindValue(":max_id", $max_id, PDO::PARAM_INT);

        // Exécution de la requête et récupération des résultats
        $stmt->execute();
        $result = $stmt->fetchAll();

        // Construction du tableau des scientifiques
        $zonePrincipale .= "<table class='scientific-table'>";
        $zonePrincipale .= "<tr><th>ID</th><th>Nom</th><th>Naissance</th><th>Domaine</th><th>Actions</th></tr>";

        // Boucle pour afficher les scientifiques récupérés
        foreach ($result as $scientifique) {
            $zonePrincipale .= "<tr>";
            $zonePrincipale .= "<td>" . htmlspecialchars($scientifique["id_s"]) . "</td>";
            $zonePrincipale .= "<td>" . htmlspecialchars($scientifique["nom"]) . "</td>";
            $zonePrincipale .= "<td>" . htmlspecialchars($scientifique["date_naissance"]) . "</td>";
            $zonePrincipale .= "<td>" . htmlspecialchars($scientifique["domaine_de_recherche"]) . "</td>";
            // Ajout des actions pour chaque scientifique
            $zonePrincipale .= "<td>
                <a href='index.php?action=afficher&id=" . $scientifique["id_s"] . "'><img src='images/view.png' alt='Voir'></a> |
                <a href='index.php?action=modifier&id=" . $scientifique["id_s"] . "' class='emoji'>✏️</a> |
                <a href='index.php?action=confirmer_suppression&id=" . $scientifique["id_s"] . "' class='emoji'>❌</a>
            </td>";
            $zonePrincipale .= "</tr>";
        }

        $zonePrincipale .= "</table>";
    } catch (Exception $e) {
        // En cas d'erreur lors de la récupération des scientifiques
        $zonePrincipale .= "<p>Erreur lors de la récupération des scientifiques : " . htmlspecialchars($e->getMessage()) . "</p>";
    }

    // Affichage des détails du scientifique si un ID est passé en paramètre
    if ($id !== null) {
        try {
            // Requête pour récupérer les informations détaillées du scientifique
            $requete = "SELECT * FROM Scientifique WHERE id_s = :id";
            $stmt = $connexion->prepare($requete);
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch();

            if ($result) {
                $zonePrincipale = "";
                $zonePrincipale .= "<div class='scientist-detail-container'>";
                $zonePrincipale .= "<div class='scientist-header'>";
                $zonePrincipale .= "<h1>" . htmlspecialchars($result['nom']) . "</h1>";
                $zonePrincipale .= "<div class='scientist-image'>";
                // Affichage de l'image du scientifique si disponible
                if($result['chemin_image']){
                    $zonePrincipale .= "<img src='" . htmlspecialchars($result['chemin_image']) . "' alt='Image de scientifique pas disponible' width='400' height='500'>";}
                $zonePrincipale .= "</div></div>";

                $zonePrincipale .= "<div class='scientist-info'>";
                $zonePrincipale .= "<p><strong>Naissance:</strong> " . htmlspecialchars($result['date_naissance']) . " à " . htmlspecialchars($result['lieu_de_naissance']) . "</p>";

                // Affichage de la date de décès si elle est disponible
                if (!empty($result['date_deces'])) {
                    $zonePrincipale .= "<p><strong>Décès:</strong> " . htmlspecialchars($result['date_deces']) . "</p>";
                }

                $zonePrincipale .= "<p><strong>Domaine de recherche:</strong> " . htmlspecialchars($result['domaine_de_recherche']) . "</p>";
                $zonePrincipale .= "<p><strong>Contribution principale:</strong> " . htmlspecialchars($result['contribution_principale']) . "</p>";
                $zonePrincipale .= "</div></div>";
            }
        } catch (Exception $e) {
            // En cas d'erreur lors de la récupération du scientifique spécifique
            $zonePrincipale .= "<p>Erreur lors de la récupération du scientifique sélectionné : " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
}
?>

