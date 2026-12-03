# Juan Pablo Lima Guimarães
- 25
- informática 2

# AgendaPro

Sistema de agenda de contatos desenvolvido com Laravel.

## Requisitos

- PHP 8.3 ou superior
- Composer
- Node.js e npm
- SQLite ou MySQL
- Apache, XAMPP ou servidor Laravel

## Instalação

Clone o projeto:

    git clone https://github.com/jplima-dev/agenda-pro.git
    cd agenda-pro

Instale as dependências:

    composer install
    npm install

Crie o arquivo de ambiente:

    cp .env.example .env

Gere a chave da aplicação:

    php artisan key:generate

Configure o banco de dados no arquivo .env.

Para usar SQLite, deixe:

    DB_CONNECTION=sqlite

Crie o arquivo do banco:

    touch database/database.sqlite

Execute as migrações e crie o administrador:

    php artisan migrate --seed

Crie o link para as imagens:

    php artisan storage:link

Compile os estilos:

    npm run build

## Executando o projeto

Inicie o servidor Laravel:

    php artisan serve

Acesse no navegador:

    http://127.0.0.1:8000

## Usando XAMPP

Coloque o projeto dentro da pasta:

    xampp/htdocs/agenda-pro

Configure o Apache para apontar para:

    xampp/htdocs/agenda-pro/public

Depois acesse:

    http://localhost/agenda-pro

O XAMPP precisa utilizar PHP 8.3 ou superior.

## Login do administrador

E-mail: admin@admin.com
Senha: admin123

## Funcionalidades

- Cadastro de usuários
- Login
- Controle de usuários ativos e inativos
- Cadastro de contatos
- Edição de contatos
- Exclusão de contatos
- Upload de fotos
- Busca por nome, e-mail ou telefone
- Dashboard com estatísticas
- Exportação da agenda em PDF
- Alertas Toast
- Página de perfil
- Layout responsivo

## Executando os testes

    php artisan test

## Desenvolvimento

Inicie o Laravel:

    php artisan serve

Em outro terminal, inicie o Vite:

    npm run dev
