// Carrinho sem recarregar a página.
//
// O carrinho continua guardado na SESSÃO DO SERVIDOR (PHP). Este script só cuida
// da interface: envia os formulários com fetch, recebe o novo estado em JSON
// (carrinho_acao.php) e atualiza a tela. Sem JavaScript, os formulários
// funcionam normalmente (a página recarrega), então nada aqui é obrigatório.

const contador = document.getElementById('carrinho-contador')
const mensagens = document.getElementById('mensagens')
const total = document.getElementById('carrinho-total')

// Mostra um alerta do Bootstrap no topo da página (substitui o anterior).
function mostrarMensagem(tipo, texto) {
  if (!mensagens) return

  const alerta = document.createElement('div')
  alerta.className = `alert alert-${tipo} alert-dismissible fade show mb-0`
  alerta.setAttribute('role', 'alert')
  alerta.textContent = texto

  const fechar = document.createElement('button')
  fechar.type = 'button'
  fechar.className = 'btn-close'
  fechar.setAttribute('data-bs-dismiss', 'alert')
  fechar.setAttribute('aria-label', 'Fechar')
  alerta.append(fechar)

  mensagens.replaceChildren(alerta)
}

// Aplica na tela o estado do carrinho devolvido pelo servidor.
function atualizarTela(estado) {
  if (contador) contador.textContent = estado.quantidade

  // Só existe na página do carrinho.
  if (!total) return

  // Carrinho esvaziado: recarrega para mostrar o aviso de "vazio"
  // (a mensagem ficou guardada na sessão e aparece depois do reload).
  if (estado.vazio) {
    location.reload()
    return
  }

  total.textContent = estado.total

  document.querySelectorAll('tr[data-produto]').forEach((linha) => {
    const item = estado.itens[linha.dataset.produto]

    if (!item) {
      linha.remove() // item removido
      return
    }

    linha.querySelector('[data-subtotal]').textContent = item.subtotal
    // O servidor pode ter ajustado a quantidade (limite de 20 ou do estoque).
    linha.querySelector('[data-quantidade]').value = item.quantidade
  })
}

async function enviar(form) {
  const resposta = await fetch(form.action, {
    method: 'POST',
    body: new FormData(form),
    headers: { 'X-Requested-With': 'fetch' }
  })

  if (!resposta.ok) throw new Error(`HTTP ${resposta.status}`)

  const estado = await resposta.json()

  atualizarTela(estado)
  mostrarMensagem(estado.tipo, estado.mensagem)
}

document.querySelectorAll('form[data-carrinho]').forEach((form) => {
  form.addEventListener('submit', async (event) => {
    event.preventDefault()

    try {
      await enviar(form)
    } catch {
      // Falhou (rede, servidor...): envia do jeito tradicional.
      form.submit()
    }
  })
})

// Quantidade: atualiza sozinho ao mudar o valor (o botão "Atualizar" some).
document.querySelectorAll('[data-atualizar]').forEach((botao) => {
  botao.hidden = true
})

document.querySelectorAll('[data-quantidade]').forEach((campo) => {
  campo.addEventListener('change', () => {
    // Ignora valores inválidos (vazio, fora do mínimo/máximo).
    if (campo.form.reportValidity()) campo.form.requestSubmit()
  })
})
