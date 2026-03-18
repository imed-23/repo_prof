<?php
$title = 'Accueil';

require_once 'assets/php/database/arrayData.php';
$article = $data[$_GET['id']];


$css = '<link rel="stylesheet" href="assets/css/article.css">';

require_once 'assets/php/i18n/trad.php';
require_once 'assets/php/template/nav.php';
?>

  <main role="main">
    <h1><?= $article['title']; ?></h1>

    <p>
        <?= $article['description']; ?>
    </p>
  </main>

<?php

require_once 'assets/php/template/footer.php';
