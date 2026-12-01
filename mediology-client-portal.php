<?php
/**
 * Plugin Name: Mediology Client Portal
 * Description: A minimal private project dashboard for WordPress clients.
 * Version: 0.1.0
 * Requires PHP: 7.4
 * License: MIT
 */
if (!defined('ABSPATH')) { exit; }
add_action('init', function () {
    register_post_type('mcp_project', [
        'label' => 'Client Projects', 'public' => false, 'show_ui' => true,
        'show_in_rest' => false, 'supports' => ['title', 'editor'],
        'capability_type' => 'post', 'map_meta_cap' => true,
        'capabilities' => array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts','delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts','create_posts'], 'manage_options'),
    ]);
});
add_action('add_meta_boxes_mcp_project', function () {
    add_meta_box('mcp_assignment', 'Client assignment', function ($post) {
        wp_nonce_field('mcp_assignment_save', 'mcp_nonce');
        echo '<label for="mcp_client">WordPress user ID</label> ';
        echo '<input id="mcp_client" name="mcp_client" type="number" min="0" value="' . esc_attr(get_post_meta($post->ID, '_mcp_client', true)) . '">';
        echo '<p>Use 0 to leave this project unassigned.</p>';
    }, 'mcp_project');
});
add_action('save_post_mcp_project', function ($id) {
    if (!current_user_can('manage_options') || wp_is_post_revision($id) || wp_is_post_autosave($id)) { return; }
    if (!isset($_POST['mcp_nonce'], $_POST['mcp_client']) || !is_string($_POST['mcp_nonce']) || !is_string($_POST['mcp_client'])) { return; }
    if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['mcp_nonce'])), 'mcp_assignment_save')) { return; }
    $client = absint($_POST['mcp_client']);
    if ($client && !get_userdata($client)) { return; }
    update_post_meta($id, '_mcp_client', $client);
});
add_shortcode('mediology_client_portal', function () {
    if (!is_user_logged_in()) { return '<p>Please sign in to view your projects.</p>'; }
    $uid = get_current_user_id();
    $projects = get_posts(['post_type' => 'mcp_project', 'post_status' => 'publish', 'numberposts' => -1, 'meta_key' => '_mcp_client', 'meta_value' => (string) $uid, 'suppress_filters' => true]);
    $html = '<section class="mcp-portal"><h2>Your projects</h2>';
    foreach ($projects as $project) {
        if ((int) get_post_meta($project->ID, '_mcp_client', true) !== $uid) { continue; }
        $html .= '<article><h3>' . esc_html($project->post_title) . '</h3><div>' . wp_kses_post(wpautop($project->post_content)) . '</div></article>';
    }
    if (!$projects) { $html .= '<p>No projects assigned.</p>'; }
    return $html . '</section>';
});
