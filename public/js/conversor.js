(() => {
  const painel = document.querySelector('.painel');
  if (!painel) return;
  const categoria = painel.dataset.categoria;
  const apiUrl = painel.dataset.apiUrl;
  const valor = document.getElementById('valor');
  const de = document.getElementById('de');
  const para = document.getElementById('para');
  const resultado = document.getElementById('resultado');
  const erro = document.getElementById('erro');
  const cotacaoStatus = document.getElementById('cotacao-status');
  const salvar = document.getElementById('salvar-conversao');
  const salvarMsg = document.getElementById('salvar-msg');
  let conversaoAtual = null;
  let salvando = false;
  const formato = new Intl.NumberFormat('pt-BR', { maximumFractionDigits: 6 });

  let temporizador;
  let ultimaRequisicao = 0;
  let controlador;

  function mostrarErro(msg) {
    erro.textContent = msg;
    erro.hidden = !msg;
  }

  function mostrarCotacao(info) {
    if (!cotacaoStatus) return;
    cotacaoStatus.hidden = !info;
    cotacaoStatus.textContent = '';
    if (!info) return;
    const data = new Date(info.obtido_em * 1000).toLocaleString('pt-BR');
    cotacaoStatus.textContent = (info.desatualizada
      ? 'Atenção: serviço de câmbio indisponível. Usando cotação armazenada. '
      : '') + 'Última consulta bem-sucedida: ' + data + '.';
  }

  function invalidar() {
    clearTimeout(temporizador);
    ++ultimaRequisicao;
    controlador?.abort();
    mostrarErro('');
    mostrarCotacao(null);
    resultado.textContent = '—';
    conversaoAtual = null;
    if (salvar) salvar.disabled = true;
    if (salvarMsg) salvarMsg.textContent = '';
  }

  async function converter() {
    invalidar();
    if (valor.value.trim() === '') return;
    const id = ultimaRequisicao;
    controlador = new AbortController();
    const params = new URLSearchParams({ categoria, de: de.value, para: para.value, valor: valor.value });

    try {
      const resp = await fetch(`${apiUrl}?${params}`, { signal: controlador.signal });
      const dados = await resp.json();
      if (id !== ultimaRequisicao) return;
      if (!resp.ok) { mostrarErro(dados.erro || 'Erro ao converter.'); return; }
      if (typeof dados.resultado !== 'number' || !Number.isFinite(dados.resultado)) {
        mostrarErro('Resultado inválido.');
        return;
      }
      resultado.textContent = formato.format(dados.resultado);
      mostrarCotacao(dados.cotacao);
      conversaoAtual = { id, params };
      if (salvar) salvar.disabled = salvando;
    } catch (ex) {
      if (id !== ultimaRequisicao || ex.name === 'AbortError') return;
      mostrarErro('Não foi possível consultar o servidor. Tente novamente.');
    }
  }

  const agendar = () => {
    invalidar();
    temporizador = setTimeout(converter, 350);
  };

  valor.addEventListener('input', agendar);
  de.addEventListener('change', converter);
  para.addEventListener('change', converter);
  document.getElementById('trocar').addEventListener('click', () => {
    [de.value, para.value] = [para.value, de.value];
    converter();
  });

  salvar?.addEventListener('click', async () => {
    if (!conversaoAtual || salvando) return;
    const atual = conversaoAtual;
    salvando = true;
    salvar.disabled = true;
    salvarMsg.textContent = 'Salvando...';
    try {
      const dadosPost = new URLSearchParams(atual.params);
      dadosPost.set('csrf', salvar.dataset.csrf);
      const resp = await fetch(salvar.dataset.api, { method: 'POST', body: dadosPost });
      const dados = await resp.json();
      if (!resp.ok) {
        salvarMsg.textContent = dados.erro || 'Não foi possível salvar.';
        return;
      }
      if (conversaoAtual === atual) {
        resultado.textContent = formato.format(dados.resultado);
        mostrarCotacao(dados.cotacao);
        conversaoAtual = null; // evita duplicação por clique repetido
        salvarMsg.textContent = 'Conversão salva no histórico!';
      } else {
        salvarMsg.textContent = 'A conversão anterior foi salva no histórico.';
      }
    } catch (ex) {
      salvarMsg.textContent = 'Não foi possível confirmar o salvamento. Confira o histórico antes de tentar novamente.';
    } finally {
      salvando = false;
      salvar.disabled = !conversaoAtual;
    }
  });

  converter();
})();
