<?php
/*
Plugin Name: WP AshUtils
Description: PHP injector for whatever I feel like
Author: Asheiou
Version: 1.0
*/

add_filter( 'login_display_language_dropdown', '__return_true' );

// Hide en_US in the dropdown
add_action( 'login_enqueue_scripts', function() {
    echo '<style>#language-switcher option[value="en_US"] { display: none !important; }</style>';
} );

// Rename English (UK) to English
add_filter( 'wp_get_available_translations', function( $translations ) {
    if ( isset( $translations['en_GB'] ) ) {
        $translations['en_GB']['native_name'] = 'English';
    }
    return $translations;
} );

 // Add block patterns
function polylang_shortcode() {
    ob_start();
    echo '<div class="lang-switcher">';
    pll_the_languages(array(
        'show_flags' => 1,
        'show_names' => 0,
    ));
    echo '</div>';
    return ob_get_clean();
}
add_shortcode( 'polylang', 'polylang_shortcode' );
