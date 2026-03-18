<!doctype html>
<html lang="<?= $lang ?: 'fr'; ?>">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <title>
    <?= $title ?: 'Camel'; ?>
  </title>

  <link href="assets/css/style.css" rel="stylesheet"/>
  <?= $css; ?>

  <?= $js; ?>
</head>
<body>
<nav class="main-nav">
  <a href="/">
    <img alt="Retour à l'accueil" src="/assets/img/camel.svg"/>
  </a>

  <menu>
    <li><a href="/games">Jeux</a></li>
    <li><a href="/cinema">Cinéma</a></li>
    <li><a href="/forum">Forum</a></li>
    <li><a href="/signup.php">Inscription</a></li>
  </menu>
</nav>