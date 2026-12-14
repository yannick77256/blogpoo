<?php

require_once('libraries/models/Model.php');
require_once('libraries/utils.php');
require_once('libraries/models/Article.php');

$model = new Article();

/**
 * Récupération des articles
 */
$articles = $model->findAll();

/**
 * Affichage
 */
$pageTitle = "Accueil";
render('articles/index', compact('pageTitle', 'articles'));