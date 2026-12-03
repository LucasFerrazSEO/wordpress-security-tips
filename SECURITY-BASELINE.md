**English** · [Português (Brasil)](SECURITY-BASELINE.pt-BR.md) · [Español](SECURITY-BASELINE.es.md)

# WordPress and CMS security baseline (2026)

A checklist of current security practices for people who run a WordPress site, with the equivalent steps for Joomla and Drupal. Each item says where the control lives (CDN, server, CMS or host), what to do and which primary source supports it, with the year.

Last reviewed on 2026-12-03 by [Lucas Ferraz](https://lucasferraz.com) ([ORCID](https://orcid.org/0009-0004-1265-7226)).

No checklist, plugin or service makes a site immune to attacks. These controls reduce the attack surface and the damage of an incident. Test every change on a staging copy first, and keep a backup you have already restored at least once.

## Why this was revised in December 2026

On 2 December 2026, Amazon, Anthropic, Apple, Cloudflare, Google, Microsoft, OpenAI and Oracle published a joint statement supporting the U.S. government guidance to move to the NIST post-quantum cryptography (PQC) standards as soon as possible ([joint statement, 2026](https://openai.com/index/joint-statement-post-quantum-cryptography/); [CISA, ONCD and NSA statement, 2026](https://www.cisa.gov/news-events/news/joint-statement-recent-advances-cryptographic-and-cybersecurity-capabilities)). For a site owner, the practical part is the TLS key exchange between visitors and the site, covered in item 1. The other items are the baseline that still decides most incidents.

## Contents

- [The baseline at a glance](#the-baseline-at-a-glance)
- [1. Post-quantum TLS key exchange](#1-post-quantum-tls-key-exchange)
- [2. HTTPS everywhere and HSTS](#2-https-everywhere-and-hsts)
- [3. Security headers](#3-security-headers)
- [4. Updates and unused code](#4-updates-and-unused-code)
- [5. A supported PHP version](#5-a-supported-php-version)
- [6. Two-factor authentication and passkeys](#6-two-factor-authentication-and-passkeys)
- [7. Accounts and least privilege](#7-accounts-and-least-privilege)
- [8. File permissions, file editing and uploads](#8-file-permissions-file-editing-and-uploads)
- [9. Secrets and configuration](#9-secrets-and-configuration)
- [10. Backups you have restored](#10-backups-you-have-restored)
- [11. WAF and rate limiting](#11-waf-and-rate-limiting)
- [12. XML-RPC](#12-xml-rpc)
- [13. REST API and user enumeration](#13-rest-api-and-user-enumeration)
- [Joomla and Drupal side by side](#joomla-and-drupal-side-by-side)
- [Sources](#sources)

## The baseline at a glance

| # | Control | Where it lives | Repository file |
|---|---|---|---|
| 1 | Hybrid post-quantum key exchange (X25519MLKEM768) in TLS 1.3 | CDN or web server | none (server configuration) |
| 2 | HTTPS redirect and HSTS | CDN or web server | `htaccess.txt` |
| 3 | Security headers | CDN or web server | `htaccess.txt` |
| 4 | Updates of core, plugins and themes, unused code removed | CMS | none |
| 5 | Supported PHP branch | Host | none |
| 6 | Two-factor authentication, passkeys where available | CMS | none |
| 7 | Accounts with the least privilege needed | CMS | none |
| 8 | File permissions, no file editor, no PHP in uploads | Server and CMS | `uploads-htaccess.txt` |
| 9 | Secrets out of code and repositories, rotated after incidents | CMS configuration | none |
| 10 | Offline, encrypted, tested backups | Host or backup service | none |
| 11 | Managed WAF rules and login rate limiting | CDN or WAF | `cloudflare rules.txt` |
| 12 | XML-RPC off when no client uses it | Server, WAF or CMS | `htaccess.txt`, `functions.php` |
| 13 | Less user enumeration for visitors | CMS | `functions.php` |

## 1. Post-quantum TLS key exchange

**What to do:** make sure the TLS 1.3 connection to your site can use the hybrid key exchange X25519MLKEM768, which combines the classic X25519 with ML-KEM, the post-quantum key encapsulation standard.

- NIST published the three post-quantum standards on 13 August 2024. FIPS 203 is ML-KEM (key establishment), FIPS 204 is ML-DSA and FIPS 205 is SLH-DSA (both digital signatures) ([NIST, 2024](https://csrc.nist.gov/pubs/fips/203/final));
- NIST IR 8547, final since October 2026, marks RSA and elliptic curve key establishment and signatures as deprecated after 2030 and disallowed after 2035 ([NIST, 2026](https://csrc.nist.gov/pubs/ir/8547/final));
- Executive Order 14412 sets the U.S. federal deadline for post-quantum key establishment in high-value systems at 31 December 2030, one year before the deadline for signatures ([White House, 2026](https://www.whitehouse.gov/presidential-actions/2026/06/securing-the-nation-against-advanced-cryptographic-attacks/)).

**Behind Cloudflare:** sites and APIs served over TLS 1.3 support hybrid post-quantum key agreement since October 2022, and the connection is post-quantum only when the visitor's browser also supports it. Between Cloudflare and your server, the "Automatic key exchange" setting is on by default and prefers post-quantum when the origin supports it. The strict "Post-quantum hybrid" mode returns error 525 if the origin does not support it, so turn it on only after testing the origin ([Cloudflare docs, 2026](https://developers.cloudflare.com/ssl/post-quantum-cryptography/); [edge to origin, 2026](https://developers.cloudflare.com/ssl/post-quantum-cryptography/pqc-to-origin/)). Other CDNs document this in their own TLS settings.

**On your own server:** OpenSSL 3.5.0 (April 2025) changed the default TLS key shares to offer X25519MLKEM768 and X25519 ([OpenSSL, 2025](https://openssl-library.org/news/openssl-3.5-notes)). Nginx with the default `ssl_ecdh_curve auto;` uses the OpenSSL built-in list ([nginx docs](https://nginx.org/en/docs/http/ngx_http_ssl_module.html#ssl_ecdh_curve)). If your configuration sets an explicit group list (`ssl_ecdh_curve` in nginx, `SSLOpenSSLConfCmd Groups` in Apache), put X25519MLKEM768 first and keep X25519 as a fallback, then test on staging. On shared hosting, ask the host whether its TLS terminator runs OpenSSL 3.5 or later, or another library with X25519MLKEM768.

**How to test:** with OpenSSL 3.5 or later on your computer, run `openssl s_client -connect example.com:443 -groups X25519MLKEM768` and check that the handshake completes. Cloudflare suggests `bssl client -connect <origin>:443 -curves X25519MLKEM768` for the origin. Client support listed by Cloudflare includes Chrome 131+, Firefox 132+ on desktop and Safari 26+ ([Cloudflare support table, 2026](https://developers.cloudflare.com/ssl/post-quantum-cryptography/pqc-support/)).

**Certificates:** nothing to change for a typical site yet. Cloudflare treats ML-DSA signatures as optional, with manual configuration on OpenSSL 3.5.0 or later and TLS 1.3 ([Cloudflare, 2026](https://developers.cloudflare.com/ssl/post-quantum-cryptography/pqc-to-origin/)).

This item is the same for WordPress, Joomla, Drupal or any other CMS, because TLS ends at the CDN or the web server, before the CMS runs.

## 2. HTTPS everywhere and HSTS

**What to do:** redirect every HTTP request to HTTPS and send `Strict-Transport-Security`.

- OWASP recommends HSTS and warns that, with a long duration, an expired or revoked certificate locks legitimate users out until the max-age ends ([OWASP HTTP Headers Cheat Sheet, accessed 2026](https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html));
- start with a short max-age (300 seconds), raise it step by step to one year (31536000), and add `includeSubDomains` only when every subdomain serves HTTPS ([hstspreload.org, accessed 2026](https://hstspreload.org/));
- leave `preload` out unless you have a reason for it. hstspreload.org says preloading is not recommended and that removal from the list can take months to reach users ([hstspreload.org, accessed 2026](https://hstspreload.org/)).

WordPress also recommends HTTPS in its requirements ([WordPress requirements, accessed 2026](https://wordpress.org/about/requirements/)). The `htaccess.txt` file in this repository has the redirect and an HSTS header without `preload`.

## 3. Security headers

**What to do:** send these response headers from one place only (CDN, server or plugin), following the OWASP HTTP Headers Cheat Sheet ([OWASP, accessed 2026](https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html)).

- **`X-Content-Type-Options`:** `nosniff`;
- **`X-XSS-Protection`:** `0`, or do not send it. The header is deprecated and can create XSS issues in otherwise safe sites ([MDN, accessed 2026](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/X-XSS-Protection));
- **clickjacking:** `Content-Security-Policy: frame-ancestors 'self'`, plus `X-Frame-Options: SAMEORIGIN` for older browsers;
- **`Referrer-Policy`:** `strict-origin-when-cross-origin`;
- **`Permissions-Policy`:** turn off the features the site does not use, for example `camera=(), microphone=(), geolocation=()`;
- **`Cross-Origin-Opener-Policy`:** `same-origin`, after checking that sign-in and payment pop-ups still work;
- **`Server` and `X-Powered-By`:** remove them or make them non-informative;
- **full Content-Security-Policy:** depends on each site's scripts. Start with `Content-Security-Policy-Report-Only` and enforce it only after reading the reports ([OWASP Secure Headers Project, accessed 2026](https://secure-headers-project.owasp.org/response-headers/)).

Earlier versions of this repository sent `X-XSS-Protection: 1; mode=block`. Version 1.0.0 sends `0`, as OWASP recommends.

## 4. Updates and unused code

**What to do:** update the CMS core, plugins, themes and extensions as soon as a security release comes out, and delete what is not in use. Software supply chain failures are category A03 of the OWASP Top 10:2025 ([OWASP, 2025](https://top10.owasp.org/2025)).

- **WordPress:** minor core releases, which include maintenance and security fixes, update automatically by default ([Upgrading WordPress, accessed 2026](https://developer.wordpress.org/advanced-administration/upgrade/upgrading/)). Since WordPress 5.5, administrators can turn on automatic updates plugin by plugin and theme by theme ([WordPress documentation, 2020](https://wordpress.org/documentation/article/plugins-themes-auto-updates/)). The hardening guide asks for the latest version, downloaded only from wordpress.org ([WordPress hardening, 2026](https://developer.wordpress.org/advanced-administration/security/hardening/));
- **Joomla:** 6.2.2 and 5.4.12 came out on 1 December 2026 as security releases, with the instruction to update immediately ([Joomla release news, 2026](https://www.joomla.org/announcements/release-news.html));
- **Drupal:** Drupal 10 reaches end of life on 9 December 2026, so sites still on it need to move to Drupal 11 ([Drupal release schedule, 2026](https://www.drupal.org/about/core/policies/core-release-cycles/schedule)). Core advisories in November 2026 included a highly critical issue reported as actively exploited ([Drupal security advisories, 2026](https://www.drupal.org/security)).

## 5. A supported PHP version

**What to do:** run a PHP branch that still receives security fixes.

- PHP 8.2 receives security fixes until 31 December 2026. PHP 8.3 is covered until 31 December 2027, 8.4 until 31 December 2028 and 8.5 until 31 December 2029 ([php.net supported versions, 2026](https://www.php.net/supported-versions.php));
- WordPress recommends PHP 8.3 or later and says PHP 7.4 still works but is end of life ([WordPress requirements, accessed 2026](https://wordpress.org/about/requirements/)). The core compatibility table lists PHP 8.1 to 8.5 as supported in WordPress 7.1 ([WordPress PHP compatibility, 2026](https://make.wordpress.org/core/handbook/references/php-compatibility-and-wordpress-versions/));
- for Joomla and Drupal, check the requirements page of the version you run before changing PHP.

## 6. Two-factor authentication and passkeys

**What to do:** require a second factor for every account that can publish or change settings, and prefer passkeys (WebAuthn) where the CMS supports them.

- OWASP says multi-factor authentication is by far the best defense against most password-related attacks, and that passkeys can provide phishing-resistant MFA, while one-time codes (TOTP) can still be phished ([OWASP Authentication Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html); [OWASP MFA Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Multifactor_Authentication_Cheat_Sheet.html), accessed 2026);
- NIST SP 800-63B-4 requires verifiers at AAL2 to offer at least one phishing-resistant option and adds requirements for syncable authenticators such as synced passkeys ([NIST, 2025](https://pages.nist.gov/800-63-4/sp800-63b.html));
- CISA published guidance on phishing-resistant MFA, naming FIDO/WebAuthn and PKI as the implementations ([CISA, 2022](https://www.cisa.gov/news-events/alerts/2022/10/31/cisa-releases-guidance-phishing-resistant-and-numbers-matching)).

**WordPress:** the core has no built-in second factor. The Two Factor plugin adds TOTP, email codes and backup codes, and its FAQ points to the separate "Two-Factor Provider: WebAuthn" plugin for passkeys ([Two Factor](https://wordpress.org/plugins/two-factor/); [Two-Factor Provider: WebAuthn](https://wordpress.org/plugins/two-factor-provider-webauthn/), both updated in 2026).

**Joomla:** Joomla documents built-in multi-factor authentication and WebAuthn passwordless login, which requires HTTPS ([Joomla MFA docs](https://docs.joomla.org/J4.x:Multi-factor_Authentication); [WebAuthn docs](https://docs.joomla.org/WebAuthn_Passwordless_Login)).

**Drupal:** the TFA module adds TOTP and HOTP for Drupal 10 and 11 and is covered by the Drupal security advisory policy ([TFA module, 2026](https://www.drupal.org/project/tfa)).

## 7. Accounts and least privilege

**What to do:** give each person their own account with the lowest role that does the job, remove accounts nobody uses and avoid predictable usernames such as "admin" ([WordPress hardening, 2026](https://developer.wordpress.org/advanced-administration/security/hardening/)).

- **WordPress Application Passwords:** available since WordPress 5.6, by default only over HTTPS. If no integration uses them, the `wp_is_application_passwords_available` filter turns them off ([Application Passwords guide, 2020](https://make.wordpress.org/core/2020/11/05/application-passwords-integration-guide/)). The line is in `functions.php`, commented out;
- **Drupal:** protect the super user account and follow the security advisories ([Security in Drupal, accessed 2026](https://www.drupal.org/docs/administering-a-drupal-site/security-in-drupal)).

## 8. File permissions, file editing and uploads

**What to do:** the web server should write only where it must, and nothing it can write should run as code.

- **WordPress permissions:** directories 755, files 644, `wp-config.php` readable only by you and the server (400 or 440), and only `wp-content` writable by the server where needed ([WordPress hardening, 2026](https://developer.wordpress.org/advanced-administration/security/hardening/));
- **WordPress file editor:** `define( 'DISALLOW_FILE_EDIT', true );` in `wp-config.php` turns off the theme and plugin editor in the dashboard. The guide notes that it does not stop someone from uploading malicious files (same source);
- **uploads:** OWASP recommends storing uploaded files outside the webroot or, inside it, with write permissions only ([OWASP File Upload Cheat Sheet, accessed 2026](https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html)). The `uploads-htaccess.txt` file blocks PHP execution in `wp-content/uploads/` on Apache;
- **Drupal:** the web server should not be able to change the files it executes ([Security in Drupal, accessed 2026](https://www.drupal.org/docs/administering-a-drupal-site/security-in-drupal)).

## 9. Secrets and configuration

**What to do:** keep passwords, API keys and salts out of the theme code and out of public repositories, and rotate them after any incident. OWASP describes hardcoded secrets in source code as a common problem and recommends automated rotation of static credentials and keys ([OWASP Secrets Management Cheat Sheet, accessed 2026](https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html)).

- **WordPress:** the keys and salts in `wp-config.php` can be generated at the official service [api.wordpress.org/secret-key/1.1/salt/](https://api.wordpress.org/secret-key/1.1/salt/). Replacing them is part of cleaning up after an intrusion. Never commit `wp-config.php` or `.env` files to Git;
- **Drupal:** set `trusted_host_patterns` in `settings.php` to stop Host header spoofing. Requests with a host outside the pattern get HTTP 400 ([Drupal trusted host settings, 2024](https://www.drupal.org/docs/getting-started/installing-drupal/trusted-host-settings)).

## 10. Backups you have restored

**What to do:** back up files and database on a schedule, keep copies away from the server and test the restore.

- CISA calls the 3-2-1 rule a trusted guideline (three copies, two types of media, one copy off site) and recommends encryption and offline copies ([CISA, accessed 2026](https://www.cisa.gov/back-business-data));
- the CISA #StopRansomware Guide asks for offline, encrypted backups of critical data and regular tests of their availability and integrity ([CISA, 2023](https://www.cisa.gov/stopransomware/ransomware-guide));
- the WordPress hardening guide asks for regular backups that include the database ([WordPress hardening, 2026](https://developer.wordpress.org/advanced-administration/security/hardening/)).

## 11. WAF and rate limiting

**What to do:** turn on managed WAF rules first, then add a rate limit to the login page, and only then add custom rules.

- Cloudflare's Free Managed Ruleset is available on all plans, including Free ([Cloudflare WAF managed rules, 2026](https://developers.cloudflare.com/waf/managed-rules/));
- the Free plan includes one rate limiting rule, counted per IP over 10 seconds, that can match the path, which fits `/wp-login.php` ([Cloudflare rate limiting rules, 2026](https://developers.cloudflare.com/waf/rate-limiting-rules/));
- the two custom rules in `cloudflare rules.txt` are an extra layer. They match plain text, so start them in Log or Managed Challenge mode and read the events before blocking.

## 12. XML-RPC

**What to do:** if no client uses XML-RPC (Jetpack, the WordPress mobile app and some publishing tools do), block `xmlrpc.php` at the server or the WAF.

The `xmlrpc_enabled` filter only controls the XML-RPC methods that require authentication, so pingbacks stay on unless they are removed too ([WordPress developer reference, accessed 2026](https://developer.wordpress.org/reference/hooks/xmlrpc_enabled/)). The `functions.php` file removes both, and `htaccess.txt` blocks the file before PHP runs.

## 13. REST API and user enumeration

**What to do:** treat hiding usernames as noise reduction, not as protection. Usernames also appear in author archives and feeds, and the control that stops password attacks is MFA (item 6).

The `functions.php` file hides the REST API users endpoints from visitors who are not logged in and blocks `?author=N` scans, while the block editor keeps working for logged-in users. The REST API reference for users does not describe these endpoints as a security risk ([WordPress REST API reference, 2026](https://developer.wordpress.org/rest-api/reference/users/)).

## Joomla and Drupal side by side

| Control | WordPress | Joomla | Drupal |
|---|---|---|---|
| Security releases | Automatic minor core updates, opt-in for plugins and themes | Release news and security announcements | Security advisories at drupal.org/security |
| Current releases (December 2026) | Latest release (7.1 in the core compatibility table) | 6.2.x and 5.4.x | Drupal 11 (Drupal 10 ends on 9 December 2026) |
| Second factor | Two Factor plugin | Built-in MFA | TFA module |
| Passkeys (WebAuthn) | Two-Factor Provider: WebAuthn plugin | Built-in WebAuthn login (HTTPS) | Not in the pages read for this review |
| Configuration hardening | `DISALLOW_FILE_EDIT`, keys and salts | Not in the pages read for this review | `trusted_host_patterns`, read-only code files |
| TLS, headers, WAF, backups | Same as items 1, 2, 3, 10 and 11 | Same | Same |

The WordPress version comes from the core PHP compatibility table, which lists WordPress 7.1 as the latest version ([WordPress PHP compatibility, 2026](https://make.wordpress.org/core/handbook/references/php-compatibility-and-wordpress-versions/)).

## Sources

All pages were read on 2026-12-03. Where a page shows no date, the entry says "accessed 2026".

- Joint statement on post-quantum cryptography, 2026-12-02: https://openai.com/index/joint-statement-post-quantum-cryptography/
- CISA, ONCD and NSA, Joint Statement on Recent Advances in Cryptographic and Cybersecurity Capabilities, 2026-12-02: https://www.cisa.gov/news-events/news/joint-statement-recent-advances-cryptographic-and-cybersecurity-capabilities
- Executive Order 14412, 2026-06-22: https://www.whitehouse.gov/presidential-actions/2026/06/securing-the-nation-against-advanced-cryptographic-attacks/
- NIST FIPS 203, 204 and 205, 2024-08-13: https://csrc.nist.gov/pubs/fips/203/final, https://csrc.nist.gov/pubs/fips/204/final, https://csrc.nist.gov/pubs/fips/205/final
- NIST IR 8547 (final), October 2026: https://csrc.nist.gov/pubs/ir/8547/final
- CISA Post-Quantum Cryptography Initiative, accessed 2026: https://www.cisa.gov/quantum
- Cloudflare post-quantum cryptography docs, 2026: https://developers.cloudflare.com/ssl/post-quantum-cryptography/
- OpenSSL 3.5 release notes, 2025: https://openssl-library.org/news/openssl-3.5-notes
- OWASP HTTP Headers Cheat Sheet, accessed 2026: https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html
- OWASP Top 10:2025: https://top10.owasp.org/2025
- NIST SP 800-63B-4, 2025: https://pages.nist.gov/800-63-4/sp800-63b.html
- WordPress hardening guide, 2026: https://developer.wordpress.org/advanced-administration/security/hardening/
- php.net supported versions, 2026: https://www.php.net/supported-versions.php
- CISA, Back up business data, accessed 2026: https://www.cisa.gov/back-business-data
- Apache HTTP Server 2.4, mod_access_compat (Order, Allow and Deny deprecated), accessed 2026: https://httpd.apache.org/docs/2.4/mod/mod_access_compat.html
- Drupal security advisories and release schedule, 2026: https://www.drupal.org/security, https://www.drupal.org/about/core/policies/core-release-cycles/schedule
- Joomla release news, 2026: https://www.joomla.org/announcements/release-news.html

Found an outdated item or a broken source? Open an issue at [GitHub Issues](https://github.com/LucasFerrazSEO/wordpress-security-tips/issues).
