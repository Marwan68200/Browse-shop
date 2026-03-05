# Msaouli Store

Msaouli Store est une application web de gestion de boutique, développée en PHP et MySQL. Ce projet permet de gérer vos produits, vos commandes et l'affichage complet d'une boutique en ligne. Ce guide décrit l’installation et la configuration locale avec XAMPP.

## Prérequis

- XAMPP (Apache + MySQL)
- Git pour le clonage du projet

## Étapes d’installation

1. **Installer et configurer XAMPP**
   - Téléchargez XAMPP ici : `https://www.apachefriends.org/fr/index.html`
   - Ouvrez le XAMPP Control Panel.
   - Démarrez Apache et MySQL.
   - Vérifiez que XAMPP fonctionne en allant sur `http://localhost/`.

2. **Cloner le projet avec le script Bash**
   - Ouvrez un terminal.
   - Placez-vous dans le dossier voulu (par exemple : `/opt/lampp/htdocs`)
   - Rendez le script exécutable si besoin :
     ```
     chmod +x Marwan_Site.sh
     ```
   - Lancez le script :
     ```
     ./Marwan_Site.sh
     ```
   - Le projet sera copié dans le dossier `htdocs`

3. **Lancer le site**
   - Vérifiez que Apache et MySQL sont lancés.
   - Ouvrez votre navigateur et allez à :
     ```
     http://localhost/filrouge/test.php
     ```

4. **Configurer la base de données (optionnel mais recommandé)**
   - Pour initialiser la base, lancez le fichier `BDD_lance.php` via votre navigateur
   - Ouvrez le fichier de configuration `identification.php`
   - Modifiez les lignes suivantes pour définir l'adresse du serveur, le nom d'utilisateur, le mot de passe et le nom de la base de données :

   $host = 'localhost';
   $user = 'root';
   $pass = '';
   $db = 'browse_chop_bdd';

   - Ces paramètres permettent au site de se connecter à la base de données locale `browse_chop_bdd` avec l’utilisateur `root` sans mot de passe.



## Utilisation et aide

- Parcourez la boutique depuis votre navigateur
- Videz ou réinitialisez la base via l’interface d’administration
- Vous pouvez aussi faire des modifications manuellement sur phpMyAdmin
- Si Apache ou MySQL ne démarre pas, essayez plusieurs fois et si le problème persiste, redémarrez l'ordinateur

---

Merci d’avoir choisi Msaouli Store ! Pour toute question technique ou besoin d’assistance, veuillez consulter la documentation ou contacter le développeur du projet.
