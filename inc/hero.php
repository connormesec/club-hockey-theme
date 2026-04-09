<?php
/**
 * Hero Banner System
 * Custom post type with scheduling and [ch_hero] shortcode
 */

// Register Custom Post Type
function ch_register_hero_cpt() {
    register_post_type( 'ch_hero', array(
        'labels' => array(
            'name'               => 'Hero Banners',
            'singular_name'      => 'Hero Banner',
            'add_new'            => 'Add New Banner',
            'add_new_item'       => 'Add New Hero Banner',
            'edit_item'          => 'Edit Hero Banner',
            'all_items'          => 'All Banners',
            'menu_name'          => 'Hero Banners',
        ),
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-format-image',
        'supports'     => array( 'title' ),
    ) );
}
add_action( 'init', 'ch_register_hero_cpt' );

// Add meta boxes
function ch_hero_meta_boxes() {
    add_meta_box( 'ch_hero_fields', 'Banner Settings', 'ch_hero_fields_html', 'ch_hero', 'normal', 'high' );
    add_meta_box( 'ch_hero_schedule', 'Schedule', 'ch_hero_schedule_html', 'ch_hero', 'side', 'high' );
    add_meta_box( 'ch_hero_usage', 'How to Use', 'ch_hero_usage_html', 'ch_hero', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'ch_hero_meta_boxes' );

// Banner Settings meta box
function ch_hero_fields_html( $post ) {
    wp_nonce_field( 'ch_hero_save', 'ch_hero_nonce' );
    $fields = array(
        'pre_title'    => get_post_meta( $post->ID, '_ch_hero_pre_title', true ),
        'title_line_1' => get_post_meta( $post->ID, '_ch_hero_title_line_1', true ),
        'title_line_2' => get_post_meta( $post->ID, '_ch_hero_title_line_2', true ),
        'accent_word'  => get_post_meta( $post->ID, '_ch_hero_accent_word', true ),
        'subtitle'     => get_post_meta( $post->ID, '_ch_hero_subtitle', true ),
        'btn1_text'    => get_post_meta( $post->ID, '_ch_hero_btn1_text', true ),
        'btn1_url'     => get_post_meta( $post->ID, '_ch_hero_btn1_url', true ),
        'btn2_text'    => get_post_meta( $post->ID, '_ch_hero_btn2_text', true ),
        'btn2_url'     => get_post_meta( $post->ID, '_ch_hero_btn2_url', true ),
        'bg_image'     => get_post_meta( $post->ID, '_ch_hero_bg_image', true ),
        'blue_overlay' => get_post_meta( $post->ID, '_ch_hero_blue_overlay', true ),
    );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="ch_hero_pre_title">Pre-Title</label></th>
            <td><input type="text" id="ch_hero_pre_title" name="ch_hero_pre_title" value="<?php echo esc_attr( $fields['pre_title'] ); ?>" class="regular-text" placeholder="e.g. ACHA Division II · Midwest Conference"></td>
        </tr>
        <tr>
            <th><label for="ch_hero_title_line_1">Title Line 1</label></th>
            <td><input type="text" id="ch_hero_title_line_1" name="ch_hero_title_line_1" value="<?php echo esc_attr( $fields['title_line_1'] ); ?>" class="regular-text" placeholder="e.g. Your Team"></td>
        </tr>
        <tr>
            <th><label for="ch_hero_title_line_2">Title Line 2 (optional)</label></th>
            <td><input type="text" id="ch_hero_title_line_2" name="ch_hero_title_line_2" value="<?php echo esc_attr( $fields['title_line_2'] ); ?>" class="regular-text" placeholder="e.g. Club Hockey"></td>
        </tr>
        <tr>
            <th><label for="ch_hero_accent_word">Accent Word (gold)</label></th>
            <td><input type="text" id="ch_hero_accent_word" name="ch_hero_accent_word" value="<?php echo esc_attr( $fields['accent_word'] ); ?>" class="regular-text" placeholder="e.g. Mascot Name"></td>
        </tr>
        <tr>
            <th><label for="ch_hero_subtitle">Subtitle</label></th>
            <td><input type="text" id="ch_hero_subtitle" name="ch_hero_subtitle" value="<?php echo esc_attr( $fields['subtitle'] ); ?>" class="regular-text" placeholder="e.g. Competing at the highest level of collegiate club hockey."></td>
        </tr>
        <tr>
            <th><label for="ch_hero_btn1_text">Button 1 Text</label></th>
            <td><input type="text" id="ch_hero_btn1_text" name="ch_hero_btn1_text" value="<?php echo esc_attr( $fields['btn1_text'] ); ?>" class="regular-text" placeholder="e.g. View Schedule"></td>
        </tr>
        <tr>
            <th><label for="ch_hero_btn1_url">Button 1 URL</label></th>
            <td><input type="url" id="ch_hero_btn1_url" name="ch_hero_btn1_url" value="<?php echo esc_url( $fields['btn1_url'] ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="ch_hero_btn2_text">Button 2 Text</label></th>
            <td><input type="text" id="ch_hero_btn2_text" name="ch_hero_btn2_text" value="<?php echo esc_attr( $fields['btn2_text'] ); ?>" class="regular-text" placeholder="e.g. Meet the Team"></td>
        </tr>
        <tr>
            <th><label for="ch_hero_btn2_url">Button 2 URL</label></th>
            <td><input type="url" id="ch_hero_btn2_url" name="ch_hero_btn2_url" value="<?php echo esc_url( $fields['btn2_url'] ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label>Background Image</label></th>
            <td>
                <input type="hidden" id="ch_hero_bg_image" name="ch_hero_bg_image" value="<?php echo esc_attr( $fields['bg_image'] ); ?>">
                <div id="ch-hero-bg-preview" style="margin-bottom:8px;">
                    <?php if ( $fields['bg_image'] ) : ?>
                        <img src="<?php echo esc_url( $fields['bg_image'] ); ?>" style="max-width:300px;height:auto;">
                    <?php endif; ?>
                </div>
                <button type="button" class="button" id="ch-hero-bg-upload">Choose Image</button>
                <button type="button" class="button" id="ch-hero-bg-remove" <?php echo $fields['bg_image'] ? '' : 'style="display:none"'; ?>>Remove</button>
                <p class="description">Optional. If empty, a dark blue gradient is used. Images that don't fill the banner get an ambient blurred background automatically.</p>
            </td>
        </tr>
        <tr>
            <th><label>Red Overlay</label></th>
            <td>
                <label><input type="checkbox" name="ch_hero_blue_overlay" value="1" <?php checked( $fields['blue_overlay'], '1' ); ?>> Apply red overlay on top of the image</label>
                <p class="description">Adds a maroon tint with diagonal stripes over the background for better text contrast.</p>
            </td>
        </tr>
    </table>
    <script>
    jQuery(function($){
        var frame;
        $('#ch-hero-bg-upload').on('click', function(e){
            e.preventDefault();
            if (frame) { frame.open(); return; }
            frame = wp.media({ title: 'Select Background Image', multiple: false });
            frame.on('select', function(){
                var url = frame.state().get('selection').first().toJSON().url;
                $('#ch_hero_bg_image').val(url);
                $('#ch-hero-bg-preview').html('<img src="'+url+'" style="max-width:300px;height:auto;">');
                $('#ch-hero-bg-remove').show();
            });
            frame.open();
        });
        $('#ch-hero-bg-remove').on('click', function(){
            $('#ch_hero_bg_image').val('');
            $('#ch-hero-bg-preview').html('');
            $(this).hide();
        });
    });
    </script>
    <?php
}

// Schedule meta box
function ch_hero_schedule_html( $post ) {
    $start = get_post_meta( $post->ID, '_ch_hero_start_date', true );
    $end   = get_post_meta( $post->ID, '_ch_hero_end_date', true );
    $is_default = get_post_meta( $post->ID, '_ch_hero_is_default', true );
    ?>
    <p>
        <label><input type="checkbox" name="ch_hero_is_default" value="1" <?php checked( $is_default, '1' ); ?>> <strong>Default Banner</strong></label>
        <br><span class="description">Shows when no scheduled banner is active.</span>
    </p>
    <p>
        <label for="ch_hero_start_date"><strong>Start Date</strong></label><br>
        <input type="date" id="ch_hero_start_date" name="ch_hero_start_date" value="<?php echo esc_attr( $start ); ?>">
    </p>
    <p>
        <label for="ch_hero_end_date"><strong>End Date</strong></label><br>
        <input type="date" id="ch_hero_end_date" name="ch_hero_end_date" value="<?php echo esc_attr( $end ); ?>">
    </p>
    <p class="description">Leave dates empty for the default banner. Scheduled banners override the default between these dates.</p>
    <?php
}

// Usage docs meta box
function ch_hero_usage_html() {
    ?>
    <p><strong>Shortcode:</strong></p>
    <code style="display:block;padding:8px;background:#f0f0f1;margin-bottom:12px;font-size:13px;">[ch_hero]</code>
    <p>Paste this into a <strong>Divi Code Module</strong> or <strong>Text Module</strong> on any page.</p>
    <hr>
    <p><strong>How scheduling works:</strong></p>
    <ol style="margin-left:16px;">
        <li>Create a banner and check <strong>Default Banner</strong> — this is your fallback.</li>
        <li>For events (tryouts, camps, etc.), create a new banner with <strong>Start/End Dates</strong>.</li>
        <li>The scheduled banner automatically takes over between those dates, then reverts to the default.</li>
    </ol>
    <hr>
    <p><strong>Tips:</strong></p>
    <ul style="margin-left:16px;">
        <li>Only one banner can be the default.</li>
        <li>If multiple scheduled banners overlap, the most recent start date wins.</li>
        <li>Leave the background image empty for the dark blue gradient.</li>
    </ul>
    <?php
}

// Enqueue media uploader on hero edit screen
function ch_hero_admin_scripts( $hook ) {
    global $post_type;
    if ( $post_type === 'ch_hero' && in_array( $hook, array( 'post.php', 'post-new.php' ) ) ) {
        wp_enqueue_media();
    }
}
add_action( 'admin_enqueue_scripts', 'ch_hero_admin_scripts' );

// Save meta
function ch_hero_save_meta( $post_id ) {
    if ( ! isset( $_POST['ch_hero_nonce'] ) || ! wp_verify_nonce( $_POST['ch_hero_nonce'], 'ch_hero_save' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $text_fields = array(
        'ch_hero_pre_title'    => '_ch_hero_pre_title',
        'ch_hero_title_line_1' => '_ch_hero_title_line_1',
        'ch_hero_title_line_2' => '_ch_hero_title_line_2',
        'ch_hero_accent_word'  => '_ch_hero_accent_word',
        'ch_hero_subtitle'     => '_ch_hero_subtitle',
        'ch_hero_btn1_text'    => '_ch_hero_btn1_text',
        'ch_hero_btn2_text'    => '_ch_hero_btn2_text',
        'ch_hero_start_date'   => '_ch_hero_start_date',
        'ch_hero_end_date'     => '_ch_hero_end_date',
    );

    foreach ( $text_fields as $input => $meta_key ) {
        $value = isset( $_POST[ $input ] ) ? sanitize_text_field( $_POST[ $input ] ) : '';
        update_post_meta( $post_id, $meta_key, $value );
    }

    // URLs
    $url_fields = array(
        'ch_hero_btn1_url' => '_ch_hero_btn1_url',
        'ch_hero_btn2_url' => '_ch_hero_btn2_url',
        'ch_hero_bg_image' => '_ch_hero_bg_image',
    );
    foreach ( $url_fields as $input => $meta_key ) {
        $value = isset( $_POST[ $input ] ) ? esc_url_raw( $_POST[ $input ] ) : '';
        update_post_meta( $post_id, $meta_key, $value );
    }

    // Blue overlay checkbox
    $blue_overlay = isset( $_POST['ch_hero_blue_overlay'] ) ? '1' : '';
    update_post_meta( $post_id, '_ch_hero_blue_overlay', $blue_overlay );

    // Default checkbox — only one banner can be default
    $is_default = isset( $_POST['ch_hero_is_default'] ) ? '1' : '';
    if ( $is_default ) {
        $others = get_posts( array(
            'post_type'   => 'ch_hero',
            'numberposts' => -1,
            'exclude'     => array( $post_id ),
            'meta_key'    => '_ch_hero_is_default',
            'meta_value'  => '1',
        ) );
        foreach ( $others as $other ) {
            update_post_meta( $other->ID, '_ch_hero_is_default', '' );
        }
    }
    update_post_meta( $post_id, '_ch_hero_is_default', $is_default );
}
add_action( 'save_post_ch_hero', 'ch_hero_save_meta' );

// Get the active hero banner
function ch_get_active_hero() {
    $today = current_time( 'Y-m-d' );

    // Look for a scheduled banner active today
    $scheduled = get_posts( array(
        'post_type'   => 'ch_hero',
        'numberposts' => 1,
        'post_status' => 'publish',
        'meta_query'  => array(
            'relation' => 'AND',
            array( 'key' => '_ch_hero_start_date', 'value' => $today, 'compare' => '<=', 'type' => 'DATE' ),
            array( 'key' => '_ch_hero_end_date',   'value' => $today, 'compare' => '>=', 'type' => 'DATE' ),
        ),
        'orderby'  => 'meta_value',
        'meta_key' => '_ch_hero_start_date',
        'order'    => 'DESC',
    ) );

    if ( $scheduled ) return $scheduled[0];

    // Fall back to default banner
    $default = get_posts( array(
        'post_type'   => 'ch_hero',
        'numberposts' => 1,
        'post_status' => 'publish',
        'meta_key'    => '_ch_hero_is_default',
        'meta_value'  => '1',
    ) );

    return $default ? $default[0] : null;
}

// [ch_hero] shortcode
function ch_hero_shortcode() {
    $hero = ch_get_active_hero();
    if ( ! $hero ) return '';

    $id       = $hero->ID;
    $pre      = get_post_meta( $id, '_ch_hero_pre_title', true );
    $line1    = get_post_meta( $id, '_ch_hero_title_line_1', true );
    $line2    = get_post_meta( $id, '_ch_hero_title_line_2', true );
    $accent   = get_post_meta( $id, '_ch_hero_accent_word', true );
    $subtitle = get_post_meta( $id, '_ch_hero_subtitle', true );
    $btn1_t   = get_post_meta( $id, '_ch_hero_btn1_text', true );
    $btn1_u   = get_post_meta( $id, '_ch_hero_btn1_url', true );
    $btn2_t   = get_post_meta( $id, '_ch_hero_btn2_text', true );
    $btn2_u   = get_post_meta( $id, '_ch_hero_btn2_url', true );
    $bg       = get_post_meta( $id, '_ch_hero_bg_image', true );
    $overlay  = get_post_meta( $id, '_ch_hero_blue_overlay', true );

    $classes = 'ch-hero';
    if ( ! $bg ) {
        $classes .= ' ch-hero-gradient';
    } else {
        $classes .= ' ch-hero-has-image';
    }
    if ( $overlay ) {
        $classes .= ' ch-hero-blue-overlay';
    }

    $bg_url = $bg ? esc_url( $bg ) : '';

    ob_start();
    ?>
    <section class="<?php echo esc_attr( $classes ); ?>">
        <?php if ( $bg ) : ?>
            <div class="ch-hero-ambient" style="background-image:url('<?php echo $bg_url; ?>');"></div>
            <div class="ch-hero-image"><img src="<?php echo $bg_url; ?>" alt=""></div>
        <?php endif; ?>
        <div class="ch-hero-overlay"></div>
        <div class="ch-hero-content">
            <?php if ( $pre ) : ?>
                <p class="ch-hero-pretitle"><?php echo esc_html( $pre ); ?></p>
            <?php endif; ?>
            <h2 class="ch-hero-title">
                <?php if ( $line1 ) : ?><span class="ch-hero-line"><?php echo esc_html( $line1 ); ?></span><?php endif; ?>
                <?php if ( $line2 ) : ?><span class="ch-hero-line"><?php echo esc_html( $line2 ); ?></span><?php endif; ?>
                <?php if ( $accent ) : ?><span class="ch-hero-line accent"><?php echo esc_html( $accent ); ?></span><?php endif; ?>
            </h2>
            <?php if ( $subtitle ) : ?>
                <p class="ch-hero-subtitle"><?php echo esc_html( $subtitle ); ?></p>
            <?php endif; ?>
            <?php if ( $btn1_t || $btn2_t ) : ?>
                <div class="ch-hero-buttons">
                    <?php if ( $btn1_t ) : ?>
                        <a href="<?php echo esc_url( $btn1_u ); ?>" class="ch-btn-primary"><?php echo esc_html( $btn1_t ); ?></a>
                    <?php endif; ?>
                    <?php if ( $btn2_t ) : ?>
                        <a href="<?php echo esc_url( $btn2_u ); ?>" class="ch-btn-ghost"><?php echo esc_html( $btn2_t ); ?></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode( 'ch_hero', 'ch_hero_shortcode' );

// Admin columns to show schedule status
function ch_hero_admin_columns( $columns ) {
    $new = array();
    foreach ( $columns as $key => $val ) {
        $new[ $key ] = $val;
        if ( $key === 'title' ) {
            $new['ch_schedule'] = 'Schedule';
            $new['ch_status']   = 'Status';
        }
    }
    return $new;
}
add_filter( 'manage_ch_hero_posts_columns', 'ch_hero_admin_columns' );

function ch_hero_admin_coluch_data( $column, $post_id ) {
    $today = current_time( 'Y-m-d' );
    if ( $column === 'ch_schedule' ) {
        $is_default = get_post_meta( $post_id, '_ch_hero_is_default', true );
        $start      = get_post_meta( $post_id, '_ch_hero_start_date', true );
        $end        = get_post_meta( $post_id, '_ch_hero_end_date', true );
        if ( $is_default ) {
            echo '<strong>Default</strong>';
        } elseif ( $start && $end ) {
            echo esc_html( $start ) . ' &mdash; ' . esc_html( $end );
        } else {
            echo '&mdash;';
        }
    }
    if ( $column === 'ch_status' ) {
        $is_default = get_post_meta( $post_id, '_ch_hero_is_default', true );
        $start      = get_post_meta( $post_id, '_ch_hero_start_date', true );
        $end        = get_post_meta( $post_id, '_ch_hero_end_date', true );
        if ( $start && $end && $today >= $start && $today <= $end ) {
            echo '<span style="color:#4caf50;font-weight:bold;">Active Now</span>';
        } elseif ( $start && $today < $start ) {
            echo '<span style="color:#ff9800;">Upcoming</span>';
        } elseif ( $end && $today > $end ) {
            echo '<span style="color:#999;">Expired</span>';
        } elseif ( $is_default ) {
            echo '<span style="color:#003DA5;font-weight:bold;">Default (Fallback)</span>';
        } else {
            echo '&mdash;';
        }
    }
}
add_action( 'manage_ch_hero_posts_custom_column', 'ch_hero_admin_coluch_data', 10, 2 );
