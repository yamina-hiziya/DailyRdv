CREATE TABLE IF NOT EXISTS service (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    duree_minutes INT NOT NULL DEFAULT 30,
    prix DECIMAL(6,2) NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS rendezvous (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_nom VARCHAR(100) NOT NULL,
    client_email VARCHAR(150) NOT NULL,
    service_id INT NOT NULL,
    date_heure DATETIME NOT NULL,
    statut VARCHAR(20) NOT NULL DEFAULT 'confirme',
    FOREIGN KEY (service_id) REFERENCES service(id)
);

CREATE TABLE IF NOT EXISTS praticien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO praticien (nom, email, password) VALUES
('Dr Martin', 'praticien@dailyrdv.fr', '$2y$10$3voh9W0dtJ65eRBLqJMYSODgXDS4vRvXktcNTkUy70pYQRMM92dY6');

INSERT INTO service (nom, description, duree_minutes, prix) VALUES
('Consultation standard', 'Rendez-vous de 30 minutes', 30, 25.00),
('Consultation approfondie', 'Rendez-vous de 60 minutes', 60, 45.00);
