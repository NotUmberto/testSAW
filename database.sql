
CREATE USER 'umberto'@'localhost' IDENTIFIED BY 'UmbertoSaw2026';
GRANT ALL PRIVILEGES ON  testSAW.* TO  'umberto'@'localhost';
FLUSH PRIVILEGES;

CREATE DATABASE testSAW;
USE testSAW;

-- TABELLA UTENTI
CREATE TABLE utenti (
    id_utente INT AUTO_INCREMENT PRIMARY KEY,
    nickname VARCHAR(50) UNIQUE NOT NULL,
    nome VARCHAR(50) NOT NULL,
    cognome VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    ruolo ENUM('utente', 'admin') DEFAULT 'utente'
);

-- TABELLA ARGOMENTO
CREATE TABLE argomento (
    id_argomento INT AUTO_INCREMENT PRIMARY KEY,
    descrizione VARCHAR(50) NOT NULL UNIQUE
);

-- TABELLA QUIZ
CREATE TABLE quiz (
    id_quiz INT AUTO_INCREMENT PRIMARY KEY,
    domanda VARCHAR(255) NOT NULL,
    immagine VARCHAR(255),
    risposta1 VARCHAR(255) NOT NULL,
    risposta2 VARCHAR(255) NOT NULL,
    risposta3 VARCHAR(255) NOT NULL,
    risposta4 VARCHAR(255) NOT NULL,
    rispostacorretta VARCHAR(255) NOT NULL,
    id_argomento INT NOT NULL,

    FOREIGN KEY (id_argomento)
        REFERENCES argomento(id_argomento),

    CHECK (rispostacorretta BETWEEN 1 AND 4)
);

-- TABELLA COMMENTO
CREATE TABLE commento (
    id_commento INT AUTO_INCREMENT PRIMARY KEY,
    id_utente INT NOT NULL,
    id_argomento INT NOT NULL,
    descrizione VARCHAR(255) NOT NULL,
    stelle INT NOT NULL,

    FOREIGN KEY (id_utente)
        REFERENCES utenti(id_utente),

    FOREIGN KEY (id_argomento)
        REFERENCES argomento(id_argomento),

    CHECK (stelle BETWEEN 1 AND 5)
);

-- TABELLA PARTITE
CREATE TABLE partite (
    id_partita INT AUTO_INCREMENT PRIMARY KEY,
    id_utente INT NOT NULL,
    punteggio INT DEFAULT 0,
    data_partita DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_utente)
        REFERENCES utenti(id_utente)
);

-- INSERIMENTO ARGOMENTI
INSERT INTO argomento (descrizione) VALUES
('Album'),
('Canzoni'),
('Anni');
