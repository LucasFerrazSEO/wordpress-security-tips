<?php
/*
 * wordpress-security-tips: functions.php snippets
 * Version 1.0.0 (2026-12-03). Reasons and sources: SECURITY-BASELINE.md
 *
 * Paste only the blocks you need into a child theme's functions.php, or save
 * the file as wp-content/mu-plugins/security-tips.php so it survives a theme
 * change. Every block is independent. The blocks marked "optional" are site
 * preferences, not security controls.
 */

// remove unnecessary header information
// Function names use the wpst_ prefix to avoid "Cannot redeclare" errors.
function wpst_remove_header_info() {
    remove_action('wp_head', 'feed_links_extra', 3);
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'start_post_rel_link');
    remove_action('wp_head', 'index_rel_link');
    remove_action('wp_head', 'parent_post_rel_link', 10, 0);
    remove_action('wp_head', 'adjacent_posts_rel_link_wp_head',10,0); // for WordPress >= 3.0
}
add_action('init', 'wpst_remove_header_info');

// remove wp version meta tag and from rss feed
add_filter('the_generator', '__return_false');

// Remove the WordPress version from the ?ver= of core scripts and styles.
// Only the core version is stripped: plugin and theme versions stay, so
// browser caches still refresh after an update. Hiding the version is
// obscurity, not protection: updating is what closes the hole.
function wpst_remove_wp_ver_css_js( $src ) {
    $wp_version = get_bloginfo( 'version' );
    if ( $wp_version && preg_match( '/[?&]ver=' . preg_quote( $wp_version, '/' ) . '(&|$)/', $src ) ) {
        $src = remove_query_arg( 'ver', $src );
    }
    return $src;
}
add_filter( 'style_loader_src', 'wpst_remove_wp_ver_css_js', 9999 );
add_filter( 'script_loader_src', 'wpst_remove_wp_ver_css_js', 9999 );

// XML-RPC. xmlrpc_enabled only turns off the methods that require
// authentication, so the pingback methods are removed as well.
// Breaks Jetpack, the WordPress mobile app and other XML-RPC clients.
// Blocking xmlrpc.php in htaccess.txt or at the WAF also stops the request
// before PHP runs.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', function ( $methods ) {
    unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
    return $methods;
} );

// Same error message for a wrong username or a wrong password.
// Only on the login form: registration, lost password and messages from
// 2FA or login-limit plugins keep their own text.
add_filter( 'login_errors', function ( $error ) {
    $action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : 'login';
    return $action === 'login' ? 'Invalid username or password.' : $error;
} );

// User enumeration for visitors who are not logged in.
// Usernames still appear in other places (author archives, feeds), so this
// reduces noise from scanners; strong passwords and 2FA are the real control.
// Blocks ?author=N and ?author_name= scans (priority 1 runs before the
// canonical redirect). 302, so browsers do not cache the redirect.
add_action( 'template_redirect', function () {
    if ( ( isset( $_GET['author'] ) || isset( $_GET['author_name'] ) ) && ! is_user_logged_in() ) {
        wp_safe_redirect( home_url( '/' ), 302 );
        exit;
    }
}, 1 );
// Removes the users list from the core XML sitemap (wp-sitemap-users-1.xml).
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
    return $name === 'users' ? false : $provider;
}, 10, 2 );
// Hides the REST API users endpoints from visitors who are not logged in.
// The block editor keeps working for logged-in users.
add_filter( 'rest_endpoints', function ( $endpoints ) {
    if ( ! is_user_logged_in() ) {
        unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
    }
    return $endpoints;
} );

// Application Passwords (WordPress 5.6+). Uncomment only if no integration
// uses them (apps, automation tools, headless front ends).
// add_filter( 'wp_is_application_passwords_available', '__return_false' );

// Optional: remove various feeds (site preference, not security)

// Answers 410 Gone instead of the default 500 of wp_die().
function wpst_disable_feed() {
    wp_die(
        'No feed available, please visit our <a href="' . esc_url( home_url( '/' ) ) . '">homepage</a>.',
        '',
        array( 'response' => 410 )
    );
}

add_action('do_feed', 'wpst_disable_feed', 1);
add_action('do_feed_rdf', 'wpst_disable_feed', 1);
add_action('do_feed_rss', 'wpst_disable_feed', 1);
#add_action('do_feed_rss2', 'wpst_disable_feed', 1);
add_action('do_feed_atom', 'wpst_disable_feed', 1);
add_action('do_feed_rss2_comments', 'wpst_disable_feed', 1);
add_action('do_feed_atom_comments', 'wpst_disable_feed', 1);

// Optional: hide the admin bar on the front end (site preference).
add_filter('show_admin_bar', '__return_false');

// Multisite only: send the public sign-up page (wp-signup.php) to the home page.
// https://wordpress.stackexchange.com/questions/85529/how-to-disable-multisite-sign-up-page
function wpst_prevent_multisite_signup() {
    wp_redirect( site_url() );
    exit;
}
add_action( 'signup_header', 'wpst_prevent_multisite_signup' );

// Remove the X-Pingback header.
function wpst_remove_x_pingback( $headers ) {
    unset( $headers['X-Pingback'] );
    return $headers;
}
add_filter( 'wp_headers', 'wpst_remove_x_pingback' );

// Optional, Rank Math only: turn off the XML sitemap cache (not security).
add_filter( 'rank_math/sitemap/enable_caching', '__return_false');