# Immersion Hub v2

Reconstrução do zero: PHP como API (JSON) + JS puro reativo no front + MySQL.
Estrutura pensada para caber em hospedagem compartilhada (ex: Hostinger).

## Pastas
- config/   -> conexão com banco e variáveis de ambiente
- api/      -> endpoints PHP, cada um devolve JSON
- public/   -> tudo que é servido no navegador (HTML, CSS, JS)
- database.sql -> schema do banco

## Ordem sugerida de construção
1. database.sql mínimo (users + kits)
2. api/kits.php (primeiro endpoint de teste)
3. public/js/app.js consumindo esse endpoint
4. api/login.php + api/register.php
5. Resto do schema (subscriptions, progress, etc.)
