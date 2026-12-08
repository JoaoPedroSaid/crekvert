// Validação de formulários no navegador (a validação de verdade também será feita no servidor).
(() => {
  const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  function validarCampo(input) {
    const valor = input.type === 'password' ? input.value : input.value.trim();
    let erro = '';

    if (input.required && !valor) erro = 'Preencha este campo.';
    else if (input.type === 'email' && !EMAIL.test(valor)) erro = 'Digite um e-mail válido.';
    else if (valor && input.minLength > 0 && valor.length < input.minLength) erro = `Use pelo menos ${input.minLength} caracteres.`;
    else if (input.dataset.igual) {
      const outro = document.querySelector(input.dataset.igual);
      if (outro && input.value !== outro.value) erro = 'As senhas não coincidem.';
    }

    const campo = input.closest('.campo');
    campo.classList.toggle('campo--erro', Boolean(erro));
    campo.querySelector('.campo__erro').textContent = erro;
    return !erro;
  }

  document.querySelectorAll('form[data-validar]').forEach(form => {
    const inputs = [...form.querySelectorAll('.campo__input')];
    inputs.forEach(i => i.addEventListener('blur', () => validarCampo(i)));

    form.addEventListener('submit', evento => {
      const ok = inputs.map(validarCampo).every(Boolean);
      if (!ok) evento.preventDefault();
    });
  });
})();
