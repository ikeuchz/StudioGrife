const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
    }
  });
}, {
  threshold: 0.14
});

document.querySelectorAll('.reveal').forEach((element) => {
  observer.observe(element);
});

const menuToggle = document.querySelector('.menu-toggle');

if (menuToggle) {
  menuToggle.addEventListener('click', (event) => {
    const links = document.querySelector('.nav-links');

    if (!links) return;

    const open = links.classList.toggle('open');
    event.currentTarget.setAttribute('aria-expanded', String(open));
  });
}

const btnAgendar = document.querySelector('#btnAgendar');

if (btnAgendar) {
  btnAgendar.addEventListener('click', (event) => {
    event.preventDefault();

    const usuarioCadastrado = localStorage.getItem('usuarioCadastrado');
    const usuarioLogado = localStorage.getItem('usuarioLogado');

    if (!usuarioCadastrado) {
      localStorage.setItem('mensagemCadastro', 'Você precisa se cadastrar antes de agendar um horário.');
      window.location.href = 'cadastro.html';
      return;
    }

    if (!usuarioLogado) {
      localStorage.setItem('mensagemLogin', 'Você precisa estar logado para agendar um horário.');
      window.location.href = 'login.html';
      return;
    }

    window.location.href = 'agendar.html';
  });
}