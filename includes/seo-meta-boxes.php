<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================
// META DESCRIPTION BOX
// ============================================

add_action( 'add_meta_boxes', function () {
    add_meta_box( 'exzent_meta_desc', '🔍 SEO Meta Description', 'exzent_meta_description_callback', [ 'page', 'post' ], 'normal', 'high' );
    add_meta_box( 'exzent_custom_title', '📝 SEO Title Tag', 'exzent_custom_title_callback', [ 'page', 'post' ], 'normal', 'high' );
} );

function exzent_meta_description_callback( $post ) {
    wp_nonce_field( 'exzent_save_meta_desc', 'exzent_meta_desc_nonce' );
    $value = get_post_meta( $post->ID, '_meta_description', true );
    ?>
    <div style="margin:10px 0;">
        <label for="exzent_meta_description" style="font-weight:600;display:block;margin-bottom:8px;">Meta Description (empfohlen: 150–160 Zeichen)</label>
        <textarea id="exzent_meta_description" name="exzent_meta_description" rows="3"
            style="width:100%;max-width:100%;padding:8px;font-size:14px;border:1px solid #ddd;border-radius:4px;"
            maxlength="160"><?php echo esc_attr( $value ); ?></textarea>
        <p class="description" style="margin-top:8px;">
            Zeichen: <strong><span id="char-count" style="color:#2271b1;">0</span>/160</strong>
            <span id="char-warning" style="color:#d63638;display:none;margin-left:10px;">⚠️ Zu lang!</span>
        </p>
    </div>
    <script>
    (function() {
        const textarea = document.getElementById('exzent_meta_description');
        const counter  = document.getElementById('char-count');
        const warning  = document.getElementById('char-warning');
        function update() {
            const l = textarea.value.length;
            counter.textContent = l;
            if (l > 160) { counter.style.color = '#d63638'; warning.style.display = 'inline'; }
            else if (l > 150) { counter.style.color = '#dba617'; warning.style.display = 'none'; }
            else { counter.style.color = '#2271b1'; warning.style.display = 'none'; }
        }
        textarea.addEventListener('input', update);
        update();
    })();
    </script>
    <?php
}

add_action( 'save_post', 'exzent_save_meta_description' );
function exzent_save_meta_description( $post_id ) {
    if ( ! isset( $_POST['exzent_meta_desc_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['exzent_meta_desc_nonce'], 'exzent_save_meta_desc' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    if ( isset( $_POST['exzent_meta_description'] ) ) {
        $v = sanitize_text_field( $_POST['exzent_meta_description'] );
        $v ? update_post_meta( $post_id, '_meta_description', $v ) : delete_post_meta( $post_id, '_meta_description' );
    } else {
        delete_post_meta( $post_id, '_meta_description' );
    }
}

// ============================================
// CUSTOM TITLE BOX
// ============================================

function exzent_custom_title_callback( $post ) {
    wp_nonce_field( 'exzent_save_custom_title', 'exzent_custom_title_nonce' );
    $value         = get_post_meta( $post->ID, '_custom_title', true );
    $default_title = get_the_title( $post->ID ) . ' | ' . get_bloginfo( 'name' );
    ?>
    <div style="margin:10px 0;">
        <label for="exzent_custom_title" style="font-weight:600;display:block;margin-bottom:8px;">SEO Title (empfohlen: 50–60 Zeichen)</label>
        <input type="text" id="exzent_custom_title" name="exzent_custom_title"
            value="<?php echo esc_attr( $value ); ?>"
            placeholder="<?php echo esc_attr( $default_title ); ?>"
            style="width:100%;max-width:100%;padding:8px;font-size:14px;border:1px solid #ddd;border-radius:4px;"
            maxlength="70"/>
        <p class="description" style="margin-top:8px;">
            Zeichen: <strong><span id="title-count" style="color:#2271b1;">0</span>/60</strong>
            <span style="color:#646970;margin-left:10px;">Leer lassen für: "<?php echo esc_html( wp_trim_words( $default_title, 10, '...' ) ); ?>"</span>
        </p>
    </div>
    <script>
    (function() {
        const input   = document.getElementById('exzent_custom_title');
        const counter = document.getElementById('title-count');
        function update() {
            const l = input.value.length;
            counter.textContent = l;
            if (l > 60) counter.style.color = '#d63638';
            else if (l > 50) counter.style.color = '#dba617';
            else counter.style.color = '#2271b1';
        }
        input.addEventListener('input', update);
        update();
    })();
    </script>
    <?php
}

add_action( 'save_post', 'exzent_save_custom_title' );
function exzent_save_custom_title( $post_id ) {
    if ( ! isset( $_POST['exzent_custom_title_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['exzent_custom_title_nonce'], 'exzent_save_custom_title' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    if ( isset( $_POST['exzent_custom_title'] ) ) {
        $v = sanitize_text_field( $_POST['exzent_custom_title'] );
        $v ? update_post_meta( $post_id, '_custom_title', $v ) : delete_post_meta( $post_id, '_custom_title' );
    }
}

add_filter( 'pre_get_document_title', function ( $title ) {
    if ( is_singular() ) {
        global $post;
        $custom = get_post_meta( $post->ID, '_custom_title', true );
        if ( ! empty( $custom ) ) return $custom;
    }
    return $title;
}, 999 );

// ============================================
// SEO COLUMNS IN POST/PAGE LIST
// ============================================

add_filter( 'manage_posts_columns', 'exzent_add_seo_columns' );
add_filter( 'manage_pages_columns', 'exzent_add_seo_columns' );
function exzent_add_seo_columns( $columns ) {
    $new = [];
    foreach ( $columns as $key => $value ) {
        $new[ $key ] = $value;
        if ( $key === 'title' ) {
            $new['seo_title']       = '📝 SEO Title';
            $new['seo_description'] = '🔍 Meta Description';
        }
    }
    return $new;
}

add_action( 'manage_posts_custom_column', 'exzent_display_seo_columns', 10, 2 );
add_action( 'manage_pages_custom_column', 'exzent_display_seo_columns', 10, 2 );
function exzent_display_seo_columns( $column, $post_id ) {
    if ( $column === 'seo_title' ) {
        $v = get_post_meta( $post_id, '_custom_title', true );
        if ( $v ) {
            $l = mb_strlen( $v );
            $c = $l > 60 ? '#d63638' : ( $l > 50 ? '#dba617' : '#2271b1' );
            echo '<div style="font-size:12px;"><strong style="color:' . esc_attr( $c ) . ';">' . esc_html( $v ) . '</strong><br><span style="color:#787c82;">(' . esc_html( $l ) . ' Zeichen)</span></div>';
            echo '<span class="exzent-seo-title-data hidden">' . esc_html( $v ) . '</span>';
        } else {
            echo '<span style="color:#999;">—</span>';
        }
    }
    if ( $column === 'seo_description' ) {
        $v = get_post_meta( $post_id, '_meta_description', true );
        if ( $v ) {
            $l = mb_strlen( $v );
            $c = $l > 160 ? '#d63638' : ( $l > 150 ? '#dba617' : '#2271b1' );
            $t = mb_strlen( $v ) > 60 ? mb_substr( $v, 0, 60 ) . '...' : $v;
            echo '<div style="font-size:12px;"><span>' . esc_html( $t ) . '</span><br><span style="color:' . esc_attr( $c ) . ';font-weight:600;">(' . esc_html( $l ) . ' Zeichen)</span></div>';
            echo '<span class="exzent-seo-desc-data hidden">' . esc_html( $v ) . '</span>';
        } else {
            echo '<span style="color:#999;">—</span>';
        }
    }
}

add_filter( 'manage_edit-post_sortable_columns', 'exzent_seo_sortable_columns' );
add_filter( 'manage_edit-page_sortable_columns', 'exzent_seo_sortable_columns' );
function exzent_seo_sortable_columns( $columns ) {
    $columns['seo_title']       = 'seo_title';
    $columns['seo_description'] = 'seo_description';
    return $columns;
}

// ============================================
// QUICK EDIT
// ============================================

add_action( 'quick_edit_custom_box', function ( $column_name, $post_type ) {
    static $added = false;
    if ( $added || ! in_array( $column_name, [ 'seo_title', 'seo_description' ] ) ) return;
    $added = true;
    ?>
    <fieldset class="inline-edit-col-right">
        <div class="inline-edit-col">
            <label><span class="title">📝 SEO Title</span>
                <span class="input-text-wrap"><input type="text" name="exzent_custom_title" class="exzent-quick-edit-title" value="" maxlength="70" style="width:100%;"></span>
                <span class="description" style="font-size:12px;color:#646970;">Empfohlen: 50–60 Zeichen</span>
            </label>
        </div>
        <div class="inline-edit-col">
            <label><span class="title">🔍 Meta Description</span>
                <span class="input-text-wrap"><textarea name="exzent_meta_description" class="exzent-quick-edit-desc" rows="3" maxlength="160" style="width:100%;"></textarea></span>
                <span class="description" style="font-size:12px;color:#646970;">Empfohlen: 150–160 Zeichen</span>
            </label>
        </div>
    </fieldset>
    <?php
}, 10, 2 );

add_action( 'admin_footer-edit.php', function () {
    global $current_screen;
    if ( ! in_array( $current_screen->post_type, [ 'post', 'page' ] ) ) return;
    ?>
    <script>
    (function($) {
        var orig = inlineEditPost.edit;
        inlineEditPost.edit = function(id) {
            orig.apply(this, arguments);
            var post_id = typeof id === 'object' ? parseInt(this.getId(id)) : id;
            if (post_id > 0) {
                var $row = $('#post-' + post_id);
                $('.exzent-quick-edit-title').val($row.find('.exzent-seo-title-data').text());
                $('.exzent-quick-edit-desc').val($row.find('.exzent-seo-desc-data').text());
            }
        };
    })(jQuery);
    </script>
    <?php
} );

add_action( 'save_post', function ( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    if ( isset( $_POST['exzent_custom_title'] ) ) {
        $v = sanitize_text_field( $_POST['exzent_custom_title'] );
        $v ? update_post_meta( $post_id, '_custom_title', $v ) : delete_post_meta( $post_id, '_custom_title' );
    }
    if ( isset( $_POST['exzent_meta_description'] ) ) {
        $v = sanitize_text_field( $_POST['exzent_meta_description'] );
        $v ? update_post_meta( $post_id, '_meta_description', $v ) : delete_post_meta( $post_id, '_meta_description' );
    }
} );
