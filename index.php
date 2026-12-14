<?php

require_once('libraries/database.php');
require_once('libraries/utils.php');

/**
 * Récupération des articles
 */
$articles = findAllArticles();

/**
 * Affichage
 */
$pageTitle = "Accueil";
render('articles/index', compact('pageTitle', 'articles'));