// Live search: update the search results table while typing, without reloading the page
const form = document.querySelector('form');
const results = document.getElementById('results');

function runSearch() {
    const params = new URLSearchParams(new FormData(form));
    params.set('ajax', '1');

    fetch('search.php?' + params.toString())
        .then(response => response.text())
        .then(html => {
            results.innerHTML = html;
        });
}

form.addEventListener('input', runSearch);