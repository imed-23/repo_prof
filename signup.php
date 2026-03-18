<?php
$title = 'Inscription';

require_once 'assets/php/template/nav.php';
?>
<h1>Inscription</h1>

<form method="post" action="assets/php/form/signup.php">
  <label for="lastName">Nom</label>
  <input type="text" id="lastName" placeholder="Nom" autocomplete="family-name" name="lastName"/>
  <p></p>

  <label for="firstName">Prénom</label>
  <input type="text" id="firstName" placeholder="Prénom" autocomplete="given-name" name="firstName"/>

  <label for="email">Email</label>
  <input type="email" id="email" placeholder="Email" autocomplete="email" name="email"/>
  <p></p>

  <label for="passphrase">Phrase de passe</label>
  <input type="password" id="passphrase" placeholder="Phrase de passe" autocomplete="new-password" name="passphrase"/>

  <input type="checkbox" id="cgu" name="cgu"/>
  <label for="cgu">J'ai lu et j'accepte les CGU</label>

  <button type="reset">Annuler</button>
  <button type="submit">Envoyer</button>
</form>
</body>
</html>