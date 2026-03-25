<?php
$title = 'Création de compte';
require_once 'assets/php/template/nav.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title><?php echo $title; ?></title>
    <style>
        /* Simple, responsive design */
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 2rem;
            background-color: #f9f9f9;
        }
        form {
            max-width: 500px;
            margin: auto;
            padding: 1.5rem;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-top: 1rem;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="file"] {
            width: 100%;
            padding: 0.5rem;
            margin-top: 0.3rem;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .error {
            color: red;
            font-size: 0.9rem;
        }
        button {
            margin-top: 1.5rem;
            padding: 0.7rem 1.2rem;
            border: none;
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover { background-color: #45a049; }
    </style>
</head>
<body>
    <h1>Créer un compte</h1>
    <form id="accountForm" method="post" action="assets/php/form/account.php" enctype="multipart/form-data">
        <label for="firstNames">Prénoms</label>
        <input type="text" id="firstNames" name="firstNames" required />
        <div class="error" id="firstNamesError"></div>

        <label for="lastName">Nom</label>
        <input type="text" id="lastName" name="lastName" required />
        <div class="error" id="lastNameError"></div>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required />
        <div class="error" id="emailError"></div>

        <label for="username">Nom d'utilisateur</label>
        <input type="text" id="username" name="username" required />
        <div class="error" id="usernameError"></div>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required />
        <div class="error" id="passwordError"></div>

        <label for="confirmPassword">Confirmer le mot de passe</label>
        <input type="password" id="confirmPassword" name="confirmPassword" required />
        <div class="error" id="confirmPasswordError"></div>

        <label for="photo">Photo de profil</label>
        <input type="file" id="photo" name="photo" accept="image/*" required />
        <div class="error" id="photoError"></div>

        <button type="submit">Créer le compte</button>
    </form>

    <script type="module">
        const form = document.getElementById('accountForm');
        const errors = {
            firstNames: document.getElementById('firstNamesError'),
            lastName: document.getElementById('lastNameError'),
            email: document.getElementById('emailError'),
            username: document.getElementById('usernameError'),
            password: document.getElementById('passwordError'),
            confirmPassword: document.getElementById('confirmPasswordError'),
            photo: document.getElementById('photoError'),
        };

        const validate = () => {
            let valid = true;
            // Reset errors
            Object.values(errors).forEach(e => e.textContent = '');

            if (!form.firstNames.value.trim()) {
                errors.firstNames.textContent = 'Veuillez saisir votre prénom.';
                valid = false;
            }
            if (!form.lastName.value.trim()) {
                errors.lastName.textContent = 'Veuillez saisir votre nom.';
                valid = false;
            }
            if (!form.email.value.trim() || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(form.email.value)) {
                errors.email.textContent = 'Email invalide.';
                valid = false;
            }
            if (!form.username.value.trim()) {
                errors.username.textContent = 'Nom d\'utilisateur requis.';
                valid = false;
            }
            if (form.password.value.length < 6) {
                errors.password.textContent = 'Le mot de passe doit contenir au moins 6 caractères.';
                valid = false;
            }
            if (form.password.value !== form.confirmPassword.value) {
                errors.confirmPassword.textContent = 'Les mots de passe ne correspondent pas.';
                valid = false;
            }
            if (!form.photo.files.length) {
                errors.photo.textContent = 'Veuillez choisir une photo.';
                valid = false;
            }
            return valid;
        };

        form.addEventListener('submit', (e) => {
            if (!validate()) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
