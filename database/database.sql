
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
    link VARCHAR(255),
    risposta1 VARCHAR(255) NOT NULL,
    risposta2 VARCHAR(255) NOT NULL,
    risposta3 VARCHAR(255) NOT NULL,
    risposta4 VARCHAR(255) NOT NULL,
    rispostacorretta INT NOT NULL,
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
('Canzoni'),
('Album'),
('Anni');

-- INSERIMENTO QUIZ

INSERT INTO quiz (domanda, link, risposta1, risposta2, risposta3, risposta4, rispostacorretta, id_argomento) VALUES
('Chi ha scritto la canzone "Imagine"?', 'https://www.youtube.com/watch?v=YkgkThdzX-8', 'John Lennon', 'Paul McCartney', 'Elton John', 'Bob Dylan', 1, 1),
('Chi ha scritto la canzone "Bohemian Rhapsody"?', 'https://www.youtube.com/watch?v=fJ9rUzIMcZQ', 'Freddie Mercury', 'Brian May', 'Roger Taylor', 'John Deacon', 1, 1),
('Chi ha scritto la canzone "Like a Rolling Stone"?', 'https://www.youtube.com/watch?v=IwOfCgkyEj0', 'Bob Dylan', 'Bruce Springsteen', 'Neil Young', 'Tom Petty', 1, 1),
('Chi ha scritto la canzone "Billie Jean"?', 'https://www.youtube.com/watch?v=Zi_XLOBDo_Y', 'Michael Jackson', 'Prince', 'Stevie Wonder', 'Lionel Richie', 1, 1),
('Chi ha scritto la canzone "Smells Like Teen Spirit"?', 'https://www.youtube.com/watch?v=hTWKbfoikeg', 'Kurt Cobain', 'Dave Grohl', 'Krist Novoselic', 'Pat Smear', 1, 1),
('Chi ha scritto la canzone "Hotel California"?', 'https://www.youtube.com/watch?v=EqPtz5qN7HM', 'Don Henley', 'Glenn Frey', 'Joe Walsh', 'Randy Meisner', 1, 1),
('Chi ha scritto la canzone "Stairway to Heaven"?', 'https://www.youtube.com/watch?v=QkF3oxziUI4', 'Jimmy Page', 'Robert Plant', 'John Paul Jones', 'John Bonham', 1, 1),
('Chi ha scritto la canzone "Hey Jude"?', 'https://www.youtube.com/watch?v=A_MjCqQoLLA', 'Paul McCartney', 'John Lennon', 'George Harrison', 'Ringo Starr', 1, 1),
('Chi ha scritto la canzone "Sweet Child o'' Mine"?', 'https://www.youtube.com/watch?v=1w7OgIMMRc4', 'Axl Rose', 'Slash', 'Duff McKagan', 'Izzy Stradlin', 1, 1),
('Chi ha scritto la canzone "Wonderwall"?', 'https://www.youtube.com/watch?v=6hzrDeceEKc', 'Noel Gallagher', 'Liam Gallagher', 'Paul Arthurs', 'Alan White', 1, 1),
('Di quale artista è l''album "Thriller"?', 'https://www.youtube.com/watch?v=sOnqjkJTMaA', 'Michael Jackson', 'Prince', 'Madonna', 'Whitney Houston', 1, 2),
('Di quale artista è l''album "Back in Black"?', 'https://www.youtube.com/watch?v=pAgnJDJN4VA', 'AC/DC', 'Led Zeppelin', 'Guns N'' Roses', 'Metallica', 1, 2),
('Di quale artista è l''album "The Dark Side of the Moon"?', 'https://www.youtube.com/watch?v=DVQ3-Xe_suY', 'Pink Floyd', 'The Beatles', 'Queen', 'David Bowie', 1, 2),
('Di quale artista è l''album "Abbey Road"?', 'https://www.youtube.com/watch?v=45cYwDMibGo', 'The Beatles', 'The Rolling Stones', 'The Who', 'The Kinks', 1, 2),
('Di quale artista è l''album "Nevermind"?', 'https://www.youtube.com/watch?v=hTWKbfoikeg', 'Nirvana', 'Pearl Jam', 'Soundgarden', 'Alice in Chains', 1, 2),
('Di quale artista è l''album "Rumours"?', 'https://www.youtube.com/watch?v=mrZRURcb1cM', 'Fleetwood Mac', 'Eagles', 'Steely Dan', 'The Doobie Brothers', 1, 2),
('Di quale artista è l''album "Born to Run"?', 'https://www.youtube.com/watch?v=IxuThNgl3YA', 'Bruce Springsteen', 'Tom Petty and the Heartbreakers', 'Bob Seger and the Silver Bullet Band', 'John Mellencamp and the Heartland Rockers', 1, 2),
('Di quale artista è l''album "Hotel California"?', 'https://www.youtube.com/watch?v=EqPtz5qN7HM', 'Eagles', 'Fleetwood Mac', 'The Doobie Brothers', 'Steely Dan', 1, 2),
('Di quale artista è l''album "Appetite for Destruction"?','https://www.youtube.com/watch?v=8SbUC-UaAxE','Guns N'' Roses','Metallica','AC/DC','Led Zeppelin', 1, 2),
('Di quale artista è l''album "OK Computer"?', 'https://www.youtube.com/watch?v=H8tLS0yR0Ws', 'Radiohead', 'Nirvana', 'Pearl Jam', 'Soundgarden', 1, 2);
('In quale anno è stata pubblicata la canzone "Imagine"?', 'https://www.youtube.com/watch?v=YkgkThdzX-8', '1971', '1969', '1973', '1975', 1, 3),
('In quale anno è stata pubblicata la canzone "Bohemian Rhapsody"?', 'https://www.youtube.com/watch?v=fJ9rUzIMcZQ', '1975', '1973', '1977', '1979', 1, 3),
('In quale anno è stata pubblicata la canzone "Like a Rolling Stone"?', 'https://www.youtube.com/watch?v=IwOfCgkyEj0', '1965', '1963', '1967', '1969', 1, 3),
('In quale anno è stata pubblicata la canzone "Billie Jean"?', 'https://www.youtube.com/watch?v=Zi_XLOBDo_Y', '1982', '1980', '1984', '1986', 1, 3),
('In quale anno è stata pubblicata la canzone "Smells Like Teen Spirit"?', 'https://www.youtube.com/watch?v=hTWKbfoikeg', '1991', '1989', '1993', '1995', 1, 3),
('In quale anno è stata pubblicata la canzone "Hotel California"?', 'https://www.youtube.com/watch?v=EqPtz5qN7HM','1976','1974','1978','1980', 1, 3),
('In quale anno è stata pubblicata la canzone "Stairway to Heaven"?','https://www.youtube.com/watch?v=QkF3oxziUI4','1971','1969','1973','1975', 1, 3),
('In quale anno è stata pubblicata la canzone "Hey Jude"?','https://www.youtube.com/watch?v=A_MjCqQoLLA','1968','1966','1970','1972', 1, 3),
('In quale anno è stata pubblicata la canzone "Sweet Child o'' Mine"?','https://www.youtube.com/watch?v=1w7OgIMMRc4','1987','1985','1989','1991', 1, 3),
('In quale anno è stata pubblicata la canzone "Wonderwall"?','https://www.youtube.com/watch?v=6hzrDeceEKc','1995','1993','1997','1999', 1, 3);
