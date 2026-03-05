DROP DATABASE IF EXISTS browse_chop_bdd;
CREATE DATABASE browse_chop_bdd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE browse_chop_bdd;

CREATE TABLE IF NOT EXISTS Utilisateurs (
    ID INT PRIMARY KEY AUTO_INCREMENT,
    Nom VARCHAR(100) NOT NULL,
    mail VARCHAR(255) NOT NULL UNIQUE,
    mod_de_passe VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS Catégories (
    ID INT PRIMARY KEY AUTO_INCREMENT,
    Nom VARCHAR(100) NOT NULL,
    Description TEXT,
    filtreTag VARCHAR(100),
    nbrProduits INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS Produits (
    ID INT PRIMARY KEY AUTO_INCREMENT,
    Nom VARCHAR(100) NOT NULL,
    Description TEXT,
    Catégorie INT NOT NULL,
    URL VARCHAR(255),
    FOREIGN KEY (Catégorie) REFERENCES Catégories(ID)
);

CREATE TABLE IF NOT EXISTS Commandes (
    ID INT PRIMARY KEY AUTO_INCREMENT,
    Utilisateur INT NOT NULL,
    date_commande DATE NOT NULL,
    produit INT NOT NULL,
    quantité INT DEFAULT 1,
    Statut VARCHAR(50) NOT NULL,
    FOREIGN KEY (Utilisateur) REFERENCES Utilisateurs(ID),
    FOREIGN KEY (produit) REFERENCES Produits(ID)
);

CREATE TABLE IF NOT EXISTS Tag (
    ID INT PRIMARY KEY AUTO_INCREMENT,
    Nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS Produit_Tag (
    ProduitID INT NOT NULL,
    TagID INT NOT NULL,
    PRIMARY KEY (ProduitID, TagID),
    FOREIGN KEY (ProduitID) REFERENCES Produits(ID),
    FOREIGN KEY (TagID) REFERENCES Tag(ID)
);

-- Nouvelle table Commentaires liée à Utilisateurs 
CREATE TABLE IF NOT EXISTS Commentaires (
    ID INT PRIMARY KEY AUTO_INCREMENT,
    Nom VARCHAR(100) NOT NULL,
    Email VARCHAR(255) NOT NULL,
    Commentaire TEXT NOT NULL,
    Date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    UtilisateurID INT,
    FOREIGN KEY (UtilisateurID) REFERENCES Utilisateurs(ID)
);
