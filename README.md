
# God of War Ragnarök — fã-site (projeto de estudo)

Reescrita do projeto Lineage 2, com o mesmo escopo (5 páginas + cadastro em PHP/MySQL)
e a estrutura corrigida.

## Rodar
1. Estático: abra `index.html` no navegador. Tudo funciona, menos o envio do formulário.
2. Com PHP: sirva a pasta (`php -S localhost:8000`), rode `php/schema.sql` no MySQL,
   copie `php/config.example.php` para `php/config.php` e preencha as credenciais.

## Estrutura
- `assets/css/base.css` — tokens, cabeçalho, rodapé, animações. **Um só arquivo, compartilhado.**
- `assets/css/paginas.css` — seções específicas (capa, fichas, tabelas, formulário).
- `assets/js/app.js` — script único com `defer`; cada bloco checa se seus elementos existem.
- `php/` — conexão PDO, schema e o handler do cadastro.

## Imagens
Não há arte oficial no repositório: ela é protegida por direitos autorais.
Os retratos são sigilos rúnicos em CSS. Para trocar, substitua `.ficha__sigilo`
por `<img src="img/..." alt="...">`.
