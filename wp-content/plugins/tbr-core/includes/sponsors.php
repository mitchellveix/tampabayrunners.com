
<?php
/**
 * Tampa Bay Runners - Sponsors
 *
 * Custom post type, admin columns, sorting
 * and admin stylesheet.
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================
   1. REGISTER SPONSORS CUSTOM POST TYPE
========================================= */

function tbr_register_sponsors_post_type() {

    $labels = array(
        'name'               => 'Sponsors',
        'singular_name'      => 'Sponsor',
        'menu_name'          => 'Sponsors',
        'add_new'            => 'Add New Sponsor',
        'add_new_item'       => 'Add New Sponsor',
        'edit_item'          => 'Edit Sponsor',
        'new_item'           => 'New Sponsor',
        'view_item'          => 'View Sponsor',
        'all_items'          => 'All Sponsors',
        'search_items'       => 'Search Sponsors',
        'not_found'          => 'No sponsors found',
        'not_found_in_trash' => 'No sponsors found in Trash',
    );

    $args = array(
        'labels'              => $labels,
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-groups',
        'menu_position'       => 25,
        'supports'            => array( 'title' ),
        'has_archive'         => false,
        'rewrite'             => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
    );

    register_post_type( 'tbr_sponsor', $args );
}

add_action(
    'init',
    'tbr_register_sponsors_post_type'
);


/* =========================================
   2. REGISTER CUSTOM ADMIN COLUMNS
========================================= */

function tbr_sponsor_admin_columns( $columns ) {

    return array(
        'cb'              => $columns['cb'],
        'sponsor_logo'    => 'Logo',
        'title'           => 'Name',
        'sponsor_website' => 'Website',
        'sponsor_order'   => 'Order',
    );
}

add_filter(
    'manage_tbr_sponsor_posts_columns',
    'tbr_sponsor_admin_columns'
);


/* =========================================
   3. POPULATE CUSTOM ADMIN COLUMNS
========================================= */

function tbr_sponsor_admin_column_content( $column, $post_id ) {

    switch ( $column ) {

        /* SPONSOR LOGO */

        case 'sponsor_logo':

            $logo = get_post_meta(
                $post_id,
                'sponsor_logo',
                true
            );

            if ( $logo ) {

                echo wp_get_attachment_image(
                    (int) $logo,
                    'medium',
                    false,
                    array(
                        'class' => 'tbr-admin-sponsor-logo',
                        'alt'   => get_the_title( $post_id ),
                    )
                );

            } else {

                echo '&mdash;';

            }

            break;


        /* SPONSOR WEBSITE */

        case 'sponsor_website':

            $website = get_post_meta(
                $post_id,
                'sponsor_website',
                true
            );

            if ( $website ) {

                printf(
                    '<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
                    esc_url( $website ),
                    esc_html( $website )
                );

            } else {

                echo '&mdash;';

            }

            break;


        /* SPONSOR DISPLAY ORDER */

        case 'sponsor_order':

            $order = get_post_meta(
                $post_id,
                'sponsor_order',
                true
            );

            echo $order !== ''
                ? esc_html( $order )
                : '&mdash;';

            break;
    }
}

add_action(
    'manage_tbr_sponsor_posts_custom_column',
    'tbr_sponsor_admin_column_content',
    10,
    2
);


/* =========================================
   4. SET PRIMARY ADMIN COLUMN
========================================= */

function tbr_sponsor_primary_column( $column, $screen ) {

    if ( 'edit-tbr_sponsor' === $screen ) {
        return 'title';
    }

    return $column;
}

add_filter(
    'list_table_primary_column',
    'tbr_sponsor_primary_column',
    10,
    2
);


/* =========================================
   5. REGISTER SORTABLE ADMIN COLUMNS
========================================= */

function tbr_sponsor_sortable_columns( $columns ) {

    $columns['sponsor_order'] = 'sponsor_order';

    return $columns;
}

add_filter(
    'manage_edit-tbr_sponsor_sortable_columns',
    'tbr_sponsor_sortable_columns'
);


/* =========================================
   6. HANDLE ADMIN COLUMN SORTING
========================================= */

function tbr_sponsor_admin_orderby( $query ) {

    global $pagenow;

    // Only affect the Sponsors admin list.
    if (
        ! is_admin() ||
        ! $query->is_main_query() ||
        'edit.php' !== $pagenow ||
        'tbr_sponsor' !== $query->get( 'post_type' )
    ) {
        return;
    }

    $orderby = $query->get( 'orderby' );

    // Preserve other WordPress sorting options.
    if (
        ! empty( $orderby ) &&
        'sponsor_order' !== $orderby
    ) {
        return;
    }

    // Default to ascending order.
    $direction = 'ASC';

    if (
        'sponsor_order' === $orderby &&
        'DESC' === strtoupper( (string) $query->get( 'order' ) )
    ) {
        $direction = 'DESC';
    }

    // Include sponsors without a saved order value.
    $query->set(
        'meta_query',
        array(
            'relation' => 'OR',

            'sponsor_order_clause' => array(
                'key'     => 'sponsor_order',
                'compare' => 'EXISTS',
                'type'    => 'NUMERIC',
            ),

            'sponsor_order_missing' => array(
                'key'     => 'sponsor_order',
                'compare' => 'NOT EXISTS',
            ),
        )
    );

    // Sort numerically, then alphabetically by name.
    $query->set(
        'orderby',
        array(
            'sponsor_order_clause' => $direction,
            'title'                => 'ASC',
        )
    );
}

add_action(
    'pre_get_posts',
    'tbr_sponsor_admin_orderby'
);


/* =========================================
   7. ENQUEUE ADMIN STYLESHEET
========================================= */

function tbr_sponsor_admin_assets( $hook ) {

    $screen = get_current_screen();

    // Only load on the All Sponsors admin screen.
    if (
        'edit.php' !== $hook ||
        ! $screen ||
        'tbr_sponsor' !== $screen->post_type
    ) {
        return;
    }

    $css_path = plugin_dir_path( __DIR__ )
        . 'assets/css/sponsor-admin.css';

    $css_url = plugin_dir_url( __DIR__ )
        . 'assets/css/sponsor-admin.css';

    if ( ! file_exists( $css_path ) ) {
        return;
    }

    wp_enqueue_style(
        'tbr-sponsor-admin',
        $css_url,
        array(),
        filemtime( $css_path )
    );
}

add_action(
    'admin_enqueue_scripts',
    'tbr_sponsor_admin_assets'
);



/* =========================================
   8. REGISTER SPONSORS SHORTCODE
========================================= 
[tbr_sponsors] = Default title "Our Sponsors"
[tbr_sponsors title="Custom Title"] = Custom title
[tbr_sponsors title=""] = No title

*/



function tbr_sponsors_shortcode( $atts ) {

    // Shortcode attributes.
    $atts = shortcode_atts(
        array(
            'title' => 'Our Sponsors',
        ),
        $atts,
        'tbr_sponsors'
    );

    // Query published sponsors.
    $sponsors = new WP_Query(
        array(
            'post_type'      => 'tbr_sponsor',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'no_found_rows'  => true,
            'meta_key'       => 'sponsor_order',
            'orderby'        => array(
                'meta_value_num' => 'ASC',
                'title'          => 'ASC',
            ),
        )
    );

    // Do not display an empty sponsor section.
    if ( ! $sponsors->have_posts() ) {
        return '';
    }

    // Generate unique IDs for each slider instance.
    $slider_id = wp_unique_id( 'tbr-sponsors-' );
    $track_id  = $slider_id . '-track';

    // Start capturing the HTML.
    ob_start();
    ?>

    <section
        class="tbr-sponsors"
        id="<?php echo esc_attr( $slider_id ); ?>"
        aria-roledescription="carousel"
        aria-label="<?php echo esc_attr(
            $atts['title'] ?: 'Our Sponsors'
        ); ?>"
    >

        <?php if ( ! empty( $atts['title'] ) ) : ?>

            <!-- SPONSORS HEADER -->

            <div class="tbr-sponsors-header">

                <h2 class="tbr-sponsors-title">
                    <?php echo esc_html( $atts['title'] ); ?>
                </h2>

                <span
                    class="tbr-sponsors-underline"
                    aria-hidden="true"
                ></span>

            </div>

        <?php endif; ?>


        <!-- SPONSORS SLIDER -->

        <div class="tbr-sponsors-slider">

            <!-- SLIDER VIEWPORT -->

            <div class="tbr-sponsors-viewport">

                <!-- SLIDER TRACK -->

                <div
                    class="tbr-sponsors-track"
                    id="<?php echo esc_attr( $track_id ); ?>"
                >

                    <?php while ( $sponsors->have_posts() ) : ?>

                        <?php
                        $sponsors->the_post();

                        $sponsor_id   = get_the_ID();
                        $sponsor_name = get_the_title();

                        $sponsor_logo = (int) get_post_meta(
                            $sponsor_id,
                            'sponsor_logo',
                            true
                        );

                        $sponsor_website = esc_url(
                            get_post_meta(
                                $sponsor_id,
                                'sponsor_website',
                                true
                            )
                        );

                        // Generate the sponsor logo.
                        $logo_html = wp_get_attachment_image(
                            $sponsor_logo,
                            'medium_large',
                            false,
                            array(
                                'class'    => 'tbr-sponsor-logo',
                                'alt'      => $sponsor_name,
                                'loading'  => 'lazy',
                                'decoding' => 'async',
                            )
                        );

                        // Skip sponsors without a valid logo.
                        if ( ! $logo_html ) {
                            continue;
                        }
                        ?>

                        <!-- INDIVIDUAL SPONSOR -->

                        <div class="tbr-sponsor-item">

                            <?php if ( $sponsor_website ) : ?>

                                <a
                                    class="tbr-sponsor-link"
                                    href="<?php echo $sponsor_website; ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="<?php echo esc_attr(
                                        $sponsor_name . ' (opens in a new tab)'
                                    ); ?>"
                                >

                                    <?php echo $logo_html; ?>

                                </a>

                            <?php else : ?>

                                <div class="tbr-sponsor-link">

                                    <?php echo $logo_html; ?>

                                </div>

                            <?php endif; ?>

                        </div>

                    <?php endwhile; ?>

                </div>

            </div>


            <!-- SLIDER NAVIGATION -->

            <div
                class="tbr-sponsors-navigation"
                hidden
            >

                <!-- PREVIOUS ARROW -->

                <button
                    type="button"
                    class="tbr-sponsors-arrow tbr-sponsors-prev"
                    aria-label="Previous sponsor"
                    aria-controls="<?php echo esc_attr( $track_id ); ?>"
                >

                    <svg
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        aria-hidden="true"
                        focusable="false"
                    >
                        <path
                            d="M15 18L9 12L15 6"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>

                </button>


                <!-- PAGINATION DOTS -->

                <div
                    class="tbr-sponsors-dots"
                    role="group"
                    aria-label="Sponsor navigation"
                ></div>


                <!-- NEXT ARROW -->

                <button
                    type="button"
                    class="tbr-sponsors-arrow tbr-sponsors-next"
                    aria-label="Next sponsor"
                    aria-controls="<?php echo esc_attr( $track_id ); ?>"
                >

                    <svg
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        aria-hidden="true"
                        focusable="false"
                    >
                        <path
                            d="M9 18L15 12L9 6"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>

                </button>

            </div>

        </div>

        <div
            class="tbr-sponsors-status"
            role="status"
            aria-live="polite"
            aria-atomic="true"
        ></div>

    </section>

    <?php

    // Restore the original WordPress post data.
    wp_reset_postdata();

    // Capture the shortcode HTML.
    $html = ob_get_clean();

    // Remove whitespace between HTML tags to prevent
    // unwanted WordPress automatic paragraph formatting.
    $html = preg_replace( '/>\s+</', '><', $html );

    // Return the cleaned shortcode HTML.
    return trim( $html );
}

add_shortcode(
    'tbr_sponsors',
    'tbr_sponsors_shortcode'
);


/* =========================================
   9. ENQUEUE FRONTEND ASSETS
========================================= */

function tbr_sponsors_frontend_assets() {

    $plugin_path = plugin_dir_path( __DIR__ );
    $plugin_url  = plugin_dir_url( __DIR__ );


    /* SPONSORS CSS */

    $css_path = $plugin_path
        . 'assets/css/sponsors.css';

    $css_url = $plugin_url
        . 'assets/css/sponsors.css';

    if ( file_exists( $css_path ) ) {

        wp_enqueue_style(
            'tbr-sponsors',
            $css_url,
            array(),
            filemtime( $css_path )
        );

    }


    /* SPONSORS JAVASCRIPT */

    $js_path = $plugin_path
        . 'assets/js/sponsors.js';

    $js_url = $plugin_url
        . 'assets/js/sponsors.js';

    if ( file_exists( $js_path ) ) {

        wp_enqueue_script(
            'tbr-sponsors',
            $js_url,
            array(),
            filemtime( $js_path ),
            true
        );

    }

}

add_action(
    'wp_enqueue_scripts',
    'tbr_sponsors_frontend_assets'
);
