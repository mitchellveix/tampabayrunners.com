
<?php
/**
 * TBR Testimonials
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================
   REGISTER CUSTOM POST TYPE
========================================= */

function tbr_register_testimonials() {

    $labels = array(
        'name'               => 'Testimonials',
        'singular_name'      => 'Testimonial',
        'menu_name'          => 'Testimonials',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Testimonial',
        'edit_item'          => 'Edit Testimonial',
        'new_item'           => 'New Testimonial',
        'view_item'          => 'View Testimonial',
        'search_items'       => 'Search Testimonials',
        'not_found'          => 'No testimonials found',
        'not_found_in_trash' => 'No testimonials found in Trash',
        'all_items'          => 'All Testimonials',
    );

    register_post_type( 'tbr_testimonial', array(
        'labels'              => $labels,
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'exclude_from_search' => true,
        'has_archive'         => false,
        'rewrite'             => false,
        'menu_icon'           => 'dashicons-format-quote',
        'supports'            => array( 'title' ),
    ) );

}

add_action( 'init', 'tbr_register_testimonials' );


/* =========================================
   CHANGE TITLE PLACEHOLDER
========================================= */

function tbr_testimonial_title_placeholder( $title, $post ) {

    if ( 'tbr_testimonial' === $post->post_type ) {
        return 'Enter runner name';
    }

    return $title;

}

add_filter(
    'enter_title_here',
    'tbr_testimonial_title_placeholder',
    10,
    2
);


/* =========================================
   ADMIN - CUSTOM COLUMNS
========================================= */

function tbr_testimonial_admin_columns( $columns ) {

    return array(
        'cb'                  => $columns['cb'],
        'title'               => 'Runner Name',
        'testimonial_quote'   => 'Quote',
        'testimonial_details' => 'Runner Details',
        'testimonial_order'   => 'Display Order',
        'date'                => 'Date',
    );

}

add_filter(
    'manage_tbr_testimonial_posts_columns',
    'tbr_testimonial_admin_columns'
);


/* =========================================
   ADMIN - POPULATE CUSTOM COLUMNS
========================================= */

function tbr_testimonial_admin_column_content(
    $column,
    $post_id
) {

    switch ( $column ) {

        case 'testimonial_quote':

            $quote = get_post_meta(
                $post_id,
                'testimonial_quote',
                true
            );

            echo $quote
                ? esc_html(
                    wp_trim_words( $quote, 25, '...' )
                )
                : '&mdash;';

            break;


        case 'testimonial_details':

            $details = get_post_meta(
                $post_id,
                'testimonial_details',
                true
            );

            echo $details
                ? esc_html( $details )
                : '&mdash;';

            break;


        case 'testimonial_order':

            $order = get_post_meta(
                $post_id,
                'testimonial_order',
                true
            );

            echo esc_html( (int) $order );

            break;

    }

}

add_action(
    'manage_tbr_testimonial_posts_custom_column',
    'tbr_testimonial_admin_column_content',
    10,
    2
);


/* =========================================
   ADMIN - SORTABLE COLUMNS
========================================= */

function tbr_testimonial_sortable_columns( $columns ) {

    $columns['title'] = 'title';

    $columns['testimonial_order'] = 'testimonial_order';

    return $columns;

}

add_filter(
    'manage_edit-tbr_testimonial_sortable_columns',
    'tbr_testimonial_sortable_columns'
);


/* =========================================
   ADMIN - DEFAULT SORT ORDER
========================================= */

function tbr_testimonial_admin_sorting( $clauses, $query ) {

    global $wpdb;

    if (
        ! is_admin() ||
        ! $query->is_main_query() ||
        'tbr_testimonial' !== $query->get( 'post_type' )
    ) {
        return $clauses;
    }

    $screen = get_current_screen();

    if (
        ! $screen ||
        'edit-tbr_testimonial' !== $screen->id
    ) {
        return $clauses;
    }

    $orderby = $query->get( 'orderby' );

    if (
        ! empty( $orderby ) &&
        'testimonial_order' !== $orderby
    ) {
        return $clauses;
    }

    $direction = (
        'testimonial_order' === $orderby &&
        'DESC' === strtoupper(
            (string) $query->get( 'order' )
        )
    ) ? 'DESC' : 'ASC';

    $clauses['orderby'] = "
        COALESCE(
            (
                SELECT CAST(pm.meta_value AS SIGNED)
                FROM {$wpdb->postmeta} AS pm
                WHERE pm.post_id = {$wpdb->posts}.ID
                AND pm.meta_key = 'testimonial_order'
                ORDER BY pm.meta_id DESC
                LIMIT 1
            ),
            0
        ) {$direction},
        {$wpdb->posts}.post_date DESC,
        {$wpdb->posts}.ID DESC
    ";

    return $clauses;

}

add_filter(
    'posts_clauses',
    'tbr_testimonial_admin_sorting',
    10,
    2
);


/* =========================================
   ADMIN - ENQUEUE STYLES
========================================= */

function tbr_testimonial_admin_assets() {

    $screen = get_current_screen();

    if (
        ! $screen ||
        'tbr_testimonial' !== $screen->post_type
    ) {
        return;
    }

    $plugin_url  = plugin_dir_url( __DIR__ );
    $plugin_path = plugin_dir_path( __DIR__ );

    $css = 'assets/css/testimonials-admin.css';

    if ( file_exists( $plugin_path . $css ) ) {

        wp_enqueue_style(
            'tbr-testimonials-admin',
            $plugin_url . $css,
            array(),
            filemtime( $plugin_path . $css )
        );

    }

}

add_action(
    'admin_enqueue_scripts',
    'tbr_testimonial_admin_assets'
);


/* =========================================
   FRONT END - ENQUEUE CSS AND JS
========================================= */

function tbr_testimonial_assets() {

    $plugin_url  = plugin_dir_url( __DIR__ );
    $plugin_path = plugin_dir_path( __DIR__ );

    $css = 'assets/css/testimonials.css';
    $js  = 'assets/js/testimonials.js';

    if ( file_exists( $plugin_path . $css ) ) {

        wp_enqueue_style(
            'tbr-testimonials',
            $plugin_url . $css,
            array(),
            filemtime( $plugin_path . $css )
        );

    }

    if ( file_exists( $plugin_path . $js ) ) {

        wp_enqueue_script(
            'tbr-testimonials',
            $plugin_url . $js,
            array(),
            filemtime( $plugin_path . $js ),
            true
        );

    }

}

add_action(
    'wp_enqueue_scripts',
    'tbr_testimonial_assets',
    20
);


/* =========================================
   GET PUBLISHED TESTIMONIALS
========================================= */

function tbr_get_testimonials() {

    $posts = get_posts( array(
        'post_type'      => 'tbr_testimonial',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => array(
            'date' => 'DESC',
            'ID'   => 'DESC',
        ),
    ) );

    $testimonials = array();

    foreach ( $posts as $post ) {

        $quote = get_post_meta(
            $post->ID,
            'testimonial_quote',
            true
        );

        if (
            ! is_string( $quote ) ||
            '' === trim( $quote )
        ) {
            continue;
        }

        $testimonials[] = array(

            'id' => $post->ID,

            'name' => get_the_title( $post->ID ),

            'quote' => trim( $quote ),

            'details' => get_post_meta(
                $post->ID,
                'testimonial_details',
                true
            ),

            'order' => (int) get_post_meta(
                $post->ID,
                'testimonial_order',
                true
            ),

            'date' => $post->post_date,

        );

    }

    usort( $testimonials, function( $a, $b ) {

        $order = $a['order'] <=> $b['order'];

        if ( 0 !== $order ) {
            return $order;
        }

        $date = strcmp( $b['date'], $a['date'] );

        if ( 0 !== $date ) {
            return $date;
        }

        return $b['id'] <=> $a['id'];

    } );

    return $testimonials;

}


/* =========================================
   TESTIMONIALS SHORTCODE
========================================= */

function tbr_testimonials_shortcode( $atts ) {

    $atts = shortcode_atts(
        array(
            'image'    => '',
            'heading'  => 'What Our Runners Say',
            'autoplay' => 'false',
            'interval' => '7000',
        ),
        $atts,
        'tbr_testimonials'
    );

    $testimonials = tbr_get_testimonials();

    if ( empty( $testimonials ) ) {
        return '';
    }

    $count = count( $testimonials );

    $id = wp_unique_id( 'tbr-testimonials-' );

    $image = esc_url( $atts['image'] );

    $heading = sanitize_text_field(
        $atts['heading']
    );

    $autoplay = filter_var(
        $atts['autoplay'],
        FILTER_VALIDATE_BOOLEAN
    );

    $interval = max(
        3000,
        absint( $atts['interval'] )
    );

    $classes = 'tbr-testimonials';

    if ( empty( $image ) ) {
        $classes .= ' tbr-testimonials-no-image';
    }

    ob_start();

    ?>

    <section
        id="<?php echo esc_attr( $id ); ?>"
        class="<?php echo esc_attr( $classes ); ?>"
        aria-labelledby="<?php echo esc_attr( $id . '-heading' ); ?>"
        data-autoplay="<?php echo $autoplay ? 'true' : 'false'; ?>"
        data-interval="<?php echo esc_attr( $interval ); ?>"
    >

        <?php if ( ! empty( $image ) ) : ?>

            <!-- STATIC IMAGE -->

            <div class="tbr-testimonials-image">

                <img
                    src="<?php echo esc_url( $image ); ?>"
                    alt=""
                    loading="lazy"
                    decoding="async"
                >

            </div>

        <?php endif; ?>


        <!-- TESTIMONIAL CONTENT -->

        <div class="tbr-testimonials-content">


            <!-- SECTION HEADING -->

            <h2
                id="<?php echo esc_attr( $id . '-heading' ); ?>"
                class="tbr-testimonials-heading"
            >
                <?php echo esc_html( $heading ); ?>
            </h2>


            <!-- QUOTE AREA -->

            <div class="tbr-testimonials-body">

                <span
                    class="tbr-testimonials-quote-icon"
                    aria-hidden="true"
                >&#8220;</span>


                <!-- TESTIMONIAL SLIDES -->

                <div
                    id="<?php echo esc_attr( $id . '-slides' ); ?>"
                    class="tbr-testimonials-slides"
                    aria-live="polite"
                    aria-atomic="true"
                >

                    <?php foreach ( $testimonials as $index => $testimonial ) : ?>

                        <div
                            class="tbr-testimonial-slide<?php echo 0 === $index ? ' is-active' : ''; ?>"
                            role="group"
                            aria-roledescription="slide"
                            aria-label="<?php echo esc_attr( ( $index + 1 ) . ' of ' . $count ); ?>"
                            aria-hidden="<?php echo 0 === $index ? 'false' : 'true'; ?>"
                            <?php if ( 0 !== $index ) echo 'hidden'; ?>
                        >

                            <div class="tbr-testimonial-quote">

                                <p class="tbr-testimonial-text">
                                    &ldquo;<?php echo esc_html( $testimonial['quote'] ); ?>&rdquo;
                                </p>


                                <div class="tbr-testimonial-author">

                                    <span class="tbr-testimonial-name">
                                        &ndash; <?php echo esc_html( $testimonial['name'] ); ?>
                                    </span>

                                    <?php if ( ! empty( $testimonial['details'] ) ) : ?>

                                        <span class="tbr-testimonial-details">
                                            <?php echo esc_html( $testimonial['details'] ); ?>
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>


            <!-- CAROUSEL NAVIGATION -->

            <?php if ( $count > 1 ) : ?>

                <div
                    class="tbr-testimonials-controls"
                    role="group"
                    aria-label="Testimonial navigation"
                    hidden
                >


                    <!-- PREVIOUS ARROW -->

                    <button
                        type="button"
                        class="tbr-testimonials-arrow tbr-testimonials-prev"
                        aria-label="Previous testimonial"
                        aria-controls="<?php echo esc_attr( $id . '-slides' ); ?>"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            width="18"
                            height="18"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                            focusable="false"
                        >
                            <path d="M15 5l-7 7 7 7"/>
                        </svg>

                    </button>


                    <!-- PAGINATION DOTS -->

                    <div
                        class="tbr-testimonials-dots"
                        role="group"
                        aria-label="Choose a testimonial"
                    >

                        <?php for ( $i = 0; $i < $count; $i++ ) : ?>

                            <button
                                type="button"
                                class="tbr-testimonials-dot<?php echo 0 === $i ? ' is-active' : ''; ?>"
                                data-index="<?php echo esc_attr( $i ); ?>"
                                aria-label="Show testimonial <?php echo esc_attr( $i + 1 ); ?>"
                                aria-controls="<?php echo esc_attr( $id . '-slides' ); ?>"
                                aria-current="<?php echo 0 === $i ? 'true' : 'false'; ?>"
                            ></button>

                        <?php endfor; ?>

                    </div>


                    <!-- NEXT ARROW -->

                    <button
                        type="button"
                        class="tbr-testimonials-arrow tbr-testimonials-next"
                        aria-label="Next testimonial"
                        aria-controls="<?php echo esc_attr( $id . '-slides' ); ?>"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            width="18"
                            height="18"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                            focusable="false"
                        >
                            <path d="M9 5l7 7-7 7"/>
                        </svg>

                    </button>


                    <!-- OPTIONAL AUTOPLAY CONTROL -->

                    <?php if ( $autoplay ) : ?>

                        <button
                            type="button"
                            class="tbr-testimonials-pause"
                            aria-label="Pause automatic rotation"
                        >
                            <span aria-hidden="true">&#10074;&#10074;</span>
                        </button>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

        </div>

    </section>

    <?php

    /* =========================================
       CLEAN SHORTCODE OUTPUT
    ========================================= */

    $html = ob_get_clean();

    // Remove HTML comments.
    $html = preg_replace(
        '/<!--.*?-->/s',
        '',
        $html
    );

    // Remove whitespace between HTML elements.
    $html = preg_replace(
        '/>\s+</',
        '><',
        $html
    );

    // Remove remaining line breaks and tabs.
    $html = str_replace(
        array( "\r", "\n", "\t" ),
        ' ',
        $html
    );

    return trim( $html );

}

add_shortcode(
    'tbr_testimonials',
    'tbr_testimonials_shortcode'
);