<?php
$title = 'Accueil';

$js = '<script async src="assets/js/CBtn/index.js" type="module"></script><script async src="assets/js/ajax.js" type="module"></script>';

require_once 'assets/php/template/nav.php';
?>

<header>
  <hgroup>
    <h1>EXPLOREZ LE<br/>
      RETROVERSE</h1>
    <p>Bienvenue, Voyageur. Préparez vos manettes et rembobinez vos cassettes. Le chargement est terminé...</p>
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

<footer></footer>
</body>
</html>