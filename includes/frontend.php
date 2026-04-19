<?php
add_filter('the_content', function ($content) {

    if (!isset($_GET['team_id']) || !isset($_GET['view'])) {
        return $content;
    }

    $team_id = intval($_GET['team_id']);
    $view = sanitize_text_field($_GET['view']);

    $options = get_option('uh_settings');
    $club_id = $options['club_id'] ?? null;

    if (!$club_id) {
        return $content . '<p>No club ID configured.</p>';
    }

    $url = suhv_get_api_uri($team_id, $view);

    if (!$url) {
        return $content . '<p>Invalid view.</p>';
    }

    $data = suhv_fetch_api($url);

    if (!$data) {
        return $content . '<p>API error.</p>';
    }

    $output = '<div class="uh-data">';

    if ($view === 'games') {
        $output .= uh_render_games($data);
    }

    if ($view === 'table') {
        $output .= uh_render_table($data);
    }

    $output .= '</div>';

    return $content . $output;
});