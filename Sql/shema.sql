CREATE DATABASE plan_action 

CREATE TABLE Auteurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    nationalité VARCHAR(50)
);


CREATE TABLE Livres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(150) NOT NULL,
    prix DECIMAL(10,2),
    date_publication DATE,
    auteur_id INT,
    FOREIGN KEY (auteur_id) REFERENCES Auteurs(id)
);


ALTER TABLE Livres
ADD COLUMN stock INT DEFAULT 0;


ALTER TABLE Livres
MODIFY COLUMN titre VARCHAR(300) NOT NULL;


DROP TABLE  Auteurs;
TRUNCATE TABLE Livres;

INSERT INTO Auteurs (nom, nationalité) VALUES
('Victor Hugo', 'Française'),
('J.K. Rowling', 'Britannique'),
('Gabriel García Márquez', 'Colombienne');


INSERT INTO Livres (titre, prix, date_publication, auteur_id, stock) VALUES
('Les Misérables', 25.50, '1862-04-03', 1, 5),
('Notre-Dame de Paris', 20.00, '1831-01-01', 1, 2),
('Harry Potter à l\'école des sorciers', 30.00, '1997-06-26', 2, 10),
('Harry Potter et la Chambre des secrets', 32.00, '1998-07-02', 2, 8),
('Cent ans de solitude', 28.00, '1967-06-05', 3, 0);


UPDATE Livres
SET prix = prix * 1.10;


DELETE FROM Livres
WHERE stock = 0;

SELECT titre, prix
FROM Livres;

SELECT *
FROM Livres
WHERE prix > 20;

SELECT *
FROM Auteurs
WHERE nationalité = 'Française';

SELECT *
FROM Livres
ORDER BY date_publication DESC;

SELECT COUNT(*) AS total_lv
FROM Livres;

SELECT Livres.titre, Auteurs.nom
FROM Livres
INNER JOIN Auteurs
ON Livres.auteur_id = Auteurs.id;

SELECT AVG(prix) AS prix_Avg
FROM Livres;

SELECT Auteurs.nom, COUNT(Livres.id) AS num_livres
FROM Auteurs
LEFT JOIN Livres
ON Auteurs.id = Livres.auteur_id
GROUP BY Auteurs.id, Auteurs.nom;

SELECT *
FROM Livres
WHERE titre LIKE '%Programmation%';

SELECT Auteurs.nom
FROM Auteurs
LEFT JOIN Livres
ON Auteurs.id = Livres.auteur_id
WHERE Livres.id IS NULL;








