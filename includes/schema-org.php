<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================
// SCHEMA.ORG STRUCTURED DATA
// ============================================

add_action( 'wp_head', 'exzent_schema_org_markup', 2 );
function exzent_schema_org_markup() {
    $name        = get_option( 'exzent_org_name', 'EXZENT' );
    $url         = get_option( 'exzent_org_url', home_url( '/' ) );
    $logo        = get_option( 'exzent_org_logo', '' );
    $description = get_option( 'exzent_org_description', '' );
    $telephone   = get_option( 'exzent_org_telephone', '' );
    $price_range = get_option( 'exzent_org_price_range', '€€€' );
    $hours       = get_option( 'exzent_org_hours', 'Mo-Fr 10:00-22:00' );
    $locality    = get_option( 'exzent_org_address_locality', 'Würzburg' );
    $region      = get_option( 'exzent_org_address_region', 'Bayern' );
    $postal      = get_option( 'exzent_org_postal_code', '97082' );
    $country     = get_option( 'exzent_org_country', 'DE' );
    $lat         = get_option( 'exzent_org_lat', '49.7913' );
    $lng         = get_option( 'exzent_org_lng', '9.9534' );
    $social_raw  = get_option( 'exzent_org_social', '' );
    $social      = array_filter( array_map( 'trim', explode( "\n", $social_raw ) ) );

    $address = [
        '@type'           => 'PostalAddress',
        'addressLocality' => $locality,
        'addressRegion'   => $region,
        'postalCode'      => $postal,
        'addressCountry'  => $country,
    ];

    $schema = [];

    // Organization
    $org = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Organization',
        'name'        => $name,
        'url'         => $url,
        'description' => $description,
        'address'     => $address,
    ];
    if ( $logo )      $org['logo']    = $logo;
    if ( $telephone ) $org['telephone'] = $telephone;
    if ( $social )    $org['sameAs']  = array_values( $social );
    $schema[] = $org;

    // Local Business
    $biz = [
        '@context'     => 'https://schema.org',
        '@type'        => 'ProfessionalService',
        'name'         => $name . ' Webagentur',
        'priceRange'   => $price_range,
        'address'      => $address,
        'geo'          => [ '@type' => 'GeoCoordinates', 'latitude' => $lat, 'longitude' => $lng ],
        'url'          => $url,
        'openingHours' => $hours,
        'areaServed'   => [ $locality, 'Deutschland' ],
    ];
    if ( $logo )      $biz['image']     = $logo;
    if ( $telephone ) $biz['telephone'] = $telephone;
    $schema[] = $biz;

    // WebSite
    $schema[] = [
        '@context'        => 'https://schema.org',
        '@type'           => 'WebSite',
        'name'            => $name,
        'url'             => $url,
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => home_url( '/?s={search_term_string}' ),
            'query-input' => 'required name=search_term_string',
        ],
    ];

    // Breadcrumbs + per-page schemas
    if ( is_singular() ) {
        global $post;

        // Per-post custom JSON-LD
        $custom_schema = get_post_meta( $post->ID, 'json_ld_schema', true );
        if ( ! empty( $custom_schema ) ) {
            $decoded = json_decode( $custom_schema, true );
            if ( $decoded ) $schema[] = $decoded;
        }

        // Breadcrumbs
        $schema[] = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                [ '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ],
                [ '@type' => 'ListItem', 'position' => 2, 'name' => get_the_title(), 'item' => get_permalink() ],
            ],
        ];

        // Service pages
        if ( is_page() ) {
            $service_pages = [
                'webdesign-wurzburg'                    => 'Web Design & Entwicklung',
                'wordpress-agentur-wurzburg'            => 'WordPress Entwicklung',
                'woocommerce-profis-wuerzburg'          => 'WooCommerce Shop-Entwicklung',
                'seo-aio-ads-agentur-beratung-wurzburg' => 'SEO & Online Marketing',
            ];
            if ( isset( $service_pages[ $post->post_name ] ) ) {
                $service_type = $service_pages[ $post->post_name ];
                $schema[] = [
                    '@context'        => 'https://schema.org',
                    '@type'           => 'Service',
                    'serviceType'     => $service_type,
                    'provider'        => [ '@type' => 'Organization', 'name' => $name ],
                    'areaServed'      => 'Deutschland',
                    'hasOfferCatalog' => [
                        '@type'          => 'OfferCatalog',
                        'name'           => $service_type,
                        'itemListElement' => [ [ '@type' => 'Offer', 'itemOffered' => [ '@type' => 'Service', 'name' => $service_type ] ] ],
                    ],
                ];
            }
        }

        // Article schema for posts
        if ( is_single() ) {
            $article = [
                '@context'      => 'https://schema.org',
                '@type'         => 'Article',
                'headline'      => get_the_title(),
                'description'   => wp_trim_words( get_the_excerpt(), 25 ),
                'datePublished' => get_the_date( 'c' ),
                'dateModified'  => get_the_modified_date( 'c' ),
                'author'        => [ '@type' => 'Organization', 'name' => $name ],
                'publisher'     => [ '@type' => 'Organization', 'name' => $name ],
            ];
            $thumb = get_the_post_thumbnail_url( $post->ID, 'large' );
            if ( $thumb ) $article['image'] = $thumb;
            if ( $logo )  $article['publisher']['logo'] = [ '@type' => 'ImageObject', 'url' => $logo ];
            $schema[] = $article;
        }
    }

    foreach ( $schema as $s ) {
        echo '<script type="application/ld+json">' . "\n";
        echo wp_json_encode( $s, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );
        echo "\n</script>\n";
    }
}
