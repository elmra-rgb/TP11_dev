-- Création de la base de données
CREATE DATABASE IF NOT EXISTS localisation
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE localisation;

-- Création de la table pour stocker les positions
CREATE TABLE location_record (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    lat_value DOUBLE NOT NULL,
    lon_value DOUBLE NOT NULL,
    record_datetime DATETIME NOT NULL,
    device_identifier VARCHAR(50) NOT NULL
);

-- Vérification
SELECT * FROM location_record;