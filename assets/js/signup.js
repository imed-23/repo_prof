const form = document.querySelector('form');
form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const response = await fetch('/assets/php/form/ajax.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'multipart/form-data',
        },
        body: new FormData(form),
    });
    const data = await response.json();
    console.log(data);
});
