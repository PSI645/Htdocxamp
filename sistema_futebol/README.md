# Sistema de Gestão de Futebol — PHP + PDO

Sistema web completo para gestão de dados de futebol, desenvolvido em PHP com PDO e MySQL.

---

## Requisitos

| Componente | Versão mínima |
|------------|---------------|
| PHP        | 7.4 ou superior |
| MySQL      | 5.7 ou superior (ou MariaDB 10.3+) |
| Servidor   | Apache ou Nginx com mod_rewrite |

---

## Estrutura de Pastas

```
sistema_futebol/
├── assets/
│   ├── css/
│   │   ├── style.css          ← Estilos principais
│   │   └── responsive.css     ← Responsividade
│   ├── js/
│   │   └── main.js            ← JavaScript auxiliar
│   └── img/
│       └── sem-foto.png       ← Imagem placeholder
├── config/
│   ├── database.php           ← Constantes de conexão
│   └── conexao.php            ← Classe PDO (Singleton)
├── includes/
│   ├── funcoes.php            ← Funções auxiliares
│   ├── header.php             ← Cabeçalho HTML
│   └── footer.php             ← Rodapé HTML
├── modules/
│   ├── jogadores/             ← CRUD de Jogadores
│   ├── tecnicos/              ← CRUD de Técnicos
│   ├── uniformes/             ← CRUD de Uniformes
│   ├── competicoes/           ← CRUD de Competições
│   ├── posicoes/              ← CRUD de Posições
│   ├── paises/                ← CRUD de Países
│   ├── estados/               ← CRUD de Estados
│   └── cidades/               ← CRUD de Cidades
├── sql/
│   └── bdFutebol1603.sql      ← Script SQL completo
├── uploads/                   ← Imagens enviadas pelo sistema
└── index.php                  ← Painel principal (Dashboard)
```

---

## Instalação

### 1. Banco de Dados

Importe o arquivo SQL no seu servidor MySQL:

```bash
mysql -u root -p < sql/bdFutebol1603.sql
```

Ou via phpMyAdmin: importe o arquivo `sql/bdFutebol1603.sql`.

### 2. Configuração

Edite o arquivo `config/database.php` com suas credenciais:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bdFutebol1603');
define('DB_USER', 'root');       // ← seu usuário MySQL
define('DB_PASS', '');           // ← sua senha MySQL
define('BASE_URL', 'http://localhost/sistema_futebol/');
```

### 3. Servidor Web

Copie a pasta `sistema_futebol/` para o diretório raiz do seu servidor:

- **XAMPP:** `C:\xampp\htdocs\sistema_futebol\`
- **WAMP:** `C:\wamp64\www\sistema_futebol\`
- **Linux:** `/var/www/html/sistema_futebol/`

### 4. Permissões

Certifique-se de que a pasta `uploads/` tem permissão de escrita:

```bash
chmod 755 uploads/
```

### 5. Acesso

Abra o navegador e acesse:

```
http://localhost/sistema_futebol/
```

---

## Módulos Disponíveis

| Módulo       | Descrição                                      |
|--------------|------------------------------------------------|
| Jogadores    | Cadastro completo com posição e cidade natal   |
| Técnicos     | Cadastro de treinadores com foto e datas       |
| Uniformes    | Gestão de uniformes por tipo (camisa/calção/meião) |
| Competições  | Cadastro de torneios nacionais e internacionais |
| Posições     | Posições de jogo (Goleiro, Zagueiro, etc.)     |
| Países       | Cadastro de países                             |
| Estados      | Estados vinculados a países                    |
| Cidades      | Cidades vinculadas a estados                   |

---

## Funcionalidades

- CRUD completo (Criar, Listar, Editar, Excluir) para todas as tabelas
- Upload de imagens (JPG, PNG, GIF, WEBP — máximo 5MB)
- Validação de formulários no servidor
- Mensagens de feedback (sucesso/erro) com auto-ocultação
- Proteção contra SQL Injection via PDO com prepared statements
- Sanitização de saída com `htmlspecialchars`
- Layout responsivo (desktop, tablet e mobile)
- Dashboard com contadores de registros por tabela
- Confirmação de exclusão via JavaScript

---

## Tecnologias

- **PHP 7.4+** com PDO (MySQL)
- **HTML5** semântico
- **CSS3** com variáveis customizadas e Flexbox/Grid
- **JavaScript** puro (sem dependências externas)
- **MySQL** com chaves estrangeiras e integridade referencial

---

## Observações

- O sistema não utiliza frameworks externos (sem Bootstrap, sem jQuery)
- Todas as queries utilizam **prepared statements** para segurança
- A conexão PDO é implementada como **Singleton** para eficiência
- As imagens são armazenadas na pasta `uploads/` com nomes únicos gerados automaticamente
