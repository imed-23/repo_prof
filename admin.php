<?php
$title = 'Admin';

session_start();

require_once 'assets/php/template/nav.php';
require_once 'assets/php/database/User.php';

$user = new User();
$users = $user->getAllUsers();

setcookie(
    'lang',
    'fr',
    time() + (60 * 60 * 24 * 365),
    '',
    '',
    true,
    true,
);
?>
<script>
    console.log(document.cookie);
</script>
<main>
  <table>
    <caption>Liste des utilisateurs</caption>
    <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">Image de profil</th>
      <th scope="col">Prénom</th>
      <th scope="col">Nom</th>
      <th scope="col">Email</th>
      <th scope="col">Mot de passe</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($users as $user) : ?>
      <tr>
        <td><?= $user['id'] ?></td>
        <td>
          <img src="/assets/img/user/<?= $user['photo'] ?>" alt=""/>
        </td>
        <td><?= $user['first_name'] ?></td>
        <td><?= $user['last_name'] ?></td>
        <td><?= $user['email'] ?></td>
        <td><?= $user['password'] ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main>
