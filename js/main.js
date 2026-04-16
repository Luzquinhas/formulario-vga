// Máscara de Telefone
document.getElementById('telefone').addEventListener('input', function () {
    let digits = this.value.replace(/\D/g, '').slice(0, 11);
    let masked = '';

    if (digits.length === 0) {
        masked = '';
    } else if (digits.length <= 2) {
        masked = '(' + digits;
    } else if (digits.length <= 7) {
        masked = '(' + digits.slice(0, 2) + ') ' + digits.slice(2);
    } else {
        masked = '(' + digits.slice(0, 2) + ') ' + digits.slice(2, 7) + '-' + digits.slice(7);
    }

    this.value = masked;
});

//Contador de Caracteres
(function () {
    const textarea = document.getElementById('mensagem');
    const counter  = document.getElementById('char-count');
    const MAX      = 500;

    textarea.setAttribute('maxlength', MAX);

    textarea.addEventListener('input', function () {
        const used = this.value.length;
        counter.textContent = used + ' / ' + MAX;

        counter.classList.remove('warning', 'danger');
        if (used >= MAX * 0.9) {
            counter.classList.add('danger');
        } else if (used >= MAX * 0.7) {
            counter.classList.add('warning');
        }
    });
})();

//Campo Condicional (Empreendedor)
document.getElementById('tipo-participante').addEventListener('change', function () {
    const extraFields = document.getElementById('entrepreneur-fields');
    const inputs      = extraFields.querySelectorAll('input');

    if (this.value === 'Empreendedor') {
        extraFields.style.display = 'block';
        inputs.forEach(function (el) { el.setAttribute('required', 'required'); });
    } else {
        extraFields.style.display = 'none';
        inputs.forEach(function (el) {
            el.removeAttribute('required');
            el.value = '';
        });
    }
});

//Limite de 3 Checkboxes de Interesse
document.querySelectorAll('.interesse-check').forEach(function (cb) {
    cb.addEventListener('change', function () {
        const all     = document.querySelectorAll('.interesse-check');
        const checked = Array.from(all).filter(function (el) { return el.checked; });

        all.forEach(function (el) {
            if (!el.checked) {
                el.disabled = checked.length >= 3;
            }
        });
    });
});

// Validação do Formulário
document.getElementById('form-inscricao').addEventListener('submit', function (e) {
    e.preventDefault();

    var valido = true;

    function setErro(inputId, erroId, msg) {
        var input = document.getElementById(inputId);
        var erro  = document.getElementById(erroId);
        input.classList.add('is-invalid');
        erro.textContent = msg;
        valido = false;
    }

    function limpar(inputId) {
        var input = document.getElementById(inputId);
        input.classList.remove('is-invalid');
    }

    // Nome
    var nome = document.getElementById('nome').value.trim();
    limpar('nome');
    if (!nome) {
        setErro('nome', 'erro-nome', 'Informe seu nome completo.');
    }

    // E-mail
    var email = document.getElementById('email').value.trim();
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    limpar('email');
    if (!email) {
        setErro('email', 'erro-email', 'Informe seu e-mail.');
    } else if (!emailRegex.test(email)) {
        setErro('email', 'erro-email', 'Informe um e-mail válido.');
    }

    // Telefone
    var foneDigits = document.getElementById('telefone').value.replace(/\D/g, '');
    limpar('telefone');
    if (!foneDigits) {
        setErro('telefone', 'erro-telefone', 'Informe seu telefone.');
    } else if (foneDigits.length < 10) {
        setErro('telefone', 'erro-telefone', 'Telefone incompleto. Use (XX) XXXX-XXXX ou (XX) XXXXX-XXXX.');
    }

    // Cidade
    limpar('cidade');
    if (!document.getElementById('cidade').value.trim()) {
        setErro('cidade', 'erro-cidade', 'Informe sua cidade.');
    }

    // Tipo de Participante
    limpar('tipo-participante');
    if (!document.getElementById('tipo-participante').value) {
        setErro('tipo-participante', 'erro-tipo', 'Selecione seu tipo de participante.');
    }

    // Empreendedor
    if (document.getElementById('entrepreneur-fields').style.display === 'block') {
        limpar('startup-nome');
        if (!document.getElementById('startup-nome').value.trim()) {
            setErro('startup-nome', 'erro-startup-nome', 'Informe o nome da startup ou empresa.');
        }
        limpar('setor-impacto');
        if (!document.getElementById('setor-impacto').value.trim()) {
            setErro('setor-impacto', 'erro-setor', 'Informe o setor de impacto.');
        }
    }

    // Interesses
    var interesses = document.querySelectorAll('.interesse-check:checked');
    var erroInteresses = document.getElementById('erro-interesses');
    if (interesses.length === 0) {
        erroInteresses.style.display = 'block';
        valido = false;
    } else {
        erroInteresses.style.display = 'none';
    }

    // Termos
    var erroTermos = document.getElementById('erro-termos');
    if (!document.getElementById('aceite-termos').checked) {
        erroTermos.style.display = 'block';
        valido = false;
    } else {
        erroTermos.style.display = 'none';
    }

    if (valido) {
        document.getElementById('form-inscricao').style.display = 'none';
        document.getElementById('success-msg').style.display = 'block';
        window.scrollTo({ top: document.getElementById('inscricao').offsetTop - 40, behavior: 'smooth' });
    }
});

//Preview / Resumo da Inscrição
document.getElementById('btn-preview').addEventListener('click', function () {
    const get = function (id) {
        const el = document.getElementById(id);
        return el ? el.value.trim() : '';
    };

    const interests = Array.from(
        document.querySelectorAll('.interesse-check:checked')
    ).map(function (el) { return el.value; });

    const tipoEl    = document.getElementById('tipo-participante');
    const tipoLabel = tipoEl.options[tipoEl.selectedIndex]
                    ? tipoEl.options[tipoEl.selectedIndex].text
                    : '';

    const rows = [
        { label: 'Nome Completo',      value: get('nome') },
        { label: 'E-mail',             value: get('email') },
        { label: 'Telefone',           value: get('telefone') },
        { label: 'Cidade',             value: get('cidade') },
        { label: 'Tipo de Participante', value: tipoLabel },
        { label: 'Interesses',         value: interests.length ? interests.join(', ') : '—' },
        { label: 'Mensagem',           value: get('mensagem') || '—' },
    ];

    if (tipoLabel === 'Empreendedor') {
        rows.push({ label: 'Nome da Startup/Empresa', value: get('startup-nome') });
        rows.push({ label: 'Setor de Impacto',        value: get('setor-impacto') });
    }

    const html = rows.map(function (r) {
        return '<div class="preview-row">'
             + '<span class="preview-label">' + r.label + '</span>'
             + '<span>' + (r.value || '<em class="text-muted">Não preenchido</em>') + '</span>'
             + '</div>';
    }).join('');

    document.getElementById('modal-content').innerHTML = html;

    const modal = new bootstrap.Modal(document.getElementById('previewModal'));
    modal.show();
});
