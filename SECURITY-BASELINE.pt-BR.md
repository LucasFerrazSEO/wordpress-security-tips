[English](SECURITY-BASELINE.md) · **Português (Brasil)** · [Español](SECURITY-BASELINE.es.md)

# Linha de base de segurança para WordPress e CMS (2026)

Um checklist de práticas de segurança atuais para quem mantém um site WordPress, com os passos equivalentes para Joomla e Drupal. Cada item diz onde o controle fica (CDN, servidor, CMS ou hospedagem), o que fazer e qual fonte primária o sustenta, com o ano.

Revisado em 3 de dezembro de 2026 por [Lucas Ferraz](https://lucasferraz.com) ([ORCID](https://orcid.org/0009-0004-1265-7226)).

Nenhum checklist, plugin ou serviço deixa um site imune a ataques. Estes controles reduzem a superfície de ataque e o dano de um incidente. Teste cada mudança antes em uma cópia de homologação e mantenha um backup que você já tenha restaurado pelo menos uma vez.

## Por que esta revisão foi feita em dezembro de 2026

Em 2 de dezembro de 2026, Amazon, Anthropic, Apple, Cloudflare, Google, Microsoft, OpenAI e Oracle publicaram uma declaração conjunta de apoio à orientação do governo dos Estados Unidos de migrar para os padrões de criptografia pós-quântica (PQC) do NIST o quanto antes ([declaração conjunta, 2026](https://openai.com/index/joint-statement-post-quantum-cryptography/); [declaração da CISA, do ONCD e da NSA, 2026](https://www.cisa.gov/news-events/news/joint-statement-recent-advances-cryptographic-and-cybersecurity-capabilities)). Para quem tem um site, a parte prática é a troca de chaves TLS entre os visitantes e o site, tratada no item 1. Os demais itens são a linha de base que ainda decide a maioria dos incidentes.

## Sumário

- [A linha de base em resumo](#a-linha-de-base-em-resumo)
- [1. Troca de chaves pós-quântica no TLS](#1-troca-de-chaves-pós-quântica-no-tls)
- [2. HTTPS em todo o site e HSTS](#2-https-em-todo-o-site-e-hsts)
- [3. Cabeçalhos de segurança](#3-cabeçalhos-de-segurança)
- [4. Atualizações e código sem uso](#4-atualizações-e-código-sem-uso)
- [5. Uma versão de PHP com suporte](#5-uma-versão-de-php-com-suporte)
- [6. Autenticação de dois fatores e passkeys](#6-autenticação-de-dois-fatores-e-passkeys)
- [7. Contas e menor privilégio](#7-contas-e-menor-privilégio)
- [8. Permissões de arquivo, edição de arquivos e uploads](#8-permissões-de-arquivo-edição-de-arquivos-e-uploads)
- [9. Segredos e configuração](#9-segredos-e-configuração)
- [10. Backups que você já restaurou](#10-backups-que-você-já-restaurou)
- [11. WAF e limitação de taxa](#11-waf-e-limitação-de-taxa)
- [12. XML-RPC](#12-xml-rpc)
- [13. REST API e enumeração de usuários](#13-rest-api-e-enumeração-de-usuários)
- [Joomla e Drupal lado a lado](#joomla-e-drupal-lado-a-lado)
- [Fontes](#fontes)

## A linha de base em resumo

| # | Controle | Onde fica | Arquivo do repositório |
|---|---|---|---|
| 1 | Troca de chaves pós-quântica híbrida (X25519MLKEM768) no TLS 1.3 | CDN ou servidor web | nenhum (configuração do servidor) |
| 2 | Redirecionamento para HTTPS e HSTS | CDN ou servidor web | `htaccess.txt` |
| 3 | Cabeçalhos de segurança | CDN ou servidor web | `htaccess.txt` |
| 4 | Atualização do núcleo, de plugins e de temas, código sem uso removido | CMS | nenhum |
| 5 | Ramo de PHP com suporte | Hospedagem | nenhum |
| 6 | Autenticação de dois fatores, passkeys onde houver | CMS | nenhum |
| 7 | Contas com o menor privilégio necessário | CMS | nenhum |
| 8 | Permissões de arquivo, sem editor de arquivos, sem PHP em uploads | Servidor e CMS | `uploads-htaccess.txt` |
| 9 | Segredos fora do código e dos repositórios, trocados depois de incidentes | Configuração do CMS | nenhum |
| 10 | Backups offline, criptografados e testados | Hospedagem ou serviço de backup | nenhum |
| 11 | Regras gerenciadas de WAF e limitação de taxa no login | CDN ou WAF | `cloudflare rules.txt` |
| 12 | XML-RPC desligado quando nenhum cliente o usa | Servidor, WAF ou CMS | `htaccess.txt`, `functions.php` |
| 13 | Menos enumeração de usuários para visitantes | CMS | `functions.php` |

## 1. Troca de chaves pós-quântica no TLS

**O que fazer:** confirme que a conexão TLS 1.3 com o seu site pode usar a troca de chaves híbrida X25519MLKEM768, que combina o X25519 clássico com o ML-KEM, o padrão pós-quântico de encapsulamento de chaves.

- O NIST publicou os três padrões pós-quânticos em 13 de agosto de 2024. O FIPS 203 é o ML-KEM (estabelecimento de chaves), o FIPS 204 é o ML-DSA e o FIPS 205 é o SLH-DSA (os dois de assinatura digital) ([NIST, 2024](https://csrc.nist.gov/pubs/fips/203/final));
- o NIST IR 8547, final desde outubro de 2026, marca o estabelecimento de chaves e as assinaturas com RSA e curvas elípticas como obsoletos depois de 2030 e proibidos depois de 2035 ([NIST, 2026](https://csrc.nist.gov/pubs/ir/8547/final));
- a Executive Order 14412 fixa o prazo federal dos Estados Unidos para o estabelecimento de chaves pós-quântico em sistemas de alto valor em 31 de dezembro de 2030, um ano antes do prazo para assinaturas ([Casa Branca, 2026](https://www.whitehouse.gov/presidential-actions/2026/06/securing-the-nation-against-advanced-cryptographic-attacks/)).

**Atrás da Cloudflare:** sites e APIs servidos por TLS 1.3 suportam o acordo de chaves pós-quântico híbrido desde outubro de 2022, e a conexão só é pós-quântica quando o navegador do visitante também o suporta. Entre a Cloudflare e o seu servidor, a configuração "Automatic key exchange" vem ligada por padrão e prefere o pós-quântico quando a origem o suporta. O modo estrito "Post-quantum hybrid" devolve o erro 525 se a origem não o suportar, então ligue-o só depois de testar a origem ([documentação da Cloudflare, 2026](https://developers.cloudflare.com/ssl/post-quantum-cryptography/); [da borda à origem, 2026](https://developers.cloudflare.com/ssl/post-quantum-cryptography/pqc-to-origin/)). Outras CDNs documentam isso nas próprias configurações de TLS.

**No seu próprio servidor:** o OpenSSL 3.5.0 (abril de 2025) mudou os key shares padrão do TLS para oferecer X25519MLKEM768 e X25519 ([OpenSSL, 2025](https://openssl-library.org/news/openssl-3.5-notes)). O nginx com o padrão `ssl_ecdh_curve auto;` usa a lista embutida do OpenSSL ([documentação do nginx](https://nginx.org/en/docs/http/ngx_http_ssl_module.html#ssl_ecdh_curve)). Se a sua configuração define uma lista explícita de grupos (`ssl_ecdh_curve` no nginx, `SSLOpenSSLConfCmd Groups` no Apache), coloque X25519MLKEM768 em primeiro lugar e mantenha X25519 como alternativa, depois teste em homologação. Em hospedagem compartilhada, pergunte à hospedagem se o terminador TLS dela roda OpenSSL 3.5 ou posterior, ou outra biblioteca com X25519MLKEM768.

**Como testar:** com OpenSSL 3.5 ou posterior no seu computador, rode `openssl s_client -connect example.com:443 -groups X25519MLKEM768` e confira se o handshake se completa. A Cloudflare sugere `bssl client -connect <origin>:443 -curves X25519MLKEM768` para a origem. O suporte nos clientes listado pela Cloudflare inclui Chrome 131+, Firefox 132+ no desktop e Safari 26+ ([tabela de suporte da Cloudflare, 2026](https://developers.cloudflare.com/ssl/post-quantum-cryptography/pqc-support/)).

**Certificados:** por enquanto, nada a mudar em um site típico. A Cloudflare trata as assinaturas ML-DSA como opcionais, com configuração manual em OpenSSL 3.5.0 ou posterior e TLS 1.3 ([Cloudflare, 2026](https://developers.cloudflare.com/ssl/post-quantum-cryptography/pqc-to-origin/)).

Este item é o mesmo para WordPress, Joomla, Drupal ou qualquer outro CMS, porque o TLS termina na CDN ou no servidor web, antes de o CMS rodar.

## 2. HTTPS em todo o site e HSTS

**O que fazer:** redirecione toda requisição HTTP para HTTPS e envie `Strict-Transport-Security`.

- A OWASP recomenda o HSTS e alerta que, com uma duração longa, um certificado expirado ou revogado impede o acesso de usuários legítimos até o max-age acabar ([OWASP HTTP Headers Cheat Sheet, acesso em 2026](https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html));
- comece com um max-age curto (300 segundos), aumente aos poucos até um ano (31536000) e adicione `includeSubDomains` só quando todos os subdomínios servirem HTTPS ([hstspreload.org, acesso em 2026](https://hstspreload.org/));
- deixe `preload` de fora, a não ser que tenha um motivo para usá-lo. O hstspreload.org diz que o preload não é recomendado e que a remoção da lista pode levar meses para chegar aos usuários ([hstspreload.org, acesso em 2026](https://hstspreload.org/)).

O WordPress também recomenda HTTPS nos seus requisitos ([requisitos do WordPress, acesso em 2026](https://wordpress.org/about/requirements/)). O arquivo `htaccess.txt` deste repositório tem o redirecionamento e um cabeçalho HSTS sem `preload`.

## 3. Cabeçalhos de segurança

**O que fazer:** envie estes cabeçalhos de resposta de um só lugar (CDN, servidor ou plugin), seguindo o OWASP HTTP Headers Cheat Sheet ([OWASP, acesso em 2026](https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html)).

- **`X-Content-Type-Options`:** `nosniff`;
- **`X-XSS-Protection`:** `0`, ou não envie. O cabeçalho está obsoleto e pode criar problemas de XSS em sites que seriam seguros sem ele ([MDN, acesso em 2026](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/X-XSS-Protection));
- **clickjacking:** `Content-Security-Policy: frame-ancestors 'self'`, mais `X-Frame-Options: SAMEORIGIN` para navegadores antigos;
- **`Referrer-Policy`:** `strict-origin-when-cross-origin`;
- **`Permissions-Policy`:** desligue os recursos que o site não usa, por exemplo `camera=(), microphone=(), geolocation=()`;
- **`Cross-Origin-Opener-Policy`:** `same-origin`, depois de conferir que os pop-ups de login e de pagamento continuam funcionando;
- **`Server` e `X-Powered-By`:** remova-os ou deixe-os sem informação útil;
- **Content-Security-Policy completa:** depende dos scripts de cada site. Comece com `Content-Security-Policy-Report-Only` e aplique a política só depois de ler os relatórios ([OWASP Secure Headers Project, acesso em 2026](https://secure-headers-project.owasp.org/response-headers/)).

Versões anteriores deste repositório enviavam `X-XSS-Protection: 1; mode=block`. A versão 1.0.0 envia `0`, como recomenda a OWASP.

## 4. Atualizações e código sem uso

**O que fazer:** atualize o núcleo do CMS, os plugins, os temas e as extensões assim que sair uma versão de segurança, e apague o que não está em uso. Falhas na cadeia de suprimentos de software são a categoria A03 do OWASP Top 10:2025 ([OWASP, 2025](https://top10.owasp.org/2025)).

- **WordPress:** as versões menores do núcleo, que trazem correções de manutenção e de segurança, se atualizam sozinhas por padrão ([Upgrading WordPress, acesso em 2026](https://developer.wordpress.org/advanced-administration/upgrade/upgrading/)). Desde o WordPress 5.5, administradores podem ligar a atualização automática plugin por plugin e tema por tema ([documentação do WordPress, 2020](https://wordpress.org/documentation/article/plugins-themes-auto-updates/)). O guia de hardening pede a versão mais recente, baixada só do wordpress.org ([hardening do WordPress, 2026](https://developer.wordpress.org/advanced-administration/security/hardening/));
- **Joomla:** as versões 6.2.2 e 5.4.12 saíram em 1 de dezembro de 2026 como versões de segurança, com a instrução de atualizar imediatamente ([notícias de versões do Joomla, 2026](https://www.joomla.org/announcements/release-news.html));
- **Drupal:** o Drupal 10 chega ao fim da vida útil em 9 de dezembro de 2026, então os sites que ainda estão nele precisam migrar para o Drupal 11 ([calendário de versões do Drupal, 2026](https://www.drupal.org/about/core/policies/core-release-cycles/schedule)). Os alertas do núcleo em novembro de 2026 incluíram uma falha altamente crítica relatada como explorada ativamente ([alertas de segurança do Drupal, 2026](https://www.drupal.org/security)).

## 5. Uma versão de PHP com suporte

**O que fazer:** rode um ramo de PHP que ainda recebe correções de segurança.

- O PHP 8.2 recebe correções de segurança até 31 de dezembro de 2026. O PHP 8.3 tem cobertura até 31 de dezembro de 2027, o 8.4 até 31 de dezembro de 2028 e o 8.5 até 31 de dezembro de 2029 ([versões com suporte no php.net, 2026](https://www.php.net/supported-versions.php));
- o WordPress recomenda PHP 8.3 ou posterior e diz que o PHP 7.4 ainda funciona, mas está no fim da vida útil ([requisitos do WordPress, acesso em 2026](https://wordpress.org/about/requirements/)). A tabela de compatibilidade do núcleo lista do PHP 8.1 ao 8.5 como suportados no WordPress 7.1 ([compatibilidade de PHP do WordPress, 2026](https://make.wordpress.org/core/handbook/references/php-compatibility-and-wordpress-versions/));
- no Joomla e no Drupal, confira a página de requisitos da versão que você usa antes de trocar o PHP.

## 6. Autenticação de dois fatores e passkeys

**O que fazer:** exija um segundo fator em toda conta que pode publicar ou mudar configurações e prefira passkeys (WebAuthn) onde o CMS as suportar.

- A OWASP diz que a autenticação multifator é de longe a melhor defesa contra a maioria dos ataques ligados a senha, e que as passkeys podem oferecer MFA resistente a phishing, enquanto os códigos de uso único (TOTP) ainda podem ser roubados por phishing ([OWASP Authentication Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html); [OWASP MFA Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Multifactor_Authentication_Cheat_Sheet.html), acesso em 2026);
- o NIST SP 800-63B-4 exige que verificadores no AAL2 ofereçam pelo menos uma opção resistente a phishing e acrescenta requisitos para autenticadores sincronizáveis, como passkeys sincronizadas ([NIST, 2025](https://pages.nist.gov/800-63-4/sp800-63b.html));
- a CISA publicou orientações sobre MFA resistente a phishing, citando FIDO/WebAuthn e PKI como as implementações ([CISA, 2022](https://www.cisa.gov/news-events/alerts/2022/10/31/cisa-releases-guidance-phishing-resistant-and-numbers-matching)).

**WordPress:** o núcleo não tem segundo fator embutido. O plugin Two Factor acrescenta TOTP, códigos por e-mail e códigos de backup, e as perguntas frequentes dele indicam o plugin separado "Two-Factor Provider: WebAuthn" para passkeys ([Two Factor](https://wordpress.org/plugins/two-factor/); [Two-Factor Provider: WebAuthn](https://wordpress.org/plugins/two-factor-provider-webauthn/), os dois atualizados em 2026).

**Joomla:** o Joomla documenta a autenticação multifator embutida e o login sem senha por WebAuthn, que exige HTTPS ([documentação de MFA do Joomla](https://docs.joomla.org/J4.x:Multi-factor_Authentication); [documentação do WebAuthn](https://docs.joomla.org/WebAuthn_Passwordless_Login)).

**Drupal:** o módulo TFA acrescenta TOTP e HOTP no Drupal 10 e 11 e está coberto pela política de alertas de segurança do Drupal ([módulo TFA, 2026](https://www.drupal.org/project/tfa)).

## 7. Contas e menor privilégio

**O que fazer:** dê a cada pessoa uma conta própria com o papel mais baixo que resolve o trabalho, remova contas que ninguém usa e evite nomes de usuário previsíveis como "admin" ([hardening do WordPress, 2026](https://developer.wordpress.org/advanced-administration/security/hardening/)).

- **Application Passwords do WordPress:** disponíveis desde o WordPress 5.6, por padrão só sobre HTTPS. Se nenhuma integração as usa, o filtro `wp_is_application_passwords_available` as desliga ([guia de Application Passwords, 2020](https://make.wordpress.org/core/2020/11/05/application-passwords-integration-guide/)). A linha está no `functions.php`, comentada;
- **Drupal:** proteja a conta de superusuário e acompanhe os alertas de segurança ([Security in Drupal, acesso em 2026](https://www.drupal.org/docs/administering-a-drupal-site/security-in-drupal)).

## 8. Permissões de arquivo, edição de arquivos e uploads

**O que fazer:** o servidor web deve escrever só onde precisa, e nada que ele possa escrever deve rodar como código.

- **Permissões no WordPress:** diretórios 755, arquivos 644, `wp-config.php` legível só por você e pelo servidor (400 ou 440), e só o `wp-content` gravável pelo servidor onde for necessário ([hardening do WordPress, 2026](https://developer.wordpress.org/advanced-administration/security/hardening/));
- **editor de arquivos do WordPress:** `define( 'DISALLOW_FILE_EDIT', true );` no `wp-config.php` desliga o editor de temas e plugins no painel. O guia observa que isso não impede alguém de enviar arquivos maliciosos (mesma fonte);
- **uploads:** a OWASP recomenda guardar os arquivos enviados fora do webroot ou, dentro dele, só com permissão de escrita ([OWASP File Upload Cheat Sheet, acesso em 2026](https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html)). O arquivo `uploads-htaccess.txt` bloqueia a execução de PHP em `wp-content/uploads/` no Apache;
- **Drupal:** o servidor web não deve conseguir alterar os arquivos que executa ([Security in Drupal, acesso em 2026](https://www.drupal.org/docs/administering-a-drupal-site/security-in-drupal)).

## 9. Segredos e configuração

**O que fazer:** mantenha senhas, chaves de API e salts fora do código do tema e de repositórios públicos, e troque-os depois de qualquer incidente. A OWASP descreve segredos fixos no código-fonte como um problema comum e recomenda a rotação automatizada de credenciais e chaves estáticas ([OWASP Secrets Management Cheat Sheet, acesso em 2026](https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html)).

- **WordPress:** as chaves e os salts do `wp-config.php` podem ser gerados no serviço oficial [api.wordpress.org/secret-key/1.1/salt/](https://api.wordpress.org/secret-key/1.1/salt/). Substituí-los faz parte da limpeza depois de uma invasão. Nunca faça commit do `wp-config.php` nem de arquivos `.env` no Git;
- **Drupal:** defina `trusted_host_patterns` no `settings.php` para impedir a falsificação do cabeçalho Host. Requisições com um host fora do padrão recebem HTTP 400 ([configuração de trusted host do Drupal, 2024](https://www.drupal.org/docs/getting-started/installing-drupal/trusted-host-settings)).

## 10. Backups que você já restaurou

**O que fazer:** faça backup dos arquivos e do banco de dados em uma rotina programada, guarde cópias longe do servidor e teste a restauração.

- A CISA chama a regra 3-2-1 de diretriz confiável (três cópias, dois tipos de mídia, uma cópia fora do local) e recomenda criptografia e cópias offline ([CISA, acesso em 2026](https://www.cisa.gov/back-business-data));
- o #StopRansomware Guide da CISA pede backups offline e criptografados dos dados críticos e testes regulares de disponibilidade e integridade deles ([CISA, 2023](https://www.cisa.gov/stopransomware/ransomware-guide));
- o guia de hardening do WordPress pede backups regulares que incluam o banco de dados ([hardening do WordPress, 2026](https://developer.wordpress.org/advanced-administration/security/hardening/)).

## 11. WAF e limitação de taxa

**O que fazer:** ligue primeiro as regras gerenciadas de WAF, depois acrescente um limite de taxa na página de login, e só então acrescente regras personalizadas.

- O Free Managed Ruleset da Cloudflare está disponível em todos os planos, inclusive o Free ([regras gerenciadas do WAF da Cloudflare, 2026](https://developers.cloudflare.com/waf/managed-rules/));
- o plano Free inclui uma regra de limitação de taxa, contada por IP em 10 segundos, que pode filtrar pelo caminho, o que serve para `/wp-login.php` ([regras de limitação de taxa da Cloudflare, 2026](https://developers.cloudflare.com/waf/rate-limiting-rules/));
- as duas regras personalizadas de `cloudflare rules.txt` são uma camada a mais. Elas buscam texto simples, então comece com o modo Log ou Managed Challenge e leia os eventos antes de bloquear.

## 12. XML-RPC

**O que fazer:** se nenhum cliente usa o XML-RPC (Jetpack, o aplicativo móvel do WordPress e algumas ferramentas de publicação usam), bloqueie o `xmlrpc.php` no servidor ou no WAF.

O filtro `xmlrpc_enabled` controla só os métodos de XML-RPC que exigem autenticação, então os pingbacks continuam ligados se não forem removidos também ([referência para desenvolvedores do WordPress, acesso em 2026](https://developer.wordpress.org/reference/hooks/xmlrpc_enabled/)). O arquivo `functions.php` remove os dois, e o `htaccess.txt` bloqueia o arquivo antes de o PHP rodar.

## 13. REST API e enumeração de usuários

**O que fazer:** trate esconder nomes de usuário como redução de ruído, não como proteção. Os nomes de usuário também aparecem nos arquivos de autor e nos feeds, e o controle que barra ataques de senha é o MFA (item 6).

O arquivo `functions.php` esconde os endpoints de usuários da REST API de visitantes que não estão logados e bloqueia varreduras por `?author=N`, enquanto o editor de blocos continua funcionando para usuários logados. A referência da REST API para usuários não descreve esses endpoints como risco de segurança ([referência da REST API do WordPress, 2026](https://developer.wordpress.org/rest-api/reference/users/)).

## Joomla e Drupal lado a lado

| Controle | WordPress | Joomla | Drupal |
|---|---|---|---|
| Versões de segurança | Atualização automática das versões menores do núcleo, opcional para plugins e temas | Notícias de versões e anúncios de segurança | Alertas de segurança em drupal.org/security |
| Versões atuais (dezembro de 2026) | Versão mais recente (7.1 na tabela de compatibilidade do núcleo) | 6.2.x e 5.4.x | Drupal 11 (o Drupal 10 termina em 9 de dezembro de 2026) |
| Segundo fator | Plugin Two Factor | MFA embutida | Módulo TFA |
| Passkeys (WebAuthn) | Plugin Two-Factor Provider: WebAuthn | Login por WebAuthn embutido (HTTPS) | Não consta nas páginas lidas para esta revisão |
| Endurecimento da configuração | `DISALLOW_FILE_EDIT`, chaves e salts | Não consta nas páginas lidas para esta revisão | `trusted_host_patterns`, arquivos de código só de leitura |
| TLS, cabeçalhos, WAF, backups | Igual aos itens 1, 2, 3, 10 e 11 | Igual | Igual |

A versão do WordPress vem da tabela de compatibilidade de PHP do núcleo, que lista o WordPress 7.1 como a versão mais recente ([compatibilidade de PHP do WordPress, 2026](https://make.wordpress.org/core/handbook/references/php-compatibility-and-wordpress-versions/)).

## Fontes

Todas as páginas foram lidas em 3 de dezembro de 2026. Quando a página não mostra data, a entrada diz "acesso em 2026".

- Declaração conjunta sobre criptografia pós-quântica, 2026-12-02: https://openai.com/index/joint-statement-post-quantum-cryptography/
- CISA, ONCD e NSA, Joint Statement on Recent Advances in Cryptographic and Cybersecurity Capabilities, 2026-12-02: https://www.cisa.gov/news-events/news/joint-statement-recent-advances-cryptographic-and-cybersecurity-capabilities
- Executive Order 14412, 2026-06-22: https://www.whitehouse.gov/presidential-actions/2026/06/securing-the-nation-against-advanced-cryptographic-attacks/
- NIST FIPS 203, 204 e 205, 2024-08-13: https://csrc.nist.gov/pubs/fips/203/final, https://csrc.nist.gov/pubs/fips/204/final, https://csrc.nist.gov/pubs/fips/205/final
- NIST IR 8547 (final), outubro de 2026: https://csrc.nist.gov/pubs/ir/8547/final
- CISA Post-Quantum Cryptography Initiative, acesso em 2026: https://www.cisa.gov/quantum
- Documentação de criptografia pós-quântica da Cloudflare, 2026: https://developers.cloudflare.com/ssl/post-quantum-cryptography/
- Notas da versão 3.5 do OpenSSL, 2025: https://openssl-library.org/news/openssl-3.5-notes
- OWASP HTTP Headers Cheat Sheet, acesso em 2026: https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html
- OWASP Top 10:2025: https://top10.owasp.org/2025
- NIST SP 800-63B-4, 2025: https://pages.nist.gov/800-63-4/sp800-63b.html
- Guia de hardening do WordPress, 2026: https://developer.wordpress.org/advanced-administration/security/hardening/
- Versões com suporte no php.net, 2026: https://www.php.net/supported-versions.php
- CISA, Back up business data, acesso em 2026: https://www.cisa.gov/back-business-data
- Apache HTTP Server 2.4, mod_access_compat (Order, Allow e Deny obsoletos), acesso em 2026: https://httpd.apache.org/docs/2.4/mod/mod_access_compat.html
- Alertas de segurança e calendário de versões do Drupal, 2026: https://www.drupal.org/security, https://www.drupal.org/about/core/policies/core-release-cycles/schedule
- Notícias de versões do Joomla, 2026: https://www.joomla.org/announcements/release-news.html

Encontrou um item desatualizado ou uma fonte quebrada? Abra uma issue nas [Issues do GitHub](https://github.com/LucasFerrazSEO/wordpress-security-tips/issues).
