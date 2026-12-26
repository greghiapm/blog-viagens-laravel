# Mapa Dobrado

Blog de viagens completo em Laravel, com site público e painel de administração em português.
É um projeto de demonstração feito para portfólio: textos, nomes e números são de exemplo.

## O que o site faz

- Capa com mapa do Brasil clicável, destaques e posts recentes
- Categorias, tags, busca e paginação
- Post com galeria ampliável, mapa do lugar, compartilhamento e tempo de leitura
- Comentários que só aparecem depois de aprovados
- Newsletter com link de saída assinado, página Sobre e formulário de contato
- Modo claro e escuro, layout pensado primeiro para o celular
- SEO: meta tags, Open Graph, dados estruturados, sitemap, robots e RSS

## O que o painel faz

- Posts em rascunho, publicados ou agendados, com editor de texto e prévia
- Upload de capa e galeria, com três tamanhos em WebP e uma imagem para redes sociais
- Moderação de comentários, categorias, tags, mensagens e assinantes (exporta CSV)
- Usuários com três papéis: autor, editor e administrador
- Visitas dos últimos 30 dias e posts mais lidos
- Visita de demonstração sem senha, somente leitura, que nunca mostra dados de pessoas reais

## Tecnologias

PHP 8.3, Laravel 13, MySQL ou MariaDB (SQLite na demonstração), Blade, Tailwind CSS, Alpine.js e Vite.
O login partiu do Laravel Breeze.

## Rodar no computador

```bash
composer install && npm install
cp .env.example .env        # preencha DB_*, ADMIN_EMAIL e ADMIN_PASSWORD
php artisan key:generate
php artisan migrate --seed  # --seed cria o conteúdo de exemplo
php artisan storage:link
php artisan blog:admin      # cria a conta de administrador
npm run build
php artisan serve
```

Testes: `php artisan test`

## Publicar

O `Dockerfile` gera a versão de demonstração, com o banco de exemplo dentro da imagem. Ela volta ao estado
inicial a cada reinício. Defina `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false` e `BLOG_DEMO=true`.

Para um blog de verdade, use MySQL, um disco permanente para `storage/app/public`, um serviço de e-mail e `BLOG_DEMO=false`.

## Créditos

Contorno dos estados a partir de [click_that_hood](https://github.com/codeforamerica/click_that_hood).
Mapas dos posts © colaboradores do [OpenStreetMap](https://www.openstreetmap.org/copyright).
