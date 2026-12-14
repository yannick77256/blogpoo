<?php

require_once('libraries/models/Model.php');
require_once('libraries/utils.php');
require_once('libraries/models/Article.php');

$model = new Article();

/**
 * Récupération des articles, du plus récent au plus ancien
 */
$articles = $model->findAll("created_at DESC");

/**
 * Affichage
 */
$pageTitle = "Accueil";
render('articles/index', compact('pageTitle', 'articles'));