
<?php
/**
 * TBR Race Write-Ups
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================
   REGISTER CUSTOM POST TYPE
========================================= */

function tbr_register_race_writeups() {

    $labels = array(
        'name'               => 'Race Write-Ups',
        'singular_name'      => 'Race Write-Up',
        'menu_name'          => 'Race Write-Ups',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Race Write-Up',
        'edit_item'          => 'Edit Race Write-Up',
        'new_item'           => 'New Race Write-Up',
        'view_item'          => 'View Race Write-Up',
        'search_items'       => 'Search Race Write-Ups',
        'not_found'          => 'No race write-ups found',
        'not_found_in_trash' => 'No race write-ups found in Trash',
        'all_items'          => 'All Race Write-Ups',
    );

    register_post_type( 'race_writeup', array(

        'labels'              => $labels,
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'exclude_from_search' => false,

        'has_archive'         => 'race-write-ups',

        'rewrite' => array(
            'slug'       => 'race-write-ups',
            'with_front' => false,
        ),

        'menu_icon' => 'dashicons-awards',

        'supports' => array(
            'title',
            'thumbnail',
        ),

    ) );


    /* =========================================
    ADMIN COLUMNS
    ========================================= */

    /**
     * Customize the Race Write-Ups admin list columns.
     */
    function race_writeup_admin_columns( $columns ) {

        $new_columns = array();

        $new_columns['cb']             = $columns['cb'];
        $new_columns['title']          = 'Race Name';
        $new_columns['race_runner']    = 'Race Runner';
        $new_columns['race_date']      = 'Race Date';
        $new_columns['race_location']  = 'Location';
        $new_columns['race_distance']  = 'Distance';
        $new_columns['date']           = 'Published';

        return $new_columns;

    }
    add_filter( 'manage_race_writeup_posts_columns', 'race_writeup_admin_columns' );


    /**
     * Display ACF field values in the custom columns.
     */
    function race_writeup_admin_column_content( $column, $post_id ) {

        switch ( $column ) {

            case 'race_runner':
                $runner = get_field( 'race_runner', $post_id );

                echo $runner ? esc_html( $runner ) : '—';
                break;    
        
         case 'race_date':
            $race_date = get_field( 'race_date', $post_id );

            if ( $race_date ) {
                $date = DateTime::createFromFormat( 'd/m/Y', $race_date );

                if ( $date ) {
                    echo esc_html( $date->format( 'M j, Y' ) );
                } else {
                    echo '—';
                }
            } else {
                echo '—';
            }
            break;

            case 'race_location':
                $location = get_field( 'race_location', $post_id );

                echo $location ? esc_html( $location ) : '—';
                break;

            case 'race_distance':
                $distance = get_field( 'race_distance', $post_id );

                echo $distance ? esc_html( $distance ) : '—';
                break;

        }

    }
    add_action( 'manage_race_writeup_posts_custom_column', 'race_writeup_admin_column_content', 10, 2 );


}

add_action( 'init', 'tbr_register_race_writeups' );
