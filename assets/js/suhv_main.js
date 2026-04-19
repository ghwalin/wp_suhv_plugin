document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('suhv_expand_games').addEventListener('click', suhv_expand);
    document.getElementById('suhv_games').addEventListener('click', suhv_gamedetail);
    document.getElementById('suhv_expand_ranking').addEventListener('click', suhv_expand);
    document.getElementById('suhv_overlay_close').addEventListener('click', suhv_close);
});

/**
 * expands the table to show all rows
 * @param event
 */
function suhv_expand(event) {
    const table = event.target.nextSibling;
    const rows = table.getElementsByTagName('tr');
    for (let row of rows) {
        row.style.visibility = 'visible';
    }
    event.target.style.visibility = 'hidden';
}

/**
 * shows the game details as an overlay
 * @param event
 */
function suhv_gamedetail(event) {
    let target = event.target;
    while (target.nodeName !== 'TR' && target.nodeName !== 'TABLE') {
        target = target.parentElement;
    }

    if (!target.hasAttribute('data-id')) {
        return;
    }

    const game_id = target.getAttribute('data-id');
    const uri = 'https://api-v2.swissunihockey.ch/api/games/' + game_id + '/summary';
    fetch(uri)
        .then((response) => response.json())
        .then((data) => show_details(data))
        .catch((err) => console.error('Error:', err));
}

/**
 * shows the game details as an overlay
 * @param game_details
 */
function show_details(game_details) {
    document.getElementById('suhv_game_overlay').style.display = 'block';
    const element = document.getElementById('suhv_game_details');
    let content = '<h2>' + game_details.data.title + '</h2>\n';
    content += '<h3>' + game_details.data.subtitle + '</h3>\n';
    for (const text of game_details.data.regions[0].rows[0].cells[2].text) {
        content += '<p>' + text + '</p>';
    }
    content += '</div>\n</div>';
    element.innerHTML = content;

}

/**
 * closes the overlay
 */
function suhv_close() {
    document.getElementById('suhv_game_overlay').style.display = 'none';
}