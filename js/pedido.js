// Validação e comportamento do formulário de pedido.
const form = document.getElementById('order-form')

if (form) {
  const grupos = {
    recebimento: document.getElementById('receiving-feedback'),
    pagamento: document.getElementById('payment-feedback')
  }

  // Campos do endereço: obrigatórios apenas quando o recebimento é entrega.
  // (O complemento nunca é obrigatório.)
  const camposEndereco = ['rua', 'numero', 'bairro'].map((id) =>
    document.getElementById(id)
  )

  const enderecoCard = document.getElementById('endereco-card')

  function atualizarEndereco() {
    const entrega =
      form.querySelector('input[name="recebimento"]:checked')?.value ===
      'entrega'

    camposEndereco.forEach((campo) => {
      campo.required = entrega
    })

    // Retirar no local: não precisa de endereço.
    enderecoCard.classList.toggle('d-none', !entrega)
  }

  // Troco: o campo só aparece (e só vale) para pagamento em dinheiro.
  const campoTroco = document.getElementById('troco_para')
  const blocoTroco = document.getElementById('troco-campo')
  const previaTroco = document.getElementById('troco-previa')
  const moeda = new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL'
  })

  function atualizarTroco() {
    const dinheiro =
      form.querySelector('input[name="pagamento"]:checked')?.value ===
      'dinheiro'

    blocoTroco.classList.toggle('d-none', !dinheiro)
    campoTroco.disabled = !dinheiro // desativado: não valida nem é enviado

    // Trabalha em centavos para evitar erros de arredondamento.
    const totalCentavos = Number(campoTroco.dataset.total)
    const pagarCom = Math.round(campoTroco.valueAsNumber * 100)

    if (!dinheiro || Number.isNaN(pagarCom)) {
      previaTroco.textContent = 'Deixe em branco se for pagar o valor exato.'
    } else if (pagarCom < totalCentavos) {
      previaTroco.textContent = 'O valor é menor que o total do pedido.'
    } else if (pagarCom === totalCentavos) {
      previaTroco.textContent = 'Valor exato, sem troco.'
    } else {
      previaTroco.textContent = `Troco: ${moeda.format((pagarCom - totalCentavos) / 100)}`
    }
  }

  function validarGrupo(nome) {
    const invalido = !form.querySelector(`input[name="${nome}"]:checked`)

    grupos[nome].classList.toggle('d-block', invalido)

    form.querySelectorAll(`input[name="${nome}"]`).forEach((input) => {
      input.setAttribute('aria-invalid', String(invalido))
    })

    return !invalido
  }

  form.addEventListener('submit', (event) => {
    form.classList.add('was-validated')
    atualizarEndereco()
    atualizarTroco()

    const gruposValidos = Object.keys(grupos).map(validarGrupo).every(Boolean)

    if (gruposValidos && form.checkValidity()) return // envia ao servidor

    event.preventDefault()

    const primeiroInvalido =
      form.querySelector(':invalid') ??
      form.querySelector(
        `input[name="${Object.keys(grupos).find((nome) => !form.querySelector(`input[name="${nome}"]:checked`))}"]`
      )

    primeiroInvalido?.focus()
  })

  // Erros vindos do servidor (is-invalid): a marcação some quando o campo é corrigido.
  function limparErroServidor(campo) {
    if (campo.type === 'radio') {
      form.querySelectorAll(`input[name="${campo.name}"]`).forEach((radio) => {
        radio.classList.remove('is-invalid')
      })
      grupos[campo.name]?.classList.remove('d-block')
    } else {
      campo.classList.remove('is-invalid')
    }
  }

  form.addEventListener('change', (event) => {
    const { name } = event.target

    limparErroServidor(event.target)

    if (name === 'recebimento') atualizarEndereco()
    if (name === 'pagamento') atualizarTroco()

    if (form.classList.contains('was-validated') && name in grupos) {
      validarGrupo(name)
    }
  })

  // Revalida o campo editado após a primeira tentativa de envio.
  form.addEventListener('input', (event) => {
    if (event.target === campoTroco) atualizarTroco()

    limparErroServidor(event.target)

    if (!form.classList.contains('was-validated')) return

    if (event.target.matches('input, select, textarea')) {
      event.target.setAttribute(
        'aria-invalid',
        String(!event.target.checkValidity())
      )
    }
  })

  form.addEventListener('reset', () => {
    // O reset nativo ocorre depois do evento.
    setTimeout(() => {
      form.classList.remove('was-validated')

      form.querySelectorAll('[aria-invalid]').forEach((input) => {
        input.removeAttribute('aria-invalid')
      })

      Object.values(grupos).forEach((feedback) => {
        feedback.classList.remove('d-block')
      })

      atualizarEndereco()
      atualizarTroco()
    }, 0)
  })

  atualizarEndereco()
  atualizarTroco()

  // Depois de um erro do servidor, leva o foco ao primeiro campo marcado.
  form.querySelector('.is-invalid')?.focus()
}
