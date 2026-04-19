<?php
/**
 * Plugin Name: Unihockey Club Viewer
 *
 * @author            Marcel Suter
 * @license           GPL-3.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name:       SUHV
 * Plugin URI:        https://example.com/plugin-name
 * Description:       Gets games and league tables from the swiss unihockey api V2
 * Version:           1.0.1
 */

if (!defined('ABSPATH')) exit;

require_once plugin_dir_path(__FILE__) . 'includes/api.php';
require_once plugin_dir_path(__FILE__) . 'includes/frontend.php';
require_once plugin_dir_path(__FILE__) . 'includes/renderer.php';
require_once plugin_dir_path(__FILE__) . 'includes/game.php';
require_once plugin_dir_path(__FILE__) . 'includes/ranking.php';

add_shortcode('suhv', function ($atts = array(), $content = null, $tag = '' ) {
    $atts = array_change_key_case( (array) $atts, CASE_LOWER );
    ob_start();
    if (!array_key_exists('team_id', $atts)) {
        return '<p>teamd_id is mandatory.</p>';
    }
    if (!array_key_exists('season', $atts)) {
        $atts['season'] = '2025'; // TODO use current season
    }
    if (!array_key_exists('view', $atts)) {
        $atts['view'] = 'games';
    }
    if (!array_key_exists('format', $atts)) {
        $atts['format'] = 'short';
    }
    suhv_controller($atts['team_id'], $atts['season'], $atts['view'], $atts['format']);
    return ob_get_clean();
});

/**
 * loads javascript and css
 */
function suhv_enqueue_scripts() {
    wp_enqueue_style('suhv-plugin-style', plugin_dir_url(__FILE__).'assets/css/suhv_styles.css');
    wp_enqueue_script('suhv-plugin-js', plugin_dir_url(__FILE__).'assets/js/suhv_main.js', array('jquery'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'suhv_enqueue_scripts');

add_action('wp_enqueue_scripts', 'suhv_main');

/**
 * controller for the suhv plugin
 * @param $team_id
 * @param $season
 * @param $view
 * @param $format
 */
function suhv_controller($team_id, $season, $view, $format) {
    $endpoint = suhv_get_api_uri($team_id, $season, $view);
    if ($endpoint == null) {
        echo 'Invalid parameter "view=...", only "games" and "rankings" are valid';
        return;
    }
    $data = suhv_fetch_api($endpoint);
    if ($data == null) {
        echo 'No data found. Check the team_id and seasson';
        return;
    }
    if ($view == 'games') {
        $games = create_games_list($data['data']);
        echo suhv_render_games($games, $format);
    } else {
        $ranking = create_ranking($data['data']);
        echo suhv_render_table($ranking, $team_id, $format);
    }

}

/**
 * creates a list of games
 * @param $data
 * @return array
 */
function create_games_list($data) {
    $game_list = [];

    if (empty($data['regions'])) return $game_list;

    $games = $data['regions'][0]['rows'];

    foreach ($games as $game) {
        $details = $game['cells'];
        $newGame = new Game(
            $game['link']['ids'][0],
            implode(' ', $details[2]['text']),
            implode(' ', $details[3]['text']),
            implode(' ', $details[0]['text']),
            implode(' ', $details[1]['text']),
            implode(' ', $details[4]['text'])

        );
        $game_list[] =  $newGame;

    }
    return $game_list;
}

/**
 * creates the list of rankings
 * @param $data
 * @return array
 */
function create_ranking($data) {
    $ranking = [];
    if (empty($data['regions'])) return $ranking;
    $rankings = $data['regions'][0]['rows'];

    foreach ($rankings as $rank) {
        $details = $rank['cells'];
        $ranking[] = new Ranking(
            implode(' ', $details[0]['text']),
            $details[2]['link']['ids'][0],
            implode(' ', $details[2]['text']),
            implode(' ', $details[3]['text']),
            implode(' ', $details[12]['text']),
            implode(' ', $details[5]['text']),
            implode(' ', $details[6]['text']),
            implode(' ', $details[7]['text']),
            implode(' ', $details[8]['text']),
            implode(' ', $details[9]['text']),
            implode(' ', $details[10]['text']),
        );
    }
    return $ranking;
}