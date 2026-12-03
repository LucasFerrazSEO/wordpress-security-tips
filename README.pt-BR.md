[English](README.md) · **Português (Brasil)** · [Español](README.es.md)

# wordpress-security-tips

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

Conjunto de trechos de código para reforçar a segurança de um site
WordPress: regras de `.htaccess`, funções para `functions.php` e regras
de WAF para quem usa Cloudflare. Tudo é copiar e colar, sem plugin.

Criado e mantido por [Lucas Ferraz](https://lucasferraz.com), especialista em SEO e Generative Engine Optimization no Brasil, sob a licença MIT. Para citar, use **Cite this repository** no GitHub (`CITATION.cff`).

## Resumo rápido

| | |
|---|---|
| O que é | Trechos de código de segurança para WordPress (`.htaccess`, `functions.php` e regras de WAF da Cloudflare) |
| Para quem é | Donos de site WordPress e desenvolvedores, inclusive de sites atrás da Cloudflare |
| Problema que resolve | Reduzir a superfície de ataque de um site WordPress com código de copiar e colar, sem plugin |
| O que inclui | Bloqueio do XML-RPC, HTTPS forçado, proteção contra hotlinking de imagens, remoção da versão no `<head>`, remoção do `X-Pingback`, regras de WAF contra scanners, SQL injection e XSS |
| Requisitos | Apache com `mod_rewrite` e `mod_headers` para algumas diretivas do `.htaccess`, Cloudflare para as regras de WAF |
| Limitações | Trechos para adaptar a cada ambiente, não um plugin com atualização automática, e sem suporte em toda hospedagem |
| Licença | MIT |
| Autor | [Lucas Ferraz](https://lucasferraz.com) ([ORCID](https://orcid.org/0009-0004-1265-7226)), fundador da [Lucas Ferraz SEO](https://lucasferrazseo.com), agência de SEO e GEO de Belo Horizonte que atende empresas de todo o Brasil e brasileiros com empresa em qualquer país |
| Como citar | `Cite this repository` (`CITATION.cff`) |

## Sumário

- [Resumo rápido](#resumo-rápido)
- [Arquivos](#arquivos)
- [Uso](#uso)
- [Perguntas frequentes](#perguntas-frequentes)
- [Limitações](#limitações)
- [Saiba mais](#saiba-mais)
- [Repositórios relacionados](#repositórios-relacionados)
- [Como contribuir](#como-contribuir)
- [Autor](#autor)
- [Licença](#licença)

## Arquivos

- **`htaccess.txt`**: bloqueia `xmlrpc.php`, força HTTPS e barra
  hotlinking de imagens (uso das suas imagens em outro domínio sem
  autorização), entre outras regras.
- **`functions.php`**: remove informações de versão do WordPress no
  `<head>`, desativa o XML-RPC, remove o header `X-Pingback` e faz
  outras reduções de superfície de ataque.
- **`cloudflare rules.txt`**: duas regras de WAF (Web Application
  Firewall) prontas para colar no Cloudflare. Uma bloqueia user-agents
  e assinaturas de scanner conhecidas (incluindo as assinaturas do
  scanner de RDP BlueKeep e do masscan, e o user-agent do AhrefsBot
  7.0). A outra bloqueia tentativas comuns de SQL injection e XSS na
  query string.

## Uso

### htaccess.txt

1. Abra o `.htaccess` do seu site (raiz do WordPress).
2. Cole o conteúdo de `htaccess.txt`, de preferência logo após as
   regras padrão do WordPress (`# BEGIN WordPress` / `# END WordPress`).
   Deixe de fora a primeira linha do arquivo (`htaccess`), que é só um
   rótulo e não é uma diretiva válida.
3. Na seção de proteção contra hotlink, troque `YOUR-WEBSITE.com` pelo
   seu domínio real.
4. Teste o site depois de salvar. Uma regra mal colada pode gerar
   erro 500.

### functions.php

Copie os blocos de função para o `functions.php` do seu tema (ou tema
filho). Cada bloco é independente; não precisa usar todos.

### cloudflare rules.txt

No painel da Cloudflare, vá em **Security → WAF → Create Rule**. Cole a
expressão de cada regra (o arquivo já vem no formato de expressão do
Cloudflare) e defina a ação como **Block**.

## Perguntas frequentes

**Isso substitui um plugin de segurança (Wordfence, Sucuri etc.)?**
Não. É uma camada adicional, de baixo custo e sem plugin. É útil em
conjunto com um plugin de segurança, não no lugar dele.

**Preciso saber programar para usar?**
Para o `.htaccess` e o Cloudflare, não: é copiar e colar. Para o
`functions.php`, ajuda entender minimamente PHP para adaptar ao seu
tema.

**Essas regras de Cloudflare bloqueiam gente de verdade por engano?**
Podem gerar falso positivo em casos raros (por exemplo, uma query
string legítima que contenha `%40`, um "@" codificado). Monitore o log
de eventos do WAF depois de ativar.

## Limitações

Trechos de código para adaptar ao seu ambiente. Não é um plugin com
atualização automática nem funciona em todo tipo de hospedagem
(algumas diretivas do `.htaccess` dependem de o servidor rodar Apache
com `mod_rewrite` e `mod_headers` habilitados).

## Saiba mais

Estas páginas explicam o assunto com mais profundidade.

- [O que fazer com o site invadido nas primeiras horas](https://lucasferrazseo.com/blog/sites-para-empresas/site-invadido/) (artigo do blog da Lucas Ferraz SEO): a ordem dos passos depois de um site invadido: cópia, senhas, porta de entrada, limpeza e revisão no Search Console.
- [Site não seguro e como tirar o aviso do navegador](https://lucasferrazseo.com/blog/sites-para-empresas/site-nao-seguro/) (artigo do blog da Lucas Ferraz SEO): as três causas do aviso de site não seguro no navegador e a correção de cada uma.
- [O que é certificado SSL?](https://lucasferrazseo.com/glossario/certificado-ssl/) (verbete do glossário da Lucas Ferraz SEO): o que é o certificado SSL, os tipos e a validade.

## Repositórios relacionados

Outros repositórios de código aberto do mesmo autor:

- [wordpress-functions](https://github.com/LucasFerrazSEO/wordpress-functions): Funções e recursos para adicionar ao functions.php do tema WordPress.
- [facilitated-routines-wordpress-plugin](https://github.com/LucasFerrazSEO/facilitated-routines-wordpress-plugin): Plugin de WordPress que automatiza tarefas repetitivas.
- [privacy-policy-disclaimer-without-wordpress-plugin](https://github.com/LucasFerrazSEO/privacy-policy-disclaimer-without-wordpress-plugin): Aviso de privacidade e cookies para WordPress sem plugin.
- [ai-bots-list](https://github.com/LucasFerrazSEO/ai-bots-list): Lista versionada de crawlers de IA (busca e treinamento) com verificador de robots.txt.
- [website-seo-geo-checklists](https://github.com/LucasFerrazSEO/website-seo-geo-checklists): 20 checklists verificáveis (307 itens) para criar e manter sites, cada item ligado à documentação primária.

## Como contribuir

Relatos de erro e sugestões são bem-vindos pelas [Issues do GitHub](https://github.com/LucasFerrazSEO/wordpress-security-tips/issues).

## Autor

[Lucas Ferraz](https://lucasferraz.com) é especialista em SEO, criação de sites e Generative Engine Optimization e fundador da [Lucas Ferraz SEO](https://lucasferrazseo.com). ORCID: [0009-0004-1265-7226](https://orcid.org/0009-0004-1265-7226).

## Licença

MIT. Veja o arquivo [LICENSE](LICENSE).
