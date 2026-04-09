<?php
/**
 * Scores Strip — recent results + next game
 * Renders below the header via et_before_main_content hook.
 * Requires the Puck Press plugin.
 *
 * HTML is cached in a transient for 60 seconds to avoid
 * running DB queries on every page load.
 */

/**
 * Get the main Puck Press schedule ID (is_main = 1).
 * Cached for 1 hour. Filterable via 'ch_scores_schedule_id'.
 */
function ch_get_main_schedule_id() {
    $cached = get_transient( 'ch_main_schedule_id' );
    if ( $cached !== false && (int) $cached > 0 ) {
        return apply_filters( 'ch_scores_schedule_id', (int) $cached );
    }

    global $wpdb;
    $table = $wpdb->prefix . 'pp_schedules';

    $id = $wpdb->get_var( "SELECT id FROM $table WHERE is_main = 1 LIMIT 1" );
    if ( ! $id ) {
        $id = $wpdb->get_var( "SELECT id FROM $table ORDER BY id ASC LIMIT 1" );
    }

    $id = $id ? (int) $id : 0;
    if ( $id > 0 ) {
        set_transient( 'ch_main_schedule_id', $id, HOUR_IN_SECONDS );
    }

    return apply_filters( 'ch_scores_schedule_id', $id );
}

/**
 * Render the scores strip. Output is cached for 60 seconds.
 */
function ch_scores_strip() {
    $html = get_transient( 'ch_scores_strip_html' );
    if ( $html !== false ) {
        echo $html;
        return;
    }

    $html = ch_build_scores_strip();
    if ( $html ) {
        set_transient( 'ch_scores_strip_html', $html, 60 );
        echo $html;
    }
}
add_action( 'et_before_main_content', 'ch_scores_strip', 2 );

/**
 * Build the scores strip HTML.
 */
function ch_build_scores_strip() {
    $class_file = WP_PLUGIN_DIR . '/puck-press/includes/shortcodes/class-puck-press-data-shortcodes.php';
    if ( ! class_exists( 'Puck_Press_Data_Shortcodes' ) ) {
        if ( file_exists( $class_file ) ) {
            require_once $class_file;
        } else {
            return '';
        }
    }

    $data        = new Puck_Press_Data_Shortcodes();
    $schedule_id = ch_get_main_schedule_id();
    if ( ! $schedule_id ) {
        return '';
    }

    $next_game  = $data->get_next_game( $schedule_id );
    $recent     = $data->get_completed_games( $schedule_id );
    $upcoming   = $data->get_upcoming_games( $schedule_id );

    $show_count = $next_game ? 3 : 4;
    $recent     = array_slice( $recent, 0, $show_count );
    $recent     = array_reverse( $recent ); // oldest first, latest on the right

    if ( empty( $recent ) && ! empty( $upcoming ) ) {
        $upcoming = array_slice( $upcoming, 0, 4 );
    } else {
        $upcoming = array();
    }

    // Nothing at all
    if ( empty( $recent ) && empty( $upcoming ) && ! $next_game ) {
        return '<div class="ch-scores-strip"><div class="ch-scores-inner"><div class="ch-scores-empty">No games scheduled yet</div></div></div>';
    }

    ob_start();
    ?>
    <div class="ch-scores-strip">
        <div class="ch-scores-inner">
            <?php
            foreach ( $recent as $game ) :
                $date     = $data->extract_game_field( $game, 'date', 'M j' );
                $target   = $data->extract_game_field( $game, 'target_team' );
                $opponent = $data->extract_game_field( $game, 'opponent' );
                $t_logo   = $data->extract_game_field( $game, 'target_logo' );
                $o_logo   = $data->extract_game_field( $game, 'opponent_logo' );
                $t_score  = isset( $game['target_score'] ) ? $game['target_score'] : '';
                $o_score  = isset( $game['opponent_score'] ) ? $game['opponent_score'] : '';
                $result   = $data->derive_result( $game );

                $t_class = '';
                $o_class = '';
                if ( $result === 'W' ) {
                    $t_class = 'won';
                    $o_class = 'lost';
                } elseif ( $result === 'L' || $result === 'OTL' ) {
                    $t_class = 'lost';
                    $o_class = 'won';
                }

                $status_label = $data->extract_game_field( $game, 'status' );
                ?>
                <div class="ch-score-item">
                    <div class="ch-score-date"><?php echo esc_html( $date ); ?></div>
                    <div class="ch-score-matchup">
                        <div class="ch-score-row <?php echo esc_attr( $t_class ); ?>">
                            <?php if ( $t_logo ) : ?>
                                <img class="ch-score-logo" src="<?php echo esc_url( $t_logo ); ?>" alt="">
                            <?php endif; ?>
                            <span class="ch-score-team"><?php echo esc_html( $target ); ?></span>
                            <span class="ch-score-pts"><?php echo esc_html( $t_score ); ?></span>
                        </div>
                        <div class="ch-score-row <?php echo esc_attr( $o_class ); ?>">
                            <?php if ( $o_logo ) : ?>
                                <img class="ch-score-logo" src="<?php echo esc_url( $o_logo ); ?>" alt="">
                            <?php endif; ?>
                            <span class="ch-score-team"><?php echo esc_html( $opponent ); ?></span>
                            <span class="ch-score-pts"><?php echo esc_html( $o_score ); ?></span>
                        </div>
                    </div>
                    <div class="ch-score-tag"><?php echo esc_html( $status_label ); ?></div>
                </div>
            <?php endforeach; ?>

            <?php if ( $next_game ) :
                $nx_date     = $data->extract_game_field( $next_game, 'date', 'M j' );
                $nx_opponent = $data->extract_game_field( $next_game, 'opponent' );
                $nx_o_logo   = $data->extract_game_field( $next_game, 'opponent_logo' );
                $nx_time     = $data->extract_game_field( $next_game, 'time' );
                $nx_venue    = $data->extract_game_field( $next_game, 'venue' );
                $nx_location = $data->extract_game_field( $next_game, 'location' );
                $nx_label    = ( $nx_location === 'Away' ) ? '@ ' . $nx_opponent : 'vs. ' . $nx_opponent;
                ?>
                <div class="ch-score-item">
                    <div class="ch-score-date"><?php echo esc_html( $nx_date ); ?></div>
                    <?php if ( $nx_o_logo ) : ?>
                        <img class="ch-score-logo-upcoming" src="<?php echo esc_url( $nx_o_logo ); ?>" alt="">
                    <?php endif; ?>
                    <div class="ch-score-upcoming">
                        <div class="ch-score-upcoming-label"><?php echo esc_html( $nx_label ); ?></div>
                        <div class="ch-score-upcoming-detail">
                            <?php echo esc_html( $nx_time ); ?>
                            <?php if ( $nx_venue ) : ?>
                                &bull; <?php echo esc_html( $nx_venue ); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="ch-score-tag ch-score-tag-next">Next Game</div>
                </div>
            <?php endif; ?>

            <?php foreach ( $upcoming as $ug ) :
                $ug_date     = $data->extract_game_field( $ug, 'date', 'M j' );
                $ug_opponent = $data->extract_game_field( $ug, 'opponent' );
                $ug_o_logo   = $data->extract_game_field( $ug, 'opponent_logo' );
                $ug_time     = $data->extract_game_field( $ug, 'time' );
                $ug_venue    = $data->extract_game_field( $ug, 'venue' );
                $ug_location = $data->extract_game_field( $ug, 'location' );
                $ug_label    = ( $ug_location === 'Away' ) ? '@ ' . $ug_opponent : 'vs. ' . $ug_opponent;
                ?>
                <div class="ch-score-item">
                    <div class="ch-score-date"><?php echo esc_html( $ug_date ); ?></div>
                    <?php if ( $ug_o_logo ) : ?>
                        <img class="ch-score-logo-upcoming" src="<?php echo esc_url( $ug_o_logo ); ?>" alt="">
                    <?php endif; ?>
                    <div class="ch-score-upcoming">
                        <div class="ch-score-upcoming-label"><?php echo esc_html( $ug_label ); ?></div>
                        <div class="ch-score-upcoming-detail">
                            <?php echo esc_html( $ug_time ); ?>
                            <?php if ( $ug_venue ) : ?>
                                &bull; <?php echo esc_html( $ug_venue ); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="ch-score-tag">Upcoming</div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
