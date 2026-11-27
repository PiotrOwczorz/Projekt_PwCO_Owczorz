CREATE DATABASE IF NOT EXISTS filmvault CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE filmvault;

CREATE TABLE IF NOT EXISTS gatunki (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nazwa VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS filmy (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tytul VARCHAR(150) NOT NULL,
    rezyser VARCHAR(120) NOT NULL,
    rok INT NOT NULL,
    gatunek_id INT NOT NULL,
    ocena DECIMAL(3,1) NOT NULL DEFAULT 0,
    CONSTRAINT fk_filmy_gatunki FOREIGN KEY (gatunek_id) REFERENCES gatunki(id)
);

INSERT INTO gatunki (nazwa) VALUES
('Akcja'),('Dramat'),('Komedia'),('Horror'),('Sci-Fi'),('Thriller'),('Kryminał')
ON DUPLICATE KEY UPDATE nazwa=VALUES(nazwa);

INSERT INTO filmy (tytul,rezyser,rok,gatunek_id,ocena) VALUES
('Incepcja','Christopher Nolan',2010,(SELECT id FROM gatunki WHERE nazwa='Sci-Fi'),8.8),
('Ojciec chrzestny','Francis Ford Coppola',1972,(SELECT id FROM gatunki WHERE nazwa='Kryminał'),9.2),
('Matrix','Lana i Lilly Wachowski',1999,(SELECT id FROM gatunki WHERE nazwa='Sci-Fi'),8.7),
('Parasite','Bong Joon-ho',2019,(SELECT id FROM gatunki WHERE nazwa='Thriller'),8.5),
('Pulp Fiction','Quentin Tarantino',1994,(SELECT id FROM gatunki WHERE nazwa='Kryminał'),8.9);
