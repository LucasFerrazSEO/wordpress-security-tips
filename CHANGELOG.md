# Changelog

## 1.0.0 (2026-12-03)

First tagged version.

### Added

- `SECURITY-BASELINE.md` (also in Portuguese and Spanish): 13 security controls for WordPress and other CMS, each with where it lives, what to do and a primary source with its year, including post-quantum TLS key exchange (X25519MLKEM768) and a WordPress, Joomla and Drupal comparison.
- `uploads-htaccess.txt`: blocks PHP execution in `wp-content/uploads/`.
- `functions.php`: pingback methods removed from XML-RPC, REST API users endpoints and `?author=N` scans hidden from visitors who are not logged in, optional line to turn off Application Passwords.
- `tests/test-functions.php`: logic tests for `functions.php` with WordPress functions stubbed.
- `cloudflare rules.txt`: warning about false positives and the order to follow (managed rules and rate limiting first, Log or Managed Challenge before Block).

### Changed

- `htaccess.txt` goes above the `# BEGIN WordPress` line, not after it: rewrite rules placed after the WordPress block do not run for posts and pages.
- The image hotlink block comes commented out, because the placeholder domain would block the site's own images.
- `htaccess.txt` now uses the Apache 2.4 `Require` syntax (with a fallback for old servers), one `FilesMatch` block for sensitive files and the WordPress hardening rules for include-only files.
- Security headers follow the OWASP HTTP Headers Cheat Sheet: `X-XSS-Protection: 0`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`, `frame-ancestors` with `X-Frame-Options`, and `X-Powered-By` removed.
- HSTS starts at `max-age=300`, without `preload` and without `includeSubDomains`, with instructions to raise it step by step.
- `uploads-htaccess.txt` also blocks double extensions such as `shell.php.jpg`.
- `functions.php` strips only the core WordPress version from asset URLs (exact match), so plugin and theme cache busting keeps working.
- One login error message for a wrong username or a wrong password, only on the login form; registration, lost password and 2FA messages keep their text.
- `?author_name=` scans are blocked too, with a 302 instead of a 301, and the users list leaves the core XML sitemap.
- Disabled feeds answer 410 instead of the 500 of `wp_die()`.
- Function names use the `wpst_` prefix to avoid "Cannot redeclare" errors with themes and plugins.

### Removed

- The forced trailing slash rule, which redirected requests without a trailing slash, including REST API calls such as `POST /wp-json/...`.
- `Header set Connection keep-alive`, `RequestHeader set X-HTTPS`, `Header append Vary User-Agent` and the ETag lines, which were not security controls.
- The `wp_xmlrpc_server_class` filter returning false, which made `xmlrpc.php` fail with a PHP error instead of being turned off.

### Fixed

- `<Files .htaccess,.svn,error_log>` did not match any file, because `<Files>` does not accept a comma-separated list.
- The hotlink rules were inside `<IfModule mod_headers.c>` although they use `mod_rewrite`, and the dots in the domain patterns were not escaped.
- `Header always edit Set-Cookie` may not reach cookies set by PHP, which Apache keeps in the other header table; the rule now uses `Header always edit` and `Header edit`, adds only `Secure` when missing and no longer forces `HttpOnly`, which broke cookies read by JavaScript.
