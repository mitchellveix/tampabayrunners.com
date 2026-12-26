
<?php
/**
 * Race Write-Up field shortcode.
 *
 * Usage:
 * [tbr_race_field field="race_runner" tag="h2"]
 * [tbr_race_field field="race_name" tag="h1"]
 * [tbr_race_field field="race_date"]
 * [tbr_race_field field="race_location"]
 * [tbr_race_field field="race_distance"]
 * [tbr_race_field field="race_website"]
 * [tbr_race_field field="race_featured_quote" tag="h2"]
 * [tbr_race_field field="race_summary"]
 * [tbr_race_field field="race_summary" limit="160"]
 */


// Register placeholder shortcode.
function tbr_race_field_placeholder( $atts ) {

    $atts = shortcode_atts(
        array(
            'field'     => '',
            'limit'     => 0,
            'class'     => '',
            'link_text' => 'Visit race website',
            'tag'       => 'span',
        ),
        $atts,
        'tbr_race_field'
    );

    return sprintf(
        '[tbr_race_field_render field="%s" limit="%s" class="%s" link_text="%s" tag="%s"]',
        esc_attr( $atts['field'] ),
        absint( $atts['limit'] ),
        esc_attr( $atts['class'] ),
        esc_attr( $atts['link_text'] ),
        esc_attr( $atts['tag'] )
    );
}


// Render ACF field shortcode.
function tbr_race_field_shortcode( $atts ) {

    $atts = shortcode_atts(
        array(
            'field'     => '',
            'limit'     => 0,
            'class'     => '',
            'link_text' => 'Visit race website',
            'tag'       => 'span',
        ),
        $atts,
        'tbr_race_field_render'
    );

    // Allowed ACF fields.
    $allowed_fields = array(
        'race_runner',
        'race_name',
        'race_date',
        'race_location',
        'race_distance',
        'race_website',
        'race_featured_quote',
        'race_summary',
    );

    if ( ! in_array( $atts['field'], $allowed_fields, true ) ) {
        return '';
    }

    $post_id = get_the_ID();

    if ( ! $post_id || ! function_exists( 'get_field' ) ) {
        return '';
    }

    // Get raw value for race summary to avoid double formatting.
    $value = get_field(
        $atts['field'],
        $post_id,
        'race_summary' !== $atts['field']
    );

    if ( empty( $value ) || ! is_scalar( $value ) ) {
        return '';
    }

    $value = trim( (string) $value );


    // Format race date.
    if ( 'race_date' === $atts['field'] ) {

        $date = false;

        $date_formats = array(
            '!d/m/Y',
            '!Ymd',
            '!Y-m-d',
        );

        foreach ( $date_formats as $format ) {

            $date = DateTime::createFromFormat(
                $format,
                $value
            );

            if ( $date ) {
                break;
            }
        }

        if ( ! $date ) {
            return '';
        }

        $value = wp_date( 'M j, Y', $date->getTimestamp() );
    }


    // Handle race summary.
    if ( 'race_summary' === $atts['field'] ) {

        $limit = absint( $atts['limit'] );

        // Only truncate when a limit is specified.
        if ( $limit > 0 && mb_strlen( $value ) > $limit ) {

            $value = mb_substr( $value, 0, $limit );

            $value = rtrim( $value ) . '...';
        }

        // Escape content and automatically create paragraphs.
        $value = wpautop( esc_html( $value ) );
    }


    // Sanitize CSS class.
    $class = sanitize_html_class( $atts['class'] );


    // Render race website as a clickable link.
    if ( 'race_website' === $atts['field'] ) {

        $url = esc_url( $value );

        if ( ! $url ) {
            return '';
        }

        return sprintf(
            '<a class="%s" href="%s">%s</a>',
            esc_attr( $class ),
            $url,
            esc_html( $atts['link_text'] )
        );
    }


    // Allowed HTML tags.
    $allowed_tags = array(
        'span',
        'div',
        'h1',
        'h2',
        'h3',
        'h4',
        'h5',
        'h6',
        'p',
    );

    // Validate HTML tag.
    $tag = in_array( $atts['tag'], $allowed_tags, true )
        ? $atts['tag']
        : 'span';


    // Render remaining fields.
    if ( 'race_featured_quote' === $atts['field'] ) {
        $value = '<span class="quote-icon" aria-hidden="true">“</span>' . esc_html( $value );
    } else {
        $value = 'race_summary' === $atts['field']
            ? $value
            : esc_html( $value );
    }

    // Render remaining fields.
    return sprintf(
        '<%1$s class="%2$s">%3$s</%1$s>',
        $tag,
        esc_attr( $class ),
        $value
    );
}


// Allow shortcodes inside WordPress blocks.
add_filter( 'render_block', function( $block_content ) {

    if ( strpos( $block_content, '[tbr_race_field_render' ) === false ) {
        return $block_content;
    }

    return do_shortcode( $block_content );

}, 20 );


// Register shortcodes.
add_shortcode( 'tbr_race_field', 'tbr_race_field_placeholder' );

add_shortcode( 'tbr_race_field_render', 'tbr_race_field_shortcode' );
