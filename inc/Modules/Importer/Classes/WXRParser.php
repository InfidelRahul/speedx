<?php
/**
 * WXR (WordPress eXtended RSS) Parser
 * 
 * Parses WordPress export XML files without requiring the default importer plugin.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Importer\Classes;

class WXRParser {
    
    /**
     * Parse WXR file
     * 
     * @param string $file_path Path to WXR file
     * @return array Parsed data
     */
    public function parse( $file_path ) {
        if ( ! file_exists( $file_path ) ) {
            throw new \Exception( __( 'Demo content file not found.', 'speedx' ) );
        }
        
        $xml = file_get_contents( $file_path );
        if ( empty( $xml ) ) {
            throw new \Exception( __( 'Could not read demo content file.', 'speedx' ) );
        }
        
        // Disable libxml errors and use internal handling
        libxml_use_internal_errors( true );
        
        $rss = simplexml_load_string( $xml );
        if ( ! $rss ) {
            $errors = libxml_get_errors();
            $error_messages = array_map( function( $e ) { return $e->message; }, $errors );
            throw new \Exception( __( 'Invalid XML format: ', 'speedx' ) . implode( ', ', $error_messages ) );
        }
        
        $data = [
            'posts'       => [],
            'attachments' => [],
            'terms'       => [],
        ];
        
        // Register namespaces
        $namespaces = $rss->getNamespaces( true );
        
        foreach ( $rss->channel->item as $item ) {
            $post_data = $this->parse_item( $item, $namespaces );
            
            if ( 'attachment' === $post_data['post_type'] ) {
                $data['attachments'][] = $post_data;
            } else {
                $data['posts'][] = $post_data;
            }
        }
        
        return $data;
    }
    
    /**
     * Parse single item
     */
    private function parse_item( $item, $namespaces ) {
        $post_data = [
            'post_title'   => (string) $item->title,
            'post_content' => (string) $item->children( $namespaces['content'] )->encoded,
            'post_excerpt' => (string) $item->children( $namespaces['excerpt'] )->encoded,
            'post_status'  => (string) $item->children( $namespaces['wp'] )->status,
            'post_name'    => (string) $item->children( $namespaces['wp'] )->post_name,
            'post_type'    => (string) $item->children( $namespaces['wp'] )->post_type,
            'meta'         => [],
            'terms'        => [],
        ];
        
        // Parse post meta
        if ( isset( $item->children( $namespaces['wp'] )->postmeta ) ) {
            foreach ( $item->children( $namespaces['wp'] )->postmeta as $meta ) {
                $key   = (string) $meta->children( $namespaces['wp'] )->meta_key;
                $value = (string) $meta->children( $namespaces['wp'] )->meta_value;
                if ( ! empty( $key ) ) {
                    $post_data['meta'][ $key ] = $value;
                }
            }
        }
        
        // Parse terms
        if ( isset( $item->children( $namespaces['wp'] )->term ) ) {
            foreach ( $item->children( $namespaces['wp'] )->term as $term ) {
                $taxonomy = (string) $term->children( $namespaces['wp'] )->term_taxonomy;
                $name     = (string) $term->children( $namespaces['wp'] )->term_name;
                
                if ( ! empty( $taxonomy ) && ! empty( $name ) ) {
                    $post_data['terms'][ $taxonomy ][] = [
                        'name' => $name,
                    ];
                }
            }
        }
        
        // Parse attachment URL for media import
        if ( 'attachment' === $post_data['post_type'] ) {
            $post_data['attachment_url'] = (string) $item->children( $namespaces['wp'] )->attachment_url;
        }
        
        return $post_data;
    }
}
