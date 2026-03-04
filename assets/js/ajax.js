const main = document.querySelector('main');

const response = await fetch('/assets/php/database/data.php');
const data = await response.json();
main.innerHTML = '';
data.forEach((datum) => {
    const article = document.createElement('article');
    article.innerHTML = `<header>
<h2>${datum.title}</h2>
<div aria-hidden="true">${datum.icon}</div>
</header>

<section>
<p>${datum.abstract}</p>
</section>

<footer>
      <a href="/article/1">&gt; LIRE L'ARTICLE</a>
</footer>`;

    main.appendChild(article);
});
