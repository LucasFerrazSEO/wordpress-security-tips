[English](README.md) · **Português (Brasil)** · [Español](README.es.md)

# wordpress-security-tips

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

Conjunto de trechos de código para reforçar a segurança de um site
WordPress (regras de `.htaccess`, funções para `functions.php` e regras
de WAF para quem usa Cloudflare) e uma
[linha de base de segurança para 2026](SECURITY-BASELINE.pt-BR.md) com
TLS pós-quântico, cabeçalhos de segurança, 2FA e passkeys, atualizações,
backups e os passos equivalentes para Joomla e Drupal. Cada
recomendação cita uma fonte primária com o ano. Tudo é copiar e colar,
sem plugin.

Criado e mantido por [Lucas Ferraz](https://lucasferraz.com), especialista em SEO e Generative Engine Optimization no Brasil, sob a licença MIT. Para citar, use **Cite this repository** no GitHub (`CITATION.cff`).

## Resumo rápido

| | |
|---|---|
| O que é | Trechos de código de segurança para WordPress (`.htaccess`, `functions.php` e regras de WAF da Cloudflare) e uma linha de base de segurança com fontes para WordPress e outros CMS |
| Para quem é | Donos de site WordPress e desenvolvedores, quem mantém sites em Joomla ou Drupal, sites atrás da Cloudflare |
| Problema que resolve | Reduzir a superfície de ataque de um site WordPress com código de copiar e colar, sem plugin |
| O que inclui | Troca de chaves pós-quântica no TLS (X25519MLKEM768), cabeçalhos de segurança da OWASP, 2FA e passkeys, bloqueio do XML-RPC e da enumeração de usuários, sem PHP em uploads, WAF e limitação de taxa, backups |
| Requisitos | Apache 2.4 com `mod_rewrite` e `mod_headers` para os arquivos `.htaccess`, Cloudflare para as regras de WAF, PHP para os testes |
| Limitações | Reduz a superfície de ataque, mas não deixa um site imune a ataques, e cada trecho precisa ser testado em uma cópia de homologação |
| Licença | MIT |
| Versão | 1.0.0 (2026-12-03) |
| Autor | [Lucas Ferraz](https://lucasferraz.com) ([ORCID](https://orcid.org/0009-0004-1265-7226)), fundador da [Lucas Ferraz SEO](https://lucasferrazseo.com), agência de SEO e GEO de Belo Horizonte que atende empresas de todo o Brasil e brasileiros com empresa em qualquer país |
| Como citar | `Cite this repository` (`CITATION.cff`) |

## Sumário

- [Resumo rápido](#resumo-rápido)
- [Linha de base de segurança (2026)](#linha-de-base-de-segurança-2026)
- [Arquivos](#arquivos)
- [Uso](#uso)
- [Perguntas frequentes](#perguntas-frequentes)
- [Limitações](#limitações)
- [Saiba mais](#saiba-mais)
- [Repositórios relacionados](#repositórios-relacionados)
- [Como contribuir](#como-contribuir)
- [Autor](#autor)
- [Licença](#licença)

## Linha de base de segurança (2026)

[SECURITY-BASELINE.pt-BR.md](SECURITY-BASELINE.pt-BR.md) é um checklist
de 13 controles, cada um com onde fica (CDN, servidor, CMS ou
hospedagem), o que fazer e uma fonte primária com o ano: troca de
chaves pós-quântica no TLS, HTTPS e HSTS, cabeçalhos de segurança,
atualizações, PHP com suporte, 2FA e passkeys, menor privilégio,
permissões de arquivo e uploads, segredos, backups, WAF e limitação de
taxa, XML-RPC e enumeração de usuários. Termina com uma comparação
entre WordPress, Joomla e Drupal.

Foi revisado depois da declaração conjunta de 2 de dezembro de 2026 em
que Amazon, Anthropic, Apple, Cloudflare, Google, Microsoft, OpenAI e
Oracle apoiaram a orientação do governo dos Estados Unidos de migrar
para os padrões de criptografia pós-quântica do NIST.

## Arquivos

- **`SECURITY-BASELINE.md`**: o checklist com fontes descrito acima,
  também em português e espanhol.
- **`htaccess.txt`**: regras para Apache 2.4 que bloqueiam `xmlrpc.php`
  e arquivos sensíveis, bloqueiam o acesso direto a arquivos do
  WordPress feitos só para inclusão, forçam HTTPS, enviam os cabeçalhos
  de segurança da OWASP e barram hotlinking de imagens (uso das suas
  imagens em outro domínio sem autorização).
- **`uploads-htaccess.txt`**: bloqueia a execução de PHP em
  `wp-content/uploads/`.
- **`functions.php`**: remove a versão do WordPress do `<head>` e das
  URLs dos arquivos do núcleo, desliga o XML-RPC e os pingbacks, usa
  uma única mensagem de erro de login, esconde de visitantes os
  endpoints de usuários da REST API e as varreduras por `?author=N`, e
  remove o header `X-Pingback`.
- **`tests/test-functions.php`**: confere a lógica do `functions.php`
  com as funções do WordPress simuladas (`php tests/test-functions.php`).
- **`CHANGELOG.md`**: o que mudou em cada versão.
- **`cloudflare rules.txt`**: duas regras de WAF (Web Application
  Firewall) prontas para colar no Cloudflare. Uma bloqueia user-agents
  e assinaturas de scanner conhecidas (incluindo as assinaturas do
  scanner de RDP BlueKeep e do masscan, e o user-agent do AhrefsBot
  7.0). A outra bloqueia tentativas comuns de SQL injection e XSS na
  query string.

## Uso

### htaccess.txt

1. Abra o `.htaccess` do seu site (raiz do WordPress).
2. Cole o conteúdo de `htaccess.txt` acima da linha `# BEGIN WordPress`.
   Regras de reescrita coladas depois do bloco do WordPress não rodam
   para posts e páginas.
3. A seção de proteção contra hotlink vem comentada. Para usá-la, troque
   `YOUR-WEBSITE\.com` pelo seu domínio real e apague o `#` do início de
   cada linha.
4. Teste o site depois de salvar. Uma regra mal colada pode gerar
   erro 500.
5. Se a sua CDN ou um plugin já envia cabeçalhos de segurança, mantenha
   uma só origem.

### uploads-htaccess.txt

Salve como `wp-content/uploads/.htaccess`. Imagens e outras mídias
continuam funcionando; arquivos PHP nessa pasta deixam de rodar.

### functions.php

Copie os blocos de função para o `functions.php` do seu tema filho, ou
salve o arquivo como `wp-content/mu-plugins/security-tips.php` para que
ele continue valendo depois de uma troca de tema. Cada bloco é
independente; não precisa usar todos. O bloco de XML-RPC quebra o
Jetpack e o aplicativo móvel do WordPress.

### cloudflare rules.txt

No painel da Cloudflare, vá em **Security → WAF → Create Rule**. Ligue
antes o Free Managed Ruleset e uma regra de limitação de taxa para
`/wp-login.php`. Depois cole a expressão de cada regra (o arquivo já
vem no formato de expressão do Cloudflare), comece com a ação **Log**
ou **Managed Challenge** e passe para **Block** depois de ler os
eventos do WAF.

## Perguntas frequentes

**O que o dono de um site deve fazer sobre criptografia pós-quântica?**
Conferir se o TLS 1.3 com o site pode usar a troca de chaves híbrida
X25519MLKEM768. Atrás da Cloudflare, ela já vem ligada para os
navegadores que a suportam; no seu próprio servidor, ela vem com o
OpenSSL 3.5 ou posterior. Nada muda no CMS. O item 1 da
[linha de base de segurança](SECURITY-BASELINE.pt-BR.md) traz as fontes
e um comando de teste.

**Isso deixa o meu site seguro?**
Nenhum checklist deixa um site imune a ataques. Estes controles reduzem
a superfície de ataque e o dano de um incidente; atualizações, 2FA e
backups testados importam mais do que qualquer trecho isolado.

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
atualização automática nem funciona em todo tipo de hospedagem (os
arquivos `.htaccess` exigem Apache 2.4 com `mod_rewrite` e
`mod_headers`; o nginx precisa de regras equivalentes). Os testes
conferem a lógica dos trechos com funções simuladas, não o
comportamento dentro de uma instalação real do WordPress. A linha de
base reflete as fontes lidas em 3 de dezembro de 2026; versões e datas
mudam, então confira a fonte indicada antes de agir. Nenhum conjunto de
controles deixa um site imune a ataques.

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
