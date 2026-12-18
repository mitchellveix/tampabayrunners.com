<?php

// Styles //
function tampabayrunners_styles() {

    wp_enqueue_style(
        'tampabayrunners-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-header',
        get_template_directory_uri() . '/assets/css/header.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-footer',
        get_template_directory_uri() . '/assets/css/footer.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-primary-hero',
        get_template_directory_uri() . '/assets/css/primary-hero.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-two-column',
        get_template_directory_uri() . '/assets/css/two-column.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-board-of-directors',
        get_template_directory_uri() . '/assets/css/board-of-directors.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-banner',
        get_template_directory_uri() . '/assets/css/banner.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-secondary-hero',
        get_template_directory_uri() . '/assets/css/secondary-hero.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-social-banner',
        get_template_directory_uri() . '/assets/css/social-banner.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-club-history-timeline',
        get_template_directory_uri() . '/assets/css/club-history-timeline.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-sponsorship-opportunities',
        get_template_directory_uri() . '/assets/css/sponsorship-opportunities.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-image-content',
        get_template_directory_uri() . '/assets/css/image-content.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-strawberry-classic',
        get_template_directory_uri() . '/assets/css/strawberry-classic.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-strawberry-classic',
        get_template_directory_uri() . '/assets/css/strawberry-classic.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-latest-race-write-ups',
        get_template_directory_uri() . '/assets/css/latest-race-write-ups.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'tampabayrunners-single-race-write-up',
        get_template_directory_uri() . '/assets/css/single-race-write-up.css',
        array('tampabayrunners-style'),
        wp_get_theme()->get('Version')
    );

}

add_action('wp_enqueue_scripts', 'tampabayrunners_styles');

// Scripts //
// function vikesstudio_enqueue_portfolio_filter_scripts() {

//     wp_enqueue_script(
//         'vikesstudio-portfolio-filter',
//         get_template_directory_uri() . '/assets/js/portfolio-filter.js',
//         array(),
//         '1.0',
//         true
//     );
// }

// add_action('wp_enqueue_scripts','tampabayrunners_enqueue_portfolio_filter_scripts');

// Fonts //
function tbr_enqueue_fonts() {
    wp_enqueue_style(
        'tbr-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:ital,wght@0,600;0,700;0,800;1,700;1,800&display=swap',
        array(),
        null
    );
}
add_action('wp_enqueue_scripts', 'tbr_enqueue_fonts');
add_action('enqueue_block_editor_assets', 'tbr_enqueue_fonts');

// Patterns //
function tampabayrunners_register_patterns(){

    register_block_pattern_category(
        'tampabayrunners',
        array(
            'label' => 'Tampa Bay Runners'
        )
    );

}

add_action(
    'init',
    'tampabayrunners_register_patterns'
);

//Pattern files //
function tampabayrunners_register_pattern_files(){

    register_block_pattern(
        'tampabayrunners/two-column',
        array(
            'title' => 'Two Column',
            'content' => file_get_contents(
                get_template_directory() 
                . '/patterns/two-column.php'
            )
        )
    );

    register_block_pattern(
        'tampabayrunners/primary-hero',
        array(
            'title' => 'Primary Hero',
            'content' => file_get_contents(
                get_template_directory() 
                . '/patterns/primary-hero.php'
            )
        )
    );

    register_block_pattern(
        'tampabayrunners/board-of-directors',
        array(
            'title' => 'Board of Directors',
            'content' => file_get_contents(
                get_template_directory() 
                . '/patterns/board-of-directors.php'
            )
        )
    );

    register_block_pattern(
        'tampabayrunners/banner',
        array(
            'title' => 'Banner',
            'content' => file_get_contents(
                get_template_directory() 
                . '/patterns/banner.php'
            )
        )
    );

    register_block_pattern(
        'tampabayrunners/secondary-hero',
        array(
            'title' => 'Secondary Hero',
            'content' => file_get_contents(
                get_template_directory() 
                . '/patterns/secondary-hero.php'
            )
        )
    );

    register_block_pattern(
        'tampabayrunners/social-banner',
        array(
            'title' => 'Social Banner',
            'content' => file_get_contents(
                get_template_directory() 
                . '/patterns/social-banner.php'
            )
        )
    );

    register_block_pattern(
        'tampabayrunners/image-content',
        array(
            'title' => 'Image Content',
            'content' => file_get_contents(
                get_template_directory() 
                . '/patterns/image-content.php'
            )
        )
    );

}

add_action('init','tampabayrunners_register_pattern_files');