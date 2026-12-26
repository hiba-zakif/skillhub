
INSERT INTO categories (nom) VALUES
('Développement Web'),
('Développement Mobile'),
('Data Science'),
('Réseaux et Sécurité'),
('Design Graphique'),
('Intelligence Artificielle');


INSERT INTO formateur (nom) VALUES
('Ahmed Benali'),
('Sara El Amrani'),
('Youssef Alaoui'),
('Fatima Zahra'),
('Omar Tazi');


INSERT INTO formations (
    intitule,
    description,
    id_categorie,
    id_formateur,
    niveau,
    duree_heure,
    prix,
    date_debut,
    nbr_place,
    img_url,
    statut
) VALUES

(
    'HTML & CSS',
    'Apprendre HTML et CSS',
    1, 1,
    'debutant',
    30,
    500.00,
    '2027-01-10',
    20,
    'https://example.com/images/html-css.jpg',
    'disponible'
),

(
    'JavaScript',
    'Les bases de JavaScript',
    1, 2,
    'intermediaire',
    40,
    800.00,
    '2027-01-15',
    15,
    'https://example.com/images/javascript.jpg',
    'disponible'
),

(
    'React JS',
    'Créer des interfaces React',
    1, 1,
    'avance',
    50,
    1200.00,
    '2027-02-01',
    12,
    'https://example.com/images/react.jpg',
    'disponible'
),

(
    'Développement Android',
    'Créer des applications Android',
    2, 3,
    'debutant',
    45,
    900.00,
    '2027-02-10',
    18,
    'https://example.com/images/android.jpg',
    'disponible'
),

(
    'Python Data Science',
    'Analyse de données Python',
    3, 4,
    'intermediaire',
    60,
    1500.00,
    '2027-02-15',
    10,
    'https://example.com/images/python.jpg',
    'disponible'
),

(
    'Machine Learning',
    'Introduction au Machine Learning',
    6, 4,
    'avance',
    70,
    2000.00,
    '2027-03-01',
    0,
    'https://example.com/images/ml.jpg',
    'complet'
),

(
    'Cyber Security',
    'Bases de la cybersecurite',
    4, 5,
    'intermediaire',
    50,
    1300.00,
    '2027-03-10',
    15,
    'https://example.com/images/cyber.jpg',
    'disponible'
),

(
    'Photoshop',
    'Design graphique Photoshop',
    5, 2,
    'debutant',
    25,
    600.00,
    '2027-03-15',
    20,
    'https://example.com/images/photoshop.jpg',
    'disponible'
),

(
    'Deep Learning',
    'Apprendre les reseaux neuronaux',
    6, 3,
    'avance',
    80,
    2500.00,
    '2027-04-01',
    0,
    'https://example.com/images/deep-learning.jpg',
    'annule'
),

(
    'SQL & MySQL',
    'Gestion des bases de donnees',
    1, 5,
    'debutant',
    35,
    700.00,
    '2027-04-10',
    25,
    'https://example.com/images/mysql.jpg',
    'disponible'
);