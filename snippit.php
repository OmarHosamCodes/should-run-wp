<?php


/**
 * Determines if the plugin should run on the current page.
 *
 * This function is hooked into the 'wp' action hook, which runs after
 * the query is parsed but before the template is loaded. This ensures
 * that conditional tags like is_page() are available.
 */
function should_run() {

    // -----------------------------------------------------------------
    // SCENARIO 1: Disable plugin on specific pages.
    // -----------------------------------------------------------------
    // Use this block if you want the plugin to run EVERYWHERE EXCEPT
    // on the pages listed in the $excluded_pages array.
    //
    // You can identify pages by their ID, slug (the part of the URL), or title.
    //
    $excluded_pages = array(
        'about-us', // Page slug
        'contact',  // Page slug
        10,         // Page ID
        'Privacy Policy' // Page Title
    );

    if ( is_page( $excluded_pages ) ) {
        // If we are on one of the excluded pages, stop the plugin.
        // We do this by returning early from this function.
        return;
    }


    // -----------------------------------------------------------------
    // SCENARIO 2: Enable plugin ONLY on specific pages.
    // -----------------------------------------------------------------
    // Use this block if you want the plugin to run ONLY on the pages
    // listed in the $included_pages array and be disabled everywhere else.
    //
    // To use this, you would comment out or delete SCENARIO 1.
    /*
    $included_pages = array(
        'shop',     // Page slug
        'products', // Page slug
        25,         // Page ID
        'My Account' // Page Title
    );

    if ( ! is_page( $included_pages ) ) {
        // If we are NOT on one of the included pages, stop the plugin.
        return;
    }
    */

}
// Hook the function to the 'wp' action.
add_action( 'wp', 'should_run' );

