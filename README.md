**English** · [Português (Brasil)](README.pt-BR.md) · [Español](README.es.md)

# wordpress-security-tips

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

A set of code snippets to harden a WordPress site (`.htaccess` rules,
functions for `functions.php` and WAF rules for sites behind
Cloudflare) and a [security baseline for 2026](SECURITY-BASELINE.md)
with post-quantum TLS, security headers, 2FA and passkeys, updates,
backups and the equivalent steps for Joomla and Drupal. Every
recommendation cites a primary source with its year. Everything is copy
and paste, with no plugin.

Created and maintained by [Lucas Ferraz](https://lucasferraz.com), SEO and Generative Engine Optimization specialist in Brazil, under the MIT license. To cite it, use **Cite this repository** on GitHub (`CITATION.cff`).

## At a glance

| | |
|---|---|
| What it is | WordPress security snippets (`.htaccess`, `functions.php` and Cloudflare WAF rules) and a sourced security baseline for WordPress and other CMS |
| Who it is for | WordPress site owners and developers, people who run Joomla or Drupal sites, sites behind Cloudflare |
| Problem it solves | Reducing the attack surface of a WordPress site with copy and paste code, with no plugin |
| What it includes | Post-quantum TLS key exchange (X25519MLKEM768), OWASP security headers, 2FA and passkeys, XML-RPC and user enumeration blocks, no PHP in uploads, WAF and rate limiting, backups |
| Requirements | Apache 2.4 with `mod_rewrite` and `mod_headers` for the `.htaccess` files, Cloudflare for the WAF rules, PHP for the tests |
| Limitations | Reduces the attack surface but cannot make a site immune to attacks, and every snippet needs testing on a staging copy |
| License | MIT |
| Version | 1.0.0 (2026-12-03) |
| Author | [Lucas Ferraz](https://lucasferraz.com) ([ORCID](https://orcid.org/0009-0004-1265-7226)), founder of [Lucas Ferraz SEO](https://lucasferrazseo.com), an SEO and GEO agency based in Belo Horizonte, Brazil, that serves companies across Brazil and Brazilians with a business in any country |
| How to cite | `Cite this repository` (`CITATION.cff`) |

## Contents

- [At a glance](#at-a-glance)
- [Security baseline (2026)](#security-baseline-2026)
- [Files](#files)
- [Usage](#usage)
- [FAQ](#faq)
- [Limitations](#limitations)
- [Learn more](#learn-more)
- [Related repositories](#related-repositories)
- [Contributing](#contributing)
- [Author](#author)
- [License](#license)

## Security baseline (2026)

[SECURITY-BASELINE.md](SECURITY-BASELINE.md) is a checklist of 13
controls, each with where it lives (CDN, server, CMS or host), what to
do and a primary source with its year: post-quantum TLS key exchange,
HTTPS and HSTS, security headers, updates, supported PHP, 2FA and
passkeys, least privilege, file permissions and uploads, secrets,
backups, WAF and rate limiting, XML-RPC and user enumeration. It ends
with a WordPress, Joomla and Drupal comparison.

It was revised after the joint statement of 2 December 2026 in which
Amazon, Anthropic, Apple, Cloudflare, Google, Microsoft, OpenAI and
Oracle supported the U.S. government guidance to move to the NIST
post-quantum cryptography standards.

## Files

- **`SECURITY-BASELINE.md`**: the sourced checklist above, also in
  Portuguese and Spanish.
- **`htaccess.txt`**: Apache 2.4 rules that block `xmlrpc.php` and
  sensitive files, block direct access to include-only WordPress
  files, force HTTPS, send the OWASP security headers and block image
  hotlinking (other domains using your images without permission).
- **`uploads-htaccess.txt`**: blocks PHP execution in
  `wp-content/uploads/`.
- **`functions.php`**: removes the WordPress version from `<head>` and
  from core asset URLs, turns off XML-RPC and pingbacks, uses one
  login error message, hides the REST API users endpoints and
  `?author=N` scans from visitors, and removes the `X-Pingback` header.
- **`tests/test-functions.php`**: checks the logic of `functions.php`
  with WordPress functions stubbed (`php tests/test-functions.php`).
- **`CHANGELOG.md`**: what changed in each version.
- **`cloudflare rules.txt`**: two WAF (Web Application Firewall) rules
  ready to paste into Cloudflare. One blocks known scanner user agents
  and signatures (including the BlueKeep RDP scanner and masscan
  signatures, and the AhrefsBot 7.0 user agent). The other blocks
  common SQL injection and XSS attempts in the query string.

## Usage

### htaccess.txt

1. Open your site's `.htaccess` (WordPress root).
2. Paste the contents of `htaccess.txt` above the `# BEGIN WordPress`
   line. Rewrite rules placed after the WordPress block do not run for
   posts and pages.
3. The hotlink protection section comes commented out. To use it,
   replace `YOUR-WEBSITE\.com` with your real domain and remove the `#`
   at the start of each line.
4. Test the site after saving. A badly pasted rule can cause a 500
   error.
5. If your CDN or a plugin already sends security headers, keep only
   one source.

### uploads-htaccess.txt

Save it as `wp-content/uploads/.htaccess`. Images and other media keep
working; PHP files in that folder stop running.

### functions.php

Copy the function blocks into your child theme's `functions.php`, or
save the file as `wp-content/mu-plugins/security-tips.php` so it
survives a theme change. Each block is independent; you do not have to
use all of them. The XML-RPC block breaks Jetpack and the WordPress
mobile app.

### cloudflare rules.txt

In the Cloudflare dashboard, go to **Security → WAF → Create Rule**.
Turn on the Free Managed Ruleset and a rate limiting rule for
`/wp-login.php` first. Then paste the expression of each rule (the file
already uses the Cloudflare expression format), start with the **Log**
or **Managed Challenge** action and switch to **Block** after reading
the WAF events.

## FAQ

**What should a site owner do about post-quantum cryptography?**
Check that TLS 1.3 to the site can use the hybrid key exchange
X25519MLKEM768. Behind Cloudflare it is already on for browsers that
support it; on your own server it comes with OpenSSL 3.5 or later.
Nothing changes in the CMS. Item 1 of the
[security baseline](SECURITY-BASELINE.md) has the sources and a test
command.

**Does this make my site secure?**
No checklist makes a site immune to attacks. These controls reduce the
attack surface and the damage of an incident; updates, 2FA and tested
backups matter more than any single snippet.

**Does this replace a security plugin (Wordfence, Sucuri, etc.)?**
No. It is an extra layer, cheap and plugin-free. It is useful alongside
a security plugin, not instead of one.

**Do I need to know how to code to use it?**
For `.htaccess` and Cloudflare, no: it is copy and paste. For
`functions.php`, a basic understanding of PHP helps you adapt it to
your theme.

**Can these Cloudflare rules block real people by mistake?**
They can cause false positives in rare cases (for example, a
legitimate query string containing `%40`, an encoded "@"). Watch the
WAF event log after turning them on.

## Limitations

Code snippets to adapt to your environment. This is not a plugin with
automatic updates and it does not support every host (the `.htaccess`
files require Apache 2.4 with `mod_rewrite` and `mod_headers`; nginx
needs equivalent rules). The tests check the snippet logic with stubs,
not behavior inside a real WordPress install. The baseline reflects the
sources read on 2026-12-03; versions and dates change, so check the
linked source before acting. No set of controls makes a site immune to
attacks.

## Learn more

These pages explain the subject in more depth. They are written in Brazilian Portuguese.

- [O que fazer com o site invadido nas primeiras horas](https://lucasferrazseo.com/blog/sites-para-empresas/site-invadido/) (article on the Lucas Ferraz SEO blog): the order of steps after a site is hacked: backup, passwords, entry point, cleanup and Search Console review.
- [Site não seguro e como tirar o aviso do navegador](https://lucasferrazseo.com/blog/sites-para-empresas/site-nao-seguro/) (article on the Lucas Ferraz SEO blog): the three causes of the browser's "not secure" warning and how to fix each one.
- [O que é certificado SSL?](https://lucasferrazseo.com/glossario/certificado-ssl/) (glossary entry, Lucas Ferraz SEO): what an SSL certificate is, its types and validity.

## Related repositories

Other open source repositories by the same author:

- [wordpress-functions](https://github.com/LucasFerrazSEO/wordpress-functions): Functions and features to add to a WordPress theme's functions.php.
- [facilitated-routines-wordpress-plugin](https://github.com/LucasFerrazSEO/facilitated-routines-wordpress-plugin): WordPress plugin that automates repetitive tasks.
- [privacy-policy-disclaimer-without-wordpress-plugin](https://github.com/LucasFerrazSEO/privacy-policy-disclaimer-without-wordpress-plugin): Privacy and cookie notice for WordPress without a plugin.
- [ai-bots-list](https://github.com/LucasFerrazSEO/ai-bots-list): Versioned list of AI crawlers (search and training) with a robots.txt checker.
- [website-seo-geo-checklists](https://github.com/LucasFerrazSEO/website-seo-geo-checklists): 20 verifiable checklists (307 items) for building and running websites, each item linked to primary documentation.

## Contributing

Bug reports and suggestions are welcome through [GitHub Issues](https://github.com/LucasFerrazSEO/wordpress-security-tips/issues).

## Author

[Lucas Ferraz](https://lucasferraz.com) is an SEO, website development and Generative Engine Optimization specialist and the founder of [Lucas Ferraz SEO](https://lucasferrazseo.com). ORCID: [0009-0004-1265-7226](https://orcid.org/0009-0004-1265-7226).

## License

MIT. See [LICENSE](LICENSE).
