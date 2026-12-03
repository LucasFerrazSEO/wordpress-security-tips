<?php
/*
 * Minimal tests for functions.php with WordPress functions stubbed.
 * Run: php tests/test-functions.php   (exit code 0 = all passed)
 * It checks the logic of the snippets, not their behavior inside a real
 * WordPress install: test that on a staging copy before production.
 */

$GLOBALS['hooks'] = [];
$GLOBALS['logged_in'] = false;
$GLOBALS['redirected_to'] = null;

function add_filter( $tag, $cb, $prio = 10, $args = 1 ) { $GLOBALS['hooks'][ $tag ][] = $cb; return true; }
function add_action( $tag, $cb, $prio = 10, $args = 1 ) { return add_filter( $tag, $cb, $prio, $args ); }
function remove_action( ...$a ) { return true; }
function __return_false() { return false; }
function sanitize_key( $k ) { return strtolower( preg_replace( '/[^a-z0-9_\-]/i', '', $k ) ); }
function wp_unslash( $v ) { return $v; }
function get_bloginfo( $what ) { return $what === 'version' ? '6.9' : 'https://example.com'; }
function home_url( $path = '' ) { return 'https://example.com' . $path; }
function site_url() { return 'https://example.com'; }
function esc_url( $u ) { return $u; }
function is_user_logged_in() { return $GLOBALS['logged_in']; }
function wp_safe_redirect( $to, $code = 302 ) { $GLOBALS['redirected_to'] = $to; return true; }
function wp_redirect( $to ) { $GLOBALS['redirected_to'] = $to; return true; }
function remove_query_arg( $key, $url ) {
    $parts = parse_url( $url );
    parse_str( $parts['query'] ?? '', $q );
    unset( $q[ $key ] );
    $base = $parts['scheme'] . '://' . $parts['host'] . $parts['path'];
    return $q ? $base . '?' . http_build_query( $q ) : $base;
}

require __DIR__ . '/../functions.php';

$failed = 0;
function check( $name, $cond ) {
    global $failed;
    echo ( $cond ? 'PASS ' : 'FAIL ' ) . $name . PHP_EOL;
    if ( ! $cond ) { $failed++; }
}
function run_filter( $tag, $value ) {
    foreach ( $GLOBALS['hooks'][ $tag ] ?? [] as $cb ) {
        $value = is_string( $cb ) && function_exists( $cb ) ? $cb( $value ) : ( is_callable( $cb ) ? $cb( $value ) : $value );
    }
    return $value;
}

// Version stripping touches only the core version.
check( 'core ver removed', wpst_remove_wp_ver_css_js( 'https://example.com/wp-includes/js/a.js?ver=6.9' ) === 'https://example.com/wp-includes/js/a.js' );
check( 'plugin ver kept', wpst_remove_wp_ver_css_js( 'https://example.com/wp-content/plugins/p/a.js?ver=2.4.1' ) === 'https://example.com/wp-content/plugins/p/a.js?ver=2.4.1' );
check( 'plugin ver 6.9.1 kept', wpst_remove_wp_ver_css_js( 'https://example.com/wp-content/plugins/p/b.js?ver=6.9.1' ) === 'https://example.com/wp-content/plugins/p/b.js?ver=6.9.1' );
check( 'no ver untouched', wpst_remove_wp_ver_css_js( 'https://example.com/a.css' ) === 'https://example.com/a.css' );

// XML-RPC.
check( 'xmlrpc_enabled false', run_filter( 'xmlrpc_enabled', true ) === false );
$methods = run_filter( 'xmlrpc_methods', [ 'pingback.ping' => 1, 'pingback.extensions.getPingbacks' => 1, 'wp.getPosts' => 1 ] );
check( 'pingback methods removed', ! isset( $methods['pingback.ping'] ) && ! isset( $methods['pingback.extensions.getPingbacks'] ) && isset( $methods['wp.getPosts'] ) );

// Login error message.
check( 'generic login error', run_filter( 'login_errors', 'The password you entered for the username admin is incorrect.' ) === 'Invalid username or password.' );
$_REQUEST['action'] = 'register';
check( 'register error kept', run_filter( 'login_errors', 'This username is already registered.' ) === 'This username is already registered.' );
unset( $_REQUEST['action'] );

// Users sitemap provider.
$cb = $GLOBALS['hooks']['wp_sitemaps_add_provider'][0];
check( 'users sitemap removed, posts kept', $cb( 'P', 'users' ) === false && $cb( 'P', 'posts' ) === 'P' );

// REST users endpoints.
$endpoints = [ '/wp/v2/users' => 1, '/wp/v2/users/(?P<id>[\d]+)' => 1, '/wp/v2/posts' => 1 ];
$GLOBALS['logged_in'] = false;
$out = run_filter( 'rest_endpoints', $endpoints );
check( 'users endpoints hidden for visitors', ! isset( $out['/wp/v2/users'] ) && ! isset( $out['/wp/v2/users/(?P<id>[\d]+)'] ) && isset( $out['/wp/v2/posts'] ) );
$GLOBALS['logged_in'] = true;
$out = run_filter( 'rest_endpoints', $endpoints );
check( 'users endpoints kept for logged-in users', isset( $out['/wp/v2/users'] ) );

// X-Pingback header.
check( 'X-Pingback removed', ! isset( run_filter( 'wp_headers', [ 'X-Pingback' => 'x', 'Content-Type' => 'text/html' ] )['X-Pingback'] ) );

echo $failed === 0 ? "All tests passed\n" : "$failed test(s) failed\n";
exit( $failed === 0 ? 0 : 1 );
