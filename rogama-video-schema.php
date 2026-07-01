<?php
/**
 * Plugin Name: Rogama Video Schema Auto
 * Description: Genera automáticamente VideoObject schema para vídeos de YouTube en entradas de WordPress (compatible con Yoast SEO).
 * Version: 1.0.0
 * Author: Rogama
 * Author URI: https://rogamainformatica.es
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('wpseo_schema_graph', function ($graph, $context) {

    if (!is_singular('post')) {
        return $graph;
    }

    global $post;

    if (empty($post->post_content)) {
        return $graph;
    }

    $content = $post->post_content;

    // Detectar YouTube (watch, embed, youtu.be)
    preg_match(
        '/(?:youtube\.com\/watch\?v=|youtube\.com\/embed\/|youtu\.be\/)([a-zA-Z0-9_-]+)/',
        $content,
        $matches
    );

    if (empty($matches[1])) {
        return $graph;
    }

    $video_id = $matches[1];

    // Evitar duplicados si ya existe VideoObject
    foreach ($graph as $item) {
        if (isset($item['@type']) && $item['@type'] === 'VideoObject') {
            return $graph;
        }
    }

    $video_schema = [
        '@type' => 'VideoObject',
        '@id' => get_permalink($post->ID) . '#video',
        'name' => get_the_title($post->ID),
        'description' => wp_strip_all_tags(get_the_excerpt($post->ID)),
        'thumbnailUrl' => "https://img.youtube.com/vi/{$video_id}/maxresdefault.jpg",
        'uploadDate' => get_the_date('c', $post->ID),
        'embedUrl' => "https://www.youtube.com/embed/{$video_id}",
        'contentUrl' => "https://www.youtube.com/watch?v={$video_id}"
    ];

    $graph[] = $video_schema;

    return $graph;

}, 20, 2);