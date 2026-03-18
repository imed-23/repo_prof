<?php
$title = 'Accueil';


$css = '<link rel="stylesheet" href="assets/css/index.css">';
$js = '<script async src="assets/js/CBtn/index.js" type="module"></script><script async src="assets/js/ajax.js" type="module"></script>';

require_once 'assets/php/i18n/trad.php';
require_once 'assets/php/template/nav.php';
?>

  <header>
    <hgroup>
      <h1><?= $trad['home']['title'] ?></h1>
      <p><?= $trad['home']['subtitle'] ?></p>
    </hgroup>

    <nav>
      <menu>
        <li><a href="#">START GAME</a></li>
        <li><a href="/posts">NOS CRITIQUES</a></li>
      </menu>
    </nav>
  </header>

  <main role="main">
    <span class="loader"></span>

  </main>

  <section>
    <h2>Newsletter 1.0</h2>

    <form>
      <label for="email">Indiquer votre email</label>
      <input id="email" name="email" placeholder="Insert coin (Email)" type="text"/>
      <c-btn variant="secondary" size="small">SEND</c-btn>
    </form>
  </section>

<?php

require_once 'assets/php/template/footer.php';
