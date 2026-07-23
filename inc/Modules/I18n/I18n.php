<?php
/**
 * Internationalization (i18n) Module
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\I18n;

/**
 * Class I18n
 *
 * Handles text domain loading and translation utilities.
 */
class I18n {

    /**
     * Initialize the module.
     *
     * @since 1.0.0
     */
    public function init(): void {
        add_action('after_setup_theme', [$this, 'load_textdomain']);
        add_filter('theme_locale', [$this, 'filter_locale'], 10, 2);
    }

    /**
     * Load theme text domain.
     *
     * @since 1.0.0
     */
    public function load_textdomain(): void {
        load_theme_textdomain(
            'speedx',
            get_template_directory() . '/languages'
        );
    }

    /**
     * Filter locale for theme-specific translations.
     *
     * @param string $locale The current locale.
     * @param string $domain The text domain.
     * @return string Modified locale.
     * @since 1.0.0
     */
    public function filter_locale(string $locale, string $domain): string {
        if ($domain === 'speedx') {
            // Allow plugins like WPML/Polylang to override
            return apply_filters('speedx_theme_locale', $locale);
        }
        return $locale;
    }

    /**
     * Translate and sanitize array arguments.
     *
     * @param array $args Array of arguments to translate.
     * @return array Translated arguments.
     * @since 1.0.0
     */
    public static function translate_args(array $args): array {
        foreach ($args as $key => $value) {
            if (is_string($value) && !empty($value)) {
                $args[$key] = sanitize_text_field(translate($value, 'speedx'));
            }
        }
        return $args;
    }
}
