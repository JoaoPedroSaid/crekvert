# CrekVert

Conversor web gratuito de medidas, desenvolvido em PHP, HTML, CSS e JavaScript. Reúne 12 categorias de conversões, incluindo moedas com cotações da AwesomeAPI. Visitantes podem converter sem cadastro; usuários autenticados podem salvar e consultar seus resultados.

## Requisitos

- XAMPP ou Apache 2.4 com PHP 8.1 ou superior.
- MySQL 8 ou MariaDB compatível com InnoDB (incluído no XAMPP).
- Extensões PHP PDO e pdo_mysql; cURL recomendado para a API de moedas.
- Internet para cotações.

## Instalação

1. Coloque o projeto em `htdocs/crekvert`.
2. Inicie Apache e MySQL.
3. Importe `database/schema.sql` no phpMyAdmin, inclusive se já importou a versão anterior.
4. Copie `config/.env.example` para `config/.env` e ajuste usuário, senha, host e porta do banco. Nunca publique este arquivo.
5. Abra <http://localhost/crekvert/public/>.
6. Verifique a conexão: `php database/testar.php` (use o executável PHP do XAMPP).

**Windows:** `C:\xampp\php\php.exe database/testar.php`.

**Linux:** `/opt/lampp/bin/php database/testar.php`.

A atualização preserva usuários e não apaga tabelas legadas de planos/pagamentos. Se existirem, não serão usadas. Consulte `docs/banco-e-cambio.md` para a limpeza opcional.

## Funcionalidades

- Conversões de temperatura, energia, pressão, tempo, velocidade, comprimento, massa, volume, área, ângulo, armazenamento digital e moeda.
- Cadastro, login, logout, edição de dados e exclusão da conta.
- Histórico privado com salvamento manual e remoção.
- API interna de conversões e integração externa de câmbio.

## Arquitetura

- `public/`: interface e endpoints acessíveis via navegador.
- `src/`: regras de negócio, autenticação e acesso ao histórico.
- `config/`: configurações e conexão PDO.
- `includes/`: componentes PHP compartilhados.
- `database/`: script SQL e teste de conexão/CRUD.
- `docs/`: documentação técnica e DER.

## Segurança

Senhas com password_hash/password_verify; sessões com cookie HttpOnly e SameSite; token CSRF nas operações POST; parâmetros PDO; validação no servidor; escape de HTML; histórico filtrado pelo usuário da sessão. Em produção, use HTTPS, DocumentRoot em public/, conta MySQL de privilégio mínimo e desative display_errors. Verifique se config/, database/ e .git não estão acessíveis via HTTP.

## Aplicação complementar

A versão Android com Capacitor é uma etapa posterior. O APK precisa acessar o servidor PHP através de endereço alcançável pelo celular; localhost no Android não aponta para o computador. A aprovação do professor e a implantação mobile ainda são pendentes.

Detalhes: [Banco e câmbio](docs/banco-e-cambio.md) e [documentação técnica](docs/tecnica.md).
