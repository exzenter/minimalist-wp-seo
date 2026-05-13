<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================
// JSON-LD SCHEMA META BOX (per Page/Post)
// ============================================

add_action( 'add_meta_boxes', function () {
    add_meta_box(
        'json_ld_schema',
        'JSON-LD Schema',
        'exzent_json_ld_schema_callback',
        [ 'page', 'post' ],
        'side',
        'default'
    );
} );

function exzent_json_ld_schema_callback( $post ) {
    wp_nonce_field( 'json_ld_schema_nonce', 'json_ld_schema_nonce' );
    $schema = get_post_meta( $post->ID, 'json_ld_schema', true );
    ?>
    <p style="margin:0 0 6px;font-size:11px;color:#666;">JSON ohne &lt;script&gt;-Tags einfügen:</p>
    <textarea name="json_ld_schema" id="json_ld_schema"
        style="width:100%;height:160px;font-family:monospace;font-size:11px;resize:vertical;"
        placeholder='{"@context":"https://schema.org","@type":"FAQPage",...}'><?php echo esc_textarea( $schema ); ?></textarea>
    <p id="json_ld_schema_status" style="font-size:11px;margin:4px 0 0;"></p>
    <?php
}

add_action( 'save_post', function ( $post_id ) {
    if ( ! isset( $_POST['json_ld_schema_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['json_ld_schema_nonce'], 'json_ld_schema_nonce' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    if ( isset( $_POST['json_ld_schema'] ) ) {
        $schema = wp_unslash( $_POST['json_ld_schema'] );
        if ( empty( $schema ) || json_decode( $schema ) !== null ) {
            update_post_meta( $post_id, 'json_ld_schema', $schema );
        }
    }
} );
