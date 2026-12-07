-- Baza danych: lista_zadan
CREATE DATABASE IF NOT EXISTS lista_zadan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lista_zadan;

DROP TABLE IF EXISTS zadania;
CREATE TABLE zadania (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nazwa VARCHAR(100) NOT NULL,
  opis TEXT NULL,
  termin DATE NOT NULL,
  status ENUM('do_wykonania','wykonane') NOT NULL DEFAULT 'do_wykonania',
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO zadania (nazwa, opis, termin, status) VALUES
('Powtórka z SQL', 'Zapytania SELECT, INSERT, UPDATE, DELETE oraz złączenia tabel.', CURDATE() + INTERVAL 2 DAY, 'do_wykonania'),
('Projekt z PHP', 'Dokończyć aplikację internetową i przygotować zrzuty ekranu.', CURDATE() + INTERVAL 5 DAY, 'do_wykonania'),
('Kupić pendrive', 'Pendrive 32 GB na kopie zapasowe projektów.', CURDATE() + INTERVAL 1 DAY, 'do_wykonania'),
('Zadanie z sieci komputerowych', 'Skonfigurować adresację IP w Packet Tracerze.', CURDATE() - INTERVAL 2 DAY, 'do_wykonania'),
('Prezentacja z angielskiego', 'Prezentacja o technologiach przyszłości (5 minut).', CURDATE() - INTERVAL 7 DAY, 'wykonane'),
('Zainstalować XAMPP', 'Instalacja serwera Apache, PHP i MySQL.', CURDATE() - INTERVAL 10 DAY, 'wykonane'),
('Zrobić zakupy', NULL, CURDATE() + INTERVAL 3 DAY, 'do_wykonania'),
('Uporządkować pliki na dysku', 'Podział na katalogi: szkoła, projekty, prywatne.', CURDATE() + INTERVAL 14 DAY, 'do_wykonania');
