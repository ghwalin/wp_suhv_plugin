<?php
/**
 * renders the table for the games and results
 * @param $games  array a list of Game-objects
 * @param $format  string the display format
 * @return string
 */
function suhv_render_games($games, $format) {
    require_once plugin_dir_path(__FILE__) . 'game.php';
    if (empty($games)) return '<p>No games found.</p>';

    if ($format == 'short') {
        $numGames = count($games) - 1;
        $firstOpen = get_first_open_game($games);
        $fromLine = max(0, $firstOpen-3);
        $toLine = min($firstOpen+1, $numGames);
    }

    $html = '<figure class="wp-block-table  has-medium-font-size">';
    if ($format == 'short') {
        $html .= '<figcaption style="visibility:visible" id="suhv_expand_games">Alle Spiele anzeigen &gt;</figcaption>';
    }
    $html .= '<table id="suhv_games">';
//    $html .= '<thead><tr>';
//    $html .= '<th>Zeit</th><th>Heim</th><th>Gast</th><th>Resultat</th>';
//    $html .= '</tr></thead>';

    $html .= '<tbody>';

    foreach ($games as $ix=>$game) {
        $html .= '<tr data-id="' . $game->gameId . '"';
        if ($ix < $fromLine || $ix > $toLine) {
            $html .= ' style="visibility:collapse"';
        }

        $html .= '><td>' . $game->homeTeam . '</td>';
        $html .= '<td>' . $game->awayTeam . '</td>';
        if ($game->goals != '-:-' && $game->goals != '') {
            $html .= '<td>' . $game->goals . '</td>';
        } elseif ($game->timestamp == '') {
            $html .= '<td>Datum/Zeit offen</td>';
        } else {
            $html .= '<td>' . $game->timestamp . '</td>';
        }
        $html .= '<td><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">';
        $html .= '<path d="M12 0C5.373 0 0 5.373 0 12C0 18.627 5.373 24 12 24C18.627 24 24 18.627 24 12C24 5.373 18.627 0 12 0ZM13 18H11V11H13V18ZM12 8.5C11.172 8.5 10.5 7.828 10.5 7C10.5 6.172 11.172 5.5 12 5.5C12.828 5.5 13.5 6.172 13.5 7C13.5 7.828 12.828 8.5 12 8.5Z" fill="black"></path>';
        $html .= '</svg></td>';
        $html .= '</tr>';

    }
    $html .= '</tbody></table></figure>';

    return $html;
}

function get_first_open_game($games) {

    foreach ($games as $ix=>$game) {
        if ($game->goals === '-:-')
            return $ix;
    }
    return count($games) - 1;
}
/**
 * renders the table for the rankings
 * @param $ranking array
 * @param $team_id int
 * @param $format string
 * @return string
 */
function suhv_render_table($ranking, $team_id, $format) {

    if (empty($ranking)) return '<p>No table data.</p>';

    $fromIx = 0;
    $toIx = count($ranking) - 1;
    if ($format == 'short') {
        $ourRank = get_our_rank($ranking, $team_id);
        $fromIx = $ourRank - 1;
        $toIx = $ourRank + 1;
        if ($ourRank <= 1) {
            $fromIx = 0;
            $toIx = 3;
        }
    }
    $html = create_overlay();
    $html .= '<figure class="wp-block-table has-medium-font-size">';
    if ($format == 'short') {
        $html .= '<figcaption style="visibility:visible" id="suhv_expand_ranking">Vollständige Tabelle &gt;</figcaption>';
    }
    $html .= '<table>';
    $html .= '<thead><tr><th>Rang</th><th>Team</th><th>Sp</th><th>Pkt.</th><th>TD</th></tr></thead>';
    $html .= '<tbody>';
    foreach ($ranking as $ix=>$rank) {
        $html .= '<tr';
        if ($ix != 0 && (
                $ix < $fromIx || $ix > $toIx
                )
            )  {
            $html .= ' style="visibility:collapse"';
        }
        $html .= "><td>$rank->rank</td>".
            "<td>$rank->teamName</td>".
            "<td>$rank->numGames</td>".
            "<td>$rank->points</td>".
            "<td>$rank->goalsDiff</td>".
            "</tr>";
    }

    $html .= '</tbody></table></figure>';

    return $html;
}

function get_our_rank($ranking, $team_id) {
    foreach ($ranking as $ix=>$rank) {
        if ($rank->teamId == $team_id) {
            return $ix;
        }
    }
    return 0;
}

function create_overlay()
{
    $html = '<section id="suhv_game_overlay">' .
        '<button id="suhv_overlay_close" class="overlay__close"><span>' .
        '<canvas width="20" height="20"></canvas>' .
        '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">' .
        '<line class="stroke--primary" x1="1.41421" y1="1" x2="19" y2="18.5858" stroke="#FE645A" stroke-width="2" stroke-linecap="round"></line>' .
        '<line class="stroke--primary" x1="1" y1="18.5858" x2="18.5858" y2="1" stroke="#FE645A" stroke-width="2" stroke-linecap="round"></line>' .
        '</svg></span></button>' .
        '<div class="overlay__wrapper contentwidth">' .
        '<div class="overlay__content" id="suhv_game_details">' .
        '</div></div>' .
        '</section>';
    return $html;
}