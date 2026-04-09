<?php
/**
 * Team Configuration — Club Hockey Divi Child Theme
 *
 * Edit the values below to configure the theme for your team.
 * All team-specific settings are centralized here.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

return array(

    // ── Team Identity ──────────────────────────────────────────
    'team_name'       => 'Club Hockey',           // Displayed in header nav
    'team_full_name'  => 'Club Hockey',            // Full name for footer/copyright
    'org_name'        => 'University',             // University or organization
    'mascot'          => 'Team',                   // Mascot for CTA ("Go [Mascot]")
    'league'          => 'ACHA',                   // League abbreviation
    'division'        => 'Division II',            // Division
    'conference'      => 'Conference',             // Conference name
    'top_bar_label'   => 'University Club Hockey', // Top bar text

    // ── Logo ───────────────────────────────────────────────────
    // Set to a full URL or a path relative to the child theme.
    // Recommended: upload via Media Library and paste the URL here.
    'logo_url'        => '',

    // ── League / Organization Badge ────────────────────────────
    'league_name'     => 'ACHA',
    'league_url'      => 'https://www.achahockey.org/',
    'league_logo_url' => 'https://www.achahockey.org/wp-content/uploads/sites/2/2021/06/acha_logo_sm_white_border.png',
    'league_tagline'  => 'Proud Member of the ACHA', // Top bar right-side text

    // ── Social Media ───────────────────────────────────────────
    'instagram_url'   => '',  // Full URL, e.g. https://www.instagram.com/yourteam/
    'facebook_url'    => '',
    'twitter_url'     => '',

    // ── Footer ─────────────────────────────────────────────────
    'footer_cta_line' => 'Go',                     // CTA text before mascot
    'footer_credit'   => 'Created by Connor Mesec', // Footer credit line (leave empty to hide)

    // ── Puck Press Integration ─────────────────────────────────
    // Custom post type slugs registered by Puck Press.
    // These are included in Divi Blog module queries automatically.
    'cpt_slugs'       => array( 'pp_insta_post', 'pp_game_summary' ),

    // ── Page Slugs ─────────────────────────────────────────────
    // Used for breadcrumbs and footer nav links.
    'news_slug'       => '/news/',
    'schedule_slug'   => '/schedule/',
    'roster_slug'     => '/roster/',
    'stats_slug'      => '/statistics/',
    'recruitment_slug' => '/recruitment/',
    'contact_slug'    => '/contact-us/',
);
