<?php
/**
 * Custom Global Header
 */

// Disable Divi default header
function ch_disable_divi_header() {
    remove_action( 'et_header_top', 'et_add_mobile_navigation' );
}
add_action( 'init', 'ch_disable_divi_header' );

// Replace Divi header with custom one
function ch_custom_header() {
    $logo_url      = ch_config( 'logo_url' );
    $team_name     = ch_config( 'team_name', 'Club Hockey' );
    $top_bar_label = ch_config( 'top_bar_label', $team_name );
    $league_url    = ch_config( 'league_url' );
    $league_tag    = ch_config( 'league_tagline', '' );
    $instagram_url = ch_config( 'instagram_url' );
    ?>

    <!-- TOP BAR -->
    <div class="ch-top-bar">
        <span class="ch-top-bar-label"><?php echo esc_html( $top_bar_label ); ?></span>
        <?php if ( $league_url && $league_tag ) : ?>
            <a href="<?php echo esc_url( $league_url ); ?>" class="ch-top-bar-acha" target="_blank" rel="noopener"><?php echo esc_html( $league_tag ); ?></a>
        <?php endif; ?>
    </div>

    <!-- HEADER -->
    <header id="ch-header" class="ch-header">
        <div class="ch-header-inner">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ch-logo-block">
                <?php if ( $logo_url ) : ?>
                    <div class="ch-logo">
                        <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
                    </div>
                <?php endif; ?>
                <div class="ch-logo-text">
                    <div class="ch-primary-name"><?php echo esc_html( $team_name ); ?></div>
                </div>
            </a>

            <nav class="ch-nav" id="ch-mainnav" aria-label="Primary Navigation">
                <div class="ch-nav-ink" id="ch-nav-ink"></div>
                <?php wp_nav_menu( array(
                    'menu'           => 'Main Nav',
                    'container'      => false,
                    'menu_class'     => 'ch-nav-list',
                    'fallback_cb'    => false,
                ) ); ?>
                <?php if ( $instagram_url ) : ?>
                    <a href="<?php echo esc_url( $instagram_url ); ?>" class="ch-nav-link ch-btn-follow" target="_blank" rel="noopener"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg> Follow Us</a>
                <?php endif; ?>
            </nav>

            <button class="ch-menu-toggle" aria-label="Toggle Menu" aria-expanded="false">
                <span class="ch-hamburger"></span>
            </button>
        </div>
    </header>
    <?php
}
add_action( 'et_before_main_content', 'ch_custom_header', 1 );

// Hide default Divi header via body class
function ch_body_class( $classes ) {
    $classes[] = 'ch-custom-header';
    return $classes;
}
add_filter( 'body_class', 'ch_body_class' );
