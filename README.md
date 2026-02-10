# 🔐 Sistema de Autenticação em PHP com JWT (MVC)

Este projeto é um sistema de autenticação de usuários desenvolvido em PHP puro, utilizando arquitetura MVC, injeção de dependência, roteamento próprio, JWT (JSON Web Token) para autenticação e PDO para acesso ao banco de dados.
O objetivo do projeto é estudo e prática de arquitetura backend, segurança, organização de código e boas práticas em PHP moderno.

---

## 🚀 Funcionalidades

✅ Cadastro de usuários

✅ Login com verificação de senha (password_hash / password_verify)

✅ Autenticação via JWT

✅ Proteção de rotas

✅ Flash messages via sessão

✅ CRUD básico de usuários

✅ Router próprio com suporte a:

- GET

- POST

- PUT (via method override)

- DELETE (via method override)

✅ Injeção de dependência manual

✅ Estrutura MVC bem definida

✅ .env para variáveis sensíveis

✅ PSR-4 via Composer

---

## 🧠 Arquitetura do Projeto

### O projeto segue o padrão MVC (Model–View–Controller)

```bash
App/
├── controllers/   # Controllers da aplicação
├── core/          # Núcleo do framework (Router, Auth, DB, etc.)
├── models/        # Models (acesso a dados)
├── routes/        # Definição das rotas
├── views/         # Views (HTML + PHP)
assets/            # CSS/JS
vendor/            # Dependências (Composer)
index.php          # Front Controller
```

---

## 🔧 Tecnologias Utilizadas

- PHP 8+

- Composer

- PDO

- JWT (firebase/php-jwt)

- Apache (.htaccess)

- HTML + CSS (custom)

---

## ⚙️ Requisitos

- PHP 8.0 ou superior

- Apache com mod_rewrite habilitado

- Composer

- MySQL ou MariaDB

---

## 📦 Instalação

### 1. Clone o repositório

   ```git
   git clone https://github.com/seu-usuario/seu-repositorio.git
   ```

### 2. Instale as dependências

   ```bash
   composer install
   ```

### 3. Configure o ambiente

Crie um arquivo .env baseado no exemplo:

```bash
cp .env.example .env
```

Configure suas variáveis:

```bash
JWT_KEY=sua_chave_secreta
host=localhost
dbName=nome_do_banco
user=usuario
pass=senha
charset=utfmb4
```

---

## 🗄️ Banco de Dados

### Exemplo de tabela users

```SQL
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🛣️ Rotas

### As rotas estão definidas em

``` bash
App/routes/web.php
```

### Exemplo

```php
$router->get('user/login', 'AuthController@login');
$router->post('user/create', 'AuthController@create');
$router->delete('user/delete/{id}', 'UserController@delete');
```

### O Router suporta rotas dinâmicas e method override

```php
<form method="POST">
    <input type="hidden" name="_method" value="DELETE">
</form>
```

---

## 🔐 Autenticação e Segurança

### Hash de senha

```php
password_hash($senha, PASSWORD_DEFAULT);
password_verify($senha, $hash);
```

### JWT

- O token armazena apenas dados não sensíveis (ex: id, email)

- O payload é visível, mas a assinatura garante integridade

- A segurança está no JWT_SECRET

---

## 🧩 Injeção de Dependência

### As dependências são resolvidas manualmente no `Router`

```php
new AuthController(
    new Validator,
    new User
);
```

### Isso evita

- new espalhado pelo código

- forte acoplamento

- dificuldade de manutenção

---

## 🎨 Interface

### O CSS está localizado em

```bash
assets/style.css
```

### O layout segue um padrão

- clean

- responsivo

- foco em usabilidade

- feedback visual (hover, mensagens de erro)

---

## 📌 Pontos de Aprendizado

### Este projeto demonstra domínio em

- Arquitetura MVC

- Separação de responsabilidades

- Segurança em autenticação

- JWT

- Router próprio

- PHP moderno

- Organização de código para projetos reais

---

## 🧪 Melhorias Futuras

- Middleware de autenticação

- Refresh token

- CSRF protection

- Paginação

- Testes automatizados

- Service Container (DI Container real)

---

## Contato / Autor

Meu email é (`leonardoalvesaraujo@hotmail.com`)

---

## Licença

Este projeto é de uso livre para fins de aprendizado, testes e extensão.
Você pode modificá-lo e utilizá-lo como base para outros projetos.
