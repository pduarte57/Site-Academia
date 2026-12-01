// Menu para telas menores
const menuBotao = document.getElementById('menu-botao');
const menu = document.getElementById('menu');

function fecharMenu() {
    menu.classList.remove('aberto');
    menuBotao.setAttribute('aria-expanded', 'false');
    menuBotao.setAttribute('aria-label', 'Abrir menu');
    menuBotao.textContent = '☰';
}

menuBotao.addEventListener('click', function () {
    if (menu.classList.contains('aberto')) {
        fecharMenu();
    } else {
        menu.classList.add('aberto');
        menuBotao.setAttribute('aria-expanded', 'true');
        menuBotao.setAttribute('aria-label', 'Fechar menu');
        menuBotao.textContent = '×';
    }
});

menu.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', fecharMenu);
});

document.addEventListener('keydown', function (evento) {
    if (evento.key === 'Escape' && menu.classList.contains('aberto')) {
        fecharMenu();
        menuBotao.focus();
    }
});

// Exibição da senha
const mostrarSenha = document.getElementById('mostrar-senha');
if (mostrarSenha) {
    mostrarSenha.addEventListener('click', function () {
        const senha = document.getElementById('senha');
        const visivel = senha.type === 'password';
        senha.type = visivel ? 'text' : 'password';
        mostrarSenha.textContent = visivel ? 'Ocultar' : 'Mostrar';
        mostrarSenha.setAttribute('aria-pressed', String(visivel));
    });
}

// Formatação do telefone
const telefone = document.getElementById('telefone');
function formatarTelefone(valor) {
    const numeros = valor.replace(/\D/g, '').slice(0, 11);
    if (numeros.length <= 2) return numeros;
    const ddd = numeros.slice(0, 2);
    const restante = numeros.slice(2);
    if (restante.length <= 4) return '(' + ddd + ') ' + restante;
    const corte = restante.length > 8 ? 5 : 4;
    return '(' + ddd + ') ' + restante.slice(0, corte) + '-' + restante.slice(corte);
}

if (telefone) {
    telefone.addEventListener('input', function () {
        telefone.value = formatarTelefone(telefone.value);
    });
}

// Validação dos formulários
function validarCadastro(formulario) {
    const nome = formulario.elements.nome;
    const tel = formulario.elements.telefone;
    const nascimento = formulario.elements.data_nascimento;
    if (nome.value.trim().length < 3) {
        return { campo: nome, texto: 'Informe um nome com pelo menos 3 caracteres.' };
    }
    const numeros = tel.value.replace(/\D/g, '');
    if (numeros.length !== 10 && numeros.length !== 11) {
        return { campo: tel, texto: 'Informe um telefone válido com DDD.' };
    }
    if (!nascimento.value || nascimento.value > nascimento.max) {
        return { campo: nascimento, texto: 'Informe uma data de nascimento válida.' };
    }
    return null;
}

function exibirMensagem(formulario, texto, tipo) {
    const mensagem = formulario.querySelector('.mensagem');
    mensagem.textContent = texto;
    mensagem.className = 'mensagem ' + tipo;
    mensagem.hidden = false;
}

document.querySelectorAll('form[data-previa]').forEach(function (formulario) {
    formulario.addEventListener('submit', function (evento) {
        evento.preventDefault();
        if (formulario.id === 'form-cadastro') {
            const erro = validarCadastro(formulario);
            if (erro) {
                exibirMensagem(formulario, erro.texto, 'erro');
                erro.campo.focus();
                return;
            }
        }
        exibirMensagem(formulario, 'Dados válidos. O envio ainda não está disponível.', 'info');
    });
    formulario.addEventListener('input', function () {
        formulario.querySelector('.mensagem').hidden = true;
    });
});
