<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inscription | Camel</title>

  <script src="assets/js/form.js" type="module"></script>
  <link href="assets/css/form.css" rel="stylesheet"/>
</head>
<body>
<h1>Inscription</h1>

<form method="post">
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