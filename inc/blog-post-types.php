<?php
/**
 * Include custom post types in Divi Blog module queries.
 * CPT slugs are defined in config.php under 'cpt_slugs'.
 */

function ch_divi_blog_multi_types( $query, $attrs ) {
    $cpt_slugs = ch_config( 'cpt_slugs', array() );
    if ( empty( $cpt_slugs ) ) {
        return $query;
    }

    $types = array_merge( array( 'post' ), $cpt_slugs );
    $query->set( 'post_type', $types );
    $query->query( $query->query_vars );
    return $query;
}
add_filter( 'et_builder_blog_query', 'ch_divi_blog_multi_types', 10, 2 );
