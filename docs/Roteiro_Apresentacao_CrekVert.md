# TCC — Roteiro de apresentação final

## CrekVert | Conversor de medidas Web e Android

**Integrante:** João Pedro Barreto Dias  
**Curso:** Técnico em Desenvolvimento de Sistemas — Proz Educação  
**Turma:** 251BTTDS | **Professor:** Luciano Rocha  
**Site:** [crekvert.alwaysdata.net](https://crekvert.alwaysdata.net/) | **Código:** [GitHub](https://github.com/JoaoPedroSaid/crekvert)

---

## 1. Apresentação do projeto

- **Sistema:** CrekVert, uma plataforma gratuita de conversão de medidas.
- **Problema:** a necessidade de consultar diferentes ferramentas ou realizar cálculos manualmente para converter unidades no cotidiano.
- **Objetivo:** centralizar conversões em uma interface simples, responsiva e acessível pelo navegador e pelo Android.
- **Público-alvo:** estudantes, profissionais e pessoas que precisam converter medidas no trabalho ou no dia a dia.

## 2. Solução desenvolvida

O CrekVert reúne 12 categorias de conversão: temperatura, comprimento, massa, volume, área, energia, pressão, tempo, velocidade, ângulo, armazenamento digital e moedas.

- Conversões gratuitas, sem necessidade de cadastro.
- Conta opcional para salvar e consultar o histórico pessoal.
- Cadastro, login, alteração de dados e exclusão de conta.
- Conversão de moedas por meio de uma API externa, com cache para reduzir a dependência de consultas em tempo real.
- Interface responsiva e versão Android conectada ao mesmo sistema web.

**Benefício:** praticidade, centralização das ferramentas e possibilidade de recuperar conversões anteriores.

---

## 3. Tecnologias utilizadas

### 3.1. Front-end — interface e interação

| Tecnologia | Função no CrekVert |
|---|---|
| **HTML5** | Estrutura semântica das páginas, formulários e elementos de navegação. |
| **CSS3** | Identidade visual, componentes reutilizáveis, animações e responsividade com media queries. |
| **JavaScript** | Filtros, menu mobile, validação de formulários, requisições assíncronas e atualização dos resultados sem recarregar toda a página. |

O JavaScript utiliza a **Fetch API** para enviar dados ao back-end e interpretar respostas em **JSON**. A validação no navegador melhora a experiência, mas não substitui a validação no servidor.

### 3.2. Back-end — processamento e regras de negócio

O sistema utiliza **PHP puro (8.1 ou superior)**, sem frameworks adicionais, para manter a implementação simples e facilitar a manutenção.

O PHP é responsável por:

- Receber e validar os dados enviados pela interface.
- Executar os cálculos de conversão e consultar as cotações quando necessário.
- Autenticar usuários e gerenciar sessões.
- Processar as operações de cadastro, consulta, alteração e exclusão.
- Comunicar-se com o banco de dados por meio do **PDO** (*PHP Data Objects*).
- Retornar resultados e mensagens de erro aos clientes.

**API interna:** os endpoints PHP disponibilizam funcionalidades para o JavaScript. A API de conversão recebe parâmetros e retorna o resultado em JSON. A API de histórico permite salvar conversões de usuários autenticados.

**API externa:** a AwesomeAPI fornece cotações de moedas. O PHP realiza a consulta HTTPS, utilizando cURL ou streams HTTPS, e trata os dados antes de retornar o resultado ao usuário.

### 3.3. Banco de dados — persistência

Utilizamos **MySQL/MariaDB**, um banco relacional, com tabelas InnoDB e relacionamentos por chaves estrangeiras.

- O SQL define tabelas, restrições e operações sobre os registros.
- O PDO é a interface de acesso utilizada pelo PHP; consultas parametrizadas ajudam a prevenir SQL Injection.
- O phpMyAdmin facilita a administração e a visualização dos registros.

### 3.4. Aplicação Android

| Tecnologia | Finalidade |
|---|---|
| **Capacitor 8** | Empacotar a interface web em uma aplicação Android. |
| **WebView** | Exibir o site hospedado dentro do aplicativo. |
| **Node.js / npm** | Ambiente e gerenciamento das dependências do Capacitor durante o desenvolvimento. |
| **Android Studio / Android SDK / Gradle** | Configuração, compilação e geração do APK. |

O APK carrega o site via HTTPS. Ele não contém um servidor PHP nem um banco MySQL próprio: utiliza o mesmo back-end da versão web. Essa abordagem foi escolhida para reaproveitar a interface e evitar duplicar regras de negócio.

### 3.5. Ambiente, hospedagem e ferramentas

| Ferramenta | Utilização |
|---|---|
| VS Code | Edição e organização do código. |
| XAMPP / Apache | Execução local do PHP e ambiente de desenvolvimento. |
| alwaysdata | Hospedagem pública do sistema PHP e do banco relacional, com HTTPS. |
| Git / GitHub | Controle de versão, armazenamento do código e atualização da hospedagem. |
| SSH | Acesso remoto ao servidor para configuração e publicação. |

**Ponto-chave para a fala:** cada tecnologia tem uma responsabilidade específica. O navegador exibe e interage, o PHP processa, o banco persiste, e o Capacitor permite acessar o mesmo sistema no Android.

---

## 4. Estrutura técnica

### 4.1. Arquitetura do sistema

O CrekVert segue uma arquitetura cliente-servidor, com separação de responsabilidades entre apresentação, regras de negócio e persistência. Não depende de dois back-ends distintos para web e Android.

```mermaid
flowchart TB
    W[Cliente web: navegador]
    A[Cliente Android: Capacitor / WebView]
    P[Servidor Apache / PHP - alwaysdata]
    I[Interface HTML, CSS e JS]
    E[Endpoints PHP / JSON]
    S[Regras de negócio e autenticação]
    D[(MySQL / MariaDB)]
    C[(Cache JSON privado)]
    X[AwesomeAPI]
    W <-->|HTTPS| P
    A <-->|HTTPS| P
    P --> I
    P --> E
    E --> S
    S -->|PDO / SQL| D
    S --> C
    S -->|HTTPS, sob demanda| X
```

**Como explicar o diagrama:**

1. O usuário acessa o sistema pelo navegador ou pelo aplicativo Android.
2. Ambos se comunicam com o servidor hospedado na alwaysdata por HTTPS.
3. A interface apresenta os formulários e o JavaScript envia as solicitações aos endpoints PHP.
4. O servidor valida os dados e executa a regra de negócio correspondente.
5. Quando necessário, acessa o banco pelo PDO ou consulta as taxas de câmbio.
6. O resultado retorna ao cliente, que atualiza a interface.

**Vantagem:** as regras de negócio ficam centralizadas. Uma alteração no servidor beneficia os dois clientes, sem exigir a recompilação do APK para mudanças exclusivamente web.

### 4.2. Integração entre os componentes — exemplo de conversão

```mermaid
sequenceDiagram
    actor U as Usuário
    participant J as JavaScript
    participant P as API PHP
    participant C as Conversor.php
    U->>J: Informa 100 °C e seleciona °F
    J->>P: GET api/converter.php
    P->>P: Valida categoria, unidades e valor
    P->>C: Executa regra de conversão
    C-->>P: 212
    P-->>J: JSON com resultado
    J-->>U: Exibe 212 °F
```

A conversão de temperatura é calculada no back-end, utilizando a fórmula correspondente (`F = C × 9/5 + 32`). Para medidas convencionais, não é necessário consultar a AwesomeAPI nem gravar dados no banco.

Exemplo de requisição:

```http
GET /api/converter.php?categoria=temperatura&de=c&para=f&valor=100
```

Exemplo de resposta:

```json
{"resultado": 212, "cotacao": null}
```

Ao salvar uma conversão, o fluxo muda: o JavaScript envia um POST para `api/historico.php`; o PHP identifica o usuário pela sessão, verifica o token CSRF, recalcula o resultado e grava o registro no banco. Assim, o cliente não determina arbitrariamente o resultado armazenado nem o dono do histórico.

### 4.3. Banco de dados — DER

O banco possui três tabelas relacionadas. O histórico é a entidade que conecta os usuários às categorias de conversão.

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

| Tabela | Responsabilidade |
|---|---|
| `usuarios` | Armazena identificação, nome de usuário, e-mail, hash da senha e data de criação. |
| `categorias` | Identifica as categorias de conversão por um `slug` único, como `temperatura`. |
| `historico_conversoes` | Registra o usuário, a categoria, as unidades, o valor original, o resultado e a data. |

**Relacionamentos e integridade:**

- **Usuários → histórico (1:N):** um usuário pode ter zero ou várias conversões salvas; cada registro pertence a exatamente um usuário.
- **Categorias → histórico (1:N):** uma categoria pode estar associada a vários registros; cada conversão salva pertence a uma categoria.
- **PK:** chave primária, identifica unicamente um registro.
- **FK:** chave estrangeira, vincula registros de tabelas diferentes e mantém a integridade referencial.
- **UK:** restrição de unicidade, impede a duplicação de nome de usuário e e-mail.
- **ON DELETE CASCADE:** ao excluir uma conta, seus registros de histórico também são removidos.

A separação das tabelas evita repetir informações cadastrais e nomes de categorias em cada conversão. Os vínculos são mantidos por identificadores. As unidades disponíveis são definidas no catálogo PHP. O histórico preserva o resultado calculado no salvamento, sem recalcular cotações antigas na consulta.

#### CRUD — operações demonstráveis

| Operação | SQL | Exemplo no sistema |
|---|---|---|
| Create | `INSERT` | Criar conta ou salvar conversão. |
| Read | `SELECT` | Consultar perfil ou histórico. |
| Update | `UPDATE` | Alterar nome, e-mail ou senha. |
| Delete | `DELETE` | Excluir conta ou registro do histórico. |

### 4.4. API de moedas e Cache-Aside

As conversões monetárias são diferentes das conversões de medidas fixas: as taxas variam e dependem de um fornecedor externo.

A AwesomeAPI fornece as taxas de USD, EUR, GBP e JPY em relação ao BRL. O sistema utiliza o real como referência para calcular inclusive conversões entre duas moedas estrangeiras:

**Resultado = valor × taxa da moeda de origem em BRL ÷ taxa da moeda de destino em BRL.**

O problema de consultar a API em toda requisição é a latência, o limite de chamadas e a possibilidade de indisponibilidade. Para reduzir esses impactos, foi implementado o padrão **Cache-Aside**, combinado com **Stale-if-Error**.

```mermaid
flowchart TD
    A[Solicitar cotação] --> B{Cache válido?}
    B -->|Sim: até 5 min| C[Usar taxas armazenadas]
    B -->|Não| D[Consultar AwesomeAPI sob demanda]
    D --> E{Resposta válida?}
    E -->|Sim| F[Atualizar cache e retornar taxas]
    E -->|Não| G{Última consulta válida há até 24 h?}
    G -->|Sim| H[Usar cache antigo com aviso]
    G -->|Não| I[Informar indisponibilidade]
```

| Conceito | Implementação |
|---|---|
| Cache-Aside | O PHP verifica o cache antes de consultar o provedor externo. |
| TTL (Time to Live) | As taxas são reutilizadas por 5 minutos antes de uma tentativa de atualização. |
| Stale-if-Error | Se a API falhar, aceita a última consulta válida de até 24 horas, com aviso de desatualização. |
| Controle de novas tentativas | Intervalo de 60 segundos após falha quando há cache aproveitável. |
| Persistência | Arquivo privado `config/cache/cotacoes.json`. |
| Concorrência | Bloqueio de arquivo e escrita atômica reduzem o risco de gravações simultâneas inconsistentes. |

A classe `Cotacoes.php` concentra essa lógica. Não foi necessário adicionar Redis ou uma tabela ao banco. A atualização ocorre sob demanda, não por tarefa agendada.

**Limitação importante:** cache não significa funcionamento offline nem disponibilidade garantida. Se nunca houve uma consulta bem-sucedida, ou se a última consulta ultrapassar 24 horas, o sistema informa indisponibilidade em vez de inventar taxas. A implementação foi publicada; a recuperação em caso de falha na alwaysdata ainda precisa ser validada.

### 4.5. Segurança e validação

| Controle | Finalidade |
|---|---|
| `password_hash()` e `password_verify()` | Armazenar e verificar senhas sem mantê-las em texto puro. |
| PDO com consultas parametrizadas | Evitar que entradas do usuário sejam interpretadas como comandos SQL. |
| Sessões PHP | Identificar o usuário autenticado e restringir as funcionalidades privadas. |
| Token CSRF | Proteger operações POST contra requisições forjadas. |
| Validação no servidor e escape HTML | Rejeitar entradas inválidas e reduzir o risco de injeção de conteúdo. |
| Senha atual | Confirmar a identidade antes de mudanças cadastrais ou exclusão da conta. |
| `.env` e raiz `public/` | Manter credenciais e arquivos internos fora da área pública e do GitHub. |
| HTTPS | Proteger os dados durante a comunicação com o servidor. |

O histórico é filtrado pelo identificador do usuário autenticado na sessão. Dessa forma, uma conta não deve conseguir consultar ou excluir os registros de outra.

### 4.6. Organização do código e GitHub

```text
crekvert/
├── config/          # Configurações, .env e conexão PDO
├── database/        # schema.sql e teste de conexão/CRUD
├── docs/            # Documentação técnica e DER
├── includes/        # Cabeçalho e rodapé compartilhados
├── src/             # Regras de negócio, catálogo, autenticação e cache
├── public/          # Raiz pública: páginas PHP, CSS, JS e imagens
│   └── api/         # Endpoints de conversão e histórico
├── mobile/          # Capacitor, configuração e projeto Android
├── .gitignore       # Exclusão de arquivos privados e gerados
└── README.md        # Apresentação e instruções de instalação
```

A organização separa interface, processamento, configurações, persistência e documentação. O arquivo `src/Conversor.php` concentra as regras de conversão; `src/catalogo.php` define categorias e unidades; `src/Cotacoes.php` gerencia as taxas e o cache.

**Publicação e controle de versão:**

```mermaid
flowchart LR
    L[Desenvolvimento local] -->|commit e push| G[GitHub]
    G -->|git pull via SSH| S[alwaysdata]
    S --> W[Site web]
    S --> A[APK Android]
```

O GitHub armazena o código-fonte, mas não executa o back-end PHP. A alwaysdata hospeda o sistema e o banco. As credenciais permanecem no `.env` privado do servidor. O APK utiliza a URL da hospedagem configurada no `capacitor.config.json`.

---

## 5. Demonstração prática

> Usar uma conta de teste e deixar o site, o aplicativo, o GitHub e o painel do banco preparados antes da apresentação.

- [ ] Mostrar a home, os filtros e realizar uma conversão de temperatura.
- [ ] Criar uma conta e fazer login (**INSERT / SELECT**).
- [ ] Salvar uma conversão e abrir o histórico (**INSERT / SELECT**).
- [ ] Alterar os dados do perfil (**UPDATE**).
- [ ] Mostrar os registros correspondentes no phpMyAdmin, sem expor credenciais.
- [ ] Abrir o APK e consultar o mesmo histórico, demonstrando a integração.
- [ ] Demonstrar a conversão de moedas, se a API estiver disponível; explicar o fallback do cache.
- [ ] Excluir um registro e, por último, a conta de teste (**DELETE**).

## 6. Experiência de desenvolvimento

**Integrante:** João Pedro Barreto Dias — desenvolvimento e integração do projeto, configuração da hospedagem e geração da aplicação Android.

Principais desafios e soluções:

- Caminhos de CSS e JavaScript: centralização da URL-base e adaptação ao ambiente de hospedagem.
- Persistência e autenticação: modelagem relacional, PDO e sessões PHP.
- Dependência da API de moedas: implementação do Cache-Aside e Stale-if-Error.
- Integração mobile: reaproveitamento do site responsivo com Capacitor.

**Aprendizados:** arquitetura cliente-servidor, SQL e CRUD, APIs, segurança web, versionamento, implantação de sistemas e geração de APK.

## 7. Conclusão

O CrekVert reúne conversões de medidas, autenticação e histórico em um sistema web publicado, com versão Android integrada ao mesmo back-end e banco de dados.

**Limitações:** necessidade de internet no APK, dependência de cotações externas quando não há cache aproveitável e necessidade de validar o fallback na hospedagem. A abordagem WebView com URL remota foi escolhida para a demonstração acadêmica; a aceitação como aplicação complementar depende da banca.

**Melhorias futuras:** conversões convencionais offline, maior autonomia da versão mobile, ampliação das unidades disponíveis e refinamento dos testes e do monitoramento das integrações.

---

**Apoio à apresentação:** [README](https://github.com/JoaoPedroSaid/crekvert) · `docs/tecnica.md` · `docs/banco-e-cambio.md` · `docs/der.svg`
