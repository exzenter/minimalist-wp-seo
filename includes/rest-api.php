<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================
// REST API für MCP-Integration
// ============================================

add_action( 'rest_api_init', function () {
    $ns = 'exzent-seo/v1';

    // GET/POST redirects
    register_rest_route( $ns, '/redirects', [
        [
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => 'exzent_api_get_redirects',
            'permission_callback' => '__return_true',
        ],
        [
            'methods'             => WP_REST_Server::CREATABLE,
            'callback'            => 'exzent_api_set_redirects',
            'permission_callback' => fn() => current_user_can( 'manage_options' ),
            'args'                => [
                'redirects' => [ 'required' => true, 'type' => 'object' ],
            ],
        ],
    ] );

    // GET/POST schema settings
    register_rest_route( $ns, '/schema-settings', [
        [
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => 'exzent_api_get_schema_settings',
            'permission_callback' => '__return_true',
        ],
        [
            'methods'             => WP_REST_Server::CREATABLE,
            'callback'            => 'exzent_api_update_schema_settings',
            'permission_callback' => fn() => current_user_can( 'manage_options' ),
        ],
    ] );

    // GET/POST per-post SEO fields
    register_rest_route( $ns, '/post/(?P<id>\d+)/seo', [
        [
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => 'exzent_api_get_post_seo',
            'permission_callback' => '__return_true',
            'args'                => [ 'id' => [ 'validate_callback' => fn( $v ) => is_numeric( $v ) ] ],
        ],
        [
            'methods'             => WP_REST_Server::CREATABLE,
            'callback'            => 'exzent_api_update_post_seo',
            'permission_callback' => function ( $request ) {
                return current_user_can( 'edit_post', (int) $request['id'] );
            },
            'args'                => [ 'id' => [ 'validate_callback' => fn( $v ) => is_numeric( $v ) ] ],
        ],
    ] );
} );

// ---- Redirects ----

function exzent_api_get_redirects() {
    return rest_ensure_response( get_option( 'exzent_redirects', exzent_default_redirects() ) );
}

function exzent_api_set_redirects( WP_REST_Request $request ) {
    $redirects = $request->get_param( 'redirects' );
    $clean     = [];
    foreach ( (array) $redirects as $from => $to ) {
        $clean[ sanitize_text_field( $from ) ] = sanitize_text_field( $to );
    }
    update_option( 'exzent_redirects', $clean );
    return rest_ensure_response( [ 'updated' => true, 'redirects' => $clean ] );
}

// ---- Schema Settings ----

function exzent_api_get_schema_settings() {
    $keys = [
        'org_name', 'org_url', 'org_logo', 'org_description', 'org_telephone',
        'org_price_range', 'org_hours', 'org_address_locality', 'org_address_region',
        'org_postal_code', 'org_country', 'org_lat', 'org_lng',
        'og_default_image', 'twitter_handle',
    ];
    $data = [];
    foreach ( $keys as $key ) {
        $data[ $key ] = get_option( 'exzent_' . $key, '' );
    }
    $social_raw    = get_option( 'exzent_org_social', '' );
    $data['org_social'] = array_filter( array_map( 'trim', explode( "\n", $social_raw ) ) );
    return rest_ensure_response( $data );
}

function exzent_api_update_schema_settings( WP_REST_Request $request ) {
    $scalar_keys = [
        'org_name', 'org_url', 'org_logo', 'org_description', 'org_telephone',
        'org_price_range', 'org_hours', 'org_address_locality', 'org_address_region',
        'org_postal_code', 'org_country', 'org_lat', 'org_lng',
        'og_default_image', 'twitter_handle',
    ];
    $updated = [];
    foreach ( $scalar_keys as $key ) {
        $val = $request->get_param( $key );
        if ( $val !== null ) {
            update_option( 'exzent_' . $key, sanitize_text_field( $val ) );
            $updated[] = $key;
        }
    }
    // Social links as array
    $social = $request->get_param( 'org_social' );
    if ( $social !== null ) {
        $lines = is_array( $social ) ? $social : explode( "\n", $social );
        update_option( 'exzent_org_social', implode( "\n", array_filter( array_map( 'sanitize_text_field', $lines ) ) ) );
        $updated[] = 'org_social';
    }
    return rest_ensure_response( [ 'updated' => $updated ] );
}

// ---- Per-Post SEO ----

function exzent_api_get_post_seo( WP_REST_Request $request ) {
    $id   = (int) $request['id'];
    $post = get_post( $id );
    if ( ! $post ) {
        return new WP_Error( 'not_found', 'Post not found', [ 'status' => 404 ] );
    }
    return rest_ensure_response( [
        'id'               => $id,
        'title'            => get_the_title( $id ),
        'custom_title'     => get_post_meta( $id, '_custom_title', true ),
        'meta_description' => get_post_meta( $id, '_meta_description', true ),
        'json_ld_schema'   => get_post_meta( $id, 'json_ld_schema', true ),
        'permalink'        => get_permalink( $id ),
    ] );
}

function exzent_api_update_post_seo( WP_REST_Request $request ) {
    $id   = (int) $request['id'];
    $post = get_post( $id );
    if ( ! $post ) {
        return new WP_Error( 'not_found', 'Post not found', [ 'status' => 404 ] );
    }
    $updated = [];

    $custom_title = $request->get_param( 'custom_title' );
    if ( $custom_title !== null ) {
        $v = sanitize_text_field( $custom_title );
        $v ? update_post_meta( $id, '_custom_title', $v ) : delete_post_meta( $id, '_custom_title' );
        $updated[] = 'custom_title';
    }

    $meta_desc = $request->get_param( 'meta_description' );
    if ( $meta_desc !== null ) {
        $v = sanitize_text_field( $meta_desc );
        $v ? update_post_meta( $id, '_meta_description', $v ) : delete_post_meta( $id, '_meta_description' );
        $updated[] = 'meta_description';
    }

    $json_ld = $request->get_param( 'json_ld_schema' );
    if ( $json_ld !== null ) {
        $v = wp_unslash( $json_ld );
        if ( empty( $v ) || json_decode( $v ) !== null ) {
            update_post_meta( $id, 'json_ld_schema', $v );
            $updated[] = 'json_ld_schema';
        } else {
            return new WP_Error( 'invalid_json', 'json_ld_schema enthält kein valides JSON', [ 'status' => 400 ] );
        }
    }

    return rest_ensure_response( [ 'id' => $id, 'updated' => $updated ] );
}
