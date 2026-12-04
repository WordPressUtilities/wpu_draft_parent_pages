<?php
defined('ABSPATH') || die;
/*
Plugin Name: WPU Draft Parent Pages
Description: Allow draft pages as parent pages
Plugin URI: https://github.com/WordPressUtilities/wpu_draft_parent_pages
Update URI: https://github.com/WordPressUtilities/wpu_draft_parent_pages
Version: 0.1.0
Author: Darklg
Author URI: https://darklg.me/
Text Domain: wpu_draft_parent_pages
Requires at least: 6.9
Requires PHP: 8.0
Network: Optional
Domain Path: /lang
License: MIT License
License URI: https://opensource.org/licenses/MIT
*/

class wpu_draft_parent_pages {

    public function __construct() {
        add_filter('page_attributes_dropdown_pages_args', array(&$this, 'dropdown_args'), 10, 1);
        add_filter('quick_edit_dropdown_pages_args', array(&$this, 'dropdown_args'), 10, 1);
        add_filter('wp_insert_post_data', array(&$this, 'wp_insert_post_data'), 10, 1);
        add_action('admin_notices', array(&$this, 'admin_notices'));
        add_action('init', array(&$this, 'load_plugin_textdomain'));
    }

    public function load_plugin_textdomain() {
        $lang_dir = dirname(plugin_basename(__FILE__)) . '/lang/';
        if (strpos(__DIR__, 'mu-plugins') !== false) {
            load_muplugin_textdomain('wpu_draft_parent_pages', $lang_dir);
        } else {
            load_plugin_textdomain('wpu_draft_parent_pages', false, $lang_dir);
        }
    }

    /* Allow drafts in parent dropdowns */
    public function dropdown_args($args) {
        $args['post_status'] = array('publish', 'draft');
        return $args;
    }

    /* Prevent publishing a page under a draft parent */
    public function wp_insert_post_data($data) {
        if ($data['post_type'] != 'page' || !in_array($data['post_status'], array('publish', 'future'))) {
            return $data;
        }
        if (!$data['post_parent'] || get_post_status($data['post_parent']) != 'draft') {
            return $data;
        }
        $data['post_status'] = 'draft';
        return $data;
    }

    public function admin_notices() {
        $screen = get_current_screen();
        if (!$screen || $screen->base != 'post' || $screen->post_type != 'page') {
            return;
        }
        $post = get_post();
        if (!$post) {
            return;
        }

        /* Child blocked by a draft parent */
        if ($post->post_parent && get_post_status($post->post_parent) == 'draft') {
            echo '<div class="notice notice-info"><p>' . esc_html__('This page cannot be published while its parent page is a draft.', 'wpu_draft_parent_pages') . '</p></div>';
        }

        /* Draft parent with published children */
        if ($post->post_status != 'draft') {
            return;
        }
        $children = get_posts(array(
            'post_type' => 'page',
            'post_parent' => $post->ID,
            'post_status' => 'publish',
            'fields' => 'ids',
            'posts_per_page' => -1
        ));
        if (!$children) {
            return;
        }
        echo '<div class="notice notice-warning"><p>' . esc_html(sprintf(_n('%d published subpage has a broken URL while this page is a draft.', '%d published subpages have a broken URL while this page is a draft.', count($children), 'wpu_draft_parent_pages'), count($children))) . '</p></div>';
    }
}

$wpu_draft_parent_pages = new wpu_draft_parent_pages();
