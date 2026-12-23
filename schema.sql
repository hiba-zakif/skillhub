
CREATE TABLE categories(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50)
);

CREATE TABLE formateur(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50)
);

CREATE TABLE formations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    intitule VARCHAR(50) NOT NULL,
    description VARCHAR(50) NOT NULL,
    id_categorie INT,
    id_formateur INT NOT NULL,
    niveau ENUM("debutant" , "intermediaire","avance"),
    duree_heure INT CHECK (duree_heure >= 0),
    prix DECIMAL(10,2) CHECK (prix > 0) DEFAULT NULL,
    date_debut DATE,
    nbr_place INT CHECK(nbr_place >= 0 ) ,
    img_url VARCHAR(250) CHECK(img_url LIKE 'https://%' or img_url LIKE'http://%' ),
    statut ENUM("disponible" , "complet" , "annule"),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP ,
    FOREIGN KEY (id_categorie) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (id_formateur) REFERENCES formateur(id) ON DELETE RESTRICT
);