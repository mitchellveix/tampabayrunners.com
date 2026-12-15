
<?php
/**
 * Weather card functionality.
 */

// Load weather CSS and JavaScript only when the shortcode is present.
function tbr_weather_assets() {

    global $post;

    if ( is_a( $post, 'WP_Post' ) ) {

        wp_enqueue_style(
            'tbr-weather',
            plugins_url( '../assets/css/weather.css', __FILE__ ),
            array(),
            '1.0'
        );

        wp_enqueue_script(
            'tbr-weather',
            plugins_url( '../assets/js/weather.js', __FILE__ ),
            array(),
            '1.0',
            true
        );

    }

}
add_action( 'wp_enqueue_scripts', 'tbr_weather_assets' );


// Weather card shortcode.
function tbr_weather_shortcode() {

    ob_start();
    ?>

    <div class="tbr-weather">
        <h3>Tampa, FL</h3>
        <div class="tbr-weather-main">
            <span id="tbr-icon">☀️</span>
            <span id="tbr-temp">--°F</span>
        </div>
        <p id="tbr-condition">Loading weather...</p>
        <div class="tbr-weather-range">H: <span id="tbr-high">--°F</span> &nbsp; | &nbsp; L: <span id="tbr-low">--°F</span></div>
    </div>

    <?php
    return ob_get_clean();

}
add_shortcode( 'tbr_weather', 'tbr_weather_shortcode' );
