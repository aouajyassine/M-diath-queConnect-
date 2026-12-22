CREATE DATABASE IF NOT EXISTS mediatheque;
USE mediatheque;

CREATE TABLE adherents(
    id_adherent int primary key,
    nom varchar(100) not null,
    prenom varchar(100) not null,
    email varchar(150) unique
);
CREATE TABLE ouvrages(
    id_ouvrage int primary key,
    titre varchar(100) not null,
    auteur varchar(100) not null,
    date_publication date not null 
);
CREATE TABLE categories(
    id_categorie int primary key,
    nom varchar(100) not null
);
CREATE TABLE prets(
    id_pret int primary key,
    date_emprunt date not null,
    date_retour_prevue date not null,
    date_retour_effective DATE,
    id_adherent int not null,
    id_ouvrage int not null,
    Foreign key(id_adherent) references adherents(id_adherent) ON DELETE RESTRICT,
    Foreign key(id_ouvrage) references ouvrages(id_ouvrage)
    ON DELETE RESTRICT
);
CREATE TABLE ouvrage_categories(
    id_ouvrage int not null,
    id_categorie int not null,
    PRIMARY KEY (id_ouvrage, id_categorie),
    Foreign key(id_ouvrage) references ouvrages(id_ouvrage) ON DELETE CASCADE, 
    Foreign key(id_categorie) references categories(id_categorie) ON DELETE CASCADE
);
CREATE TABLE utilisateurs(
    id_utilisateur INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL
);

