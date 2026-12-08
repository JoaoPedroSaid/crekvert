# Documentação técnica — CrekVert

## Fluxos

1. Home lista categorias do catálogo PHP; JavaScript aplica filtros e expansão.
2. Conversor chama GET api/converter.php; o PHP valida entradas e aplica as regras de negócio.
3. Em moeda, Cotacoes.php consulta a AwesomeAPI, reaproveitando cache privado por 60 segundos.
4. Cadastro e login enviam formulários POST, validam os campos e criam uma sessão autenticada.
5. Perfil consulta dados do usuário autenticado; edição e exclusão exigem senha atual e CSRF.
6. Ao clicar em Salvar conversão, o JavaScript chama POST api/historico.php. O servidor identifica o usuário pela sessão, recalcula o resultado, grava no MySQL e retorna JSON.
7. Histórico consulta registros por usuário com paginação e permite remover cada conversão por POST; a exclusão da conta apaga seu histórico.

## Endpoints internos

Base de desenvolvimento: http://localhost/crekvert/public/.

| Método | Endpoint | Campos | Resposta |
|---|---|---|---|
| GET | api/converter.php | categoria, de, para, valor | JSON {resultado} |
| POST | api/historico.php | categoria, de, para, valor, csrf | JSON {resultado, mensagem}; sessão necessária |

Exemplo: api/converter.php?categoria=temperatura&de=c&para=f&valor=100 retorna {"resultado":212}. Erros: 401 sem sessão; 403 CSRF inválido; 405 método inválido; 422 dados inválidos; 503 serviço de câmbio indisponível. Não exponha segredos no cliente.

## CRUD

- INSERT: cadastro e salvamento de conversões.
- SELECT: autenticação, perfil, histórico e junção com categorias.
- UPDATE: dados cadastrais e senha.
- DELETE: exclusão de conta e remoção de conversões.

O cadastro não armazena a senha em texto puro. A senha atual é verificada antes das mudanças de perfil. O ID de usuário não é aceito do navegador para operações privadas.

## Testes de aceitação

- Importe o SQL atualizado e execute database/testar.php.
- Crie uma conta, verifique se o perfil abre após cadastro e tente um cadastro duplicado.
- Saia e entre com senha correta; informe senha incorreta e confira o erro.
- Faça uma conversão, salve e verifique o histórico. Crie outra conta para confirmar que ela não vê registros da primeira.
- Remova um registro e verifique que saiu do histórico.
- Altere nome, e-mail e senha; confirme que as novas credenciais funcionam.
- Exclua a conta e confirme que seus registros foram apagados.
- Teste conversões sem login, entradas inválidas e falha de rede na cotação.
- Teste os layouts em celular e desktop.
- Verifique o bloqueio dos arquivos privados no Apache.

## Pendências de entrega

- Validar a instalação no XAMPP da máquina de apresentação.
- Empacotar e testar a versão Android com Capacitor após definir o endereço do servidor PHP e confirmar o requisito com o professor.
- Revisão final de conteúdo, acessibilidade e responsividade.
