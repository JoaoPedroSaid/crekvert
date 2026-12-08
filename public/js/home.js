(() => {
  const wrapper = document.getElementById('grade-wrapper');
  const grade = document.getElementById('grade');
  const cards = [...grade.querySelectorAll('.card-ferramenta')];
  const filtros = [...document.querySelectorAll('.filtro')];
  const btnVerMais = document.getElementById('btn-ver-mais-ferramentas');

  let filtroAtual = 'todas';
  let expandido = new URLSearchParams(location.search).get('ver') === 'todas';

  const colunas = () => (window.matchMedia('(max-width: 640px)').matches ? 2 : 3);

  function atualizar() {
    const cols = colunas();
    const limite = cols * 3;

    const visiveis = cards.filter(
      c => filtroAtual === 'todas' || c.dataset.grupo === filtroAtual
    );

    cards.forEach(c => {
      c.hidden = true;
      c.classList.remove('col-meio');
    });

    visiveis.forEach((c, i) => {
      c.hidden = !expandido && i >= limite;

      c.classList.toggle(
        'col-meio',
        cols === 3 && i % 3 === 1
      );
    });

    const temMais = visiveis.length > limite;

    wrapper.classList.toggle('recolhido', temMais && !expandido);

    btnVerMais.hidden = !temMais;
    btnVerMais.textContent = expandido ? 'Ver menos' : 'Ver mais';
    btnVerMais.setAttribute('aria-expanded', String(expandido));
    btnVerMais.setAttribute('aria-controls', 'grade-wrapper');
  }

  // Filtros de ferramentas
  filtros.forEach(btn => btn.addEventListener('click', () => {
    filtroAtual = btn.dataset.filtro;

    filtros.forEach(b => b.classList.toggle('ativo', b === btn));

    atualizar();
  }));

  // Expandir e recolher ferramentas
  btnVerMais.addEventListener('click', () => {
    expandido = !expandido;

    atualizar();

    if (!expandido) {
      btnVerMais.scrollIntoView({
        behavior: 'smooth',
        block: 'nearest'
      });
    }
  });

  // Menu "Ferramentas"
  document.querySelectorAll('[data-nav-ferramentas]').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();

      expandido = true;

      atualizar();

      document.getElementById('ferramentas').scrollIntoView({
        behavior: 'smooth'
      });
    });
  });

  // Expandir e recolher o texto sobre o projeto
  const btnSobre = document.getElementById('btn-sobre');
  const extra = document.getElementById('sobre-extra');

  btnSobre.addEventListener('click', () => {
    const aberto = extra.classList.toggle('aberto');

    btnSobre.textContent = aberto ? 'Ver menos' : 'Ver mais';
    btnSobre.setAttribute('aria-expanded', aberto);
  });

  // Atualizar layout responsivo
  window.matchMedia('(max-width: 640px)')
    .addEventListener('change', atualizar);

  atualizar();
})();