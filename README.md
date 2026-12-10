# AgendaPro

Sistema de agenda eletrônica de contatos desenvolvido com Laravel, com funcionalidades de gerenciamento de usuários, organização de contatos e exportação de dados.

## Sobre o Projeto

O AgendaPro é uma aplicação web desenvolvida com o objetivo de facilitar o gerenciamento de contatos pessoais ou profissionais.

O sistema permite cadastrar, consultar, editar e excluir contatos, além de oferecer recursos de autenticação, gerenciamento de usuários, upload de fotos e exportação da agenda em PDF.

## Aluno

- **Juan Pablo Lima Guimarães** — Informática 2

## Tecnologias Utilizadas

- **PHP:** Linguagem principal do projeto.
- **Laravel:** Framework utilizado no desenvolvimento do back-end.
- **JavaScript:** Desenvolvimento de funcionalidades interativas.
- **HTML5:** Estruturação das páginas.
- **CSS3:** Estilização e responsividade.
- **Blade:** Template engine do Laravel.
- **Node.js e npm:** Gerenciamento de dependências e compilação dos recursos front-end.
- **SQLite / MySQL:** Sistemas de gerenciamento de banco de dados.
- **Composer:** Gerenciamento de dependências PHP.

## Pré-requisitos

Antes de instalar o projeto, é necessário possuir:

- PHP 8.3 ou superior.
- Composer.
- Node.js e npm.
- SQLite ou MySQL.
- Git.
- Servidor Apache, XAMPP ou servidor de desenvolvimento do Laravel.

Também é necessário que as extensões PHP exigidas pelo Laravel e pelo banco de dados escolhido estejam habilitadas.

## Instalação

### 1. Clone o repositório

```bash
git clone https://github.com/jplima-dev/agenda-pro.git
cd agenda-pro
```

### 2. Instale as dependências

Dependências PHP:

```bash
composer install
```

Dependências JavaScript:

```bash
npm install
```

### 3. Configure o ambiente

Crie o arquivo `.env` a partir do arquivo de exemplo:

```bash
cp .env.example .env
```

### 4. Gere a chave da aplicação

```bash
php artisan key:generate
```

### 5. Configure o banco de dados

Edite o arquivo `.env` conforme o banco de dados escolhido.

**Para utilizar SQLite:**

```env
DB_CONNECTION=sqlite
```

Crie o arquivo do banco de dados:

```bash
touch database/database.sqlite
```

**Para utilizar MySQL:**

Configure as variáveis de conexão no `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agenda_pro
DB_USERNAME=root
DB_PASSWORD=
```

Certifique-se de que o banco de dados `agenda_pro` já exista no MySQL.

### 6. Execute as migrações e crie o administrador

```bash
php artisan migrate --seed
```

Esse comando cria as tabelas necessárias e executa os seeders responsáveis pela inserção dos dados iniciais, incluindo o administrador.

### 7. Configure o armazenamento de arquivos

Crie o link simbólico para disponibilizar os arquivos armazenados:

```bash
php artisan storage:link
```

### 8. Compile os arquivos front-end

```bash
npm run build
```

## Executando o Projeto

Para iniciar o servidor de desenvolvimento do Laravel:

```bash
php artisan serve
```

Acesse a aplicação pelo navegador:

```text
http://127.0.0.1:8000
```

## Login do Administrador

O projeto disponibiliza uma conta administrativa padrão para acesso inicial.

| Campo | Credencial |
|---|---|
| E-mail | admin@admin.com |
| Senha | admin123 |

**Observação:** Essas credenciais são destinadas exclusivamente à demonstração e aos testes do projeto. Em ambientes de produção, recomenda-se alterá-las.

## Usando XAMPP

Caso prefira executar o projeto utilizando XAMPP:

1. Coloque a pasta do projeto em:

```text
xampp/htdocs/agenda-pro
```

2. Configure o Apache para apontar para a pasta `public` do Laravel:

```text
xampp/htdocs/agenda-pro/public
```

3. Certifique-se de que o XAMPP esteja utilizando PHP 8.3 ou superior e que as extensões necessárias estejam habilitadas.

4. Inicie o Apache e o serviço de banco de dados escolhido.

5. Acesse:

```text
http://localhost/agenda-pro
```

## Funcionalidades

- Cadastro de usuários.
- Autenticação e login.
- Controle de usuários ativos e inativos.
- Cadastro de contatos.
- Edição de contatos.
- Exclusão de contatos.
- Upload de fotos.
- Busca por nome, e-mail ou telefone.
- Dashboard com estatísticas.
- Exportação da agenda em PDF.
- Notificações Toast.
- Página de perfil.
- Layout responsivo.

## Executando os Testes

Para executar a suíte de testes automatizados do Laravel:

```bash
php artisan test
```

## Ambiente de Desenvolvimento

Durante o desenvolvimento, podem ser utilizados dois terminais simultaneamente.

**Terminal 1 — Servidor Laravel:**

```bash
php artisan serve
```

**Terminal 2 — Vite:**

```bash
npm run dev
```

O Vite permite compilar e atualizar os recursos front-end durante o desenvolvimento.

---

**Repositório:** [jplima-dev/agenda-pro](https://github.com/jplima-dev/agenda-pro)
