<?php
/**
 * ACF Field Groups Registration
 *
 * Registers core field groups programmatically for speed and reliability.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\ACF;

/**
 * Class Field_Groups
 */
class Field_Groups {

    /**
     * Initialize field groups.
     */
    public function init(): void {
        if ( ! function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

        add_action( 'init', [ $this, 'register_hero_section' ] );
        add_action( 'init', [ $this, 'register_feature_grid' ] );
        add_action( 'init', [ $this, 'register_team_member' ] );
    }

    /**
     * Register Hero Section field group.
     */
    public function register_hero_section(): void {
        acf_add_local_field_group( [
            'key'    => 'group_speedx_hero',
            'title'  => 'Hero Section',
            'fields' => [
                [
                    'key'       => 'field_hero_title',
                    'label'     => 'Hero Title',
                    'name'      => 'hero_title',
                    'type'      => 'text',
                    'required'  => 1,
                ],
                [
                    'key'       => 'field_hero_subtitle',
                    'label'     => 'Hero Subtitle',
                    'name'      => 'hero_subtitle',
                    'type'      => 'textarea',
                ],
                [
                    'key'       => 'field_hero_button_text',
                    'label'     => 'Button Text',
                    'name'      => 'hero_button_text',
                    'type'      => 'text',
                ],
                [
                    'key'       => 'field_hero_button_url',
                    'label'     => 'Button URL',
                    'name'      => 'hero_button_url',
                    'type'      => 'url',
                ],
                [
                    'key'       => 'field_hero_background',
                    'label'     => 'Background Image',
                    'name'      => 'hero_background',
                    'type'      => 'image',
                    'return_format' => 'url',
                ],
            ],
            'location' => [
                [
                    [
                        'param'    => 'page_type',
                        'operator' => '==',
                        'value'    => 'front_page',
                    ],
                ],
            ],
            'menu_order' => 0,
            'position'   => 'acf_after_title',
            'style'      => 'default',
        ] );
    }

    /**
     * Register Feature Grid field group.
     */
    public function register_feature_grid(): void {
        acf_add_local_field_group( [
            'key'    => 'group_speedx_features',
            'title'  => 'Feature Grid',
            'fields' => [
                [
                    'key'       => 'field_features_repeater',
                    'label'     => 'Features',
                    'name'      => 'features_repeater',
                    'type'      => 'repeater',
                    'layout'    => 'block',
                    'sub_fields' => [
                        [
                            'key'   => 'field_feature_icon',
                            'label' => 'Icon Class',
                            'name'  => 'feature_icon',
                            'type'  => 'text',
                        ],
                        [
                            'key'   => 'field_feature_title',
                            'label' => 'Title',
                            'name'  => 'feature_title',
                            'type'  => 'text',
                        ],
                        [
                            'key'   => 'field_feature_desc',
                            'label' => 'Description',
                            'name'  => 'feature_description',
                            'type'  => 'textarea',
                        ],
                    ],
                ],
            ],
            'location' => [
                [
                    [
                        'param'    => 'post_type',
                        'operator' => '==',
                        'value'    => 'page',
                    ],
                ],
            ],
            'menu_order' => 1,
            'position'   => 'normal',
        ] );
    }

    /**
     * Register Team Member field group.
     */
    public function register_team_member(): void {
        acf_add_local_field_group( [
            'key'    => 'group_speedx_team',
            'title'  => 'Team Member Details',
            'fields' => [
                [
                    'key'       => 'field_team_position',
                    'label'     => 'Position',
                    'name'      => 'team_position',
                    'type'      => 'text',
                ],
                [
                    'key'       => 'field_team_bio',
                    'label'     => 'Biography',
                    'name'      => 'team_bio',
                    'type'      => 'wysiwyg',
                ],
                [
                    'key'       => 'field_team_social',
                    'label'     => 'Social Links',
                    'name'      => 'team_social',
                    'type'      => 'repeater',
                    'sub_fields' => [
                        [
                            'key'   => 'field_social_network',
                            'label' => 'Network',
                            'name'  => 'social_network',
                            'type'  => 'select',
                            'choices' => [
                                'facebook'  => 'Facebook',
                                'twitter'   => 'Twitter',
                                'linkedin'  => 'LinkedIn',
                                'instagram' => 'Instagram',
                            ],
                        ],
                        [
                            'key'   => 'field_social_url',
                            'label' => 'URL',
                            'name'  => 'social_url',
                            'type'  => 'url',
                        ],
                    ],
                ],
            ],
            'location' => [
                [
                    [
                        'param'    => 'post_type',
                        'operator' => '==',
                        'value'    => 'team_member', // Custom post type example
                    ],
                ],
            ],
            'menu_order' => 0,
            'position'   => 'normal',
        ] );
    }
}
