<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'template_redirect', function () {
    $redirects = get_option( 'exzent_redirects', exzent_default_redirects() );
    $path = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
    if ( isset( $redirects[ $path ] ) ) {
        wp_redirect( home_url( $redirects[ $path ] ), 301 );
        exit;
    }
} );
