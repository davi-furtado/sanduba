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

  form.addEventListener('change', (event) => {
    const { name } = event.target

    if (name === 'recebimento') atualizarEndereco()

    if (form.classList.contains('was-validated') && name in grupos) {
      validarGrupo(name)
    }
  })

  // Revalida o campo editado após a primeira tentativa de envio.
  form.addEventListener('input', (event) => {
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
    }, 0)
  })

  atualizarEndereco()
}
