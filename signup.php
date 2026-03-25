<?php
$title = 'Inscription';

session_start();
$message = '';
if (isset($_SESSION['flash'])) {
  $message = $_SESSION['flash']['message'];
  unset($_SESSION['flash']);
}

require_once 'assets/php/template/nav.php';
?>
<h1>Inscription</h1>

<form method="post" action="assets/php/form/signup.php" enctype="multipart/form-data">
  <p class="error" role="alert"><?= $message ?></p>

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
  <p></p>

  <label for="photo">Photo de profil</label>
  <input type="file" id="photo" name="photo" accept="image/*" multiple/>
  <p></p>

  <input type="checkbox" id="cgu" name="cgu"/>
  <label for="cgu">J'ai lu et j'accepte les CGU</label>

  <button type="reset">Annuler</button>
  <button type="submit">Envoyer</button>
</form>
</body>
</html>