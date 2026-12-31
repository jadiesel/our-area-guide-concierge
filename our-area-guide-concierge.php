<?php
/**
 * Plugin Name:       Our Area Guide Concierge
 * Plugin URI:        https://ourareaguide.com/for-hosts/
 * Description:       Embed the free Our Area Guide Local Concierge widget via shortcode or Gutenberg block. Zero external JS dependencies, zero database tables.
 * Version:           1.0.1
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Our Area Guide
 * Author URI:        https://ourareaguide.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       our-area-guide-concierge
 *
 * TODO(wp.org): Replace readme.txt Contributors `ourareaguide` with the real
 * WordPress.org username before Plugin Directory submission.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('OAG_CONCIERGE_VERSION', '1.0.1');
define('OAG_CONCIERGE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('OAG_CONCIERGE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('OAG_CONCIERGE_ORIGIN', 'https://ourareaguide.com');

/**
 * Allowed region slugs (must stay in sync with live Our Area Guide regions).
 *
 * @return string[]
 */
function oag_concierge_regions() {
    return array(
        'flathead-valley',
        'bozeman-big-sky',
        'missoula-bitterroot',
        'cedar-rapids-iowa-city',
        'north-georgia-blue-ridge',
        'pigeon-forge-gatlinburg',
        'savannah-coastal-georgia',
    );
}

/**
 * Sanitize kebab-case slug: 2–64 chars of [a-z0-9-].
 *
 * @param mixed $raw Raw input.
 * @return string Empty string when invalid.
 */
function oag_concierge_sanitize_slug($raw) {
    if (!is_string($raw)) {
        return '';
    }
    $value = strtolower(trim($raw));
    if (!preg_match('/^[a-z0-9-]{2,64}$/', $value)) {
        return '';
    }
    return $value;
}

/**
 * Sanitize theme: auto|dark|light.
 *
 * @param mixed $raw Raw input.
 * @return string
 */
function oag_concierge_sanitize_theme($raw) {
    $value = is_string($raw) ? strtolower(trim($raw)) : '';
    if (in_array($value, array('auto', 'dark', 'light'), true)) {
        return $value;
    }
    return 'dark';
}

/**
 * Sanitize 6-char accent hex without #.
 *
 * @param mixed $raw Raw input.
 * @return string Empty when invalid.
 */
function oag_concierge_sanitize_accent($raw) {
    if (!is_string($raw)) {
        return '';
    }
    $value = ltrim(trim($raw), '#');
    if (preg_match('/^[0-9a-fA-F]{6}$/', $value)) {
        return $value;
    }
    return '';
}

/**
 * Sanitize hide tokens (comma-separated). Currently `lodging`.
 *
 * @param mixed $raw Raw input.
 * @return string Empty when none allowed.
 */
function oag_concierge_sanitize_hide($raw) {
    if (!is_string($raw)) {
        return '';
    }
    $parts = preg_split('/[,+\s]+/', strtolower(trim($raw)));
    if (!is_array($parts)) {
        return '';
    }
    $allowed = array('lodging');
    $out = array();
    foreach ($parts as $part) {
        $token = trim($part);
        if ($token !== '' && in_array($token, $allowed, true) && !in_array($token, $out, true)) {
            $out[] = $token;
        }
    }
    return implode(',', $out);
}

/**
 * Sanitize border radius 0–24.
 *
 * @param mixed $raw Raw input.
 * @return int
 */
function oag_concierge_sanitize_radius($raw) {
    if (is_numeric($raw)) {
        $n = (int) $raw;
        if ($n >= 0 && $n <= 24) {
            return $n;
        }
    }
    return 12;
}

/**
 * Build sanitized embed iframe URL.
 *
 * @param array $atts Shortcode/block attributes.
 * @return string|null Absolute embed URL or null when region invalid.
 */
function oag_concierge_embed_url($atts) {
    $region = oag_concierge_sanitize_slug(isset($atts['region']) ? $atts['region'] : '');
    if ($region === '' || !in_array($region, oag_concierge_regions(), true)) {
        return null;
    }

    $query = array();
    $partner = oag_concierge_sanitize_slug(isset($atts['partner']) ? $atts['partner'] : '');
    if ($partner !== '') {
        $query['partner'] = $partner;
    }
    $town = oag_concierge_sanitize_slug(isset($atts['town']) ? $atts['town'] : '');
    if ($town !== '') {
        $query['town'] = $town;
    }
    $theme = oag_concierge_sanitize_theme(isset($atts['theme']) ? $atts['theme'] : 'dark');
    $query['theme'] = $theme;
    $accent = oag_concierge_sanitize_accent(isset($atts['accent']) ? $atts['accent'] : '');
    if ($accent !== '') {
        $query['accent'] = $accent;
    }
    $radius = oag_concierge_sanitize_radius(isset($atts['radius']) ? $atts['radius'] : 12);
    $query['radius'] = (string) $radius;
    $hide = oag_concierge_sanitize_hide(isset($atts['hide']) ? $atts['hide'] : '');
    if ($hide !== '') {
        $query['hide'] = $hide;
    }

    $base = OAG_CONCIERGE_ORIGIN . '/embed/' . rawurlencode($region) . '/concierge/';
    return add_query_arg($query, $base);
}

/**
 * Render the Concierge iframe markup.
 *
 * @param array $atts Attributes.
 * @return string Safe HTML.
 */
function oag_concierge_render_iframe($atts) {
    $url = oag_concierge_embed_url($atts);
    if ($url === null) {
        return '<!-- Our Area Guide Concierge: invalid or missing region -->';
    }

    $title = 'Our Area Guide Local Concierge';
    $html  = '<div class="oag-concierge-embed" style="width:100%;max-width:100%;">';
    $html .= '<iframe';
    $html .= ' src="' . esc_url($url) . '"';
    $html .= ' title="' . esc_attr($title) . '"';
    $html .= ' loading="lazy"';
    $html .= ' referrerpolicy="no-referrer-when-downgrade"';
    $html .= ' style="width:100%;height:240px;border:0;display:block;"';
    $html .= ' allow="clipboard-write"';
    $html .= '></iframe>';
    $html .= '</div>';
    return $html;
}

/**
 * Shortcode: [oag_concierge region="flathead-valley" town="" partner="" theme="auto" accent="" radius="12" hide="lodging"]
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function oag_concierge_shortcode($atts) {
    $atts = shortcode_atts(
        array(
            'region'  => '',
            'town'    => '',
            'partner' => '',
            'theme'   => 'dark',
            'accent'  => '',
            'radius'  => '12',
            'hide'    => 'lodging',
        ),
        $atts,
        'oag_concierge'
    );
    return oag_concierge_render_iframe($atts);
}
add_shortcode('oag_concierge', 'oag_concierge_shortcode');

/**
 * Register Gutenberg block (editor script is vanilla JS, zero npm deps).
 */
function oag_concierge_register_block() {
    $asset_path = OAG_CONCIERGE_PLUGIN_DIR . 'block/block.js';
    if (!file_exists($asset_path)) {
        return;
    }

    wp_register_script(
        'oag-concierge-block',
        OAG_CONCIERGE_PLUGIN_URL . 'block/block.js',
        array('wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-i18n'),
        OAG_CONCIERGE_VERSION,
        true
    );

    wp_localize_script(
        'oag-concierge-block',
        'oagConciergeBlock',
        array(
            'regions' => oag_concierge_regions(),
            'origin'  => OAG_CONCIERGE_ORIGIN,
        )
    );

    register_block_type(
        OAG_CONCIERGE_PLUGIN_DIR . 'block',
        array(
            'editor_script'   => 'oag-concierge-block',
            'render_callback' => 'oag_concierge_render_block',
        )
    );
}
add_action('init', 'oag_concierge_register_block');

/**
 * Server-side block render callback.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function oag_concierge_render_block($attributes) {
    $atts = array(
        'region'  => isset($attributes['region']) ? $attributes['region'] : '',
        'town'    => isset($attributes['town']) ? $attributes['town'] : '',
        'partner' => isset($attributes['partner']) ? $attributes['partner'] : '',
        'theme'   => isset($attributes['theme']) ? $attributes['theme'] : 'dark',
        'accent'  => isset($attributes['accent']) ? $attributes['accent'] : '',
        'radius'  => isset($attributes['radius']) ? $attributes['radius'] : 12,
        'hide'    => isset($attributes['hide']) ? $attributes['hide'] : 'lodging',
    );
    return oag_concierge_render_iframe($atts);
}
