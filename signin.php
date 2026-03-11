<?php
$title = 'Connexion';

require_once 'assets/php/database/User.php';

$user = new User();
$result = $user->payloadVerify($_POST);
if ($result) {
    session_start();
    $_SESSION['user'] = $_POST['email'];
    header('Location: /admin.php');
}

require_once 'assets/php/template/nav.php';
?>
<h1>Connexion</h1>

<form method="post">
  <label for="email">Email</label>
  <input type="email" id="email" placeholder="Email" autocomplete="email" name="email"/>
  <p></p>

  <label for="passphrase">Phrase de passe</label>
  <input type="password" id="passphrase" placeholder="Phrase de passe" autocomplete="new-password" name="passphrase"/>

  <button type="reset">Annuler</button>
  <button type="submit">Se connecter</button>
</form>
</body>
</html>