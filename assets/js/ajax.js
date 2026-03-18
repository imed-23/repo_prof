const main = document.querySelector('main');

const response = await fetch('/assets/php/database/data.php');
const data = await response.json();
main.innerHTML = '';
data.forEach((datum, i) => {
    const article = document.createElement('c-card');
    article.innerHTML = `<header>
<h2>${datum.title}</h2>
<div aria-hidden="true">${datum.icon}</div>
</header>

<section>
<p>${datum.abstract}</p>
</section>

<footer>
      <a href="/article.php?id=${i}">&gt; LIRE L'ARTICLE</a>
</footer>`;

    main.appendChild(article);
});
