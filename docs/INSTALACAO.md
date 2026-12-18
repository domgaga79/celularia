# Instalação do Celularia Express

## 1. Banco de dados

Crie um banco, por exemplo:

```sql
CREATE DATABASE bacuridi_celularia DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Depois importe `database.sql`.

## 2. Configuração

Edite:

```text
config/config.php
```

Ajuste:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bacuridi_celularia');
define('DB_USER', 'usuario');
define('DB_PASS', 'senha');
```

Se o sistema estiver em subpasta e os links ficarem incorretos, configure:

```php
define('APP_URL', 'https://seudominio.com/celularia/public');
```

## 3. Acesso

Abra no navegador:

```text
https://seudominio.com/celularia/public/login.php
```

Usuário inicial:

```text
admin@celularia.test
123456
```

## 4. Segurança após instalar

- Troque a senha do administrador.
- Remova ou altere usuários de teste.
- Ajuste o nome da empresa em Configurações.
- Evite deixar `config/config.php` exposto fora da estrutura do sistema.
