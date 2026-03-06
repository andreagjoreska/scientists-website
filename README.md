# Site des Scientifiques - Scientists Website

---

## 🇬🇧 English

### Overview
A dynamic web application for managing a database of famous scientists, built as a second-year university project at the University of Caen Normandy for the *Technologies Web 3* module. The app implements full **SCRUD** functionality (Search, Create, Read, Update, Delete) using PHP, MySQL, and PDO.

### Project Structure
```
├── index.php                      # Front controller - routes all actions
├── accueil.php                    # Home page content
├── afficher_scientifiques.php     # List & search scientists
├── ajouter_scientifique.php       # Add a scientist
├── modifier_scientifique.php      # Edit a scientist
├── effectuer_modification.php     # Apply modification after confirmation
├── confirmer_suppression.php      # Deletion confirmation page
├── supprimer_scientifique.php     # Delete a scientist
├── formulaireScientifique.html    # Shared add/edit form
├── squelette.php                  # Page layout template
├── aPropos.php                    # About page
├── classes/
│   └── Scientifique.php           # Scientist OOP class (insert, update, delete)
├── includes/
│   ├── db_connect.php             # PDO database connection
│   ├── functions.php              # Date validation & conversion utilities
│   ├── header.php                 # Shared navigation header
│   └── footer.php                 # Shared footer
├── style/
│   ├── css/custom.css             # Main stylesheet
│   └── imgs/                      # Scientist images
└── scientifiques.sql              # Database schema + sample data
```

### Technologies Used
- **PHP 8** - Server-side logic, routing via front controller pattern, OOP with a `Scientifique` class
- **MySQL** - Relational database with a `Scientifique` table
- **PDO** - Secure database access with prepared statements (protection against SQL injection)
- **HTML5 / CSS3** - Front-end structure and styling
- **SQL** - Schema definition and pre-loaded sample data (12 scientists)

### Features
- **List** all scientists in a sortable table (by name, birth date, death date, or ID)
- **Search/filter** by name, research field, country of birth, alive status, and maximum ID
- **Detailed view** for each scientist with photo, biography, and key contributions
- **Add** a new scientist via a validated form with image upload
- **Edit** an existing scientist with a confirmation step before saving
- **Delete** a scientist with a confirmation step before deletion
- **Form validation** - server-side checks for required fields, date format (DD-MM-YYYY), logical date ordering, and input sanitization using `htmlspecialchars`
- **Preserved form data** on validation errors so the user doesn't lose their input
- **Image upload** support with automatic directory creation
- **OOP architecture** - all database operations encapsulated in the `Scientifique` class
- **Front controller pattern** - all requests routed through `index.php` via `?action=`

### Database
The `scientifiques.sql` file contains the full schema and 12 pre-loaded scientists including Alan Turing, Marie Curie, Ada Lovelace, Albert Einstein, and Tim Berners-Lee. Import it into your MySQL server to get started.

### Prerequisites & Setup
This is a **dynamic server-side project** - it requires a PHP + MySQL server to run. It cannot be opened directly in a browser like a static HTML site.

1. Import `scientifiques.sql` into your MySQL database
2. Create a `private/config.php` file outside the web root with your database credentials:
```php
<?php
define('DB_HOST', 'mysql:host=localhost;dbname=');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```
3. Deploy on a PHP-enabled server and open `index.php`

### Author
Andrea Gjoreska - L2 student, University of Caen Normandy 
Course: Technologies Web 3 (TW3) - PHP Programming

---

## 🇫🇷 Français

### Présentation
Une application web dynamique pour gérer une base de données de scientifiques célèbres, réalisée dans le cadre du module *Technologies Web 3* en deuxième année à l'Université de Caen Normandie. L'application implémente les fonctionnalités **SCRUD** complètes (Search, Create, Read, Update, Delete) en PHP, MySQL et PDO.

### Structure du projet
```
├── index.php                      # Contrôleur frontal - gère toutes les actions
├── accueil.php                    # Contenu de la page d'accueil
├── afficher_scientifiques.php     # Liste et recherche de scientifiques
├── ajouter_scientifique.php       # Ajout d'un scientifique
├── modifier_scientifique.php      # Modification d'un scientifique
├── effectuer_modification.php     # Application de la modification après confirmation
├── confirmer_suppression.php      # Page de confirmation de suppression
├── supprimer_scientifique.php     # Suppression d'un scientifique
├── formulaireScientifique.html    # Formulaire partagé ajout/modification
├── squelette.php                  # Template de mise en page
├── aPropos.php                    # Page À propos
├── classes/
│   └── Scientifique.php           # Classe POO Scientifique (insertion, modification, suppression)
├── includes/
│   ├── db_connect.php             # Connexion PDO à la base de données
│   ├── functions.php              # Fonctions utilitaires (validation et conversion de dates)
│   ├── header.php                 # En-tête de navigation partagé
│   └── footer.php                 # Pied de page partagé
├── style/
│   ├── css/custom.css             # Feuille de style principale
│   └── imgs/                      # Photos des scientifiques
└── scientifiques.sql              # Schéma de la base de données + données d'exemple
```

### Technologies utilisées
- **PHP 8** - Logique serveur, routage via le patron contrôleur frontal, POO avec une classe `Scientifique`
- **MySQL** - Base de données relationnelle avec une table `Scientifique`
- **PDO** - Accès sécurisé à la base de données avec requêtes préparées (protection contre les injections SQL)
- **HTML5 / CSS3** - Structure et mise en page front-end
- **SQL** - Définition du schéma et données préchargées (12 scientifiques)

### Fonctionnalités
- **Affichage** de tous les scientifiques dans un tableau triable (par nom, date de naissance, date de décès ou ID)
- **Recherche/filtrage** par nom, domaine de recherche, pays de naissance, statut vivant/décédé et ID maximum
- **Fiche détaillée** pour chaque scientifique avec photo, biographie et contributions principales
- **Ajout** d'un nouveau scientifique via un formulaire validé avec upload d'image
- **Modification** d'un scientifique existant avec étape de confirmation avant enregistrement
- **Suppression** d'un scientifique avec étape de confirmation avant suppression
- **Validation des formulaires** - vérifications côté serveur : champs obligatoires, format de date (JJ-MM-AAAA), cohérence des dates, et assainissement des entrées via `htmlspecialchars`
- **Conservation des données saisies** en cas d'erreur de validation
- **Upload d'image** avec création automatique du répertoire
- **Architecture POO** - toutes les opérations base de données encapsulées dans la classe `Scientifique`
- **Patron contrôleur frontal** - toutes les requêtes routées via `index.php` avec `?action=`

### Base de données
Le fichier `scientifiques.sql` contient le schéma complet et 12 scientifiques préchargés : Alan Turing, Marie Curie, Ada Lovelace, Albert Einstein, Tim Berners-Lee, et d'autres. À importer dans votre serveur MySQL pour démarrer.

### Prérequis et installation
Ce projet est **dynamique côté serveur** - il nécessite un serveur PHP + MySQL pour fonctionner (ex. XAMPP, WAMP, ou un serveur universitaire). Il ne peut pas être ouvert directement dans un navigateur comme un site HTML statique.

1. Importer `scientifiques.sql` dans votre base de données MySQL
2. Créer un fichier `private/config.php` en dehors de la racine web avec vos identifiants :
```php
<?php
define('DB_HOST', 'mysql:host=localhost;dbname=');
define('DB_NAME', 'nom_de_votre_base');
define('DB_USER', 'votre_identifiant');
define('DB_PASS', 'votre_mot_de_passe');
```
3. Déployer sur un serveur compatible PHP et ouvrir `index.php`

### Auteure
Andrea Gjoreska - Étudiante de L2, Université de Caen Normandie 
Cours : Technologies Web 3 (TW3) - Programmation PHP
