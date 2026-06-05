
CREATE DATABASE IF NOT EXISTS tokentri_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tokentri_db;


CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);


CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(5,2) NOT NULL,
    image VARCHAR(255) NOT NULL
);


INSERT INTO books (title, category, price, image) VALUES
('Καθρέφτης', 'Προσωπική Βελτίωση', 15.90, 'images/kathreftis.jpg'),
('Μεσογειακή Κουζίνα', 'Μαγειρική', 10.70, 'images/mesogiakh.jpg'),
('Αυτογνωσία', 'Προσωπική Βελτίωση', 12.90, 'images/autognwsia.jpg'),
('Ο κόσμος του χτες', 'Ιστορικό μυθιστόρημα', 14.50, 'images/kosmos_tou_xtes.jpg'),
('Φώτισε Και Βρες: Οι Φίλοι Του Δάσους', 'Παραμύθι', 9.90, 'images/filoi_tou _dasous.jpg'),
('Τα Χρώματα της Ίριδας', 'Παραμύθι', 8.90, 'images/ta_xromata.jpg'),
('Νευρομάντης', 'Μυθιστόρημα επιστημονικής φαντασίας', 15.70, 'images/neyromantis.jpg'),
('Το μυστικό του φάρου', 'Περιπέτεια μυστηρίου', 14.50, 'images/mistika_farou.jpg'),
('Η Ιστορία της γραφής', 'Λεύκωμα για την εξέλιξη της γραφής', 17.90, 'images/istoria_grafhs.jpg'),
('Η Τέχνη της Στρατηγικής', 'Προσωπική Βελτίωση', 20.90, 'images/texnh_stratigikhs.jpg'),
('Το Τελευταίο Φως Των Πατησίων', 'Αστυνομικό θρίλερ', 15.90, 'images/fws_pathsiwn.jpg');