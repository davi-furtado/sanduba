// Tema claro/escuro compartilhado por todas as páginas.
// Carregado no <head>: aplica o tema antes da página renderizar.

const html = document.documentElement

const temaSalvo = localStorage.getItem('tema')
const temaInicial = ['light', 'dark'].includes(temaSalvo)
  ? temaSalvo
  : window.matchMedia('(prefers-color-scheme: dark)').matches
    ? 'dark'
    : 'light'

html.setAttribute('data-bs-theme', temaInicial)

function atualizarBotao(botao) {
  const escuro = html.dataset.bsTheme === 'dark'
  const rotulo = escuro ? 'Mudar para modo claro' : 'Mudar para modo escuro'

  botao.innerHTML = `<i class="bi bi-${escuro ? 'sun-fill' : 'moon-fill'}" aria-hidden="true"></i>`
  botao.setAttribute('aria-label', rotulo)
  botao.title = rotulo
}

document.addEventListener('DOMContentLoaded', () => {
  const botao = document.getElementById('themeToggle')

  if (!botao) return

  atualizarBotao(botao)

  botao.addEventListener('click', () => {
    const novoTema = html.dataset.bsTheme === 'dark' ? 'light' : 'dark'

    html.dataset.bsTheme = novoTema
    localStorage.setItem('tema', novoTema)

    atualizarBotao(botao)
  })
})
