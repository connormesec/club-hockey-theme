<?php
/**
 * Page Hero Banner
 * [ch_page_hero] shortcode — maroon striped banner with breadcrumbs and page title.
 *
 * Usage:
 *   [ch_page_hero]
 *   [ch_page_hero title="Custom Title"]
 *   [ch_page_hero bg="https://example.com/arena.jpg"]
 */

function ch_page_hero_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'title'      => '',
        'bg'         => '',
        'home_label' => 'Home',
        'home_url'   => '/',
    ), $atts );

    $page_id    = get_queried_object_id();
    $post_obj   = $page_id ? get_post( $page_id ) : get_post();
    $page_title = ! empty( $atts['title'] ) ? $atts['title'] : get_the_title( $page_id );

    // Build breadcrumbs
    $crumbs   = array();
    $crumbs[] = array( 'label' => $atts['home_label'], 'url' => $atts['home_url'] );

    if ( $post_obj ) {
        $post_type = get_post_type( $post_obj );

        if ( $post_type && ! in_array( $post_type, array( 'page', 'post' ), true ) ) {
            $cpt_slugs = ch_config( 'cpt_slugs', array() );
            if ( in_array( $post_type, $cpt_slugs, true ) ) {
                $crumbs[] = array(
                    'label' => 'News',
                    'url'   => home_url( ch_config( 'news_slug', '/news/' ) ),
                );
            } else {
                $type_obj = get_post_type_object( $post_type );
                if ( $type_obj ) {
                    $crumbs[] = array(
                        'label' => $type_obj->labels->name,
                        'url'   => get_post_type_archive_link( $post_type ),
                    );
                }
            }
        }

        $ancestors = get_post_ancestors( $post_obj );
        if ( ! empty( $ancestors ) ) {
            foreach ( array_reverse( $ancestors ) as $ancestor_id ) {
                $crumbs[] = array(
                    'label' => get_the_title( $ancestor_id ),
                    'url'   => get_permalink( $ancestor_id ),
                );
            }
        }
    }

    // Truncate the current page label if it's too long for breadcrumbs
    $crumb_label = $page_title;
    if ( str_word_count( $crumb_label ) > 4 ) {
        $words = explode( ' ', $crumb_label );
        $crumb_label = implode( ' ', array_slice( $words, 0, 4 ) ) . '…';
    }
    $crumbs[] = array( 'label' => $crumb_label, 'url' => '' );

    $bg_url      = ! empty( $atts['bg'] ) ? esc_url( $atts['bg'] ) : '';
    $bg_style    = $bg_url ? ' style="background-image: url(' . $bg_url . ');"' : '';
    $wrapper_cls = 'ch-page-hero' . ( $bg_url ? ' ch-page-hero-has-bg' : '' );

    ob_start();
    ?>
    <div class="<?php echo esc_attr( $wrapper_cls ); ?>"<?php echo $bg_style; ?>>
        <div class="ch-page-hero-ghost"><?php echo esc_html( $page_title ); ?></div>
        <div class="ch-page-hero-inner">
            <div>
                <nav class="ch-page-hero-breadcrumbs" aria-label="Breadcrumb">
                    <?php foreach ( $crumbs as $i => $crumb ) : ?>
                        <?php if ( $i > 0 ) : ?>
                            <span class="ch-page-hero-sep">&rsaquo;</span>
                        <?php endif; ?>
                        <?php if ( ! empty( $crumb['url'] ) && $i < count( $crumbs ) - 1 ) : ?>
                            <a href="<?php echo esc_url( $crumb['url'] ); ?>"><?php echo esc_html( $crumb['label'] ); ?></a>
                        <?php else : ?>
                            <span class="ch-page-hero-current"><?php echo esc_html( $crumb['label'] ); ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
                <h1 class="ch-page-hero-title"><?php echo esc_html( $page_title ); ?></h1>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'ch_page_hero', 'ch_page_hero_shortcode' );
