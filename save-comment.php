<?php

require_once('libraries/models/Model.php');
require_once('libraries/utils.php');
require_once('libraries/models/Article.php');
require_once('libraries/models/Comment.php');

$articleModel = new Article();
$commentModel = new Comment();

/**
 * 1. On vérifie que les données ont bien été envoyées en POST
 */
$author = null;
if (!empty($_POST['author'])) {
    $author = $_POST['author'];
}

$content = null;
if (!empty($_POST['content'])) {
    // On évite les balises html dans le commentaire
    $content = htmlspecialchars($_POST['content']);
}

$article_id = null;
if (!empty($_POST['article_id']) && ctype_digit($_POST['article_id'])) {
    $article_id = $_POST['article_id'];
}

if (!$author || !$article_id || !$content) {
    die("Votre formulaire a été mal rempli !");
}

/**
 * 2. Vérification que l'article existe
 */
$article = $articleModel->find($article_id);

if (!$article) {
    die("Attention ! L'article $article_id n'existe !");
}

/**
 * 3. Insertion du commentaire
 */
$commentModel->insert($author, $content, $article_id);

/**
 * 4. Redirection vers l'article en question
 */
redirect('article.php?id=' . $article_id);