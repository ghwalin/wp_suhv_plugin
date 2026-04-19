<?php
/**
 * get the uri for the suhv-api v2
 * @param $team_id
 * @param $season
 * @param $view
 * @return string|null
 */
function suhv_get_api_uri($team_id, $season, $view) {
    $base = 'https://api-v2.swissunihockey.ch/api';
    $endpoint = "$base/$view?";

    if ($view === 'games') {
        $endpoint .= "mode=team&team_id=$team_id&season=$season&page=1&games_per_page=100&sort=timestamp&view=short";
        return $endpoint;
    }

    if ($view === 'rankings') {
        $endpoint .= "mode=rankings&team_id=$team_id&season=$season";
        /*
            league
                integer
                league to retrieve rankings for
            game_class
                integer
                game class to retrieve rankings for
            group
                integer
                group to retrieve rankings for
         */
        return $endpoint;
    }

    return null;
}

/**
 * fetch the data from the suhv-api v2
 * @param $endpoint
 * @return mixed
 */
function suhv_fetch_api($endpoint) {
    //$response = wp_safe_remote_get($endpoint);
    $response = file_get_contents($endpoint);

//    if (is_wp_error($response)) {
//
//        return null;
//    }

//    $body = wp_remote_retrieve_body($response);
    return json_decode($response, true);
}
