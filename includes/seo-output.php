<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================
// OUTPUT SEO META TAGS IN <head>
// ============================================

add_action( 'wp_head', 'exzent_output_seo_meta_tags', 1 );
function exzent_output_seo_meta_tags() {
    $site_name    = get_bloginfo( 'name' );
    $default_img  = get_option( 'exzent_og_default_image', '' );
    $twitter      = get_option( 'exzent_twitter_handle', '' );

    if ( is_home() || is_front_page() ) {
        $title       = get_option( 'exzent_org_name', $site_name ) . ' | ' . $site_name;
        $description = get_option( 'exzent_org_description', '' );
        $url         = home_url( '/' );
        $image       = $default_img;
    } elseif ( is_singular() ) {
        global $post;
        $custom_title = get_post_meta( $post->ID, '_custom_title', true );
        $title        = ! empty( $custom_title ) ? $custom_title : get_the_title() . ' | ' . $site_name;
        $custom_desc  = get_post_meta( $post->ID, '_meta_description', true );
        $description  = ! empty( $custom_desc ) ? $custom_desc : wp_trim_words( get_the_excerpt(), 25 );
        $url          = get_permalink();
        $image        = get_the_post_thumbnail_url( $post->ID, 'large' ) ?: $default_img;
    } else {
        return;
    }
    ?>
<!-- ExzentSEO Meta Tags -->
<meta name="description" content="<?php echo esc_attr( $description ); ?>">
<link rel="canonical" href="<?php echo esc_url( $url ); ?>">
<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
<meta property="og:description" content="<?php echo esc_attr( $description ); ?>">
<meta property="og:url" content="<?php echo esc_url( $url ); ?>">
<?php if ( $image ) : ?><meta property="og:image" content="<?php echo esc_url( $image ); ?>"><?php endif; ?>
<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
<meta property="og:locale" content="de_DE">
<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>">
<meta name="twitter:description" content="<?php echo esc_attr( $description ); ?>">
<?php if ( $image ) : ?><meta name="twitter:image" content="<?php echo esc_url( $image ); ?>"><?php endif; ?>
<?php if ( $twitter ) : ?><meta name="twitter:site" content="<?php echo esc_attr( $twitter ); ?>"><?php endif; ?>
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <?php
}

// ============================================
// SITEMAP HINT
// ============================================

add_action( 'wp_head', function () {
    if ( is_home() || is_front_page() ) {
        echo '<link rel="sitemap" type="application/xml" title="Sitemap" href="' . esc_url( home_url( '/wp-sitemap.xml' ) ) . '">' . "\n";
    }
}, 3 );

// ============================================
// CLEAN UP WP HEAD CLUTTER
// ============================================

remove_action( 'wp_head', 'rel_canonical' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
