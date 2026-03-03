<?php
/**
 * Plugin Name: Bizzeee Legal Pages
 * Description: Impressum und Datenschutz Seiten für bizzeee.com
 * Version: 1.2.0
 * Author: Bizzeee
 * Text Domain: bizzeee-legal
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'BL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'BL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Legal-Seiten direkt per URL abfangen.
 * Nutzt wp Hook statt Rewrite Rules - funktioniert zuverlaessig
 * auch wenn WordPress-Seiten mit gleichen Slugs existieren.
 */
add_action( 'wp', 'bl_intercept_legal_pages', -1 );

function bl_intercept_legal_pages() {
    if ( is_admin() || wp_doing_ajax() ) {
        return;
    }

    $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '';
    $path = trim( parse_url( $request_uri, PHP_URL_PATH ), '/' );

    // Home-Pfad entfernen falls WordPress in einem Unterverzeichnis laeuft
    $home_path = trim( parse_url( home_url(), PHP_URL_PATH ), '/' );
    if ( ! empty( $home_path ) && strpos( $path, $home_path . '/' ) === 0 ) {
        $path = substr( $path, strlen( $home_path ) + 1 );
    }

    $legal_pages = array(
        'impressum'   => BL_PLUGIN_DIR . 'public/views/impressum.php',
        'datenschutz' => BL_PLUGIN_DIR . 'public/views/datenschutz.php',
        'agb'         => BL_PLUGIN_DIR . 'public/views/agb.php',
    );

    if ( isset( $legal_pages[ $path ] ) && file_exists( $legal_pages[ $path ] ) ) {
        include $legal_pages[ $path ];
        exit;
    }
}
