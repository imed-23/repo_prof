document.querySelector('form')
        .addEventListener('submit', function (e) {
            e.preventDefault();
            const lastName = document.querySelector('#lastName');
            if (lastName.value === '') {
                lastName.classList.add('error');
                lastName.nextElementSibling.textContent = 'Le nom est obligatoire';
            } else if (lastName.length > 100) {
                lastName.nextElementSibling.textContent = 'Le nom est trop long';
            }

            const email = document.querySelector('#email').value;
            if (!/^[a-zA-Z0-9-_.]+@[a-zA-Z0-9-_.]+\.[a-z]{2,}$/.test(email)) {
                email.nextSibling.textContent = 'Email invalide';
            }

            this.submit();
        });