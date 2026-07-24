<?php
/**
 * Final Polish & Optimization Module
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Optimization;

/**
 * Class Optimization
 *
 * Aggregates performance tweaks, database cleanup, and resource management.
 */
class Optimization {

    /**
     * Initialize the module.
     */
    public function init(): void {
        add_action('wp_head', [$this, 'add_resource_hints'], 1);
        add_action('wp_loaded', [$this, 'cleanup_database']);
        add_action('wp_enqueue_scripts', [$this, 'manage_assets'], 100);
        
        // Disable bloat
        $this->disable_emojis();
        $this->disable_xml_rpc();
        $this->limit_revisions();
    }

    /**
     * Add DNS prefetch and preconnect hints.
     */
    public function add_resource_hints(): void {
        // DNS Prefetch
        echo '<link rel="dns-prefetch" href="//fonts.googleapis.com">' . "\n";
        echo '<link rel="dns-prefetch" href="//s.w.org">' . "\n";
        echo '<link rel="dns-prefetch" href="//www.gravatar.com">' . "\n";

        // Preconnect for Google Fonts
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    }

    /**
     * Database cleanup: limit revisions, clean trash.
     */
    public function cleanup_database(): void {
        // Limit revisions to 5
        if (!defined('WP_POST_REVISIONS')) {
            define('WP_POST_REVISIONS', 5);
        }

        // Clean trash older than 30 days
        if (wp_trash_deleted_posts()) {
            error_log('SpeedX: Cleaned old trashed posts.');
        }
    }

    /**
     * Manage script loading strategies (defer/async).
     */
    public function manage_assets(): void {
        // Defer non-critical scripts
        add_filter('script_loader_tag', [$this, 'defer_script_loading'], 10, 3);
        
        // Remove query strings from static resources for better caching
        add_filter('script_loader_src', [$this, 'remove_version_query_string'], 15, 1);
        add_filter('style_loader_src', [$this, 'remove_version_query_string'], 15, 1);
    }

    /**
     * Add defer attribute to scripts.
     */
    public function defer_script_loading(string $tag, string $handle, string $src): string {
        $defer_handles = ['comment-reply', 'wp-embed'];
        if (in_array($handle, $defer_handles, true)) {
            return str_replace(' src', ' defer="defer" src', $tag);
        }
        return $tag;
    }

    /**
     * Remove version query strings from static resources.
     */
    public function remove_version_query_string(string $src): string {
        if (strpos($src, '?ver=')) {
            $src = remove_query_arg('ver', $src);
        }
        return $src;
    }

    /**
     * Disable WordPress emojis.
     */
    private function disable_emojis(): void {
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('wp_print_styles', 'print_emoji_styles');
        remove_action('admin_print_styles', 'print_emoji_styles');
        remove_filter('the_content_feed', 'wp_staticize_emoji');
        remove_filter('comment_text_rss', 'wp_staticize_emoji');
        remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
        add_filter('emoji_svg_url', '__return_false');
    }

    /**
     * Disable XML-RPC for security/performance.
     */
    private function disable_xml_rpc(): void {
        add_filter('xmlrpc_enabled', '__return_false');
        add_filter('xmlrpc_methods', '__return_empty_array');
    }

    /**
     * Limit post revisions.
     */
    private function limit_revisions(): void {
        if (!defined('WP_POST_REVISIONS')) {
            define('WP_POST_REVISIONS', 5);
        }
    }
}
