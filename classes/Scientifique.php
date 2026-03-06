<?php
// Inclusion de la connexion à la base de données
require_once 'includes/db_connect.php';

class Scientifique {
    // Déclaration des propriétés de la classe
    private int $id_s;
    private string $nom;
    private string $date_naissance; 
    private ?string $date_deces;
    private string $domaine_de_recherche;
    private string $contribution_principale;
    private ?string $chemin_image;
    private string $lieu_de_naissance;
    
    // Constructeur pour initialiser les propriétés de l'objet
    function __construct(int $id=-1, string $nom='', string $date_n='', ?string $date_d=null, string $domaine='', string $contribution='', ?string $image=null, string $lieu=''){
        $this->id_s = $id;
        $this->nom = $nom;
        $this->date_naissance = $date_n; 
        $this->date_deces = $date_d;
        $this->domaine_de_recherche = $domaine;
        $this->contribution_principale = $contribution;
        $this->chemin_image = $image;
        $this->lieu_de_naissance = $lieu;
    }
    
    // Getter et Setter pour chaque propriété
    public function getID() : int{
        return $this->id_s;
    }
    
    public function setID(int $id) : void{
        $this->id_s = $id;
    }
    
    public function getNom() : string{
        return $this->nom;
    }
    
    public function setNom(string $nom) : void{
        $this->nom = $nom;
    }
    
    public function getDateNaissance() : string{
        return $this->date_naissance;
    }
    
    public function setDateNaissance(string $date_naissance) : void{
        $this->date_naissance = $date_naissance;
    }
    
    public function getDateDeces() : ?string{
        return $this->date_deces;
    }
    
    public function setDateDeces(?string $date_deces) : void{
        $this->date_deces = $date_deces;
    }
    
    public function getDomaineRecherche() : string{
        return $this->domaine_de_recherche;
    }
    
    public function setDomaineRecherche(string $domaine_de_recherche ) : void{
        $this->domaine_de_recherche  = $domaine_de_recherche ;
    }
    
    public function getContributionPrincipale() : string{
        return $this->contribution_principale;
    }
    
    public function setContributionPrincipale(string $contribution_principale) : void{
        $this->contribution_principale = $contribution_principale;
    }
    
    public function getCheminImage() : ?string{
        return $this->chemin_image;
    }
    
    public function setCheminImage(?string $chemin_image) : void{
        $this->chemin_image = $chemin_image;
    }
    
    public function getLieuNaissance() : string{
        return $this->lieu_de_naissance;
    }
    
    public function setLieuNaissance(string $lieu_de_naissance) : void{
        $this->lieu_de_naissance = $lieu_de_naissance;
    }
    
    // Méthode pour supprimer un scientifique de la base de données
    public function supprimer() : bool{
        // Connexion à la base de données
        $connection = connecter();
        if ($connection === null) {
            return false; 
        }
        try {
            // Requête SQL pour supprimer un scientifique
            $requete = "DELETE FROM Scientifique WHERE id_s=:id_s";
            $stmt = $connection->prepare($requete);
            $stmt->bindParam(':id_s', $this->id_s, PDO::PARAM_INT);
            $stmt->execute();
            $connection = null;
            return true;
        } catch (PDOException $e) {
            // Gestion des erreurs
            echo "Erreur lors de la suppression des données : ", $e->getMessage();
            return false;
        }
    }
    
    // Méthode pour modifier les informations d'un scientifique
    public function modifier(string $nom, string $date_n, ?string $date_d, string $domaine, string $contribution, ?string $image, string $lieu) : bool{
        // Connexion à la base de données
        $connection = connecter();
        if ($connection === null) {
            return false; 
        }
        try {
            // Requête SQL pour mettre à jour un scientifique
            $requete = "UPDATE Scientifique SET id_s=:id_s, nom=:nom, date_naissance=:date_n, date_deces=:date_d, domaine_de_recherche=:domaine, contribution_principale=:contribution, chemin_image=:image, lieu_de_naissance=:lieu WHERE id_s=:id_s";
            $stmt = $connection->prepare($requete);
            $stmt->bindParam(':id_s', $this->id_s, PDO::PARAM_INT);
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':date_n', $date_n);
            $stmt->bindParam(':domaine', $domaine);
            $stmt->bindParam(':date_d', $date_d);
            $stmt->bindParam(':contribution', $contribution);
            $stmt->bindParam(':image', $image);
            $stmt->bindParam(':lieu', $lieu);
            $stmt->execute();
            $connection = null;
            return true;
        } catch (PDOException $e) {
            // Gestion des erreurs
            echo "Erreur lors de la modification des données : ", $e->getMessage();
            return false;
        }
    }
    
    // Méthode pour insérer un nouveau scientifique dans la base de données
    public function inserer_scientifique(){
        // Connexion à la base de données
        $connexion = connecter();
        if ($connexion === null) {
            return false; 
        }
        // Requête SQL pour insérer un scientifique
        $requete = "INSERT INTO Scientifique (nom, date_naissance, date_deces, domaine_de_recherche, contribution_principale, chemin_image, lieu_de_naissance) VALUES (:nom, :dateN, :dateD, :domaine, :contribution, :image, :lieu)";
        try {
            $stmt = $connexion->prepare($requete);
            $stmt->bindValue(':nom', $this->nom);
            $stmt->bindValue(':dateN', $this->date_naissance);
            $stmt->bindValue(':dateD', $this->date_deces);
            $stmt->bindValue(':lieu', $this->lieu_de_naissance);
            $stmt->bindValue(':domaine', $this->domaine_de_recherche);
            $stmt->bindValue(':image', $this->chemin_image);
            $stmt->bindValue(':contribution', $this->contribution_principale);
            $stmt->execute();
            // Récupération du dernier ID inséré
            $this->id_s = $connexion->lastInsertId();
            $connexion = null;
            return true;
        } catch (PDOException $e) {
            // Gestion des erreurs
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
}
?>

