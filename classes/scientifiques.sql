DROP TABLE IF EXISTS `Scientifique`;

CREATE TABLE `Scientifique` (
    id_s INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    date_naissance DATE NOT NULL,
    date_deces DATE NULL,
    domaine_de_recherche VARCHAR(255) NOT NULL,
    contribution_principale TEXT NOT NULL,
    chemin_image VARCHAR(255) NULL,
    lieu_de_naissance VARCHAR(255) NOT NULL
);



INSERT INTO `Scientifique` (nom, date_naissance, date_deces, domaine_de_recherche, contribution_principale, chemin_image, lieu_de_naissance)
VALUES
('Alan Mathison Turing', '1912-06-23', '1954-06-07', 'Informatique théorique, Cryptographie', 'Créateur de la machine de Turing et pionnier en cryptographie, il a joué un rôle crucial dans le décryptage des messages secrets durant la Seconde Guerre mondiale.', 'style/imgs/turing.webp', 'Maida Vale, Londres, Royaume-Uni'),
('Sir Timothy John Berners-Lee', '1955-06-08', NULL, 'Informatique, Internet', 'Inventeur du World Wide Web (WWW) et du langage HTML, créateur du premier navigateur web et serveur web.', 'style/imgs/lee.jpeg', 'Londres, Royaume-Uni'),
('Grace Brewster Murray Hopper', '1906-12-09', '1992-01-01', 'Informatique', 'Développeuse du premier compilateur pour un langage de programmation et contributrice à la création du langage COBOL.', 'style/imgs/grace.jpeg', 'New York City, États-Unis'),
('Albert Einstein', '1879-03-14', '1955-04-18', 'Physique théorique', 'Théorie de la relativité, équation E=mc², prix Nobel de physique en 1921 pour l\'effet photoélectrique.', 'style/imgs/einstein.webp', 'Ulm, Royaume de Wurtemberg, Empire Allemand'),
('Nikola Tesla', '1856-07-10', '1943-01-07', 'Électricité, Ingénierie', 'Pionnier du courant alternatif, inventeur de la bobine Tesla, transformateur et contributions à la radio et à l\'électromagnétisme.', 'style/imgs/tesla.jpeg', 'Smiljan, Empire autrichien (aujourd\'hui Croatie)'),
('Marie Sklodowska-Curie', '1867-11-07', '1934-07-04', 'Physique, Chimie', 'Découverte de la radioactivité et des éléments radium et polonium, première femme à recevoir un prix Nobel.', 'style/imgs/sklodowska.jpg', 'Varsovie, Pologne'),
('Augusta Ada King, Comtesse de Lovelace', '1815-12-10', '1852-11-27', 'Mathématiques, Informatique', 'Première programmeuse informatique, créatrice du premier algorithme destiné à être exécuté par une machine.', 'style/imgs/lovelace.jpg', 'Londres, Royaume-Uni'),
('Rosalind Elsie Franklin', '1920-07-25', '1958-04-16', 'Biophysique', 'Recherche sur la structure de l\'ADN, contribuant à la découverte de la double hélice.', 'style/imgs/rosalinde.avif', 'Londres, Royaume-Uni'),
('Stephen William Hawking', '1942-01-08', '2018-03-14', 'Cosmologie, Physique théorique', 'Travaux sur les trous noirs, la relativité générale et la cosmologie quantique.', 'style/imgs/hawking.webp', 'Oxford, Royaume-Uni'),
('Louis Pasteur', '1822-12-27', '1895-09-28', 'Chimie, Microbiologie', 'Découverte du rôle des micro-organismes dans les maladies, développement des vaccins et de la pasteurisation.', 'style/imgs/pasteur.jpg', 'Dole, France'),
('Charles Robert Darwin', '1809-02-12', '1882-04-19', 'Biologie, Évolution', 'Théorie de l\'évolution par sélection naturelle, auteur de *L\'Origine des espèces*.', 'style/imgs/darwin.jpeg', 'Shrewsbury, Angleterre'),
('Sir Isaac Newton', '1643-01-04', '1727-03-31', 'Mathématiques, Physique', 'Lois du mouvement et de la gravitation universelle, développement du calcul infinitésimal.', 'style/imgs/newton.jpg', 'Woolsthorpe, Angleterre');

