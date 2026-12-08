# CrekVert — banco de dados e câmbio

## Atualização da etapa anterior

Importe novamente database/schema.sql. A instalação usa CREATE IF NOT EXISTS e atualiza a lista de categorias sem apagar os usuários ou históricos já gravados.

As tabelas planos e pagamentos da versão anterior, caso já tenham sido importadas, ficam sem uso. Para remover **somente se estiverem vazias e após backup**, selecione o banco crekvert no phpMyAdmin, confira os dados das duas tabelas e execute:

```sql
DROP TABLE IF EXISTS pagamentos;
DROP TABLE IF EXISTS planos;
```

Não execute essa limpeza se houver pagamentos ou registros que queira preservar. O sistema novo não depende dessas tabelas.

O preço, o Pix e a assinatura foram retirados do escopo. O histórico é o motivo de existir uma conta.

## DER

```mermaid
erDiagram
    USUARIOS ||--o{ HISTORICO_CONVERSOES : salva
    CATEGORIAS ||--o{ HISTORICO_CONVERSOES : classifica
    USUARIOS {
        int id PK
        varchar username UK
        varchar email UK
        varchar senha_hash
        datetime criado_em
    }
    CATEGORIAS {
        varchar slug PK
        varchar nome
    }
    HISTORICO_CONVERSOES {
        bigint id PK
        int usuario_id FK
        varchar categoria_slug FK
        varchar unidade_origem
        varchar unidade_destino
        double valor
        double resultado
        datetime criado_em
    }
```

Cada registro pertence a um usuário e a uma categoria. A categoria usa o identificador natural do catálogo como chave primária. Os nomes de unidades são definidos em src/catalogo.php, evitando duplicar textos no histórico. Para novas categorias, mantenha os slugs do catálogo e do SQL sincronizados. A exclusão da conta apaga os históricos vinculados (ON DELETE CASCADE). As categorias não podem ser excluídas enquanto tiverem registros vinculados.

## Configuração

Copie config/.env.example para config/.env e configure o acesso. O root sem senha é somente o padrão local de algumas instalações XAMPP. Ajuste sua senha se necessário. Execute database/testar.php pelo PHP CLI para testar a conexão, tabelas e CRUD sem deixar registros permanentes (os contadores AUTO_INCREMENT podem avançar).

Os arquivos .htaccess pressupõem Apache 2.4 e AllowOverride All. Confira se public/ abre normalmente e se config/.env, database/schema.sql e .git/config retornam 403/404. Em servidor publicado, prefira DocumentRoot em public/ e HTTPS.

## AwesomeAPI

- Moedas: BRL, USD, EUR, GBP e JPY.
- Cotação de referência de compra (bid), sem tarifas de instituições.
- Fórmula: valor × taxa em BRL da moeda origem ÷ taxa em BRL da moeda destino.
- Cache privado por 60 segundos em config/cache/cotacoes.json. Não inventa cotações quando o serviço falha.
- Chave opcional AWESOME_API_KEY no .env se o acesso público estiver limitado.
- Documentação oficial: https://docs.awesomeapi.com.br/api-de-moedas e https://docs.awesomeapi.com.br/instrucoes-api-key.
- Mantenha a validação TLS habilitada, configurando certificados CA do PHP caso necessário.
- O histórico de moeda guarda o resultado calculado no momento do salvamento, sem recalcular durante a consulta.
