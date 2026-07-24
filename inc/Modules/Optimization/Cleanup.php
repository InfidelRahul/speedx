<?php
/**
 * Cleanup Module for WordPress Head and Resources
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Optimization;

/**
 * Class Cleanup
 *
 * Removes unnecessary WordPress output and optimizes resource loading.
 */
class Cleanup {

    /**
     * Initialize cleanup hooks.
     */
    public function init(): void {
        add_action('init', [$this, 'remove_head_tags']);
        add_action('wp_enqueue_scripts', [$this, 'deregister_unused_styles'], 100);
        add_filter('get_avatar', [$this, 'optimize_gravatar'], 10, 2);
    }

    /**
     * Remove unnecessary tags from <head>.
     */
    public function remove_head_tags(): void {
        // Remove generator tag
        remove_action('wp_head', 'wp_generator');
        
        // Remove WLW manifest
        remove_action('wp_head', 'wlwmanifest_link');
        
        // Remove RSD link
        remove_action('wp_head', 'rsd_link');
        
        // Remove shortlink
        remove_action('wp_head', 'wp_shortlink_wp_head');
        
        // Remove adjacent posts links (often unused)
        remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);
        
        // Remove REST API link if not needed for public access
        // remove_action('wp_head', 'rest_output_link_wp_head');
    }

    /**
     * Deregister unused styles/scripts to reduce HTTP requests.
     */
    public function deregister_unused_styles(): void {
        // Deregister block library CSS if not using Gutenberg on frontend
        if (!is_singular() || !has_blocks()) {
            wp_deregister_style('wp-block-library');
            wp_deregister_style('wp-block-library-theme');
        }

        // Deregister Dashicons for non-logged-in users
        if (!is_user_logged_in()) {
            wp_deregister_style('dashicons');
        }

        // Deregister classic theme comment reply JS if comments are closed
        if (is_singular() && !comments_open()) {
            wp_deregister_script('comment-reply');
        }
    }

    /**
     * Optimize Gravatar retrieval (placeholder for local caching logic).
     *
     * @param string $avatar Avatar HTML.
     * @param mixed  $id_or_email User ID or email.
     * @return string
     */
    public function optimize_gravatar(string $avatar, $id_or_email): string {
        // In a production environment, you might cache avatars locally
        // or replace them with placeholders until scrolled into view.
        // For now, we just return the original but this is the hook to do so.
        
        // Example: Add loading="lazy" to avatar img
        if (strpos($avatar, '<img') !== false) {
            $avatar = str_replace('<img', '<img loading="lazy"', $avatar);
        }
        
        return $avatar;
    }
}
