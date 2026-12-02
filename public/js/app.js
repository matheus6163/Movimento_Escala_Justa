document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('form[data-validate]');
    if (!form) return;

    form.addEventListener('submit', function (ev) {
        var email = form.querySelector('[name="email"]');
        if (email && email.value.indexOf('@') === -1) {
            ev.preventDefault();
            alert('Informe um e-mail válido.');
            email.focus();
        }
    });
});

// Ajuste do tamanho da fonte
document.addEventListener('DOMContentLoaded', function () {
    let tamanho = 16;

    const html = document.documentElement;

    document.getElementById('aumentarFonte')
        ?.addEventListener('click', function () {
            if (tamanho < 24) {
                tamanho += 2;
                html.style.fontSize = tamanho + 'px';
            }
        });

    document.getElementById('diminuirFonte')
        ?.addEventListener('click', function () {
            if (tamanho > 12) {
                tamanho -= 2;
                html.style.fontSize = tamanho + 'px';
            }
        });

    document.getElementById('fonteNormal')
        ?.addEventListener('click', function () {
            tamanho = 16;
            html.style.fontSize = '16px';
        });
});
document.addEventListener('DOMContentLoaded', function () {

    // Validação de formulário
    var form = document.querySelector('form[data-validate]');

    if (form) {
        form.addEventListener('submit', function (ev) {
            var email = form.querySelector('[name="email"]');

            if (email && email.value.indexOf('@') === -1) {
                ev.preventDefault();
                alert('Informe um e-mail válido.');
                email.focus();
            }
        });
    }

    // Ajuste do tamanho da fonte
    let tamanho = 16;
    const html = document.documentElement;

    document.getElementById('aumentarFonte')
        ?.addEventListener('click', function () {
            if (tamanho < 24) {
                tamanho += 2;
                html.style.fontSize = tamanho + 'px';
            }
        });

    document.getElementById('diminuirFonte')
        ?.addEventListener('click', function () {
            if (tamanho > 12) {
                tamanho -= 2;
                html.style.fontSize = tamanho + 'px';
            }
        });

    document.getElementById('fonteNormal')
        ?.addEventListener('click', function () {
            tamanho = 16;
            html.style.fontSize = '16px';
        });

    // Alto contraste
    const botaoContraste = document.getElementById('altoContraste');

    botaoContraste?.addEventListener('click', function () {
        document.body.classList.toggle('alto-contraste');

        const ativado = document.body.classList.contains('alto-contraste');

        botaoContraste.setAttribute('aria-pressed', ativado);

        botaoContraste.textContent = ativado
            ? 'Desativar alto contraste'
            : 'Alto contraste';
    });

});