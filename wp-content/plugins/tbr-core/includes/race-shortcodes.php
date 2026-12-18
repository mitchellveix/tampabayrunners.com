<?php
/**
 * Race Write-Up field shortcode.
 *
 * Usage:
 * [tbr_race_field field="race_date"]
 * [tbr_race_field field="race_location"]
 * [tbr_race_field field="race_runner"]
 * [tbr_race_field field="race_summary" limit="160"]
 */

function tbr_race_field_placeholder( $atts ) {

    $atts = shortcode_atts(
        array(
            'field' => '',
            'limit' => 160,
            'class' => '',
        ),
        $atts,
        'tbr_race_field'
    );

    return sprintf(
        '[tbr_race_field_render field="%s" limit="%s" class="%s"]',
        esc_attr( $atts['field'] ),
        absint( $atts['limit'] ),
        esc_attr( $atts['class'] )
    );
}


function tbr_race_field_shortcode( $atts ) {

    $atts = shortcode_atts(
        array(
            'field' => '',
            'limit' => 160,
            'class' => '',
        ),
        $atts,
        'tbr_race_field_render'
    );

    $allowed_fields = array(
        'race_date',
        'race_location',
        'race_summary',
        'race_runner',
    );

    if ( ! in_array( $atts['field'], $allowed_fields, true ) ) {
        return '';
    }

    $post_id = get_the_ID();

    if ( ! $post_id || ! function_exists( 'get_field' ) ) {
        return '';
    }

    $value = get_field( $atts['field'], $post_id );

    if ( empty( $value ) || ! is_scalar( $value ) ) {
        return '';
    }

    // Format the race date.
    if ( 'race_date' === $atts['field'] ) {

        $date = DateTime::createFromFormat(
            '!d/m/Y',
            (string) $value
        );

        if ( ! $date ) {
            return '';
        }

        $value = wp_date( 'M j, Y', $date->getTimestamp() );
    }

    // Clip the race summary.
    if ( 'race_summary' === $atts['field'] ) {

        $value = trim( wp_strip_all_tags( (string) $value ) );

        $limit = max( 1, absint( $atts['limit'] ) );

        if ( mb_strlen( $value ) > $limit ) {
            $value = mb_substr( $value, 0, $limit );
            $value = rtrim( $value ) . '...';
        }
    }

    // Apply CSS class to all fields.
    $class = sanitize_html_class( $atts['class'] );

    return sprintf(
        '<span class="%s">%s</span>',
        esc_attr( $class ),
        esc_html( (string) $value )
    );
}


add_filter( 'render_block', function( $block_content ) {

    if ( strpos( $block_content, '[tbr_race_field_render' ) === false ) {
        return $block_content;
    }

    return do_shortcode( $block_content );

}, 20 );

add_shortcode( 'tbr_race_field', 'tbr_race_field_placeholder' );
add_shortcode( 'tbr_race_field_render', 'tbr_race_field_shortcode' );
