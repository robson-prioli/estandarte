
document.addEventListener('click', (e) => {
  if (!e.target.closest('a')) return;
  try {
    sessionStorage.setItem('clique', JSON.stringify([e.clientX, e.clientY]));
  } catch {}
});

function aplicarOrigem() {
  try {
    const clique = JSON.parse(sessionStorage.getItem('clique'));
    sessionStorage.removeItem('clique');
    if (!clique) return;
    document.documentElement.style.setProperty('--x', clique[0] + 'px');
    document.documentElement.style.setProperty('--y', clique[1] + 'px');
  } catch {}
}
aplicarOrigem();

// Se a foto não carregar, remove o <img> e a inicial do nome aparece no lugar.
document.querySelectorAll('.moldura img').forEach((img) => {
  if (img.complete && !img.naturalWidth) img.remove();
  else img.addEventListener('error', () => img.remove());
});



const busca = document.querySelector('#q');

if (busca) {
  const itens = document.querySelectorAll('.retratos li, .nomes li');
  const aviso = document.querySelector('#sem-resultado');

  function filtrar() {
    const tipo = document.querySelector('input[name="tipo"]:checked').value;
    const nome = busca.value.trim().toLowerCase();
    let visiveis = 0;

    itens.forEach((li) => {
      const tipoOk = tipo === '' || li.dataset.type === tipo;
      const nomeOk = li.dataset.name.includes(nome);
      li.hidden = !(tipoOk && nomeOk);
      if (!li.hidden) visiveis++;
    });

    aviso.hidden = visiveis > 0;
  }

  busca.addEventListener('input', filtrar);
  document.querySelectorAll('input[name="tipo"]').forEach((i) => i.addEventListener('change', filtrar));
  busca.form.addEventListener('submit', (e) => {
    e.preventDefault();
    filtrar();
  });
}