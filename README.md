# BlogPoo

Mini-projet de blog en PHP : refactorisation d'un code procédural vers la POO.

## Prérequis

- WAMP (Apache, PHP 7.4 ou plus, MySQL)
- Git

## Installation

1. Cloner le dépôt dans le dossier `www` de WAMP :
   ```
   cd C:\wamp64\www
   git clone https://github.com/yannick77256/blogpoo.git
   ```
2. Ouvrir phpMyAdmin (`http://localhost/phpmyadmin`, utilisateur `root`, mot de passe vide).
3. Créer une base de données nommée `blogpoo` (encodage utf8).
4. Importer le fichier `blogpoo.sql` dans cette base.
5. Ouvrir `http://localhost/blogpoo/` dans le navigateur.

## Configuration de la base de données

La connexion est définie dans `libraries/database.php` :
hôte `localhost`, base `blogpoo`, utilisateur `root`, mot de passe vide.

## Fonctionnalités

- Liste des articles
- Affichage d'un article et de ses commentaires
- Ajout et suppression de commentaires
- Suppression d'articles