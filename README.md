**English** · [Português (Brasil)](README.pt-BR.md) · [Español](README.es.md)

# wordpress-security-tips

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

A set of code snippets to harden a WordPress site: `.htaccess` rules,
functions for `functions.php` and WAF rules for sites behind
Cloudflare. Everything is copy and paste, with no plugin.

Created and maintained by [Lucas Ferraz](https://lucasferraz.com), SEO and Generative Engine Optimization specialist in Brazil, under the MIT license. To cite it, use **Cite this repository** on GitHub (`CITATION.cff`).

## At a glance

| | |
|---|---|
| What it is | WordPress security snippets (`.htaccess`, `functions.php` and Cloudflare WAF rules) |
| Who it is for | WordPress site owners and developers, including sites behind Cloudflare |
| Problem it solves | Reducing the attack surface of a WordPress site with copy and paste code, with no plugin |
| What it includes | XML-RPC block, forced HTTPS, image hotlink protection, version removal from `<head>`, `X-Pingback` removal, WAF rules against scanners, SQL injection and XSS |
| Requirements | Apache with `mod_rewrite` and `mod_headers` for some `.htaccess` directives, Cloudflare for the WAF rules |
| Limitations | Snippets to adapt to each environment, not a plugin with automatic updates, and not supported by every host |
| License | MIT |
| Author | [Lucas Ferraz](https://lucasferraz.com) ([ORCID](https://orcid.org/0009-0004-1265-7226)), founder of [Lucas Ferraz SEO](https://lucasferrazseo.com), an SEO and GEO agency based in Belo Horizonte, Brazil, that serves companies across Brazil and Brazilians with a business in any country |
| How to cite | `Cite this repository` (`CITATION.cff`) |

## Contents

- [At a glance](#at-a-glance)
- [Files](#files)
- [Usage](#usage)
- [FAQ](#faq)
- [Limitations](#limitations)
- [Learn more](#learn-more)
- [Related repositories](#related-repositories)
- [Contributing](#contributing)
- [Author](#author)
- [License](#license)

## Files

- **`htaccess.txt`**: blocks `xmlrpc.php`, forces HTTPS and blocks image
  hotlinking (other domains using your images without permission),
  among other rules.
- **`functions.php`**: removes WordPress version information from
  `<head>`, disables XML-RPC, removes the `X-Pingback` header and makes
  other attack surface reductions.
- **`cloudflare rules.txt`**: two WAF (Web Application Firewall) rules
  ready to paste into Cloudflare. One blocks known scanner user agents
  and signatures (including the BlueKeep RDP scanner and masscan
  signatures, and the AhrefsBot 7.0 user agent). The other blocks
  common SQL injection and XSS attempts in the query string.

## Usage

### htaccess.txt

1. Open your site's `.htaccess` (WordPress root).
2. Paste the contents of `htaccess.txt`, ideally right after the
   default WordPress rules (`# BEGIN WordPress` / `# END WordPress`).
   Leave out the first line of the file (`htaccess`), which is only a
   label and is not a valid directive.
3. In the hotlink protection section, replace `YOUR-WEBSITE.com` with
   your real domain.
4. Test the site after saving. A badly pasted rule can cause a 500
   error.

### functions.php

Copy the function blocks into your theme's (or child theme's)
`functions.php`. Each block is independent; you do not have to use all
of them.

### cloudflare rules.txt

In the Cloudflare dashboard, go to **Security → WAF → Create Rule**.
Paste the expression of each rule (the file already uses the
Cloudflare expression format) and set the action to **Block**.

## FAQ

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
automatic updates and it does not support every host (some `.htaccess`
directives require Apache with `mod_rewrite` and `mod_headers`
enabled).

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
