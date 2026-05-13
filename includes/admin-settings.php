<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================
// TOP-LEVEL MENU: ExzentSEO
// ============================================

add_action( 'admin_menu', function () {
    add_menu_page(
        'ExzentSEO',
        'ExzentSEO',
        'manage_options',
        'exzent-seo',
        'exzent_seo_dashboard_page',
        'dashicons-search',
        60
    );

    add_submenu_page(
        'exzent-seo',
        'Redirects',
        'Redirects',
        'manage_options',
        'exzent-seo',
        'exzent_seo_dashboard_page'
    );

    add_submenu_page(
        'exzent-seo',
        'Schema Einstellungen',
        'Schema Einstellungen',
        'manage_options',
        'exzent-seo-schema',
        'exzent_seo_schema_settings_page'
    );
} );

// ============================================
// REDIRECTS PAGE
// ============================================

function exzent_seo_dashboard_page() {
    if ( ! current_user_can( 'manage_options' ) ) return;

    // Save
    if ( isset( $_POST['exzent_redirects_nonce'] ) && wp_verify_nonce( $_POST['exzent_redirects_nonce'], 'exzent_save_redirects' ) ) {
        $raw   = isset( $_POST['exzent_redirects'] ) ? wp_unslash( $_POST['exzent_redirects'] ) : '';
        $lines = array_filter( array_map( 'trim', explode( "\n", $raw ) ) );
        $redirects = [];
        foreach ( $lines as $line ) {
            $parts = array_map( 'trim', explode( '=>', $line ) );
            if ( count( $parts ) === 2 && ! empty( $parts[0] ) && ! empty( $parts[1] ) ) {
                $redirects[ sanitize_text_field( $parts[0] ) ] = sanitize_text_field( $parts[1] );
            }
        }
        update_option( 'exzent_redirects', $redirects );
        echo '<div class="notice notice-success is-dismissible"><p>Redirects gespeichert.</p></div>';
    }

    $redirects = get_option( 'exzent_redirects', exzent_default_redirects() );
    $textarea_value = '';
    foreach ( $redirects as $from => $to ) {
        $textarea_value .= esc_textarea( $from ) . ' => ' . esc_textarea( $to ) . "\n";
    }
    ?>
    <div class="wrap">
        <h1>ExzentSEO – Redirects</h1>
        <p>Ein Redirect pro Zeile im Format: <code>/alter-pfad/ => /neuer-pfad/</code></p>
        <form method="post">
            <?php wp_nonce_field( 'exzent_save_redirects', 'exzent_redirects_nonce' ); ?>
            <textarea name="exzent_redirects" rows="20" style="width:100%;font-family:monospace;font-size:13px;"><?php echo $textarea_value; ?></textarea>
            <br><br>
            <?php submit_button( 'Redirects speichern' ); ?>
        </form>
    </div>
    <?php
}

function exzent_default_redirects() {
    return [
        '/saas-design-agentur-wurzburg-software-as-a-service/' => '/saas-design-agentur-software-as-a-service/',
        '/typo3-zu-wordpress-migration-wurzburg/'              => '/typo3-zu-wordpress-migration/',
        '/ux-ui-agentur-exzent/'                               => '/ux-ui-agentur-wurzburg/',
        '/wordpress-sicherheit-und-monitoring-wurzburg/'       => '/wordpress-sicherheit/',
        '/barrierefreie-website-inklusiv-und-rechtskonform-aus-wurzburg/' => '/barrierefreie-website/',
    ];
}

// ============================================
// SCHEMA SETTINGS PAGE
// ============================================

function exzent_seo_schema_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) return;

    if ( isset( $_POST['exzent_schema_nonce'] ) && wp_verify_nonce( $_POST['exzent_schema_nonce'], 'exzent_save_schema_settings' ) ) {
        $fields = [
            'exzent_org_name', 'exzent_org_url', 'exzent_org_logo', 'exzent_org_description',
            'exzent_org_address_locality', 'exzent_org_address_region', 'exzent_org_postal_code',
            'exzent_org_country', 'exzent_org_telephone', 'exzent_org_price_range',
            'exzent_org_lat', 'exzent_org_lng', 'exzent_org_hours',
            'exzent_og_default_image', 'exzent_twitter_handle',
        ];
        foreach ( $fields as $field ) {
            if ( isset( $_POST[ $field ] ) ) {
                update_option( $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
            }
        }
        // Social links (textarea)
        if ( isset( $_POST['exzent_org_social'] ) ) {
            update_option( 'exzent_org_social', sanitize_textarea_field( wp_unslash( $_POST['exzent_org_social'] ) ) );
        }
        echo '<div class="notice notice-success is-dismissible"><p>Schema-Einstellungen gespeichert.</p></div>';
    }

    $g = fn( $key, $default = '' ) => esc_attr( get_option( $key, $default ) );
    ?>
    <div class="wrap">
        <h1>ExzentSEO – Schema Einstellungen</h1>
        <form method="post">
            <?php wp_nonce_field( 'exzent_save_schema_settings', 'exzent_schema_nonce' ); ?>

            <h2>Organisation</h2>
            <table class="form-table">
                <tr><th>Name</th><td><input type="text" name="exzent_org_name" value="<?php echo $g('exzent_org_name','EXZENT'); ?>" class="regular-text"></td></tr>
                <tr><th>URL</th><td><input type="url" name="exzent_org_url" value="<?php echo $g('exzent_org_url', home_url('/')); ?>" class="regular-text"></td></tr>
                <tr><th>Logo URL</th><td><input type="url" name="exzent_org_logo" value="<?php echo $g('exzent_org_logo'); ?>" class="regular-text"><p class="description">Absoluter URL zum Logo-Bild</p></td></tr>
                <tr><th>Beschreibung</th><td><input type="text" name="exzent_org_description" value="<?php echo $g('exzent_org_description'); ?>" class="large-text"></td></tr>
                <tr><th>Telefon</th><td><input type="text" name="exzent_org_telephone" value="<?php echo $g('exzent_org_telephone'); ?>" class="regular-text"></td></tr>
                <tr><th>Preisklasse</th><td><input type="text" name="exzent_org_price_range" value="<?php echo $g('exzent_org_price_range','€€€'); ?>" class="small-text"><p class="description">z.B. €€€</p></td></tr>
                <tr><th>Öffnungszeiten</th><td><input type="text" name="exzent_org_hours" value="<?php echo $g('exzent_org_hours','Mo-Fr 10:00-22:00'); ?>" class="regular-text"></td></tr>
                <tr><th>Social Media URLs</th><td><textarea name="exzent_org_social" rows="5" class="large-text" style="font-family:monospace;"><?php echo esc_textarea( get_option('exzent_org_social','') ); ?></textarea><p class="description">Eine URL pro Zeile</p></td></tr>
            </table>

            <h2>Adresse</h2>
            <table class="form-table">
                <tr><th>Ort</th><td><input type="text" name="exzent_org_address_locality" value="<?php echo $g('exzent_org_address_locality','Würzburg'); ?>" class="regular-text"></td></tr>
                <tr><th>Bundesland</th><td><input type="text" name="exzent_org_address_region" value="<?php echo $g('exzent_org_address_region','Bayern'); ?>" class="regular-text"></td></tr>
                <tr><th>PLZ</th><td><input type="text" name="exzent_org_postal_code" value="<?php echo $g('exzent_org_postal_code','97082'); ?>" class="small-text"></td></tr>
                <tr><th>Land (ISO)</th><td><input type="text" name="exzent_org_country" value="<?php echo $g('exzent_org_country','DE'); ?>" class="small-text"></td></tr>
                <tr><th>Breitengrad</th><td><input type="text" name="exzent_org_lat" value="<?php echo $g('exzent_org_lat','49.7913'); ?>" class="small-text"></td></tr>
                <tr><th>Längengrad</th><td><input type="text" name="exzent_org_lng" value="<?php echo $g('exzent_org_lng','9.9534'); ?>" class="small-text"></td></tr>
            </table>

            <h2>Open Graph / Social</h2>
            <table class="form-table">
                <tr><th>Standard OG-Bild URL</th><td><input type="url" name="exzent_og_default_image" value="<?php echo $g('exzent_og_default_image'); ?>" class="large-text"><p class="description">Fallback wenn kein Featured Image gesetzt</p></td></tr>
                <tr><th>Twitter Handle</th><td><input type="text" name="exzent_twitter_handle" value="<?php echo $g('exzent_twitter_handle'); ?>" class="regular-text"><p class="description">z.B. @exzent</p></td></tr>
            </table>

            <?php submit_button( 'Einstellungen speichern' ); ?>
        </form>
    </div>
    <?php
}
