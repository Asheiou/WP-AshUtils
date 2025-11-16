<?php
/*
Plugin Name: Login: Hide en_US Option
Description: Hides English (United States) on the login screen.
Author: Asheiou
Version: 1.1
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
