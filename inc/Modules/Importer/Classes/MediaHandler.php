<?php
/**
 * Media Handler for Demo Import
 * 
 * Downloads remote images and creates local attachments with all image sizes.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Importer\Classes;

class MediaHandler {
    
    /**
     * Import attachments
     * 
     * @param array $attachments Array of attachment data
     * @return array Map of old IDs to new IDs
     */
    public function import( $attachments ) {
        $media_map = [];
        
        foreach ( $attachments as $attachment ) {
            if ( empty( $attachment['attachment_url'] ) ) {
                continue;
            }
            
            $new_id = $this->import_single( $attachment );
            
            if ( $new_id && ! is_wp_error( $new_id ) ) {
                // Try to get old ID from post_name or meta
                $old_id = $this->extract_old_id( $attachment );
                if ( $old_id ) {
                    $media_map[ $old_id ] = $new_id;
                }
            }
        }
        
        return $media_map;
    }
    
    /**
     * Import single attachment
     */
    private function import_single( $attachment ) {
        $url = $attachment['attachment_url'];
        
        // Download file
        $file_array = [];
        $file_array['name'] = basename( parse_url( $url, PHP_URL_PATH ) );
        
        $download = download_url( $url );
        
        if ( is_wp_error( $download ) ) {
            return $download;
        }
        
        $file_array['tmp_name'] = $download;
        
        // Insert attachment
        $post_data = [
            'post_title'   => $attachment['post_title'],
            'post_content' => $attachment['post_content'],
            'post_excerpt' => $attachment['post_excerpt'],
            'post_status'  => 'inherit',
        ];
        
        $id = media_handle_sideload( $file_array, 0, $attachment['post_title'], $post_data );
        
        if ( is_wp_error( $id ) ) {
            @unlink( $file_array['tmp_name'] );
            return $id;
        }
        
        // Update alt text if available
        if ( ! empty( $attachment['meta']['_wp_attachment_image_alt'] ) ) {
            update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $attachment['meta']['_wp_attachment_image_alt'] ) );
        }
        
        return $id;
    }
    
    /**
     * Extract old ID from attachment data
     */
    private function extract_old_id( $attachment ) {
        // Try post_name first (often contains ID)
        if ( ! empty( $attachment['post_name'] ) && preg_match( '/^(\d+)$/', $attachment['post_name'], $matches ) ) {
            return (int) $matches[1];
        }
        
        // Try meta
        if ( ! empty( $attachment['meta']['_wp_attachment_metadata'] ) ) {
            $meta = maybe_unserialize( $attachment['meta']['_wp_attachment_metadata'] );
            if ( isset( $meta['image_meta']['created_timestamp'] ) ) {
                // Fallback: use hash of URL as pseudo-ID mapping
                return md5( $attachment['attachment_url'] );
            }
        }
        
        return false;
    }
}
